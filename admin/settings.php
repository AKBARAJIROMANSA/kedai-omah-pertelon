<?php
require_once '../config/config.php';
require_login();

$page_title = 'Pengaturan';
$active_menu = 'settings';
$page_css_files = ['css/settings.css'];
$page_js_files = ['js/settings.js'];

$success_message = $_SESSION['settings_success_message'] ?? '';
$error_message = $_SESSION['settings_error_message'] ?? '';
$hero_bg_url_input = '';

unset($_SESSION['settings_success_message'], $_SESSION['settings_error_message']);

// [PBL-FITUR] Pengaturan admin: ubah username/password + konfigurasi konten situs yang disimpan ke DB.
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['change_username'])) {
        try {
            $new_username = trim($_POST['new_username'] ?? '');
            $current_password = $_POST['current_password_username'] ?? '';
            if ($new_username === '') throw new Exception('Username baru tidak boleh kosong.');
            if (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $new_username)) throw new Exception('Username hanya boleh huruf, angka, titik, strip, dan minimal 3 karakter.');
            $admin_id = (int) ($_SESSION['admin_id'] ?? 0);
            if ($admin_id <= 0) throw new Exception('Sesi admin tidak valid. Silakan login ulang.');
            $admin_user = db_get_row("SELECT id, password FROM admin_users WHERE id = ? AND is_active = 1", [$admin_id], 'i');
            if (!$admin_user) throw new Exception('Data admin tidak ditemukan.');
            if (!password_verify($current_password, $admin_user['password'])) throw new Exception('Password saat ini salah.');
            $cek = db_get_row("SELECT id FROM admin_users WHERE username = ? AND id != ?", [$new_username, $admin_id], 'si');
            if ($cek) throw new Exception('Username sudah dipakai admin lain.');
            db_query("UPDATE admin_users SET username = ? WHERE id = ?", [$new_username, $admin_id], 'si');
            $_SESSION['admin_username'] = $new_username;
            $_SESSION['settings_success_message'] = 'Username admin berhasil diubah.';
            redirect(runtime_site_url() . '/admin/settings.php');
        } catch (Exception $e) {
            $error_message = 'Gagal ganti username: ' . $e->getMessage();
        }
    }
    else if (isset($_POST['change_password'])) {
        try {
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                throw new Exception('Semua field password wajib diisi.');
            }

            if ($new_password !== $confirm_password) {
                throw new Exception('Konfirmasi password baru tidak cocok.');
            }

            // [PBL-FITUR] Validasi kekuatan password sebelum disimpan sebagai hash BCRYPT.
            if (!is_strong_password($new_password)) {
                throw new Exception('Password baru minimal 8 karakter dan wajib mengandung huruf serta angka.');
            }

            $admin_id = (int) ($_SESSION['admin_id'] ?? 0);
            if ($admin_id <= 0) {
                throw new Exception('Sesi admin tidak valid. Silakan login ulang.');
            }

            $admin_user = db_get_row("SELECT id, password FROM admin_users WHERE id = ? AND is_active = 1", [$admin_id], 'i');
            if (!$admin_user) {
                throw new Exception('Data admin tidak ditemukan.');
            }

            $db_password  = $admin_user['password'];
            $is_bcrypt    = strpos($db_password, '$2y$') === 0;
            $password_ok  = $is_bcrypt
                ? password_verify($current_password, $db_password)
                : ($current_password === $db_password);

            if (!$password_ok) {
                throw new Exception('Password saat ini salah.');
            }

            $new_hash = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => 10]);
            db_query("UPDATE admin_users SET password = ? WHERE id = ?", [$new_hash, $admin_id], 'si');

            // Logout dari seluruh perangkat yang memakai remember-me token lama.
            db_query("DELETE FROM remember_tokens WHERE user_id = ?", [$admin_id], 'i');

            $_SESSION['settings_success_message'] = 'Password admin berhasil diperbarui.';
            redirect(runtime_site_url() . '/admin/settings.php');
        } catch (Exception $e) {
            $error_message = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    } else {
    try {
        $hero_bg_url_input = trim($_POST['hero_bg_image'] ?? '');

        if (!empty($_FILES['hero_bg_upload']['name'])) {
            $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'jfif', 'avif'];
            $max_size = 5 * 1024 * 1024; // 5MB

            $file_name = $_FILES['hero_bg_upload']['name'];
            $file_tmp = $_FILES['hero_bg_upload']['tmp_name'];
            $file_size = (int) ($_FILES['hero_bg_upload']['size'] ?? 0);
            $file_error = (int) ($_FILES['hero_bg_upload']['error'] ?? UPLOAD_ERR_NO_FILE);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if ($file_error !== UPLOAD_ERR_OK) {
                throw new Exception('Upload background hero gagal.');
            }

            if (!in_array($file_ext, $allowed_ext, true)) {
                throw new Exception('Format background hero harus JPG, JPEG, PNG, WEBP, JFIF, atau AVIF.');
            }

            if ($file_size <= 0 || $file_size > $max_size) {
                throw new Exception('Ukuran background hero maksimal 5MB.');
            }

            $upload_dir = UPLOAD_PATH . 'settings/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $new_name = 'hero-bg-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $file_ext;
            $target_path = $upload_dir . $new_name;

            if (!move_uploaded_file($file_tmp, $target_path)) {
                throw new Exception('Gagal menyimpan file background hero.');
            }

            $hero_bg_url_input = UPLOAD_URL . 'settings/' . rawurlencode($new_name);
        }

        $settings = [
            'address' => $_POST['address'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '',
            'instagram' => $_POST['instagram'] ?? '',
            'tiktok' => $_POST['tiktok'] ?? '',
            'whatsapp' => $_POST['whatsapp'] ?? '',
            'open_hours' => $_POST['open_hours'] ?? '',
            'site_tagline' => $_POST['site_tagline'] ?? '',
            'hero_bg_image' => $hero_bg_url_input,
            'maps_embed_url' => $_POST['maps_embed_url'] ?? '',
            'google_maps_review_url' => trim($_POST['google_maps_review_url'] ?? ''),
            'pelanggan_puas' => trim($_POST['pelanggan_puas'] ?? ''),
            'tahun_berdiri'  => (string) max(0, (int)($_POST['tahun_berdiri'] ?? 0)),
        ];

        foreach ($settings as $key => $value) {
            db_query("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?", 
                [$key, $value, $value],
                'sss');
        }

        $_SESSION['settings_success_message'] = 'Pengaturan berhasil disimpan!';
        redirect(runtime_site_url() . '/admin/settings.php');
    } catch (Exception $e) {
        $error_message = 'Terjadi kesalahan: ' . $e->getMessage();
    }
    }
}

