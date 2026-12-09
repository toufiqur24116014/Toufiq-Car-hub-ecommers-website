-- =========================================================================
-- Toufiq Car Hub BD - MySQL Database Schema & Seed Data
-- Database: toufiq_car_hub
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `toufiq_car_hub` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `toufiq_car_hub`;

-- 1. Table: admins
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(150) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Admin (User: admin / Pass: admin123)
INSERT INTO `admins` (`username`, `password`, `full_name`) VALUES
('admin', '$2y$10$eE0m9/eT1x2p50X56j.bxe8U92b45E0wY8J7kC.8lVd0sK7Z9Qn2a', 'Toufiq Ahmed (Showroom Admin)');

-- 2. Table: cars
DROP TABLE IF EXISTS `cars`;
CREATE TABLE `cars` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `brand` VARCHAR(80) NOT NULL DEFAULT 'BMW',
    `name` VARCHAR(150) NOT NULL,
    `series` VARCHAR(50) NOT NULL,
    `price_bdt` VARCHAR(50) NOT NULL,
    `price_number` DECIMAL(15,2) NOT NULL,
    `year` INT NOT NULL,
    `engine` VARCHAR(150) NOT NULL,
    `fuel` VARCHAR(50) NOT NULL,
    `transmission` VARCHAR(100) NOT NULL,
    `mileage` VARCHAR(50) DEFAULT 'Brand New',
    `color` VARCHAR(80) DEFAULT 'Alpine White',
    `image` TEXT NOT NULL,
    `description` TEXT NOT NULL,
    `seller_name` VARCHAR(150) DEFAULT 'Toufiq Car Hub Showroom',
    `seller_phone` VARCHAR(50) DEFAULT '+880 1712-345678',
    `seller_bank_info` TEXT,
    `status` VARCHAR(50) DEFAULT 'Available',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Table: orders
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_code` VARCHAR(50) NOT NULL UNIQUE,
    `car_id` INT NULL,
    `car_name` VARCHAR(150) NOT NULL,
    `car_price` VARCHAR(50) NOT NULL,
    `customer_name` VARCHAR(150) NOT NULL,
    `customer_phone` VARCHAR(50) NOT NULL,
    `customer_email` VARCHAR(150) NULL,
    `customer_address` TEXT NOT NULL,
    `payment_method` VARCHAR(50) NOT NULL,
    `bank_name` VARCHAR(100) NULL,
    `bank_account_no` VARCHAR(100) NULL,
    `transaction_id` VARCHAR(100) NULL,
    `customer_comment` TEXT NULL,
    `order_status` VARCHAR(50) DEFAULT 'Pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`car_id`) REFERENCES `cars`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Table: bookings
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(50) NOT NULL,
    `email` VARCHAR(150) NULL,
    `vehicle` VARCHAR(150) NOT NULL,
    `preferred_date` VARCHAR(50) NOT NULL,
    `notes` TEXT NULL,
    `status` VARCHAR(50) DEFAULT 'Pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Table: customers
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `phone` VARCHAR(50) NOT NULL,
    `address` TEXT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Table: reviews
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT NULL,
    `customer_name` VARCHAR(150) NOT NULL,
    `customer_designation` VARCHAR(150) NULL,
    `customer_location` VARCHAR(150) DEFAULT 'Dhaka, Bangladesh',
    `customer_avatar` TEXT NULL,
    `car_id` INT NULL,
    `car_name` VARCHAR(150) NOT NULL,
    `purchase_code` VARCHAR(50) NULL,
    `rating` INT DEFAULT 5,
    `review_text` TEXT NOT NULL,
    `verified_purchase` TINYINT(1) DEFAULT 1,
    `status` VARCHAR(50) DEFAULT 'Approved',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`car_id`) REFERENCES `cars`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
