<?php
require_once '../config/config.php';
require_login();

$page_title = 'Dashboard Admin';
$active_menu = 'dashboard';
$page_css_files = ['css/dashboard.css'];

// Get statistics
$total_products = db_get_row("SELECT COUNT(*) as total FROM products")['total'] ?? 0;
$total_categories = db_get_row("SELECT COUNT(*) as total FROM categories")['total'] ?? 0;
$total_reservations = db_get_row("SELECT COUNT(*) as total FROM reservations WHERE status = 'pending'")['total'] ?? 0;
$total_testimonials = db_get_row("SELECT COUNT(*) as total FROM testimonials")['total'] ?? 0;

// Get recent products
$recent_products = db_get_all("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 5") ?? [];

// Get recent reservations
$recent_reservations = db_get_all("SELECT * FROM reservations WHERE status = 'pending' ORDER BY created_at DESC LIMIT 5") ?? [];

include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <div class="admin-content">
        <div class="content-header">
            <h1>Dashboard</h1>
            <p class="text-gray-600">Selamat datang kembali! Berikut overview Omah Pertelon</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Total Produk</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total_products; ?></h3>
                    </div>
                    <i class="fas fa-coffee text-4xl text-blue-500 opacity-20"></i>
                </div>
                <a href="products.php" class="text-blue-500 text-sm mt-4 inline-block hover:underline">Kelola Produk →</a>
            </div>

            <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Kategori</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total_categories; ?></h3>
                    </div>
                    <i class="fas fa-th-large text-4xl text-purple-500 opacity-20"></i>
                </div>
                <a href="categories.php" class="text-purple-500 text-sm mt-4 inline-block hover:underline">Kelola Kategori →</a>
            </div>

            <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Reservasi Pending</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total_reservations; ?></h3>
                    </div>
                    <i class="fas fa-calendar-check text-4xl text-orange-500 opacity-20"></i>
                </div>
                <a href="reservations.php" class="text-orange-500 text-sm mt-4 inline-block hover:underline">Lihat Reservasi →</a>
            </div>

            <div class="stat-card bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Testimonial</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total_testimonials; ?></h3>
                    </div>
                    <i class="fas fa-star text-4xl text-green-500 opacity-20"></i>
                </div>
                <a href="testimonials.php" class="text-green-500 text-sm mt-4 inline-block hover:underline">Kelola Review →</a>
            </div>
        </div>

        <!-- Recent Products & Reservations -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Products -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-gray-800">Produk Terbaru</h2>
                    <a href="products.php" class="text-blue-500 text-sm hover:underline">Lihat Semua</a>
                </div>
                <div class="space-y-3">
                    <?php if (!empty($recent_products)): ?>
                        <?php foreach ($recent_products as $product): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded hover:bg-gray-100 transition">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($product['name']); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo htmlspecialchars($product['category_name']); ?></p>
                                </div>
                                <p class="font-bold text-gray-800">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-8">Tidak ada produk</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Reservations -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-gray-800">Reservasi Menunggu</h2>
                    <a href="reservations.php" class="text-orange-500 text-sm hover:underline">Lihat Semua</a>
                </div>
                <div class="space-y-3">
                    <?php if (!empty($recent_reservations)): ?>
                        <?php foreach ($recent_reservations as $res): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded hover:bg-gray-100 transition">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($res['name']); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo date('d M Y H:i', strtotime($res['reservation_date'])); ?></p>
                                </div>
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pending</span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-8">Tidak ada reservasi</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6">Aksi Cepat</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <a href="products.php?action=add" class="flex flex-col items-center gap-3 p-4 rounded-lg border-2 border-dashed border-blue-300 hover:border-blue-500 hover:bg-blue-50 transition text-center">
                    <i class="fas fa-plus text-2xl text-blue-500"></i>
                    <span class="text-sm font-semibold text-gray-700">Tambah Produk</span>
                </a>

                <a href="gallery.php?action=upload" class="flex flex-col items-center gap-3 p-4 rounded-lg border-2 border-dashed border-green-300 hover:border-green-500 hover:bg-green-50 transition text-center">
                    <i class="fas fa-image text-2xl text-green-500"></i>
                    <span class="text-sm font-semibold text-gray-700">Upload Gambar</span>
                </a>

                <a href="settings.php" class="flex flex-col items-center gap-3 p-4 rounded-lg border-2 border-dashed border-purple-300 hover:border-purple-500 hover:bg-purple-50 transition text-center">
                    <i class="fas fa-cog text-2xl text-purple-500"></i>
                    <span class="text-sm font-semibold text-gray-700">Pengaturan</span>
                </a>

                <a href="testimonials.php" class="flex flex-col items-center gap-3 p-4 rounded-lg border-2 border-dashed border-orange-300 hover:border-orange-500 hover:bg-orange-50 transition text-center">
                    <i class="fas fa-comments text-2xl text-orange-500"></i>
                    <span class="text-sm font-semibold text-gray-700">Review</span>
                </a>

                <a href="logout.php" class="flex flex-col items-center gap-3 p-4 rounded-lg border-2 border-dashed border-red-300 hover:border-red-500 hover:bg-red-50 transition text-center">
                    <i class="fas fa-sign-out-alt text-2xl text-red-500"></i>
                    <span class="text-sm font-semibold text-gray-700">Logout</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
