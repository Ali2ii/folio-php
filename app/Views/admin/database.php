<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white flex items-center gap-2">
                <i class="ph ph-database text-neon"></i> Database Manager
            </h1>
            <p class="text-gray-400 text-sm mt-1">Sync your database structure with code definitions.</p>
        </div>
        <a href="/admin/projects" class="text-sm text-gray-400 hover:text-white flex items-center gap-2 transition">
            <i class="ph ph-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if (!empty($syncResult)): ?>
        <div class="bg-green-500/10 border border-green-500/30 rounded-xl p-6 mb-8">
            <h3 class="text-green-400 font-bold mb-4">Sync Result:</h3>
            <ul class="space-y-2">
                <?php foreach ($syncResult as $log): ?>
                    <li class="text-sm text-gray-300 font-mono"><?= $log ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
        <h3 class="text-xl font-bold text-white mb-6 border-b border-white/10 pb-4">
            System Status
        </h3>

        <?php if (empty($statusReport)): ?>
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-green-500/20 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                    <i class="ph ph-check"></i>
                </div>
                <h3 class="text-white font-bold text-lg">Database is Healthy</h3>
                <p class="text-gray-500 text-sm mt-2">All tables and columns match the schema files.</p>
            </div>
        <?php else: ?>
            <div class="space-y-4 mb-8">
                <?php foreach ($statusReport as $item): ?>
                    <div class="flex items-start gap-3 p-4 bg-red-500/10 border border-red-500/20 rounded-lg">
                        <i class="ph ph-warning text-red-400 mt-1"></i>
                        <div>
                            <strong class="text-red-400 text-sm uppercase block"><?= $item['type'] ?></strong>
                            <p class="text-white font-mono text-sm"><?= $item['message'] ?></p>
                            <?php if(isset($item['definition'])): ?>
                                <code class="text-xs text-gray-500 mt-1 block">Definition: <?= $item['definition'] ?></code>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <form method="POST">
                <button type="submit" name="sync" class="w-full bg-neon text-black font-bold py-4 rounded-xl shadow-lg hover:shadow-neon/50 transition-all flex items-center justify-center gap-2">
                    <i class="ph ph-arrows-clockwise text-xl"></i>
                    Sync Database Now
                </button>
            </form>
        <?php endif; ?>
    </div>

    <div class="mt-8 text-xs text-gray-500 font-mono bg-black/20 p-4 rounded-lg">
        <strong>How it works:</strong>
        <p class="mt-1">
            This tool reads PHP files from <code>database/schemas/</code>. 
            If a table is missing, it creates it. 
            If a column is missing, it adds it (ALTER TABLE).
            <br><span class="text-red-400">Note:</span> It does NOT delete or rename columns to prevent data loss.
        </p>
    </div>
</div>