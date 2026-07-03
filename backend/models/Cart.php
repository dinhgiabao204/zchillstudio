<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\models\Cart.php

class Cart {
    public static function getByUser($db, $user_id) {
        $stmt = $db->prepare("
            SELECT c.*, p.name, p.price, p.sale_price, p.slug,
                   (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public static function add($db, $user_id, $product_id, $quantity, $size, $color) {
        // Check if item already exists in cart with same size and color
        $stmt = $db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND size = ? AND color = ?");
        $stmt->execute([$user_id, $product_id, $size, $color]);
        $existing = $stmt->fetch();

        if ($existing) {
            $new_quantity = $existing['quantity'] + $quantity;
            $stmtUpdate = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            if ($stmtUpdate->execute([$new_quantity, $existing['id']])) {
                return ["status" => "success", "message" => "Cập nhật số lượng giỏ hàng thành công."];
            }
        } else {
            $stmtInsert = $db->prepare("INSERT INTO cart (user_id, product_id, quantity, size, color) VALUES (?, ?, ?, ?, ?)");
            if ($stmtInsert->execute([$user_id, $product_id, $quantity, $size, $color])) {
                return ["status" => "success", "message" => "Thêm vào giỏ hàng thành công."];
            }
        }
        return ["status" => "error", "message" => "Thêm vào giỏ hàng thất bại."];
    }

    public static function update($db, $user_id, $cart_id, $quantity) {
        $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$quantity, $cart_id, $user_id])) {
            return ["status" => "success", "message" => "Cập nhật giỏ hàng thành công."];
        }
        return ["status" => "error", "message" => "Cập nhật giỏ hàng thất bại."];
    }

    public static function remove($db, $user_id, $cart_id) {
        $stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$cart_id, $user_id])) {
            return ["status" => "success", "message" => "Xóa sản phẩm khỏi giỏ hàng thành công."];
        }
        return ["status" => "error", "message" => "Xóa sản phẩm thất bại."];
    }

    public static function clear($db, $user_id) {
        $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
        return $stmt->execute([$user_id]);
    }
}
