<?php
require_once '../backend/config/db.php';

try {
    $username = 'giabaoadmin123';
    $password = '123456';
    $email = 'giabaoadmin123@zchillstudio.com';
    $role = 'super_admin';
    
    // Check if exists
    $stmt = $conn->prepare("SELECT id FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo json_encode(["status" => "error", "message" => "Admin account '$username' already exists."]);
        exit();
    }
    
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admins (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $hashed, $role]);
    
    echo json_encode(["status" => "success", "message" => "Admin account '$username' created successfully with password '$password'"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
