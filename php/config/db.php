<?php
declare(strict_types=1);

// Update credentials for your local MySQL server
$DB_HOST = '127.0.0.1';
$DB_PORT = 3306;
$DB_NAME = 'agrichain';
$DB_USER = 'root';
$DB_PASS = '';

function db(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;
  global $DB_HOST,$DB_PORT,$DB_NAME,$DB_USER,$DB_PASS;
  $opts = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ];
  try {
    $dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4";
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $opts);
  } catch (PDOException $e) {
    // If database doesn't exist, create it then reconnect
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
      $dsnNoDb = "mysql:host={$DB_HOST};port={$DB_PORT};charset=utf8mb4";
      $tmp = new PDO($dsnNoDb, $DB_USER, $DB_PASS, $opts);
      $tmp->exec("CREATE DATABASE IF NOT EXISTS `{$DB_NAME}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
      $tmp = null;
      $dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4";
      $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $opts);
    } else {
      throw $e;
    }
  }
  return $pdo;
}

function json_out(array $data): void {
  header('Content-Type: application/json');
  echo json_encode($data);
  exit;
}

function start_session(): void {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
}


