<?php
// Installer System v3.0 - Professional & SEO Ready
declare(strict_types=1);

session_start();

$baseDir = __DIR__ . '/../';
$configFile = $baseDir . 'config.php';
$lockFile = $baseDir . 'installed.lock';

if (file_exists($lockFile)) {
    die('<div style="font-family:sans-serif;text-align:center;padding:50px;color:#e11d48;background:#0f172a;height:100vh;display:flex;flex-direction:column;justify-content:center;">
        <h1 style="font-size:3rem;">System Locked 🔒</h1>
        <p>The application is already installed.</p>
        <p>Delete <code>installed.lock</code> to reinstall.</p>
    </div>');
}

function redirect($step) { header("Location: ?step=$step"); exit; }

$step = $_GET['step'] ?? '1';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step == '1') {
        $host = $_POST['host'] ?? '127.0.0.1';
        $name = $_POST['name'] ?? '';
        $user = $_POST['user'] ?? '';
        $pass = $_POST['pass'] ?? '';

        try {
            $dsn = "mysql:host=$host;dbname=$name;charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $_SESSION['db_config'] = compact('host', 'name', 'user', 'pass');
            
            $configContent = "<?php\ndeclare(strict_types=1);\n\nreturn [\n    'APP_ENV' => 'production',\n    'DB_HOST' => '$host',\n    'DB_PORT' => 3306,\n    'DB_NAME' => '$name',\n    'DB_USER' => '$user',\n    'DB_PASS' => '$pass',\n];\n";
            
            if (@file_put_contents($configFile, $configContent)) {
                redirect('2');
            } else {
                $_SESSION['manual_config'] = $configContent;
                redirect('manual');
            }
        } catch (PDOException $e) {
            $error = "Connection Failed: " . $e->getMessage();
        }
    }

    if ($step == '2') {
        $adminUser = $_POST['username'] ?? '';
        $adminPass = $_POST['password'] ?? '';

        if (strlen($adminPass) < 6) {
            $error = "Password must be at least 6 characters.";
        } else {
            $dbParams = $_SESSION['db_config'];
            try {
                $dsn = "mysql:host={$dbParams['host']};dbname={$dbParams['name']};charset=utf8mb4";
                $pdo = new PDO($dsn, $dbParams['user'], $dbParams['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

                // 1. Create Tables
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS admins (
                        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                        username VARCHAR(50) UNIQUE NOT NULL,
                        password_hash VARCHAR(255) NOT NULL,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                    CREATE TABLE IF NOT EXISTS projects (
                        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                        title VARCHAR(255) NOT NULL,
                        slug VARCHAR(255) DEFAULT '',
                        description TEXT,
                        image_path VARCHAR(255),
                        tech_stack VARCHAR(255),
                        seo_title VARCHAR(255),
                        seo_desc VARCHAR(300),
                        seo_keywords VARCHAR(255),
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
                    
                    CREATE TABLE IF NOT EXISTS settings (
                        setting_key VARCHAR(50) PRIMARY KEY,
                        setting_value TEXT,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
                ");

                // 2. Create Admin
                $hash = password_hash($adminPass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES (:u, :p)");
                $stmt->execute([':u' => $adminUser, ':p' => $hash]);

                // 3. Insert Default Settings (SEO & Profile)
                $defaults = [
                    'site_name' => 'Ali Asghar Portfolio',
                    'hero_name' => 'Ali Asghar Yaqubi',
                    'hero_title' => 'Full-Stack Developer | AI Engineer',
                    'hero_bio' => 'Bridging the gap between high-performance Backend logic (FastAPI) and seamless Mobile experiences (Flutter).',
                    'email' => 'contact@aliasghar.me',
                    'social_github' => 'https://github.com',
                    'social_linkedin' => 'https://linkedin.com',
                    'location' => 'Afghanistan',
                    'resume_link' => '#',
                    'favicon' => '',
                    'default_og_image' => '',
                    'google_verification' => '',
                    'default_keywords' => 'Full-Stack, PHP, Python, Flutter'
                ];
                $stmtSetting = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (:k, :v)");
                foreach ($defaults as $key => $value) {
                    $stmtSetting->execute([':k' => $key, ':v' => $value]);
                }

                file_put_contents($lockFile, "INSTALLED ON " . date('Y-m-d H:i:s'));
                session_destroy();
                redirect('finish');

            } catch (Exception $e) {
                $error = "Installation Error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Installer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: #0f172a; color: #e2e8f0; font-family: system-ui, sans-serif; }
        .input-field { width: 100%; background: #1e293b; border: 1px solid #334155; padding: 10px; border-radius: 6px; color: white; margin-top: 5px; }
        .btn { background: #2563eb; color: white; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .btn:hover { background: #1d4ed8; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
<div class="glass w-full max-w-lg p-8 rounded-2xl shadow-2xl">
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-white">🚀 Setup Wizard v3.0</h1>
        <p class="text-slate-400 text-sm">Full-Stack & SEO Ready</p>
    </div>
    <?php if ($error): ?>
        <div class="bg-red-500/20 border border-red-500/50 text-red-200 p-3 rounded mb-4 text-sm"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($step == '1'): ?>
    <form method="post">
        <div class="space-y-4">
            <div><label class="text-sm text-slate-300">DB Host</label><input type="text" name="host" value="127.0.0.1" class="input-field" required></div>
            <div><label class="text-sm text-slate-300">DB Name</label><input type="text" name="name" placeholder="portfolio" class="input-field" required></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="text-sm text-slate-300">DB User</label><input type="text" name="user" placeholder="root" class="input-field" required></div>
                <div><label class="text-sm text-slate-300">DB Pass</label><input type="password" name="pass" class="input-field"></div>
            </div>
            <button type="submit" class="btn w-full mt-4">Next &rarr;</button>
        </div>
    </form>
    <?php elseif ($step == 'manual'): ?>
    <div class="space-y-4">
        <div class="bg-yellow-500/20 border border-yellow-500/50 p-3 rounded text-yellow-200 text-sm">⚠️ Manual Config Required</div>
        <textarea readonly class="w-full h-40 bg-black/50 text-green-400 font-mono text-xs p-3 rounded border border-slate-700"><?= $_SESSION['manual_config'] ?? '' ?></textarea>
        <a href="?step=2" class="btn block text-center w-full">Done &rarr;</a>
    </div>
    <?php elseif ($step == '2'): ?>
    <form method="post">
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white border-b border-slate-700 pb-2">Admin Access</h3>
            <div><label class="text-sm text-slate-300">Username</label><input type="text" name="username" class="input-field" required></div>
            <div><label class="text-sm text-slate-300">Password</label><input type="password" name="password" class="input-field" required minlength="6"></div>
            <button type="submit" class="btn w-full bg-green-600 hover:bg-green-700">Install &rarr;</button>
        </div>
    </form>
    <?php elseif ($step == 'finish'): ?>
    <div class="text-center space-y-4">
        <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto shadow-lg"><svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
        <h2 class="text-2xl font-bold text-white">System Ready!</h2>
        <p class="text-slate-400">SEO tables, settings, and admin user created.</p>
        <div class="grid grid-cols-2 gap-4 mt-6">
            <a href="/" class="btn bg-slate-700 hover:bg-slate-600 text-center">Home</a>
            <a href="/admin/login" class="btn bg-green-600 hover:bg-green-500 text-center">Login</a>
        </div>
        <?php if (file_exists(__FILE__)): ?>
        <form method="post" action="" onsubmit="return confirm('Delete installer?');" class="mt-4">
            <input type="hidden" name="delete_installer" value="1">
            <button type="submit" class="text-red-400 text-xs hover:text-red-300 underline">Delete install.php</button>
        </form>
        <?php if (isset($_POST['delete_installer'])) { unlink(__FILE__); echo "<script>window.location='/admin/login';</script>"; } ?>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
</body>
</html>