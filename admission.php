<?php
$currentPage = 'admission';
$pageTitle = 'Admissions';
$pageDescription = 'Apply to Shinyanga Confessional Lutheran College. Learn about requirements, fees, and the application process.';
require_once 'config/database.php';

$formSuccess = '';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_application'])) {
    try {
        $appNumber = generateApplicationNumber();
        $stmt = db()->prepare("INSERT INTO applications (application_number, program_id, first_name, middle_name, last_name, email, phone, gender, date_of_birth, education_level, school_name, guardian_name, guardian_phone, address, diocese, parish, source, ip_address, academic_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $appNumber,
            !empty($_POST['program_id']) ? (int)$_POST['program_id'] : null,
            sanitize($_POST['first_name']),
            sanitize($_POST['middle_name'] ?? ''),
            sanitize($_POST['last_name']),
            sanitize($_POST['email']),
            sanitize($_POST['phone']),
            sanitize($_POST['gender'] ?? ''),
            !empty($_POST['date_of_birth']) ? $_POST['date_of_birth'] : null,
            sanitize($_POST['education_level'] ?? ''),
            sanitize($_POST['school_name'] ?? ''),
            sanitize($_POST['guardian_name'] ?? ''),
            sanitize($_POST['guardian_phone'] ?? ''),
            sanitize($_POST['address'] ?? ''),
            sanitize($_POST['diocese'] ?? 'SELVD'),
            sanitize($_POST['parish'] ?? ''),
            'website',
            $_SERVER['REMOTE_ADDR'] ?? '',
            getSetting('current_academic_year', date('Y').'/'.((int)date('Y')+1)),
        ]);
        $formSuccess = "Application submitted successfully! Your application number is <strong>$appNumber</strong>. Please save this number for future reference.";
    } catch (Exception $e) {
        $formError = 'An error occurred. Please try again or contact admissions directly.';
    }
}

// Fetch programs for dropdown
try {
    $programs = db()->query("SELECT id, name, level FROM programs WHERE is_active = 1 ORDER BY name")->fetchAll();
} catch (Exception $e) {
    $programs = [];
}

