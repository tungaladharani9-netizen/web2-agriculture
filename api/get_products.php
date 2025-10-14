<?php
session_start();
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'agrichain';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get all products from all users
    $stmt = $pdo->query("
        SELECT p.*, u.name as farmer_name 
        FROM products p 
        LEFT JOIN users u ON p.user_id = u.id 
        WHERE p.quantity > 0 
        ORDER BY p.created_at DESC
    ");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'products' => $products
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>