<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Project;
use App\Models\Progress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * List semua project yg dikelola manager + task staff
     */
    public function index()
    {
        $managerId = Auth::id();

        // Ambil semua proyek yang dikelola manager beserta tim & anggota
        $projects = Project::with(['teams.members' => function($q) {
            $q->withPivot('id', 'status', 'jobdesk'); // pivot tambahan
        }, 'teams.leader'])
        ->where('manager_id', $managerId)
        ->get();

        // Struktur data progress per project
        $projectStaffProgress = [];

        foreach ($projects as $project) {
            $membersData = [];

            foreach ($project->teams as $team) {
                foreach ($team->members as $member) {
                    // Ambil semua progress diterima
                    $acceptedProgress = Progress::where('user_id', $member->id)
                        ->where('project_id', $project->id)
                        ->where('status', 'accepted')
                        ->get();

                    $percentage = $acceptedProgress->count() > 0
                        ? round($acceptedProgress->avg('percent'))
                        : 0;

                    $membersData[] = [
                        'pivot_id' => $member->pivot->id,
                        'name' => $member->name,
                        'jobdesk' => $member->pivot->jobdesk ?? '-',
                        'status' => $member->pivot->status ?? 'pending',
                        'percentage' => $percentage,
                        'team_leader' => $team->leader->name ?? '-',
                    ];
                }
            }

            $projectStaffProgress[$project->id] = $membersData;
        }

        return view('manager.task.index', compact('projects', 'projectStaffProgress'));
    }

    /**
     * Update status task (pivot team_user)
     */
    public function update(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:pending,rejected,accepted',
        ]);

        DB::table('team_user')
            ->where('id', $id)
            ->update(['status' => $request->status]);

        return redirect()->route('manager.task.index')->with('success', 'Status berhasil divalidasi.');
    }

    /**
     * Show halaman validasi progress staff
     */
    public function showValidationPage($team_member_id)
    {
        // Ambil data pivot team_user
        $teamMember = DB::table('team_user')->where('id', $team_member_id)->first();

        if (!$teamMember) {
            abort(404, 'Team member tidak ditemukan');
        }

        $member = User::find($teamMember->user_id);
        $team = Team::with('project')->find($teamMember->team_id);

        if (!$member || !$team || !$team->project) {
            abort(404, 'Data tidak lengkap');
        }

        $project = $team->project;

        // Ambil progress staff untuk project ini
        $progresses = Progress::where('user_id', $member->id)
            ->where('project_id', $project->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('manager.task.validate', compact('member', 'project', 'progresses', 'teamMember'));
    }

    /**
     * Validasi progress individual
     */
    public function validateProgress(Request $request, $progress_id)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $progress = Progress::findOrFail($progress_id);

        $progress->update([
            'status' => $request->status,
            'validated_at' => now(),
            'validated_by' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Progress berhasil divalidasi.');
    }

    /**
     * Validasi semua progress staff sekaligus
     */
    public function validateAllProgress(Request $request, $team_member_id)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $teamMember = DB::table('team_user')->find($team_member_id);

        if (!$teamMember) {
            return redirect()->back()->with('error', 'Team member tidak ditemukan');
        }

        // Update semua progress staff untuk project ini
        Progress::where('user_id', $teamMember->user_id)
            ->where('project_id', function($query) use ($teamMember) {
                $query->select('project_id')
                    ->from('teams')
                    ->where('id', $teamMember->team_id)
                    ->limit(1);
            })
            ->update([
                'status' => $request->status,
                'validated_at' => now(),
                'validated_by' => Auth::id()
            ]);

        return redirect()->back()->with('success', 'Semua progress berhasil divalidasi.');
    }
}
