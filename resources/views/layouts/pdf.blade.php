@extends('layouts.pdf')

@section('title', 'Laporan Perkembangan Siswa')

@section('content')
<div class="header">
    <h1>LAPORAN PERKEMBANGAN SISWA</h1>
    <p>TKIT Khaleefa El Rahman</p>
</div>

<div class="info-section">
    <div class="info-row">
        <span class="info-label">Nama Siswa</span>
        <span class="info-value">: {{ $catatan->siswa->nama_siswa }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Kelas</span>
        <span class="info-value">: {{ $catatan->siswa->kelas->nama_kelas }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Semester</span>
        <span class="info-value">: {{ $catatan->semester }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Tahun Ajaran</span>
        <span class="info-value">: {{ $catatan->tahun_ajaran }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Tanggal Pencatatan</span>
        <span class="info-value">: {{ \Carbon\Carbon::parse($catatan->tanggal_catat)->format('d F Y') }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Guru Pencatat</span>
        <span class="info-value">: {{ $catatan->user->nama_user }}</span>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 30%;">Aspek Penilaian</th>
            <th style="width: 65%;">Deskripsi Perkembangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($catatan->detailCatatan as $index => $detail)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td style="font-weight: bold;">{{ $detail->kategori->nama_kategori }}</td>
            <td style="text-align: justify;">{{ $detail->deskripsi }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="signature">
    <p>Bandung, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
    <p style="margin-top: 10px;">Guru Pencatat,</p>
    <div style="height: 60px;"></div>
    <div class="signature-line">
        <strong>{{ $catatan->user->nama_user }}</strong>
    </div>
</div>

<div class="footer">
    <p>Dokumen ini dibuat secara otomatis oleh Sistem Laskar Cilik</p>
    <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y, H:i:s') }} WIB</p>
</div>
@endsection


<!-- ===================================== -->
<!-- FILE: resources/views/guru/catatan/index.blade.php -->
<!-- Sama dengan dashboard, jadi bisa dihapus atau di-redirect -->
<!-- ===================================== -->
@extends('layouts.guru')

@section('title', 'Daftar Catatan')
@section('page-title', 'Daftar Catatan Perkembangan')

@section('content')
<!-- Controls -->
<div class="controls">
    <a href="{{ route('guru.catatan.create') }}" class="add-button">
        ➕ Tambah Catatan
    </a>

    <div class="filter-section">
        <form method="GET" action="{{ route('guru.catatan.index') }}">
            <input 
                type="date" 
                name="start_date" 
                class="date-input" 
                value="{{ request('start_date') }}"
            >
            <span>-</span>
            <input 
                type="date" 
                name="end_date" 
                class="date-input" 
                value="{{ request('end_date') }}"
            >
            <button type="submit" class="filter-button">
                <span>🔍</span> Filter
            </button>
            
            @if(request()->hasAny(['search', 'start_date', 'end_date']))
                <a href="{{ route('guru.catatan.index') }}" class="clear-filter-button">
                    Clear Filter
                </a>
            @endif

            <input 
                type="text" 
                name="search" 
                class="search-input" 
                placeholder="🔍 Cari nama siswa..." 
                value="{{ request('search') }}"
            >
        </form>
    </div>
</div>

<!-- Table -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Semester</th>
                <th>Tahun Ajaran</th>
                <th>Tanggal Pencatatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($catatan as $index => $c)
            <tr>
                <td>{{ $catatan->firstItem() + $index }}</td>
                <td>{{ $c->siswa->nama_siswa }}</td>
                <td>{{ $c->siswa->kelas->nama_kelas }}</td>
                <td>{{ $c->semester }}</td>
                <td>{{ $c->tahun_ajaran }}</td>
                <td>{{ \Carbon\Carbon::parse($c->tanggal_catat)->format('d-m-Y') }}</td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('guru.catatan.show', $c->id_catatan) }}" class="btn btn-detail">
                            ⓘ Detail
                        </a>
                        <a href="{{ route('guru.catatan.edit', $c->id_catatan) }}" class="btn btn-edit">
                            ✏️ Edit
                        </a>
                        <button
                            class="btn btn-delete"
                            data-url="{{ route('guru.catatan.destroy', $c->id_catatan) }}"
                            data-name="{{ $c->siswa->nama_siswa }}">
                            🗑️ Hapus
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 30px; color: #999;">
                    Belum ada catatan yang dibuat
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="pagination">
    {{ $catatan->links() }}
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(url, nama) {
    if (confirm(`Apakah Anda yakin ingin menghapus catatan untuk "${nama}"?`)) {
        fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Gagal menghapus: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan: ' + error);
        });
    }
}
</script>
@endpush