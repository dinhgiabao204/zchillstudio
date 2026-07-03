<?php
// c:\xampp\htdocs\zchillstudio222\frontend\update_sale.php
require_once __DIR__ . '/../backend/config/db.php';

try {
    $ids = [11, 12, 13, 14];
    $sql = "UPDATE products SET is_sale = 0, sale_price = NULL WHERE id IN (" . implode(',', $ids) . ")";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    // Also remove the CORS header if running from CLI, but since db.php already sets it, we just output JSON
    echo json_encode([
        "status" => "success",
        "message" => "Successfully removed sale status for product IDs: " . implode(', ', $ids)
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Database update failed: " . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>
