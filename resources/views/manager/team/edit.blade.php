@extends('manager.layouts.app')

@section('title', 'Edit Tim - ' . $team->project->title)

@section('content')
<div class="container">
    <h3>Edit Tim untuk Project</h3>

    <form action="{{ route('manager.team.update', $team->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ========== 1. PROJECT ========== --}}
        <div class="form-group">
            <label>Project</label>
            <input type="text" class="form-control" value="{{ $team->project->title }}" readonly>
        </div>

        {{-- ========== 2. DESKRIPSI PROJECT ========== --}}
        <div class="form-group mt-3">
            <label>Deskripsi Project</label>
            <textarea class="form-control" rows="3" readonly>{{ $team->project->description }}</textarea>
        </div>

        {{-- ========== 3. PILIH ANGGOTA TIM ========== --}}
        <div class="form-group mt-4">
            <label>Anggota Tim (Staff)</label>
            <select name="members[]" id="members" class="form-control" multiple required>
                @foreach ($staff as $s)
                    <option value="{{ $s->id }}"
                        {{ in_array($s->id, $team->members->pluck('id')->toArray()) ? 'selected' : '' }}>
                        {{ $s->name }}
                    </option>
                @endforeach
            </select>
            <small class="form-text text-muted">
                Gunakan Ctrl (Windows) / Cmd (Mac) untuk memilih lebih dari satu anggota.
            </small>
        </div>

        {{-- ========== 4. PILIH KETUA TIM ========== --}}
        <div class="form-group mt-4">
            <label>Ketua Tim</label>
            <select name="leader_id" id="leader-select" class="form-control" required>
                {{-- Diisi otomatis lewat Javascript --}}
            </select>
            <small class="form-text text-muted">
                Ketua tim harus salah satu dari anggota yang dipilih.
            </small>
        </div>


        <button class="btn btn-primary mt-4">Update Tim</button>
        <a href="{{ route('manager.team.show', $team->id) }}" class="btn btn-secondary mt-4">Batal</a>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const memberSelect  = document.getElementById('members');
    const leaderSelect  = document.getElementById('leader-select');
    const currentLeader = "{{ $team->leader_id }}";

    // Buat opsi ketua tim hanya dari anggota yang dipilih
    function updateLeaderOptions() {
        const selectedMembers = Array.from(memberSelect.selectedOptions);

        leaderSelect.innerHTML = '<option value="" disabled>Pilih Ketua Tim (dari anggota yang dipilih)</option>';

        selectedMembers.forEach(opt => {
            const option = document.createElement('option');
            option.value = opt.value;
            option.textContent = opt.textContent;

            // pastikan leader lama otomatis terpilih
            if (opt.value == currentLeader) {
                option.selected = true;
            }

            leaderSelect.appendChild(option);
        });
    }

    // Event listener untuk update ketua tim saat anggota berubah
    memberSelect.addEventListener('change', updateLeaderOptions);

    // Trigger awal
    updateLeaderOptions();
});
</script>
@endpush
