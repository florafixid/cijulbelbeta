<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori - CarBekasKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #f6f9fc 0%, #eef2f9 100%);
            padding: 20px;
        }
        body.dark-mode {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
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
            color: #e2e8f0;
        }
        .form-control-glass {
            background: rgba(255,255,255,0.85);
            border: none;
            border-radius: 20px;
            padding: 12px 18px;
            transition: 0.2s;
        }
        .form-control-glass:focus {
            background: white;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.3);
            outline: none;
        }
        .btn-glass {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 40px;
            padding: 10px 25px;
            font-weight: 600;
            color: white;
        }
        .btn-glass:hover { transform: scale(1.02); }
        .btn-outline-glass {
            background: transparent;
            border: 1px solid #4f46e5;
            border-radius: 40px;
            padding: 10px 25px;
            text-decoration: none;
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gradient"><i class="fas fa-plus-circle me-2"></i>Tambah Kategori Mobil</h2>
        <a href="<?= site_url('kategori') ?>" class="btn-outline-glass"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="glass-card">
        <form action="<?= site_url('kategori/simpan') ?>" method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control form-control-glass" placeholder="Contoh: SUV, Hatchback, Sedan" required autofocus>
            </div>
            <button type="submit" class="btn-glass"><i class="fas fa-save me-1"></i> Simpan</button>
        </form>
    </div>
</div>
<script>
    // Dark mode toggle (sederhana)
    if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark-mode');
    const toggle = () => {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
    };
    // Tambahkan tombol toggle jika ingin, opsional
</script>
</body>
</html>