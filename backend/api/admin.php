<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\api\admin.php

require_once '../config/db.php';
require_once '../middleware/auth.php';
require_once '../models/Admin.php';
require_once '../models/User.php';

$action = $_GET['action'] ?? '';
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

switch ($action) {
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
            echo json_encode(["status" => "error", "message" => "Vui lòng nhập tài khoản và mật khẩu Admin."]);
            break;
        }

        $res = Admin::login($conn, $username_or_email, $password);
        if ($res['status'] === 'success') {
            $_SESSION['admin_id'] = $res['admin']['id'];
            $_SESSION['admin_username'] = $res['admin']['username'];
            $_SESSION['admin_role'] = $res['admin']['role'];
            http_response_code(200);
        } else {
            http_response_code(401);
        }
        echo json_encode($res);
        break;

    case 'logout':
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_username']);
        unset($_SESSION['admin_role']);
        echo json_encode(["status" => "success", "message" => "Đăng xuất Admin thành công."]);
        break;

    case 'status':
        $admin = getLoggedInAdmin();
        if ($admin) {
            echo json_encode(["status" => "success", "logged_in" => true, "admin" => $admin]);
        } else {
            echo json_encode(["status" => "success", "logged_in" => false]);
        }
        break;

    case 'stats':
        requireAdminLogin();
        
        // Count products
        $stmtProd = $conn->query("SELECT COUNT(*) as count FROM products");
        $products_count = $stmtProd->fetch()['count'];

        // Count users (customers)
        $stmtUser = $conn->query("SELECT COUNT(*) as count FROM users");
        $users_count = $stmtUser->fetch()['count'];

        // Count orders
        $stmtOrder = $conn->query("SELECT COUNT(*) as count, SUM(final_amount) as revenue FROM orders WHERE order_status != 'cancelled'");
        $orderData = $stmtOrder->fetch();
        $orders_count = $orderData['count'];
        $revenue = $orderData['revenue'] ?? 0.00;

        // Fetch recent orders
        $stmtRecent = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
        $recent_orders = $stmtRecent->fetchAll();

        echo json_encode([
            "status" => "success",
            "stats" => [
                "products" => $products_count,
                "users" => $users_count,
                "orders" => $orders_count,
                "revenue" => floatval($revenue)
            ],
            "recent_orders" => $recent_orders
        ]);
        break;

    case 'list_admins':
        requireAdminLogin();
        $admins = Admin::getAll($conn);
        echo json_encode(["status" => "success", "admins" => $admins]);
        break;

    case 'create_admin':
        $currentAdmin = requireAdminLogin();
        if ($currentAdmin['role'] !== 'super_admin') {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Chỉ Super Admin mới có quyền tạo Admin mới."]);
            break;
        }

        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $role = trim($data['role'] ?? 'admin');

        if (empty($username) || empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Vui lòng nhập Tên đăng nhập, Email và Mật khẩu."]);
            break;
        }

        $res = Admin::create($conn, $username, $email, $password, $role);
        echo json_encode($res);
        break;

    case 'update_admin':
        $currentAdmin = requireAdminLogin();
        if ($currentAdmin['role'] !== 'super_admin') {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Chỉ Super Admin mới có quyền sửa đổi Admin."]);
            break;
        }

        $id = intval($data['id'] ?? 0);
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = !empty($data['password']) ? $data['password'] : null;
        $role = trim($data['role'] ?? 'admin');

        if ($id <= 0 || empty($username) || empty($email)) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Thông tin cập nhật không hợp lệ."]);
            break;
        }

        $res = Admin::update($conn, $id, $username, $email, $password, $role);
        echo json_encode($res);
        break;

    case 'delete_admin':
        $currentAdmin = requireAdminLogin();
        if ($currentAdmin['role'] !== 'super_admin') {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Chỉ Super Admin mới có quyền xóa Admin."]);
            break;
        }

        $id = intval($data['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID Admin không hợp lệ."]);
            break;
        }

        if ($id === $currentAdmin['id']) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Bạn không thể tự xóa chính mình."]);
            break;
        }

        if (Admin::delete($conn, $id)) {
            echo json_encode(["status" => "success", "message" => "Xóa tài khoản Admin thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Xóa tài khoản Admin thất bại."]);
        }
        break;

    case 'list_customers':
        requireAdminLogin();
        $customers = User::getAll($conn);
        echo json_encode(["status" => "success", "customers" => $customers]);
        break;

    case 'delete_customer':
        $currentAdmin = requireAdminLogin();
        if ($currentAdmin['role'] !== 'super_admin') {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Chỉ Super Admin mới có quyền xóa khách hàng."]);
            break;
        }

        $id = intval($data['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID khách hàng không hợp lệ."]);
            break;
        }

        if (User::delete($conn, $id)) {
            echo json_encode(["status" => "success", "message" => "Xóa khách hàng thành công."]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Xóa khách hàng thất bại."]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Không tìm thấy Endpoint này."]);
        break;
}
