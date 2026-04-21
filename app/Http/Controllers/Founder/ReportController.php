<?php

namespace App\Http\Controllers\Founder;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FounderReportExport;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Tampilkan daftar proyek founder
     */
    public function index()
    {
        // Ambil user founder yang login
        $founder = Auth::user();

        // Ambil proyek terkait founder
        // Jika belum ada relasi founder->project, sementara ambil semua proyek
        $projects = Project::with('manager')->get();

        return view('founder.reports.index', compact('projects'));
    }

    /**
     * Export laporan ke Excel
     */
    public function export()
    {
        return Excel::download(new FounderReportExport, 'Laporan_Founder.xlsx');
    }

    /**
     * Export laporan ke PDF
     */
    public function exportPdf()
    {
        $projects = Project::with('manager')->get();

        $pdf = Pdf::loadView('founder.reports.pdf', compact('projects'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Founder.pdf');
    }
}
