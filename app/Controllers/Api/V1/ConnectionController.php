<?php
namespace App\Controllers\Api\V1;

class ConnectionController extends ApiBaseController {
    
    public function index() {
        // تست اتصال و نمایش اطلاعات سرور
        $info = [
            'server_time' => date('Y-m-d H:i:s'),
            'api_version' => 'v1',
            'client_ip' => $_SERVER['REMOTE_ADDR'],
            'status' => 'active'
        ];

        return $this->successResponse($info, "اتصال به API برقرار است.");
    }
}