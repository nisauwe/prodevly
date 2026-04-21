<?php

namespace App\Http\Controllers\Manager;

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
        $managerId = Auth::id();
        $user = Auth::user();

        // 1️⃣ Ambil semua proyek manager
        $projects = Project::with(['teams.members', 'teams.leader'])
            ->where('manager_id', $managerId)
            ->get();

        // 2️⃣ Statistik proyek
        $totalProjects = $projects->count();
        $runningProjects = $projects->where('status', 'in_progress')->count();
        $completedProjects = $projects->where('status', 'completed')->count();

        // 3️⃣ Hitung progress proyek sama seperti di staff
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

        // 4️⃣ Notifikasi
        $allNotifications = collect();

        foreach ($projects as $project) {
            // Ditunjuk sebagai manager
            $allNotifications->push((object)[
                'type' => 'assigned_manager',
                'title' => 'Ditunjuk sebagai Manager',
                'icon' => 'fas fa-user-tie',
                'color' => 'primary',
                'message' => "Anda ditunjuk sebagai manager untuk proyek \"{$project->title}\".",
                'created_at' => $project->created_at,
                'time_ago' => $project->created_at->diffForHumans(),
            ]);

            // Progress baru dari staff
            $pendingProgress = Progress::where('project_id', $project->id)
                ->where('status', 'pending')
                ->with('user')
                ->get();

            foreach ($pendingProgress as $progress) {
                $allNotifications->push((object)[
                    'type' => 'new_progress',
                    'title' => 'Progress Baru Menunggu Validasi',
                    'icon' => 'fas fa-upload',
                    'color' => 'warning',
                    'message' => "{$progress->user->name} mengirim progress baru untuk proyek \"{$project->title}\".",
                    'created_at' => $progress->created_at,
                    'time_ago' => $progress->created_at->diffForHumans(),
                ]);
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

        $notifications = $allNotifications->sortByDesc('created_at')->take(10)->values();
        $unreadNotificationsCount = $allNotifications->where('type', 'new_progress')->count();

        return view('manager.dashboard', compact(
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
