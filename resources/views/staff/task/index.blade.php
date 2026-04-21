@extends('staff.layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-4 fw-bold">📌 Progress Proyek Saya</h3>

    @forelse ($teams as $team)
        @php
            $project = $team->project;
            $myProgress = $progresses[$project->id] ?? collect();
        @endphp

        <div class="card shadow-sm mb-4 border-0 rounded-3">
            <div class="card-header bg-primary text-white rounded-top">
                <h5 class="m-0 fw-bold">{{ $project->title }}</h5>
            </div>

            <div class="card-body">
                <p class="text-muted mb-2">{{ $project->description }}</p>

                <p class="mb-3">
                    <strong>Manager:</strong> 
                    <span class="text-primary">{{ $project->manager->name }}</span>
                </p>

                {{-- Progress pribadi --}}
                <h6 class="mt-3 mb-3 fw-bold">📄 Progress Saya</h6>

                @if ($myProgress->isEmpty())
                    <div class="alert alert-light border text-muted">
                        Belum ada progress yang Anda unggah untuk proyek ini.
                    </div>
                @else

                    <ul class="list-group mb-3">
                        @foreach ($myProgress as $progress)
                            @php
                                $badgeClass = match($progress->status) {
                                    'accepted' => 'bg-success text-white',
                                    'rejected' => 'bg-danger text-white',
                                    default => 'bg-secondary text-white',
                                };
                            @endphp

                            <li class="list-group-item p-3">

                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong class="fs-6">{{ $progress->title }}</strong>
                                        <p class="mb-1 text-muted small">{{ $progress->description }}</p>

                                        <span class="badge {{ $badgeClass }} px-3 py-2">
                                            {{ ucfirst($progress->status) }}
                                        </span>

                                        {{-- File --}}
                                        @if($progress->file_path)
                                            <div class="mt-2">
                                                <small class="text-muted">
                                                    File: 
                                                    <a href="{{ asset('storage/' . $progress->file_path) }}" target="_blank" class="text-decoration-underline">
                                                        {{ basename($progress->file_path) }}
                                                    </a>
                                                </small>
                                            </div>
                                        @endif

                                        {{-- Tanggal --}}
                                        <small class="text-muted d-block mt-1">
                                            Diunggah pada: {{ $progress->created_at->format('d M Y H:i') }}
                                        </small>
                                    </div>
                                </div>

                            </li>
                        @endforeach
                    </ul>

                @endif
            </div>
        </div>

    @empty
        <div class="alert alert-warning">
            Anda belum tergabung dalam proyek manapun.
        </div>
    @endforelse

</div>
@endsection