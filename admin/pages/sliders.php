<?php
$adminPage = 'sliders';
$pageTitle = 'Hero Sliders';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = [
            'title' => sanitize($_POST['title']),
            'subtitle' => sanitize($_POST['subtitle']),
            'description' => sanitize($_POST['description']),
            'button_text' => sanitize($_POST['button_text']),
            'button_url' => sanitize($_POST['button_url']),
            'button2_text' => sanitize($_POST['button2_text']),
            'button2_url' => sanitize($_POST['button2_url']),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'created_by' => Auth::userId(),
        ];

        if (!empty($_FILES['image']['name'])) {
            $upload = FileUpload::uploadImage($_FILES['image'], 'sliders', 1920);
            if ($upload['success']) $data['image'] = $upload['path'];
        } elseif (!$id) {
            header("Location: sliders?action=add&error=" . urlencode('Image is required.')); exit;
        }

        try {
            if ($id) {
                $fields = []; $values = [];
                foreach ($data as $k => $v) { $fields[] = "$k = ?"; $values[] = $v; }
                $values[] = $id;
                db()->prepare("UPDATE sliders SET " . implode(', ', $fields) . " WHERE id = ?")->execute($values);
            } else {
                if (!isset($data['image'])) { $data['image'] = ''; }
                $keys = implode(', ', array_keys($data));
                $ph = implode(', ', array_fill(0, count($data), '?'));
                db()->prepare("INSERT INTO sliders ($keys) VALUES ($ph)")->execute(array_values($data));
            }
            header("Location: sliders?success=Slider+saved."); exit;
        } catch (Exception $e) { $error = $e->getMessage(); }
    }

    if ($postAction === 'delete' && $id) {
        db()->prepare("DELETE FROM sliders WHERE id = ?")->execute([$id]);
        header("Location: sliders?success=Slider+deleted."); exit;
    }
}
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage homepage hero banners</p>
    <a href="sliders?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add Slider</a>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php
    $sliders = db()->query("SELECT * FROM sliders ORDER BY sort_order")->fetchAll();
    foreach ($sliders as $slide):
    ?>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="h-40 bg-gray-100 relative">
            <?php if ($slide['image']): ?>
            <img src="<?php echo $slide['image']; ?>" class="w-full h-full object-cover">
            <?php endif; ?>
            <span class="absolute top-2 right-2 text-xs px-2 py-0.5 rounded-full <?php echo $slide['is_active'] ? 'bg-green-500 text-white' : 'bg-gray-500 text-white'; ?>">
                <?php echo $slide['is_active'] ? 'Active' : 'Inactive'; ?>
            </span>
        </div>
        <div class="p-4">
            <p class="font-bold text-secondary text-sm"><?php echo sanitize($slide['title']); ?></p>
            <p class="text-xs text-gray-400 mt-1"><?php echo sanitize($slide['subtitle']); ?></p>
            <div class="flex gap-2 mt-3 pt-3 border-t">
                <a href="sliders?action=edit&id=<?php echo $slide['id']; ?>" class="text-blue-600 text-sm"><i class="fas fa-edit"></i> Edit</a>
                <form method="POST" action="sliders?action=delete&id=<?php echo $slide['id']; ?>" class="inline" onsubmit="return confirmDelete()">
                    <input type="hidden" name="action" value="delete">
                    <button class="text-red-500 text-sm"><i class="fas fa-trash"></i> Delete</button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($sliders)): ?>
    <div class="col-span-full text-center py-8 text-gray-400">No sliders yet. <a href="sliders?action=add" class="text-primary">Add one</a>.</div>
    <?php endif; ?>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php
$item = null;
if ($id) { $stmt = db()->prepare("SELECT * FROM sliders WHERE id = ?"); $stmt->execute([$id]); $item = $stmt->fetch(); }
?>
<a href="sliders" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>

<form method="POST" action="sliders?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data" class="max-w-3xl">
    <input type="hidden" name="action" value="save">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Title *</label>
            <input type="text" name="title" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['title'] ?? ''); ?>">
        </div>
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Subtitle</label>
            <input type="text" name="subtitle" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['subtitle'] ?? ''); ?>">
        </div>
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['description'] ?? ''); ?></textarea>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">Button 1 Text</label>
                <input type="text" name="button_text" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['button_text'] ?? ''); ?>" placeholder="e.g., Apply Now">
            </div>
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">Button 1 URL</label>
                <input type="text" name="button_url" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['button_url'] ?? ''); ?>" placeholder="/admission">
            </div>
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">Button 2 Text</label>
                <input type="text" name="button2_text" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['button2_text'] ?? ''); ?>">
            </div>
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">Button 2 URL</label>
                <input type="text" name="button2_url" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['button2_url'] ?? ''); ?>">
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Background Image *</label>
            <?php if (!empty($item['image'])): ?>
            <img src="<?php echo $item['image']; ?>" class="w-full h-40 object-cover rounded-lg mb-3">
            <?php endif; ?>
            <input type="file" name="image" accept="image/*" <?php echo $id ? '' : 'required'; ?> class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">Sort Order</label>
                <input type="number" name="sort_order" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo $item['sort_order'] ?? 0; ?>">
            </div>
            <div class="flex items-end pb-2">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active'] ?? 1) ? 'checked' : ''; ?> class="rounded"> Active</label>
            </div>
        </div>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition">
            <i class="fas fa-save mr-2"></i> Save Slider
        </button>
    </div>
</form>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
