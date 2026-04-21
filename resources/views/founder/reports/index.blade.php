@extends('founder.layouts.app')

@section('title', 'Laporan Proyek Founder')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Proyek Founder</h1>
    </div>

    <!-- Content Row -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Proyek</h6>
            <div>
                <a href="{{ route('founder.report.export') }}" class="btn btn-sm btn-success me-2">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
                <a href="{{ route('founder.reports.exportPdf') }}" class="btn btn-sm btn-danger">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Judul Proyek</th>
                            <th>Deskripsi</th>
                            <th>Manager</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $p->title }}</td>
                                <td>{{ Str::limit($p->description, 60, '...') }}</td>
                                <td>{{ $p->manager->name ?? 'Tidak Diketahui' }}</td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar"
                                            style="width: {{ $project->progress }}%;"
                                            aria-valuenow="{{ $project->progress }}"
                                            aria-valuemin="0" aria-valuemax="100">
                                            {{ round($project->progress) }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @if($projects->isEmpty())
                            <tr>
                                <td colspan="5">Tidak ada proyek ditemukan.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
