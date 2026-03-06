<?php
require_once __DIR__ . '/../../config/auth.php';
Auth::requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?>SCLC Admin</title>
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
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .alert { animation: slideIn 0.3s ease; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .modal-overlay { background: rgba(0,0,0,0.5); }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

<?php include __DIR__ . '/sidebar.php'; ?>

<!-- Main Content Wrapper -->
<div class="lg:ml-64 min-h-screen">
    <!-- Top Bar -->
    <header class="bg-white shadow-sm sticky top-0 z-30 px-4 lg:px-8 py-3 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <button class="lg:hidden text-gray-600 text-xl" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')">
                <i class="fas fa-bars"></i>
            </button>
            <h2 class="text-lg font-bold text-secondary"><?php echo $pageTitle ?? 'Dashboard'; ?></h2>
        </div>
        <div class="flex items-center gap-4">
            <a href="/" target="_blank" class="text-sm text-gray-500 hover:text-primary transition hidden sm:inline-flex items-center gap-1">
                <i class="fas fa-external-link-alt"></i> View Site
            </a>
            <a href="/admin/logout" class="text-sm text-gray-500 hover:text-red-500 transition">
                <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </a>
        </div>
    </header>

    <!-- Page Content -->
    <main class="p-4 lg:p-8">

    <?php if (isset($_GET['success'])): ?>
    <div class="alert bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm flex items-center justify-between">
        <span><i class="fas fa-check-circle mr-2"></i><?php echo sanitize($_GET['success']); ?></span>
        <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700"><i class="fas fa-times"></i></button>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
    <div class="alert bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm flex items-center justify-between">
        <span><i class="fas fa-exclamation-circle mr-2"></i><?php echo sanitize($_GET['error']); ?></span>
        <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700"><i class="fas fa-times"></i></button>
    </div>
    <?php endif; ?>
