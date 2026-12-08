<?php
declare(strict_types=1);

use App\Core\Env;
use App\Core\Security;

require_once __DIR__ . '/../app/Core/Env.php';
require_once __DIR__ . '/../app/Core/Security.php';

$baseDir = dirname(__DIR__) . '/';
$envFile = $baseDir . '.env';
$configFile = $baseDir . 'config.php';
$lockFile = $baseDir . 'installed.lock';
$schemasDir = $baseDir . 'database/schemas';

Env::load($envFile);
Security::startSecureSession();
Security::setGlobalHeaders();

$config = is_file($configFile) ? require $configFile : [];
if (!is_array($config)) {
    $config = [];
}

$error = $config === [] ? 'config.php is missing or invalid.' : '';
$step = $_GET['step'] ?? '1';
$step = is_string($step) ? $step : '1';
$csrfToken = Security::generateCsrfToken();
$envExists = is_file($envFile);
$dbName = (string)($config['DB_NAME'] ?? '');

$postString = static function (string $key, string $default = ''): string {
    $value = $_POST[$key] ?? $default;
    return is_string($value) ? $value : $default;
};

if (file_exists($lockFile) && $step !== 'finish') {
    die('<div style="font-family:sans-serif;text-align:center;padding:50px;color:#e11d48;background:#0f172a;height:100vh;display:flex;flex-direction:column;justify-content:center;align-items:center;">
        <h1 style="font-size:3rem;margin-bottom:10px;">System Locked</h1>
        <p style="color:#94a3b8;">The application is already installed.</p>
        <p style="color:#64748b;font-size:0.9rem;">To reinstall, delete the <code>installed.lock</code> file in the root directory.</p>
        <a href="/admin/login" style="margin-top:20px;text-decoration:none;color:#38bdf8;border:1px solid #38bdf8;padding:10px 20px;border-radius:5px;">Go to Admin Panel</a>
    </div>');
}

if ($step === 'finish' && (empty($_SESSION['install_complete']) || !file_exists($lockFile))) {
    header('Location: ?step=1');
    exit;
}

if ($step === '2' && empty($_SESSION['install_db_verified'])) {
    header('Location: ?step=1');
    exit;
}

if (!$envExists && $error === '') {
    $error = "No .env file found at {$envFile}.\nCopy .env.example to .env, set the database credentials, then reload this page.";
}

$connect = static function (array $config): PDO {
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        (string)($config['DB_HOST'] ?? '127.0.0.1'),
        (int)($config['DB_PORT'] ?? 3306),
        (string)($config['DB_NAME'] ?? '')
    );

    return new PDO(
        $dsn,
        (string)($config['DB_USER'] ?? ''),
        (string)($config['DB_PASS'] ?? ''),
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $postString('csrf');

    if (!Security::validateCsrfToken($csrf)) {
        $error = 'Invalid security token. Reload the page and try again.';
    } elseif ($step === '1') {
        if (!$envExists) {
            $error = 'No .env file found. Create it from .env.example and reload this page.';
        } elseif ($error === '') {
            try {
                $connect($config);
                $_SESSION['install_db_verified'] = true;
                header('Location: ?step=2');
                exit;
            } catch (PDOException $e) {
                unset($_SESSION['install_db_verified']);
                $error = 'Database connection failed: ' . $e->getMessage();
                if (str_contains($e->getMessage(), 'Unknown database')) {
                    $error .= "\nCreate the database '{$dbName}' first, then retry.";
                }
            }
        }
    } elseif ($step === '2') {
        $adminUser = trim($postString('username'));
        $adminPass = $postString('password');

        $siteData = [
            'hero_name' => trim($postString('hero_name')) ?: 'My Name',
            'hero_title' => trim($postString('hero_title')) ?: 'Full-Stack Developer',
            'hero_bio' => trim($postString('hero_bio')) ?: 'Welcome to my portfolio.',
            'site_name' => trim($postString('site_name')) ?: 'My Portfolio',
            'email' => trim($postString('email')),
        ];

        if ($error === '' && !$envExists) {
            $error = 'No .env file found. Restore it and reload this page.';
        }

        if ($error === '' && ($adminUser === '' || mb_strlen($adminUser) > 50)) {
            $error = 'Username must be between 1 and 50 characters.';
        }

        if ($error === '' && strlen($adminPass) < 6) {
            $error = 'Password must be at least 6 characters.';
        }

        if ($error === '') {
            try {
                $pdo = $connect($config);

                $schemaFiles = glob($schemasDir . '/*.php') ?: [];
                if ($schemaFiles === []) {
                    throw new RuntimeException('No database schema files found.');
                }

                foreach ($schemaFiles as $schemaFile) {
                    $schema = require $schemaFile;
                    if (!is_array($schema)) {
                        throw new RuntimeException('Invalid schema file: ' . basename($schemaFile));
                    }

                    $table = (string)($schema['table_name'] ?? '');
                    $columns = $schema['columns'] ?? [];

                    if ($table === '' || !is_array($columns) || $columns === []) {
                        throw new RuntimeException('Invalid schema file: ' . basename($schemaFile));
                    }

                    $columnSql = [];
                    foreach ($columns as $column => $definition) {
                        $columnSql[] = '`' . $column . '` ' . $definition;
                    }

                    $pdo->exec(
                        'CREATE TABLE IF NOT EXISTS `' . $table . '` (' .
                        implode(', ', $columnSql) .
                        ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
                    );
                }

                $hash = password_hash($adminPass, PASSWORD_DEFAULT);
                if ($hash === false) {
                    throw new RuntimeException('Failed to hash the admin password.');
                }

                $stmt = $pdo->prepare(
                    'INSERT INTO admins (username, password_hash) VALUES (?, ?) ' .
                    'ON DUPLICATE KEY UPDATE password_hash = ?'
                );
                $stmt->execute([$adminUser, $hash, $hash]);

                $count = (int)$pdo->query('SELECT COUNT(*) FROM settings')->fetchColumn();
                if ($count === 0) {
                    $stmt = $pdo->prepare(
                        'INSERT INTO settings (hero_name, hero_title, hero_bio, site_name, email, hero_status) ' .
                        'VALUES (?, ?, ?, ?, ?, ?)'
                    );
                    $stmt->execute([
                        $siteData['hero_name'],
                        $siteData['hero_title'],
                        $siteData['hero_bio'],
                        $siteData['site_name'],
                        $siteData['email'],
                        'AVAILABLE FOR WORK',
                    ]);
                }

                if (file_put_contents($lockFile, 'INSTALLED') === false) {
                    throw new RuntimeException('Could not write installed.lock.');
                }

                $_SESSION['install_complete'] = true;
                unset($_SESSION['install_db_verified']);
                session_regenerate_id(true);
                header('Location: ?step=finish');
                exit;
            } catch (Throwable $e) {
                $error = 'Installation failed: ' . $e->getMessage();
            }
        }
    } elseif ($step === 'finish' && isset($_POST['delete_installer'])) {
        if (@unlink(__FILE__)) {
            header('Location: /admin/login');
            exit;
        }
        $error = 'Could not delete the installer file. Remove public/install.php manually.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Installer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0f172a; color: white; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.08); }
        .input-group label { display: block; font-size: 0.85rem; color: #94a3b8; margin-bottom: 0.4rem; }
        .input-group input, .input-group textarea {
            width: 100%; background: #1e293b; border: 1px solid #334155;
            padding: 0.75rem; border-radius: 0.5rem; color: white; outline: none; transition: 0.2s;
        }
        .input-group input:focus, .input-group textarea:focus { border-color: #3b82f6; ring: 2px solid #3b82f6; }
        .input-group input[readonly] { color: #94a3b8; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-[url('https://tailwindcss.com/_next/static/media/hero-dark.9a75e549.png')] bg-cover bg-center">

    <div class="glass w-full max-w-2xl p-8 rounded-2xl shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 left-0 h-1 bg-blue-600 transition-all duration-500" style="width: <?= $step === '1' ? '33%' : ($step === '2' ? '66%' : '100%') ?>"></div>

        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-500">
                Setup Wizard
            </h1>
            <p class="text-slate-400 mt-2 text-sm">Configure your portfolio in seconds</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl mb-6 text-sm whitespace-pre-line flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span><?= Security::e($error) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($step === '1'): ?>
        <div class="bg-white/5 p-5 rounded-xl border border-white/5 mb-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-white">Database Configuration</h3>
                <span class="text-xs px-2 py-1 rounded <?= $envExists ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400' ?>">
                    <?= $envExists ? '.env loaded' : '.env missing' ?>
                </span>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div class="input-group">
                    <label>DB_HOST</label>
                    <input type="text" value="<?= Security::e($config['DB_HOST'] ?? '') ?>" readonly>
                </div>
                <div class="input-group">
                    <label>DB_PORT</label>
                    <input type="text" value="<?= Security::e($config['DB_PORT'] ?? '') ?>" readonly>
                </div>
            </div>
            <div class="input-group mt-4">
                <label>DB_NAME</label>
                <input type="text" value="<?= Security::e($config['DB_NAME'] ?? '') ?>" readonly>
            </div>
            <div class="input-group mt-4">
                <label>DB_USER</label>
                <input type="text" value="<?= Security::e($config['DB_USER'] ?? '') ?>" readonly>
            </div>
            <p class="text-xs text-slate-500 mt-4">
                DB_PASS is read from <code>.env</code> and is never displayed.
            </p>
        </div>

        <?php if ($envExists && $config !== []): ?>
        <form method="post" class="space-y-5">
            <input type="hidden" name="csrf" value="<?= Security::e($csrfToken) ?>">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3.5 rounded-xl transition shadow-lg shadow-blue-600/20 mt-4">
                Test Connection &amp; Continue &rarr;
            </button>
        </form>
        <?php else: ?>
        <div class="text-sm text-slate-300 bg-white/5 p-5 rounded-xl border border-white/5">
            Copy <code>.env.example</code> to <code>.env</code>, set <code>DB_HOST</code>,
            <code>DB_PORT</code>, <code>DB_NAME</code>, <code>DB_USER</code>, and
            <code>DB_PASS</code>, then reload this page.
        </div>
        <?php endif; ?>

        <?php elseif ($step === '2'): ?>
        <?php if ($envExists && $config !== []): ?>
        <form method="post" class="space-y-6">
            <input type="hidden" name="csrf" value="<?= Security::e($csrfToken) ?>">
            <div class="bg-white/5 p-5 rounded-xl border border-white/5">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Admin Account
                </h3>
                <div class="grid grid-cols-2 gap-5">
                    <div class="input-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="admin" required maxlength="50">
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Min 6 chars" required minlength="6">
                    </div>
                </div>
            </div>

            <div class="bg-white/5 p-5 rounded-xl border border-white/5">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Initial Site Info <span class="text-xs font-normal text-slate-500 ml-2">(Optional - looks good on launch)</span>
                </h3>
                <div class="grid grid-cols-2 gap-5 mb-4">
                    <div class="input-group">
                        <label>Your Name (Hero Name)</label>
                        <input type="text" name="hero_name" placeholder="e.g. Ali Yaqubi">
                    </div>
                    <div class="input-group">
                        <label>Job Title</label>
                        <input type="text" name="hero_title" placeholder="e.g. Full-Stack Developer">
                    </div>
                </div>
                <div class="input-group mb-4">
                    <label>Short Bio</label>
                    <textarea name="hero_bio" rows="2" placeholder="Brief introduction..."></textarea>
                </div>
                <div class="grid grid-cols-2 gap-5">
                    <div class="input-group">
                        <label>Site Name (Tab Title)</label>
                        <input type="text" name="site_name" placeholder="My Portfolio">
                    </div>
                    <div class="input-group">
                        <label>Contact Email</label>
                        <input type="email" name="email" placeholder="me@example.com">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-3.5 rounded-xl transition shadow-lg shadow-green-600/20">
                Finalize Installation &rarr;
            </button>
        </form>
        <?php else: ?>
        <div class="text-sm text-slate-300 bg-white/5 p-5 rounded-xl border border-white/5">
            Restore <code>.env</code> and reload this page before continuing.
        </div>
        <?php endif; ?>

        <?php elseif ($step === 'finish'): ?>
        <div class="text-center py-8">
            <div class="w-24 h-24 bg-green-500/20 text-green-400 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h2 class="text-3xl font-bold text-white mb-2">Setup Complete!</h2>
            <p class="text-slate-400 mb-8 max-w-md mx-auto">
                Your portfolio is now live with the settings you provided.
                You can change everything later in the Admin Panel.
            </p>

            <div class="flex gap-4 justify-center">
                <a href="/" class="px-6 py-3 bg-slate-700 hover:bg-slate-600 rounded-xl font-semibold transition">View Website</a>
                <a href="/admin/login" class="px-6 py-3 bg-blue-600 hover:bg-blue-500 rounded-xl font-semibold transition shadow-lg shadow-blue-600/20">Login to Admin</a>
            </div>

            <?php if (file_exists($lockFile)): ?>
            <form method="post" action="?step=finish" onsubmit="return confirm('Delete the installer file?');" class="mt-8 pt-8 border-t border-white/10">
                <input type="hidden" name="csrf" value="<?= Security::e($csrfToken) ?>">
                <input type="hidden" name="delete_installer" value="1">
                <button type="submit" class="text-red-400 text-xs hover:text-red-300 transition flex items-center gap-1 mx-auto">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Delete Installer File
                </button>
            </form>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>
</body>
</html>
