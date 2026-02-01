<?php
// استفاده از کلاس‌ها برای اطمینان از دسترسی
use App\Core\Security;
use App\Core\App;
?>

<div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-white mb-2">Projects</h1>
        <p class="text-gray-400 text-sm font-mono">Manage your portfolio items</p>
    </div>
    <a href="<?= App::url('admin/projects/create') ?>" class="bg-white text-black hover:bg-cyan hover:text-white transition-all px-6 py-2.5 rounded-lg font-bold flex items-center gap-2 shadow-[0_0_15px_rgba(255,255,255,0.2)]">
        <i class="ph ph-plus"></i> Add Project
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="content-card p-6 flex flex-col justify-between h-32 relative overflow-hidden group">
        <div class="absolute right-[-20px] top-[-20px] bg-neon/10 w-24 h-24 rounded-full blur-xl group-hover:bg-neon/20 transition"></div>
        <span class="text-gray-400 font-mono text-xs uppercase">Total Projects</span>
        <span class="text-4xl font-bold text-white"><?= count($projects) ?></span>
    </div>
    
    <div class="content-card p-6 flex flex-col justify-between h-32 relative overflow-hidden group">
        <div class="absolute right-[-20px] top-[-20px] bg-cyan/10 w-24 h-24 rounded-full blur-xl group-hover:bg-cyan/20 transition"></div>
        <span class="text-gray-400 font-mono text-xs uppercase">System Status</span>
        <span class="text-4xl font-bold text-green-400 flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></span> ONLINE
        </span>
    </div>
    
    <div class="content-card p-6 flex flex-col justify-between h-32 relative overflow-hidden">
        <span class="text-gray-400 font-mono text-xs uppercase">Last Update</span>
        <span class="text-lg font-mono text-gray-300"><?= date('M d, H:i') ?></span>
    </div>
</div>

<div class="content-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-white/5 text-gray-400 font-mono uppercase text-xs">
                <tr>
                    <th>Title</th>
                    <th>Tech Stack</th>
                    <th>Date</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($projects)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-gray-500 py-12">
                            <div class="flex flex-col items-center gap-2">
                                <i class="ph ph-folder-dashed text-4xl mb-2"></i>
                                <span>No projects found. Create your first one!</span>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($projects as $project): ?>
                    <tr class="group border-b border-white/5 hover:bg-white/5 transition">
                        <td>
                            <div class="flex items-center gap-3">
                                <?php if(!empty($project['image_path'])): ?>
                                    <img src="<?= Security::e(App::url($project['image_path'])) ?>" class="w-10 h-10 rounded object-cover border border-white/10">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded bg-white/5 flex items-center justify-center text-gray-600"><i class="ph ph-image"></i></div>
                                <?php endif; ?>
                                <span class="font-bold text-white group-hover:text-cyan transition"><?= Security::e($project['title']) ?></span>
                            </div>
                        </td>
                        <td class="max-w-xs truncate text-gray-400 font-mono text-xs">
                            <?php 
                                // تبدیل جیسون یا رشته ساده به متن قابل نمایش
                                $stack = $project['tech_stack'];
                                if(is_string($stack)) {
                                    $decoded = json_decode($stack, true);
                                    if(json_last_error() === JSON_ERROR_NONE) $stack = $decoded;
                                    else $stack = explode(',', $stack);
                                }
                                echo Security::e(is_array($stack) ? implode(', ', $stack) : $stack);
                            ?>
                        </td>
                        <td class="text-gray-500 font-mono text-xs"><?= date('Y-m-d', strtotime($project['created_at'])) ?></td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="<?= App::url('admin/projects/edit/' . $project['id']) ?>" class="p-2 rounded bg-white/5 hover:bg-blue-600/20 hover:text-blue-400 transition text-gray-400">
                                    <i class="ph ph-pencil-simple"></i>
                                </a>
                                <form action="<?= App::url('admin/projects/delete/' . $project['id']) ?>" method="POST" onsubmit="return confirm('Delete permanently?');" class="inline">
                                    <input type="hidden" name="csrf" value="<?= Security::csrfToken() ?>">
                                    <button class="p-2 rounded bg-white/5 hover:bg-red-600/20 hover:text-red-400 transition text-gray-400">
                                        <i class="ph ph-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>