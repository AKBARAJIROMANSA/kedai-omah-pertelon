<?php
require_once 'config/config.php';
$page_title = 'Welcome To Omah Pertelon';
$active_page = 'home';
$body_page_class = 'home-page';

// [PBL-FITUR] Beranda dinamis: ambil menu unggulan dan testimonial aktif dari database.
// Get featured products dari DB
try {
    $featured_products = db_get_all("
        SELECT p.*, c.name as category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.is_featured = 1 AND p.is_available = 1 
        ORDER BY p.display_order 
        LIMIT 6
    ");

    // Get testimonials dari DB (hanya yang message tidak kosong)
    $testimonials = db_get_all("
        SELECT * FROM testimonials 
        WHERE is_active = 1 AND TRIM(message) <> ''
        ORDER BY created_at DESC 
        LIMIT 3
    ");

} catch (Exception $e) {
    $featured_products = [];
    $testimonials = [];
}

$gallery_preview = [];

$collect_preview_items = function ($relative_folder) {
    $items = [];
    $absolute_folder = UPLOAD_PATH . 'gallery/' . $relative_folder . '/';

    if (!is_dir($absolute_folder)) {
        return $items;
    }

    $files = scandir($absolute_folder);
    $image_files = [];

    foreach ($files as $file) {
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            $image_files[] = $file;
        }
    }

    sort($image_files, SORT_NATURAL | SORT_FLAG_CASE);

    foreach ($image_files as $file) {
        $title = ucwords(str_replace(['-', '_'], ' ', pathinfo($file, PATHINFO_FILENAME)));
        $items[] = [
            'image' => $file,
            'folder' => $relative_folder,
            'title' => $title ?: 'Galeri Omah Pertelon'
        ];
    }

    return $items;
};

$gallery_preview = array_merge(
    $collect_preview_items('indoor'),
    $collect_preview_items('outdoor')
);

$gallery_preview = array_slice($gallery_preview, 0, 6);

$instagram_username = ltrim((string) get_setting('instagram', '@omah_pertelon'), '@');
$instagram_profile_url = 'https://www.instagram.com/' . rawurlencode($instagram_username) . '/';

function is_instagram_permalink_valid(string $permalink): bool {
    $permalink = trim($permalink);
    if ($permalink === '') {
        return false;
    }

    return (bool)preg_match('#^https?://(www\.)?instagram\.com/(p|reel|tv)/[A-Za-z0-9_-]+/?(?:\?.*)?$#i', $permalink);
}

// [PBL-FITUR] Integrasi sosial: simpan permalink Instagram manual lalu embed di frontend.
// Ambil postingan Instagram dari database (manual, tanpa API)
$instagram_posts = [];
$ig_rows = db_get_all("SELECT * FROM instagram_posts WHERE is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT 6") ?? [];
foreach ($ig_rows as $ig_row) {
    $permalink = trim((string)($ig_row['permalink'] ?? ''));
    if (!is_instagram_permalink_valid($permalink)) {
        continue;
    }

    $instagram_posts[] = [
        'permalink' => $permalink,
    ];
}

// [PBL-FITUR] Integrasi sosial: daftar video TikTok dari database untuk ditampilkan di halaman utama.
// Ambil postingan TikTok dari database (manual, tanpa API)
$tiktok_url_setting = get_setting('tiktok', 'https://www.tiktok.com/@omahpertelon');
preg_match('/@([^\/\?]+)/', $tiktok_url_setting, $_tt_match);
$tiktok_username = $_tt_match[1] ?? 'omah_pertelon';
$tiktok_profile_url = 'https://www.tiktok.com/@' . rawurlencode($tiktok_username);

$tiktok_posts = [];
$tt_rows = db_get_all("SELECT * FROM tiktok_posts WHERE is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT 6") ?? [];
foreach ($tt_rows as $tt_row) {
    preg_match('#/video/(\d+)#', $tt_row['permalink'], $vid_match);
    $tiktok_posts[] = [
        'permalink' => $tt_row['permalink'],
        'video_id'  => $vid_match[1] ?? '',
    ];
}

// Ambil background hero dari setting, pastikan URL absolut
$hero_background_url = trim(get_setting('hero_bg_image', ''));
if ($hero_background_url === '') {
    $hero_background_url = 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1800&q=80';
} elseif (!preg_match('/^https?:\/\//i', $hero_background_url)) {
    // Jika bukan URL absolut, tambahkan SITE_URL di depan
    $hero_background_url = rtrim(SITE_URL, '/') . '/' . ltrim($hero_background_url, '/');
}

include 'includes/header.php';
?>

    <!-- Hero Section -->
    <header class="relative py-20 px-4 sm:px-6 max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-12 bg-omah-cream home-hero-dynamic" data-hero-bg="<?php echo htmlspecialchars($hero_background_url, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="flex-1 w-full min-w-0 space-y-6">
            <div class="inline-block px-4 py-1 bg-omah-green/10 text-omah-green rounded-full font-semibold text-sm border border-omah-green/20">
                EST. <?php echo get_setting('est_year', '2025'); ?>
            </div>
            <h2 class="text-4xl sm:text-5xl md:text-7xl font-serif font-bold leading-tight text-omah-green">
                <?php echo get_setting('hero_title', 'Temukan Keajaiban di <br> <span class="text-omah-gold italic font-normal">Rumah Pertelon</span>'); ?>
            </h2>
            <p class="text-lg text-gray-600 max-w-lg leading-relaxed">
                <?php echo get_setting('hero_subtitle', 'Menyajikan pengalaman yang menghubungkan tradisi dengan modernitas. Sebuah tempat untuk kembali pulang dan menemukan ketenangan di setiap sudutnya.'); ?>
            </p>
            <div class="pt-4 flex flex-col sm:flex-row items-start sm:items-center gap-2.5 sm:gap-4">
                <a href="about.php" class="bg-omah-green text-omah-cream px-4 sm:px-8 py-2 sm:py-3 rounded-md font-bold shadow-lg hover:shadow-xl hover:scale-105 transition duration-300 inline-flex items-center justify-center text-center w-fit max-w-full sm:w-auto min-h-[38px] sm:min-h-[44px] text-sm sm:text-base whitespace-nowrap">
                    Pelajari Cerita Kami
                </a>
                <a href="#location" class="border-2 border-omah-green text-omah-green px-4 sm:px-8 py-2 sm:py-3 rounded-md font-bold hover:bg-omah-green hover:text-omah-cream transition duration-300 shadow-sm inline-flex items-center justify-center text-center w-fit max-w-full sm:w-auto min-h-[38px] sm:min-h-[44px] text-sm sm:text-base whitespace-nowrap">
                    Kunjungi Alamat
                </a>
            </div>
        </div>
        <div class="flex-1 w-full flex justify-center">
            <div class="relative w-full max-w-[18rem] aspect-square md:max-w-[420px] lg:max-w-[460px] group">
                <div class="absolute inset-0 bg-omah-green rounded-full opacity-10 animate-pulse group-hover:opacity-20 transition duration-1000"></div>
                <div class="absolute inset-6 md:inset-8 bg-white/70 rounded-full blur-sm"></div>
                <!-- Gambar Logo -->
                <img src="assets/uploads/Logo/Logo%20cafe%20omah%20pertelon.png" alt="Omah Pertelon Logo" class="relative z-10 w-full h-full object-contain drop-shadow-[0_10px_24px_rgba(0,0,0,0.18)] transform group-hover:scale-105 transition duration-700">
                <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 w-48 h-12 bg-black/5 blur-xl rounded-full"></div>
            </div>
        </div>
    </header>

       <!-- Menu Section (Dynamic) -->
    <!-- <section id="menu" class="py-24 px-6 bg-white">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-16 items-center">
            <div class="flex-1 w-full text-left">
                <h3 class="text-omah-green text-sm font-bold tracking-widest uppercase mb-2">Cita Rasa Kami</h3>
                <h2 class="text-4xl font-serif font-bold mb-6 italic text-left">Menu Unggulan</h2>
                <div class="space-y-6">
                    <?php if (!empty($featured_products)): foreach($featured_products as $product): ?>
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-omah-gold/20 pb-4 gap-2 sm:gap-4">
                        <div>
                            <h4 class="font-bold text-lg"><?php echo $product['name']; ?></h4>
                            <p class="text-sm text-gray-500 italic"><?php echo $product['description']; ?></p>
                        </div>
                        <span class="text-omah-green font-bold text-lg whitespace-nowrap"><?php echo format_rupiah($product['price']); ?></span>
                    </div>
                    <?php endforeach; else: ?>
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-omah-gold/20 pb-4 gap-2 sm:gap-4">
                        <div>
                            <h4 class="font-bold text-lg">Signature Coffee Omah</h4>
                            <p class="text-sm text-gray-500 italic">Espresso brew dengan rempah rahasia.</p>
                        </div>
                        <span class="text-omah-green font-bold text-lg whitespace-nowrap">Rp 25.000</span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="mt-8">
                     <a href="menu.php" class="bg-omah-green text-omah-cream px-10 py-3 rounded-full font-bold shadow-md hover:scale-105 transition inline-block text-center whitespace-nowrap">
                        Lihat Selengkapnya
                    </a>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <div class="grid grid-cols-2 gap-3 md:gap-4">
                    <?php
                    $menu_images = array_filter($featured_products, fn($p) => !empty($p['image']));
                    $menu_images = array_values($menu_images);
                    $menu_show = array_slice($menu_images, 0, 4);
                    if (!empty($menu_show)):
                        foreach ($menu_show as $idx => $p):
                            $img_url = UPLOAD_URL . 'products/' . rawurlencode($p['image']);
                            $offset_class = ($idx % 2 === 1) ? 'mt-8 md:mt-12' : '';
                    ?>
                    <div class="aspect-[4/5] rounded-2xl shadow-md border-b-4 <?php echo $idx % 2 === 0 ? 'border-omah-gold' : 'border-omah-green'; ?> overflow-hidden <?php echo $offset_class; ?>">
                        <img src="<?php echo $img_url; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                    <?php endforeach; else: ?>
                    <div class="aspect-[4/5] bg-gray-100 rounded-2xl shadow-md border-b-4 border-omah-gold opacity-90"></div>
                    <div class="aspect-[4/5] bg-gray-100 rounded-2xl shadow-md border-b-4 border-omah-green opacity-90 mt-8 md:mt-12"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section> -->

    <!-- Gallery Preview Section -->
    <!-- <section id="gallery-preview" class="py-24 px-6 bg-omah-cream/40">
        <div class="max-w-7xl mx-auto text-center">
            <div class="mb-12">
                <h3 class="text-omah-green text-sm font-bold tracking-widest uppercase mb-2">Galeri</h3>
                <h2 class="text-4xl font-serif font-bold italic">Suasana Kedai Kami</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-5 md:gap-6">
                <?php if (!empty($gallery_preview)): foreach($gallery_preview as $img): ?>
                <div class="aspect-square bg-white rounded-2xl shadow-sm border border-omah-green/10 overflow-hidden group">
                    <img src="<?php echo UPLOAD_URL . 'gallery/' . rawurlencode($img['folder']) . '/' . rawurlencode($img['image']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="<?php echo $img['title']; ?>">
                </div>
                <?php endforeach; else: ?>
                <div class="aspect-square bg-omah-green/10 rounded-2xl animate-pulse"></div>
                <div class="aspect-square bg-omah-green/10 rounded-2xl animate-pulse"></div>
                <div class="aspect-square bg-omah-green/10 rounded-2xl animate-pulse"></div>
                <div class="aspect-square bg-omah-green/10 rounded-2xl animate-pulse"></div>
                <div class="aspect-square bg-omah-green/10 rounded-2xl animate-pulse"></div>
                <div class="aspect-square bg-omah-green/10 rounded-2xl animate-pulse"></div>
                <?php endif; ?>
            </div>

            <div class="mt-10">
                <a href="gallery.php" class="bg-omah-green text-omah-cream px-8 py-3 rounded-full font-bold shadow-md hover:scale-105 transition inline-block">Lihat Semua Galeri</a>
            </div>
        </div>
    </section> -->

    <!-- Instagram Feed Section -->
    <section class="relative py-24 px-4 sm:px-6 bg-white overflow-hidden">
        <!-- Dekorasi latar halus -->
        <div class="absolute top-0 left-0 w-72 h-72 rounded-full bg-omah-green/5 -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 rounded-full bg-omah-gold/5 translate-x-1/3 translate-y-1/3 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Header -->
            <div class="text-center mb-14">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full mb-5 text-sm font-semibold border border-omah-green/20 bg-omah-green/5 text-omah-green">
                    <i class="fab fa-instagram"></i>
                    @<?php echo htmlspecialchars($instagram_username); ?>
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-serif font-bold italic text-omah-green mb-4">
                    Postingan Terbaru
                </h2>
                <p class="text-gray-500 max-w-xl mx-auto text-lg mb-8">
                    Ikuti kami di Instagram untuk update terbaru menu, suasana, dan momen spesial Omah Pertelon.
                </p>
                <a href="<?php echo htmlspecialchars($instagram_profile_url); ?>" target="_blank"
                    class="home-follow-btn inline-flex items-center justify-center gap-2 bg-omah-green hover:bg-omah-gold text-white px-5 sm:px-8 py-2.5 sm:py-3 rounded-full font-bold transition shadow-md hover:shadow-lg text-sm sm:text-base w-auto min-h-[40px] sm:min-h-[44px]">
                    <i class="fab fa-instagram text-lg"></i>
                    Follow @<?php echo htmlspecialchars($instagram_username); ?>
                </a>
            </div>

            <!-- Instagram Embed Grid -->
            <?php if (!empty($instagram_posts)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 items-start home-social-grid">
                <?php foreach ($instagram_posts as $post): ?>
                <div class="flex justify-center home-social-card">
                    <div class="ig-skeleton w-full max-w-[400px] min-h-[500px] rounded-2xl bg-gray-100 animate-pulse"></div>
                    <blockquote
                        class="instagram-media hidden home-ig-embed"
                        data-instgrm-permalink="<?php echo htmlspecialchars($post['permalink']); ?>"
                        data-instgrm-version="14"
                        style="background:#FFF; border:0; border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,0.1); max-width:400px; width:100%; padding:0; margin:0;">
                    </blockquote>
                </div>
                <?php endforeach; ?>
            </div>
            <script src="<?php echo runtime_site_url(); ?>/assets/js/index-social-embed.js?v=<?php echo filemtime(__DIR__ . '/assets/js/index-social-embed.js'); ?>"></script>
            <?php else: ?>
            <div class="text-center py-16 text-gray-300">
                <i class="fab fa-instagram text-6xl mb-4 block"></i>
                <p class="text-lg">Belum ada postingan. Tambahkan di halaman admin.</p>
            </div>
            <?php endif; ?>

            <!-- CTA bawah -->
            <div class="mt-14 text-center">
                <a href="<?php echo htmlspecialchars($instagram_profile_url); ?>" target="_blank"
                    class="inline-flex items-center gap-2 text-omah-green hover:text-omah-gold font-semibold transition">
                    Lihat semua postingan <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- TikTok Feed Section -->
    <section class="relative py-24 px-4 sm:px-6 bg-omah-cream/40 overflow-hidden">
        <div class="absolute top-0 right-0 w-72 h-72 rounded-full bg-omah-green/5 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 rounded-full bg-omah-gold/5 -translate-x-1/3 translate-y-1/3 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Header -->
            <div class="text-center mb-14">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full mb-5 text-sm font-semibold border border-omah-green/20 bg-omah-green/5 text-omah-green">
                    <i class="fab fa-tiktok"></i>
                    @<?php echo htmlspecialchars($tiktok_username); ?>
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-serif font-bold italic text-omah-green mb-4">
                    Video TikTok Terbaru
                </h2>
                <p class="text-gray-500 max-w-xl mx-auto text-lg mb-8">
                    Tonton video seru kami di TikTok — dari menu spesial hingga suasana hangat Omah Pertelon.
                </p>
                <a href="<?php echo htmlspecialchars($tiktok_profile_url); ?>" target="_blank"
                    class="home-follow-btn inline-flex items-center justify-center gap-2 bg-omah-green hover:bg-omah-gold text-white px-5 sm:px-8 py-2.5 sm:py-3 rounded-full font-bold transition shadow-md hover:shadow-lg text-sm sm:text-base w-auto min-h-[40px] sm:min-h-[44px]">
                    <i class="fab fa-tiktok text-lg"></i>
                    Follow @<?php echo htmlspecialchars($tiktok_username); ?>
                </a>
            </div>

            <!-- TikTok Embed Grid -->
            <?php if (!empty($tiktok_posts)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 items-start justify-items-center home-social-grid">
                <?php foreach ($tiktok_posts as $tt_post): ?>
                <div class="w-full flex justify-center home-social-card">
                    <blockquote
                        class="tiktok-embed home-tt-embed"
                        cite="<?php echo htmlspecialchars($tt_post['permalink']); ?>"
                        data-video-id="<?php echo htmlspecialchars($tt_post['video_id']); ?>">
                        <section>
                            <a target="_blank" href="<?php echo htmlspecialchars($tiktok_profile_url); ?>">@<?php echo htmlspecialchars($tiktok_username); ?></a>
                        </section>
                    </blockquote>
                </div>
                <?php endforeach; ?>
            </div>
            <script async src="https://www.tiktok.com/embed.js"></script>
            <?php else: ?>
            <div class="text-center py-16 text-gray-300">
                <i class="fab fa-tiktok text-6xl mb-4 block"></i>
                <p class="text-lg">Belum ada video. Tambahkan di halaman admin.</p>
            </div>
            <?php endif; ?>

            <!-- CTA bawah -->
            <div class="mt-14 text-center">
                <a href="<?php echo htmlspecialchars($tiktok_profile_url); ?>" target="_blank"
                    class="inline-flex items-center gap-2 text-omah-green hover:text-omah-gold font-semibold transition">
                    Lihat semua video <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Lokasi & Kontak (dipindah ke Beranda) -->
    <section id="location" class="py-24 px-4 sm:px-6 bg-omah-cream">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-14">
                <h3 class="text-omah-green text-sm font-bold tracking-widest uppercase mb-3">Kunjungi Kami</h3>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-serif font-bold italic text-omah-green mb-4">Lokasi</h2>
                <p class="text-gray-700 max-w-3xl mx-auto">Temukan kami dengan mudah dan hubungi kapan saja untuk informasi menu, reservasi, atau pertanyaan lainnya.</p>
            </div>
           

                </div>

                <div class="bg-white rounded-2xl overflow-hidden shadow-md border border-omah-gold/15 lg:col-span-3">
                    <?php $maps_url_home = get_setting('maps_embed_url', ''); ?>
                    <?php if ($maps_url_home): ?>
                    <iframe src="<?php echo htmlspecialchars($maps_url_home); ?>" width="100%" height="720" class="home-map-frame" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <?php else: ?>
                    <div class="flex items-center justify-center h-[320px] sm:h-[720px] text-gray-400 flex-col gap-4 italic">
                        <i class="fas fa-map text-4xl sm:text-5xl"></i>
                        <p class="text-xs sm:text-sm">Belum ada embed peta. Isi di Admin -> Pengaturan.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
