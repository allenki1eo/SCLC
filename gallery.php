<?php
$currentPage = 'campus';
require_once 'config/database.php';
include 'includes/header.php';

$albumSlug = $_GET['album'] ?? '';

if ($albumSlug) {
    // Single album view
    $stmt = db()->prepare("SELECT * FROM gallery_albums WHERE slug = ? AND is_active = 1");
    $stmt->execute([$albumSlug]);
    $album = $stmt->fetch();
    if (!$album) { header('Location: /gallery'); exit; }

    $images = db()->prepare("SELECT * FROM gallery_images WHERE album_id = ? AND is_active = 1 ORDER BY sort_order");
    $images->execute([$album['id']]);
    $imagesList = $images->fetchAll();
}

$albums = db()->query("SELECT a.*, (SELECT COUNT(*) FROM gallery_images WHERE album_id = a.id AND is_active = 1) as photo_count FROM gallery_albums a WHERE a.is_active = 1 ORDER BY a.sort_order")->fetchAll();
?>

<!-- Banner -->
<section class="page-banner relative py-20 flex items-center">
    <div class="absolute inset-0 bg-gradient-to-r from-[#1A1A2E] to-[#7B1113]"></div>
    <div class="relative z-10 max-w-6xl mx-auto px-4 text-white">
        <nav class="text-sm mb-4 opacity-80"><a href="/" class="hover:underline">Home</a> / <?php echo $albumSlug ? '<a href="/gallery" class="hover:underline">Gallery</a> / ' . htmlspecialchars($album['title'] ?? '') : 'Gallery'; ?></nav>
        <h1 class="text-4xl font-bold"><?php echo $albumSlug ? htmlspecialchars($album['title']) : 'Photo Gallery'; ?></h1>
    </div>
</section>

<?php if ($albumSlug && isset($album)): ?>
<!-- Single Album Images -->
<section class="py-12">
    <div class="max-w-6xl mx-auto px-4">
        <?php if ($album['description']): ?>
        <p class="text-gray-600 mb-8 text-center max-w-2xl mx-auto"><?php echo htmlspecialchars($album['description']); ?></p>
        <?php endif; ?>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach ($imagesList as $i => $img): ?>
            <a href="<?php echo $img['file_path']; ?>" class="group block rounded-xl overflow-hidden aspect-square" data-lightbox="gallery" data-title="<?php echo htmlspecialchars($img['caption'] ?? ''); ?>">
                <img src="<?php echo $img['file_path']; ?>" alt="<?php echo htmlspecialchars($img['alt_text'] ?? $img['title'] ?? ''); ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($imagesList)): ?>
        <p class="text-center text-gray-400 py-12">No photos in this album yet.</p>
        <?php endif; ?>

        <div class="text-center mt-8">
            <a href="/gallery" class="text-[#7B1113] hover:underline font-medium"><i class="fas fa-arrow-left mr-2"></i>Back to All Albums</a>
        </div>
    </div>
</section>

<?php else: ?>
<!-- Albums Grid -->
<section class="py-12">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($albums as $album): ?>
            <a href="/gallery?album=<?php echo $album['slug']; ?>" class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition" data-aos="fade-up">
                <div class="h-56 bg-gray-100 overflow-hidden">
                    <?php if ($album['cover_image']): ?>
                    <img src="<?php echo $album['cover_image']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center"><i class="fas fa-images text-4xl text-gray-300"></i></div>
                    <?php endif; ?>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-[#1A1A2E] group-hover:text-[#7B1113] transition"><?php echo htmlspecialchars($album['title']); ?></h3>
                    <p class="text-sm text-gray-500 mt-1"><i class="fas fa-camera mr-1"></i> <?php echo $album['photo_count']; ?> Photos</p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($albums)): ?>
        <p class="text-center text-gray-400 py-12">No albums available yet. Check back soon!</p>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- Lightbox Script -->
<style>
.lightbox-overlay{position:fixed;inset:0;background:rgba(0,0,0,.9);z-index:9999;display:none;align-items:center;justify-content:center}
.lightbox-overlay.active{display:flex}
.lightbox-overlay img{max-width:90vw;max-height:85vh;border-radius:8px}
.lightbox-close{position:absolute;top:20px;right:20px;color:#fff;font-size:2rem;cursor:pointer}
.lightbox-nav{position:absolute;top:50%;transform:translateY(-50%);color:#fff;font-size:2rem;cursor:pointer;padding:10px}
.lightbox-prev{left:20px}
.lightbox-next{right:20px}
</style>
<div class="lightbox-overlay" id="lightbox">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <span class="lightbox-nav lightbox-prev" onclick="navLightbox(-1)"><i class="fas fa-chevron-left"></i></span>
    <img src="" id="lightboxImg">
    <span class="lightbox-nav lightbox-next" onclick="navLightbox(1)"><i class="fas fa-chevron-right"></i></span>
</div>
<script>
const lbLinks = document.querySelectorAll('[data-lightbox]');
let lbIndex = 0;
lbLinks.forEach((link, i) => {
    link.addEventListener('click', e => { e.preventDefault(); lbIndex = i; openLightbox(link.href); });
});
function openLightbox(src) { document.getElementById('lightboxImg').src = src; document.getElementById('lightbox').classList.add('active'); document.body.style.overflow='hidden'; }
function closeLightbox() { document.getElementById('lightbox').classList.remove('active'); document.body.style.overflow=''; }
function navLightbox(dir) { lbIndex = (lbIndex + dir + lbLinks.length) % lbLinks.length; openLightbox(lbLinks[lbIndex].href); }
document.getElementById('lightbox').addEventListener('click', e => { if(e.target === e.currentTarget) closeLightbox(); });
document.addEventListener('keydown', e => { if(e.key==='Escape')closeLightbox(); if(e.key==='ArrowLeft')navLightbox(-1); if(e.key==='ArrowRight')navLightbox(1); });
</script>

<?php include 'includes/footer.php'; ?>
