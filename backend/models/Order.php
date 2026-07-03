<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\models\Order.php

class Order {
    public static function create($db, $user_id, $full_name, $email, $phone, $address, $payment_method, $items, $voucher_code = null, $discount_amount = 0.00) {
        try {
            $db->beginTransaction();

            // Calculate total amount
            $total_amount = 0.00;
            foreach ($items as $item) {
                $total_amount += $item['price'] * $item['quantity'];
            }
            $final_amount = $total_amount - $discount_amount;
            if ($final_amount < 0) $final_amount = 0.00;

            // Generate unique order code
            $order_code = "ZC" . strtoupper(uniqid());

            // Insert into orders table
            $stmt = $db->prepare("
                INSERT INTO orders (user_id, order_code, full_name, email, phone, shipping_address, payment_method, payment_status, order_status, total_amount, discount_amount, final_amount, voucher_code)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', 'pending', ?, ?, ?, ?)
            ");
            $stmt->execute([
                $user_id, $order_code, $full_name, $email, $phone, $address, $payment_method,
                $total_amount, $discount_amount, $final_amount, $voucher_code
            ]);
            $order_id = $db->lastInsertId();

            // Insert items & update product stock
            $stmtItem = $db->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price, size, color)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmtStock = $db->prepare("
                UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?
            ");

            foreach ($items as $item) {
                // Insert item
                $stmtItem->execute([
                    $order_id, $item['product_id'], $item['quantity'], $item['price'], $item['size'], $item['color']
                ]);

                // Update stock
                $stmtStock->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
                if ($stmtStock->rowCount() == 0) {
                    throw new Exception("Sản phẩm ID " . $item['product_id'] . " đã hết hàng hoặc không đủ số lượng.");
                }
            }

            // Clear cart if user is logged in
            if ($user_id !== null) {
                $stmtClearCart = $db->prepare("DELETE FROM cart WHERE user_id = ?");
                $stmtClearCart->execute([$user_id]);
            }

            $db->commit();
            return ["status" => "success", "message" => "Đặt hàng thành công.", "order_code" => $order_code];
        } catch (Exception $e) {
            $db->rollBack();
            return ["status" => "error", "message" => $e->getMessage()];
        }
    }

    public static function getHistory($db, $user_id) {
        $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public static function getById($db, $id) {
        $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if (!$order) return null;

        // Fetch items
        $stmtItems = $db->prepare("
            SELECT oi.*, p.name, p.slug,
                   (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $stmtItems->execute([$id]);
        $order['items'] = $stmtItems->fetchAll();

        return $order;
    }

    public static function getByCode($db, $code) {
        $stmt = $db->prepare("SELECT * FROM orders WHERE order_code = ?");
        $stmt->execute([$code]);
        $order = $stmt->fetch();
        if (!$order) return null;

        // Fetch items
        $stmtItems = $db->prepare("
            SELECT oi.*, p.name, p.slug,
                   (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $stmtItems->execute([$order['id']]);
        $order['items'] = $stmtItems->fetchAll();

        return $order;
    }

    public static function getAll($db) {
        $stmt = $db->query("SELECT * FROM orders ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function updateStatus($db, $id, $order_status, $payment_status) {
        $stmt = $db->prepare("UPDATE orders SET order_status = ?, payment_status = ? WHERE id = ?");
        return $stmt->execute([$order_status, $payment_status, $id]);
    }
}
