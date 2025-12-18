<?php
use App\Core\Security;
$projectCount = is_array($projects ?? null) ? count($projects) : 0;
$lastUpdated = null;
if (!empty($projects)) {
  $dates = array_map(fn($p) => strtotime((string)$p['updated_at']), $projects);
  $lastUpdated = max($dates);
}
?>
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
  <h1 class="text-2xl font-semibold text-slate-100">Dashboard</h1>
  <a href="/admin/projects/create" class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
    <i class="ph-thin ph-plus"></i>
    New Project
  </a>
</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
  <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm text-slate-400">Total Projects</p>
        <p class="mt-1 text-3xl font-semibold text-slate-100"><?= $projectCount ?></p>
      </div>
      <span class="inline-flex h-10 w-10 items-center justify-center rounded bg-slate-700/60 text-slate-200">
        <i class="ph-thin ph-folders"></i>
      </span>
    </div>
  </div>
  <div class="rounded-lg border border-slate-700 bg-slate-800 p-4">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm text-slate-400">Last Updated</p>
        <p class="mt-1 text-3xl font-semibold text-slate-100">
          <?= $lastUpdated ? date('Y-m-d H:i', $lastUpdated) : '—' ?>
        </p>
      </div>
      <span class="inline-flex h-10 w-10 items-center justify-center rounded bg-slate-700/60 text-slate-200">
        <i class="ph-thin ph-clock"></i>
      </span>
    </div>
  </div>
</div>

<?php if (empty($projects)): ?>
  <div class="mt-8 rounded-lg border border-slate-700 bg-slate-800 p-8 text-center">
    <div class="mx-auto mb-4 h-24 w-24 rounded-full bg-slate-700/50 flex items-center justify-center">
      <i class="ph-thin ph-images text-5xl text-slate-400"></i>
    </div>
    <h2 class="text-xl font-semibold text-slate-100">No projects yet</h2>
    <p class="mt-1 text-slate-400">Get started by creating your first project.</p>
    <a href="/admin/projects/create" class="mt-4 inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
      <i class="ph-thin ph-plus"></i>
      Create First Project
    </a>
  </div>
<?php else: ?>
  <div class="mt-8 overflow-hidden rounded-lg border border-slate-700">
    <table class="min-w-full divide-y divide-slate-700">
      <thead class="bg-slate-800">
        <tr>
          <th class="px-4 py-3 text-left text-sm font-semibold text-slate-300">Thumbnail</th>
          <th class="px-4 py-3 text-left text-sm font-semibold text-slate-300">Title</th>
          <th class="px-4 py-3 text-left text-sm font-semibold text-slate-300">Updated</th>
          <th class="px-4 py-3 text-right text-sm font-semibold text-slate-300">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-800 bg-slate-900/40">
      <?php foreach ($projects as $p): ?>
        <tr>
          <td class="px-4 py-3">
            <?php if (!empty($p['image'])): ?>
              <img src="<?= Security::e($p['image']) ?>" alt="" class="h-12 w-12 rounded object-cover ring-1 ring-slate-700" />
            <?php else: ?>
              <div class="h-12 w-12 rounded bg-slate-700/40 ring-1 ring-slate-700 flex items-center justify-center">
                <i class="ph-thin ph-image text-slate-400"></i>
              </div>
            <?php endif; ?>
          </td>
          <td class="px-4 py-3 align-middle">
            <div class="text-slate-100 font-medium"><?= Security::e($p['title']) ?></div>
            <?php if (!empty($p['description'])): ?>
              <div class="text-slate-400 text-sm line-clamp-1"><?= Security::e($p['description']) ?></div>
            <?php endif; ?>
          </td>
          <td class="px-4 py-3 text-slate-300 text-sm">
            <?= Security::e($p['updated_at']) ?>
          </td>
          <td class="px-4 py-3">
            <div class="flex justify-end gap-2">
              <a href="/admin/projects/edit/<?= (int)$p['id'] ?>" class="inline-flex items-center gap-2 rounded-md border border-slate-700 px-3 py-1.5 text-sm text-slate-200 hover:bg-slate-800">
                <i class="ph-thin ph-pencil-simple"></i> Edit
              </a>
              <form method="post" action="/admin/projects/delete/<?= (int)$p['id'] ?>" onsubmit="return confirm('Delete this project?');">
                <input type="hidden" name="csrf" value="<?= Security::e(Security::csrfToken()) ?>">
                <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-rose-600 px-3 py-1.5 text-sm text-white hover:bg-rose-500">
                  <i class="ph-thin ph-trash"></i> Delete
                </button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
