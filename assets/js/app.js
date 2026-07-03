// Initialize theme immediately to avoid flash
const savedTheme = localStorage.getItem("zchill_theme") || "light";
document.documentElement.setAttribute("data-theme", savedTheme);

// API Base Path
const API_URL = "../backend/api";

// Toast Notification System
function showToast(message, type = "success") {
  // Remove existing toast if any
  const existing = document.querySelector(".zchill-toast");
  if (existing) existing.remove();

  const toast = document.createElement("div");
  toast.className = `zchill-toast`;

  // Icon based on type
  const icon = type === "success" ? "✓" : "✗";
  toast.innerHTML = `<span>${icon}</span> <span>${message}</span>`;

  document.body.appendChild(toast);

  // Trigger transition
  setTimeout(() => {
    toast.classList.add("show");
  }, 100);

  // Auto dismiss
  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 400);
  }, 3000);
}

// Fetch API wrapper
async function apiRequest(endpoint, options = {}) {
  try {
    const response = await fetch(`${API_URL}/${endpoint}`, {
      ...options,
      headers: {
        "Content-Type": "application/json",
        ...options.headers,
      },
    });

    // Handle session timeout/401 redirects
    if (
      response.status === 401 &&
      !endpoint.includes("auth.php?action=status")
    ) {
      showToast("Vui lòng đăng nhập để tiếp tục.", "error");
      // If they are on cart or profile, redirect to login
      if (
        window.location.pathname.includes("cart.html") ||
        window.location.pathname.includes("profile.html")
      ) {
        setTimeout(() => {
          window.location.href = "login.html";
        }, 1000);
      }
      return { status: "error", code: 401 };
    }

    const data = await response.json();
    return data;
  } catch (error) {
    console.error(`API Error on ${endpoint}:`, error);
    return { status: "error", message: "Kết nối máy chủ thất bại." };
  }
}

// Check auth status
async function checkAuthStatus() {
  const res = await apiRequest("auth.php?action=status");
  if (res.status === "success" && res.logged_in) {
    return res.user;
  }
  return null;
}

// Render Header & Footer across all pages
function renderHeader(user) {
  const headerEl = document.getElementById("zchill-header");
  if (!headerEl) return;

  // Count items in LocalStorage cart or database cart
  let cartCount = 0;
  if (user) {
    // Fetch cart count from DB
    fetchCartCountDb();
  } else {
    const cart = JSON.parse(localStorage.getItem("zchill_cart") || "[]");
    cartCount = cart.reduce((total, item) => total + parseInt(item.quantity), 0);
    updateCartBadge(cartCount);
  }

  const currentPath = window.location.pathname;

  headerEl.innerHTML = `
        <nav class="navbar navbar-expand-lg navbar-light sticky-nav">
            <div class="container py-2">
                <a class="navbar-brand" href="index.html">Z-CHILL STUDIO</a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link ${currentPath.includes("index.html") ? "active" : ""}" href="index.html">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link ${currentPath.includes("products.html") && !window.location.search.includes("sale=1") ? "active" : ""}" href="products.html">Collections</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link ${window.location.search.includes("category=streetwear") ? "active" : ""}" href="products.html?category=streetwear">Streetwear</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link ${currentPath.includes("about.html") ? "active" : ""}" href="about.html">About</a>
                        </li>
                        <!-- Dòng thêm mới ở đây -->
                        <li class="nav-item">
                            <a class="nav-link ${currentPath.includes("contact.html") ? "active" : ""}" href="contact.html">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger ${window.location.search.includes("sale=1") ? "active" : ""}" href="products.html?sale=1">SALE</a>
                        </li>

                    </ul>
                    <div class="nav-icons d-flex align-items-center gap-3">
                        <form action="products.html" method="GET" class="d-flex align-items-center border-bottom py-1" style="border-color: var(--border-color) !important;">
                            <input type="text" name="search" placeholder="Search..." class="border-0 bg-transparent" style="width: 120px; font-size: 0.8rem; outline: none;">
                            <button type="submit" class="border-0 bg-transparent p-0"><i class="bi bi-search"></i></button>
                        </form>
                        <a href="wishlist.html" class="btn p-0 position-relative" id="nav-wishlist-btn" title="Danh sách yêu thích">
                            <i class="bi bi-heart" style="font-size: 1.25rem;"></i>
                            <span class="wishlist-badge d-none" id="wishlist-badge-count">0</span>
                        </a>
                        <a href="cart.html" class="btn p-0" id="nav-cart-btn">
                            <i class="bi bi-bag" style="font-size: 1.25rem;"></i>
                            <span class="cart-badge d-none" id="cart-badge-count">0</span>
                        </a>
                        ${user
      ? `
                            <div class="dropdown">
                                <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person" style="font-size: 1.25rem;"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end rounded-0 border-dark mt-2">
                                    <li><a class="dropdown-item py-2" href="profile.html"><i class="bi bi-person-circle me-2"></i>Tài khoản</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item py-2 text-danger" href="#" id="btn-logout"><i class="bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                                </ul>
                            </div>
                        `
      : `
                            <a href="login.html" class="btn p-0"><i class="bi bi-person" style="font-size: 1.25rem;"></i></a>
                        `
    }
                    </div>
                </div>
            </div>
        </nav>
    `;

  // Bind logout event
  const logoutBtn = document.getElementById("btn-logout");
  if (logoutBtn) {
    logoutBtn.addEventListener("click", async (e) => {
      e.preventDefault();
      const res = await apiRequest("auth.php?action=logout");
      if (res.status === "success") {
        showToast("Đăng xuất thành công!");
        localStorage.removeItem("zchill_user");
        setTimeout(() => (window.location.href = "index.html"), 1000);
      }
    });
  }

  // Bind theme toggle event handled globally on DOMContentLoaded
}

