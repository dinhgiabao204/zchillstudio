<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\models\Admin.php

class Admin {
    public static function login($db, $username_or_email, $password) {
        $stmt = $db->prepare("SELECT * FROM admins WHERE username = ? OR email = ?");
        $stmt->execute([$username_or_email, $username_or_email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            unset($admin['password']);
            return ["status" => "success", "admin" => $admin];
        }
        return ["status" => "error", "message" => "Tài khoản hoặc mật khẩu Admin không chính xác."];
    }

    public static function getAll($db) {
        $stmt = $db->query("SELECT id, username, email, role, created_at FROM admins ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function create($db, $username, $email, $password, $role = 'admin') {
        $stmtCheck = $db->prepare("SELECT id FROM admins WHERE username = ? OR email = ?");
        $stmtCheck->execute([$username, $email]);
        if ($stmtCheck->fetch()) {
            return ["status" => "error", "message" => "Tên đăng nhập hoặc email Admin đã tồn tại."];
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO admins (username, email, password, role) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$username, $email, $hashed_password, $role])) {
            return ["status" => "success", "message" => "Tạo tài khoản Admin thành công."];
        }
        return ["status" => "error", "message" => "Lỗi tạo tài khoản Admin."];
    }

    public static function update($db, $id, $username, $email, $password = null, $role = 'admin') {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE admins SET username = ?, email = ?, password = ?, role = ? WHERE id = ?");
            $result = $stmt->execute([$username, $email, $hashed_password, $role, $id]);
        } else {
            $stmt = $db->prepare("UPDATE admins SET username = ?, email = ?, role = ? WHERE id = ?");
            $result = $stmt->execute([$username, $email, $role, $id]);
        }

        if ($result) {
            return ["status" => "success", "message" => "Cập nhật tài khoản Admin thành công."];
        }
        return ["status" => "error", "message" => "Cập nhật tài khoản Admin thất bại."];
    }

    public static function delete($db, $id) {
        $stmt = $db->prepare("DELETE FROM admins WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
