<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;
use App\Traits\SecureFileUpload;
use App\Core\Security;
use App\Models\Analytics;

class AdminProjectController
{
    use SecureFileUpload;

    // ... (متدهای index, create, edit, delete بدون تغییر بمانند) ...
    // فقط متد handleSave را جایگزین کنید:

    private function handleSave(?int $id = null): void
    {
        $csrf = $_POST['csrf'] ?? '';
        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'Token Error.';
            header('Location: /admin/projects');
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        if (empty($title)) {
            $_SESSION['flash_error'] = 'Title required.';
            header('Location: ' . ($id ? "/admin/projects/edit/$id" : '/admin/projects/create'));
            exit;
        }

        // >>> منطق ترکیبی اسلاگ (Manual + Automatic) <<<
        // 1. اگر کاربر اسلاگ وارد کرده بود، آن را تمیز کن
        $userSlug = trim($_POST['slug'] ?? '');

        if (!empty($userSlug)) {
            $baseSlug = $this->slugify($userSlug);
        } else {
            // 2. اگر خالی بود، از روی تایتل بساز
            $baseSlug = $this->slugify($title);
        }

        // اگر باز هم خالی شد (مثلا تایتل فقط کاراکتر خاص بود)، یک چیز رندوم بساز
        if (empty($baseSlug)) $baseSlug = 'project-' . time();

        // 3. بررسی یکتایی (Unique Check)
        $model = new Project();
        $slug = $baseSlug;
        $counter = 1;

        // تا وقتی تکراری است، عدد اضافه کن
        while ($model->isSlugTaken($slug, $id)) {
            $slug = $baseSlug . '-' . ++$counter;
        }

        $data = [
            'title' => $title,
            'slug' => $slug, // اسلاگ نهایی
            'description' => trim($_POST['description'] ?? ''),
            'tech_stack' => trim($_POST['tech_stack'] ?? ''),
            'seo_title' => trim($_POST['seo_title'] ?? ''),
            'seo_desc' => trim($_POST['seo_desc'] ?? ''),
            'seo_keywords' => trim($_POST['seo_keywords'] ?? ''),
        ];

        // مدیریت عکس
        if (!empty($_FILES['image']['name'])) {
            $upload = $this->uploadImage($_FILES['image']);
            if ($upload['success']) {
                $data['image_path'] = $upload['path'];
                // حذف عکس قدیمی در صورت آپدیت
                if ($id) {
                    $old = $model->getById($id);
                    if ($old && !empty($old['image_path'])) {
                        $path = __DIR__ . '/../../public' . $old['image_path'];
                        if (file_exists($path)) @unlink($path);
                    }
                }
            } else {
                $_SESSION['flash_error'] = $upload['message'];
                header('Location: ' . ($id ? "/admin/projects/edit/$id" : '/admin/projects/create'));
                exit;
            }
        }

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->create($data);
        }

        $this->updateSitemap();
        $_SESSION['flash_success'] = 'Saved successfully.';
        header('Location: /admin/projects');
        exit;
    }

    // ... (بقیه متدها مثل updateSitemap و slugify بدون تغییر) ...
    // اگر ندارید بگویید تا کامل بفرستم

    // این متد را حتما داشته باشید:
    private function updateSitemap(): void
    { /* ... کد قبلی ... */
    }

    private function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9-]/', '-', $text);
        return preg_replace('/-+/', '-', $text) ?: '';
    }

    // متد index, create, edit, delete, update را هم اگر ندارید بفرستم؟
    // (چون قبلا فرستادم فرض بر این است که دارید)
    // برای اطمینان این‌ها را هم می‌گذارم که ساختار کلاس کامل باشد:
    public function visitorDetails(array $params): void
    {
        $uuid = $params['uuid'] ?? '';
        if (empty($uuid)) {
            header('Location: /admin/projects');
            exit;
        }

        $aModel = new \App\Models\Analytics();
        // گرفتن تمام تاریخچه این کاربر
        $history = $aModel->getVisitorHistory($uuid);

        // اطلاعات کلی کاربر (از اولین رکورد)
        $visitorInfo = $history[0] ?? [];

        $title = 'Visitor Details';
        // ویوی جدید که الان می‌سازیم
        $content = __DIR__ . '/../Views/admin/visitor_details.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    public function index(): void
    {
        $pModel = new Project();
        $projects = $pModel->getAll();

        $aModel = new \App\Models\Analytics();
        $stats = $aModel->getGeneralStats();
        $chartData = $aModel->getLast7DaysTraffic();
        $topPages = $aModel->getTopPages();

        // >>> اضافه شده: لیست آخرین کاربران یکتا <<<
        $recentVisitors = $aModel->getUniqueVisitors(10);

        // داده‌های نمودار
        $chartLabels = [];
        $chartValues = [];
        foreach ($chartData as $row) {
            $chartLabels[] = date('M d', strtotime($row['date']));
            $chartValues[] = $row['count'];
        }

        $title = 'Dashboard & Analytics';
        $content = __DIR__ . '/../Views/admin/dashboard.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleSave();
            return;
        }
        $project = [];
        $title = 'New Project';
        $content = __DIR__ . '/../Views/admin/form.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }
    public function edit(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $model = new Project();
        $project = $model->getById($id);
        if (!$project) {
            header('Location: /admin/projects');
            exit;
        }
        $title = 'Edit Project';
        $content = __DIR__ . '/../Views/admin/form.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }
    public function update(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $this->handleSave($id);
    }
    public function delete(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $model = new Project();
        $project = $model->getById($id);
        if ($project && $model->delete($id)) {
            if (!empty($project['image_path'])) {
                $path = __DIR__ . '/../../public' . $project['image_path'];
                if (file_exists($path)) @unlink($path);
            }
            $this->updateSitemap();
            $_SESSION['flash_success'] = 'Deleted.';
        }
        header('Location: /admin/projects');
        exit;
    }
}
