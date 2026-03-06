<?php
$adminPage = 'downloads';
$pageTitle = 'Downloads Manager';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    if ($postAction === 'save') {
        $data = ['title'=>sanitize($_POST['title']), 'description'=>sanitize($_POST['description']), 'category'=>sanitize($_POST['category']), 'is_public'=>isset($_POST['is_public'])?1:0, 'is_active'=>isset($_POST['is_active'])?1:0, 'uploaded_by'=>Auth::userId()];
        if (!empty($_FILES['file']['name'])) {
            $upload = FileUpload::uploadDocument($_FILES['file'], 'documents');
            if ($upload['success']) { $data['file_path']=$upload['path']; $data['file_size']=$upload['size']; $data['file_type']=pathinfo($upload['filename'],PATHINFO_EXTENSION); }
        } elseif (!$id) { header("Location: downloads-manager?action=add&error=File+required"); exit; }
        try {
            if ($id) { $f=[]; $v=[]; foreach($data as $k=>$val){$f[]="$k=?";$v[]=$val;} $v[]=$id; db()->prepare("UPDATE downloads SET ".implode(',',$f)." WHERE id=?")->execute($v); }
            else { $keys=implode(',',array_keys($data)); $ph=implode(',',array_fill(0,count($data),'?')); db()->prepare("INSERT INTO downloads ($keys) VALUES ($ph)")->execute(array_values($data)); }
            header("Location: downloads-manager?success=File+saved."); exit;
        } catch (Exception $e) { $error = $e->getMessage(); }
    }
    if ($postAction === 'delete' && $id) { db()->prepare("DELETE FROM downloads WHERE id=?")->execute([$id]); header("Location: downloads-manager?success=File+deleted."); exit; }
}
$catLabels = ['forms'=>'Forms','prospectus'=>'Prospectus','timetable'=>'Timetables','syllabus'=>'Syllabi','policy'=>'Policies','report'=>'Reports','other'=>'Other'];
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage downloadable files and resources</p>
    <a href="downloads-manager?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add File</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600"><tr>
        <th class="text-left px-5 py-3 font-semibold">Title</th><th class="text-left px-5 py-3 font-semibold">Category</th><th class="text-left px-5 py-3 font-semibold">Downloads</th><th class="text-left px-5 py-3 font-semibold">Status</th><th class="text-right px-5 py-3 font-semibold">Actions</th>
    </tr></thead>
    <tbody class="divide-y">
    <?php $files = db()->query("SELECT * FROM downloads ORDER BY category, title")->fetchAll(); foreach($files as $f): ?>
    <tr class="hover:bg-gray-50">
        <td class="px-5 py-3"><p class="font-medium text-secondary"><?php echo sanitize($f['title']); ?></p><p class="text-xs text-gray-400"><?php echo strtoupper($f['file_type']??''); ?> <?php echo $f['file_size']?round($f['file_size']/1024).'KB':''; ?></p></td>
        <td class="px-5 py-3"><span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full"><?php echo $catLabels[$f['category']]??ucfirst($f['category']); ?></span></td>
        <td class="px-5 py-3 text-gray-600"><?php echo $f['download_count']; ?></td>
        <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-full <?php echo $f['is_active']?'bg-green-100 text-green-700':'bg-red-100 text-red-700'; ?>"><?php echo $f['is_active']?'Active':'Inactive'; ?></span></td>
        <td class="px-5 py-3 text-right">
            <a href="downloads-manager?action=edit&id=<?php echo $f['id']; ?>" class="text-blue-600 mr-3"><i class="fas fa-edit"></i></a>
            <form method="POST" action="downloads-manager?action=delete&id=<?php echo $f['id']; ?>" class="inline" onsubmit="return confirmDelete()"><input type="hidden" name="action" value="delete"><button class="text-red-500"><i class="fas fa-trash"></i></button></form>
        </td>
    </tr>
    <?php endforeach; ?></tbody></table>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php $item=null; if($id){$s=db()->prepare("SELECT * FROM downloads WHERE id=?");$s->execute([$id]);$item=$s->fetch();} ?>
<a href="downloads-manager" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="downloads-manager?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data" class="max-w-2xl">
    <input type="hidden" name="action" value="save">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div><label class="block text-sm font-semibold text-secondary mb-1">Title *</label><input type="text" name="title" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['title']??''); ?>"></div>
        <div><label class="block text-sm font-semibold text-secondary mb-1">Description</label><input type="text" name="description" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['description']??''); ?>"></div>
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Category</label>
                <select name="category" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <?php foreach($catLabels as $k=>$v): ?><option value="<?php echo $k; ?>" <?php echo ($item['category']??'other')===$k?'selected':''; ?>><?php echo $v; ?></option><?php endforeach; ?>
                </select></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">File <?php echo $id?'(leave to keep)':'*'; ?></label>
                <input type="file" name="file" <?php echo $id?'':'required'; ?> accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.png" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
            </div>
        </div>
        <div class="flex gap-4">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_public" value="1" <?php echo ($item['is_public']??1)?'checked':''; ?> class="rounded"> Public</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active']??1)?'checked':''; ?> class="rounded"> Active</label>
        </div>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i>Save</button>
    </div>
</form>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
