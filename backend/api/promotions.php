<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\promotions.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/Promotion.php';

$action = $_GET['action'] ?? 'check';
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

switch ($action) {
    case 'check':
        $code = trim($_GET['code'] ?? '');
        if (empty($code)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thiếu mã giảm giá."]);
            break;
        }
        $res = Promotion::getByCode($conn, $code);
        echo json_encode($res);
        break;

    case 'list':
        requireAdminLogin();
        $promotions = Promotion::getAll($conn);
        echo json_encode(["status" => "success", "promotions" => $promotions]);
        break;

    case 'create':
        requireAdminLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $code = trim($data['code'] ?? '');
        $discount_type = trim($data['discount_type'] ?? 'percentage');
        $discount_value = floatval($data['discount_value'] ?? 0);
        $min_order_value = floatval($data['min_order_value'] ?? 0);
        $end_date = trim($data['end_date'] ?? '');
        $is_active = isset($data['is_active']) ? intval($data['is_active']) : 1;

        if (empty($code) || empty($end_date) || $discount_value <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thông tin khuyến mãi không hợp lệ."]);
            break;
        }

        if (Promotion::create($conn, $code, $discount_type, $discount_value, $min_order_value, $end_date, $is_active)) {
            echo json_encode(["status" => "success", "message" => "Tạo mã khuyến mãi thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Tạo mã khuyến mãi thất bại."]);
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
        $code = trim($data['code'] ?? '');
        $discount_type = trim($data['discount_type'] ?? 'percentage');
        $discount_value = floatval($data['discount_value'] ?? 0);
        $min_order_value = floatval($data['min_order_value'] ?? 0);
        $end_date = trim($data['end_date'] ?? '');
        $is_active = isset($data['is_active']) ? intval($data['is_active']) : 1;

        if ($id <= 0 || empty($code) || empty($end_date) || $discount_value <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thông tin khuyến mãi cập nhật không hợp lệ."]);
            break;
        }

        if (Promotion::update($conn, $id, $code, $discount_type, $discount_value, $min_order_value, $end_date, $is_active)) {
            echo json_encode(["status" => "success", "message" => "Cập nhật mã khuyến mãi thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Cập nhật mã khuyến mãi thất bại."]);
        }
        break;

    case 'delete':
        requireAdminLogin();
        $id = intval($data['id'] ?? $_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID khuyến mãi không hợp lệ."]);
            break;
        }

        if (Promotion::delete($conn, $id)) {
            echo json_encode(["status" => "success", "message" => "Xóa mã khuyến mãi thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Xóa mã khuyến mãi thất bại."]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
