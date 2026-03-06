<?php
$adminPage = 'applications';
$pageTitle = 'Student Applications';
include __DIR__ . '/../includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'update_status' && $id) {
        $status = sanitize($_POST['status']);
        $notes = sanitize($_POST['review_notes'] ?? '');
        db()->prepare("UPDATE applications SET status = ?, review_notes = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?")->execute([$status, $notes, Auth::userId(), $id]);
        logActivity(Auth::userId(), 'application_review', "Updated application #$id status to $status");
        header("Location: applications?action=view&id=$id&success=" . urlencode('Status updated.')); exit;
    }

    if ($postAction === 'delete' && $id) {
        db()->prepare("DELETE FROM applications WHERE id = ?")->execute([$id]);
        header("Location: applications?success=Application+deleted."); exit;
    }
}

// Filter
$statusFilter = $_GET['status'] ?? '';
?>

<?php if ($action === 'list'): ?>
<!-- Filters -->
<div class="flex flex-wrap gap-2 mb-6">
    <a href="applications" class="px-3 py-1.5 rounded-lg text-sm <?php echo !$statusFilter ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50'; ?>">All</a>
    <?php foreach (['pending', 'under_review', 'accepted', 'rejected', 'enrolled'] as $s): ?>
    <a href="applications?status=<?php echo $s; ?>" class="px-3 py-1.5 rounded-lg text-sm <?php echo $statusFilter === $s ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50'; ?>">
        <?php echo ucwords(str_replace('_', ' ', $s)); ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">App #</th>
                    <th class="text-left px-5 py-3 font-semibold">Applicant</th>
                    <th class="text-left px-5 py-3 font-semibold">Program</th>
                    <th class="text-left px-5 py-3 font-semibold">Phone</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-left px-5 py-3 font-semibold">Date</th>
                    <th class="text-right px-5 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php
                $sql = "SELECT a.*, p.name as program_name FROM applications a LEFT JOIN programs p ON a.program_id = p.id";
                if ($statusFilter) $sql .= " WHERE a.status = " . db()->quote($statusFilter);
                $sql .= " ORDER BY a.created_at DESC";
                $apps = db()->query($sql)->fetchAll();
                foreach ($apps as $app):
                ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-xs text-primary"><?php echo sanitize($app['application_number']); ?></td>
                    <td class="px-5 py-3">
                        <p class="font-medium text-secondary"><?php echo sanitize($app['first_name'] . ' ' . $app['last_name']); ?></p>
                        <p class="text-xs text-gray-400"><?php echo sanitize($app['email']); ?></p>
                    </td>
                    <td class="px-5 py-3 text-gray-600"><?php echo sanitize($app['program_name'] ?? 'N/A'); ?></td>
                    <td class="px-5 py-3 text-gray-600"><?php echo sanitize($app['phone']); ?></td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full <?php
                            echo match($app['status']) {
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'under_review' => 'bg-blue-100 text-blue-700',
                                'accepted' => 'bg-green-100 text-green-700',
                                'conditionally_accepted' => 'bg-teal-100 text-teal-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                'enrolled' => 'bg-purple-100 text-purple-700',
                                default => 'bg-gray-100 text-gray-600'
                            };
                        ?>"><?php echo ucwords(str_replace('_', ' ', $app['status'])); ?></span>
                    </td>
                    <td class="px-5 py-3 text-gray-500 text-xs"><?php echo formatDate($app['created_at']); ?></td>
                    <td class="px-5 py-3 text-right">
                        <a href="applications?action=view&id=<?php echo $app['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-2"><i class="fas fa-eye"></i></a>
                        <form method="POST" action="applications?action=delete&id=<?php echo $app['id']; ?>" class="inline" onsubmit="return confirmDelete()">
                            <input type="hidden" name="action" value="delete">
                            <button class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($apps)): ?>
                <tr><td colspan="7" class="px-5 py-8 text-center text-gray-400">No applications found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'view' && $id): ?>
<?php
$stmt = db()->prepare("SELECT a.*, p.name as program_name FROM applications a LEFT JOIN programs p ON a.program_id = p.id WHERE a.id = ?");
$stmt->execute([$id]); $app = $stmt->fetch();
if (!$app) { header('Location: applications?error=Not found'); exit; }
?>
<a href="applications" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Application Details -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-secondary text-lg">Application #<?php echo sanitize($app['application_number']); ?></h3>
                <span class="text-xs px-3 py-1 rounded-full font-medium <?php
                    echo match($app['status']) {
                        'pending' => 'bg-yellow-100 text-yellow-700',
                        'accepted' => 'bg-green-100 text-green-700',
                        'rejected' => 'bg-red-100 text-red-700',
                        default => 'bg-gray-100 text-gray-600'
                    };
                ?>"><?php echo ucwords(str_replace('_', ' ', $app['status'])); ?></span>
            </div>

            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-400 mb-1">Full Name</p>
                    <p class="font-medium text-secondary"><?php echo sanitize($app['first_name'] . ' ' . ($app['middle_name'] ? $app['middle_name'] . ' ' : '') . $app['last_name']); ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Program</p>
                    <p class="font-medium text-secondary"><?php echo sanitize($app['program_name'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Email</p>
                    <p class="font-medium"><?php echo sanitize($app['email']); ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Phone</p>
                    <p class="font-medium"><?php echo sanitize($app['phone']); ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Gender</p>
                    <p class="font-medium capitalize"><?php echo sanitize($app['gender'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Date of Birth</p>
                    <p class="font-medium"><?php echo $app['date_of_birth'] ? formatDate($app['date_of_birth']) : 'N/A'; ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Education Level</p>
                    <p class="font-medium capitalize"><?php echo str_replace('_', ' ', $app['education_level'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">School / Institution</p>
                    <p class="font-medium"><?php echo sanitize($app['school_name'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Diocese</p>
                    <p class="font-medium"><?php echo sanitize($app['diocese'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Parish</p>
                    <p class="font-medium"><?php echo sanitize($app['parish'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Guardian</p>
                    <p class="font-medium"><?php echo sanitize($app['guardian_name'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Applied On</p>
                    <p class="font-medium"><?php echo formatDate($app['created_at'], 'M d, Y H:i'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Update -->
    <div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-bold text-secondary mb-4">Update Status</h3>
            <form method="POST" action="applications?action=view&id=<?php echo $id; ?>">
                <input type="hidden" name="action" value="update_status">
                <div class="mb-4">
                    <select name="status" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm">
                        <?php foreach (['pending','under_review','accepted','conditionally_accepted','rejected','waitlisted','enrolled','withdrawn'] as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo $app['status'] === $s ? 'selected' : ''; ?>><?php echo ucwords(str_replace('_', ' ', $s)); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-secondary mb-1">Review Notes</label>
                    <textarea name="review_notes" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm"><?php echo sanitize($app['review_notes'] ?? ''); ?></textarea>
                </div>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white py-2.5 rounded-lg font-medium transition">
                    <i class="fas fa-save mr-2"></i> Update Status
                </button>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
