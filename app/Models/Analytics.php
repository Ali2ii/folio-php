<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Analytics
{
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function logVisit(array $data): int {
        // استفاده از page_url به عنوان استاندارد نهایی
        $stmt = $this->db->prepare("
            INSERT INTO analytics 
            (visitor_uuid, page_url, referrer, ip_address, user_agent, device_type, last_seen) 
            VALUES 
            (:uuid, :url, :ref, :ip, :ua, :device, NOW())
        ");
        
        $stmt->execute([
            ':uuid' => $data['uuid'],
            ':url' => $data['url'], // کنترلر این را میفرستد
            ':ref' => $data['referrer'],
            ':ip' => $data['ip'],
            ':ua' => $data['user_agent'], // حالا این کلید در کنترلر وجود دارد
            ':device' => $data['device_type'] // این کلید هم وجود دارد
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function updateDuration(int $id, int $duration): void {
        $stmt = $this->db->prepare("UPDATE analytics SET duration = :dur, last_seen = NOW() WHERE id = :id");
        $stmt->execute([':dur' => $duration, ':id' => $id]);
    }

    // متدهای خواندن اطلاعات
    public function getGeneralStats(): array {
        $totalVisits = $this->db->query("SELECT COUNT(*) FROM analytics")->fetchColumn();
        $uniqueVisitors = $this->db->query("SELECT COUNT(DISTINCT visitor_uuid) FROM analytics")->fetchColumn();
        $todayVisits = $this->db->query("SELECT COUNT(*) FROM analytics WHERE DATE(created_at) = CURDATE()")->fetchColumn();
        $onlineUsers = $this->db->query("SELECT COUNT(DISTINCT visitor_uuid) FROM analytics WHERE last_seen > (NOW() - INTERVAL 5 MINUTE)")->fetchColumn();

        return [
            'total_visits' => $totalVisits,
            'unique_visitors' => $uniqueVisitors,
            'today_visits' => $todayVisits,
            'online_users' => $onlineUsers
        ];
    }
    
    // بقیه متدها مثل getTopPages و غیره بدون تغییر می‌مانند...
    // فقط دقت کنید در getTopPages از page_url استفاده کنید
 public function getTopPages(): array {
        // حذف 'as url' تا نام کلید در آرایه همان 'page_url' باشد
        return $this->db->query("
            SELECT page_url, COUNT(*) as visit_count 
            FROM analytics 
            GROUP BY page_url 
            ORDER BY visit_count DESC 
            LIMIT 5
        ")->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // متدهای دیگر...
    public function getLast7DaysTraffic(): array {
        return $this->db->query("SELECT DATE(created_at) as date, COUNT(*) as count FROM analytics WHERE created_at >= DATE(NOW() - INTERVAL 7 DAY) GROUP BY DATE(created_at) ORDER BY date ASC")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getUniqueVisitors(int $limit = 5): array {
        $sql = "SELECT a.*, CASE WHEN a.last_seen > (NOW() - INTERVAL 5 MINUTE) THEN 1 ELSE 0 END as is_online FROM analytics a INNER JOIN (SELECT MAX(id) as max_id FROM analytics GROUP BY visitor_uuid) as b ON a.id = b.max_id ORDER BY a.last_seen DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getAllVisitors(): array {
         $sql = "SELECT a.*, CASE WHEN a.last_seen > (NOW() - INTERVAL 5 MINUTE) THEN 1 ELSE 0 END as is_online FROM analytics a INNER JOIN (SELECT MAX(id) as max_id FROM analytics GROUP BY visitor_uuid) as b ON a.id = b.max_id ORDER BY a.last_seen DESC LIMIT 100";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
     public function getVisitorHistory(string $uuid): array {
        $stmt = $this->db->prepare("SELECT * FROM analytics WHERE visitor_uuid = :uuid ORDER BY created_at DESC");
        $stmt->execute([':uuid' => $uuid]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getOnlineUsersCount() {
    // فرض بر این است که جدول analytics یا visitors دارید که بازدیدها را ثبت می‌کند
    // اگر جدول دیگری دارید نام آن را جایگزین کنید
    $sql = "SELECT COUNT(DISTINCT ip_address) as online_count 
            FROM analytics 
            WHERE created_at >= NOW() - INTERVAL 5 MINUTE";
            
    $result = $this->db->query($sql)->fetch();
    return $result ? (int)$result['online_count'] : 0;
}
public function getLiveVisitors() {
    // فرض بر این است که جدول analytics ستون‌های 'current_url', 'referrer', 'user_agent' را دارد
    // اگر ندارد، باید به جدول اضافه شوند.
    
    $sql = "SELECT ip_address, country_code, current_url, referrer, device_type, created_at 
            FROM analytics 
            WHERE created_at >= NOW() - INTERVAL 10 MINUTE
            ORDER BY created_at DESC 
            LIMIT 50";
            
    return $this->db->query($sql)->fetchAll();
}
}