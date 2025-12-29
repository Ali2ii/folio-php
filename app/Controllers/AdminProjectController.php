<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\Project;
use App\Traits\SecureFileUpload;

final class AdminProjectController
{
    use SecureFileUpload;

    private Project $projects;

    public function __construct()
    {
        Security::startSecureSession();
        $this->projects = new Project();
    }

    private function requireAuth(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }
    }

    private function normalizeProjectPost(array $post): array
    {
        $data = $post;
        // Normalize slug
        $data['slug'] = trim((string)($post['slug'] ?? ''));
        // Normalize tech_stack (accept array or string). Store as comma-separated string for DB compatibility.
        $rawStack = $post['tech_stack'] ?? '';
        if (is_array($rawStack)) {
            $stack = array_values(array_filter(array_map('strval', $rawStack), fn($v) => trim($v) !== ''));
            $data['tech_stack'] = implode(',', $stack);
        } else {
            $data['tech_stack'] = trim((string)$rawStack);
        }
        return $data;
    }

    public function index(): void
    {
        $this->requireAuth();
        $projects = $this->projects->getAll();
        require __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function create(): void
    {
        $this->requireAuth();
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $data = $_POST;
            if (!Security::validateCsrf(isset($data['csrf']) && is_string($data['csrf']) ? $data['csrf'] : null)) {
                $_SESSION['flash_error'] = 'Invalid CSRF token';
                header('Location: /admin/projects/create');
                exit;
            }

            // Handle optional image upload
            if (isset($_FILES['image']) && is_array($_FILES['image']) && (int)($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $upload = $this->uploadImage($_FILES['image']);
                if (!$upload['success']) {
                    $_SESSION['flash_error'] = $upload['message'] ?? 'Image upload failed';
                    header('Location: /admin/projects/create');
                    exit;
                }
                $data['image_path'] = (string)$upload['path'];
            }

            // Ensure slug and tech_stack are passed to model
            $data = $this->normalizeProjectPost($data);

            $this->projects->create($data);
            $_SESSION['flash_success'] = 'Project created successfully';
            header('Location: /admin/projects');
            exit;
        }

        // GET request -> render form
        require __DIR__ . '/../Views/admin/form.php';
    }

    public function edit(array $params): void
    {
        $this->requireAuth();
        $id = isset($params['id']) ? (int)$params['id'] : 0;
        $project = $this->projects->getById($id);
        if (!$project) {
            http_response_code(404);
            require __DIR__ . '/../Views/public/404.php';
            return;
        }
        require __DIR__ . '/../Views/admin/form.php';
    }

    public function update(array $params): void
    {
        $this->requireAuth();
        $data = $_POST;
        if (!Security::validateCsrf(isset($data['csrf']) && is_string($data['csrf']) ? $data['csrf'] : null)) {
            $_SESSION['flash_error'] = 'Invalid CSRF token';
            header('Location: /admin/projects');
            exit;
        }
        $id = isset($params['id']) ? (int)$params['id'] : 0;

        // Handle optional image upload (replace existing path if a new image is provided)
        if (isset($_FILES['image']) && is_array($_FILES['image']) && (int)($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = $this->uploadImage($_FILES['image']);
            if (!$upload['success']) {
                $_SESSION['flash_error'] = $upload['message'] ?? 'Image upload failed';
                header('Location: /admin/projects/edit/' . $id);
                exit;
            }
            $data['image_path'] = (string)$upload['path'];
        }

        // Ensure slug and tech_stack are passed to model
        $data = $this->normalizeProjectPost($data);

        $this->projects->update($id, $data);
        $_SESSION['flash_success'] = 'Project updated successfully';
        header('Location: /admin/projects');
        exit;
    }

    public function delete(array $params): void
    {
        $this->requireAuth();
        $data = $_POST;
        if (!Security::validateCsrf(isset($data['csrf']) && is_string($data['csrf']) ? $data['csrf'] : null)) {
            $_SESSION['flash_error'] = 'Invalid CSRF token';
            header('Location: /admin/projects');
            exit;
        }
        $id = isset($params['id']) ? (int)$params['id'] : 0;
        $this->projects->delete($id);
        $_SESSION['flash_success'] = 'Project deleted';
        header('Location: /admin/projects');
        exit;
    }
}
