<?php
$currentPage = 'home';
$pageTitle = 'Home';
$pageDescription = 'Shinyanga Confessional Lutheran College - A Christ-centered institution of higher learning in Shinyanga, Tanzania. ELCT-SELVD. Est. 2024.';
require_once 'config/database.php';
include 'includes/header.php';

// Fetch sliders from DB
$sliders = db()->query("SELECT * FROM sliders WHERE is_active=1 ORDER BY sort_order ASC, id DESC")->fetchAll();

// Fetch settings for stats
$stats = getSettingsByGroup('stats');
$statStudents = $stats['stat_students'] ?? '500';
$statPrograms = $stats['stat_programs'] ?? '15';
$statFaculty = $stats['stat_faculty'] ?? '50';
$statEmployment = $stats['stat_employment'] ?? '95';

// Fetch departments from DB
$departments = db()->query("SELECT * FROM departments WHERE is_active=1 ORDER BY sort_order ASC, name ASC")->fetchAll();

// Fetch latest 3 published news
$latestNews = db()->query("SELECT n.*, c.name as category_name FROM news n LEFT JOIN news_categories c ON n.category_id=c.id WHERE n.status='published' ORDER BY n.is_pinned DESC, n.published_at DESC LIMIT 3")->fetchAll();

// Fetch partners from DB
$partners = db()->query("SELECT * FROM partners WHERE is_active=1 ORDER BY sort_order ASC")->fetchAll();

// Fetch about settings
$aboutSettings = getSettingsByGroup('about');
$missionText = $aboutSettings['about_mission'] ?? '';

