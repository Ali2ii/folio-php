<?php
declare(strict_types=1);

namespace App\Traits;

use finfo;
use RuntimeException;

trait SecureFileUpload
{
    // Resolve absolute upload directory based on server document root and detected base path
    protected function resolveUploadDir(): string
    {
        $docRoot = rtrim(str_replace('\\', '/', (string)($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
        $scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
        $scriptDir = rtrim(dirname($scriptName), '/');

        // Detect base path if app is served from a subdirectory
        // If SCRIPT_NAME is like /subdir/public/index.php -> base = /subdir/public
        $base = $scriptDir === '/' ? '' : $scriptDir;

        // Prefer /uploads under the detected base path served by web server
        // e.g., /var/www/html/subdir/public/uploads
        $abs = $docRoot . $base . '/uploads';
        if ($docRoot && is_dir($docRoot)) {
            return $abs;
        }

        // Fallback to project-relative path (works in CLI or non-standard setups)
        $fallback = realpath(__DIR__ . '/../../public');
        return rtrim(($fallback ?: __DIR__ . '/../../public'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads';
    }

    protected function ensureUploadDir(string $dir): void
    {
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $ht = rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '.htaccess';
        if (!file_exists($ht)) {
            @file_put_contents($ht, "<FilesMatch \.php$>\n  Deny from all\n</FilesMatch>\nAddType text/plain .php\nOptions -ExecCGI\n");
        }
    }

    protected function sanitizeFilename(string $name): string
    {
        $name = preg_replace('/[^A-Za-z0-9_\.-]/', '_', $name) ?? 'file';
        $name = trim($name, '._');
        if ($name === '') { $name = 'file'; }
        return $name;
    }

    /**
     * Upload an image using absolute system paths while returning the public URL path.
     *
     * @param array $file The $_FILES['image'] array
     * @return array { success: bool, path?: string, mime?: string, message?: string }
     */
    protected function uploadImage(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Upload error'];
        }

        $tmpName = (string)($file['tmp_name'] ?? '');
        $origName = (string)($file['name'] ?? '');

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string)($finfo->file($tmpName) ?: '');
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
        ];
        if (!isset($allowed[$mime])) {
            return ['success' => false, 'message' => 'Invalid file type'];
        }

        $base = pathinfo($origName, PATHINFO_FILENAME);
        $safeBase = $this->sanitizeFilename($base);
        $ext = $allowed[$mime];
        $destName = $safeBase . '-' . bin2hex(random_bytes(8)) . '.' . $ext;

        // Absolute directory on disk
        $uploadDir = $this->resolveUploadDir();
        $this->ensureUploadDir($uploadDir);
        $destPath = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $destName;

        // Public URL path (what goes in DB)
        $scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = rtrim(dirname($scriptName), '/');
        $publicUrl = ($base === '/' ? '' : $base) . '/uploads/' . $destName;
        if ($publicUrl === '') { $publicUrl = '/uploads/' . $destName; }

        if (!@move_uploaded_file($tmpName, $destPath)) {
            // Throwing an exception includes exact paths for easier debugging
            $msg = 'Failed to move uploaded file to: ' . $destPath . ' (tmp: ' . $tmpName . ')';
            throw new RuntimeException($msg);
        }

        return ['success' => true, 'path' => $publicUrl, 'mime' => $mime];
    }
}
