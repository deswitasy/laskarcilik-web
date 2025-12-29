@extends('layouts.guru')

@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard Guru')

@section('content')
<!-- Statistics Cards -->
<div class="dashboard-cards">
    <div class="card">
        <div class="card-icon">📋</div>
        <div class="card-content">
            <h3>Total Catatan Saya</h3>
            <p class="card-number">{{ \App\Models\CatatanPerkembangan::where('id_user', Auth::id())->count() }}</p>
            <small class="card-change">Semua catatan yang dibuat</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon">👨‍🎓</div>
        <div class="card-content">
            <h3>Siswa Aktif</h3>
            <p class="card-number">{{ \App\Models\Siswa::where('status_siswa', 'aktif')->count() }}</p>
            <small class="card-change">Total siswa aktif</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon">📝</div>
        <div class="card-content">
            <h3>Catatan Bulan Ini</h3>
            <p class="card-number">{{ \App\Models\CatatanPerkembangan::where('id_user', Auth::id())->whereMonth('tanggal_catat', now()->month)->count() }}</p>
            <small class="card-change">{{ now()->format('F Y') }}</small>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="charts-section">
    <!-- Catatan Mingguan -->
    <div class="chart-container-large">
        <div class="chart-card">
            <h3>Catatan Mingguan</h3>
            <canvas id="chartCatatanMingguan"></canvas>
        </div>
    </div>

    <!-- Perkembangan Jumlah Siswa -->
    <div class="chart-container-large">
        <div class="chart-card">
            <h3>Perkembangan Jumlah Siswa</h3>
            <canvas id="chartPerkembanganSiswa"></canvas>
        </div>
    </div>
</div>

<!-- Gender & Kategori Charts -->
<div class="charts-section">
    <!-- Gender Distribution -->
    <div class="chart-container-small">
        <div class="chart-card">
            <h3>Distribusi Gender Siswa</h3>
            <canvas id="chartGenderSiswa"></canvas>
            <div class="chart-legend">
                @php
                    $lakiLaki = \App\Models\Siswa::where('jenis_kelamin', 'Laki-laki')->count();
                    $perempuan = \App\Models\Siswa::where('jenis_kelamin', 'Perempuan')->count();
                    $total = $lakiLaki + $perempuan;
                    $persenLaki = $total > 0 ? round(($lakiLaki / $total) * 100) : 0;
                    $persenPerempuan = $total > 0 ? round(($perempuan / $total) * 100) : 0;
                @endphp
                <div class="legend-item">
                    <span class="legend-color" style="background: #36A2EB;"></span>
                    <span>{{ $persenLaki }}% Laki-laki</span>
                </div>
                <div class="legend-item">
                    <span class="legend-color" style="background: #FF6384;"></span>
                    <span>{{ $persenPerempuan }}% Perempuan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Catatan per Kategori -->
    <div class="chart-container-small">
        <div class="chart-card">
            <h3>Catatan per Aspek Penilaian</h3>
            <canvas id="chartKategori"></canvas>
        </div>
    </div>
</div>

<!-- Catatan Terbaru Saya -->
<div class="recent-section">
    <div class="section-header">
        <h2>Catatan Terbaru Saya</h2>
        <a href="{{ route('guru.catatan.create') }}" class="btn-add-small">
            ➕ Tambah Catatan
        </a>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Semester</th>
                    <th>Tahun Ajaran</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\CatatanPerkembangan::with('siswa.kelas')->where('id_user', Auth::id())->latest()->take(5)->get() as $index => $catatan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $catatan->siswa->nama_siswa }}</td>
                    <td>{{ $catatan->siswa->kelas->nama_kelas }}</td>
                    <td>{{ $catatan->semester }}</td>
                    <td>{{ $catatan->tahun_ajaran }}</td>
                    <td>{{ \Carbon\Carbon::parse($catatan->tanggal_catat)->format('d-m-Y') }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('guru.catatan.show', $catatan->id_catatan) }}" class="btn btn-detail">
                                ⓘ Detail
                            </a>
                            <a href="{{ route('guru.catatan.edit', $catatan->id_catatan) }}" class="btn btn-edit">
                                ✏️ Edit
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: #999;">
                        Belum ada catatan. <a href="{{ route('guru.catatan.create') }}" style="color: #275CB4;">Buat catatan pertama</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(\App\Models\CatatanPerkembangan::where('id_user', Auth::id())->count() > 5)
    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ route('guru.catatan.index') }}" class="btn-view-all">
            Lihat Semua Catatan →
        </a>
    </div>
    @endif
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <h2>Akses Cepat</h2>
    <div class="action-cards">
        <a href="{{ route('guru.catatan.create') }}" class="action-card">
            <div class="action-icon">📝</div>
            <h3>Buat Catatan Baru</h3>
            <p>Tambah catatan perkembangan siswa</p>
        </a>

        <a href="{{ route('guru.siswa.index') }}" class="action-card">
            <div class="action-icon">👨‍🎓</div>
            <h3>Lihat Daftar Siswa</h3>
            <p>Lihat semua siswa aktif</p>
        </a>

        <a href="{{ route('guru.catatan.index') }}" class="action-card">
            <div class="action-icon">📋</div>
            <h3>Semua Catatan</h3>
            <p>Lihat semua catatan yang dibuat</p>
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// ===== DATA DARI LARAVEL =====
const genderData = {
    lakiLaki: {{ \App\Models\Siswa::where('jenis_kelamin', 'Laki-laki')->count() }},
    perempuan: {{ \App\Models\Siswa::where('jenis_kelamin', 'Perempuan')->count() }}
};