function updateCartBadge(count) {
  const badge = document.getElementById("cart-badge-count");
  if (!badge) return;
  if (count > 0) {
    badge.textContent = count;
    badge.classList.remove("d-none");
  } else {
    badge.classList.add("d-none");
  }
}

function updateWishlistBadge(count) {
  const badge = document.getElementById("wishlist-badge-count");
  if (!badge) return;
  if (count > 0) {
    badge.textContent = count;
    badge.classList.remove("d-none");
  } else {
    badge.classList.add("d-none");
  }
}

async function fetchCartCountDb() {
  const res = await apiRequest("cart.php?action=get");
  if (res.status === "success" && res.cart) {
    const count = res.cart.reduce((total, item) => total + parseInt(item.quantity), 0);
    updateCartBadge(count);
  }
}

function renderFooter() {
  const footerEl = document.getElementById("zchill-footer");
  if (!footerEl) return;

  footerEl.innerHTML = `
        <footer class="py-5 mt-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <h6 class="text-uppercase mb-3">Z-CHILL STUDIO</h6>
                        <p class="text-muted mb-3" style="max-width: 300px; font-size: 0.75rem;">
                            Streetwear Essentials For Everyday Culture. Minimalist, premium clothing inspired by modern street elements.
                        </p>
                        <p class="text-dark mb-1" style="font-size: 0.75rem;"><i class="bi bi-geo-alt-fill me-2"></i>27 Đường Vĩnh Lộc, Xã Vĩnh Lộc, Hồ Chí Minh</p>
                        <p class="text-dark mb-1" style="font-size: 0.75rem;"><i class="bi bi-telephone-fill me-2"></i>0909699257</p>
                        <p class="text-dark mb-2" style="font-size: 0.75rem;"><i class="bi bi-envelope-fill me-2"></i>Zchillstudio@gmail.com</p>
                        <p class="text-muted mb-2" style="font-size: 0.65rem; line-height: 1.5;">
                            MST/GPKD: 0317894567 do Sở KH&ĐT TP.HCM cấp ngày 15/06/2026.<br>
                            Đại diện: Đinh Gia Bảo.<br>
                            Sản phẩm & thương hiệu Z-CHILL STUDIO.
                        </p>
                        <div class="mt-2">
                            <span class="badge border border-danger text-danger px-2 py-1 rounded-0" style="font-size: 0.58rem; letter-spacing: 0.05em; font-weight: 700; background: transparent;">WEBSITE PHỤC VỤ MỤC ĐÍCH HỌC TẬP</span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <h6 class="text-uppercase mb-3">Mua Sắm</h6>
                        <ul>
                            <li><a href="products.html?category=streetwear">Streetwear</a></li>
                            <li><a href="products.html?category=ao-thun">Áo thun</a></li>
                            <li><a href="products.html?new=1">New Arrivals</a></li>
                            <li><a href="products.html?sale=1">Flash Sale</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <h6 class="text-uppercase mb-3">Chính Sách</h6>
                        <ul>
                            <li><a href="policy.html?tab=delivery">Giao hàng & Vận chuyển</a></li>
                            <li><a href="policy.html?tab=refund">Chính sách Đổi trả</a></li>
                            <li><a href="policy.html?tab=warranty">Điều kiện Bảo hành</a></li>
                            <li><a href="feedback.html">Đóng góp ý kiến</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <h6 class="text-uppercase mb-3">Bản Đồ Cửa Hàng</h6>
                        <div class="map-container rounded-0" style="height: 150px;">
<iframe src="https://maps.google.com/maps?q=27%20Vinh%20Loc,%20Binh%20Chanh,%20Ho%20Chi%20Minh&t=&z=16&ie=UTF8&iwloc=&output=embed" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
                <hr class="my-4" style="border-color: var(--border-color)">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <span class="copyright-text">© 2026 Z-CHILL STUDIO. All Rights Reserved. Designed by Group 3 - E-commerce.</span>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <div class="d-flex gap-3 justify-content-md-end text-muted align-items-center" style="font-size: 1.25rem;">
                            <button id="theme-toggle-btn" class="border-0 bg-transparent p-0 text-muted d-flex align-items-center" style="cursor: pointer; line-height: 1;" title="Bật/Tắt chế độ tối">
                                <i class="bi ${localStorage.getItem("zchill_theme") === "dark" ? "bi-sun" : "bi-moon"}" id="theme-icon" style="font-size: 1.2rem;"></i>
                            </button>
                            <a href="https://zalo.me/0909699257" target="_blank" title="Zalo"><i class="bi bi-chat-text-fill"></i></a>
                            <a href="https://www.facebook.com/DinhGiaBao.Info" target="_blank" title="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="https://www.instagram.com/zchillstudio/" target="_blank" title="Instagram"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    `;
}

