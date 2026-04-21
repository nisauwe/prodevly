@extends('staff.layouts.app')

@section('title', 'Detail Proyek')

@section('content')

<h1>{{ $project->title }}</h1>

<p><strong>Manager:</strong> {{ $manager ? $manager->name : 'Belum ditentukan' }}</p>

<form action="{{ route('leader.project.assignJob', $project->id) }}" method="POST">
    @csrf
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Anggota</th>
                <th>Jobdesk Saat Ini</th>
                <th>Berikan Jobdesk</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $member)
                <tr>
                    <td>{{ $member->name }}</td>

                    @if($member->id === auth()->id())
                        <!-- Ketua tim -->
                        <td>KETUA TIM</td>
                        <td>-</td>
                    @elseif($member->pivot->jobdesk)
                        <!-- Jobdesk sudah diberikan, tampilkan tanpa input -->
                        <td>{{ $member->pivot->jobdesk }}</td>
                        <td>-</td>
                    @else
                        <!-- Jobdesk belum diberikan, tampilkan input -->
                        <td>-</td>
                        <td>
                            <input type="text" name="jobs[{{ $member->id }}]" class="form-control"
                                placeholder="Masukkan jobdesk">
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Tombol hanya muncul jika ada anggota yang belum punya jobdesk --}}
    @php
        $hasEmptyJobdesk = $members->filter(function($member){
            return $member->id !== auth()->id() && !$member->pivot->jobdesk;
        })->count() > 0;
    @endphp

    @if($hasEmptyJobdesk)
        <button type="submit" class="btn btn-primary">Simpan Jobdesk</button>
    @endif
</form>

<a href="{{ route('leader.project.progress', $project->id) }}" class="btn btn-info mb-3">
    Cek Status
</a>


@endsection
