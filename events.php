<?php
$currentPage = 'news';
require_once 'config/database.php';
include 'includes/header.php';

$slug = $_GET['slug'] ?? '';

if ($slug) {
    $stmt = db()->prepare("SELECT * FROM events WHERE slug = ?");
    $stmt->execute([$slug]);
    $event = $stmt->fetch();
    if (!$event) { header('Location: /events'); exit; }
}

$upcoming = db()->query("SELECT * FROM events WHERE status IN ('upcoming','ongoing') AND start_date >= CURDATE() ORDER BY start_date ASC")->fetchAll();
$past = db()->query("SELECT * FROM events WHERE status = 'completed' OR start_date < CURDATE() ORDER BY start_date DESC LIMIT 6")->fetchAll();
?>

<!-- Banner -->
<section class="page-banner relative py-20 flex items-center">
    <div class="absolute inset-0 bg-gradient-to-r from-[#1A1A2E] to-[#7B1113]"></div>
    <div class="relative z-10 max-w-6xl mx-auto px-4 text-white">
        <nav class="text-sm mb-4 opacity-80"><a href="/" class="hover:underline">Home</a> / Events</nav>
        <h1 class="text-4xl font-bold"><?php echo isset($event) ? htmlspecialchars($event['title']) : 'Events & Activities'; ?></h1>
    </div>
</section>

<?php if (isset($event)): ?>
<!-- Single Event -->
<section class="py-12">
    <div class="max-w-4xl mx-auto px-4">
        <?php if ($event['featured_image']): ?>
        <img src="<?php echo $event['featured_image']; ?>" class="w-full h-72 object-cover rounded-xl mb-8">
        <?php endif; ?>

        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <div class="bg-[#7B1113]/5 rounded-lg p-4 text-center">
                <i class="fas fa-calendar-alt text-[#7B1113] text-xl mb-2"></i>
                <p class="font-bold text-[#1A1A2E]"><?php echo date('M d, Y', strtotime($event['start_date'])); ?></p>
                <p class="text-xs text-gray-500"><?php echo date('g:i A', strtotime($event['start_date'])); ?></p>
            </div>
            <?php if ($event['location']): ?>
            <div class="bg-[#7B1113]/5 rounded-lg p-4 text-center">
                <i class="fas fa-map-marker-alt text-[#7B1113] text-xl mb-2"></i>
                <p class="font-bold text-[#1A1A2E]"><?php echo htmlspecialchars($event['location']); ?></p>
            </div>
            <?php endif; ?>
            <div class="bg-[#7B1113]/5 rounded-lg p-4 text-center">
                <i class="fas fa-tag text-[#7B1113] text-xl mb-2"></i>
                <p class="font-bold text-[#1A1A2E] capitalize"><?php echo $event['event_type']; ?></p>
                <p class="text-xs text-gray-500 capitalize"><?php echo $event['status']; ?></p>
            </div>
        </div>

        <div class="prose max-w-none text-gray-600 leading-relaxed">
            <?php echo $event['content'] ?: nl2br(htmlspecialchars($event['description'])); ?>
        </div>

        <div class="mt-8">
            <a href="/events" class="text-[#7B1113] hover:underline font-medium"><i class="fas fa-arrow-left mr-2"></i>Back to Events</a>
        </div>
    </div>
</section>

<?php else: ?>
<!-- Events List -->
<?php if (!empty($upcoming)): ?>
<section class="py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#1A1A2E] mb-8"><i class="fas fa-calendar-check text-[#7B1113] mr-2"></i>Upcoming Events</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($upcoming as $ev): ?>
            <a href="/events?slug=<?php echo $ev['slug']; ?>" class="bg-white rounded-xl shadow-sm hover:shadow-lg transition group overflow-hidden" data-aos="fade-up">
                <div class="h-48 bg-gray-100 overflow-hidden relative">
                    <?php if ($ev['featured_image']): ?>
                    <img src="<?php echo $ev['featured_image']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#1A1A2E] to-[#7B1113]"><i class="fas fa-calendar-alt text-4xl text-white/30"></i></div>
                    <?php endif; ?>
                    <span class="absolute top-3 left-3 bg-[#7B1113] text-white text-xs font-bold px-3 py-1 rounded-full capitalize"><?php echo $ev['event_type']; ?></span>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-2 text-sm text-[#7B1113] font-medium mb-2">
                        <i class="fas fa-calendar-alt"></i>
                        <span><?php echo date('M d, Y', strtotime($ev['start_date'])); ?> at <?php echo date('g:i A', strtotime($ev['start_date'])); ?></span>
                    </div>
                    <h3 class="font-bold text-[#1A1A2E] group-hover:text-[#7B1113] transition"><?php echo htmlspecialchars($ev['title']); ?></h3>
                    <?php if ($ev['location']): ?>
                    <p class="text-sm text-gray-500 mt-2"><i class="fas fa-map-marker-alt mr-1"></i> <?php echo htmlspecialchars($ev['location']); ?></p>
                    <?php endif; ?>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($past)): ?>
<section class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#1A1A2E] mb-8"><i class="fas fa-history text-gray-400 mr-2"></i>Past Events</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($past as $ev): ?>
            <a href="/events?slug=<?php echo $ev['slug']; ?>" class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition opacity-80 hover:opacity-100">
                <p class="text-sm text-gray-400 mb-2"><?php echo date('M d, Y', strtotime($ev['start_date'])); ?></p>
                <h3 class="font-bold text-[#1A1A2E]"><?php echo htmlspecialchars($ev['title']); ?></h3>
                <span class="inline-block mt-2 text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-full capitalize"><?php echo $ev['event_type']; ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (empty($upcoming) && empty($past)): ?>
<section class="py-16 text-center"><p class="text-gray-400 text-lg">No events scheduled yet. Check back soon!</p></section>
<?php endif; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
