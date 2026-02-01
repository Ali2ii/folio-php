<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;

class FrontController
{
    public function show(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $model = new Project();
        
        // استفاده از متد getById که در مدل آپدیت شده وجود دارد
        $project = $model->getById($id);

        if (!$project) {
            http_response_code(404);
            require __DIR__ . '/../Views/public/404.php'; // یا هر فایل 404 که دارید
            return;
        }

        // نمایش فایل ویو پروژه
        require __DIR__ . '/../Views/project.php';
    }
}