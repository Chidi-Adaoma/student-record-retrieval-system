<?php
header('Content-Type: application/json');
require_once 'config.php'; 

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === ADMIN_USERNAME && password_verify($password, ADMIN_PASSWORD_HASH)) {
        // Login Successful
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        $response['success'] = true;
        $response['message'] = "Login successful. Redirecting...";
    } else {
        $response['message'] = "Invalid username or password.";
    }
} else {
    $response['message'] = "Invalid request method.";
}

echo json_encode($response);
?>