<?php
namespace App\Core;

class RateLimiter
{
    private $db;
    private $ip;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    // بررسی وضعیت بلاک
    public function isBlocked(): bool
    {
        $stmt = $this->db->prepare("SELECT locked_until FROM login_attempts WHERE ip_address = ?");
        $stmt->execute([$this->ip]);
        $record = $stmt->fetch();

        if ($record && !empty($record['locked_until'])) {
            // تبدیل زمان دیتابیس به زمان یونیکس برای مقایسه دقیق
            $lockedTime = strtotime($record['locked_until']);
            
            if ($lockedTime > time()) {
                return true;
            }
        }
        return false;
    }

    // ثبت خطای جدید
    public function hit(): void
    {
        $stmt = $this->db->prepare("SELECT * FROM login_attempts WHERE ip_address = ?");
        $stmt->execute([$this->ip]);
        $record = $stmt->fetch();

        // استفاده از زمان فعلی PHP (نه دیتابیس) برای هماهنگی
        $now = date('Y-m-d H:i:s');

        if ($record) {
            // منطق اصلاح شده: بررسی فاصله زمانی
            $lastAttemptTime = strtotime($record['last_attempt_at']);
            $timeDiff = time() - $lastAttemptTime;

            // فقط اگر بیشتر از ۱۵ دقیقه (۹۰۰ ثانیه) گذشته باشد، ریست کن
            if ($timeDiff > 900) {
                $attempts = 1; // ریست
            } else {
                $attempts = $record['attempts'] + 1; // افزایش
            }

            // اگر به ۵ رسید، زمان قفل را محاسبه کن
            $lockedUntil = null;
            if ($attempts >= 5) {
                $lockedUntil = date('Y-m-d H:i:s', time() + (15 * 60)); // قفل تا ۱۵ دقیقه بعد
            }

            // آپدیت رکورد
            $upd = $this->db->prepare("UPDATE login_attempts SET attempts = ?, last_attempt_at = ?, locked_until = ? WHERE ip_address = ?");
            $upd->execute([$attempts, $now, $lockedUntil, $this->ip]);

        } else {
            // ایجاد رکورد جدید برای اولین بار
            $ins = $this->db->prepare("INSERT INTO login_attempts (ip_address, attempts, last_attempt_at) VALUES (?, 1, ?)");
            $ins->execute([$this->ip, $now]);
        }
    }

    // پاک کردن سابقه (پس از ورود موفق)
    public function clear(): void
    {
        $stmt = $this->db->prepare("DELETE FROM login_attempts WHERE ip_address = ?");
        $stmt->execute([$this->ip]);
    }

    // محاسبه زمان باقی‌مانده
    public function remainingTime(): int
    {
        $stmt = $this->db->prepare("SELECT locked_until FROM login_attempts WHERE ip_address = ?");
        $stmt->execute([$this->ip]);
        $record = $stmt->fetch();
        
        if ($record && !empty($record['locked_until'])) {
            return max(0, strtotime($record['locked_until']) - time());
        }
        return 0;
    }
}