/*
   C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\assets\js\admin.js
   Z-Chill Studio - Global Admin Panel JS Operations
*/

// API Base Path
const ADMIN_API = '../backend/api/admin.php';
const PRODUCTS_API = '../backend/api/products.php';
const CATEGORIES_API = '../backend/api/categories.php';
const ORDERS_API = '../backend/api/orders.php';
const REVIEWS_API = '../backend/api/reviews.php';
const COMMENTS_API = '../backend/api/comments.php';
const PROMOTIONS_API = '../backend/api/promotions.php';
const CONTACTS_API = '../backend/api/contacts.php';
const FEEDBACKS_API = '../backend/api/feedbacks.php';

// Format Currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
}

// Fetch helper
async function adminRequest(url, options = {}) {
    try {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            }
        });
        
        if (response.status === 403) {
            alert("Vui lòng đăng nhập tài khoản Admin.");
            window.location.href = 'login.html';
            return { status: 'error', code: 403 };
        }

        return await response.json();
    } catch (e) {
        console.error("Admin API Error:", e);
        return { status: 'error', message: 'Lỗi kết nối máy chủ.' };
    }
}

// Check admin status
async function checkAdminStatus() {
    const res = await adminRequest(`${ADMIN_API}?action=status`);
    if (res.status === 'success' && res.logged_in) {
        return res.admin;
    }
    return null;
}

// Render Admin Layout (Sidebar & Header)
function renderAdminLayout(admin) {
    const layoutEl = document.getElementById('admin-layout');
    if (!layoutEl) return;

    const currentPath = window.location.pathname;

    layoutEl.innerHTML = `
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3 col-lg-2 px-0 admin-sidebar d-flex flex-column justify-content-between">
                    <div>
                        <div class="py-4 px-3 text-center border-bottom border-secondary">
                            <h5 class="m-0 text-white font-monospace fw-bold" style="letter-spacing: 0.1em;">Z-CHILL ADMIN</h5>
                            <span class="text-white-50" style="font-size: 0.7rem;">Hi, ${admin.username} (${admin.role === 'super_admin' ? 'Super Admin' : 'Editor'})</span>
                        </div>
                        <ul class="nav flex-column py-3">
                            <li class="nav-item">
                                <a class="nav-link py-3 px-4 ${currentPath.includes('dashboard.html') ? 'active' : ''}" href="dashboard.html"><i class="bi bi-speedometer2 me-2"></i>Tổng quan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-3 px-4 ${currentPath.includes('products.html') ? 'active' : ''}" href="products.html"><i class="bi bi-box-seam me-2"></i>Sản phẩm</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-3 px-4 ${currentPath.includes('categories.html') ? 'active' : ''}" href="categories.html"><i class="bi bi-tag me-2"></i>Danh mục</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-3 px-4 ${currentPath.includes('orders.html') ? 'active' : ''}" href="orders.html"><i class="bi bi-receipt me-2"></i>Đơn hàng</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-3 px-4 ${currentPath.includes('customers.html') ? 'active' : ''}" href="customers.html"><i class="bi bi-people me-2"></i>Khách hàng</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-3 px-4 ${currentPath.includes('comments.html') ? 'active' : ''}" href="comments.html"><i class="bi bi-chat-left-dots me-2"></i>Bình luận</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-3 px-4 ${currentPath.includes('reviews.html') ? 'active' : ''}" href="reviews.html"><i class="bi bi-star me-2"></i>Đánh giá</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-3 px-4 ${currentPath.includes('promotions.html') ? 'active' : ''}" href="promotions.html"><i class="bi bi-ticket-perforated me-2"></i>Khuyến mãi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-3 px-4 ${currentPath.includes('banners.html') ? 'active' : ''}" href="banners.html"><i class="bi bi-image me-2"></i>Banners</a>
                            </li>
                            ${admin.role === 'super_admin' ? `
                                <li class="nav-item">
                                    <a class="nav-link py-3 px-4 ${currentPath.includes('users.html') ? 'active' : ''}" href="users.html"><i class="bi bi-shield-lock me-2"></i>Nhân sự Admin</a>
                                </li>
                            ` : ''}
                        </ul>
                    </div>
                    <div class="p-3 border-top border-secondary">
                        <button class="btn btn-danger btn-sm w-100 rounded-0" id="btn-admin-logout"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</button>
                    </div>
                </div>
                
                <!-- Main Content Area -->
                <div class="col-md-9 col-lg-10 py-4 px-md-4" id="admin-main-content">
                    <!-- Loaded by child page -->
                </div>
            </div>
        </div>
    `;

    // Logout
    document.getElementById('btn-admin-logout').addEventListener('click', async () => {
        const res = await adminRequest(`${ADMIN_API}?action=logout`);
        if (res.status === 'success') {
            window.location.href = 'login.html';
        }
    });
}

// Check status on DOM load
document.addEventListener('DOMContentLoaded', async () => {
    // Add bootstrap icons link if not present
    if (!document.querySelector('link[href*="bootstrap-icons"]')) {
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css';
        document.head.appendChild(link);
    }

    if (!window.location.pathname.includes('login.html')) {
        const res = await adminRequest(`${ADMIN_API}?action=status`);
        if (res.status === 'success') {
            if (res.logged_in) {
                renderAdminLayout(res.admin);
                // Call individual page init if exists
                if (typeof initPage === 'function') {
                    initPage(res.admin);
                }
            } else {
                window.location.href = 'login.html';
            }
        } else {
            // Show database connection/server error UI nicely
            document.body.className = "bg-dark d-flex align-items-center justify-content-center";
            document.body.style.minHeight = "100vh";
            document.body.innerHTML = `
                <div class="container text-center">
                    <div class="row justify-content-center">
                        <div class="col-md-6 col-lg-5">
                            <div class="border p-4 bg-light shadow text-start">
                                <h4 class="text-uppercase fw-bold text-danger mb-3" style="letter-spacing: 0.05em;">
                                    <i class="bi bi-exclamation-triangle me-2"></i>Lỗi kết nối
                                </h4>
                                <p class="text-muted mb-3" style="font-size: 0.85rem;">
                                    Không thể kết nối tới cơ sở dữ liệu hoặc máy chủ. Vui lòng kiểm tra lại dịch vụ MySQL trong XAMPP (Port 3307).
                                </p>
                                <div class="p-3 bg-secondary bg-opacity-10 border border-secondary border-opacity-25 font-monospace mb-4" style="font-size: 0.75rem; word-break: break-all;">
                                    ${res.message || 'Unknown server error'}
                                </div>
                                <button class="btn btn-zchill w-100 py-3 text-uppercase fw-bold" style="font-size: 0.8rem; letter-spacing: 0.1em;" onclick="window.location.reload()">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Thử lại
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
    }
});
