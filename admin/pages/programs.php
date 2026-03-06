<?php
$adminPage = 'programs';
$pageTitle = 'Academic Programs';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = [
            'department_id' => (int)$_POST['department_id'],
            'name' => sanitize($_POST['name']),
            'slug' => generateSlug($_POST['name'], 'programs', $id ?: null),
            'code' => sanitize($_POST['code']),
            'level' => sanitize($_POST['level']),
            'description' => sanitize($_POST['description']),
            'requirements' => sanitize($_POST['requirements']),
            'career_prospects' => sanitize($_POST['career_prospects']),
            'duration' => sanitize($_POST['duration']),
            'tuition_fee' => !empty($_POST['tuition_fee']) ? (float)$_POST['tuition_fee'] : null,
            'intake_start' => sanitize($_POST['intake_start']),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (!empty($_FILES['image']['name'])) {
            $upload = FileUpload::uploadImage($_FILES['image'], 'programs');
            if ($upload['success']) $data['image'] = $upload['path'];
        }

        try {
            if ($id) {
                $fields = []; $values = [];
                foreach ($data as $key => $val) { $fields[] = "$key = ?"; $values[] = $val; }
                $values[] = $id;
                db()->prepare("UPDATE programs SET " . implode(', ', $fields) . " WHERE id = ?")->execute($values);
                $msg = 'Program updated successfully.';
            } else {
                $keys = implode(', ', array_keys($data));
                $placeholders = implode(', ', array_fill(0, count($data), '?'));
                db()->prepare("INSERT INTO programs ($keys) VALUES ($placeholders)")->execute(array_values($data));
                $msg = 'Program created successfully.';
            }
            header("Location: programs?success=" . urlencode($msg)); exit;
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }

    if ($postAction === 'delete' && $id) {
        db()->prepare("DELETE FROM programs WHERE id = ?")->execute([$id]);
        header("Location: programs?success=Program+deleted."); exit;
    }
}

$departments = db()->query("SELECT * FROM departments ORDER BY sort_order")->fetchAll();
?>

<?php if ($action === 'list'): ?>
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <p class="text-gray-500 text-sm">Manage academic programs and courses</p>
    <a href="programs?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition">
        <i class="fas fa-plus mr-2"></i>Add Program
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Program</th>
                    <th class="text-left px-5 py-3 font-semibold">Department</th>
                    <th class="text-left px-5 py-3 font-semibold">Level</th>
                    <th class="text-left px-5 py-3 font-semibold">Duration</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-right px-5 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php
                $programsList = db()->query("SELECT p.*, d.name as dept_name FROM programs p LEFT JOIN departments d ON p.department_id = d.id ORDER BY p.sort_order, p.name")->fetchAll();
                foreach ($programsList as $item):
                ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <p class="font-medium text-secondary"><?php echo sanitize($item['name']); ?></p>
                        <p class="text-xs text-gray-400"><?php echo sanitize($item['code']); ?></p>
                    </td>
                    <td class="px-5 py-3 text-gray-600"><?php echo sanitize($item['dept_name']); ?></td>
                    <td class="px-5 py-3"><span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full capitalize"><?php echo str_replace('_', ' ', $item['level']); ?></span></td>
                    <td class="px-5 py-3 text-gray-600"><?php echo sanitize($item['duration']); ?></td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full <?php echo $item['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                            <?php echo $item['is_active'] ? 'Active' : 'Inactive'; ?>
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <a href="programs?action=edit&id=<?php echo $item['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="programs?action=delete&id=<?php echo $item['id']; ?>" class="inline" onsubmit="return confirmDelete()">
                            <input type="hidden" name="action" value="delete">
                            <button class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($programsList)): ?>
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">No programs yet. <a href="programs?action=add" class="text-primary">Add one</a>.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php
$item = null;
if ($id) {
    $stmt = db()->prepare("SELECT * FROM programs WHERE id = ?"); $stmt->execute([$id]); $item = $stmt->fetch();
    if (!$item) { header('Location: programs?error=Not found'); exit; }
}
?>
<a href="programs" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>

<form method="POST" action="programs?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="grid md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary mb-1">Program Name *</label>
                        <input type="text" name="name" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['name'] ?? ''); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary mb-1">Code</label>
                        <input type="text" name="code" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['code'] ?? ''); ?>" placeholder="e.g., DIP-THEO">
                    </div>
                </div>
                <div class="grid md:grid-cols-3 gap-5 mb-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary mb-1">Department *</label>
                        <select name="department_id" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                            <option value="">— Select —</option>
                            <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo $dept['id']; ?>" <?php echo ($item['department_id'] ?? '') == $dept['id'] ? 'selected' : ''; ?>><?php echo sanitize($dept['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary mb-1">Level *</label>
                        <select name="level" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                            <?php foreach (['certificate','diploma','advanced_diploma','bachelor','postgraduate','short_course'] as $lvl): ?>
                            <option value="<?php echo $lvl; ?>" <?php echo ($item['level'] ?? '') === $lvl ? 'selected' : ''; ?>><?php echo ucwords(str_replace('_', ' ', $lvl)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary mb-1">Duration</label>
                        <input type="text" name="duration" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['duration'] ?? ''); ?>" placeholder="e.g., 2 Years">
                    </div>
                </div>
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-secondary mb-1">Description</label>
                    <textarea name="description" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['description'] ?? ''); ?></textarea>
                </div>
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-secondary mb-1">Admission Requirements</label>
                    <textarea name="requirements" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['requirements'] ?? ''); ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary mb-1">Career Prospects</label>
                    <textarea name="career_prospects" rows="3" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['career_prospects'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-secondary mb-4">Settings</h3>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-secondary mb-1">Tuition Fee (TZS)</label>
                    <input type="number" name="tuition_fee" class="w-full border border-gray-200 rounded-lg px-4 py-2.5" value="<?php echo $item['tuition_fee'] ?? ''; ?>">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-secondary mb-1">Intake Period</label>
                    <input type="text" name="intake_start" class="w-full border border-gray-200 rounded-lg px-4 py-2.5" value="<?php echo sanitize($item['intake_start'] ?? ''); ?>" placeholder="e.g., September">
                </div>
                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active'] ?? 1) ? 'checked' : ''; ?> class="rounded"> Active</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" <?php echo !empty($item['is_featured']) ? 'checked' : ''; ?> class="rounded"> Featured</label>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-secondary mb-4">Program Image</h3>
                <?php if (!empty($item['image'])): ?>
                <img src="<?php echo $item['image']; ?>" class="w-full h-32 object-cover rounded-lg mb-3">
                <?php endif; ?>
                <input type="file" name="image" accept="image/*" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
            </div>
            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white py-3 rounded-lg font-bold transition">
                <i class="fas fa-save mr-2"></i> <?php echo $id ? 'Update' : 'Create'; ?> Program
            </button>
        </div>
    </div>
</form>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
