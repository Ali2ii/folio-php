<?php
use App\Core\Security;
use App\Core\App;
use App\Models\Setting; 

Security::startSecureSession();

// >>> اصلاح شد: استفاده از نام جدید متد <<<
$csrf = Security::generateCsrfToken();

// دریافت تنظیمات
$settingsModel = new Setting();
$settings = $settingsModel->getAll();
$favicon = $settings['favicon'] ?? '';
$siteName = $settings['site_name'] ?? 'Nexus Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin' ?> | <?= htmlspecialchars($siteName) ?></title>
    
    <?php if (!empty($favicon)): ?>
        <link rel="icon" href="<?= htmlspecialchars($favicon) ?>">
    <?php endif; ?>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Outfit', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] },
                    colors: { dark: '#05050A', card: '#0F1115', neon: '#A855F7', cyan: '#06b6d4' }
                }
            }
        }
    </script>
    <style>
        body { background-color: #05050A; color: #e2e8f0; }
        .glass-nav { background: rgba(5, 5, 10, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .nav-link.active { color: #22d3ee; background: rgba(34, 211, 238, 0.1); }
        .content-card { background: #0F1115; border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; }
        td, th { padding: 1rem; text-align: left; }
        tr:not(:last-child) { border-bottom: 1px solid rgba(255,255,255,0.05); }
        tbody tr:hover { background: rgba(255,255,255,0.02); }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="glass-nav fixed w-full z-50 h-16 flex items-center justify-between px-6">
        <div class="flex items-center gap-8">
            <a href="/admin/projects" class="text-xl font-bold tracking-tighter text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded bg-gradient-to-br from-neon to-purple-600 flex items-center justify-center">
                    <span class="font-mono text-xs">N</span>
                </div>
                NEXUS<span class="text-gray-600">ADMIN</span>
            </a>
            <div class="hidden md:flex gap-1">
                <a href="/admin/projects" class="nav-link px-4 py-2 rounded-lg text-sm text-gray-400 hover:text-white transition">Dashboard</a>
                <a href="/admin/projects/create" class="nav-link px-4 py-2 rounded-lg text-sm text-gray-400 hover:text-white transition">New Project</a>
                <a href="/admin/settings" class="nav-link px-4 py-2 rounded-lg text-sm text-gray-400 hover:text-white transition border border-white/5 hover:border-white/20">Settings</a>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <a href="/" target="_blank" class="text-gray-400 hover:text-neon transition" title="View Site">
                <i class="ph ph-globe text-xl"></i>
            </a>
            <div class="h-6 w-px bg-white/10"></div>
            <form action="/admin/logout" method="POST" onsubmit="return confirm('Disconnect?');">
                <input type="hidden" name="csrf" value="<?= $csrf ?>">
                <button class="text-red-400 hover:text-red-300 text-sm font-mono flex items-center gap-2">
                    LOGOUT <i class="ph ph-sign-out"></i>
                </button>
            </form>
        </div>
    </nav>

    <main class="flex-1 mt-20 p-6 max-w-7xl mx-auto w-full">
        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400 flex items-center gap-3">
                <i class="ph ph-check-circle text-xl"></i>
                <?= Security::e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 flex items-center gap-3">
                <i class="ph ph-warning-circle text-xl"></i>
                <?= Security::e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
            </div>
        <?php endif; ?>

        <?php include $content; ?>
    </main>

</body>
</html>