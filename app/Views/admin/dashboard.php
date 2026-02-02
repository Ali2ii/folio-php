<?php
// اضافه کردن کلاس Security برای جلوگیری از ارور
use App\Core\Security;
use App\Core\App;
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="content-card p-6 flex items-center justify-between">
        <div>
            <p class="text-gray-400 text-xs font-mono uppercase">Total Visits</p>
            <h3 class="text-3xl font-bold text-white mt-1"><?= number_format($stats['total_visits'] ?? 0) ?></h3>
        </div>
        <div class="w-12 h-12 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400">
            <i class="ph ph-chart-line-up text-2xl"></i>
        </div>
    </div>

    <div class="content-card p-6 flex items-center justify-between">
        <div>
            <p class="text-gray-400 text-xs font-mono uppercase">Unique Visitors</p>
            <h3 class="text-3xl font-bold text-white mt-1"><?= number_format($stats['unique_visitors'] ?? 0) ?></h3>
        </div>
        <div class="w-12 h-12 rounded-full bg-purple-500/10 flex items-center justify-center text-purple-400">
            <i class="ph ph-users text-2xl"></i>
        </div>
    </div>

    <div class="content-card p-6 flex items-center justify-between relative overflow-hidden">
        <div class="absolute inset-0 bg-green-500/5 animate-pulse"></div>
        <div class="relative z-10">
            <p class="text-green-400 text-xs font-mono uppercase flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-ping"></span>
                Live Now
            </p>
            <h3 class="text-3xl font-bold text-white mt-1"><?= number_format($stats['online_users'] ?? 0) ?></h3>
        </div>
        <div class="relative z-10 w-12 h-12 rounded-full bg-green-500/10 flex items-center justify-center text-green-400">
            <i class="ph ph-broadcast text-2xl"></i>
        </div>
    </div>

    <div class="content-card p-6 flex items-center justify-between">
        <div>
            <p class="text-gray-400 text-xs font-mono uppercase">Today</p>
            <h3 class="text-3xl font-bold text-white mt-1"><?= number_format($stats['today_visits'] ?? 0) ?></h3>
        </div>
        <div class="w-12 h-12 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-400">
            <i class="ph ph-sun text-2xl"></i>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 content-card p-6">
        <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
            <i class="ph ph-trend-up text-neon"></i> Traffic Overview
        </h3>
        <div class="h-[300px]">
            <canvas id="trafficChart"></canvas>
        </div>
    </div>

    <div class="content-card p-6">
        <h3 class="text-lg font-bold text-white mb-6">Top Pages</h3>
        <div class="space-y-4">
            <?php if (!empty($topPages)): ?>
                <?php foreach ($topPages as $page):
                    // تعیین آدرس نهایی با بررسی هر دو حالت ممکن
                    $finalUrl = $page['page_url'] ?? ($page['url'] ?? '/');
                    // اطمینان از اینکه خالی نیست
                    if (empty($finalUrl)) $finalUrl = '/';
                ?>
                    <div class="group">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-300 truncate w-3/4" title="<?= htmlspecialchars($finalUrl) ?>">
                                <?php
                                // استخراج مسیر از URL (مثلاً /project/test به جای http://domain/project/test)
                                $path = parse_url($finalUrl, PHP_URL_PATH);
                                echo htmlspecialchars($path ?: $finalUrl);
                                ?>
                            </span>
                            <span class="text-neon font-mono"><?= $page['visit_count'] ?></span>
                        </div>
                        <div class="h-1.5 bg-black/40 rounded-full overflow-hidden">
                            <?php
                            $max = isset($topPages[0]['visit_count']) ? $topPages[0]['visit_count'] : 1;
                            $percent = ($page['visit_count'] / max(1, $max)) * 100;
                            ?>
                            <div class="h-full bg-gradient-to-r from-blue-500 to-neon w-[<?= $percent ?>%]"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-sm text-gray-500">No data yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="mb-8 content-card overflow-hidden">
    <div class="p-6 border-b border-white/5 flex justify-between items-center">
        <h3 class="text-lg font-bold text-white">Recent Visitors</h3>
        <a href="/admin/visitors" class="text-xs font-mono text-neon hover:text-white border border-neon/30 hover:bg-neon/10 px-3 py-1.5 rounded transition">
            VIEW ALL LIVE
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-400">
            <thead class="text-xs text-gray-500 uppercase bg-black/20">
                <tr>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">User</th>
                    <th class="px-6 py-4">Page</th>
                    <th class="px-6 py-4">Time</th>
                    <th class="px-6 py-4 text-right">Details</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <?php if (!empty($recentVisitors)): ?>
                    <?php foreach ($recentVisitors as $v):
                        $isOnline = ($v['is_online'] ?? 0) == 1;
                    ?>
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-6 py-4">
                                <?php if ($isOnline): ?>
                                    <div class="flex items-center gap-2 text-green-400 text-xs font-bold">
                                        <span class="relative flex h-2.5 w-2.5">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                                        </span>
                                        Online
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-gray-600">
                                        <?= date('H:i', strtotime($v['last_seen'])) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 font-mono text-white">
                                <?= substr($v['visitor_uuid'], 0, 6) ?>...
                            </td>
                            <td class="px-6 py-4 truncate max-w-[150px]">
                                <?= parse_url($v['page_url'], PHP_URL_PATH) ?: '/' ?>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <?= time_elapsed_string($v['created_at']) ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="/admin/visitor/<?= $v['visitor_uuid'] ?>" class="text-gray-500 hover:text-neon">
                                    <i class="ph ph-caret-right text-lg"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No visitors yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="content-card overflow-hidden">
    <div class="p-6 border-b border-white/5 flex justify-between items-center">
        <h3 class="text-lg font-bold text-white flex items-center gap-2">
            <i class="ph ph-folder-open text-purple-400"></i> Projects Management
        </h3>
        <a href="/admin/projects/create" class="text-xs bg-neon text-black px-4 py-2 rounded-lg font-bold hover:shadow-[0_0_15px_rgba(168,85,247,0.4)] transition">
            + New Project
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-xs text-gray-400 bg-black/20 border-b border-white/10 uppercase font-mono">
                    <th class="py-3 px-6">Project</th>
                    <th class="py-3 px-6">Slug (page_url)</th>
                    <th class="py-3 px-6 text-center">Date</th>
                    <th class="py-3 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <?php if (!empty($projects)): ?>
                    <?php foreach ($projects as $project):
                        $viewLink = '/project/' . ($project['slug'] ?: $project['id']);
                        $img = !empty($project['image_path']) ? $project['image_path'] : ($project['image'] ?? '');
                    ?>
                        <tr class="hover:bg-white/5 transition group">
                            <td class="py-3 px-6">
                                <div class="flex items-center gap-3">
                                    <?php if (!empty($img)): ?>
                                        <img src="<?= Security::e($img) ?>" class="w-10 h-10 rounded object-cover border border-white/10">
                                    <?php else: ?>
                                        <div class="w-10 h-10 rounded bg-white/10 flex items-center justify-center text-gray-500">
                                            <i class="ph ph-image text-xl"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span class="font-bold text-white group-hover:text-neon transition"><?= Security::e($project['title']) ?></span>
                                </div>
                            </td>
                            <td class="py-3 px-6 text-sm text-gray-400 font-mono">
                                /<?= Security::e($project['slug'] ?: $project['id']) ?>
                            </td>
                            <td class="py-3 px-6 text-center text-xs text-gray-500">
                                <?= date('M d, Y', strtotime($project['created_at'])) ?>
                            </td>
                            <td class="py-3 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="<?= $viewLink ?>" target="_blank" class="p-2 text-gray-400 hover:text-white hover:bg-white/10 rounded transition" title="View">
                                        <i class="ph ph-eye"></i>
                                    </a>
                                    <a href="/admin/projects/edit/<?= $project['id'] ?>" class="p-2 text-blue-400 hover:bg-blue-400/10 rounded transition" title="Edit">
                                        <i class="ph ph-pencil-simple"></i>
                                    </a>
                                    <form action="/admin/projects/delete/<?= $project['id'] ?>" method="POST" onsubmit="return confirm('Delete this project?');" class="inline">
                                        <input type="hidden" name="csrf" value="<?= Security::generateCsrfToken() ?>">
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('trafficChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartLabels ?? []) ?>,
            datasets: [{
                label: 'Visitors',
                data: <?= json_encode($chartValues ?? []) ?>,
                borderColor: '#A855F7',
                backgroundColor: 'rgba(168, 85, 247, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#05050A',
                pointBorderColor: '#A855F7',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    },
                    ticks: {
                        color: '#64748b'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#64748b'
                    }
                }
            }
        }
    });
