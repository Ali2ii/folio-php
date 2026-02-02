<?php
// public/test_db.php
// این فایل فقط برای تست اتصال است و هیچ وابستگی به کدهای پروژه ندارد.

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = $_POST['host'];
    $dbname = $_POST['dbname'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    try {
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5, // 5 ثانیه تایم اوت
        ];
        
        $pdo = new PDO($dsn, $user, $pass, $options);
        
        $serverInfo = $pdo->getAttribute(PDO::ATTR_SERVER_INFO);
        $message = "<div style='color:green; border:2px solid green; padding:15px; background:#f0fff4;'>
            <h2>✅ اتصال موفقیت‌آمیز بود!</h2>
            <p>اطلاعات سرور: $serverInfo</p>
            <p><strong>لطفاً همین اطلاعات را دقیقاً در صفحه نصب وارد کنید.</strong></p>
        </div>";

    } catch (PDOException $e) {
        $error = $e->getMessage();
        $code = $e->getCode();
        
        $hint = "";
        if (str_contains($error, "Access denied")) {
            $hint = "⚠️ رمز عبور یا نام کاربری اشتباه است.";
        } elseif (str_contains($error, "Unknown database")) {
            $hint = "⚠️ دیتابیس '$dbname' وجود ندارد. لطفاً ابتدا آن را بسازید.";
        } elseif (str_contains($error, "No such file or directory") || str_contains($error, "Connection refused")) {
            $hint = "⚠️ مشکل هاست! اگر نوشتید <b>localhost</b>، لطفاً آن را به <b>127.0.0.1</b> تغییر دهید (یا برعکس).";
        }

        $message = "<div style='color:red; border:2px solid red; padding:15px; background:#fff5f5;'>
            <h2>❌ خطا در اتصال</h2>
            <p><strong>کد خطا:</strong> $code</p>
            <p><strong>پیام سیستم:</strong> $error</p>
            <hr>
            <p><strong>💡 راه حل پیشنهادی:</strong> $hint</p>
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تست اتصال دیتابیس</title>
    <style>
        body { font-family: sans-serif; padding: 50px; background: #f3f4f6; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 5px 0 15px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #1d4ed8; }
        label { font-weight: bold; font-size: 14px; color: #374151; }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="text-align:center; margin-top:0;">🔍 تست اتصال دیتابیس</h1>
        
        <?= $message ?>

        <form method="POST">
            <label>هاست (Host):</label>
            <input type="text" name="host" value="127.0.0.1" placeholder="مثلاً 127.0.0.1">

            <label>نام دیتابیس (Database Name):</label>
            <input type="text" name="dbname" placeholder="نام دیتابیسی که ساختید">

            <label>نام کاربری (User):</label>
            <input type="text" name="user" value="root">

            <label>رمز عبور (Password):</label>
            <input type="text" name="pass" placeholder="خالی یا رمز شما">

            <button type="submit">بررسی اتصال</button>
        </form>
        
        <p style="text-align:center; font-size:12px; color:#666; margin-top:20px;">
            نکته: اگر با <b>localhost</b> نشد، حتماً با <b>127.0.0.1</b> تست کنید.
        </p>
    </div>
</body>
</html>