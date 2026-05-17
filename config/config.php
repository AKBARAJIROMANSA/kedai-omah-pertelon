<?php
// [PBL-FITUR] Keamanan sesi: custom session name, cookie HttpOnly+SameSite, anti session fixation.
// ============================================================
// SESSION CONFIGURATION (harus sebelum session_start)
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    // Nama session kustom agar tidak mudah ditebak
    session_name('omah_pertelon_sess');

    // Konfigurasi cookie session: HttpOnly, SameSite=Lax
    session_set_cookie_params([
        'lifetime' => 0,           // Cookie hilang saat browser ditutup
        'path'     => '/',
        'domain'   => '',
        'secure'   => false,       // Localhost/non-HTTPS
        'httponly' => true,        // Tidak bisa diakses JavaScript
        'samesite' => 'Lax',
    ]);

    session_start();

    // Regenerasi session ID saat pertama kali sesi dibuat (cegah session fixation)
    if (!isset($_SESSION['_initialized'])) {
        session_regenerate_id(true);
        $_SESSION['_initialized'] = true;
        $_SESSION['_created_at']  = time();
    }
}

// Site Configuration
// Sesuaikan dengan folder di Laragon (Gunakan %20 jika di URL terdapat spasi)
define('SITE_URL', 'http://localhost/omah%20pertelon');
define('SITE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', SITE_PATH . '/assets/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/uploads/');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting — aktif saat development/local
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', SITE_PATH . '/logs/php_errors.log');

// Include database
require_once __DIR__ . '/database.php';

// Helper Functions
function get_setting($key, $default = '') {
    global $conn;
    if (!$conn) return $default;
    $setting = db_get_row("SELECT setting_value FROM settings WHERE setting_key = ?", [$key], 's');
    return $setting ? $setting['setting_value'] : $default;
}

function runtime_site_url() {
    $configured = rtrim(SITE_URL, '/');

    if (PHP_SAPI === 'cli') {
        return $configured;
    }

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? parse_url($configured, PHP_URL_HOST);
    $path = parse_url($configured, PHP_URL_PATH) ?? '';
    $path = rtrim($path, '/');

    if (!$host) {
        return $configured;
    }

    return $scheme . '://' . $host . $path;
}

function redirect($url) {
    if (PHP_SAPI !== 'cli') {
        $configured = rtrim(SITE_URL, '/');
        if (str_starts_with($url, $configured)) {
            $runtime_base = runtime_site_url();
            $suffix = substr($url, strlen($configured));
            $url = rtrim($runtime_base, '/') . $suffix;
        }
    }

    header("Location: " . $url);
    exit;
}

// [PBL-FITUR] Auto logout setelah idle 30 menit untuk mengurangi risiko penyalahgunaan sesi admin.
// ============================================================
// SESSION TIMEOUT (30 menit tidak aktif → otomatis logout)
// ============================================================
define('SESSION_TIMEOUT', 1800); // 30 menit dalam detik

function check_session_timeout() {
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        if (isset($_SESSION['_last_activity'])) {
            $idle = time() - $_SESSION['_last_activity'];
            if ($idle > SESSION_TIMEOUT) {
                // Hapus remember-me cookie jika ada
                if (isset($_COOKIE['omah_remember'])) {
                    global $conn;
                    $token_hash = hash('sha256', $_COOKIE['omah_remember']);
                    db_query("DELETE FROM remember_tokens WHERE token_hash = ?", [$token_hash], 's');
                    setcookie('omah_remember', '', time() - 3600, '/', '', false, true);
                }
                session_unset();
                session_destroy();
                session_start();
                session_regenerate_id(true);
                $_SESSION['flash_warning'] = 'Sesi Anda telah berakhir karena tidak aktif. Silakan login kembali.';
                redirect(SITE_URL . '/admin/admin/login.php');
            }
        }
        $_SESSION['_last_activity'] = time();
    }
}

// [PBL-FITUR] Remember-me token berbasis hash (bukan token mentah di database).
// ============================================================
// REMEMBER ME — Cek cookie saat belum login
// ============================================================
function check_remember_me() {
    if (!is_logged_in() && isset($_COOKIE['omah_remember'])) {
        global $conn;
        $token_hash = hash('sha256', $_COOKIE['omah_remember']);
        $row = db_get_row(
            "SELECT rt.*, au.id as user_id, au.username, au.full_name, au.role
             FROM remember_tokens rt
             JOIN admin_users au ON rt.user_id = au.id
             WHERE rt.token_hash = ? AND rt.expires_at > NOW() AND au.is_active = 1",
            [$token_hash], 's'
        );
        if ($row) {
            // Auto-login berdasarkan cookie
            session_regenerate_id(true);
            $_SESSION['admin_logged_in']  = true;
            $_SESSION['admin_id']         = $row['user_id'];
            $_SESSION['admin_username']   = $row['username'];
            $_SESSION['admin_name']       = $row['full_name'];
            $_SESSION['admin_role']       = $row['role'];
            $_SESSION['_last_activity']   = time();
            // Perbarui waktu kadaluarsa token (rolling window)
            $new_expires = date('Y-m-d H:i:s', time() + 30 * 24 * 3600);
            db_query("UPDATE remember_tokens SET expires_at = ? WHERE token_hash = ?",
                     [$new_expires, $token_hash], 'ss');
        } else {
            // Token tidak valid — hapus cookie
            setcookie('omah_remember', '', time() - 3600, '/', '', false, true);
        }
    }
}

// ============================================================
// FLASH MESSAGE — Pesan satu kali pakai via session
// ============================================================

/**
 * Simpan flash message ke session.
 * $type: 'success' | 'error' | 'warning' | 'info'
 */
function set_flash($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Ambil dan hapus flash message dari session.
 * Mengembalikan string atau null jika tidak ada.
 */
function get_flash($type) {
    if (isset($_SESSION['flash_' . $type])) {
        $msg = $_SESSION['flash_' . $type];
        unset($_SESSION['flash_' . $type]);
        return $msg;
    }
    return null;
}

function is_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function require_login() {
    check_remember_me();
    if (!is_logged_in()) {
        redirect(SITE_URL . '/admin/login.php');
    }
    check_session_timeout();
}

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function format_rupiah($number) {
    return 'Rp ' . number_format($number, 0, ',', '.');
}

function create_slug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

function is_strong_password(string $password): bool {
    return strlen($password) >= 8
        && preg_match('/[a-zA-Z]/', $password)
        && preg_match('/[0-9]/', $password);
}
?>
