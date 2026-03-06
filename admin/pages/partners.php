<?php
$adminPage = 'partners';
$pageTitle = 'Partners & Affiliations';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    if ($postAction === 'save') {
        $data = ['name' => sanitize($_POST['name']), 'description' => sanitize($_POST['description']), 'website_url' => sanitize($_POST['website_url']), 'partner_type' => sanitize($_POST['partner_type']), 'sort_order' => (int)($_POST['sort_order'] ?? 0), 'is_active' => isset($_POST['is_active']) ? 1 : 0];
        if (!empty($_FILES['logo']['name'])) { $upload = FileUpload::uploadImage($_FILES['logo'], 'images'); if ($upload['success']) $data['logo'] = $upload['path']; }
        if ($id) { $f=[]; $v=[]; foreach($data as $k=>$val){$f[]="$k=?";$v[]=$val;} $v[]=$id; db()->prepare("UPDATE partners SET ".implode(',',$f)." WHERE id=?")->execute($v); }
        else { $keys=implode(',',array_keys($data)); $ph=implode(',',array_fill(0,count($data),'?')); db()->prepare("INSERT INTO partners ($keys) VALUES ($ph)")->execute(array_values($data)); }
        header("Location: partners?success=Partner+saved."); exit;
    }
    if ($postAction === 'delete' && $id) { db()->prepare("DELETE FROM partners WHERE id=?")->execute([$id]); header("Location: partners?success=Partner+deleted."); exit; }
}
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage partner organizations</p>
    <a href="partners?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add Partner</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600"><tr><th class="text-left px-5 py-3">Partner</th><th class="text-left px-5 py-3">Type</th><th class="text-left px-5 py-3">Status</th><th class="text-right px-5 py-3">Actions</th></tr></thead>
    <tbody class="divide-y">
    <?php $list = db()->query("SELECT * FROM partners ORDER BY sort_order")->fetchAll(); foreach ($list as $p): ?>
    <tr class="hover:bg-gray-50">
        <td class="px-5 py-3"><p class="font-medium text-secondary"><?php echo sanitize($p['name']); ?></p><p class="text-xs text-gray-400"><?php echo sanitize($p['description']); ?></p></td>
        <td class="px-5 py-3"><span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full capitalize"><?php echo $p['partner_type']; ?></span></td>
        <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-full <?php echo $p['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>"><?php echo $p['is_active']?'Active':'Inactive'; ?></span></td>
        <td class="px-5 py-3 text-right">
            <a href="partners?action=edit&id=<?php echo $p['id']; ?>" class="text-blue-600 mr-3"><i class="fas fa-edit"></i></a>
            <form method="POST" action="partners?action=delete&id=<?php echo $p['id']; ?>" class="inline" onsubmit="return confirmDelete()"><input type="hidden" name="action" value="delete"><button class="text-red-500"><i class="fas fa-trash"></i></button></form>
        </td>
    </tr>
    <?php endforeach; ?></tbody></table>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php $item=null; if($id){$s=db()->prepare("SELECT * FROM partners WHERE id=?");$s->execute([$id]);$item=$s->fetch();} ?>
<a href="partners" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="partners?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data" class="max-w-2xl">
    <input type="hidden" name="action" value="save">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div><label class="block text-sm font-semibold text-secondary mb-1">Name *</label><input type="text" name="name" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['name']??''); ?>"></div>
        <div><label class="block text-sm font-semibold text-secondary mb-1">Description</label><input type="text" name="description" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['description']??''); ?>"></div>
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Website URL</label><input type="url" name="website_url" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['website_url']??''); ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Type</label>
                <select name="partner_type" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <?php foreach(['church','academic','government','ngo','corporate','international'] as $t): ?>
                    <option value="<?php echo $t; ?>" <?php echo ($item['partner_type']??'')===$t?'selected':''; ?>><?php echo ucfirst($t); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div><label class="block text-sm font-semibold text-secondary mb-1">Logo</label><input type="file" name="logo" accept="image/*" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium"></div>
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Sort Order</label><input type="number" name="sort_order" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo $item['sort_order']??0; ?>"></div>
            <div class="flex items-end pb-2"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active']??1)?'checked':''; ?> class="rounded"> Active</label></div>
        </div>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i>Save</button>
    </div>
</form>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
