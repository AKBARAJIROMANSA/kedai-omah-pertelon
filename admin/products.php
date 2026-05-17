<?php
require_once '../config/config.php';
require_login();

$page_title = 'Kelola Produk';
$active_menu = 'products';
$page_css_files = ['css/products.css'];
$page_js_files = ['js/products.js'];

// [PBL-FITUR] CRUD produk: tambah/edit/hapus data menu, termasuk status unggulan & ketersediaan.
// Handle form submissions
$action = $_GET['action'] ?? '';
$success_message = '';
$error_message = '';
$default_product_image = 'default-product.svg';

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'updated') {
        $success_message = 'Produk berhasil diperbarui!';
    } elseif ($_GET['status'] === 'created') {
        $success_message = 'Produk berhasil ditambahkan!';
    }
}

// Ensure old products without image get a default image
$default_image_path = UPLOAD_PATH . 'products/' . $default_product_image;
if (is_file($default_image_path)) {
    db_query("UPDATE products SET image = ? WHERE image IS NULL OR TRIM(image) = ''", [$default_product_image], 's');
}

// [PBL-FITUR] Klasifikasi menu otomatis: deteksi hot/ice coffee dari nama/deskripsi/slug produk lama.
function detect_coffee_type_from_text(array $product): string {
    $source_text = strtolower(($product['name'] ?? '') . ' ' . ($product['description'] ?? ''));
    $slug_text = strtolower($product['slug'] ?? '');
    $force_ice_slugs = ['skypiea', 'berry-manuka-americano', 'triple-peach-americano', 'es-kopi-susu-baileys'];
    $is_ice =
        in_array($slug_text, $force_ice_slugs, true) ||
        strpos($source_text, 'ombean adem') !== false ||
        strpos($source_text, 'dingin') !== false ||
        strpos($source_text, 'ice') !== false ||
        strpos($source_text, 'es ') !== false;

    return $is_ice ? 'ice' : 'hot';
}

function detect_food_type_from_text(array $product): string {
    $food_text = strtolower(($product['name'] ?? '') . ' ' . ($product['description'] ?? '') . ' ' . ($product['slug'] ?? ''));
    $is_mie = strpos($food_text, 'mie') !== false || strpos($food_text, 'bakmi') !== false;
    return $is_mie ? 'mie' : 'other';
}

