<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\models\User.php

class User {
    public static function register($db, $username, $email, $password, $full_name, $phone, $address) {
        // Check if username or email exists
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            return ["status" => "error", "message" => "Tên đăng nhập hoặc Email đã tồn tại."];
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (username, email, password, full_name, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$username, $email, $hashed_password, $full_name, $phone, $address])) {
            return ["status" => "success", "message" => "Đăng ký tài khoản thành công."];
        }
        return ["status" => "error", "message" => "Lỗi đăng ký tài khoản."];
    }

    public static function login($db, $username_or_email, $password) {
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username_or_email, $username_or_email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']); // Don't return password hash
            return ["status" => "success", "user" => $user];
        }
        return ["status" => "error", "message" => "Tài khoản hoặc mật khẩu không chính xác."];
    }

    public static function getById($db, $id) {
        $stmt = $db->prepare("SELECT id, username, email, full_name, phone, address, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function updateProfile($db, $id, $full_name, $phone, $address) {
        $stmt = $db->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?");
        if ($stmt->execute([$full_name, $phone, $address, $id])) {
            return ["status" => "success", "message" => "Cập nhật thông tin thành công."];
        }
        return ["status" => "error", "message" => "Cập nhật thông tin thất bại."];
    }

    public static function getAll($db) {
        $stmt = $db->query("SELECT id, username, email, full_name, phone, address, created_at FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function delete($db, $id) {
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
