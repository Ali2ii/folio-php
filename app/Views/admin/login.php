<?php
use App\Core\Security;
use App\Models\Setting;

$csrf = Security::generateCsrfToken();
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

// دریافت تنظیمات برای فاوآیکون
$settings = (new Setting())->getAll();
$favicon = $settings['favicon'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin Access</title>
    <?php if (!empty($favicon)): ?>
        <link rel="icon" href="<?= htmlspecialchars($favicon) ?>">
    <?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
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
        body { background-color: #05050A; background-image: radial-gradient(circle at 50% 0%, #1e1b4b 0%, #05050A 60%); }
        .glass-card {
            background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08); box-shadow: 0 0 40px rgba(168, 85, 247, 0.1);
        }
        .input-group input:focus { box-shadow: 0 0 15px rgba(6, 182, 212, 0.3); border-color: #06b6d4; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-purple-600 to-blue-500 mb-4 shadow-lg shadow-purple-500/20">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">System Access</h1>
            <p class="text-slate-500 text-sm mt-2">Enter your credentials to continue</p>
        </div>

        <form action="/admin/login" method="POST" class="bg-[#0F1115] border border-white/10 p-8 rounded-2xl shadow-2xl">
            <input type="hidden" name="csrf" value="<?= Security::generateCsrfToken() ?>">
            
            <?php if ($error): ?>
                <div class="mb-6 p-3 rounded bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-mono">
                    <?= Security::e($error) ?>
                </div>
            <?php endif; ?>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-mono text-slate-400 mb-1.5 uppercase">Username</label>
                    <input type="text" name="username" required 
                        class="w-full bg-black/30 border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-mono text-slate-400 mb-1.5 uppercase">Password</label>
                    <input type="password" name="password" required 
                        class="w-full bg-black/30 border border-white/10 rounded-lg px-4 py-2.5 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-none transition">
                </div>
            </div>

            <button type="submit" class="w-full mt-8 bg-white text-black font-bold py-3 rounded-lg hover:bg-gray-200 transition transform active:scale-95">
                Authenticate
            </button>
        </form>

        <p class="text-center text-xs text-slate-600 mt-8 font-mono">
            SECURE CONNECTION ESTABLISHED
        </p>
    </div>

</body>
</html>