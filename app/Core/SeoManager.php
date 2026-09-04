<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\Setting;

class SeoManager
{
    private array $settings;

    public function __construct()
    {
        $this->settings = (new Setting())->getAll();
    }

    public function render(array $data = []): string
    {
        // 1. استخراج امن داده‌ها (رفع ارور Undefined array key)
        $titleRaw = $data['title'] ?? '';
        $descRaw = $data['description'] ?? '';
        $seoTitleRaw = $data['seo_title'] ?? '';
        $seoDescRaw = $data['seo_desc'] ?? '';
        $seoKeywords = $data['seo_keywords'] ?? '';
        $techStack = $data['tech_stack'] ?? '';
        
        // آیا در صفحه پروژه هستیم؟ (اگر ID داشته باشد)
        $isProject = !empty($data['id']);

        // 2. تنظیمات پایه سایت
        $siteName = $this->settings['site_name'] ?? 'Ali Asghar Portfolio';
        $heroName = $this->settings['hero_name'] ?? 'Ali Asghar';
        $heroTitle = $this->settings['hero_title'] ?? 'Developer';
        $heroBio = $this->settings['hero_bio'] ?? '';
        $defaultImage = $this->settings['default_og_image'] ?? '';

        // 3. تعیین تایتل و توضیحات نهایی
        if ($isProject) {
            // حالت پروژه: اولویت با تایتل سئو، بعد تایتل پروژه
            $finalTitle = !empty($seoTitleRaw) ? $seoTitleRaw : "$titleRaw | $siteName";
            $finalDesc = !empty($seoDescRaw) ? $seoDescRaw : $descRaw;
            
            // تصویر پروژه
            $image = !empty($data['image']) ? $data['image'] : ($data['image_path'] ?? '');
        } else {
            // حالت صفحه اصلی
            $finalTitle = "$heroName - $heroTitle";
            $finalDesc = $heroBio;
            $image = $defaultImage;
        }

        // تمیزکاری متن‌ها (برش توضیحات به 160 کاراکتر)
        $finalDesc = mb_strimwidth(strip_tags((string)$finalDesc), 0, 160, "...");
        
        // ساخت URL کامل با پشتیبانی از Reverse Proxy (Render)
        $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
                   (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
        $protocol = $isHttps ? 'https' : 'http';
        $host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $url = "$protocol://" . $host . ($_SERVER['REQUEST_URI'] ?? '/');
        
        // کلمات کلیدی
        $finalKeywords = !empty($seoKeywords) ? $seoKeywords : ($this->settings['default_keywords'] ?? 'Full-Stack, PHP, AI');

        // 4. تولید HTML
        $html = "\n";
        
        // --- متاتگ‌های اصلی ---
        $html .= "<title>" . htmlspecialchars($finalTitle) . "</title>\n";
        $html .= "<meta name=\"description\" content=\"" . htmlspecialchars($finalDesc) . "\">\n";
        $html .= "<meta name=\"keywords\" content=\"" . htmlspecialchars($finalKeywords) . "\">\n";
        $html .= "<meta name=\"author\" content=\"" . htmlspecialchars($heroName) . "\">\n";
        $html .= "<link rel=\"canonical\" href=\"$url\">\n";
        $html .= "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n";

        // --- Favicon (نمایش در تمام صفحات) ---
        if (!empty($this->settings['favicon'])) {
            $fav = $this->settings['favicon'];
            // تشخیص نوع فایل برای مرورگر
            $ext = strtolower(pathinfo($fav, PATHINFO_EXTENSION));
            $mime = match($ext) { 
                'png' => 'image/png', 
                'ico' => 'image/x-icon', 
                'svg' => 'image/svg+xml', 
                'jpg', 'jpeg' => 'image/jpeg',
                default => 'image/png' 
            };
            $html .= "<link rel=\"icon\" type=\"$mime\" href=\"$fav\">\n";
            $html .= "<link rel=\"shortcut icon\" href=\"$fav\">\n"; // پشتیبانی مرورگرهای قدیمی
        }

        // --- Google Verification ---
        if (!empty($this->settings['google_verification'])) {
            $html .= "<meta name=\"google-site-verification\" content=\"" . htmlspecialchars($this->settings['google_verification']) . "\">\n";
        }

        // --- Open Graph (شبکه‌های اجتماعی) ---
        $html .= "<meta property=\"og:title\" content=\"" . htmlspecialchars($finalTitle) . "\">\n";
        $html .= "<meta property=\"og:description\" content=\"" . htmlspecialchars($finalDesc) . "\">\n";
        $html .= "<meta property=\"og:url\" content=\"$url\">\n";
        $html .= "<meta property=\"og:type\" content=\"" . ($isProject ? 'article' : 'website') . "\">\n";
        $html .= "<meta property=\"og:site_name\" content=\"" . htmlspecialchars($siteName) . "\">\n";
        
        // مدیریت تصویر اشتراک‌گذاری
        if ($image) {
            // تبدیل آدرس نسبی به مطلق
            if (!str_starts_with($image, 'http')) {
                $image = "$protocol://" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $image;
            }
            $html .= "<meta property=\"og:image\" content=\"$image\">\n";
            $html .= "<meta name=\"twitter:image\" content=\"$image\">\n";
            $html .= "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
        } else {
             $html .= "<meta name=\"twitter:card\" content=\"summary\">\n";
        }

        // --- Schema.org JSON-LD ---
        $schema = [
            "@context" => "https://schema.org",
            "@type" => $isProject ? "SoftwareSourceCode" : "Person",
            "name" => $isProject ? $titleRaw : $heroName,
            "url" => $url
        ];

        if ($isProject) {
            $schema['description'] = $finalDesc;
            $schema['programmingLanguage'] = $techStack ?: 'Code';
            $schema['author'] = [
                "@type" => "Person",
                "name" => $heroName
            ];
        } else {
            $schema['jobTitle'] = $heroTitle;
            $schema['sameAs'] = array_filter([
                $this->settings['social_github'] ?? '',
                $this->settings['social_linkedin'] ?? ''
            ]);
            if ($image) $schema['image'] = $image;
        }

        $html .= '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE) . '</script>';

        return $html;
    }
}