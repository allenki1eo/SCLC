<?php
$adminPage = 'gallery';
$pageTitle = 'Gallery';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save_album') {
        $name = sanitize($_POST['title']);
        $slug = generateSlug($name, 'gallery_albums', $id ?: null);
        $desc = sanitize($_POST['description'] ?? '');
        $active = isset($_POST['is_active']) ? 1 : 0;

        $coverPath = null;
        if (!empty($_FILES['cover_image']['name'])) {
            $upload = FileUpload::uploadImage($_FILES['cover_image'], 'gallery');
            if ($upload['success']) $coverPath = $upload['path'];
        }

        if ($id) {
            $sql = "UPDATE gallery_albums SET title = ?, slug = ?, description = ?, is_active = ?";
            $params = [$name, $slug, $desc, $active];
            if ($coverPath) { $sql .= ", cover_image = ?"; $params[] = $coverPath; }
            $sql .= " WHERE id = ?"; $params[] = $id;
            db()->prepare($sql)->execute($params);
        } else {
            db()->prepare("INSERT INTO gallery_albums (title, slug, description, cover_image, is_active) VALUES (?,?,?,?,?)")->execute([$name, $slug, $desc, $coverPath, $active]);
        }
        header("Location: gallery?success=Album+saved."); exit;
    }

    if ($postAction === 'upload_images' && $id) {
        $albumId = $id;
        $files = $_FILES['images'];
        $uploaded = 0;
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
            $file = ['name' => $files['name'][$i], 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i]];
            $upload = FileUpload::uploadImage($file, 'gallery');
            if ($upload['success']) {
                db()->prepare("INSERT INTO gallery_images (album_id, file_path, mime_type, file_size, uploaded_by) VALUES (?,?,?,?,?)")->execute([$albumId, $upload['path'], $upload['mime_type'], $upload['size'], Auth::userId()]);
                $uploaded++;
            }
        }
        header("Location: gallery?action=view&id=$albumId&success=" . urlencode("$uploaded images uploaded.")); exit;
    }

    if ($postAction === 'delete_image') {
        $imgId = (int)$_POST['image_id'];
        $img = db()->prepare("SELECT * FROM gallery_images WHERE id = ?"); $img->execute([$imgId]); $img = $img->fetch();
        if ($img) {
            FileUpload::delete($img['file_path']);
            db()->prepare("DELETE FROM gallery_images WHERE id = ?")->execute([$imgId]);
        }
        header("Location: gallery?action=view&id=" . ($img['album_id'] ?? 0) . "&success=Image+deleted."); exit;
    }

    if ($postAction === 'delete_album' && $id) {
        db()->prepare("DELETE FROM gallery_images WHERE album_id = ?")->execute([$id]);
        db()->prepare("DELETE FROM gallery_albums WHERE id = ?")->execute([$id]);
        header("Location: gallery?success=Album+deleted."); exit;
    }
}
?>

<?php if ($action === 'list'): ?>
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500 text-sm">Manage photo albums and gallery images</p>
    <a href="gallery?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition"><i class="fas fa-plus mr-2"></i>New Album</a>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php
    $albums = db()->query("SELECT a.*, (SELECT COUNT(*) FROM gallery_images WHERE album_id = a.id) as photo_count FROM gallery_albums a ORDER BY a.sort_order")->fetchAll();
    foreach ($albums as $album):
    ?>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
        <div class="h-40 bg-gray-100">
            <?php if ($album['cover_image']): ?>
            <img src="<?php echo $album['cover_image']; ?>" class="w-full h-full object-cover">
            <?php else: ?>
            <div class="w-full h-full flex items-center justify-center"><i class="fas fa-images text-4xl text-gray-300"></i></div>
            <?php endif; ?>
        </div>
        <div class="p-4">
            <p class="font-bold text-secondary"><?php echo sanitize($album['title']); ?></p>
            <p class="text-xs text-gray-400 mt-1"><?php echo $album['photo_count']; ?> photos</p>
            <div class="flex gap-3 mt-3 pt-3 border-t text-sm">
                <a href="gallery?action=view&id=<?php echo $album['id']; ?>" class="text-primary"><i class="fas fa-eye mr-1"></i>View</a>
                <a href="gallery?action=edit&id=<?php echo $album['id']; ?>" class="text-blue-600"><i class="fas fa-edit mr-1"></i>Edit</a>
                <form method="POST" action="gallery?action=delete&id=<?php echo $album['id']; ?>" class="inline" onsubmit="return confirmDelete('Delete album and all photos?')">
                    <input type="hidden" name="action" value="delete_album">
                    <button class="text-red-500"><i class="fas fa-trash mr-1"></i>Delete</button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($albums)): ?>
    <div class="col-span-full text-center py-8 text-gray-400">No albums. <a href="gallery?action=add" class="text-primary">Create one</a>.</div>
    <?php endif; ?>
