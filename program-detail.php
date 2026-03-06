<?php
$currentPage = 'programs';
$slug = $_GET['slug'] ?? '';
require_once 'config/database.php';

if (empty($slug)) { header('Location: /programs'); exit; }

$stmt = db()->prepare("SELECT p.*, d.name as dept_name FROM programs p LEFT JOIN departments d ON p.department_id = d.id WHERE p.slug = ? AND p.is_active = 1");
$stmt->execute([$slug]);
$program = $stmt->fetch();

if (!$program) { header('HTTP/1.0 404 Not Found'); include '404.php'; exit; }

// Modules
$modules = db()->prepare("SELECT * FROM program_modules WHERE program_id = ? ORDER BY year, semester, sort_order");
$modules->execute([$program['id']]);
$modulesList = $modules->fetchAll();

// Fees
$fees = db()->prepare("SELECT * FROM fee_structures WHERE program_id = ? AND is_active = 1 ORDER BY fee_type");
$fees->execute([$program['id']]);
$feesList = $fees->fetchAll();

// Related programs
$related = db()->prepare("SELECT * FROM programs WHERE is_active = 1 AND id != ? AND department_id = ? LIMIT 3");
$related->execute([$program['id'], $program['department_id']]);
$relatedPrograms = $related->fetchAll();

include 'includes/header.php';
?>

