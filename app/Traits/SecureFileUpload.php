<?php
declare(strict_types=1);

namespace App\Traits;

use finfo;
use RuntimeException;

trait SecureFileUpload
{
    protected function uploadImage(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Upload error code: ' . $file['error']];
        }

        // Trust the detected MIME type, not the client-supplied filename.
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($mime, $allowed)) {
            return ['success' => false, 'message' => 'Invalid file format.'];
        }

        $baseName = $this->sanitizeFilename(pathinfo($file['name'], PATHINFO_FILENAME));
        $destName = $baseName . '-' . bin2hex(random_bytes(6)) . '.webp';

        // Keep uploads next to the entry script for shared-hosting compatibility.
        $scriptDir = dirname($_SERVER['SCRIPT_FILENAME']); 
        $uploadDir = $scriptDir . '/uploads';

        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }
        
        $destPath = $uploadDir . '/' . $destName;

        // Re-encode to WebP to normalize the image and strip embedded metadata.
        try {
            $image = match ($mime) {
                'image/jpeg' => imagecreatefromjpeg($file['tmp_name']),
                'image/png'  => imagecreatefrompng($file['tmp_name']),
                'image/gif'  => imagecreatefromgif($file['tmp_name']),
                'image/webp' => imagecreatefromwebp($file['tmp_name']),
                default => throw new RuntimeException('Unsupported image type')
            };

            if (!$image) throw new RuntimeException('Failed to process image');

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
                $image = $resized;
            }

            if (!imagewebp($image, $destPath, 80)) {
                throw new RuntimeException('Failed to save WebP file');
            }

        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Processing error: ' . $e->getMessage()];
        }

        $dbPath = '/uploads/' . $destName;

        return ['success' => true, 'path' => $dbPath, 'mime' => 'image/webp'];
    }

    protected function sanitizeFilename(string $name): string
    {
        $name = str_replace(' ', '-', $name);
        return preg_replace('/[^A-Za-z0-9_\.-]/', '', $name) ?: 'image';
    }
    
}