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

    public function isBlocked(): bool
    {
        $stmt = $this->db->prepare("SELECT locked_until FROM login_attempts WHERE ip_address = ?");
        $stmt->execute([$this->ip]);
        $record = $stmt->fetch();

        if ($record && !empty($record['locked_until'])) {
            $lockedTime = strtotime($record['locked_until']);
            
            if ($lockedTime > time()) {
                return true;
            }
        }
        return false;
    }

    public function hit(): void
    {
        $stmt = $this->db->prepare("SELECT * FROM login_attempts WHERE ip_address = ?");
        $stmt->execute([$this->ip]);
        $record = $stmt->fetch();

        $now = date('Y-m-d H:i:s');

        if ($record) {
            // Reset the counter after 15 minutes; five failures lock the IP for 15 minutes.
            $lastAttemptTime = strtotime($record['last_attempt_at']);
            $timeDiff = time() - $lastAttemptTime;

            if ($timeDiff > 900) {
                $attempts = 1;
            } else {
                $attempts = $record['attempts'] + 1;
            }

            $lockedUntil = null;
            if ($attempts >= 5) {
                $lockedUntil = date('Y-m-d H:i:s', time() + (15 * 60));
            }

            $upd = $this->db->prepare("UPDATE login_attempts SET attempts = ?, last_attempt_at = ?, locked_until = ? WHERE ip_address = ?");
            $upd->execute([$attempts, $now, $lockedUntil, $this->ip]);

        } else {
            $ins = $this->db->prepare("INSERT INTO login_attempts (ip_address, attempts, last_attempt_at) VALUES (?, 1, ?)");
            $ins->execute([$this->ip, $now]);
        }
    }

    public function clear(): void
    {
        $stmt = $this->db->prepare("DELETE FROM login_attempts WHERE ip_address = ?");
        $stmt->execute([$this->ip]);
    }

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