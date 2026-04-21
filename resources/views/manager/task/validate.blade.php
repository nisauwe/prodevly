@extends('manager.layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Halaman Validasi Progress</h3>

    <div class="mb-4">
        <p><strong>Judul Proyek:</strong> {{ $project->title }}</p>
        <p><strong>Deskripsi Proyek:</strong> {{ $project->description }}</p>
        <p><strong>Manager:</strong> {{ $project->manager->name }}</p>
        <p><strong>Staff:</strong> {{ $member->name }}</p>
        <p><strong>Jobdesk:</strong> {{ $teamMember->jobdesk ?? '-' }}</p>
    </div>

    <h5 class="mb-3">Progress yang Diunggah:</h5>

    @forelse($progresses as $progress)
        <div class="card mb-3">
            <div class="card-body">
                <h5>{{ $progress->title }}</h5>
                <p>{{ $progress->description }}</p>

                @if($progress->file_path)
                    <p><strong>File:</strong>
                        <a href="{{ asset('storage/' . $progress->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            Lihat File
                        </a>
                    </p>

                    {{-- Preview file --}}
                    @php
                        $fileExt = pathinfo($progress->file_path, PATHINFO_EXTENSION);
                        $isImage = in_array(strtolower($fileExt), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                        $isPdf = strtolower($fileExt) === 'pdf';
                    @endphp

                    @if ($isImage)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $progress->file_path) }}" 
                                 alt="Preview Gambar" 
                                 class="img-fluid rounded border" 
                                 style="max-height: 400px;">
                        </div>
                    @elseif ($isPdf)
                        <div class="mb-3">
                            <iframe src="{{ asset('storage/' . $progress->file_path) }}" 
                                    width="100%" 
                                    height="500px" 
                                    class="border rounded">
                            </iframe>
                        </div>
                    @else
                        <p class="text-muted"><em>Preview tidak tersedia untuk file .{{ $fileExt }}</em></p>
                    @endif
                @endif

                <small class="text-muted">Diunggah pada: {{ $progress->created_at->format('d M Y H:i') }}</small>

                <form action="{{ route('manager.task.validate.progress', $progress->id) }}" method="POST" class="mt-3">
                    @csrf
                    @method('PATCH')
                    <div class="d-flex align-items-center">
                        <select name="status" class="form-select form-select-sm w-auto me-2">
                            <option value="pending" {{ $progress->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="accepted" {{ $progress->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ $progress->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Validasi</button>
                    </div>
                </form>
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            <p class="text-muted mb-0">Belum ada progress yang diunggah oleh staff ini.</p>
        </div>
    @endforelse

    <div class="mt-4">
        <a href="{{ route('manager.task.index') }}" class="btn btn-secondary">Kembali ke Daftar Proyek</a>
    </div>
</div>
@endsection