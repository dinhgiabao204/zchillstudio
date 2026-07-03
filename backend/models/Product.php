<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\models\Product.php

class Product {
    public static function getAll($db, $filters = [], $sort = 'newest') {
        $sql = "SELECT p.*, c.name as category_name, 
                       (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        
        $params = [];

        // Search Query
        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $searchTerm = "%" . $filters['search'] . "%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Category Filter
        if (!empty($filters['category'])) {
            $sql .= " AND c.slug = ?";
            $params[] = $filters['category'];
        }

        // Price Filter
        if (!empty($filters['min_price'])) {
            $sql .= " AND IFNULL(p.sale_price, p.price) >= ?";
            $params[] = floatval($filters['min_price']);
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND IFNULL(p.sale_price, p.price) <= ?";
            $params[] = floatval($filters['max_price']);
        }

        // Size Filter
        if (!empty($filters['size'])) {
            $sql .= " AND FIND_IN_SET(?, REPLACE(p.sizes, ' ', '')) > 0";
            $params[] = trim($filters['size']);
        }

        // Color Filter
        if (!empty($filters['color'])) {
            $sql .= " AND FIND_IN_SET(?, REPLACE(p.colors, ' ', '')) > 0";
            $params[] = trim($filters['color']);
        }

        // Promotion/Sale Filter
        if (isset($filters['sale']) && $filters['sale'] == 1) {
            $sql .= " AND (p.is_sale = 1 OR p.sale_price IS NOT NULL)";
        }

        if (isset($filters['new']) && $filters['new'] == 1) {
            $sql .= " AND p.is_new = 1";
        }

        // Sorting
        switch ($sort) {
            case 'price_asc':
                $sql .= " ORDER BY IFNULL(p.sale_price, p.price) ASC";
                break;
            case 'price_desc':
                $sql .= " ORDER BY IFNULL(p.sale_price, p.price) DESC";
                break;
            case 'oldest':
                $sql .= " ORDER BY p.created_at ASC";
                break;
            case 'best_selling':
                // Simple sort by stock (lower stock = sold more for demo) or order item count
                $sql .= " ORDER BY (SELECT IFNULL(SUM(oi.quantity), 0) FROM order_items oi WHERE oi.product_id = p.id) DESC";
                break;
            case 'newest':
            default:
                $sql .= " ORDER BY p.created_at DESC";
                break;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getBySlug($db, $slug) {
        $stmt = $db->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ?");
        $stmt->execute([$slug]);
        $product = $stmt->fetch();
        if (!$product) return null;

        // Fetch gallery images
        $stmtImg = $db->prepare("SELECT image_path, is_primary FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, id ASC");
        $stmtImg->execute([$product['id']]);
        $product['images'] = $stmtImg->fetchAll();

        return $product;
    }

    public static function getById($db, $id) {
        $stmt = $db->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if (!$product) return null;

        // Fetch gallery images
        $stmtImg = $db->prepare("SELECT id, image_path, is_primary FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, id ASC");
        $stmtImg->execute([$product['id']]);
        $product['images'] = $stmtImg->fetchAll();

        return $product;
    }

    public static function create($db, $category_id, $name, $slug, $description, $price, $sale_price, $sizes, $colors, $stock, $is_new, $is_sale, $is_featured) {
        $stmt = $db->prepare("INSERT INTO products (category_id, name, slug, description, price, sale_price, sizes, colors, stock, is_new, is_sale, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$category_id, $name, $slug, $description, $price, $sale_price, $sizes, $colors, $stock, $is_new, $is_sale, $is_featured])) {
            return $db->lastInsertId();
        }
        return false;
    }

    public static function update($db, $id, $category_id, $name, $slug, $description, $price, $sale_price, $sizes, $colors, $stock, $is_new, $is_sale, $is_featured) {
        $stmt = $db->prepare("UPDATE products SET category_id = ?, name = ?, slug = ?, description = ?, price = ?, sale_price = ?, sizes = ?, colors = ?, stock = ?, is_new = ?, is_sale = ?, is_featured = ? WHERE id = ?");
        return $stmt->execute([$category_id, $name, $slug, $description, $price, $sale_price, $sizes, $colors, $stock, $is_new, $is_sale, $is_featured, $id]);
    }

    public static function delete($db, $id) {
        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Product Images management
    public static function addImage($db, $product_id, $image_path, $is_primary = 0) {
        if ($is_primary == 1) {
            // Reset other primary images
            $stmtReset = $db->prepare("UPDATE product_images SET is_primary = 0 WHERE product_id = ?");
            $stmtReset->execute([$product_id]);
        }
        $stmt = $db->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, ?)");
        return $stmt->execute([$product_id, $image_path, $is_primary]);
    }

    public static function deleteImages($db, $product_id) {
        $stmt = $db->prepare("DELETE FROM product_images WHERE product_id = ?");
        return $stmt->execute([$product_id]);
    }
}
