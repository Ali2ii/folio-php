<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;
use App\Models\Analytics;
use App\Core\Security;

// Manual include keeps the trait available on shared hosts with incomplete autoloading.
require_once __DIR__ . '/../Traits/SecureFileUpload.php';

class AdminProjectController
{
    use \App\Traits\SecureFileUpload;

    public function index(): void
    {
        try {
            $pModel = new Project();
            $projects = $pModel->getAll();

            $aModel = new Analytics();
            
            $stats = $aModel->getGeneralStats();
            
            $chartData = $aModel->getLast7DaysTraffic();
            
            $topPages = $aModel->getTopPages();
            
            $recentVisitors = $aModel->getUniqueVisitors(5);

            $chartLabels = [];
            $chartValues = [];
            foreach ($chartData as $row) {
                $chartLabels[] = date('M d', strtotime($row['date']));
                $chartValues[] = $row['count'];
            }

            $title = 'Dashboard & Analytics';
            $content = __DIR__ . '/../Views/admin/dashboard.php';
            
            if (!file_exists($content)) {
                throw new \Exception("View file not found: " . $content);
            }

            require __DIR__ . '/../Views/layouts/admin.php';

        } catch (\Throwable $e) {
            echo "<div style='background:#ef4444; color:white; padding:20px; font-family:sans-serif; margin:20px; border-radius:10px;'>";
            echo "<h1 style='margin-top:0'>Error Occurred!</h1>";
            echo "<strong>Message:</strong> " . $e->getMessage() . "<br>";
            echo "<strong>File:</strong> " . $e->getFile() . "<br>";
            echo "<strong>Line:</strong> " . $e->getLine() . "<br>";
            echo "<pre style='background:#7f1d1d; padding:10px; overflow:auto; margin-top:10px;'>" . $e->getTraceAsString() . "</pre>";
            echo "</div>";
            die();
        }
    }

    public function allVisitors(): void
    {
        $aModel = new Analytics();
        $visitors = $aModel->getAllVisitors();

        $title = 'All Visitors';
        $content = __DIR__ . '/../Views/admin/visitors.php';

        require __DIR__ . '/../Views/layouts/admin.php';
    }

    public function visitorDetails(array $params): void
    {
        $uuid = $params['uuid'] ?? '';
        if (empty($uuid)) {
            header('Location: /admin/projects');
            exit;
        }

        $aModel = new Analytics();
        $history = $aModel->getVisitorHistory($uuid);
        
        $visitorInfo = $history[0] ?? [];

        $title = 'Visitor Journey';
        $content = __DIR__ . '/../Views/admin/visitor_details.php'; 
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
            $_SESSION['flash_error'] = 'Project not found.';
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
            $_SESSION['flash_success'] = 'Project deleted.';
        }
        header('Location: /admin/projects');
        exit;
    }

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

        $userSlug = trim($_POST['slug'] ?? '');
        $baseSlug = !empty($userSlug) ? $this->slugify($userSlug) : $this->slugify($title);
        if (empty($baseSlug)) $baseSlug = 'project-' . time();

        $model = new Project();
        $slug = $baseSlug;
        $counter = 1;
        while ($model->isSlugTaken($slug, $id)) {
            $slug = $baseSlug . '-' . ++$counter;
        }

        $data = [
            'title' => $title,
            'slug' => $slug,
            'description' => trim($_POST['description'] ?? ''),
            'tech_stack' => trim($_POST['tech_stack'] ?? ''),
            'seo_title' => trim($_POST['seo_title'] ?? ''),
            'seo_desc' => trim($_POST['seo_desc'] ?? ''),
            'seo_keywords' => trim($_POST['seo_keywords'] ?? ''),
        ];

        if (!empty($_FILES['image']['name'])) {
            $upload = $this->uploadImage($_FILES['image']);
            if ($upload['success']) {
                $data['image_path'] = $upload['path'];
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
        $_SESSION['flash_success'] = 'Project saved successfully.';
        header('Location: /admin/projects');
        exit;
    }

    private function updateSitemap(): void
    {
        try {
            $model = new Project();
            $projects = $model->getAll();

            $baseUrl = rtrim((string)($_ENV['APP_URL'] ?? ''), '/');
            if ($baseUrl === '') {
                $baseUrl = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'example.com');
            }
            if (!preg_match('#^https?://#i', $baseUrl)) {
                $baseUrl = 'https://' . $baseUrl;
            }
            
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            $xml .= "  <url>\n    <loc>{$baseUrl}/</loc>\n    <changefreq>daily</changefreq>\n    <priority>1.0</priority>\n  </url>\n";
            
            foreach ($projects as $p) {
                $slug = $p['slug'] ?: $p['id'];
                $url = $baseUrl . '/project/' . $slug;
                $date = date('Y-m-d', strtotime($p['updated_at'] ?? $p['created_at']));
                $xml .= "  <url>\n    <loc>{$url}</loc>\n    <lastmod>{$date}</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.8</priority>\n  </url>\n";
            }
            $xml .= '</urlset>';

            $publicDir = __DIR__ . '/../../public';
            if (!is_dir($publicDir)) $publicDir = dirname($_SERVER['SCRIPT_FILENAME']);
            @file_put_contents($publicDir . '/sitemap.xml', $xml);
        } catch (\Exception $e) {
            error_log("Sitemap Error: " . $e->getMessage());
        }
    }

    private function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9-]/', '-', $text);
        return preg_replace('/-+/', '-', $text) ?: '';
    }
}