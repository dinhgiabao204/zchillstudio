<?php
require_once __DIR__ . '/backend/config/db.php';

if (!$conn) {
    echo "Connection failed!";
    exit();
}

try {
    $stmt = $conn->prepare("UPDATE reviews SET review_text = ? WHERE product_id = 1 AND review_text LIKE ?");
    $stmt->execute([
        'Áo thun mặc cực kỳ thoải mái, form dáng rất đẹp và ôm vừa vặn. Vải dệt bông xù mềm mịn.',
        '%Quần%'
    ]);
    echo "Updated local DB reviews successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

unlink(__FILE__);
