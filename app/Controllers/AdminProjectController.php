<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;
use App\Traits\SecureFileUpload;
use App\Core\Security;

class AdminProjectController
{
    use SecureFileUpload;

    // نمایش لیست پروژه‌ها
    public function index(): void
    {
        $model = new Project();
        $projects = $model->getAll();
        
        $title = 'Dashboard';
        $content = __DIR__ . '/../Views/admin/dashboard.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    // ایجاد پروژه جدید
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleSave();
            return;
        }

        $project = []; // فرم خالی
        $title = 'New Project';
        $content = __DIR__ . '/../Views/admin/form.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    // ویرایش پروژه
    public function edit(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $model = new Project();
        $project = $model->getById($id);

        if (!$project) {
            $_SESSION['flash_error'] = 'Project not found.';
            header('Location: /admin/projects');
            exit;
        }

        $title = 'Edit Project';
        $content = __DIR__ . '/../Views/admin/form.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    // بروزرسانی پروژه
    public function update(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $this->handleSave($id);
    }

    // حذف پروژه
    public function delete(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $model = new Project();
        
        // دریافت اطلاعات برای حذف تصویر
        $project = $model->getById($id);
        
        if ($project && $model->delete($id)) {
            // حذف تصویر از هاست
            if (!empty($project['image_path'])) {
                // تبدیل آدرس دیتابیس به مسیر فیزیکی
                // مسیر دیتابیس: /uploads/file.webp
                // مسیر فیزیکی: .../public/uploads/file.webp
                $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
                $isPublicRoot = str_ends_with($docRoot, '/public') || str_ends_with($docRoot, '/public_html');
                $realPath = $docRoot . ($isPublicRoot ? '' : '/public') . $project['image_path'];
                
                if (file_exists($realPath)) {
                    @unlink($realPath);
                }
            }
            
            // >>> آپدیت خودکار سایت‌مپ <<<
            $this->updateSitemap();

            $_SESSION['flash_success'] = 'Project deleted successfully.';
        } else {
            $_SESSION['flash_error'] = 'Failed to delete project.';
        }
        
        header('Location: /admin/projects');
        exit;
    }

    // متد کمکی برای ذخیره (مشترک بین Create و Update)
    private function handleSave(?int $id = null): void
    {
        $csrf = $_POST['csrf'] ?? '';
        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'Security Token Error.';
            header('Location: /admin/projects');
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        
        if (empty($title)) {
            $_SESSION['flash_error'] = 'Title is required.';
            header('Location: ' . ($id ? "/admin/projects/edit/$id" : '/admin/projects/create'));
            exit;
        }

        $data = [
            'title' => $title,
            'slug' => $this->slugify($title),
            'description' => trim($_POST['description'] ?? ''),
            'tech_stack' => trim($_POST['tech_stack'] ?? ''),
            'seo_title' => trim($_POST['seo_title'] ?? ''),
            'seo_desc' => trim($_POST['seo_desc'] ?? ''),
            'seo_keywords' => trim($_POST['seo_keywords'] ?? ''),
        ];

        // مدیریت آپلود تصویر
        if (!empty($_FILES['image']['name'])) {
            $upload = $this->uploadImage($_FILES['image']);
            if ($upload['success']) {
                $data['image_path'] = $upload['path'];
                
                // اگر آپدیت است، تصویر قبلی را پاک کن
                if ($id) {
                    $model = new Project();
                    $old = $model->getById($id);
                    if ($old && !empty($old['image_path'])) {
                         $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
                         $isPublicRoot = str_ends_with($docRoot, '/public') || str_ends_with($docRoot, '/public_html');
                         $oldPath = $docRoot . ($isPublicRoot ? '' : '/public') . $old['image_path'];
                         if (file_exists($oldPath)) @unlink($oldPath);
                    }
                }
            } else {
                $_SESSION['flash_error'] = $upload['message'];
                header('Location: ' . ($id ? "/admin/projects/edit/$id" : '/admin/projects/create'));
                exit;
            }
        }

        $model = new Project();
        
        if ($id) {
            $success = $model->update($id, $data);
        } else {
            $success = $model->create($data);
        }

        if ($success) {
            // >>> آپدیت خودکار سایت‌مپ <<<
            $this->updateSitemap();
            
            $_SESSION['flash_success'] = 'Project saved successfully.';
            header('Location: /admin/projects');
        } else {
            $_SESSION['flash_error'] = 'Database Error.';
            header('Location: ' . ($id ? "/admin/projects/edit/$id" : '/admin/projects/create'));
        }
        exit;
    }

    // متد تولید خودکار سایت‌مپ
    private function updateSitemap(): void
    {
        try {
            $projectModel = new Project();
            $projects = $projectModel->getAll();

            // تشخیص آدرس پایه سایت
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $baseUrl = $protocol . '://' . $host;
            
            // ساخت محتوای XML
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

            // 1. صفحه اصلی
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$baseUrl}/</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
            $xml .= "    <changefreq>daily</changefreq>\n";
            $xml .= "    <priority>1.0</priority>\n";
            $xml .= "  </url>\n";

            // 2. صفحات پروژه‌ها
            foreach ($projects as $p) {
                $url = $baseUrl . '/project/' . $p['id'];
                $date = date('Y-m-d', strtotime($p['updated_at'] ?? $p['created_at']));
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$url}</loc>\n";
                $xml .= "    <lastmod>{$date}</lastmod>\n";
                $xml .= "    <changefreq>weekly</changefreq>\n";
                $xml .= "    <priority>0.8</priority>\n";
                $xml .= "  </url>\n";
            }

            $xml .= '</urlset>';

            // پیدا کردن مسیر پوشه public برای ذخیره فایل
            // چون کنترلر در app/Controllers است، باید دو مرحله به عقب برگردیم
            $publicDir = __DIR__ . '/../../public';
            
            // اگر پوشه public نبود (در برخی ساختارهای خاص)، تلاش برای پیدا کردن پوشه جاری اسکریپت
            if (!is_dir($publicDir)) {
                 $publicDir = dirname($_SERVER['SCRIPT_FILENAME']);
            }

            // ذخیره فایل
            @file_put_contents($publicDir . '/sitemap.xml', $xml);

        } catch (\Exception $e) {
            // خطا در تولید سایت‌مپ نباید کل عملیات را متوقف کند، فقط لاگ می‌گیریم
            error_log("Sitemap Auto-Update Failed: " . $e->getMessage());
        }
    }

    private function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9-]/', '-', $text);
        return preg_replace('/-+/', '-', $text) ?: 'project';
    }
}