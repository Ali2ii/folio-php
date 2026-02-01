<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;
use App\Models\Setting; // اضافه شده

final class ApiController
{
    public function getProjects(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $pModel = new Project();
            $sModel = new Setting();

            echo json_encode([
                'status' => 'success',
                'profile' => $sModel->getAll(), // اضافه کردن تنظیمات به API
                'projects' => $pModel->getAll()
            ], JSON_UNESCAPED_UNICODE);
            
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Server Error']);
        }
        exit;
    }
}