// Fetch testimonials
$testimonials = db()->query("SELECT * FROM testimonials WHERE is_active=1 AND is_featured=1 ORDER BY sort_order ASC LIMIT 3")->fetchAll();
?>

    <!-- Hero Section -->
    <section class="relative min-h-[90vh] flex items-center overflow-hidden">
        <?php if (!empty($sliders)): ?>
        <?php $slider = $sliders[0]; ?>
        <div class="absolute inset-0 bg-gradient-to-r from-secondary/90 via-primary/80 to-secondary/70 z-10"></div>
        <div class="absolute inset-0 bg-[url('<?php echo $slider['image'] ? '/uploads/sliders/' . $slider['image'] : '/assets/images/hero-bg.jpg'; ?>')] bg-cover bg-center"></div>
        <?php else: ?>
        <div class="absolute inset-0 bg-gradient-to-r from-secondary/90 via-primary/80 to-secondary/70 z-10"></div>
        <div class="absolute inset-0 bg-[url('/assets/images/hero-bg.jpg')] bg-cover bg-center"></div>
        <?php endif; ?>
        <div class="absolute inset-0 z-10 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.4&quot;%3E%3Ccircle cx=&quot;30&quot; cy=&quot;30&quot; r=&quot;2&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

        <div class="relative z-20 max-w-7xl mx-auto px-4 py-20 w-full">
            <div class="max-w-2xl">
                <div class="flex items-center gap-2 mb-6" data-aos="fade-right">
                    <span class="w-10 h-0.5 bg-accent"></span>
                    <span class="text-accent font-semibold uppercase tracking-wider text-sm">ELCT-SELVD • Est. 2024</span>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading font-bold text-white leading-tight mb-6" data-aos="fade-up" data-aos-delay="100">
                    <?php if (!empty($sliders) && $sliders[0]['title']): ?>
                        <?php echo htmlspecialchars($sliders[0]['title']); ?>
                    <?php else: ?>
                        A Christ-Centered
                        <span class="text-accent relative">Institution</span>
                        of Higher Learning
                    <?php endif; ?>
                </h1>
                <p class="text-gray-200 text-lg mb-8 leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                    <?php echo htmlspecialchars(!empty($sliders) && $sliders[0]['subtitle'] ? $sliders[0]['subtitle'] : 'Rooted in the Lutheran confession, SCLC prepares students for faithful service through rigorous academics, spiritual formation, and a commitment to truth.'); ?>
                </p>
                <div class="flex flex-wrap gap-4" data-aos="fade-up" data-aos-delay="300">
                    <?php if (!empty($sliders) && $sliders[0]['btn1_text']): ?>
                    <a href="<?php echo htmlspecialchars($sliders[0]['btn1_link']); ?>" class="bg-accent hover:bg-accent-light text-secondary px-8 py-3.5 rounded-full font-bold transition transform hover:scale-105 shadow-lg">
                        <?php echo htmlspecialchars($sliders[0]['btn1_text']); ?> <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <?php else: ?>
                    <a href="/admission" class="bg-accent hover:bg-accent-light text-secondary px-8 py-3.5 rounded-full font-bold transition transform hover:scale-105 shadow-lg">
                        Apply Now <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($sliders) && $sliders[0]['btn2_text']): ?>
                    <a href="<?php echo htmlspecialchars($sliders[0]['btn2_link']); ?>" class="border-2 border-white/30 text-white px-8 py-3.5 rounded-full font-medium hover:bg-white/10 transition">
                        <?php echo htmlspecialchars($sliders[0]['btn2_text']); ?>
                    </a>
                    <?php else: ?>
                    <a href="/programs" class="border-2 border-white/30 text-white px-8 py-3.5 rounded-full font-medium hover:bg-white/10 transition">
                        Explore Programs
                    </a>
                    <?php endif; ?>
                </div>
                <!-- Quick Stats -->
                <div class="flex gap-8 mt-12 pt-8 border-t border-white/20" data-aos="fade-up" data-aos-delay="400">
                    <div>
                        <p class="text-3xl font-bold text-accent"><?php echo htmlspecialchars($statStudents); ?>+</p>
                        <p class="text-gray-300 text-sm">Students Enrolled</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-accent"><?php echo htmlspecialchars($statPrograms); ?>+</p>
                        <p class="text-gray-300 text-sm">Programs Offered</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-accent"><?php echo htmlspecialchars($statFaculty); ?>+</p>
                        <p class="text-gray-300 text-sm">Qualified Faculty</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 animate-bounce">
            <a href="#about" class="text-white/60 hover:text-white transition">
                <i class="fas fa-chevron-down text-2xl"></i>
            </a>
        </div>
    </section>

    <!-- About / Founder Message Section -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="relative" data-aos="fade-right">
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl">
                        <img src="/assets/images/founder.jpg" alt="College Leadership" class="w-full h-[500px] object-cover">
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-48 h-48 bg-accent/20 rounded-2xl -z-0"></div>
                    <div class="absolute -top-6 -left-6 w-32 h-32 bg-primary/10 rounded-2xl -z-0"></div>
                    <div class="absolute bottom-8 -right-4 lg:right-[-2rem] bg-white p-4 rounded-xl shadow-xl z-20" data-aos="fade-left" data-aos-delay="200">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                                <i class="fas fa-cross text-primary text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-secondary">John 8:32</p>
                                <p class="text-sm text-gray-500">The Truth Shall Set You Free</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-aos="fade-left">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-10 h-0.5 bg-primary"></span>
                        <span class="text-primary font-semibold uppercase tracking-wider text-sm">About SCLC</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary mb-6">
                        Message from the <span class="text-primary">Leadership</span>
                    </h2>
                    <?php
                    $aboutText = $aboutSettings['about_description'] ?? '';
                    if ($aboutText): ?>
                    <p class="text-gray-600 leading-relaxed mb-6"><?php echo nl2br(htmlspecialchars($aboutText)); ?></p>
                    <?php else: ?>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Welcome to Shinyanga Confessional Lutheran College. Founded in 2024 under the
                        Evangelical Lutheran Church in Tanzania (ELCT) — South East of Lake Victoria Diocese (SELVD),
                        our institution stands as a beacon of Christ-centered education in the heart of Tanzania.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        We are committed to nurturing the whole person — mind, body, and spirit — equipping
                        students with both academic excellence and a deep understanding of their Lutheran
                        heritage. Our mission is to raise leaders who will faithfully serve God, the Church,
                        and the community.
                    </p>
                    <?php endif; ?>
                    <div class="flex items-center gap-4 mb-8">
                        <img src="/assets/images/principal.jpg" alt="Principal" class="w-16 h-16 rounded-full object-cover border-2 border-primary">
                        <div>
                            <p class="font-bold text-secondary">College Principal</p>
                            <p class="text-sm text-gray-500">Shinyanga Confessional Lutheran College</p>
                        </div>
                    </div>
                    <a href="/about" class="inline-flex items-center gap-2 text-primary font-semibold hover:text-primary-dark transition group">
                        Learn More About Us
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features / Why Choose Us -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="w-10 h-0.5 bg-primary"></span>
                    <span class="text-primary font-semibold uppercase tracking-wider text-sm">Why Choose Us</span>
                    <span class="w-10 h-0.5 bg-primary"></span>
                </div>
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary">
                    Building Faithful Leaders for <span class="text-primary">Tomorrow</span>
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition group hover:-translate-y-1 duration-300" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary transition">
                        <i class="fas fa-bible text-2xl text-primary group-hover:text-white transition"></i>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-secondary mb-3">Christ-Centered Education</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Grounded in the Lutheran Confessions and Holy Scripture, our education integrates faith
                        and learning in every discipline we offer.
                    </p>
                    <a href="/about" class="inline-flex items-center gap-2 text-primary font-semibold mt-4 text-sm hover:gap-3 transition-all">
                        Read More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition group hover:-translate-y-1 duration-300" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary transition">
                        <i class="fas fa-graduation-cap text-2xl text-primary group-hover:text-white transition"></i>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-secondary mb-3">Academic Excellence</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Our rigorous curriculum is designed to challenge students intellectually while
                        preparing them for meaningful careers and lifelong learning.
                    </p>
                    <a href="/programs" class="inline-flex items-center gap-2 text-primary font-semibold mt-4 text-sm hover:gap-3 transition-all">
                        Read More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition group hover:-translate-y-1 duration-300" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary transition">
                        <i class="fas fa-hands-helping text-2xl text-primary group-hover:text-white transition"></i>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-secondary mb-3">Community & Service</h3>
                    <p class="text-gray-600 leading-relaxed">
                        We foster a vibrant community where students grow in their faith, develop leadership
                        skills, and serve their neighbors with compassion.
                    </p>
                    <a href="/campus" class="inline-flex items-center gap-2 text-primary font-semibold mt-4 text-sm hover:gap-3 transition-all">
                        Read More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Campus Gallery -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="w-10 h-0.5 bg-primary"></span>
                    <span class="text-primary font-semibold uppercase tracking-wider text-sm">Campus Life</span>
                    <span class="w-10 h-0.5 bg-primary"></span>
                </div>
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary">
                    Experience Life at <span class="text-primary">SCLC</span>
                </h2>
            </div>

            <?php
            // Fetch latest gallery images
            $galleryImages = db()->query("SELECT gi.*, ga.name as album_name FROM gallery_images gi JOIN gallery_albums ga ON gi.album_id=ga.id WHERE ga.is_active=1 ORDER BY gi.created_at DESC LIMIT 5")->fetchAll();
            ?>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php if (!empty($galleryImages)): ?>
                    <?php foreach ($galleryImages as $i => $img): ?>
                    <div class="<?php echo $i === 0 ? 'col-span-2 row-span-2' : ''; ?> rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="<?php echo $i * 50; ?>">
                        <div class="relative <?php echo $i === 0 ? 'h-full' : 'h-48'; ?>">
                            <img src="/uploads/gallery/<?php echo htmlspecialchars($img['image']); ?>" alt="<?php echo htmlspecialchars($img['caption'] ?? $img['album_name']); ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-primary/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-<?php echo $i === 0 ? '6' : '4'; ?>">
                                <p class="text-white <?php echo $i === 0 ? 'font-bold text-lg' : 'font-semibold'; ?>"><?php echo htmlspecialchars($img['caption'] ?? $img['album_name']); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-2 row-span-2 rounded-2xl overflow-hidden group" data-aos="fade-up">
                        <div class="relative h-full"><img src="/assets/images/campus-1.jpg" alt="Main Campus" class="w-full h-full object-cover group-hover:scale-110 transition duration-500"><div class="absolute inset-0 bg-gradient-to-t from-primary/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-6"><p class="text-white font-bold text-lg">Main Campus</p></div></div>
                    </div>
                    <div class="rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="100"><div class="relative h-48"><img src="/assets/images/campus-2.jpg" alt="Library" class="w-full h-full object-cover group-hover:scale-110 transition duration-500"><div class="absolute inset-0 bg-gradient-to-t from-primary/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-4"><p class="text-white font-semibold">Library</p></div></div></div>
                    <div class="rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="150"><div class="relative h-48"><img src="/assets/images/campus-3.jpg" alt="Chapel" class="w-full h-full object-cover group-hover:scale-110 transition duration-500"><div class="absolute inset-0 bg-gradient-to-t from-primary/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-4"><p class="text-white font-semibold">College Chapel</p></div></div></div>
                    <div class="rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="200"><div class="relative h-48"><img src="/assets/images/campus-4.jpg" alt="Classroom" class="w-full h-full object-cover group-hover:scale-110 transition duration-500"><div class="absolute inset-0 bg-gradient-to-t from-primary/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-4"><p class="text-white font-semibold">Classrooms</p></div></div></div>
                    <div class="rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="250"><div class="relative h-48"><img src="/assets/images/campus-5.jpg" alt="Student Life" class="w-full h-full object-cover group-hover:scale-110 transition duration-500"><div class="absolute inset-0 bg-gradient-to-t from-primary/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-4"><p class="text-white font-semibold">Student Life</p></div></div></div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Academic Departments / Accordion -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-16 items-start">
                <div data-aos="fade-right">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-10 h-0.5 bg-primary"></span>
                        <span class="text-primary font-semibold uppercase tracking-wider text-sm">Departments</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary mb-4">
                        Academic <span class="text-primary relative">
                            Expertise
                            <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 12" fill="none">
                                <path d="M2 10C40 4 80 2 100 6C130 10 170 4 198 8" stroke="#D4A843" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </h2>
                    <p class="text-gray-600 mt-4 mb-8 leading-relaxed">
                        Our college offers diverse programs rooted in the Lutheran tradition, designed to
                        prepare students for service in the Church, community, and professional world.
                    </p>

                    <div class="space-y-3" id="accordion">
                        <?php if (!empty($departments)): ?>
                            <?php foreach ($departments as $i => $dept): ?>
                            <div class="accordion-item <?php echo $i === 1 ? 'bg-primary' : 'bg-white border border-gray-100'; ?> rounded-xl shadow-sm overflow-hidden">
                                <button class="accordion-btn w-full text-left px-6 py-5 flex justify-between items-center <?php echo $i !== 1 ? 'hover:bg-gray-50' : ''; ?> transition" onclick="toggleAccordion(this)">
                                    <div class="flex items-center gap-4">
                                        <i class="<?php echo htmlspecialchars($dept['icon'] ?? 'fas fa-book'); ?> <?php echo $i === 1 ? 'text-accent' : 'text-primary'; ?> text-lg"></i>
                                        <div>
                                            <h3 class="font-bold <?php echo $i === 1 ? 'text-white' : 'text-secondary'; ?> text-lg"><?php echo htmlspecialchars($dept['name']); ?></h3>
                                            <?php if ($dept['description']): ?><p class="text-sm <?php echo $i === 1 ? 'text-gray-200' : 'text-gray-500'; ?>"><?php echo htmlspecialchars(truncateText($dept['description'], 60)); ?></p><?php endif; ?>
                                        </div>
                                    </div>
                                    <i class="fas fa-chevron-down <?php echo $i === 1 ? 'text-accent rotate-180' : 'text-primary'; ?> transition-transform accordion-icon"></i>
                                </button>
                                <div class="accordion-content <?php echo $i !== 1 ? 'hidden' : ''; ?> px-6 pb-5">
                                    <p class="<?php echo $i === 1 ? 'text-gray-200' : 'text-gray-600'; ?> pl-10"><?php echo htmlspecialchars($dept['description']); ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="accordion-item bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                                <button class="accordion-btn w-full text-left px-6 py-5 flex justify-between items-center hover:bg-gray-50 transition" onclick="toggleAccordion(this)">
                                    <div class="flex items-center gap-4"><i class="fas fa-cross text-primary text-lg"></i><div><h3 class="font-bold text-secondary text-lg">Theology & Religious Studies</h3></div></div>
                                    <i class="fas fa-chevron-down text-primary transition-transform accordion-icon"></i>
                                </button>
                                <div class="accordion-content hidden px-6 pb-5"><p class="text-gray-600 pl-10">Programs in pastoral ministry, Christian education, and missions.</p></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="hidden lg:block" data-aos="fade-left">
                    <div class="sticky top-32">
                        <img src="/assets/images/students-study.jpg" alt="Students Studying" class="rounded-2xl shadow-2xl w-full h-[600px] object-cover">
                        <div class="mt-6 bg-white p-6 rounded-xl shadow-lg">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-accent/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-award text-accent text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-secondary">Accredited Programs</p>
                                    <p class="text-sm text-gray-500">Recognized by TCU & NACTE</p>
                                </div>
                            </div>
                            <a href="/programs" class="text-primary font-semibold text-sm hover:text-primary-dark transition">
                                View All Programs <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners / Affiliations -->
    <section class="py-12 bg-white border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-wrap items-center justify-center gap-12 opacity-60 grayscale hover:grayscale-0 hover:opacity-100 transition duration-500">
                <?php if (!empty($partners)): ?>
                    <?php foreach ($partners as $partner): ?>
                    <div class="flex items-center gap-3">
                        <?php if ($partner['logo']): ?>
                        <img src="/uploads/partners/<?php echo htmlspecialchars($partner['logo']); ?>" alt="<?php echo htmlspecialchars($partner['name']); ?>" class="h-10 object-contain">
                        <?php else: ?>
                        <i class="fas fa-handshake text-4xl text-gray-400"></i>
                        <?php endif; ?>
                        <span class="text-sm font-semibold text-gray-500"><?php echo htmlspecialchars($partner['name']); ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="flex items-center gap-3"><i class="fas fa-church text-4xl text-gray-400"></i><span class="text-sm font-semibold text-gray-500">ELCT</span></div>
                    <div class="flex items-center gap-3"><i class="fas fa-globe text-4xl text-gray-400"></i><span class="text-sm font-semibold text-gray-500">SELVD</span></div>
                    <div class="flex items-center gap-3"><i class="fas fa-university text-4xl text-gray-400"></i><span class="text-sm font-semibold text-gray-500">TCU</span></div>
                    <div class="flex items-center gap-3"><i class="fas fa-certificate text-4xl text-gray-400"></i><span class="text-sm font-semibold text-gray-500">NACTE</span></div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- News & Announcements -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="w-10 h-0.5 bg-primary"></span>
                    <span class="text-primary font-semibold uppercase tracking-wider text-sm">Latest Updates</span>
                    <span class="w-10 h-0.5 bg-primary"></span>
                </div>
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary">
                    Announcements & <span class="text-primary relative">News
                        <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 100 12" fill="none">
                            <path d="M2 10C20 4 40 2 50 6C65 10 85 4 98 8" stroke="#D4A843" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </span> Feeds
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <?php if (!empty($latestNews)): ?>
                    <?php foreach ($latestNews as $i => $news): ?>
                    <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group" data-aos="fade-up" data-aos-delay="<?php echo $i * 100; ?>">
                        <div class="relative overflow-hidden">
                            <img src="<?php echo $news['featured_image'] ? '/uploads/news/' . htmlspecialchars($news['featured_image']) : '/assets/images/news-' . ($i+1) . '.jpg'; ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute top-4 left-4 bg-primary text-white px-3 py-1 rounded-full text-xs font-bold">
                                <?php echo htmlspecialchars($news['category_name'] ?? 'News'); ?>
                            </div>
                            <div class="absolute top-4 right-4 bg-white/90 text-primary px-3 py-1 rounded-lg text-center">
                                <span class="block text-lg font-bold leading-none"><?php echo date('d', strtotime($news['published_at'])); ?></span>
                                <span class="text-xs"><?php echo date('M', strtotime($news['published_at'])); ?></span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-heading font-bold text-secondary text-lg mb-2 group-hover:text-primary transition">
                                <?php echo htmlspecialchars($news['title']); ?>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                                <?php echo htmlspecialchars(truncateText($news['excerpt'] ?? strip_tags($news['content']), 120)); ?>
                            </p>
                            <a href="/news/<?php echo htmlspecialchars($news['slug']); ?>" class="text-primary font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-3 text-center py-12 text-gray-400">
                        <i class="fas fa-newspaper text-4xl mb-4"></i>
                        <p>No news articles published yet. Check back soon!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Mission Statement -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
                <img src="/assets/images/logo.png" alt="SCLC Logo" class="h-20 w-20 mx-auto mb-8 object-contain">
                <p class="text-sm font-semibold text-primary uppercase tracking-wider mb-4">Our Mission</p>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-heading font-bold text-secondary leading-tight mb-8">
                    <?php if ($missionText): ?>
                        <?php echo htmlspecialchars($missionText); ?>
                    <?php else: ?>
                    Providing Christ-centered education, empowering students to become
                    <span class="text-primary">well-rounded leaders</span>
                    who faithfully serve God and the world.
                    <?php endif; ?>
                </h2>
            </div>

            <!-- Counter Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-16" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold text-primary mb-2" data-counter="<?php echo (int)$statStudents; ?>">0</div>
                    <p class="text-gray-600 font-medium">Students Enrolled</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold text-primary mb-2" data-counter="<?php echo (int)$statPrograms; ?>">0</div>
                    <p class="text-gray-600 font-medium">Academic Programs</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold text-primary mb-2" data-counter="<?php echo (int)$statFaculty; ?>">0</div>
                    <p class="text-gray-600 font-medium">Qualified Faculty</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold text-primary mb-2" data-counter="<?php echo (int)$statEmployment; ?>">0</div>
                    <p class="text-gray-600 font-medium percent-suffix">Employment Rate %</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Admission CTA -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="relative" data-aos="fade-right">
                    <img src="/assets/images/admission.jpg" alt="Apply for Admission" class="rounded-2xl shadow-2xl w-full h-[400px] object-cover">
                    <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-accent rounded-2xl -z-10"></div>
                </div>
                <div data-aos="fade-left">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-10 h-0.5 bg-primary"></span>
                        <span class="text-primary font-semibold uppercase tracking-wider text-sm">Join Us</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary mb-6">
                        Apply for <span class="text-primary">Admission</span>?
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Take the first step toward your future. Join a community of learners dedicated to
                        academic excellence and spiritual growth. Applications for the upcoming academic
                        year are now open.
                    </p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-3 text-gray-600"><i class="fas fa-check-circle text-green-500"></i> Scholarships available for qualifying students</li>
                        <li class="flex items-center gap-3 text-gray-600"><i class="fas fa-check-circle text-green-500"></i> Flexible payment plans to support your journey</li>
                        <li class="flex items-center gap-3 text-gray-600"><i class="fas fa-check-circle text-green-500"></i> Modern hostel facilities on campus</li>
                        <li class="flex items-center gap-3 text-gray-600"><i class="fas fa-check-circle text-green-500"></i> Christ-centered community and mentorship</li>
                    </ul>
                    <div class="flex flex-wrap gap-4">
                        <a href="/admission" class="bg-primary hover:bg-primary-dark text-white px-8 py-3.5 rounded-full font-bold transition transform hover:scale-105 shadow-lg">
                            Start Application <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                        <a href="/contact" class="border-2 border-primary text-primary px-8 py-3.5 rounded-full font-bold hover:bg-primary hover:text-white transition">
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
