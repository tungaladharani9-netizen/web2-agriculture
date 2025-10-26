<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to upload products']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$host = 'localhost';
$dbname = 'agrichain';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get form data
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $currency = $_POST['currency'] ?? 'USD';
    $quantity = $_POST['quantity'] ?? 1;
    $whatsapp = $_POST['whatsapp'] ?? '';
    $userId = $_SESSION['user']['id'];

    // Validate required fields
    if (empty($title) || empty($price) || empty($whatsapp)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
        exit;
    }

    // Handle image upload
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDirFs = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDirFs)) {
            mkdir($uploadDirFs, 0755, true);
        }

        $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $fileExtension;
        $publicPath = 'uploads/' . $fileName;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDirFs . $fileName)) {
            echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
            exit;
        }
        $imagePath = $publicPath;
    }

    // Insert product into database
    $stmt = $pdo->prepare("INSERT INTO products (user_id, title, description, price, currency, quantity, whatsapp, image, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    
    $stmt->execute([
        $userId,
        $title,
        $description,
        $price,
        $currency,
        $quantity,
        $whatsapp,
        $imagePath
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Product uploaded successfully!'
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>