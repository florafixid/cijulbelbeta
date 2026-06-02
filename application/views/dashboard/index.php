<div class="container-fluid px-4">
    <!-- Header dengan gaya modern + tombol dark mode -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pt-2">
        <h1 class="h3 fw-bold" style="background: linear-gradient(135deg, #1f2b7a, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard CarBekasKu
        </h1>
        <div class="d-flex align-items-center gap-2">
            <div class="text-muted bg-white bg-opacity-50 px-3 py-2 rounded-4 shadow-sm">
                <i class="fas fa-calendar-alt me-1"></i> <?= date('d F Y') ?>
            </div>
            <button id="themeToggle" class="btn btn-sm rounded-circle bg-white bg-opacity-50 shadow-sm" style="width: 38px; height: 38px;">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="glass-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase small fw-semibold text-primary mb-1">Total Mobil</div>
                        <div class="h2 fw-bold mb-0"><?= $total_mobil ?></div>
                        <small class="text-success"><i class="fas fa-arrow-up me-1"></i>+2</small>
                    </div>
                    <div class="stat-icon"><i class="fas fa-car fa-2x"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="glass-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase small fw-semibold text-success mb-1">Mobil Tersedia</div>
                        <div class="h2 fw-bold mb-0"><?= $total_tersedia ?></div>
                        <small class="text-muted"><i class="fas fa-check-circle me-1"></i>Stok aman</small>
                    </div>
                    <div class="stat-icon"><i class="fas fa-check-circle fa-2x"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="glass-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase small fw-semibold text-info mb-1">Total Transaksi</div>
                        <div class="h2 fw-bold mb-0"><?= $total_transaksi ?></div>
                        <small class="text-warning"><i class="fas fa-clock me-1"></i>+1 minggu</small>
                    </div>
                    <div class="stat-icon"><i class="fas fa-file-invoice-dollar fa-2x"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="glass-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase small fw-semibold text-danger mb-1">Mobil Terjual</div>
                        <div class="h2 fw-bold mb-0"><?= $total_terjual ?></div>
                        <small class="text-danger"><i class="fas fa-chart-line me-1"></i>+50%</small>
                    </div>
                    <div class="stat-icon"><i class="fas fa-handshake fa-2x"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dua Grafik -->
    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-semibold mb-3"><i class="fas fa-chart-bar me-2"></i> Distribusi Mobil per Merk</h5>
                <canvas id="chartMerek" height="250"></canvas>
                <div class="text-center text-muted small mt-3">Berdasarkan data mobil terdaftar</div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-semibold mb-3"><i class="fas fa-chart-line me-2"></i> Tren Penjualan per Bulan</h5>
                <canvas id="chartPenjualan" height="250"></canvas>
                <div class="text-center text-muted small mt-3">Jumlah mobil terjual (tahun ini)</div>
            </div>
        </div>
    </div>

    <!-- Ringkasan + Tabel Mobil Terbaru -->
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-semibold mb-3"><i class="fas fa-chart-pie me-2"></i> Ringkasan</h5>
                <div class="mb-3">
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                        <span>Total Penjual / Dealer</span>
                        <span class="fw-bold"><?= $total_penjual ?></span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                        <span>Total Pembeli Terdaftar</span>
                        <span class="fw-bold"><?= $total_pembeli ?></span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                        <span>Mobil Tersedia</span>
                        <span class="badge-status bg-success"><?= $total_tersedia ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Mobil Terjual</span>
                        <span class="badge-status bg-danger"><?= $total_terjual ?></span>
                    </div>
                </div>
                <hr>
                <div class="text-center small text-muted">
                    <i class="fas fa-sync-alt me-1"></i> Update realtime
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="glass-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                    <h5 class="fw-semibold mb-2 mb-sm-0"><i class="fas fa-car me-2"></i> Mobil Terbaru</h5>
                    <a href="<?= site_url('mobil') ?>" class="btn btn-sm btn-primary rounded-pill px-4">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Merk</th><th>Tipe</th><th>Tahun</th><th>Harga</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php if ($mobil_terbaru): foreach ($mobil_terbaru as $m): ?>
                            <tr>
                                <td class="fw-semibold"><?= $m->merk ?></td>
                                <td><?= $m->tipe ?></td>
                                <td><?= $m->tahun ?></td>
                                <td>Rp <?= number_format($m->harga, 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($m->status == 'Tersedia'): ?>
                                        <span class="badge-status bg-success">Tersedia</span>
                                    <?php elseif ($m->status == 'Terjual'): ?>
                                        <span class="badge-status bg-danger">Terjual</span>
                                    <?php else: ?>
                                        <span class="badge-status bg-warning"><?= $m->status ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="5" class="text-center text-muted">Belum ada data mobil</td><td style="display:none;"></td><td style="display:none;"></td><td style="display:none;"></td><td style="display:none;"></td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Font & Base */
    body {
        background: linear-gradient(135deg, #f6f9fc 0%, #eef2f9 100%);
        font-family: 'Inter', 'Segoe UI', sans-serif;
        transition: background 0.3s, color 0.2s;
    }
    /* Dark Mode Body */
    body.dark-mode {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #e2e8f0;
    }
    body.dark-mode .text-muted {
        color: #94a3b8 !important;
    }
    body.dark-mode .bg-white.bg-opacity-50 {
        background-color: rgba(30, 41, 59, 0.5) !important;
        color: #cbd5e1;
    }
    /* Glassmorphism Card */
    .glass-card {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(12px);
        border-radius: 28px;
        border: 1px solid rgba(255,255,255,0.5);
        box-shadow: 0 8px 20px rgba(0,0,0,0.03), 0 2px 4px rgba(0,0,0,0.02);
        transition: all 0.25s ease;
    }
    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 30px -12px rgba(0,0,0,0.15);
        background: rgba(255,255,255,0.85);
    }
    body.dark-mode .glass-card {
        background: rgba(30, 41, 59, 0.75);
        border-color: rgba(255,255,255,0.1);
    }
    body.dark-mode .glass-card:hover {
        background: rgba(30, 41, 59, 0.9);
    }
    /* Icon Stat */
    .stat-icon {
        width: 54px;
        height: 54px;
        background: rgba(255,255,255,0.6);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4f46e5;
    }
    body.dark-mode .stat-icon {
        background: rgba(255,255,255,0.1);
        color: #a5b4fc;
    }
    /* Badge Status Modern */
    .badge-status {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 40px;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    .badge-status.bg-success {
        background: #d1fae5 !important;
        color: #065f46;
    }
    .badge-status.bg-danger {
        background: #fee2e2 !important;
        color: #991b1b;
    }
    .badge-status.bg-warning {
        background: #fed7aa !important;
        color: #9b2c1d;
    }
    body.dark-mode .badge-status.bg-success {
        background: #14532d !important;
        color: #bbf7d0;
    }
    body.dark-mode .badge-status.bg-danger {
        background: #7f1d1d !important;
        color: #fecaca;
    }
    body.dark-mode .badge-status.bg-warning {
        background: #78350f !important;
        color: #fed7aa;
    }
    /* Tabel */
    .table-hover tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.05);
        transition: 0.2s;
    }
    body.dark-mode .table-hover tbody tr:hover {
        background-color: rgba(165, 180, 252, 0.1);
    }
    .table-light th {
        font-weight: 600;
        border-bottom: 2px solid #e2e8f0;
    }
    body.dark-mode .table-light th {
        background-color: #334155;
        color: #e2e8f0;
        border-color: #475569;
    }
    body.dark-mode .table {
        color: #cbd5e1;
    }
    body.dark-mode hr {
        border-color: #475569;
    }
    /* Responsive */
    @media (max-width: 768px) {
        .glass-card { padding: 1.25rem !important; }
        .h2 { font-size: 1.8rem; }
    }
