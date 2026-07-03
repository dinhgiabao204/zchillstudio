<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\feedbacks.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/Feedback.php';

$action = $_GET['action'] ?? 'list';
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

switch ($action) {
    case 'list':
        // Retrieve public feedbacks for display on front pages
        $feedbacks = Feedback::getPublic($conn);
        echo json_encode(["status" => "success", "feedbacks" => $feedbacks]);
        break;

    case 'create':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $rating = intval($data['rating'] ?? 5);
        $comment = trim($data['comment'] ?? '');

        if (empty($name) || empty($email) || empty($comment) || $rating < 1 || $rating > 5) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Vui lòng nhập tên, email hợp lệ và đánh giá từ 1 đến 5 sao."]);
            break;
        }

        $res = Feedback::create($conn, $name, $email, $rating, $comment);
        echo json_encode($res);
        break;

    case 'list_admin':
        requireAdminLogin();
        $feedbacks = Feedback::getAll($conn);
        echo json_encode(["status" => "success", "feedbacks" => $feedbacks]);
        break;

    case 'toggle_public':
        requireAdminLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $id = intval($data['id'] ?? 0);
        $is_public = isset($data['is_public']) ? intval($data['is_public']) : 1;

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID ý kiến phản hồi không hợp lệ."]);
            break;
        }

        if (Feedback::togglePublic($conn, $id, $is_public)) {
            echo json_encode(["status" => "success", "message" => "Cập nhật hiển thị phản hồi thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Cập nhật hiển thị phản hồi thất bại."]);
        }
        break;

    case 'delete':
        requireAdminLogin();
        $id = intval($data['id'] ?? $_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID phản hồi không hợp lệ."]);
            break;
        }

        if (Feedback::delete($conn, $id)) {
            echo json_encode(["status" => "success", "message" => "Xóa ý kiến phản hồi thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Xóa ý kiến phản hồi thất bại."]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
