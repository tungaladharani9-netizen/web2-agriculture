<?php
// api/logout.php
session_start();

// Set JSON header
header('Content-Type: application/json');

// Clear session
$_SESSION = [];
session_destroy();

echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
?>