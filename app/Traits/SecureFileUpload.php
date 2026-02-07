<?php
declare(strict_types=1);

namespace App\Traits;

use finfo;
use RuntimeException;
use GdImage;

trait SecureFileUpload
{
    protected function uploadImage(array $file): array
    {
        // 1. بررسی خطا
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Upload error code: ' . $file['error']];
        }

        // محدودیت سایز فایل (۵ مگابایت)
        $maxSize = 5 * 1024 * 1024;
        if (($file['size'] ?? 0) > $maxSize) {
            return ['success' => false, 'message' => 'File size exceeds 5MB limit.'];
        }

        // 2. بررسی فرمت
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($mime, $allowed)) {
            return ['success' => false, 'message' => 'Invalid file format.'];
        }

        // 3. ساخت نام فایل
        $baseName = $this->sanitizeFilename(pathinfo($file['name'], PATHINFO_FILENAME));
        $destName = $baseName . '-' . bin2hex(random_bytes(6)) . '.webp';

        // 4. >>> اصلاح مسیر برای InfinityFree <<<
        // به جای استفاده از آدرس‌های پیچیده سرور، از مسیر نسبی اسکریپت استفاده می‌کنیم.
        // این یعنی پوشه uploads دقیقا کنار index.php ساخته می‌شود.
        $scriptDir = dirname($_SERVER['SCRIPT_FILENAME']); 
        $uploadDir = $scriptDir . '/uploads';

        // ساخت پوشه (بدون ساخت .htaccess مزاحم)
        if (!is_dir($uploadDir)) {
            // سطح دسترسی 0755 استانداردترین حالت برای InfinityFree است
            @mkdir($uploadDir, 0755, true);
        }
        
        $destPath = $uploadDir . '/' . $destName;

        // 5. پردازش تصویر (تبدیل به WebP)
        try {
            $image = match ($mime) {
                'image/jpeg' => imagecreatefromjpeg($file['tmp_name']),
                'image/png'  => imagecreatefrompng($file['tmp_name']),
                'image/gif'  => imagecreatefromgif($file['tmp_name']),
                'image/webp' => imagecreatefromwebp($file['tmp_name']),
                default => throw new RuntimeException('Unsupported image type')
            };

            if (!$image) throw new RuntimeException('Failed to process image');

            // تغییر سایز
            $maxWidth = 1200;
            $width = imagesx($image);
            $height = imagesy($image);

            if ($width > $maxWidth) {
                $newWidth = $maxWidth;
                $newHeight = (int)(($height / $width) * $newWidth);
                $resized = imagecreatetruecolor($newWidth, $newHeight);
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                // imagedestroy($image);
                $image = $resized;
            }

            // ذخیره
            if (!imagewebp($image, $destPath, 80)) {
                throw new RuntimeException('Failed to save WebP file');
            }
            // imagedestroy($image);

        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Processing error: ' . $e->getMessage()];
        }

        // 6. بازگشت مسیر برای دیتابیس
        $dbPath = '/uploads/' . $destName;

        return ['success' => true, 'path' => $dbPath, 'mime' => 'image/webp'];
    }

    protected function sanitizeFilename(string $name): string
    {
        $name = str_replace(' ', '-', $name);
        return preg_replace('/[^A-Za-z0-9_\.-]/', '', $name) ?: 'image';
    }
    
    // متد ensureUploadDir حذف شد چون در هاست‌های رایگان دردسر ایجاد می‌کرد
}
