<?php
require_once '../config/config.php';
require_login();

redirect(SITE_URL . '/admin/dashboard.php');

$page_title = 'Dashboard Admin';

// Get statistics
$total_products = db_get_row("SELECT COUNT(*) as total FROM products")['total'];
$total_categories = db_get_row("SELECT COUNT(*) as total FROM categories")['total'];
$total_reservations = db_get_row("SELECT COUNT(*) as total FROM reservations WHERE status = 'pending'")['total'];
$total_gallery = db_get_row("SELECT COUNT(*) as total FROM gallery WHERE is_active = 1")['total'];

// Get recent reservations
$recent_reservations = db_get_all("SELECT * FROM reservations ORDER BY created_at DESC LIMIT 5");

include 'includes/header.php';
?>

<div class="dashboard-stats">
    <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-icon stat-icon-gradient-1">
            <i class="fas fa-coffee"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_products; ?></h3>
            <p>Total Produk</p>
        </div>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-icon stat-icon-gradient-2">
            <i class="fas fa-th-large"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_categories; ?></h3>
            <p>Kategori</p>
        </div>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-icon stat-icon-gradient-3">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_reservations; ?></h3>
            <p>Reservasi Pending</p>
        </div>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="400">
        <div class="stat-icon stat-icon-gradient-4">
            <i class="fas fa-images"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_gallery; ?></h3>
            <p>Foto Gallery</p>
        </div>
    </div>
</div>

<div class="dashboard-content">
    <div class="content-card" data-aos="fade-up">
        <div class="card-header">
            <h3><i class="fas fa-calendar-alt"></i> Reservasi Terbaru</h3>
            <a href="reservations.php" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <?php if(count($recent_reservations) > 0): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal & Waktu</th>
                            <th>Tamu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_reservations as $reservation): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($reservation['name']); ?></strong><br>
                                <small><?php echo htmlspecialchars($reservation['phone']); ?></small>
                            </td>
                            <td>
                                <?php echo date('d M Y', strtotime($reservation['date'])); ?><br>
                                <small><?php echo date('H:i', strtotime($reservation['time'])); ?> WIB</small>
                            </td>
                            <td><?php echo $reservation['guests']; ?> orang</td>
                            <td>
                                <span class="badge badge-<?php echo $reservation['status']; ?>">
                                    <?php echo ucfirst($reservation['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="reservations.php?id=<?php echo $reservation['id']; ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Belum ada reservasi</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="content-card" data-aos="fade-up" data-aos-delay="100">
        <div class="card-header">
            <h3><i class="fas fa-chart-line"></i> Quick Actions</h3>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a href="products.php?action=add" class="quick-action-btn">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah Produk</span>
                </a>
                <a href="gallery.php?action=add" class="quick-action-btn">
                    <i class="fas fa-image"></i>
                    <span>Upload Foto</span>
                </a>
                <a href="settings.php" class="quick-action-btn">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
                <a href="<?php echo SITE_URL; ?>" target="_blank" class="quick-action-btn">
                    <i class="fas fa-external-link-alt"></i>
                    <span>Lihat Website</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
