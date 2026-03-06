<?php
$adminPage = 'staff';
$pageTitle = 'Staff & Faculty';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = [
            'department_id' => !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null,
            'first_name' => sanitize($_POST['first_name']),
            'last_name' => sanitize($_POST['last_name']),
            'title' => sanitize($_POST['title']),
            'position' => sanitize($_POST['position']),
            'qualification' => sanitize($_POST['qualification']),
            'bio' => sanitize($_POST['bio']),
            'email' => sanitize($_POST['email']),
            'phone' => sanitize($_POST['phone']),
            'specialization' => sanitize($_POST['specialization']),
            'staff_type' => sanitize($_POST['staff_type']),
            'is_leadership' => isset($_POST['is_leadership']) ? 1 : 0,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (!empty($_FILES['photo']['name'])) {
            $upload = FileUpload::uploadImage($_FILES['photo'], 'staff');
            if ($upload['success']) $data['photo'] = $upload['path'];
        }

        try {
            if ($id) {
                $fields = []; $values = [];
                foreach ($data as $k => $v) { $fields[] = "$k = ?"; $values[] = $v; }
                $values[] = $id;
                db()->prepare("UPDATE staff SET " . implode(', ', $fields) . " WHERE id = ?")->execute($values);
                $msg = 'Staff member updated.';
            } else {
                $keys = implode(', ', array_keys($data));
                $ph = implode(', ', array_fill(0, count($data), '?'));
                db()->prepare("INSERT INTO staff ($keys) VALUES ($ph)")->execute(array_values($data));
                $msg = 'Staff member added.';
            }
            header("Location: staff?success=" . urlencode($msg)); exit;
        } catch (Exception $e) { $error = $e->getMessage(); }
    }

    if ($postAction === 'delete' && $id) {
        db()->prepare("DELETE FROM staff WHERE id = ?")->execute([$id]);
        header("Location: staff?success=Staff+member+deleted."); exit;
    }
}

$departments = db()->query("SELECT * FROM departments ORDER BY sort_order")->fetchAll();
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage faculty and staff members</p>
    <a href="staff?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition">
        <i class="fas fa-plus mr-2"></i>Add Staff
    </a>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    <?php
    $staffList = db()->query("SELECT s.*, d.name as dept_name FROM staff s LEFT JOIN departments d ON s.department_id = d.id ORDER BY s.is_leadership DESC, s.sort_order")->fetchAll();
    foreach ($staffList as $member):
    ?>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
        <div class="h-40 bg-gray-100 flex items-center justify-center">
            <?php if ($member['photo']): ?>
            <img src="<?php echo $member['photo']; ?>" class="w-full h-full object-cover">
            <?php else: ?>
            <i class="fas fa-user text-4xl text-gray-300"></i>
            <?php endif; ?>
        </div>
        <div class="p-4">
            <p class="font-bold text-secondary text-sm"><?php echo sanitize(($member['title'] ? $member['title'] . ' ' : '') . $member['first_name'] . ' ' . $member['last_name']); ?></p>
            <p class="text-xs text-primary font-medium"><?php echo sanitize($member['position']); ?></p>
            <p class="text-xs text-gray-400 mt-1"><?php echo sanitize($member['dept_name'] ?? ''); ?></p>
            <div class="flex items-center gap-2 mt-3 pt-3 border-t">
                <span class="text-xs px-2 py-0.5 rounded-full <?php echo $member['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                    <?php echo $member['is_active'] ? 'Active' : 'Inactive'; ?>
                </span>
                <div class="ml-auto flex gap-2">
                    <a href="staff?action=edit&id=<?php echo $member['id']; ?>" class="text-blue-600 text-sm"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="staff?action=delete&id=<?php echo $member['id']; ?>" class="inline" onsubmit="return confirmDelete()">
                        <input type="hidden" name="action" value="delete">
                        <button class="text-red-500 text-sm"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($staffList)): ?>
    <div class="col-span-full text-center py-8 text-gray-400">No staff members yet. <a href="staff?action=add" class="text-primary">Add one</a>.</div>
    <?php endif; ?>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php
$item = null;
if ($id) { $stmt = db()->prepare("SELECT * FROM staff WHERE id = ?"); $stmt->execute([$id]); $item = $stmt->fetch(); }
?>
<a href="staff" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>

<form method="POST" action="staff?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <div class="grid md:grid-cols-3 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-semibold text-secondary mb-1">Title</label>
                    <select name="title" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                        <option value="">—</option>
                        <?php foreach (['Mr.','Mrs.','Ms.','Dr.','Prof.','Rev.','Dcn.','Sr.'] as $t): ?>
                        <option <?php echo ($item['title'] ?? '') === $t ? 'selected' : ''; ?>><?php echo $t; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary mb-1">First Name *</label>
                    <input type="text" name="first_name" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['first_name'] ?? ''); ?>">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary mb-1">Last Name *</label>
                    <input type="text" name="last_name" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['last_name'] ?? ''); ?>">
                </div>
            </div>
            <div class="grid md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-semibold text-secondary mb-1">Position *</label>
                    <input type="text" name="position" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['position'] ?? ''); ?>">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary mb-1">Department</label>
                    <select name="department_id" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                        <option value="">—</option>
                        <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo ($item['department_id'] ?? '') == $dept['id'] ? 'selected' : ''; ?>><?php echo sanitize($dept['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="grid md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-semibold text-secondary mb-1">Email</label>
                    <input type="email" name="email" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['email'] ?? ''); ?>">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary mb-1">Phone</label>
                    <input type="text" name="phone" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['phone'] ?? ''); ?>">
                </div>
            </div>
            <div class="mb-5">
                <label class="block text-sm font-semibold text-secondary mb-1">Qualification</label>
                <input type="text" name="qualification" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['qualification'] ?? ''); ?>" placeholder="e.g., PhD Theology, MA Education">
            </div>
            <div class="mb-5">
                <label class="block text-sm font-semibold text-secondary mb-1">Specialization</label>
                <input type="text" name="specialization" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['specialization'] ?? ''); ?>">
            </div>
            <div>
                <label class="block text-sm font-semibold text-secondary mb-1">Bio</label>
                <textarea name="bio" rows="4" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['bio'] ?? ''); ?></textarea>
            </div>
        </div>
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-secondary mb-4">Settings</h3>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-secondary mb-1">Staff Type</label>
                    <select name="staff_type" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                        <?php foreach (['academic','administrative','support','pastoral'] as $st): ?>
                        <option value="<?php echo $st; ?>" <?php echo ($item['staff_type'] ?? 'academic') === $st ? 'selected' : ''; ?>><?php echo ucfirst($st); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active'] ?? 1) ? 'checked' : ''; ?> class="rounded"> Active</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_leadership" value="1" <?php echo !empty($item['is_leadership']) ? 'checked' : ''; ?> class="rounded"> Leadership Team</label>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-secondary mb-4">Photo</h3>
                <?php if (!empty($item['photo'])): ?>
                <img src="<?php echo $item['photo']; ?>" class="w-full h-40 object-cover rounded-lg mb-3">
                <?php endif; ?>
                <input type="file" name="photo" accept="image/*" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
            </div>
            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white py-3 rounded-lg font-bold transition">
                <i class="fas fa-save mr-2"></i> <?php echo $id ? 'Update' : 'Add'; ?> Staff
            </button>
        </div>
    </div>
</form>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
