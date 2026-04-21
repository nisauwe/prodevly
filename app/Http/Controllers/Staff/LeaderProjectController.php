<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use App\Models\Progress;
use Illuminate\Support\Facades\Auth;

class LeaderProjectController extends Controller
{
    // Tampilkan detail project untuk ketua tim
    public function show(Project $project)
    {
        $user = Auth::user();

        // Cek apakah dia ketua tim proyek ini
        $team = $project->teams()->where('leader_id', $user->id)->first();
        if (!$team) {
            abort(403, 'Anda bukan ketua tim proyek ini.');
        }

        // Ambil anggota tim
        $members = $team->members()->get();

        // Pastikan jobdesk ketua tim tersimpan otomatis di pivot team_user
        $pivotExists = $team->members()
            ->where('users.id', $user->id)
            ->exists();

        if (!$pivotExists) {
            // Jika ketua belum tercatat di pivot, tambahkan
            $team->members()->attach($user->id, ['jobdesk' => 'Ketua Tim']);
        } else {
            // Jika sudah ada tapi belum punya jobdesk, update
            $team->members()->updateExistingPivot($user->id, ['jobdesk' => 'Ketua Tim']);
        }

        // Ambil manager proyek (asumsi setiap project punya manager_id)
        $manager = $project->manager;

        return view('leader.project.show', compact('project', 'team', 'members', 'manager'));
    }


    // Assign jobdesk ke anggota
    public function assignJob(Request $request, Project $project)
    {
        $user = Auth::user();
        $team = $project->teams()->where('leader_id', $user->id)->first();
        if (!$team) {
            abort(403, 'Anda bukan ketua tim proyek ini.');
        }

        $request->validate([
            'jobs' => 'required|array',
            'jobs.*' => 'required|string|max:255',
        ]);

        foreach ($request->jobs as $memberId => $jobdesk) {
            $member = $team->members()->find($memberId);
            if ($member) {
                $team->members()->updateExistingPivot($member->id, ['jobdesk' => $jobdesk]);
            }
        }

        return redirect()->back()->with('success', 'Jobdesk anggota berhasil diperbarui!');
    }

    public function progress(Project $project)
    {
        $user = Auth::user();
        $role = $user->role;

        // Pastikan user adalah ketua tim proyek ini
        $team = $project->teams()->where('leader_id', $user->id)->first();
        if (!$team) {
            abort(403, 'Anda bukan ketua tim proyek ini.');
        }

        // ===============================
        // 1. Ambil semua tim & anggota
        // ===============================
        $teams = Team::with('members')->where('project_id', $project->id)->get();

        // Ambil seluruh member (unique)
        $members = $teams->flatMap(fn($t) => $t->members)->unique('id');

        // ===============================
        // 2. Ambil semua progress yang
        //    SUDAH VALID (accepted)
        // ===============================
        $progresses = Progress::where('project_id', $project->id)
            ->where('status', 'accepted')
            ->get();

        // ===============================
        // 3. Hitung progress tiap staff
        // ===============================
        $staffProgress = $members->map(function ($member) use ($teams, $progresses, $project) {

            // progress user yg accepted
            $userProgress = $progresses->where('user_id', $member->id);
            $acceptedCount = $userProgress->count();

            // progress persen berdasarkan accepted progress
            $percentage = min(100, ($acceptedCount / 5) * 100);

            // jobdesk dari pivot
            $team = $teams->first(fn($t) => $t->members->contains($member));
            $jobdesk = $team ? $team->members->firstWhere('id', $member->id)->pivot->jobdesk : '-';

            // Ambil progress terakhir untuk status
            $latestProgress = $userProgress->sortByDesc('updated_at')->first();
            $status = $latestProgress->status ?? 'belum ada progres';

            return [
                'id' => $member->id,
                'name' => $member->name,
                'jobdesk' => $jobdesk,
                'percentage' => round($percentage),
                'status' => $status,
                'is_leader' => $member->id === $team->leader_id,
            ];
        })->values()->toArray();

        // ===============================
        // 4. Pisahkan Leader & Member
        // ===============================
        $leaderProgress = collect($staffProgress)->firstWhere('is_leader', true);

        $memberProgress = collect($staffProgress)
            ->where('is_leader', false)
            ->values()
            ->toArray();

        // ===============================
        // 5. Hitung Progress Keseluruhan
        // ===============================
        $overallProgress = count($staffProgress) > 0
            ? round(array_sum(array_column($staffProgress, 'percentage')) / count($staffProgress))
            : 0;

        return view('leader.project.progress', compact(
            'project',
            'leaderProgress',
            'memberProgress',
            'overallProgress'
        ));
    }

}
