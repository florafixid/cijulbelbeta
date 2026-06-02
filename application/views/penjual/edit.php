<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penjual - CarBekasKu</title>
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
            padding: 30px;
        }
        body.dark-mode .glass-card {
            background: rgba(30,41,59,0.75);
            border-color: rgba(255,255,255,0.1);
        }
        .form-control-glass {
            background: rgba(255,255,255,0.85);
            border: none;
            border-radius: 20px;
            padding: 12px 18px;
            width: 100%;
        }
        .form-control-glass:focus {
            background: white;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.3);
            outline: none;
        }
        body.dark-mode .form-control-glass {
            background: rgba(51,65,85,0.8);
            color: #e2e8f0;
        }
        body.dark-mode .form-control-glass:focus {
            background: #334155;
        }
        .btn-glass {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 40px;
            padding: 10px 25px;
            font-weight: 600;
            color: white;
        }
        .btn-glass:hover { transform: scale(1.02); color: white; }
        .btn-outline-glass {
            background: transparent;
            border: 1px solid #4f46e5;
            border-radius: 40px;
            padding: 10px 25px;
            text-decoration: none;
            display: inline-block;
        }
        body.dark-mode .btn-outline-glass {
            border-color: #a5b4fc;
            color: #a5b4fc;
        }
        .text-gradient {
            background: linear-gradient(135deg, #1f2b7a, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
        <h2 class="text-gradient"><i class="fas fa-edit me-2"></i>Edit Penjual / Dealer</h2>
        <div>
            <button id="themeToggle" class="btn btn-sm rounded-circle bg-white bg-opacity-50 shadow-sm me-2" style="width:38px; height:38px;">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <a href="<?= site_url('penjual') ?>" class="btn-outline-glass"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
        </div>
    </div>

    <div class="glass-card">
        <form action="<?= site_url('penjual/update') ?>" method="POST">
            <input type="hidden" name="id" value="<?= $penjual->id ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="nama" class="form-control-glass" value="<?= htmlspecialchars($penjual->nama) ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Tipe</label>
                    <select name="tipe" class="form-control-glass">
                        <option value="Individu" <?= $penjual->tipe == 'Individu' ? 'selected' : '' ?>>Individu</option>
                        <option value="Dealer" <?= $penjual->tipe == 'Dealer' ? 'selected' : '' ?>>Dealer</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-control-glass">
                        <option value="Aktif" <?= $penjual->status == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="Nonaktif" <?= $penjual->status == 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">No HP</label>
                    <input type="text" name="no_hp" class="form-control-glass" value="<?= $penjual->no_hp ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control-glass" value="<?= $penjual->email ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control-glass" rows="2"><?= htmlspecialchars($penjual->alamat) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Kota</label>
                <input type="text" name="kota" class="form-control-glass" value="<?= $penjual->kota ?>">
            </div>
            <button type="submit" class="btn-glass"><i class="fas fa-save me-1"></i> Update</button>
        </form>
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