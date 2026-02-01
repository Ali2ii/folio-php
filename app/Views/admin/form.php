<?php
use App\Core\Security;
use App\Core\App;

// تشخیص حالت ویرایش یا ایجاد
$isEdit = !empty($project['id']);
$titleValue = $project['title'] ?? '';
$descValue = $project['description'] ?? '';
// تبدیل JSON به رشته برای نمایش در اینپوت
$stackValue = '';
if (!empty($project['tech_stack'])) {
    $decoded = json_decode($project['tech_stack'], true);
    $stackValue = is_array($decoded) ? implode(', ', $decoded) : $project['tech_stack'];
}
?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-white">
            <?= $isEdit ? 'Edit Project' : 'New Project' ?>
        </h1>
        <a href="<?= App::url('admin/projects') ?>" class="text-sm text-gray-400 hover:text-white transition">
            &larr; Back to Dashboard
        </a>
    </div>

    <div class="content-card p-6">
        <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="csrf" value="<?= Security::e($csrf) ?>">
            
            <div>
                <label class="block text-xs font-mono text-cyan mb-2 uppercase">Project Title</label>
                <input type="text" name="title" value="<?= Security::e($titleValue) ?>" required
                    class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-cyan focus:outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-mono text-neon mb-2 uppercase">Tech Stack (Comma separated)</label>
                <input type="text" name="tech_stack" value="<?= Security::e($stackValue) ?>" placeholder="e.g. PHP, Laravel, Vue.js"
                    class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-neon focus:outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Description</label>
                <textarea name="description" rows="4" required
                    class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-white/40 focus:outline-none transition"><?= Security::e($descValue) ?></textarea>
            </div>

            <div>
                <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Project Cover</label>
                <?php if ($isEdit && !empty($project['image_path'])): ?>
                    <div class="mb-2">
                        <img src="<?= Security::e($project['image_path']) ?>" class="h-20 rounded border border-white/10">
                        <p class="text-xs text-gray-500 mt-1">Current Image</p>
                    </div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/*"
                    class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-white/10 file:text-white hover:file:bg-white/20">
            </div>
            <div class="mt-8 border-t border-white/10 pt-6">
    <h3 class="text-lg font-bold text-green-400 mb-4 flex items-center gap-2">
        <i class="ph ph-google-logo"></i> SEO & Google Preview
    </h3>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-mono text-gray-400 mb-1">SEO Title (Optional)</label>
                <input type="text" name="seo_title" id="seo_title_input" 
                       value="<?= Security::e($project['seo_title'] ?? '') ?>"
                       placeholder="Default: Project Title | Site Name"
                       class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-mono text-gray-400 mb-1">SEO Description (Meta)</label>
                <textarea name="seo_desc" id="seo_desc_input" rows="3"
                       placeholder="Brief summary for search engines..."
                       class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:border-green-500 outline-none"><?= Security::e($project['seo_desc'] ?? '') ?></textarea>
                <div class="text-right text-[10px] text-gray-500 mt-1"><span id="char_count">0</span>/160</div>
            </div>
            <div>
                 <label class="block text-xs font-mono text-gray-400 mb-1">Keywords (Comma separated)</label>
                 <input type="text" name="seo_keywords" 
                        value="<?= Security::e($project['seo_keywords'] ?? '') ?>"
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:border-green-500 outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-mono text-gray-400 mb-2">Google Search Preview</label>
            <div class="bg-white p-4 rounded-lg shadow-md max-w-xl font-arial">
                <div class="flex items-center gap-2 mb-1">
                    <div class="bg-gray-200 rounded-full w-7 h-7 flex items-center justify-center text-xs">
                         <img src="/favicon.ico" onerror="this.style.display='none'" class="w-4 h-4">
                    </div>
                    <div>
                        <div class="text-xs text-gray-800">aliasghar.me</div>
                        <div class="text-[10px] text-gray-500">https://aliasghar.me/project/...</div>
                    </div>
                </div>
                <a href="#" class="text-[#1a0dab] text-xl hover:underline truncate block" id="google_preview_title">
                    <?= $project['seo_title'] ?? $project['title'] ?? 'Project Title' ?>
                </a>
                <div class="text-sm text-[#4d5156] mt-1 line-clamp-2" id="google_preview_desc">
                    <?= $project['seo_desc'] ?? $project['description'] ?? 'This is how your project description will appear in Google search results...' ?>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-2 text-center">Simulated Google Desktop Result</p>
        </div>
    </div>
</div>

            <button type="submit" class="w-full bg-white text-black font-bold py-3 rounded-lg hover:bg-gray-200 transition shadow-lg mt-4">
                <?= $isEdit ? 'Update Project' : 'Create Project' ?>
            </button>
        </form>
    </div>
</div>

<script>
    // اسکریپت پیش‌نمایش زنده
    const titleInput = document.getElementById('seo_title_input');
    const descInput = document.getElementById('seo_desc_input');
    const previewTitle = document.getElementById('google_preview_title');
    const previewDesc = document.getElementById('google_preview_desc');
    const mainTitleInput = document.querySelector('input[name="title"]'); // اینپوت اصلی تایتل
    const mainDescInput = document.querySelector('textarea[name="description"]'); // اینپوت اصلی توضیحات

    function updatePreview() {
        // اگر تایتل سئو خالی بود، از تایتل اصلی استفاده کن
        let t = titleInput.value.trim() || mainTitleInput.value.trim() || 'Project Title';
        previewTitle.textContent = t + " | Ali Asghar Portfolio"; // افزودن نام سایت به صورت مجازی
        
        // اگر توضیحات سئو خالی بود، از توضیحات اصلی (خلاصه شده) استفاده کن
        let d = descInput.value.trim() || mainDescInput.value.trim() || 'Description...';
        if(d.length > 160) d = d.substring(0, 160) + '...';
        previewDesc.textContent = d;

        document.getElementById('char_count').textContent = descInput.value.length;
        document.getElementById('char_count').style.color = descInput.value.length > 160 ? 'red' : 'gray';
    }

    [titleInput, descInput, mainTitleInput, mainDescInput].forEach(el => {
        if(el) el.addEventListener('input', updatePreview);
    });
</script>