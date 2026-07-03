<?php
require_once 'config/db.php';

try {
    $password = 'admin123';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Update admin (id = 1)
    $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
    $stmt->execute([$hashed_password]);
    
    // Update editor (id = 2)
    $stmt2 = $conn->prepare("UPDATE admins SET password = ? WHERE username = 'editor'");
    $stmt2->execute([$hashed_password]);
    
    echo json_encode(["status" => "success", "message" => "Admin passwords reset successfully to 'admin123'"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
