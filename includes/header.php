<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?>Shinyanga Confessional Lutheran College</title>
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : 'Shinyanga Confessional Lutheran College (SCLC) - A Christ-centered institution of higher learning. ELCT-SELVD. Est. 2024.'; ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#7B1113',
                        'primary-dark': '#5A0C0E',
                        'primary-light': '#9B2325',
                        secondary: '#1A1A2E',
                        accent: '#D4A843',
                        'accent-light': '#E8C96A',
                    },
                    fontFamily: {
                        heading: ['Georgia', 'serif'],
                        body: ['system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="font-body text-gray-800 bg-white">

    <!-- Top Bar -->
    <div class="bg-primary text-white text-sm py-2 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <span><i class="fas fa-phone mr-2"></i>+255 XXX XXX XXX</span>
                <span><i class="fas fa-envelope mr-2"></i>info@sclc.ac.tz</span>
                <span><i class="fas fa-map-marker-alt mr-2"></i>Shinyanga, Tanzania</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-accent transition"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-accent transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-accent transition"><i class="fab fa-youtube"></i></a>
                <a href="#" class="hover:text-accent transition"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50" id="navbar">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3">
                    <img src="/assets/images/logo.png" alt="SCLC Logo" class="h-14 w-14 object-contain">
                    <div class="hidden sm:block">
                        <h1 class="text-primary font-heading font-bold text-lg leading-tight">Shinyanga Confessional</h1>
                        <p class="text-primary text-xs font-semibold tracking-wide">Lutheran College</p>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center gap-8">
                    <a href="/" class="nav-link text-gray-700 hover:text-primary font-medium transition <?php echo $currentPage === 'home' ? 'text-primary border-b-2 border-primary' : ''; ?>">Home</a>
                    <a href="/about" class="nav-link text-gray-700 hover:text-primary font-medium transition <?php echo $currentPage === 'about' ? 'text-primary border-b-2 border-primary' : ''; ?>">About</a>
                    <a href="/programs" class="nav-link text-gray-700 hover:text-primary font-medium transition <?php echo $currentPage === 'programs' ? 'text-primary border-b-2 border-primary' : ''; ?>">Programs</a>
                    <a href="/campus" class="nav-link text-gray-700 hover:text-primary font-medium transition <?php echo $currentPage === 'campus' ? 'text-primary border-b-2 border-primary' : ''; ?>">Campus</a>
                    <a href="/news" class="nav-link text-gray-700 hover:text-primary font-medium transition <?php echo $currentPage === 'news' ? 'text-primary border-b-2 border-primary' : ''; ?>">News</a>
                    <a href="/contact" class="nav-link text-gray-700 hover:text-primary font-medium transition <?php echo $currentPage === 'contact' ? 'text-primary border-b-2 border-primary' : ''; ?>">Contact</a>
                    <a href="/admission" class="bg-primary hover:bg-primary-dark text-white px-6 py-2.5 rounded-full font-medium transition transform hover:scale-105 shadow-lg">
                        <i class="fas fa-graduation-cap mr-2"></i>Apply Now
                    </a>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="lg:hidden text-gray-700 text-2xl" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="lg:hidden hidden bg-white border-t shadow-lg" id="mobileMenu">
            <div class="px-4 py-4 space-y-3">
                <a href="/" class="block py-2 px-4 rounded hover:bg-gray-100 text-gray-700 font-medium">Home</a>
                <a href="/about" class="block py-2 px-4 rounded hover:bg-gray-100 text-gray-700 font-medium">About</a>
                <a href="/programs" class="block py-2 px-4 rounded hover:bg-gray-100 text-gray-700 font-medium">Programs</a>
                <a href="/campus" class="block py-2 px-4 rounded hover:bg-gray-100 text-gray-700 font-medium">Campus</a>
                <a href="/news" class="block py-2 px-4 rounded hover:bg-gray-100 text-gray-700 font-medium">News</a>
                <a href="/contact" class="block py-2 px-4 rounded hover:bg-gray-100 text-gray-700 font-medium">Contact</a>
                <a href="/admission" class="block py-2 px-4 bg-primary text-white rounded-lg text-center font-medium">Apply Now</a>
            </div>
        </div>
    </nav>
