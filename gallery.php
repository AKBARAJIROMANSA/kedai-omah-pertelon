<?php
require_once 'config/config.php';
$page_title = 'Galeri Foto Kedai';
$active_page = 'gallery';

$collect_gallery_items = function ($relative_folder, $label) {
    $items = [];
    $absolute_folder = UPLOAD_PATH . 'gallery/' . $relative_folder . '/';

    if (!is_dir($absolute_folder)) {
        return $items;
    }

    $files = scandir($absolute_folder);
    $image_files = [];

    foreach ($files as $file) {
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            $image_files[] = $file;
        }
    }

    sort($image_files, SORT_NATURAL | SORT_FLAG_CASE);

    foreach ($image_files as $file) {
        $title = ucwords(str_replace(['-', '_'], ' ', pathinfo($file, PATHINFO_FILENAME)));
        $items[] = [
            'image' => $file,
            'folder' => $relative_folder,
            'title' => $title ?: 'Galeri Omah Pertelon',
            'description' => 'Dokumentasi suasana ' . $label . ' Omah Pertelon.',
            'category_label' => $label
        ];
    }

    return $items;
};

$indoor_gallery = $collect_gallery_items('indoor', 'Indoor');
$outdoor_gallery = $collect_gallery_items('outdoor', 'Outdoor');

include 'includes/header.php';
?>

<section class="gallery-page py-24 px-6 bg-omah-cream min-h-screen">
    <div class="max-w-7xl mx-auto text-center">
        <h3 class="text-omah-green text-sm font-bold tracking-widest uppercase mb-2 italic">Melihat Lebih Dekat</h3>
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-serif font-bold italic mb-10 md:mb-16 text-omah-green leading-tight">Momen Berharga <br> @omah_pertelon</h2>

        <?php if (!empty($indoor_gallery)): ?>
        <div class="mb-14 text-left">
            <h3 class="text-xl sm:text-2xl font-serif font-bold text-omah-green italic mb-5">Indoor</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6 gallery-mobile-grid">
                <?php foreach($indoor_gallery as $img): ?>
                <div class="aspect-square bg-white rounded-3xl shadow-sm border border-omah-green/5 hover:shadow-xl transition-all duration-300 overflow-hidden relative group min-w-0">
                    <img src="<?php echo UPLOAD_URL . 'gallery/' . rawurlencode($img['folder']) . '/' . rawurlencode($img['image']); ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="<?php echo $img['title']; ?>">
                    <span class="absolute top-3 left-3 bg-omah-green/85 text-omah-cream text-xs font-semibold px-3 py-1 rounded-full backdrop-blur-sm">
                        <?php echo $img['category_label']; ?>
                    </span>
                    <div class="absolute inset-0 bg-omah-green/60 opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col items-center justify-center p-4 sm:p-6 text-center text-white scale-90 group-hover:scale-100">
                        <h3 class="text-lg sm:text-2xl font-serif font-bold mb-2 text-omah-gold"><?php echo $img['title']; ?></h3>
                        <p class="text-xs opacity-70 italic font-serif leading-relaxed"><?php echo $img['description']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($outdoor_gallery)): ?>
        <div class="text-left">
            <h3 class="text-xl sm:text-2xl font-serif font-bold text-omah-green italic mb-5">Outdoor</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6 gallery-mobile-grid">
                <?php foreach($outdoor_gallery as $img): ?>
                <div class="aspect-square bg-white rounded-3xl shadow-sm border border-omah-green/5 hover:shadow-xl transition-all duration-300 overflow-hidden relative group min-w-0">
                    <img src="<?php echo UPLOAD_URL . 'gallery/' . rawurlencode($img['folder']) . '/' . rawurlencode($img['image']); ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="<?php echo $img['title']; ?>">
                    <span class="absolute top-3 left-3 bg-omah-green/85 text-omah-cream text-xs font-semibold px-3 py-1 rounded-full backdrop-blur-sm">
                        <?php echo $img['category_label']; ?>
                    </span>
                    <div class="absolute inset-0 bg-omah-green/60 opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col items-center justify-center p-4 sm:p-6 text-center text-white scale-90 group-hover:scale-100">
                        <h3 class="text-lg sm:text-2xl font-serif font-bold mb-2 text-omah-gold"><?php echo $img['title']; ?></h3>
                        <p class="text-xs opacity-70 italic font-serif leading-relaxed"><?php echo $img['description']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (empty($indoor_gallery) && empty($outdoor_gallery)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="aspect-square bg-omah-green/10 rounded-3xl animate-pulse"></div>
            <div class="aspect-square bg-omah-green/10 rounded-3xl animate-pulse"></div>
            <div class="aspect-square bg-omah-green/10 rounded-3xl animate-pulse"></div>
            <div class="aspect-square bg-omah-green/10 rounded-3xl animate-pulse"></div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
