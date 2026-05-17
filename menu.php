<?php
require_once 'config/config.php';
$page_title = 'Menu Pilihan Kami';
$active_page = 'menu';

// [PBL-FITUR] Personalisasi ringan: simpan kategori menu terakhir via cookie agar UX lebih konsisten.
// ── Simpan preferensi kategori via cookie ────────────────────────────────────
// Baca kategori pilihan dari cookie (jika ada)
$preferred_category = isset($_COOKIE['omah_last_category']) ? $_COOKIE['omah_last_category'] : '';

// Jika pengunjung memilih kategori baru lewat query string, perbarui cookie
if (!empty($_GET['kategori'])) {
    $preferred_category = preg_replace('/[^a-z0-9\-]/', '', strtolower($_GET['kategori']));
    setcookie(
        'omah_last_category',
        $preferred_category,
        [
            'expires'  => time() + 30 * 24 * 3600, // 30 hari
            'path'     => '/',
            'domain'   => '',
            'secure'   => false,
            'httponly' => false, // dibaca juga oleh JS untuk highlight tab
            'samesite' => 'Lax',
        ]
    );
}
// ────────────────────────────────────────────────────────────────────────────

// [PBL-FITUR] Menu dinamis: kategori dan produk dibaca langsung dari database.
// Get categories
$categories = db_get_all("SELECT * FROM categories ORDER BY display_order");

// Get featured products
$featured_products = db_get_all("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 AND p.is_available = 1 ORDER BY p.display_order");

include 'includes/header.php';
?>

