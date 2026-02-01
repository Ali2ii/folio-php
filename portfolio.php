<?php
/** @var array $projects */
/** @var array $settings */

use App\Core\App;
use App\Core\SeoManager;

// 1. اطمینان از وجود متغیرها
$projects = $projects ?? [];
$settings = $settings ?? [];

// 2. فراخوانی سیستم سئو
// چون این فایل در ریشه است، مسیر require متفاوت است
require_once __DIR__ . '/app/Core/SeoManager.php';
$seo = new SeoManager();

// 3. توابع کمکی
$s = function($key) use ($settings) {
    $defaults = [
        'hero_name' => 'Ali Asghar Yaqubi',
        'hero_title' => 'Full-Stack Developer',
        'hero_bio' => 'Full-Stack Developer & AI Engineer.',
        'email' => 'contact@aliasghar.me',
        'resume_link' => '#',
        'social_github' => 'https://github.com',
        'social_linkedin' => 'https://linkedin.com',
        'location' => 'Afghanistan'
    ];
    $value = $settings[$key] ?? $defaults[$key] ?? '';
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};

$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$normalizeStack = function ($value): array {
    if (is_array($value)) return array_values(array_filter(array_map('strval', $value)));
    if (is_string($value)) {
        $trim = trim($value);
        if ($trim === '') return [];
        $decoded = json_decode($trim, true);
        return (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) 
            ? array_values(array_filter(array_map('strval', $decoded))) 
            : array_values(array_filter(array_map('trim', explode(',', $trim))));
    }
    return [];
};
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
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        obsidian: '#05050A',
                        charcoal: '#0F1115',
                        glass: 'rgba(255, 255, 255, 0.03)',
                        glassBorder: 'rgba(255, 255, 255, 0.08)',
                        neonPurple: '#A855F7',
                        neonCyan: '#06b6d4',
                        neonGreen: '#10b981',
                    },
                    backgroundImage: {
                        'grid-pattern': "linear-gradient(to right, #1f2937 1px, transparent 1px), linear-gradient(to bottom, #1f2937 1px, transparent 1px)",
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #05050A; color: #e2e8f0; overflow-x: hidden; }
        .ambient-glow { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100vw; height: 100vh; background: radial-gradient(circle at 50% 50%, rgba(168, 85, 247, 0.08), rgba(6, 182, 212, 0.05), transparent 60%); z-index: -1; pointer-events: none; }
        .bento-card { background: rgba(15, 17, 21, 0.6); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 1.5rem; position: relative; overflow: hidden; transition: transform 0.3s ease, border-color 0.3s ease; }
        .bento-card:hover { border-color: rgba(255, 255, 255, 0.2); transform: translateY(-2px); }
        .spotlight { pointer-events: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(600px circle at var(--mouse-x) var(--mouse-y), rgba(255,255,255,0.06), transparent 40%); z-index: 2; opacity: 0; transition: opacity 0.3s; }
        .bento-card:hover .spotlight { opacity: 1; }
        .tech-badge { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); padding: 0.5rem 1rem; border-radius: 9999px; font-size: 0.85rem; font-family: 'JetBrains Mono', monospace; transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem; }
        .tech-badge:hover { background: rgba(168, 85, 247, 0.2); border-color: rgba(168, 85, 247, 0.5); color: #fff; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #05050A; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
        .bg-grid { background-size: 40px 40px; mask-image: linear-gradient(to bottom, transparent, 10%, black, 90%, transparent); opacity: 0.1; position: fixed; inset: 0; z-index: -1; }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col items-center justify-center p-4 md:p-8">

    <div class="ambient-glow"></div>
    <div class="bg-grid bg-grid-pattern"></div>

    <main class="w-full max-w-7xl grid grid-cols-1 md:grid-cols-4 gap-4 auto-rows-[minmax(180px,auto)]" id="grid-container">

        <div class="bento-card col-span-1 md:col-span-2 md:row-span-2 p-8 flex flex-col justify-between group">
            <div class="spotlight"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-4">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-neonGreen opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-neonGreen"></span>
                    </span>
                    <span class="text-xs font-mono text-neonGreen uppercase tracking-widest">AVAILABLE FOR WORK</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-gray-400 mb-2">
                    <?= $s('hero_name') ?>
                </h1>
                <h2 class="text-xl text-neonPurple font-mono mb-6"><?= $s('hero_title') ?></h2>
                <p class="text-gray-400 leading-relaxed max-w-md">
                    <?= $s('hero_bio') ?>
                </p>
            </div>
            <div class="mt-6 flex gap-4 relative z-10">
                <a href="mailto:<?= $s('email') ?>" class="px-6 py-2 rounded-lg bg-white text-black font-semibold hover:bg-gray-200 transition-colors flex items-center gap-2">
                    <i class="ph ph-envelope-simple text-lg"></i> Contact
                </a>
                <a href="<?= $s('resume_link') ?>" class="px-6 py-2 rounded-lg border border-white/20 hover:bg-white/10 transition-colors flex items-center gap-2">
                    <i class="ph ph-file-text text-lg"></i> Resume
                </a>
            </div>
            <a href="/admin/login" class="absolute bottom-8 right-8 text-xs font-mono text-gray-700 hover:text-gray-500 transition-colors">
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
                    <span class="tech-badge"><i class="ph ph-snake"></i> Python</span>
                    <span class="tech-badge"><i class="ph ph-lightning"></i> FastAPI</span>
                    <span class="tech-badge"><i class="ph ph-device-mobile"></i> Flutter</span>
                    <span class="tech-badge"><i class="ph ph-brain"></i> AI / DL</span>
                    <span class="tech-badge"><i class="ph ph-linux-logo"></i> Linux</span>
                    <span class="tech-badge"><i class="ph ph-docker-logo"></i> Docker</span>
                    <span class="tech-badge"><i class="ph ph-database"></i> PostgreSQL</span>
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
                <div class="text-3xl font-bold text-white">18.15</div>
                <div class="text-xs text-gray-400 font-mono uppercase tracking-wider mt-1">Diploma GPA (CS)</div>
                <div class="mt-4 text-xs text-gray-500 border-t border-white/10 pt-2">
                    Top performing student in Computer Science fundamentals.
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

        <?php if (!empty($projects)): ?>
            <?php foreach ($projects as $project): 
                $stack = $normalizeStack($project['tech_stack'] ?? []);
                // استفاده از App::image برای مسیر صحیح عکس
                $rawImg = !empty($project['image']) ? $project['image'] : ($project['image_path'] ?? '');
                $img = App::image($rawImg);
            ?>
            <a href="/project/<?= $e($project['id']) ?>" class="bento-card col-span-1 md:col-span-2 p-6 group relative overflow-hidden flex flex-col justify-between min-h-[240px]">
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
        <?php else: ?>
            <div class="bento-card col-span-1 md:col-span-2 p-8 flex items-center justify-center border-dashed border-gray-700">
                <div class="text-center text-gray-500">
                    <i class="ph ph-folder-dashed text-4xl mb-2"></i>
                    <p>No projects published yet.</p>
                </div>
            </div>
        <?php endif; ?>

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
</body>
</html>