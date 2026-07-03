-- USE `zchill_db`;


-- Seed Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Streetwear', 'streetwear', 'Streetwear clothing and accessories inspired by modern urban culture.'),
(2, 'Áo thun', 'ao-thun', 'Premium minimalist t-shirts with comfortable fits.'),
(3, 'New Arrival', 'new-arrival', 'Latest additions to our seasonal collection.'),
(4, 'Sale', 'sale', 'Exclusive discounts on selected items.');

-- Seed Admins (Password: admin123)
-- Hash generated for 'admin123' is '$2y$10$wN16lqFszx2Zt2Lskw0/UuY45NqX9mZ9rO/fXl9x61Uv56t8n4O4q'
INSERT INTO `admins` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'admin', 'admin@zchillstudio.com', '$2y$10$wN16lqFszx2Zt2Lskw0/UuY45NqX9mZ9rO/fXl9x61Uv56t8n4O4q', 'super_admin'),
(2, 'editor', 'editor@zchillstudio.com', '$2y$10$wN16lqFszx2Zt2Lskw0/UuY45NqX9mZ9rO/fXl9x61Uv56t8n4O4q', 'admin');

-- Seed Users (Password: password123)
-- Hash generated for 'password123' is '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `address`) VALUES
(1, 'customer1', 'customer1@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nguyễn Văn A', '0901234567', '123 Nguyễn Trãi, Quận 5, TP. Hồ Chí Minh'),
(2, 'customer2', 'customer2@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Trần Thị B', '0907654321', '456 Lê Lợi, Quận 1, TP. Hồ Chí Minh');

