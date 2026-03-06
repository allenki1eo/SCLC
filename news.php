<?php
$currentPage = 'news';
$pageTitle = 'News & Events';
$pageDescription = 'Stay updated with the latest news, events, and announcements from Shinyanga Confessional Lutheran College.';
include 'includes/header.php';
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

    <!-- News Grid -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- News Items -->
                <?php
                $newsItems = [
                    [
                        'title' => 'Enrollment Now Open for 2026/2027 Academic Year',
                        'excerpt' => 'Applications are now being accepted for all diploma and certificate programs. Early applicants receive priority consideration for scholarships and hostel accommodation.',
                        'date' => 'March 15, 2026',
                        'day' => '15',
                        'month' => 'Mar',
                        'category' => 'Admissions',
                        'color' => 'bg-primary',
                        'image' => '/assets/images/news-1.jpg'
                    ],
                    [
                        'title' => 'Annual Lenten Chapel Services Begin',
                        'excerpt' => 'Join us for daily Lenten devotions and special midweek services as our college community journeys together toward the celebration of Easter.',
                        'date' => 'March 2, 2026',
                        'day' => '02',
                        'month' => 'Mar',
                        'category' => 'Spiritual Life',
                        'color' => 'bg-accent text-secondary',
                        'image' => '/assets/images/news-2.jpg'
                    ],
                    [
                        'title' => 'New Partnership with International Lutheran Universities',
                        'excerpt' => 'SCLC signs memoranda of understanding with partner institutions for student exchange programs and faculty development initiatives.',
                        'date' => 'February 25, 2026',
                        'day' => '25',
                        'month' => 'Feb',
                        'category' => 'Partnerships',
                        'color' => 'bg-green-600',
                        'image' => '/assets/images/news-3.jpg'
                    ],
                    [
                        'title' => 'Student Orientation Week Highlights',
                        'excerpt' => 'New students were welcomed to campus with a week of activities including campus tours, academic advising, and community-building events.',
                        'date' => 'February 10, 2026',
                        'day' => '10',
                        'month' => 'Feb',
                        'category' => 'Campus Life',
                        'color' => 'bg-blue-600',
                        'image' => '/assets/images/campus-4.jpg'
                    ],
                    [
                        'title' => 'Community Outreach Program Launch',
                        'excerpt' => 'SCLC students and faculty launch a community health and education outreach program serving villages in the Shinyanga region.',
                        'date' => 'January 28, 2026',
                        'day' => '28',
                        'month' => 'Jan',
                        'category' => 'Outreach',
                        'color' => 'bg-purple-600',
                        'image' => '/assets/images/campus-5.jpg'
                    ],
                    [
                        'title' => 'SCLC Choir Performs at SELVD Conference',
                        'excerpt' => 'Our college choir represented SCLC at the annual SELVD diocesan conference, performing hymns and leading worship services.',
                        'date' => 'January 15, 2026',
                        'day' => '15',
                        'month' => 'Jan',
                        'category' => 'Events',
                        'color' => 'bg-primary',
                        'image' => '/assets/images/campus-3.jpg'
                    ],
                ];

                foreach ($newsItems as $index => $news): ?>
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group" data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>">
                    <div class="relative overflow-hidden">
                        <img src="<?php echo $news['image']; ?>" alt="<?php echo $news['title']; ?>" class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute top-4 left-4 <?php echo $news['color']; ?> text-white px-3 py-1 rounded-full text-xs font-bold">
                            <?php echo $news['category']; ?>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/90 text-primary px-3 py-1 rounded-lg text-center">
                            <span class="block text-lg font-bold leading-none"><?php echo $news['day']; ?></span>
                            <span class="text-xs"><?php echo $news['month']; ?></span>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-gray-400 mb-2"><?php echo $news['date']; ?></p>
                        <h3 class="font-heading font-bold text-secondary text-lg mb-2 group-hover:text-primary transition">
                            <?php echo $news['title']; ?>
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            <?php echo $news['excerpt']; ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
