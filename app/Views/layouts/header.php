<?php
use App\Core\Security;
$csrf = Security::generateCsrfToken();
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($title) ? Security::e($title) : 'Admin' ?></title>
  <link rel="stylesheet" href="/assets/admin.css">
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin:0; background:#f6f7fb; color:#222; }
    header { background:#1f2937; color:#fff; padding:12px 16px; display:flex; justify-content:space-between; align-items:center; }
    header a { color:#9cc3ff; text-decoration:none; margin-left:12px; }
    .container { max-width:1000px; margin:24px auto; background:#fff; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,.08); padding:20px; }
    table { width:100%; border-collapse:collapse; }
    th, td { text-align:left; padding:10px; border-bottom:1px solid #eee; }
    .btn { display:inline-block; padding:8px 12px; border-radius:6px; text-decoration:none; border:1px solid #d1d5db; background:#fff; color:#111827; }
    .btn.primary { background:#2563eb; color:#fff; border-color:#1d4ed8; }
    .btn.danger { background:#dc2626; border-color:#b91c1c; color:#fff; }
    .btn + .btn { margin-left:8px; }
    form.inline { display:inline; }
    .field { margin-bottom:12px; }
    .field label { display:block; font-weight:600; margin-bottom:4px; }
    .field input[type=text], .field textarea { width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px; }
    .flash { padding:10px; border-radius:6px; margin-bottom:12px; }
    .flash.error { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
    .flash.success { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
  </style>
</head>
<body>
<header>
  <div><strong>Admin Panel</strong></div>
  <nav>
    <a href="/admin/projects">Projects</a>
    <a href="/admin/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
    <form id="logout-form" class="inline" method="post" action="/admin/logout">
      <input type="hidden" name="csrf" value="<?= Security::e($csrf) ?>">
    </form>
  </nav>
</header>
<div class="container">
<?php if (!empty($_SESSION['flash_error'])): ?>
  <div class="flash error"><?= Security::e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['flash_success'])): ?>
  <div class="flash success"><?= Security::e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
<?php endif; ?>
