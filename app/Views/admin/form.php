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

            <button type="submit" class="w-full bg-white text-black font-bold py-3 rounded-lg hover:bg-gray-200 transition shadow-lg mt-4">
                <?= $isEdit ? 'Update Project' : 'Create Project' ?>
            </button>
        </form>
    </div>
</div>