<?php
$adminPage = 'news';
$pageTitle = 'News & Articles';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = [
            'category_id' => !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
            'title' => sanitize($_POST['title']),
            'slug' => generateSlug($_POST['title'], 'news', $id ?: null),
            'excerpt' => sanitize($_POST['excerpt']),
            'content' => $_POST['content'], // Allow HTML
            'status' => sanitize($_POST['status']),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'is_pinned' => isset($_POST['is_pinned']) ? 1 : 0,
            'author_id' => Auth::userId(),
        ];

        if ($data['status'] === 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        // Handle image upload
        if (!empty($_FILES['featured_image']['name'])) {
            $upload = FileUpload::uploadImage($_FILES['featured_image'], 'news');
            if ($upload['success']) {
                $data['featured_image'] = $upload['path'];
            }
        }

        try {
            if ($id) {
                // Update
                $fields = [];
                $values = [];
                foreach ($data as $key => $value) {
                    $fields[] = "$key = ?";
                    $values[] = $value;
                }
                $values[] = $id;
                $sql = "UPDATE news SET " . implode(', ', $fields) . " WHERE id = ?";
                db()->prepare($sql)->execute($values);
                $msg = 'Article updated successfully.';
            } else {
                // Insert
                $fields = implode(', ', array_keys($data));
                $placeholders = implode(', ', array_fill(0, count($data), '?'));
                $sql = "INSERT INTO news ($fields) VALUES ($placeholders)";
                db()->prepare($sql)->execute(array_values($data));
                $msg = 'Article created successfully.';
            }
            header("Location: news?success=" . urlencode($msg));
            exit;
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }

    if ($postAction === 'delete' && $id) {
        try {
            db()->prepare("DELETE FROM news WHERE id = ?")->execute([$id]);
            header("Location: news?success=" . urlencode('Article deleted.'));
            exit;
        } catch (Exception $e) {
            header("Location: news?error=" . urlencode('Delete failed.'));
            exit;
        }
    }
}

// Fetch categories for dropdowns
$categories = db()->query("SELECT * FROM news_categories ORDER BY sort_order")->fetchAll();
?>

<?php if ($action === 'list'): ?>
<!-- News List -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <p class="text-gray-500 text-sm">Manage news articles and announcements</p>
    <a href="news?action=add" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition">
        <i class="fas fa-plus mr-2"></i>Add Article
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Title</th>
                    <th class="text-left px-5 py-3 font-semibold">Category</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-left px-5 py-3 font-semibold">Date</th>
                    <th class="text-right px-5 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php
                $newsList = db()->query("SELECT n.*, c.name as category_name, c.color as category_color FROM news n LEFT JOIN news_categories c ON n.category_id = c.id ORDER BY n.created_at DESC")->fetchAll();
                foreach ($newsList as $item):
                ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <?php if ($item['featured_image']): ?>
                            <img src="<?php echo $item['featured_image']; ?>" class="w-12 h-12 rounded-lg object-cover">
                            <?php else: ?>
                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center"><i class="fas fa-image text-gray-300"></i></div>
                            <?php endif; ?>
                            <div>
                                <p class="font-medium text-secondary"><?php echo sanitize($item['title']); ?></p>
                                <?php if ($item['is_featured']): ?><span class="text-xs text-accent"><i class="fas fa-star"></i> Featured</span><?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        <?php if ($item['category_name']): ?>
                        <span class="text-xs px-2 py-1 rounded-full text-white" style="background:<?php echo $item['category_color']; ?>"><?php echo sanitize($item['category_name']); ?></span>
                        <?php else: ?>
                        <span class="text-gray-400">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-1 rounded-full <?php
                            echo match($item['status']) {
                                'published' => 'bg-green-100 text-green-700',
                                'draft' => 'bg-yellow-100 text-yellow-700',
                                'archived' => 'bg-gray-100 text-gray-600',
                                default => 'bg-gray-100 text-gray-600'
                            };
                        ?>"><?php echo ucfirst($item['status']); ?></span>
                    </td>
                    <td class="px-5 py-3 text-gray-500"><?php echo formatDate($item['created_at']); ?></td>
                    <td class="px-5 py-3 text-right">
                        <a href="news?action=edit&id=<?php echo $item['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-3" title="Edit"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="news?action=delete&id=<?php echo $item['id']; ?>" class="inline" onsubmit="return confirmDelete()">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="text-red-500 hover:text-red-700" title="Delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($newsList)): ?>
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">No articles found. <a href="news?action=add" class="text-primary">Add one now</a>.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
<?php
$item = null;
if ($action === 'edit' && $id) {
    $stmt = db()->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) { header('Location: news?error=Article not found'); exit; }
}
?>
<!-- Add/Edit Form -->
<div class="flex items-center justify-between mb-6">
    <a href="news" class="text-sm text-gray-500 hover:text-primary transition"><i class="fas fa-arrow-left mr-1"></i> Back to News</a>
</div>

<form method="POST" action="news?action=<?php echo $action; ?>&id=<?php echo $id; ?>" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save">
    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-secondary mb-1">Title *</label>
                    <input type="text" name="title" required class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:border-primary focus:ring-2 focus:ring-primary/20" value="<?php echo sanitize($item['title'] ?? ''); ?>" placeholder="Article title">
                </div>
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-secondary mb-1">Excerpt</label>
                    <textarea name="excerpt" rows="2" class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:border-primary focus:ring-2 focus:ring-primary/20" placeholder="Brief summary..."><?php echo sanitize($item['excerpt'] ?? ''); ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary mb-1">Content *</label>
                    <textarea name="content" rows="15" class="w-full border border-gray-200 rounded-lg px-4 py-3 font-mono text-sm focus:border-primary focus:ring-2 focus:ring-primary/20" placeholder="Full article content (HTML supported)..."><?php echo $item['content'] ?? ''; ?></textarea>
                    <p class="text-xs text-gray-400 mt-1">HTML tags are supported for formatting.</p>
                </div>
            </div>
        </div>

        <!-- Sidebar Options -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-secondary mb-4">Publish Settings</h3>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-secondary mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                        <option value="draft" <?php echo ($item['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        <option value="published" <?php echo ($item['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
                        <option value="archived" <?php echo ($item['status'] ?? '') === 'archived' ? 'selected' : ''; ?>>Archived</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-secondary mb-1">Category</label>
                    <select name="category_id" class="w-full border border-gray-200 rounded-lg px-4 py-2.5">
                        <option value="">— Select —</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($item['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>><?php echo sanitize($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_featured" value="1" <?php echo !empty($item['is_featured']) ? 'checked' : ''; ?> class="rounded">
                        Featured Article
                    </label>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_pinned" value="1" <?php echo !empty($item['is_pinned']) ? 'checked' : ''; ?> class="rounded">
                        Pin to Top
                    </label>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-bold text-secondary mb-4">Featured Image</h3>
                <?php if (!empty($item['featured_image'])): ?>
                <img src="<?php echo $item['featured_image']; ?>" class="w-full h-40 object-cover rounded-lg mb-3">
                <?php endif; ?>
                <input type="file" name="featured_image" accept="image/*" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white py-3 rounded-lg font-bold transition">
                <i class="fas fa-save mr-2"></i> <?php echo $id ? 'Update' : 'Create'; ?> Article
            </button>
        </div>
    </div>
</form>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
