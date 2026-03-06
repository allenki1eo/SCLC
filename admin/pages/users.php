<?php
$adminPage = 'users';
$pageTitle = 'Admin Users';
include __DIR__ . '/../includes/header.php';
Auth::requireRole(['super_admin', 'admin']);

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = ['username'=>sanitize($_POST['username']), 'email'=>sanitize($_POST['email']), 'full_name'=>sanitize($_POST['full_name']), 'role'=>sanitize($_POST['role']), 'phone'=>sanitize($_POST['phone']), 'is_active'=>isset($_POST['is_active'])?1:0];

        if (!empty($_POST['password'])) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        try {
            if ($id) {
                $f=[]; $v=[];
                foreach ($data as $k=>$val) { if ($k === 'password' && empty($_POST['password'])) continue; $f[]="$k=?"; $v[]=$val; }
                $v[]=$id;
                db()->prepare("UPDATE admin_users SET ".implode(',',$f)." WHERE id=?")->execute($v);
            } else {
                if (empty($_POST['password'])) { header("Location: users?action=add&error=Password+required"); exit; }
                $keys=implode(',',array_keys($data)); $ph=implode(',',array_fill(0,count($data),'?'));
                db()->prepare("INSERT INTO admin_users ($keys) VALUES ($ph)")->execute(array_values($data));
            }
            header("Location: users?success=User+saved."); exit;
        } catch (Exception $e) { $error = $e->getMessage(); }
    }

    if ($postAction === 'delete' && $id && $id !== Auth::userId()) {
        db()->prepare("DELETE FROM admin_users WHERE id=?")->execute([$id]);
        header("Location: users?success=User+deleted."); exit;
    }
}
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage CMS admin accounts</p>
    <a href="users?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add User</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600"><tr>
        <th class="text-left px-5 py-3">User</th><th class="text-left px-5 py-3">Role</th><th class="text-left px-5 py-3">Status</th><th class="text-left px-5 py-3">Last Login</th><th class="text-right px-5 py-3">Actions</th>
    </tr></thead>
    <tbody class="divide-y">
    <?php $users = db()->query("SELECT * FROM admin_users ORDER BY role, full_name")->fetchAll(); foreach ($users as $u): ?>
    <tr class="hover:bg-gray-50">
        <td class="px-5 py-3"><p class="font-medium text-secondary"><?php echo sanitize($u['full_name']); ?></p><p class="text-xs text-gray-400"><?php echo sanitize($u['username']); ?> &bull; <?php echo sanitize($u['email']); ?></p></td>
        <td class="px-5 py-3"><span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full capitalize"><?php echo str_replace('_',' ',$u['role']); ?></span></td>
        <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-full <?php echo $u['is_active']?'bg-green-100 text-green-700':'bg-red-100 text-red-700'; ?>"><?php echo $u['is_active']?'Active':'Inactive'; ?></span></td>
        <td class="px-5 py-3 text-gray-500 text-xs"><?php echo $u['last_login'] ? formatDate($u['last_login'], 'M d, Y H:i') : 'Never'; ?></td>
        <td class="px-5 py-3 text-right">
            <a href="users?action=edit&id=<?php echo $u['id']; ?>" class="text-blue-600 mr-3"><i class="fas fa-edit"></i></a>
            <?php if ($u['id'] !== Auth::userId()): ?>
            <form method="POST" action="users?action=delete&id=<?php echo $u['id']; ?>" class="inline" onsubmit="return confirmDelete()"><input type="hidden" name="action" value="delete"><button class="text-red-500"><i class="fas fa-trash"></i></button></form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?></tbody></table>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php $item=null; if($id){$s=db()->prepare("SELECT * FROM admin_users WHERE id=?");$s->execute([$id]);$item=$s->fetch();} ?>
<a href="users" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="users?action=<?php echo $action; ?>&id=<?php echo $id; ?>" class="max-w-2xl">
    <input type="hidden" name="action" value="save">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Full Name *</label><input type="text" name="full_name" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['full_name']??''); ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Username *</label><input type="text" name="username" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['username']??''); ?>"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Email *</label><input type="email" name="email" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['email']??''); ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Phone</label><input type="text" name="phone" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['phone']??''); ?>"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Password <?php echo $id ? '(leave blank to keep)' : '*'; ?></label><input type="password" name="password" <?php echo $id?'':'required'; ?> class="w-full border border-gray-200 rounded-lg px-4 py-3"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Role *</label>
                <select name="role" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <?php foreach(['editor','moderator','admin','super_admin'] as $r): ?>
                    <option value="<?php echo $r; ?>" <?php echo ($item['role']??'editor')===$r?'selected':''; ?>><?php echo ucwords(str_replace('_',' ',$r)); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active']??1)?'checked':''; ?> class="rounded"> Active</label>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i>Save User</button>
    </div>
</form>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
