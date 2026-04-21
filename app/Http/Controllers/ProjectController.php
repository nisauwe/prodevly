<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\User;
use App\Models\Project;
use App\Models\Progress;
use App\Models\Team;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;


class ProjectController extends Controller
{
    public function show($id)
    {
        $project = Project::findOrFail($id);
        $user = Auth::user();

        // Pilih layout sesuai role
        if ($user->role === 'admin') {
            return view('admin.project.show', compact('project'));
        } elseif ($user->role === 'founder') {
            return view('founder.project.show', compact('project'));
        } elseif ($user->role === 'manager') {
            return view('manager.project.show', compact('project'));
        } elseif ($user->role === 'staff') {
            return view('staff.project.show', compact('project'));
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function create()
    {
        // Ambil user yang role-nya 'manager' saja
        $managers = User::where('role', 'manager')->get();

        return match (Auth::user()->role) {
            'admin'   => view('admin.project.create', compact('managers')),
            'founder' => view('founder.project.create', compact('managers')),
            default   => abort(403),
        };
    }

    public function store(Request $request)
    {
        $role = Auth::user()->role;

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'manager_id'  => 'required|exists:users,id',
        ]);

        // Validasi manager_id memang role manager
        $manager = User::where('id', $request->manager_id)
                    ->where('role', 'manager')
                    ->firstOrFail();

        $project = Project::create([
            'title'       => $request->title,
            'description' => $request->description,
            'manager_id'  => $manager->id,
            // Kalau mau simpan siapa founder-nya, bisa tambah kolom founder_id
        ]);

        // Simpan notifikasi
        try {
            Notification::create([
                'user_id' => Auth::id(),
                'role' => $role,
                'action' => 'menambahkan project',
                'project_title' => $project->title,
                'related_user_id' => $manager->id,
            ]);
        } catch (\Exception $e) {
            dd('Gagal menyimpan notifikasi: ' . $e->getMessage());
        }

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Project berhasil dibuat.');
        } elseif ($role === 'founder') {
            return redirect()->route('founder.dashboard')->with('success', 'Project berhasil dibuat.');
        } else {
            abort(403);
        }

    }

    public function showProject($id)
    {
        $project = Project::findOrFail($id);
        $user = Auth::user();
        $role = $user->role;

        // Ambil semua tim & anggota proyek
        $teams = Team::with('members')->where('project_id', $project->id)->get();
        $members = $teams->flatMap(fn($t) => $t->members)->unique('id');

        // Ambil semua progress yang sudah accepted
        $progresses = Progress::where('project_id', $project->id)
            ->where('status', 'accepted')
            ->get();

        // Hitung progress tiap staff
        $staffProgress = $members->map(function ($member) use ($teams, $progresses) {
            $userProgress = $progresses->where('user_id', $member->id);
            $acceptedCount = $userProgress->count();
            $percentage = min(100, ($acceptedCount / 5) * 100);

            $team = $teams->first(fn($t) => $t->members->contains($member));
            $jobdesk = $team ? ($team->members->firstWhere('id', $member->id)->pivot->jobdesk ?? '-') : '-';

            $latestProgress = $userProgress->sortByDesc('updated_at')->first();
            $status = $latestProgress->status ?? 'belum ada progres';

            return [
                'id' => $member->id,
                'name' => $member->name,
                'jobdesk' => $jobdesk,
                'percentage' => round($percentage),
                'status' => $status,
                'is_leader' => $member->id === ($team->leader_id ?? 0),
            ];
        })->values()->toArray();

        $leaderProgress = collect($staffProgress)->firstWhere('is_leader', true) ?? [
            'name' => '-',
            'percentage' => 0,
            'status' => '-',
        ];

        $memberProgress = collect($staffProgress)->where('is_leader', false)->values()->toArray();
        $overallProgress = count($staffProgress) > 0
            ? round(array_sum(array_column($staffProgress, 'percentage')) / count($staffProgress))
            : 0;

        // Pilih view sesuai role
        return match ($role) {
            'admin' => view('admin.project.show', compact('project','leaderProgress','memberProgress','overallProgress')),
            'founder' => view('founder.project.show', compact('project','leaderProgress','memberProgress','overallProgress')),
            'manager' => view('manager.project.show', compact('project','leaderProgress','memberProgress','overallProgress')),
            'staff' => view('staff.project.show', compact('project','leaderProgress','memberProgress','overallProgress')),
            default => abort(403, 'Unauthorized'),
        };
    }

}
