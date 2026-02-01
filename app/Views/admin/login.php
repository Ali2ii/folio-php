<?php
use App\Core\Security;
use App\Core\App;

Security::startSecureSession();
$csrf = Security::csrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Access | Nexus Core</title>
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
<body class="h-screen flex items-center justify-center overflow-hidden relative">

    <div class="absolute top-[-20%] left-[-10%] w-[500px] h-[500px] bg-neon/20 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[500px] h-[500px] bg-cyan/10 rounded-full blur-[120px]"></div>

    <div class="glass-card w-full max-w-md p-8 rounded-2xl relative z-10 mx-4">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-tr from-neon to-cyan rounded-xl mx-auto flex items-center justify-center mb-4 shadow-lg shadow-neon/30">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-wide">SYSTEM ACCESS</h1>
            <p class="text-gray-400 text-sm mt-1 font-mono">AliAsghar.me Admin Panel</p>
        </div>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="mb-6 p-3 rounded bg-red-500/10 border border-red-500/30 text-red-200 text-sm text-center font-mono">
                [ERROR]: <?= Security::e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
            </div>
        <?php endif; ?>

        <form action="<?= App::url('admin/login') ?>" method="POST" class="space-y-6">
            <input type="hidden" name="csrf" value="<?= Security::e($csrf) ?>">
            
            <div class="input-group">
                <label class="block text-xs font-mono text-cyan mb-2 uppercase tracking-wider">Username</label>
                <input type="text" name="username" required 
                    class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none transition-all duration-300">
            </div>

            <div class="input-group">
                <label class="block text-xs font-mono text-neon mb-2 uppercase tracking-wider">Password</label>
                <input type="password" name="password" required 
                    class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none transition-all duration-300">
            </div>

            <button type="submit" class="w-full bg-white text-black font-bold py-3 rounded-lg hover:bg-gray-200 transition-all duration-300 shadow-[0_0_20px_rgba(255,255,255,0.3)] mt-2">
                AUTHENTICATE
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="<?= App::url('/') ?>" class="text-xs text-gray-500 hover:text-white transition-colors border-b border-transparent hover:border-gray-500 pb-0.5">
                &larr; Return to Portfolio
            </a>
        </div>
    </div>
</body>
</html>