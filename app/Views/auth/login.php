<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Login - ARD\'S Coffee POS') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F8F5F2;
            background-image: radial-gradient(#D7CCC8 1px, transparent 1px);
            background-size: 22px 22px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border: 2px solid #2C1A12;
            border-radius: 16px;
            box-shadow: 6px 6px 0px #2C1A12;
            padding: 2rem;
        }
        .logo-badge {
            width: 72px;
            height: 72px;
            border-radius: 16px;
            background-color: #2C1A12;
            color: #D7A86E;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 0.85rem;
            border: 2px solid #D7A86E;
        }
        .btn-coffee-dark {
            background-color: #2C1A12;
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.5px;
            border-radius: 10px;
            padding: 0.65rem;
        }
        .btn-coffee-dark:hover {
            background-color: #5D4037;
            color: #fff;
        }
        .role-info-box {
            background-color: #F8F5F2;
            border: 1px dashed #8D6E63;
            border-radius: 10px;
            font-size: 0.78rem;
            color: #4E342E;
        }
    </style>
</head>
<body>
    <?php $isRegister = (request()->getGet('mode') === 'register'); ?>

    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="logo-badge">
                <i class="bi bi-cup-hot-fill"></i>
            </div>
            <h5 class="fw-bold mb-1" style="color: #2C1A12;">ARD'S COFFEE POS</h5>
            <p id="auth-subtitle" class="text-muted small mb-0">
                <?= $isRegister ? 'Pendaftaran akun pengguna baru sistem POS' : 'Silakan masuk menggunakan akun terdaftar' ?>
            </p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 small"><i class="bi bi-check-circle me-1"></i><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <!-- FORM LOGIN (WF-01) -->
        <form id="form-login-view" action="<?= base_url('login') ?>" method="post" class="<?= $isRegister ? 'd-none' : '' ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username..." value="<?= esc(old('username')) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <div class="role-info-box p-2.5 px-3 py-2 mb-3 d-flex align-items-start gap-2">
                <i class="bi bi-info-circle-fill mt-0.5 text-warning"></i>
                <span>Sistem otomatis memvalidasi <b>Session</b> &amp; mengarahkan sesuai <b>Role (Admin / Kasir)</b>.</span>
            </div>

            <button type="submit" class="btn btn-coffee-dark w-100 mb-3">LOGIN</button>

            <div class="text-center border-top pt-3">
                <button type="button" onclick="toggleAuthForm('register')" class="btn btn-link btn-sm text-decoration-none text-dark p-0">
                    Belum punya akun? <span class="fw-bold text-decoration-underline">Registrasi Akun Baru</span>
                </button>
            </div>
        </form>

        <!-- FORM REGISTRASI AKUN BARU (WF-01) -->
        <form id="form-register-view" action="<?= base_url('register') ?>" method="post" class="<?= $isRegister ? '' : 'd-none' ?>">
            <?= csrf_field() ?>
            <div class="mb-2">
                <label class="form-label small fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control form-control-sm py-2" placeholder="Nama lengkap pengguna..." required>
            </div>

            <div class="mb-2">
                <label class="form-label small fw-semibold">Username</label>
                <input type="text" name="username" class="form-control form-control-sm py-2" placeholder="Username unik..." required>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-6">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control form-control-sm py-2" placeholder="Min. 5 karakter" minlength="5" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Role Akun</label>
                    <select name="role" class="form-select form-select-sm py-2">
                        <option value="kasir" selected>Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-coffee-dark w-100 mb-3">DAFTAR AKUN BARU</button>

            <div class="text-center border-top pt-3">
                <button type="button" onclick="toggleAuthForm('login')" class="btn btn-link btn-sm text-decoration-none text-dark p-0">
                    Sudah memiliki akun? <span class="fw-bold text-decoration-underline">Kembali ke Login</span>
                </button>
            </div>
        </form>

        <div class="mt-3 pt-2 border-top text-center text-muted" style="font-size: 0.72rem;">
            Akun Default: <b>admin</b> / <b>admin123</b> &bull; <b>kasir1</b> / <b>kasir123</b>
        </div>
    </div>

    <script>
        function toggleAuthForm(mode) {
            const loginForm = document.getElementById('form-login-view');
            const regForm   = document.getElementById('form-register-view');
            const subtitle  = document.getElementById('auth-subtitle');
            if (mode === 'register') {
                loginForm.classList.add('d-none');
                regForm.classList.remove('d-none');
                subtitle.textContent = 'Pendaftaran akun pengguna baru sistem POS';
            } else {
                regForm.classList.add('d-none');
                loginForm.classList.remove('d-none');
                subtitle.textContent = 'Silakan masuk menggunakan akun terdaftar';
            }
        }
    </script>
</body>
</html>