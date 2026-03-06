<?php
$adminPage = 'dashboard';
$pageTitle = 'Dashboard';
include 'includes/header.php';

// Dashboard Stats
try {
    $stats = [
        'applications' => db()->query("SELECT COUNT(*) FROM applications")->fetchColumn(),
        'pending_apps' => db()->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'")->fetchColumn(),
        'programs' => db()->query("SELECT COUNT(*) FROM programs WHERE is_active = 1")->fetchColumn(),
        'news' => db()->query("SELECT COUNT(*) FROM news WHERE status = 'published'")->fetchColumn(),
        'staff' => db()->query("SELECT COUNT(*) FROM staff WHERE is_active = 1")->fetchColumn(),
        'messages' => db()->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'")->fetchColumn(),
        'events' => db()->query("SELECT COUNT(*) FROM events WHERE start_date >= CURDATE()")->fetchColumn(),
        'subscribers' => db()->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE is_active = 1")->fetchColumn(),
    ];
} catch (Exception $e) {
    $stats = array_fill_keys(['applications', 'pending_apps', 'programs', 'news', 'staff', 'messages', 'events', 'subscribers'], 0);
}

// Recent Applications
try {
    $recentApps = db()->query("SELECT a.*, p.name as program_name FROM applications a LEFT JOIN programs p ON a.program_id = p.id ORDER BY a.created_at DESC LIMIT 5")->fetchAll();
} catch (Exception $e) {
    $recentApps = [];
}

// Recent Messages
try {
    $recentMessages = db()->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
} catch (Exception $e) {
    $recentMessages = [];
}
?>

<!-- Welcome Banner -->
<div class="bg-gradient-to-r from-primary to-primary-dark rounded-2xl p-6 lg:p-8 text-white mb-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold mb-1">Welcome back, <?php echo sanitize($_SESSION['admin_name'] ?? 'Admin'); ?>!</h1>
            <p class="text-gray-200 text-sm">Here's what's happening at SCLC today — <?php echo date('l, F j, Y'); ?></p>
        </div>
        <a href="/admin/pages/applications" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg text-sm font-medium transition">
            <i class="fas fa-file-signature mr-2"></i> View Applications
        </a>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                <i class="fas fa-file-signature text-primary"></i>
            </div>
            <?php if ($stats['pending_apps'] > 0): ?>
            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full"><?php echo $stats['pending_apps']; ?> pending</span>
            <?php endif; ?>
        </div>
        <p class="text-2xl font-bold text-secondary"><?php echo $stats['applications']; ?></p>
        <p class="text-sm text-gray-500">Total Applications</p>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-accent/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-graduation-cap text-accent"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-secondary"><?php echo $stats['programs']; ?></p>
        <p class="text-sm text-gray-500">Active Programs</p>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-newspaper text-green-600"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-secondary"><?php echo $stats['news']; ?></p>
        <p class="text-sm text-gray-500">Published News</p>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md transition">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-envelope text-blue-600"></i>
            </div>
            <?php if ($stats['messages'] > 0): ?>
            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full"><?php echo $stats['messages']; ?> new</span>
            <?php endif; ?>
        </div>
        <p class="text-2xl font-bold text-secondary"><?php echo $stats['messages']; ?></p>
        <p class="text-sm text-gray-500">Unread Messages</p>
    </div>
</div>

<!-- Quick Actions & Tables -->
<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Applications -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-5 border-b flex items-center justify-between">
            <h3 class="font-bold text-secondary"><i class="fas fa-file-signature mr-2 text-primary"></i>Recent Applications</h3>
            <a href="/admin/pages/applications" class="text-sm text-primary hover:underline">View All</a>
        </div>
        <div class="p-5">
            <?php if (empty($recentApps)): ?>
            <p class="text-gray-400 text-sm text-center py-4">No applications yet.</p>
            <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($recentApps as $app): ?>
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <p class="font-medium text-secondary text-sm"><?php echo sanitize($app['first_name'] . ' ' . $app['last_name']); ?></p>
                        <p class="text-xs text-gray-400"><?php echo sanitize($app['program_name'] ?? 'N/A'); ?></p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full <?php
                        echo match($app['status']) {
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'accepted' => 'bg-green-100 text-green-700',
                            'rejected' => 'bg-red-100 text-red-700',
                            'under_review' => 'bg-blue-100 text-blue-700',
                            default => 'bg-gray-100 text-gray-700'
                        };
                    ?>"><?php echo ucfirst(str_replace('_', ' ', $app['status'])); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-5 border-b flex items-center justify-between">
            <h3 class="font-bold text-secondary"><i class="fas fa-envelope mr-2 text-blue-600"></i>Recent Messages</h3>
            <a href="/admin/pages/messages" class="text-sm text-primary hover:underline">View All</a>
        </div>
        <div class="p-5">
            <?php if (empty($recentMessages)): ?>
            <p class="text-gray-400 text-sm text-center py-4">No messages yet.</p>
            <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($recentMessages as $msg): ?>
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div class="min-w-0 flex-1">
                        <p class="font-medium text-secondary text-sm truncate"><?php echo sanitize($msg['name']); ?> — <?php echo sanitize($msg['subject']); ?></p>
                        <p class="text-xs text-gray-400"><?php echo formatDate($msg['created_at']); ?></p>
                    </div>
                    <span class="ml-3 text-xs px-2 py-1 rounded-full <?php echo $msg['status'] === 'unread' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600'; ?>">
                        <?php echo ucfirst($msg['status']); ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-bold text-secondary mb-4"><i class="fas fa-bolt mr-2 text-accent"></i>Quick Actions</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
        <a href="/admin/pages/news?action=add" class="flex flex-col items-center gap-2 p-4 rounded-lg hover:bg-gray-50 transition text-center">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center"><i class="fas fa-plus text-green-600"></i></div>
            <span class="text-xs font-medium text-gray-600">Add News</span>
        </a>
        <a href="/admin/pages/events?action=add" class="flex flex-col items-center gap-2 p-4 rounded-lg hover:bg-gray-50 transition text-center">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center"><i class="fas fa-calendar-plus text-blue-600"></i></div>
            <span class="text-xs font-medium text-gray-600">Add Event</span>
        </a>
        <a href="/admin/pages/programs?action=add" class="flex flex-col items-center gap-2 p-4 rounded-lg hover:bg-gray-50 transition text-center">
            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center"><i class="fas fa-graduation-cap text-purple-600"></i></div>
            <span class="text-xs font-medium text-gray-600">Add Program</span>
        </a>
        <a href="/admin/pages/staff?action=add" class="flex flex-col items-center gap-2 p-4 rounded-lg hover:bg-gray-50 transition text-center">
            <div class="w-10 h-10 bg-accent/20 rounded-lg flex items-center justify-center"><i class="fas fa-user-plus text-accent"></i></div>
            <span class="text-xs font-medium text-gray-600">Add Staff</span>
        </a>
        <a href="/admin/pages/gallery?action=add" class="flex flex-col items-center gap-2 p-4 rounded-lg hover:bg-gray-50 transition text-center">
            <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center"><i class="fas fa-camera text-pink-600"></i></div>
            <span class="text-xs font-medium text-gray-600">Add Photo</span>
        </a>
        <a href="/admin/pages/settings" class="flex flex-col items-center gap-2 p-4 rounded-lg hover:bg-gray-50 transition text-center">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center"><i class="fas fa-cog text-gray-600"></i></div>
            <span class="text-xs font-medium text-gray-600">Settings</span>
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
