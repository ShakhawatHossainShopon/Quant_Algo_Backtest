<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

const BACKEND_BASE = 'http://127.0.0.1:8001';
$dbPath = dirname(__DIR__) . '/storage/backtest_lab.db';
if (!is_dir(dirname($dbPath))) {
    mkdir(dirname($dbPath), 0775, true);
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec("
    CREATE TABLE IF NOT EXISTS backtest_jobs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        status TEXT NOT NULL DEFAULT 'COMPLETED',
        symbol TEXT NOT NULL,
        timeframe TEXT NOT NULL,
        date_from TEXT NOT NULL,
        date_to TEXT NOT NULL,
        strategy_id TEXT NOT NULL,
        risk_model_id TEXT NOT NULL,
        daily_drawdown_id TEXT NOT NULL,
        position_sizer_id TEXT NOT NULL,
        config_json TEXT NOT NULL,
        result_json TEXT,
        error_message TEXT,
        created_at TEXT NOT NULL,
        completed_at TEXT
    );
");

function json_response(bool $success, $data = null, string $message = 'OK', int $statusCode = 200): void {
    http_response_code($statusCode);
    echo json_encode(['success' => $success, 'data' => $data, 'message' => $message], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function read_json_body(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function call_python_backend(string $path, string $method = 'GET', ?array $payload = null): array {
    $url = BACKEND_BASE . $path;
    $opts = [
        'http' => [
            'method' => $method,
            'header' => "Content-Type: application/json\r\nAccept: application/json\r\n",
            'timeout' => 180,
            'ignore_errors' => true,
        ],
    ];
    if ($payload !== null) {
        $opts['http']['content'] = json_encode($payload, JSON_UNESCAPED_UNICODE);
    }
    $ctx = stream_context_create($opts);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) {
        json_response(false, null, 'Local Python Backtest Engine (127.0.0.1:8001) is not running. Start backend/main.py first.', 503);
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        json_response(false, null, 'Invalid JSON response from Python Backtest Engine.', 502);
    }
    return $decoded;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$reqUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$apiPos = strpos($reqUri, '/api/');
$route = $apiPos !== false ? substr($reqUri, $apiPos + 4) : '/';
$route = '/' . trim($route, '/');

// 1. Proxy Blueprints & MT5 Symbols directly from Local Python Backend
if ($method === 'GET' && $route === '/mt5/symbols') {
    $res = call_python_backend('/mt5/symbols?limit=200');
    json_response((bool)($res['success'] ?? true), $res['data'] ?? $res, $res['message'] ?? 'OK');
}
if ($method === 'GET' && $route === '/strategies') {
    $res = call_python_backend('/api/strategies');
    json_response((bool)($res['success'] ?? true), $res['data'] ?? [], $res['message'] ?? 'OK');
}
if ($method === 'GET' && $route === '/risk-models') {
    $res = call_python_backend('/api/risk-models');
    json_response((bool)($res['success'] ?? true), $res['data'] ?? [], $res['message'] ?? 'OK');
}
if ($method === 'GET' && $route === '/daily-drawdown-models') {
    $res = call_python_backend('/api/daily-drawdown-models');
    json_response((bool)($res['success'] ?? true), $res['data'] ?? [], $res['message'] ?? 'OK');
}
if ($method === 'GET' && $route === '/position-sizers') {
    $res = call_python_backend('/api/position-sizers');
    json_response((bool)($res['success'] ?? true), $res['data'] ?? [], $res['message'] ?? 'OK');
}

// 2. Backtest Jobs (Run Synchronously on Local Python Backend + Store in Local SQLite)
if ($route === '/backtest/jobs' && $method === 'GET') {
    $rows = $pdo->query("SELECT id, status, symbol, timeframe, date_from, date_to, strategy_id, risk_model_id, daily_drawdown_id, position_sizer_id, config_json, result_json, error_message, created_at, completed_at FROM backtest_jobs ORDER BY id DESC LIMIT 100")->fetchAll();
    foreach ($rows as &$r) {
        $cfg = json_decode($r['config_json'] ?: '{}', true) ?: [];
        $res = $r['result_json'] ? (json_decode($r['result_json'], true) ?: null) : null;
        $r['config'] = $cfg;
        $r['result'] = $res;
        $r['summary'] = is_array($res) ? ($res['summary'] ?? null) : null;
        $r['run_name'] = !empty($cfg['run_name']) ? $cfg['run_name'] : ($r['symbol'] . ' · ' . $r['timeframe']);
        unset($r['config_json'], $r['result_json']);
    }
    json_response(true, $rows);
}

if ($route === '/backtest/jobs' && $method === 'POST') {
    $b = read_json_body();
    $pyRes = call_python_backend('/api/backtest/run', 'POST', $b);
    $ok = (bool)($pyRes['success'] ?? false);
    $now = gmdate('Y-m-d\TH:i:s\Z');

    if (!$ok) {
        json_response(false, null, (string)($pyRes['message'] ?? 'Backtest failed'), 400);
    }
    $resultData = $pyRes['data'] ?? $pyRes;
    $stmt = $pdo->prepare("
        INSERT INTO backtest_jobs (status, symbol, timeframe, date_from, date_to, strategy_id, risk_model_id, daily_drawdown_id, position_sizer_id, config_json, result_json, error_message, created_at, completed_at)
        VALUES ('COMPLETED', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, ?, ?)
    ");
    $stmt->execute([
        strtoupper(trim((string)($b['symbol'] ?? 'BTCUSD'))),
        strtoupper(trim((string)($b['timeframe'] ?? 'M5'))),
        (string)($b['date_from'] ?? ''),
        (string)($b['date_to'] ?? ''),
        (string)($b['strategy_id'] ?? 'ema_trend_pullback_atr'),
        (string)($b['risk_model_id'] ?? 'four_step_dynamic_risk_model'),
        (string)($b['daily_drawdown_id'] ?? 'daily_trade_safeguard'),
        (string)($b['position_sizer_id'] ?? 'universal_position_sizer'),
        json_encode($b, JSON_UNESCAPED_UNICODE),
        json_encode($resultData, JSON_UNESCAPED_UNICODE),
        $now,
        $now,
    ]);
    $newId = (int)$pdo->lastInsertId();
    json_response(true, ['id' => $newId, 'status' => 'COMPLETED', 'result' => $resultData], 'Backtest completed');
}

if (preg_match('#^/backtest/jobs/(\d+)$#', $route, $m)) {
    $id = (int)$m[1];
    if ($method === 'GET') {
        $st = $pdo->prepare("SELECT * FROM backtest_jobs WHERE id = ?");
        $st->execute([$id]);
        $row = $st->fetch();
        if (!$row) json_response(false, null, "Backtest job #{$id} not found", 404);
        $row['config'] = json_decode($row['config_json'] ?: '{}', true) ?: [];
        $row['result'] = $row['result_json'] ? (json_decode($row['result_json'], true) ?: null) : null;
        unset($row['config_json'], $row['result_json']);
        json_response(true, $row);
    }
    if ($method === 'DELETE') {
        $st = $pdo->prepare("DELETE FROM backtest_jobs WHERE id = ?");
        $st->execute([$id]);
        json_response(true, ['id' => $id, 'deleted' => true]);
    }
}

json_response(false, null, "Route {$route} not found", 404);
