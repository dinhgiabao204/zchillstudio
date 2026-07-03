<?php
// C:\xampp\htdocs\zchillstudio222\frontend\product-detail.php
require_once '../backend/config/db.php';
// Override JSON content-type from db.php to render as HTML
header("Content-Type: text/html; charset=UTF-8");

require_once '../backend/models/Product.php';
require_once '../backend/models/Review.php';
require_once '../backend/models/Comment.php';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: products.html');
    exit;
}

$product = Product::getBySlug($conn, $slug);
if (!$product) {
    header('Location: products.html');
    exit;
}
$product['reviews'] = Review::getByProduct($conn, $product['id']);
$product['comments'] = Comment::getByProduct($conn, $product['id']);

// Fetch related products (same category, limit 4, excluding current product)
$relatedStmt = $conn->prepare("
    SELECT p.*, c.name as category_name,
           (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.category_id = ? AND p.id != ? 
    LIMIT 4
");
$relatedStmt->execute([$product['category_id'], $product['id']]);
$relatedProducts = $relatedStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> | Z-Chill Studio</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div id="zchill-header"></div>

    <section class="py-5">
        <div class="container">
            <!-- Breadcrumbs -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb mb-0 text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.1em;">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item"><a href="products.html">Collections</a></li>
                    <li class="breadcrumb-item active" id="breadcrumb-product-name" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
                </ol>
            </nav>

            <div class="row g-5">
                <!-- Gallery Section -->
                <div class="col-lg-6">
                    <div class="gallery-main-wrapper" id="zoom-wrapper">
                        <?php 
                        $mainImg = count($product['images']) > 0 ? $product['images'][0]['image_path'] : '../assets/images/products/essential_white.jpg';
                        ?>
                        <img id="main-product-img" src="<?php echo htmlspecialchars($mainImg); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="gallery-thumbs" id="gallery-thumbs">
                        <!-- Loaded dynamically -->
                    </div>
                </div>

                <!-- Product Info Section -->
                <div class="col-lg-6">
                    <span class="text-uppercase text-muted fw-bold" style="font-size: 0.75rem; letter-spacing: 0.15em;" id="product-detail-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    <h1 class="h3 my-2" id="product-detail-name"><?php echo htmlspecialchars($product['name']); ?></h1>
                    
                    <div class="product-price-wrapper my-3">
                        <?php 
                        $hasSale = $product['sale_price'] !== null && $product['sale_price'] < $product['price'];
                        $priceToDisplay = $hasSale ? $product['sale_price'] : $product['price'];
                        ?>
                        <span class="fs-4 fw-bold" id="product-detail-price"><?php echo number_format($priceToDisplay, 0, ',', '.') . 'đ'; ?></span>
                        <span class="text-muted text-decoration-line-through <?php echo $hasSale ? '' : 'd-none'; ?>" id="product-detail-old-price"><?php echo number_format($product['price'], 0, ',', '.') . 'đ'; ?></span>
                    </div>

                    <p class="text-muted" style="font-size: 0.85rem;" id="product-detail-desc">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>

                    <hr class="my-4" style="border-color: var(--border-color)">

                    <!-- Color Selector -->
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-semibold mb-2" style="font-size: 0.75rem; letter-spacing: 0.1em;">Màu sắc:</h6>
                        <div class="color-selector" id="product-colors">
                            <!-- Loaded dynamically -->
                        </div>
                    </div>

                    <!-- Size Selector -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="text-uppercase fw-semibold mb-0" style="font-size: 0.75rem; letter-spacing: 0.1em;">Kích cỡ:</h6>
                            <a href="#" class="text-decoration-underline text-muted" style="font-size: 0.75rem;" data-bs-toggle="modal" data-bs-target="#sizeGuideModal">
                                <i class="bi bi-ruler me-1"></i>Xem Bảng Size
                            </a>
                        </div>
                        <div class="size-selector" id="product-sizes">
                            <!-- Loaded dynamically -->
                        </div>
                    </div>

                    <!-- Size Recommender Widget -->
                    <div class="size-recommender-container p-3 border mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-magic text-danger" style="font-size: 1rem;"></i>
                            <h6 class="mb-0 text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05em;">Gợi ý chọn Size thông minh</h6>
                        </div>
                        <div class="row g-2 size-recommender-inputs mb-2">
                            <div class="col-6">
                                <input type="number" id="recommender-height" class="form-control form-control-sm" placeholder="Chiều cao (cm)" min="100" max="220">
                            </div>
                            <div class="col-6">
                                <input type="number" id="recommender-weight" class="form-control form-control-sm" placeholder="Cân nặng (kg)" min="30" max="150">
                            </div>
                        </div>
                        <div id="recommender-result" class="text-muted" style="font-size: 0.75rem; line-height: 1.4;">
                            Nhập chiều cao và cân nặng để tìm size phù hợp nhất với bạn.
                        </div>
                    </div>

                    <!-- Quantity Picker -->
                    <div class="mb-4">
                        <h6 class="text-uppercase fw-semibold mb-2" style="font-size: 0.75rem; letter-spacing: 0.1em;">Số lượng:</h6>
                        <div class="cart-quantity-selector">
                            <button class="cart-quantity-btn" id="btn-qty-minus">-</button>
                            <input type="number" class="cart-quantity-input" id="qty-input" value="1" min="1">
                            <button class="cart-quantity-btn" id="btn-qty-plus">+</button>
                        </div>
                    </div>

                    <!-- Action buttons -->
                    <div class="d-flex gap-3 mt-4">
                        <button class="btn btn-zchill flex-grow-1 py-3" id="btn-add-to-cart">Thêm Vào Giỏ Hàng</button>
                        <button class="btn btn-zchill-outline py-3 px-4 d-flex align-items-center justify-content-center" id="btn-add-to-wishlist" title="Thêm vào yêu thích">
                            <i class="bi bi-heart" id="wishlist-btn-icon" style="font-size: 1.2rem;"></i>
                        </button>
                    </div>

                    <hr class="my-4" style="border-color: var(--border-color)">
                    <div class="d-flex flex-column gap-2 text-muted" style="font-size: 0.75rem;">
                        <span><i class="bi bi-truck me-2"></i>Giao hàng nhanh toàn quốc (2 - 4 ngày làm việc)</span>
                        <span><i class="bi bi-arrow-left-right me-2"></i>Đổi trả miễn phí trong vòng 7 ngày</span>
                        <span><i class="bi bi-shield-check me-2"></i>Bảo hành chính hãng 100% từ Z-Chill Studio</span>
                    </div>
                </div>
            </div>

            <!-- Reviews and Q&A Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <ul class="nav nav-tabs border-dark" id="product-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-0 text-uppercase text-dark" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button" role="tab">Đánh Giá khách hàng (<span id="reviews-count-badge">0</span>)</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-0 text-uppercase text-dark" id="comments-tab" data-bs-toggle="tab" data-bs-target="#comments-pane" type="button" role="tab">Hỏi đáp & Bình luận</button>
                        </li>
                    </ul>
                    
                    <div class="tab-content border-start border-end border-bottom p-4" id="product-tabs-content">
                        <!-- Reviews Pane -->
                        <div class="tab-pane fade show active" id="reviews-pane" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-7" id="reviews-list-container">
                                    <!-- Reviews list loaded dynamically -->
                                </div>
                                <div class="col-lg-5 border-start ps-lg-4 mt-4 mt-lg-0">
                                    <h5 class="h6 mb-3 text-uppercase">Viết đánh giá của bạn</h5>
                                    <form id="review-form">
                                        <div class="mb-3">
                                            <label class="form-label text-muted" style="font-size: 0.8rem;">Đánh giá của bạn *</label>
                                            <div class="rating-stars fs-4" id="review-stars-picker" style="cursor: pointer;">
                                                <i class="bi bi-star" data-rating="1"></i>
                                                <i class="bi bi-star" data-rating="2"></i>
                                                <i class="bi bi-star" data-rating="3"></i>
                                                <i class="bi bi-star" data-rating="4"></i>
                                                <i class="bi bi-star" data-rating="5"></i>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="review-text" class="form-label text-muted" style="font-size: 0.8rem;">Ý kiến nhận xét *</label>
                                            <textarea class="form-control" id="review-text" rows="4" required placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm này..."></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-zchill py-2 btn-sm">Gửi Đánh Giá</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Comments Pane -->
                        <div class="tab-pane fade" id="comments-pane" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-7" id="comments-list-container">
                                    <!-- Comments list loaded dynamically -->
                                </div>
                                <div class="col-lg-5 border-start ps-lg-4 mt-4 mt-lg-0">
                                    <h5 class="h6 mb-3 text-uppercase">Đặt câu hỏi / Bình luận</h5>
                                    <form id="comment-form">
                                        <div class="mb-3">
                                            <label for="comment-text" class="form-label text-muted" style="font-size: 0.8rem;">Nội dung bình luận *</label>
                                            <textarea class="form-control" id="comment-text" rows="4" required placeholder="Nhập thắc mắc hoặc câu hỏi của bạn về size, chất liệu..."></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-zchill py-2 btn-sm">Gửi Bình Luận</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products Section -->
    <?php if (!empty($relatedProducts)): ?>
    <section class="py-5 border-top" style="border-color: var(--border-color) !important;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="h4 text-uppercase fw-bold mb-2" style="letter-spacing: 0.1em;">Sản phẩm liên quan</h2>
                <p class="text-muted" style="font-size: 0.8rem;">Có thể bạn cũng thích những mẫu sản phẩm này</p>
            </div>
            <div class="row g-4">
                <?php foreach ($relatedProducts as $related): ?>
                    <?php 
                    $relHasSale = $related['sale_price'] !== null && $related['sale_price'] < $related['price'];
                    $relPrice = $relHasSale ? $related['sale_price'] : $related['price'];
                    $relImage = $related['primary_image'] ?: '../assets/images/products/cargo-black-1.jpg';
                    $relBadge = ($related['is_sale'] == 1 || $relHasSale) ? '<span class="product-badge badge-sale">SALE</span>' : ($related['is_new'] == 1 ? '<span class="product-badge badge-new">NEW</span>' : '');
                    ?>
                    <div class="col-6 col-md-3">
                        <div class="product-card">
                            <a href="product-detail.php?slug=<?php echo htmlspecialchars($related['slug']); ?>">
                                <div class="product-img-wrapper">
                                    <?php echo $relBadge; ?>
                                    <img src="<?php echo htmlspecialchars($relImage); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">
                                    <div class="product-quick-view">Quick View</div>
                                </div>
                            </a>
                            <div class="product-info">
                                <span class="product-category"><?php echo htmlspecialchars($related['category_name'] ?: 'Collection'); ?></span>
                                <a href="product-detail.php?slug=<?php echo htmlspecialchars($related['slug']); ?>"><h3 class="product-name"><?php echo htmlspecialchars($related['name']); ?></h3></a>
                                <div class="product-price-wrapper">
                                    <span class="product-price"><?php echo number_format($relPrice, 0, ',', '.') . 'đ'; ?></span>
                                    <?php if ($relHasSale): ?>
                                        <span class="product-price-old"><?php echo number_format($related['price'], 0, ',', '.') . 'đ'; ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <div id="zchill-footer"></div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/app.js"></script>
    <script>
        let product = <?php echo json_encode($product); ?>;
        let selectedSize = '';
        let selectedColor = '';
        let ratingValue = 0;

        document.addEventListener('DOMContentLoaded', async () => {
            if (!product) {
                window.location.href = 'products.html';
                return;
            }

            renderProductDetails();

            // Set up quantity buttons
            const qtyInput = document.getElementById('qty-input');
            document.getElementById('btn-qty-plus').addEventListener('click', () => {
                qtyInput.value = parseInt(qtyInput.value) + 1;
            });
            document.getElementById('btn-qty-minus').addEventListener('click', () => {
                if (qtyInput.value > 1) qtyInput.value = parseInt(qtyInput.value) - 1;
            });

            // Add to cart event
            document.getElementById('btn-add-to-cart').addEventListener('click', addToCartHandler);

            // Add to wishlist event
            const wishlistBtn = document.getElementById('btn-add-to-wishlist');
            if (wishlistBtn) {
                wishlistBtn.addEventListener('click', toggleWishlistHandler);
                updateWishlistBtnState();
            }

            // Bind size recommender listeners
            const heightInput = document.getElementById('recommender-height');
            const weightInput = document.getElementById('recommender-weight');
            if (heightInput && weightInput) {
                heightInput.addEventListener('input', calculateRecommendedSize);
                weightInput.addEventListener('input', calculateRecommendedSize);
            }

            // Review star picker
            const stars = document.querySelectorAll('#review-stars-picker i');
            stars.forEach(star => {
                star.addEventListener('click', () => {
                    ratingValue = parseInt(star.dataset.rating);
                    stars.forEach((s, idx) => {
                        if (idx < ratingValue) {
                            s.className = 'bi bi-star-fill';
                        } else {
                            s.className = 'bi bi-star';
                        }
                    });
                });
            });

            // Review submit form
            document.getElementById('review-form').addEventListener('submit', submitReviewHandler);

            // Comment submit form
            document.getElementById('comment-form').addEventListener('submit', submitCommentHandler);
        });

        function renderProductDetails() {
            document.title = `${product.name} | Z-Chill Studio`;
            document.getElementById('breadcrumb-product-name').textContent = product.name;
            document.getElementById('product-detail-category').textContent = product.category_name;
            document.getElementById('product-detail-name').textContent = product.name;
            document.getElementById('product-detail-desc').textContent = product.description;

            // Price rendering
            const hasSale = product.sale_price !== null && product.sale_price < product.price;
            document.getElementById('product-detail-price').textContent = formatCurrency(hasSale ? product.sale_price : product.price);
            if (hasSale) {
                document.getElementById('product-detail-old-price').textContent = formatCurrency(product.price);
                document.getElementById('product-detail-old-price').classList.remove('d-none');
            } else {
                document.getElementById('product-detail-old-price').classList.add('d-none');
            }

            // Images rendering
            const mainImg = document.getElementById('main-product-img');
            mainImg.src = product.images.length > 0 ? product.images[0].image_path : '../assets/images/products/essential_white.jpg';
            
            // Set up image zoom
            setupImageZoom();

            // Render thumbnails
            const thumbsContainer = document.getElementById('gallery-thumbs');
            thumbsContainer.innerHTML = '';
            product.images.forEach((img, idx) => {
                thumbsContainer.innerHTML += `
                    <div class="thumb-item ${idx === 0 ? 'active' : ''}" data-path="${img.image_path}">
                        <img src="${img.image_path}" alt="Thumb Image">
                    </div>
                `;
            });

            // Bind thumbnail clicks
            document.querySelectorAll('.thumb-item').forEach(thumb => {
                thumb.addEventListener('click', () => {
                    document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
                    thumb.classList.add('active');
                    mainImg.src = thumb.dataset.path;
                });
            });

            // Size Selector rendering
            const sizesContainer = document.getElementById('product-sizes');
            sizesContainer.innerHTML = '';
            if (product.sizes) {
                const sizesArray = product.sizes.split(',');
                sizesArray.forEach(sz => {
                    sizesContainer.innerHTML += `<div class="size-option" data-size="${sz.trim()}">${sz.trim()}</div>`;
                });

                document.querySelectorAll('#product-sizes .size-option').forEach(opt => {
                    opt.addEventListener('click', () => {
                        document.querySelectorAll('#product-sizes .size-option').forEach(o => o.classList.remove('active'));
                        opt.classList.add('active');
                        selectedSize = opt.dataset.size;
                    });
                });
            }

            // Color Selector rendering
            const colorsContainer = document.getElementById('product-colors');
            colorsContainer.innerHTML = '';
            if (product.colors) {
                const colorsArray = product.colors.split(',');
                colorsArray.forEach(col => {
                    const cleanColor = col.trim();
                    // Get CSS color value (mapping to hex codes or fallback to name)
                    const colorMap = {
                        'black': '#000000',
                        'white': '#ffffff',
                        'grey': '#808080',
                        'olive': '#556B2F',
                        'navy': '#000080',
                        'charcoal': '#36454F',
                        'cream': '#FFFDD0',
                        'sage': '#8F9779',
                        'beige': '#f5f5dc',
                        'pink': '#ffc0cb',
                        'brown': '#8B4513',
                        'off-white': '#fdfbf7'
                    };
                    const colorKey = cleanColor.toLowerCase();
                    const cssColor = colorMap[colorKey] || colorKey;
                    colorsContainer.innerHTML += `
                        <div class="color-option" style="background-color: ${cssColor};" data-color="${cleanColor}" title="${cleanColor}"></div>
                    `;
                });

                document.querySelectorAll('#product-colors .color-option').forEach(opt => {
                    opt.addEventListener('click', () => {
                        document.querySelectorAll('#product-colors .color-option').forEach(o => o.classList.remove('active'));
                        opt.classList.add('active');
                        selectedColor = opt.dataset.color;
                    });
                });
            }

            // Reviews count badge
            document.getElementById('reviews-count-badge').textContent = product.reviews ? product.reviews.length : 0;

            // Render Reviews list
            renderReviews();

            // Render Comments list
            renderComments();
        }

        function setupImageZoom() {
            const zoomWrapper = document.getElementById('zoom-wrapper');
            const mainImg = document.getElementById('main-product-img');

            zoomWrapper.addEventListener('mousemove', (e) => {
                const rect = zoomWrapper.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                mainImg.style.transformOrigin = `${x}px ${y}px`;
                mainImg.style.transform = 'scale(2.2)';
            });

            zoomWrapper.addEventListener('mouseleave', () => {
                mainImg.style.transformOrigin = 'center center';
                mainImg.style.transform = 'scale(1)';
            });
        }

        function renderReviews() {
            const container = document.getElementById('reviews-list-container');
            container.innerHTML = '';

            if (!product.reviews || product.reviews.length === 0) {
                container.innerHTML = `<p class="text-muted py-3">Chưa có đánh giá nào cho sản phẩm này.</p>`;
                return;
            }

            product.reviews.forEach(rev => {
                let starsHtml = '';
                for (let i = 1; i <= 5; i++) {
                    starsHtml += `<i class="bi bi-star${i <= rev.rating ? '-fill' : ''}"></i>`;
                }

                container.innerHTML += `
                    <div class="review-item">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0" style="font-size: 0.85rem;">${rev.full_name || rev.username}</h6>
                            <span class="text-muted" style="font-size: 0.75rem;">${new Date(rev.created_at).toLocaleDateString('vi-VN')}</span>
                        </div>
                        <div class="rating-stars mb-2" style="font-size: 0.75rem;">${starsHtml}</div>
                        <p class="text-muted mb-0" style="font-size: 0.8rem;">${rev.review_text}</p>
                    </div>
                `;
            });
        }

        function renderComments() {
            const container = document.getElementById('comments-list-container');
            container.innerHTML = '';

            if (!product.comments || product.comments.length === 0) {
                container.innerHTML = `<p class="text-muted py-3">Chưa có thắc mắc nào. Hãy đặt câu hỏi đầu tiên!</p>`;
                return;
            }

            product.comments.forEach(com => {
                let repliesHtml = '';
                if (com.replies && com.replies.length > 0) {
                    com.replies.forEach(rep => {
                        repliesHtml += `
                            <div class="admin-reply">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="mb-0 text-uppercase text-danger" style="font-size: 0.75rem; letter-spacing: 0.05em;"><i class="bi bi-patch-check-fill me-1"></i>Z-Chill Admin (${rep.admin_name})</h6>
                                    <span class="text-muted" style="font-size: 0.7rem;">${new Date(rep.created_at).toLocaleDateString('vi-VN')}</span>
                                </div>
                                <p class="mb-0" style="font-size: 0.78rem;">${rep.comment_text}</p>
                            </div>
                        `;
                    });
                }

                container.innerHTML += `
                    <div class="comment-item">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0" style="font-size: 0.85rem;">${com.user_name || com.user_uname}</h6>
                            <span class="text-muted" style="font-size: 0.75rem;">${new Date(com.created_at).toLocaleDateString('vi-VN')}</span>
                        </div>
                        <p class="text-muted mb-2" style="font-size: 0.8rem;">${com.comment_text}</p>
                        ${repliesHtml}
                    </div>
                `;
            });
        }

        // Recommended size calculator logic
        function calculateRecommendedSize() {
            const height = parseFloat(document.getElementById('recommender-height').value);
            const weight = parseFloat(document.getElementById('recommender-weight').value);
            const resultEl = document.getElementById('recommender-result');

            if (isNaN(height) || isNaN(weight) || height < 100 || weight < 30) {
                resultEl.innerHTML = 'Nhập chiều cao và cân nặng để tìm size phù hợp nhất với bạn.';
                resultEl.className = 'text-muted';
                return;
            }

            let sizeHeight = 'S';
            if (height >= 180) sizeHeight = 'XL';
            else if (height >= 173) sizeHeight = 'L';
            else if (height >= 165) sizeHeight = 'M';

            let sizeWeight = 'S';
            if (weight >= 76) sizeWeight = 'XL';
            else if (weight >= 66) sizeWeight = 'L';
            else if (weight >= 56) sizeWeight = 'M';

            const sizes = ['S', 'M', 'L', 'XL'];
            const idxH = sizes.indexOf(sizeHeight);
            const idxW = sizes.indexOf(sizeWeight);
            const recommendedIndex = Math.max(idxH, idxW);
            const recommendedSize = sizes[recommendedIndex];

            resultEl.innerHTML = `Size khuyên dùng dành cho bạn là <strong class="text-danger">${recommendedSize}</strong>.`;
            resultEl.className = 'text-dark fw-semibold';

            // Auto-select size option in selector if exists
            const sizeOption = document.querySelector(`#product-sizes .size-option[data-size="${recommendedSize}"]`);
            if (sizeOption) {
                sizeOption.click();
            }
        }

        // Add to Cart handler
        async function addToCartHandler() {
            if (!selectedSize || !selectedColor) {
                showToast("Vui lòng chọn kích cỡ và màu sắc trước khi thêm vào giỏ hàng.", "error");
                return;
            }

            const qty = parseInt(document.getElementById('qty-input').value);
            const user = await checkAuthStatus();

            if (user) {
                // Logged in: API Add to database cart
                const res = await apiRequest('cart.php?action=add', {
                    method: 'POST',
                    body: JSON.stringify({
                        product_id: product.id,
                        quantity: qty,
                        size: selectedSize,
                        color: selectedColor
                    })
                });

                if (res.status === 'success') {
                    showToast("Đã thêm sản phẩm vào giỏ hàng!");
                    fetchCartCountDb();
                    if (typeof toggleCartDrawer === 'function') toggleCartDrawer(true);
                } else {
                    showToast(res.message || "Không thể thêm vào giỏ hàng.", "error");
                }
            } else {
                // Guest: Add to LocalStorage cart
                const cart = JSON.parse(localStorage.getItem('zchill_cart') || '[]');
                const existing = cart.find(item => item.product_id === product.id && item.size === selectedSize && item.color === selectedColor);

                if (existing) {
                    existing.quantity += qty;
                } else {
                    cart.push({
                        product_id: product.id,
                        name: product.name,
                        price: product.price,
                        sale_price: product.sale_price,
                        slug: product.slug,
                        primary_image: product.images.length > 0 ? product.images[0].image_path : '../assets/images/products/essential_white.jpg',
                        quantity: qty,
                        size: selectedSize,
                        color: selectedColor
                    });
                }

                localStorage.setItem('zchill_cart', JSON.stringify(cart));
                showToast("Đã thêm sản phẩm vào giỏ hàng!");
                
                // Update badge
                const count = cart.reduce((total, item) => total + parseInt(item.quantity), 0);
                updateCartBadge(count);
                if (typeof toggleCartDrawer === 'function') toggleCartDrawer(true);
            }
        }

        // Review submit handler
        async function submitReviewHandler(e) {
            e.preventDefault();
            const user = await checkAuthStatus();
            if (!user) {
                showToast("Vui lòng đăng nhập để gửi đánh giá sản phẩm.", "error");
                return;
            }

            if (ratingValue === 0) {
                showToast("Vui lòng chọn số sao đánh giá (1-5).", "error");
                return;
            }

            const reviewText = document.getElementById('review-text').value;

            const res = await apiRequest('reviews.php?action=create', {
                method: 'POST',
                body: JSON.stringify({
                    product_id: product.id,
                    rating: ratingValue,
                    review_text: reviewText
                })
            });

            if (res.status === 'success') {
                showToast("Cảm ơn bạn đã gửi đánh giá!");
                document.getElementById('review-text').value = '';
                // Refresh product review list
                const refreshRes = await apiRequest(`products.php?action=detail&slug=${product.slug}`);
                if (refreshRes.status === 'success') {
                    product.reviews = refreshRes.product.reviews;
                    document.getElementById('reviews-count-badge').textContent = product.reviews.length;
                    renderReviews();
                }
            } else {
                showToast(res.message || "Gửi đánh giá thất bại.", "error");
            }
        }

        // Comment submit handler
        async function submitCommentHandler(e) {
            e.preventDefault();
            const user = await checkAuthStatus();
            if (!user) {
                showToast("Vui lòng đăng nhập để viết bình luận.", "error");
                return;
            }

            const commentText = document.getElementById('comment-text').value;

            const res = await apiRequest('comments.php?action=create', {
                method: 'POST',
                body: JSON.stringify({
                    product_id: product.id,
                    comment_text: commentText
                })
            });

            if (res.status === 'success') {
                showToast("Đã gửi bình luận của bạn!");
                document.getElementById('comment-text').value = '';
                // Refresh product comment list
                const refreshRes = await apiRequest(`products.php?action=detail&slug=${product.slug}`);
                if (refreshRes.status === 'success') {
                    product.comments = refreshRes.product.comments;
                    renderComments();
                }
            } else {
                showToast(res.message || "Gửi bình luận thất bại.", "error");
            }
        }

        // Wishlist functions
        function updateWishlistBtnState() {
            const wishlist = JSON.parse(localStorage.getItem('zchill_wishlist') || '[]');
            const isInWishlist = wishlist.some(item => item.id === product.id);
            const icon = document.getElementById('wishlist-btn-icon');
            const btn = document.getElementById('btn-add-to-wishlist');
            if (icon && btn) {
                if (isInWishlist) {
                    icon.className = 'bi bi-heart-fill text-danger';
                    btn.classList.add('border-danger');
                } else {
                    icon.className = 'bi bi-heart';
                    btn.classList.remove('border-danger');
                }
            }
        }

        function toggleWishlistHandler() {
            let wishlist = JSON.parse(localStorage.getItem('zchill_wishlist') || '[]');
            const index = wishlist.findIndex(item => item.id === product.id);
            if (index > -1) {
                // Remove from wishlist
                wishlist.splice(index, 1);
                showToast("Đã xóa sản phẩm khỏi danh sách yêu thích.");
            } else {
                // Add to wishlist
                wishlist.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    sale_price: product.sale_price,
                    slug: product.slug,
                    primary_image: product.images.length > 0 ? product.images[0].image_path : '../assets/images/products/essential_white.jpg'
                });
                showToast("Đã thêm sản phẩm vào danh sách yêu thích!");
            }
            localStorage.setItem('zchill_wishlist', JSON.stringify(wishlist));
            updateWishlistBtnState();
            if (typeof updateWishlistBadge === 'function') {
                updateWishlistBadge(wishlist.length);
            }
        }
    </script>
    
    <!-- Size Guide Modal -->
    <div class="modal fade" id="sizeGuideModal" tabindex="-1" aria-labelledby="sizeGuideModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-0 border-dark">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title text-uppercase fw-bold" id="sizeGuideModalLabel" style="font-size: 0.9rem; letter-spacing: 0.1em;"><i class="bi bi-ruler me-2"></i>Bảng Size Hướng Dẫn</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <img src="../assets/images/products/bangsize.jpg" class="img-fluid border" alt="Bảng Size Hướng Dẫn">
                </div>
            </div>
        </div>
    </div>
</body>
</html>
