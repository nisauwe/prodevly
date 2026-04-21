<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\Progress;
use App\Models\Team;
use App\Models\Notification;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        |  1️⃣ CEK ROLE USER DALAM TIM
        |--------------------------------------------------------------------------
        */
        $isLeader = Team::where('leader_id', $user->id)->exists();

        /*
        |--------------------------------------------------------------------------
        |  2️⃣ PROYEK SEBAGAI KETUA TIM
        |--------------------------------------------------------------------------
        */
        $ledProjects = $isLeader
            ? Project::whereHas('teams', function ($query) use ($user) {
                $query->where('leader_id', $user->id);
            })
            ->with(['teams.members', 'manager'])
            ->get()
            : collect();

        /*
        |--------------------------------------------------------------------------
        |  3️⃣ PROYEK SEBAGAI ANGGOTA TIM
        |--------------------------------------------------------------------------
        */
        $memberProjects = Project::whereHas('teams.members', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })
            ->with(['teams.members', 'manager'])
            ->get();

        /*
        |--------------------------------------------------------------------------
        |  4️⃣ GABUNGKAN SEMUA PROYEK (UNTUK SIDEBAR)
        |--------------------------------------------------------------------------
        */
        $sidebarProjects = $ledProjects->merge($memberProjects)->unique('id');

        /*
        |--------------------------------------------------------------------------
        |  5️⃣ STATISTIK PROYEK UNTUK KOTAK DASHBOARD
        |--------------------------------------------------------------------------
        */
        $totalProjects = $sidebarProjects->count();
        $runningProjects = $sidebarProjects->where('status', 'in_progress')->count();
        $completedProjects = $sidebarProjects->where('status', 'completed')->count();

        /*
        |--------------------------------------------------------------------------
        |  6️⃣ HITUNG PROGRESS STAFF (ACCEPTED)
        |--------------------------------------------------------------------------
        */
        $projectProgress = $sidebarProjects->map(function ($project) {

            // 1. Ambil semua tim dalam proyek
            $teams = Team::with('members')->where('project_id', $project->id)->get();

            // 2. Ambil semua member unik
            $members = $teams->flatMap(fn($t) => $t->members)->unique('id');

            // 3. Ambil semua progress accepted dalam proyek ini
            $progresses = Progress::where('project_id', $project->id)
                ->where('status', 'accepted')
                ->get();

            // 4. Hitung progress tiap staff
            $staffProgress = $members->map(function ($member) use ($progresses) {

                $acceptedCount = $progresses->where('user_id', $member->id)->count();

                // 5 accepted = 100%
                $percentage = min(100, ($acceptedCount / 5) * 100);

                return round($percentage);
            });

            // 5. Hitung total progress proyek
            $overallProgress = $staffProgress->count() > 0
                ? round($staffProgress->avg())
                : 0;

            return [
                'project_id' => $project->id,
                'title' => $project->title,
                'progressPercentage' => $overallProgress
            ];
        });

        /*
        |--------------------------------------------------------------------------
        |  7️⃣ NOTIFIKASI
        |--------------------------------------------------------------------------
        */
        $notifications = collect();

        foreach ($sidebarProjects as $project) {

            $team = $project->teams->first();
            $isUserLeader = $team && $team->leader_id == $user->id;

            // Cek apakah user anggota tim
            $userMember = $team
                ? $team->members()->where('users.id', $user->id)->first()
                : null;

            $userJobdesk = $userMember?->pivot?->jobdesk;

            /*
            |--------------------------
            |  Notifikasi Ketua Tim
            |--------------------------
            */
            if ($isUserLeader) {
                $notifications->push((object) [
                    'type' => 'appointed_leader',
                    'project_title' => $project->title,
                    'message' => "Anda adalah Ketua Tim pada proyek \"{$project->title}\".",
                    'created_at' => $project->created_at,
                ]);
            }
            /*
            |--------------------------
            |  Notifikasi Anggota
            |--------------------------
            */
            else {
                if ($userJobdesk && $userJobdesk !== 'Ketua Tim') {
                    $leader = $team ? User::find($team->leader_id) : null;

                    $notifications->push((object) [
                        'type' => 'new_task',
                        'project_title' => $project->title,
                        'task_title' => $userJobdesk,
                        'message' => "Ketua Tim {$leader?->name} memberikan Anda jobdesk \"{$userJobdesk}\" pada proyek \"{$project->title}\".",
                        'created_at' => $userMember->pivot->updated_at ?? now(),
                    ]);
                } else {
                    $notifications->push((object) [
                        'type' => 'assigned_project',
                        'project_title' => $project->title,
                        'message' => "Anda telah ditambahkan ke proyek \"{$project->title}\".",
                        'created_at' => $project->created_at,
                    ]);
                }
            }

            /*
            |--------------------------
            |  Notifikasi Proyek Selesai
            |--------------------------
            */
            if ($project->status === 'completed') {
                $role = $isUserLeader ? 'pimpin' : 'kerjakan';
                $notifications->push((object) [
                    'type' => 'completed_project',
                    'project_title' => $project->title,
                    'message' => "Proyek \"{$project->title}\" yang Anda {$role} telah selesai.",
                    'created_at' => $project->updated_at,
                ]);
            }
        }

        // urutkan
        $notifications = $notifications->sortByDesc('created_at')->take(5)->values();

        return view('staff.dashboard', compact(
            'totalProjects',
            'runningProjects',
            'completedProjects',
            'projectProgress',
            'isLeader',
            'ledProjects',
            'sidebarProjects',
            'notifications'
        ));
    }
}
