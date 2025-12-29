@extends('layouts.guru')

@section('title', 'Edit Catatan')
@section('page-title', 'Edit Catatan Perkembangan Siswa')

@section('content')
<form action="{{ route('guru.catatan.update', $catatan->id_catatan) }}" method="POST" class="form-container">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="id_siswa">Nama Lengkap <span class="required">*</span></label>
        <select id="id_siswa" name="id_siswa" required>
            <option value="">Pilih Siswa</option>
            @foreach($siswa as $s)
                <option value="{{ $s->id_siswa }}" 
                    data-kelas="{{ $s->kelas->nama_kelas }}"
                    {{ old('id_siswa', $catatan->id_siswa) == $s->id_siswa ? 'selected' : '' }}>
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
            <input type="text" id="kelas_display" value="{{ $catatan->siswa->kelas->nama_kelas }}" readonly>
        </div>
        <div class="form-group">
            <label for="semester">Semester <span class="required">*</span></label>
            <input type="number" id="semester" name="semester" value="{{ old('semester', $catatan->semester) }}" min="1" max="2" required>
        </div>
    </div>

    <div class="form-group">
        <label for="tahun_ajaran">Tahun Ajaran <span class="required">*</span></label>
        <input type="text" id="tahun_ajaran" name="tahun_ajaran" value="{{ old('tahun_ajaran', $catatan->tahun_ajaran) }}" required>
    </div>

    @foreach($kategori as $kat)
        @php
            $fieldName = strtolower(str_replace(['Nilai ', ' dan Budi Pekerti'], ['', ''], $kat->nama_kategori));
            $fieldName = str_replace(' ', '', $fieldName);
            
            // Cari detail catatan untuk kategori ini
            $detail = $catatan->detailCatatan->firstWhere('id_kategori', $kat->id_kategori);
        @endphp
        <div class="form-group-pair">
            <div class="form-group">
                <label>{{ $kat->nama_kategori }}</label>
                <textarea 
                    name="deskripsi_{{ $fieldName }}" 
                    rows="3" 
                    placeholder="Deskripsi {{ strtolower($kat->nama_kategori) }}..."
                >{{ old('deskripsi_' . $fieldName, $detail ? $detail->deskripsi : '') }}</textarea>
            </div>
        </div>
    @endforeach

    <div class="form-actions">
        <a href="{{ route('guru.catatan.index') }}" class="btn-cancel">Batal</a>
        <button type="submit" class="btn-submit"> Update</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('id_siswa').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const kelas = selectedOption.getAttribute('data-kelas');
    document.getElementById('kelas_display').value = kelas || '';
});
</script>
@endpush