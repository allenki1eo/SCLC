<?php
$currentPage = 'about';
$pageTitle = 'About Us';
$pageDescription = 'Learn about Shinyanga Confessional Lutheran College - our history, mission, vision, and values rooted in the Lutheran tradition.';
require_once 'config/database.php';
include 'includes/header.php';

// Fetch about settings
$aboutSettings = getSettingsByGroup('about');
$mission = $aboutSettings['about_mission'] ?? 'To provide Christ-centered higher education rooted in the Lutheran Confessions, equipping students with knowledge, skills, and values for faithful service to God, Church, and community.';
$vision = $aboutSettings['about_vision'] ?? 'To be a leading confessional Lutheran institution of higher learning in East Africa, recognized for academic excellence, spiritual formation, and transformative community impact.';
$values = $aboutSettings['about_values'] ?? 'Faith in Christ, Academic Integrity, Service to Others, Community, Respect for Diversity, Stewardship, and the pursuit of Truth as revealed in God\'s Holy Word.';
$description = $aboutSettings['about_description'] ?? '';

// Fetch spiritual settings
$spiritualSettings = getSettingsByGroup('spiritual');
$motto = $spiritualSettings['spiritual_motto'] ?? 'The Truth Shall Set You Free';
$verse = $spiritualSettings['spiritual_verse'] ?? 'John 8:32';

// Fetch staff leadership
$leaders = db()->query("SELECT * FROM staff WHERE is_active=1 AND is_leadership=1 ORDER BY sort_order ASC LIMIT 4")->fetchAll();
?>

    <!-- Page Banner -->
    <section class="page-banner py-20">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="text-center">
                <p class="text-accent font-semibold uppercase tracking-wider text-sm mb-4">Get To Know Us</p>
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-white mb-4">About <span class="text-accent">SCLC</span></h1>
                <div class="flex items-center justify-center gap-2 text-gray-300 text-sm">
                    <a href="/" class="hover:text-accent transition">Home</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <span class="text-accent">About Us</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <img src="/assets/images/campus-1.jpg" alt="SCLC Campus" class="rounded-2xl shadow-2xl w-full h-[450px] object-cover">
                </div>
                <div data-aos="fade-left">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-10 h-0.5 bg-primary"></span>
                        <span class="text-primary font-semibold uppercase tracking-wider text-sm">Our Story</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary mb-6">
                        A Legacy of <span class="text-primary">Faith & Learning</span>
                    </h2>
                    <?php if ($description): ?>
                    <div class="text-gray-600 leading-relaxed space-y-4"><?php echo nl2br(htmlspecialchars($description)); ?></div>
                    <?php else: ?>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Shinyanga Confessional Lutheran College was established in 2024 by the Evangelical
                        Lutheran Church in Tanzania (ELCT) through the South East of Lake Victoria Diocese (SELVD).
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Our college was born from a deep conviction that higher education should be inseparable
                        from the proclamation of God's Word. We are committed to the Lutheran Confessions as
                        articulated in the Book of Concord, holding firm to the truth that sets us free (<?php echo htmlspecialchars($verse); ?>).
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Located in the Shinyanga Region of Tanzania, SCLC serves students from across East Africa,
                        providing them with a rigorous academic foundation and a nurturing spiritual environment.
                    </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission, Vision, Values -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-lg text-center" data-aos="fade-up">
                    <div class="w-16 h-16 bg-primary rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-bullseye text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-secondary mb-4">Our Mission</h3>
                    <p class="text-gray-600 leading-relaxed"><?php echo htmlspecialchars($mission); ?></p>
                </div>
                <div class="bg-primary p-8 rounded-2xl shadow-lg text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-accent rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-eye text-2xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-white mb-4">Our Vision</h3>
                    <p class="text-gray-200 leading-relaxed"><?php echo htmlspecialchars($vision); ?></p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-primary rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-heart text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-secondary mb-4">Our Values</h3>
                    <p class="text-gray-600 leading-relaxed"><?php echo htmlspecialchars($values); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership -->
    <?php if (!empty($leaders)): ?>
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary">
                    Our <span class="text-primary">Leadership</span>
                </h2>
                <p class="text-gray-600 mt-4">Meet the dedicated leaders guiding SCLC's mission.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach ($leaders as $i => $leader): ?>
                <div class="text-center" data-aos="fade-up" data-aos-delay="<?php echo $i * 100; ?>">
                    <img src="<?php echo $leader['photo'] ? '/uploads/staff/' . htmlspecialchars($leader['photo']) : '/assets/images/principal.jpg'; ?>" alt="<?php echo htmlspecialchars($leader['name']); ?>" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-primary/20 mb-4">
                    <h4 class="font-bold text-secondary"><?php echo htmlspecialchars($leader['name']); ?></h4>
                    <p class="text-sm text-primary"><?php echo htmlspecialchars($leader['position']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Core Beliefs -->
    <section class="py-20 <?php echo !empty($leaders) ? 'bg-gray-50' : 'bg-white'; ?>">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary">
                    Our <span class="text-primary">Confessional Foundation</span>
                </h2>
                <p class="text-gray-600 mt-4">As a confessional Lutheran institution, we stand firmly on these foundations:</p>
            </div>
            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="flex gap-4 items-start" data-aos="fade-up">
                    <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center shrink-0 mt-1"><i class="fas fa-bible text-primary"></i></div>
                    <div><h4 class="font-bold text-secondary mb-1">Sola Scriptura</h4><p class="text-gray-600 text-sm">Scripture alone is the authoritative source and norm of all Christian teaching.</p></div>
                </div>
                <div class="flex gap-4 items-start" data-aos="fade-up" data-aos-delay="50">
                    <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center shrink-0 mt-1"><i class="fas fa-cross text-primary"></i></div>
                    <div><h4 class="font-bold text-secondary mb-1">Solus Christus</h4><p class="text-gray-600 text-sm">Christ alone is our salvation, and through Him alone we are reconciled to God.</p></div>
                </div>
                <div class="flex gap-4 items-start" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center shrink-0 mt-1"><i class="fas fa-dove text-primary"></i></div>
                    <div><h4 class="font-bold text-secondary mb-1">Sola Gratia</h4><p class="text-gray-600 text-sm">By grace alone are we saved, not by our works but by the free gift of God.</p></div>
                </div>
                <div class="flex gap-4 items-start" data-aos="fade-up" data-aos-delay="150">
                    <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center shrink-0 mt-1"><i class="fas fa-praying-hands text-primary"></i></div>
                    <div><h4 class="font-bold text-secondary mb-1">Sola Fide</h4><p class="text-gray-600 text-sm">Through faith alone we receive the righteousness of Christ and eternal life.</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-16 bg-primary">
        <div class="max-w-4xl mx-auto px-4 text-center" data-aos="fade-up">
            <h2 class="text-3xl font-heading font-bold text-white mb-4">Ready to Join Our Community?</h2>
            <p class="text-gray-200 mb-8">Take the next step and become part of the SCLC family.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/admission" class="bg-accent hover:bg-accent-light text-secondary px-8 py-3.5 rounded-full font-bold transition">Apply Now</a>
                <a href="/contact" class="border-2 border-white text-white px-8 py-3.5 rounded-full font-bold hover:bg-white hover:text-primary transition">Contact Us</a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
