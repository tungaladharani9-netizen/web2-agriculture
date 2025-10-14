<?php
session_start();
header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get raw POST data
$input = file_get_contents('php://input');
$data = [];

// Parse form data
if (!empty($input)) {
    parse_str($input, $data);
} else {
    $data = $_POST;
}

// Validate required fields
$required = ['name', 'email', 'password'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Missing required field: $field"]);
        exit;
    }
}

// Basic validation
$name = trim($data['name']);
$email = trim($data['email']);
$password = $data['password'];

if (strlen($name) < 2) {
    echo json_encode(['success' => false, 'message' => 'Name must be at least 2 characters long']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters long']);
    exit;
}

// Simulate successful registration
// In a real application, you would:
// 1. Hash the password: password_hash($password, PASSWORD_DEFAULT)
// 2. Save to database
// 3. Send confirmation email, etc.

echo json_encode([
    'success' => true, 
    'message' => 'Registration successful! You can now login.'
]);

exit;
?>