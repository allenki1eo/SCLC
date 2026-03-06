<?php
$adminPage = 'academic-calendar';
$pageTitle = 'Academic Calendar';
include __DIR__ . '/../includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$eventTypes = ['registration'=>'Registration','lectures'=>'Lectures','exams'=>'Examinations','holiday'=>'Holiday','graduation'=>'Graduation','orientation'=>'Orientation','break'=>'Break','other'=>'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    if ($postAction === 'save') {
        $data = [
            'academic_year'=>sanitize($_POST['academic_year']),
            'semester'=>(int)$_POST['semester'],
            'title'=>sanitize($_POST['title']),
            'description'=>sanitize($_POST['description'] ?? ''),
            'start_date'=>$_POST['start_date'],
            'end_date'=>!empty($_POST['end_date'])?$_POST['end_date']:null,
            'event_type'=>sanitize($_POST['event_type']),
            'is_active'=>isset($_POST['is_active'])?1:0
        ];
        try {
            if ($id) { $f=[]; $v=[]; foreach($data as $k=>$val){$f[]="$k=?";$v[]=$val;} $v[]=$id; db()->prepare("UPDATE academic_calendar SET ".implode(',',$f)." WHERE id=?")->execute($v); }
            else { $keys=implode(',',array_keys($data)); $ph=implode(',',array_fill(0,count($data),'?')); db()->prepare("INSERT INTO academic_calendar ($keys) VALUES ($ph)")->execute(array_values($data)); }
            header("Location: academic-calendar?success=Event+saved."); exit;
        } catch (Exception $e) { $error = $e->getMessage(); }
    }
    if ($postAction === 'delete' && $id) { db()->prepare("DELETE FROM academic_calendar WHERE id=?")->execute([$id]); header("Location: academic-calendar?success=Event+deleted."); exit; }
}
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage academic calendar events and dates</p>
    <a href="academic-calendar?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add Event</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600"><tr>
        <th class="text-left px-5 py-3 font-semibold">Title</th><th class="text-left px-5 py-3 font-semibold">Type</th><th class="text-left px-5 py-3 font-semibold">Dates</th><th class="text-left px-5 py-3 font-semibold">Year / Sem</th><th class="text-left px-5 py-3 font-semibold">Status</th><th class="text-right px-5 py-3 font-semibold">Actions</th>
    </tr></thead>
    <tbody class="divide-y">
    <?php $items = db()->query("SELECT * FROM academic_calendar ORDER BY academic_year DESC, semester, start_date")->fetchAll(); foreach($items as $f): ?>
    <tr class="hover:bg-gray-50">
        <td class="px-5 py-3"><p class="font-medium text-secondary"><?php echo sanitize($f['title']); ?></p><?php if($f['description']): ?><p class="text-xs text-gray-400"><?php echo sanitize(truncateText($f['description'],50)); ?></p><?php endif; ?></td>
        <td class="px-5 py-3"><span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full"><?php echo $eventTypes[$f['event_type']]??ucfirst($f['event_type']); ?></span></td>
        <td class="px-5 py-3 text-gray-600 text-xs"><?php echo formatDate($f['start_date']); ?><?php echo $f['end_date']?' - '.formatDate($f['end_date']):''; ?></td>
        <td class="px-5 py-3 text-gray-600 text-xs"><?php echo $f['academic_year']; ?> / Sem <?php echo $f['semester']; ?></td>
        <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-full <?php echo $f['is_active']?'bg-green-100 text-green-700':'bg-red-100 text-red-700'; ?>"><?php echo $f['is_active']?'Active':'Inactive'; ?></span></td>
        <td class="px-5 py-3 text-right">
            <a href="academic-calendar?action=edit&id=<?php echo $f['id']; ?>" class="text-blue-600 mr-3"><i class="fas fa-edit"></i></a>
            <form method="POST" action="academic-calendar?action=delete&id=<?php echo $f['id']; ?>" class="inline" onsubmit="return confirmDelete()"><input type="hidden" name="action" value="delete"><button class="text-red-500"><i class="fas fa-trash"></i></button></form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($items)): ?><tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">No calendar events yet.</td></tr><?php endif; ?>
    </tbody></table>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php $item=null; if($id){$s=db()->prepare("SELECT * FROM academic_calendar WHERE id=?");$s->execute([$id]);$item=$s->fetch();} ?>
<a href="academic-calendar" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="academic-calendar?action=<?php echo $action; ?>&id=<?php echo $id; ?>" class="max-w-2xl">
    <input type="hidden" name="action" value="save">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div><label class="block text-sm font-semibold text-secondary mb-1">Title *</label><input type="text" name="title" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['title']??''); ?>" placeholder="e.g. First Semester Registration"></div>
        <div><label class="block text-sm font-semibold text-secondary mb-1">Description</label><textarea name="description" rows="3" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['description']??''); ?></textarea></div>
        <div class="grid md:grid-cols-3 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Academic Year *</label><input type="text" name="academic_year" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['academic_year']??date('Y').'/'.(date('Y')+1)); ?>" placeholder="2025/2026"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Semester *</label>
                <select name="semester" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <option value="1" <?php echo ($item['semester']??1)==1?'selected':''; ?>>Semester 1</option>
                    <option value="2" <?php echo ($item['semester']??'')==2?'selected':''; ?>>Semester 2</option>
                </select></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Event Type</label>
                <select name="event_type" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <?php foreach($eventTypes as $k=>$v): ?><option value="<?php echo $k; ?>" <?php echo ($item['event_type']??'other')===$k?'selected':''; ?>><?php echo $v; ?></option><?php endforeach; ?>
                </select></div>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Start Date *</label><input type="date" name="start_date" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo $item['start_date']??''; ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">End Date</label><input type="date" name="end_date" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo $item['end_date']??''; ?>"></div>
        </div>
        <div><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active']??1)?'checked':''; ?> class="rounded"> Active</label></div>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i>Save</button>
    </div>
</form>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