</script>

<?php
// تابع کمکی اصلاح شده برای نمایش زمان نسبی (سازگار با PHP 8.2+)
function time_elapsed_string($datetime, $full = false)
{
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    // محاسبه هفته به صورت جداگانه (چون DateInterval خاصیت w ندارد)
    $weeks = floor($diff->d / 7);
    $days = $diff->d - ($weeks * 7);

    // تعریف مقادیر
    $string = [
        'y' => ['val' => $diff->y, 'unit' => 'year'],
        'm' => ['val' => $diff->m, 'unit' => 'month'],
        'w' => ['val' => $weeks,   'unit' => 'week'],
        'd' => ['val' => $days,    'unit' => 'day'],
        'h' => ['val' => $diff->h, 'unit' => 'hour'],
        'i' => ['val' => $diff->i, 'unit' => 'min'],
        's' => ['val' => $diff->s, 'unit' => 'sec'],
    ];

    $result = [];
    foreach ($string as $k => $v) {
        if ($v['val'] > 0) {
            $result[] = $v['val'] . ' ' . $v['unit'] . ($v['val'] > 1 ? 's' : '');
        }
    }

    if (!$full) $result = array_slice($result, 0, 1);
    return $result ? implode(', ', $result) . ' ago' : 'just now';
}
?>