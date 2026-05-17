<?php
require_once '../config/config.php';
require_login();

$page_title = 'Galeri';
$active_menu = 'gallery';

$success_message = '';
$error_message = '';

// [PBL-FITUR] Manajemen galeri admin: upload gambar dengan validasi tipe file dan batas ukuran.
// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['gallery_image'])) {
    $folder = $_POST['folder'] ?? 'Indoor';
    $upload_dir = UPLOAD_PATH . 'gallery/' . $folder . '/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
    $file = $_FILES['gallery_image'];

    if (in_array($file['type'], $allowed_types) && $file['size'] <= 5000000) {
        $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file['name']));
        $upload_path = $upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            $success_message = 'Gambar berhasil diupload ke folder ' . htmlspecialchars($folder);
        } else {
            $error_message = 'Gagal mengupload file!';
        }
    } else {
        $error_message = 'Format file tidak didukung atau ukuran terlalu besar (max 5MB)!';
    }
}

// Handle delete image
if (isset($_GET['delete_image'])) {
    $folder = $_GET['folder'] ?? 'Indoor';
    $filename = basename($_GET['delete_image']);
    $file_path = UPLOAD_PATH . 'gallery/' . $folder . '/' . $filename;
    
    if (file_exists($file_path) && unlink($file_path)) {
        $success_message = 'Gambar berhasil dihapus!';
    } else {
        $error_message = 'Gagal menghapus gambar!';
    }
}

// Get gallery images
$folders = ['Indoor', 'Outdoor'];
$gallery_items = [];

foreach ($folders as $folder) {
    $folder_path = UPLOAD_PATH . 'gallery/' . $folder . '/';
    if (is_dir($folder_path)) {
        $files = scandir($folder_path);
        foreach ($files as $file) {
            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                $gallery_items[] = [
                    'file' => $file,
                    'folder' => $folder,
                    'url' => UPLOAD_URL . 'gallery/' . $folder . '/' . $file,
                    'size' => filesize($folder_path . $file)
                ];
            }
        }
    }
}

include 'includes/admin-header.php';
?>

<div class="admin-container">
    <?php include 'includes/admin-sidebar.php'; ?>
    
    <div class="admin-content">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Kelola Galeri</h1>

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

        <!-- Upload Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Upload Gambar Baru</h2>
            
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Pilih Folder</label>
                        <select name="folder" class="w-full px-4 py-2 border border-gray-300 rounded" required>
                            <option value="Indoor">Indoor</option>
                            <option value="Outdoor">Outdoor</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Pilih Gambar</label>
                        <input type="file" name="gallery_image" class="w-full px-4 py-2 border border-gray-300 rounded" accept="image/*" required>
                    </div>
                </div>

                <p class="text-sm text-gray-600">Format: JPG, PNG, WebP | Max 2MB</p>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload mr-2"></i> Upload Gambar
                </button>
            </form>
        </div>

        <!-- Gallery Grid -->
        <div>
            <h2 class="text-xl font-bold text-gray-800 mb-4">Galeri Saat Ini</h2>
            
            <?php foreach ($folders as $folder): ?>
                <h3 class="text-lg font-semibold text-gray-700 mb-4 mt-6"><?php echo $folder; ?></h3>
                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
                    <?php 
                    $folder_items = array_filter($gallery_items, fn($item) => $item['folder'] === $folder);
                    if (!empty($folder_items)): 
                        foreach ($folder_items as $item): 
                    ?>
                        <div class="bg-white rounded-lg shadow overflow-hidden group">
                            <div class="relative aspect-square overflow-hidden bg-gray-200">
                                <img src="<?php echo $item['url']; ?>" alt="Gallery" class="w-full h-full object-cover group-hover:scale-110 transition">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                    <a href="<?php echo $item['url']; ?>" target="_blank" class="bg-white text-gray-800 p-2 rounded hover:bg-gray-100" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="?delete_image=<?php echo urlencode($item['file']); ?>&folder=<?php echo $folder; ?>" class="admin-action-icon admin-action-delete js-confirm-link" data-confirm-message="Yakin ingin menghapus foto ini?" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="p-3">
                                <p class="text-xs text-gray-600 truncate"><?php echo htmlspecialchars($item['file']); ?></p>
                                <p class="text-xs text-gray-500 mt-1"><?php echo round($item['size'] / 1024, 1); ?> KB</p>
                            </div>
                        </div>
                    <?php 
                        endforeach;
                    else:
                    ?>
                        <p class="text-gray-500 col-span-4 text-center py-8">Tidak ada gambar di folder <?php echo $folder; ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
