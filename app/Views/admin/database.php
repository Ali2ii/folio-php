<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white flex items-center gap-2">
                <i class="ph ph-heartbeat text-neon"></i> Smart Database Health
            </h1>
            <p class="text-gray-400 text-sm mt-1">Intelligent schema analysis and migration tool.</p>
        </div>
        <a href="/admin/dashboard" class="text-sm text-gray-400 hover:text-white flex items-center gap-2 transition">
            <i class="ph ph-arrow-left"></i> Back
        </a>
    </div>

    <?php if (!empty($message)): ?>
        <div class="p-4 mb-6 rounded-xl border flex items-center gap-3 animate-fade-in
            <?= str_contains($message, '✅') ? 'bg-green-500/10 border-green-500/30 text-green-400' : 'bg-red-500/10 border-red-500/30 text-red-400' ?>">
            <i class="ph <?= str_contains($message, '✅') ? 'ph-check-circle' : 'ph-warning-circle' ?> text-xl"></i>
            <?= $message ?>
        </div>
    <?php endif; ?>

    <div class="bg-white/5 border border-white/10 rounded-2xl p-6">

        <?php if (empty($issues)): ?>
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-green-500/10 rounded-full flex items-center justify-center mx-auto mb-6 shadow-[0_0_30px_rgba(34,197,94,0.2)]">
                    <i class="ph ph-shield-check text-5xl text-green-500"></i>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2">System Healthy</h2>
                <p class="text-gray-400 max-w-md mx-auto">
                    Database schema is perfectly synced with your code. No actions required.
                </p>
                <div class="mt-8 flex justify-center gap-4 text-xs font-mono text-gray-500">
                    <span class="flex items-center gap-1"><i class="ph ph-check text-green-500"></i> Tables Verified</span>
                    <span class="flex items-center gap-1"><i class="ph ph-check text-green-500"></i> Columns Synced</span>
                </div>
            </div>
        <?php else: ?>

            <div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                    Issues Detected (<?= count($issues) ?>)
                </h3>
            </div>

            <div class="space-y-4">
                <?php foreach ($issues as $issue): ?>
                    <div class="bg-black/20 border border-white/10 rounded-xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 group hover:border-white/20 transition-all">

                        <div class="flex items-start gap-4">
                            <?php if ($issue['type'] === 'RENAME_NEEDED'): ?>
                                <div class="p-3 bg-blue-500/20 rounded-lg text-blue-400 shrink-0">
                                    <i class="ph ph-arrows-left-right text-2xl"></i>
                                </div>
                            <?php elseif ($issue['type'] === 'MISSING_COLUMN'): ?>
                                <div class="p-3 bg-orange-500/20 rounded-lg text-orange-400 shrink-0">
                                    <i class="ph ph-plus-circle text-2xl"></i>
                                </div>
                            <?php elseif ($issue['type'] === 'MISSING_TABLE'): ?>
                                <div class="p-3 bg-red-500/20 rounded-lg text-red-400 shrink-0">
                                    <i class="ph ph-table text-2xl"></i>
                                </div>
                            <?php else: ?>
                                <div class="p-3 bg-gray-500/20 rounded-lg text-gray-400 shrink-0">
                                    <i class="ph ph-info text-2xl"></i>
                                </div
                                    <div class="space-y-4">
                                <?php if (!empty($topPages)): ?>
                                    <?php foreach ($topPages as $page):
                                        // استفاده از page_url با پشتیبانی از مقدار پیش‌فرض
                                        $url = $page['page_url'] ?? ($page['url'] ?? '/');
                                    ?>
                                        <div class="group">
                                            <div class="flex justify-between text-sm mb-1">
                                                <span class="text-gray-300 truncate w-3/4" title="<?= Security::e($url) ?>">
                                                    <?= htmlspecialchars(parse_url($url, PHP_URL_PATH) ?: '/') ?>
                                                </span>
                                                <span class="text-neon font-mono"><?= $page['visit_count'] ?></span>
                                            </div>
                                            <div class="h-1.5 bg-black/40 rounded-full overflow-hidden">
                                                <?php
                                                $max = $topPages[0]['visit_count'] ?? 1;
                                                $percent = ($page['visit_count'] / max(1, $max)) * 100;
                                                ?>
                                                <div class="h-full bg-gradient-to-r from-blue-500 to-neon w-[<?= $percent ?>%]"></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-sm text-gray-500">No data yet.</p>
                                <?php endif; ?>
                        </div>>
                    <?php endif; ?>

                    <div>
                        <h4 class="text-white font-bold text-lg mb-1 flex items-center gap-2">
                            <?php if ($issue['type'] === 'RENAME_NEEDED'): ?>
                                <span class="text-blue-400">Smart Migration Available</span>
                            <?php else: ?>
                                <?= ucwords(str_replace('_', ' ', strtolower($issue['type']))) ?>
                            <?php endif; ?>
                        </h4>

                        <p class="text-gray-400 text-sm">
                            Table: <span class="text-neon font-mono bg-neon/10 px-1.5 py-0.5 rounded text-xs"><?= $issue['table'] ?></span>
                            • <?= $issue['message'] ?>
                        </p>

                        <?php if ($issue['type'] === 'RENAME_NEEDED'): ?>
                            <div class="mt-2 text-xs font-mono text-blue-300/70 bg-blue-500/5 px-2 py-1 rounded inline-block border border-blue-500/10">
                                Suggested: <?= $issue['col_old'] ?> <i class="ph ph-arrow-right mx-1"></i> <?= $issue['col_new'] ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    </div>

                    <?php if ($issue['action'] !== 'ignore'): ?>
                        <form method="POST" class="shrink-0">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf ?? '') ?>">
                            <input type="hidden" name="issue_data" value="<?= htmlspecialchars(json_encode($issue)) ?>">
                            <button type="submit" name="fix_issue" class="w-full md:w-auto px-6 py-2.5 rounded-lg font-bold text-sm transition-all flex items-center justify-center gap-2
                                    <?= $issue['type'] === 'RENAME_NEEDED'
                                        ? 'bg-blue-600 text-white hover:bg-blue-500 shadow-lg shadow-blue-500/20'
                                        : 'bg-neon text-black hover:bg-neon/90 shadow-lg shadow-neon/20' ?>">
                                <?php if ($issue['type'] === 'RENAME_NEEDED'): ?>
                                    <i class="ph ph-magic-wand"></i> Safe Rename
                                <?php else: ?>
                                    <i class="ph ph-wrench"></i> Fix Issue
                                <?php endif; ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="text-xs text-gray-500 font-bold px-3 py-1 border border-gray-700 rounded-full uppercase tracking-wider">
                            Ignored
                        </span>
                    <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>
</div>

<div class="mt-8 text-xs text-gray-500 font-mono bg-black/20 p-4 rounded-lg border border-white/5">
    <strong class="text-gray-400 block mb-2">How Intelligence Works:</strong>
    <ul class="list-disc list-inside space-y-1 ml-1">
        <li>Scans <code>database/schemas/*.php</code> vs Database.</li>
        <li><span class="text-blue-400">Smart Rename:</span> Detects if a column was renamed in code (preserves data).</li>
        <li><span class="text-orange-400">Missing Column:</span> Adds new columns safely.</li>
        <li><span class="text-red-400">Missing Table:</span> Creates tables if they don't exist.</li>
    </ul>
</div>
</div>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeIn 0.4s ease-out;
    }
</style>
