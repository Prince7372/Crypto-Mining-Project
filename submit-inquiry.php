<?php
header('Content-Type: application/json');
require_once 'config/database.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $phone = $conn->real_escape_string($_POST['phone'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $productId = (int)($_POST['product_id'] ?? 0);
    $productName = $conn->real_escape_string($_POST['product_name'] ?? '');
    
    if ($name && $phone) {
        $message = $productName ? "Inquiry for: $productName" : "General Inquiry";
        
        $stmt = $conn->prepare("INSERT INTO enquiries (product_id, name, email, phone, message, status) VALUES (?, ?, ?, ?, ?, 'new')");
        $pid = $productId > 0 ? $productId : null;
        $stmt->bind_param("issss", $pid, $name, $email, $phone, $message);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Inquiry submitted successfully!';
        } else {
            $response['message'] = 'Database error. Please try again.';
        }
    } else {
        $response['message'] = 'Name and phone number are required.';
    }
} else {
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
