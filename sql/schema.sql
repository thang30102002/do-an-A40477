-- Hotel Hive - Unified RBAC Schema
CREATE DATABASE IF NOT EXISTS hotel_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_booking;

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Metadata / Utilities
DROP TABLE IF EXISTS `utilities`;
CREATE TABLE `utilities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(125) NOT NULL,
  `icon` VARCHAR(125) DEFAULT NULL
) ENGINE=InnoDB;

INSERT INTO `utilities` (`name`, `icon`) VALUES
(N'WiFi', 'wifi'), (N'Hồ bơi', 'pool'), (N'Bãi đỗ xe', 'parking'), (N'Nhà hàng', 'restaurant');

DROP TABLE IF EXISTS `status_booking`;
CREATE TABLE `status_booking` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(125) NOT NULL
) ENGINE=InnoDB;

INSERT INTO `status_booking` (`id`, `name`) VALUES
(1, N'Chờ xác nhận'), (2, N'Đã xác nhận'), (3, N'Hoàn thành'), (4, N'Đã hủy');

-- 2. Unified User System (RBAC)
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `user_id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(125) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `name` VARCHAR(125) NOT NULL,
    `surname` VARCHAR(125) DEFAULT NULL,
    `number_phone` VARCHAR(32) DEFAULT NULL,
    `status` INT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
    `role_id` INT AUTO_INCREMENT PRIMARY KEY,
    `role_name` VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT INTO `roles` (`role_id`, `role_name`) VALUES 
(1, 'admin'), (2, 'admin_hotel'), (3, 'user_booking');

DROP TABLE IF EXISTS `user_roles`;
CREATE TABLE `user_roles` (
    `user_id` INT NOT NULL,
    `role_id` INT NOT NULL,
    PRIMARY KEY (`user_id`, `role_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
    FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Hotel Entities
DROP TABLE IF EXISTS `hotel`;
CREATE TABLE `hotel` (
  `hotel_id` INT AUTO_INCREMENT PRIMARY KEY,
  `hotel_name` VARCHAR(125) NOT NULL,
  `hotel_number_phone` VARCHAR(32) DEFAULT NULL,
  `city` VARCHAR(125) DEFAULT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `number_star` INT DEFAULT 3,
  `price_min` INT DEFAULT 0,
  `default_price` INT DEFAULT 0,
  `information` TEXT DEFAULT NULL,
  `admin_hotel_id` INT NOT NULL,
  `number_type_rooms` INT DEFAULT 0,
  `image` VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (`admin_hotel_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `hotel_utilities`;
CREATE TABLE `hotel_utilities` (
  `hotel_id` INT NOT NULL,
  `utilities_id` INT NOT NULL,
  PRIMARY KEY (`hotel_id`, `utilities_id`),
  FOREIGN KEY (`hotel_id`) REFERENCES `hotel` (`hotel_id`) ON DELETE CASCADE,
  FOREIGN KEY (`utilities_id`) REFERENCES `utilities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE `rooms` (
  `room_id` INT AUTO_INCREMENT PRIMARY KEY,
  `hotel_id` INT NOT NULL,
  `room_name` VARCHAR(125) NOT NULL,
  `information` TEXT DEFAULT NULL,
  `quantity_client` INT DEFAULT 2,
  `price_night` INT NOT NULL,
  `room_width` FLOAT DEFAULT NULL,
  `type_bed` VARCHAR(125) DEFAULT NULL,
  `taxes_and_feeds` INT DEFAULT 0,
  `number_rooms` INT DEFAULT 1,
  `image` VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (`hotel_id`) REFERENCES `hotel` (`hotel_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `hotel_images`;
CREATE TABLE `hotel_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hotel_id` INT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`hotel_id`) REFERENCES `hotel` (`hotel_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `room_images`;
CREATE TABLE `room_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `room_id` INT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Transactions / Feedback
DROP TABLE IF EXISTS `booking`;
CREATE TABLE `booking` (
  `booking_id` INT AUTO_INCREMENT PRIMARY KEY,
  `room_id` INT NOT NULL,
  `check_in_date` DATE NOT NULL,
  `check_out_date` DATE NOT NULL,
  `total_price` INT NOT NULL,
  `note` VARCHAR(500) DEFAULT NULL,
  `user_name` VARCHAR(125) NOT NULL,
  `email` VARCHAR(125) NOT NULL,
  `number_phone_user` VARCHAR(32) NOT NULL,
  `status` INT NOT NULL DEFAULT 1,
  `user_id` INT DEFAULT NULL,
  FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`) ON DELETE RESTRICT,
  FOREIGN KEY (`status`) REFERENCES `status_booking` (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB;

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `review_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `hotel_id` INT NOT NULL,
  `coment` TEXT NOT NULL,
  `review_date` DATE NOT NULL,
  `rating` TINYINT NOT NULL DEFAULT 5,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`hotel_id`) REFERENCES `hotel` (`hotel_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- 5. Seed Data
-- Mật khẩu mặc định: admin123 ($2y$10$ZNfZF.Cx0sWmB0uXHzss6ewHqnsEErTFkESq7WZP2AI2pki0308UC)
INSERT INTO `users` (`user_id`, `email`, `password`, `name`, `surname`) VALUES (1, 'admin@system.com', '$2y$10$ZNfZF.Cx0sWmB0uXHzss6ewHqnsEErTFkESq7WZP2AI2pki0308UC', 'System', 'Admin');
INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES (1, 1);
INSERT INTO `users` (`user_id`, `email`, `password`, `name`, `surname`, `number_phone`) VALUES (2, 'hotel@demo.com', '$2y$10$ZNfZF.Cx0sWmB0uXHzss6ewHqnsEErTFkESq7WZP2AI2pki0308UC', 'Demo', 'Manager', '0900000002');
INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES (2, 2);
INSERT INTO `users` (`user_id`, `email`, `password`, `name`, `number_phone`) VALUES (3, 'customer@demo.com', '$2y$10$ZNfZF.Cx0sWmB0uXHzss6ewHqnsEErTFkESq7WZP2AI2pki0308UC', N'Khách Demo', '0900000003');
INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES (3, 3);

INSERT INTO `hotel` (`hotel_id`, `hotel_name`, `hotel_number_phone`, `city`, `address`, `number_star`, `price_min`, `default_price`, `information`, `admin_hotel_id`) VALUES
(1, N'Hotel Hive Hà Nội', '0241111111', N'Hà Nội', N'Hoàn Kiếm, Hà Nội', 4, 800000, 1200000, N'Tiện nghi hiện đại.', 2),
(2, N'Hotel Hive Đà Nẵng', '0236111111', N'Đà Nẵng', N'Biển Mỹ Khê', 5, 1500000, 2000000, N'View biển đẹp.', 2);

INSERT INTO `rooms` (`hotel_id`, `room_name`, `information`, `quantity_client`, `price_night`, `type_bed`, `number_rooms`) VALUES
(1, N'Phòng Deluxe', N'Giường đôi.', 2, 1200000, N'King', 10),
(1, N'Phòng Standard', N'Phòng tiêu chuẩn.', 2, 800000, N'Queen', 15),
(2, N'Phòng Suite biển', N'Ban công riêng.', 4, 2500000, N'King', 5);

UPDATE `hotel` h SET h.number_type_rooms = (SELECT COUNT(*) FROM `rooms` r WHERE r.hotel_id = h.hotel_id);