// Sync local storage cart to database cart
async function syncCart(user) {
  if (!user) return;
  const localCart = JSON.parse(localStorage.getItem("zchill_cart") || "[]");
  if (localCart.length > 0) {
    for (const item of localCart) {
      await apiRequest("cart.php?action=add", {
        method: "POST",
        body: JSON.stringify({
          product_id: item.product_id,
          quantity: item.quantity,
          size: item.size,
          color: item.color,
        }),
      });
    }
    localStorage.removeItem("zchill_cart");
  }
}

// Global initialization
document.addEventListener("DOMContentLoaded", async () => {
  // Add bootstrap icons link if not present
  if (!document.querySelector('link[href*="bootstrap-icons"]')) {
    const link = document.createElement("link");
    link.rel = "stylesheet";
    link.href =
      "https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css";
    document.head.appendChild(link);
  }

  const user = await checkAuthStatus();
  renderHeader(user);
  renderFooter();

  // Load wishlist count
  const wishlist = JSON.parse(localStorage.getItem("zchill_wishlist") || "[]");
  updateWishlistBadge(wishlist.length);

  // If logged in, let's sync cart
  if (user) {
    await syncCart(user);
    fetchCartCountDb();
  }

  // Inject Drawer Cart markup
  if (!document.getElementById("cart-drawer")) {
    const drawerHtml = `
      <div class="cart-drawer-overlay" id="cart-drawer-overlay"></div>
      <div class="cart-drawer" id="cart-drawer">
          <div class="cart-drawer-header">
              <h5 class="mb-0 fw-bold text-uppercase" style="font-size: 0.95rem; letter-spacing: 0.05em;">Giỏ hàng nhanh</h5>
              <button type="button" class="btn-close" id="btn-close-drawer" aria-label="Close"></button>
          </div>
          <div class="cart-drawer-body" id="cart-drawer-items">
              <!-- Dynamic content -->
          </div>
          <div class="cart-drawer-footer">
              <div class="d-flex justify-content-between mb-3">
                  <span class="text-uppercase fw-bold" style="font-size: 0.8rem;">Tạm tính:</span>
                  <span class="fw-bold" id="cart-drawer-subtotal">0đ</span>
              </div>
              <a href="cart.html" class="btn btn-zchill-outline w-100 py-2.5 text-uppercase fw-bold mb-2" style="font-size: 0.75rem; letter-spacing: 0.1em; padding: 0.6rem 1rem;">Xem Chi Tiết Giỏ Hàng</a>
              <button id="btn-drawer-checkout" class="btn btn-zchill w-100 py-2.5 text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.1em; padding: 0.6rem 1rem;">Thanh Toán Ngay</button>
          </div>
      </div>
    `;
    const container = document.createElement("div");
    container.innerHTML = drawerHtml;
    document.body.appendChild(container.firstElementChild); // overlay
    document.body.appendChild(container.lastElementChild); // drawer
  }

  // Bind close drawer events
  const closeBtn = document.getElementById("btn-close-drawer");
  const overlay = document.getElementById("cart-drawer-overlay");
  if (closeBtn) closeBtn.addEventListener("click", () => toggleCartDrawer(false));
  if (overlay) overlay.addEventListener("click", () => toggleCartDrawer(false));

  // Intercept nav cart click
  const navCartBtn = document.getElementById("nav-cart-btn");
  if (navCartBtn) {
    navCartBtn.addEventListener("click", (e) => {
      const isCartPage = window.location.pathname.includes("cart.html");
      const isCheckoutPage = window.location.pathname.includes("checkout.html");
      if (!isCartPage && !isCheckoutPage) {
        const drawer = document.getElementById("cart-drawer");
        if (drawer && !drawer.classList.contains("show")) {
          e.preventDefault();
          toggleCartDrawer(true);
        }
      }
    });
  }

  // Bind checkout button in drawer
  const drawerCheckoutBtn = document.getElementById("btn-drawer-checkout");
  if (drawerCheckoutBtn) {
    drawerCheckoutBtn.addEventListener("click", async () => {
      const user = await checkAuthStatus();
      if (!user) {
        showToast("Vui lòng đăng nhập trước khi tiến hành thanh toán.", "error");
        setTimeout(() => {
          window.location.href = "login.html?redirect=cart.html";
        }, 1000);
        return;
      }

      let cartItems = [];
      const res = await apiRequest("cart.php?action=get");
      if (res.status === "success" && res.cart) {
        cartItems = res.cart;
      }

      if (cartItems.length === 0) {
        showToast("Giỏ hàng của bạn đang trống.", "error");
        return;
      }

      // Calculate subtotal
      let subtotal = 0;
      cartItems.forEach(item => {
        const price = item.sale_price !== null && item.sale_price < item.price ? item.sale_price : item.price;
        subtotal += price * item.quantity;
      });

      // Save order summary to sessionStorage
      const checkoutData = {
        items: cartItems.map(item => ({
          product_id: item.product_id,
          name: item.name,
          price: item.sale_price !== null && item.sale_price < item.price ? item.sale_price : item.price,
          quantity: item.quantity,
          size: item.size,
          color: item.color,
          primary_image: item.primary_image
        })),
        subtotal: subtotal,
        discount: 0,
        voucher_code: "",
        final_amount: subtotal
      };

      sessionStorage.setItem("zchill_checkout", JSON.stringify(checkoutData));
      window.location.href = "checkout.html";
    });
  }

  // Initialize scroll animation observer
  initScrollAnimations();

  // Initialize Lucky Spin Wheel
  initLuckySpin();

  // Bind theme toggle event (relocated to footer)
  const themeToggle = document.getElementById("theme-toggle-btn");
  if (themeToggle) {
    themeToggle.addEventListener("click", () => {
      const currentTheme = document.documentElement.getAttribute("data-theme") || "light";
      const newTheme = currentTheme === "dark" ? "light" : "dark";

      document.documentElement.setAttribute("data-theme", newTheme);
      localStorage.setItem("zchill_theme", newTheme);

      const themeIcon = document.getElementById("theme-icon");
      if (themeIcon) {
        themeIcon.className = newTheme === "dark" ? "bi bi-sun" : "bi bi-moon";
      }
    });
  }
});

