<?php
require_once '../config/config.php';
require_login();

$page_title = 'Postingan Instagram';
$active_menu = 'instagram';
$page_css_files = ['css/instagram.css'];
$page_js_files = ['js/instagram.js'];

$success_message = $_SESSION['ig_success'] ?? '';
$error_message   = $_SESSION['ig_error'] ?? '';
unset($_SESSION['ig_success'], $_SESSION['ig_error']);

$action = $_GET['action'] ?? 'list';
$edit_id = (int) ($_GET['id'] ?? 0);

// ======================
// HAPUS POSTINGAN
// ======================
if ($action === 'delete' && $edit_id > 0 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    db_query("DELETE FROM instagram_posts WHERE id = ?", [$edit_id], 'i');
    $_SESSION['ig_success'] = 'Postingan berhasil dihapus.';
    redirect(runtime_site_url() . '/admin/instagram.php');
}

// ======================
// TOGGLE AKTIF / NONAKTIF
// ======================
if ($action === 'toggle' && $edit_id > 0 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $row = db_get_row("SELECT is_active FROM instagram_posts WHERE id = ?", [$edit_id], 'i');
    if ($row) {
        $new_status = $row['is_active'] ? 0 : 1;
        db_query("UPDATE instagram_posts SET is_active = ? WHERE id = ?", [$new_status, $edit_id], 'ii');
        $_SESSION['ig_success'] = $new_status ? 'Postingan diaktifkan.' : 'Postingan dinonaktifkan.';
    }
    redirect(runtime_site_url() . '/admin/instagram.php');
}

// ======================
// SIMPAN URUTAN (SORT ORDER)
// ======================
if ($action === 'reorder' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $orders = $_POST['order'] ?? [];
    foreach ($orders as $id => $order) {
        db_query("UPDATE instagram_posts SET sort_order = ? WHERE id = ?", [(int)$order, (int)$id], 'ii');
    }
    $_SESSION['ig_success'] = 'Urutan berhasil disimpan.';
    redirect(runtime_site_url() . '/admin/instagram.php');
}

