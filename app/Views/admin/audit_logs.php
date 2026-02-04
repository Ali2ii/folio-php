<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-white">Security Logs <span class="text-sm font-normal text-gray-500">(Last 50 Events)</span></h1>
        <div class="flex gap-2">
            <span class="px-3 py-1 bg-green-500/10 text-green-400 rounded-full text-xs border border-green-500/20 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span> Live Monitor
            </span>
        </div>
    </div>

    <div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-400">
                <thead class="bg-gray-900/50 text-gray-200 uppercase text-xs border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">IP Address</th>
                        <th class="px-6 py-4">Details & Payload</th>
                        <th class="px-6 py-4 text-right">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php if(empty($logs)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-2">
                                    <i class="ph ph-shield-check text-4xl mb-2"></i>
                                    <span>No security incidents recorded yet.</span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($logs as $log): ?>
                        <tr class="hover:bg-gray-700/30 transition group">
                            <td class="px-6 py-4 align-top">
                                <div class="flex items-center gap-3">
                                    <?php if($log['severity'] === 'CRITICAL'): ?>
                                        <div class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_10px_rgba(239,68,68,0.5)]"></div>
                                        <span class="font-bold text-red-400">CRITICAL</span>
                                    <?php elseif($log['severity'] === 'WARNING'): ?>
                                        <div class="w-2 h-2 rounded-full bg-orange-500"></div>
                                        <span class="font-medium text-orange-400">WARNING</span>
                                    <?php else: ?>
                                        <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                                        <span class="text-blue-400">INFO</span>
                                    <?php endif; ?>
                                    
                                    <span class="text-xs px-2 py-0.5 rounded bg-gray-700 text-gray-300">
                                        <?= htmlspecialchars($log['event_type']) ?>
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 align-top font-mono text-yellow-400/90">
                                <?= htmlspecialchars($log['ip_address']) ?>
                                <div class="text-xs text-gray-500 mt-1 truncate max-w-[150px]" title="<?= htmlspecialchars($log['user_agent']) ?>">
                                    <?= htmlspecialchars(substr($log['user_agent'] ?? 'Unknown', 0, 20)) ?>...
                                </div>
                            </td>

                            <td class="px-6 py-4 align-top">
                                <details class="group/details">
                                    <summary class="cursor-pointer list-none text-xs font-mono text-cyan-400 hover:text-cyan-300 flex items-center gap-1 select-none">
                                        <i class="ph ph-caret-right group-open/details:rotate-90 transition-transform"></i>
                                        View Payload Data
                                    </summary>
                                    <div class="mt-2 p-3 bg-black/50 rounded border border-gray-700/50 font-mono text-[11px] text-green-400/80 overflow-x-auto max-w-md">
                                        <?php 
                                            $payload = json_decode($log['input_payload'], true);
                                            if ($payload) {
                                                // فرمت زیبا برای جیسون
                                                echo nl2br(htmlspecialchars(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)));
                                            } else {
                                                echo htmlspecialchars($log['input_payload']);
                                            }
                                        ?>
                                    </div>
                                </details>
                            </td>

                            <td class="px-6 py-4 align-top text-right text-xs text-gray-400">
                                <?= date('M d, H:i:s', strtotime($log['created_at'])) ?>
                                <div class="text-[10px] text-gray-600 mt-1">
                                    <?= time() - strtotime($log['created_at']) < 60 ? 'Just now' : floor((time() - strtotime($log['created_at']))/60) . ' mins ago' ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>