<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\models\Contact.php

class Contact {
    public static function create($db, $name, $email, $phone, $subject, $message) {
        $stmt = $db->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $phone, $subject, $message])) {
            return ["status" => "success", "message" => "Gửi tin nhắn liên hệ thành công. Chúng tôi sẽ phản hồi sớm."];
        }
        return ["status" => "error", "message" => "Gửi tin nhắn liên hệ thất bại."];
    }

    public static function getAll($db) {
        $stmt = $db->query("SELECT * FROM contacts ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function updateStatus($db, $id, $status) {
        $stmt = $db->prepare("UPDATE contacts SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public static function delete($db, $id) {
        $stmt = $db->prepare("DELETE FROM contacts WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
