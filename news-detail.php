<?php
$currentPage = 'news';
$slug = $_GET['slug'] ?? '';
require_once 'config/database.php';

if (empty($slug)) {
    header('Location: /news');
    exit;
}

$stmt = db()->prepare("SELECT n.*, c.name as category_name, c.color as category_color, u.full_name as author_name FROM news n LEFT JOIN news_categories c ON n.category_id = c.id LEFT JOIN admin_users u ON n.author_id = u.id WHERE n.slug = ? AND n.status = 'published'");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    header('HTTP/1.0 404 Not Found');
    include '404.php';
    exit;
}

// Increment views
db()->prepare("UPDATE news SET views = views + 1 WHERE id = ?")->execute([$article['id']]);

// Related articles
$related = db()->prepare("SELECT * FROM news WHERE status = 'published' AND id != ? AND category_id = ? ORDER BY published_at DESC LIMIT 3");
$related->execute([$article['id'], $article['category_id']]);
$relatedArticles = $related->fetchAll();

include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="relative h-64 md:h-80 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <?php if ($article['featured_image']): ?>
        <img src="<?php echo $article['featured_image']; ?>" class="w-full h-full object-cover">
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-b from-[#1A1A2E]/80 to-[#7B1113]/70"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4">
        <?php if ($article['category_name']): ?>
        <span class="inline-block px-3 py-1 text-xs font-bold rounded-full mb-3" style="background:<?php echo $article['category_color']; ?>"><?php echo htmlspecialchars($article['category_name']); ?></span>
        <?php endif; ?>
        <h1 class="text-3xl md:text-4xl font-bold max-w-3xl mx-auto"><?php echo htmlspecialchars($article['title']); ?></h1>
    </div>
</section>

<!-- Article Content -->
<section class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Meta Info -->
        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-8 pb-6 border-b">
            <span><i class="fas fa-calendar-alt mr-1"></i> <?php echo date('F j, Y', strtotime($article['published_at'] ?? $article['created_at'])); ?></span>
            <?php if ($article['author_name']): ?>
            <span><i class="fas fa-user mr-1"></i> <?php echo htmlspecialchars($article['author_name']); ?></span>
            <?php endif; ?>
            <span><i class="fas fa-eye mr-1"></i> <?php echo number_format($article['views']); ?> views</span>
        </div>

        <?php if ($article['excerpt']): ?>
        <p class="text-lg text-gray-600 font-medium mb-8 leading-relaxed"><?php echo htmlspecialchars($article['excerpt']); ?></p>
        <?php endif; ?>

        <!-- Article Body -->
        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
            <?php echo $article['content']; ?>
        </div>

        <!-- Share -->
        <div class="mt-10 pt-6 border-t flex items-center gap-4">
            <span class="font-semibold text-gray-700">Share:</span>
            <a href="https://www.facebook.com/sharer.php?u=<?php echo urlencode(SITE_URL . '/news/' . $article['slug']); ?>" target="_blank" class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition"><i class="fab fa-facebook-f"></i></a>
            <a href="https://wa.me/?text=<?php echo urlencode($article['title'] . ' ' . SITE_URL . '/news/' . $article['slug']); ?>" target="_blank" class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition"><i class="fab fa-whatsapp"></i></a>
            <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($article['title']); ?>&url=<?php echo urlencode(SITE_URL . '/news/' . $article['slug']); ?>" target="_blank" class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center hover:bg-gray-800 transition"><i class="fab fa-x-twitter"></i></a>
        </div>
    </div>
</section>

<!-- Related Articles -->
<?php if (!empty($relatedArticles)): ?>
<section class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#1A1A2E] mb-8">Related Articles</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <?php foreach ($relatedArticles as $rel): ?>
            <a href="/news/<?php echo $rel['slug']; ?>" class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition group">
                <div class="h-48 bg-gray-100 overflow-hidden">
                    <?php if ($rel['featured_image']): ?>
                    <img src="<?php echo $rel['featured_image']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center"><i class="fas fa-newspaper text-3xl text-gray-300"></i></div>
                    <?php endif; ?>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-[#1A1A2E] group-hover:text-[#7B1113] transition"><?php echo htmlspecialchars($rel['title']); ?></h3>
                    <p class="text-sm text-gray-500 mt-2"><?php echo date('M d, Y', strtotime($rel['published_at'] ?? $rel['created_at'])); ?></p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
