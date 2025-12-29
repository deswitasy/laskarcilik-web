@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Admin')

@section('content')
<!-- Statistics Cards -->
<div class="dashboard-cards">
    <div class="card">
        <div class="card-icon">👨‍🏫</div>
        <div class="card-content">
            <h3>Total Guru</h3>
            <p class="card-number">{{ \App\Models\User::where('hak_akses', 'guru')->count() }}</p>
            <small class="card-change">+0% (30 hari)</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon">👨‍🎓</div>
        <div class="card-content">
            <h3>Total Siswa</h3>
            <p class="card-number">{{ \App\Models\Siswa::count() }}</p>
            <small class="card-change">+2% (semester lalu)</small>
        </div>
    </div>


</div>

<!-- Charts Section -->
<div class="charts-section">
    <div class="chart-container-large">
        <div class="chart-card">
            <h3>Catatan Mingguan</h3>
            <canvas id="chartCatatanMingguan"></canvas>
        </div>
    </div>

    <div class="chart-container-large">
        <div class="chart-card">
            <h3>Perkembangan Jumlah Siswa</h3>
            <canvas id="chartPerkembanganSiswa"></canvas>
        </div>
    </div>
</div>

<!-- Gender Distribution -->
<div class="charts-section">
    <div class="chart-container-small">
        <div class="chart-card">
            <h3>Siswa</h3>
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

    <div class="chart-container-small">
        <div class="chart-card">
            <h3>Distribusi per Kelas</h3>
            <canvas id="chartDistribusiKelas"></canvas>
        </div>
    </div>
</div>

<!-- Recent Data Table -->
<div class="recent-section">
    <h2>Data Siswa Terbaru</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Siswa::with('kelas')->latest()->take(5)->get() as $index => $siswa)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $siswa->nama_siswa }}</td>
                    <td>{{ $siswa->kelas->nama_kelas }}</td>
                    <td>{{ $siswa->jenis_kelamin }}</td>
                    <td>
                        <span class="badge badge-{{ $siswa->status_siswa === 'aktif' ? 'success' : 'secondary' }}">
                            {{ ucfirst($siswa->status_siswa) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.siswa.show', $siswa->id_siswa) }}" class="btn btn-detail">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data dari Laravel
const genderData = {
    lakiLaki: {{ \App\Models\Siswa::where('jenis_kelamin', 'Laki-laki')->count() }},
    perempuan: {{ \App\Models\Siswa::where('jenis_kelamin', 'Perempuan')->count() }}
};

// Chart: Catatan Mingguan (Bar Chart)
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


// Chart: Perkembangan Siswa (Line Chart)
const ctxPerkembangan = document.getElementById('chartPerkembanganSiswa').getContext('2d');
new Chart(ctxPerkembangan, {
    type: 'line',
    data: {
        labels: ['2020', '2021', '2022', '2023', '2024'],
        datasets: [{
            label: 'Pertumbuhan Siswa',
            data: [10, 15, 18, 25, 31],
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

// Chart: Gender Distribution (Doughnut)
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
        cutout: '70%',
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Chart: Distribusi Kelas (Pie Chart)
const ctxKelas = document.getElementById('chartDistribusiKelas').getContext('2d');
new Chart(ctxKelas, {
    type: 'pie',
    data: {
        labels: ['Kelas A', 'Kelas B', 'Kelas C'],
        datasets: [{
            data: [15, 12, 8],
            backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56'],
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
.charts-section {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.chart-container-large {
    grid-column: span 1;
}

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

.chart-legend {
    display: flex;
    justify-content: center;
    gap: 30px;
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

.card-change {
    color: #28a745;
    font-size: 12px;
    font-weight: 500;
}

@media (max-width: 768px) {
    .charts-section {
        grid-template-columns: 1fr;
    }
    
    .chart-container-large,
    .chart-container-small {
        grid-column: span 1;
    }
}
</style>
@endpush