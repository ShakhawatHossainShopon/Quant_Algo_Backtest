<?php
declare(strict_types=1);

$routeToTab = [
    ''                => 'backtest',
    'backtest'        => 'backtest',
    'strategies'      => 'strategies',
    'risk-models'     => 'risk-models',
    'daily-drawdown'  => 'daily-drawdown',
    'strategy-prompt' => 'strategy-prompt',
];

$rawPage = strtolower(trim((string)($_GET['page'] ?? ''), '/ '));
$activeTab = $routeToTab[$rawPage] ?? 'backtest';

$tabTitles = [
    'backtest'        => 'Backtest Runner',
    'strategies'      => 'Strategies',
    'risk-models'     => 'Risk Models',
    'daily-drawdown'  => 'Daily Drawdown',
    'strategy-prompt' => 'Strategy Prompt',
];
$activeTitle = $tabTitles[$activeTab] ?? 'Backtest Runner';
$navCls = static fn(string $tab): string => $activeTab === $tab ? ' active' : '';
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($activeTitle, ENT_QUOTES, 'UTF-8') ?> — Quant Backtest Lab</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js@1.12.0/src/toastify.min.css" />
  <link rel="stylesheet" href="./assets/style.css?v=41" />
  <style>
    .top-tab-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.42rem 0.85rem;
      border-radius: 0.65rem;
      font-size: 12px;
      font-weight: 600;
      color: #475569;
      border: 1px solid transparent;
      transition: all 0.15s ease;
      white-space: nowrap;
    }
    .top-tab-btn:hover { background: #f1f5f9; color: #0f172a; }
    .top-tab-btn.active {
      background: #0f172a;
      color: #ffffff;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12);
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-indigo-100 selection:text-indigo-900 min-h-screen" data-initial-tab="<?= htmlspecialchars($activeTab, ENT_QUOTES, 'UTF-8') ?>">
  <!-- Compact Sticky Top Navbar (No Sidebar) -->
  <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/90">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
      <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-slate-900 to-indigo-700 text-white flex items-center justify-center font-mono font-extrabold text-xs shadow-sm shrink-0">QB</div>
          <div>
            <div class="text-sm font-extrabold tracking-tight text-slate-900 leading-tight">Quant Backtest Lab</div>
            <div class="text-[10px] font-mono text-slate-500">4-Pillar MT5 Simulator &middot; No Live</div>
          </div>
        </div>
        <span class="sm:hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[10px] font-mono font-semibold text-emerald-700">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>:8001
        </span>
      </div>

      <nav class="flex items-center gap-1 overflow-x-auto pb-0.5 sm:pb-0">
        <button type="button" class="top-tab-btn<?= $navCls('backtest') ?>" data-tab="backtest">Backtest Runner</button>
        <button type="button" class="top-tab-btn<?= $navCls('strategies') ?>" data-tab="strategies">Strategies</button>
        <button type="button" class="top-tab-btn<?= $navCls('risk-models') ?>" data-tab="risk-models">Risk Models</button>
        <button type="button" class="top-tab-btn<?= $navCls('daily-drawdown') ?>" data-tab="daily-drawdown">Daily DD</button>
        <button type="button" class="top-tab-btn<?= $navCls('strategy-prompt') ?>" data-tab="strategy-prompt">Strategy Prompt</button>
      </nav>

      <div class="hidden sm:flex items-center gap-2 text-[11px] font-mono shrink-0">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-semibold">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>127.0.0.1:8001
        </span>
      </div>
    </div>
  </header>

  <!-- Centered Compact Workspace -->
  <main class="max-w-6xl mx-auto px-4 sm:px-6 py-5 space-y-4">
    <?php
      require __DIR__ . '/pages/backtest.php';
      require __DIR__ . '/pages/strategies.php';
      require __DIR__ . '/pages/risk-models.php';
      require __DIR__ . '/pages/daily-drawdown.php';
      require __DIR__ . '/pages/strategy-prompt.php';
    ?>
  </main>

  <div id="toast" class="toast hidden" role="status"></div>
  <script src="https://cdn.jsdelivr.net/npm/toastify-js@1.12.0/src/toastify.min.js"></script>
  <script src="./assets/app.js?v=43"></script>
  <script src="./assets/backtest.js?v=43"></script>
</body>
</html>