// ======================
// TAMBAH / EDIT POSTINGAN
// ======================
$edit_post = null;
if (($action === 'edit' || $action === 'update') && $edit_id > 0) {
    $edit_post = db_get_row("SELECT * FROM instagram_posts WHERE id = ?", [$edit_id], 'i');
    if (!$edit_post) {
        redirect(runtime_site_url() . '/admin/instagram.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['add', 'update'], true)) {
    try {
        $permalink  = trim($_POST['permalink'] ?? '');
        $sort_order = (int) ($_POST['sort_order'] ?? 0);

        if ($permalink === '') {
            throw new Exception('Link postingan Instagram tidak boleh kosong.');
        }

        if (!filter_var($permalink, FILTER_VALIDATE_URL)) {
            throw new Exception('Link postingan Instagram tidak valid.');
        }

        if ($action === 'add') {
            $dup = db_get_row("SELECT id FROM instagram_posts WHERE sort_order = ?", [$sort_order], 'i');
            if ($dup) {
                db_query("UPDATE instagram_posts SET sort_order = sort_order + 1 WHERE sort_order >= ?", [$sort_order], 'i');
            }
            db_query(
                "INSERT INTO instagram_posts (permalink, sort_order) VALUES (?, ?)",
                [$permalink, $sort_order],
                'si'
            );
            $_SESSION['ig_success'] = 'Postingan berhasil ditambahkan!';
        } else {
            $dup = db_get_row("SELECT id FROM instagram_posts WHERE sort_order = ? AND id != ?", [$sort_order, $edit_id], 'ii');
            if ($dup) {
                db_query("UPDATE instagram_posts SET sort_order = sort_order + 1 WHERE sort_order >= ? AND id != ?", [$sort_order, $edit_id], 'ii');
            }
            db_query(
                "UPDATE instagram_posts SET permalink = ?, sort_order = ? WHERE id = ?",
                [$permalink, $sort_order, $edit_id],
                'sii'
            );
            $_SESSION['ig_success'] = 'Postingan berhasil diperbarui!';
        }

        redirect(runtime_site_url() . '/admin/instagram.php');
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        // Jika gagal saat add, tetap tampilkan form
        if ($action === 'update') {
            $edit_post = db_get_row("SELECT * FROM instagram_posts WHERE id = ?", [$edit_id], 'i');
        }
    }
}

// Ambil semua postingan
$all_posts = db_get_all("SELECT * FROM instagram_posts ORDER BY sort_order ASC, id DESC") ?? [];

include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>

    <div class="admin-content">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Postingan Instagram</h1>
            <?php if ($action === 'list'): ?>
            <a href="?action=add" class="btn btn-primary js-ig-add-link">
                <i class="fas fa-plus mr-2"></i> Tambah Postingan
            </a>
            <?php else: ?>
            <a href="instagram.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
            </a>
            <?php endif; ?>
        </div>

        <!-- Pesan -->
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
        <!-- ===================== DAFTAR POSTINGAN ===================== -->
        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded mb-6 text-sm">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Cara pakai:</strong> Setelah posting di Instagram, buka postingannya di browser,
            salin link-nya (contoh: <code>https://www.instagram.com/p/ABC123/</code>),
            lalu klik <strong>Tambah Postingan</strong> dan paste link tersebut.
            Maksimal <strong>6 postingan aktif</strong> yang akan tampil di beranda.
        </div>

        <?php if (empty($all_posts)): ?>
            <div class="bg-white rounded-lg shadow p-12 text-center text-gray-500">
                <i class="fab fa-instagram text-5xl mb-4 text-gray-300"></i>
                <p class="text-lg">Belum ada postingan Instagram.</p>
                <a href="?action=add" class="btn btn-primary mt-4 inline-block js-ig-add-link">Tambah Postingan Pertama</a>
            </div>
        <?php else: ?>
        <form method="POST" action="?action=reorder" id="reorderForm">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="table-responsive">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 w-20">Urutan</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Link Postingan</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600 w-24">Status</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600 w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($all_posts as $post): ?>
                        <tr class="hover:bg-gray-50 <?php echo $post['is_active'] ? '' : 'opacity-60'; ?>">
                            <td class="px-4 py-3">
                                <input type="number" name="order[<?php echo (int)$post['id']; ?>]"
                                    value="<?php echo (int)$post['sort_order']; ?>"
                                    class="w-16 px-2 py-1 border border-gray-300 rounded text-center text-sm">
                            </td>
                            <td class="px-4 py-3">
                                <a href="<?php echo htmlspecialchars($post['permalink']); ?>" target="_blank" rel="noopener"
                                    class="text-sm text-blue-500 hover:underline flex items-center gap-2">
                                    <i class="fab fa-instagram text-base"></i>
                                    <?php echo htmlspecialchars($post['permalink']); ?>
                                </a>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <form method="POST" action="?action=toggle&id=<?php echo (int)$post['id']; ?>" class="inline">
                                    <button type="submit" class="px-2 py-1 rounded text-xs font-semibold <?php echo $post['is_active'] ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200'; ?>">
                                        <?php echo $post['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="?action=edit&id=<?php echo (int)$post['id']; ?>"
                                    class="admin-action-icon admin-action-edit mr-1 js-ig-edit-link"
                                    data-id="<?php echo (int)$post['id']; ?>"
                                    data-permalink="<?php echo htmlspecialchars($post['permalink'], ENT_QUOTES); ?>"
                                    data-sort-order="<?php echo (int)$post['sort_order']; ?>"
                                    title="Edit">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form method="POST" action="?action=delete&id=<?php echo (int)$post['id']; ?>" class="inline js-confirm-form" data-confirm-message="Yakin hapus postingan ini?">
                                    <button type="submit"
                                        class="admin-action-icon admin-action-delete" title="Hapus">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sort mr-2"></i> Simpan Urutan
                </button>
            </div>
        </form>

        <div id="instagramModal" class="modal" aria-hidden="true">
            <div class="modal-content">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-2xl font-bold text-gray-800" id="instagramModalTitle">Tambah Postingan Instagram</h2>
                    <button type="button" id="instagramModalClose" class="text-gray-500 hover:text-gray-700 text-2xl" aria-label="Tutup">&times;</button>
                </div>

                <form method="POST" id="instagramModalForm" class="space-y-5">
                    <input type="hidden" id="instagramModalId" value="">

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">
                            Link Postingan Instagram <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="url"
                            name="permalink"
                            id="instagramModalPermalink"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-omah-green"
                            placeholder="https://www.instagram.com/p/XXXXXX/"
                        >
                        <p class="text-xs text-gray-500 mt-1">Buka postingan di Instagram, lalu salin link dari address bar browser.</p>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Urutan Tampil (angka kecil = tampil duluan)</label>
                        <input
                            type="number"
                            name="sort_order"
                            id="instagramModalSortOrder"
                            min="0"
                            class="w-28 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-omah-green"
                            value="0"
                        >
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="button" id="instagramModalCancel" class="btn btn-secondary">Batal</button>
                        <button type="submit" class="btn btn-primary" id="instagramModalSubmit">
                            <i class="fas fa-save mr-2"></i>
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <!-- ===================== FORM TAMBAH / EDIT ===================== -->
        <div class="bg-white rounded-lg shadow p-8 max-w-2xl">
            <h2 class="text-xl font-bold text-gray-800 mb-6">
                <?php echo $action === 'add' ? 'Tambah Postingan Instagram' : 'Edit Postingan Instagram'; ?>
            </h2>

            <form method="POST"
                action="<?php echo $action === 'add' ? '?action=add' : '?action=update&id=' . (int)$edit_id; ?>"
                class="space-y-5">

                <!-- Link Postingan -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">
                        Link Postingan Instagram <span class="text-red-500">*</span>
                    </label>
                    <input type="url" name="permalink" required
                        class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-omah-green"
                        placeholder="https://www.instagram.com/p/XXXXXX/"
                        value="<?php echo htmlspecialchars($edit_post['permalink'] ?? ''); ?>">
                    <p class="text-xs text-gray-500 mt-1">Buka postingan di Instagram → salin link dari address bar browser.</p>
                </div>

                <!-- Urutan -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Urutan Tampil (angka kecil = tampil duluan)</label>
                    <input type="number" name="sort_order" min="0"
                        class="w-28 px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-omah-green"
                        value="<?php echo (int)($edit_post['sort_order'] ?? 0); ?>">
                </div>

                <div class="flex gap-3 pt-2">
                    <a href="instagram.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>
                        <?php echo $action === 'add' ? 'Tambah Postingan' : 'Simpan Perubahan'; ?>
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>

    </div><!-- /.admin-content -->
</div><!-- /.admin-container -->

<?php include 'includes/admin-footer.php'; ?>


