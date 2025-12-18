<?php
// Installation Wizard - Cyberpunk Terminal Style with Shared Hosting Fallback
// - Keeps CRT/Neon UI exactly the same
// - If writing config.php fails (permissions), continue migrations/admin creation
//   and show manual config copy instructions on the success screen.

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

use App\Core\Security;
Security::startSecureSession();

$lockPath   = __DIR__ . '/../config/installed.lock';
$configPath = __DIR__ . '/../config.php';

// Base path helper for subdirectory deployments
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$base = $scriptDir === '' ? '' : $scriptDir;

// If lock exists -> silent redirect (no leakage)
if (is_file($lockPath)) {
    header('Location: /admin/login');
    exit;
}

// Helpers
function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string { return Security::csrfToken(); }
function verify_csrf(?string $t): bool { return Security::validateCsrf($t); }

function get_pdo(array $db): PDO {
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $db['host'] ?? '127.0.0.1', (int)($db['port'] ?? 3306), $db['name'] ?? ''
    );
    return new PDO($dsn, $db['user'] ?? '', $db['pass'] ?? '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function generate_config_content(array $db): string {
    return sprintf(
        "<?php\ndeclare(strict_types=1);\n\nreturn [\n    'DB_HOST' => '%s',\n    'DB_PORT' => %d,\n    'DB_NAME' => '%s',\n    'DB_USER' => '%s',\n    'DB_PASS' => '%s',\n];\n",
        addslashes($db['host'] ?? '127.0.0.1'),
        (int)($db['port'] ?? 3306),
        addslashes($db['name'] ?? ''),
        addslashes($db['user'] ?? ''),
        addslashes($db['pass'] ?? '')
    );
}

