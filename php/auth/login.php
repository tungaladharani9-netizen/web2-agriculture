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
if (empty($data['email']) || empty($data['password'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email and password are required']);
    exit;
}

// Basic validation
$email = trim($data['email']);
$password = $data['password'];

// Simulate authentication
// In a real application, you would:
// 1. Check against database
// 2. Verify password: password_verify($password, $hashedPassword)
// 3. Set proper user session

if ($email === 'demo@example.com' && $password === 'password123') {
    $_SESSION['user'] = [
        'id' => 1,
        'name' => 'Demo User',
        'email' => $email
    ];
    
    echo json_encode([
        'success' => true, 
        'message' => 'Login successful!'
    ]);
} else {
    // For demo purposes, accept any valid email and password >= 8 chars
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 8) {
        $_SESSION['user'] = [
            'id' => time(),
            'name' => explode('@', $email)[0],
            'email' => $email
        ];
        
        echo json_encode([
            'success' => true, 
            'message' => 'Login successful!'
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Invalid email or password'
        ]);
    }
}

exit;
?>