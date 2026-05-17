<?php
require_once '../config/config.php';
require_login();

$page_title = 'Reservasi via WhatsApp';
$active_menu = 'reservations';

$whatsapp = get_setting('whatsapp', '6281234567890');
$wa_number = preg_replace('/\D+/', '', $whatsapp);
$wa_link = 'https://wa.me/' . $wa_number;

include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>

    <div class="admin-content">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Reservasi via WhatsApp</h1>

        <div class="bg-white rounded-lg shadow p-8 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-3">Alur Reservasi Saat Ini</h2>
            <p class="text-gray-600 mb-4">
                Reservasi website sudah dialihkan ke WhatsApp. Data reservasi tidak lagi disimpan melalui form website.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="p-4 rounded bg-green-50 border border-green-200">
                    <p class="text-sm text-green-700 mb-1">Nomor WhatsApp Aktif</p>
                    <p class="text-lg font-bold text-green-800"><?php echo htmlspecialchars($whatsapp); ?></p>
                </div>
                <div class="p-4 rounded bg-blue-50 border border-blue-200">
                    <p class="text-sm text-blue-700 mb-1">Link Chat</p>
                    <a href="<?php echo $wa_link; ?>" target="_blank" rel="noopener" class="text-blue-700 font-semibold hover:underline break-all"><?php echo $wa_link; ?></a>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="<?php echo $wa_link; ?>" target="_blank" rel="noopener" class="btn btn-primary">
                    <i class="fab fa-whatsapp"></i> Buka WhatsApp
                </a>
                <a href="settings.php" class="btn btn-secondary">
                    <i class="fas fa-cog"></i> Ubah Nomor di Pengaturan
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-8">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Catatan</h3>
            <ul class="list-disc pl-5 text-gray-600 space-y-2">
                <li>Pastikan format nomor WhatsApp di pengaturan menggunakan kode negara, contoh: <strong>6281234567890</strong>.</li>
                <li>Halaman reservasi publik sekarang berisi tombol chat WhatsApp langsung.</li>
                <li>Jika ingin aktifkan lagi form database, halaman ini bisa dikembalikan ke versi sebelumnya.</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
