<?php
require_once 'config/config.php';
$page_title = 'Layanan Kami';
$active_page = 'services';
$wa_number = preg_replace('/\D+/', '', get_setting('whatsapp', '6281234567890'));
$wa_link = 'https://wa.me/' . $wa_number;
include 'includes/header.php';
?>

<!-- Section Judul & Deskripsi -->

<section class="services-page py-24 px-6 bg-omah-cream min-h-screen">
    <div class="max-w-7xl mx-auto services-content-wrap">
        <div class="text-center mb-16">
            <h4 class="text-sm sm:text-base font-bold tracking-widest uppercase mb-4 text-black">PENGALAMAN KAMI</h4>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-serif font-bold italic mb-4 text-black">Layanan & Fasilitas Premium</h1>
            <p class="text-lg text-gray-700 max-w-3xl mx-auto">Kami menyediakan berbagai layanan untuk memastikan setiap kunjungan Anda menciptakan momen istimewa dan tak terlupakan.</p>
        </div>

        <!-- Pilihan Layanan (semua jenis layanan dalam satu grid) -->
        <div class="mb-20">
            <div class="text-center mb-10">
                <h5 class="text-sm font-bold tracking-widest uppercase mb-2 text-omah-green">PILIHAN KAMI</h5>
                <h2 class="text-3xl sm:text-4xl font-serif font-bold italic">Jenis Layanan</h2>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-10 services-options-grid">
                <!-- Dine-In -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl shadow group hover:shadow-xl transition-all duration-300 border-l-4 border-omah-gold/60 flex flex-col min-w-0">
                    <div class="flex items-center mb-4 text-omah-gold">
                        <i class="fas fa-utensils text-2xl mr-3"></i>
                        <h3 class="text-xl sm:text-2xl font-bold font-serif">Dine-In</h3>
                    </div>
                    <p class="text-gray-600 mb-4 text-sm sm:text-base">Nikmati suasana nyaman di dalam atau outdoor dengan dekorasi estetik. Cocok untuk santai, kerja, atau berkumpul bersama teman dan keluarga.</p>
                    <ul class="text-omah-gold space-y-1 text-sm sm:text-base">
                        <li><i class="fas fa-check mr-2"></i>Area Indoor & Outdoor</li>
                        <li><i class="fas fa-check mr-2"></i>WiFi & Charging Station</li>
                        <li><i class="fas fa-check mr-2"></i>Ventilasi Baik</li>
                    </ul>
                </div>
                <!-- Take-Away -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl shadow group hover:shadow-xl transition-all duration-300 border-l-4 border-omah-gold/60 flex flex-col min-w-0">
                    <div class="flex items-center mb-4 text-omah-gold">
                        <i class="fas fa-bag-shopping text-2xl mr-3"></i>
                        <h3 class="text-xl sm:text-2xl font-bold font-serif">Take-Away</h3>
                    </div>
                    <p class="text-gray-600 mb-4 text-sm sm:text-base">Pesan melalui WhatsApp atau langsung datang ke toko. Menu kami dikemas dengan rapi dan premium untuk kenyamanan perjalanan Anda.</p>
                    <ul class="text-omah-gold space-y-1 text-sm sm:text-base">
                        <li><i class="fas fa-check mr-2"></i>Packaging Premium</li>
                        <li><i class="fas fa-check mr-2"></i>Siap 15-30 menit</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Fasilitas -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h3 class="text-omah-green text-sm font-bold tracking-widest uppercase mb-2">Kenyamanan Anda</h3>
                <h2 class="text-3xl sm:text-4xl font-serif font-bold italic text-omah-green">Fasilitas Premium</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6">
                <div class="bg-white p-5 sm:p-8 rounded-2xl shadow text-center flex flex-col items-center justify-center min-w-0">
                    <i class="fas fa-wifi text-3xl sm:text-4xl text-omah-gold mb-4"></i>
                    <h4 class="font-bold text-omah-green mb-2 text-base sm:text-xl">WiFi Gratis</h4>
                    <p class="text-gray-600 text-xs sm:text-base">Koneksi internet cepat & stabil untuk bekerja atau browsing</p>
                </div>
                <div class="bg-white p-5 sm:p-8 rounded-2xl shadow text-center flex flex-col items-center justify-center min-w-0">
                    <i class="fas fa-plug text-3xl sm:text-4xl text-omah-gold mb-4"></i>
                    <h4 class="font-bold text-omah-green mb-2 text-base sm:text-xl">Charging Station</h4>
                    <p class="text-gray-600 text-xs sm:text-base">Stop kontak tersedia di setiap sudut untuk charge gadget</p>
                </div>
                <div class="bg-white p-5 sm:p-8 rounded-2xl shadow text-center flex flex-col items-center justify-center min-w-0">
                    <i class="fas fa-car text-3xl sm:text-4xl text-omah-gold mb-4"></i>
                    <h4 class="font-bold text-omah-green mb-2 text-base sm:text-xl">Parkir Luas</h4>
                    <p class="text-gray-600 text-xs sm:text-base">Area parkir yang cukup untuk motor & mobil</p>
                </div>
                <div class="bg-white p-5 sm:p-8 rounded-2xl shadow text-center flex flex-col items-center justify-center min-w-0">
                    <i class="fas fa-music text-3xl sm:text-4xl text-omah-gold mb-4"></i>
                    <h4 class="font-bold text-omah-green mb-2 text-base sm:text-xl">Musik & Suasana</h4>
                    <p class="text-gray-600 text-xs sm:text-base">Musik latar yang nyaman & suasana cozy</p>
                </div>
                <div class="bg-white p-5 sm:p-8 rounded-2xl shadow text-center flex flex-col items-center justify-center min-w-0">
                    <i class="fas fa-restroom text-3xl sm:text-4xl text-omah-gold mb-4"></i>
                    <h4 class="font-bold text-omah-green mb-2 text-base sm:text-xl">Restroom Bersih</h4>
                    <p class="text-gray-600 text-xs sm:text-base">Toilet bersih & terawat dengan perlengkapan lengkap</p>
                </div>
                <div class="bg-white p-5 sm:p-8 rounded-2xl shadow text-center flex flex-col items-center justify-center min-w-0">
                    <i class="fas fa-tree text-3xl sm:text-4xl text-omah-gold mb-4"></i>
                    <h4 class="font-bold text-omah-green mb-2 text-base sm:text-xl">Area Outdoor</h4>
                    <p class="text-gray-600 text-xs sm:text-base">Tersedia area outdoor yang asri dan nyaman untuk bersantai.</p>
                </div>
            </div>
        </div>

        <!-- Booking Section Dinamis -->
        <!-- <div class="bg-gradient-to-br from-[#4a2f20] to-[#2a1a10] rounded-2xl p-8 sm:p-12 text-white text-center mt-16">
            <h3 class="text-2xl sm:text-4xl font-serif font-bold italic mb-6">Siap Memesan?</h3>
            <p class="text-base sm:text-lg mb-8 text-white/80">Hubungi kami melalui berbagai channel yang tersedia untuk konfirmasi pesanan Anda.</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-8">
                <a href="<?php echo $wa_link; ?>" target="_blank" class="bg-white/10 backdrop-blur-sm p-6 rounded-xl hover:bg-omah-gold/30 border border-white/10 hover:border-omah-gold/50 transition group flex flex-col items-center min-w-0">
                    <i class="fab fa-whatsapp text-omah-gold text-3xl mb-3 block group-hover:scale-110 transition"></i>
                    <p class="font-semibold text-white">WhatsApp</p>
                    <p class="text-sm text-white/70">Pesan & chat langsung</p>
                </a>
                <a href="tel:<?php echo preg_replace('/\D+/', '', get_setting('phone')); ?>" class="bg-white/10 backdrop-blur-sm p-6 rounded-xl hover:bg-omah-gold/30 border border-white/10 hover:border-omah-gold/50 transition group flex flex-col items-center min-w-0">
                    <i class="fas fa-phone text-omah-gold text-3xl mb-3 block group-hover:scale-110 transition"></i>
                    <p class="font-semibold text-white">Telepon</p>
                    <p class="text-sm text-white/70">Hubungi kami</p>
                </a>
                <a href="<?php echo htmlspecialchars(get_setting('instagram')); ?>" target="_blank" class="bg-white/10 backdrop-blur-sm p-6 rounded-xl hover:bg-omah-gold/30 border border-white/10 hover:border-omah-gold/50 transition group flex flex-col items-center min-w-0">
                    <i class="fab fa-instagram text-omah-gold text-3xl mb-3 block group-hover:scale-110 transition"></i>
                    <p class="font-semibold text-white">Instagram</p>
                    <p class="text-sm text-white/70">DM kami</p>
                </a>
            </div>
            <p class="text-xs sm:text-sm text-white/60">Jam operasional: <?php echo nl2br(htmlspecialchars(get_setting('open_hours', 'Senin-Jumat 09:00-21:00 | Sabtu-Minggu 08:00-22:00'))); ?></p>
        </div>
    </div> -->
</section>

<?php include 'includes/footer.php'; ?>
