<?php
$footer_wa_number = preg_replace('/\D+/', '', get_setting('whatsapp', '6281234567890'));
$footer_wa_link = 'https://wa.me/' . $footer_wa_number;
?>
<footer id="footer" class="bg-gradient-to-b from-omah-green to-[#4a2f20] text-white pt-24 pb-8 px-6 relative overflow-hidden">
    <!-- Decorative elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-omah-gold/5 rounded-full -mr-48 -mt-48 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-omah-gold/5 rounded-full -ml-36 -mb-36 pointer-events-none"></div>
    
    <div class="max-w-7xl mx-auto relative z-10">
        <!-- Main Footer Grid Responsive -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 sm:gap-6 lg:gap-8 mb-10 lg:mb-16 text-xs sm:text-sm md:text-base">
            <!-- Brand & About -->
            <div class="space-y-4 lg:col-span-2 w-full">
                <div>
                    <div class="text-4xl font-serif font-bold text-white tracking-widest uppercase mb-3">
                        OMAH<br>PERTELON
                    </div>
                    <div class="h-1 w-16 bg-gradient-to-r from-omah-gold to-yellow-400"></div>
                </div>
                <p class="text-gray-100 italic font-serif leading-relaxed text-sm">"Dimana kehangatan rumah bertemu di titik paling tenang. Nikmati cita rasa autentik dengan suasana yang menenangkan yang menyentuh hati."</p>
                
                <!-- Social Media Icons -->
                <div class="space-y-4 pt-4">
                    <h5 class="text-xs font-bold text-yellow-300 uppercase tracking-widest">Ikuti Kami di Media Sosial</h5>
                    <div class="flex gap-4">
                        <?php
                        $footer_instagram = ltrim((string) get_setting('instagram', '@omah_pertelon'), '@');
                        ?>
                        <a href="https://www.instagram.com/<?php echo urlencode($footer_instagram); ?>/" target="_blank" class="bg-white/10 hover:bg-omah-gold text-white w-12 h-12 rounded-full flex items-center justify-center transition duration-300 hover:scale-125 hover:shadow-lg border border-white/20 hover:border-omah-gold">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <?php $tiktok_url = get_setting('tiktok', 'https://www.tiktok.com/@omahpertelon'); ?>
                        <a href="<?php echo htmlspecialchars($tiktok_url); ?>" target="_blank" class="bg-white/10 hover:bg-omah-gold text-white w-12 h-12 rounded-full flex items-center justify-center transition duration-300 hover:scale-125 hover:shadow-lg border border-white/20 hover:border-omah-gold">
                            <i class="fab fa-tiktok text-lg"></i>
                        </a>
                        <a href="<?php echo $footer_wa_link; ?>" target="_blank" class="bg-white/10 hover:bg-green-500 text-white w-12 h-12 rounded-full flex items-center justify-center transition duration-300 hover:scale-125 hover:shadow-lg border border-white/20 hover:border-green-500">
                            <i class="fab fa-whatsapp text-lg"></i>
                        </a>
                        <a href="https://www.google.com/maps/search/omah+pertelon" target="_blank" class="bg-white/10 hover:bg-red-500 text-white w-12 h-12 rounded-full flex items-center justify-center transition duration-300 hover:scale-125 hover:shadow-lg border border-white/20 hover:border-red-500">
                            <i class="fab fa-google text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Navigasi -->
            <div class="space-y-4 md:col-span-1 w-full">
                <div>
                    <h4 class="font-bold text-base text-white uppercase tracking-wider mb-4 font-serif">Menu</h4>
                    <div class="h-1 w-12 bg-gradient-to-r from-omah-gold to-yellow-400"></div>
                </div>
                <ul class="space-y-3">
                    <li><a href="index.php" class="text-gray-200 hover:text-white hover:translate-x-1 transition flex items-center gap-2 text-sm">
                        <i class="fas fa-coffee text-omah-gold text-xs"></i> Beranda
                    </a></li>
                    <li><a href="about.php" class="text-gray-200 hover:text-white hover:translate-x-1 transition flex items-center gap-2 text-sm">
                        <i class="fas fa-info-circle text-omah-gold text-xs"></i> Tentang Kami
                    </a></li>
                    <li><a href="menu.php" class="text-gray-200 hover:text-white hover:translate-x-1 transition flex items-center gap-2 text-sm">
                        <i class="fas fa-utensils text-omah-gold text-xs"></i> Menu
                    </a></li>
                    <li><a href="services.php" class="text-gray-200 hover:text-white hover:translate-x-1 transition flex items-center gap-2 text-sm">
                        <i class="fas fa-concierge-bell text-omah-gold text-xs"></i> Layanan
                    </a></li>
                    <li><a href="gallery.php" class="text-gray-200 hover:text-white hover:translate-x-1 transition flex items-center gap-2 text-sm">
                        <i class="fas fa-images text-omah-gold text-xs"></i> Galeri
                    </a></li>
                </ul>
            </div>

            <!-- Jam Operasional -->
            <div class="space-y-4 md:col-span-1 w-full">
                <div>
                    <h4 class="font-bold text-base text-white uppercase tracking-wider mb-4 font-serif">Jam Operasional</h4>
                    <div class="h-1 w-12 bg-gradient-to-r from-omah-gold to-yellow-400"></div>
                </div>
                <div class="space-y-3 text-sm">
                    <?php
                    $footer_open_hours = get_setting('open_hours', "Senin - Minggu: 08:00 - 22:30\nJumat: 16:00 - 22:30");
                    $footer_lines = preg_split('/\r?\n/', $footer_open_hours);
                    foreach ($footer_lines as $line) {
                        if (trim($line) === '') continue;
                        if (preg_match('/^([^:]+):\s*(.+)$/', $line, $m)) {
                            echo '<div class="flex justify-between items-center bg-white/5 px-2 py-1 rounded hover:bg-white/10 transition text-xs sm:text-sm md:text-base">';
                            echo '<span class="text-gray-200 break-words">' . htmlspecialchars($m[1]) . '</span>';
                            echo '<span class="text-white font-bold break-words">' . htmlspecialchars($m[2]) . '</span>';
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </div>

            <!-- Kontak Info -->
            <div class="space-y-4 md:col-span-1 w-full">
                <div>
                    <h4 class="font-bold text-base text-white uppercase tracking-wider mb-4 font-serif">Hubungi Kami</h4>
                    <div class="h-1 w-12 bg-gradient-to-r from-omah-gold to-yellow-400"></div>
                </div>
                <div class="space-y-4">
                    <div class="flex gap-3 items-start bg-white/5 p-3 rounded hover:bg-white/10 transition">
                        <?php $footer_phone = get_setting('phone', '+62 812-3456-7890'); ?>
                        <i class="fas fa-phone text-omah-gold mt-1 text-base sm:text-lg flex-shrink-0"></i>
                        <div class="text-xs sm:text-sm md:text-base break-all">
                            <p class="text-gray-400 mb-1">Telepon</p>
                            <a href="tel:<?php echo htmlspecialchars($footer_phone); ?>" class="text-white hover:text-omah-gold font-semibold transition block"><?php echo htmlspecialchars($footer_phone); ?></a>
                        </div>
                    </div>
                    <div class="flex gap-3 items-start bg-white/5 p-3 rounded hover:bg-white/10 transition">
                        <?php $footer_email = get_setting('email', 'info@omahpertelon.com'); ?>
                        <i class="fas fa-envelope text-omah-gold mt-1 text-base sm:text-lg flex-shrink-0"></i>
                        <div class="text-xs sm:text-sm md:text-base break-all">
                            <p class="text-gray-400 mb-1">Email</p>
                            <a href="mailto:<?php echo htmlspecialchars($footer_email); ?>" class="text-white hover:text-omah-gold font-semibold transition break-all"><?php echo htmlspecialchars($footer_email); ?></a>
                        </div>
                    </div>
                    <div class="flex gap-3 items-start bg-white/5 p-3 rounded hover:bg-white/10 transition">
                        <?php $footer_address = get_setting('address', 'Jl. Raya Sidoarjo No. 123, Sidoarjo'); ?>
                        <i class="fas fa-map-marker-alt text-omah-gold mt-1 text-base sm:text-lg flex-shrink-0"></i>
                        <div class="text-xs sm:text-sm md:text-base break-all">
                            <p class="text-gray-400 mb-1">Lokasi</p>
                            <p class="text-white leading-tight"><?php echo htmlspecialchars($footer_address); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-white/10 my-12"></div>

        <!-- Bottom Footer -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <!-- Copyright -->
            <div class="text-xs text-gray-300 italic font-serif text-center md:text-left leading-relaxed">
                <p class="font-semibold text-white mb-1">&copy; <?php echo date("Y"); ?> Omah Pertelon</p>
                <p class="text-gray-400">Selaras dengan Alam, Dekat dengan Hati.</p>
            </div>

            <!-- Badges -->
            <div class="flex gap-8 shrink-0">
                <div class="flex flex-col items-center gap-1 text-center text-xs hover:text-white transition">
                    <i class="fas fa-lock text-omah-gold text-xl"></i>
                    <span class="text-white">Aman & Terpercaya</span>
                </div>
                <div class="flex flex-col items-center gap-1 text-center text-xs hover:text-white transition">
                    <i class="fas fa-heart text-omah-gold text-xl"></i>
                    <span class="text-white">Komunitas Terus Bertumbuh</span>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="text-xs text-center md:text-right space-y-1">
                <p class="text-gray-400">Navigasi Cepat</p>
                <div class="flex gap-3 text-gray-300">
                    <a href="index.php#location" class="text-white hover:text-omah-gold transition">Hubungi</a>
                    <span class="text-white/20">|</span>
                    <a href="about.php" class="text-white hover:text-omah-gold transition">Tentang</a>
                    <span class="text-white/20">|</span>
                    <a href="menu.php" class="text-white hover:text-omah-gold transition">Menu</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="<?php echo runtime_site_url(); ?>/assets/js/script.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/script.js'); ?>"></script>
</body>
</html>
