<?php 
use App\Core\Security;
use App\Core\App;

// تشخیص حالت ویرایش
$isEdit = !empty($project['id']);
$actionUrl = $isEdit ? '/admin/projects/edit/' . $project['id'] : '/admin/projects/create';
$btnText = $isEdit ? 'Update Project' : 'Create Project';

// مقادیر پیش‌فرض برای جاوااسکریپت
$defaultTitle = $project['title'] ?? '';
$defaultDesc = $project['description'] ?? '';
$defaultSeoTitle = $project['seo_title'] ?? '';
$defaultSeoDesc = $project['seo_desc'] ?? '';
?>

<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-white"><?= $title ?></h1>
        <a href="/admin/projects" class="text-sm text-gray-400 hover:text-white flex items-center gap-2 transition">
            <i class="ph ph-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
        <input type="hidden" name="csrf" value="<?= Security::e($csrf) ?>">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="input-title" value="<?= Security::e($project['title'] ?? '') ?>" required
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-3 text-white focus:border-neon focus:outline-none font-bold text-lg placeholder-gray-700"
                        oninput="updatePreview()">
                </div>

                <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Description</label>
                    <textarea name="description" id="input-desc" rows="6" 
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-3 text-white focus:border-neon focus:outline-none leading-relaxed placeholder-gray-700"
                        oninput="updatePreview()"><?= Security::e($project['description'] ?? '') ?></textarea>
                </div>

                <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10">
                        <i class="ph ph-google-logo text-6xl text-white"></i>
                    </div>
                    
                    <h3 class="text-sm font-bold text-green-400 mb-6 border-b border-white/10 pb-2 flex items-center gap-2">
                        <i class="ph ph-magnifying-glass"></i> Search Engine Optimization
                    </h3>

                    <div class="space-y-4 mb-8">
                        <div>
                            <label class="block text-xs font-mono text-gray-500 mb-1">SEO Title (Optional)</label>
                            <input type="text" name="seo_title" id="input-seo-title" value="<?= Security::e($project['seo_title'] ?? '') ?>" 
                                placeholder="Leave empty to use main title"
                                class="w-full bg-black/20 border border-white/10 rounded px-3 py-2 text-sm text-white focus:border-green-500/50 focus:outline-none transition"
                                oninput="updatePreview()">
                            <div class="text-[10px] text-gray-600 mt-1 flex justify-between">
                                <span>Recommended: ~60 chars</span>
                                <span id="count-title" class="text-gray-500">0/60</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-mono text-gray-500 mb-1">SEO Description (Optional)</label>
                            <textarea name="seo_desc" id="input-seo-desc" rows="2" 
                                placeholder="Leave empty to use main description"
                                class="w-full bg-black/20 border border-white/10 rounded px-3 py-2 text-sm text-white focus:border-green-500/50 focus:outline-none transition"
                                oninput="updatePreview()"><?= Security::e($project['seo_desc'] ?? '') ?></textarea>
                            <div class="text-[10px] text-gray-600 mt-1 flex justify-between">
                                <span>Recommended: ~160 chars</span>
                                <span id="count-desc" class="text-gray-500">0/160</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-mono text-gray-500 mb-1">Keywords</label>
                            <input type="text" name="seo_keywords" value="<?= Security::e($project['seo_keywords'] ?? '') ?>" 
                                placeholder="e.g. php, react, portfolio"
                                class="w-full bg-black/20 border border-white/10 rounded px-3 py-2 text-sm text-white focus:border-green-500/50 focus:outline-none">
                        </div>
                    </div>

                    <div class="bg-[#202124] p-4 rounded-lg border border-white/10 font-sans select-none">
                        <div class="text-[11px] text-[#bdc1c6] mb-1">Google Preview</div>
                        <div class="flex items-center gap-3 mb-1.5">
                            <div class="w-7 h-7 rounded-full bg-white/10 flex items-center justify-center text-xs">
                                <i class="ph ph-globe text-gray-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[#dadce0] text-sm leading-none">aliasghar.me</span>
                                <span class="text-[#bdc1c6] text-xs leading-none">https://aliasghar.me › project</span>
                            </div>
                        </div>
                        <h4 class="text-[#8ab4f8] text-xl truncate hover:underline cursor-pointer mb-0.5 font-normal" id="preview-title">
                            Loading...
                        </h4>
                        <p class="text-[#bdc1c6] text-sm leading-snug line-clamp-2" id="preview-desc">
                            Loading description...
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
                    <label class="block text-xs font-mono text-gray-400 mb-4 uppercase">Project Image</label>
                    <div class="relative group w-full aspect-video bg-black/30 rounded-xl border-2 border-dashed border-white/10 flex items-center justify-center overflow-hidden hover:border-neon/50 transition">
                        <?php 
                        $img = !empty($project['image']) ? $project['image'] : ($project['image_path'] ?? '');
                        if (!empty($img)): 
                             $displayImg = App::image($img);
                        ?>
                            <img src="<?= $displayImg ?>" class="absolute inset-0 w-full h-full object-cover opacity-80">
                            <div class="absolute inset-0 flex items-center justify-center bg-black/60 opacity-0 group-hover:opacity-100 transition">
                                <span class="text-white text-xs px-2 py-1 border border-white/30 rounded">Change</span>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-gray-500">
                                <i class="ph ph-image text-3xl mb-2 block"></i>
                                <span class="text-xs">Upload Image</span>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </div>
                </div>

                <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Tech Stack</label>
                    <input type="text" name="tech_stack" value="<?= Security::e($project['tech_stack'] ?? '') ?>" 
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-white focus:border-neon focus:outline-none text-sm" placeholder="PHP, Laravel">
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-neon to-purple-600 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-neon/50 transition-all transform hover:-translate-y-1">
                    <?= $btnText ?>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    function updatePreview() {
        // دریافت مقادیر
        const title = document.getElementById('input-title').value.trim();
        const desc = document.getElementById('input-desc').value.trim();
        const seoTitle = document.getElementById('input-seo-title').value.trim();
        const seoDesc = document.getElementById('input-seo-desc').value.trim();

        // منطق: اگر سئو پر بود آن را نشان بده، اگر نه مقدار اصلی
        const finalTitle = seoTitle ? seoTitle : (title ? title : 'Project Title');
        const finalDesc = seoDesc ? seoDesc : (desc ? desc : 'Project description will appear here...');

        // آپدیت متن‌ها
        document.getElementById('preview-title').innerText = finalTitle + ' | Ali Asghar';
        document.getElementById('preview-desc').innerText = finalDesc;

        // شمارش کاراکتر
        const titleLen = seoTitle.length;
        const descLen = seoDesc.length;

        const titleCounter = document.getElementById('count-title');
        titleCounter.innerText = titleLen + '/60';
        titleCounter.className = titleLen > 60 ? 'text-red-400' : 'text-gray-500';

        const descCounter = document.getElementById('count-desc');
        descCounter.innerText = descLen + '/160';
        descCounter.className = descLen > 160 ? 'text-red-400' : 'text-gray-500';
    }

    // اجرا در لحظه لود صفحه
    document.addEventListener('DOMContentLoaded', updatePreview);
</script>