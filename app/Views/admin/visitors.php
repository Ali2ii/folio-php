<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">All Visitors</h1>
            <p class="text-gray-400 text-sm mt-1">Real-time tracking of all site traffic.</p>
        </div>
        <a href="/admin/dashboard" class="text-sm text-gray-400 hover:text-white flex items-center gap-2 transition">
            <i class="ph ph-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="content-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-400">
                <thead class="text-xs text-gray-500 uppercase bg-black/20 border-b border-white/5">
                    <tr>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Visitor</th>
                        <th class="px-6 py-4">Page</th>
                        <th class="px-6 py-4">Device</th>
                        <th class="px-6 py-4">Time On Site</th>
                        <th class="px-6 py-4">Last Seen</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if (!empty($visitors)): ?>
                        <?php foreach ($visitors as $v): 
                            $isOnline = isset($v['is_online']) && $v['is_online'] == 1;
                            // اصلاح کلیدی: استفاده از page_url به جای url
                            $url = $v['page_url'] ?? ($v['url'] ?? '/');
                        ?>
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-6 py-4">
                                <?php if ($isOnline): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-green-500/10 text-green-400 border border-green-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
                                        Online
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-500/10 text-gray-400 border border-gray-500/20">
                                        Offline
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 font-mono text-white">
                                <?= substr($v['visitor_uuid'] ?? 'Unknown', 0, 8) ?>...
                            </td>
                            <td class="px-6 py-4 text-white truncate max-w-[200px]" title="<?= htmlspecialchars($url) ?>">
                                <?php 
                                    // جلوگیری از ارور Deprecated در parse_url
                                    $path = parse_url($url, PHP_URL_PATH);
                                    echo htmlspecialchars($path ?: $url); 
                                ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if (($v['device_type'] ?? '') === 'mobile'): ?>
                                    <i class="ph ph-device-mobile text-lg text-neon"></i>
                                <?php else: ?>
                                    <i class="ph ph-desktop text-lg text-blue-400"></i>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?= $v['duration'] ?? 0 ?>s
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <?= date('M d, H:i', strtotime($v['last_seen'] ?? 'now')) ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="/admin/visitor/<?= $v['visitor_uuid'] ?? '' ?>" class="text-neon hover:text-white transition">
                                    <i class="ph ph-eye text-xl"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No visitors recorded yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>