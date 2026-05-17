<?php
require_once '../config/config.php';
require_login();

$page_title = 'Kelola Kategori';
$active_menu = 'categories';
$page_css_files = ['css/categories.css'];
$page_js_files = ['js/categories.js'];

$success_message = '';
$error_message = '';

// Helper: generate slug from name
function make_slug(string $name): string {
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s]+/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $product_count = db_get_row("SELECT COUNT(*) as total FROM products WHERE category_id = ?", [$delete_id], 'i')['total'] ?? 0;
    if ($product_count > 0) {
        $error_message = 'Kategori tidak bisa dihapus karena masih memiliki ' . $product_count . ' produk.';
    } else {
        db_query("DELETE FROM categories WHERE id = ?", [$delete_id], 'i');
        $success_message = 'Kategori berhasil dihapus!';
    }
}

// Handle add / edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = intval($_POST['category_id'] ?? 0);
    $name        = trim($_POST['name'] ?? '');
    $slug        = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icon        = trim($_POST['icon'] ?? '');
    $display_order = intval($_POST['display_order'] ?? 0);

    if ($slug === '') {
        $slug = make_slug($name);
    } else {
        $slug = make_slug($slug);
    }

    if ($name === '') {
        $error_message = 'Nama kategori wajib diisi!';
    } else {
        // Check for duplicate slug (exclude current id on edit)
        $slug_check = $category_id
            ? db_get_row("SELECT id FROM categories WHERE slug = ? AND id != ?", [$slug, $category_id], 'si')
            : db_get_row("SELECT id FROM categories WHERE slug = ?", [$slug], 's');

        if ($slug_check) {
            $error_message = 'Slug "' . htmlspecialchars($slug) . '" sudah digunakan oleh kategori lain.';
        } else {
            try {
                if ($category_id) {
                    $dup = db_get_row("SELECT id FROM categories WHERE display_order = ? AND id != ?", [$display_order, $category_id], 'ii');
                    if ($dup) {
                        db_query("UPDATE categories SET display_order = display_order + 1 WHERE display_order >= ? AND id != ?", [$display_order, $category_id], 'ii');
                    }
                    db_query(
                        "UPDATE categories SET name = ?, slug = ?, description = ?, icon = ?, display_order = ? WHERE id = ?",
                        [$name, $slug, $description, $icon, $display_order, $category_id],
                        'ssssis'
                    );
                    $success_message = 'Kategori berhasil diperbarui!';
                } else {
                    $dup = db_get_row("SELECT id FROM categories WHERE display_order = ?", [$display_order], 'i');
                    if ($dup) {
                        db_query("UPDATE categories SET display_order = display_order + 1 WHERE display_order >= ?", [$display_order], 'i');
                    }
                    db_query(
                        "INSERT INTO categories (name, slug, description, icon, display_order) VALUES (?, ?, ?, ?, ?)",
                        [$name, $slug, $description, $icon, $display_order],
                        'ssssi'
                    );
                    $success_message = 'Kategori berhasil ditambahkan!';
                }
            } catch (Exception $e) {
                $error_message = 'Terjadi kesalahan: ' . $e->getMessage();
            }
        }
    }
}

// Get edit target
$edit_category = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_category = db_get_row("SELECT * FROM categories WHERE id = ?", [$edit_id], 'i');
}

