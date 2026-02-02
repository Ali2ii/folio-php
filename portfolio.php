<?php
/** @var array $projects */
/** @var array $settings */

use App\Core\App;
use App\Core\SeoManager;

// اطمینان از وجود متغیرها
$projects = $projects ?? [];
$settings = $settings ?? [];

// لود سیستم سئو
require_once __DIR__ . '/app/Core/SeoManager.php';
$seo = new SeoManager();

// --- توابع کمکی ---
$s = function($key) use ($settings) {
    return htmlspecialchars((string)($settings[$key] ?? ''), ENT_QUOTES, 'UTF-8');
};
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// --- 1. پردازش Tech Stack و آیکون‌ها ---
$homeStack = [];
// بررسی می‌کنیم آیا در تنظیمات چیزی ذخیره شده است؟
if (!empty($settings['home_tech_stack'])) {
    // اگر بود، آن را از حالت متن (CSV) به آرایه تبدیل کن
    $homeStack = array_map('trim', explode(',', $settings['home_tech_stack']));
} else {
    // اگر نبود، این پیش‌فرض‌ها را نمایش بده
    $homeStack = ['Python', 'FastAPI', 'Flutter', 'AI / DL', 'Linux', 'Docker', 'PostgreSQL'];
}

// لیست آیکون‌ها را از تنظیمات می‌خوانیم (JSON)
$iconMap = json_decode($settings['tech_icon_map'] ?? '[]', true);
if (empty($iconMap)) {
    // آیکون‌های پیش‌فرض
    $iconMap = [
        'python' => 'ph-snake', 'react' => 'ph-atom', 'docker' => 'ph-docker-logo', 
        'linux' => 'ph-linux-logo', 'php' => 'ph-file-php', 'js' => 'ph-file-js',
        'flutter' => 'ph-device-mobile', 'ai' => 'ph-brain', 'fastapi' => 'ph-lightning'
    ];
}

// --- 2. پردازش وضعیت کاری (Status & Colors) ---
$statusText = $s('hero_status') ?: 'AVAILABLE FOR WORK';

// پیدا کردن رنگ برای وضعیت‌های کاستوم
$savedCustoms = json_decode($settings['custom_statuses'] ?? '[]', true);
$customColorKey = 'purple'; // پیش‌فرض کاستوم
if (is_array($savedCustoms)) {
    foreach ($savedCustoms as $item) {
        $itemText = is_array($item) ? ($item['text'] ?? '') : $item;
        if ($itemText === $statusText) {
            $customColorKey = is_array($item) ? ($item['color'] ?? 'purple') : 'purple';
            break;
        }
    }
}

// تعیین کلاس‌های رنگی
$statusColor = match($statusText) {
    'AVAILABLE FOR WORK' => 'text-neonGreen',
    'BUSY / DO NOT DISTURB' => 'text-red-400',
    'OPEN TO OFFERS' => 'text-yellow-400',
    'ON VACATION' => 'text-blue-400',
    default => match($customColorKey) { 
        'pink' => 'text-pink-400',
        'cyan' => 'text-cyan-400',
        'orange' => 'text-orange-400',
        'gray' => 'text-gray-400',
        default => 'text-neonPurple'
    }
};

$dotColor = match($statusText) {
    'AVAILABLE FOR WORK' => 'bg-neonGreen',
    'BUSY / DO NOT DISTURB' => 'bg-red-500',
    'OPEN TO OFFERS' => 'bg-yellow-500',
    'ON VACATION' => 'bg-blue-500',
    default => match($customColorKey) {
        'pink' => 'bg-pink-500',
        'cyan' => 'bg-cyan-500',
        'orange' => 'bg-orange-500',
        'gray' => 'bg-gray-500',
        default => 'bg-neonPurple'
    }
};

