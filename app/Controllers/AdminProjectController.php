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

        $title = 'Dashboard';
        $content = __DIR__ . '/../Views/admin/dashboard.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    // ایجاد پروژه جدید
    public function create(): void
    {
        // اگر فرم ارسال شده بود
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleStore();
            return;
        }

        // نمایش فرم
        $project = [];
        $title = 'Create Project';
        $formAction = '/admin/projects'; // در روتر جدید نیازی به App::url در اکشن فرم نیست چون نسبی عمل میکند
        
        $content = __DIR__ . '/../Views/admin/form.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    // منطق ذخیره پروژه
    private function handleStore(): void
    {
        $csrf = $_POST['csrf'] ?? '';
        
        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'Security Token Error (CSRF). Try again.';
            header('Location: /admin/projects/create');
            exit;
        }

        // آپلود عکس (با متد بهینه‌ساز جدید)
        $imagePath = null;
        if (!empty($_FILES['image']['name'])) {
            // توجه: متد uploadImage را در Trait اضافه کردیم
            $uploadResult = $this->uploadImage($_FILES['image']); 
            if ($uploadResult['success']) {
                $imagePath = $uploadResult['path'];
            } else {
                $_SESSION['flash_error'] = $uploadResult['message'];
                header('Location: /admin/projects/create');
                exit;
            }
        }

        $data = [
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'tech_stack' => $this->normalizeTechStack($_POST['tech_stack'] ?? ''),
            'image_path' => $imagePath,
            'slug' => $this->slugify($_POST['title'] ?? '')
        ];

        $model = new Project();
        if ($model->create($data)) {
            $_SESSION['flash_success'] = 'Project created successfully!';
            header('Location: /admin/projects');
        } else {
            $_SESSION['flash_error'] = 'Database Error: Could not save project.';
            header('Location: /admin/projects/create');
        }
        exit;
    }

    // فرم ویرایش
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
        $formAction = '/admin/projects/edit/' . $id;
        
        $content = __DIR__ . '/../Views/admin/form.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    // منطق آپدیت
    public function update(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $csrf = $_POST['csrf'] ?? '';

        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'CSRF validation failed.';
            header('Location: /admin/projects/edit/' . $id);
            exit;
        }

        $model = new Project();
        $currentProject = $model->getById($id);
        if (!$currentProject) {
            header('Location: /admin/projects'); 
            exit;
        }

        $imagePath = $currentProject['image_path']; 

        // آپلود عکس جدید
        if (!empty($_FILES['image']['name'])) {
            $upload = $this->uploadImage($_FILES['image']);
            if ($upload['success']) {
                // حذف عکس قدیمی
                $oldFile = __DIR__ . '/../../public' . $currentProject['image_path'];
                if (!empty($currentProject['image_path']) && file_exists($oldFile)) {
                    @unlink($oldFile);
                }
                $imagePath = $upload['path'];
            } else {
                $_SESSION['flash_error'] = $upload['message'];
                header('Location: /admin/projects/edit/' . $id);
                exit;
            }
        }

        $data = [
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'tech_stack' => $this->normalizeTechStack($_POST['tech_stack'] ?? ''),
            'image_path' => $imagePath,
            'slug' => $this->slugify($_POST['title'] ?? '')
        ];

        if ($model->update($id, $data)) {
            $_SESSION['flash_success'] = 'Project updated successfully.';
            header('Location: /admin/projects');
        } else {
            $_SESSION['flash_error'] = 'Failed to update project.';
            header('Location: /admin/projects/edit/' . $id);
        }
        exit;
    }

    // حذف پروژه
    public function delete(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $csrf = $_POST['csrf'] ?? '';

        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'Invalid CSRF Token.';
            header('Location: /admin/projects');
            exit;
        }

        $model = new Project();
        $project = $model->getById($id);

        if ($project) {
            // حذف تصویر
            $file = __DIR__ . '/../../public' . $project['image_path'];
            if (!empty($project['image_path']) && file_exists($file)) {
                @unlink($file);
            }
            
            $model->delete($id);
            $_SESSION['flash_success'] = 'Project deleted.';
        } else {
            $_SESSION['flash_error'] = 'Project not found.';
        }

        header('Location: /admin/projects');
        exit;
    }

    // تبدیل تگ‌ها به JSON
    private function normalizeTechStack(string $input): string
    {
        $tags = array_map('trim', explode(',', $input));
        $tags = array_filter($tags);
        return json_encode(array_values($tags), JSON_UNESCAPED_UNICODE);
    }
    
    // ساخت Slug ساده
    private function slugify(string $text): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        return strtolower($text) ?: 'n-a';
    }
}