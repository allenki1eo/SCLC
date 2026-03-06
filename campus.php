<?php
$currentPage = 'campus';
$pageTitle = 'Campus Life';
$pageDescription = 'Discover campus life at SCLC - chapel services, student activities, hostel facilities, and our vibrant Christian community.';
require_once 'config/database.php';
include 'includes/header.php';

// Fetch gallery images for campus gallery section
$galleryImages = db()->query("SELECT gi.*, ga.name as album_name FROM gallery_images gi JOIN gallery_albums ga ON gi.album_id=ga.id WHERE ga.is_active=1 ORDER BY gi.created_at DESC LIMIT 5")->fetchAll();

// Fetch upcoming events
$upcomingEvents = db()->query("SELECT * FROM events WHERE status='published' AND start_date >= CURDATE() ORDER BY start_date ASC LIMIT 3")->fetchAll();

// Fetch testimonials
$testimonials = db()->query("SELECT * FROM testimonials WHERE is_active=1 ORDER BY is_featured DESC, sort_order ASC LIMIT 3")->fetchAll();
?>

    <!-- Page Banner -->
    <section class="page-banner py-20">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="text-center">
                <p class="text-accent font-semibold uppercase tracking-wider text-sm mb-4">Life at SCLC</p>
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-white mb-4">Campus <span class="text-accent">Life</span></h1>
                <div class="flex items-center justify-center gap-2 text-gray-300 text-sm">
                    <a href="/" class="hover:text-accent transition">Home</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <span class="text-accent">Campus</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Campus Features -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary mb-4">
                    More Than <span class="text-primary">Education</span>
                </h2>
                <p class="text-gray-600">At SCLC, campus life is a holistic experience that nurtures mind, body, and spirit.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up">
                    <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-4"><i class="fas fa-church text-primary text-2xl"></i></div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Chapel & Worship</h3>
                    <p class="text-gray-600 text-sm">Daily chapel services, weekly worship, and special liturgical celebrations throughout the church year.</p>
                </div>
                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="50">
                    <div class="w-14 h-14 bg-accent/20 rounded-xl flex items-center justify-center mb-4"><i class="fas fa-book-reader text-accent text-2xl"></i></div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Library & Resources</h3>
                    <p class="text-gray-600 text-sm">A growing collection of academic and theological resources to support your studies and research.</p>
                </div>
                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-4"><i class="fas fa-bed text-green-600 text-2xl"></i></div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Student Hostels</h3>
                    <p class="text-gray-600 text-sm">Comfortable and safe residential facilities for both male and female students on campus.</p>
                </div>
                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="150">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4"><i class="fas fa-futbol text-blue-600 text-2xl"></i></div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Sports & Recreation</h3>
                    <p class="text-gray-600 text-sm">Football, volleyball, basketball, and other recreational activities for holistic student development.</p>
                </div>
                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-4"><i class="fas fa-music text-purple-600 text-2xl"></i></div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Choir & Music Ministry</h3>
                    <p class="text-gray-600 text-sm">Join our college choir and music groups that lead worship and represent SCLC at events.</p>
                </div>
                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="250">
                    <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center mb-4"><i class="fas fa-hands-helping text-red-600 text-2xl"></i></div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Community Outreach</h3>
                    <p class="text-gray-600 text-sm">Regular service projects and community engagement opportunities to live out your faith in action.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Upcoming Events -->
    <?php if (!empty($upcomingEvents)): ?>
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-heading font-bold text-secondary">Upcoming <span class="text-primary">Events</span></h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <?php foreach ($upcomingEvents as $i => $event): ?>
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="<?php echo $i * 100; ?>">
                    <div class="flex items-start gap-4">
                        <div class="bg-primary text-white rounded-xl p-3 text-center min-w-[60px]">
                            <span class="block text-2xl font-bold"><?php echo date('d', strtotime($event['start_date'])); ?></span>
                            <span class="text-xs uppercase"><?php echo date('M', strtotime($event['start_date'])); ?></span>
                        </div>
                        <div>
                            <h3 class="font-bold text-secondary mb-1"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p class="text-sm text-gray-500 mb-2"><i class="fas fa-map-marker-alt mr-1"></i> <?php echo htmlspecialchars($event['location'] ?? 'SCLC Campus'); ?></p>
                            <p class="text-gray-600 text-sm"><?php echo htmlspecialchars(truncateText($event['description'] ?? '', 80)); ?></p>
                            <a href="/events?id=<?php echo $event['id']; ?>" class="text-primary text-sm font-semibold mt-2 inline-block">Learn More <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-8"><a href="/events" class="text-primary font-semibold hover:underline">View All Events <i class="fas fa-arrow-right ml-1"></i></a></div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Campus Gallery -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-heading font-bold text-secondary text-center mb-12" data-aos="fade-up">
                Campus <span class="text-primary">Gallery</span>
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <?php if (!empty($galleryImages)): ?>
                    <?php foreach ($galleryImages as $i => $img): ?>
                    <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up" data-aos-delay="<?php echo $i * 50; ?>">
                        <img src="/uploads/gallery/<?php echo htmlspecialchars($img['image']); ?>" alt="<?php echo htmlspecialchars($img['caption'] ?? $img['album_name']); ?>" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up"><img src="/assets/images/campus-1.jpg" alt="Campus" class="w-full h-full object-cover hover:scale-110 transition duration-500"></div>
                    <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up" data-aos-delay="50"><img src="/assets/images/campus-2.jpg" alt="Library" class="w-full h-full object-cover hover:scale-110 transition duration-500"></div>
                    <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up" data-aos-delay="100"><img src="/assets/images/campus-3.jpg" alt="Chapel" class="w-full h-full object-cover hover:scale-110 transition duration-500"></div>
                    <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up" data-aos-delay="150"><img src="/assets/images/campus-4.jpg" alt="Classrooms" class="w-full h-full object-cover hover:scale-110 transition duration-500"></div>
                    <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up" data-aos-delay="200"><img src="/assets/images/campus-5.jpg" alt="Student Life" class="w-full h-full object-cover hover:scale-110 transition duration-500"></div>
                <?php endif; ?>
                <div class="rounded-xl overflow-hidden h-64 bg-primary flex items-center justify-center" data-aos="fade-up" data-aos-delay="250">
                    <a href="/gallery" class="text-center text-white p-6">
                        <i class="fas fa-camera text-3xl mb-3 text-accent"></i>
                        <p class="font-bold">View Full Gallery</p>
                        <p class="text-sm text-gray-200 mt-1">See all our photos</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <?php if (!empty($testimonials)): ?>
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-heading font-bold text-secondary">What Our Students <span class="text-primary">Say</span></h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <?php foreach ($testimonials as $i => $t): ?>
                <div class="bg-gray-50 p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="<?php echo $i * 100; ?>">
                    <div class="flex items-center gap-1 mb-4">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                        <i class="fas fa-star <?php echo $s <= ($t['rating'] ?? 5) ? 'text-accent' : 'text-gray-300'; ?> text-sm"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">"<?php echo htmlspecialchars($t['content']); ?>"</p>
                    <div class="flex items-center gap-3">
                        <?php if ($t['photo']): ?>
                        <img src="/uploads/testimonials/<?php echo htmlspecialchars($t['photo']); ?>" alt="<?php echo htmlspecialchars($t['name']); ?>" class="w-10 h-10 rounded-full object-cover">
                        <?php else: ?>
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold"><?php echo strtoupper(substr($t['name'], 0, 1)); ?></div>
                        <?php endif; ?>
                        <div>
                            <p class="font-bold text-secondary text-sm"><?php echo htmlspecialchars($t['name']); ?></p>
                            <p class="text-xs text-gray-500"><?php echo htmlspecialchars($t['position'] ?? ''); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- CTA -->
    <section class="py-16 bg-primary">
        <div class="max-w-4xl mx-auto px-4 text-center" data-aos="fade-up">
            <h2 class="text-3xl font-heading font-bold text-white mb-4">Experience Campus Life</h2>
            <p class="text-gray-200 mb-8">Schedule a campus visit and see firsthand what makes SCLC special.</p>
            <a href="/contact" class="bg-accent hover:bg-accent-light text-secondary px-8 py-3.5 rounded-full font-bold transition inline-block">Schedule a Visit</a>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
