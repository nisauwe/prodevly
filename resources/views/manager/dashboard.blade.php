@extends('manager.layouts.app')

@section('title', 'Dashboard Manager')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard Manager</h1>
</div>

<!-- Content Row -->
<div class="row">

    <!-- Total Projects -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Projects</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProjects }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-folder fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Running Projects -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Projects In Progress</div>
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
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Completed Projects</div>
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

<!-- Progress dan Notifikasi dalam Row yang sama -->
<div class="row">

    <!-- Progress Proyek -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Progress Proyek Anda</h6>
            </div>
            <div class="card-body">
                @forelse($projectProgress as $p)
                    <div class="progress-item mb-3">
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

    <!-- Notifikasi Terbaru -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Notifikasi Terbaru</h6>
                @if($unreadNotificationsCount > 0)
                    <span class="badge badge-danger badge-counter">{{ $unreadNotificationsCount }} baru</span>
                @endif
            </div>
            <div class="card-body">
                <div class="notification-list">
                    @forelse($notifications as $notification)
                        <div class="notification-item border-left-{{ $notification->color }} border-left-3 mb-3 p-3 bg-light rounded">
                            <div class="d-flex align-items-start">
                                <div class="notification-icon mr-3">
                                    <i class="{{ $notification->icon }} text-{{ $notification->color }} fa-lg"></i>
                                </div>
                                <div class="notification-content flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="font-weight-bold text-{{ $notification->color }} mb-1">
                                            {{ $notification->title }}
                                        </h6>
                                        <small class="text-muted">{{ $notification->time_ago }}</small>
                                    </div>
                                    <p class="mb-1 text-dark">{{ $notification->message }}</p>
                                    
                                    @if($notification->type === 'new_progress')
                                        <div class="mt-2">
                                            <a href="{{ route('manager.task.index') }}" 
                                               class="btn btn-sm btn-outline-{{ $notification->color }}">
                                                <i class="fas fa-check-circle"></i> Validasi Sekarang
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 empty-state">
                            <i class="fas fa-bell-slash fa-2x text-gray-300 mb-2"></i>
                            <p class="text-muted mb-0">Tidak ada notifikasi baru</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
