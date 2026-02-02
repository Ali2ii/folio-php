<?php 
use App\Core\Security; 
use App\Core\App;

// لیست‌ها و متغیرهای کمکی
$defaultStatuses = [
    'AVAILABLE FOR WORK' => 'text-green-400 border-green-500/50 bg-green-500/10',
    'BUSY / DO NOT DISTURB' => 'text-red-400 border-red-500/50 bg-red-500/10',
    'OPEN TO OFFERS' => 'text-yellow-400 border-yellow-500/50 bg-yellow-500/10',
    'ON VACATION' => 'text-blue-400 border-blue-500/50 bg-blue-500/10',
];

$colorMap = [
    'purple' => 'text-purple-400 border-purple-500 bg-purple-500',
    'pink'   => 'text-pink-400 border-pink-500 bg-pink-500',
    'cyan'   => 'text-cyan-400 border-cyan-500 bg-cyan-500',
    'orange' => 'text-orange-400 border-orange-500 bg-orange-500',
    'gray'   => 'text-gray-400 border-gray-500 bg-gray-500',
];

$savedCustoms = json_decode($settings['custom_statuses'] ?? '[]', true);
if (!is_array($savedCustoms)) $savedCustoms = [];

$currentStatus = $settings['hero_status'] ?? 'AVAILABLE FOR WORK';

