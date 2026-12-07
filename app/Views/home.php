<?php
use App\Core\App;
use App\Core\Security;

/** @var array $projects */
/** @var array $settings */
$settings = $settings ?? [];
$contactEmail = !empty($settings['email']) ? (string)$settings['email'] : 'contact@example.com';

$normalize = function ($val) {
    if (is_array($val)) return $val;
    if (empty($val)) return [];
    $json = json_decode($val, true);
    return is_array($json) ? $json : array_map('trim', explode(',', $val));
};
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Owner | Full-Stack Developer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Outfit', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] },
                    colors: { dark: '#05050A', neon: '#A855F7', cyan: '#06b6d4' }
                }
            }
        }
    </script>
    <style>
        body { background-color: #05050A; color: #e2e8f0; }
        .bento-card {
            background: rgba(15, 17, 21, 0.6); backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 1.5rem;
            position: relative; overflow: hidden; transition: all 0.3s ease;
        }
        .bento-card:hover { border-color: rgba(255, 255, 255, 0.2); transform: translateY(-2px); }
        .spotlight {
            pointer-events: none; position: absolute; inset: 0;
            background: radial-gradient(600px circle at var(--x) var(--y), rgba(255,255,255,0.06), transparent 40%);
            opacity: 0; transition: opacity 0.3s;
        }
        .bento-card:hover .spotlight { opacity: 1; }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col items-center justify-center p-4 md:p-8">
    
    <div class="fixed inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(168,85,247,0.08),transparent_60%)] -z-10"></div>

    <main class="w-full max-w-7xl grid grid-cols-1 md:grid-cols-4 gap-4 auto-rows-[minmax(180px,auto)]">
        
        <div class="bento-card col-span-1 md:col-span-2 md:row-span-2 p-8 flex flex-col justify-between group">
            <div class="spotlight"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-4">
                    <span class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    <span class="text-xs font-mono text-green-400 tracking-widest ml-3">AVAILABLE FOR WORK</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">Portfolio Owner</h1>
                <h2 class="text-xl text-neon font-mono mb-6">Full-Stack Architect</h2>
                <p class="text-gray-400 max-w-md">Building scalable systems with Python, FastAPI & Flutter. Focused on Deep Learning integration.</p>
            </div>
            <div class="mt-6 flex gap-4 relative z-10">
                <a href="mailto:<?= Security::e($contactEmail) ?>" class="px-6 py-2 rounded-lg bg-white text-black font-bold hover:bg-gray-200 transition">Contact</a>
                <a href="<?= App::url('api/projects') ?>" target="_blank" class="px-6 py-2 rounded-lg border border-white/20 hover:bg-white/10 transition font-mono text-sm flex items-center gap-2">
                    API JSON <i class="ph ph-arrow-up-right"></i>
                </a>
            </div>
        </div>

        <div class="bento-card col-span-1 md:row-span-2 p-6 flex flex-col">
            <div class="spotlight"></div>
            <div class="relative z-10">
                <h3 class="text-lg font-bold mb-4 flex items-center gap-2"><i class="ph ph-code text-cyan"></i> Stack</h3>
                <div class="flex flex-wrap gap-2">
                    <?php $skills = ['Python','FastAPI','Flutter','Docker','Linux','PostgreSQL','AI/DL']; 
                    foreach($skills as $s): ?>
                        <span class="px-3 py-1 rounded-full border border-white/10 bg-white/5 text-xs font-mono hover:border-neon/50 transition"><?= $s ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="bento-card col-span-1 p-6 flex flex-col justify-center items-center text-center">
            <div class="spotlight"></div>
            <div class="relative z-10">
                <div class="text-3xl font-bold text-white">18.15</div>
                <div class="text-xs text-gray-400 font-mono mt-1">GPA (Computer Science)</div>
            </div>
        </div>

        <div class="bento-card col-span-1 p-6 flex justify-center items-center gap-4">
            <div class="spotlight"></div>
            <a href="#" class="p-3 rounded-full bg-white/5 hover:bg-white/10 transition"><i class="ph ph-github-logo text-2xl"></i></a>
            <a href="#" class="p-3 rounded-full bg-blue-600/20 text-blue-400 hover:bg-blue-600/30 transition"><i class="ph ph-linkedin-logo text-2xl"></i></a>
        </div>

<?php foreach ($projects as $p): $tags = $normalize($p['tech_stack']); ?>
    <a href="<?= App::url('project/' . $p['id']) ?>" class="bento-card col-span-1 md:col-span-2 p-6 group relative min-h-[240px] flex flex-col justify-between cursor-pointer">
        
        <div class="spotlight"></div>
        
        <?php if (!empty($p['image_path'])): ?>
            <div class="absolute inset-0 opacity-20 group-hover:opacity-30 transition duration-500">
                <img src="<?= htmlspecialchars(App::url($p['image_path'])) ?>" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/80 to-transparent"></div>
            </div>
        <?php endif; ?>
        
        <div class="relative z-10">
            <div class="flex justify-between items-start">
                <span class="text-xs font-mono text-cyan border border-cyan/30 px-2 py-0.5 rounded bg-cyan/10">PROJECT</span>
                <i class="ph ph-arrow-right text-2xl -rotate-45 text-gray-500 group-hover:text-white group-hover:rotate-0 transition-all duration-300"></i>
            </div>
            <h3 class="text-2xl font-bold text-white mt-3"><?= htmlspecialchars($p['title']) ?></h3>
            <p class="text-gray-400 text-sm mt-2 line-clamp-2"><?= htmlspecialchars($p['description']) ?></p>
        </div>
        
        <div class="relative z-10 flex gap-2 mt-4">
            <?php foreach ($tags as $t): ?>
                <span class="text-xs text-gray-500 bg-black/50 px-2 py-1 rounded border border-white/5"><?= htmlspecialchars($t) ?></span>
            <?php endforeach; ?>
        </div>
    </a>
<?php endforeach; ?>

    </main>

    <script>
        document.onmousemove = e => {
            document.querySelectorAll('.bento-card').forEach(card => {
                const r = card.getBoundingClientRect();
                card.style.setProperty('--x', (e.clientX - r.left) + 'px');
                card.style.setProperty('--y', (e.clientY - r.top) + 'px');
            })
        }
    </script>
</body>
</html>