-- SQL INSERT for adding the 4 new products to the live database on InfinityFree (phpMyAdmin)
-- Database: if0_42251841_zchill_db

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `sale_price`, `sizes`, `colors`, `stock`, `is_new`, `is_sale`, `is_featured`) VALUES
(11, 2, 'Áo Thun Acid Wash Z-Chill Wolf', 'ao-thun-acid-wash-z-chill-wolf', 'Áo thun streetwear chất liệu acid wash charcoal dệt dày dặn, in hình graphic sói hoang và chữ Z-CHILL phong cách bụi bặm, phóng khoáng.', 320000.00, 250000.00, 'S,M,L,XL', 'Charcoal', 50, 1, 1, 1),
(12, 2, 'Áo Thun Z-Chill Skeleton Cream', 'ao-thun-z-chill-skeleton-cream', 'Áo thun phong cách streetwear màu trắng kem (Cream White) thoáng mát, hình in graphic bộ xương nghệ thuật độc đáo cá tính.', 320000.00, 250000.00, 'S,M,L,XL', 'Cream', 50, 1, 1, 1),
(13, 1, 'Áo Hoodie Z-Chill Core Black', 'ao-hoodie-z-chill-core-black', 'Áo hoodie phong cách streetwear màu đen tuyền chất nỉ bông dày dặn ấm áp, thêu nổi chữ Z-CHILL tối giản sang trọng giữa ngực.', 450000.00, 380000.00, 'S,M,L,XL', 'Black', 30, 1, 1, 1),
(14, 1, 'Áo Hoodie Z-Chill Sage Green', 'ao-hoodie-z-chill-sage-green', 'Áo hoodie phong cách streetwear màu xanh bạc hà (Sage Green) thời thượng, thêu nổi chữ Z-CHILL tinh tế trước ngực.', 450000.00, 380000.00, 'S,M,L,XL', 'Sage', 30, 1, 1, 1);

INSERT INTO `product_images` (`product_id`, `image_path`, `is_primary`) VALUES
(11, '../assets/images/products/design1_charcoal.png', 1),
(12, '../assets/images/products/design1_cream.png', 1),
(13, '../assets/images/products/design2_black.png', 1),
(14, '../assets/images/products/design2_sage.png', 1);
