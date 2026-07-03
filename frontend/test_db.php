<?php
// c:\xampp\htdocs\zchillstudio222\frontend\test_db.php
require_once '../backend/config/db.php';
require_once '../backend/models/Product.php';

header("Content-Type: text/html; charset=UTF-8");

echo "<h1>Kiểm tra dữ liệu ảnh sản phẩm trong Database</h1>";

$slugs = ['ao-thun-fluffy-z-chill-streetwear', 'ao-thun-basic-z-chill', 'ao-croptop-nu-z-chill'];

foreach ($slugs as $slug) {
    echo "<h3>Slug: $slug</h3>";
    $product = Product::getBySlug($conn, $slug);
    if ($product) {
        echo "<pre>";
        echo "Tên: " . $product['name'] . "\n";
        echo "Ảnh trong database:\n";
        print_r($product['images']);
        echo "</pre>";
    } else {
        echo "<p style='color:red;'>Không tìm thấy sản phẩm với slug này!</p>";
    }
    echo "<hr>";
}
?>
