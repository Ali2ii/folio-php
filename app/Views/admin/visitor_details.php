<?php 
use App\Core\Security;
use App\Core\App;

function formatDuration($sec) {
    if ($sec < 60) return $sec . 's';
    return floor($sec / 60) . 'm ' . ($sec % 60) . 's';
}
?>

<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white flex items-center gap-3">
                <span class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></span>
                Visitor Journey
            </h1>
            <p class="text-gray-400 text-sm mt-1 font-mono text-xs">UUID: <?= Security::e($visitorInfo['visitor_uuid']) ?></p>
        </div>
        <a href="/admin/projects" class="text-sm text-gray-400 hover:text-white flex items-center gap-2 transition">
            <i class="ph ph-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white/5 border border-white/10 p-5 rounded-xl flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400 text-2xl">
                <i class="ph ph-globe"></i>
            </div>
            <div>
                <div class="text-gray-400 text-xs uppercase tracking-wider">Location</div>
                <div class="text-white font-bold text-lg"><?= Security::e($visitorInfo['country'] ?: 'Unknown') ?></div>
                <div class="text-gray-500 text-xs"><?= Security::e($visitorInfo['city']) ?></div>
            </div>
        </div>

        <div class="bg-white/5 border border-white/10 p-5 rounded-xl flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-purple-500/10 flex items-center justify-center text-purple-400 text-2xl">
                <i class="ph ph-devices"></i>
            </div>
            <div>
                <div class="text-gray-400 text-xs uppercase tracking-wider">Device & IP</div>
                <div class="text-white font-bold text-sm uppercase"><?= Security::e($visitorInfo['device_type']) ?></div>
                <div class="text-gray-500 text-xs font-mono"><?= Security::e($visitorInfo['ip_address']) ?></div>
            </div>
        </div>

        <div class="bg-white/5 border border-white/10 p-5 rounded-xl flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-yellow-500/10 flex items-center justify-center text-yellow-500 text-2xl">
                <i class="ph ph-signpost"></i>
            </div>
            <div>
                <div class="text-gray-400 text-xs uppercase tracking-wider">Source (Referrer)</div>
                <div class="text-white font-bold text-sm truncate max-w-[150px]" title="<?= Security::e($visitorInfo['referrer']) ?>">
                    <?= empty($visitorInfo['referrer']) ? 'Direct / Bookmark' : parse_url($visitorInfo['referrer'], PHP_URL_HOST) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl p-8 relative">
        <h3 class="text-lg font-bold text-white mb-8 border-b border-white/10 pb-4">Session History</h3>
        
        <div class="space-y-0 relative border-l-2 border-white/10 ml-3">
            <?php foreach ($history as $step): 
                $isActive = $step['duration'] > 0;
            ?>
            <div class="mb-8 ml-6 relative group">
                <span class="absolute -left-[31px] top-1 flex h-4 w-4 items-center justify-center rounded-full bg-[#05050A] border-2 <?= $isActive ? 'border-neon' : 'border-gray-600' ?>">
                    <?php if($isActive): ?>
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-neon opacity-20"></span>
                    <?php endif; ?>
                </span>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 rounded-lg bg-black/20 border border-white/5 hover:border-white/20 transition">
                    <div>
                        <div class="text-neon text-sm font-mono font-bold mb-1">
                            <?= Security::e($step['page_url']) ?>
                        </div>
                        <div class="text-gray-500 text-xs">
                            Visited at <?= date('M d, H:i:s', strtotime($step['created_at'])) ?>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <?php if ($step['duration'] > 0): ?>
                            <div class="flex items-center gap-1 text-yellow-400 bg-yellow-400/10 px-3 py-1 rounded-full text-xs font-mono border border-yellow-400/20">
                                <i class="ph ph-timer"></i>
                                <?= formatDuration($step['duration']) ?>
                            </div>
                        <?php else: ?>
                            <div class="text-gray-600 text-xs italic">Bounced (No interaction)</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>