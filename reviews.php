<?php
require_once 'config/config.php';
$page_title = 'Ulasan & Review';
$active_page = 'reviews';

// Get testimonials dari DB
$testimonials = db_get_all("
    SELECT * FROM testimonials 
    WHERE is_active = 1 
    ORDER BY created_at DESC
");

if (empty($testimonials)) {
    $testimonials = [];
}

// Untuk tampilan showcase di halaman review: tampilkan maksimal 3 testimonial
$review_showcase = array_slice($testimonials, 0, 3);

// Hitung rating rata-rata dari DB
$rating_row = db_get_row("SELECT AVG(rating) as avg_rating FROM testimonials WHERE is_active = 1");
$avg_rating  = $rating_row && $rating_row['avg_rating'] !== null
    ? number_format((float)$rating_row['avg_rating'], 1)
    : '0.0';

// Ambil stats dari settings
$pelanggan_puas        = get_setting('pelanggan_puas')        ?: '0';
$tahun_berdiri         = get_setting('tahun_berdiri')         ?: '1';
$google_maps_review_url = get_setting('google_maps_review_url') ?: '';

include 'includes/header.php';
?>


<section class="reviews-page py-24 px-6 bg-omah-cream min-h-screen">
    <div class="max-w-7xl mx-auto reviews-content-wrap">
        <!-- Hero Section -->
        <div class="text-center mb-16">
            <h3 class="text-omah-green text-sm font-bold tracking-widest uppercase mb-4">Kepuasan Pelanggan</h3>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-serif font-bold italic text-omah-green mb-6">Apa Kata Mereka?</h2>
            <p class="text-lg text-gray-700 max-w-3xl mx-auto">Ribuan pelanggan telah merasakan pengalaman istimewa di Omah Pertelon. Baca ulasan mereka dan jadilah bagian dari komunitas kami.</p>
        </div>

        <!-- Rating Summary Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 mb-16">
            <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-md text-center min-w-0">
                <div class="text-2xl sm:text-4xl font-bold text-omah-gold mb-2"><?php echo htmlspecialchars($avg_rating); ?></div>
                <div class="flex justify-center mb-2 gap-1">
                    <?php
                    $avg_num = (float)$avg_rating;
                    for ($s = 1; $s <= 5; $s++):
                        if ($avg_num >= $s) $star_class = 'fas fa-star text-omah-gold';
                        elseif ($avg_num >= $s - 0.5) $star_class = 'fas fa-star-half-alt text-omah-gold';
                        else $star_class = 'far fa-star text-omah-gold';
                    ?>
                        <i class="<?php echo $star_class; ?>"></i>
                    <?php endfor; ?>
                </div>
                <p class="text-gray-600 text-xs sm:text-sm">Rating Rata-Rata</p>
            </div>
            <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-md text-center min-w-0">
                <div class="text-2xl sm:text-4xl font-bold text-omah-green mb-2"><?php echo count($testimonials); ?></div>
                <div class="flex justify-center mb-2">
                    <i class="fas fa-comments text-xl sm:text-2xl text-omah-gold"></i>
                </div>
                <p class="text-gray-600 text-xs sm:text-sm">Ulasan Verified</p>
            </div>
            <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-md text-center min-w-0">
                <div class="text-2xl sm:text-4xl font-bold text-omah-gold mb-2"><?php echo htmlspecialchars($pelanggan_puas); ?></div>
                <div class="flex justify-center mb-2">
                    <i class="fas fa-users text-xl sm:text-2xl text-omah-gold"></i>
                </div>
                <p class="text-gray-600 text-xs sm:text-sm">Pelanggan Puas</p>
            </div>
            <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-md text-center min-w-0">
                <div class="text-2xl sm:text-4xl font-bold text-omah-green mb-2"><?php echo htmlspecialchars($tahun_berdiri); ?> Tahun</div>
                <div class="flex justify-center mb-2">
                    <i class="fas fa-calendar text-xl sm:text-2xl text-omah-gold"></i>
                </div>
                <p class="text-gray-600 text-xs sm:text-sm">Melayani Dengan Baik</p>
            </div>
        </div>

        <!-- Reviews Grid -->
        <div class="mb-20">
            <h3 class="text-2xl sm:text-3xl font-serif font-bold text-omah-green mb-8 sm:mb-12 text-center">Testimonial Pelanggan</h3>
            <?php if (!empty($review_showcase)): ?>
                <?php
                $showcase_count = count($review_showcase);
                $focus_index = $showcase_count >= 2 ? 1 : 0;
                ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-8 reviews-testimonial-grid reviews-count-<?php echo $showcase_count; ?>">
                    <?php foreach($review_showcase as $idx => $testi): 
                        $rating = isset($testi['rating']) ? intval($testi['rating']) : 5;
                        $focus_class = ($idx === $focus_index) ? ' reviews-testimonial-card--focus' : '';
                    ?>
                    <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-md hover:shadow-lg transition border-l-4 border-omah-gold min-w-0 reviews-testimonial-card<?php echo $focus_class; ?>">
                        <!-- Rating Stars -->
                        <div class="flex gap-1 mb-4">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star text-base sm:text-lg <?php echo $i <= $rating ? 'text-omah-gold' : 'text-gray-300'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <!-- Review Message -->
                        <p class="text-gray-700 italic mb-6 leading-relaxed text-xs sm:text-base">
                            "<?php echo htmlspecialchars($testi['message']); ?>"
                        </p>
                        <!-- Customer Info -->
                        <div class="flex items-center gap-3 sm:gap-4 border-t border-omah-gold/20 pt-6">
                            <?php 
                            $image_path = !empty($testi['image']) ? UPLOAD_PATH . 'testimonials/' . $testi['image'] : '';
                            $has_image = !empty($testi['image']) && is_file($image_path);
                            ?>
                            <?php if ($has_image): ?>
                                <img src="<?php echo SITE_URL . '/assets/uploads/testimonials/' . rawurlencode($testi['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($testi['name']); ?>" 
                                         class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover">
                            <?php else: ?>
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-omah-gold/20 flex items-center justify-center text-omah-gold">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h4 class="font-bold text-omah-green text-xs sm:text-base"><?php echo htmlspecialchars($testi['name']); ?></h4>
                                <p class="text-xs sm:text-sm text-gray-600"><?php echo htmlspecialchars($testi['title'] ?? 'Pelanggan Setia'); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-16 text-gray-400">
                    <i class="fas fa-comments text-4xl sm:text-5xl mb-4"></i>
                    <p class="text-base sm:text-lg">Belum ada testimonial yang aktif.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Google Maps CTA -->
        <div id="tulis-ulasan" class="rounded-2xl shadow-lg overflow-hidden mb-16">
            <div class="bg-gradient-to-br from-[#4a2f20] to-[#2a1a10] px-6 sm:px-10 py-8 sm:py-12 text-white text-center">
                <h3 class="text-2xl sm:text-3xl font-serif font-bold italic mb-3">Pernah Berkunjung?</h3>
                <p class="text-base sm:text-lg text-white/80 mb-6">Bagikan pengalaman Anda di Google Maps dan membantu kami terus berkembang lebih baik.</p>
                <?php if ($google_maps_review_url): ?>
                <a href="<?php echo htmlspecialchars($google_maps_review_url); ?>" target="_blank" rel="noopener noreferrer"
                     class="inline-flex items-center gap-3 bg-white text-[#4a2f20] font-semibold px-6 sm:px-8 py-3 sm:py-4 rounded-full hover:bg-gray-100 transition shadow-lg text-base sm:text-lg">
                    <i class="fas fa-pencil-alt"></i>
                    Tulis Ulasan di Sini
                </a>
                <?php else: ?>
                <p class="text-white/50 text-xs sm:text-sm italic">Link Google Maps belum dikonfigurasi di pengaturan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
