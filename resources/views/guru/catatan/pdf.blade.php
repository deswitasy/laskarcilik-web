@extends('layouts.pdf')

@section('title', 'Laporan Perkembangan Siswa')

@section('content')
<div class="container">

    <div class="header">
        <h1>LAPORAN PERKEMBANGAN SISWA</h1>
        <p>TKIT Khaleefa El Rahman</p>
    </div>

    <div class="info-section">
        <div class="info-row"><strong>Nama Siswa</strong>: {{ $catatan->siswa->nama_siswa }}</div>
        <div class="info-row"><strong>Kelas</strong>: {{ $catatan->siswa->kelas->nama_kelas }}</div>
        <div class="info-row"><strong>Semester</strong>: <span class="badge">Semester {{ $catatan->semester }}</span></div>
        <div class="info-row"><strong>Tahun Ajaran</strong>: {{ $catatan->tahun_ajaran }}</div>
        <div class="info-row"><strong>Tanggal</strong>: {{ \Carbon\Carbon::parse($catatan->tanggal_catat)->translatedFormat('d F Y') }}</div>
        <div class="info-row"><strong>Guru</strong>: {{ $catatan->user->nama_user }}</div>
    </div>

    <div class="section-title">PENILAIAN PERKEMBANGAN</div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Aspek Penilaian</th>
                <th width="70%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($catatan->detailCatatan as $detail)
                <tr>
                    <td align="center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $detail->kategori->nama_kategori }}</strong></td>
                    <td class="deskripsi-cell">{{ $detail->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" align="center" style="color:#999;">Tidak ada data penilaian</td>
                </tr>
            @endforelse
        </tbody>
    </table>

   @if($catatan->foto && $catatan->foto->count())
    <div class="page-break"></div>

    @foreach($catatan->foto as $foto)
        <div class="lampiran-wrapper">

            <div class="lampiran-title">
                LAMPIRAN DOKUMENTASI KEGIATAN
            </div>

            <div class="foto-frame">
                <img src="{{ public_path('storage/' . $foto->file_path) }}">

                <div class="foto-nama">
                    {{ basename($foto->file_path) }}
                </div>

                @if($foto->keterangan)
                    <div class="foto-keterangan">
                        {{ $foto->keterangan }}
                    </div>
                @endif
            </div>

        </div>
    @endforeach
@endif

    <div class="signature">
        <div class="signature-box">
            Bandung, {{ now()->translatedFormat('d F Y') }}
        </div>
        <div class="signature-box">
            Guru Pencatat<br><br><br>
            <strong>{{ $catatan->user->nama_user }}</strong>
        </div>
    </div>

    <div class="footer">
        Dicetak pada {{ now()->translatedFormat('d F Y, H:i:s') }} WIB<br>
        <em>Dokumen resmi laporan perkembangan siswa</em>
    </div>

</div>
@endsection
