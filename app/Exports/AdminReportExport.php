<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AdminReportExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Ambil semua data proyek beserta relasi manager.
     */
    public function collection()
    {
        return Project::with('manager')->get();
    }

    /**
     * Mapping setiap baris data agar tampil rapi di Excel.
     */
    public function map($project): array
    {
        return [
            $project->id,
            $project->title,
            $project->description,
            $project->manager->name ?? 'Tidak Diketahui',
            $project->created_at->format('d M Y'),
        ];
    }

    /**
     * Judul kolom di file Excel.
     */
    public function headings(): array
    {
        return [
            'ID',
            'Judul Proyek',
            'Deskripsi',
            'Manager',
            'Tanggal Dibuat',
        ];
    }
}
