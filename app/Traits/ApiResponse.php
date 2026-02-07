<?php
namespace App\Traits;

trait ApiResponse {

    /**
     * ارسال پاسخ موفقیت‌آمیز
     * @param mixed $data داده‌های اصلی
     * @param string|null $message پیام نمایشی
     * @param int $statusCode کد وضعیت HTTP
     */
    protected function successResponse($data = null, $message = null, $statusCode = 200) {
        $this->setHeaders($statusCode);
        
        echo json_encode([
            'success' => true,
            'status' => $statusCode,
            'message' => $message,
            'data' => $data,
            'error_code' => null
        ]);
        exit;
    }

    /**
     * ارسال پاسخ خطا
     * @param string $message پیام خطا
     * @param int $statusCode کد وضعیت HTTP
     * @param mixed $errorCode کد داخلی خطا برای دیباگ
     */
    protected function errorResponse($message, $statusCode = 400, $errorCode = null) {
        $this->setHeaders($statusCode);

        echo json_encode([
            'success' => false,
            'status' => $statusCode,
            'message' => $message,
            'data' => null,
            'error_code' => $errorCode
        ]);
        exit;
    }

    /**
     * تنظیم هدرهای ضروری
     */
    private function setHeaders($statusCode) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        // تنظیمات امنیتی هدرها
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
    }
}