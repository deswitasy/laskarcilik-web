@extends('layouts.guru')

@section('title', 'Detail Catatan')
@section('page-title', 'Detail Pencatatan')

@section('content')
<div class="halaman-detail">
    <div class="header-dialog">
        <a href="{{ route('guru.catatan.index') }}" class="tombol-kembali">← Kembali</a>
        <h2>Detail Pencatatan</h2>
        <a href="{{ route('guru.catatan.pdf', $catatan->id_catatan) }}" class="tombol-cetak" target="_blank">
            📄 Cetak PDF
        </a>
    </div>

    <div class="isi-dialog">
        <div class="kotak-data">
            <div class="baris-data">
                <p><strong>Nama</strong>: <span id="dataNama">{{ $catatan->siswa->nama_siswa }}</span></p>
                <p><strong>Kelas</strong>: <span id="dataKelas">{{ $catatan->siswa->kelas->nama_kelas }}</span></p>
                <p><strong>Semester</strong>: <span id="dataSemester">{{ $catatan->semester }}</span></p>
                <p><strong>Tahun Ajaran</strong>: <span id="dataTahun">{{ $catatan->tahun_ajaran }}</span></p>
                <p><strong>Tanggal Pencatatan</strong>: <span>{{ \Carbon\Carbon::parse($catatan->tanggal_catat)->format('d F Y') }}</span></p>
                <p><strong>Dicatat Oleh</strong>: <span>{{ $catatan->user->nama_user }}</span></p>
            </div>

            @foreach($catatan->detailCatatan as $detail)
                <hr>
                <div class="baris-data">
                    <p><strong>{{ $detail->kategori->nama_kategori }}</strong></p>
                    <p class="deskripsi-text">{{ $detail->deskripsi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.halaman-detail {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}
.header-dialog {
    background: linear-gradient(135deg, #275CB4 0%, #1a4480 100%);
    color: white;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.header-dialog h2 {
    margin: 0;
    font-size: 20px;
}
.tombol-kembali, .tombol-cetak {
    padding: 10px 20px;
    background: white;
    color: #275CB4;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    font-weight: 600;
}
.tombol-kembali:hover, .tombol-cetak:hover {
    background: #f0f0f0;
}
.isi-dialog {
    padding: 30px;
}
.kotak-data {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 8px;
}
.baris-data {
    margin-bottom: 15px;
}
.baris-data p {
    margin: 8px 0;
    line-height: 1.6;
}
.baris-data strong {
    color: #275CB4;
}
.deskripsi-text {
    margin-top: 10px;
    padding: 15px;
    background: white;
    border-left: 3px solid #275CB4;
    border-radius: 5px;
    line-height: 1.8;
}
hr {
    border: none;
    border-top: 2px solid #ddd;
    margin: 20px 0;
}
</style>
@endpush