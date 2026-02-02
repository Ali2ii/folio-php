<?php 
use App\Core\Security; 

// تابع کمکی برای نمایش زمان به فرمت خوانا (مثلاً 2m 30s)
function formatTime($seconds) {
    if ($seconds < 60) return $seconds . 's';
    $m = floor($seconds / 60);
    $s = $seconds % 60;
    return "{$m}m {$s}s";
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="max-w-7xl mx-auto space-y-8">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Dashboard</h1>
            <p class="text-gray-400 text-sm mt-1">Real-time overview of your portfolio performance</p>
        </div>
        <a href="/admin/projects/create" class="bg-neon hover:bg-neon/90 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 transition shadow-lg shadow-neon/20">
            <i class="ph ph-plus-circle text-lg"></i> New Project
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white/5 border border-white/10 p-6 rounded-2xl relative overflow-hidden group hover:border-neon/50 transition">
            <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition">
                <i class="ph ph-users text-6xl text-neon"></i>
            </div>
            <h3 class="text-gray-400 text-xs font-mono uppercase">Total Visits</h3>
            <p class="text-3xl font-bold text-white mt-2"><?= number_format($stats['total_visits'] ?? 0) ?></p>
            <span class="text-xs text-green-400 mt-1 inline-block">All time</span>
        </div>

        <div class="bg-white/5 border border-white/10 p-6 rounded-2xl relative overflow-hidden group hover:border-purple-500/50 transition">
            <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition">
                <i class="ph ph-trend-up text-6xl text-purple-500"></i>
            </div>
            <h3 class="text-gray-400 text-xs font-mono uppercase">Today's Visits</h3>
            <p class="text-3xl font-bold text-white mt-2"><?= number_format($stats['today_visits'] ?? 0) ?></p>
            <span class="text-xs text-purple-400 mt-1 inline-block">Last 24 hours</span>
        </div>

        <div class="bg-white/5 border border-white/10 p-6 rounded-2xl relative overflow-hidden group hover:border-yellow-500/50 transition">
            <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition">
                <i class="ph ph-clock text-6xl text-yellow-500"></i>
            </div>
            <h3 class="text-gray-400 text-xs font-mono uppercase">Avg. Time on Site</h3>
            <p class="text-3xl font-bold text-white mt-2"><?= formatTime($stats['avg_time'] ?? 0) ?></p>
            <span class="text-xs text-yellow-400 mt-1 inline-block">Engagement</span>
        </div>

        <div class="bg-white/5 border border-white/10 p-6 rounded-2xl relative overflow-hidden group hover:border-blue-500/50 transition">
            <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition">
                <i class="ph ph-device-mobile text-6xl text-blue-500"></i>
            </div>
            <h3 class="text-gray-400 text-xs font-mono uppercase">Mobile Users</h3>
            <p class="text-3xl font-bold text-white mt-2"><?= $stats['mobile_percent'] ?? 0 ?>%</p>
            <span class="text-xs text-blue-400 mt-1 inline-block">vs Desktop</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 bg-white/5 border border-white/10 rounded-2xl p-6">
            <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                <i class="ph ph-chart-line-up text-neon"></i> Traffic Overview (Last 7 Days)
            </h3>
            <div class="relative h-64 w-full">
                <canvas id="trafficChart"></canvas>
            </div>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
            <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                <i class="ph ph-star text-yellow-500"></i> Top Content
            </h3>
            <div class="space-y-4">
                <?php if(!empty($topPages)): ?>
                    <?php foreach ($topPages as $page): ?>
                    <div class="flex items-center justify-between p-3 bg-black/20 rounded-lg border border-white/5 hover:border-white/20 transition">
                        <div class="flex-1 min-w-0 pr-4">
                            <p class="text-sm text-white truncate font-mono" title="<?= Security::e($page['page_url']) ?>">
                                <?= Security::e($page['page_url'] ?: '/') ?>
                            </p>
                            <p class="text-[10px] text-gray-500">Avg Time: <?= formatTime(round($page['avg_time'])) ?></p>
                        </div>
                        <div class="text-right">
                            <span class="block text-neon font-bold"><?= $page['visits'] ?></span>
                            <span class="text-[10px] text-gray-500">Views</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500 text-sm text-center py-4">No traffic data yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
        <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
            <i class="ph ph-footprints text-blue-400"></i> Recent Visitors (Live Feed)
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-xs text-gray-400 border-b border-white/10 uppercase font-mono">
                        <th class="py-3 px-4">Location</th>
                        <th class="py-3 px-4">Device / Source</th>
                        <th class="py-3 px-4">Last Page</th>
                        <th class="py-3 px-4 text-center">Time</th>
                        <th class="py-3 px-4 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if (!empty($recentVisitors)): ?>
                        <?php foreach ($recentVisitors as $visitor): 
                            // تشخیص آیکون دستگاه
                            $devIcon = ($visitor['device_type'] ?? 'desktop') === 'mobile' ? 'ph-device-mobile' : 'ph-monitor';
                            // تمیز کردن Referrer
                            $refRaw = $visitor['referrer'] ?? '';
                            $ref = !empty($refRaw) ? (parse_url($refRaw, PHP_URL_HOST) ?: 'External') : 'Direct';
                        ?>
                        <tr class="hover:bg-white/5 transition">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <span class="text-xl opacity-80">🌍</span>
                                    <div>
                                        <div class="text-white font-bold text-sm"><?= Security::e($visitor['country'] ?: 'Unknown') ?></div>
                                        <div class="text-xs text-gray-500"><?= Security::e($visitor['city'] ?: '-') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2 text-sm text-gray-300">
                                    <i class="ph <?= $devIcon ?> text-gray-500"></i>
                                    <span class="bg-white/5 px-2 py-0.5 rounded text-xs border border-white/5"><?= Security::e($ref) ?></span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-xs text-neon font-mono truncate max-w-[150px] block" title="<?= Security::e($visitor['page_url']) ?>">
                                    <?= Security::e($visitor['page_url']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center text-xs text-gray-400">
                                <?= date('H:i', strtotime($visitor['created_at'])) ?>
                                <div class="text-[10px] text-gray-600">ago</div>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="/admin/visitor/<?= $visitor['visitor_uuid'] ?>" class="text-xs bg-blue-500/10 text-blue-400 border border-blue-500/30 px-3 py-1.5 rounded hover:bg-blue-500 hover:text-white transition flex items-center gap-1 justify-end w-fit ml-auto">
                                    Journey <i class="ph ph-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">No recent visitors recorded.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="ph ph-folder-open text-purple-400"></i> Projects Management
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-xs text-gray-400 border-b border-white/10 uppercase font-mono">
                        <th class="py-3 px-4">Title</th>
                        <th class="py-3 px-4">Slug (URL)</th>
                        <th class="py-3 px-4 text-center">Date</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if (!empty($projects)): ?>
                        <?php foreach ($projects as $project): 
                             // لینک مشاهده پروژه (با اسلاگ یا آیدی)
                             $viewLink = '/project/' . ($project['slug'] ?: $project['id']);
                        ?>
                        <tr class="hover:bg-white/5 transition group">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <?php 
                                    $img = !empty($project['image_path']) ? $project['image_path'] : ($project['image'] ?? '');
                                    if (!empty($img)): 
                                    ?>
                                        <img src="<?= Security::e($img) ?>" class="w-10 h-10 rounded object-cover border border-white/10">
                                    <?php else: ?>
                                        <div class="w-10 h-10 rounded bg-white/10 flex items-center justify-center text-gray-500">
                                            <i class="ph ph-image text-xl"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span class="font-bold text-white group-hover:text-neon transition"><?= Security::e($project['title']) ?></span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-sm text-gray-400 font-mono">
                                /<?= Security::e($project['slug'] ?: $project['id']) ?>
                            </td>
                            <td class="py-3 px-4 text-center text-xs text-gray-500">
                                <?= date('M d, Y', strtotime($project['created_at'])) ?>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="<?= $viewLink ?>" target="_blank" class="p-2 text-gray-400 hover:text-white hover:bg-white/10 rounded transition" title="View">
                                        <i class="ph ph-eye"></i>
                                    </a>
                                    <a href="/admin/projects/edit/<?= $project['id'] ?>" class="p-2 text-blue-400 hover:bg-blue-400/10 rounded transition" title="Edit">
                                        <i class="ph ph-pencil-simple"></i>
                                    </a>
                                    <form action="/admin/projects/delete/<?= $project['id'] ?>" method="POST" onsubmit="return confirm('Delete this project?');" class="inline">
                                        <input type="hidden" name="csrf" value="<?= Security::e($_SESSION['csrf_token'] ?? '') ?>">
                                        <button type="submit" class="p-2 text-red-400 hover:bg-red-400/10 rounded transition" title="Delete">
                                            <i class="ph ph-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500">
                                No projects found. <a href="/admin/projects/create" class="text-neon hover:underline">Create one</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('trafficChart').getContext('2d');
    
    // گرادینت سبز نئونی
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
    gradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

    const trafficChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartLabels ?? []) ?>,
            datasets: [{
                label: 'Visits',
                data: <?= json_encode($chartValues ?? []) ?>,
                borderColor: '#10b981', // Neon Green
                backgroundColor: gradient,
                borderWidth: 2,
                pointBackgroundColor: '#05050A',
                pointBorderColor: '#10b981',
                pointHoverBackgroundColor: '#10b981',
                pointHoverBorderColor: '#fff',
                fill: true,
                tension: 0.4 // خط منحنی نرم
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(5, 5, 10, 0.9)',
                    titleColor: '#fff',
                    bodyColor: '#10b981',
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1,
                    padding: 10,
                    displayColors: false,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#6b7280', font: { family: 'Outfit' } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#6b7280', font: { family: 'Outfit' } }
                }
            }
        }
    });
</script>