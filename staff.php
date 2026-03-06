<?php
$currentPage = 'about';
require_once 'config/database.php';
include 'includes/header.php';

$leadership = db()->query("SELECT s.*, d.name as dept_name FROM staff s LEFT JOIN departments d ON s.department_id = d.id WHERE s.is_active = 1 AND s.is_leadership = 1 ORDER BY s.sort_order")->fetchAll();
$academic = db()->query("SELECT s.*, d.name as dept_name FROM staff s LEFT JOIN departments d ON s.department_id = d.id WHERE s.is_active = 1 AND s.staff_type = 'academic' AND s.is_leadership = 0 ORDER BY s.sort_order")->fetchAll();
$admin_staff = db()->query("SELECT s.*, d.name as dept_name FROM staff s LEFT JOIN departments d ON s.department_id = d.id WHERE s.is_active = 1 AND s.staff_type IN ('administrative','support','pastoral') AND s.is_leadership = 0 ORDER BY s.sort_order")->fetchAll();
?>

<!-- Banner -->
<section class="page-banner relative py-20 flex items-center">
    <div class="absolute inset-0 bg-gradient-to-r from-[#1A1A2E] to-[#7B1113]"></div>
    <div class="relative z-10 max-w-6xl mx-auto px-4 text-white">
        <nav class="text-sm mb-4 opacity-80"><a href="/" class="hover:underline">Home</a> / Staff & Faculty</nav>
        <h1 class="text-4xl font-bold">Our Team</h1>
        <p class="mt-2 opacity-80">Dedicated leaders and educators committed to excellence</p>
    </div>
</section>

<!-- Leadership -->
<?php if (!empty($leadership)): ?>
<section class="py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#1A1A2E] text-center mb-2">College Leadership</h2>
        <div class="w-20 h-1 bg-[#D4A843] mx-auto mb-10"></div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($leadership as $member): ?>
            <div class="text-center group" data-aos="fade-up">
                <div class="w-40 h-40 mx-auto rounded-full overflow-hidden mb-4 ring-4 ring-[#D4A843]/30">
                    <?php if ($member['photo']): ?>
                    <img src="<?php echo $member['photo']; ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                    <div class="w-full h-full bg-gray-200 flex items-center justify-center"><i class="fas fa-user text-4xl text-gray-400"></i></div>
                    <?php endif; ?>
                </div>
                <h3 class="font-bold text-[#1A1A2E] text-lg"><?php echo htmlspecialchars(($member['title'] ? $member['title'] . ' ' : '') . $member['first_name'] . ' ' . $member['last_name']); ?></h3>
                <p class="text-[#7B1113] font-medium text-sm"><?php echo htmlspecialchars($member['position']); ?></p>
                <?php if ($member['qualification']): ?>
                <p class="text-gray-400 text-xs mt-1"><?php echo htmlspecialchars($member['qualification']); ?></p>
                <?php endif; ?>
                <?php if ($member['email']): ?>
                <a href="mailto:<?php echo $member['email']; ?>" class="text-xs text-gray-500 hover:text-[#7B1113] mt-2 inline-block"><i class="fas fa-envelope mr-1"></i><?php echo htmlspecialchars($member['email']); ?></a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Academic Faculty -->
<?php if (!empty($academic)): ?>
<section class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#1A1A2E] text-center mb-2">Academic Faculty</h2>
        <div class="w-20 h-1 bg-[#7B1113] mx-auto mb-10"></div>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($academic as $member): ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition" data-aos="fade-up">
                <div class="h-48 bg-gray-100">
                    <?php if ($member['photo']): ?>
                    <img src="<?php echo $member['photo']; ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center"><i class="fas fa-user text-3xl text-gray-300"></i></div>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-[#1A1A2E] text-sm"><?php echo htmlspecialchars(($member['title'] ? $member['title'] . ' ' : '') . $member['first_name'] . ' ' . $member['last_name']); ?></h3>
                    <p class="text-[#7B1113] text-xs font-medium"><?php echo htmlspecialchars($member['position']); ?></p>
                    <p class="text-gray-400 text-xs mt-1"><?php echo htmlspecialchars($member['dept_name'] ?? ''); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Administrative Staff -->
<?php if (!empty($admin_staff)): ?>
<section class="py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#1A1A2E] text-center mb-2">Administrative Staff</h2>
        <div class="w-20 h-1 bg-[#D4A843] mx-auto mb-10"></div>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($admin_staff as $member): ?>
            <div class="bg-white rounded-xl shadow-sm p-5 text-center hover:shadow-md transition" data-aos="fade-up">
                <div class="w-20 h-20 mx-auto rounded-full overflow-hidden mb-3">
                    <?php if ($member['photo']): ?>
                    <img src="<?php echo $member['photo']; ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                    <div class="w-full h-full bg-gray-200 flex items-center justify-center"><i class="fas fa-user text-xl text-gray-400"></i></div>
                    <?php endif; ?>
                </div>
                <h3 class="font-bold text-[#1A1A2E] text-sm"><?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?></h3>
                <p class="text-gray-500 text-xs"><?php echo htmlspecialchars($member['position']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (empty($leadership) && empty($academic) && empty($admin_staff)): ?>
<section class="py-16 text-center"><p class="text-gray-400 text-lg">Staff information coming soon.</p></section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
