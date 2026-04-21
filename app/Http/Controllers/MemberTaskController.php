<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Team;
use App\Models\Progress;

class MemberTaskController extends Controller
{
    public function index()
    {
        $teams = Team::with('project.manager')->whereHas('members', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        // Ambil semua progress user yang sedang login, lalu urutkan berdasarkan waktu terbaru
        $progresses = Progress::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('project_id'); // hasilnya: [project_id => [progress1, progress2, ...]]

        return view('staff.task.index', compact('teams', 'progresses'));
    }
}
