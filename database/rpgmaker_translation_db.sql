-- ============================================================
-- RPGViệt - Database Dịch Game RPG Maker
-- Import file này vào phpMyAdmin: http://localhost/phpmyadmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS `rpgmaker_translation_db`
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `rpgmaker_translation_db`;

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
) ENGINE=InnoDB;

CREATE TABLE `rpg_engines` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `slug` VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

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
    FOREIGN KEY (`engine_id`) REFERENCES `rpg_engines`(`id`)
) ENGINE=InnoDB;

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
    FOREIGN KEY (`game_id`) REFERENCES `games`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`translator_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB;

CREATE TABLE `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_code` VARCHAR(30) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `total_amount` DECIMAL(12,2) NOT NULL,
    `payment_method` ENUM('wallet','momo','vnpay','bank_transfer') DEFAULT 'wallet',
    `payment_status` ENUM('pending','completed','failed') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB;

CREATE TABLE `reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `translation_id` INT NOT NULL,
    `rating` TINYINT NOT NULL,
    `comment` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
    FOREIGN KEY (`translation_id`) REFERENCES `translations`(`id`)
) ENGINE=InnoDB;

-- ============================================================
-- DỮ LIỆU MẪU
-- ============================================================

INSERT INTO `rpg_engines` (`name`, `slug`) VALUES
('RPG Maker MZ', 'rpg-maker-mz'),
('RPG Maker MV', 'rpg-maker-mv'),
('RPG Maker VX Ace', 'rpg-maker-vx-ace'),
('RPG Maker XP', 'rpg-maker-xp'),
('Wolf RPG Editor', 'wolf-rpg-editor');

-- Mật khẩu: 123456 (password_hash dạng bcrypt, nhớ đổi khi thực tế)
INSERT INTO `users` (`username`,`email`,`password`,`full_name`,`role`,`balance`) VALUES
('admin', 'admin@rpgviet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Web', 'admin', 0),
('meobeorpg', 'meobeorpg@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nhóm Mèo Béo RPG', 'translator', 500000),
('gamerviet', 'gamerviet@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nguyễn Văn Game', 'member', 150000);

INSERT INTO `games` (`engine_id`,`title`,`vietnamese_title`,`slug`,`circle_author`,`product_code`,`description`,`age_rating`) VALUES
(2, 'Ib (Remake)', 'Ib', 'ib-remake', 'kouri', 'Steam: 1901370', 'Cô bé Ib bị kẹt trong thế giới tranh bí ẩn. Game kinh dị nhẹ nhàng, cốt truyện cảm động.', 'all_ages'),
(3, 'Mad Father', 'Người Cha Điên Loạn', 'mad-father', 'Sen no Ryu', 'Steam: 1086450', 'Đêm kinh hoàng khi cô bé Aya phải chạy trốn khỏi người cha mất trí trong lâu đài tối tăm.', '16+'),
(5, 'The Witch''s House', 'Ngôi Nhà Phù Thủy', 'the-witchs-house', 'Fummy', 'RJ077242', 'Viola lạc vào ngôi nhà phù thủy đáng sợ giữa rừng. Game kinh dị pixel art kinh điển.', '16+'),
(2, 'Omori', 'Omori', 'omori', 'OMOCAT', 'Steam: 1150690', 'Hành trình vào thế giới giấc mơ cùng Sunny và những người bạn - RPG tâm lý đầy cảm xúc.', 'all_ages');

INSERT INTO `translations` (`game_id`,`translator_id`,`title`,`slug`,`patch_version`,`game_version_compat`,`patch_type`,`completion_percent`,`is_joiplay_supported`,`has_font_fix`,`has_image_translated`,`price`,`file_download_url`,`file_size`,`installation_guide`) VALUES
(1, 2, 'Việt Hóa Ib Remake - Full 100% Lời Thoại & Hình Ảnh', 'viet-hoa-ib-remake-full', '1.0', 'v1.07', 'patch_only', 100, 1, 1, 1, 0.00, 'ib_remake_vn_v1.0.zip', '18 MB', 'Giải nén file zip. Chép đè thư mục data và fonts vào thư mục cài game Ib trên Steam. Hỗ trợ JoiPlay: Import game bình thường sau đó chép đè.'),
(2, 2, 'Việt Hóa Mad Father (Remake) - Full Menu & Lời Thoại', 'viet-hoa-mad-father-remake', '2.1', 'v2.1.1', 'patch_only', 100, 1, 1, 0, 25000.00, 'mad_father_vn_v2.1.zip', '45 MB', 'Giải nén và copy thư mục www/data đè vào thư mục game. Yêu cầu game bản Steam hoặc gốc, không dùng bản crack.'),
(3, 2, 'Việt Hóa The Witch''s House MV - Phiên Bản Mới Nhất', 'viet-hoa-the-witchs-house-mv', '1.3', 'Latest', 'patch_only', 100, 1, 1, 0, 0.00, 'witchs_house_vn_v1.3.zip', '12 MB', 'Chép đè thư mục www/data vào thư mục game. Lưu ý dùng bản MV trên Steam, không phải bản RPG Maker XP cũ.'),
(4, 2, 'Việt Hóa Omori - Full Game + DLC Farewell', 'viet-hoa-omori-full', '3.0', 'v1.0.9.3', 'patch_only', 95, 1, 1, 0, 50000.00, 'omori_vn_v3.0.zip', '300 MB', 'Giải nén và chép đè toàn bộ thư mục www vào game. Chú ý backup save game trước. Tiến độ: 95% (đang hoàn thiện phần DLC).'),
(1, 2, 'Việt Hóa Ib Remake - Bản APK JoiPlay (Android)', 'viet-hoa-ib-remake-joiplay', '1.0', 'v1.07', 'apk_joiplay', 100, 1, 1, 0, 0.00, 'ib_remake_joiplay.zip', '250 MB', 'Giải nén và import vào JoiPlay. Yêu cầu JoiPlay + RPG Maker MV Plugin cài sẵn trên điện thoại Android.');

INSERT INTO `reviews` (`user_id`,`translation_id`,`rating`,`comment`) VALUES
(3, 1, 5, 'Bản dịch rất mượt, câu văn tự nhiên, font chữ đẹp không bị lỗi. Cảm ơn nhóm dịch!'),
(3, 3, 4, 'Dịch tốt, nhưng có vài chỗ từ hơi cứng. Vẫn rất đáng chơi!');
