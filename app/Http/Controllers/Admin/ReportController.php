<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AdminReportExport;

class ReportController extends Controller
{
    public function index()
    {
        // Hitung jumlah user berdasarkan role
        $founders = User::where('role', 'founder')->count();
        $managers = User::where('role', 'manager')->count();
        $members  = User::where('role', 'member')->count();

        // Hitung jumlah proyek
        $projects = Project::count();

        // Status proyek sementara diset 0 karena belum ada kolom 'status'
        $running = 0;
        $done    = 0;

        // Ambil daftar proyek beserta relasi manager (sesuai kolom manager_id)
        $projectList = Project::with('manager')->get();

        return view('admin.reports.index', compact(
            'founders', 'managers', 'members',
            'projects', 'running', 'done', 'projectList'
        ));
    }

    // Export ke Excel
    public function export()
    {
        return Excel::download(new AdminReportExport, 'Laporan_Admin.xlsx');
    }

    // Export ke PDF
    public function exportPdf()
    {
        // Ambil data proyek beserta manager
        $projects = Project::with('manager')->get(); // gunakan nama $projects

        $pdf = Pdf::loadView('admin.reports.pdf', compact('projects'))
                ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Admin.pdf');
    }
}
