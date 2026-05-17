<?php
require_once 'config/config.php';
$page_title = 'Reservasi via WhatsApp';
$active_page = 'reservation';

// [PBL-FITUR] Reservasi tanpa form DB: alur diarahkan langsung ke WhatsApp dengan template pesan otomatis.
$wa_number = preg_replace('/\D+/', '', get_setting('whatsapp', '6281234567890'));
$phone = get_setting('phone', '+62 812-3456-7890');
$pre_filled_message = rawurlencode("Halo Omah Pertelon, saya ingin reservasi meja.\n\nNama: \nTanggal: \nJam: \nJumlah Tamu: \nCatatan: ");
$wa_link = 'https://wa.me/' . $wa_number . '?text=' . $pre_filled_message;

include 'includes/header.php';
?>

<section class="py-20 px-6 bg-omah-cream min-h-screen">
    <div class="max-w-4xl mx-auto text-center">
        <p class="text-omah-gold text-sm font-bold tracking-widest uppercase mb-3">Reservasi</p>
        <h1 class="text-4xl md:text-5xl font-serif font-bold text-omah-green mb-4">Reservasi Sekarang via WhatsApp</h1>
        <p class="text-gray-700 max-w-2xl mx-auto mb-10">
            Mulai sekarang reservasi dilakukan langsung lewat WhatsApp agar konfirmasi lebih cepat dan praktis.
        </p>

        <div class="bg-white rounded-2xl shadow-md p-8 md:p-10 border border-omah-gold/20">
            <div class="w-16 h-16 mx-auto mb-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-3xl">
                <i class="fab fa-whatsapp"></i>
            </div>

            <h2 class="text-2xl font-bold text-omah-green mb-3">Chat Admin Reservasi</h2>
            <p class="text-gray-600 mb-6">
                Klik tombol di bawah, isi detail reservasi, lalu kirim pesan.
            </p>

            <a href="<?php echo $wa_link; ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-3 bg-green-500 text-white px-8 py-4 rounded-xl font-semibold hover:bg-green-600 transition">
                <i class="fab fa-whatsapp text-xl"></i>
                <span>Reservasi via WhatsApp</span>
            </a>

            <div class="mt-6 text-sm text-gray-600">
                <p>Nomor WhatsApp: <strong><?php echo htmlspecialchars(get_setting('whatsapp', '6281234567890')); ?></strong></p>
                <p>Telepon: <a href="tel:<?php echo htmlspecialchars($phone); ?>" class="text-omah-green hover:text-omah-gold"><?php echo htmlspecialchars($phone); ?></a></p>
            </div>
        </div>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-4 text-left">
            <div class="bg-white rounded-xl p-5 shadow-sm border border-omah-green/10">
                <h3 class="font-semibold text-omah-green mb-2">1. Klik tombol WA</h3>
                <p class="text-sm text-gray-600">Buka chat otomatis ke admin Omah Pertelon.</p>
            </div>
            <div class="bg-white rounded-xl p-5 shadow-sm border border-omah-green/10">
                <h3 class="font-semibold text-omah-green mb-2">2. Isi detail reservasi</h3>
                <p class="text-sm text-gray-600">Nama, tanggal, jam, jumlah tamu, dan catatan khusus.</p>
            </div>
            <div class="bg-white rounded-xl p-5 shadow-sm border border-omah-green/10">
                <h3 class="font-semibold text-omah-green mb-2">3. Tunggu konfirmasi</h3>
                <p class="text-sm text-gray-600">Tim kami akan membalas untuk konfirmasi ketersediaan meja.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
