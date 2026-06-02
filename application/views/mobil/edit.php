<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mobil - CarBekasKu</title>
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
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,0.5);
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
            transition: all 0.25s ease;
        }
        body.dark-mode .glass-card {
            background: rgba(30, 41, 59, 0.75);
            border-color: rgba(255,255,255,0.1);
        }
        .form-control-glass {
            background: rgba(255,255,255,0.85);
            border: none;
            border-radius: 20px;
            padding: 12px 18px;
            transition: 0.2s;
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
            transition: 0.2s;
        }
        .btn-glass:hover {
            transform: scale(1.02);
            color: white;
        }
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
        .preview-img {
            max-height: 100px;
            border-radius: 16px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
        <h2 class="text-gradient"><i class="fas fa-edit me-2"></i>Edit Mobil</h2>
        <div>
            <button id="themeToggle" class="btn btn-sm rounded-circle bg-white bg-opacity-50 shadow-sm me-2" style="width: 38px; height: 38px;">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <a href="<?= site_url('mobil') ?>" class="btn-outline-glass"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
        </div>
    </div>

    <div class="glass-card p-4">
        <form action="<?= site_url('mobil/update') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_mobil" value="<?= $mobil->id_mobil ?>">

            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2"></i>Informasi Umum</h5>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Mobil</label>
                        <input type="text" name="nama_mobil" class="form-control-glass" value="<?= htmlspecialchars($mobil->nama_mobil ?? $mobil->merk . ' ' . $mobil->tipe) ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Merk <span class="text-danger">*</span></label>
                            <input type="text" name="merk" class="form-control-glass" value="<?= $mobil->merk ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Tipe</label>
                            <input type="text" name="tipe" class="form-control-glass" value="<?= $mobil->tipe ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Tahun</label>
                            <input type="number" name="tahun" class="form-control-glass" value="<?= $mobil->tahun ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Warna</label>
                            <input type="text" name="warna" class="form-control-glass" value="<?= $mobil->warna ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>KM Tempuh</label>
                        <input type="number" name="km_tempuh" class="form-control-glass" value="<?= $mobil->km_tempuh ?? 0 ?>">
                    </div>
                </div>

                <div class="col-md-6">
                    <h5 class="fw-bold mb-3"><i class="fas fa-cog me-2"></i>Spesifikasi & Harga</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Transmisi</label>
                            <select name="transmisi" class="form-control-glass">
                                <option value="">-- Pilih --</option>
                                <option value="Manual" <?= ($mobil->transmisi ?? '') == 'Manual' ? 'selected' : '' ?>>Manual</option>
                                <option value="Otomatis" <?= ($mobil->transmisi ?? '') == 'Otomatis' ? 'selected' : '' ?>>Otomatis</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Bahan Bakar</label>
                            <select name="bahan_bakar" class="form-control-glass">
                                <option value="">-- Pilih --</option>
                                <?php foreach (['Bensin','Diesel','Hybrid','Listrik'] as $bb): ?>
                                <option value="<?= $bb ?>" <?= ($mobil->bahan_bakar ?? '') == $bb ? 'selected' : '' ?>><?= $bb ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Kapasitas Mesin</label>
                            <input type="text" name="kapasitas_mesin" class="form-control-glass" value="<?= $mobil->kapasitas_mesin ?? '' ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kondisi</label>
                            <select name="kondisi" class="form-control-glass">
                                <option value="">-- Pilih --</option>
                                <?php foreach (['Sangat Baik','Baik','Cukup'] as $k): ?>
                                <option value="<?= $k ?>" <?= ($mobil->kondisi ?? '') == $k ? 'selected' : '' ?>><?= $k ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="harga" class="form-control-glass" value="<?= $mobil->harga ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Kategori</label>
                            <select name="id_kategori" class="form-control-glass">
                                <option value="">-- Pilih --</option>
                                <?php foreach ($kategori as $kat): ?>
                                <option value="<?= $kat->id ?>" <?= ($mobil->id_kategori ?? '') == $kat->id ? 'selected' : '' ?>><?= $kat->nama_kategori ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control-glass">
                                <?php foreach (['Tersedia','Dipesan','Terjual'] as $s): ?>
                                <option value="<?= $s ?>" <?= ($mobil->status ?? '') == $s ? 'selected' : '' ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Penjual / Dealer</label>
                        <select name="id_penjual" class="form-control-glass">
                            <option value="">-- Pilih --</option>
                            <?php foreach ($penjual as $p): ?>
                            <option value="<?= $p->id ?>" <?= ($mobil->id_penjual ?? '') == $p->id ? 'selected' : '' ?>><?= $p->nama ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control-glass" rows="3"><?= htmlspecialchars($mobil->deskripsi ?? '') ?></textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Foto Mobil <span class="text-muted small">(kosongkan jika tidak diganti)</span></label>
                    <?php 
                    $foto_path = base_url('assets/img/' . ($mobil->foto ?? 'noimage.jpg'));
                    ?>
                    <img src="<?= $foto_path ?>" class="preview-img" id="preview" style="max-width:100%">
                    <input type="file" name="foto" class="form-control-glass mt-2" accept="image/*" onchange="previewFoto(this)">
                </div>
            </div>

            <hr>
            <button type="submit" class="btn-glass"><i class="fas fa-save me-1"></i> Update</button>
            <a href="<?= site_url('mobil') ?>" class="btn-outline-glass ms-2">Batal</a>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function previewFoto(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { $('#preview').attr('src', e.target.result); };
            reader.readAsDataURL(input.files[0]);
        }
    }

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