// Intersection Observer for scroll animation
function initScrollAnimations() {
  const elements = document.querySelectorAll(".animate-fade-in");
  if (elements.length === 0) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("animated");
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px"
  });

  elements.forEach(el => observer.observe(el));
}

// Side Drawer Cart functions
function toggleCartDrawer(open = true) {
  const drawer = document.getElementById("cart-drawer");
  const overlay = document.getElementById("cart-drawer-overlay");
  if (!drawer || !overlay) return;

  if (open) {
    drawer.classList.add("show");
    overlay.classList.add("show");
    loadCartDrawerItems();
  } else {
    drawer.classList.remove("show");
    overlay.classList.remove("show");
  }
}

async function loadCartDrawerItems() {
  const list = document.getElementById("cart-drawer-items");
  const subtotalEl = document.getElementById("cart-drawer-subtotal");
  if (!list || !subtotalEl) return;

  list.innerHTML = `<div class="text-center py-5"><div class="spinner-border text-dark spinner-border-sm" role="status"></div></div>`;

  const user = await checkAuthStatus();
  let cartItems = [];

  if (user) {
    const res = await apiRequest("cart.php?action=get");
    if (res.status === "success" && res.cart) {
      cartItems = res.cart;
    }
  } else {
    cartItems = JSON.parse(localStorage.getItem("zchill_cart") || "[]");
  }

  if (cartItems.length === 0) {
    list.innerHTML = `
      <div class="text-center py-5 text-muted">
        <i class="bi bi-bag-x" style="font-size: 2rem;"></i>
        <p class="mt-2" style="font-size: 0.8rem;">Giỏ hàng của bạn đang trống.</p>
      </div>
    `;
    subtotalEl.textContent = "0đ";
    return;
  }

  let subtotal = 0;
  list.innerHTML = "";

  cartItems.forEach(item => {
    const price = item.sale_price !== null && item.sale_price < item.price ? item.sale_price : item.price;
    subtotal += price * item.quantity;
    const img = item.primary_image || "../assets/images/products/cargo-black-1.jpg";

    list.innerHTML += `
      <div class="d-flex align-items-center gap-3 py-3 border-bottom">
        <img src="${img}" alt="${item.name}" class="object-fit-cover border" style="width: 50px; height: 67px;">
        <div class="flex-grow-1">
          <h6 class="mb-0" style="font-size: 0.78rem; font-weight: 500;">${item.name}</h6>
          <span class="text-muted d-block" style="font-size: 0.7rem;">Size: ${item.size} | Màu: ${item.color}</span>
          <span class="fw-semibold" style="font-size: 0.75rem;">${formatCurrency(price)} x ${item.quantity}</span>
        </div>
        <button class="btn p-0 text-muted" onclick="removeDrawerItem('${item.product_id}', '${item.size}', '${item.color}', ${item.id || null})">
          <i class="bi bi-trash" style="font-size: 0.9rem;"></i>
        </button>
      </div>
    `;
  });

  subtotalEl.textContent = formatCurrency(subtotal);
}

