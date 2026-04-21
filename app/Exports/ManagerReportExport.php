<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ManagerReportExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Ambil semua data proyek beserta manager-nya
     */
    public function collection()
    {
        return Project::with('manager')->get();
    }

    /**
     * Map setiap row untuk Excel
     */
    public function map($project): array
    {
        return [
            $project->id,
            $project->title,
            $project->manager->name ?? 'Tidak ada',
        ];
    }

    /**
     * Judul kolom Excel
     */
    public function headings(): array
    {
        return [
            'ID',
            'Judul Proyek',
            'Manager',
        ];
    }
}
