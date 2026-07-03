<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\categories.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/Category.php';

$action = $_GET['action'] ?? 'list';
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

switch ($action) {
    case 'list':
        $categories = Category::getAll($conn);
        echo json_encode(["status" => "success", "categories" => $categories]);
        break;

    case 'create':
        requireAdminLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(["status" => "error", "message" => "Phương thức không được hỗ trợ."]);
            break;
        }

        $name = trim($data['name'] ?? '');
        $slug = trim($data['slug'] ?? '');
        $description = trim($data['description'] ?? '');

        if (empty($name) || empty($slug)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Tên và Slug danh mục không được để trống."]);
            break;
        }

        if (Category::create($conn, $name, $slug, $description)) {
            echo json_encode(["status" => "success", "message" => "Thêm danh mục thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Thêm danh mục thất bại."]);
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
        $name = trim($data['name'] ?? '');
        $slug = trim($data['slug'] ?? '');
        $description = trim($data['description'] ?? '');

        if ($id <= 0 || empty($name) || empty($slug)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thông tin danh mục không hợp lệ."]);
            break;
        }

        if (Category::update($conn, $id, $name, $slug, $description)) {
            echo json_encode(["status" => "success", "message" => "Cập nhật danh mục thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Cập nhật danh mục thất bại."]);
        }
        break;

    case 'delete':
        requireAdminLogin();
        $id = intval($data['id'] ?? $_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID danh mục không hợp lệ."]);
            break;
        }

        if (Category::delete($conn, $id)) {
            echo json_encode(["status" => "success", "message" => "Xóa danh mục thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Xóa danh mục thất bại."]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
