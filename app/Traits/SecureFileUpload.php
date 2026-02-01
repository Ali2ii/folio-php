<?php
declare(strict_types=1);

namespace App\Traits;

use finfo;
use RuntimeException;
use GdImage;

trait SecureFileUpload
{
    // ... (متدهای resolveUploadDir, ensureUploadDir, sanitizeFilename ثابت می‌مانند) ...
    // کدهای قبلی را اینجا کپی کنید یا نگه دارید، تغییر اصلی در متد uploadImage است:

    // متدهای کمکی که قبلاً داشتید باید باشند (برای خلاصه شدن اینجا تکرار نکردم)
    protected function resolveUploadDir(): string { /* ... همان کد قبلی ... */ 
        $docRoot = rtrim(str_replace('\\', '/', (string)($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
        $scriptDir = rtrim(dirname(str_replace('\\', '/', (string)$_SERVER['SCRIPT_NAME'])), '/');
        $base = $scriptDir === '/' ? '' : $scriptDir;
        $abs = $docRoot . $base . '/uploads';
        if ($docRoot && is_dir($docRoot)) return $abs;
        return rtrim(__DIR__ . '/../../public/uploads', '/');
    }
    
    protected function ensureUploadDir(string $dir): void { /* ... همان کد قبلی ... */
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $ht = $dir . '/.htaccess';
        if (!file_exists($ht)) @file_put_contents($ht, "Deny from all\n<FilesMatch \.(webp|jpg|jpeg|png|gif)$>\nAllow from all\n</FilesMatch>");
    }
    
    protected function sanitizeFilename(string $name): string { /* ... همان کد قبلی ... */ 
        return preg_replace('/[^A-Za-z0-9_\.-]/', '_', $name) ?: 'file';
    }

    /**
     * آپلود، تغییر سایز و تبدیل به WebP
     */
    protected function uploadImage(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Upload error'];
        }

        $tmpName = $file['tmp_name'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpName);

        // فرمت‌های مجاز برای تبدیل
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($mime, $allowed)) {
            return ['success' => false, 'message' => 'Invalid file type'];
        }

        // ساخت نام فایل جدید با پسوند .webp
        $baseName = $this->sanitizeFilename(pathinfo($file['name'], PATHINFO_FILENAME));
        $destName = $baseName . '-' . bin2hex(random_bytes(6)) . '.webp';
        
        $uploadDir = $this->resolveUploadDir();
        $this->ensureUploadDir($uploadDir);
        $destPath = rtrim($uploadDir, '/') . '/' . $destName;

        // --- پردازش تصویر (Resize + Convert to WebP) ---
        try {
            // 1. ایجاد منبع تصویر از فایل اصلی
            $image = match ($mime) {
                'image/jpeg' => imagecreatefromjpeg($tmpName),
                'image/png'  => imagecreatefrompng($tmpName),
                'image/gif'  => imagecreatefromgif($tmpName),
                'image/webp' => imagecreatefromwebp($tmpName),
                default => throw new RuntimeException('Unsupported image type')
            };

            if (!$image) throw new RuntimeException('Failed to load image');

            // 2. تغییر سایز (اگر عرض بیشتر از 1200px باشد)
            $maxWidth = 1200;
            $width = imagesx($image);
            $height = imagesy($image);

            if ($width > $maxWidth) {
                $newWidth = $maxWidth;
                $newHeight = (int)(($height / $width) * $newWidth);
                $resized = imagecreatetruecolor($newWidth, $newHeight);

                // حفظ شفافیت (Transparency) برای PNG/WebP
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                
                imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagedestroy($image);
                $image = $resized;
            }

            // 3. ذخیره با فرمت WebP (کیفیت 80)
            if (!imagewebp($image, $destPath, 80)) {
                throw new RuntimeException('Failed to save WebP');
            }
            imagedestroy($image);

        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Image processing failed: ' . $e->getMessage()];
        }

        // ساخت URL عمومی
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $urlBase = rtrim(dirname($scriptName), '/');
        $publicUrl = ($urlBase === '/' ? '' : $urlBase) . '/uploads/' . $destName;

        return ['success' => true, 'path' => $publicUrl, 'mime' => 'image/webp'];
    }
}