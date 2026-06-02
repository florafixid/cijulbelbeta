<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Mobil - CarBekasKu</title>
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
        .img-detail {
            border-radius: 24px;
            max-height: 350px;
            object-fit: cover;
            width: 100%;
        }
        .btn-back {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 40px;
            padding: 8px 20px;
            color: white;
            text-decoration: none;
        }
        .btn-back:hover { transform: scale(1.02); color: white; }
        .badge-status { padding: 6px 14px; border-radius: 40px; font-size:0.75rem; font-weight:600; }
        .badge-tersedia { background:#d1fae5; color:#065f46; }
        .badge-terjual { background:#fee2e2; color:#991b1b; }
        .badge-dipesan { background:#fed7aa; color:#9b2c1d; }
        body.dark-mode .badge-tersedia { background:#14532d; color:#bbf7d0; }
        body.dark-mode .badge-terjual { background:#7f1d1d; color:#fecaca; }
        body.dark-mode .badge-dipesan { background:#78350f; color:#fed7aa; }
        .btn-glass { background: linear-gradient(135deg,#4f46e5,#7c3aed); border:none; border-radius:40px; padding:8px 20px; color:white; }
        .btn-glass:hover { transform:scale(1.02); color:white; }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="background: linear-gradient(135deg,#1f2b7a,#7c3aed); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
            <i class="fas fa-car me-2"></i>Detail Mobil
        </h2>
        <div>
            <button id="themeToggle" class="btn btn-sm rounded-circle bg-white bg-opacity-50 shadow-sm me-2" style="width: 38px; height: 38px;">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <a href="<?= site_url('mobil') ?>" class="btn-back"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="glass-card p-3 text-center">
                <img src="<?= base_url('assets/img/' . $mobil->foto) ?>" class="img-detail" alt="Foto">
            </div>
        </div>
        <div class="col-md-7">
            <div class="glass-card p-4">
                <h3 class="fw-bold"><?= $mobil->merk . ' ' . $mobil->tipe ?></h3>
                <h4 class="text-primary">Rp <?= number_format($mobil->harga,0,',','.') ?></h4>
                <span class="badge-status <?= $mobil->status=='Tersedia'?'badge-tersedia':($mobil->status=='Terjual'?'badge-terjual':'badge-dipesan') ?>">
                    <?= $mobil->status ?>
                </span>
                <hr>
                <div class="row">
                    <div class="col-6"><strong>Kode Mobil</strong><br><?= $mobil->id_mobil ?></div>
                    <div class="col-6"><strong>Tahun</strong><br><?= $mobil->tahun ?></div>
                    <div class="col-6 mt-2"><strong>Warna</strong><br><?= $mobil->warna ?></div>
                    <div class="col-6 mt-2"><strong>Stok</strong><br><?= $mobil->stock ?? 1 ?></div>
                    <?php if (!empty($mobil->deskripsi)): ?>
                    <div class="col-12 mt-3"><strong>Deskripsi</strong><br><?= nl2br($mobil->deskripsi) ?></div>
                    <?php endif; ?>
                </div>
                <div class="mt-4">
                    <a href="<?= site_url('mobil/edit/'.$mobil->id_mobil) ?>" class="btn-glass"><i class="fas fa-edit"></i> Edit</a>
                </div>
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