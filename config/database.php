<?php
/**
 * SCLC Database Configuration
 * Update these values with your actual database credentials
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'sclc_cms');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_URL', 'http://localhost/sclc-website');
define('ADMIN_URL', SITE_URL . '/admin');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB

// Session Configuration
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_NAME', 'SCLC_SESSION');

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
            ];
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            die("Database connection failed. Please check your configuration.");
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    // Prevent cloning
    private function __clone() {}

    // Prevent unserialization
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

/**
 * Helper function to get DB connection
 */
function db() {
    return Database::getInstance()->getConnection();
}

/**
 * Get a site setting value
 */
function getSetting($key, $default = '') {
    static $cache = [];
    if (isset($cache[$key])) {
        return $cache[$key];
    }
    try {
        $stmt = db()->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        $value = $result ? $result['setting_value'] : $default;
        $cache[$key] = $value;
        return $value;
    } catch (Exception $e) {
        return $default;
    }
}

/**
 * Get all settings in a group
 */
function getSettingsByGroup($group) {
    try {
        $stmt = db()->prepare("SELECT setting_key, setting_value FROM site_settings WHERE setting_group = ?");
        $stmt->execute([$group]);
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Update a site setting
 */
function updateSetting($key, $value, $userId = null) {
    try {
        $stmt = db()->prepare("UPDATE site_settings SET setting_value = ?, updated_by = ? WHERE setting_key = ?");
        return $stmt->execute([$value, $userId, $key]);
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Log admin activity
 */
function logActivity($userId, $action, $description = '') {
    try {
        $stmt = db()->prepare("INSERT INTO admin_activity_log (user_id, action, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $userId,
            $action,
            $description,
            $_SERVER['REMOTE_ADDR'] ?? '',
            $_SERVER['HTTP_USER_AGENT'] ?? ''
        ]);
    } catch (Exception $e) {
        error_log("Failed to log activity: " . $e->getMessage());
    }
}

/**
 * Generate a unique slug
 */
function generateSlug($text, $table = '', $excludeId = null) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text), '-'));
    if ($table) {
        $original = $slug;
        $counter = 1;
        while (true) {
            $sql = "SELECT id FROM {$table} WHERE slug = ?";
            $params = [$slug];
            if ($excludeId) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }
            $stmt = db()->prepare($sql);
            $stmt->execute($params);
            if (!$stmt->fetch()) break;
            $slug = $original . '-' . $counter++;
        }
    }
    return $slug;
}

/**
 * Generate application number
 */
function generateApplicationNumber() {
    $year = date('Y');
    $stmt = db()->prepare("SELECT COUNT(*) as count FROM applications WHERE academic_year LIKE ?");
    $stmt->execute([$year . '%']);
    $result = $stmt->fetch();
    $number = ($result['count'] ?? 0) + 1;
    return 'SCLC-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
}

/**
 * Sanitize input
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Format date for display
 */
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

/**
 * Truncate text
 */
function truncateText($text, $length = 150) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}
