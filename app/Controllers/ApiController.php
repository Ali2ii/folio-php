<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;

final class ApiController
{
    public function getProjects(): void
    {
        // تنظیم هدر JSON
        header('Content-Type: application/json; charset=utf-8');
        
        try {
            $model = new Project();
            $projects = $model->getAll();
            
            echo json_encode([
                'status' => 'success',
                'count' => count($projects),
                'data' => $projects
            ], JSON_UNESCAPED_UNICODE);
            
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Server Error'
            ]);
        }
        exit;
    }
}