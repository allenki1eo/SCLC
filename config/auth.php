<?php
/**
 * SCLC Authentication Helper
 */

require_once __DIR__ . '/database.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

class Auth {
    /**
     * Attempt to login
     */
    public static function login($username, $password) {
        try {
            $stmt = db()->prepare("SELECT * FROM admin_users WHERE (username = ? OR email = ?) AND is_active = 1");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();

            if (!$user) {
                return ['success' => false, 'message' => 'Invalid username or email.'];
            }

            // Check if account is locked
            if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
                $remaining = ceil((strtotime($user['locked_until']) - time()) / 60);
                return ['success' => false, 'message' => "Account locked. Try again in {$remaining} minutes."];
            }

            if (!password_verify($password, $user['password'])) {
                // Increment login attempts
                $attempts = $user['login_attempts'] + 1;
                $lockedUntil = null;
                if ($attempts >= 5) {
                    $lockedUntil = date('Y-m-d H:i:s', strtotime('+30 minutes'));
                    $attempts = 0;
                }
                $stmt = db()->prepare("UPDATE admin_users SET login_attempts = ?, locked_until = ? WHERE id = ?");
                $stmt->execute([$attempts, $lockedUntil, $user['id']]);

                return ['success' => false, 'message' => 'Invalid password.'];
            }

            // Successful login
            $stmt = db()->prepare("UPDATE admin_users SET last_login = NOW(), login_attempts = 0, locked_until = NULL WHERE id = ?");
            $stmt->execute([$user['id']]);

            // Set session
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_name'] = $user['full_name'];
            $_SESSION['admin_role'] = $user['role'];
            $_SESSION['admin_avatar'] = $user['avatar'];
            $_SESSION['admin_login_time'] = time();

            // Regenerate session ID for security
            session_regenerate_id(true);

            logActivity($user['id'], 'login', 'User logged in successfully');

            return ['success' => true, 'message' => 'Login successful.'];
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred. Please try again.'];
        }
    }

    /**
     * Logout
     */
    public static function logout() {
        if (isset($_SESSION['admin_id'])) {
            logActivity($_SESSION['admin_id'], 'logout', 'User logged out');
        }
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    /**
     * Check if user is logged in
     */
    public static function check() {
        if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_login_time'])) {
            return false;
        }
        // Check session timeout
        if (time() - $_SESSION['admin_login_time'] > SESSION_LIFETIME) {
            self::logout();
            return false;
        }
        // Refresh session time
        $_SESSION['admin_login_time'] = time();
        return true;
    }

    /**
     * Get current user ID
     */
    public static function userId() {
        return $_SESSION['admin_id'] ?? null;
    }

    /**
     * Get current user role
     */
    public static function role() {
        return $_SESSION['admin_role'] ?? null;
    }

    /**
     * Check if user has required role
     */
    public static function hasRole($roles) {
        if (!is_array($roles)) $roles = [$roles];
        return in_array(self::role(), $roles);
    }

    /**
     * Require authentication - redirect if not logged in
     */
    public static function requireLogin() {
        if (!self::check()) {
            header('Location: ' . ADMIN_URL . '/login');
            exit;
        }
    }

    /**
     * Require specific role
     */
    public static function requireRole($roles) {
        self::requireLogin();
        if (!self::hasRole($roles)) {
            header('Location: ' . ADMIN_URL . '/?error=unauthorized');
            exit;
        }
    }

    /**
     * Change password
     */
    public static function changePassword($userId, $currentPassword, $newPassword) {
        $stmt = db()->prepare("SELECT password FROM admin_users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($currentPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Current password is incorrect.'];
        }

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = db()->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
        $stmt->execute([$hash, $userId]);

        logActivity($userId, 'password_change', 'Password changed');
        return ['success' => true, 'message' => 'Password changed successfully.'];
    }
}
