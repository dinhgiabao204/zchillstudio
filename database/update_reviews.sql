-- SQL to update reviews from pants to shirts in the online database on InfinityFree (phpMyAdmin)
-- Database: if0_42251841_zchill_db

UPDATE `reviews` 
SET `review_text` = 'Áo thun mặc cực kỳ thoải mái, form dáng rất đẹp và ôm vừa vặn. Vải dệt bông xù mềm mịn.' 
WHERE `product_id` = 1 AND `review_text` LIKE '%Quần%';
