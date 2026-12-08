<?php
namespace App\Controllers\Api\V1;

use App\Traits\ApiResponse;

class ApiBaseController {
    use ApiResponse;

    public function __construct() {
        $allowedOrigins = array_values(array_filter(array_map(
            'trim',
            explode(',', (string)($_ENV['CORS_ALLOWED_ORIGINS'] ?? ''))
        )));

        if ($allowedOrigins === []) {
            $allowedOrigins = ['http://localhost:3000'];
        }

        if (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], $allowedOrigins, true)) {
            header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
            header('Vary: Origin');
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Max-Age: 86400');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
            header("Access-Control-Allow-Headers: Content-Type, X-API-KEY, Authorization");

            exit(0);
        }
    }
}