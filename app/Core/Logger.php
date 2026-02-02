<?php
namespace App\Core;

class Logger
{
    private static $logFile = __DIR__ . '/../../storage/logs/error.log';

    public static function log($message, $level = 'ERROR')
    {
        // مطمئن شو پوشه وجود دارد
        if (!file_exists(dirname(self::$logFile))) {
            mkdir(dirname(self::$logFile), 0777, true);
        }

        $date = date('Y-m-d H:i:s');
        $formattedMessage = "[$date] [$level] $message" . PHP_EOL;

        // افزودن به انتهای فایل (Append)
        file_put_contents(self::$logFile, $formattedMessage, FILE_APPEND);
    }

    public static function error(\Throwable $e)
    {
        $message = sprintf(
            "Exception: %s in %s:%d\nStack Trace: %s\n-------------------",
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString()
        );
        self::log($message, 'CRITICAL');
    }
}