<section class="menu-page py-24 px-2 sm:px-6 bg-omah-cream min-h-screen">
    <div class="max-w-7xl mx-auto text-center">
        <!-- FEATURED MENU SECTION -->
        <?php if (!empty($featured_products)): ?>
        <div class="mb-24">
            <h3 class="text-omah-gold text-sm font-bold tracking-widest uppercase mb-2">Cita Rasa Kami</h3>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-serif font-bold italic mb-10 md:mb-16 text-omah-green">Menu Unggulan</h2>
            
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 lg:gap-10">
                <?php foreach($featured_products as $product):
                    $image_file = !empty($product['image']) ? basename($product['image']) : '';
                    $image_path = $image_file ? UPLOAD_PATH . 'products/' . $image_file : '';
                    $has_image = $image_file && is_file($image_path);
                    $image_url = $has_image ? UPLOAD_URL . 'products/' . rawurlencode($image_file) : '';
                ?>
                <div class="card shadow-sm h-100 border-0">
                    <?php if ($has_image): ?>
                        <div class="menu-card-media">
                            <img src="<?php echo UPLOAD_URL . 'products/' . rawurlencode($image_file); ?>" class="card-img-top menu-card-image" alt="<?php echo $product['name']; ?>">
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-light menu-card-fallback">
                                    <?php 
                                    // Pilih icon sesuai kategori
                                    $icon = 'fa-coffee';
                                    if (isset($product['category_name'])) {
                                        $category_slug = strtolower($product['category_name']);
                                        if ($category_slug === 'kopi') $icon = 'fa-mug-hot';
                                        elseif ($category_slug === 'non-kopi' || $category_slug === 'nonkopi' || stripos($category_slug, 'non') !== false) $icon = 'fa-cup';
                                        elseif (stripos($category_slug, 'makanan') !== false) $icon = 'fa-utensils';
                                        elseif (stripos($category_slug, 'camilan') !== false || stripos($category_slug, 'snack') !== false) $icon = 'fa-cookie';
                                        elseif (stripos($category_slug, 'matcha') !== false || stripos($category_slug, 'teh') !== false) $icon = 'fa-leaf';
                                    }
                                    ?>
                                    <i class="fas <?php echo $icon; ?> fa-3x text-secondary"></i>
                                </div>
                    <?php endif; ?>
                    <div class="card-body text-center p-4">
                        <div class="d-flex flex-column justify-content-between align-items-center h-100">
                            <h4 class="card-title mb-2 menu-card-title">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </h4>
                            <?php if (!empty($product['description'])): ?>
                                <p class="card-text mb-3 menu-card-desc">
                                    <?php echo htmlspecialchars($product['description']); ?>
                                </p>
                            <?php else: ?>
                                <div class="menu-card-desc-spacer"></div>
                            <?php endif; ?>
                            <p class="card-text mt-auto menu-card-price">
                                Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="border-t border-omah-gold/30 mt-12"></div>
        </div>
        <?php endif; ?>

        <!-- REGULAR MENU SECTION -->
        <h3 class="text-omah-green text-sm font-bold tracking-widest uppercase mb-2">Pilihan Terbaik</h3>
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-serif font-bold italic mb-10 md:mb-16 text-omah-green">Menu Omah Pertelon</h2>
        
        <?php foreach($categories as $cat): ?>
        <div class="mb-20">
            <div class="flex items-center gap-4 mb-10 justify-center">
                <span class="h-px bg-omah-gold flex-1"></span>
                <h3 class="text-3xl font-serif font-bold italic text-omah-green"><?php echo $cat['name']; ?></h3>
                <span class="h-px bg-omah-gold flex-1"></span>
            </div>

            <?php
            $products = db_get_all("SELECT * FROM products WHERE category_id = ? AND is_available = 1 ORDER BY display_order", [$cat['id']], 'i');
            ?>

            <?php if (($cat['slug'] ?? '') === 'kopi'): ?>
                <?php
                $hot_products = [];
                $ice_products = [];

                foreach ($products as $product) {
                    $source_text = strtolower(($product['name'] ?? '') . ' ' . ($product['description'] ?? ''));
                    $slug_text = strtolower($product['slug'] ?? '');
                    $force_ice_slugs = ['skypiea', 'berry-manuka-americano', 'triple-peach-americano', 'es-kopi-susu-baileys'];
                    $coffee_type = strtolower($product['coffee_type'] ?? '');

                    if ($coffee_type === 'hot') {
                        $hot_products[] = $product;
                        continue;
                    }

                    if ($coffee_type === 'ice') {
                        $ice_products[] = $product;
                        continue;
                    }

                    $is_ice =
                        in_array($slug_text, $force_ice_slugs) ||
                        stripos($source_text, 'ombean adem') !== false ||
                        stripos($source_text, 'dingin') !== false ||
                        stripos($source_text, 'ice') !== false ||
                        stripos($source_text, 'es ') !== false;

                    if ($is_ice) {
                        $ice_products[] = $product;
                    } else {
                        $hot_products[] = $product;
                    }
                }
                ?>

                <?php if (!empty($hot_products)): ?>
                <div class="mb-12">
                    <h4 class="text-2xl font-serif font-bold italic text-omah-green mb-6">Hot Coffee</h4>
                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 lg:gap-10 coffee-menu-grid">
                        <?php foreach($hot_products as $product):
                            $image_file = !empty($product['image']) ? basename($product['image']) : '';
                            $image_path = $image_file ? UPLOAD_PATH . 'products/' . $image_file : '';
                            $has_image = $image_file && is_file($image_path);
                        ?>
                        <div class="card shadow-sm h-100 border-0">
                            <?php if ($has_image): ?>
                                <div class="menu-card-media">
                                    <img src="<?php echo UPLOAD_URL . 'products/' . rawurlencode($image_file); ?>" class="card-img-top menu-card-image menu-card-image-bottom" alt="<?php echo $product['name']; ?>">
                                </div>
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center bg-light menu-card-fallback">
                                    <?php 
                                    $icon = 'fa-coffee';
                                    $category_slug = '';
                                    if (!empty($product['category_name'])) {
                                        $category_slug = strtolower($product['category_name']);
                                    } elseif (isset($cat['name'])) {
                                        $category_slug = strtolower($cat['name']);
                                    }
                                    if ($category_slug === 'kopi') $icon = 'fa-mug-hot';
                                    elseif ($category_slug === 'non-kopi' || $category_slug === 'nonkopi' || stripos($category_slug, 'non') !== false) $icon = 'fa-cup';
                                    elseif (stripos($category_slug, 'makanan') !== false) $icon = 'fa-utensils';
                                    elseif (stripos($category_slug, 'camilan') !== false || stripos($category_slug, 'snack') !== false) $icon = 'fa-cookie';
                                    elseif (stripos($category_slug, 'matcha') !== false || stripos($category_slug, 'teh') !== false) $icon = 'fa-leaf';
                                    ?>
                                    <i class="fas <?php echo $icon; ?> fa-3x text-secondary"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body text-center p-4 d-flex flex-column justify-content-between align-items-center h-100">
                                <h4 class="card-title mb-2 menu-card-title">
                                    <?php echo $product['name']; ?>
                                </h4>
                                <?php if (!empty($product['description'])): ?>
                                    <p class="card-text mb-3 menu-card-desc">
                                        <?php echo $product['description']; ?>
                                    </p>
                                <?php else: ?>
                                    <div class="menu-card-desc-spacer"></div>
                                <?php endif; ?>
                                <p class="card-text mt-auto menu-card-price">
                                    <?php echo format_rupiah($product['price']); ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($ice_products)): ?>
                <div>
                    <h4 class="text-2xl font-serif font-bold italic text-omah-green mb-6">Ice Coffee</h4>
                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 lg:gap-10 coffee-menu-grid">
                        <?php foreach($ice_products as $product):
                            $image_file = !empty($product['image']) ? basename($product['image']) : '';
                            $image_path = $image_file ? UPLOAD_PATH . 'products/' . $image_file : '';
                            $has_image = $image_file && is_file($image_path);
                        ?>
                        <div class="card shadow-sm h-100 border-0">
                            <?php if ($has_image): ?>
                                <div class="menu-card-media">
                                    <img src="<?php echo UPLOAD_URL . 'products/' . rawurlencode($image_file); ?>" class="card-img-top menu-card-image menu-card-image-bottom" alt="<?php echo $product['name']; ?>">
                                </div>
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center bg-light menu-card-fallback">
                                    <?php 
                                    $icon = 'fa-coffee';
                                    $category_slug = '';
                                    if (!empty($product['category_name'])) {
                                        $category_slug = strtolower($product['category_name']);
                                    } elseif (isset($cat['name'])) {
                                        $category_slug = strtolower($cat['name']);
                                    }
                                    if ($category_slug === 'kopi') $icon = 'fa-mug-hot';
                                    elseif ($category_slug === 'non-kopi' || $category_slug === 'nonkopi' || stripos($category_slug, 'non') !== false) $icon = 'fa-cup';
                                    elseif (stripos($category_slug, 'makanan') !== false) $icon = 'fa-utensils';
                                    elseif (stripos($category_slug, 'camilan') !== false || stripos($category_slug, 'snack') !== false) $icon = 'fa-cookie';
                                    elseif (stripos($category_slug, 'matcha') !== false || stripos($category_slug, 'teh') !== false) $icon = 'fa-leaf';
                                    ?>
                                    <i class="fas <?php echo $icon; ?> fa-3x text-secondary"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body text-center p-4 d-flex flex-column justify-content-between align-items-center h-100">
                                <h4 class="card-title mb-2 menu-card-title">
                                    <?php echo $product['name']; ?>
                                </h4>
                                <?php if (!empty($product['description'])): ?>
                                    <p class="card-text mb-3 menu-card-desc">
                                        <?php echo $product['description']; ?>
                                    </p>
                                <?php else: ?>
                                    <div class="menu-card-desc-spacer"></div>
                                <?php endif; ?>
                                <p class="card-text mt-auto menu-card-price">
                                    <?php echo format_rupiah($product['price']); ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

            <?php elseif (($cat['slug'] ?? '') === 'makanan'): ?>
            <?php
                $mie_products = [];
                $other_food_products = [];

                foreach ($products as $product) {
                    $food_type = strtolower($product['food_type'] ?? '');

                    if ($food_type === 'mie') {
                        $mie_products[] = $product;
                        continue;
                    }

                    if ($food_type === 'other') {
                        $other_food_products[] = $product;
                        continue;
                    }

                    $source_text = strtolower(($product['name'] ?? '') . ' ' . ($product['description'] ?? '') . ' ' . ($product['slug'] ?? ''));
                    $is_mie =
                        stripos($source_text, 'mie') !== false ||
                        stripos($source_text, 'bakmi') !== false;

                    if ($is_mie) {
                        $mie_products[] = $product;
                    } else {
                        $other_food_products[] = $product;
                    }
                }
            ?>

            <?php if (!empty($mie_products)): ?>
            <div class="mb-12">
                <h4 class="text-2xl font-serif font-bold italic text-omah-green mb-6">Menu Mie</h4>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 lg:gap-10">
                    <?php foreach($mie_products as $product):
                        $image_file = !empty($product['image']) ? basename($product['image']) : '';
                        $image_path = $image_file ? UPLOAD_PATH . 'products/' . $image_file : '';
                        $has_image = $image_file && is_file($image_path);
                    ?>
                    <div class="card shadow-sm h-100 border-0">
                        <?php if ($has_image): ?>
                            <div class="menu-card-media">
                                <img src="<?php echo UPLOAD_URL . 'products/' . rawurlencode($image_file); ?>" class="card-img-top menu-card-image" alt="<?php echo $product['name']; ?>">
                            </div>
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center bg-light menu-card-fallback">
                                <?php 
                                $icon = 'fa-coffee';
                                $category_slug = '';
                                if (!empty($product['category_name'])) {
                                    $category_slug = strtolower($product['category_name']);
                                } elseif (isset($cat['name'])) {
                                    $category_slug = strtolower($cat['name']);
                                }
                                if ($category_slug === 'kopi') $icon = 'fa-mug-hot';
                                elseif ($category_slug === 'non-kopi' || $category_slug === 'nonkopi' || stripos($category_slug, 'non') !== false) $icon = 'fa-cup';
                                elseif (stripos($category_slug, 'makanan') !== false) $icon = 'fa-utensils';
                                elseif (stripos($category_slug, 'camilan') !== false || stripos($category_slug, 'snack') !== false) $icon = 'fa-cookie';
                                elseif (stripos($category_slug, 'matcha') !== false || stripos($category_slug, 'teh') !== false) $icon = 'fa-leaf';
                                ?>
                                <i class="fas <?php echo $icon; ?> fa-3x text-secondary"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body text-center p-4 d-flex flex-column justify-content-between align-items-center h-100">
                            <h4 class="card-title mb-2 menu-card-title">
                                <?php echo $product['name']; ?>
                            </h4>
                            <?php if (!empty($product['description'])): ?>
                                <p class="card-text mb-3 menu-card-desc">
                                    <?php echo $product['description']; ?>
                                </p>
                            <?php else: ?>
                                <div class="menu-card-desc-spacer"></div>
                            <?php endif; ?>
                            <p class="card-text mt-auto menu-card-price">
                                <?php echo format_rupiah($product['price']); ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($other_food_products)): ?>
            <div>
                <h4 class="text-2xl font-serif font-bold italic text-omah-green mb-6">Menu Makanan Lainnya</h4>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 lg:gap-10">
                    <?php foreach($other_food_products as $product):
                        $image_file = !empty($product['image']) ? basename($product['image']) : '';
                        $image_path = $image_file ? UPLOAD_PATH . 'products/' . $image_file : '';
                        $has_image = $image_file && is_file($image_path);
                    ?>
                    <div class="card shadow-sm h-100 border-0">
                        <?php if ($has_image): ?>
                            <div class="menu-card-media">
                                <img src="<?php echo UPLOAD_URL . 'products/' . rawurlencode($image_file); ?>" class="card-img-top menu-card-image" alt="<?php echo $product['name']; ?>">
                            </div>
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center bg-light menu-card-fallback">
                                <?php 
                                $icon = 'fa-coffee';
                                $category_slug = '';
                                if (!empty($product['category_name'])) {
                                    $category_slug = strtolower($product['category_name']);
                                } elseif (isset($cat['name'])) {
                                    $category_slug = strtolower($cat['name']);
                                }
                                if ($category_slug === 'kopi') $icon = 'fa-mug-hot';
                                elseif ($category_slug === 'non-kopi' || $category_slug === 'nonkopi' || stripos($category_slug, 'non') !== false) $icon = 'fa-cup';
                                elseif (stripos($category_slug, 'makanan') !== false) $icon = 'fa-utensils';
                                elseif (stripos($category_slug, 'camilan') !== false || stripos($category_slug, 'snack') !== false) $icon = 'fa-cookie';
                                elseif (stripos($category_slug, 'matcha') !== false || stripos($category_slug, 'teh') !== false) $icon = 'fa-leaf';
                                ?>
                                <i class="fas <?php echo $icon; ?> fa-3x text-secondary"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body text-center p-4 d-flex flex-column justify-content-between align-items-center h-100">
                            <h4 class="card-title mb-2 menu-card-title">
                                <?php echo $product['name']; ?>
                            </h4>
                            <?php if (!empty($product['description'])): ?>
                                <p class="card-text mb-3 menu-card-desc">
                                    <?php echo $product['description']; ?>
                                </p>
                            <?php else: ?>
                                <div class="menu-card-desc-spacer"></div>
                            <?php endif; ?>
                            <p class="card-text mt-auto menu-card-price">
                                <?php echo format_rupiah($product['price']); ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php else: ?>
            <?php
                $typed_groups = [];
                $untyped_products = [];

                foreach ($products as $product) {
                    $menu_type = trim($product['menu_type'] ?? '');
                    if ($menu_type !== '') {
                        if (!isset($typed_groups[$menu_type])) {
                            $typed_groups[$menu_type] = [];
                        }
                        $typed_groups[$menu_type][] = $product;
                    } else {
                        $untyped_products[] = $product;
                    }
                }
            ?>

            <?php if (!empty($typed_groups)): ?>
                <?php foreach($typed_groups as $type_name => $typed_products): ?>
                <div class="mb-12">
                    <?php if (strtolower(trim($type_name)) !== strtolower(trim($cat['name']))): ?>
                    <h4 class="text-2xl font-serif font-bold italic text-omah-green mb-6"><?php echo htmlspecialchars($type_name); ?></h4>
                    <?php endif; ?>
                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 lg:gap-10">
                        <?php foreach($typed_products as $product):
                            $image_file = !empty($product['image']) ? basename($product['image']) : '';
                            $image_path = $image_file ? UPLOAD_PATH . 'products/' . $image_file : '';
                            $has_image = $image_file && is_file($image_path);
                        ?>
                        <div class="card shadow-sm h-100 border-0">
                            <?php if ($has_image): ?>
                                <div class="menu-card-media">
                                    <img src="<?php echo UPLOAD_URL . 'products/' . rawurlencode($image_file); ?>" class="card-img-top menu-card-image" alt="<?php echo $product['name']; ?>">
                                </div>
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center bg-light menu-card-fallback">
                                    <?php 
                                    $icon = 'fa-coffee';
                                    $category_slug = '';
                                    if (!empty($product['category_name'])) {
                                        $category_slug = strtolower($product['category_name']);
                                    } elseif (isset($cat['name'])) {
                                        $category_slug = strtolower($cat['name']);
                                    }
                                    if ($category_slug === 'kopi') $icon = 'fa-mug-hot';
                                    elseif ($category_slug === 'non-kopi' || $category_slug === 'nonkopi' || stripos($category_slug, 'non') !== false) $icon = 'fa-cup';
                                    elseif (stripos($category_slug, 'makanan') !== false) $icon = 'fa-utensils';
                                    elseif (stripos($category_slug, 'camilan') !== false || stripos($category_slug, 'snack') !== false) $icon = 'fa-cookie';
                                    elseif (stripos($category_slug, 'matcha') !== false || stripos($category_slug, 'teh') !== false) $icon = 'fa-leaf';
                                    ?>
                                    <i class="fas <?php echo $icon; ?> fa-3x text-secondary"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body text-center p-4 d-flex flex-column justify-content-between align-items-center h-100">
                                <h4 class="card-title mb-2 menu-card-title">
                                    <?php echo $product['name']; ?>
                                </h4>
                                <?php if (!empty($product['description'])): ?>
                                    <p class="card-text mb-3 menu-card-desc">
                                        <?php echo $product['description']; ?>
                                    </p>
                                <?php else: ?>
                                    <div class="menu-card-desc-spacer"></div>
                                <?php endif; ?>
                                <p class="card-text mt-auto menu-card-price">
                                    <?php echo format_rupiah($product['price']); ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (!empty($untyped_products)): ?>
            <div>
                <?php if (!empty($typed_groups)): ?>
                <h4 class="text-2xl font-serif font-bold italic text-omah-green mb-6">Lainnya</h4>
                <?php endif; ?>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 lg:gap-10">
                    <?php foreach($untyped_products as $product):
                        $image_file = !empty($product['image']) ? basename($product['image']) : '';
                        $image_path = $image_file ? UPLOAD_PATH . 'products/' . $image_file : '';
                        $has_image = $image_file && is_file($image_path);
                    ?>
                    <div class="card shadow-sm h-100 border-0">
                        <?php if ($has_image): ?>
                            <div class="menu-card-media">
                                <img src="<?php echo UPLOAD_URL . 'products/' . rawurlencode($image_file); ?>" class="card-img-top menu-card-image" alt="<?php echo $product['name']; ?>">
                            </div>
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center bg-light menu-card-fallback">
                                <?php 
                                $icon = 'fa-coffee';
                                $category_slug = '';
                                if (!empty($product['category_name'])) {
                                    $category_slug = strtolower($product['category_name']);
                                } elseif (isset($cat['name'])) {
                                    $category_slug = strtolower($cat['name']);
                                }
                                if ($category_slug === 'kopi') $icon = 'fa-mug-hot';
                                elseif ($category_slug === 'non-kopi' || $category_slug === 'nonkopi' || stripos($category_slug, 'non') !== false) $icon = 'fa-cup';
                                elseif (stripos($category_slug, 'makanan') !== false) $icon = 'fa-utensils';
                                elseif (stripos($category_slug, 'camilan') !== false || stripos($category_slug, 'snack') !== false) $icon = 'fa-cookie';
                                elseif (stripos($category_slug, 'matcha') !== false || stripos($category_slug, 'teh') !== false) $icon = 'fa-leaf';
                                ?>
                                <i class="fas <?php echo $icon; ?> fa-3x text-secondary"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body text-center p-4 d-flex flex-column justify-content-between align-items-center h-100">
                            <h4 class="card-title mb-2 menu-card-title">
                                <?php echo $product['name']; ?>
                            </h4>
                            <?php if (!empty($product['description'])): ?>
                                <p class="card-text mb-3 menu-card-desc">
                                    <?php echo $product['description']; ?>
                                </p>
                            <?php else: ?>
                                <div class="menu-card-desc-spacer"></div>
                            <?php endif; ?>
                            <p class="card-text mt-auto menu-card-price">
                                <?php echo format_rupiah($product['price']); ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>


<?php include 'includes/footer.php'; ?>