async function removeDrawerItem(productId, size, color, cartId) {
  const user = await checkAuthStatus();
  if (user && cartId) {
    const res = await apiRequest(`cart.php?action=remove&cart_id=${cartId}`);
    if (res.status === "success") {
      showToast("Đã xóa sản phẩm khỏi giỏ hàng.");
      loadCartDrawerItems();
      fetchCartCountDb();
    }
  } else {
    let cartItems = JSON.parse(localStorage.getItem("zchill_cart") || "[]");
    cartItems = cartItems.filter(item => !(item.product_id == productId && item.size === size && item.color === color));
    localStorage.setItem("zchill_cart", JSON.stringify(cartItems));
    showToast("Đã xóa sản phẩm khỏi giỏ hàng.");
    loadCartDrawerItems();

    // Update badge
    const count = cartItems.reduce((total, item) => total + parseInt(item.quantity), 0);
    updateCartBadge(count);
  }
}

// Helper: Format Currency (VND)
function formatCurrency(amount) {
  return new Intl.NumberFormat("vi-VN", {
    style: "currency",
    currency: "VND",
  }).format(amount);
}

// Helper: Parse Query parameters
function getQueryParam(param) {
  const urlParams = new URLSearchParams(window.location.search);
  return urlParams.get(param);
}

