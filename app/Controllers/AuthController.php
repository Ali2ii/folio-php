<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Security;
use PDO;

final class AuthController
{
    private PDO $db;

    public function __construct()
    {
        Security::startSecureSession();
        $this->db = Database::getInstance();
    }

    public function login(array $data): array
    {
        // Simple throttling/delay to mitigate brute force
        usleep(300000); // 300ms

        $username = trim((string)($data['username'] ?? ''));
        $password = (string)($data['password'] ?? '');
        $csrf = $data['csrf'] ?? null;

        if (!Security::validateCsrf(is_string($csrf) ? $csrf : null)) {
            http_response_code(400);
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        if ($username === '' || $password === '') {
            http_response_code(422);
            return ['success' => false, 'message' => 'Missing credentials'];
        }

        $stmt = $this->db->prepare('SELECT id, username, password_hash FROM admins WHERE username = :u LIMIT 1');
        $stmt->bindValue(':u', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Invalid username or password'];
        }

        // Regenerate to prevent fixation
        Security::regenerateSession();
        $_SESSION['admin_id'] = (int)$user['id'];
        $_SESSION['admin_username'] = (string)$user['username'];

        return ['success' => true];
    }

    public function logout(): array
    {
        Security::startSecureSession();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool)$params['secure'], (bool)$params['httponly']);
        }
        session_destroy();
        return ['success' => true];
    }
}
