<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\models\Feedback.php

class Feedback {
    public static function create($db, $name, $email, $rating, $comment) {
        $stmt = $db->prepare("INSERT INTO feedbacks (name, email, rating, comment) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $rating, $comment])) {
            return ["status" => "success", "message" => "Cảm ơn bạn đã gửi ý kiến đóng góp!"];
        }
        return ["status" => "error", "message" => "Gửi ý kiến đóng góp thất bại."];
    }

    public static function getAll($db) {
        $stmt = $db->query("SELECT * FROM feedbacks ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function getPublic($db) {
        $stmt = $db->query("SELECT * FROM feedbacks WHERE is_public = 1 ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function togglePublic($db, $id, $is_public) {
        $stmt = $db->prepare("UPDATE feedbacks SET is_public = ? WHERE id = ?");
        return $stmt->execute([$is_public, $id]);
    }

    public static function delete($db, $id) {
        $stmt = $db->prepare("DELETE FROM feedbacks WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
