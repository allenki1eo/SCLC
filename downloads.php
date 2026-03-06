<?php
$currentPage = 'about';
require_once 'config/database.php';
include 'includes/header.php';

// Track download
if (isset($_GET['download'])) {
    $did = (int)$_GET['download'];
    $stmt = db()->prepare("SELECT * FROM downloads WHERE id = ? AND is_active = 1 AND is_public = 1");
    $stmt->execute([$did]);
    $file = $stmt->fetch();
    if ($file && file_exists(__DIR__ . $file['file_path'])) {
        db()->prepare("UPDATE downloads SET download_count = download_count + 1 WHERE id = ?")->execute([$did]);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file['file_path']) . '"');
        readfile(__DIR__ . $file['file_path']);
        exit;
    }
}

$category = $_GET['category'] ?? '';
$sql = "SELECT * FROM downloads WHERE is_active = 1 AND is_public = 1";
if ($category) $sql .= " AND category = " . db()->quote($category);
$sql .= " ORDER BY category, title";
$files = db()->query($sql)->fetchAll();

$catLabels = ['forms'=>'Forms','prospectus'=>'Prospectus','timetable'=>'Timetables','syllabus'=>'Syllabi','policy'=>'Policies','report'=>'Reports','other'=>'Other'];
$catIcons = ['forms'=>'fa-file-alt','prospectus'=>'fa-book-open','timetable'=>'fa-clock','syllabus'=>'fa-list-alt','policy'=>'fa-shield-alt','report'=>'fa-chart-bar','other'=>'fa-file'];
?>

<!-- Banner -->
<section class="page-banner relative py-20 flex items-center">
    <div class="absolute inset-0 bg-gradient-to-r from-[#1A1A2E] to-[#7B1113]"></div>
    <div class="relative z-10 max-w-6xl mx-auto px-4 text-white">
        <nav class="text-sm mb-4 opacity-80"><a href="/" class="hover:underline">Home</a> / Downloads</nav>
        <h1 class="text-4xl font-bold">Downloads & Resources</h1>
        <p class="mt-2 opacity-80">Access forms, prospectus, timetables, and more</p>
    </div>
</section>

<section class="py-12">
    <div class="max-w-6xl mx-auto px-4">
        <!-- Filters -->
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="/downloads" class="px-4 py-2 rounded-lg text-sm font-medium <?php echo !$category ? 'bg-[#7B1113] text-white' : 'bg-white text-gray-600 hover:bg-gray-50'; ?>">All</a>
            <?php foreach ($catLabels as $key => $label): ?>
            <a href="/downloads?category=<?php echo $key; ?>" class="px-4 py-2 rounded-lg text-sm font-medium <?php echo $category === $key ? 'bg-[#7B1113] text-white' : 'bg-white text-gray-600 hover:bg-gray-50'; ?>"><?php echo $label; ?></a>
            <?php endforeach; ?>
        </div>

        <!-- Files Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($files as $file): ?>
            <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition flex items-start gap-4">
                <div class="w-12 h-12 bg-[#7B1113]/10 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas <?php echo $catIcons[$file['category']] ?? 'fa-file'; ?> text-[#7B1113]"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-[#1A1A2E] text-sm"><?php echo htmlspecialchars($file['title']); ?></h3>
                    <?php if ($file['description']): ?>
                    <p class="text-xs text-gray-400 mt-1"><?php echo htmlspecialchars($file['description']); ?></p>
                    <?php endif; ?>
                    <div class="flex items-center gap-3 mt-2">
                        <span class="text-xs text-gray-400"><?php echo strtoupper($file['file_type'] ?? 'PDF'); ?></span>
                        <?php if ($file['file_size']): ?>
                        <span class="text-xs text-gray-400"><?php echo round($file['file_size']/1024); ?> KB</span>
                        <?php endif; ?>
                        <span class="text-xs text-gray-400"><i class="fas fa-download mr-1"></i><?php echo $file['download_count']; ?></span>
                    </div>
                    <a href="/downloads?download=<?php echo $file['id']; ?>" class="inline-flex items-center gap-1 text-[#7B1113] text-sm font-medium mt-2 hover:underline">
                        <i class="fas fa-download"></i> Download
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($files)): ?>
        <p class="text-center text-gray-400 py-12">No downloads available yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
