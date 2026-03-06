<?php
$currentPage = 'campus';
$pageTitle = 'Campus Life';
$pageDescription = 'Discover campus life at SCLC - chapel services, student activities, hostel facilities, and our vibrant Christian community.';
include 'includes/header.php';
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
                    <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-church text-primary text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Chapel & Worship</h3>
                    <p class="text-gray-600 text-sm">Daily chapel services, weekly worship, and special liturgical celebrations throughout the church year.</p>
                </div>

                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="50">
                    <div class="w-14 h-14 bg-accent/20 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-book-reader text-accent text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Library & Resources</h3>
                    <p class="text-gray-600 text-sm">A growing collection of academic and theological resources to support your studies and research.</p>
                </div>

                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-bed text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Student Hostels</h3>
                    <p class="text-gray-600 text-sm">Comfortable and safe residential facilities for both male and female students on campus.</p>
                </div>

                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="150">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-futbol text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Sports & Recreation</h3>
                    <p class="text-gray-600 text-sm">Football, volleyball, basketball, and other recreational activities for holistic student development.</p>
                </div>

                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-music text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Choir & Music Ministry</h3>
                    <p class="text-gray-600 text-sm">Join our college choir and music groups that lead worship and represent SCLC at events.</p>
                </div>

                <div class="bg-gray-50 p-8 rounded-2xl hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="250">
                    <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-hands-helping text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-secondary mb-2">Community Outreach</h3>
                    <p class="text-gray-600 text-sm">Regular service projects and community engagement opportunities to live out your faith in action.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Campus Gallery -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-heading font-bold text-secondary text-center mb-12" data-aos="fade-up">
                Campus <span class="text-primary">Gallery</span>
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up">
                    <img src="/assets/images/campus-1.jpg" alt="Campus" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
                <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up" data-aos-delay="50">
                    <img src="/assets/images/campus-2.jpg" alt="Library" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
                <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up" data-aos-delay="100">
                    <img src="/assets/images/campus-3.jpg" alt="Chapel" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
                <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up" data-aos-delay="150">
                    <img src="/assets/images/campus-4.jpg" alt="Classrooms" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
                <div class="rounded-xl overflow-hidden h-64" data-aos="fade-up" data-aos-delay="200">
                    <img src="/assets/images/campus-5.jpg" alt="Student Life" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
                <div class="rounded-xl overflow-hidden h-64 bg-primary flex items-center justify-center" data-aos="fade-up" data-aos-delay="250">
                    <div class="text-center text-white p-6">
                        <i class="fas fa-camera text-3xl mb-3 text-accent"></i>
                        <p class="font-bold">Visit Campus</p>
                        <p class="text-sm text-gray-200 mt-1">Experience it in person</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-16 bg-primary">
        <div class="max-w-4xl mx-auto px-4 text-center" data-aos="fade-up">
            <h2 class="text-3xl font-heading font-bold text-white mb-4">Experience Campus Life</h2>
            <p class="text-gray-200 mb-8">Schedule a campus visit and see firsthand what makes SCLC special.</p>
            <a href="/contact" class="bg-accent hover:bg-accent-light text-secondary px-8 py-3.5 rounded-full font-bold transition inline-block">Schedule a Visit</a>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
