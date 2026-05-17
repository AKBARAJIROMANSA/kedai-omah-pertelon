<?php
require_once __DIR__ . '/../config/config.php';
// Database connection is handle in config.php -> database.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?>Omah Pertelon</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?php echo runtime_site_url(); ?>/assets/js/tailwind-config.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/tailwind-config.js'); ?>"></script>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 JS Bundle (for interactive components) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="<?php echo runtime_site_url(); ?>/assets/css/style.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/style.css'); ?>">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animate On Scroll -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
</head>
<body class="bg-omah-cream text-gray-800 font-sans<?php echo isset($body_page_class) ? ' ' . htmlspecialchars($body_page_class) : ''; ?>">

    <!-- Navigation -->
    <div class="sticky top-0 z-50">
    <nav class="px-4 sm:px-6 py-4 flex justify-between items-center bg-white/90 backdrop-blur-sm border-b border-omah-gold/30">
        <div class="flex items-center gap-2 sm:gap-4 group min-w-0">
            <a href="index.php" class="flex items-center gap-3 hover:opacity-80 transition">
                <img src="<?php echo runtime_site_url(); ?>/assets/uploads/Logo/Logo%20cafe%20omah%20pertelon.png" alt="Omah Pertelon Logo" class="h-10 md:h-11 w-auto object-contain drop-shadow-sm group-hover:scale-[1.02] transition">
                <h1 class="text-base sm:text-xl font-serif font-bold tracking-wide sm:tracking-wider text-omah-logo-gold truncate">OMAH PERTELON</h1>
            </a>
        </div>
        <div class="hidden lg:flex gap-4 xl:gap-6 font-medium text-sm">
            <a href="index.php" class="transition border-b-2 <?php echo (!isset($active_page) || $active_page === 'home' || $active_page === 'index') ? 'text-omah-gold border-omah-gold' : 'border-transparent hover:border-omah-gold hover:text-omah-gold'; ?>">Beranda</a>
            <a href="about.php" class="transition border-b-2 <?php echo (isset($active_page) && $active_page === 'about') ? 'text-omah-gold border-omah-gold' : 'border-transparent hover:border-omah-gold hover:text-omah-gold'; ?>">Profil</a>
            <a href="menu.php" class="transition border-b-2 <?php echo (isset($active_page) && $active_page === 'menu') ? 'text-omah-gold border-omah-gold' : 'border-transparent hover:border-omah-gold hover:text-omah-gold'; ?>">Menu</a>
            <a href="services.php" class="transition border-b-2 <?php echo (isset($active_page) && $active_page === 'services') ? 'text-omah-gold border-omah-gold' : 'border-transparent hover:border-omah-gold hover:text-omah-gold'; ?>">Pelayanan</a>
            <a href="gallery.php" class="transition border-b-2 <?php echo (isset($active_page) && $active_page === 'gallery') ? 'text-omah-gold border-omah-gold' : 'border-transparent hover:border-omah-gold hover:text-omah-gold'; ?>">Galeri</a>
            <a href="reviews.php" class="transition border-b-2 <?php echo (isset($active_page) && $active_page === 'reviews') ? 'text-omah-gold border-omah-gold' : 'border-transparent hover:border-omah-gold hover:text-omah-gold'; ?>">Review</a>
            <a href="#footer" class="transition border-b-2 border-transparent hover:border-omah-gold hover:text-omah-gold">Contact</a>
            <a href="<?php echo (!isset($active_page) || $active_page === 'home' || $active_page === 'index') ? '#location' : 'index.php#location'; ?>" class="transition border-b-2 border-transparent hover:border-omah-gold hover:text-omah-gold">Lokasi</a>
        </div>
        <div class="flex items-center gap-2 sm:gap-3">
            <button type="button" id="mobileMenuButton" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-omah-gold/40 text-omah-green hover:bg-omah-green hover:text-white transition" aria-controls="mobileMenu" aria-expanded="false" aria-label="Buka menu navigasi">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <div id="mobileMenu" class="lg:hidden hidden border-b border-omah-gold/20 bg-white/95 backdrop-blur-sm">
        <div class="px-4 py-4 space-y-1 text-sm font-medium">
            <a href="index.php" class="block px-3 py-2.5 min-h-10 rounded-lg hover:bg-omah-cream/70 <?php echo (!isset($active_page) || $active_page === 'home' || $active_page === 'index') ? 'text-omah-gold font-semibold' : 'text-gray-700'; ?>">Beranda</a>
            <a href="about.php" class="block px-3 py-2.5 min-h-10 rounded-lg hover:bg-omah-cream/70 <?php echo (isset($active_page) && $active_page === 'about') ? 'text-omah-gold font-semibold' : 'text-gray-700'; ?>">Profil</a>
            <a href="menu.php" class="block px-3 py-2.5 min-h-10 rounded-lg hover:bg-omah-cream/70 <?php echo (isset($active_page) && $active_page === 'menu') ? 'text-omah-gold font-semibold' : 'text-gray-700'; ?>">Menu</a>
            <a href="services.php" class="block px-3 py-2.5 min-h-10 rounded-lg hover:bg-omah-cream/70 <?php echo (isset($active_page) && $active_page === 'services') ? 'text-omah-gold font-semibold' : 'text-gray-700'; ?>">Pelayanan</a>
            <a href="gallery.php" class="block px-3 py-2.5 min-h-10 rounded-lg hover:bg-omah-cream/70 <?php echo (isset($active_page) && $active_page === 'gallery') ? 'text-omah-gold font-semibold' : 'text-gray-700'; ?>">Galeri</a>
            <a href="reviews.php" class="block px-3 py-2.5 min-h-10 rounded-lg hover:bg-omah-cream/70 <?php echo (isset($active_page) && $active_page === 'reviews') ? 'text-omah-gold font-semibold' : 'text-gray-700'; ?>">Review</a>
            <a href="#footer" class="block px-3 py-2.5 min-h-10 rounded-lg hover:bg-omah-cream/70 text-gray-700">Contact</a>
            <a href="<?php echo (!isset($active_page) || $active_page === 'home' || $active_page === 'index') ? '#location' : 'index.php#location'; ?>" class="block px-3 py-2.5 min-h-10 rounded-lg hover:bg-omah-cream/70 text-gray-700">Lokasi</a>
        </div>
    </div>
    </div><!-- end sticky wrapper -->

