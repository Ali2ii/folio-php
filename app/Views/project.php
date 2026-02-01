<?php
// توابع کمکی برای ایمن‌سازی و پردازش داده‌ها
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// پردازش استک تکنولوژی‌ها
$stack = [];
if (!empty($project['tech_stack'])) {
    $decoded = json_decode($project['tech_stack'], true);
    $stack = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) 
        ? $decoded 
        : array_filter(array_map('trim', explode(',', $project['tech_stack'])));
}

// انتخاب تصویر (یا تصویر پیش‌فرض اگر وجود نداشت)
$img = !empty($project['image']) ? $project['image'] : ($project['image_path'] ?? '');
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($project['title']) ?> | Project Details</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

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
                        neonPurple: '#A855F7',
                        neonCyan: '#06b6d4',
                        neonGreen: '#10b981',
                    },
                    boxShadow: {
                        holo: '0 0 35px rgba(6, 182, 212, 0.15)'
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #05050A; color: #e2e8f0; overflow-x: hidden; }
        
        /* افکت‌های پس‌زمینه */
        .ambient-glow { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: radial-gradient(circle at 50% 0%, rgba(168, 85, 247, 0.1), transparent 60%); z-index: -1; pointer-events: none; }
        .bg-grid { background-size: 40px 40px; mask-image: linear-gradient(to bottom, transparent, 5%, black, 95%, transparent); opacity: 0.1; position: fixed; inset: 0; z-index: -1; background-image: linear-gradient(to right, #1f2937 1px, transparent 1px), linear-gradient(to bottom, #1f2937 1px, transparent 1px); }
        
        /* پنل‌های شیشه‌ای */
        .glass-panel { background: rgba(15, 17, 21, 0.6); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.08); }
        
        /* اسکرول بار */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #05050A; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
    </style>
</head>
<body class="antialiased min-h-screen relative selection:bg-neonCyan/30 selection:text-white">

    <div class="ambient-glow"></div>
    <div class="bg-grid"></div>

    <header class="fixed top-0 inset-x-0 z-50">
        <div class="mx-auto max-w-7xl px-4 pt-4">
            <nav class="flex items-center justify-between rounded-2xl glass-panel px-6 py-4 shadow-holo">
                <a href="/" class="group flex items-center gap-2 text-sm font-mono text-gray-400 hover:text-neonCyan transition-colors">
                    <i class="ph ph-arrow-left text-lg group-hover:-translate-x-1 transition-transform"></i>
                    BACK_TO_HOME
                </a>

                <span class="font-mono text-sm uppercase tracking-widest text-slate-200 hidden sm:block">
                    Project <span class="text-neonCyan">#<?= $e($project['id']) ?></span>
                </span>
            </nav>
        </div>
    </header>

    <div class="relative w-full h-[60vh] mt-24 sm:mt-0">
        <?php if ($img): ?>
            <div class="absolute inset-0">
                <img src="<?= $e($img) ?>" class="w-full h-full object-cover opacity-80">
                <div class="absolute inset-0 bg-gradient-to-t from-[#05050A] via-[#05050A]/60 to-transparent"></div>
            </div>
        <?php else: ?>
            <div class="absolute inset-0 bg-gradient-to-br from-charcoal to-obsidian flex items-center justify-center">
                <i class="ph ph-image text-8xl text-white/5"></i>
            </div>
        <?php endif; ?>

        <div class="absolute bottom-0 left-0 w-full p-4 md:p-12 z-10">
            <div class="mx-auto max-w-7xl">
                <div class="inline-flex items-center gap-2 rounded-full bg-neonCyan/10 border border-neonCyan/20 px-3 py-1 text-xs font-mono text-neonCyan mb-4 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-neonCyan animate-pulse"></span>
                    PUBLISHED PROJECT
                </div>
                <h1 class="text-4xl md:text-7xl font-bold text-white tracking-tight drop-shadow-2xl">
                    <?= $e($project['title']) ?>
                </h1>
            </div>
        </div>
    </div>

    <main class="mx-auto max-w-7xl px-4 py-12 relative z-20 -mt-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                <div class="glass-panel rounded-3xl p-8 md:p-10">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                        <i class="ph ph-read-cv-logo text-neonPurple text-2xl"></i>
                        Overview
                    </h2>
                    <div class="prose prose-invert prose-lg max-w-none text-gray-300 leading-relaxed font-light">
                        <?= nl2br($e($project['description'])) ?>
                    </div>
                </div>

                <div class="rounded-xl border border-white/10 bg-[#0a0a0c] p-5 font-mono text-xs shadow-2xl overflow-hidden">
                    <div class="flex gap-2 mb-4 opacity-50">
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                    </div>
                    <div class="text-gray-500">$ systemctl status project-<?= $e($project['id']) ?></div>
                    <div class="mt-2 text-neonGreen">● Active: running since <?= $e($project['created_at']) ?></div>
                    <div class="text-gray-400 pl-4">Process: Loaded <?= count($stack) ?> technologies</div>
                    <div class="text-gray-400 pl-4">Slug: /<?= $e($project['slug'] ?: 'undefined') ?></div>
                    <div class="mt-2 text-gray-500 animate-pulse">_</div>
                </div>
            </div>

            <div class="space-y-6">
                
                <div class="glass-panel rounded-3xl p-6">
                    <h3 class="text-xs font-mono uppercase tracking-widest text-gray-400 mb-6 flex items-center gap-2">
                        <i class="ph ph-cpu"></i> Tech Stack
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <?php if (empty($stack)): ?>
                            <span class="text-gray-500 italic text-sm">No specific tech listed.</span>
                        <?php else: ?>
                            <?php foreach ($stack as $tech): ?>
                                <span class="px-3 py-1.5 rounded-lg text-xs font-mono bg-white/5 border border-white/10 text-neonCyan hover:bg-neonCyan/10 hover:border-neonCyan/50 transition-all cursor-default">
                                    <?= $e($tech) ?>
                                </span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="glass-panel rounded-3xl p-6">
                    <h3 class="text-xs font-mono uppercase tracking-widest text-gray-400 mb-6 flex items-center gap-2">
                        <i class="ph ph-info"></i> Metadata
                    </h3>
                    <ul class="space-y-4 text-sm">
                        <li class="flex justify-between items-center border-b border-white/5 pb-3">
                            <span class="text-gray-400">Date</span>
                            <span class="text-white font-mono"><?= date('M d, Y', strtotime($project['created_at'])) ?></span>
                        </li>
                        <li class="flex justify-between items-center border-b border-white/5 pb-3">
                            <span class="text-gray-400">Last Update</span>
                            <span class="text-white font-mono"><?= date('M d, Y', strtotime($project['updated_at'])) ?></span>
                        </li>
                        <li class="flex justify-between items-center pt-1">
                            <span class="text-gray-400">Status</span>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-green-500/10 px-2 py-0.5 text-xs font-medium text-green-400">
                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span> Live
                            </span>
                        </li>
                    </ul>
                </div>

                <button class="w-full group relative overflow-hidden rounded-xl bg-white text-black font-bold py-4 transition-all hover:scale-[1.02]">
                    <div class="relative z-10 flex items-center justify-center gap-2">
                        Open Project <i class="ph ph-arrow-up-right group-hover:rotate-45 transition-transform"></i>
                    </div>
                    <div class="absolute inset-0 z-0 bg-gradient-to-r from-neonCyan to-neonPurple opacity-0 group-hover:opacity-20 transition-opacity"></div>
                </button>

            </div>
        </div>
    </main>

    <footer class="mt-20 border-t border-white/5 bg-black py-8 text-center text-xs text-gray-600 font-mono">
        &copy; <?= date('Y') ?> Ali Asghar Yaqubi. System Operational.
    </footer>

</body>
</html>