$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$error = null;
$manualConfigNeeded = false;
$generatedConfig = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $postStep = (int)($_POST['step'] ?? 1);

    if (!verify_csrf(isset($_POST['csrf']) && is_string($_POST['csrf']) ? $_POST['csrf'] : null)) {
        $error = 'Invalid session token.';
        $step = $postStep;
    } elseif ($postStep === 1) {
        // Step 1: Test database connection
        $db = [
            'host' => trim((string)($_POST['db_host'] ?? '127.0.0.1')),
            'port' => (int)($_POST['db_port'] ?? 3306),
            'name' => trim((string)($_POST['db_name'] ?? '')),
            'user' => trim((string)($_POST['db_user'] ?? '')),
            'pass' => (string)($_POST['db_pass'] ?? ''),
        ];
        if ($db['name'] === '' || $db['user'] === '') {
            $error = 'Please provide database name and user.';
            $step = 1;
        } else {
            try {
                $pdo = get_pdo($db); // probe
                $_SESSION['installer']['db'] = $db;
                header('Location: ' . $base . '/install.php?step=2');
                exit;
            } catch (Throwable $e) {
                // Keep message generic to avoid leakage
                $error = 'Connection failed. Please verify credentials and privileges.';
                $step = 1;
            }
        }
    } elseif ($postStep === 2) {
        // Step 2: Attempt config write; ALWAYS run migrations and admin creation
        $db = $_SESSION['installer']['db'] ?? null;
        $username = trim((string)($_POST['admin_user'] ?? ''));
        $password = (string)($_POST['admin_pass'] ?? '');
        if (!is_array($db)) {
            $error = 'Missing database credentials from Step 1.';
            $step = 2;
        } elseif ($username === '' || $password === '') {
            $error = 'Please provide admin username and password.';
            $step = 2;
        } else {
            try {
                $pdo = get_pdo($db);

                // A) Attempt automatic config write (may fail on shared hosting)
                $configContent = generate_config_content($db);
                $written = @file_put_contents($configPath, $configContent, LOCK_EX);
                if ($written === false) {
                    $manualConfigNeeded = true; // continue regardless
                    $generatedConfig = $configContent;
                }

                // B) Run migrations (DDL autocommits in MySQL)
                $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
SQL);
                $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS projects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  image_path VARCHAR(255) DEFAULT '',
  slug VARCHAR(255) DEFAULT '',
  tech_stack VARCHAR(255) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX (slug)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
SQL);

                // C) Create admin user (idempotent)
                $stmt = $pdo->prepare('SELECT id FROM admins WHERE username = :u LIMIT 1');
                $stmt->execute([':u' => $username]);
                if (!$stmt->fetch()) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (:u, :p)');
                    $stmt->execute([':u' => $username, ':p' => $hash]);
                }

                // D) Only create lock if config was written successfully
                if (!$manualConfigNeeded) {
                    @file_put_contents($lockPath, (string)time());
                    unset($_SESSION['installer']);
                }

                $step = 3; // Success screen
                // If app is in a subdirectory, normalize the current URL to step=3
                if (!headers_sent()) {
                    $qs = strpos($_SERVER['REQUEST_URI'] ?? '', 'step=3') === false;
                    if ($qs) {
                        $self = ($base ?: '') . '/install.php?step=3';
                        header('Location: ' . $self);
                        exit;
                    }
                }
            } catch (Throwable $e) {
                $error = 'Installation error. Please verify database privileges.';
                $step = 2;
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Installation Wizard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root { --scan:#14ffec; --bg:#0a0f14; }
    body { background: radial-gradient(1200px 600px at 50% -20%, rgba(20,255,236,.05), transparent), var(--bg); }
    .crt { position:relative; }
    .crt:before { content:''; position:absolute; inset:0; background: repeating-linear-gradient(transparent 0 2px, rgba(255,255,255,.02) 2px 4px); pointer-events:none; mix-blend-mode:overlay; }
    .neon { text-shadow: 0 0 8px rgba(20,255,236,.8), 0 0 24px rgba(20,255,236,.4); }
    .panel { border:1px solid rgba(20,255,236,.25); box-shadow: 0 0 0 1px rgba(20,255,236,.08) inset; background: rgba(10,15,20,.6); backdrop-filter: blur(2px); }
    .scanline { position:relative; overflow:hidden; }
    .scanline:after { content:''; position:absolute; top:-100%; left:0; right:0; height:120%; background: linear-gradient(to bottom, transparent 0%, rgba(20,255,236,.07) 2%, transparent 3%); animation: scan 5s linear infinite; }
    @keyframes scan { 0%{ top:-100%; } 100%{ top:100%; } }
    .caret:after { content:'_'; animation: blink 1.2s steps(1) infinite; }
    @keyframes blink { 50% { opacity: 0; } }
  </style>
</head>
<body class="min-h-screen text-[13px] text-emerald-200 crt">
  <div class="mx-auto max-w-3xl px-4 py-10">
    <div class="mb-8 text-center">
      <div class="mx-auto inline-flex items-center gap-3">
        <svg width="28" height="28" viewBox="0 0 24 24" class="text-teal-400"><path fill="currentColor" d="M12 2L2 7l10 5l10-5zm10 7l-10 5l-10-5v8l10 5l10-5z"/></svg>
        <h1 class="neon text-2xl font-semibold tracking-wide text-teal-300">System Installer</h1>
      </div>
      <p class="mt-2 text-emerald-300/70">status: <span class="text-teal-400">awaiting_input</span><span class="caret"></span></p>
    </div>

    <?php if ($error): ?>
      <div class="panel mb-6 rounded border border-rose-500/30 bg-rose-900/10 p-4 text-rose-200">
        <div class="flex items-center gap-2">
          <svg width="18" height="18" viewBox="0 0 24 24" class="text-rose-400"><path fill="currentColor" d="M11 15h2v2h-2zm0-8h2v6h-2z"/></svg>
          <span><?= h($error) ?></span>
        </div>
      </div>
    <?php endif; ?>

    <div class="panel scanline rounded p-5">
      <div class="mb-4 flex items-center justify-between">
        <div class="flex items-center gap-2 text-emerald-300">
          <span class="inline-flex h-2 w-2 animate-pulse rounded-full bg-teal-400"></span>
          <span>step <?= (int)($step <= 2 ? $step : 2) ?> of 2</span>
        </div>
        <div class="text-emerald-300/70">mode: secure_bootstrap</div>
      </div>

      <?php if ($step === 1): ?>
        <form method="post" class="space-y-4">
          <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="step" value="1">

          <div>
            <label class="mb-1 block text-emerald-300">DB Host</label>
            <input name="db_host" type="text" value="<?= h($_POST['db_host'] ?? '127.0.0.1') ?>" class="w-full rounded border border-teal-500/30 bg-black/40 px-3 py-2 text-emerald-100 outline-none focus:border-teal-400" placeholder="127.0.0.1" />
          </div>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label class="mb-1 block text-emerald-300">DB Name</label>
              <input name="db_name" type="text" value="<?= h($_POST['db_name'] ?? '') ?>" class="w-full rounded border border-teal-500/30 bg-black/40 px-3 py-2 text-emerald-100 outline-none focus:border-teal-400" placeholder="portfolio" />
            </div>
            <div>
              <label class="mb-1 block text-emerald-300">DB Port</label>
              <input name="db_port" type="number" value="<?= h((string)($_POST['db_port'] ?? '3306')) ?>" class="w-full rounded border border-teal-500/30 bg-black/40 px-3 py-2 text-emerald-100 outline-none focus:border-teal-400" />
            </div>
          </div>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label class="mb-1 block text-emerald-300">DB User</label>
              <input name="db_user" type="text" value="<?= h($_POST['db_user'] ?? '') ?>" class="w-full rounded border border-teal-500/30 bg-black/40 px-3 py-2 text-emerald-100 outline-none focus:border-teal-400" />
            </div>
            <div>
              <label class="mb-1 block text-emerald-300">DB Pass</label>
              <input name="db_pass" type="password" value="<?= h($_POST['db_pass'] ?? '') ?>" class="w-full rounded border border-teal-500/30 bg-black/40 px-3 py-2 text-emerald-100 outline-none focus:border-teal-400" />
            </div>
          </div>

          <div class="mt-6 flex justify-end">
            <button type="submit" class="rounded border border-teal-500/40 bg-teal-500/20 px-4 py-2 text-teal-200 hover:bg-teal-500/30">Connect ▶</button>
          </div>
        </form>

      <?php elseif ($step === 2): ?>
        <form method="post" class="space-y-4">
          <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="step" value="2">
          <div>
            <label class="mb-1 block text-emerald-300">Admin Username</label>
            <input name="admin_user" type="text" value="<?= h($_POST['admin_user'] ?? '') ?>" class="w-full rounded border border-teal-500/30 bg-black/40 px-3 py-2 text-emerald-100 outline-none focus:border-teal-400" />
          </div>
          <div>
            <label class="mb-1 block text-emerald-300">Admin Password</label>
            <input name="admin_pass" type="password" class="w-full rounded border border-teal-500/30 bg-black/40 px-3 py-2 text-emerald-100 outline-none focus:border-teal-400" />
          </div>
          <div class="mt-6 flex justify-between text-emerald-300/80">
            <span>actions: write_config, migrate, create_admin<?= $manualConfigNeeded ? ', manual_fallback' : '' ?></span>
            <button type="submit" class="rounded border border-teal-500/40 bg-teal-500/20 px-4 py-2 text-teal-200 hover:bg-teal-500/30">Initialize ▶</button>
          </div>
        </form>
      <?php elseif ($step === 3): ?>
        <div class="space-y-4">
          <div class="neon text-center text-xl font-semibold text-teal-300">Installation Complete</div>
          <?php if ($manualConfigNeeded): ?>
            <div class="rounded border border-amber-500/40 bg-amber-500/10 p-4 text-amber-100">
              <div class="mb-2 font-semibold">⚠️ Manual Action Required</div>
              <p class="mb-2 text-sm">The system could not create <span class="font-mono">config.php</span> automatically. Please create a file named <span class="font-mono">config.php</span> in the root folder and paste this code:</p>
              <textarea class="mt-2 h-44 w-full rounded border border-amber-400/40 bg-black/50 p-2 font-mono text-xs text-emerald-300" readonly><?= h($generatedConfig) ?></textarea>
            </div>
          <?php endif; ?>
          <div class="flex items-center justify-between">
            <div class="text-emerald-300/80">status: ready • database migrated • admin created</div>
            <a href="/admin/login" class="rounded border border-teal-500/40 bg-teal-500/20 px-4 py-2 text-teal-200 hover:bg-teal-500/30">Proceed to Login ▶</a>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <div class="mt-6 text-center text-emerald-300/50">
      <span>security: hardened_session • csrf_protected • minimal_error_leakage</span>
    </div>
  </div>
</body>
</html>