$iconMap = json_decode($settings['tech_icon_map'] ?? '[]', true);
if (!is_array($iconMap)) $iconMap = []; 
?>
<?php if (!empty($message)): ?>
        <div class="p-4 mb-6 bg-green-500/10 border border-green-500/30 text-green-400 rounded-xl flex items-center gap-2">
            <i class="ph ph-check-circle text-xl"></i>
            <?= $message ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="p-4 mb-6 bg-red-500/10 border border-red-500/30 text-red-400 rounded-xl flex items-center gap-2 animate-pulse">
            <i class="ph ph-warning-circle text-xl"></i>
            <span><?= $error ?></span>
        </div>
    <?php endif; ?>
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">General Settings</h1>
            <p class="text-gray-400 text-sm mt-1">Manage your profile, status, and site configuration.</p>
        </div>
        <a href="/admin/projects" class="text-sm text-gray-400 hover:text-white flex items-center gap-2 transition">
            <i class="ph ph-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <form action="/admin/settings" method="POST" enctype="multipart/form-data" class="space-y-8">
        <input type="hidden" name="csrf" value="<?= Security::e($csrf) ?>">

        <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
            <h2 class="text-xl font-bold text-cyan-400 mb-6 border-b border-white/10 pb-2">Hero / Profile Card</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-full">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Hero Background Image</label>
                    <div class="flex items-center gap-4 p-4 border border-dashed border-white/10 rounded-xl bg-black/20">
                        <?php if (!empty($settings['hero_bg_image'])): ?>
                            <img src="<?= App::image($settings['hero_bg_image']) ?>" class="w-16 h-16 object-cover rounded-lg border border-white/20">
                        <?php endif; ?>
                        <input type="file" name="hero_bg_image" accept="image/*" class="text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-cyan-500/10 file:text-cyan-400 hover:file:bg-cyan-500/20 transition">
                    </div>
                </div>
                <div class="col-span-1">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Full Name</label>
                    <input type="text" name="hero_name" value="<?= Security::e($settings['hero_name'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan-400 focus:outline-none">
                </div>
                <div class="col-span-1">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Job Title</label>
                    <input type="text" name="hero_title" value="<?= Security::e($settings['hero_title'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan-400 focus:outline-none">
                </div>
                <div class="col-span-full bg-black/20 p-4 rounded-xl border border-white/5">
                    <label class="block text-xs font-mono text-gray-400 mb-3 uppercase">Work Status Badge</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                        <?php foreach ($defaultStatuses as $status => $class): ?>
                            <label class="cursor-pointer group">
                                <input type="radio" name="hero_status" value="<?= $status ?>" class="peer sr-only" <?= $currentStatus === $status ? 'checked' : '' ?>>
                                <div class="rounded-lg border border-white/10 bg-black/40 p-3 hover:bg-white/5 peer-checked:border-current peer-checked:bg-opacity-30 transition <?= $class ?> opacity-70 peer-checked:opacity-100 peer-checked:shadow-[0_0_15px_rgba(255,255,255,0.1)]">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-current animate-pulse"></div>
                                        <span class="text-xs font-bold font-mono tracking-wide"><?= $status ?></span>
                                    </div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                        <?php foreach ($savedCustoms as $item): 
                            $text = is_array($item) ? ($item['text'] ?? '') : $item;
                            $colorName = is_array($item) ? ($item['color'] ?? 'purple') : 'purple';
                            $colorClass = $colorMap[$colorName] ?? $colorMap['purple'];
                            $parts = explode(' ', $colorClass);
                            $textColor = $parts[0]; $bgColor = $parts[2];
                        ?>
                            <label class="cursor-pointer group">
                                <input type="radio" name="hero_status" value="<?= $text ?>" class="peer sr-only" <?= $currentStatus === $text ? 'checked' : '' ?>>
                                <div class="rounded-lg border border-white/10 bg-black/40 p-3 hover:bg-white/5 peer-checked:border-current peer-checked:bg-opacity-30 transition text-gray-400 peer-checked:<?= $textColor ?> peer-checked:shadow-lg">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full <?= $bgColor ?>"></div>
                                        <span class="text-xs font-bold font-mono tracking-wide"><?= Security::e($text) ?></span>
                                    </div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-2 pt-2 border-t border-white/5">
                        <label class="flex items-center gap-2 text-xs text-gray-400 mb-2 cursor-pointer select-none w-fit hover:text-white transition">
                            <input type="checkbox" id="toggle-custom" class="rounded border-gray-700 bg-black/30 text-purple-500 focus:ring-purple-500">
                            <span>+ Create New Custom Status</span>
                        </label>
                        <div id="custom-container" class="opacity-50 pointer-events-none transition-all duration-300">
                            <div class="flex flex-col sm:flex-row gap-2 items-start sm:items-center">
                                <input type="text" name="new_custom_status" id="input-custom" disabled placeholder="Status Text (e.g. CODING)" class="w-full sm:flex-1 bg-black/40 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-purple-500 focus:outline-none disabled:cursor-not-allowed font-mono text-sm">
                                <div class="flex gap-1 bg-black/40 border border-white/10 rounded-lg p-1.5 h-[42px] items-center">
                                    <?php 
                                    $colors = ['purple', 'pink', 'cyan', 'orange', 'gray'];
                                    foreach($colors as $c): 
                                        $bg = match($c) { 'purple'=>'bg-purple-500', 'pink'=>'bg-pink-500', 'cyan'=>'bg-cyan-500', 'orange'=>'bg-orange-500', 'gray'=>'bg-gray-500' };
                                    ?>
                                    <label class="cursor-pointer" title="<?= ucfirst($c) ?>">
                                        <input type="radio" name="new_custom_color" value="<?= $c ?>" class="peer sr-only" <?= $c==='purple'?'checked':'' ?> disabled>
                                        <div class="w-6 h-6 rounded-full <?= $bg ?> opacity-40 hover:opacity-80 peer-checked:opacity-100 peer-checked:ring-2 ring-white ring-offset-1 ring-offset-black transition-all transform peer-checked:scale-110"></div>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-full">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Bio</label>
                    <textarea name="hero_bio" rows="3" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan-400 focus:outline-none"><?= Security::e($settings['hero_bio'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
            <h2 class="text-xl font-bold text-neon mb-4 border-b border-white/10 pb-2">Skills & Stats</h2>
            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase flex justify-between">
                        <span>Home Tech Stack (Display List)</span>
                        <span class="text-[10px] text-green-400 opacity-0 transition-opacity duration-300" id="sync-badge">✓ Synced to Icons</span>
                    </label>
                    <input type="text" name="home_tech_stack" id="home_tech_stack" value="<?= Security::e($settings['home_tech_stack'] ?? '') ?>" 
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-neon focus:outline-none font-mono text-sm"
                        placeholder="Python, FastAPI, Docker, ..." 
                        onblur="syncStackToIcons()"> 
                    <p class="text-[10px] text-gray-500 mt-1">New items will automatically appear below for icon assignment.</p>
                </div>

                <div class="bg-black/20 p-4 rounded-xl border border-white/5">
                    <div class="flex justify-between items-center mb-4">
                        <label class="block text-xs font-mono text-gray-400 uppercase">Tech Icons Mapping</label>
                        <a href="https://phosphoricons.com/" target="_blank" class="text-[10px] text-neonCyan hover:underline">Find Icons (Phosphor) ↗</a>
                    </div>
                    
                    <div id="icon-container" class="space-y-2 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                        <?php foreach ($iconMap as $key => $val): ?>
                        <div class="flex gap-2 group">
                            <input type="text" name="icon_keys[]" value="<?= Security::e($key) ?>" placeholder="Keyword" class="flex-1 bg-black/40 border border-white/10 rounded px-3 py-2 text-white text-sm focus:border-neon focus:outline-none font-mono">
                            <input type="text" name="icon_values[]" value="<?= Security::e($val) ?>" placeholder="Icon Class (e.g. ph-code)" class="flex-1 bg-black/40 border border-white/10 rounded px-3 py-2 text-white text-sm focus:border-neon focus:outline-none font-mono text-neonCyan">
                            <button type="button" onclick="this.parentElement.remove()" class="px-2 text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded"><i class="ph ph-trash"></i></button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-white/10 pt-4">
                    <div>
                        <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Stats Number</label>
                        <input type="text" name="stats_number" value="<?= Security::e($settings['stats_number'] ?? '18.15') ?>" class="w-full bg-black/20 border border-white/10 rounded px-3 py-2 text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Stats Title</label>
                        <input type="text" name="stats_title" value="<?= Security::e($settings['stats_title'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded px-3 py-2 text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Stats Description</label>
                        <input type="text" name="stats_desc" value="<?= Security::e($settings['stats_desc'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded px-3 py-2 text-white">
                    </div>
                </div>
            </div>
        </div>

        <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
            <h2 class="text-xl font-bold text-gray-400 mb-4 border-b border-white/10 pb-2">System Files</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Favicon</label>
                    <div class="flex items-center gap-4">
                        <?php if (!empty($settings['favicon'])): ?>
                            <img src="<?= App::image($settings['favicon']) ?>" class="w-8 h-8 rounded bg-white/10 p-1">
                        <?php endif; ?>
                        <input type="file" name="favicon" accept=".ico,.png" class="text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-700 file:text-gray-300 hover:file:bg-gray-600 transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Social Share Image</label>
                    <div class="flex items-center gap-4">
                        <?php if (!empty($settings['default_og_image'])): ?>
                            <img src="<?= App::image($settings['default_og_image']) ?>" class="w-12 h-8 object-cover rounded border border-white/10">
                        <?php endif; ?>
                        <input type="file" name="default_og_image" accept="image/*" class="text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-700 file:text-gray-300 hover:file:bg-gray-600 transition">
                    </div>
                </div>
            </div>
        </div>

        <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
            <h2 class="text-xl font-bold text-gray-400 mb-4 border-b border-white/10 pb-2">Links & Contact</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Email</label>
                    <input type="email" name="email" value="<?= Security::e($settings['email'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white">
                </div>
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Location</label>
                    <input type="text" name="location" value="<?= Security::e($settings['location'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white">
                </div>
                 <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Resume Link</label>
                    <input type="text" name="resume_link" value="<?= Security::e($settings['resume_link'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white">
                </div>
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">GitHub</label>
                    <input type="text" name="social_github" value="<?= Security::e($settings['social_github'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white">
                </div>
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">LinkedIn</label>
                    <input type="text" name="social_linkedin" value="<?= Security::e($settings['social_linkedin'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white">
                </div>
                 <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Google Verification</label>
                    <input type="text" name="google_verification" value="<?= Security::e($settings['google_verification'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white font-mono text-sm">
                </div>
                 <div class="col-span-full">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Site Name</label>
                    <input type="text" name="site_name" value="<?= Security::e($settings['site_name'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white">
                </div>
            </div>
        </div>

        <div class="sticky bottom-6">
            <button type="submit" class="w-full bg-gradient-to-r from-neon to-cyan-400 text-black font-bold py-4 rounded-xl shadow-lg hover:shadow-neon/50 transition-all transform hover:-translate-y-1">
                Save All Changes
            </button>
        </div>
    </form>
