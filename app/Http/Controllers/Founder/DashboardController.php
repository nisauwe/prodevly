<?php

namespace App\Http\Controllers\Founder;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\Progress;
use App\Models\Team;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /*
        |----------------------------------------------------------------------
        |  1️⃣ Ambil semua proyek di database
        |----------------------------------------------------------------------
        */
        $projects = Project::with(['teams.members', 'teams.leader', 'manager'])->get();

        /*
        |----------------------------------------------------------------------
        |  2️⃣ Statistik proyek
        |----------------------------------------------------------------------
        */
        $totalProjects = $projects->count();
        $runningProjects = $projects->where('status', 'in_progress')->count();
        $completedProjects = $projects->where('status', 'completed')->count();

        /*
        |----------------------------------------------------------------------
        |  3️⃣ Hitung progress proyek (rata-rata progress tiap staff)
        |----------------------------------------------------------------------
        */
        $projectProgress = $projects->map(function ($project) {

            // Ambil semua member unik dari semua tim
            $members = $project->teams->flatMap(fn($team) => $team->members)->unique('id');

            // Ambil semua progress accepted untuk proyek ini
            $progresses = Progress::where('project_id', $project->id)
                ->whereIn('user_id', $members->pluck('id'))
                ->where('status', 'accepted')
                ->get();

            // Hitung progress tiap staff
            $staffProgress = $members->map(function ($member) use ($progresses) {
                $acceptedCount = $progresses->where('user_id', $member->id)->count();

                // Misal 5 accepted = 100%
                $percentage = min(100, ($acceptedCount / 5) * 100);

                return round($percentage);
            });

            // Progress proyek = rata-rata progress tiap staff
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
        |----------------------------------------------------------------------
        |  4️⃣ Kumpulkan semua notifikasi
        |----------------------------------------------------------------------
        */
        $allNotifications = collect();

        foreach ($projects as $project) {

            // Notifikasi untuk Manager
            if ($project->manager) {
                $allNotifications->push((object)[
                    'type' => 'assigned_manager',
                    'title' => 'Ditunjuk sebagai Manager',
                    'icon' => 'fas fa-user-tie',
                    'color' => 'primary',
                    'message' => "Manager {$project->manager->name} ditunjuk untuk proyek \"{$project->title}\".",
                    'created_at' => $project->created_at,
                    'time_ago' => $project->created_at->diffForHumans(),
                ]);
            }

            // Notifikasi Ketua Tim
            foreach ($project->teams as $team) {
                $allNotifications->push((object)[
                    'type' => 'appointed_leader',
                    'title' => 'Ketua Tim Proyek',
                    'icon' => 'fas fa-user',
                    'color' => 'info',
                    'message' => "Ketua Tim {$team->leader->name} untuk proyek \"{$project->title}\".",
                    'created_at' => $team->created_at,
                    'time_ago' => $team->created_at->diffForHumans(),
                ]);

                // Notifikasi anggota tim
                foreach ($team->members as $member) {

                    // Assigned project
                    $allNotifications->push((object)[
                        'type' => 'assigned_project',
                        'title' => 'Anggota Tim',
                        'icon' => 'fas fa-users',
                        'color' => 'secondary',
                        'message' => "Staff {$member->name} ditambahkan ke proyek \"{$project->title}\".",
                        'created_at' => $member->pivot->created_at,
                        'time_ago' => $member->pivot->created_at->diffForHumans(),
                    ]);

                    // Pending progress
                    $pendingProgress = Progress::where('project_id', $project->id)
                        ->where('user_id', $member->id)
                        ->where('status', 'pending')
                        ->get();

                    foreach ($pendingProgress as $progress) {
                        $allNotifications->push((object)[
                            'type' => 'new_progress',
                            'title' => 'Progress Baru Menunggu Validasi',
                            'icon' => 'fas fa-upload',
                            'color' => 'warning',
                            'message' => "{$member->name} mengirim progress baru untuk proyek \"{$project->title}\".",
                            'created_at' => $progress->created_at,
                            'time_ago' => $progress->created_at->diffForHumans(),
                        ]);
                    }
                }
            }

            // Proyek selesai
            if ($project->status === 'completed') {
                $allNotifications->push((object)[
                    'type' => 'completed_project',
                    'title' => 'Proyek Selesai',
                    'icon' => 'fas fa-check-circle',
                    'color' => 'success',
                    'message' => "Proyek \"{$project->title}\" telah selesai.",
                    'created_at' => $project->updated_at,
                    'time_ago' => $project->updated_at->diffForHumans(),
                ]);
            }
        }

        // Ambil 10 notifikasi terbaru
        $notifications = $allNotifications->sortByDesc('created_at')->take(10)->values();

        // Hitung notifikasi yang belum dibaca (pending progress)
        $unreadNotificationsCount = $allNotifications->where('type', 'new_progress')->count();

        return view('founder.dashboard', compact(
            'projects',
            'totalProjects',
            'runningProjects',
            'completedProjects',
            'projectProgress',
            'notifications',
            'unreadNotificationsCount'
        ));
    }
}
