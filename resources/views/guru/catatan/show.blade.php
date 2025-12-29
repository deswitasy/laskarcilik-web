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
                <p><strong>Nama</strong>: <span>{{ $catatan->siswa->nama_siswa }}</span></p>
                <p><strong>Kelas</strong>: <span>{{ $catatan->siswa->kelas->nama_kelas }}</span></p>
                <p><strong>Semester</strong>: <span>{{ $catatan->semester }}</span></p>
                <p><strong>Tahun Ajaran</strong>: <span>{{ $catatan->tahun_ajaran }}</span></p>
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
            @if($catatan->foto && $catatan->foto->count() > 0)
                <hr>
                <div class="baris-data">
                    <p><strong>Lampiran Gambar</strong></p>
                    <div class="lampiran-container">
                        @foreach($catatan->foto as $foto)
                            <div class="lampiran-item">
                                <img src="{{ asset('storage/' . $foto->file_path) }}" alt="{{ $foto->file_name }}">
                                <p class="lampiran-filename">{{ $foto->file_name }}</p>
                                @if($foto->keterangan)
                                    <small class="lampiran-keterangan">{{ $foto->keterangan }}</small>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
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
    transition: background 0.3s;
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

/* Lampiran Gambar Styles */
.lampiran-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 15px;
}

.lampiran-item {
    border: 2px solid #ddd;
    border-radius: 8px;
    padding: 10px;
    background: white;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.lampiran-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.lampiran-item img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 5px;
    cursor: pointer;
}

.lampiran-filename {
    margin: 10px 0 5px 0;
    font-size: 13px;
    color: #333;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.lampiran-keterangan {
    display: block;
    font-size: 12px;
    color: #666;
    font-style: italic;
}

/* Responsive */
@media (max-width: 768px) {
    .lampiran-container {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    }
    
    .lampiran-item img {
        height: 150px;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Lightbox untuk gambar (klik gambar untuk perbesar)
document.querySelectorAll('.lampiran-item img').forEach(img => {
    img.addEventListener('click', function() {
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            cursor: pointer;
        `;
        
        const modalImg = document.createElement('img');
        modalImg.src = this.src;
        modalImg.style.cssText = 'max-width: 90%; max-height: 90%; border-radius: 10px;';
        
        modal.appendChild(modalImg);
        document.body.appendChild(modal);
        
        modal.addEventListener('click', function() {
            document.body.removeChild(modal);
        });
    });
});
</script>
@endpush