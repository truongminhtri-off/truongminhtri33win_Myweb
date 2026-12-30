-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2026 at 07:48 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `myshop.`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Logitech', 'logitech', 'Thiết bị ngoại vi Thụy Sĩ', NULL, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(2, 'Keychron', 'keychron', 'Bàn phím cơ không dây', NULL, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(3, 'Dell', 'dell', 'Màn hình và máy tính văn phòng', NULL, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(4, 'Sony', 'sony', 'Thiết bị âm thanh chất lượng cao', NULL, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(5, 'Anker', 'anker', 'Phụ kiện sạc và cáp kết nối', NULL, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Chuột máy tính', 'chuot-may-tinh', 'Chuột văn phòng và gaming', NULL, 1, '2026-12-30 13:46:57', '2026-12-30 13:46:57'),
(2, 'Bàn phím', 'ban-phim', 'Bàn phím cơ và văn phòng', NULL, 1, '2026-12-30 13:46:57', '2026-12-30 13:46:57'),
(3, 'Màn hình', 'man-hinh', 'Màn hình học tập và làm việc', NULL, 1, '2026-12-30 13:46:57', '2026-12-30 13:46:57'),
(4, 'Tai nghe', 'tai-nghe', 'Tai nghe có dây và không dây', NULL, 1, '2026-12-30 13:46:57', '2026-12-30 13:46:57'),
(5, 'Phụ kiện & laptop', 'phu-kien-laptop', 'Thiết bị kết nối và laptop', NULL, 1, '2026-12-30 13:46:57', '2026-12-30 13:46:57');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(250) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `sku`, `name`, `slug`, `price`, `sale_price`, `quantity`, `image`, `description`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'SKU001', 'Logitech M331 Silent', 'logitech-m331', 350000.00, 299000.00, 30, NULL, NULL, 1, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(2, 1, 1, 'SKU002', 'Logitech G102 Lightsync', 'logitech-g102', 450000.00, 390000.00, 25, NULL, NULL, 1, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(3, 1, 1, 'SKU003', 'Logitech MX Master 3S', 'logitech-mx-master-3s', 2490000.00, 2290000.00, 10, NULL, NULL, 1, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(4, 1, 1, 'SKU004', 'Logitech Pebble M350', 'logitech-pebble-m350', 490000.00, NULL, 20, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(5, 2, 2, 'SKU005', 'Keychron K2 V2', 'keychron-k2-v2', 1890000.00, 1690000.00, 15, NULL, NULL, 1, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(6, 2, 2, 'SKU006', 'Keychron K6 Pro', 'keychron-k6-pro', 2390000.00, NULL, 12, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(7, 2, 2, 'SKU007', 'Keychron V1 Max', 'keychron-v1-max', 2190000.00, 1990000.00, 8, NULL, NULL, 1, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(8, 2, 1, 'SKU008', 'Logitech K380 Bluetooth', 'logitech-k380', 690000.00, 590000.00, 40, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(9, 3, 3, 'SKU009', 'Dell UltraSharp U2424H', 'dell-u2424h', 6290000.00, 5890000.00, 7, NULL, NULL, 1, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(10, 3, 3, 'SKU010', 'Dell P2422H 24 inch', 'dell-p2422h', 4390000.00, NULL, 14, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(11, 3, 3, 'SKU011', 'Dell SE2422H 75Hz', 'dell-se2422h', 2790000.00, 2590000.00, 18, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(12, 3, 3, 'SKU012', 'Dell S2722QC 4K', 'dell-s2722qc', 9490000.00, 8990000.00, 5, NULL, NULL, 1, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(13, 4, 4, 'SKU013', 'Sony WH-1000XM5', 'sony-wh-1000xm5', 7990000.00, 7490000.00, 9, NULL, NULL, 1, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(14, 4, 4, 'SKU014', 'Sony WH-CH520', 'sony-wh-ch520', 1190000.00, 990000.00, 22, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(15, 4, 4, 'SKU015', 'Sony MDR-ZX110AP', 'sony-mdr-zx110ap', 490000.00, NULL, 35, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(16, 4, 1, 'SKU016', 'Logitech G435 Wireless', 'logitech-g435', 1590000.00, 1390000.00, 16, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(17, 5, 5, 'SKU017', 'Anker Nano II 65W', 'anker-nano-ii-65w', 890000.00, 790000.00, 28, NULL, NULL, 1, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(18, 5, 5, 'SKU018', 'Anker Hub USB-C 7-in-1', 'anker-hub-7in1', 1150000.00, NULL, 19, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(19, 5, 5, 'SKU019', 'Anker PowerCore 20000mAh', 'anker-powercore-20000', 1090000.00, 950000.00, 24, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(20, 5, 5, 'SKU020', 'Anker Cable USB-C 100W', 'anker-cable-100w', 250000.00, NULL, 50, NULL, NULL, 0, 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password_hash`, `phone`, `address`, `avatar`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Quản trị viên', 'admin', 'admin@myshop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901000001', 'TP. HCM', NULL, 'admin', 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(2, 'Nhân viên kho', 'staff', 'staff@myshop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901000002', 'TP. HCM', NULL, 'staff', 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58'),
(3, 'Khách hàng mẫu', 'customer', 'customer@myshop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901000003', 'TP. HCM', NULL, 'customer', 1, '2026-12-30 13:46:58', '2026-12-30 13:46:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
