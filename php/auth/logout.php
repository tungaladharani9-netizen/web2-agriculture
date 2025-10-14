<?php
session_start();
header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_destroy();

echo json_encode([
    'success' => true, 
    'message' => 'Logged out successfully'
]);

exit;
?>