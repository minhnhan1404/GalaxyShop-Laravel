-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2025 at 04:59 AM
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
-- Database: `galaxyshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Apple', 'apple', '2025-10-14 10:12:12', '2025-10-14 10:12:12'),
(2, 'Samsung', 'samsung', '2025-10-14 10:12:12', '2025-10-14 10:12:12'),
(3, 'Acer', 'acer', '2025-10-14 10:12:12', '2025-10-14 10:12:12');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `created_at`, `updated_at`) VALUES
(1, 'Điện thoại', 'dien-thoai', NULL, '2025-10-14 10:12:11', '2025-10-14 10:12:11'),
(2, 'Laptop', 'laptop', NULL, '2025-10-14 10:12:11', '2025-10-14 10:12:11'),
(3, 'Tablet', 'tablet', NULL, '2025-10-14 10:12:11', '2025-10-14 10:12:11');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `old_price` decimal(12,2) DEFAULT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `price`, `old_price`, `stock_quantity`, `image`, `category_id`, `brand_id`, `created_at`, `updated_at`) VALUES
(4, 'Điện thoại iPhone 16 Pro Max 256GB', 'dien-thoai-iphone-16-pro-max-256gb', 'Kích thước màn hình	\r\n6.3 inches\r\n\r\nCông nghệ màn hình	\r\nSuper Retina XDR OLED\r\n\r\nCamera sau	\r\nCamera chính: 48MP, f/1.78, 24mm, chống rung quang học dịch chuyển cảm biến thế hệ thứ hai, Focus Pixels 100%, hỗ trợ ảnh có độ phân giải siêu cao\r\nHỗ trợ Telephoto 2x 12MP: 52 mm, ƒ/1.6\r\nCamera góc siêu rộng: 48MP, 13 mm, ƒ/2.2 và trường ảnh 120°, H\r\n\r\nCamera trước	\r\n12MP, ƒ/1.9, Tự động lấy nét theo pha Focus Pixels\r\n\r\nChipset	\r\nApple A18 Pro\r\n\r\nCông nghệ NFC	\r\nCó\r\n\r\nBộ nhớ trong	\r\n128 GB\r\n\r\nThẻ SIM	\r\nSim kép (nano-Sim và e-Sim) - Hỗ trợ 2 e-Sim\r\n\r\nHệ điều hành	\r\niOS 18\r\n\r\nĐộ phân giải màn hình	\r\n2622 x 1206 pixels\r\n\r\nTính năng màn hình	\r\nDynamic Island\r\nMàn hình HDR\r\nTrue Tone\r\nDải màu rộng (P3)\r\nHaptic Touch\r\nTỷ lệ tương phản 2.000.000:1\r\nĐộ sáng tối đa 1000 nit\r\n460 ppi\r\nLớp phủ kháng dầu chống in dấu vân tay\r\nHỗ trợ hiển thị đồng thời nhiều ngôn ngữ và ký tự\r\n\r\nLoại CPU	\r\nCPU 6 lõi mới với 2 lõi hiệu năng và 4 lõi tiết kiệm điện\r\n\r\nTương thích	\r\nTương Thích Với Thiết Bị Trợ Thính', 25990000.00, NULL, 1, 'products/XkVToYp1AjlqJp1rkEUbEKm9Hv2ljF25Goc2duXT.jpg', 1, 1, '2025-10-24 21:23:22', '2025-10-24 21:23:22'),
(5, 'Laptop Gaming Acer Nitro V ANV15-51-57B2', 'laptop-gaming-acer-nitro-v-anv15-51-57b2', 'Loại card đồ họa	\r\nNVIDIA GeForce RTX 4050 6GB GDDR6 VRAM\r\n\r\nDung lượng RAM	\r\n16GB\r\n\r\nLoại RAM	\r\nDDR5 5200Mhz\r\n\r\nSố khe ram	\r\n2 khe (Máy nguyên bản 2x 8GB, nâng cấp tối đa 32GB)\r\n\r\nỔ cứng	\r\n512GB PCIe NVMe SED SSD (nâng cấp tối đa 2 TB Gen4, 16 Gb/s, NVMe)\r\n\r\nKích thước màn hình	\r\n15.6 inches\r\n\r\nCông nghệ màn hình	\r\n45% NTSC\r\nAcer ComfyView\r\n250 nits\r\n\r\nPin	\r\n4 Cell, 57 Whr\r\n\r\nHệ điều hành	\r\nWindows 11 64 Bit\r\n\r\nĐộ phân giải màn hình	\r\n1920 x 1080 pixels (FullHD)\r\n\r\nLoại CPU	\r\nIntel Core i5-13420H (8 nhân/12 luồng, Turbo Boost 4.6 GHz, 12 MB)\r\n\r\nCổng giao tiếp	\r\n1x USB Type-C\r\n3x USB 3.2 Gen 1\r\n1x HDMI 2.1\r\n1x Ethernet (RJ-45)\r\n1x 3.5 mm headphone/speaker jack\r\n1x DC-in jack', 23290000.00, NULL, 1, 'products/Cd55O09Iu15vs3OTGelqMEYJThE8BIMJV4QQ8CDi.jpg', 2, 3, '2025-10-24 21:44:16', '2025-10-24 21:44:16'),
(6, 'Điện thoại iPhone 16 Pro Max 256GB', 'dien-thoai-iphone-16-pro-max-256gb-2', 'Bảng thông số cấu hình kỹ thuật của điện thoại iPhone 16 Pro Max (256GB)\r\nĐánh giá chi tiết những điểm nổi bật của iPhone 16 Pro Max (256GB)\r\nThiết kế tinh tế với titan cấp 5 và lớp hoàn thiện phun cát\r\niPhone 16 Pro Max (256GB) có màn hình lớn, viền mỏng\r\nKiểm soát hoàn toàn với Camera Control\r\nCamera của iPhone 16 Pro Max (256GB)\r\nChip A18 Pro là bộ não đằng sau Apple Intelligence của iPhone 16 Pro Max (256GB)\r\nThời lượng PIN tuyệt vời đến 4 giờ\r\niPhone 16 Pro Max (256GB) có giá như thế nào?\r\nSo sánh iPhone 16 Pro Max (256GB) với iPhone 15 Pro\r\nKích thước của iPhone 16 Pro Max (256GB) lớn hơn iPhone 15 Pro\r\nCamera tốt hơn trên iPhone 16 Pro Max\r\nHiệu suất đáng tin cậy hơn \r\niPhone 16 Pro Max (256GB) có thời lượng PIN tốt hơn\r\nMua iPhone 16 Pro Max (256GB) Chính hãng VN/A tại Hoàng Hà Mobile', 25900000.00, NULL, 1, 'products/XfO1YV90rnmbwTFHzspcGMECdCm3zBFcJ08QY1MA.jpg', 1, 1, '2025-10-29 22:38:57', '2025-10-29 22:38:57');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('EpSkSp3mplqa49rjLBB6WUb3BgKH7G8D95XFN95g', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQTJoS2Rka3dhQndtMDY4UjN5RUhLdDdzSTRFVHYyR2NOQWNOQ2NGUyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9kdWN0cy81Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mzt9', 1762401541);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone_number`, `address`, `role`, `created_at`, `updated_at`) VALUES
(1, 'nhan', 'minhnhan1442003@gmail.com', '$2y$12$vJumJpaq1wxOmuTbv4dNd.oa.x8qZwsN5z83nMsMKkzzMjhHaw3dW', NULL, NULL, 'admin', '2025-10-15 20:31:44', '2025-10-16 03:48:36'),
(2, 'Lê nhân', 'minhnhanvip14042003@gmail.com', '$2y$12$kmgMW67hG8mWLIsBl4.zGeFZwW.Z0FVv.Hx2tKybXciNeX5lozmry', NULL, NULL, 'customer', '2025-10-15 21:46:26', '2025-10-15 21:46:26'),
(3, 'Lê trần minh nhân', 'admin@gmail.com', '$2y$12$ZmbGUAQJ.A7uzTcJCzGQ4.acfJ76M.d47mOo30ERXyKsojYZv/nzm', NULL, NULL, 'admin', '2025-10-24 20:41:44', '2025-10-25 03:42:04');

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
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
