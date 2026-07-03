<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\products.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/Product.php';
require_once '../models/Review.php';
require_once '../models/Comment.php';

$action = $_GET['action'] ?? 'list';
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

switch ($action) {
    case 'list':
        $filters = [
            'category' => $_GET['category'] ?? '',
            'search' => $_GET['search'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'size' => $_GET['size'] ?? '',
            'color' => $_GET['color'] ?? '',
            'sale' => $_GET['sale'] ?? '',
            'new' => $_GET['new'] ?? '',
        ];
        $sort = $_GET['sort'] ?? 'newest';

        $products = Product::getAll($conn, $filters, $sort);
        echo json_encode(["status" => "success", "products" => $products]);
        break;

    case 'detail':
        $id = $_GET['id'] ?? '';
        $slug = $_GET['slug'] ?? '';

        if (empty($id) && empty($slug)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thiếu ID hoặc Slug sản phẩm."]);
            break;
        }

        $product = !empty($id) ? Product::getById($conn, $id) : Product::getBySlug($conn, $slug);

        if (!$product) {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Không tìm thấy sản phẩm."]);
            break;
        }

        // Fetch extra data
        $product['reviews'] = Review::getByProduct($conn, $product['id']);
        $product['comments'] = Comment::getByProduct($conn, $product['id']);

        echo json_encode(["status" => "success", "product" => $product]);
        break;

    case 'create':
        requireAdminLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $category_id = $data['category_id'] ?? null;
        $name = trim($data['name'] ?? '');
        $slug = trim($data['slug'] ?? '');
        $description = trim($data['description'] ?? '');
        $price = floatval($data['price'] ?? 0);
        $sale_price = !empty($data['sale_price']) ? floatval($data['sale_price']) : null;
        $sizes = trim($data['sizes'] ?? 'S,M,L,XL');
        $colors = trim($data['colors'] ?? 'Black,White');
        $stock = intval($data['stock'] ?? 0);
        $is_new = isset($data['is_new']) ? intval($data['is_new']) : 0;
        $is_sale = isset($data['is_sale']) ? intval($data['is_sale']) : 0;
        $is_featured = isset($data['is_featured']) ? intval($data['is_featured']) : 0;

        if (empty($name) || empty($slug) || $price <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Vui lòng điền đầy đủ tên, slug và giá sản phẩm."]);
            break;
        }

        $newId = Product::create($conn, $category_id, $name, $slug, $description, $price, $sale_price, $sizes, $colors, $stock, $is_new, $is_sale, $is_featured);
        
        if ($newId) {
            // Process default primary image from input if provided
            if (!empty($data['primary_image'])) {
                Product::addImage($conn, $newId, $data['primary_image'], 1);
            }
            if (!empty($data['gallery_images']) && is_array($data['gallery_images'])) {
                foreach ($data['gallery_images'] as $img) {
                    Product::addImage($conn, $newId, $img, 0);
                }
            }
            http_response_code(201);
            echo json_encode(["status" => "success", "message" => "Thêm sản phẩm thành công.", "product_id" => $newId]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Thêm sản phẩm thất bại."]);
        }
        break;

    case 'update':
        requireAdminLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $id = intval($data['id'] ?? 0);
        $category_id = $data['category_id'] ?? null;
        $name = trim($data['name'] ?? '');
        $slug = trim($data['slug'] ?? '');
        $description = trim($data['description'] ?? '');
        $price = floatval($data['price'] ?? 0);
        $sale_price = !empty($data['sale_price']) ? floatval($data['sale_price']) : null;
        $sizes = trim($data['sizes'] ?? 'S,M,L,XL');
        $colors = trim($data['colors'] ?? 'Black,White');
        $stock = intval($data['stock'] ?? 0);
        $is_new = isset($data['is_new']) ? intval($data['is_new']) : 0;
        $is_sale = isset($data['is_sale']) ? intval($data['is_sale']) : 0;
        $is_featured = isset($data['is_featured']) ? intval($data['is_featured']) : 0;

        if ($id <= 0 || empty($name) || empty($slug) || $price <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thông tin sản phẩm cập nhật không hợp lệ."]);
            break;
        }

        $updated = Product::update($conn, $id, $category_id, $name, $slug, $description, $price, $sale_price, $sizes, $colors, $stock, $is_new, $is_sale, $is_featured);

        if ($updated) {
            // Update images if provided
            if (isset($data['primary_image']) || isset($data['gallery_images'])) {
                Product::deleteImages($conn, $id);
                if (!empty($data['primary_image'])) {
                    Product::addImage($conn, $id, $data['primary_image'], 1);
                }
                if (!empty($data['gallery_images']) && is_array($data['gallery_images'])) {
                    foreach ($data['gallery_images'] as $img) {
                        Product::addImage($conn, $id, $img, 0);
                    }
                }
            }
            echo json_encode(["status" => "success", "message" => "Cập nhật sản phẩm thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Cập nhật sản phẩm thất bại."]);
        }
        break;

    case 'delete':
        requireAdminLogin();
        $id = intval($data['id'] ?? $_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID sản phẩm không hợp lệ."]);
            break;
        }

        if (Product::delete($conn, $id)) {
            echo json_encode(["status" => "success", "message" => "Xóa sản phẩm thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Xóa sản phẩm thất bại."]);
        }
        break;

    case 'upload':
        requireAdminLogin();
        // Custom upload endpoint to support product image uploads
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['image'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Không có file nào được tải lên."]);
            break;
        }

        $file = $_FILES['image'];
        $uploadDir = '../../assets/images/products/';

        // Ensure directories exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFilename = uniqid() . '.' . $ext;
        $targetPath = $uploadDir . $newFilename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // Return public path relative to frontend html files (../assets/images/products/...)
            echo json_encode(["status" => "success", "image_path" => "../assets/images/products/" . $newFilename]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Lỗi di chuyển file tải lên."]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