</div>

<script>
    function addIconRow(key = '', val = '') {
        const container = document.getElementById('icon-container');
        const div = document.createElement('div');
        div.className = 'flex gap-2 group animate-fadeIn'; 
        div.innerHTML = `
            <input type="text" name="icon_keys[]" value="${key}" placeholder="Keyword (e.g. vue)" class="flex-1 bg-black/40 border border-white/10 rounded px-3 py-2 text-white text-sm focus:border-neon focus:outline-none font-mono">
            <input type="text" name="icon_values[]" value="${val}" placeholder="Icon Class (e.g. ph-code)" class="flex-1 bg-black/40 border border-white/10 rounded px-3 py-2 text-white text-sm focus:border-neon focus:outline-none font-mono text-neonCyan">
            <button type="button" onclick="this.parentElement.remove()" class="px-2 text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded"><i class="ph ph-trash"></i></button>
        `;
        container.appendChild(div);
        
        if (key !== '') {
            container.scrollTop = container.scrollHeight;
        }
    }

    function syncStackToIcons() {
        const stackInput = document.getElementById('home_tech_stack');
        const badge = document.getElementById('sync-badge');
        
        const items = stackInput.value.split(',').map(item => item.trim()).filter(item => item.length > 0);
        
        const existingInputs = document.querySelectorAll('input[name="icon_keys[]"]');
        const existingKeys = Array.from(existingInputs).map(input => input.value.toLowerCase());
        
        let addedCount = 0;

        items.forEach(item => {
            if (!existingKeys.includes(item.toLowerCase())) {
                addIconRow(item, ''); 
                addedCount++;
            }
        });

        if (addedCount > 0) {
            badge.textContent = `✓ Added ${addedCount} new items to mapping`;
            badge.classList.remove('opacity-0');
            setTimeout(() => badge.classList.add('opacity-0'), 3000);
        }
    }

    document.getElementById('toggle-custom').addEventListener('change', function() {
        const container = document.getElementById('custom-container');
        const input = document.getElementById('input-custom');
        const radios = document.querySelectorAll('input[name="hero_status"]');
        const colorRadios = document.querySelectorAll('input[name="new_custom_color"]');
        
        if (this.checked) {
            container.classList.remove('opacity-50', 'pointer-events-none');
            input.disabled = false;
            colorRadios.forEach(r => r.disabled = false);
            input.focus();
            radios.forEach(r => r.checked = false);
        } else {
            container.classList.add('opacity-50', 'pointer-events-none');
            input.disabled = true;
            colorRadios.forEach(r => r.disabled = true);
            input.value = '';
        }
    });

    document.querySelectorAll('input[name="hero_status"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const toggle = document.getElementById('toggle-custom');
            if (toggle.checked) {
                toggle.click(); 
            }
        });
    });
</script>

<style>
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fadeIn { animation: fadeIn 0.3s ease-out; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.4); }
</style>