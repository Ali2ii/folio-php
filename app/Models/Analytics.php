<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Analytics
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ثبت بازدید (همراه با تشخیص کشور و ربات)
    public function logVisit(array $data): int
    {
        // 1. تشخیص ربات (اگر ربات بود، ثبت نکن و خارج شو)
        if ($this->isBot($data['user_agent'] ?? '')) {
            return 0;
        }

        // 2. دریافت اطلاعات جغرافیایی از IP
        $geo = $this->getGeoInfo($data['ip']);

        $stmt = $this->db->prepare("INSERT INTO analytics 
            (visitor_uuid, page_url, referrer, ip_address, user_agent, device_type, country, city) 
            VALUES (:uuid, :url, :ref, :ip, :ua, :dev, :country, :city)");
        
        $stmt->execute([
            ':uuid'    => $data['uuid'],
            ':url'     => $data['url'],
            ':ref'     => $data['referrer'],
            ':ip'      => $data['ip'],
            ':ua'      => $data['user_agent'],
            ':dev'     => $data['device_type'],
            ':country' => $geo['country'],
            ':city'    => $geo['city']
        ]);

        return (int)$this->db->lastInsertId();
    }

    // آپدیت زمان ماندن
    public function updateDuration(int $id, int $seconds): void
    {
        $stmt = $this->db->prepare("UPDATE analytics SET duration = :sec WHERE id = :id");
        $stmt->execute([':sec' => $seconds, ':id' => $id]);
    }

    // >>> متد جدید: لیست آخرین بازدیدکنندگان (یکتا بر اساس UUID) <<<
    public function getUniqueVisitors(int $limit = 20): array
    {
        // این کوئری آخرین بازدید هر کاربر را می‌گیرد
        $sql = "SELECT t1.* FROM analytics t1
                INNER JOIN (
                    SELECT visitor_uuid, MAX(created_at) as max_date
                    FROM analytics
                    GROUP BY visitor_uuid
                ) t2 ON t1.visitor_uuid = t2.visitor_uuid AND t1.created_at = t2.max_date
                ORDER BY t1.created_at DESC
                LIMIT $limit";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // >>> متد جدید: تاریخچه کامل حرکت یک کاربر خاص <<<
    public function getVisitorHistory(string $uuid): array
    {
        $stmt = $this->db->prepare("SELECT * FROM analytics WHERE visitor_uuid = :uuid ORDER BY created_at DESC");
        $stmt->execute([':uuid' => $uuid]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // آمار کلی (برای داشبورد)
    public function getGeneralStats(): array
    {
        $total = $this->db->query("SELECT COUNT(*) FROM analytics")->fetchColumn();
        $today = $this->db->query("SELECT COUNT(*) FROM analytics WHERE DATE(created_at) = CURDATE()")->fetchColumn();
        $avgTime = $this->db->query("SELECT AVG(duration) FROM analytics WHERE duration > 0")->fetchColumn();
        
        $totalDev = $total > 0 ? $total : 1;
        $mobile = $this->db->query("SELECT COUNT(*) FROM analytics WHERE device_type = 'mobile'")->fetchColumn();
        $mobilePercent = round(($mobile / $totalDev) * 100);

        return [
            'total_visits' => $total,
            'today_visits' => $today,
            'avg_time' => round((float)$avgTime),
            'mobile_percent' => $mobilePercent
        ];
    }
    
    // آمار نمودار ۷ روزه
    public function getLast7DaysTraffic(): array { /* همان کد قبلی ... */ 
        $sql = "SELECT DATE(created_at) as date, COUNT(*) as count 
                FROM analytics WHERE created_at >= DATE(NOW()) - INTERVAL 7 DAY 
                GROUP BY DATE(created_at) ORDER BY date ASC";
        return $this->db->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    // صفحات پربازدید
    public function getTopPages(int $limit = 5): array { /* همان کد قبلی ... */
        $sql = "SELECT page_url, COUNT(*) as visits, AVG(duration) as avg_time 
                FROM analytics GROUP BY page_url ORDER BY visits DESC LIMIT $limit";
        return $this->db->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }

    // >>> تشخیص ربات پیشرفته <<<
    private function isBot(string $ua): bool
    {
        $ua = strtolower($ua);
        $bots = [
            'googlebot', 'bingbot', 'slurp', 'duckduckbot', 'baidu', 'yandex', 
            'sogou', 'exabot', 'facebot', 'ia_archiver', 'facebookexternalhit', 
            'twitterbot', 'linkedinbot', 'telegrambot', 'whatsapp', 'curl', 'python'
        ];
        foreach ($bots as $bot) {
            if (str_contains($ua, $bot)) return true;
        }
        return false;
    }

    // >>> تبدیل IP به موقعیت (API) <<<
    private function getGeoInfo(string $ip): array
    {
        // اگر لوکال‌هاست بود، اطلاعات فیک بده
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return ['country' => 'Localhost', 'city' => 'My PC'];
        }

        try {
            // استفاده از API رایگان (تایم‌اوت ۱ ثانیه که سایت کند نشود)
            $ctx = stream_context_create(['http' => ['timeout' => 1]]);
            $json = @file_get_contents("http://ip-api.com/json/{$ip}?fields=country,city", false, $ctx);
            if ($json) {
                $data = json_decode($json, true);
                return [
                    'country' => $data['country'] ?? 'Unknown',
                    'city' => $data['city'] ?? 'Unknown'
                ];
            }
        } catch (\Exception $e) {
            // اگر API قطع بود، خطا نده
        }
        return ['country' => 'Unknown', 'city' => 'Unknown'];
    }
}