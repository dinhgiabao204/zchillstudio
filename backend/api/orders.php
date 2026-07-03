<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\orders.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/Order.php';

$action = $_GET['action'] ?? 'history';
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

switch ($action) {
    case 'create':
        // Require customer login to check out
        $user = requireUserLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $full_name = trim($data['full_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['shipping_address'] ?? $data['address'] ?? '');
        $payment_method = trim($data['payment_method'] ?? 'COD');
        $items = $data['items'] ?? [];
        $voucher_code = trim($data['voucher_code'] ?? '');
        $discount_amount = floatval($data['discount_amount'] ?? 0.00);
        if ($discount_amount > 50000.00) {
            $discount_amount = 50000.00;
        }

        if (empty($full_name) || empty($email) || empty($phone) || empty($address) || empty($items)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Vui lòng nhập đầy đủ thông tin giao hàng và giỏ hàng."]);
            break;
        }

        $res = Order::create($conn, $user['id'], $full_name, $email, $phone, $address, $payment_method, $items, $voucher_code, $discount_amount);
        if ($res['status'] === 'success') {
            http_response_code(201);
        } else {
            http_response_code(500);
        }
        echo json_encode($res);
        break;

    case 'history':
        $user = requireUserLogin();
        $orders = Order::getHistory($conn, $user['id']);
        echo json_encode(["status" => "success", "orders" => $orders]);
        break;

    case 'detail':
        // Detail can be accessed by user or admin
        $user = getLoggedInUser();
        $admin = getLoggedInAdmin();

        if (!$user && !$admin) {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Vui lòng đăng nhập."]);
            break;
        }

        $id = intval($_GET['id'] ?? 0);
        $code = $_GET['code'] ?? '';

        if ($id <= 0 && empty($code)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thiếu thông tin tra cứu đơn hàng."]);
            break;
        }

        $order = !empty($code) ? Order::getByCode($conn, $code) : Order::getById($conn, $id);

        if (!$order) {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Không tìm thấy đơn hàng."]);
            break;
        }

        // Validate that customer only accesses their own order
        if ($user && !$admin && $order['user_id'] != $user['id']) {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Bạn không có quyền xem đơn hàng này."]);
            break;
        }

        echo json_encode(["status" => "success", "order" => $order]);
        break;

    case 'list_admin':
        requireAdminLogin();
        $orders = Order::getAll($conn);
        echo json_encode(["status" => "success", "orders" => $orders]);
        break;

    case 'update_admin':
        requireAdminLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $id = intval($data['id'] ?? 0);
        $order_status = trim($data['order_status'] ?? 'pending');
        $payment_status = trim($data['payment_status'] ?? 'pending');

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID đơn hàng không hợp lệ."]);
            break;
        }

        if (Order::updateStatus($conn, $id, $order_status, $payment_status)) {
            echo json_encode(["status" => "success", "message" => "Cập nhật trạng thái đơn hàng thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Cập nhật trạng thái đơn hàng thất bại."]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
