@extends('staff.layouts.app')

@section('title', 'Dashboard Staff')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard Staff</h1>
</div>

<!-- Summary Cards -->
<div class="row">

    <!-- Total Projects -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Proyek</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProjects }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-folder fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Projects In Progress -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Proyek Berjalan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $runningProjects }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-spinner fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Completed Projects -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Proyek Selesai</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $completedProjects }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Progress Chart -->
<div class="row"> <!-- Tambahkan row agar konsisten dengan grid -->
    <div class="col-xl-12 col-lg-12"> <!-- Full width agar sama dengan notifikasi -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Progress Proyek Anda</h6>
            </div>
            <div class="card-body">
                @forelse($projectProgress as $p)
                    <div class="progress-item mb-3"> <!-- wrapper tiap proyek -->
                        <h4 class="small font-weight-bold">
                            {{ $p['title'] }}
                            <span class="float-right">{{ $p['progressPercentage'] }}%</span>
                        </h4>
                        <div class="progress mb-2" style="height: 20px;">
                            <div class="progress-bar 
                                @if($p['progressPercentage'] == 100) bg-success
                                @elseif($p['progressPercentage'] >= 75) bg-info
                                @elseif($p['progressPercentage'] >= 50) bg-warning
                                @else bg-danger
                                @endif"
                                role="progressbar"
                                style="width: {{ $p['progressPercentage'] }}%"
                                aria-valuenow="{{ $p['progressPercentage'] }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 empty-state">
                        <i class="fas fa-chart-bar fa-2x text-gray-300 mb-2"></i>
                        <p class="text-muted mb-0">Belum ada proyek atau progress yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Notifications -->
<div class="card mb-4 shadow">
    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
        <h6 class="m-0">Notifikasi Terbaru</h6>
        <a href="#" class="text-white-50 small">Lihat Semua</a>
    </div>
    <div class="card-body">
        @if(isset($notifications) && $notifications->count())
            <ul class="list-group list-group-flush">
                @foreach($notifications as $note)
                    <li class="list-group-item">
                        @switch($note->type)
                            @case('assigned_project')
                                <i class="fas fa-user-plus text-primary"></i>
                                <strong>{{ $note->sender->name ?? 'Manager' }}</strong> telah menambahkan Anda ke proyek 
                                <strong>"{{ $note->project_title }}"</strong>.
                            @break

                            @case('new_task')
                                <i class="fas fa-tasks text-success"></i>
                                <strong>{{ $note->sender->name ?? 'Ketua Tim' }}</strong> memberikan Anda jobdesk 
                                <strong>"{{ $note->task_title }}"</strong> pada proyek <strong>"{{ $note->project_title }}"</strong>.
                            @break

                            @case('progress_update')
                                <i class="fas fa-chart-line text-info"></i>
                                Proyek <strong>"{{ $note->project_title }}"</strong> telah mencapai 
                                <strong>{{ $note->progress }}%</strong> progres.
                            @break

                            @case('completed_project')
                                <i class="fas fa-check-circle text-success"></i>
                                Proyek <strong>"{{ $note->project_title }}"</strong> yang Anda kerjakan telah selesai.
                            @break

                            @case('appointed_leader')
                                <i class="fas fa-user-tie text-purple"></i>
                                Anda telah <strong>ditunjuk sebagai Ketua Tim</strong> pada proyek 
                                <strong>"{{ $note->project_title }}"</strong>
                                oleh <strong>{{ $note->sender->name ?? 'Manager' }}</strong>.
                            @break

                            @default
                                <i class="fas fa-bell text-secondary"></i>
                                {{ $note->message }}
                        @endswitch
                        <br>
                        <small class="text-muted"><i class="far fa-clock"></i> {{ $note->created_at->diffForHumans() }}</small>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="alert alert-secondary mb-0">Belum ada notifikasi untuk Anda.</div>
        @endif
    </div>
</div>

@endsection
