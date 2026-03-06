<!-- Admin Sidebar -->
<aside class="fixed top-0 left-0 w-64 h-full bg-secondary text-gray-300 z-40 transition-transform -translate-x-full lg:translate-x-0" id="sidebar">
    <!-- Logo -->
    <div class="p-5 border-b border-white/10">
        <a href="/admin/" class="flex items-center gap-3">
            <img src="/assets/images/logo.png" alt="SCLC" class="h-10 w-10 bg-white rounded-full p-1">
            <div>
                <h2 class="text-white font-bold text-lg leading-tight">SCLC</h2>
                <p class="text-xs text-gray-400">Admin Panel</p>
            </div>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="p-4 overflow-y-auto h-[calc(100vh-140px)]">
        <p class="text-xs text-gray-500 uppercase tracking-wider mb-3 px-3">Main</p>

        <a href="/admin/" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'dashboard' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-tachometer-alt w-5 text-center"></i>
            <span>Dashboard</span>
        </a>

        <p class="text-xs text-gray-500 uppercase tracking-wider mt-5 mb-3 px-3">Content</p>

        <a href="/admin/pages/sliders" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'sliders' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-images w-5 text-center"></i>
            <span>Hero Sliders</span>
        </a>

        <a href="/admin/pages/news" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'news' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-newspaper w-5 text-center"></i>
            <span>News & Articles</span>
        </a>

        <a href="/admin/pages/events" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'events' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-calendar-alt w-5 text-center"></i>
            <span>Events</span>
        </a>

        <a href="/admin/pages/page-content" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'pages' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-file-alt w-5 text-center"></i>
            <span>Pages</span>
        </a>

        <a href="/admin/pages/gallery" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'gallery' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-photo-video w-5 text-center"></i>
            <span>Gallery</span>
        </a>

        <p class="text-xs text-gray-500 uppercase tracking-wider mt-5 mb-3 px-3">Academics</p>

        <a href="/admin/pages/departments" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'departments' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-building w-5 text-center"></i>
            <span>Departments</span>
        </a>

        <a href="/admin/pages/programs" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'programs' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-graduation-cap w-5 text-center"></i>
            <span>Programs</span>
        </a>

        <a href="/admin/pages/staff" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'staff' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-users w-5 text-center"></i>
            <span>Staff & Faculty</span>
        </a>

        <a href="/admin/pages/fees" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'fees' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-money-bill-wave w-5 text-center"></i>
            <span>Fee Structures</span>
        </a>

        <a href="/admin/pages/academic-calendar" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'academic-calendar' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-calendar-check w-5 text-center"></i>
            <span>Academic Calendar</span>
        </a>

        <p class="text-xs text-gray-500 uppercase tracking-wider mt-5 mb-3 px-3">Admissions</p>

        <a href="/admin/pages/applications" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'applications' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-file-signature w-5 text-center"></i>
            <span>Applications</span>
            <?php
            try {
                $pendingCount = db()->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'")->fetchColumn();
                if ($pendingCount > 0): ?>
                <span class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full"><?php echo $pendingCount; ?></span>
            <?php endif; } catch(Exception $e) {} ?>
        </a>

        <a href="/admin/pages/messages" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'messages' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-envelope w-5 text-center"></i>
            <span>Messages</span>
            <?php
            try {
                $unreadCount = db()->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'")->fetchColumn();
                if ($unreadCount > 0): ?>
                <span class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full"><?php echo $unreadCount; ?></span>
            <?php endif; } catch(Exception $e) {} ?>
        </a>

        <p class="text-xs text-gray-500 uppercase tracking-wider mt-5 mb-3 px-3">Resources</p>

        <a href="/admin/pages/faq" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'faq' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-question-circle w-5 text-center"></i>
            <span>FAQ</span>
        </a>

        <a href="/admin/pages/downloads-manager" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'downloads' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-download w-5 text-center"></i>
            <span>Downloads</span>
        </a>

        <a href="/admin/pages/testimonials" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'testimonials' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-quote-left w-5 text-center"></i>
            <span>Testimonials</span>
        </a>

        <a href="/admin/pages/partners" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'partners' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-handshake w-5 text-center"></i>
            <span>Partners</span>
        </a>

        <p class="text-xs text-gray-500 uppercase tracking-wider mt-5 mb-3 px-3">Settings</p>

        <a href="/admin/pages/settings" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'settings' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-cog w-5 text-center"></i>
            <span>Site Settings</span>
        </a>

        <a href="/admin/pages/newsletter" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'newsletter' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-envelope-open-text w-5 text-center"></i>
            <span>Newsletter</span>
        </a>

        <?php if (Auth::hasRole(['super_admin', 'admin'])): ?>
        <a href="/admin/pages/users" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 hover:bg-white/10 transition <?php echo ($adminPage ?? '') === 'users' ? 'bg-primary text-white' : ''; ?>">
            <i class="fas fa-user-shield w-5 text-center"></i>
            <span>Admin Users</span>
        </a>
        <?php endif; ?>
    </nav>

    <!-- User Info -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-white/10 bg-secondary">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-primary rounded-full flex items-center justify-center text-white font-bold text-sm">
                <?php echo strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)); ?>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-sm font-medium truncate"><?php echo sanitize($_SESSION['admin_name'] ?? 'Admin'); ?></p>
                <p class="text-xs text-gray-400 capitalize"><?php echo str_replace('_', ' ', $_SESSION['admin_role'] ?? ''); ?></p>
            </div>
            <a href="/admin/logout" class="text-gray-400 hover:text-red-400 transition" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</aside>
