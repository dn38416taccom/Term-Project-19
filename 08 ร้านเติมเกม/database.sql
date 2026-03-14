-- =============================================
-- ฐานข้อมูลร้านเติมเกม GameTopUp
-- Database: PROJECT-02-01
-- =============================================

-- สร้างฐานข้อมูล
CREATE DATABASE IF NOT EXISTS `project-02-01` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `PROJECT-02-01`;

-- =============================================
-- ตารางที่ 1: users (ผู้ใช้งาน) - 8 ฟิลด์
-- =============================================
DROP TABLE IF EXISTS `transactions`;
DROP TABLE IF EXISTS `games`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `role` ENUM('user', 'admin') DEFAULT 'user',
    `balance` DECIMAL(10,2) DEFAULT 0.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- ตารางที่ 2: games (เกม) - 6 ฟิลด์
-- =============================================
CREATE TABLE `games` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `description` TEXT DEFAULT NULL,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- ตารางที่ 3: transactions (รายการเติมเกม) - 8 ฟิลด์
-- =============================================
CREATE TABLE `transactions` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) NOT NULL,
    `game_id` INT(11) NOT NULL,
    `package_name` VARCHAR(100) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `player_id` VARCHAR(100) NOT NULL,
    `status` ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `game_id` (`game_id`),
    CONSTRAINT `transactions_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `transactions_game_fk` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- ข้อมูลตัวอย่าง: users
-- =============================================
INSERT INTO `users` (`username`, `password`, `email`, `phone`, `role`, `balance`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@gamestore.com', '0999999999', 'admin', 10000.00),
('user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user1@email.com', '0811111111', 'user', 500.00),
('user2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user2@email.com', '0822222222', 'user', 1000.00),
('user3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user3@email.com', '0833333333', 'user', 250.00),
('gamer01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gamer01@email.com', '0844444444', 'user', 1500.00);

-- หมายเหตุ: รหัสผ่านทุก account คือ "password"

-- =============================================
-- ข้อมูลตัวอย่าง: games
-- =============================================
INSERT INTO `games` (`name`, `image`, `description`, `status`) VALUES
('Free Fire', 'https://play-lh.googleusercontent.com/WWcssdzTZvx0lNn1IfBktd3Haus4tObNCPT0tQPXCxjOZT5dWh0RisMnMbhWjDdJqWo', 'เติมเพชร Free Fire ราคาถูก รับเพชรทันที', 'active'),
('PUBG Mobile', 'https://play-lh.googleusercontent.com/JRd05pyBH41qjgsJuWduRJpDeZG0Hnb0yjf2nWqO7VaGKL10-G5UIygxED-WNOc3pg', 'เติม UC PUBG Mobile ราคาพิเศษ โปรโมชั่นสุดคุ้ม', 'active'),
('Mobile Legends', 'https://play-lh.googleusercontent.com/ha1vofUuSEpKPQcaK_rJrsvFMlRVHhxuzjwnSdsR9B7zq9lqBLH-1qXAGhDriGj43g', 'เติมเพชร Mobile Legends: Bang Bang', 'active'),
('Genshin Impact', 'https://play-lh.googleusercontent.com/kGSoU4YHqvQ6i0G0DTBbJ9IW5p8hf7p6K7GaYk-Jp-GuZQl9kDPDsGS_7dAb9oQH9xY', 'เติม Genesis Crystal Genshin Impact', 'active'),
('ROV', 'https://play-lh.googleusercontent.com/7C4i0gm4qfW11AEJHvFPJ0xC2S9C3QpI5lrFZvO6-3xnQxUB3LpqqG8Dg6qF8j-8fYk', 'เติมคูปอง ROV Arena of Valor', 'active'),
('Roblox', 'https://play-lh.googleusercontent.com/WNWZaxi9RdJKe2GQM3vqXIAkk69mnIl4Cc8EyZcir2SKlVOxeUv9RvGnDKi8-9bLw9U', 'เติม Robux Roblox ราคาถูก', 'active'),
('Honor of Kings', 'https://play-lh.googleusercontent.com/89Z9h5zA0P4YhM_lBl-hYM45-QZkE8P8TpbAJVj5fy_QKLtGEqPVMYQ5PAd0k8YsLpA', 'เติมเพชร Honor of Kings', 'active'),
('Valorant', 'https://images.contentstack.io/v3/assets/bltb6530b271fddd0b1/blt7bb69c4593f22c13/63a7e6233a5c6d697ff1cbde/Valorant_2022_E5A2_PlayVALORANT_ContentStackThumbnail_1200x625_MB01.png', 'เติม Valorant Points (VP)', 'active');

-- =============================================
-- ข้อมูลตัวอย่าง: transactions
-- =============================================
INSERT INTO `transactions` (`user_id`, `game_id`, `package_name`, `amount`, `player_id`, `status`) VALUES
(2, 1, '100 เพชร', 35.00, 'FF123456789', 'completed'),
(2, 2, '325 UC', 165.00, 'PUBG987654321', 'completed'),
(3, 3, '257 เพชร', 99.00, 'ML111222333', 'completed'),
(3, 1, '520 เพชร', 165.00, 'FF999888777', 'completed'),
(4, 4, '300 Genesis Crystal', 165.00, 'GI456789123', 'completed'),
(5, 5, '540 คูปอง', 199.00, 'ROV123123123', 'completed'),
(5, 1, '1060 เพชร', 330.00, 'FF555666777', 'completed'),
(2, 6, '400 Robux', 150.00, 'ROBLOX12345', 'completed'),
(3, 2, '660 UC', 330.00, 'PUBG456456456', 'pending'),
(4, 3, '706 เพชร', 265.00, 'ML789789789', 'completed');

-- =============================================
-- ตารางที่ 4: deposits (ประวัติการเติมเงิน) - 7 ฟิลด์
-- =============================================
DROP TABLE IF EXISTS `deposits`;

CREATE TABLE `deposits` (
    `id` INT(11) NOT NULL AUTO_INCREMENT COMMENT 'รหัสรายการเติมเงิน',
    `user_id` INT(11) NOT NULL COMMENT 'รหัสผู้ใช้ที่เติมเงิน',
    `amount` DECIMAL(10,2) NOT NULL COMMENT 'จำนวนเงินที่เติม (บาท)',
    `slip_image` VARCHAR(255) DEFAULT NULL COMMENT 'ที่อยู่ไฟล์รูปสลิปโอนเงิน',
    `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' COMMENT 'สถานะ: รอตรวจสอบ/อนุมัติ/ปฏิเสธ',
    `admin_note` TEXT DEFAULT NULL COMMENT 'หมายเหตุจากแอดมิน',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'วันเวลาที่สร้างรายการ',
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `status` (`status`),
    CONSTRAINT `deposits_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='ตารางเก็บประวัติการเติมเงินเข้าระบบ';

-- =============================================
-- ข้อมูลตัวอย่าง: deposits (ประวัติการเติมเงิน)
-- =============================================
INSERT INTO `deposits` (`user_id`, `amount`, `slip_image`, `status`, `admin_note`) VALUES
(2, 500.00, 'uploads/slips/slip_2_1702300000.jpg', 'approved', 'ตรวจสอบแล้ว ยอดถูกต้อง'),
(2, 200.00, 'uploads/slips/slip_2_1702400000.jpg', 'approved', NULL),
(3, 1000.00, 'uploads/slips/slip_3_1702350000.jpg', 'approved', 'โอนเงินถูกต้อง'),
(3, 500.00, 'uploads/slips/slip_3_1702450000.jpg', 'pending', NULL),
(4, 300.00, 'uploads/slips/slip_4_1702380000.jpg', 'approved', NULL),
(4, 100.00, 'uploads/slips/slip_4_1702480000.jpg', 'rejected', 'สลิปไม่ชัด กรุณาส่งใหม่'),
(5, 1500.00, 'uploads/slips/slip_5_1702320000.jpg', 'approved', 'ยืนยันการโอนเรียบร้อย'),
(5, 250.00, 'uploads/slips/slip_5_1702420000.jpg', 'pending', NULL);

-- =============================================
-- สรุปข้อมูลในฐานข้อมูล
-- =============================================
-- ตาราง users: 5 รายการ (1 admin, 4 users) - 8 ฟิลด์
-- ตาราง games: 8 รายการ - 6 ฟิลด์
-- ตาราง transactions: 10 รายการ - 8 ฟิลด์
-- ตาราง deposits: 8 รายการ - 7 ฟิลด์
-- รวมทั้งหมด: 4 ตาราง, 29 ฟิลด์

-- =============================================
-- ข้อมูล Login
-- =============================================
-- Admin: username = admin, password = password
-- User1: username = user1, password = password
-- User2: username = user2, password = password
-- User3: username = user3, password = password
-- Gamer01: username = gamer01, password = password