// Get all products
$products = db_get_all("
    SELECT p.*, c.name as category_name, c.slug as category_slug
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    ORDER BY p.display_order, p.name
") ?? [];

// Backfill coffee_type for old coffee products so edit form is ready
$updated_old_coffee_type = false;
$updated_old_food_type = false;
$updated_old_menu_type = false;
foreach ($products as $product) {
    $category_slug = strtolower($product['category_slug'] ?? '');
    $category_name = trim((string)($product['category_name'] ?? ''));
    $needs_type = empty($product['coffee_type']);
    if ($category_slug === 'kopi' && $needs_type) {
        $detected_type = detect_coffee_type_from_text($product);
        db_query("UPDATE products SET coffee_type = ? WHERE id = ?", [$detected_type, (int)$product['id']], 'si');
        $updated_old_coffee_type = true;
    }

    $needs_food_type = empty($product['food_type']);
    if ($category_slug === 'makanan' && $needs_food_type) {
        $detected_food_type = detect_food_type_from_text($product);
        db_query("UPDATE products SET food_type = ? WHERE id = ?", [$detected_food_type, (int)$product['id']], 'si');
        $updated_old_food_type = true;
    }

    $needs_menu_type = empty(trim((string)($product['menu_type'] ?? '')));
    if ($needs_menu_type) {
        $default_menu_type = 'Lainnya';

        if ($category_slug === 'kopi') {
            $coffee_type_value = $product['coffee_type'] ?? detect_coffee_type_from_text($product);
            $default_menu_type = $coffee_type_value === 'ice' ? 'Ice Coffee' : 'Hot Coffee';
        } elseif ($category_slug === 'makanan') {
            $food_type_value = $product['food_type'] ?? detect_food_type_from_text($product);
            $default_menu_type = $food_type_value === 'mie' ? 'Menu Mie' : 'Makanan Lainnya';
        } elseif ($category_name !== '') {
            $default_menu_type = $category_name;
        }

        db_query("UPDATE products SET menu_type = ? WHERE id = ?", [$default_menu_type, (int)$product['id']], 'si');
        $updated_old_menu_type = true;
    }
}

if ($updated_old_coffee_type || $updated_old_food_type || $updated_old_menu_type) {
    $products = db_get_all(" 
        SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        ORDER BY p.display_order, p.name
    ") ?? [];
}

// Get all categories
$categories = db_get_all("SELECT * FROM categories ORDER BY name") ?? [];

// Handle add/edit product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? null;
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    $existing_image = trim($_POST['existing_image'] ?? '');
    $image_name = $existing_image;
    $coffee_type = $_POST['coffee_type'] ?? '';
    if (!in_array($coffee_type, ['hot', 'ice'], true)) {
        $coffee_type = null;
    }
    $food_type = $_POST['food_type'] ?? '';
    if (!in_array($food_type, ['mie', 'other'], true)) {
        $food_type = null;
    }
    $menu_type = null;
    $selected_category = db_get_row("SELECT slug, name FROM categories WHERE id = ?", [$category_id], 'i');
    $selected_category_slug = strtolower(trim($selected_category['slug'] ?? ''));
    $selected_category_name = strtolower(trim($selected_category['name'] ?? ''));
    $is_coffee_category = $selected_category_slug === 'kopi' || $selected_category_name === 'kopi';
    $is_food_category = $selected_category_slug === 'makanan' || $selected_category_name === 'makanan';

    if ($is_coffee_category && $coffee_type) {
        $menu_type = $coffee_type === 'ice' ? 'Ice Coffee' : 'Hot Coffee';
    } elseif ($is_food_category && $food_type) {
        $menu_type = $food_type === 'mie' ? 'Menu Mie' : 'Makanan Lainnya';
    } else {
        $menu_type = trim($selected_category['name'] ?? '') ?: null;
    }

    if (!$name || !$category_id || $price <= 0) {
        $error_message = 'Semua field harus diisi dengan benar!';
    } elseif ($is_coffee_category && !$coffee_type) {
        $error_message = 'Untuk kategori Kopi, pilih tipe kopi (Hot/Ice).';
    } elseif ($is_food_category && !$food_type) {
        $error_message = 'Untuk kategori Makanan, pilih tipe makanan (Mie/Lainnya).';
    } else {
        try {
            // [PBL-FITUR] Upload gambar produk: validasi ekstensi, ukuran file, dan simpan ke folder uploads.
            // Handle image upload
            if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
                $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
                $upload_dir = UPLOAD_PATH . 'products/';

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $file_size = (int)($_FILES['image']['size'] ?? 0);

                if (!in_array($file_ext, $allowed_ext)) {
                    throw new Exception('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
                }

                if ($file_size > 5 * 1024 * 1024) {
                    throw new Exception('Ukuran gambar maksimal 5MB.');
                }

                $new_file_name = time() . '_' . bin2hex(random_bytes(4)) . '.' . $file_ext;
                $target_file = $upload_dir . $new_file_name;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    throw new Exception('Gagal upload gambar produk.');
                }

                // Delete old image if replaced
                if (!empty($existing_image)) {
                    $old_file = $upload_dir . basename($existing_image);
                    if (is_file($old_file)) {
                        @unlink($old_file);
                    }
                }

                $image_name = $new_file_name;
            }

            // Generate unique slug from name
            $base_slug = strtolower(trim($name));
            $base_slug = preg_replace('/[^a-z0-9\s-]/', '', $base_slug);
            $base_slug = preg_replace('/[\s]+/', '-', $base_slug);
            $base_slug = trim(preg_replace('/-+/', '-', $base_slug), '-');
            $slug = $base_slug;
            $i = 1;
            while (true) {
                $exclude_id = $product_id ? intval($product_id) : 0;
                $existing = $exclude_id
                    ? db_get_row("SELECT id FROM products WHERE slug = ? AND id != ?", [$slug, $exclude_id], 'si')
                    : db_get_row("SELECT id FROM products WHERE slug = ?", [$slug], 's');
                if (!$existing) break;
                $slug = $base_slug . '-' . $i++;
            }

            if ($product_id) {
                // Update product
                db_query(
                    "UPDATE products SET name = ?, slug = ?, description = ?, price = ?, category_id = ?, image = ?, coffee_type = ?, food_type = ?, menu_type = ?, is_featured = ?, is_available = ? WHERE id = ?",
                    [$name, $slug, $description, $price, $category_id, $image_name, $coffee_type, $food_type, $menu_type, $is_featured, $is_available, $product_id],
                    'sssdissssiii'
                );
                redirect(runtime_site_url() . '/admin/products.php?status=updated');
            } else {
                // Add new product
                db_query(
                    "INSERT INTO products (name, slug, description, price, category_id, image, coffee_type, food_type, menu_type, is_featured, is_available) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                    [$name, $slug, $description, $price, $category_id, $image_name, $coffee_type, $food_type, $menu_type, $is_featured, $is_available],
                    'sssdissssii'
                );
                redirect(runtime_site_url() . '/admin/products.php?status=created');
            }
            
            // Refresh products list
            $products = db_get_all("
                SELECT p.*, c.name as category_name, c.slug as category_slug
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                ORDER BY p.display_order, p.name
            ") ?? [];
        } catch (Exception $e) {
            $error_message = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    try {
        db_query("DELETE FROM products WHERE id = ?", [$delete_id], 'i');
        $success_message = 'Produk berhasil dihapus!';
        $products = db_get_all("
            SELECT p.*, c.name as category_name, c.slug as category_slug
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            ORDER BY p.display_order, p.name
        ") ?? [];
    } catch (Exception $e) {
        $error_message = 'Gagal menghapus produk!';
    }
}

// Get product for edit
$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_product = db_get_row("
        SELECT * FROM products WHERE id = ?
    ", [$edit_id], 'i');
}

// Group products to match website menu structure
$grouped_products = [
    'coffee_hot' => [],
    'coffee_ice' => [],
    'food_mie' => [],
    'food_other' => [],
    'non_coffee' => [],
    'snacks' => [],
    'others' => []
];

foreach ($products as $product) {
    $category_slug = strtolower($product['category_slug'] ?? '');
    $category_name = strtolower($product['category_name'] ?? '');
    $source_text = strtolower(($product['name'] ?? '') . ' ' . ($product['description'] ?? ''));
    $slug_text = strtolower($product['slug'] ?? '');

    if ($category_slug === 'kopi' || trim($category_name) === 'kopi') {
        if (!empty($product['coffee_type']) && in_array($product['coffee_type'], ['hot', 'ice'], true)) {
            if ($product['coffee_type'] === 'ice') {
                $grouped_products['coffee_ice'][] = $product;
            } else {
                $grouped_products['coffee_hot'][] = $product;
            }
            continue;
        }

        $is_ice = detect_coffee_type_from_text($product) === 'ice';

        if ($is_ice) {
            $grouped_products['coffee_ice'][] = $product;
        } else {
            $grouped_products['coffee_hot'][] = $product;
        }
        continue;
    }

    if ($category_slug === 'makanan' || strpos($category_name, 'makanan') !== false) {
        if (!empty($product['food_type']) && in_array($product['food_type'], ['mie', 'other'], true)) {
            if ($product['food_type'] === 'mie') {
                $grouped_products['food_mie'][] = $product;
            } else {
                $grouped_products['food_other'][] = $product;
            }
            continue;
        }

        $is_mie = detect_food_type_from_text($product) === 'mie';

        if ($is_mie) {
            $grouped_products['food_mie'][] = $product;
        } else {
            $grouped_products['food_other'][] = $product;
        }
        continue;
    }

    if (
        $category_slug === 'non-kopi' || $category_slug === 'nonkopi' ||
        strpos($category_name, 'non-kopi') !== false ||
        strpos($category_name, 'non kopi') !== false ||
        strpos($category_name, 'non coffee') !== false
    ) {
        $grouped_products['non_coffee'][] = $product;
        continue;
    }

    if (
        $category_slug === 'dessert' || $category_slug === 'cemilan' || $category_slug === 'snack' ||
        strpos($category_name, 'dessert') !== false ||
        strpos($category_name, 'cemilan') !== false ||
        strpos($category_name, 'snack') !== false
    ) {
        $grouped_products['snacks'][] = $product;
        continue;
    }

    $grouped_products['others'][] = $product;
}

include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <div class="admin-content">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Kelola Produk</h1>
            <button type="button" class="btn btn-primary w-full sm:w-auto justify-center js-product-add">
                <i class="fas fa-plus mr-2"></i> Tambah Produk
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

        <?php
        $sections = [
            ['title' => 'Coffee - Hot Coffee', 'items' => $grouped_products['coffee_hot']],
            ['title' => 'Coffee - Ice Coffee', 'items' => $grouped_products['coffee_ice']],
            ['title' => 'Makanan - Menu Mie', 'items' => $grouped_products['food_mie']],
            ['title' => 'Makanan - Lainnya', 'items' => $grouped_products['food_other']],
            ['title' => 'Non Coffee', 'items' => $grouped_products['non_coffee']],
            ['title' => 'Cemilan', 'items' => $grouped_products['snacks']],
            ['title' => 'Lainnya', 'items' => $grouped_products['others']],
        ];
        ?>

        <?php foreach ($sections as $section): ?>
            <?php if (!empty($section['items'])): ?>
                <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                    <div class="px-4 py-3 admin-panel-header-soft">
                        <h3 class="text-lg font-bold text-gray-800"><?php echo $section['title']; ?> <span class="text-sm text-gray-500">(<?php echo count($section['items']); ?>)</span></h3>
                    </div>
                    <div class="table-responsive admin-swipe-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Tipe</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($section['items'] as $product): ?>
                                    <tr>
                                        <td>
                                            <?php
                                                $product_image = !empty($product['image']) ? basename($product['image']) : '';
                                                $product_image_path = $product_image ? UPLOAD_PATH . 'products/' . $product_image : '';
                                                $has_product_image = $product_image && is_file($product_image_path);
                                            ?>
                                            <?php if ($has_product_image): ?>
                                                <img src="<?php echo UPLOAD_URL . 'products/' . rawurlencode($product_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-thumb-image">
                                            <?php else: ?>
                                                <span class="text-xs text-gray-500">Tidak ada</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="font-semibold text-gray-800"><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                        <td>
                                            <?php
                                                $row_category_slug = strtolower($product['category_slug'] ?? '');
                                                $row_type_label = '-';
                                                $row_type_class = 'bg-gray-100 text-gray-700';

                                                if ($row_category_slug === 'kopi') {
                                                    if (($product['coffee_type'] ?? '') === 'ice') {
                                                        $row_type_label = 'Ice Coffee';
                                                        $row_type_class = 'bg-blue-100 text-blue-700';
                                                    } else {
                                                        $row_type_label = 'Hot Coffee';
                                                        $row_type_class = 'bg-orange-100 text-orange-700';
                                                    }
                                                } elseif ($row_category_slug === 'makanan') {
                                                    if (($product['food_type'] ?? '') === 'mie') {
                                                        $row_type_label = 'Menu Mie';
                                                        $row_type_class = 'bg-amber-100 text-amber-700';
                                                    } else {
                                                        $row_type_label = 'Makanan Lainnya';
                                                        $row_type_class = 'bg-lime-100 text-lime-700';
                                                    }
                                                } elseif ($row_category_slug === 'non-kopi' || $row_category_slug === 'nonkopi') {
                                                    $row_type_label = !empty($product['menu_type']) ? $product['menu_type'] : 'Non Coffee';
                                                    $row_type_class = 'bg-cyan-100 text-cyan-700';
                                                } elseif ($row_category_slug === 'dessert' || $row_category_slug === 'cemilan' || $row_category_slug === 'snack') {
                                                    $row_type_label = !empty($product['menu_type']) ? $product['menu_type'] : 'Cemilan';
                                                    $row_type_class = 'bg-pink-100 text-pink-700';
                                                } elseif (!empty($product['menu_type'])) {
                                                    $row_type_label = $product['menu_type'];
                                                    $row_type_class = 'bg-purple-100 text-purple-700';
                                                }
                                            ?>
                                            <span class="px-2 py-1 text-xs rounded-full <?php echo $row_type_class; ?>">
                                                <?php echo $row_type_label; ?>
                                            </span>
                                        </td>
                                        <td class="font-bold text-gray-800">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php if ($product['is_available']): ?>
                                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">Tersedia</span>
                                            <?php else: ?>
                                                <span class="px-3 py-1 bg-red-100 text-red-800 text-xs rounded-full">Tidak Tersedia</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-sm product-crud-actions">
                                            <a
                                                href="?edit=<?php echo $product['id']; ?>"
                                                data-product-id="<?php echo (int)$product['id']; ?>"
                                                class="admin-action-icon admin-action-edit js-product-edit-link"
                                                title="Edit"
                                                aria-label="Edit produk"
                                            >
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>
                                            <a
                                                href="?delete=<?php echo $product['id']; ?>"
                                                class="admin-action-icon admin-action-delete js-confirm-link"
                                                data-confirm-message="Yakin ingin menghapus produk ini?"
                                                title="Hapus"
                                                aria-label="Hapus produk"
                                            >
                                                <i class="fas fa-trash text-xs"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if (empty($products)): ?>
            <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">Tidak ada produk</div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Add/Edit Product -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold text-gray-800" id="modalTitle">Tambah Produk</h2>
            <button type="button" class="text-gray-500 hover:text-gray-700 text-2xl js-product-modal-close">&times;</button>
        </div>

        <form method="POST" id="productForm" class="product-modal-form" enctype="multipart/form-data">
            <input type="hidden" name="product_id" id="productId" value="">
            <input type="hidden" name="existing_image" id="existingImage" value="">

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Produk *</label>
                <input type="text" name="name" id="productName" class="w-full px-4 py-2 border border-gray-300 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Kategori *</label>
                <select name="category_id" id="categoryId" class="w-full px-4 py-2 border border-gray-300 rounded" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" data-slug="<?php echo htmlspecialchars($cat['slug'] ?? '', ENT_QUOTES); ?>" data-name="<?php echo htmlspecialchars($cat['name'] ?? '', ENT_QUOTES); ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4 admin-inline-hidden" id="coffeeTypeWrapper">
                <label class="block text-gray-700 font-semibold mb-2">Tipe Kopi</label>
                <select name="coffee_type" id="coffeeType" class="w-full px-4 py-2 border border-gray-300 rounded">
                    <option value="">Pilih Tipe</option>
                    <option value="hot">Hot Coffee</option>
                    <option value="ice">Ice Coffee</option>
                </select>
            </div>

            <div class="mb-4 admin-inline-hidden" id="foodTypeWrapper">
                <label class="block text-gray-700 font-semibold mb-2">Tipe Makanan</label>
                <select name="food_type" id="foodType" class="w-full px-4 py-2 border border-gray-300 rounded">
                    <option value="">Pilih Tipe</option>
                    <option value="mie">Menu Mie</option>
                    <option value="other">Makanan Lainnya</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Harga (Rp) *</label>
                <input type="number" name="price" id="productPrice" class="w-full px-4 py-2 border border-gray-300 rounded" min="0" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                <textarea name="description" id="productDescription" class="w-full px-4 py-2 border border-gray-300 rounded" rows="4"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Gambar Produk</label>
                <input type="file" name="image" id="productImage" class="w-full px-4 py-2 border border-gray-300 rounded" accept="image/jpeg,image/png,image/webp">
                <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG, WEBP. Maksimal 5MB.</p>
                <div id="currentImageInfo" class="text-xs text-gray-600 mt-2 admin-inline-hidden"></div>
            </div>

            <div class="mb-4 flex gap-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_featured" id="isFeatured" class="w-4 h-4">
                    <span class="ml-2 text-gray-700">Jadikan Unggulan</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="is_available" id="isAvailable" class="w-4 h-4" checked>
                    <span class="ml-2 text-gray-700">Tersedia</span>
                </label>
            </div>

            <div class="flex gap-2 justify-end product-form-actions">
                <button type="button" class="btn btn-secondary js-product-modal-close">Batalkan</button>
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<div id="productsPageConfig"
     data-edit-product="<?php echo htmlspecialchars($edit_product ? json_encode($edit_product) : '', ENT_QUOTES, 'UTF-8'); ?>"></div>

<?php include 'includes/admin-footer.php'; ?>
