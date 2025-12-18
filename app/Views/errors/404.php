<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>404 — Lost in Cyberspace</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root { --c:#7c3aed; --g:#22d3ee; --bg:#05060a; }
    body { background: radial-gradient(800px 400px at 50% -20%, rgba(124,58,237,.08), transparent), var(--bg); }
    .glitch { position: relative; display:inline-block; color:#e5e7eb; font-weight:800; letter-spacing:.06em; }
    .glitch:before, .glitch:after { content: attr(data-text); position:absolute; left:0; top:0; filter: blur(.5px); }
    .glitch:before { color: var(--c); transform: translate(2px, -1px); mix-blend-mode:screen; }
    .glitch:after { color: var(--g); transform: translate(-2px, 1px); mix-blend-mode:screen; }
    .scan:after { content:''; position:absolute; left:0; right:0; top:-100%; height:120%; background: linear-gradient(to bottom, transparent 0%, rgba(124,58,237,.06) 2%, transparent 3%); animation: scan 6s linear infinite; }
    @keyframes scan { 0%{ top:-100%; } 100%{ top:100%; } }
  </style>
</head>
<body class="min-h-screen text-slate-200">
  <div class="scan relative flex min-h-screen flex-col items-center justify-center text-center px-6">
    <div class="mb-4 text-sm uppercase tracking-widest text-fuchsia-400/80">Error 404</div>
    <h1 class="glitch text-4xl sm:text-6xl" data-text="Sector Not Found">Sector Not Found</h1>
    <p class="mt-4 max-w-xl text-slate-400">We've drifted off the grid. The sector you requested cannot be resolved. Check the coordinates or return to base.</p>
    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
      <a href="/" class="rounded-md border border-fuchsia-500/40 bg-fuchsia-600/20 px-5 py-2.5 text-sm font-medium text-fuchsia-200 hover:bg-fuchsia-600/30">Return to Base</a>
      <a href="/admin/login" class="rounded-md border border-cyan-500/40 bg-cyan-600/20 px-5 py-2.5 text-sm font-medium text-cyan-200 hover:bg-cyan-600/30">Admin Login</a>
    </div>
  </div>
</body>
</html>