// Get current settings
$current_settings = [];
$settings_result = db_get_all("SELECT * FROM settings") ?? [];
foreach ($settings_result as $setting) {
    $current_settings[$setting['setting_key']] = $setting['setting_value'];
}

include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <div class="admin-content">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Pengaturan Website</h1>

        <!-- Messages -->
        <?php if ($success_message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-check-circle mr-2"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-8 max-w-3xl">
            <!-- Contact Information -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-4 border-b-2">Informasi Kontak</h2>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Alamat</label>
                    <textarea name="address" class="w-full px-4 py-2 border border-gray-300 rounded" rows="3" required><?php echo htmlspecialchars($current_settings['address'] ?? ''); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Google Maps Embed URL</label>
                    <input type="url" name="maps_embed_url" class="w-full px-4 py-2 border border-gray-300 rounded" placeholder="https://www.google.com/maps/embed?pb=..." value="<?php echo htmlspecialchars($current_settings['maps_embed_url'] ?? ''); ?>">
                    <p class="text-xs text-gray-500 mt-1">Buka Google Maps → cari lokasi → Share → Embed a map → salin URL dari <code>src="..."</code></p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Link Review Google Maps</label>
                    <input type="url" name="google_maps_review_url" class="w-full px-4 py-2 border border-gray-300 rounded" placeholder="https://maps.app.goo.gl/xxx" value="<?php echo htmlspecialchars($current_settings['google_maps_review_url'] ?? ''); ?>">
                    <p class="text-xs text-gray-500 mt-1">Buka Google Maps → cari lokasi kamu → salin URL dari browser. Ditampilkan sebagai tombol di halaman Ulasan.</p>
                </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Nomor Telepon / WhatsApp</label>
                            <input type="tel" name="phone" id="phoneInput" class="w-full px-4 py-2 border border-gray-300 rounded" value="<?php echo htmlspecialchars($current_settings['phone'] ?? ''); ?>" required>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Email</label>
                            <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded" value="<?php echo htmlspecialchars($current_settings['email'] ?? ''); ?>" required>
                        </div>
                    </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Jam Operasional</label>
                    <textarea name="open_hours" class="w-full px-4 py-2 border border-gray-300 rounded" rows="4" placeholder="Senin - Kamis: 08:00 - 22:30&#10;Jumat: 16:00 - 22:30&#10;Sabtu - Minggu: 08:00 - 22:30"><?php echo htmlspecialchars($current_settings['open_hours'] ?? ''); ?></textarea>
                </div>
            </div>

            <!-- Social Media -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-4 border-b-2">Media Sosial</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Instagram (@username)</label>
                        <input type="text" name="instagram" class="w-full px-4 py-2 border border-gray-300 rounded" placeholder="@username" value="<?php echo htmlspecialchars($current_settings['instagram'] ?? ''); ?>">
                        <p class="text-xs text-gray-500 mt-1">Digunakan untuk tombol "Follow" di beranda. Postingan dikelola di menu <a href="instagram.php" class="text-blue-500 hover:underline">Instagram</a>.</p>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">TikTok (URL)</label>
                        <input type="text" name="tiktok" class="w-full px-4 py-2 border border-gray-300 rounded" placeholder="https://www.tiktok.com/@username" value="<?php echo htmlspecialchars($current_settings['tiktok'] ?? ''); ?>">
                    </div>


                </div>
            </div>

            <!-- Website Content -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-4 border-b-2">Konten Website</h2>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Tagline Website</label>
                    <textarea name="site_tagline" class="w-full px-4 py-2 border border-gray-300 rounded" rows="2" placeholder="Tagline atau deskripsi website"><?php echo htmlspecialchars($current_settings['site_tagline'] ?? ''); ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Jumlah Pelanggan Puas</label>
                        <input type="text" name="pelanggan_puas" class="w-full px-4 py-2 border border-gray-300 rounded" placeholder="contoh: 2.5K+ atau 2500" value="<?php echo htmlspecialchars($current_settings['pelanggan_puas'] ?? ''); ?>">
                        <p class="text-xs text-gray-500 mt-1">Ditampilkan di halaman Ulasan & Review.</p>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Tahun Berdiri (Berapa Tahun Melayani)</label>
                        <input type="number" name="tahun_berdiri" min="0" class="w-full px-4 py-2 border border-gray-300 rounded" placeholder="contoh: 2" value="<?php echo htmlspecialchars($current_settings['tahun_berdiri'] ?? ''); ?>">
                        <p class="text-xs text-gray-500 mt-1">Ditampilkan sebagai "X Tahun Melayani Dengan Baik".</p>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-4 border-b-2">Hero Beranda</h2>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">URL Background Hero</label>
                    <input type="url" name="hero_bg_image" class="w-full px-4 py-2 border border-gray-300 rounded" placeholder="https://... atau <?php echo SITE_URL; ?>/assets/uploads/..." value="<?php echo htmlspecialchars($current_settings['hero_bg_image'] ?? $hero_bg_url_input); ?>">
                    <p class="text-xs text-gray-500 mt-1">Bisa isi URL gambar langsung. Jika upload file di bawah, nilai URL ini akan otomatis ditimpa.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Upload Background Hero (Opsional)</label>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <input type="file" id="heroBgUpload" name="hero_bg_upload" class="hidden" accept=".jpg,.jpeg,.png,.webp,.jfif,.avif,image/*">
                        <button type="button" id="heroBgUploadBtn" class="btn btn-secondary">Pilih File Gambar</button>
                        <span id="heroBgUploadName" class="text-sm text-gray-600">Belum ada file dipilih</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG, WEBP, JFIF, AVIF. Maksimal 5MB.</p>
                </div>

                <div id="heroBgPreviewWrap" class="rounded-lg overflow-hidden border border-gray-300 <?php echo !empty($current_settings['hero_bg_image']) ? '' : 'hidden'; ?>">
                    <img id="heroBgPreviewImage" src="<?php echo !empty($current_settings['hero_bg_image']) ? htmlspecialchars($current_settings['hero_bg_image']) : ''; ?>" alt="Preview Hero Background" class="w-full h-40 object-cover">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-2 justify-end">
                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Simpan Pengaturan
                </button>
            </div>
        </form>

        <!-- Ganti Username Admin -->
        <form method="POST" class="bg-white rounded-lg shadow p-8 max-w-3xl mt-6">
            <input type="hidden" name="change_username" value="1">
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-4 border-b-2">Ganti Username Admin</h2>
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Username Baru</label>
                    <input type="text" name="new_username" class="w-full px-4 py-2 border border-gray-300 rounded" minlength="3" maxlength="30" pattern="[a-zA-Z0-9_.-]{3,30}" value="<?php echo htmlspecialchars($_SESSION['admin_username'] ?? ''); ?>" required>
                    <p class="text-xs text-gray-500 mt-1">Hanya huruf, angka, titik, strip, dan minimal 3 karakter.</p>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Password Saat Ini</label>
                    <div class="relative">
                        <input type="password" name="current_password_username" class="w-full px-4 py-2 border border-gray-300 rounded pr-10 password-eye" autocomplete="current-password" required>
                        <button type="button" tabindex="-1" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 password-toggle" aria-label="Tampilkan/Sembunyikan Password"><i class="fas fa-eye"></i></button>
                    </div>
                </div>
            </div>
            <div class="flex gap-2 justify-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-edit mr-2"></i> Ubah Username
                </button>
            </div>
        </form>

        <!-- Ganti Password Admin -->
        <form method="POST" class="bg-white rounded-lg shadow p-8 max-w-3xl mt-6">
            <input type="hidden" name="change_password" value="1">
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4 pb-4 border-b-2">Ganti Password Admin</h2>
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Password Saat Ini</label>
                    <div class="relative">
                        <input type="password" name="current_password" class="w-full px-4 py-2 border border-gray-300 rounded pr-10 password-eye" autocomplete="current-password" required>
                        <button type="button" tabindex="-1" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 password-toggle" aria-label="Tampilkan/Sembunyikan Password"><i class="fas fa-eye"></i></button>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Password Baru</label>
                    <div class="relative">
                        <input type="password" name="new_password" class="w-full px-4 py-2 border border-gray-300 rounded pr-10 password-eye" minlength="8" autocomplete="new-password" required>
                        <button type="button" tabindex="-1" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 password-toggle" aria-label="Tampilkan/Sembunyikan Password"><i class="fas fa-eye"></i></button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter dan harus mengandung huruf serta angka.</p>
                </div>
                <div class="mb-2">
                    <label class="block text-gray-700 font-semibold mb-2">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input type="password" name="confirm_password" class="w-full px-4 py-2 border border-gray-300 rounded pr-10 password-eye" minlength="8" autocomplete="new-password" required>
                        <button type="button" tabindex="-1" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 password-toggle" aria-label="Tampilkan/Sembunyikan Password"><i class="fas fa-eye"></i></button>
                    </div>
                </div>
            </div>
            <div class="flex gap-2 justify-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-lock mr-2"></i> Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
