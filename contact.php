<?php
$currentPage = 'contact';
$pageTitle = 'Contact Us';
$pageDescription = 'Get in touch with Shinyanga Confessional Lutheran College. Visit our campus, call us, or send us a message.';
require_once 'config/database.php';

$formSuccess = '';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    try {
        $stmt = db()->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, type, ip_address) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([
            sanitize($_POST['name']),
            sanitize($_POST['email']),
            sanitize($_POST['phone'] ?? ''),
            sanitize($_POST['subject']),
            sanitize($_POST['message']),
            sanitize($_POST['type'] ?? 'general'),
            $_SERVER['REMOTE_ADDR'] ?? '',
        ]);
        $formSuccess = 'Your message has been sent successfully! We will get back to you soon.';
    } catch (Exception $e) {
        $formError = 'An error occurred. Please try again.';
    }
}

include 'includes/header.php';
?>

    <!-- Page Banner -->
    <section class="page-banner py-20">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="text-center">
                <p class="text-accent font-semibold uppercase tracking-wider text-sm mb-4">We'd Love to Hear From You</p>
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-white mb-4">Contact <span class="text-accent">Us</span></h1>
                <div class="flex items-center justify-center gap-2 text-gray-300 text-sm">
                    <a href="/" class="hover:text-accent transition">Home</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <span class="text-accent">Contact</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <div class="bg-gray-50 p-8 rounded-2xl text-center hover:shadow-lg transition" data-aos="fade-up">
                    <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                    </div>
                    <h3 class="font-bold text-secondary mb-2">Visit Us</h3>
                    <p class="text-gray-600 text-sm">Shinyanga Region<br>Tanzania, East Africa</p>
                </div>

                <div class="bg-gray-50 p-8 rounded-2xl text-center hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-2xl text-white"></i>
                    </div>
                    <h3 class="font-bold text-secondary mb-2">Call Us</h3>
                    <p class="text-gray-600 text-sm">+255 XXX XXX XXX<br>Mon - Fri: 8AM - 5PM</p>
                </div>

                <div class="bg-gray-50 p-8 rounded-2xl text-center hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-2xl text-white"></i>
                    </div>
                    <h3 class="font-bold text-secondary mb-2">Email Us</h3>
                    <p class="text-gray-600 text-sm">info@sclc.ac.tz<br>admissions@sclc.ac.tz</p>
                </div>
            </div>

            <!-- Contact Form & Map -->
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Form -->
                <div data-aos="fade-right">
                    <h2 class="text-3xl font-heading font-bold text-secondary mb-6">
                        Send Us a <span class="text-primary">Message</span>
                    </h2>
                    <?php if ($formSuccess): ?>
                    <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-6"><i class="fas fa-check-circle mr-2"></i><?php echo $formSuccess; ?></div>
                    <?php endif; ?>
                    <?php if ($formError): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6"><i class="fas fa-exclamation-circle mr-2"></i><?php echo $formError; ?></div>
                    <?php endif; ?>
                    <form class="space-y-5" id="contactForm" method="POST" action="/contact">
                        <input type="hidden" name="submit_contact" value="1">
                        <div class="grid md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-secondary mb-1">Your Name *</label>
                                <input type="text" name="name" required class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm" placeholder="Full name">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-secondary mb-1">Email *</label>
                                <input type="email" name="email" required class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm" placeholder="your@email.com">
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-secondary mb-1">Phone</label>
                                <input type="text" name="phone" class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm" placeholder="+255 XXX XXX XXX">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-secondary mb-1">Subject *</label>
                                <input type="text" name="subject" required class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm" placeholder="What is this about?">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary mb-1">Message *</label>
                            <textarea name="message" rows="5" required class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm" placeholder="Write your message here..."></textarea>
                        </div>
                        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-8 py-3.5 rounded-lg font-bold transition">
                            <i class="fas fa-paper-plane mr-2"></i> Send Message
                        </button>
                    </form>
                </div>

                <!-- Map Placeholder -->
                <div data-aos="fade-left">
                    <h2 class="text-3xl font-heading font-bold text-secondary mb-6">
                        Our <span class="text-primary">Location</span>
                    </h2>
                    <div class="bg-gray-100 rounded-2xl h-[400px] flex items-center justify-center overflow-hidden">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127644.68044824!2d33.3!3d-3.65!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x18d4c7e8e8e8e8e9%3A0x1!2sShinyanga%2C+Tanzania!5e0!3m2!1sen!2stz!4v1"
                            width="100%"
                            height="100%"
                            style="border:0; border-radius: 1rem;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <p class="text-sm text-gray-500 mt-4 text-center">
                        <i class="fas fa-info-circle mr-1"></i> Visit our campus to experience SCLC in person. Tours available Monday through Friday.
                    </p>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