<?php
// ── Lacak halaman terakhir yang dikunjungi (session visitor) ─────────────────
if (!isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count']   = 0;
    $_SESSION['visited_pages'] = [];
    $_SESSION['first_visit']   = date('Y-m-d H:i:s');
}
$_SESSION['visit_count']++;
$current_page_name = basename($_SERVER['PHP_SELF']);
if (!in_array($current_page_name, $_SESSION['visited_pages'])) {
    $_SESSION['visited_pages'][] = $current_page_name;
}
$_SESSION['last_visited'] = $current_page_name;
?>

<?php if (!isset($_COOKIE['omah_cookie_consent'])): ?>
<!-- ── Cookie Consent Banner ─────────────────────────────────────────────── -->
<link rel="stylesheet" href="<?php echo runtime_site_url(); ?>/assets/css/cookie-consent.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/cookie-consent.css'); ?>">

<div id="cookieConsentBanner" role="dialog" aria-live="polite" aria-label="Pemberitahuan Cookie">
    <div class="cookie-inner flex flex-col sm:flex-row items-center gap-2 sm:gap-4 w-full">
        <div class="cookie-icon flex items-center justify-center w-7 h-7 sm:w-[42px] sm:h-[42px] text-base sm:text-xl bg-[rgba(200,155,123,0.12)] border border-[rgba(200,155,123,0.3)] rounded-full flex-shrink-0 mb-1 sm:mb-0">🍪</div>
        <div class="cookie-body flex-1 min-w-0">
            <div class="cookie-title text-xs sm:text-sm font-bold text-[#f4f1ed] mb-0.5">Website ini menggunakan Cookies</div>
            <div class="cookie-desc text-xs sm:text-[0.7rem] text-[rgba(244,241,237,0.6)] leading-snug sm:leading-[1.5]">
                Kami menggunakan cookies untuk meningkatkan pengalaman Anda, menyimpan preferensi kunjungan, dan menganalisis trafik situs. Dengan melanjutkan,
                Anda menyetujui penggunaan cookies kami.&nbsp;
                <a href="index.php#location" class="underline text-[#C89B7B] underline-offset-2">Pelajari lebih lanjut</a>
            </div>
        </div>
        <div class="cookie-actions flex gap-2 sm:gap-3 w-full sm:w-auto mt-2 sm:mt-0">
            <button id="cookieBtnDecline" class="px-3 py-1 text-xs sm:text-sm flex-1 sm:flex-none">Tolak</button>
            <button id="cookieBtnAccept" class="px-3 py-1 text-xs sm:text-sm flex items-center justify-center gap-1 flex-1 sm:flex-none">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3 sm:w-[11px] sm:h-[11px]">
                    <polyline points="2,8 6,13 14,4"/>
                </svg>
                Terima Semua
            </button>
        </div>
    </div>
</div>
<script src="<?php echo runtime_site_url(); ?>/assets/js/cookie-consent.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/cookie-consent.js'); ?>"></script>
<!-- ─────────────────────────────────────────────────────────────────────── -->
<?php endif; ?>
