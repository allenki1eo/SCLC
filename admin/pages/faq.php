<?php
$adminPage = 'faq';
$pageTitle = 'FAQ Management';
include __DIR__ . '/../includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    if ($postAction === 'save') {
        $data = ['question'=>sanitize($_POST['question']), 'answer'=>sanitize($_POST['answer']), 'category'=>sanitize($_POST['category']), 'sort_order'=>(int)($_POST['sort_order']??0), 'is_active'=>isset($_POST['is_active'])?1:0];
        if ($id) { $f=[]; $v=[]; foreach($data as $k=>$val){$f[]="$k=?";$v[]=$val;} $v[]=$id; db()->prepare("UPDATE faqs SET ".implode(',',$f)." WHERE id=?")->execute($v); }
        else { $keys=implode(',',array_keys($data)); $ph=implode(',',array_fill(0,count($data),'?')); db()->prepare("INSERT INTO faqs ($keys) VALUES ($ph)")->execute(array_values($data)); }
        header("Location: faq?success=FAQ+saved."); exit;
    }
    if ($postAction === 'delete' && $id) { db()->prepare("DELETE FROM faqs WHERE id=?")->execute([$id]); header("Location: faq?success=FAQ+deleted."); exit; }
}
$categories = ['general'=>'General','admission'=>'Admissions','academic'=>'Academic','financial'=>'Financial','campus'=>'Campus Life','spiritual'=>'Spiritual Life'];
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage frequently asked questions</p>
    <a href="faq?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add FAQ</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600"><tr>
        <th class="text-left px-5 py-3 font-semibold">Question</th><th class="text-left px-5 py-3 font-semibold">Category</th><th class="text-left px-5 py-3 font-semibold">Status</th><th class="text-right px-5 py-3 font-semibold">Actions</th>
    </tr></thead>
    <tbody class="divide-y">
    <?php $faqs = db()->query("SELECT * FROM faqs ORDER BY category, sort_order")->fetchAll(); foreach($faqs as $f): ?>
    <tr class="hover:bg-gray-50">
        <td class="px-5 py-3 font-medium text-secondary"><?php echo sanitize(truncateText($f['question'],60)); ?></td>
        <td class="px-5 py-3"><span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full capitalize"><?php echo $f['category']; ?></span></td>
        <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-full <?php echo $f['is_active']?'bg-green-100 text-green-700':'bg-red-100 text-red-700'; ?>"><?php echo $f['is_active']?'Active':'Inactive'; ?></span></td>
        <td class="px-5 py-3 text-right">
            <a href="faq?action=edit&id=<?php echo $f['id']; ?>" class="text-blue-600 mr-3"><i class="fas fa-edit"></i></a>
            <form method="POST" action="faq?action=delete&id=<?php echo $f['id']; ?>" class="inline" onsubmit="return confirmDelete()"><input type="hidden" name="action" value="delete"><button class="text-red-500"><i class="fas fa-trash"></i></button></form>
        </td>
    </tr>
    <?php endforeach; ?></tbody></table>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php $item=null; if($id){$s=db()->prepare("SELECT * FROM faqs WHERE id=?");$s->execute([$id]);$item=$s->fetch();} ?>
<a href="faq" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="faq?action=<?php echo $action; ?>&id=<?php echo $id; ?>" class="max-w-2xl">
    <input type="hidden" name="action" value="save">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div><label class="block text-sm font-semibold text-secondary mb-1">Question *</label><input type="text" name="question" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['question']??''); ?>"></div>
        <div><label class="block text-sm font-semibold text-secondary mb-1">Answer *</label><textarea name="answer" rows="5" required class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['answer']??''); ?></textarea></div>
        <div class="grid md:grid-cols-3 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Category</label>
                <select name="category" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <?php foreach($categories as $k=>$v): ?><option value="<?php echo $k; ?>" <?php echo ($item['category']??'')===$k?'selected':''; ?>><?php echo $v; ?></option><?php endforeach; ?>
                </select></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Sort Order</label><input type="number" name="sort_order" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo $item['sort_order']??0; ?>"></div>
            <div class="flex items-end pb-2"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active']??1)?'checked':''; ?> class="rounded"> Active</label></div>
        </div>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i>Save</button>
    </div>
</form>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
