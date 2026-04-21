@extends('founder.layouts.app')

@section('title', 'Progress Proyek')

@section('content')
<div class="container mt-4">

    {{-- Tombol kembali --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('founder.dashboard') }}" class="btn btn-secondary">
            ← Kembali ke Dashboard
        </a>
    </div>

    {{-- Detail Proyek --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">{{ $project->title }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Deskripsi:</strong> {{ $project->description ?? '-' }}</p>
            <p><strong>Tanggal Dibuat:</strong> {{ $project->created_at->format('d M Y') }}</p>
        </div>
    </div>
    
    {{-- ======================= CARD PROGRESS KESELURUHAN ======================= --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            Progress Keseluruhan Proyek: {{ $project->project_title }}
        </div>

        <div class="card-body">

            {{-- Tampilan persentase --}}
            <div class="text-center mb-3">
                <h5 class="fw-bold">{{ $overallProgress }}%</h5>
            </div>

            {{-- Chart Progress --}}
            <canvas id="overallProgressChart" style="width:100%; height:100px;"></canvas>

        </div>
    </div>


    {{-- ======================= CARD PROGRESS KETUA TIM ======================= --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-secondary text-white fw-bold">
            Progress Ketua Tim
        </div>

        <div class="card-body">

            @if ($leaderProgress)
                <h6 class="fw-bold">
                    <p><strong>Nama:</strong> {{ $leaderProgress['name'] }}</p>
                </h6>
                <div class="progress mb-2" style="height: 28px;">
                    <div class="progress-bar bg-primary fw-bold"
                        role="progressbar"
                        style="width: {{ $leaderProgress['percentage'] }}%">
                        {{ $leaderProgress['percentage'] }}%
                    </div>
                </div>

                <span class="badge bg-success text-white">
                    Status terakhir: {{ ucfirst($leaderProgress['status']) }}
                </span>

            @else
                <p class="text-danger">Ketua tim tidak ditemukan.</p>
            @endif

        </div>
    </div>

    {{-- ======================= CARD PROGRESS ANGGOTA TIM ======================= --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-secondary text-white fw-bold">
            Progress Anggota Tim
        </div>

        <div class="card-body">

            @if (count($memberProgress) > 0)
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Anggota</th>
                            <th>Jobdesk</th>
                            <th style="width: 35%">Progress</th>
                            <th>Status Terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($memberProgress as $member)
                            <tr>
                                <td>{{ $member['name'] }}</td>
                                <td>{{ $member['jobdesk'] }}</td>

                                <td>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar bg-success fw-bold"
                                            role="progressbar"
                                            style="width: {{ $member['percentage'] }}%">
                                            {{ $member['percentage'] }}%
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if ($member['status'] === 'accepted')
                                        <span class="badge bg-success text-white">Accepted</span>
                                    @elseif ($member['status'] === 'rejected')
                                        <span class="badge bg-danger text-white">Rejected</span>
                                    @elseif ($member['status'] === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-secondary text-white">Belum Ada Progress</span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @else
                <p class="text-muted">Belum ada anggota tim.</p>
            @endif

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // ================================
    // Chart Progress Keseluruhan Proyek
    // ================================
    const ctxOverall = document.getElementById('overallProgressChart')?.getContext('2d');

    if (ctxOverall) {
        new Chart(ctxOverall, {
            type: 'bar',
            data: {
                labels: ['Progress Proyek'],
                datasets: [{
                    label: 'Progress (%)',
                    data: [{{ $overallProgress }}],
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y', // Bikin bar horizontal
                responsive: true,
                scales: {
                    x: {
                        max: 100,
                        beginAtZero: true,
                        ticks: {
                            callback: (v) => v + '%'
                        }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
</script>
@endpush

