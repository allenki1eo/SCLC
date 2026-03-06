<?php
$currentPage = 'news';
$pageTitle = 'News & Events';
$pageDescription = 'Stay updated with the latest news, events, and announcements from Shinyanga Confessional Lutheran College.';
require_once 'config/database.php';
include 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 9;
$offset = ($page - 1) * $perPage;

// Category filter
$categoryFilter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$whereClause = "WHERE n.status='published'";
if ($categoryFilter) {
    $whereClause .= " AND n.category_id=" . $categoryFilter;
}

// Fetch total count
$totalStmt = db()->query("SELECT COUNT(*) FROM news n $whereClause");
$total = $totalStmt->fetchColumn();
$totalPages = ceil($total / $perPage);

// Fetch news
$newsItems = db()->query("SELECT n.*, c.name as category_name FROM news n LEFT JOIN news_categories c ON n.category_id=c.id $whereClause ORDER BY n.is_pinned DESC, n.published_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();

// Fetch categories
$categories = db()->query("SELECT c.*, COUNT(n.id) as news_count FROM news_categories c LEFT JOIN news n ON c.id=n.category_id AND n.status='published' GROUP BY c.id HAVING news_count > 0 ORDER BY c.name")->fetchAll();
?>

    <!-- Page Banner -->
    <section class="page-banner py-20">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="text-center">
                <p class="text-accent font-semibold uppercase tracking-wider text-sm mb-4">Stay Updated</p>
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-white mb-4">News & <span class="text-accent">Events</span></h1>
                <div class="flex items-center justify-center gap-2 text-gray-300 text-sm">
                    <a href="/" class="hover:text-accent transition">Home</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <span class="text-accent">News</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Filter -->
    <?php if (!empty($categories)): ?>
    <section class="bg-white border-b py-4">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-sm font-semibold text-gray-500">Filter:</span>
                <a href="/news" class="px-4 py-1.5 rounded-full text-sm font-medium transition <?php echo !$categoryFilter ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'; ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                <a href="/news?category=<?php echo $cat['id']; ?>" class="px-4 py-1.5 rounded-full text-sm font-medium transition <?php echo $categoryFilter == $cat['id'] ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'; ?>"><?php echo htmlspecialchars($cat['name']); ?> (<?php echo $cat['news_count']; ?>)</a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- News Grid -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <?php if (!empty($newsItems)): ?>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($newsItems as $index => $news): ?>
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group" data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>">
                    <div class="relative overflow-hidden">
                        <img src="<?php echo $news['featured_image'] ? '/uploads/news/' . htmlspecialchars($news['featured_image']) : '/assets/images/news-1.jpg'; ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute top-4 left-4 bg-primary text-white px-3 py-1 rounded-full text-xs font-bold">
                            <?php echo htmlspecialchars($news['category_name'] ?? 'News'); ?>
                        </div>
                        <?php if ($news['is_pinned']): ?>
                        <div class="absolute top-4 left-auto right-16 bg-accent text-secondary px-2 py-1 rounded-full text-xs font-bold"><i class="fas fa-thumbtack mr-1"></i>Pinned</div>
                        <?php endif; ?>
                        <div class="absolute top-4 right-4 bg-white/90 text-primary px-3 py-1 rounded-lg text-center">
                            <span class="block text-lg font-bold leading-none"><?php echo date('d', strtotime($news['published_at'])); ?></span>
                            <span class="text-xs"><?php echo date('M', strtotime($news['published_at'])); ?></span>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-gray-400 mb-2"><?php echo formatDate($news['published_at']); ?></p>
                        <h3 class="font-heading font-bold text-secondary text-lg mb-2 group-hover:text-primary transition">
                            <a href="/news/<?php echo htmlspecialchars($news['slug']); ?>"><?php echo htmlspecialchars($news['title']); ?></a>
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            <?php echo htmlspecialchars(truncateText($news['excerpt'] ?? strip_tags($news['content']), 120)); ?>
                        </p>
                        <a href="/news/<?php echo htmlspecialchars($news['slug']); ?>" class="text-primary font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all mt-4">
                            Read More <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="flex justify-center items-center gap-2 mt-12">
                <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?><?php echo $categoryFilter ? '&category=' . $categoryFilter : ''; ?>" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-600 hover:bg-primary hover:text-white transition"><i class="fas fa-chevron-left"></i></a>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a href="?page=<?php echo $p; ?><?php echo $categoryFilter ? '&category=' . $categoryFilter : ''; ?>" class="px-4 py-2 rounded-lg transition <?php echo $p === $page ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-primary hover:text-white'; ?>"><?php echo $p; ?></a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?><?php echo $categoryFilter ? '&category=' . $categoryFilter : ''; ?>" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-600 hover:bg-primary hover:text-white transition"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php else: ?>
            <div class="text-center py-16">
                <i class="fas fa-newspaper text-5xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-secondary mb-2">No News Articles Yet</h3>
                <p class="text-gray-500">Check back soon for the latest updates from SCLC.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
