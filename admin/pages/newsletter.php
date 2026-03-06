<?php
$adminPage = 'newsletter';
$pageTitle = 'Newsletter Subscribers';
include __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    if ($postAction === 'delete') {
        $id = (int)$_POST['id'];
        db()->prepare("DELETE FROM newsletter_subscribers WHERE id=?")->execute([$id]);
        header("Location: newsletter?success=Subscriber+removed."); exit;
    }
    if ($postAction === 'export') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="sclc_subscribers_'.date('Y-m-d').'.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Name', 'Email', 'Status', 'Subscribed Date']);
        $rows = db()->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC")->fetchAll();
        foreach ($rows as $r) { fputcsv($out, [$r['name'], $r['email'], $r['is_active']?'Active':'Unsubscribed', $r['subscribed_at']]); }
        fclose($out); exit;
    }
    if ($postAction === 'toggle') {
        $id = (int)$_POST['id'];
        db()->prepare("UPDATE newsletter_subscribers SET is_active = NOT is_active WHERE id=?")->execute([$id]);
        header("Location: newsletter?success=Status+updated."); exit;
    }
}

$subscribers = db()->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC")->fetchAll();
$totalActive = db()->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE is_active=1")->fetchColumn();
?>

<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <div>
        <p class="text-gray-500 text-sm">Total: <?php echo count($subscribers); ?> subscribers (<?php echo $totalActive; ?> active)</p>
    </div>
    <form method="POST"><input type="hidden" name="action" value="export">
        <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-download mr-2"></i>Export CSV</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600"><tr>
        <th class="text-left px-5 py-3 font-semibold">Email</th><th class="text-left px-5 py-3 font-semibold">Name</th><th class="text-left px-5 py-3 font-semibold">Status</th><th class="text-left px-5 py-3 font-semibold">Date</th><th class="text-right px-5 py-3 font-semibold">Actions</th>
    </tr></thead>
    <tbody class="divide-y">
    <?php foreach($subscribers as $sub): ?>
    <tr class="hover:bg-gray-50">
        <td class="px-5 py-3 font-medium text-secondary"><?php echo sanitize($sub['email']); ?></td>
        <td class="px-5 py-3 text-gray-600"><?php echo sanitize($sub['name']??'—'); ?></td>
        <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-full <?php echo $sub['is_active']?'bg-green-100 text-green-700':'bg-red-100 text-red-700'; ?>"><?php echo $sub['is_active']?'Active':'Unsubscribed'; ?></span></td>
        <td class="px-5 py-3 text-gray-500 text-xs"><?php echo formatDate($sub['subscribed_at']); ?></td>
        <td class="px-5 py-3 text-right">
            <form method="POST" class="inline"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?php echo $sub['id']; ?>">
                <button class="text-blue-600 mr-3" title="Toggle status"><i class="fas fa-sync-alt"></i></button></form>
            <form method="POST" class="inline" onsubmit="return confirmDelete('Remove this subscriber?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo $sub['id']; ?>">
                <button class="text-red-500"><i class="fas fa-trash"></i></button></form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($subscribers)): ?><tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">No subscribers yet.</td></tr><?php endif; ?>
    </tbody></table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