// --- 3. تصویر پس‌زمینه کارت اصلی ---
$heroBg = !empty($settings['hero_bg_image']) ? App::image($settings['hero_bg_image']) : '';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= $seo->render([]) ?>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Outfit', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] },
                    colors: { obsidian: '#05050A', neonPurple: '#A855F7', neonCyan: '#06b6d4', neonGreen: '#10b981' },
                    backgroundImage: { 'grid-pattern': "linear-gradient(to right, #1f2937 1px, transparent 1px), linear-gradient(to bottom, #1f2937 1px, transparent 1px)" }
                }
            }
        }
    </script>
    <style>
        body { background-color: #05050A; color: #e2e8f0; overflow-x: hidden; }
        .ambient-glow { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100vw; height: 100vh; background: radial-gradient(circle at 50% 50%, rgba(168, 85, 247, 0.08), rgba(6, 182, 212, 0.05), transparent 60%); z-index: -1; pointer-events: none; }
        .bento-card { background: rgba(15, 17, 21, 0.6); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 1.5rem; position: relative; overflow: hidden; transition: transform 0.3s ease, border-color 0.3s ease; }
        .bento-card:hover { border-color: rgba(255, 255, 255, 0.2); transform: translateY(-2px); }
        .spotlight { pointer-events: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(600px circle at var(--mouse-x) var(--mouse-y), rgba(255,255,255,0.06), transparent 40%); z-index: 2; opacity: 0; transition: opacity 0.3s; }
        .bento-card:hover .spotlight { opacity: 1; }
        .tech-badge { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); padding: 0.5rem 1rem; border-radius: 9999px; font-size: 0.85rem; font-family: 'JetBrains Mono', monospace; transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem; cursor: default; }
        .tech-badge:hover { background: rgba(168, 85, 247, 0.2); border-color: rgba(168, 85, 247, 0.5); color: #fff; }
        .bg-grid { background-size: 40px 40px; mask-image: linear-gradient(to bottom, transparent, 10%, black, 90%, transparent); opacity: 0.1; position: fixed; inset: 0; z-index: -1; }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col items-center justify-center p-4 md:p-8">

    <div class="ambient-glow"></div>
    <div class="bg-grid bg-grid-pattern"></div>

    <main class="w-full max-w-7xl grid grid-cols-1 md:grid-cols-4 gap-4 auto-rows-[minmax(180px,auto)]">

        <div class="bento-card col-span-1 md:col-span-2 md:row-span-2 p-8 flex flex-col justify-between group relative">
            <div class="spotlight"></div>
            
            <?php if ($heroBg): ?>
                <div class="absolute inset-0 z-0">
                    <img src="<?= $e($heroBg) ?>" class="w-full h-full object-cover opacity-40 group-hover:opacity-50 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0F1115] via-[#0F1115]/80 to-transparent"></div>
                </div>
            <?php endif; ?>

            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-4">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 <?= $dotColor ?>"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 <?= $dotColor ?>"></span>
                    </span>
                    <span class="text-xs font-mono uppercase tracking-widest <?= $statusColor ?>">
                        <?= $e($statusText) ?>
                    </span>
                </div>

                <h1 class="text-4xl md:text-5xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-gray-400 mb-2">
                    <?= $s('hero_name') ?>
                </h1>
                <h2 class="text-xl text-neonPurple font-mono mb-6"><?= $s('hero_title') ?></h2>
                <p class="text-gray-300 leading-relaxed max-w-md drop-shadow-md">
                    <?= $s('hero_bio') ?>
                </p>
            </div>
            
            <div class="mt-6 flex gap-4 relative z-10">
                <a href="mailto:<?= $s('email') ?>" class="px-6 py-2 rounded-lg bg-white text-black font-semibold hover:bg-gray-200 transition-colors flex items-center gap-2">
                    <i class="ph ph-envelope-simple text-lg"></i> Contact
                </a>
                <a href="<?= $s('resume_link') ?>" class="px-6 py-2 rounded-lg border border-white/20 hover:bg-white/10 transition-colors flex items-center gap-2 backdrop-blur-sm">
                    <i class="ph ph-file-text text-lg"></i> Resume
                </a>
            </div>
            
            <a href="/admin/login" class="absolute bottom-8 right-8 text-xs font-mono text-gray-500 hover:text-white transition-colors z-20 opacity-50 hover:opacity-100">
                <i class="ph ph-lock-key"></i>
            </a>
        </div>

        <div class="bento-card col-span-1 md:col-span-1 md:row-span-2 p-6 flex flex-col group">
            <div class="spotlight"></div>
            <div class="relative z-10 h-full flex flex-col">
                <div class="flex items-center gap-2 mb-6">
                    <i class="ph ph-code text-2xl text-neonCyan"></i>
                    <h3 class="text-lg font-bold">Tech Stack</h3>
                </div>
                
                <div class="flex flex-wrap gap-2 content-start">
                    <?php foreach ($homeStack as $tech): 
                        // منطق پیدا کردن آیکون مناسب
                        $iconClass = 'ph-check-circle'; // آیکون پیش‌فرض
                        foreach ($iconMap as $keyword => $cls) {
                            // جستجوی کلمه کلیدی در نام تکنولوژی (مثلاً جستجوی 'python' در 'Advanced Python')
                            if (stripos($tech, $keyword) !== false) {
                                $iconClass = $cls;
                                break;
                            }
                        }
                    ?>
                        <span class="tech-badge">
                            <i class="ph <?= $e($iconClass) ?>"></i>
                            <?= $e($tech) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
                
                <div class="mt-auto pt-6 border-t border-white/10">
                    <p class="text-xs text-gray-500 font-mono">ENVIRONMENT</p>
                    <div class="mt-2 text-sm text-gray-300 flex items-center gap-2">
                         <i class="ph ph-terminal-window text-neonPurple"></i> Arch/Ubuntu
                    </div>
                </div>
            </div>
        </div>

        <div class="bento-card col-span-1 p-6 flex flex-col justify-center group">
            <div class="spotlight"></div>
            <div class="relative z-10 text-center">
                <i class="ph ph-graduation-cap text-4xl text-neonPurple mb-2 mx-auto"></i>
                <div class="text-3xl font-bold text-white"><?= $s('stats_number') ?></div>
                <div class="text-xs text-gray-400 font-mono uppercase tracking-wider mt-1"><?= $s('stats_title') ?></div>
                <div class="mt-4 text-xs text-gray-500 border-t border-white/10 pt-2">
                    <?= $s('stats_desc') ?>
                </div>
            </div>
        </div>

        <div class="bento-card col-span-1 p-6 flex flex-col justify-between group">
            <div class="spotlight"></div>
            <div class="relative z-10">
                <h3 class="text-sm font-bold text-gray-400 uppercase mb-4">Connect</h3>
                <div class="flex gap-4 justify-center">
                    <a href="<?= $s('social_github') ?>" target="_blank" class="h-12 w-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-white/10 hover:border-white/30 transition-all">
                        <i class="ph ph-github-logo text-2xl text-white"></i>
                    </a>
                    <a href="<?= $s('social_linkedin') ?>" target="_blank" class="h-12 w-12 rounded-full bg-blue-600/20 border border-blue-500/30 flex items-center justify-center hover:bg-blue-600/30 hover:border-blue-400 transition-all">
                        <i class="ph ph-linkedin-logo text-2xl text-blue-400"></i>
                    </a>
                </div>
            </div>
            <div class="relative z-10 text-center mt-4">
                <span class="text-xs text-gray-500 flex items-center justify-center gap-1">
                    <i class="ph ph-map-pin"></i> Based in <?= $s('location') ?>
                </span>
            </div>
        </div>

        <?php foreach ($projects as $project): 
            $stack = [];
            if (!empty($project['tech_stack'])) {
                 $stack = array_map('trim', explode(',', $project['tech_stack']));
            }
            $rawImg = !empty($project['image_path']) ? $project['image_path'] : ($project['image'] ?? '');
            $img = !empty($rawImg) ? App::image($rawImg) : '';
            $projectLink = '/project/' . ($project['slug'] ?: $project['id']);
        ?>
        <a href="<?= $e($projectLink) ?>" class="bento-card col-span-1 md:col-span-2 p-6 group relative overflow-hidden flex flex-col justify-between min-h-[240px]">
            <div class="spotlight"></div>
            
            <?php if ($img): ?>
            <div class="absolute inset-0 z-0 opacity-30 group-hover:opacity-50 transition-all duration-500">
                 <img src="<?= $e($img) ?>" class="w-full h-full object-cover">
                 <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
            </div>
            <?php else: ?>
            <div class="absolute right-0 top-0 w-1/2 h-full bg-gradient-to-l from-blue-900/20 to-transparent opacity-50"></div>
            <?php endif; ?>
            
            <div class="relative z-10 flex flex-col h-full justify-between">
                <div>
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs font-mono text-blue-400 border border-blue-400/30 px-2 py-0.5 rounded bg-blue-400/10">PROJECT</span>
                            <h3 class="text-2xl font-bold mt-2 text-white"><?= $e($project['title']) ?></h3>
                        </div>
                        <div class="h-10 w-10 flex items-center justify-center rounded-full bg-white/5 border border-white/10 group-hover:bg-neonCyan/20 group-hover:border-neonCyan transition-all duration-300">
                            <i class="ph ph-arrow-right text-xl text-gray-300 group-hover:-rotate-45 group-hover:text-neonCyan transition-transform duration-300"></i>
                        </div>
                    </div>
                    <p class="text-gray-300 mt-2 text-sm max-w-sm line-clamp-2">
                        <?= $e($project['description']) ?>
                    </p>
                </div>
                
                <div class="flex gap-2 mt-4 flex-wrap">
                    <?php foreach (array_slice($stack, 0, 4) as $tech): ?>
                    <span class="text-xs text-gray-300 bg-white/10 px-2 py-1 rounded backdrop-blur-sm border border-white/5">
                        <?= $e($tech) ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </a>
        <?php endforeach; ?>

    </main>

    <footer id="contact" class="mt-12 text-gray-600 text-sm font-mono">
        &copy; <?= date('Y') ?> <?= $s('hero_name') ?>. All Systems Operational.
    </footer>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.bento-card');
            document.addEventListener('mousemove', (e) => {
                cards.forEach(card => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    card.style.setProperty('--mouse-x', `${x}px`);
                    card.style.setProperty('--mouse-y', `${y}px`);
                });
            });
        });
    </script>
    <script src="/js/analytics.js" defer></script>
</body>
</html>