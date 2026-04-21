<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Progress;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Team;
use App\Models\Project;

class ProgressController extends Controller
{
    public function create()
    {
        // Ambil proyek yang diikuti staff melalui tim
        $user = Auth::user();

        $teams = $user->teams;  // tanpa ()
        $projects = $teams->pluck('project')->filter()->unique('id');

        return view('staff.progress.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'file' => 'required|file|mimes:pdf,doc,docx,zip,rar,png,jpg,jpeg|max:10240', // maks 10MB
        ]);

        $path = $request->file('file')->store('progress_files', 'public');

        Progress::create([
            'user_id' => Auth::id(),
            'project_id' => $request->project_id,
            'file_path' => $path,
        ]);

        return redirect()->route('staff.dashboard')->with('success', 'Progress berhasil diunggah.');
    }
}
