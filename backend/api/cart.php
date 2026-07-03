<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\cart.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/Cart.php';

$action = $_GET['action'] ?? 'get';
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

// Cart API requires customer login
$user = requireUserLogin();

switch ($action) {
    case 'get':
        $items = Cart::getByUser($conn, $user['id']);
        echo json_encode(["status" => "success", "cart" => $items]);
        break;

    case 'add':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $product_id = intval($data['product_id'] ?? 0);
        $quantity = intval($data['quantity'] ?? 1);
        $size = trim($data['size'] ?? '');
        $color = trim($data['color'] ?? '');

        if ($product_id <= 0 || $quantity <= 0 || empty($size) || empty($color)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thông tin sản phẩm thêm vào giỏ hàng không hợp lệ."]);
            break;
        }

        $res = Cart::add($conn, $user['id'], $product_id, $quantity, $size, $color);
        echo json_encode($res);
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $cart_id = intval($data['cart_id'] ?? 0);
        $quantity = intval($data['quantity'] ?? 0);

        if ($cart_id <= 0 || $quantity <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thông tin cập nhật không hợp lệ."]);
            break;
        }

        $res = Cart::update($conn, $user['id'], $cart_id, $quantity);
        echo json_encode($res);
        break;

    case 'remove':
        $cart_id = intval($data['cart_id'] ?? $_GET['cart_id'] ?? 0);

        if ($cart_id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID sản phẩm giỏ hàng không hợp lệ."]);
            break;
        }

        $res = Cart::remove($conn, $user['id'], $cart_id);
        echo json_encode($res);
        break;

    case 'clear':
        if (Cart::clear($conn, $user['id'])) {
            echo json_encode(["status" => "success", "message" => "Đã dọn dẹp giỏ hàng."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Dọn dẹp giỏ hàng thất bại."]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
