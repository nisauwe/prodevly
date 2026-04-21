<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use App\Models\Team;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['admin.layouts.sidebar', 'founder.layouts.sidebar', 'manager.layouts.sidebar', 'staff.layouts.sidebar'], function ($view) {
            $projects = collect();
            $isLeader = false;
            $ledProjects = collect();

            if (Auth::check()) {
                $user = Auth::user();

                if (in_array($user->role, ['admin', 'founder'])) {
                    // Admin & founder dapat semua project
                    $projects = Project::all();
                } elseif ($user->role === 'manager')  {
                    // Role manager ambil project sesuai manager_id
                    $projects = Project::where('manager_id', $user->id)->get();
                } elseif ($user->role === 'staff') {
                    // Ambil proyek dari team yang diikuti staff
                    $teams = Team::with('project')->whereHas('members', function ($query) use ($user) {
                        $query->where('user_id', $user->id);
                    })->get();

                    $projects = $teams->pluck('project')->unique('id')->values();

                    // Cek apakah staff adalah ketua tim
                    $isLeader = Team::where('leader_id', $user->id)->exists();

                    // Ambil proyek yang dipimpin staff sebagai leader
                    if ($isLeader) {
                        $ledProjects = Project::whereHas('teams', function ($q) use ($user) {
                            $q->where('leader_id', $user->id);
                        })->get();

                        // Kecualikan proyek yang dipimpin dari list sidebar biasa
                        $projects = $projects->reject(function ($project) use ($ledProjects) {
                            return $ledProjects->pluck('id')->contains($project->id);
                        })->values();
                    }
                }
            }

            $view->with([
                'sidebarProjects' => $projects,
                'isLeader' => $isLeader,
                'ledProjects' => $ledProjects,
            ]);
        });
    }
}
