<?php 
use App\Core\Security;
use App\Core\App; // اضافه شدن کلاس App
?>

<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-white mb-8">General Settings</h1>

    <form action="/admin/settings" method="POST" enctype="multipart/form-data" class="space-y-8">
        <input type="hidden" name="csrf" value="<?= Security::e($csrf) ?>">

        <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
            <h2 class="text-xl font-bold text-neon mb-4 border-b border-white/10 pb-2">Branding & Files</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Website Favicon</label>
                    <div class="flex items-center gap-4">
                        <?php if (!empty($settings['favicon'])): ?>
                            <img src="<?= App::image($settings['favicon']) ?>" class="w-10 h-10 rounded bg-white/10 p-1">
                        <?php endif; ?>
                        <input type="file" name="favicon" accept=".ico,.png,.jpg" 
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-neon/10 file:text-neon hover:file:bg-neon/20 transition">
                    </div>
                    <p class="text-[10px] text-gray-500 mt-1">Recommended: 32x32 or 64x64 PNG/ICO</p>
                </div>

                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Default Social Share Image</label>
                    <div class="flex items-center gap-4">
                        <?php if (!empty($settings['default_og_image'])): ?>
                            <img src="<?= App::image($settings['default_og_image']) ?>" class="w-16 h-10 object-cover rounded border border-white/10">
                        <?php endif; ?>
                        <input type="file" name="default_og_image" accept="image/*" 
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-500/10 file:text-purple-400 hover:file:bg-purple-500/20 transition">
                    </div>
                    <p class="text-[10px] text-gray-500 mt-1">This image appears when sharing the homepage on LinkedIn/WhatsApp.</p>
                </div>

                 <div class="col-span-full">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Site Name</label>
                    <input type="text" name="site_name" value="<?= Security::e($settings['site_name'] ?? 'Ali Asghar Portfolio') ?>"
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-neon focus:outline-none transition">
                </div>
            </div>
        </div>

        <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
            <h2 class="text-xl font-bold text-green-400 mb-4 border-b border-white/10 pb-2">SEO & Google</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Google Verification Code</label>
                    <input type="text" name="google_verification" value="<?= Security::e($settings['google_verification'] ?? '') ?>"
                        placeholder="e.g. v-kJSd82..."
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-green-400 focus:outline-none transition font-mono text-sm">
                    <p class="text-[10px] text-gray-500 mt-1">Paste the code from <code>content="..."</code> attribute provided by Google Search Console.</p>
                </div>
            </div>
        </div>

        <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
            <h2 class="text-xl font-bold text-cyan-400 mb-4 border-b border-white/10 pb-2">Profile Info</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Full Name</label>
                    <input type="text" name="hero_name" value="<?= Security::e($settings['hero_name'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan-400 focus:outline-none">
                </div>
                <div class="col-span-1">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Job Title</label>
                    <input type="text" name="hero_title" value="<?= Security::e($settings['hero_title'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan-400 focus:outline-none">
                </div>
                 <div class="col-span-full">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Bio</label>
                    <textarea name="hero_bio" rows="3" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan-400 focus:outline-none"><?= Security::e($settings['hero_bio'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Email</label>
                    <input type="email" name="email" value="<?= Security::e($settings['email'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white">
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
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Location</label>
                    <input type="text" name="location" value="<?= Security::e($settings['location'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white">
                </div>
                 <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Resume Link</label>
                    <input type="text" name="resume_link" value="<?= Security::e($settings['resume_link'] ?? '') ?>" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white">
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