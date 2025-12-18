<?php
/** @var array<int, array<string, mixed>> $projects */
$projects = $projects ?? [];

// Helper to safely escape
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// Normalize tech stack input from DB (JSON array, JSON string, or comma-separated string)
$normalizeStack = function ($value): array {
    if (is_array($value)) return array_values(array_filter(array_map('strval', $value)));
    if (is_string($value)) {
        $trim = trim($value);
        if ($trim === '') return [];
        $decoded = json_decode($trim, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return array_values(array_filter(array_map('strval', $decoded)));
        }
        // Fallback: comma-separated
        return array_values(array_filter(array_map('trim', explode(',', $trim))));
    }
    return [];
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dev Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                        mono: ['Fira Code', 'JetBrains Mono', 'ui-monospace']
                    },
                    colors: {
                        void: '#0a0a0c',
                        neon: '#00f3ff',
                        synth: '#bd00ff'
                    },
                    boxShadow: {
                        holo: '0 0 35px rgba(0, 243, 255, 0.35)',
                        code: '0 0 45px rgba(189, 0, 255, 0.3)'
                    }
                }
            }
        };
    </script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        html, body {
            background: #0a0a0c;
            color: rgba(234, 236, 239, 0.92);
            font-family: 'Inter', ui-sans-serif;
            scroll-behavior: smooth;
        }
        ::selection { background: rgba(0, 243, 255, 0.25); color: white; }
        .glass-panel { background: rgba(14, 22, 29, 0.45); border: 1px solid rgba(0, 243, 255, 0.08); backdrop-filter: blur(18px); }
        .gradient-orb { background: radial-gradient(circle at 20% 20%, rgba(0, 243, 255, 0.24), transparent 55%), radial-gradient(circle at 80% 0%, rgba(189, 0, 255, 0.18), transparent 45%); }
        .hero-gradient { position: absolute; inset: -20% -10% auto; height: 420px; background: conic-gradient(from 90deg at 50% 50%, rgba(0, 243, 255, 0.45), rgba(189, 0, 255, 0.25), rgba(0, 243, 255, 0.45)); opacity: 0.55; filter: blur(140px); z-index: -1; }
        .code-window { background: linear-gradient(135deg, rgba(10, 10, 12, 0.92), rgba(21, 26, 36, 0.92)); border: 1px solid rgba(0, 243, 255, 0.15); box-shadow: 0 0 30px rgba(0, 243, 255, 0.12); }
        .bento-grid { column-count: 1; column-gap: 1.5rem; }
        @media (min-width: 768px) { .bento-grid { column-count: 2; } }
        @media (min-width: 1280px) { .bento-grid { column-count: 3; } }
        .bento-item { display: inline-block; width: 100%; margin: 0 0 1.5rem; break-inside: avoid; }
        [data-mode="developer"].hidden, [data-mode="client"].hidden { display: none !important; }
        .syntax-key { color: #74c0ff; }
        .syntax-string { color: #f8f38d; }
        .syntax-number { color: #82f3a5; }
        .syntax-bracket { color: #bd93f9; }
        .matrix-scan { background-image: linear-gradient(180deg, transparent 0%, rgba(0, 243, 255, 0.12) 50%, transparent 100%); animation: scan 3.5s linear infinite; }
        body.dev-mode { background: radial-gradient(circle at top, rgba(0, 243, 255, 0.08), transparent 55%), #020305; color: rgba(210, 242, 255, 0.88); }
        body.dev-mode .glass-panel { background: rgba(5, 12, 19, 0.8); border-color: rgba(0, 243, 255, 0.25); box-shadow: 0 0 50px rgba(189, 0, 255, 0.22); }
        body.dev-mode .matrix-scan { opacity: 0.35; }
        @keyframes scan { 0% { transform: translateY(-100%); } 100% { transform: translateY(100%); } }
    </style>
</head>
<body class="min-h-screen antialiased relative">
    <span class="matrix-scan pointer-events-none fixed inset-0 opacity-0 transition-opacity duration-700 ease-in-out" data-mode="developer"></span>
    <header class="fixed top-0 inset-x-0 z-40">
        <div class="mx-auto max-w-6xl px-6">
            <nav class="mt-6 flex items-center justify-between rounded-2xl glass-panel px-5 py-4 shadow-holo transition-all duration-500 ease-in-out" id="holodeck-nav">
                <div class="flex items-center gap-3">
                    <span class="relative font-mono text-sm uppercase tracking-[0.45em] text-slate-200">
                        <span class="text-neon">&lt;Dev</span>/<span class="text-synth">Portfolio&gt;</span>
                    </span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-xs font-mono text-slate-400" data-mode="developer">
                        <span>Mode: <span class="text-neon">Developer</span></span>
                    </div>
                    <button id="modeToggle" class="relative inline-flex items-center gap-3 rounded-full border border-neon/30 bg-white/5 px-4 py-2 text-sm font-semibold text-slate-200 shadow-lg transition-all duration-500 ease-in-out hover:shadow-holo focus:outline-none focus:ring-2 focus:ring-neon/60">
                        <span class="font-mono text-xs uppercase tracking-widest text-slate-400" data-text-client="View Source" data-text-developer="Client View">View Source</span>
                        <span class="relative flex h-6 w-12 items-center rounded-full bg-slate-900/70 p-1 transition-all duration-500 ease-in-out">
                            <span class="toggle-thumb inline-flex h-4 w-4 translate-x-0 items-center justify-center rounded-full bg-neon text-[10px] font-bold text-void transition-transform duration-500 ease-in-out"><i class="ph-eye"></i></span>
                        </span>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <main class="relative overflow-hidden pt-36">
        <div class="hero-gradient transition-all duration-500 ease-in-out"></div>
        <section class="mx-auto flex max-w-6xl flex-col gap-12 px-6">
            <div class="relative overflow-hidden rounded-3xl glass-panel p-10 shadow-holo">
                <div class="absolute inset-0 gradient-orb opacity-80 blur-3xl"></div>
                <div class="relative flex flex-col gap-6">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.4em] text-slate-400" data-text-client="Designing tomorrow" data-text-developer="Compiling mindset"></p>
                        <h1 class="mt-4 max-w-xl text-4xl font-semibold leading-tight text-slate-50 sm:text-5xl lg:text-6xl" data-text-client="Building Digital Experiences." data-text-developer="Hello World _"></h1>
                        <p class="mt-4 max-w-2xl text-base text-slate-300" data-text-client="I craft immersive interfaces with clean code and futuristic aesthetics." data-text-developer="return new Experience(['UI', 'UX', 'Performance']).compile();"></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="#projects" class="group flex items-center gap-2 rounded-full bg-neon/20 px-5 py-2 text-neon transition-all duration-300 hover:bg-neon hover:text-void">
                            <span class="font-medium">See Projects</span>
                            <i class="ph-arrow-right text-lg transition-transform duration-300 group-hover:translate-x-1"></i>
                        </a>
                        <a href="#terminal" class="group flex items-center gap-2 rounded-full border border-slate-700/60 bg-white/10 px-5 py-2 text-slate-200 transition-all duration-300 hover:border-neon/40 hover:shadow-holo">
                            <i class="ph-terminal text-lg"></i>
                            <span class="font-medium">Run Command</span>
                        </a>
                    </div>
                </div>
            </div>

            <section id="projects" class="flex flex-col gap-6">
                <div class="flex flex-col gap-3">
                    <h2 class="text-2xl font-semibold text-slate-100">Featured Work</h2>
                    <p class="max-w-2xl text-sm text-slate-400" data-text-client="A curated selection of immersive experiences and performant builds." data-text-developer="foreach ($projects as $project) { render($project); }"></p>
                </div>
                <div class="bento-grid" data-project-grid>
                    <?php foreach ($projects as $project):
                        $title = $e($project['title'] ?? 'Untitled Project');
                        $description = $e($project['description'] ?? 'Description coming soon.');
                        // Image from DB: prefer 'image' then 'image_path' if present. If empty, use placeholder block.
                        $rawImage = (string)($project['image'] ?? $project['image_path'] ?? '');
                        $image = trim($rawImage) !== '' ? $e($rawImage) : '';
                        // Tech stack: may be JSON string/array or comma-separated
                        $stack = $normalizeStack($project['tech_stack'] ?? $project['stack'] ?? []);
                        $projectId = (int)($project['id'] ?? 0);
                        $projectIdEsc = $e((string)$projectId);
                        $publicImage = $image; // use as-is; e.g., '/uploads/xyz.jpg'
                    ?>
                    <article class="bento-item relative overflow-hidden rounded-2xl border border-white/10 bg-slate-950/50 p-6 transition-all duration-500 ease-in-out hover:-translate-y-1 hover:shadow-holo" data-project-card>
                        <span class="hidden absolute right-4 top-4 font-mono text-[11px] uppercase tracking-wider text-neon" data-mode="developer" data-measure="summary"></span>
                        <div class="flex flex-col gap-5" data-mode="client">
                            <?php if ($publicImage): ?>
                                <div class="group relative block overflow-hidden rounded-xl border border-white/10">
                                    <img src="<?= $publicImage ?>" alt="<?= $title ?> preview" class="h-56 w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0a0a0c] via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-80"></div>
                                    <div class="pointer-events-none absolute bottom-4 left-4 flex flex-col gap-1">
                                        <span class="text-sm font-medium text-neon">Featured</span>
                                        <span class="text-lg font-semibold text-slate-50"><?= $title ?></span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="flex h-56 w-full items-center justify-center rounded-xl border border-dashed border-slate-700/60 bg-slate-950/60 text-slate-500">
                                    <i class="ph-image text-2xl mr-2"></i>
                                    <span>No preview available</span>
                                </div>
                            <?php endif; ?>
                            <div class="flex flex-col gap-4">
                                <div>
                                    <h3 class="text-xl font-semibold text-slate-100"><?= $title ?></h3>
                                    <p class="mt-2 text-sm text-slate-400"><?= $description ?></p>
                                </div>
                                <?php if (!empty($stack)): ?>
                                    <div class="flex flex-wrap gap-2">
                                        <?php foreach ($stack as $tech): ?>
                                            <span class="rounded-full border border-neon/20 bg-neon/5 px-3 py-1 text-xs font-medium text-neon/90"><?= $e($tech) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="flex items-center gap-2 text-sm text-slate-400">
                                    <i class="ph-dots-three-outline text-lg text-neon"></i>
                                    <span>Case Study</span>
                                </div>
                            </div>
                        </div>
                        <div class="hidden h-full flex-col gap-4" data-mode="developer">
                            <div class="flex items-center justify-between text-xs text-slate-400">
                                <span>#<?= $projectIdEsc ?: '000' ?></span>
                                <a href="/admin/projects/xray/<?= $projectIdEsc ?>" class="inline-flex items-center gap-1 text-neon underline underline-offset-4"><i class="ph-bug"></i> x-ray</a>
                            </div>
                            <div class="rounded-xl border border-slate-800/60 bg-slate-950/70 p-4 font-mono text-[12px] text-neon/80 overflow-auto">
                                <?php if ($publicImage): ?>
                                    <code><?= $e($publicImage) ?></code>
                                <?php else: ?>
                                    <code>// no image</code>
                                <?php endif; ?>
                            </div>
                            <pre class="code-window h-full max-h-72 overflow-auto rounded-xl p-5 text-[13px] leading-relaxed">
<span class="syntax-bracket">{</span>
    <span class="syntax-key">"id"</span>: <span class="syntax-number"><?= $e($projectId) ?></span>,
    <span class="syntax-key">"title"</span>: <span class="syntax-string">"<?= $title ?>"</span>,
    <span class="syntax-key">"description"</span>: <span class="syntax-string">"<?= $description ?>"</span>,
    <span class="syntax-key">"tech_stack"</span>: <span class="syntax-bracket">[</span><?= $e(json_encode($stack, JSON_UNESCAPED_SLASHES)) ?><span class="syntax-bracket">]</span>,
    <span class="syntax-key">"image"</span>: <span class="syntax-string">"<?= $publicImage ? $e($publicImage) : '' ?>"</span>
<span class="syntax-bracket">}</span>
                            </pre>
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span data-measure="width"></span>
                                <span data-measure="height"></span>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                <?php if (empty($projects)): ?>
                    <div class="rounded-2xl border border-dashed border-slate-700/60 bg-slate-950/40 p-10 text-center text-slate-400">
                        <p>Coming Soon — Projects will appear here once published.</p>
                    </div>
                <?php endif; ?>
            </section>

            <section id="terminal" class="flex flex-col gap-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-slate-100">Interactive Terminal</h2>
                    <span class="text-xs font-mono uppercase tracking-[0.3em] text-slate-500" data-text-client="Type 'help' to explore" data-text-developer="~/.skills/interactive.sh"></span>
                </div>
                <div class="relative overflow-hidden rounded-3xl border border-slate-700/60 bg-slate-950/70 shadow-inner">
                    <div class="flex items-center gap-2 border-b border-slate-700/60 bg-slate-950/80 px-5 py-3 text-xs text-slate-400">
                        <span class="inline-flex h-2.5 w-2.5 rounded-full bg-red-500/70"></span>
                        <span class="inline-flex h-2.5 w-2.5 rounded-full bg-amber-400/70"></span>
                        <span class="inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400/70"></span>
                        <span class="ml-3 font-mono">visitor@portfolio:~</span>
                    </div>
                    <div class="flex flex-col gap-3 p-5 font-mono text-[13px] text-slate-100" id="terminalOutput" aria-live="polite">
                        <p>Type <span class="text-neon">help</span> to discover commands.</p>
                    </div>
                    <div class="border-t border-slate-700/60 bg-slate-950/90 px-5 py-4">
                        <form id="terminalForm" class="flex items-center gap-3">
                            <span class="font-mono text-[13px] text-neon">$</span>
                            <input type="text" id="terminalInput" name="command" autocomplete="off" spellcheck="false" placeholder="Enter command" class="flex-1 bg-transparent font-mono text-[13px] text-slate-100 placeholder-slate-600 focus:outline-none">
                        </form>
                    </div>
                </div>
            </section>
        </section>
    </main>

    <footer class="mt-24 border-t border-slate-800/60 bg-slate-950/60">
        <div class="mx-auto flex max-w-6xl flex-col gap-4 px-6 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <span>&copy; <?= date('Y') ?> Crafted with intent.</span>
            <span class="hidden font-mono" data-mode="developer">Memory Usage: <?= $e(number_format(memory_get_usage()/1048576,2)) ?>MB</span>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const body = document.body;
            const modeToggle = document.getElementById('modeToggle');
            const toggleThumb = modeToggle.querySelector('.toggle-thumb');
            const textSwapElements = document.querySelectorAll('[data-text-client]');
            const clientModeElements = document.querySelectorAll('[data-mode="client"]');
            const developerModeElements = document.querySelectorAll('[data-mode="developer"]');
            const projectCards = document.querySelectorAll('[data-project-card]');

            const updateCopy = (isDev) => {
                textSwapElements.forEach((el) => {
                    const clientText = el.getAttribute('data-text-client');
                    const devText = el.getAttribute('data-text-developer');
                    if (isDev && devText !== null) {
                        el.textContent = devText;
                    } else if (!isDev && clientText !== null) {
                        el.textContent = clientText;
                    }
                });
            };

            const updateStates = (isDev) => {
                clientModeElements.forEach((el) => { el.classList.toggle('hidden', isDev); });
                developerModeElements.forEach((el) => { el.classList.toggle('hidden', !isDev); });
                updateCopy(isDev);
                if (isDev) updateMeasurements();
            };

            const updateMeasurements = () => {
                projectCards.forEach((card) => {
                    const rect = card.getBoundingClientRect();
                    const width = `${Math.round(rect.width)}px`;
                    const height = `${Math.round(rect.height)}px`;
                    const summary = card.querySelector('[data-measure="summary"]');
                    const widthEl = card.querySelector('[data-measure="width"]');
                    const heightEl = card.querySelector('[data-measure="height"]');
                    if (summary) summary.textContent = `${width} × ${height}`;
                    if (widthEl) widthEl.textContent = `width: ${width}`;
                    if (heightEl) heightEl.textContent = `height: ${height}`;
                });
            };

            let developerMode = false;

            modeToggle.addEventListener('click', () => {
                developerMode = !developerMode;
                body.classList.toggle('dev-mode', developerMode);
                toggleThumb.style.transform = developerMode ? 'translateX(150%)' : 'translateX(0)';
                modeToggle.classList.toggle('shadow-code', developerMode);
                modeToggle.classList.toggle('shadow-holo', !developerMode);
                const label = modeToggle.querySelector('[data-text-client]');
                if (label) {
                    label.textContent = developerMode ? label.getAttribute('data-text-developer') : label.getAttribute('data-text-client');
                }
                updateStates(developerMode);
            });

            window.addEventListener('resize', () => { if (developerMode) updateMeasurements(); });
            updateCopy(false); updateStates(false);

            // Terminal
            const terminalForm = document.getElementById('terminalForm');
            const terminalInput = document.getElementById('terminalInput');
            const terminalOutput = document.getElementById('terminalOutput');
            const printLine = (content, classes = '') => {
                const line = document.createElement('p');
                line.className = classes;
                if (Array.isArray(content)) {
                    content.forEach(segment => {
                        const span = document.createElement('span');
                        if (typeof segment === 'string') { span.textContent = segment; }
                        else if (segment && segment.text) { span.textContent = segment.text; if (segment.class) span.className = segment.class; }
                        line.appendChild(span);
                    });
                } else { line.textContent = content; }
                terminalOutput.appendChild(line); terminalOutput.scrollTop = terminalOutput.scrollHeight;
            };
            const commands = {
                help: () => { printLine('Available commands:'); printLine('  • skills — render skill matrix'); printLine('  • contact — reveal contact endpoint'); printLine('  • about — quick bio snippet'); printLine('  • clear — reset terminal'); },
                skills: () => {
                    const skillset = [
                        { label: 'PHP', level: 90 },
                        { label: 'JavaScript', level: 92 },
                        { label: 'Tailwind', level: 88 },
                        { label: 'UI/UX', level: 94 }
                    ];
                    skillset.forEach(({ label, level }) => {
                        const filled = Math.round(level / 10);
                        const bar = `${'█'.repeat(filled)}${'░'.repeat(10 - filled)}`;
                        printLine(`${label.padEnd(12, ' ')} [${bar}] ${level}%`, 'text-neon/90');
                    });
                },
                contact: () => { printLine('POST /contact'); printLine('{'); printLine('  "email": "hello@devportfolio.dev",'); printLine('  "status": "listening"'); printLine('}'); },
                about: () => { printLine('Senior UI/UX + Frontend Engineer blending narrative, aesthetics, and performance.'); },
                clear: () => { terminalOutput.innerHTML = ''; }
            };
            terminalForm.addEventListener('submit', (event) => {
                event.preventDefault();
                const value = terminalInput.value.trim().toLowerCase();
                if (!value) return;
                printLine([{ text: 'visitor@portfolio:~$ ', class: 'text-neon' }, { text: value }]);
                if (commands[value]) commands[value](); else printLine(`Command '${value}' not found. Type 'help'.`, 'text-slate-500');
                terminalInput.value = '';
            });
        });
    </script>
</body>
</html>
