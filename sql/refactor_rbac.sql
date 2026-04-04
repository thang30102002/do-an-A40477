-- Start Transaction
SET FOREIGN_KEY_CHECKS = 0;

-- Drop old tables
DROP TABLE IF EXISTS `admin`;
DROP TABLE IF EXISTS `admin_hotel`;
DROP TABLE IF EXISTS `users`;

-- Create New Users table
CREATE TABLE `users` (
    `user_id` int(11) NOT NULL AUTO_INCREMENT,
    `email` varchar(125) NOT NULL,
    `password` varchar(125) NOT NULL,
    `name` varchar(125) NOT NULL,
    `surname` varchar(125) DEFAULT NULL,
    `number_phone` varchar(32) DEFAULT NULL,
    `status` int(1) DEFAULT 1, -- 1 Active, 0 Banned
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Roles table
CREATE TABLE `roles` (
    `role_id` int(11) NOT NULL AUTO_INCREMENT,
    `role_name` varchar(50) NOT NULL,
    PRIMARY KEY (`role_id`),
    UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Default Roles
INSERT INTO `roles` (`role_id`, `role_name`) VALUES 
(1, 'admin'),         -- System Admin
(2, 'admin_hotel'),   -- Hotel Manager
(3, 'user_booking');  -- Guest/Customer

-- Create UserRoles junction table
CREATE TABLE `user_roles` (
    `user_id` int(11) NOT NULL,
    `role_id` int(11) NOT NULL,
    PRIMARY KEY (`user_id`, `role_id`),
    CONSTRAINT `fk_ur_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ur_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Update foreign key in `hotel` to point to `users`
-- Note: Assuming you previously had `admin_hotel_id` matching `admin_hotel.admin_hotel_id`
-- We keep 'admin_hotel_id' in name if preferred or rename to 'owner_id'
ALTER TABLE `hotel` MODIFY COLUMN `admin_hotel_id` int(11) NOT NULL;
ALTER TABLE `hotel` ADD CONSTRAINT `fk_hotel_owner` FOREIGN KEY (`admin_hotel_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

-- Update foreign key in `booking` to point to `users`
ALTER TABLE `booking` MODIFY COLUMN `user_id` int(11) DEFAULT NULL;
ALTER TABLE `booking` ADD CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

-- Insert a default system admin for convenience
INSERT INTO `users` (`user_id`, `email`, `password`, `name`, `surname`) 
VALUES (1, 'admin@system.com', '$2y$10$8v8mFxh7Q6L8gZ10uD/Nte07.5P8hYfR5kK4WvUvU5F08b6F08b6F', 'System', 'Admin'); -- password: admin123 (generic hash for example)
INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES (1, 1);

SET FOREIGN_KEY_CHECKS = 1;
