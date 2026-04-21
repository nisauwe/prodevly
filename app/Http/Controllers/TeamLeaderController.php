<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamLeaderController extends Controller
{
    public function index()
    {
        $leader = Auth::user();
        $team = Team::where('leader_id', $leader->id)->with('members')->first();

        return view('staff.dashboard', compact('team'));
    }

    public function assignJobdesk(Request $request, $teamId)
    {
        $team = Team::findOrFail($teamId);

        // validasi
        $request->validate([
            'jobdesks' => 'required|array',
        ]);

        foreach ($request->jobdesks as $memberId => $jobdesk) {
            $team->members()->updateExistingPivot($memberId, ['jobdesk' => $jobdesk]);
        }

        return back()->with('success', 'Jobdesk berhasil diperbarui.');
    }
}
