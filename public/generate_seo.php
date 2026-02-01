<?php
// فایل: public/generate_seo.php
declare(strict_types=1);

require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Models/Project.php';
require __DIR__ . '/../app/Models/Setting.php';

use App\Models\Project;
use App\Models\Setting;

echo "<h1>SEO Generator 🚀</h1>";

// 1. تنظیمات پایه
$baseUrl = "https://" . ($_SERVER['HTTP_HOST'] ?? 'aliasghar.me');
$baseDir = __DIR__; // پوشه public

// 2. تولید sitemap.xml
echo "Generating sitemap.xml... ";
try {
    $projectModel = new Project();
    $projects = $projectModel->getAll();

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

    // صفحه اصلی
    $xml .= "  <url>\n";
    $xml .= "    <loc>{$baseUrl}/</loc>\n";
    $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
    $xml .= "    <changefreq>daily</changefreq>\n";
    $xml .= "    <priority>1.0</priority>\n";
    $xml .= "  </url>\n";

    // صفحات پروژه‌ها
    foreach ($projects as $p) {
        $url = $baseUrl . '/project/' . $p['id'];
        $date = date('Y-m-d', strtotime($p['updated_at'] ?? $p['created_at']));
        $xml .= "  <url>\n";
        $xml .= "    <loc>{$url}</loc>\n";
        $xml .= "    <lastmod>{$date}</lastmod>\n";
        $xml .= "    <changefreq>weekly</changefreq>\n";
        $xml .= "    <priority>0.8</priority>\n";
        $xml .= "  </url>\n";
    }

    $xml .= '</urlset>';

    // ذخیره فایل
    if (file_put_contents($baseDir . '/sitemap.xml', $xml)) {
        echo "<span style='color:green'>OK ✅</span><br>";
        echo "<small>File created at: " . $baseDir . '/sitemap.xml' . "</small><br>";
    } else {
        echo "<span style='color:red'>Failed (Permission Error) ❌</span><br>";
    }

} catch (Exception $e) {
    echo "<span style='color:red'>Error: " . $e->getMessage() . "</span><br>";
}

echo "<hr>";

// 3. تولید robots.txt
echo "Generating robots.txt... ";
try {
    $txt = "User-agent: *\n";
    $txt .= "Allow: /\n";
    $txt .= "Disallow: /admin/\n";
    $txt .= "Disallow: /includes/\n";
    $txt .= "Disallow: /uploads/*.php\n";
    $txt .= "\n";
    $txt .= "Sitemap: {$baseUrl}/sitemap.xml";

    if (file_put_contents($baseDir . '/robots.txt', $txt)) {
        echo "<span style='color:green'>OK ✅</span><br>";
    } else {
        echo "<span style='color:red'>Failed ❌</span><br>";
    }

} catch (Exception $e) {
    echo "<span style='color:red'>Error: " . $e->getMessage() . "</span><br>";
}

echo "<br><br><a href='/'>Go to Home</a> | <a href='/sitemap.xml' target='_blank'>View Sitemap</a>";