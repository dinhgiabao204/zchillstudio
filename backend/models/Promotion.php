<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\models\Promotion.php

class Promotion {
    public static function getByCode($db, $code) {
        $stmt = $db->prepare("SELECT * FROM promotions WHERE code = ? AND is_active = 1 AND end_date >= NOW()");
        $stmt->execute([$code]);
        $promo = $stmt->fetch();
        if ($promo) {
            return ["status" => "success", "promotion" => $promo];
        }
        return ["status" => "error", "message" => "Mã giảm giá không hợp lệ hoặc đã hết hạn."];
    }

    public static function getAll($db) {
        $stmt = $db->query("SELECT * FROM promotions ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function create($db, $code, $discount_type, $discount_value, $min_order_value, $end_date, $is_active) {
        $stmt = $db->prepare("INSERT INTO promotions (code, discount_type, discount_value, min_order_value, end_date, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$code, $discount_type, $discount_value, $min_order_value, $end_date, $is_active]);
    }

    public static function update($db, $id, $code, $discount_type, $discount_value, $min_order_value, $end_date, $is_active) {
        $stmt = $db->prepare("UPDATE promotions SET code = ?, discount_type = ?, discount_value = ?, min_order_value = ?, end_date = ?, is_active = ? WHERE id = ?");
        return $stmt->execute([$code, $discount_type, $discount_value, $min_order_value, $end_date, $is_active, $id]);
    }

    public static function delete($db, $id) {
        $stmt = $db->prepare("DELETE FROM promotions WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
