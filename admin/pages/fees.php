<?php
$adminPage = 'fees';
$pageTitle = 'Fee Structures';
include __DIR__ . '/../includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$programs = db()->query("SELECT id, name FROM programs WHERE is_active=1 ORDER BY name")->fetchAll();
$feeTypes = ['tuition'=>'Tuition','registration'=>'Registration','examination'=>'Examination','library'=>'Library','ict'=>'ICT','hostel'=>'Hostel','medical'=>'Medical','student_union'=>'Student Union','graduation'=>'Graduation','other'=>'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    if ($postAction === 'save') {
        $data = [
            'program_id'=>(int)$_POST['program_id'],
            'academic_year'=>sanitize($_POST['academic_year']),
            'fee_type'=>sanitize($_POST['fee_type']),
            'fee_name'=>sanitize($_POST['fee_name']),
            'amount'=>(float)$_POST['amount'],
            'currency'=>sanitize($_POST['currency'] ?? 'TZS'),
            'semester'=>!empty($_POST['semester'])?(int)$_POST['semester']:null,
            'is_mandatory'=>isset($_POST['is_mandatory'])?1:0,
            'notes'=>sanitize($_POST['notes'] ?? ''),
            'is_active'=>isset($_POST['is_active'])?1:0
        ];
        try {
            if ($id) { $f=[]; $v=[]; foreach($data as $k=>$val){$f[]="$k=?";$v[]=$val;} $v[]=$id; db()->prepare("UPDATE fee_structures SET ".implode(',',$f)." WHERE id=?")->execute($v); }
            else { $keys=implode(',',array_keys($data)); $ph=implode(',',array_fill(0,count($data),'?')); db()->prepare("INSERT INTO fee_structures ($keys) VALUES ($ph)")->execute(array_values($data)); }
            header("Location: fees?success=Fee+saved."); exit;
        } catch (Exception $e) { $error = $e->getMessage(); }
    }
    if ($postAction === 'delete' && $id) { db()->prepare("DELETE FROM fee_structures WHERE id=?")->execute([$id]); header("Location: fees?success=Fee+deleted."); exit; }
}
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage fee structures for all programs</p>
    <a href="fees?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add Fee</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600"><tr>
        <th class="text-left px-5 py-3 font-semibold">Fee Name</th><th class="text-left px-5 py-3 font-semibold">Program</th><th class="text-left px-5 py-3 font-semibold">Type</th><th class="text-left px-5 py-3 font-semibold">Amount</th><th class="text-left px-5 py-3 font-semibold">Year</th><th class="text-left px-5 py-3 font-semibold">Status</th><th class="text-right px-5 py-3 font-semibold">Actions</th>
    </tr></thead>
    <tbody class="divide-y">
    <?php $fees = db()->query("SELECT f.*, p.name as program_name FROM fee_structures f JOIN programs p ON f.program_id=p.id ORDER BY f.academic_year DESC, p.name, f.fee_type")->fetchAll(); foreach($fees as $f): ?>
    <tr class="hover:bg-gray-50">
        <td class="px-5 py-3"><p class="font-medium text-secondary"><?php echo sanitize($f['fee_name']); ?></p><?php if($f['is_mandatory']): ?><span class="text-xs text-red-500">Mandatory</span><?php endif; ?></td>
        <td class="px-5 py-3 text-gray-600 text-xs"><?php echo sanitize($f['program_name']); ?></td>
        <td class="px-5 py-3"><span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full"><?php echo $feeTypes[$f['fee_type']]??ucfirst($f['fee_type']); ?></span></td>
        <td class="px-5 py-3 font-medium text-secondary"><?php echo $f['currency'].' '.number_format($f['amount']); ?></td>
        <td class="px-5 py-3 text-gray-600 text-xs"><?php echo $f['academic_year']; ?><?php echo $f['semester']?' (Sem '.$f['semester'].')':''; ?></td>
        <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-full <?php echo $f['is_active']?'bg-green-100 text-green-700':'bg-red-100 text-red-700'; ?>"><?php echo $f['is_active']?'Active':'Inactive'; ?></span></td>
        <td class="px-5 py-3 text-right">
            <a href="fees?action=edit&id=<?php echo $f['id']; ?>" class="text-blue-600 mr-3"><i class="fas fa-edit"></i></a>
            <form method="POST" action="fees?action=delete&id=<?php echo $f['id']; ?>" class="inline" onsubmit="return confirmDelete()"><input type="hidden" name="action" value="delete"><button class="text-red-500"><i class="fas fa-trash"></i></button></form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($fees)): ?><tr><td colspan="7" class="px-5 py-8 text-center text-gray-400">No fee structures yet.</td></tr><?php endif; ?>
    </tbody></table>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php $item=null; if($id){$s=db()->prepare("SELECT * FROM fee_structures WHERE id=?");$s->execute([$id]);$item=$s->fetch();} ?>
<a href="fees" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="fees?action=<?php echo $action; ?>&id=<?php echo $id; ?>" class="max-w-2xl">
    <input type="hidden" name="action" value="save">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div><label class="block text-sm font-semibold text-secondary mb-1">Fee Name *</label><input type="text" name="fee_name" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['fee_name']??''); ?>" placeholder="e.g. Tuition Fee - Semester 1"></div>
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Program *</label>
                <select name="program_id" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <option value="">Select Program</option>
                    <?php foreach($programs as $p): ?><option value="<?php echo $p['id']; ?>" <?php echo ($item['program_id']??'')==$p['id']?'selected':''; ?>><?php echo sanitize($p['name']); ?></option><?php endforeach; ?>
                </select></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Fee Type</label>
                <select name="fee_type" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <?php foreach($feeTypes as $k=>$v): ?><option value="<?php echo $k; ?>" <?php echo ($item['fee_type']??'tuition')===$k?'selected':''; ?>><?php echo $v; ?></option><?php endforeach; ?>
                </select></div>
        </div>
        <div class="grid md:grid-cols-3 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Amount *</label><input type="number" step="0.01" name="amount" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo $item['amount']??''; ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Currency</label><input type="text" name="currency" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['currency']??'TZS'); ?>"></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Academic Year *</label><input type="text" name="academic_year" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['academic_year']??date('Y').'/'.(date('Y')+1)); ?>" placeholder="2025/2026"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-semibold text-secondary mb-1">Semester</label>
                <select name="semester" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                    <option value="">Per Year</option>
                    <option value="1" <?php echo ($item['semester']??'')==1?'selected':''; ?>>Semester 1</option>
                    <option value="2" <?php echo ($item['semester']??'')==2?'selected':''; ?>>Semester 2</option>
                </select></div>
            <div><label class="block text-sm font-semibold text-secondary mb-1">Notes</label><input type="text" name="notes" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['notes']??''); ?>"></div>
        </div>
        <div class="flex gap-4">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_mandatory" value="1" <?php echo ($item['is_mandatory']??1)?'checked':''; ?> class="rounded"> Mandatory</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active']??1)?'checked':''; ?> class="rounded"> Active</label>
        </div>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i>Save</button>
    </div>
</form>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
