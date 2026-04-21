<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FounderReportExport implements FromCollection, WithHeadings
{
    /**
     * Ambil data proyek untuk export Excel
     */
    public function collection()
    {
        // Ambil semua proyek, termasuk relasi manager
        return Project::with('manager')->get()->map(function($p) {
            return [
                'Judul Proyek' => $p->title,
                'Deskripsi'   => $p->description,
                'Manager'     => $p->manager->name ?? 'Tidak Diketahui',
            ];
        });
    }

    /**
     * Tambahkan header kolom Excel
     */
    public function headings(): array
    {
        return [
            'Judul Proyek',
            'Deskripsi',
            'Manager',
        ];
    }
}