// Fetch all categories with product count
$categories = db_get_all("
    SELECT c.*, COUNT(p.id) as product_count
    FROM categories c
    LEFT JOIN products p ON p.category_id = c.id
    GROUP BY c.id
    ORDER BY c.display_order, c.name
") ?? [];

include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>

    <div class="admin-content">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Kelola Kategori</h1>
            <button type="button" class="btn btn-primary w-full sm:w-auto justify-center js-category-add">
                <i class="fas fa-plus mr-2"></i> Tambah Kategori
            </button>
        </div>

        <!-- Messages -->
        <?php if ($success_message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                <i class="fas fa-check-circle mr-2"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Categories Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Icon</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-gray-500 py-8">Belum ada kategori</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td class="text-center text-gray-500"><?php echo (int)$cat['display_order']; ?></td>
                                    <td class="font-semibold text-gray-800"><?php echo htmlspecialchars($cat['name']); ?></td>
                                    <td>
                                        <code class="text-xs bg-gray-100 px-2 py-1 rounded"><?php echo htmlspecialchars($cat['slug']); ?></code>
                                    </td>
                                    <td>
                                        <?php if (!empty($cat['icon'])): ?>
                                            <i class="<?php echo htmlspecialchars($cat['icon']); ?> text-gray-600"></i>
                                            <span class="text-xs text-gray-400 ml-1"><?php echo htmlspecialchars($cat['icon']); ?></span>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-sm text-gray-600 max-w-xs truncate">
                                        <?php echo htmlspecialchars($cat['description'] ?? ''); ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="products.php" class="inline-block px-3 py-1 bg-amber-100 text-amber-700 text-xs rounded-full font-semibold hover:bg-amber-200 transition">
                                            <?php echo (int)$cat['product_count']; ?> produk
                                        </a>
                                    </td>
                                    <td class="text-sm space-x-2 whitespace-nowrap">
                                        <button
                                            type="button"
                                            class="admin-action-icon admin-action-edit js-category-edit"
                                            data-category="<?php echo htmlspecialchars(json_encode($cat), ENT_QUOTES, 'UTF-8'); ?>"
                                            title="Edit"
                                            aria-label="Edit kategori"
                                        >
                                            <i class="fas fa-edit text-xs"></i>
                                        </button>
                                        <?php if ((int)$cat['product_count'] === 0): ?>
                                            <a
                                                href="?delete=<?php echo $cat['id']; ?>"
                                                class="admin-action-icon admin-action-delete js-confirm-link"
                                                data-confirm-message="Yakin ingin menghapus kategori ini?"
                                                title="Hapus"
                                                aria-label="Hapus kategori"
                                            >
                                                <i class="fas fa-trash text-xs"></i>
                                            </a>
                                        <?php else: ?>
                                            <span
                                                class="admin-action-icon admin-action-disabled"
                                                title="Tidak bisa dihapus, masih ada produk"
                                                aria-label="Tidak bisa dihapus"
                                            >
                                                <i class="fas fa-trash text-xs"></i>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add/Edit Category -->
<div id="categoryModal" class="modal">
    <div class="modal-content admin-modal-content-compact">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold text-gray-800" id="modalTitle">Tambah Kategori</h2>
            <button type="button" class="text-gray-500 hover:text-gray-700 text-2xl js-category-modal-close">&times;</button>
        </div>

        <form method="POST" id="categoryForm">
            <input type="hidden" name="category_id" id="categoryId" value="">

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Kategori *</label>
                <input type="text" name="name" id="catName" class="w-full px-4 py-2 border border-gray-300 rounded" required maxlength="100">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Slug
                    <span class="text-xs font-normal text-gray-400">(otomatis, bisa diubah)</span>
                </label>
                <input type="text" name="slug" id="catSlug" class="w-full px-4 py-2 border border-gray-300 rounded font-mono text-sm" maxlength="100"
                       placeholder="contoh: hot-coffee">
                <p class="text-xs text-gray-400 mt-1">Huruf kecil, angka, dan tanda hubung saja.</p>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Icon
                    <span class="text-xs font-normal text-gray-400">(class Font Awesome, opsional)</span>
                </label>
                <input type="text" name="icon" id="catIcon" class="w-full px-4 py-2 border border-gray-300 rounded font-mono text-sm" maxlength="50"
                       placeholder="fas fa-coffee">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Deskripsi
                    <span class="text-xs font-normal text-gray-400">(opsional)</span>
                </label>
                <textarea name="description" id="catDescription" class="w-full px-4 py-2 border border-gray-300 rounded" rows="3"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Urutan Tampil</label>
                <input type="number" name="display_order" id="catOrder" class="w-full px-4 py-2 border border-gray-300 rounded" value="0" min="0">
                <p class="text-xs text-gray-400 mt-1">Angka kecil = tampil lebih dulu.</p>
            </div>

            <div class="flex gap-2 justify-end">
                <button type="button" class="btn btn-secondary js-category-modal-close">Batalkan</button>
                <button type="submit" class="btn btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<div id="categoriesPageConfig"
     data-edit-category="<?php echo htmlspecialchars($edit_category ? json_encode($edit_category) : '', ENT_QUOTES, 'UTF-8'); ?>"></div>

<?php include 'includes/admin-footer.php'; ?>
