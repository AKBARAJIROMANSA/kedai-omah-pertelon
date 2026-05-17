<?php
require_once '../config/config.php';
require_login();

$page_title = 'Form Produk';
$active_menu = 'products';
$page_css_files = ['css/product-form.css'];
$page_js_files = ['js/product-form.js'];

$action = $_GET['action'] ?? 'add';
if (!in_array($action, ['add', 'edit'], true)) {
    $action = 'add';
}

$edit_id = (int)($_GET['id'] ?? 0);
$edit_product = null;

if ($action === 'edit') {
    if ($edit_id <= 0) {
        redirect(runtime_site_url() . '/admin/products.php');
    }

    $edit_product = db_get_row('SELECT * FROM products WHERE id = ?', [$edit_id], 'i');
    if (!$edit_product) {
        redirect(runtime_site_url() . '/admin/products.php');
    }
}

$categories = db_get_all('SELECT * FROM categories ORDER BY name') ?? [];

include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>

    <div class="admin-content">
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl w-full">
            <div class="flex items-center justify-between mb-5">
                <h1 class="text-2xl font-bold text-gray-800">
                    <?php echo $action === 'add' ? 'Tambah Produk' : 'Edit Produk'; ?>
                </h1>
                <a href="products.php" class="btn btn-secondary">Kembali</a>
            </div>

            <form method="POST" action="products.php" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="product_id" value="<?php echo (int)($edit_product['id'] ?? 0); ?>">
                <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_product['image'] ?? ''); ?>">

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nama Produk *</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($edit_product['name'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Kategori *</label>
                    <select name="category_id" id="formCategoryId" class="w-full px-4 py-2 border border-gray-300 rounded" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option
                                value="<?php echo (int)$cat['id']; ?>"
                                data-slug="<?php echo htmlspecialchars($cat['slug'] ?? '', ENT_QUOTES); ?>"
                                data-name="<?php echo htmlspecialchars($cat['name'] ?? '', ENT_QUOTES); ?>"
                                <?php echo ((int)($edit_product['category_id'] ?? 0) === (int)$cat['id']) ? 'selected' : ''; ?>
                            >
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="formCoffeeTypeWrapper" class="admin-inline-hidden">
                    <label class="block text-gray-700 font-semibold mb-2">Tipe Kopi</label>
                    <select name="coffee_type" id="formCoffeeType" class="w-full px-4 py-2 border border-gray-300 rounded">
                        <option value="">Pilih Tipe</option>
                        <option value="hot" <?php echo (($edit_product['coffee_type'] ?? '') === 'hot') ? 'selected' : ''; ?>>Hot Coffee</option>
                        <option value="ice" <?php echo (($edit_product['coffee_type'] ?? '') === 'ice') ? 'selected' : ''; ?>>Ice Coffee</option>
                    </select>
                </div>

                <div id="formFoodTypeWrapper" class="admin-inline-hidden">
                    <label class="block text-gray-700 font-semibold mb-2">Tipe Makanan</label>
                    <select name="food_type" id="formFoodType" class="w-full px-4 py-2 border border-gray-300 rounded">
                        <option value="">Pilih Tipe</option>
                        <option value="mie" <?php echo (($edit_product['food_type'] ?? '') === 'mie') ? 'selected' : ''; ?>>Menu Mie</option>
                        <option value="other" <?php echo (($edit_product['food_type'] ?? '') === 'other') ? 'selected' : ''; ?>>Makanan Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Harga (Rp) *</label>
                    <input type="number" name="price" value="<?php echo htmlspecialchars((string)($edit_product['price'] ?? '')); ?>" class="w-full px-4 py-2 border border-gray-300 rounded" min="0" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded"><?php echo htmlspecialchars($edit_product['description'] ?? ''); ?></textarea>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Gambar Produk</label>
                    <input type="file" name="image" class="w-full px-4 py-2 border border-gray-300 rounded" accept="image/jpeg,image/png,image/webp">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG, WEBP. Maksimal 5MB.</p>
                    <?php if (!empty($edit_product['image'])): ?>
                        <p class="text-xs text-gray-600 mt-1">Gambar saat ini: <?php echo htmlspecialchars($edit_product['image']); ?></p>
                    <?php endif; ?>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_featured" class="w-4 h-4" <?php echo !empty($edit_product['is_featured']) ? 'checked' : ''; ?>>
                        <span class="ml-2 text-gray-700">Jadikan Unggulan</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_available" class="w-4 h-4" <?php echo array_key_exists('is_available', $edit_product ?? []) ? (!empty($edit_product['is_available']) ? 'checked' : '') : 'checked'; ?>>
                        <span class="ml-2 text-gray-700">Tersedia</span>
                    </label>
                </div>

                <div class="flex flex-col gap-2 pt-2 sm:flex-row sm:justify-end">
                    <a href="products.php" class="btn btn-secondary inline-flex items-center justify-center">Batal</a>
                    <button type="submit" class="btn btn-primary inline-flex items-center justify-center">
                        <?php echo $action === 'add' ? 'Simpan Produk' : 'Update Produk'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
