<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;
use App\Models\Setting;

class FrontController
{
    // پارامتر ورودی حالا شامل ['slug' => '...'] است
    public function show(array $params): void
    {
        // دریافت اسلاگ از آدرس
        $slug = $params['slug'] ?? ''; 
        
        $model = new Project();
        
        // >>> استفاده از متد جدید getBySlug <<<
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