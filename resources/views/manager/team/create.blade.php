@extends('manager.layouts.app')

@section('content')
<div class="container">
    <h3>Buat Tim untuk Project</h3>

    <form action="{{ route('manager.team.store') }}" method="POST">
        @csrf

        {{-- ========== 1. PILIH PROJECT ========== --}}
        <div class="form-group">
            <label>Project</label>
            <select name="project_id" id="project-select" class="form-control" required>
                <option value="" disabled selected>Pilih Project</option>
                @foreach ($projects as $p)
                    <option value="{{ $p->id }}" data-description="{{ $p->description }}">
                        {{ $p->title }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- ========== 2. DESKRIPSI PROJECT ========== --}}
        <div class="form-group mt-3">
            <label>Deskripsi Project</label>
            <textarea id="project-description" class="form-control" rows="3" readonly></textarea>
        </div>

        {{-- ========== 3. PILIH ANGGOTA TIM ========== --}}
        <div class="form-group mt-4">
            <label>Tambah Anggota (Staff)</label>
            <select name="members[]" id="members" class="form-control" multiple required>
                @foreach ($staff as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
            <small class="form-text text-muted">
                Gunakan Ctrl (Windows) / Cmd (Mac) untuk memilih lebih dari satu anggota.
            </small>
        </div>

        {{-- ========== 4. PILIH KETUA TIM ========== --}}
        <div class="form-group mt-4">
            <label>Tunjuk Ketua Tim</label>
            <select name="leader_id" id="leader-select" class="form-control" required>
                <option value="" disabled selected>Pilih Ketua Tim (dari anggota yang dipilih)</option>
            </select>
            <small class="form-text text-muted">
                Ketua tim harus salah satu dari anggota yang dipilih.
            </small>
        </div>


        <button class="btn btn-primary mt-4">Simpan Tim</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const projectSelect = document.getElementById('project-select');
    const descTextarea  = document.getElementById('project-description');
    const memberSelect  = document.getElementById('members');
    const leaderSelect  = document.getElementById('leader-select');

    // Update deskripsi project
    function updateDescription() {
        const opt = projectSelect.options[projectSelect.selectedIndex];
        descTextarea.value = opt ? (opt.dataset.description || '') : '';
    }

    // Filter opsi ketua tim hanya dari anggota yang dipilih
    function updateLeaderOptions() {
        const selectedMembers = Array.from(memberSelect.selectedOptions);
        leaderSelect.innerHTML = '<option value="" disabled selected>Pilih Ketua Tim (dari anggota yang dipilih)</option>';

        selectedMembers.forEach(opt => {
            const option = document.createElement('option');
            option.value = opt.value;
            option.textContent = opt.textContent;
            leaderSelect.appendChild(option);
        });
    }

    // Event listeners
    projectSelect.addEventListener('change', updateDescription);
    memberSelect.addEventListener('change', () => {
        updateLeaderOptions();
    });

    // Trigger awal saat halaman pertama kali dibuka
    updateDescription();
    updateLeaderOptions();
});
</script>
@endpush
