<?php
require_once '../config/config.php';
require_login();

$page_title = 'Form Kategori';
$active_menu = 'categories';
$page_css_files = ['css/category-form.css'];
$page_js_files = ['js/category-form.js'];

$action = $_GET['action'] ?? 'add';
if (!in_array($action, ['add', 'edit'], true)) {
    $action = 'add';
}

$edit_id = (int)($_GET['id'] ?? 0);
$edit_category = null;

if ($action === 'edit') {
    if ($edit_id <= 0) {
        redirect(runtime_site_url() . '/admin/categories.php');
    }

    $edit_category = db_get_row('SELECT * FROM categories WHERE id = ?', [$edit_id], 'i');
    if (!$edit_category) {
        redirect(runtime_site_url() . '/admin/categories.php');
    }
}

include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>

    <div class="admin-content">
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl w-full">
            <div class="flex items-center justify-between mb-5">
                <h1 class="text-2xl font-bold text-gray-800">
                    <?php echo $action === 'add' ? 'Tambah Kategori' : 'Edit Kategori'; ?>
                </h1>
                <a href="categories.php" class="btn btn-secondary">Kembali</a>
            </div>

            <form method="POST" action="categories.php" class="space-y-4">
                <input type="hidden" name="category_id" value="<?php echo (int)($edit_category['id'] ?? 0); ?>">

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nama Kategori *</label>
                    <input type="text" name="name" id="catName" value="<?php echo htmlspecialchars($edit_category['name'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded" required maxlength="100">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Slug <span class="text-xs font-normal text-gray-400">(otomatis, bisa diubah)</span></label>
                    <input type="text" name="slug" id="catSlug" value="<?php echo htmlspecialchars($edit_category['slug'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded font-mono text-sm" maxlength="100" placeholder="contoh: hot-coffee">
                    <p class="text-xs text-gray-400 mt-1">Huruf kecil, angka, dan tanda hubung saja.</p>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Icon <span class="text-xs font-normal text-gray-400">(class Font Awesome, opsional)</span></label>
                    <input type="text" name="icon" value="<?php echo htmlspecialchars($edit_category['icon'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded font-mono text-sm" maxlength="50" placeholder="fas fa-coffee">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi <span class="text-xs font-normal text-gray-400">(opsional)</span></label>
                    <textarea name="description" class="w-full px-4 py-2 border border-gray-300 rounded" rows="3"><?php echo htmlspecialchars($edit_category['description'] ?? ''); ?></textarea>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Urutan Tampil</label>
                    <input type="number" name="display_order" value="<?php echo (int)($edit_category['display_order'] ?? 0); ?>" class="w-full px-4 py-2 border border-gray-300 rounded" min="0">
                    <p class="text-xs text-gray-400 mt-1">Angka kecil = tampil lebih dulu.</p>
                </div>

                <div class="flex flex-col gap-2 pt-2 sm:flex-row sm:justify-end">
                    <a href="categories.php" class="btn btn-secondary inline-flex items-center justify-center">Batal</a>
                    <button type="submit" class="btn btn-primary inline-flex items-center justify-center">
                        <?php echo $action === 'add' ? 'Simpan Kategori' : 'Update Kategori'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
