@extends('manager.layouts.app')

@section('title', 'Task Board')

@section('content')
<div class="container">
    <h2 class="mb-4">Task Board</h2>

    @forelse ($projects as $project)
        @php
            $leader = $project->teams->first()?->leader;
            $staffProgress = $projectStaffProgress[$project->id] ?? [];
            $canvasId = 'chart-' . $project->id; // canvas unik per proyek
        @endphp

        <!-- Judul & info proyek -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="m-0">{{ $project->title }}</h5>
            </div>
            <div class="card-body">
                <p><strong>Deskripsi:</strong> {{ $project->description ?? '-' }}</p>
                <p><strong>Ketua Tim:</strong> {{ $leader?->name ?? 'Belum ditentukan' }}</p>
            </div>
        </div>

        <!-- Tabel anggota tim -->
        <div class="card mb-4">
            <div class="card-header">
                <h6>Anggota Tim & Jobdesk</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Staff</th>
                            <th>Jobdesk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($project->teams->first()?->members ?? [] as $member)
                            @php 
                                $pivot = $member->pivot; 
                                $leader = $project->teams->first()?->leader;
                                // Cek kalau member ini adalah leader, ambil jobdesk dari pivot leader
                                $jobdesk = $member->id === $leader?->id ? ($pivot->jobdesk ?? 'Ketua Tim') : ($pivot->jobdesk ?? '-');
                            @endphp
                            <tr>
                                <td>{{ $member->name }}</td>
                                <td>{{ $jobdesk }}</td>
                                <td>
                                    <a href="{{ route('manager.task.validate.page', $pivot->id) }}" 
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-check-circle"></i> Validasi Progress
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @empty
        <div class="alert alert-warning">Belum ada proyek yang sedang berjalan.</div>
    @endforelse
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@foreach($projects as $project)
    @php
        $staffProgress = $projectStaffProgress[$project->id] ?? [];
        $canvasId = 'chart-' . $project->id;
    @endphp

    @if(count($staffProgress) > 0)
        const ctx_{{ $project->id }} = document.getElementById('{{ $canvasId }}')?.getContext('2d');
        if(ctx_{{ $project->id }}) {
            new Chart(ctx_{{ $project->id }}, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_column($staffProgress, 'name')) !!},
                    datasets: [{
                        label: 'Progress (%)',
                        data: {!! json_encode(array_column($staffProgress, 'percentage')) !!},
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    scales: {
                        x: {
                            max: 100,
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) { return value + '%'; }
                            }
                        }
                    }
                }
            });
        }
    @endif
@endforeach
</script>
@endpush