-- Seed Products
-- Streetwear Products (category_id = 1)
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `sale_price`, `sizes`, `colors`, `stock`, `is_new`, `is_sale`, `is_featured`) VALUES
(1, 1, 'Áo Thun Fluffy Z-Chill Streetwear', 'ao-thun-fluffy-z-chill-streetwear', 'Áo thun streetwear chất liệu nỉ bông cao cấp với logo thêu xù Z-CHILL nổi bật đầy cá tính.', 290000.00, 230000.00, 'S,M,L,XL', 'White,Pink', 45, 0, 1, 1),
-- Áo thun Products (category_id = 2)
(2, 2, 'Áo thun Basic Z-Chill', 'ao-thun-basic-z-chill', 'Áo thun basic unisex chất liệu 100% cotton thoáng mát, form dáng rộng thoải mái phong cách trẻ trung năng động.', 220000.00, 180000.00, 'S,M,L,XL', 'White,Black', 30, 0, 1, 1),
(3, 2, 'Áo Croptop Nữ Z-Chill', 'ao-croptop-nu-z-chill', 'Áo croptop thêu logo Z-Chill xù mềm mại, cá tính tôn dáng trẻ trung năng động cho các bạn nữ.', 260000.00, 199000.00, 'S,M,L', 'Grey,White', 20, 0, 1, 1),
(4, 2, 'Áo Thun Minimalist Z-Chill', 'ao-thun-minimalist-z-chill', 'Áo thun phong cách tối giản chất vải cotton mềm mịn, logo Z-Chill in ngực tinh tế thời thượng.', 240000.00, 195000.00, 'S,M,L,XL', 'Beige,Olive', 120, 0, 1, 1),
(5, 2, 'Áo Thun Essential White', 'ao-thun-essential-white', 'Áo thun basic màu trắng tinh khôi thêu chữ Z-CHILL STUDIO nhỏ giữa ngực, phong cách trẻ trung năng động.', 220000.00, 175000.00, 'S,M,L,XL', 'White', 85, 0, 1, 1),
(6, 2, 'Áo Thun Graphic Streetwear', 'ao-thun-graphic-streetwear', 'Áo thun in hình graphic streetwear phong cách bụi bặm, cá tính và vô cùng độc đáo.', 290000.00, 230000.00, 'S,M,L,XL', 'Black,Brown', 50, 0, 1, 0),
-- New Arrival Products (category_id = 3)
(7, 3, 'Áo Thun Acid Wash Streetwear', 'ao-thun-acid-wash-streetwear', 'Áo thun phong cách acid wash bụi bặm cá tính, chất liệu cotton dày dặn form dáng rộng streetwear thoải mái.', 310000.00, 260000.00, 'M,L', 'Grey', 15, 0, 1, 1),
(8, 3, 'Áo Thun Supima Cao Cấp', 'ao-thun-supima-cao-cap', 'Áo thun chất liệu Supima siêu mềm mại, mịn màng và có độ bền bỉ cao vượt trội.', 280000.00, 220000.00, 'M,L,XL', 'White,Grey', 25, 0, 1, 0),
-- Sale Products (category_id = 4)
(9, 4, 'Áo Hoodie Zip Streetwear', 'ao-hoodie-zip-streetwear', 'Áo khoác hoodie dây kéo chất nỉ thun cotton dày dặn cao cấp, form rộng thoải mái cá tính.', 340000.00, 299000.00, 'S,M,L', 'Black', 60, 0, 1, 0),
(10, 4, 'Áo Thun Sọc Ngang Classic', 'ao-thun-soc-ngang-classic', 'Áo thun hoạ tiết sọc ngang thanh lịch cổ điển, dễ dàng phối hợp cùng nhiều trang phục khác nhau.', 260000.00, 199000.00, 'S,M,L', 'Black', 40, 0, 1, 0),
(11, 2, 'Áo Thun Acid Wash Z-Chill Wolf', 'ao-thun-acid-wash-z-chill-wolf', 'Áo thun streetwear chất liệu acid wash charcoal dệt dày dặn, in hình graphic sói hoang và chữ Z-CHILL phong cách bụi bặm, phóng khoáng.', 320000.00, NULL, 'S,M,L,XL', 'Charcoal', 50, 1, 0, 1),
(12, 2, 'Áo Thun Z-Chill Skeleton Cream', 'ao-thun-z-chill-skeleton-cream', 'Áo thun phong cách streetwear màu trắng kem (Cream White) thoáng mát, hình in graphic bộ xương nghệ thuật độc đáo cá tính.', 320000.00, NULL, 'S,M,L,XL', 'Cream', 50, 1, 0, 1),
(13, 1, 'Áo Hoodie Z-Chill Core Black', 'ao-hoodie-z-chill-core-black', 'Áo hoodie phong cách streetwear màu đen tuyền chất nỉ bông dày dặn ấm áp, thêu nổi chữ Z-CHILL tối giản sang trọng giữa ngực.', 450000.00, NULL, 'S,M,L,XL', 'Black', 30, 1, 0, 1),
(14, 1, 'Áo Hoodie Z-Chill Sage Green', 'ao-hoodie-z-chill-sage-green', 'Áo hoodie phong cách streetwear màu xanh bạc hà (Sage Green) thời thượng, thêu nổi chữ Z-CHILL tinh tế trước ngực.', 450000.00, NULL, 'S,M,L,XL', 'Sage', 30, 1, 0, 1);


