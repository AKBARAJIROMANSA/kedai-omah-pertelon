<?php
require_once __DIR__ . '/../../config/config.php';
require_login();

$page_title = 'Admin - Kelola Produk';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | Omah Pertelon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/sweetalert2.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <?php
    if (!isset($page_css_files) || !is_array($page_css_files)) {
        $page_css_files = [];
    }
    foreach ($page_css_files as $css_file):
        $css_path = 'assets/' . ltrim((string)$css_file, '/');
    ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($css_path, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endforeach; ?>
    <script src="assets/js/sweetalert2.min.js"></script>
</head>

<body class="bg-gray-100">
<div class="admin-mobile-topbar">
    <button type="button" id="adminSidebarToggle" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition" aria-controls="adminSidebar" aria-expanded="false" aria-label="Buka menu admin">
        <i class="fas fa-bars"></i>
    </button>
    <span class="admin-mobile-title">Admin Omah Pertelon</span>
    <a href="logout.php" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-red-200 text-red-500 hover:bg-red-50 transition" aria-label="Logout">
        <i class="fas fa-sign-out-alt"></i>
    </a>
</div>
<div id="adminOverlay" class="admin-overlay"></div>
