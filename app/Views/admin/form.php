<?php 
use App\Core\Security;
use App\Core\App;

// تشخیص حالت ویرایش
$isEdit = !empty($project['id']);
$actionUrl = $isEdit ? '/admin/projects/edit/' . $project['id'] : '/admin/projects/create';
$btnText = $isEdit ? 'Update Project' : 'Create Project';

// تعیین تصویر فعلی
$currentImg = !empty($project['image']) ? $project['image'] : ($project['image_path'] ?? '');
$displayImg = !empty($currentImg) ? App::image($currentImg) : '';
$hasImage = !empty($displayImg);
$siteHost = Security::e($_SERVER['HTTP_HOST'] ?? 'example.com');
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
                        oninput="updateGooglePreview()">
                </div>

                <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">
                        Slug / URL <span class="text-gray-600">(Auto-generated if empty)</span>
                    </label>
                    <div class="flex items-center gap-2 text-gray-500 bg-black/20 border border-white/10 rounded-lg px-4 py-2">
                        <span class="text-xs shrink-0"><?= $siteHost ?>/project/</span>
                        <input type="text" name="slug" value="<?= Security::e($project['slug'] ?? '') ?>" 
                            placeholder="my-project-name"
                            class="w-full bg-transparent border-none text-white focus:ring-0 focus:outline-none font-mono text-sm placeholder-gray-700">
                    </div>
                </div>

                <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
                    <label class="block text-xs font-mono text-gray-400 mb-2 uppercase">Description</label>
                    <textarea name="description" id="input-desc" rows="6" 
                        class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-3 text-white focus:border-neon focus:outline-none leading-relaxed"
                        oninput="updateGooglePreview()"><?= Security::e($project['description'] ?? '') ?></textarea>
                </div>

                <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 pointer-events-none">
                        <i class="ph ph-google-logo text-6xl text-white"></i>
                    </div>
                    
                    <h3 class="text-sm font-bold text-green-400 mb-6 border-b border-white/10 pb-2 flex items-center gap-2">
                        <i class="ph ph-magnifying-glass"></i> SEO & Preview
                    </h3>

                    <div class="space-y-4 mb-6">
                        <input type="text" name="seo_title" id="input-seo-title" value="<?= Security::e($project['seo_title'] ?? '') ?>" 
                            placeholder="SEO Title (Optional)" class="w-full bg-black/20 border border-white/10 rounded px-3 py-2 text-sm text-white focus:border-green-500/50 focus:outline-none" oninput="updateGooglePreview()">
                        
                        <textarea name="seo_desc" id="input-seo-desc" rows="2" 
                            placeholder="SEO Description (Optional)" class="w-full bg-black/20 border border-white/10 rounded px-3 py-2 text-sm text-white focus:border-green-500/50 focus:outline-none" oninput="updateGooglePreview()"><?= Security::e($project['seo_desc'] ?? '') ?></textarea>
                        
                        <input type="text" name="seo_keywords" value="<?= Security::e($project['seo_keywords'] ?? '') ?>" 
                            placeholder="Keywords (e.g. php, design)" class="w-full bg-black/20 border border-white/10 rounded px-3 py-2 text-sm text-white focus:border-green-500/50 focus:outline-none">
                    </div>

                    <div class="bg-[#202124] p-4 rounded-lg border border-white/10 font-sans select-none">
                        <div class="flex items-center gap-3 mb-1.5">
                            <div class="w-7 h-7 rounded-full bg-white/10 flex items-center justify-center text-xs">
                                <i class="ph ph-globe text-gray-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[#dadce0] text-sm leading-none"><?= $siteHost ?></span>
                                <span class="text-[#bdc1c6] text-xs leading-none">https://<?= $siteHost ?> › project</span>
                            </div>
                        </div>
                        <h4 class="text-[#8ab4f8] text-xl truncate mb-0.5 font-normal" id="preview-title">Loading...</h4>
                        <p class="text-[#bdc1c6] text-sm leading-snug line-clamp-2" id="preview-desc">Loading...</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="content-card p-6 border border-white/10 rounded-2xl bg-white/5">
                    <label class="block text-xs font-mono text-gray-400 mb-4 uppercase">Project Image</label>
                    <div class="relative group w-full aspect-video bg-black/30 rounded-xl border-2 border-dashed border-white/10 flex items-center justify-center overflow-hidden hover:border-neon/50 transition">
                        <img id="img-preview" src="<?= $displayImg ?>" 
                             class="absolute inset-0 w-full h-full object-cover transition-opacity duration-300 <?= $hasImage ? 'opacity-100' : 'opacity-0' ?>">
                        <div id="img-overlay" class="absolute inset-0 bg-black/60 flex items-center justify-center transition-opacity duration-300 <?= $hasImage ? 'opacity-0 group-hover:opacity-100' : 'opacity-0' ?>">
                            <span class="text-white text-xs px-2 py-1 border border-white/30 rounded">Change Image</span>
                        </div>
                        <div id="upload-placeholder" class="text-center text-gray-500 pointer-events-none transition-opacity duration-300 <?= $hasImage ? 'opacity-0' : 'opacity-100' ?>">
                            <i class="ph ph-image text-3xl mb-2 block"></i>
                            <span class="text-xs">Click to Upload</span>
                        </div>
                        <input type="file" name="image" id="file-input" accept="image/*" 
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                               onchange="handleFileSelect(this)">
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
    function handleFileSelect(input) {
        const preview = document.getElementById('img-preview');
        const placeholder = document.getElementById('upload-placeholder');
        const overlay = document.getElementById('img-overlay');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('opacity-0'); preview.classList.add('opacity-100');
                placeholder.classList.add('opacity-0');
                overlay.classList.remove('opacity-0');
                overlay.className = "absolute inset-0 bg-black/60 flex items-center justify-center transition-opacity duration-300 opacity-0 group-hover:opacity-100";
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    function updateGooglePreview() {
        const title = document.getElementById('input-title').value.trim();
        const desc = document.getElementById('input-desc').value.trim();
        const seoTitle = document.getElementById('input-seo-title').value.trim();
        const seoDesc = document.getElementById('input-seo-desc').value.trim();
        const finalTitle = seoTitle ? seoTitle : (title ? title : 'Project Title');
        const finalDesc = seoDesc ? seoDesc : (desc ? desc : 'Project description...');
        document.getElementById('preview-title').innerText = finalTitle + ' | Ali Asghar';
        document.getElementById('preview-desc').innerText = finalDesc;
    }
    document.addEventListener('DOMContentLoaded', updateGooglePreview);
</script>