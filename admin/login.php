<?php
require_once '../config/config.php';

// Cek cookie remember me sebelum redirect
check_remember_me();

// If already logged in, redirect to dashboard
if (is_logged_in()) {
    redirect(SITE_URL . '/admin/dashboard.php');
}

$error_message = '';
$success_message = '';

// Ambil flash message dari session (misal setelah session timeout)
if ($flash_warning = get_flash('warning')) {
    $error_message = $flash_warning;
}
if ($flash_success = get_flash('success')) {
    $success_message = $flash_success;
}

// [PBL-FITUR] Autentikasi admin: login, lockout bertahap, dan dukungan migrasi password lama ke BCRYPT.
// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember_me']);

    $user = db_get_row("SELECT * FROM admin_users WHERE username = ? AND is_active = 1", [$username], 's');

    // Lockout logic
    if ($user) {
        $now = time();
        $lock_until = $user['lock_until'] ? strtotime($user['lock_until']) : 0;
        if ($lock_until && $now < $lock_until) {
            $wait = ceil(($lock_until - $now) / 60);
            $error_message = 'Akun terkunci karena terlalu banyak percobaan gagal. Silakan coba lagi dalam ' . $wait . ' menit.';
        } else {
            // Transisi: dukung plain text dan BCRYPT
            $db_pwd    = $user['password'];
            $is_bcrypt = strpos($db_pwd, '$2y$') === 0;
            $login_ok  = $is_bcrypt
                ? password_verify($password, $db_pwd)
                : ($password === $db_pwd);

            if ($login_ok) {
                // Jika password masih plain text, langsung upgrade ke BCRYPT
                if (!$is_bcrypt) {
                    $new_hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
                    db_query("UPDATE admin_users SET password = ? WHERE id = ?", [$new_hash, $user['id']], 'si');
                }

                // Login sukses, reset counter
                session_regenerate_id(true);
                $_SESSION['admin_logged_in']  = true;
                $_SESSION['admin_id']         = $user['id'];
                $_SESSION['admin_username']   = $user['username'];
                $_SESSION['admin_name']       = $user['full_name'];
                $_SESSION['admin_role']       = $user['role'];
                $_SESSION['_last_activity']   = $now;
                db_query("UPDATE admin_users SET last_login = NOW(), login_attempts = 0, lock_until = NULL WHERE id = ?", [$user['id']], 'i');
                // [PBL-FITUR] Remember me 30 hari: simpan token acak ke cookie dan hash token di database.
                // Fitur Ingat Saya
                if ($remember) {
                    $token      = bin2hex(random_bytes(32));
                    $token_hash = hash('sha256', $token);
                    $expires_db = date('Y-m-d H:i:s', $now + 30 * 24 * 3600);
                    db_query("DELETE FROM remember_tokens WHERE user_id = ?", [$user['id']], 'i');
                    db_query("INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (?, ?, ?)", [$user['id'], $token_hash, $expires_db], 'iss');
                    setcookie('omah_remember', $token, [
                        'expires'  => $now + 30 * 24 * 3600,
                        'path'     => '/',
                        'domain'   => '',
                        'secure'   => false,
                        'httponly' => true,
                        'samesite' => 'Lax',
                    ]);
                }
                redirect(SITE_URL . '/admin/dashboard.php');
            } else {
                // Salah password
            $attempts = (int)$user['login_attempts'] + 1;
            $lock_step = floor($attempts / 5);
            $lock_minutes = $lock_step * 5;
            $lock_until_val = null;
            if ($lock_step > 0 && $attempts % 5 == 0) {
                $lock_until_val = date('Y-m-d H:i:s', $now + $lock_minutes * 60);
            }
            db_query("UPDATE admin_users SET login_attempts = ?, last_attempt = NOW(), lock_until = ? WHERE id = ?", [$attempts, $lock_until_val, $user['id']], 'isi');
            if ($lock_until_val) {
                $error_message = 'Akun terkunci karena terlalu banyak percobaan gagal. Silakan coba lagi dalam ' . $lock_minutes . ' menit.';
            } else {
                $error_message = 'Username atau password salah!';
            }
            }  // end else (login gagal)
        }  // end else (tidak terkunci)
    } else {
        $error_message = 'Username atau password salah!';
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Omah Pertelon</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <!-- Background canvas -->
    <div class="bg-canvas"></div>

    <!-- Floating particles (generated via JS) -->

    <div class="login-container">

        <!-- LEFT PANEL -->
        <div class="login-left">
            <div class="left-top">
                <div class="login-brand">
                    <img src="<?php echo runtime_site_url(); ?>/assets/uploads/Logo/Logo%20cafe%20omah%20pertelon.png"
                         alt="Logo Omah Pertelon" class="login-brand-img">
                    <div>
                        <span class="brand-name">OMAH PERTELON</span>
                        <span class="brand-sub">Admin Panel</span>
                    </div>
                </div>
                <h1>Kelola <span>Cafe</span><br>dengan Mudah</h1>
                <div class="login-divider"></div>
                <p>Masuk ke dashboard admin untuk mengelola produk, galeri, reservasi, dan pengaturan website.</p>
            </div>

            <div class="left-bottom">
                <div class="feature-list">
                    <div class="feature-item"><i class="fas fa-box-open"></i> Manajemen Produk & Menu</div>
                    <div class="feature-item"><i class="fas fa-calendar-check"></i> Kelola Reservasi</div>
                    <div class="feature-item"><i class="fas fa-images"></i> Galeri & Konten</div>
                    <div class="feature-item"><i class="fas fa-star"></i> Testimoni Pelanggan</div>
                </div>
                <a href="<?php echo runtime_site_url(); ?>" class="back-link login-back-link-spaced">
                    <i class="fas fa-arrow-left"></i> Kembali ke Website
                </a>
            </div>

            <!-- Decorative coffee cup -->
            <svg class="coffee-illustration" viewBox="0 0 120 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 40 L10 110 Q10 130 30 130 L90 130 Q110 130 110 110 L110 40 Z" fill="white"/>
                <path d="M110 55 Q135 55 135 75 Q135 95 110 95" stroke="white" stroke-width="8" fill="none" stroke-linecap="round"/>
                <rect x="20" y="25" width="80" height="15" rx="7" fill="white"/>
                <path d="M40 10 Q45 0 40 -10" stroke="white" stroke-width="5" fill="none" stroke-linecap="round"/>
                <path d="M60 10 Q65 0 60 -10" stroke="white" stroke-width="5" fill="none" stroke-linecap="round"/>
                <path d="M80 10 Q85 0 80 -10" stroke="white" stroke-width="5" fill="none" stroke-linecap="round"/>
            </svg>
        </div>

        <!-- RIGHT PANEL -->
        <div class="login-right">
            <div class="login-header">
                <h2>Selamat Datang</h2>
                <p>Masuk ke akun admin Anda untuk melanjutkan</p>
            </div>

            <?php if($error_message): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <?php if($success_message): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" class="form-control"
                               placeholder="Masukkan username"
                               required autofocus autocomplete="username"
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password"
                               class="form-control with-toggle"
                               placeholder="Masukkan password"
                               required autocomplete="current-password">
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan password">
                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-extras">
                    <label class="remember-label">
                        <input type="checkbox" name="remember_me" id="remember_me"> Ingat saya 30 hari
                    </label>
                </div>

                <button type="submit" name="login" class="btn-login" id="loginBtn">
                    <div class="spinner"></div>
                    <span class="btn-text">Masuk</span>
                    <i class="fas fa-arrow-right btn-icon"></i>
                </button>
            </form>

            <div class="right-footer">
                &copy; <?php echo date('Y'); ?> Omah Pertelon &mdash;
                <a href="<?php echo runtime_site_url(); ?>">Lihat Website</a>
            </div>
        </div>
    </div>

    <script src="assets/js/login.js"></script>
</body>
</html>