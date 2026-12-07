<?php
// public/install.php - نسخه ۴ (نصب‌کننده جامع)
declare(strict_types=1);
session_start();

$baseDir = __DIR__ . '/../';
$configFile = $baseDir . 'config.php';
$lockFile = $baseDir . 'installed.lock';

// 🔒 بررسی قفل امنیتی
if (file_exists($lockFile)) {
    die('<div style="font-family:sans-serif;text-align:center;padding:50px;color:#e11d48;background:#0f172a;height:100vh;display:flex;flex-direction:column;justify-content:center;align-items:center;">
        <h1 style="font-size:3rem;margin-bottom:10px;">System Locked 🔒</h1>
        <p style="color:#94a3b8;">The application is already installed.</p>
        <p style="color:#64748b;font-size:0.9rem;">To reinstall, delete the <code>installed.lock</code> file in the root directory.</p>
        <a href="/admin/login" style="margin-top:20px;text-decoration:none;color:#38bdf8;border:1px solid #38bdf8;padding:10px 20px;border-radius:5px;">Go to Admin Panel</a>
    </div>');
}

$step = $_GET['step'] ?? '1';
$error = '';
$success = '';

// --- پردازش فرم‌ها ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 🟢 مرحله ۱: اتصال دیتابیس
    if ($step == '1') {
        $host = $_POST['host'] ?? '127.0.0.1';
        $port = $_POST['port'] ?? '3306';
        $name = $_POST['name'] ?? '';
        $user = $_POST['user'] ?? '';
        $pass = $_POST['pass'] ?? '';

        try {
            // تست اتصال
            $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            
            // ذخیره در سشن برای مرحله بعد
            $_SESSION['db_config'] = compact('host', 'port', 'name', 'user', 'pass');
            
            // ساخت فایل کانفیگ (مقادیر ورودی هرگز مستقیم داخل کد PHP قرار نمی‌گیرند)
            $configContent = "<?php\nreturn [\n"
                . "    'DB_HOST' => " . var_export((string)$host, true) . ",\n"
                . "    'DB_PORT' => " . (int)$port . ",\n"
                . "    'DB_NAME' => " . var_export((string)$name, true) . ",\n"
                . "    'DB_USER' => " . var_export((string)$user, true) . ",\n"
                . "    'DB_PASS' => " . var_export((string)$pass, true) . ",\n"
                . "    'APP_DEBUG' => false,\n"
                . "];";
            file_put_contents($configFile, $configContent);

            header("Location: ?step=2");
            exit;
        } catch (PDOException $e) {
            $error = "❌ Database Connection Failed: " . $e->getMessage();
            if (str_contains($e->getMessage(), "Unknown database")) {
                $error .= "<br>💡 Tip: Please create the database <b>'$name'</b> in phpMyAdmin first.";
            }
        }
    }

    // 🟢 مرحله ۲: اطلاعات ادمین و سایت
    if ($step == '2') {
        $adminUser = $_POST['username'] ?? '';
        $adminPass = $_POST['password'] ?? '';
        
        // اطلاعات سایت (اختیاری ولی توصیه شده)
        $siteData = [
            'hero_name' => $_POST['hero_name'] ?? 'My Name',
            'hero_title' => $_POST['hero_title'] ?? 'Full-Stack Developer',
            'hero_bio' => $_POST['hero_bio'] ?? 'Welcome to my portfolio.',
            'site_name' => $_POST['site_name'] ?? 'My Portfolio',
            'email' => $_POST['email'] ?? '',
        ];

        if (strlen($adminPass) < 6) {
            $error = "Password must be at least 6 characters.";
        } else {
            $db = $_SESSION['db_config'];
            try {
                $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4";
                $pdo = new PDO($dsn, $db['user'], $db['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

                // 1. ساخت جدول ادمین‌ها
                $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) UNIQUE NOT NULL,
                    password_hash VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

                // 2. ساخت جدول تنظیمات (استاندارد جدید)
                $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    site_name VARCHAR(255) NULL,
                    site_description TEXT NULL,
                    admin_email VARCHAR(255) NULL,
                    about_text TEXT NULL,
                    social_instagram VARCHAR(255) NULL,
                    social_github VARCHAR(255) NULL,
                    social_linkedin VARCHAR(255) NULL,
                    email VARCHAR(255) NULL,
                    location VARCHAR(255) NULL,
                    resume_link VARCHAR(255) NULL,
                    hero_name VARCHAR(255) NULL,
                    hero_title VARCHAR(255) NULL,
                    hero_bio TEXT NULL,
                    hero_bg_image VARCHAR(255) NULL,
                    hero_status VARCHAR(255) NULL DEFAULT 'AVAILABLE FOR WORK',
                    home_tech_stack TEXT NULL,
                    tech_icon_map TEXT NULL,
                    stats_number VARCHAR(50) NULL,
                    stats_title VARCHAR(255) NULL,
                    stats_desc VARCHAR(255) NULL,
                    favicon VARCHAR(255) NULL,
                    default_og_image VARCHAR(255) NULL,
                    google_verification VARCHAR(255) NULL,
                    custom_statuses TEXT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

                // 3. ساخت سایر جداول (خالی)
                $pdo->exec("CREATE TABLE IF NOT EXISTS projects (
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
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

                $pdo->exec("CREATE TABLE IF NOT EXISTS analytics (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    visitor_uuid VARCHAR(36) NOT NULL,
                    page_url VARCHAR(255) NOT NULL,
                    referrer VARCHAR(255) DEFAULT NULL,
                    ip_address VARCHAR(45) DEFAULT NULL,
                    user_agent VARCHAR(255) DEFAULT NULL,
                    device_type VARCHAR(50) DEFAULT NULL,
                    country VARCHAR(100) DEFAULT NULL,
                    city VARCHAR(100) DEFAULT NULL,
                    duration INT DEFAULT 0,
                    last_seen TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

                // 4. ثبت ادمین
                $hash = password_hash($adminPass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES (:u, :p)");
                $stmt->execute([':u' => $adminUser, ':p' => $hash]);

                // 5. ثبت تنظیمات اولیه
                // ابتدا بررسی می‌کنیم که جدول خالی باشد
                $count = $pdo->query("SELECT COUNT(*) FROM settings")->fetchColumn();
                if ($count == 0) {
                    $stmtSet = $pdo->prepare("INSERT INTO settings 
                        (hero_name, hero_title, hero_bio, site_name, email, hero_status) 
                        VALUES (:name, :title, :bio, :site, :email, 'AVAILABLE FOR WORK')");
                    $stmtSet->execute([
                        ':name' => $siteData['hero_name'],
                        ':title' => $siteData['hero_title'],
                        ':bio' => $siteData['hero_bio'],
                        ':site' => $siteData['site_name'],
                        ':email' => $siteData['email']
                    ]);
                }

                // 6. پایان نصب
                file_put_contents($lockFile, "INSTALLED");
                session_destroy();
                header("Location: ?step=finish");
                exit;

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
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-[url('https://tailwindcss.com/_next/static/media/hero-dark.9a75e549.png')] bg-cover bg-center">

    <div class="glass w-full max-w-2xl p-8 rounded-2xl shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 left-0 h-1 bg-blue-600 transition-all duration-500" style="width: <?= $step == 1 ? '33%' : ($step == 2 ? '66%' : '100%') ?>"></div>

        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-500">
                Setup Wizard
            </h1>
            <p class="text-slate-400 mt-2 text-sm">Configure your portfolio in seconds</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl mb-6 text-sm flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if ($step == '1'): ?>
        <form method="post" class="space-y-5">
            <div class="grid grid-cols-3 gap-5">
                <div class="input-group col-span-2">
                    <label>Database Host</label>
                    <input type="text" name="host" value="127.0.0.1" placeholder="127.0.0.1">
                </div>
                <div class="input-group">
                    <label>Port</label>
                    <input type="text" name="port" value="3306">
                </div>
            </div>
            <div class="input-group">
                <label>Database Name</label>
                <input type="text" name="name" placeholder="my_portfolio_db" required>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div class="input-group">
                    <label>DB Username</label>
                    <input type="text" name="user" placeholder="root" required>
                </div>
                <div class="input-group">
                    <label>DB Password</label>
                    <input type="password" name="pass" placeholder="******">
                </div>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3.5 rounded-xl transition shadow-lg shadow-blue-600/20 mt-4">
                Test Connection & Continue &rarr;
            </button>
        </form>

        <?php elseif ($step == '2'): ?>
        <form method="post" class="space-y-6">
            <div class="bg-white/5 p-5 rounded-xl border border-white/5">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Admin Account
                </h3>
                <div class="grid grid-cols-2 gap-5">
                    <div class="input-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="admin" required>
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

        <?php elseif ($step == 'finish'): ?>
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

            <?php if (file_exists(__FILE__)): ?>
                <form method="post" onsubmit="return confirm('Are you sure?');" class="mt-8 pt-8 border-t border-white/10">
                    <input type="hidden" name="delete_installer" value="1">
                    <button type="submit" class="text-red-400 text-xs hover:text-red-300 transition flex items-center gap-1 mx-auto">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Delete Installer File
                    </button>
                    <?php 
                    if (isset($_POST['delete_installer'])) { 
                        unlink(__FILE__); 
                        echo "<script>window.location='/admin/login';</script>"; 
                    } 
                    ?>
                </form>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>
</body>
</html>