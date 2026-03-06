<?php
/**
 * SCLC File Upload Handler
 */

require_once __DIR__ . '/database.php';

class FileUpload {
    private static $allowedImages = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
    private static $allowedDocs = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

    /**
     * Upload an image file
     */
    public static function uploadImage($file, $subfolder = 'images', $maxWidth = 1200) {
        return self::upload($file, $subfolder, self::$allowedImages, $maxWidth);
    }

    /**
     * Upload a document file
     */
    public static function uploadDocument($file, $subfolder = 'documents') {
        return self::upload($file, $subfolder, array_merge(self::$allowedImages, self::$allowedDocs));
    }

    /**
     * Core upload method
     */
    private static function upload($file, $subfolder, $allowedTypes, $maxWidth = null) {
        // Validate file
        if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            $errors = [
                UPLOAD_ERR_INI_SIZE => 'File exceeds server limit.',
                UPLOAD_ERR_FORM_SIZE => 'File exceeds form limit.',
                UPLOAD_ERR_PARTIAL => 'File only partially uploaded.',
                UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
            ];
            $msg = $errors[$file['error']] ?? 'Upload error.';
            return ['success' => false, 'message' => $msg];
        }

        // Check file size
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            $maxMB = MAX_UPLOAD_SIZE / (1024 * 1024);
            return ['success' => false, 'message' => "File exceeds {$maxMB}MB limit."];
        }

        // Check MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        if (!in_array($mimeType, $allowedTypes)) {
            return ['success' => false, 'message' => 'File type not allowed.'];
        }

        // Generate unique filename
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = uniqid('sclc_') . '_' . time() . '.' . $ext;

        // Ensure upload directory exists
        $uploadPath = UPLOAD_DIR . $subfolder . '/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $destination = $uploadPath . $filename;

        // Move file
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['success' => false, 'message' => 'Failed to save file.'];
        }

        // Resize image if needed
        if ($maxWidth && in_array($mimeType, self::$allowedImages) && $mimeType !== 'image/svg+xml') {
            self::resizeImage($destination, $maxWidth);
        }

        $relativePath = '/uploads/' . $subfolder . '/' . $filename;

        return [
            'success' => true,
            'message' => 'File uploaded successfully.',
            'filename' => $filename,
            'path' => $relativePath,
            'full_path' => $destination,
            'mime_type' => $mimeType,
            'size' => $file['size']
        ];
    }

    /**
     * Resize image proportionally
     */
    private static function resizeImage($filePath, $maxWidth) {
        $info = getimagesize($filePath);
        if (!$info || $info[0] <= $maxWidth) return;

        $mime = $info['mime'];
        $width = $info[0];
        $height = $info[1];

        $newWidth = $maxWidth;
        $newHeight = (int)($height * ($maxWidth / $width));

        $src = null;
        switch ($mime) {
            case 'image/jpeg': $src = imagecreatefromjpeg($filePath); break;
            case 'image/png': $src = imagecreatefrompng($filePath); break;
            case 'image/gif': $src = imagecreatefromgif($filePath); break;
            case 'image/webp': $src = imagecreatefromwebp($filePath); break;
        }
        if (!$src) return;

        $dst = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency for PNG/GIF
        if ($mime === 'image/png' || $mime === 'image/gif') {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        switch ($mime) {
            case 'image/jpeg': imagejpeg($dst, $filePath, 85); break;
            case 'image/png': imagepng($dst, $filePath, 8); break;
            case 'image/gif': imagegif($dst, $filePath); break;
            case 'image/webp': imagewebp($dst, $filePath, 85); break;
        }

        imagedestroy($src);
        imagedestroy($dst);
    }

    /**
     * Delete a file
     */
    public static function delete($relativePath) {
        $fullPath = realpath(__DIR__ . '/..' . $relativePath);
        if ($fullPath && file_exists($fullPath) && strpos($fullPath, realpath(UPLOAD_DIR)) === 0) {
            return unlink($fullPath);
        }
        return false;
    }
}