// Data untuk kategori (bisa diganti dengan data real dari database)
const kategoriData = {
    agama: {{ \App\Models\DetailCatatan::whereHas('catatanPerkembangan', function($q) { $q->where('id_user', Auth::id()); })->where('id_kategori', 1)->count() }},
    jatidiri: {{ \App\Models\DetailCatatan::whereHas('catatanPerkembangan', function($q) { $q->where('id_user', Auth::id()); })->where('id_kategori', 2)->count() }},
    stem: {{ \App\Models\DetailCatatan::whereHas('catatanPerkembangan', function($q) { $q->where('id_user', Auth::id()); })->where('id_kategori', 3)->count() }},
    pancasila: {{ \App\Models\DetailCatatan::whereHas('catatanPerkembangan', function($q) { $q->where('id_user', Auth::id()); })->where('id_kategori', 4)->count() }}
};

// ===== CHART 1: CATATAN MINGGUAN (BAR) =====
const ctxMingguan = document
    .getElementById('chartCatatanMingguan')
    .getContext('2d');

new Chart(ctxMingguan, {
    type: 'bar',
    data: {
        labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum'],
        datasets: [{
            data: [3, 6, 2, 4, 5],
            backgroundColor: '#36A2EB',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});


// ===== CHART 2: PERKEMBANGAN SISWA (LINE) =====
const ctxPerkembangan = document.getElementById('chartPerkembanganSiswa').getContext('2d');
new Chart(ctxPerkembangan, {
    type: 'line',
    data: {
        labels: ['2020', '2021', '2022', '2023', '2024'],
        datasets: [{
            label: 'Pertumbuhan Siswa',
            data: [10, 15, 18, 25, 31], // Data dummy
            borderColor: '#36A2EB',
            backgroundColor: 'rgba(54, 162, 235, 0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#36A2EB',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 5
                }
            }
        }
    }
});

// ===== CHART 3: GENDER DISTRIBUTION (DOUGHNUT) =====
const ctxGender = document.getElementById('chartGenderSiswa').getContext('2d');
new Chart(ctxGender, {
    type: 'doughnut',
    data: {
        labels: ['Laki-laki', 'Perempuan'],
        datasets: [{
            data: [genderData.lakiLaki, genderData.perempuan],
            backgroundColor: ['#36A2EB', '#FF6384'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed || 0;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percent = total > 0 ? Math.round((value / total) * 100) : 0;
                        return label + ': ' + value + ' (' + percent + '%)';
                    }
                }
            }
        }
    }
});

// ===== CHART 4: KATEGORI PENILAIAN (PIE) =====
const ctxKategori = document.getElementById('chartKategori').getContext('2d');
new Chart(ctxKategori, {
    type: 'pie',
    data: {
        labels: ['Agama', 'Jati Diri', 'STEM', 'Pancasila'],
        datasets: [{
            data: [
                kategoriData.agama || 0,
                kategoriData.jatidiri || 0,
                kategoriData.stem || 0,
                kategoriData.pancasila || 0
            ],
            backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endpush

@push('styles')
<style>
/* Charts Section */
.charts-section {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.chart-container-large,
.chart-container-small {
    grid-column: span 1;
}

.chart-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.chart-card h3 {
    color: #333;
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: 600;
}

.chart-card canvas {
    max-height: 300px;
}

/* Chart Legend */
.chart-legend {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 20px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}

.legend-color {
    width: 20px;
    height: 20px;
    border-radius: 50%;
}

/* Section Header */
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.btn-add-small {
    background: #28a745;
    color: white;
    padding: 8px 16px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: background 0.3s;
}

.btn-add-small:hover {
    background: #218838;
}

.btn-view-all {
    background: #275CB4;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    display: inline-block;
    transition: background 0.3s;
}

.btn-view-all:hover {
    background: #1a4480;
}

/* Quick Actions */
.quick-actions {
    margin-top: 30px;
}

.quick-actions h2 {
    color: #275CB4;
    margin-bottom: 20px;
    font-size: 20px;
}

.action-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.action-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-decoration: none;
    color: #333;
    transition: transform 0.3s, box-shadow 0.3s;
    text-align: center;
}

.action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.action-icon {
    font-size: 50px;
    margin-bottom: 15px;
}

.action-card h3 {
    color: #275CB4;
    font-size: 18px;
    margin-bottom: 10px;
}

.action-card p {
    color: #666;
    font-size: 14px;
}

.card-change {
    color: #666;
    font-size: 12px;
    font-weight: 500;
}

/* Responsive */
@media (max-width: 768px) {
    .charts-section {
        grid-template-columns: 1fr;
    }
    
    .chart-container-large,
    .chart-container-small {
        grid-column: span 1;
    }

    .action-cards {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush