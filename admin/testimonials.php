<?php
require_once '../config/config.php';
require_login();

$page_title = 'Testimonial';
$active_menu = 'testimonials';
$page_css_files = ['css/testimonials.css'];
$page_js_files = ['js/testimonials.js'];

$success_message = $_SESSION['testi_success'] ?? '';
$error_message   = $_SESSION['testi_error'] ?? '';
unset($_SESSION['testi_success'], $_SESSION['testi_error']);

$action  = $_GET['action'] ?? 'list';
$edit_id = (int) ($_GET['id'] ?? 0);

// ======================
// HAPUS
// ======================
if ($action === 'delete' && $edit_id > 0 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $row = db_get_row("SELECT image FROM testimonials WHERE id = ?", [$edit_id], 'i');
    if ($row && $row['image']) {
        $img_path = UPLOAD_PATH . 'testimonials/' . $row['image'];
        if (file_exists($img_path)) @unlink($img_path);
    }
    db_query("DELETE FROM testimonials WHERE id = ?", [$edit_id], 'i');
    $_SESSION['testi_success'] = 'Testimonial berhasil dihapus.';
    redirect(runtime_site_url() . '/admin/testimonials.php');
}

// ======================
// TOGGLE AKTIF
// ======================
if ($action === 'toggle' && $edit_id > 0 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $row = db_get_row("SELECT is_active FROM testimonials WHERE id = ?", [$edit_id], 'i');
    if ($row) {
        $new_status = $row['is_active'] ? 0 : 1;
        db_query("UPDATE testimonials SET is_active = ? WHERE id = ?", [$new_status, $edit_id], 'ii');
        $_SESSION['testi_success'] = $new_status ? 'Testimonial diaktifkan.' : 'Testimonial dinonaktifkan.';
    }
    redirect(runtime_site_url() . '/admin/testimonials.php');
}

// ======================
// EDIT: ambil data
// ======================
$edit_testi = null;
if (($action === 'edit' || $action === 'update') && $edit_id > 0) {
    $edit_testi = db_get_row("SELECT * FROM testimonials WHERE id = ?", [$edit_id], 'i');
    if (!$edit_testi) redirect(runtime_site_url() . '/admin/testimonials.php');
}

// ======================
// SIMPAN (ADD / UPDATE)
// ======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['add', 'update'], true)) {
    try {
        $name    = trim($_POST['name'] ?? '');
        $role    = trim($_POST['role'] ?? 'Google Maps Review');
        $message = trim($_POST['message'] ?? '');
        $rating  = max(1, min(5, (int)($_POST['rating'] ?? 5)));

        if ($name === '')    throw new Exception('Nama tidak boleh kosong.');
        if ($message === '') throw new Exception('Pesan tidak boleh kosong.');

        // Upload foto (opsional)
        $image_filename = $edit_testi['image'] ?? null;
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            $mime = mime_content_type($_FILES['image']['tmp_name']);
            if (!in_array($mime, $allowed)) throw new Exception('Format foto tidak didukung (JPG/PNG/WEBP).');
            if ($_FILES['image']['size'] > 2 * 1024 * 1024) throw new Exception('Ukuran foto maksimal 2MB.');

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_filename = 'testi_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
            $upload_dir = UPLOAD_PATH . 'testimonials/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
                throw new Exception('Gagal mengupload foto.');
            }
            // Hapus foto lama
            if ($image_filename && file_exists($upload_dir . $image_filename)) {
                @unlink($upload_dir . $image_filename);
            }
            $image_filename = $new_filename;
        }

        if ($action === 'add') {
            db_query(
                "INSERT INTO testimonials (name, role, message, rating, image, is_active) VALUES (?, ?, ?, ?, ?, 1)",
                [$name, $role, $message, $rating, $image_filename],
                'sssis'
            );
            $_SESSION['testi_success'] = 'Testimonial berhasil ditambahkan!';
        } else {
            db_query(
                "UPDATE testimonials SET name=?, role=?, message=?, rating=?, image=? WHERE id=?",
                [$name, $role, $message, $rating, $image_filename, $edit_id],
                'sssisi'
            );
            $_SESSION['testi_success'] = 'Testimonial berhasil diperbarui!';
        }
        redirect(runtime_site_url() . '/admin/testimonials.php');
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        if ($action === 'update') {
            $edit_testi = db_get_row("SELECT * FROM testimonials WHERE id = ?", [$edit_id], 'i');
        }
    }
}

// Ambil semua testimonial
$testimonials = db_get_all("SELECT * FROM testimonials ORDER BY created_at DESC") ?? [];

$google_maps_review_url = get_setting('google_maps_review_url', '');

include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>

    <div class="admin-content">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Kelola Testimonial</h1>
            <?php if ($action === 'list'): ?>
            <div class="mt-3 flex flex-col items-stretch sm:items-start gap-2 testi-top-actions">
                <?php if ($google_maps_review_url): ?>
                <a href="<?php echo htmlspecialchars($google_maps_review_url); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                    <img src="https://www.google.com/favicon.ico" alt="Google" class="w-4 h-4 inline mr-1"> Google Maps Review
                </a>
                <?php endif; ?>
                <a href="?action=add" class="btn btn-primary js-testi-add-link">
                    <i class="fas fa-plus mr-2"></i> Tambah Testimonial
                </a>
            </div>
            <?php else: ?>
            <a href="testimonials.php" class="btn btn-secondary inline-flex mt-3">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
            </a>
            <?php endif; ?>
        </div>

        <!-- Messages -->
        <?php if ($success_message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-check-circle mr-2"></i> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-exclamation-circle mr-2"></i> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($action === 'list'): ?>
        <!-- ===================== INFO ===================== -->
        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded mb-6 text-sm">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Cara pakai:</strong> Salin review dari Google Maps (nama, bintang, komentar) lalu klik
            <strong>Tambah Testimonial</strong> dan isi form-nya. Testimoni aktif akan tampil di beranda.
        </div>

        <!-- ===================== DAFTAR ===================== -->
        <?php if (empty($testimonials)): ?>
            <div class="bg-white rounded-lg shadow p-12 text-center text-gray-500">
                <i class="fas fa-comments text-5xl mb-4 text-gray-300"></i>
                <p class="text-lg">Belum ada testimonial.</p>
                <a href="?action=add" class="btn btn-primary mt-4 inline-block js-testi-add-link">Tambah Testimonial Pertama</a>
            </div>
        <?php else: ?>
        <div class="space-y-4 testi-swipe-list">
            <?php foreach ($testimonials as $testi): ?>
            <div class="bg-white rounded-lg shadow p-5 border-l-4 testi-swipe-card <?php echo $testi['is_active'] ? 'border-green-500' : 'border-gray-300 opacity-60'; ?>">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <?php $img_src = !empty($testi['image']) ? runtime_site_url() . '/assets/uploads/testimonials/' . rawurlencode($testi['image']) : runtime_site_url() . '/assets/uploads/testimonials/default.png'; ?>
                        <img src="<?php echo htmlspecialchars($img_src); ?>" alt="" class="w-12 h-12 rounded-full object-cover flex-shrink-0 bg-gray-100">
                        <div class="min-w-0">
                            <h3 class="font-bold text-gray-800"><?php echo htmlspecialchars($testi['name']); ?></h3>
                            <p class="text-xs text-gray-500"><?php echo htmlspecialchars($testi['role'] ?? 'Google Maps Review'); ?></p>
                            <div class="text-yellow-400 text-sm mt-0.5">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="<?php echo $i <= (int)$testi['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0 testi-crud-actions">
                        <!-- Toggle -->
                        <form method="POST" action="?action=toggle&id=<?php echo (int)$testi['id']; ?>" class="inline">
                            <button type="submit" class="px-2 py-1 rounded text-xs font-semibold <?php echo $testi['is_active'] ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200'; ?>">
                                <?php echo $testi['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                            </button>
                        </form>
                        <!-- Edit -->
                        <a href="?action=edit&id=<?php echo (int)$testi['id']; ?>"
                            class="admin-action-icon admin-action-edit js-testi-edit-link"
                            data-id="<?php echo (int)$testi['id']; ?>"
                            data-name="<?php echo htmlspecialchars($testi['name'], ENT_QUOTES); ?>"
                            data-role="<?php echo htmlspecialchars($testi['role'] ?? 'Google Maps Review', ENT_QUOTES); ?>"
                            data-message="<?php echo htmlspecialchars($testi['message'], ENT_QUOTES); ?>"
                            data-rating="<?php echo (int)$testi['rating']; ?>"
                            data-image="<?php echo htmlspecialchars((string)($testi['image'] ?? ''), ENT_QUOTES); ?>"
                            title="Edit">
                            <i class="fas fa-edit text-xs"></i>
                        </a>
                        <!-- Hapus -->
                        <form method="POST" action="?action=delete&id=<?php echo (int)$testi['id']; ?>" class="inline js-confirm-form" data-confirm-message="Yakin hapus testimonial ini?">
                            <button type="submit"
                                class="admin-action-icon admin-action-delete" title="Hapus">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <p class="text-gray-600 text-sm mt-3 italic">"<?php echo htmlspecialchars($testi['message']); ?>"</p>
                <p class="text-xs text-gray-400 mt-2"><?php echo date('d M Y', strtotime($testi['created_at'])); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <!-- ===================== FORM TAMBAH / EDIT ===================== -->
        <div class="bg-white rounded-lg shadow p-8 max-w-2xl">
            <h2 class="text-xl font-bold text-gray-800 mb-6">
                <?php echo $action === 'add' ? 'Tambah Testimonial (dari Google Maps)' : 'Edit Testimonial'; ?>
            </h2>

            <form method="POST" enctype="multipart/form-data"
                action="<?php echo $action === 'add' ? '?action=add' : '?action=update&id=' . (int)$edit_id; ?>"
                class="space-y-5">

                <!-- Nama -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Nama Reviewer <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required
                        class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-omah-green"
                        placeholder="Nama dari Google Maps"
                        value="<?php echo htmlspecialchars($edit_testi['name'] ?? ''); ?>">
                </div>

                <!-- Sumber hidden default -->
                <input type="hidden" name="role" value="<?php echo htmlspecialchars($edit_testi['role'] ?? 'Google Maps Review'); ?>">

                <!-- Rating -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Rating Bintang <span class="text-red-500">*</span></label>
                    <select name="rating" class="px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-omah-green">
                        <?php for ($s = 5; $s >= 1; $s--): ?>
                        <option value="<?php echo $s; ?>" <?php echo ((int)($edit_testi['rating'] ?? 5) === $s) ? 'selected' : ''; ?>>
                            <?php echo $s; ?> Bintang <?php echo str_repeat('★', $s); ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <!-- Pesan -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Isi Review <span class="text-red-500">*</span></label>
                    <textarea name="message" rows="4" required
                        class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-omah-green"
                        placeholder="Salin teks review dari Google Maps..."><?php echo htmlspecialchars($edit_testi['message'] ?? ''); ?></textarea>
                </div>

                <!-- Foto (opsional) -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Foto Profil <span class="text-gray-400 font-normal">(opsional, maks 2MB)</span></label>
                    <?php if (!empty($edit_testi['image'])): ?>
                    <div class="mb-2 flex items-center gap-3">
                        <img src="<?php echo runtime_site_url() . '/assets/uploads/testimonials/' . rawurlencode($edit_testi['image']); ?>" class="w-12 h-12 rounded-full object-cover">
                        <span class="text-sm text-gray-500">Foto saat ini. Upload baru untuk mengganti.</span>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-omah-green/10 file:text-omah-green hover:file:bg-omah-green/20">
                </div>

                <div class="flex gap-3 pt-2 testi-form-actions">
                    <a href="testimonials.php" class="btn btn-secondary inline-flex items-center justify-center">Batal</a>
                    <button type="submit" class="btn btn-primary inline-flex items-center justify-center">
                        <i class="fas fa-save mr-2"></i>
                        <?php echo $action === 'add' ? 'Tambah Testimonial' : 'Simpan Perubahan'; ?>
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <?php if ($action === 'list'): ?>
        <div id="testimonialsModal" class="modal" aria-hidden="true">
            <div class="modal-content">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-2xl font-bold text-gray-800" id="testimonialsModalTitle">Tambah Testimonial</h2>
                    <button type="button" id="testimonialsModalClose" class="text-gray-500 hover:text-gray-700 text-2xl" aria-label="Tutup">&times;</button>
                </div>

                <form method="POST" enctype="multipart/form-data" id="testimonialsModalForm" class="space-y-5">
                    <input type="hidden" name="role" id="testimonialsModalRole" value="Google Maps Review">

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Nama Reviewer <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            name="name"
                            id="testimonialsModalName"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-omah-green"
                            placeholder="Nama dari Google Maps"
                        >
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Rating Bintang <span class="text-red-500">*</span></label>
                        <select
                            name="rating"
                            id="testimonialsModalRating"
                            class="px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-omah-green"
                        >
                            <option value="5">5 Bintang ★★★★★</option>
                            <option value="4">4 Bintang ★★★★</option>
                            <option value="3">3 Bintang ★★★</option>
                            <option value="2">2 Bintang ★★</option>
                            <option value="1">1 Bintang ★</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Isi Review <span class="text-red-500">*</span></label>
                        <textarea
                            name="message"
                            id="testimonialsModalMessage"
                            rows="4"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-omah-green"
                            placeholder="Salin teks review dari Google Maps..."
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Foto Profil <span class="text-gray-400 font-normal">(opsional, maks 2MB)</span></label>
                        <div id="testimonialsCurrentImageInfo" class="mb-2 text-sm text-gray-500 hidden"></div>
                        <input
                            type="file"
                            name="image"
                            id="testimonialsModalImage"
                            accept="image/jpeg,image/png,image/webp"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-omah-green/10 file:text-omah-green hover:file:bg-omah-green/20"
                        >
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="button" id="testimonialsModalCancel" class="btn btn-secondary">Batal</button>
                        <button type="submit" class="btn btn-primary" id="testimonialsModalSubmit">
                            <i class="fas fa-save mr-2"></i>
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

    </div><!-- /.admin-content -->
</div><!-- /.admin-container -->

<?php include 'includes/admin-footer.php'; ?>
