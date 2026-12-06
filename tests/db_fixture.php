<?php
// CLI-only bridge used by HTTP regression tests, never a web endpoint.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$dsn = getenv('DB_DSN') ?: '';
if (!preg_match('/dbname=(tuyensinh10_test_[a-z0-9_]+)(?:;|$)/D', $dsn, $matches)) {
    fwrite(STDERR, "Use a disposable tuyensinh10_test_* database.\n"); exit(1);
}
$request = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
$server = new PDO(preg_replace('/dbname=[^;]+;?/', '', $dsn), getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$server->exec('CREATE DATABASE IF NOT EXISTS `' . $matches[1] . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$db = new PDO($dsn, getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
if ($request['op'] === 'init') {
    $sql = str_replace('`tuyensinh10`', '`' . $matches[1] . '`', file_get_contents(dirname(__DIR__) . '/database/tuyensinh10_xampp.sql'));
    $db->exec($sql);
    if (!empty($request['sql'])) $db->exec($request['sql']);
    echo json_encode(['database' => $matches[1]], JSON_UNESCAPED_UNICODE);
} elseif ($request['op'] === 'sql') {
    $stmt = $db->prepare($request['sql']); $stmt->execute($request['params'] ?? []);
    echo json_encode(['rows' => $stmt->columnCount() ? $stmt->fetchAll() : [], 'changed' => $stmt->rowCount()], JSON_UNESCAPED_UNICODE);
} elseif ($request['op'] === 'snapshot') {
    $tables = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $snapshot = [];
    foreach ($tables as $table) $snapshot[$table] = $db->query('SELECT * FROM `' . $table . '`')->fetchAll();
    echo json_encode($snapshot, JSON_UNESCAPED_UNICODE);
} elseif ($request['op'] === 'verify') {
    echo json_encode(['valid' => password_verify($request['password'], $request['hash'])]);
}
