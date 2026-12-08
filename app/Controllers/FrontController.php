<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;
use App\Models\Setting;

class FrontController
{
    public function show(array $params): void
    {
        $slug = $params['slug'] ?? ''; 
        
        $model = new Project();
        
        $project = $model->getBySlug($slug);

        if (!$project) {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            return;
        }

        $settings = (new Setting())->getAll();

        require __DIR__ . '/../Views/project.php';
    }
}