<?php
use App\Core\Security;
Security::startSecureSession();
$csrf = Security::csrfToken();
$title = $title ?? 'Admin Dashboard';
?>
<!doctype html>
<html lang="en" class="h-full">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= Security::e($title) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/thin/style.css"/>
</head>
<body class="h-full bg-slate-900 text-slate-100">
  <div class="min-h-full">
    <nav class="bg-slate-800/80 backdrop-blur border-b border-slate-700">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-14 items-center justify-between">
          <div class="flex items-center gap-3">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded bg-indigo-600">
              <i class="ph-thin ph-stack-simple text-xl"></i>
            </span>
            <span class="font-semibold text-slate-100">Admin</span>
          </div>
          <div class="flex items-center gap-2">
            <a href="/admin/projects" class="inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-sm text-slate-200 hover:bg-slate-700">
              <i class="ph-thin ph-gauge"></i> Dashboard
            </a>
            <a href="/" class="inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-sm text-slate-200 hover:bg-slate-700" target="_blank">
              <i class="ph-thin ph-globe"></i> View Site
            </a>
            <form method="post" action="/admin/logout" class="inline" onsubmit="return confirm('Log out?');">
              <input type="hidden" name="csrf" value="<?= Security::e($csrf) ?>">
              <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-rose-600 px-3 py-1.5 text-sm text-white hover:bg-rose-500">
                <i class="ph-thin ph-sign-out"></i> Logout
              </button>
            </form>
          </div>
        </div>
      </div>
    </nav>

    <main class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
      <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="mb-4 rounded-md border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-rose-200">
          <?= Security::e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
        </div>
      <?php endif; ?>
      <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="mb-4 rounded-md border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-emerald-200">
          <?= Security::e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
        </div>
      <?php endif; ?>
      <?php include $content; ?>
    </main>
  </div>
</body>
</html>
