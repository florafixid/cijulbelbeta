<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi - CarBekasKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #f6f9fc 0%, #eef2f9 100%);
            padding: 20px;
            transition: background 0.3s;
        }
        body.dark-mode {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #e2e8f0;
        }
        .glass-card {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,0.5);
            transition: all 0.25s ease;
        }
        body.dark-mode .glass-card {
            background: rgba(30,41,59,0.75);
            border-color: rgba(255,255,255,0.1);
        }
        .table-glass {
            border-collapse: separate;
            border-spacing: 0 8px;
            width: 100%;
        }
        .table-glass thead th {
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(4px);
            padding: 12px 16px;
            font-weight: 600;
            color: #1e293b;
        }
        body.dark-mode .table-glass thead th {
            background: rgba(51,65,85,0.8);
            color: #e2e8f0;
        }
        .table-glass tbody tr {
            background: rgba(255,255,255,0.5);
            backdrop-filter: blur(4px);
            border-radius: 20px;
            transition: 0.2s;
        }
        .table-glass tbody tr:hover {
            background: rgba(255,255,255,0.85);
            transform: scale(1.01);
        }
        body.dark-mode .table-glass tbody tr {
            background: rgba(51,65,85,0.5);
        }
        body.dark-mode .table-glass tbody tr:hover {
            background: rgba(51,65,85,0.9);
        }
        .table-glass td {
            padding: 12px 16px;
            vertical-align: middle;
            border: none;
        }
        .badge-status {
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-pending { background: #fed7aa; color: #9b2c1d; }
        .badge-diproses { background: #bfdbfe; color: #1e40af; }
        .badge-selesai { background: #d1fae5; color: #065f46; }
        .badge-batal { background: #fee2e2; color: #991b1b; }
        body.dark-mode .badge-pending { background: #78350f; color: #fed7aa; }
        body.dark-mode .badge-diproses { background: #1e3a8a; color: #bfdbfe; }
        body.dark-mode .badge-selesai { background: #14532d; color: #bbf7d0; }
        body.dark-mode .badge-batal { background: #7f1d1d; color: #fecaca; }
        .btn-glass {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 40px;
            padding: 6px 16px;
            font-weight: 500;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        .btn-outline-glass {
            background: transparent;
            border: 1px solid rgba(79,70,229,0.5);
            border-radius: 40px;
            padding: 6px 16px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-outline-glass:hover {
            background: #4f46e5;
            color: white;
        }
        .alert-glass {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(8px);
            border-radius: 20px;
        }
        code {
            background: rgba(0,0,0,0.05);
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.85rem;
        }
        body.dark-mode code {
            background: rgba(255,255,255,0.1);
            color: #a5b4fc;
        }
    </style>
</head>
<body>
<div class="container-fluid px-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
        <h2 class="fw-bold" style="background: linear-gradient(135deg,#1f2b7a,#7c3aed); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
            <i class="fas fa-file-invoice-dollar me-2"></i>Data Transaksi
        </h2>
        <div>
            <button id="themeToggle" class="btn btn-sm rounded-circle bg-white bg-opacity-50 shadow-sm me-2" style="width:38px; height:38px;">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <a href="<?= site_url('transaksi/tambah') ?>" class="btn-glass"><i class="fas fa-plus me-1"></i> Buat Transaksi</a>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-glass alert-success d-flex align-items-center mb-3"><i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-glass alert-danger d-flex align-items-center mb-3"><i class="fas fa-exclamation-triangle me-2"></i> <?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <div class="glass-card p-4">
        <div class="table-responsive">
            <table class="table-glass dataTable" id="tableTransaksi">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Mobil</th>
                        <th>Pembeli</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($transaksi): $no=1; foreach($transaksi as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><code><?= $t->id_pemesanan ?></code></td>
                        <td class="fw-semibold"><?= htmlspecialchars($t->merk . ' ' . $t->tipe) ?> (<?= $t->tahun ?? '-' ?>)</td>
                        <td><?= htmlspecialchars($t->nama_pembeli) ?></td>
                        <td><?= date('d-m-Y', strtotime($t->tanggal)) ?></td>
                        <td>
                            <span class="badge-status 
                                <?= $t->status=='Pending'?'badge-pending':($t->status=='Diproses'?'badge-diproses':($t->status=='Selesai'?'badge-selesai':'badge-batal')) ?>">
                                <?= $t->status ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= site_url('transaksi/detail/' . $t->id_pemesanan) ?>" class="btn-outline-glass me-1"><i class="fas fa-eye"></i></a>
                            <a href="<?= site_url('transaksi/hapus/' . $t->id_pemesanan) ?>" class="btn-outline-glass" onclick="return confirm('Hapus transaksi ini?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="7" class="text-center">Belum ada transaksi</td></td>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Dark mode toggle
const themeToggle = document.getElementById('themeToggle');
const themeIcon = document.getElementById('themeIcon');
if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
    themeIcon.classList.remove('fa-moon');
    themeIcon.classList.add('fa-sun');
} else {
    themeIcon.classList.remove('fa-sun');
    themeIcon.classList.add('fa-moon');
}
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
});
</script>
</body>
</html>