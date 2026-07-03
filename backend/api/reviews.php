<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\reviews.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/Review.php';

$action = $_GET['action'] ?? 'list';
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

switch ($action) {
    case 'list':
        $product_id = intval($_GET['product_id'] ?? 0);
        if ($product_id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thiếu ID sản phẩm."]);
            break;
        }
        $reviews = Review::getByProduct($conn, $product_id);
        echo json_encode(["status" => "success", "reviews" => $reviews]);
        break;

    case 'create':
        $user = requireUserLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $product_id = intval($data['product_id'] ?? 0);
        $rating = intval($data['rating'] ?? 5);
        $review_text = trim($data['review_text'] ?? '');

        if ($product_id <= 0 || $rating < 1 || $rating > 5) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Đánh giá không hợp lệ."]);
            break;
        }

        // Check if user has purchased this product (optional check, let's keep it open but standard)
        $res = Review::create($conn, $user['id'], $product_id, $rating, $review_text);
        echo json_encode($res);
        break;

    case 'list_admin':
        requireAdminLogin();
        $reviews = Review::getAll($conn);
        echo json_encode(["status" => "success", "reviews" => $reviews]);
        break;

    case 'delete':
        requireAdminLogin();
        $id = intval($data['id'] ?? $_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID đánh giá không hợp lệ."]);
            break;
        }

        if (Review::delete($conn, $id)) {
            echo json_encode(["status" => "success", "message" => "Xóa đánh giá thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Xóa đánh giá thất bại."]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