include 'includes/header.php';
?>

    <!-- Page Banner -->
    <section class="page-banner py-20">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="text-center">
                <p class="text-accent font-semibold uppercase tracking-wider text-sm mb-4">Start Your Journey</p>
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-white mb-4">Apply for <span class="text-accent">Admission</span></h1>
                <div class="flex items-center justify-center gap-2 text-gray-300 text-sm">
                    <a href="/" class="hover:text-accent transition">Home</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <span class="text-accent">Admission</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Admission Steps -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-secondary mb-4">
                    How to <span class="text-primary">Apply</span>
                </h2>
                <p class="text-gray-600">Follow these simple steps to begin your journey at SCLC.</p>
            </div>

            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center" data-aos="fade-up">
                    <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">1</div>
                    <h3 class="font-bold text-secondary mb-2">Choose Program</h3>
                    <p class="text-gray-600 text-sm">Browse our programs and select the one that fits your calling and career goals.</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">2</div>
                    <h3 class="font-bold text-secondary mb-2">Prepare Documents</h3>
                    <p class="text-gray-600 text-sm">Gather your academic transcripts, certificates, and recommendation letters.</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">3</div>
                    <h3 class="font-bold text-secondary mb-2">Submit Application</h3>
                    <p class="text-gray-600 text-sm">Fill out the application form below or visit our campus admissions office.</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-accent text-secondary rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">4</div>
                    <h3 class="font-bold text-secondary mb-2">Get Admitted</h3>
                    <p class="text-gray-600 text-sm">Receive your admission letter and begin your journey at SCLC!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Requirements -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Requirements -->
                <div data-aos="fade-right">
                    <h2 class="text-3xl font-heading font-bold text-secondary mb-8">
                        Admission <span class="text-primary">Requirements</span>
                    </h2>

                    <div class="space-y-6">
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                            <h3 class="font-bold text-secondary mb-3 flex items-center gap-2">
                                <i class="fas fa-graduation-cap text-primary"></i> Diploma Programs
                            </h3>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li class="flex items-start gap-2"><i class="fas fa-check text-green-500 mt-1 text-xs"></i> Form IV Certificate with at least 3 passes</li>
                                <li class="flex items-start gap-2"><i class="fas fa-check text-green-500 mt-1 text-xs"></i> Form VI Certificate (advantageous)</li>
                                <li class="flex items-start gap-2"><i class="fas fa-check text-green-500 mt-1 text-xs"></i> Letter of recommendation from church leader</li>
                                <li class="flex items-start gap-2"><i class="fas fa-check text-green-500 mt-1 text-xs"></i> Birth certificate copy</li>
                            </ul>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                            <h3 class="font-bold text-secondary mb-3 flex items-center gap-2">
                                <i class="fas fa-certificate text-accent"></i> Certificate Programs
                            </h3>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li class="flex items-start gap-2"><i class="fas fa-check text-green-500 mt-1 text-xs"></i> Form IV Certificate</li>
                                <li class="flex items-start gap-2"><i class="fas fa-check text-green-500 mt-1 text-xs"></i> Letter of recommendation</li>
                                <li class="flex items-start gap-2"><i class="fas fa-check text-green-500 mt-1 text-xs"></i> Birth certificate copy</li>
                                <li class="flex items-start gap-2"><i class="fas fa-check text-green-500 mt-1 text-xs"></i> 2 passport-size photos</li>
                            </ul>
                        </div>

                        <div class="bg-primary/5 p-6 rounded-xl border border-primary/20">
                            <h3 class="font-bold text-primary mb-2">
                                <i class="fas fa-info-circle mr-2"></i> Important Note
                            </h3>
                            <p class="text-gray-600 text-sm">
                                For Theology programs, a letter from your local parish pastor and district church leadership
                                is required. Mature-age entry may also be considered for candidates with relevant ministry experience.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Application Form -->
                <div data-aos="fade-left">
                    <h2 class="text-3xl font-heading font-bold text-secondary mb-8">
                        Application <span class="text-primary">Form</span>
                    </h2>

                    <?php if ($formSuccess): ?>
                    <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-6"><i class="fas fa-check-circle mr-2"></i><?php echo $formSuccess; ?></div>
                    <?php endif; ?>
                    <?php if ($formError): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6"><i class="fas fa-exclamation-circle mr-2"></i><?php echo $formError; ?></div>
                    <?php endif; ?>
                    <form class="bg-white p-8 rounded-2xl shadow-lg space-y-5" id="admissionForm" method="POST" action="/admission">
                        <div class="grid md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-secondary mb-1">First Name *</label>
                                <input type="text" required class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm" placeholder="Enter first name">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-secondary mb-1">Last Name *</label>
                                <input type="text" required class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm" placeholder="Enter last name">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-secondary mb-1">Email Address *</label>
                            <input type="email" required class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm" placeholder="your@email.com">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-secondary mb-1">Phone Number *</label>
                            <input type="tel" required class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm" placeholder="+255 XXX XXX XXX">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-secondary mb-1">Program of Interest *</label>
                            <select required class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm">
                                <option value="">-- Select Program --</option>
                                <option>Diploma in Theology</option>
                                <option>Diploma in Education</option>
                                <option>Diploma in Business Administration</option>
                                <option>Diploma in Information Technology</option>
                                <option>Diploma in Community Development</option>
                                <option>Certificate in Pastoral Ministry</option>
                                <option>Certificate in Accounting</option>
                                <option>Certificate in Computer Science</option>
                                <option>Other (specify in message)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-secondary mb-1">Previous Education Level</label>
                            <select class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm">
                                <option value="">-- Select Level --</option>
                                <option>Form IV (O-Level)</option>
                                <option>Form VI (A-Level)</option>
                                <option>Certificate</option>
                                <option>Diploma</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-secondary mb-1">Additional Message</label>
                            <textarea rows="3" class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm" placeholder="Any additional information..."></textarea>
                        </div>

                        <input type="hidden" name="submit_application" value="1">
                        <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white py-3.5 rounded-lg font-bold transition">
                            <i class="fas fa-paper-plane mr-2"></i> Submit Application
                        </button>

                        <p class="text-xs text-gray-500 text-center">
                            By submitting this form, you agree to be contacted by our admissions team.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
