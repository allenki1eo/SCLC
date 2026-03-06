<?php
$currentPage = 'about';
require_once 'config/database.php';
include 'includes/header.php';

$faqs = db()->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY category, sort_order")->fetchAll();
$categories = [];
foreach ($faqs as $f) { $categories[$f['category']][] = $f; }

$catLabels = ['general' => 'General', 'admission' => 'Admissions', 'academic' => 'Academic', 'financial' => 'Financial Aid & Fees', 'campus' => 'Campus Life', 'spiritual' => 'Spiritual Life'];
$catIcons = ['general' => 'fa-circle-question', 'admission' => 'fa-graduation-cap', 'academic' => 'fa-book', 'financial' => 'fa-money-bill', 'campus' => 'fa-school', 'spiritual' => 'fa-cross'];
?>

<!-- Banner -->
<section class="page-banner relative py-20 flex items-center">
    <div class="absolute inset-0 bg-gradient-to-r from-[#1A1A2E] to-[#7B1113]"></div>
    <div class="relative z-10 max-w-6xl mx-auto px-4 text-white">
        <nav class="text-sm mb-4 opacity-80"><a href="/" class="hover:underline">Home</a> / FAQ</nav>
        <h1 class="text-4xl font-bold">Frequently Asked Questions</h1>
        <p class="mt-2 opacity-80">Find answers to common questions about SCLC</p>
    </div>
</section>

<section class="py-12">
    <div class="max-w-4xl mx-auto px-4">
        <?php foreach ($categories as $catKey => $catFaqs): ?>
        <div class="mb-10">
            <h2 class="text-xl font-bold text-[#1A1A2E] mb-6 flex items-center gap-2">
                <i class="fas <?php echo $catIcons[$catKey] ?? 'fa-circle-question'; ?> text-[#7B1113]"></i>
                <?php echo $catLabels[$catKey] ?? ucfirst($catKey); ?>
            </h2>
            <div class="space-y-3">
                <?php foreach ($catFaqs as $faq): ?>
                <div class="bg-white rounded-xl shadow-sm overflow-hidden faq-item">
                    <button class="w-full text-left px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition" onclick="this.parentElement.classList.toggle('open')">
                        <span class="font-semibold text-[#1A1A2E] pr-4"><?php echo htmlspecialchars($faq['question']); ?></span>
                        <i class="fas fa-chevron-down text-[#7B1113] transition-transform faq-icon"></i>
                    </button>
                    <div class="faq-answer px-6 pb-4 text-gray-600 leading-relaxed hidden">
                        <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (empty($categories)): ?>
        <p class="text-center text-gray-400 py-12">FAQ content coming soon.</p>
        <?php endif; ?>

        <!-- Contact CTA -->
        <div class="bg-gradient-to-r from-[#1A1A2E] to-[#7B1113] rounded-2xl p-8 text-white text-center mt-12">
            <h3 class="text-xl font-bold mb-2">Still have questions?</h3>
            <p class="opacity-80 mb-4">Our team is ready to help you</p>
            <a href="/contact" class="inline-block bg-[#D4A843] hover:bg-[#c49a3a] text-white font-bold px-8 py-3 rounded-xl transition">Contact Us</a>
        </div>
    </div>
</section>

<style>
.faq-item.open .faq-answer { display: block; }
.faq-item.open .faq-icon { transform: rotate(180deg); }
</style>

<?php include 'includes/footer.php'; ?>
