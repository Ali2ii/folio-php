<?php 
http_response_code(404);
use App\Models\Setting;
// تلاش برای دریافت فاوآیکون (ممکن است دیتابیس در شرایط بحرانی در دسترس نباشد، پس try-catch می‌گذاریم)
$favicon = '';
try {
    $settings = (new Setting())->getAll();
    $favicon = $settings['favicon'] ?? '';
} catch (Exception $e) { /* Ignore */ }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - System Failure</title>

    <?php if (!empty($favicon)): ?>
        <link rel="icon" href="<?= htmlspecialchars($favicon) ?>">
    <?php endif; ?>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { background: #050505; color: #33ff00; font-family: 'Fira Code', monospace; overflow: hidden; }
        .cursor { display: inline-block; width: 10px; height: 18px; background: #33ff00; animation: blink 1s infinite; vertical-align: middle; }
        @keyframes blink { 50% { opacity: 0; } }
        .scanline { position: fixed; left: 0; top: 0; width: 100%; height: 2px; background: rgba(51, 255, 0, 0.3); animation: scan 3s linear infinite; pointer-events: none; }
        @keyframes scan { 0% { top: -10%; } 100% { top: 110%; } }
        .glitch { text-shadow: 2px 0 #ff00c1, -2px 0 #00fff9; }
        a:hover { background: #33ff00; color: #000; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="scanline"></div>
    
    <div class="max-w-2xl w-full space-y-6">
        <div class="text-sm opacity-50">ERROR CODE: 0x404_PAGE_MISSING</div>
        
        <div class="border border-green-900/50 bg-black/50 p-6 rounded-lg shadow-[0_0_30px_rgba(51,255,0,0.1)]">
            <div id="console" class="space-y-2 text-sm md:text-base min-h-[150px]"></div>
            
            <div id="actions" class="mt-8 hidden opacity-0 transition-opacity duration-1000">
                <p class="mb-4 text-white">Recovery Options Available:</p>
                <div class="flex flex-wrap gap-4">
                    <a href="/" class="px-4 py-2 border border-[#33ff00] text-[#33ff00] rounded hover:shadow-[0_0_15px_#33ff00]">
                        [ EXECUTE_HOME_PROTOCOL ]
                    </a>
                    <a href="/admin/login" class="px-4 py-2 border border-dashed border-gray-600 text-gray-400 hover:text-white hover:border-white">
                        > Admin_Access
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const lines = [
            "Initiating search protocol...",
            "Scanning sector /project/...",
            "Accessing memory banks [0x0000 - 0xFFFF]...",
            "ERROR: Target coordinates invalid.",
            "Logic breakdown detected.",
            "System halted."
        ];
        
        const consoleDiv = document.getElementById('console');
        const actionsDiv = document.getElementById('actions');
        let delay = 0;

        lines.forEach((line, index) => {
            setTimeout(() => {
                const p = document.createElement('div');
                // آخرین خط را قرمز و گلیچ‌دار کن
                if (index === lines.length - 1) {
                    p.className = "text-red-500 font-bold glitch text-lg mt-4";
                    p.innerText = ">> " + line;
                } else {
                    p.innerText = "> " + line;
                }
                consoleDiv.appendChild(p);
                
                // نمایش گزینه‌ها بعد از آخرین خط
                if (index === lines.length - 1) {
                    actionsDiv.classList.remove('hidden');
                    setTimeout(() => actionsDiv.classList.remove('opacity-0'), 100);
                }
            }, delay);
            delay += Math.random() * 600 + 200; // تاخیر تصادفی برای حس واقعی‌تر
        });
    </script>
</body>
</html>