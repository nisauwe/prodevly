<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Team;
use App\Models\Progress;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ManagerReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman laporan proyek Manager
     */
    public function index()
    {
        $projects = Project::with('manager', 'teams.members')->get();

        $projects->transform(function($project) {
            // Ambil semua tim & anggota proyek
            $teams = $project->teams;
            $members = $teams->flatMap(fn($t) => $t->members)->unique('id');

            // Ambil semua progress yang sudah accepted
            $progresses = Progress::where('project_id', $project->id)
                ->where('status', 'accepted')
                ->get();

            // Hitung progress tiap staff
            $staffProgress = $members->map(function ($member) use ($teams, $progresses) {
                $userProgress = $progresses->where('user_id', $member->id);
                $acceptedCount = $userProgress->count();

                // Rumus persentase sama seperti di showProject
                $percentage = min(100, ($acceptedCount / 5) * 100);

                return $percentage;
            });

            // Hitung overall progress
            $project->progress = count($staffProgress) > 0
                ? round($staffProgress->avg())
                : 0;

            return $project;
        });

        return view('manager.reports.index', compact('projects'));
    }

    /**
     * Export laporan ke PDF
     */
    public function exportPdf()
    {
        $projects = Project::with('manager', 'teams.members')->get();

        $projects->transform(function($project) {
            $teams = $project->teams;
            $members = $teams->flatMap(fn($t) => $t->members)->unique('id');

            $progresses = Progress::where('project_id', $project->id)
                ->where('status', 'accepted')
                ->get();

            $staffProgress = $members->map(fn($member) => 
                min(100, ($progresses->where('user_id', $member->id)->count() / 5) * 100)
            );

            $project->progress = count($staffProgress) > 0
                ? round($staffProgress->avg())
                : 0;

            return $project;
        });

        $pdf = PDF::loadView('manager.reports.pdf', compact('projects'));
        return $pdf->download('laporan-proyek-manager.pdf');
    }

    /**
     * Export laporan ke Excel
     */
    public function exportExcel()
    {
        return Excel::download(new ManagerReportExport, 'laporan-proyek-manager.xlsx');
    }
}
