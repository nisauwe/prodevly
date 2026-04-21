@extends('manager.layouts.app')

@section('title', 'Daftar Tim')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Tim</h2>
        <a href="{{ route('manager.team.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Tim Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @forelse($teams as $team)
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-project-diagram"></i> {{ $team->project->title }}
                    </h5>
                    <div class="btn-group">
                        <a href="{{ route('manager.team.show', $team->id) }}" class="btn btn-sm btn-light">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                        <a href="{{ route('manager.team.edit', $team->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('manager.team.destroy', $team->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus tim ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Info Project -->
                <div class="row mb-3">
                    <div class="col-md-8">
                        <p><strong>Deskripsi Project:</strong></p>
                        <p class="text-muted">{{ $team->project->description ?? 'Tidak ada deskripsi' }}</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Status Project:</strong></p>
                        <span class="badge 
                            @if($team->project->status == 'completed') bg-success
                            @elseif($team->project->status == 'in_progress') bg-warning
                            @else bg-secondary @endif">
                            {{ ucfirst(str_replace('_', ' ', $team->project->status)) }}
                        </span>
                    </div>
                </div>

                <div class="row">
                    <!-- Ketua Tim -->
                    <div class="col-md-6 mb-3">
                        <h6 class="text-primary">
                            <i class="fas fa-crown"></i> Ketua Tim
                        </h6>
                        <div class="d-flex align-items-center p-3 bg-light rounded">
                            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                 style="width: 40px; height: 40px;">
                                {{ substr($team->leader->name, 0, 1) }}
                            </div>
                            <div>
                                <strong>{{ $team->leader->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $team->leader->email }}</small>
                            </div>
                        </div>
                    </div>

                    <!-- Info Anggota -->
                    <div class="col-md-6 mb-3">
                        <h6 class="text-primary">
                            <i class="fas fa-users"></i> Anggota Tim
                        </h6>
                        <div class="p-3 bg-light rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Total Anggota:</span>
                                <span class="badge bg-secondary">{{ $team->members->count() }} orang</span>
                            </div>
                            <div class="mt-2">
                                @foreach($team->members->take(3) as $member)
                                    <span class="badge bg-info me-1 mb-1">
                                        {{ $member->name }}
                                        @if($member->id == $team->leader_id)
                                            <i class="fas fa-crown"></i>
                                        @endif
                                    </span>
                                @endforeach
                                @if($team->members->count() > 3)
                                    <span class="badge bg-secondary">+{{ $team->members->count() - 3 }} lainnya</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted">Progress Tim</small>
                            <small class="text-muted">
                                {{ $team->members->count() }} / {{ $team->members->count() }} anggota
                            </small>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success" 
                                 role="progressbar" 
                                 style="width: 100%" 
                                 aria-valuenow="100" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                <strong>100%</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer text-muted">
                <small>
                    <i class="fas fa-calendar"></i> Dibuat: {{ $team->created_at->format('d M Y H:i') }}
                </small>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h4>Belum Ada Tim</h4>
                <p class="text-muted mb-4">Anda belum membuat tim untuk proyek apapun.</p>
                <a href="{{ route('manager.team.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus"></i> Buat Tim Pertama
                </a>
            </div>
        </div>
    @endforelse
</div>
@endsection

@push('styles')
<style>
.avatar {
    font-weight: bold;
    text-transform: uppercase;
}
.progress {
    border-radius: 10px;
    overflow: hidden;
}
.progress-bar {
    border-radius: 10px;
}
</style>
@endpush