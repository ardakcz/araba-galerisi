<?php
declare(strict_types=1);
session_start();
$ayar = require __DIR__ . '/ayarlar.php';
$pdo = new PDO(
    "mysql:host={$ayar['host']};dbname={$ayar['db']};charset=utf8mb4",
    $ayar['user'],
    $ayar['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_kontrol(?string $t): void {
    if (!$t || !hash_equals($_SESSION['csrf'] ?? '', $t)) { http_response_code(403); exit('Geçersiz CSRF token.'); }
}