</div>

<?php elseif ($action === 'view' && $id): ?>
<?php
$album = db()->prepare("SELECT * FROM gallery_albums WHERE id = ?"); $album->execute([$id]); $album = $album->fetch();
$images = db()->prepare("SELECT * FROM gallery_images WHERE album_id = ? ORDER BY sort_order"); $images->execute([$id]); $images = $images->fetchAll();
?>
<div class="flex justify-between items-center mb-6">
    <div>
        <a href="gallery" class="text-sm text-gray-500 hover:text-primary"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        <h3 class="font-bold text-secondary text-lg mt-2"><?php echo sanitize($album['title']); ?></h3>
    </div>
</div>

<!-- Upload Form -->
<form method="POST" action="gallery?action=upload&id=<?php echo $id; ?>" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm p-6 mb-6">
    <input type="hidden" name="action" value="upload_images">
    <div class="flex flex-wrap items-end gap-4">
        <div class="flex-1">
            <label class="block text-sm font-semibold text-secondary mb-1">Upload Photos</label>
            <input type="file" name="images[]" accept="image/*" multiple required class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
        </div>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-lg text-sm font-medium transition"><i class="fas fa-upload mr-1"></i> Upload</button>
    </div>
</form>

<!-- Images Grid -->
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3">
    <?php foreach ($images as $img): ?>
    <div class="relative group rounded-lg overflow-hidden h-40">
        <img src="<?php echo $img['file_path']; ?>" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
            <form method="POST" onsubmit="return confirmDelete('Delete this image?')">
                <input type="hidden" name="action" value="delete_image">
                <input type="hidden" name="image_id" value="<?php echo $img['id']; ?>">
                <button class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm"><i class="fas fa-trash mr-1"></i>Delete</button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($images)): ?>
    <div class="col-span-full text-center py-8 text-gray-400">No photos in this album. Upload some above.</div>
    <?php endif; ?>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php
$item = null;
if ($id) { $stmt = db()->prepare("SELECT * FROM gallery_albums WHERE id = ?"); $stmt->execute([$id]); $item = $stmt->fetch(); }
?>
<a href="gallery" class="text-sm text-gray-500 hover:text-primary mb-6 inline-block"><i class="fas fa-arrow-left mr-1"></i> Back</a>
<form method="POST" action="gallery?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data" class="max-w-2xl">
    <input type="hidden" name="action" value="save_album">
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Album Title *</label>
            <input type="text" name="title" required class="w-full border border-gray-200 rounded-lg px-4 py-3" value="<?php echo sanitize($item['title'] ?? ''); ?>">
        </div>
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full border border-gray-200 rounded-lg px-4 py-3"><?php echo sanitize($item['description'] ?? ''); ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold text-secondary mb-1">Cover Image</label>
            <?php if (!empty($item['cover_image'])): ?>
            <img src="<?php echo $item['cover_image']; ?>" class="w-40 h-28 object-cover rounded-lg mb-2">
            <?php endif; ?>
            <input type="file" name="cover_image" accept="image/*" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php echo ($item['is_active'] ?? 1) ? 'checked' : ''; ?> class="rounded"> Active</label>
        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-bold transition"><i class="fas fa-save mr-2"></i>Save Album</button>
    </div>
</form>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
