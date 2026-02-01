<?php
// اطمینان از ایمن‌سازی داده‌ها
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

// تبدیل تکست استک به آرایه
$stack = [];
if (!empty($project['tech_stack'])) {
    $decoded = json_decode($project['tech_stack'], true);
    // اگر جیسون بود دیکد کن، اگر نبود با کاما جدا کن
    $stack = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) 
        ? $decoded 
        : array_filter(array_map('trim', explode(',', $project['tech_stack'])));
}

// تصویر پیش‌فرض اگر عکسی نبود
$bgImage = !empty($project['image']) ? $project['image'] : 'https://via.placeholder.com/1200x600/0a0a0c/22d3ee?text=No+Image';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($project['title']) ?> | Project Detail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], mono: ['Fira Code', 'monospace'] },
                    colors: { void: '#0a0a0c', neon: '#00f3ff', synth: '#bd00ff', surface: '#111827' }
                }
            }
        }
    </script>
    <style>
        body { background: #0a0a0c; color: #e2e8f0; }
        .glass-panel { background: rgba(17, 24, 39, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.08); }
        .tech-tag { border: 1px solid rgba(0, 243, 255, 0.2); background: rgba(0, 243, 255, 0.05); color: #00f3ff; }
        .hero-overlay { background: linear-gradient(to top, #0a0a0c 10%, transparent 100%); }
    </style>
</head>
<body class="antialiased min-h-screen pb-20">

    <a href="/" class="fixed top-6 left-6 z-50 flex h-12 w-12 items-center justify-center rounded-full glass-panel text-slate-300 hover:text-neon hover:border-neon/50 transition-all group">
        <i class="ph-arrow-left text-xl group-hover:-translate-x-1 transition-transform"></i>
    </a>

    <div class="relative h-[60vh] w-full overflow-hidden">
        <img src="<?= $e($bgImage) ?>" alt="Project Cover" class="h-full w-full object-cover opacity-80">
        <div class="hero-overlay absolute inset-0"></div>
        
        <div class="absolute bottom-0 left-0 w-full p-6 md:p-12">
            <div class="mx-auto max-w-5xl">
                <span class="mb-2 inline-block rounded border border-synth/50 bg-synth/10 px-3 py-1 text-xs font-mono text-synth backdrop-blur-md">
                    PROJECT_ID: #<?= $project['id'] ?>
                </span>
                <h1 class="text-4xl md:text-6xl font-bold text-white tracking-tight drop-shadow-lg">
                    <?= $e($project['title']) ?>
                </h1>
            </div>
        </div>
    </div>

    <main class="mx-auto max-w-5xl px-6 -mt-10 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                <div class="glass-panel rounded-2xl p-8">
                    <h2 class="text-xl font-semibold text-slate-100 mb-4 flex items-center gap-2">
                        <i class="ph-read-cv-logo text-neon"></i> Overview
                    </h2>
                    <div class="prose prose-invert max-w-none text-slate-400 leading-relaxed text-sm md:text-base">
                        <?= nl2br($e($project['description'])) ?>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-800 bg-[#050505] p-4 font-mono text-xs shadow-2xl">
                    <div class="flex gap-1.5 mb-3 border-b border-slate-800 pb-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-red-500"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-yellow-500"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-green-500"></div>
                    </div>
                    <div class="text-slate-500">user@nexus:~/projects/<?= $e($project['slug'] ?: 'id-'.$project['id']) ?>$ cat info.json</div>
                    <pre class="mt-2 text-neon overflow-x-auto">
{
  "status": "Published",
  "created": "<?= $e($project['created_at']) ?>",
  "last_update": "<?= $e($project['updated_at']) ?>",
  "stack_count": <?= count($stack) ?>
}
                    </pre>
                </div>
            </div>

            <div class="space-y-6">
                <div class="glass-panel rounded-2xl p-6">
                    <h3 class="text-sm font-mono uppercase text-slate-500 mb-4">Tech Stack</h3>
                    <div class="flex flex-wrap gap-2">
                        <?php if(empty($stack)): ?>
                            <span class="text-slate-600 text-sm italic">No specific tech listed.</span>
                        <?php else: ?>
                            <?php foreach($stack as $tech): ?>
                                <span class="tech-tag rounded-md px-3 py-1.5 text-xs font-medium">
                                    <?= $e($tech) ?>
                                </span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="glass-panel rounded-2xl p-6">
                    <h3 class="text-sm font-mono uppercase text-slate-500 mb-4">Metadata</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex justify-between">
                            <span class="text-slate-400">Date</span>
                            <span class="text-slate-200"><?= date('M d, Y', strtotime($project['created_at'])) ?></span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-slate-400">Slug</span>
                            <span class="font-mono text-xs text-synth"><?= $e($project['slug']) ?></span>
                        </li>
                    </ul>
                </div>

                <button class="w-full rounded-xl bg-neon py-3 font-bold text-void hover:bg-neon/90 transition shadow-[0_0_20px_rgba(0,243,255,0.3)]">
                    Launch Project <i class="ph-arrow-up-right ml-1"></i>
                </button>
            </div>

        </div>
    </main>
</body>
</html>