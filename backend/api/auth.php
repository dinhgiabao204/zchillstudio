<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\auth.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/User.php';

$action = $_GET['action'] ?? '';

// Get POST JSON data
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

switch ($action) {
    case 'register':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }
        
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $full_name = trim($data['full_name'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['address'] ?? '');

        if (empty($username) || empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Vui lòng nhập đầy đủ Tên đăng nhập, Email và Mật khẩu."]);
            break;
        }

        $res = User::register($conn, $username, $email, $password, $full_name, $phone, $address);
        if ($res['status'] === 'success') {
            http_response_code(201);
        } else {
            http_response_code(400);
        }
        echo json_encode($res);
        break;

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $username_or_email = trim($data['username_or_email'] ?? $data['username'] ?? '');
        $password = $data['password'] ?? '';

        if (empty($username_or_email) || empty($password)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Vui lòng nhập tài khoản và mật khẩu."]);
            break;
        }

        $res = User::login($conn, $username_or_email, $password);
        if ($res['status'] === 'success') {
            // Set user session
            $_SESSION['user_id'] = $res['user']['id'];
            $_SESSION['user_username'] = $res['user']['username'];
            $_SESSION['user_email'] = $res['user']['email'];
            http_response_code(200);
        } else {
            http_response_code(401);
        }
        echo json_encode($res);
        break;

    case 'logout':
        // Destroy user session variables
        unset($_SESSION['user_id']);
        unset($_SESSION['user_username']);
        unset($_SESSION['user_email']);
        echo json_encode(["status" => "success", "message" => "Đăng xuất thành công."]);
        break;

    case 'status':
        $user = getLoggedInUser();
        if ($user) {
            $profile = User::getById($conn, $user['id']);
            echo json_encode(["status" => "success", "logged_in" => true, "user" => $profile]);
        } else {
            echo json_encode(["status" => "success", "logged_in" => false]);
        }
        break;

    case 'update_profile':
        $user = requireUserLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $full_name = trim($data['full_name'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['address'] ?? '');

        if (empty($full_name)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Họ và tên không được để trống."]);
            break;
        }

        $res = User::updateProfile($conn, $user['id'], $full_name, $phone, $address);
        echo json_encode($res);
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
