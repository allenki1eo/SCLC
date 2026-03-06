<?php
$adminPage = 'messages';
$pageTitle = 'Contact Messages';
include __DIR__ . '/../includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'reply' && $id) {
        $reply = sanitize($_POST['reply']);
        db()->prepare("UPDATE contact_messages SET reply = ?, replied_by = ?, replied_at = NOW(), status = 'replied' WHERE id = ?")->execute([$reply, Auth::userId(), $id]);
        header("Location: messages?action=view&id=$id&success=Reply+saved."); exit;
    }

    if ($postAction === 'update_status' && $id) {
        $status = sanitize($_POST['status']);
        db()->prepare("UPDATE contact_messages SET status = ? WHERE id = ?")->execute([$status, $id]);
        header("Location: messages?success=Status+updated."); exit;
    }

    if ($postAction === 'delete' && $id) {
        db()->prepare("DELETE FROM contact_messages WHERE id = ?")->execute([$id]);
        header("Location: messages?success=Message+deleted."); exit;
    }
}

$statusFilter = $_GET['status'] ?? '';
?>

<?php if ($action === 'list'): ?>
<div class="flex flex-wrap gap-2 mb-6">
    <a href="messages" class="px-3 py-1.5 rounded-lg text-sm <?php echo !$statusFilter ? 'bg-primary text-white' : 'bg-white text-gray-600'; ?>">All</a>
    <?php foreach (['unread','read','replied','archived'] as $s): ?>
    <a href="messages?status=<?php echo $s; ?>" class="px-3 py-1.5 rounded-lg text-sm <?php echo $statusFilter === $s ? 'bg-primary text-white' : 'bg-white text-gray-600'; ?>"><?php echo ucfirst($s); ?></a>
    <?php endforeach; ?>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">From</th>
                    <th class="text-left px-5 py-3 font-semibold">Subject</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-left px-5 py-3 font-semibold">Date</th>
                    <th class="text-right px-5 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php
                $sql = "SELECT * FROM contact_messages";
                if ($statusFilter) $sql .= " WHERE status = " . db()->quote($statusFilter);
                $sql .= " ORDER BY created_at DESC";
                $msgs = db()->query($sql)->fetchAll();
                foreach ($msgs as $msg):
                ?>
                <tr class="hover:bg-gray-50 <?php echo $msg['status'] === 'unread' ? 'font-semibold bg-blue-50/50' : ''; ?>">
                    <td class="px-5 py-3">
                        <p class="text-secondary"><?php echo sanitize($msg['name']); ?></p>
                        <p class="text-xs text-gray-400 font-normal"><?php echo sanitize($msg['email']); ?></p>
                    </td>
                    <td class="px-5 py-3 text-gray-600"><?php echo sanitize(truncateText($msg['subject'], 50)); ?></td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full font-normal <?php
                            echo match($msg['status']) { 'unread' => 'bg-red-100 text-red-600', 'read' => 'bg-blue-100 text-blue-600', 'replied' => 'bg-green-100 text-green-600', 'archived' => 'bg-gray-100 text-gray-600', default => '' };
                        ?>"><?php echo ucfirst($msg['status']); ?></span>
                    </td>
                    <td class="px-5 py-3 text-gray-500 font-normal"><?php echo formatDate($msg['created_at']); ?></td>
                    <td class="px-5 py-3 text-right">
                        <a href="messages?action=view&id=<?php echo $msg['id']; ?>" class="text-blue-600 mr-2"><i class="fas fa-eye"></i></a>
                        <form method="POST" action="messages?action=delete&id=<?php echo $msg['id']; ?>" class="inline" onsubmit="return confirmDelete()">
                            <input type="hidden" name="action" value="delete">
                            <button class="text-red-500"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($msgs)): ?>
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">No messages.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'view' && $id): ?>
<?php
$msg = db()->prepare("SELECT * FROM contact_messages WHERE id = ?"); $msg->execute([$id]); $msg = $msg->fetch();
if (!$msg) { header('Location: messages?error=Not found'); exit; }
// Mark as read
if ($msg['status'] === 'unread') {
    db()->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?")->execute([$id]);
}
?>
<a href="messages" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-secondary text-lg"><?php echo sanitize($msg['subject']); ?></h3>
            <span class="text-xs text-gray-400"><?php echo formatDate($msg['created_at'], 'M d, Y H:i'); ?></span>
        </div>
        <div class="flex items-center gap-3 mb-6 pb-4 border-b">
            <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center"><i class="fas fa-user text-primary"></i></div>
            <div>
                <p class="font-medium text-secondary"><?php echo sanitize($msg['name']); ?></p>
                <p class="text-xs text-gray-400"><?php echo sanitize($msg['email']); ?> <?php echo $msg['phone'] ? '• ' . sanitize($msg['phone']) : ''; ?></p>
            </div>
        </div>
        <div class="text-gray-600 leading-relaxed whitespace-pre-wrap"><?php echo sanitize($msg['message']); ?></div>

        <?php if ($msg['reply']): ?>
        <div class="mt-6 pt-4 border-t">
            <p class="text-sm font-semibold text-green-600 mb-2"><i class="fas fa-reply mr-1"></i> Reply Sent</p>
            <div class="bg-green-50 p-4 rounded-lg text-sm text-gray-600 whitespace-pre-wrap"><?php echo sanitize($msg['reply']); ?></div>
        </div>
        <?php endif; ?>
    </div>

    <div class="space-y-6">
        <!-- Reply -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-bold text-secondary mb-4">Reply</h3>
            <form method="POST" action="messages?action=view&id=<?php echo $id; ?>">
                <input type="hidden" name="action" value="reply">
                <textarea name="reply" rows="5" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm mb-3" placeholder="Type your reply..."><?php echo sanitize($msg['reply'] ?? ''); ?></textarea>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white py-2.5 rounded-lg font-medium transition"><i class="fas fa-reply mr-2"></i>Save Reply</button>
            </form>
        </div>
        <!-- Status -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-bold text-secondary mb-4">Status</h3>
            <form method="POST" action="messages?action=status&id=<?php echo $id; ?>">
                <input type="hidden" name="action" value="update_status">
                <select name="status" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm mb-3">
                    <?php foreach (['unread','read','replied','archived'] as $s): ?>
                    <option value="<?php echo $s; ?>" <?php echo $msg['status'] === $s ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="w-full bg-gray-100 hover:bg-gray-200 text-secondary py-2.5 rounded-lg font-medium transition text-sm">Update Status</button>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
