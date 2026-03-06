<?php
$currentPage = 'programs';
$pageTitle = 'Academic Programs';
$pageDescription = 'Explore our diverse academic programs in Theology, Education, Business, Technology, and Community Development at SCLC.';
include 'includes/header.php';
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

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Theology -->
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group" data-aos="fade-up">
                    <div class="h-48 bg-primary/10 flex items-center justify-center">
                        <i class="fas fa-cross text-6xl text-primary/30 group-hover:text-primary/50 transition"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-heading font-bold text-secondary mb-2">Theology & Religious Studies</h3>
                        <p class="text-gray-600 text-sm mb-4">Prepare for pastoral ministry, Christian education, evangelism, and theological scholarship.</p>
                        <ul class="space-y-2 text-sm text-gray-600 mb-4">
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Diploma in Theology</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Certificate in Pastoral Ministry</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Certificate in Christian Education</li>
                        </ul>
                        <span class="text-primary font-semibold text-sm">Duration: 2-3 Years</span>
                    </div>
                </div>

                <!-- Education -->
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group" data-aos="fade-up" data-aos-delay="100">
                    <div class="h-48 bg-accent/10 flex items-center justify-center">
                        <i class="fas fa-chalkboard-teacher text-6xl text-accent/30 group-hover:text-accent/50 transition"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-heading font-bold text-secondary mb-2">Education & Teaching</h3>
                        <p class="text-gray-600 text-sm mb-4">Train to become an excellent teacher who shapes minds and hearts with integrity.</p>
                        <ul class="space-y-2 text-sm text-gray-600 mb-4">
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Diploma in Education</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Certificate in Early Childhood Ed.</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Certificate in Special Needs Ed.</li>
                        </ul>
                        <span class="text-primary font-semibold text-sm">Duration: 2-3 Years</span>
                    </div>
                </div>

                <!-- Business -->
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group" data-aos="fade-up" data-aos-delay="200">
                    <div class="h-48 bg-green-50 flex items-center justify-center">
                        <i class="fas fa-briefcase text-6xl text-green-300 group-hover:text-green-400 transition"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-heading font-bold text-secondary mb-2">Business & Management</h3>
                        <p class="text-gray-600 text-sm mb-4">Develop business skills grounded in ethical leadership and Christian stewardship.</p>
                        <ul class="space-y-2 text-sm text-gray-600 mb-4">
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Diploma in Business Administration</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Certificate in Accounting</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Certificate in Entrepreneurship</li>
                        </ul>
                        <span class="text-primary font-semibold text-sm">Duration: 2-3 Years</span>
                    </div>
                </div>

                <!-- IT -->
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group" data-aos="fade-up">
                    <div class="h-48 bg-blue-50 flex items-center justify-center">
                        <i class="fas fa-laptop-code text-6xl text-blue-300 group-hover:text-blue-400 transition"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-heading font-bold text-secondary mb-2">Information Technology</h3>
                        <p class="text-gray-600 text-sm mb-4">Master modern technology and digital skills for an ever-evolving world.</p>
                        <ul class="space-y-2 text-sm text-gray-600 mb-4">
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Diploma in Information Technology</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Certificate in Computer Science</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Certificate in Data Management</li>
                        </ul>
                        <span class="text-primary font-semibold text-sm">Duration: 2-3 Years</span>
                    </div>
                </div>

                <!-- Community Development -->
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition group" data-aos="fade-up" data-aos-delay="100">
                    <div class="h-48 bg-purple-50 flex items-center justify-center">
                        <i class="fas fa-users text-6xl text-purple-300 group-hover:text-purple-400 transition"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-heading font-bold text-secondary mb-2">Community Development</h3>
                        <p class="text-gray-600 text-sm mb-4">Champion social transformation through community empowerment and sustainable solutions.</p>
                        <ul class="space-y-2 text-sm text-gray-600 mb-4">
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Diploma in Community Development</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Certificate in Social Work</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-500 text-xs"></i> Certificate in NGO Management</li>
                        </ul>
                        <span class="text-primary font-semibold text-sm">Duration: 2-3 Years</span>
                    </div>
                </div>

                <!-- Short Courses -->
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
        </div>
    </section>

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
