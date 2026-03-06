<?php
$adminPage = 'pages';
$pageTitle = 'Pages';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    if ($postAction === 'save') {
        $data = [
            'title' => sanitize($_POST['title']),
            'slug' => generateSlug($_POST['title'], 'pages', $id ?: null),
            'excerpt' => sanitize($_POST['excerpt']),
            'content' => $_POST['content'],
            'meta_title' => sanitize($_POST['meta_title']),
            'meta_description' => sanitize($_POST['meta_description']),
            'template' => sanitize($_POST['template']),
            'status' => sanitize($_POST['status']),
            'show_in_menu' => isset($_POST['show_in_menu']) ? 1 : 0,
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'created_by' => Auth::userId(),
        ];
        if ($data['status'] === 'published' && !$id) $data['published_at'] = date('Y-m-d H:i:s');
        if (!empty($_FILES['featured_image']['name'])) {
            $upload = FileUpload::uploadImage($_FILES['featured_image'], 'images');
            if ($upload['success']) $data['featured_image'] = $upload['path'];
        }
        try {
            if ($id) {
                $f=[]; $v=[];
                foreach($data as $k=>$val){$f[]="$k=?";$v[]=$val;} $v[]=$id;
                db()->prepare("UPDATE pages SET ".implode(',',$f)." WHERE id=?")->execute($v);
            } else {
                $keys=implode(',',array_keys($data)); $ph=implode(',',array_fill(0,count($data),'?'));
                db()->prepare("INSERT INTO pages ($keys) VALUES ($ph)")->execute(array_values($data));
            }
            header("Location: page-content?success=Page+saved."); exit;
        } catch (Exception $e) { $error = $e->getMessage(); }
    }
    if ($postAction === 'delete' && $id) {
        db()->prepare("DELETE FROM pages WHERE id=?")->execute([$id]);
        header("Location: page-content?success=Page+deleted."); exit;
    }
}
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage static pages content</p>
    <a href="page-content?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>Add Page</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600"><tr>
        <th class="text-left px-5 py-3 font-semibold">Title</th>
        <th class="text-left px-5 py-3 font-semibold">Slug</th>
        <th class="text-left px-5 py-3 font-semibold">Status</th>
        <th class="text-left px-5 py-3 font-semibold">Menu</th>
        <th class="text-right px-5 py-3 font-semibold">Actions</th>
    </tr></thead>
    <tbody class="divide-y">
    <?php $pages = db()->query("SELECT * FROM pages ORDER BY sort_order, title")->fetchAll(); foreach ($pages as $p): ?>
    <tr class="hover:bg-gray-50">
        <td class="px-5 py-3 font-medium text-secondary"><?php echo sanitize($p['title']); ?></td>
        <td class="px-5 py-3 text-gray-400 font-mono text-xs">/<?php echo sanitize($p['slug']); ?></td>
        <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-full <?php echo $p['status']==='published'?'bg-green-100 text-green-700':($p['status']==='draft'?'bg-yellow-100 text-yellow-700':'bg-gray-100 text-gray-600'); ?>"><?php echo ucfirst($p['status']); ?></span></td>
        <td class="px-5 py-3"><?php echo $p['show_in_menu']?'<i class="fas fa-check text-green-500"></i>':'<i class="fas fa-minus text-gray-300"></i>'; ?></td>
        <td class="px-5 py-3 text-right">
            <a href="page-content?action=edit&id=<?php echo $p['id']; ?>" class="text-blue-600 mr-3"><i class="fas fa-edit"></i></a>
            <form method="POST" action="page-content?action=delete&id=<?php echo $p['id']; ?>" class="inline" onsubmit="return confirmDelete()"><input type="hidden" name="action" value="delete"><button class="text-red-500"><i class="fas fa-trash"></i></button></form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($pages)): ?><tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">No pages yet.</td></tr><?php endif; ?>
    </tbody></table>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php $item=null; if($id){$s=db()->prepare("SELECT * FROM pages WHERE id=?");$s->execute([$id]);$item=$s->fetch();} ?>
<a href="page-content" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="page-content?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="mb-5"><label class="block text-sm font-semibold text-secondary mb-1">Page Title *</label><input type="text" name="title" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['title']??''); ?>"></div>
                <div class="mb-5"><label class="block text-sm font-semibold text-secondary mb-1">Excerpt</label><textarea name="excerpt" rows="2" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['excerpt']??''); ?></textarea></div>
                <div><label class="block text-sm font-semibold text-secondary mb-1">Content *</label><textarea name="content" rows="15" class="w-full border border-gray-200 rounded-lg px-4 py-3 font-mono text-sm"><?php echo $item['content']??''; ?></textarea><p class="text-xs text-gray-400 mt-1">HTML supported.</p></div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-secondary mb-4">SEO</h3>
                <div class="mb-4"><label class="block text-sm font-semibold text-secondary mb-1">Meta Title</label><input type="text" name="meta_title" class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['meta_title']??''); ?>"></div>
                <div><label class="block text-sm font-semibold text-secondary mb-1">Meta Description</label><textarea name="meta_description" rows="2" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['meta_description']??''); ?></textarea></div>
            </div>
        </div>
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-secondary mb-4">Settings</h3>
                <div class="mb-4"><label class="block text-sm font-semibold text-secondary mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                        <?php foreach(['draft','published','archived'] as $s): ?><option value="<?php echo $s; ?>" <?php echo ($item['status']??'draft')===$s?'selected':''; ?>><?php echo ucfirst($s); ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-4"><label class="block text-sm font-semibold text-secondary mb-1">Template</label>
                    <select name="template" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                        <option value="default" <?php echo ($item['template']??'')==='default'?'selected':''; ?>>Default</option>
                        <option value="full_width" <?php echo ($item['template']??'')==='full_width'?'selected':''; ?>>Full Width</option>
                        <option value="sidebar" <?php echo ($item['template']??'')==='sidebar'?'selected':''; ?>>With Sidebar</option>
                    </select>
                </div>
                <div class="mb-4"><label class="block text-sm font-semibold text-secondary mb-1">Sort Order</label><input type="number" name="sort_order" class="w-full border border-gray-200 rounded-lg px-4 py-2.5" value="<?php echo $item['sort_order']??0; ?>"></div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="show_in_menu" value="1" <?php echo !empty($item['show_in_menu'])?'checked':''; ?> class="rounded"> Show in Menu</label>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-secondary mb-4">Featured Image</h3>
                <?php if(!empty($item['featured_image'])): ?><img src="<?php echo $item['featured_image']; ?>" class="w-full h-32 object-cover rounded-lg mb-3"><?php endif; ?>
                <input type="file" name="featured_image" accept="image/*" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
            </div>
            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i><?php echo $id?'Update':'Create'; ?> Page</button>
        </div>
    </div>
</form>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
