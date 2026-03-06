<?php
$adminPage = 'testimonials';
$pageTitle = 'Testimonials';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    if ($postAction === 'save') {
        $data = ['name'=>sanitize($_POST['name']), 'role'=>sanitize($_POST['role']), 'program'=>sanitize($_POST['program']), 'content'=>sanitize($_POST['content']), 'rating'=>(int)($_POST['rating']??5), 'is_featured'=>isset($_POST['is_featured'])?1:0, 'is_active'=>isset($_POST['is_active'])?1:0, 'sort_order'=>(int)($_POST['sort_order']??0)];
        if (!empty($_FILES['photo']['name'])) { $upload = FileUpload::uploadImage($_FILES['photo'], 'images'); if ($upload['success']) $data['photo'] = $upload['path']; }
        if ($id) { $f=[]; $v=[]; foreach($data as $k=>$val){$f[]="$k=?";$v[]=$val;} $v[]=$id; db()->prepare("UPDATE testimonials SET ".implode(',',$f)." WHERE id=?")->execute($v); }
        else { $keys=implode(',',array_keys($data)); $ph=implode(',',array_fill(0,count($data),'?')); db()->prepare("INSERT INTO testimonials ($keys) VALUES ($ph)")->execute(array_values($data)); }
        header("Location: testimonials?success=Testimonial+saved."); exit;
    }
    if ($postAction === 'delete' && $id) { db()->prepare("DELETE FROM testimonials WHERE id=?")->execute([$id]); header("Location: testimonials?success=Testimonial+deleted."); exit; }
}
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage student/alumni testimonials</p>
    <a href="testimonials?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add</a>
</div>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
<?php $list = db()->query("SELECT * FROM testimonials ORDER BY sort_order")->fetchAll(); foreach ($list as $t): ?>
<div class="bg-white rounded-xl shadow-sm p-5">
    <div class="flex items-center gap-3 mb-3">
        <?php if($t['photo']): ?><img src="<?php echo $t['photo']; ?>" class="w-10 h-10 rounded-full object-cover"><?php else: ?><div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center"><i class="fas fa-user text-primary"></i></div><?php endif; ?>
        <div><p class="font-medium text-secondary text-sm"><?php echo sanitize($t['name']); ?></p><p class="text-xs text-gray-400"><?php echo sanitize($t['role']); ?></p></div>
    </div>
    <p class="text-gray-600 text-sm italic">"<?php echo sanitize(truncateText($t['content'], 120)); ?>"</p>
    <div class="flex items-center justify-between mt-3 pt-3 border-t">
        <div class="text-accent text-xs"><?php echo str_repeat('★', $t['rating']); ?></div>
        <div class="flex gap-2">
            <a href="testimonials?action=edit&id=<?php echo $t['id']; ?>" class="text-blue-600 text-sm"><i class="fas fa-edit"></i></a>
            <form method="POST" action="testimonials?action=delete&id=<?php echo $t['id']; ?>" class="inline" onsubmit="return confirmDelete()"><input type="hidden" name="action" value="delete"><button class="text-red-500 text-sm"><i class="fas fa-trash"></i></button></form>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php if(empty($list)): ?><div class="col-span-full text-center py-8 text-gray-400">No testimonials. <a href="testimonials?action=add" class="text-primary">Add one</a>.</div><?php endif; ?>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php $item=null; if($id){$s=db()->prepare("SELECT * FROM testimonials WHERE id=?");$s->execute([$id]);$item=$s->fetch();} ?>
<a href="testimonials" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="testimonials?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data" class="max-w-2xl">
    <input type="hidden" name="action" value="save">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Name *</label><input type="text" name="name" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['name']??''); ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Role</label><input type="text" name="role" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['role']??''); ?>" placeholder="e.g., Student, Alumni"></div>
        </div>
        <div><label class="block text-sm font-semibold text-secondary mb-1">Program</label><input type="text" name="program" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['program']??''); ?>"></div>
        <div><label class="block text-sm font-semibold text-secondary mb-1">Testimonial *</label><textarea name="content" rows="4" required class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['content']??''); ?></textarea></div>
        <div class="grid md:grid-cols-3 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Rating (1-5)</label><input type="number" name="rating" min="1" max="5" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo $item['rating']??5; ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Sort Order</label><input type="number" name="sort_order" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo $item['sort_order']??0; ?>"></div>
            <div class="flex items-end pb-2 gap-4">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active']??1)?'checked':''; ?> class="rounded"> Active</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" <?php echo !empty($item['is_featured'])?'checked':''; ?> class="rounded"> Featured</label>
            </div>
        </div>
        <div><label class="block text-sm font-semibold text-secondary mb-1">Photo</label><input type="file" name="photo" accept="image/*" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium"></div>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i>Save</button>
    </div>
</form>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
