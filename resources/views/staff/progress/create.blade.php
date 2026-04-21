@extends('staff.layouts.app')

@section('content')
<div class="container">
    <h3>Upload Progress Proyek</h3>

    <form action="{{ route('staff.progress.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Pilih Project --}}
        <div class="form-group">
            <label for="project_id">Pilih Proyek</label>
            <select name="project_id" id="project_id" class="form-control" required>
                <option value="" disabled selected>-- Pilih Proyek --</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" data-manager="{{ $project->manager->name ?? '-' }}">
                        {{ $project->title }}</option>
                @endforeach
            </select>
        </div>

        {{-- Manager --}}
        <div class="form-group mt-3">
            <label class="form-label">Manager</label>
            <input type="text" id="manager_name" class="form-control" readonly placeholder="Pilih proyek terlebih dahulu" />
        </div>

        {{-- Upload File --}}
        <div class="form-group mt-3">
            <label for="file" class="form-label">Upload File</label>
            <input type="file" name="file" id="file" class="form-control" required
                accept=".pdf,.doc,.docx,.zip,.rar,.png,.jpg,.jpeg" />
            <small class="form-text text-muted">File maksimal 10MB. Format: pdf, doc, zip, gambar, dll.</small>
        </div>

        <button class="btn btn-primary mt-3">Upload</button>
    </form>
</div>

{{-- Script untuk update nama manager sesuai project terpilih --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const projectSelect = document.getElementById('project_id');
        const managerInput = document.getElementById('manager_name');

        projectSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const managerName = selectedOption.getAttribute('data-manager') || '-';
            managerInput.value = managerName;
        });
    });
</script>
@endsection