-- Seed Product Images
INSERT INTO `product_images` (`product_id`, `image_path`, `is_primary`) VALUES
-- Product 1
(1, '../assets/images/products/mau4trang.jpg', 1),
(1, '../assets/images/products/mau5trang.jpg', 0),
-- Product 2
(2, '../assets/images/products/mau1trang.jpg', 1),
(2, '../assets/images/products/mau1den.jpg', 0),
-- Product 3
(3, '../assets/images/products/mau2trang.jpg', 1),
(3, '../assets/images/products/mau3trang.jpg', 0),
-- Product 4
(4, '../assets/images/products/minimalist_sand.jpg', 1),
(4, '../assets/images/products/vintage_olive.jpg', 0),
-- Product 5
(5, '../assets/images/products/essential_white.jpg', 1),
-- Product 6
(6, '../assets/images/products/mau6damau.jpg', 1),
-- Product 7
(7, '../assets/images/products/acid_wash_tee.jpg', 1),
-- Product 8
(8, '../assets/images/products/supima-white-1.jpg', 1),
(8, '../assets/images/products/supima-grey-1.jpg', 0),
-- Product 9
(9, '../assets/images/products/zip_hoodie.jpg', 1),
-- Product 10
(10, '../assets/images/products/striped-black-1.jpg', 1),
(11, '../assets/images/products/design1_charcoal.png', 1),
(12, '../assets/images/products/design1_cream.png', 1),
(13, '../assets/images/products/design2_black.png', 1),
(14, '../assets/images/products/design2_sage.png', 1);

-- Seed Promotions
INSERT INTO `promotions` (`code`, `discount_type`, `discount_value`, `min_order_value`, `end_date`, `is_active`) VALUES
('WELCOME10', 'percentage', 10.00, 0.00, '2027-12-31 23:59:59', 1),
('STREETFIT', 'fixed', 100000.00, 500000.00, '2027-12-31 23:59:59', 1),
('ZCHILLFLASH', 'percentage', 15.00, 300000.00, '2027-12-31 23:59:59', 1);

-- Seed Reviews
INSERT INTO `reviews` (`user_id`, `product_id`, `rating`, `review_text`) VALUES
(1, 1, 5, 'Quần mặc cực kỳ thoải mái, dáng đẹp và nhiều túi tiện lợi. Vải canvas dày dặn.'),
(2, 1, 4, 'Chất lượng vải tốt, form đẹp nhưng size hơi rộng một chút so với bình thường.'),
(1, 2, 5, 'Hoodie dày và ấm, form boxy cực chuẩn streetwear. Rất đáng tiền.'),
(2, 4, 5, 'Áo thun basic nhưng vải rất xịn, giặt máy không bị giãn cổ.');

-- Seed Comments (with Admin Replies)
INSERT INTO `comments` (`id`, `user_id`, `admin_id`, `product_id`, `parent_id`, `comment_text`) VALUES
(1, 1, NULL, 1, NULL, 'Shop cho mình hỏi cao 1m75 nặng 68kg thì mặc size gì vừa ạ?'),
(2, NULL, 1, 1, 1, 'Dạ chào bạn, với chiều cao và cân nặng của bạn thì mặc size L là thoải mái nhất nhé ạ!'),
(3, 2, NULL, 2, NULL, 'Có sẵn màu Off-White ở cửa hàng Vĩnh Lộc không shop?'),
(4, NULL, 2, 2, 3, 'Dạ chào bạn, màu Off-White bên em còn sẵn đủ size tại cửa hàng luôn ạ. Bạn có thể ghé thử nhé.');

-- Seed Feedbacks
INSERT INTO `feedbacks` (`name`, `email`, `rating`, `comment`, `is_public`) VALUES
('Phạm Minh Hoàng', 'hoangpm@gmail.com', 5, 'Đồ của Z-Chill Studio mặc rất thích, thiết kế đơn giản nhưng form dáng rất sang trọng và cá tính. Sẽ ủng hộ tiếp!', 1),
('Lê Thanh Thảo', 'thaolt@gmail.com', 5, 'Giao hàng nhanh, đóng gói cẩn thận bằng hộp carton cao cấp. Nhân viên tư vấn nhiệt tình.', 1);

-- Seed Contacts
INSERT INTO `contacts` (`name`, `email`, `phone`, `subject`, `message`, `status`) VALUES
('Nguyễn Hoàng Nam', 'namnh@gmail.com', '0912345678', 'Hợp tác kinh doanh', 'Tôi muốn liên hệ hợp tác phân phối sản phẩm Z-Chill Studio tại khu vực miền Bắc.', 'unread');
