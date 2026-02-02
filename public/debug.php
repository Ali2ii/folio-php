<?php
// public/debug.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔍 Environment Debugger</h1>";

// 1. بررسی مسیر فایل
$rootPath = realpath(__DIR__ . '/../');
$envPath = $rootPath . '/.env';

echo "<b>Root Path:</b> $rootPath<br>";
echo "<b>Looking for .env at:</b> $envPath<br><br>";

// 2. آیا فایل وجود دارد؟
if (!file_exists($envPath)) {
    die("<h2 style='color:red'>❌ Error: .env file NOT FOUND!</h2>
    <p>Please check:</p>
    <ul>
        <li>File is named exactly <code>.env</code> (not .env.txt)</li>
        <li>File is in the project root (next to config.php, not inside public)</li>
    </ul>");
}

echo "<h2 style='color:green'>✅ .env File Found!</h2>";

// 3. نمایش محتوای فایل (بدون نمایش رمزها اگر نگرانید، اما برای دیباگ لازم است)
$content = file_get_contents($envPath);
echo "<h3>📄 File Content:</h3>";
echo "<pre style='background:#f4f4f5; padding:10px; border:1px solid #ccc'>$content</pre>";

// 4. تست لود کردن کلاس Env
$envClass = __DIR__ . '/../app/Core/Env.php';
if (!file_exists($envClass)) {
    die("<h2 style='color:red'>❌ Error: app/Core/Env.php NOT FOUND!</h2>");
}

require $envClass;
\App\Core\Env::load($envPath);

// 5. بررسی خروجی نهایی
echo "<h3>📊 Loaded Variables (Checking \$_ENV):</h3>";
echo "DB_HOST: <b>" . ($_ENV['DB_HOST'] ?? '<span style="color:red">NULL</span>') . "</b><br>";
echo "DB_NAME: <b>" . ($_ENV['DB_NAME'] ?? '<span style="color:red">NULL</span>') . "</b><br>";
echo "DB_USER: <b>" . ($_ENV['DB_USER'] ?? '<span style="color:red">NULL</span>') . "</b><br>";
echo "APP_ENV: <b>" . ($_ENV['APP_ENV'] ?? '<span style="color:red">NULL</span>') . "</b><br>";

echo "<hr>";
echo "<h3>🛠 Solution Check:</h3>";
if (empty($_ENV['DB_NAME']) || $_ENV['DB_NAME'] === 'نام_دیتابیس_شما') {
    echo "<p style='color:red'>⚠️ <b>Problem:</b> You haven't changed the default values in .env file!</p>";
} else {
    echo "<p style='color:green'>Values look customized. Check your database credentials again.</p>";
}