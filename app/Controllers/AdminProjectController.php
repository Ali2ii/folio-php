<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\Project;
use App\Traits\SecureFileUpload;
use App\Core\App;

class AdminProjectController
{
    use SecureFileUpload;

    // نمایش لیست پروژه‌ها (داشبورد)
    public function index(): void
    {
        $projectModel = new Project();
        $projects = $projectModel->getAll();

        // ارسال متغیرها به ویو
        $title = 'Dashboard';
        $content = __DIR__ . '/../Views/admin/dashboard.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    // ایجاد پروژه جدید (نمایش فرم + پردازش فرم)
    public function create(): void
    {
        // اگر درخواست POST بود (ثبت فرم)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleStore();
            return;
        }

        // نمایش فرم خالی
        $project = [];
        $title = 'Create Project';
        $formAction = App::url('admin/projects'); // آدرس ارسال فرم
        
        $content = __DIR__ . '/../Views/admin/form.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    // پردازش ذخیره پروژه جدید
    private function handleStore(): void
    {
        $csrf = $_POST['csrf'] ?? '';
        
        // اصلاح نام متد: validateCsrfToken
        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'Security Token Error (CSRF). Try again.';
            header('Location: ' . App::url('admin/projects/create'));
            exit;
        }

        // آپلود عکس
        $imagePath = null;
        if (!empty($_FILES['image']['name'])) {
            $uploadResult = $this->uploadFile($_FILES['image']);
            if ($uploadResult['success']) {
                $imagePath = $uploadResult['path'];
            } else {
                $_SESSION['flash_error'] = $uploadResult['message'];
                header('Location: ' . App::url('admin/projects/create'));
                exit;
            }
        }

        // نرمال‌سازی داده‌ها
        $data = [
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'tech_stack' => $this->normalizeTechStack($_POST['tech_stack'] ?? ''),
            'image_path' => $imagePath
        ];

        // ذخیره در دیتابیس
        $model = new Project();
        if ($model->create($data)) {
            $_SESSION['flash_success'] = 'Project created successfully!';
            header('Location: ' . App::url('admin/projects'));
        } else {
            $_SESSION['flash_error'] = 'Database Error: Could not save project.';
            header('Location: ' . App::url('admin/projects/create'));
        }
        exit;
    }

    // ویرایش پروژه
    public function edit(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $model = new Project();
        $project = $model->find($id);

        if (!$project) {
            $_SESSION['flash_error'] = 'Project not found.';
            header('Location: ' . App::url('admin/projects'));
            exit;
        }

        $title = 'Edit Project';
        $formAction = App::url('admin/projects/edit/' . $id);
        
        $content = __DIR__ . '/../Views/admin/form.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    // پردازش آپدیت پروژه
    public function update(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $csrf = $_POST['csrf'] ?? '';

        // اصلاح نام متد
        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'CSRF validation failed.';
            header('Location: ' . App::url('admin/projects/edit/' . $id));
            exit;
        }

        $model = new Project();
        $currentProject = $model->find($id);

        // مدیریت آپلود عکس جدید
        $imagePath = $currentProject['image']; // پیش‌فرض عکس قبلی
        if (!empty($_FILES['image']['name'])) {
            $upload = $this->uploadFile($_FILES['image']);
            if ($upload['success']) {
                // حذف عکس قدیمی اگر وجود دارد
                if (!empty($currentProject['image']) && file_exists(__DIR__ . '/../../public' . $currentProject['image'])) {
                    @unlink(__DIR__ . '/../../public' . $currentProject['image']);
                }
                $imagePath = $upload['path'];
            } else {
                $_SESSION['flash_error'] = $upload['message'];
                header('Location: ' . App::url('admin/projects/edit/' . $id));
                exit;
            }
        }

        $data = [
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'tech_stack' => $this->normalizeTechStack($_POST['tech_stack'] ?? ''),
            'image_path' => $imagePath
        ];

        if ($model->update($id, $data)) {
            $_SESSION['flash_success'] = 'Project updated successfully.';
            header('Location: ' . App::url('admin/projects'));
        } else {
            $_SESSION['flash_error'] = 'Failed to update project.';
            header('Location: ' . App::url('admin/projects/edit/' . $id));
        }
        exit;
    }

    // حذف پروژه
    public function delete(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $csrf = $_POST['csrf'] ?? '';

        // اصلاح نام متد
        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'Invalid CSRF Token.';
            header('Location: ' . App::url('admin/projects'));
            exit;
        }

        $model = new Project();
        $project = $model->find($id);

        if ($project) {
            // حذف عکس از سرور
            if (!empty($project['image']) && file_exists(__DIR__ . '/../../public' . $project['image'])) {
                @unlink(__DIR__ . '/../../public' . $project['image']);
            }
            
            $model->delete($id);
            $_SESSION['flash_success'] = 'Project deleted.';
        } else {
            $_SESSION['flash_error'] = 'Project not found.';
        }

        header('Location: ' . App::url('admin/projects'));
        exit;
    }

    // تبدیل رشته تگ‌ها به JSON
    private function normalizeTechStack(string $input): string
    {
        $tags = array_map('trim', explode(',', $input));
        $tags = array_filter($tags); // حذف خالی‌ها
        return json_encode(array_values($tags), JSON_UNESCAPED_UNICODE);
    }
}