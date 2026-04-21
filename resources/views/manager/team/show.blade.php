@extends('manager.layouts.app')

@section('title', 'Detail Tim - ' . $team->project->title)

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Tim</h2>
        <div class="btn-group">
            <a href="{{ route('manager.team.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('manager.team.edit', $team->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Tim
            </a>
            <form action="{{ route('manager.team.destroy', $team->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" 
                        onclick="return confirm('Apakah Anda yakin ingin menghapus tim ini?')">
                    <i class="fas fa-trash"></i> Hapus Tim
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <!-- Info Project -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-project-diagram"></i> Informasi Project</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Judul Project</th>
                            <td>{{ $team->project->title }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $team->project->description ?? 'Tidak ada deskripsi' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge 
                                    @if($team->project->status == 'completed') bg-success
                                    @elseif($team->project->status == 'in_progress') bg-warning
                                    @else bg-secondary @endif">
                                    {{ ucfirst(str_replace('_', ' ', $team->project->status)) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Manager</th>
                            <td>{{ $team->manager->name }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Info Ketua Tim -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-crown"></i> Ketua Tim</h5>
                </div>
                <div class="card-body text-center">
                    <div class="avatar bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                         style="width: 80px; height: 80px; font-size: 24px;">
                        {{ substr($team->leader->name, 0, 1) }}
                    </div>
                    <h5>{{ $team->leader->name }}</h5>
                    <p class="text-muted">{{ $team->leader->email }}</p>
                    <span class="badge" 
                        style="background-color: #0d6efd; color: #fff; font-size: 0.75rem;">
                        👑 Ketua Tim
                    </span>

                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Anggota Tim -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">
                <i class="fas fa-users"></i> Daftar Anggota Tim
                <span class="badge bg-light text-dark ms-2">{{ $team->members->count() }} Anggota</span>
            </h5>
        </div>
        <div class="card-body">
            @if($team->members->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($team->members as $index => $member)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                 style="width: 30px; height: 30px; font-size: 12px;">
                                                {{ substr($member->name, 0, 1) }}
                                            </div>
                                            {{ $member->name }}
                                            @if($member->id == $team->leader_id)
                                                <span class="badge" 
                                                    style="background-color: #0d6efd; color: #fff; font-size: 0.75rem;">
                                                    👑 Ketua Tim
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $member->email }}</td>
                                    <td>
                                        <span class="badge" 
                                            style="background-color: #6c757d; color: #fff; font-size: 0.75rem;">
                                            {{ ucfirst($member->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge" 
                                            style="background-color: #28a745; color: #fff; font-size: 0.75rem;">
                                            Aktif
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-users fa-2x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada anggota tim.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Informasi Tim -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Tim</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th>Dibuat Oleh</th>
                            <td>{{ $team->manager->name }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>{{ $team->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Diupdate</th>
                            <td>{{ $team->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Statistik Tim</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th>Total Anggota</th>
                            <td>{{ $team->members->count() }} orang</td>
                        </tr>
                        <tr>
                            <th>Ketua Tim</th>
                            <td>{{ $team->leader->name }}</td>
                        </tr>
                        <tr>
                            <th>Status Project</th>
                            <td>
                                <span class="badge 
                                    @if($team->project->status == 'completed') bg-success
                                    @elseif($team->project->status == 'in_progress') bg-warning
                                    @else bg-secondary @endif">
                                    {{ ucfirst(str_replace('_', ' ', $team->project->status)) }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.avatar {
    font-weight: bold;
    text-transform: uppercase;
}

/* Semua teks pada elemen yg memiliki background biru wajib putih */
.bg-primary,
.badge.bg-primary {
    color: #fff !important;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}
</style>
@endpush
