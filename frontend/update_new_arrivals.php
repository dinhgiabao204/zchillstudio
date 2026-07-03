<?php
// c:\xampp\htdocs\zchillstudio222\frontend\update_new_arrivals.php
require_once __DIR__ . '/../backend/config/db.php';

try {
    // Set older products to not be marked as new arrivals anymore
    $oldIds = [1, 2, 4, 5, 6, 7, 8];
    $sql = "UPDATE products SET is_new = 0 WHERE id IN (" . implode(',', $oldIds) . ")";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    echo json_encode([
        "status" => "success",
        "message" => "Successfully set is_new = 0 for product IDs: " . implode(', ', $oldIds)
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Database update failed: " . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>