</style>

<!-- CDN yang diperlukan -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Grafik Batang (Merk)
const ctxBar = document.getElementById('chartMerek').getContext('2d');
let barChart = new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: <?= $chart_label ?>,
        datasets: [{
            label: 'Jumlah Mobil',
            data: <?= $chart_data ?>,
            backgroundColor: ['#4f46e5', '#06b6d4', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec489a'],
            borderRadius: 12,
            barPercentage: 0.65,
            categoryPercentage: 0.8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 10 } }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: '#e9eef3' }, title: { display: true, text: 'Jumlah Mobil' } },
            x: { grid: { display: false }, title: { display: true, text: 'Merk Mobil' } }
        }
    }
});

// Grafik Garis (Tren Penjualan)
const ctxLine = document.getElementById('chartPenjualan').getContext('2d');
let lineChart = new Chart(ctxLine, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [{
            label: 'Mobil Terjual',
            data: [2, 3, 5, 4, 7, 8, 10, 9, 12, 14, 11, 13],
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79, 70, 229, 0.05)',
            borderWidth: 3,
            pointBackgroundColor: '#4f46e5',
            pointBorderColor: '#fff',
            pointRadius: 5,
            pointHoverRadius: 7,
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            tooltip: { mode: 'index', intersect: false },
            legend: { position: 'top' }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: '#e9eef3' }, title: { display: true, text: 'Jumlah Terjual' } },
            x: { grid: { display: false }, title: { display: true, text: 'Bulan' } }
        }
    }
});

// Dark Mode Toggle (dengan update warna grid grafik opsional)
const themeToggle = document.getElementById('themeToggle');
const themeIcon = document.getElementById('themeIcon');

function updateChartColors() {
    const isDark = document.body.classList.contains('dark-mode');
    const gridColor = isDark ? '#334155' : '#e9eef3';
    const textColor = isDark ? '#cbd5e1' : '#1e293b';
    barChart.options.scales.y.grid.color = gridColor;
    barChart.options.scales.x.title.color = textColor;
    barChart.options.scales.y.title.color = textColor;
    barChart.update();
    lineChart.options.scales.y.grid.color = gridColor;
    lineChart.options.scales.x.title.color = textColor;
    lineChart.options.scales.y.title.color = textColor;
    lineChart.update();
}

if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
    themeIcon.classList.remove('fa-moon');
    themeIcon.classList.add('fa-sun');
} else {
    themeIcon.classList.remove('fa-sun');
    themeIcon.classList.add('fa-moon');
}
updateChartColors();

themeToggle.addEventListener('click', () => {
    if (document.body.classList.contains('dark-mode')) {
        document.body.classList.remove('dark-mode');
        localStorage.setItem('theme', 'light');
        themeIcon.classList.remove('fa-sun');
        themeIcon.classList.add('fa-moon');
    } else {
        document.body.classList.add('dark-mode');
        localStorage.setItem('theme', 'dark');
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
    }
    updateChartColors();
});
</script>