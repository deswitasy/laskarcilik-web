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