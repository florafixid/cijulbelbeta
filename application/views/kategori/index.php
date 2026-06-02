<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Mobil - CarBekasKu</title>
    <!-- Bootstrap 5 + Icons + Font -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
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
        .table-glass {
            border-collapse: separate;
            border-spacing: 0 8px;
            width: 100%;
        }
        .table-glass thead th {
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(4px);
            border-bottom: none;
            padding: 12px 16px;
            font-weight: 600;
            color: #1e293b;
        }
        body.dark-mode .table-glass thead th {
            background: rgba(51, 65, 85, 0.8);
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
            background: rgba(51, 65, 85, 0.5);
        }
        body.dark-mode .table-glass tbody tr:hover {
            background: rgba(51, 65, 85, 0.9);
        }
        .table-glass td {
            padding: 12px 16px;
            vertical-align: middle;
            border: none;
        }
        .btn-glass {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 40px;
            padding: 6px 20px;
            font-weight: 500;
            transition: 0.2s;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        .btn-glass:hover {
            transform: scale(1.02);
            color: white;
        }
        .btn-outline-glass {
            background: transparent;
            border: 1px solid rgba(79,70,229,0.5);
            border-radius: 40px;
            padding: 5px 14px;
            font-size: 0.8rem;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-outline-glass:hover {
            background: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }
        body.dark-mode .btn-outline-glass {
            color: #a5b4fc;
            border-color: #a5b4fc;
        }
        body.dark-mode .btn-outline-glass:hover {
            background: #a5b4fc;
            color: #0f172a;
        }
        .text-gradient {
            background: linear-gradient(135deg, #1f2b7a, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .alert-glass {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(8px);
            border-radius: 20px;
        }
    </style>
</head>
<body>
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
        <h2 class="fw-bold text-gradient"><i class="fas fa-tags me-2"></i>Kategori Mobil</h2>
        <div class="d-flex gap-2">
            <button id="themeToggle" class="btn btn-sm rounded-circle bg-white bg-opacity-50 shadow-sm" style="width: 38px; height: 38px;">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <a href="<?= site_url('kategori/tambah') ?>" class="btn-glass"><i class="fas fa-plus me-1"></i> Tambah Kategori</a>
        </div>
    </div>

    <!-- Flashdata -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-glass alert-success d-flex align-items-center mb-3">
            <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-glass alert-danger d-flex align-items-center mb-3">
            <i class="fas fa-exclamation-triangle me-2"></i> <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Kategori -->
    <div class="glass-card p-4">
        <div class="table-responsive">
            <table class="table-glass" id="tableKategori">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($kategori)): $no = 1; foreach ($kategori as $k): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($k->nama_kategori) ?></td>
                        <td>
                            <a href="<?= site_url('kategori/edit/' . $k->id) ?>" class="btn-outline-glass me-1"><i class="fas fa-edit"></i> Edit</a>
                            <a href="<?= site_url('kategori/hapus/' . $k->id) ?>" class="btn-outline-glass" onclick="return confirm('Yakin hapus kategori ini?')"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="3" class="text-center">Belum ada data kategori</td><td style="display:none;"></td><td style="display:none;"></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    // Inisialisasi DataTable untuk tabel kategori (perbaiki target)
    if ($.fn.DataTable.isDataTable('#tableKategori')) {
        $('#tableKategori').DataTable().destroy();
    }
    $('#tableKategori').DataTable({
        pageLength: 10,
        language: { url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json' }
    });
});

// Dark Mode Toggle (tanpa grafik, hanya untuk kategori)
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