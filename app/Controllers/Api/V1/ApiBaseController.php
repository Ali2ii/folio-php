<?php
namespace App\Controllers\Api\V1;

// نکته: خط زیر حذف شد چون شما کلاس Controller پایه ندارید
// use App\Core\Controller; 
use App\Traits\ApiResponse;

class ApiBaseController { // ارث‌بری (extends) حذف شد
    use ApiResponse;

    public function __construct() {
        // ۱. مدیریت CORS برای موبایل
        $allowedOrigins = [
            'http://localhost:3002', 
            'http://192.168.0.112:3002',
            'capacitor://localhost'
        ];

        // هندل کردن Origin
        if (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], $allowedOrigins)) {
            header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Max-Age: 86400');
        }

        // هندل کردن Preflight Request (OPTIONS)
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
                header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");         

            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
                header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");

            exit(0);
        }
    }
}