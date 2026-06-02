<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CarBekasKu</title>
    
    <!-- Bootstrap 5 + Icons + Font -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        /* Background animasi (opsional) */
        body::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            top: -50%;
            left: -50%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            animation: rotate 20s linear infinite;
            z-index: 0;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Glassmorphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            border-radius: 32px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            z-index: 1;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 55px rgba(0, 0, 0, 0.25);
        }

        /* Input field modern */
        .form-control-glass {
            background: rgba(255, 255, 255, 0.85);
            border: none;
            border-radius: 16px;
            padding: 12px 18px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control-glass:focus {
            background: white;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.5);
            outline: none;
        }

        /* Tombol login gradien */
        .btn-login {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 40px;
            padding: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s ease;
            color: white;
            width: 100%;
        }

        .btn-login:hover {
            transform: scale(1.02);
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Link custom */
        .link-custom {
            color: white;
            text-decoration: none;
            position: relative;
            font-weight: 500;
        }

        .link-custom::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: white;
            transition: width 0.3s ease;
        }

        .link-custom:hover::after {
            width: 100%;
        }

        /* Alert modern */
        .alert-glass {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 20px;
            font-size: 0.85rem;
            backdrop-filter: blur(5px);
        }

        /* Icon car */
        .car-icon {
            font-size: 4rem;
            color: white;
            text-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Responsive */
        @media (max-width: 576px) {
            .glass-card {
                padding: 1.5rem !important;
            }
            .car-icon {
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-7 col-12">
                <div class="glass-card p-4 p-sm-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-car-side car-icon mb-3"></i>
                        <h2 class="text-white fw-bold">CarBekasKu</h2>
                        <p class="text-white-50 small">Silakan login untuk melanjutkan</p>
                    </div>

                    <!-- Alert session -->
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-glass alert-danger text-danger fw-semibold">
                            <i class="fas fa-exclamation-triangle me-2"></i> <?= $this->session->flashdata('error') ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-glass alert-success text-success fw-semibold">
                            <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('auth/proses_login') ?>" method="POST">
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-white position-absolute z-3" style="left: 12px; top: 12px;">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" name="username" class="form-control form-control-glass ps-5" placeholder="Username" required autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-white position-absolute z-3" style="left: 12px; top: 12px;">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" name="password" class="form-control form-control-glass ps-5" placeholder="Password" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-login">
                            <i class="fas fa-sign-in-alt me-2"></i> Login
                        </button>
                    </form>

                    <hr class="my-4" style="background: rgba(255,255,255,0.3);">

                    <div class="text-center">
                        <a href="<?= site_url('auth/register') ?>" class="link-custom">
                            <i class="fas fa-user-plus me-1"></i> Belum punya akun? Daftar sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Optional: jQuery tidak wajib untuk Bootstrap 5, tapi jika ada library lain bisa dimuat -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>