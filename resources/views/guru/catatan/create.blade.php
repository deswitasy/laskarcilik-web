@extends('layouts.guru')

@section('title', 'Tambah Catatan')
@section('page-title', 'Tambah Catatan Perkembangan Siswa')

@section('content')
<form action="{{ route('guru.catatan.store') }}" method="POST" class="form-container" id="studentForm">
    @csrf

    <div class="form-group">
        <label for="id_siswa">Nama Lengkap <span class="required">*</span></label>
        <select id="id_siswa" name="id_siswa" required>
            <option value="">Pilih Siswa</option>
            @foreach($siswa as $s)
                <option value="{{ $s->id_siswa }}" 
                    data-kelas="{{ $s->kelas->nama_kelas }}"
                    {{ request('siswa') == $s->id_siswa ? 'selected' : '' }}
                    {{ old('id_siswa') == $s->id_siswa ? 'selected' : '' }}>
                    {{ $s->nama_siswa }} - Kelas {{ $s->kelas->nama_kelas }}
                </option>
            @endforeach
        </select>
        @error('id_siswa')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="kelas_display">Kelas</label>
            <input type="text" id="kelas_display" value="" readonly>
        </div>
        <div class="form-group">
            <label for="semester">Semester <span class="required">*</span></label>
            <input type="number" id="semester" name="semester" value="{{ old('semester', 1) }}" min="1" max="2" required>
            @error('semester')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="form-group">
        <label for="tahun_ajaran">Tahun Ajaran <span class="required">*</span></label>
        <input type="text" id="tahun_ajaran" name="tahun_ajaran" value="{{ old('tahun_ajaran', '2024/2025') }}" required placeholder="2024/2025">
        @error('tahun_ajaran')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    @foreach($kategori as $kat)
        @php
            $fieldName = strtolower(str_replace(['Nilai ', ' dan Budi Pekerti'], ['', ''], $kat->nama_kategori));
            $fieldName = str_replace(' ', '', $fieldName);
        @endphp
        <div class="form-group-pair">
            <div class="form-group">
                <label>{{ $kat->nama_kategori }}</label>
                <textarea 
                    name="deskripsi_{{ $fieldName }}" 
                    rows="3" 
                    placeholder="Deskripsi {{ strtolower($kat->nama_kategori) }}..."
                >{{ old('deskripsi_' . $fieldName) }}</textarea>
            </div>
        </div>
    @endforeach

    <div class="form-actions">
        <a href="{{ route('guru.catatan.index') }}" class="btn-cancel">Batal</a>
        <button type="submit" class="btn-submit"> Simpan</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
// Auto fill kelas based on siswa selection
document.getElementById('id_siswa').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const kelas = selectedOption.getAttribute('data-kelas');
    document.getElementById('kelas_display').value = kelas || '';
});

// Trigger on page load if siswa already selected
window.addEventListener('DOMContentLoaded', function() {
    const siswaSelect = document.getElementById('id_siswa');
    if (siswaSelect.value) {
        siswaSelect.dispatchEvent(new Event('change'));
    }
});

// Format tahun ajaran
document.getElementById('tahun_ajaran').addEventListener('blur', function() {
    let val = this.value.replace(/\D/g, '');
    if (val.length >= 4) {
        const y1 = val.substring(0, 4);
        const y2 = val.length >= 8 ? val.substring(4, 8) : parseInt(y1) + 1;
        this.value = `${y1}/${y2}`;
    }
});
</script>
@endpush

@push('styles')
<style>
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.form-group-pair {
    margin-bottom: 20px;
}
.required {
    color: red;
}
.error-message {
    color: red;
    font-size: 12px;
    display: block;
    margin-top: 5px;
}
.btn-cancel {
    padding: 10px 20px;
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}
.btn-cancel:hover {
    background: #5a6268;
}
</style>
@endpush