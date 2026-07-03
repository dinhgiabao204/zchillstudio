<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\contacts.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/Contact.php';

$action = $_GET['action'] ?? 'create';
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $subject = trim($data['subject'] ?? 'Liên hệ từ website');
        $message = trim($data['message'] ?? '');

        if (empty($name) || empty($email) || empty($message)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Vui lòng nhập Tên, Email và Lời nhắn."]);
            break;
        }

        $res = Contact::create($conn, $name, $email, $phone, $subject, $message);
        echo json_encode($res);
        break;

    case 'list':
        requireAdminLogin();
        $contacts = Contact::getAll($conn);
        echo json_encode(["status" => "success", "contacts" => $contacts]);
        break;

    case 'update':
        requireAdminLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $id = intval($data['id'] ?? 0);
        $status = trim($data['status'] ?? 'read');

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID liên hệ không hợp lệ."]);
            break;
        }

        if (Contact::updateStatus($conn, $id, $status)) {
            echo json_encode(["status" => "success", "message" => "Cập nhật trạng thái liên hệ thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Cập nhật trạng thái liên hệ thất bại."]);
        }
        break;

    case 'delete':
        requireAdminLogin();
        $id = intval($data['id'] ?? $_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID liên hệ không hợp lệ."]);
            break;
        }

        if (Contact::delete($conn, $id)) {
            echo json_encode(["status" => "success", "message" => "Xóa liên hệ thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Xóa liên hệ thất bại."]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
