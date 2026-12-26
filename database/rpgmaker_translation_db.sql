-- ============================================================
-- RPGViệt - Database Dịch Game RPG Maker
-- Import file này vào phpMyAdmin: http://localhost/phpmyadmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS `rpgmaker_translation_db`
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `rpgmaker_translation_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `game_screenshots`;
DROP TABLE IF EXISTS `order_details`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `translations`;
DROP TABLE IF EXISTS `games`;
DROP TABLE IF EXISTS `rpg_engines`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NULL,
    `avatar` VARCHAR(255) DEFAULT 'default_avatar.png',
    `balance` DECIMAL(12,2) DEFAULT 0.00,
    `role` ENUM('admin','translator','member') DEFAULT 'member',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `rpg_engines` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `slug` VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `games` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `engine_id` INT NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `vietnamese_title` VARCHAR(200) NULL,
    `slug` VARCHAR(200) NOT NULL UNIQUE,
    `circle_author` VARCHAR(100) NULL,
    `product_code` VARCHAR(50) NULL,
    `cover_image` VARCHAR(255) NULL,
    `description` TEXT NULL,
    `age_rating` ENUM('all_ages','16+','18+') DEFAULT 'all_ages',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`engine_id`) REFERENCES `rpg_engines`(`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `translations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `game_id` INT NOT NULL,
    `translator_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `patch_version` VARCHAR(20) DEFAULT '1.0',
    `game_version_compat` VARCHAR(50) NULL,
    `patch_type` ENUM('patch_only','full_game','apk_joiplay') DEFAULT 'patch_only',
    `completion_percent` TINYINT DEFAULT 100,
    `is_joiplay_supported` TINYINT(1) DEFAULT 1,
    `has_font_fix` TINYINT(1) DEFAULT 1,
    `has_image_translated` TINYINT(1) DEFAULT 0,
    `price` DECIMAL(10,2) DEFAULT 0.00,
    `demo_link` VARCHAR(255) NULL,
    `file_download_url` VARCHAR(255) NOT NULL DEFAULT '',
    `file_size` VARCHAR(20) NULL,
    `installation_guide` TEXT NULL,
    `downloads_count` INT DEFAULT 0,
    `status` ENUM('active','pending','hidden') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`game_id`) REFERENCES `games`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`translator_id`) REFERENCES `users`(`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_code` VARCHAR(30) NOT NULL UNIQUE,
    `user_id` INT NULL,
    `customer_name` VARCHAR(100) NOT NULL,
    `customer_email` VARCHAR(100) NOT NULL,
    `note` TEXT NULL,
    `total_amount` DECIMAL(12,2) NOT NULL,
    `payment_method` ENUM('wallet','momo','vnpay','bank_transfer') DEFAULT 'wallet',
    `payment_status` ENUM('pending','completed','failed') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_details` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `translation_id` INT NOT NULL,
    `price` DECIMAL(12,2) NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`translation_id`) REFERENCES `translations`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `translation_id` INT NOT NULL,
    `rating` TINYINT NOT NULL,
    `comment` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`translation_id`) REFERENCES `translations`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `game_screenshots` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `game_id` INT NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `caption` VARCHAR(200) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`game_id`) REFERENCES `games`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DỮ LIỆU MẪU
-- ============================================================

INSERT INTO `rpg_engines` (`name`, `slug`) VALUES
('RPG Maker MZ', 'rpg-maker-mz'),
('RPG Maker MV', 'rpg-maker-mv'),
('RPG Maker VX Ace', 'rpg-maker-vx-ace'),
('RPG Maker XP', 'rpg-maker-xp'),
('Wolf RPG Editor', 'wolf-rpg-editor');

-- Mật khẩu tất cả tài khoản mẫu: 123456
INSERT INTO `users` (`username`,`email`,`password`,`full_name`,`role`,`balance`) VALUES
('admin', 'admin@rpgviet.com', '$2y$10$yqu.kAHwHxZDP/WCwDPiUu36M0bYjJ.O5NQzYVHVRzOLTpKPuT4De', 'Admin Web', 'admin', 1000000.00),
('meobeorpg', 'meobeorpg@gmail.com', '$2y$10$yqu.kAHwHxZDP/WCwDPiUu36M0bYjJ.O5NQzYVHVRzOLTpKPuT4De', 'Nhóm Mèo Béo RPG', 'translator', 500000.00),
('gamerviet', 'gamerviet@gmail.com', '$2y$10$yqu.kAHwHxZDP/WCwDPiUu36M0bYjJ.O5NQzYVHVRzOLTpKPuT4De', 'Nguyễn Văn Game', 'member', 200000.00);

INSERT INTO `games` (`engine_id`,`title`,`vietnamese_title`,`slug`,`circle_author`,`product_code`,`cover_image`,`description`,`age_rating`) VALUES
(2, 'Ib (Remake)', 'Ib - Thế Giới Tranh Bí Ẩn', 'ib-remake', 'kouri', 'Steam: 1901370', 'ib.webp', 'Cô bé Ib bị kẹt trong thế giới tranh bí ẩn. Game kinh dị nhẹ nhàng, cốt truyện cảm động.', 'all_ages'),
(3, 'Mad Father', 'Người Cha Điên Loạn', 'mad-father', 'Sen no Ryu', 'Steam: 1086450', 'mad_father.webp', 'Đêm kinh hoàng khi cô bé Aya phải chạy trốn khỏi người cha mất trí trong lâu đài tối tăm.', '16+'),
(5, 'The Witch''s House', 'Ngôi Nhà Phù Thủy', 'the-witchs-house', 'Fummy', 'RJ077242', 'witch_house.webp', 'Viola lạc vào ngôi nhà phù thủy đáng sợ giữa rừng. Game kinh dị pixel art kinh điển.', '16+'),
(2, 'Omori', 'Omori - Thế Giới Giấc Mơ', 'omori', 'OMOCAT', 'Steam: 1150690', 'omori.webp', 'Hành trình vào thế giới giấc mơ cùng Sunny và những người bạn - RPG tâm lý đầy cảm xúc.', 'all_ages'),
(3, 'Mogeko Castle', 'Lâu Đài Mogeko', 'mogeko-castle', 'Deep-Sea Prisoner', 'WOLF-001', 'mogeko.webp', 'Yonaka bị lạc trên chuyến tàu kỳ lạ dẫn đến Lâu Đài Mogeko đầy bí ẩn và hài hước đen tối.', '16+'),
(4, 'To the Moon', 'Tới Mặt Trăng', 'to-the-moon', 'Freebird Games', 'Steam: 206440', 'to_the_moon.webp', 'Hai bác sĩ du hành vào ký ức của người hấp hối để thực hiện ước nguyện cuối cùng.', 'all_ages'),
(3, 'Black Souls', 'Black Souls - Linh Hồn Đen Tối', 'black-souls', 'Sushi Yuusha Toro', 'RJ212085', 'black_souls.webp', 'Nhập vai vào thế giới cổ tích đen tối đầy thử thách, khám phá nhiều kết thúc bí ẩn theo phong cách Dark Fantasy.', '18+');

INSERT INTO `translations` (`game_id`,`translator_id`,`title`,`slug`,`patch_version`,`game_version_compat`,`patch_type`,`completion_percent`,`is_joiplay_supported`,`has_font_fix`,`has_image_translated`,`price`,`file_download_url`,`file_size`,`installation_guide`,`downloads_count`,`status`) VALUES
(1, 2, 'Việt Hóa Ib Remake - Full 100% Lời Thoại & Hình Ảnh', 'viet-hoa-ib-remake-full', '1.0', 'v1.07', 'patch_only', 100, 1, 1, 1, 0.00, 'ib_remake_vn_v1.0.zip', '18 MB', 'Giải nén file zip. Chép đè thư mục data và fonts vào thư mục cài game Ib trên Steam. Hỗ trợ JoiPlay: Import game bình thường sau đó chép đè.', 1240, 'active'),
(2, 2, 'Việt Hóa Mad Father (Remake) - Full Menu & Lời Thoại', 'viet-hoa-mad-father-remake', '2.1', 'v2.1.1', 'patch_only', 100, 1, 1, 0, 25000.00, 'mad_father_vn_v2.1.zip', '45 MB', 'Giải nén và copy thư mục www/data đè vào thư mục game. Yêu cầu game bản Steam hoặc gốc, không dùng bản crack.', 560, 'active'),
(3, 2, 'Việt Hóa The Witch''s House MV - Phiên Bản Mới Nhất', 'viet-hoa-the-witchs-house-mv', '1.3', 'Latest', 'patch_only', 100, 1, 1, 0, 0.00, 'witchs_house_vn_v1.3.zip', '12 MB', 'Chép đè thư mục www/data vào thư mục game. Lưu ý dùng bản MV trên Steam, không phải bản RPG Maker XP cũ.', 980, 'active'),
(4, 2, 'Việt Hóa Omori - Full Game + DLC Farewell', 'viet-hoa-omori-full', '3.0', 'v1.0.9.3', 'patch_only', 95, 1, 1, 1, 50000.00, 'omori_vn_v3.0.zip', '300 MB', 'Giải nén và chép đè toàn bộ thư mục www vào game. Chú ý backup save game trước. Tiến độ: 95% (đang hoàn thiện phần DLC).', 415, 'active'),
(7, 2, 'Việt Hóa Black Souls - Full Cốt Truyện & DLC', 'viet-hoa-black-souls-full', '2.0', 'Full + DLC', 'full_game', 100, 1, 1, 1, 40000.00, 'black_souls_vn_v2.0.zip', '210 MB', 'Tải về, giải nén và chạy Game.exe trực tiếp hoặc import vào JoiPlay trên Android (đã tích hợp sẵn font tiếng Việt).', 830, 'active'),
(5, 2, 'Việt Hóa Mogeko Castle - Full Cốt Truyện & Ending', 'viet-hoa-mogeko-castle', '1.2', 'v1.04', 'full_game', 100, 1, 1, 1, 30000.00, 'mogeko_castle_vn_v1.2.zip', '120 MB', 'Tải về, giải nén và chạy file Game.exe trực tiếp (đã tích hợp sẵn font tiếng Việt).', 320, 'active'),
(6, 2, 'Việt Hóa To the Moon - Bản Chuẩn Chính Tả', 'viet-hoa-to-the-moon', '1.5', 'Steam Latest', 'patch_only', 100, 0, 1, 1, 35000.00, 'to_the_moon_vn_v1.5.zip', '28 MB', 'Giải nén và chép đè vào thư mục gốc của game To the Moon trên Steam.', 275, 'active');

INSERT INTO `orders` (`order_code`,`user_id`,`customer_name`,`customer_email`,`note`,`total_amount`,`payment_method`,`payment_status`) VALUES
('ORD-20261201-001', 3, 'Nguyễn Văn Game', 'gamerviet@gmail.com', 'Mua patch Mad Father ủng hộ nhóm dịch', 25000.00, 'wallet', 'completed'),
('ORD-20261202-002', 3, 'Nguyễn Văn Game', 'gamerviet@gmail.com', 'Chuyển khoản Momo mua patch Omori', 50000.00, 'momo', 'pending');

INSERT INTO `order_details` (`order_id`,`translation_id`,`price`,`quantity`) VALUES
(1, 2, 25000.00, 1),
(2, 4, 50000.00, 1);

INSERT INTO `reviews` (`user_id`,`translation_id`,`rating`,`comment`) VALUES
(3, 1, 5, 'Bản dịch rất mượt, câu văn tự nhiên, font chữ đẹp không bị lỗi. Cảm ơn nhóm dịch!'),
(3, 3, 4, 'Dịch tốt, nhưng có vài chỗ từ hơi cứng. Vẫn rất đáng chơi!'),
(2, 4, 5, 'Dịch rất có tâm, dịch cả hình ảnh UI trong game Omori.');

INSERT INTO `game_screenshots` (`game_id`,`image_path`,`caption`) VALUES
(1, 'ib-remake/1.webp', 'Ib (Remake) - Ảnh giới thiệu #1'),
(1, 'ib-remake/2.webp', 'Ib (Remake) - Ảnh giới thiệu #2'),
(1, 'ib-remake/3.webp', 'Ib (Remake) - Ảnh giới thiệu #3'),
(1, 'ib-remake/4.webp', 'Ib (Remake) - Ảnh giới thiệu #4'),
(1, 'ib-remake/5.webp', 'Ib (Remake) - Ảnh giới thiệu #5'),
(1, 'ib-remake/6.webp', 'Ib (Remake) - Ảnh giới thiệu #6'),
(2, 'mad-father/1.webp', 'Mad Father - Ảnh giới thiệu #1'),
(2, 'mad-father/2.webp', 'Mad Father - Ảnh giới thiệu #2'),
(2, 'mad-father/3.webp', 'Mad Father - Ảnh giới thiệu #3'),
(2, 'mad-father/4.webp', 'Mad Father - Ảnh giới thiệu #4'),
(2, 'mad-father/5.webp', 'Mad Father - Ảnh giới thiệu #5'),
(2, 'mad-father/6.webp', 'Mad Father - Ảnh giới thiệu #6'),
(3, 'the-witchs-house/1.webp', 'The Witch''s House - Ảnh giới thiệu #1'),
(3, 'the-witchs-house/2.webp', 'The Witch''s House - Ảnh giới thiệu #2'),
(3, 'the-witchs-house/3.webp', 'The Witch''s House - Ảnh giới thiệu #3'),
(3, 'the-witchs-house/4.webp', 'The Witch''s House - Ảnh giới thiệu #4'),
(3, 'the-witchs-house/5.webp', 'The Witch''s House - Ảnh giới thiệu #5'),
(4, 'omori/1.webp', 'Omori - Ảnh giới thiệu #1'),
(4, 'omori/2.webp', 'Omori - Ảnh giới thiệu #2'),
(4, 'omori/3.webp', 'Omori - Ảnh giới thiệu #3'),
(4, 'omori/4.webp', 'Omori - Ảnh giới thiệu #4'),
(4, 'omori/5.webp', 'Omori - Ảnh giới thiệu #5'),
(4, 'omori/6.webp', 'Omori - Ảnh giới thiệu #6'),
(4, 'omori/7.webp', 'Omori - Ảnh giới thiệu #7'),
(5, 'mogeko-castle/1.webp', 'Mogeko Castle - Ảnh giới thiệu #1'),
(5, 'mogeko-castle/2.webp', 'Mogeko Castle - Ảnh giới thiệu #2'),
(5, 'mogeko-castle/3.webp', 'Mogeko Castle - Ảnh giới thiệu #3'),
(5, 'mogeko-castle/4.webp', 'Mogeko Castle - Ảnh giới thiệu #4'),
(5, 'mogeko-castle/5.webp', 'Mogeko Castle - Ảnh giới thiệu #5'),
(5, 'mogeko-castle/6.webp', 'Mogeko Castle - Ảnh giới thiệu #6'),
(5, 'mogeko-castle/7.webp', 'Mogeko Castle - Ảnh giới thiệu #7'),
(6, 'to-the-moon/1.jpg', 'To the Moon - Ảnh giới thiệu #1'),
(6, 'to-the-moon/2.jpg', 'To the Moon - Ảnh giới thiệu #2'),
(6, 'to-the-moon/3.jpg', 'To the Moon - Ảnh giới thiệu #3'),
(6, 'to-the-moon/4.jpg', 'To the Moon - Ảnh giới thiệu #4'),
(6, 'to-the-moon/5.jpg', 'To the Moon - Ảnh giới thiệu #5'),
(6, 'to-the-moon/6.jpg', 'To the Moon - Ảnh giới thiệu #6'),
(6, 'to-the-moon/7.png', 'To the Moon - Ảnh giới thiệu #7'),
(7, 'black-souls/1.png', 'Black Souls - Ảnh giới thiệu #1'),
(7, 'black-souls/2.png', 'Black Souls - Ảnh giới thiệu #2'),
(7, 'black-souls/3.png', 'Black Souls - Ảnh giới thiệu #3');
