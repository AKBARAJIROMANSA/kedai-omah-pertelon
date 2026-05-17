<?php
require_once 'config/config.php';
$page_title = 'Profil Kami';
$active_page = 'about';

include 'includes/header.php';
?>

<section class="about-page py-20 px-6 bg-omah-cream min-h-screen">
    <div class="max-w-7xl mx-auto">
        <!-- Hero Section -->
        <div class="text-center mb-20">
            <h3 class="text-omah-green text-sm font-bold tracking-widest uppercase mb-4">Tentang Kami</h3>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-serif font-bold italic text-omah-green mb-6">Sebuah Filosofi dari Pertigaan Jalan</h2>
            <p class="text-lg text-gray-700 max-w-3xl mx-auto">Omah Pertelon lebih dari sekadar kedai. Kami adalah sebuah filosofi yang menghubungkan tradisi, rasa autentik, dan kehangatan dalam setiap kunjungan Anda.</p>
        </div>

        <!-- Filosofi & Visi Misi Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8 lg:gap-10 mb-12 md:mb-20">
            <!-- Filosofi Nama -->
            <div class="bg-white rounded-2xl p-3 sm:p-4 md:p-8 shadow-md hover:shadow-lg transition md:mb-0">
                <h3 class="font-serif text-xl sm:text-2xl md:text-3xl text-omah-green italic font-bold mb-3 md:mb-6">Filosofi Nama</h3>
                <div class="border-l-2 sm:border-l-4 border-omah-gold pl-3 sm:pl-4 md:pl-6">
                    <p class="text-black leading-relaxed text-sm sm:text-base md:text-lg">
                        "Omah Pertelon" melambangkan sebuah titik temu (hub). Seperti simbol tangan dalam logo kami yang menjaga kehangatan cahaya matahari, kami menyambut setiap langkah Anda dengan ketulusan dan kehangatan khas hunian tradisional Jawa.
                    </p>
                </div>
            </div>

            <!-- Visi & Misi -->
            <div class="space-y-4">
                <!-- Visi -->
                <div class="bg-[#4a2f20] text-white p-4 md:p-8 rounded-2xl shadow-md">
                    <h4 class="font-serif text-xl md:text-2xl mb-3 md:mb-4 text-omah-gold italic font-bold">Visi</h4>
                    <p class="text-white leading-relaxed text-sm md:text-base">
                        <?php echo get_setting('vision', 'Menjadi destinasi titik temu nomor satu yang menginspirasi keharmonisan antara tradisi, kuliner, dan kenyamanan modern.'); ?>
                    </p>
                </div>

                <!-- Misi -->
                <div class="bg-white p-4 md:p-8 rounded-2xl shadow-md border border-omah-green/10">
                    <h4 class="font-serif text-xl md:text-2xl mb-3 md:mb-4 text-omah-green italic font-bold">Misi</h4>
                    <div class="space-y-2 text-black text-sm md:text-base">
                        <?php echo get_setting('mission', '<div class="flex gap-3"><i class="fas fa-check text-omah-gold"></i><span>Rasa Autentik</span></div><div class="flex gap-3"><i class="fas fa-check text-omah-gold"></i><span>Suasana Tenang</span></div><div class="flex gap-3"><i class="fas fa-check text-omah-gold"></i><span>Tumbuh Bersama</span></div>'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Keunggulan Section (Full Width Background) -->
        <div id="advantages" class="mb-20 mx-2 px-2 sm:mx-6 sm:px-6 py-16">
            <div class="text-center mb-12">
                <h3 class="text-omah-green text-sm font-bold tracking-widest uppercase mb-2 italic">Mengapa Memilih Kami?</h3>
                <h2 class="text-4xl font-serif font-bold italic">Keunggulan Omah Pertelon</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 md:gap-8">
                <!-- Arsitektur -->
                <div class="bg-white p-4 sm:p-6 md:p-8 rounded-xl sm:rounded-2xl md:rounded-3xl group hover:shadow-xl transition-all duration-300">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 md:w-16 md:h-16 bg-omah-gold/10 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-6 text-omah-green transition duration-300 border border-omah-gold/10">
                        <i class="fas fa-landmark text-lg sm:text-xl md:text-2xl text-omah-gold"></i>
                    </div>
                    <h3 class="text-sm sm:text-base md:text-xl font-bold font-serif text-center mb-1 sm:mb-2 md:mb-3">Arsitektur Ikonik</h3>
                    <p class="text-gray-500 text-center text-xs sm:text-sm md:text-base">Perpaduan desain tradisional Jawa dan estetika bangunan modern yang mencerminkan karakter unik kami.</p>
                </div>

                <!-- Menu -->
                <div class="bg-white p-4 sm:p-6 md:p-8 rounded-xl sm:rounded-2xl md:rounded-3xl group hover:shadow-xl transition-all duration-300 transform scale-105 border border-omah-gold/30">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 md:w-16 md:h-16 bg-omah-gold/10 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-6 text-omah-green transition duration-300 border border-omah-gold/10">
                        <i class="fas fa-coffee text-lg sm:text-xl md:text-2xl text-omah-gold"></i>
                    </div>
                    <h3 class="text-sm sm:text-base md:text-xl font-bold font-serif text-center mb-1 sm:mb-2 md:mb-3">Menu Autentik</h3>
                    <p class="text-gray-500 text-center text-xs sm:text-sm md:text-base">Diracik dengan bahan pilihan oleh tangan profesional dengan resep legendaris yang telah teruji.</p>
                </div>

                <!-- Pelayanan -->
                <div class="bg-white p-4 sm:p-6 md:p-8 rounded-xl sm:rounded-2xl md:rounded-3xl group hover:shadow-xl transition-all duration-300 col-span-2 mx-auto md:col-span-1">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 md:w-16 md:h-16 bg-omah-gold/10 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-4 sm:mb-6 text-omah-green transition duration-300 border border-omah-gold/10">
                        <i class="fas fa-heart text-lg sm:text-xl md:text-2xl text-omah-gold"></i>
                    </div>
                    <h3 class="text-sm sm:text-base md:text-xl font-bold font-serif text-center mb-1 sm:mb-2 md:mb-3">Pelayanan Prima</h3>
                    <p class="text-gray-500 text-center text-xs sm:text-sm md:text-base">Setiap pengunjung adalah tamu istimewa yang akan dilayani dengan sepenuh hati dan ketulusan.</p>
                </div>
            </div>
        </div>

        <!-- Nilai-Nilai Inti Section -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h3 class="text-omah-green text-sm font-bold tracking-widest uppercase mb-2">Komitmen Kami</h3>
                <h2 class="text-4xl font-serif font-bold italic text-omah-green">Nilai-Nilai Inti</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-2xl border-l-4 border-omah-gold">
                    <h4 class="text-2xl font-serif font-bold text-omah-green mb-4 flex items-center gap-3">
                        <i class="fas fa-seedling text-omah-gold"></i>
                        Keberlanjutan
                    </h4>
                    <p class="text-gray-700 leading-relaxed text-sm sm:text-base">Kami berkomitmen untuk menggunakan bahan-bahan berkualitas tinggi dan ramah lingkungan dalam setiap aspek operasional kami.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl border-l-4 border-omah-gold">
                    <h4 class="text-2xl font-serif font-bold text-omah-green mb-4 flex items-center gap-3">
                        <i class="fas fa-people-arrows text-omah-gold"></i>
                        Komunitas
                    </h4>
                    <p class="text-gray-700 leading-relaxed text-sm sm:text-base">Omah Pertelon adalah rumah komunitas kami. Kami membangun hubungan jangka panjang dengan pelanggan dan mendukung pertumbuhan bersama.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl border-l-4 border-omah-gold">
                    <h4 class="text-2xl font-serif font-bold text-omah-green mb-4 flex items-center gap-3">
                        <i class="fas fa-flask text-omah-gold"></i>
                        Inovasi
                    </h4>
                    <p class="text-gray-700 leading-relaxed text-sm sm:text-base">Sambil menghormati tradisi, kami terus berinovasi untuk memberikan pengalaman terbaik kepada setiap pengunjung.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl border-l-4 border-omah-gold">
                    <h4 class="text-2xl font-serif font-bold text-omah-green mb-4 flex items-center gap-3">
                        <i class="fas fa-handshake text-omah-gold"></i>
                        Integritas
                    </h4>
                    <p class="text-gray-700 leading-relaxed text-sm sm:text-base">Transparansi dan kejujuran adalah fondasi dari setiap interaksi kami dengan pelanggan dan karyawan.</p>
                </div>
            </div>
        </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
