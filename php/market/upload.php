<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
start_session();

if (!isset($_SESSION['user'])) { http_response_code(401); json_out(['ok'=>false,'error'=>'Unauthorized']); }

try {
  // multipart/form-data expected
  $title = trim((string)($_POST['title'] ?? ''));
  $description = trim((string)($_POST['description'] ?? ''));
  $price = (string)($_POST['price'] ?? '');
  $currency = strtoupper(trim((string)($_POST['currency'] ?? 'USD')));
  $quantity = (int)($_POST['quantity'] ?? 1);
  $whatsapp = preg_replace('/[^0-9+]/', '', (string)($_POST['whatsapp'] ?? ''));

  if ($title === '') json_out(['ok'=>false,'error'=>'Title is required']);
  if ($price === '') json_out(['ok'=>false,'error'=>'Price is required']);
  if ($whatsapp === '') json_out(['ok'=>false,'error'=>'WhatsApp number is required']);
  if ($quantity <= 0) $quantity = 1; // Default to 1 if invalid quantity
  $priceCents = (int)round((float)$price * 100);
  if ($priceCents <= 0) json_out(['ok'=>false,'error'=>'Invalid price']);

  $imagePath = null;
  if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['image']['tmp_name'];
    $mime = mime_content_type($tmp) ?: '';
    if (!in_array($mime, ['image/jpeg','image/png','image/webp','image/gif'], true)) json_out(['ok'=>false,'error'=>'Unsupported image type']);
    $ext = match($mime){
      'image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif', default=>'bin'
    };
    $dir = __DIR__ . '/../../uploads';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $name = 'p_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($tmp, $dest)) json_out(['ok'=>false,'error'=>'Failed to store image']);
    $imagePath = 'uploads/' . $name;
  }

  $pdo = db();
  $pdo->exec('CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(160) NOT NULL,
    description TEXT,
    price_cents INT UNSIGNED NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT "USD",
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    whatsapp VARCHAR(32) NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    status ENUM("available","sold") NOT NULL DEFAULT "available",
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
  
  // Add quantity column if it doesn't exist (for existing databases)
  try {
    $pdo->exec('ALTER TABLE products ADD COLUMN quantity INT UNSIGNED NOT NULL DEFAULT 1');
  } catch (PDOException $e) {
    // Column already exists, ignore error
  }

  $stmt = $pdo->prepare('INSERT INTO products (user_id,title,description,price_cents,currency,quantity,whatsapp,image_path) VALUES (?,?,?,?,?,?,?,?)');
  $stmt->execute([$_SESSION['user']['id'],$title,$description,$priceCents,$currency,$quantity,$whatsapp,$imagePath]);

  json_out(['ok'=>true,'id'=>(int)$pdo->lastInsertId()]);
} catch (Throwable $e) {
  json_out(['ok'=>false,'error'=>'Server error: '.$e->getMessage()]);
}


