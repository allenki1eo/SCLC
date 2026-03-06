<?php
$adminPage = 'departments';
$pageTitle = 'Departments';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = [
            'name' => sanitize($_POST['name']),
            'slug' => generateSlug($_POST['name'], 'departments', $id ?: null),
            'short_name' => sanitize($_POST['short_name']),
            'description' => sanitize($_POST['description']),
            'icon' => sanitize($_POST['icon']),
            'head_of_department' => sanitize($_POST['head_of_department']),
            'email' => sanitize($_POST['email']),
            'phone' => sanitize($_POST['phone']),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        if (!empty($_FILES['image']['name'])) {
            $upload = FileUpload::uploadImage($_FILES['image'], 'images');
            if ($upload['success']) $data['image'] = $upload['path'];
        }
        try {
            if ($id) {
                $f = []; $v = [];
                foreach ($data as $k => $val) { $f[] = "$k = ?"; $v[] = $val; }
                $v[] = $id;
                db()->prepare("UPDATE departments SET " . implode(', ', $f) . " WHERE id = ?")->execute($v);
            } else {
                $keys = implode(', ', array_keys($data)); $ph = implode(', ', array_fill(0, count($data), '?'));
                db()->prepare("INSERT INTO departments ($keys) VALUES ($ph)")->execute(array_values($data));
            }
            header("Location: departments?success=Department+saved."); exit;
        } catch (Exception $e) { $error = $e->getMessage(); }
    }
    if ($postAction === 'delete' && $id) {
        db()->prepare("DELETE FROM departments WHERE id = ?")->execute([$id]);
        header("Location: departments?success=Department+deleted."); exit;
    }
}
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage academic departments</p>
    <a href="departments?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add Department</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600"><tr>
            <th class="text-left px-5 py-3 font-semibold">Department</th>
            <th class="text-left px-5 py-3 font-semibold">Head</th>
            <th class="text-left px-5 py-3 font-semibold">Status</th>
            <th class="text-right px-5 py-3 font-semibold">Actions</th>
        </tr></thead>
        <tbody class="divide-y">
        <?php
        $depts = db()->query("SELECT * FROM departments ORDER BY sort_order")->fetchAll();
        foreach ($depts as $d):
        ?>
        <tr class="hover:bg-gray-50">
            <td class="px-5 py-3"><i class="<?php echo sanitize($d['icon']); ?> text-primary mr-2"></i><span class="font-medium text-secondary"><?php echo sanitize($d['name']); ?></span> <span class="text-xs text-gray-400">(<?php echo sanitize($d['short_name']); ?>)</span></td>
            <td class="px-5 py-3 text-gray-600"><?php echo sanitize($d['head_of_department'] ?: '—'); ?></td>
            <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-full <?php echo $d['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>"><?php echo $d['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
            <td class="px-5 py-3 text-right">
                <a href="departments?action=edit&id=<?php echo $d['id']; ?>" class="text-blue-600 mr-3"><i class="fas fa-edit"></i></a>
                <form method="POST" action="departments?action=delete&id=<?php echo $d['id']; ?>" class="inline" onsubmit="return confirmDelete()"><input type="hidden" name="action" value="delete"><button class="text-red-500"><i class="fas fa-trash"></i></button></form>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php $item = null; if ($id) { $s = db()->prepare("SELECT * FROM departments WHERE id = ?"); $s->execute([$id]); $item = $s->fetch(); } ?>
<a href="departments" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="departments?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data" class="max-w-3xl">
    <input type="hidden" name="action" value="save">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Name *</label><input type="text" name="name" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['name'] ?? ''); ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Short Name</label><input type="text" name="short_name" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['short_name'] ?? ''); ?>" placeholder="e.g., THEO"></div>
        </div>
        <div><label class="block text-sm font-semibold text-secondary mb-1">Description</label><textarea name="description" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['description'] ?? ''); ?></textarea></div>
        <div class="grid md:grid-cols-3 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Icon Class</label><input type="text" name="icon" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['icon'] ?? ''); ?>" placeholder="fas fa-cross"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Head of Dept.</label><input type="text" name="head_of_department" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['head_of_department'] ?? ''); ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Sort Order</label><input type="number" name="sort_order" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo $item['sort_order'] ?? 0; ?>"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Email</label><input type="email" name="email" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['email'] ?? ''); ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Phone</label><input type="text" name="phone" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['phone'] ?? ''); ?>"></div>
        </div>
        <div><label class="block text-sm font-semibold text-secondary mb-1">Image</label><input type="file" name="image" accept="image/*" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium"></div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active'] ?? 1) ? 'checked' : ''; ?> class="rounded"> Active</label>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i>Save</button>
    </div>
</form>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
