<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\models\Review.php

class Review {
    public static function create($db, $user_id, $product_id, $rating, $review_text) {
        $stmt = $db->prepare("INSERT INTO reviews (user_id, product_id, rating, review_text) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $product_id, $rating, $review_text])) {
            return ["status" => "success", "message" => "Đánh giá sản phẩm thành công."];
        }
        return ["status" => "error", "message" => "Đánh giá sản phẩm thất bại."];
    }

    public static function getByProduct($db, $product_id) {
        $stmt = $db->prepare("
            SELECT r.*, u.full_name, u.username 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.product_id = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$product_id]);
        return $stmt->fetchAll();
    }

    public static function getAll($db) {
        $stmt = $db->query("
            SELECT r.*, u.username, u.full_name, p.name as product_name, p.slug as product_slug
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            JOIN products p ON r.product_id = p.id
            ORDER BY r.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public static function delete($db, $id) {
        $stmt = $db->prepare("DELETE FROM reviews WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
