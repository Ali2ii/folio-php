<?php use App\Core\Security; ?>

<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-white mb-8">General Settings</h1>

    <form action="/admin/settings" method="POST" class="space-y-8">
        <input type="hidden" name="csrf" value="<?= Security::e($csrf) ?>">

        <div class="content-card p-6">
            <h2 class="text-xl font-bold text-neon mb-4 border-b border-white/10 pb-2">Hero Section</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Full Name</label>
                    <input type="text" name="hero_name" value="<?= Security::e($settings['hero_name'] ?? '') ?>"
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-neon focus:outline-none transition">
                </div>
                <div class="col-span-1">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Job Title</label>
                    <input type="text" name="hero_title" value="<?= Security::e($settings['hero_title'] ?? '') ?>"
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-neon focus:outline-none transition">
                </div>
                <div class="col-span-full">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Bio / Intro</label>
                    <textarea name="hero_bio" rows="3"
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-neon focus:outline-none transition"><?= Security::e($settings['hero_bio'] ?? '') ?></textarea>
                </div>
                <div class="col-span-full">
                     <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Resume / CV Link</label>
                    <input type="text" name="resume_link" value="<?= Security::e($settings['resume_link'] ?? '') ?>"
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-neon focus:outline-none transition">
                </div>
            </div>
        </div>

        <div class="content-card p-6">
            <h2 class="text-xl font-bold text-cyan mb-4 border-b border-white/10 pb-2">Contact & Social</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Email Address</label>
                    <input type="email" name="email" value="<?= Security::e($settings['email'] ?? '') ?>"
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Location</label>
                    <input type="text" name="location" value="<?= Security::e($settings['location'] ?? '') ?>"
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">GitHub URL</label>
                    <input type="text" name="social_github" value="<?= Security::e($settings['social_github'] ?? '') ?>"
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">LinkedIn URL</label>
                    <input type="text" name="social_linkedin" value="<?= Security::e($settings['social_linkedin'] ?? '') ?>"
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan focus:outline-none transition">
                </div>
            </div>
        </div>

        <div class="sticky bottom-6">
            <button type="submit" class="w-full bg-gradient-to-r from-neon to-cyan text-black font-bold py-4 rounded-xl shadow-lg hover:shadow-neon/50 transition-all transform hover:-translate-y-1">
                Save Changes
            </button>
        </div>
    </form>
</div>