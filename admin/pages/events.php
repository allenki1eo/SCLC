<?php
$adminPage = 'events';
$pageTitle = 'Events';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = [
            'title' => sanitize($_POST['title']),
            'slug' => generateSlug($_POST['title'], 'events', $id ?: null),
            'description' => sanitize($_POST['description']),
            'content' => $_POST['content'],
            'location' => sanitize($_POST['location']),
            'event_type' => sanitize($_POST['event_type']),
            'start_date' => $_POST['start_date'],
            'end_date' => !empty($_POST['end_date']) ? $_POST['end_date'] : null,
            'status' => sanitize($_POST['status']),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'created_by' => Auth::userId(),
        ];

        if (!empty($_FILES['featured_image']['name'])) {
            $upload = FileUpload::uploadImage($_FILES['featured_image'], 'images');
            if ($upload['success']) $data['featured_image'] = $upload['path'];
        }

        try {
            if ($id) {
                $fields = []; $values = [];
                foreach ($data as $k => $v) { $fields[] = "$k = ?"; $values[] = $v; }
                $values[] = $id;
                db()->prepare("UPDATE events SET " . implode(', ', $fields) . " WHERE id = ?")->execute($values);
            } else {
                $keys = implode(', ', array_keys($data));
                $ph = implode(', ', array_fill(0, count($data), '?'));
                db()->prepare("INSERT INTO events ($keys) VALUES ($ph)")->execute(array_values($data));
            }
            header("Location: events?success=Event+saved."); exit;
        } catch (Exception $e) { $error = $e->getMessage(); }
    }

    if ($postAction === 'delete' && $id) {
        db()->prepare("DELETE FROM events WHERE id = ?")->execute([$id]);
        header("Location: events?success=Event+deleted."); exit;
    }
}
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage college events and activities</p>
    <a href="events?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add Event</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Event</th>
                    <th class="text-left px-5 py-3 font-semibold">Type</th>
                    <th class="text-left px-5 py-3 font-semibold">Date</th>
                    <th class="text-left px-5 py-3 font-semibold">Location</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-right px-5 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php
                $eventsList = db()->query("SELECT * FROM events ORDER BY start_date DESC")->fetchAll();
                foreach ($eventsList as $ev):
                ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-secondary"><?php echo sanitize($ev['title']); ?></td>
                    <td class="px-5 py-3"><span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full capitalize"><?php echo $ev['event_type']; ?></span></td>
                    <td class="px-5 py-3 text-gray-600"><?php echo formatDate($ev['start_date']); ?></td>
                    <td class="px-5 py-3 text-gray-600"><?php echo sanitize($ev['location'] ?? '—'); ?></td>
                    <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-full capitalize <?php
                        echo match($ev['status']) { 'upcoming' => 'bg-blue-100 text-blue-700', 'ongoing' => 'bg-green-100 text-green-700', 'completed' => 'bg-gray-100 text-gray-600', 'cancelled' => 'bg-red-100 text-red-700', default => 'bg-gray-100 text-gray-600' };
                    ?>"><?php echo $ev['status']; ?></span></td>
                    <td class="px-5 py-3 text-right">
                        <a href="events?action=edit&id=<?php echo $ev['id']; ?>" class="text-blue-600 mr-3"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="events?action=delete&id=<?php echo $ev['id']; ?>" class="inline" onsubmit="return confirmDelete()">
                            <input type="hidden" name="action" value="delete">
                            <button class="text-red-500"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($eventsList)): ?>
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">No events. <a href="events?action=add" class="text-primary">Add one</a>.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php
$item = null;
if ($id) { $stmt = db()->prepare("SELECT * FROM events WHERE id = ?"); $stmt->execute([$id]); $item = $stmt->fetch(); }
?>
<a href="events" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="events?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data" class="max-w-3xl">
    <input type="hidden" name="action" value="save">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Title *</label>
            <input type="text" name="title" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['title'] ?? ''); ?>">
        </div>
        <div class="grid md:grid-cols-3 gap-5">
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">Type</label>
                <select name="event_type" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <?php foreach (['academic','spiritual','social','conference','workshop','sports','other'] as $t): ?>
                    <option value="<?php echo $t; ?>" <?php echo ($item['event_type'] ?? '') === $t ? 'selected' : ''; ?>><?php echo ucfirst($t); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">Start Date *</label>
                <input type="datetime-local" name="start_date" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5" value="<?php echo $item ? date('Y-m-d\TH:i', strtotime($item['start_date'])) : ''; ?>">
            </div>
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">End Date</label>
                <input type="datetime-local" name="end_date" class="w-full border border-gray-200 rounded-lg px-4 py-2.5" value="<?php echo ($item && $item['end_date']) ? date('Y-m-d\TH:i', strtotime($item['end_date'])) : ''; ?>">
            </div>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">Location</label>
                <input type="text" name="location" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['location'] ?? ''); ?>">
            </div>
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">Status</label>
                <select name="status" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <?php foreach (['upcoming','ongoing','completed','cancelled'] as $s): ?>
                    <option value="<?php echo $s; ?>" <?php echo ($item['status'] ?? 'upcoming') === $s ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['description'] ?? ''); ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Full Content</label>
            <textarea name="content" rows="6" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo $item['content'] ?? ''; ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Image</label>
            <?php if (!empty($item['featured_image'])): ?>
            <img src="<?php echo $item['featured_image']; ?>" class="w-40 h-28 object-cover rounded-lg mb-2">
            <?php endif; ?>
            <input type="file" name="featured_image" accept="image/*" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" <?php echo !empty($item['is_featured']) ? 'checked' : ''; ?> class="rounded"> Featured Event</label>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i>Save Event</button>
    </div>
</form>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
