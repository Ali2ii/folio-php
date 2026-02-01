<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;

class SeoController
{
    public function sitemap(): void
    {
        header("Content-Type: application/xml; charset=utf-8");
        
        $baseUrl = "https://" . $_SERVER['HTTP_HOST'];
        $projectModel = new Project();
        $projects = $projectModel->getAll();

        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // 1. صفحه اصلی
        echo "<url><loc>$baseUrl/</loc><changefreq>daily</changefreq><priority>1.0</priority></url>";

        // 2. صفحات پروژه‌ها
        foreach ($projects as $p) {
            $url = $baseUrl . '/project/' . $p['id'];
            $date = date('Y-m-d', strtotime($p['updated_at'] ?? $p['created_at']));
            echo "<url>";
            echo "<loc>$url</loc>";
            echo "<lastmod>$date</lastmod>";
            echo "<changefreq>weekly</changefreq>";
            echo "<priority>0.8</priority>";
            echo "</url>";
        }

        echo '</urlset>';
        exit;
    }

    public function robots(): void
    {
        header("Content-Type: text/plain");
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /admin/\n";
        echo "Disallow: /includes/\n";
        echo "\n";
        echo "Sitemap: https://" . $_SERVER['HTTP_HOST'] . "/sitemap.xml";
        exit;
    }
}