<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit;
}

require_once '../config/database.php';

$password = $_POST['password'] ?? '';

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password too short']);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$adminId = $_SESSION['admin_id'];

$stmt = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
$stmt->bind_param("si", $hashedPassword, $adminId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Password updated successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update password']);
}
