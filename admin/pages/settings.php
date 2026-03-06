<?php
$adminPage = 'settings';
$pageTitle = 'Site Settings';
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../../config/upload.php';

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group = $_POST['group'] ?? 'general';
    $settings = $_POST['settings'] ?? [];

    foreach ($settings as $key => $value) {
        updateSetting($key, $value, Auth::userId());
    }

    // Handle logo upload
    if (!empty($_FILES['site_logo']['name'])) {
        $upload = FileUpload::uploadImage($_FILES['site_logo'], 'images');
        if ($upload['success']) {
            updateSetting('site_logo', $upload['path'], Auth::userId());
        }
    }

    logActivity(Auth::userId(), 'settings_update', "Updated $group settings");
    header("Location: settings?tab=$group&success=" . urlencode('Settings updated successfully.'));
    exit;
}

$tab = $_GET['tab'] ?? 'general';

$tabs = [
    'general' => ['icon' => 'fa-cog', 'label' => 'General'],
    'contact' => ['icon' => 'fa-phone', 'label' => 'Contact'],
    'social' => ['icon' => 'fa-share-alt', 'label' => 'Social Media'],
    'about' => ['icon' => 'fa-info-circle', 'label' => 'About'],
    'stats' => ['icon' => 'fa-chart-bar', 'label' => 'Statistics'],
    'spiritual' => ['icon' => 'fa-cross', 'label' => 'Spiritual'],
    'admission' => ['icon' => 'fa-graduation-cap', 'label' => 'Admission'],
];

$settings = [];
$stmt = db()->prepare("SELECT * FROM site_settings WHERE setting_group = ? ORDER BY id");
$stmt->execute([$tab]);
$settings = $stmt->fetchAll();
?>

<!-- Tabs -->
<div class="flex flex-wrap gap-2 mb-6">
    <?php foreach ($tabs as $key => $info): ?>
    <a href="settings?tab=<?php echo $key; ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition <?php echo $tab === $key ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50'; ?>">
        <i class="fas <?php echo $info['icon']; ?> mr-1"></i> <?php echo $info['label']; ?>
    </a>
    <?php endforeach; ?>
</div>

<!-- Settings Form -->
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="group" value="<?php echo $tab; ?>">

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="grid gap-5">
            <?php foreach ($settings as $setting): ?>
            <div class="grid md:grid-cols-3 gap-4 items-start py-3 border-b border-gray-50 last:border-0">
                <div>
                    <label class="font-semibold text-secondary text-sm"><?php echo sanitize($setting['label']); ?></label>
                    <?php if ($setting['description']): ?>
                    <p class="text-xs text-gray-400 mt-1"><?php echo sanitize($setting['description']); ?></p>
                    <?php endif; ?>
                </div>
                <div class="md:col-span-2">
                    <?php switch ($setting['setting_type']):
                        case 'textarea': ?>
                            <textarea name="settings[<?php echo $setting['setting_key']; ?>]" rows="3" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm"><?php echo sanitize($setting['setting_value']); ?></textarea>
                        <?php break;
                        case 'boolean': ?>
                            <select name="settings[<?php echo $setting['setting_key']; ?>]" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm">
                                <option value="1" <?php echo $setting['setting_value'] == '1' ? 'selected' : ''; ?>>Yes / Enabled</option>
                                <option value="0" <?php echo $setting['setting_value'] == '0' ? 'selected' : ''; ?>>No / Disabled</option>
                            </select>
                        <?php break;
                        case 'number': ?>
                            <input type="number" name="settings[<?php echo $setting['setting_key']; ?>]" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm" value="<?php echo sanitize($setting['setting_value']); ?>">
                        <?php break;
                        case 'image': ?>
                            <?php if ($setting['setting_value']): ?>
                            <img src="<?php echo $setting['setting_value']; ?>" class="h-16 mb-2 rounded">
                            <?php endif; ?>
                            <input type="hidden" name="settings[<?php echo $setting['setting_key']; ?>]" value="<?php echo sanitize($setting['setting_value']); ?>">
                            <?php if ($setting['setting_key'] === 'site_logo'): ?>
                            <input type="file" name="site_logo" accept="image/*" class="w-full text-sm border border-gray-200 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
                            <?php endif; ?>
                        <?php break;
                        default: ?>
                            <input type="<?php echo $setting['setting_type'] === 'email' ? 'email' : ($setting['setting_type'] === 'url' ? 'url' : 'text'); ?>" name="settings[<?php echo $setting['setting_key']; ?>]" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm" value="<?php echo sanitize($setting['setting_value']); ?>">
                    <?php endswitch; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-6 pt-4 border-t">
            <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-2.5 rounded-lg font-medium transition">
                <i class="fas fa-save mr-2"></i> Save Settings
            </button>
        </div>
    </div>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
