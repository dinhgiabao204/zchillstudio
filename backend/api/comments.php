<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\comments.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/Comment.php';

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
        $comments = Comment::getByProduct($conn, $product_id);
        echo json_encode(["status" => "success", "comments" => $comments]);
        break;

    case 'create':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $product_id = intval($data['product_id'] ?? 0);
        $parent_id = !empty($data['parent_id']) ? intval($data['parent_id']) : null;
        $comment_text = trim($data['comment_text'] ?? '');

        if ($product_id <= 0 || empty($comment_text)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Nội dung bình luận không được trống."]);
            break;
        }

        // Determine if customer or admin is commenting
        $user = getLoggedInUser();
        $admin = getLoggedInAdmin();

        if ($admin) {
            // Admin is replying or commenting
            $res = Comment::create($conn, null, $admin['id'], $product_id, $parent_id, $comment_text);
        } else if ($user) {
            // Customer is commenting
            $res = Comment::create($conn, $user['id'], null, $product_id, $parent_id, $comment_text);
        } else {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Vui lòng đăng nhập để bình luận."]);
            break;
        }

        echo json_encode($res);
        break;

    case 'list_admin':
        requireAdminLogin();
        $comments = Comment::getAll($conn);
        echo json_encode(["status" => "success", "comments" => $comments]);
        break;

    case 'delete':
        requireAdminLogin();
        $id = intval($data['id'] ?? $_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID bình luận không hợp lệ."]);
            break;
        }

        if (Comment::delete($conn, $id)) {
            echo json_encode(["status" => "success", "message" => "Xóa bình luận thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Xóa bình luận thất bại."]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
