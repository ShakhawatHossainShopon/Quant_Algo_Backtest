<?php
declare(strict_types=1);

$routeToTab = [
    ''               => 'backtest',
    'backtest'       => 'backtest',
    'strategies'     => 'strategies',
    'risk-models'    => 'risk-models',
    'daily-drawdown' => 'daily-drawdown',
];

$rawPage = strtolower(trim((string)($_GET['page'] ?? ''), '/ '));
$activeTab = $routeToTab[$rawPage] ?? 'backtest';

$tabTitles = [
    'backtest'       => 'Backtest Engine',
    'strategies'     => 'Strategies (Blueprints)',
    'risk-models'    => 'Risk Models (Blueprints)',
    'daily-drawdown' => 'Daily Drawdown (Blueprints)',
];
$activeTitle = $tabTitles[$activeTab] ?? 'Backtest Engine';
$navCls = static fn(string $tab): string => $activeTab === $tab ? ' active' : '';
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($activeTitle, ENT_QUOTES, 'UTF-8') ?> — Quant Algo Backtest Lab</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js@1.12.0/src/toastify.min.css" />
  <link rel="stylesheet" href="./assets/style.css?v=39" />
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-indigo-100 selection:text-indigo-900" data-initial-tab="<?= htmlspecialchars($activeTab, ENT_QUOTES, 'UTF-8') ?>">
  <!-- Desktop Fixed Sidebar -->
  <aside class="desktop-sidebar fixed inset-y-0 left-0 w-64 flex-col bg-white border-r border-slate-200/90 z-30 shadow-[1px_0_0_rgba(15,23,42,0.03)]">
    <div class="px-5 py-4 border-b border-slate-200/80">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center font-mono font-extrabold text-sm shadow-sm shrink-0">QB</div>
        <div class="min-w-0">
          <div class="text-[14px] font-extrabold tracking-tight text-slate-900 truncate">QUANT BACKTEST</div>
          <div class="text-[11px] font-mono font-medium text-emerald-600 truncate">Local Lab &middot; No Live</div>
        </div>
      </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
      <div>
        <div class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-400">Backtest Engine</div>
        <div class="space-y-1">
          <button type="button" class="tw-nav-item<?= $navCls('backtest') ?> w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent text-left" data-tab="backtest">
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
            <span>Backtest Runner</span>
          </button>
        </div>
      </div>

      <div>
        <div class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-400">4-Pillar Blueprints</div>
        <div class="space-y-1">
          <button type="button" class="tw-nav-item<?= $navCls('strategies') ?> w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent text-left" data-tab="strategies">
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" /></svg>
            <span>Strategies</span>
          </button>
          <button type="button" class="tw-nav-item<?= $navCls('risk-models') ?> w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent text-left" data-tab="risk-models">
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
            <span>Risk Models</span>
          </button>
          <button type="button" class="tw-nav-item<?= $navCls('daily-drawdown') ?> w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent text-left" data-tab="daily-drawdown">
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286zm0 13.036h.008v.008H12v-.008z" /></svg>
            <span>Daily Drawdown</span>
          </button>
        </div>
      </div>
    </nav>
  </aside>

  <!-- Main Workspace -->
  <div class="app-main-wrap min-h-screen flex flex-col">
    <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-3">
      <div class="flex items-center gap-2 text-xs text-slate-500">
        <span class="font-semibold text-slate-400">Backtest Lab</span>
        <span>/</span>
        <span id="workspace-page-title" class="font-bold text-slate-900"><?= htmlspecialchars($activeTitle, ENT_QUOTES, 'UTF-8') ?></span>
      </div>
      <div class="flex items-center gap-2 text-xs font-mono">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-semibold">
          <span class="w-2 h-2 rounded-full bg-emerald-500"></span>Localhost (127.0.0.1:8001)
        </span>
      </div>
    </header>

    <main class="flex-1 w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-5 space-y-5">
      <?php
        require __DIR__ . '/pages/backtest.php';
        require __DIR__ . '/pages/strategies.php';
        require __DIR__ . '/pages/risk-models.php';
        require __DIR__ . '/pages/daily-drawdown.php';
      ?>
    </main>
  </div>

  <!-- Mobile Bottom Nav -->
  <nav class="mobile-bottom-nav fixed bottom-0 inset-x-0 bg-white border-t border-slate-200 z-30 flex items-center justify-around py-2 text-[11px] font-semibold">
    <button type="button" class="mob-nav-btn<?= $navCls('backtest') ?> px-3 py-1.5 rounded-lg" data-tab="backtest">Backtest</button>
    <button type="button" class="mob-nav-btn<?= $navCls('strategies') ?> px-3 py-1.5 rounded-lg" data-tab="strategies">Strategies</button>
    <button type="button" class="mob-nav-btn<?= $navCls('risk-models') ?> px-3 py-1.5 rounded-lg" data-tab="risk-models">Risk</button>
    <button type="button" class="mob-nav-btn<?= $navCls('daily-drawdown') ?> px-3 py-1.5 rounded-lg" data-tab="daily-drawdown">Daily DD</button>
  </nav>

  <div id="toast" class="toast hidden" role="status"></div>
  <script src="https://cdn.jsdelivr.net/npm/toastify-js@1.12.0/src/toastify.min.js"></script>
  <script src="./assets/app.js?v=40"></script>
  <script src="./assets/backtest.js?v=40"></script>
</body>
</html>
