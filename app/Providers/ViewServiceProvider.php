<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Team;
use App\Models\Project;

class ViewServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Untuk sidebar staff
        View::composer('staff.layouts.sidebar', function ($view) {
            $user = Auth::user();

            $isLeader = Team::where('leader_id', $user->id)->exists();

            $ledProjects = $isLeader
                ? Project::whereHas('teams', function ($q) use ($user) {
                    $q->where('leader_id', $user->id);
                })->get()
                : collect();

            $sidebarProjects = Project::whereHas('teams.members', function($q) use ($user) {
                $q->where('users.id', $user->id);
            })
            ->when($isLeader, function($q) use ($ledProjects) {
                $q->whereNotIn('projects.id', $ledProjects->pluck('id'));
            })->get();

            $view->with(compact('isLeader', 'ledProjects', 'sidebarProjects'));
        });
    }
}
