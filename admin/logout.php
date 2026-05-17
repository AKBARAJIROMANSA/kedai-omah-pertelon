<?php
require_once '../config/config.php';

// Hapus remember-me token dari database jika ada cookie
if (isset($_COOKIE['omah_remember'])) {
    $token_hash = hash('sha256', $_COOKIE['omah_remember']);
    db_query("DELETE FROM remember_tokens WHERE token_hash = ?", [$token_hash], 's');

    // Hapus cookie dari browser (set expiry ke masa lalu)
    setcookie('omah_remember', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'domain'   => '',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

// Simpan flash message sebelum destroy
$flash_msg = 'Anda berhasil keluar. Sampai jumpa!';

// Bersihkan semua data session
$_SESSION = [];

// Hapus session cookie dari browser
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        [
            'expires'  => time() - 3600,
            'path'     => $params['path'],
            'domain'   => $params['domain'],
            'secure'   => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => 'Lax',
        ]
    );
}

// Hancurkan session di server
session_destroy();

// Mulai session baru hanya untuk flash message logout
session_start();
session_regenerate_id(true);
$_SESSION['flash_success'] = $flash_msg;

header("Location: login.php");
exit;
