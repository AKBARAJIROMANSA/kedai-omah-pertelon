<?php
// Determine active page
$current_page = basename($_SERVER['PHP_SELF']);
$active_menu = $active_menu ?? 'dashboard';

// Map pages to menu items
$page_menu_map = [
    'dashboard.php' => 'dashboard',
    'products.php' => 'products',
    'categories.php' => 'categories',
    'gallery.php' => 'gallery',
    'settings.php' => 'settings',
    'testimonials.php' => 'testimonials',
    'reservations.php' => 'reservations',
    'instagram.php' => 'instagram',
    'tiktok.php' => 'tiktok',
];

$current_menu = $page_menu_map[$current_page] ?? $active_menu;
?>

<!-- Sidebar -->
<div class="admin-sidebar" id="adminSidebar">
    <div class="logo">
        <button type="button" id="adminSidebarClose" class="lg:hidden absolute top-4 right-4 inline-flex items-center justify-center w-9 h-9 rounded-lg border border-white/30 text-white hover:bg-white/10 transition" aria-label="Tutup menu admin">
            <i class="fas fa-times"></i>
        </button>
        <div class="logo-inner">
            <img src="<?php echo runtime_site_url(); ?>/assets/uploads/Logo/Logo%20cafe%20omah%20pertelon.png"
                 alt="Omah Pertelon Logo"
                 class="sidebar-logo-img">
            <div>
                <h2>OMAH PERTELON</h2>
                <p class="text-xs text-yellow-300 mt-1">Admin Dashboard</p>
            </div>
        </div>
    </div>

    <ul class="menu-list">
        <li class="menu-item">
            <a href="dashboard.php" class="menu-link <?php echo ($current_menu === 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="products.php" class="menu-link <?php echo ($current_menu === 'products') ? 'active' : ''; ?>">
                <i class="fas fa-coffee"></i>
                <span>Kelola Produk</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="categories.php" class="menu-link <?php echo ($current_menu === 'categories') ? 'active' : ''; ?>">
                <i class="fas fa-tags"></i>
                <span>Kelola Kategori</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="gallery.php" class="menu-link <?php echo ($current_menu === 'gallery') ? 'active' : ''; ?>">
                <i class="fas fa-images"></i>
                <span>Galeri</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="reservations.php" class="menu-link <?php echo ($current_menu === 'reservations') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-check"></i>
                <span>Reservasi</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="testimonials.php" class="menu-link <?php echo ($current_menu === 'testimonials') ? 'active' : ''; ?>">
                <i class="fas fa-star"></i>
                <span>Testimonial</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="instagram.php" class="menu-link <?php echo ($current_menu === 'instagram') ? 'active' : ''; ?>">
                <i class="fab fa-instagram"></i>
                <span>Instagram</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="tiktok.php" class="menu-link <?php echo ($current_menu === 'tiktok') ? 'active' : ''; ?>">
                <i class="fab fa-tiktok"></i>
                <span>TikTok</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="settings.php" class="menu-link <?php echo ($current_menu === 'settings') ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>
        </li>

        <li class="menu-item border-t border-white/10 mt-4 pt-4">
            <a href="<?php echo SITE_URL; ?>/index.php" class="menu-link" target="_blank">
                <i class="fas fa-arrow-left"></i>
                <span>Ke Website</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="logout.php" class="menu-link text-red-300 hover:text-red-200">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>
