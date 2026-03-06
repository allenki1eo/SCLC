<?php
$currentPage = '';
if (!headers_sent()) {
    header('HTTP/1.0 404 Not Found');
}
include 'includes/header.php';
?>

<section class="py-24 text-center min-h-[60vh] flex items-center justify-center">
    <div class="max-w-xl mx-auto px-4">
        <div class="text-8xl font-bold text-[#7B1113] mb-4">404</div>
        <h1 class="text-3xl font-bold text-[#1A1A2E] mb-4">Page Not Found</h1>
        <p class="text-gray-500 mb-8">The page you're looking for doesn't exist or has been moved. Let's get you back on track.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/" class="bg-[#7B1113] hover:bg-[#5A0C0E] text-white px-8 py-3 rounded-xl font-bold transition">
                <i class="fas fa-home mr-2"></i> Go Home
            </a>
            <a href="/contact" class="bg-gray-100 hover:bg-gray-200 text-[#1A1A2E] px-8 py-3 rounded-xl font-bold transition">
                <i class="fas fa-envelope mr-2"></i> Contact Us
            </a>
        </div>
        <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <a href="/about" class="p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition text-gray-600 hover:text-[#7B1113]"><i class="fas fa-info-circle mr-1"></i> About</a>
            <a href="/programs" class="p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition text-gray-600 hover:text-[#7B1113]"><i class="fas fa-graduation-cap mr-1"></i> Programs</a>
            <a href="/admission" class="p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition text-gray-600 hover:text-[#7B1113]"><i class="fas fa-file-alt mr-1"></i> Admission</a>
            <a href="/news" class="p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition text-gray-600 hover:text-[#7B1113]"><i class="fas fa-newspaper mr-1"></i> News</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
