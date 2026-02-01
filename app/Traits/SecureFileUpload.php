<?php
declare(strict_types=1);

namespace App\Traits;

trait SecureFileUpload
{
    /**
     * مدیریت آپلود فایل امن
     * * @param array $file آرایه $_FILES['input_name']
     * @param string $directory پوشه مقصد (پیش‌فرض: uploads)
     * @return array [success => bool, message => string, path => string]
     */
    protected function uploadFile(array $file, string $directory = 'uploads'): array
    {
        // 1. بررسی ارورهای اولیه PHP
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'File upload error code: ' . $file['error']];
        }

        // 2. بررسی نوع فایل (MIME Type)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($mimeType, $allowedTypes)) {
            return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, WEBP allowed.'];
        }

        // 3. بررسی سایز (مثلاً حداکثر 5 مگابایت)
        if ($file['size'] > 5 * 1024 * 1024) {
            return ['success' => false, 'message' => 'File is too large (Max 5MB).'];
        }

        // 4. ساخت نام یکتا و مسیر
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('proj_', true) . '.' . $extension;
        
        // مسیر فیزیکی روی سرور
        $publicPath = __DIR__ . '/../../public/';
        $uploadDir = $publicPath . $directory;

        // اگر پوشه نبود، بساز
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $destination = $uploadDir . '/' . $filename;

        // 5. انتقال فایل
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return [
                'success' => true, 
                'path' => '/' . $directory . '/' . $filename, // مسیری که در دیتابیس ذخیره می‌شود
                'message' => 'Uploaded successfully'
            ];
        }

        return ['success' => false, 'message' => 'Failed to move uploaded file. Check permissions.'];
    }
}