<!-- Banner -->
<section class="page-banner relative py-20 flex items-center">
    <div class="absolute inset-0">
        <?php if ($program['image']): ?>
        <img src="<?php echo $program['image']; ?>" class="w-full h-full object-cover">
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-r from-[#1A1A2E]/90 to-[#7B1113]/80"></div>
    </div>
    <div class="relative z-10 max-w-6xl mx-auto px-4 text-white">
        <nav class="text-sm mb-4 opacity-80">
            <a href="/" class="hover:underline">Home</a> / <a href="/programs" class="hover:underline">Programs</a> / <span><?php echo htmlspecialchars($program['name']); ?></span>
        </nav>
        <span class="inline-block bg-[#D4A843] text-white text-xs font-bold px-3 py-1 rounded-full mb-3 uppercase"><?php echo str_replace('_', ' ', $program['level']); ?></span>
        <h1 class="text-3xl md:text-4xl font-bold"><?php echo htmlspecialchars($program['name']); ?></h1>
        <?php if ($program['code']): ?>
        <p class="mt-2 opacity-80">Code: <?php echo htmlspecialchars($program['code']); ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- Program Details -->
<section class="py-12">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Overview -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-[#1A1A2E] mb-4"><i class="fas fa-info-circle text-[#7B1113] mr-2"></i>Program Overview</h2>
                    <div class="text-gray-600 leading-relaxed"><?php echo nl2br(htmlspecialchars($program['description'])); ?></div>
                </div>

                <!-- Requirements -->
                <?php if ($program['requirements']): ?>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-[#1A1A2E] mb-4"><i class="fas fa-clipboard-check text-[#7B1113] mr-2"></i>Admission Requirements</h2>
                    <div class="text-gray-600 leading-relaxed"><?php echo nl2br(htmlspecialchars($program['requirements'])); ?></div>
                </div>
                <?php endif; ?>

                <!-- Modules -->
                <?php if (!empty($modulesList)): ?>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-[#1A1A2E] mb-4"><i class="fas fa-book text-[#7B1113] mr-2"></i>Course Modules</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50"><tr>
                                <th class="text-left px-4 py-3 font-semibold">Module</th>
                                <th class="text-left px-4 py-3 font-semibold">Code</th>
                                <th class="text-center px-4 py-3 font-semibold">Year</th>
                                <th class="text-center px-4 py-3 font-semibold">Semester</th>
                                <th class="text-center px-4 py-3 font-semibold">Credits</th>
                            </tr></thead>
                            <tbody class="divide-y">
                            <?php foreach ($modulesList as $mod): ?>
                            <tr>
                                <td class="px-4 py-3"><?php echo htmlspecialchars($mod['module_name']); ?> <?php echo $mod['is_elective'] ? '<span class="text-xs text-[#D4A843]">(Elective)</span>' : ''; ?></td>
                                <td class="px-4 py-3 text-gray-500"><?php echo htmlspecialchars($mod['module_code'] ?? '—'); ?></td>
                                <td class="px-4 py-3 text-center"><?php echo $mod['year'] ?? '—'; ?></td>
                                <td class="px-4 py-3 text-center"><?php echo $mod['semester'] ?? '—'; ?></td>
                                <td class="px-4 py-3 text-center"><?php echo $mod['credit_hours'] ?? '—'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Career Prospects -->
                <?php if ($program['career_prospects']): ?>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-[#1A1A2E] mb-4"><i class="fas fa-briefcase text-[#7B1113] mr-2"></i>Career Prospects</h2>
                    <div class="text-gray-600 leading-relaxed"><?php echo nl2br(htmlspecialchars($program['career_prospects'])); ?></div>
                </div>
                <?php endif; ?>

                <!-- Fee Structure -->
                <?php if (!empty($feesList)): ?>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-[#1A1A2E] mb-4"><i class="fas fa-money-bill-wave text-[#7B1113] mr-2"></i>Fee Structure</h2>
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Fee Item</th><th class="text-right px-4 py-3">Amount (<?php echo $program['fee_currency'] ?? 'TZS'; ?>)</th></tr></thead>
                        <tbody class="divide-y">
                        <?php $total = 0; foreach ($feesList as $fee): $total += $fee['amount']; ?>
                        <tr><td class="px-4 py-3"><?php echo htmlspecialchars($fee['fee_name']); ?></td><td class="px-4 py-3 text-right font-medium"><?php echo number_format($fee['amount']); ?></td></tr>
                        <?php endforeach; ?>
                        <tr class="bg-[#7B1113]/5 font-bold"><td class="px-4 py-3">Total</td><td class="px-4 py-3 text-right text-[#7B1113]"><?php echo number_format($total); ?></td></tr>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Facts -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-bold text-[#1A1A2E] mb-4">Quick Facts</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Department</span><span class="font-medium"><?php echo htmlspecialchars($program['dept_name']); ?></span></div>
                        <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Level</span><span class="font-medium capitalize"><?php echo str_replace('_', ' ', $program['level']); ?></span></div>
                        <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Duration</span><span class="font-medium"><?php echo htmlspecialchars($program['duration'] ?? 'N/A'); ?></span></div>
                        <?php if ($program['intake_start']): ?>
                        <div class="flex justify-between py-2 border-b border-gray-100"><span class="text-gray-500">Intake</span><span class="font-medium"><?php echo htmlspecialchars($program['intake_start']); ?></span></div>
                        <?php endif; ?>
                        <?php if ($program['tuition_fee']): ?>
                        <div class="flex justify-between py-2"><span class="text-gray-500">Tuition</span><span class="font-bold text-[#7B1113]"><?php echo $program['fee_currency'] ?? 'TZS'; ?> <?php echo number_format($program['tuition_fee']); ?></span></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Apply CTA -->
                <div class="bg-gradient-to-br from-[#7B1113] to-[#5A0C0E] rounded-xl p-6 text-white text-center">
                    <i class="fas fa-graduation-cap text-3xl mb-3 text-[#D4A843]"></i>
                    <h3 class="font-bold text-lg mb-2">Ready to Apply?</h3>
                    <p class="text-sm opacity-80 mb-4">Start your journey at SCLC today</p>
                    <a href="/admission" class="block bg-white text-[#7B1113] font-bold py-3 rounded-lg hover:bg-gray-100 transition">Apply Now</a>
                </div>

                <!-- Related Programs -->
                <?php if (!empty($relatedPrograms)): ?>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-bold text-[#1A1A2E] mb-4">Related Programs</h3>
                    <div class="space-y-3">
                        <?php foreach ($relatedPrograms as $rp): ?>
                        <a href="/programs/<?php echo $rp['slug']; ?>" class="block p-3 rounded-lg hover:bg-gray-50 transition">
                            <p class="font-medium text-[#1A1A2E] text-sm"><?php echo htmlspecialchars($rp['name']); ?></p>
                            <p class="text-xs text-gray-400 capitalize"><?php echo str_replace('_', ' ', $rp['level']); ?> &bull; <?php echo htmlspecialchars($rp['duration'] ?? ''); ?></p>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
