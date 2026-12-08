<?php
namespace App\Traits;

trait ApiResponse {

    /**
     * @param mixed $data
     * @param string|null $message
     * @param int $statusCode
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
     * @param string $message
     * @param int $statusCode
     * @param mixed $errorCode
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

    private function setHeaders($statusCode) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
    }
}