<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
start_session();

if (!isset($_SESSION['user'])) { http_response_code(401); json_out(['ok'=>false,'error'=>'Unauthorized']); }

try {
  $input = json_decode(file_get_contents('php://input'), true) ?? [];
  $id = (int)($input['id'] ?? 0);
  if ($id <= 0) json_out(['ok'=>false,'error'=>'Invalid product']);
  $pdo = db();
  $stmt = $pdo->prepare('UPDATE products SET status="sold" WHERE id=? AND status="available"');
  $stmt->execute([$id]);
  json_out(['ok'=>true]);
} catch (Throwable $e) {
  json_out(['ok'=>false,'error'=>'Server error']);
}




