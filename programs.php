<?php
$currentPage = 'programs';
$pageTitle = 'Academic Programs';
$pageDescription = 'Explore our diverse academic programs in Theology, Education, Business, Technology, and Community Development at SCLC.';
require_once 'config/database.php';
include 'includes/header.php';

// Fetch departments with their programs
$departments = db()->query("SELECT * FROM departments WHERE is_active=1 ORDER BY sort_order ASC, name ASC")->fetchAll();
$programs = db()->query("SELECT p.*, d.name as department_name FROM programs p LEFT JOIN departments d ON p.department_id=d.id WHERE p.is_active=1 ORDER BY d.sort_order ASC, p.name ASC")->fetchAll();

// Group programs by department
$programsByDept = [];
foreach ($programs as $p) {
    $programsByDept[$p['department_id']][] = $p;
}

$deptColors = ['bg-primary/10 text-primary', 'bg-accent/10 text-accent', 'bg-green-50 text-green-600', 'bg-blue-50 text-blue-600', 'bg-purple-50 text-purple-600', 'bg-red-50 text-red-600'];
$iconColors = ['text-primary/30 group-hover:text-primary/50', 'text-accent/30 group-hover:text-accent/50', 'text-green-300 group-hover:text-green-400', 'text-blue-300 group-hover:text-blue-400', 'text-purple-300 group-hover:text-purple-400', 'text-red-300 group-hover:text-red-400'];
$bgColors = ['bg-primary/10', 'bg-accent/10', 'bg-green-50', 'bg-blue-50', 'bg-purple-50', 'bg-red-50'];
?>

    <!-- Page Banner -->
    <section class="page-banner py-20">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="text-center">
                <p class="text-accent font-semibold uppercase tracking-wider text-sm mb-4">What We Offer</p>
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-white mb-4">Academic <span class="text-accent">Programs</span></h1>
                <div class="flex items-center justify-center gap-2 text-gray-300 text-sm">
                    <a href="/" class="hover:text-accent transition">Home</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <span class="text-accent">Programs</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Grid -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary mb-4">
                    Explore Our <span class="text-primary">Departments</span>
                </h2>
                <p class="text-gray-600">Each program is designed to integrate academic rigor with the Lutheran confessional tradition.</p>
            </div>

            <?php if (!empty($departments)): ?>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($departments as $i => $dept): ?>
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group" data-aos="fade-up" data-aos-delay="<?php echo ($i % 3) * 100; ?>">
                    <div class="h-48 <?php echo $bgColors[$i % count($bgColors)]; ?> flex items-center justify-center">
                        <i class="<?php echo htmlspecialchars($dept['icon'] ?? 'fas fa-book'); ?> text-6xl <?php echo $iconColors[$i % count($iconColors)]; ?> transition"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-heading font-bold text-secondary mb-2"><?php echo htmlspecialchars($dept['name']); ?></h3>
                        <p class="text-gray-600 text-sm mb-4"><?php echo htmlspecialchars(truncateText($dept['description'] ?? '', 100)); ?></p>
                        <?php if (isset($programsByDept[$dept['id']])): ?>
                        <ul class="space-y-2 text-sm text-gray-600 mb-4">
                            <?php foreach (array_slice($programsByDept[$dept['id']], 0, 3) as $prog): ?>
                            <li class="flex items-center gap-2">
                                <i class="fas fa-check text-green-500 text-xs"></i>
                                <a href="/program/<?php echo htmlspecialchars($prog['slug']); ?>" class="hover:text-primary transition"><?php echo htmlspecialchars($prog['name']); ?></a>
                            </li>
                            <?php endforeach; ?>
                            <?php if (count($programsByDept[$dept['id']]) > 3): ?>
                            <li class="text-primary text-xs font-semibold">+ <?php echo count($programsByDept[$dept['id']]) - 3; ?> more programs</li>
                            <?php endif; ?>
                        </ul>
                        <?php endif; ?>
                        <span class="text-primary font-semibold text-sm">Duration: <?php echo htmlspecialchars($programsByDept[$dept['id']][0]['duration'] ?? '2-3 Years'); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Short Courses Card -->
                <div class="bg-primary rounded-2xl overflow-hidden shadow-lg group flex flex-col justify-center p-8" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-accent rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-certificate text-2xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-white mb-2">Short Courses & Certificates</h3>
                    <p class="text-gray-200 text-sm mb-6">We also offer professional development short courses and certificate programs for working professionals.</p>
                    <a href="/contact" class="text-accent font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">
                        Inquire Now <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php else: ?>
            <div class="text-center py-12 text-gray-400">
                <i class="fas fa-graduation-cap text-4xl mb-4"></i>
                <p>Programs will be listed soon. Stay tuned!</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- All Programs Table -->
    <?php if (!empty($programs)): ?>
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-heading font-bold text-secondary mb-4">All Programs at a Glance</h2>
            </div>
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden" data-aos="fade-up">
                <table class="w-full text-sm">
                    <thead class="bg-primary text-white"><tr>
                        <th class="text-left px-6 py-4 font-semibold">Program</th>
                        <th class="text-left px-6 py-4 font-semibold hidden md:table-cell">Department</th>
                        <th class="text-left px-6 py-4 font-semibold hidden md:table-cell">Level</th>
                        <th class="text-left px-6 py-4 font-semibold hidden sm:table-cell">Duration</th>
                        <th class="text-right px-6 py-4 font-semibold"></th>
                    </tr></thead>
                    <tbody class="divide-y">
                    <?php foreach ($programs as $prog): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4"><p class="font-medium text-secondary"><?php echo htmlspecialchars($prog['name']); ?></p></td>
                        <td class="px-6 py-4 text-gray-600 hidden md:table-cell"><?php echo htmlspecialchars($prog['department_name']); ?></td>
                        <td class="px-6 py-4 hidden md:table-cell"><span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full"><?php echo htmlspecialchars(ucfirst($prog['level'] ?? '')); ?></span></td>
                        <td class="px-6 py-4 text-gray-600 hidden sm:table-cell"><?php echo htmlspecialchars($prog['duration'] ?? ''); ?></td>
                        <td class="px-6 py-4 text-right"><a href="/program/<?php echo htmlspecialchars($prog['slug']); ?>" class="text-primary font-semibold text-sm hover:underline">Details <i class="fas fa-arrow-right ml-1"></i></a></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- CTA -->
    <section class="py-16 bg-primary">
        <div class="max-w-4xl mx-auto px-4 text-center" data-aos="fade-up">
            <h2 class="text-3xl font-heading font-bold text-white mb-4">Find Your Program</h2>
            <p class="text-gray-200 mb-8">Not sure which program is right for you? Contact our admissions office for guidance.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/admission" class="bg-accent hover:bg-accent-light text-secondary px-8 py-3.5 rounded-full font-bold transition">Apply Now</a>
                <a href="/contact" class="border-2 border-white text-white px-8 py-3.5 rounded-full font-bold hover:bg-white hover:text-primary transition">Talk to Admissions</a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