// ==========================================
// Lucky Spin Wheel (Vòng Quay May Mắn)
// ==========================================
function initLuckySpin() {
  if (document.getElementById("zchill-spin-launcher")) return;

  // 1. Create and inject launcher button
  const launcher = document.createElement("div");
  launcher.id = "zchill-spin-launcher";
  launcher.className = "spin-launcher";
  launcher.innerHTML = `
    <i class="bi bi-gift"></i>
    <span class="spin-launcher-tooltip">Vòng Quay May Mắn</span>
  `;
  document.body.appendChild(launcher);

  // 2. Create and inject modal overlay
  const overlay = document.createElement("div");
  overlay.id = "zchill-spin-overlay";
  overlay.className = "spin-modal-overlay";
  overlay.innerHTML = `
    <div class="spin-modal-content">
      <button type="button" class="spin-modal-close" id="btn-close-spin"><i class="bi bi-x-lg"></i></button>
      <h4 class="fw-bold mb-1 text-uppercase" style="font-size: 1.1rem; letter-spacing: 0.05em; color: var(--primary-color);">Z-CHILL LUCKY SPIN</h4>
      <p class="text-muted mb-3" id="spin-subtitle" style="font-size: 0.75rem;">Quay ngay nhận quà tặng/voucher giảm giá cực sốc từ Z-Chill Studio!</p>
      
      <div class="wheel-outer-wrapper" id="wheel-container">
        <div class="wheel-pointer"></div>
        <canvas id="spin-wheel-canvas" class="wheel-canvas" width="280" height="280"></canvas>
        <button type="button" class="wheel-spin-btn" id="btn-spin-wheel">SPIN</button>
      </div>
      
      <div id="spin-result-container"></div>
    </div>
  `;
  document.body.appendChild(overlay);

  // 3. Define prizes
  const prizes = [
    { text: "Giảm 10%", code: "WELCOME10", desc: "Giảm 10% mọi đơn hàng", isReal: true },
    { text: "Tiếc quá!", code: "", desc: "Chúc bạn may mắn lần sau", isReal: false },
    { text: "Giảm 15%", code: "ZCHILLFLASH", desc: "Giảm 15% cho đơn từ 300K", isReal: true },
    { text: "Quay lại", code: "", desc: "Thử vận may thêm một lần nữa", isReal: false },
    { text: "Giảm 100K", code: "STREETFIT", desc: "Giảm 100K cho đơn từ 500K", isReal: true },
    { text: "Mất lượt", code: "", desc: "Chúc bạn may mắn lần sau", isReal: false }
  ];

  const canvas = document.getElementById("spin-wheel-canvas");
  const ctx = canvas.getContext("2d");
  const spinBtn = document.getElementById("btn-spin-wheel");
  const resultContainer = document.getElementById("spin-result-container");
  const subtitle = document.getElementById("spin-subtitle");

  let currentAngle = 0;
  let isSpinning = false;
  let attemptCount = 0;

  // Colors adaptation
  function getThemeColors() {
    const isDark = document.documentElement.getAttribute("data-theme") === "dark";
    return {
      primary: isDark ? "#ffffff" : "#000000",
      secondary: isDark ? "#121212" : "#ffffff",
      accent: "#e83e8c",
      mutedBg: isDark ? "#1e1e1e" : "#f8f9fa",
      mutedText: isDark ? "#a0a0a0" : "#555555"
    };
  }

  // Draw wheel function
  function drawWheel(angleOffset = 0) {
    const colors = getThemeColors();
    const segments = prizes.length;
    const arcSize = (2 * Math.PI) / segments;

    ctx.clearRect(0, 0, 280, 280);

    for (let i = 0; i < segments; i++) {
      const startAngle = i * arcSize + angleOffset;
      const endAngle = startAngle + arcSize;

      // Color pattern: Segment 0, 4 (black/white), Segment 2 (accent/pink), Fillers (mutedBg)
      let segmentBg = colors.mutedBg;
      let segmentText = colors.mutedText;

      if (i === 0 || i === 4) {
        segmentBg = colors.primary;
        segmentText = colors.secondary;
      } else if (i === 2) {
        segmentBg = colors.accent;
        segmentText = "#ffffff";
      }

      ctx.beginPath();
      ctx.moveTo(140, 140);
      ctx.arc(140, 140, 135, startAngle, endAngle);
      ctx.fillStyle = segmentBg;
      ctx.fill();
      ctx.lineWidth = 1.5;
      ctx.strokeStyle = colors.primary;
      ctx.stroke();

      // Text rotation and placement
      ctx.save();
      ctx.translate(140, 140);
      ctx.rotate(startAngle + arcSize / 2);
      ctx.textAlign = "right";
      ctx.fillStyle = segmentText;
      ctx.font = "bold 11px Inter, sans-serif";
      ctx.fillText(prizes[i].text, 120, 4);
      ctx.restore();
    }

    // Draw inner circle center point
    ctx.beginPath();
    ctx.arc(140, 140, 32, 0, 2 * Math.PI);
    ctx.fillStyle = colors.primary;
    ctx.fill();
    ctx.lineWidth = 2;
    ctx.strokeStyle = colors.secondary;
    ctx.stroke();
  }

  // Draw initial state
  drawWheel(0);

  // Redraw when theme changes
  const observer = new MutationObserver(() => {
    if (!isSpinning) {
      drawWheel(currentAngle);
    }
  });
  observer.observe(document.documentElement, { attributes: true, attributeFilter: ["data-theme"] });

  // 4. Check if already won
  function checkSpunStatus() {
    const hasWon = localStorage.getItem("zchill_spin_has_won");
    const code = localStorage.getItem("zchill_spin_coupon_code");

    if (hasWon && code) {
      const prize = prizes.find(p => p.code === code) || prizes[0];

      document.getElementById("wheel-container").style.display = "none";
      subtitle.textContent = "Bạn đã tham gia Vòng Quay May Mắn!";

      resultContainer.innerHTML = `
        <div class="alert alert-info py-2" style="font-size: 0.78rem;">Bạn đã nhận phần quà của mình cho ngày hôm nay!</div>
        <div class="spin-voucher-card">
          <div class="text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05em; color: var(--primary-color);">Quà tặng của bạn</div>
          <div class="spin-voucher-code">${code}</div>
          <div class="spin-voucher-desc">${prize.desc}</div>
        </div>
        <div class="d-flex gap-2 justify-content-center mt-3">
          <button class="btn btn-zchill-outline btn-sm py-2 px-3 text-uppercase" id="btn-copy-code" style="font-size: 0.7rem;"><i class="bi bi-copy me-1"></i>Sao chép</button>
          <button class="btn btn-zchill btn-sm py-2 px-3 text-uppercase" id="btn-apply-now" style="font-size: 0.7rem;"><i class="bi bi-cart me-1"></i>Áp dụng ngay</button>
        </div>
      `;

      document.getElementById("btn-copy-code").addEventListener("click", () => {
        navigator.clipboard.writeText(code);
        showToast("Đã sao chép mã giảm giá thành công!");
      });
      document.getElementById("btn-apply-now").addEventListener("click", () => {
        localStorage.setItem("zchill_pending_voucher", code);
        showToast("Đang áp dụng mã giảm giá và chuyển hướng...");
        setTimeout(() => {
          window.location.href = "cart.html";
        }, 800);
      });
    } else {
      document.getElementById("wheel-container").style.display = "flex";
      resultContainer.innerHTML = "";
    }
  }

  // Close and open actions
  const showModal = () => {
    checkSpunStatus();
    overlay.classList.add("show");
  };
  const hideModal = () => {
    overlay.classList.remove("show");
  };

  launcher.addEventListener("click", showModal);
  document.getElementById("btn-close-spin").addEventListener("click", hideModal);
  overlay.addEventListener("click", (e) => {
    if (e.target === overlay) hideModal();
  });

  // 5. Spin Wheel Physics Trigger
  spinBtn.addEventListener("click", () => {
    if (isSpinning) return;

    let targetIndex;
    attemptCount++;

    if (attemptCount === 1) {
      const roll = Math.random();
      if (roll < 0.65) {
        const realIndices = [0, 2, 4];
        targetIndex = realIndices[Math.floor(Math.random() * realIndices.length)];
      } else {
        const fillerIndices = [1, 3, 5];
        targetIndex = fillerIndices[Math.floor(Math.random() * fillerIndices.length)];
      }
    } else {
      const realIndices = [0, 2, 4];
      targetIndex = realIndices[Math.floor(Math.random() * realIndices.length)];
    }

    spinBtn.disabled = true;
    isSpinning = true;

    const arcSize = (2 * Math.PI) / prizes.length;
    const centerAngle = (targetIndex + 0.5) * arcSize;
    const targetOffset = 1.5 * Math.PI - centerAngle;

    const startAngle = currentAngle % (2 * Math.PI);
    const totalSpin = 2 * Math.PI * 7 + targetOffset - startAngle;

    const duration = 4000;
    const startTime = performance.now();

    function animate(timestamp) {
      const elapsed = timestamp - startTime;
      const progress = Math.min(elapsed / duration, 1);

      const easeProgress = 1 - Math.pow(1 - progress, 3);
      currentAngle = startAngle + totalSpin * easeProgress;

      drawWheel(currentAngle);

      if (progress < 1) {
        requestAnimationFrame(animate);
      } else {
        isSpinning = false;
        handleSpinResult(targetIndex);
      }
    }

    requestAnimationFrame(animate);
  });

  function handleSpinResult(index) {
    const prize = prizes[index];

    if (prize.isReal) {
      localStorage.setItem("zchill_spin_has_won", "true");
      localStorage.setItem("zchill_spin_coupon_code", prize.code);

      setTimeout(() => {
        showToast(`Chúc mừng! Bạn đã trúng ${prize.text}!`);
        checkSpunStatus();
      }, 500);
    } else {
      setTimeout(() => {
        resultContainer.innerHTML = `
          <div class="alert alert-warning py-2 mb-2" style="font-size: 0.78rem;">${prize.desc}!</div>
          <p class="text-muted" style="font-size: 0.72rem;">Nhưng Z-Chill dành riêng cho bạn thêm 1 cơ hội quay nữa để lấy voucher!</p>
        `;
        spinBtn.disabled = false;
        showToast("Bạn có thêm 1 lượt quay miễn phí!", "error");
      }, 500);
    }
  }
}
