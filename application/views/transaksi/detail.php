<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi - CarBekasKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            transition: 0.2s;
        }
        body.dark-mode .glass-card {
            background: rgba(30,41,59,0.75);
            border-color: rgba(255,255,255,0.1);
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
            padding: 8px 20px;
            color: white;
            font-weight: 500;
        }
        .btn-glass:hover { transform: scale(1.02); color: white; }
        .btn-outline-glass {
            background: transparent;
            border: 1px solid #4f46e5;
            border-radius: 40px;
            padding: 8px 20px;
            text-decoration: none;
            display: inline-block;
        }
        body.dark-mode .btn-outline-glass {
            border-color: #a5b4fc;
            color: #a5b4fc;
        }
        .form-control-glass {
            background: rgba(255,255,255,0.85);
            border: none;
            border-radius: 20px;
            padding: 10px 18px;
        }
        body.dark-mode .form-control-glass {
            background: rgba(51,65,85,0.8);
            color: #e2e8f0;
        }
        hr { opacity: 0.3; }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
        <h2 class="fw-bold" style="background: linear-gradient(135deg,#1f2b7a,#7c3aed); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
            <i class="fas fa-file-invoice-dollar me-2"></i>Detail Transaksi
        </h2>
        <div>
            <button id="themeToggle" class="btn btn-sm rounded-circle bg-white bg-opacity-50 shadow-sm me-2" style="width:38px; height:38px;">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <a href="<?= site_url('transaksi') ?>" class="btn-outline-glass"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-glass alert-success d-flex align-items-center mb-3"><i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2"></i>Informasi Transaksi</h5>
                <table class="table table-borderless">
                    <tr><th width="40%">Kode Transaksi</th><td><strong><?= $transaksi->id_pemesanan ?></strong></td></tr>
                    <tr><th>Tanggal</th><td><?= date('d-m-Y', strtotime($transaksi->tanggal)) ?></td></tr>
                    <tr><th>Status</th>
                        <td><span class="badge-status <?= $transaksi->status=='Pending'?'badge-pending':($transaksi->status=='Diproses'?'badge-diproses':($transaksi->status=='Selesai'?'badge-selesai':'badge-batal')) ?>"><?= $transaksi->status ?></span></td>
                    </tr>
                </table>
                <hr>
                <form action="<?= site_url('transaksi/update_status') ?>" method="POST">
                    <input type="hidden" name="id_pemesanan" value="<?= $transaksi->id_pemesanan ?>">
                    <label class="fw-semibold">Update Status:</label>
                    <div class="d-flex gap-2 mt-2">
                        <select name="status" class="form-control-glass flex-grow-1">
                            <?php foreach (['Pending','Diproses','Selesai','Batal'] as $s): ?>
                            <option value="<?= $s ?>" <?= $transaksi->status == $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-glass">Update</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-6">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-car me-2"></i>Info Mobil & Pembeli</h5>
                <p><strong>Mobil:</strong> <?= $transaksi->merk . ' ' . $transaksi->tipe ?> (<?= $transaksi->tahun ?? '-' ?>)</p>
                <p><strong>Harga:</strong> Rp <?= number_format($transaksi->harga, 0, ',', '.') ?></p>
                <hr>
                <p><strong>Pembeli:</strong> <?= $transaksi->nama_pembeli ?></p>
                <p><strong>No HP:</strong> <?= $transaksi->no_hp ?></p>
                <p><strong>Alamat:</strong> <?= $transaksi->alamat ?? '-' ?></p>
            </div>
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