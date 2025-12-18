<?php
use App\Core\Security;
$title = 'Login';
Security::startSecureSession();
$csrf = Security::csrfToken();
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin:0; background:#f6f7fb; color:#222; }
    .box { max-width:380px; margin:12vh auto; background:#fff; border-radius:10px; box-shadow:0 1px 3px rgba(0,0,0,.08); padding:22px; }
    .field { margin-bottom:12px; }
    .field label { display:block; font-weight:600; margin-bottom:4px; }
    .field input[type=text], .field input[type=password] { width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px; }
    .btn { width:100%; padding:10px 12px; border-radius:6px; border:1px solid #1d4ed8; background:#2563eb; color:#fff; cursor:pointer; }
    .flash { padding:10px; border-radius:6px; margin-bottom:12px; background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
  </style>
</head>
<body>
<div class="box">
  <h2>Admin Login</h2>
  <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="flash"><?= Security::e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
  <?php endif; ?>
  <form method="post" action="/admin/login">
    <input type="hidden" name="csrf" value="<?= Security::e($csrf) ?>">
    <div class="field">
      <label for="username">Username</label>
      <input id="username" name="username" type="text" required>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>
    </div>
    <button class="btn" type="submit">Login</button>
  </form>
</div>
</body>
</html>
