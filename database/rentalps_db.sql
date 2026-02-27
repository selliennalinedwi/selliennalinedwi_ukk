-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2026 at 09:04 AM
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
-- Database: `rentalps_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `action` varchar(100) NOT NULL,
  `entity` varchar(100) NOT NULL,
  `entity_id` int(10) UNSIGNED DEFAULT NULL,
  `metadata` text DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `entity`, `entity_id`, `metadata`, `ip`, `user_agent`, `created_at`) VALUES
(1, 1, 'CREATE', 'items', 1, '{\"name\":\"PlayStation 4 Slim\"}', '127.0.0.1', 'Chrome', '2026-02-26 14:24:59'),
(2, 2, 'APPROVE', 'loans', 1, '{\"status\":\"ongoing\"}', '127.0.0.1', 'Chrome', '2026-02-26 14:24:59'),
(3, 2, 'PROCESS_RETURN', 'returns', 1, '{\"loan_id\":2}', '127.0.0.1', 'Chrome', '2026-02-26 14:24:59'),
(4, 5, 'register', 'user', 5, '{\"email\":\"sellienna123@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:26:51'),
(5, 5, 'logout', 'user', 5, '{\"email\":\"sellienna123@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:28:04'),
(6, 6, 'register', 'user', 6, '{\"email\":\"dimas123@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:29:12'),
(7, 6, 'login', 'user', 6, '{\"email\":\"dimas123@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:29:50'),
(8, 6, 'create', 'user', 7, '{\"email\":\"homanpkl@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:30:25'),
(9, 6, 'update', 'user', 7, '{\"email\":\"homanpkl@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:30:30'),
(10, 6, 'update', 'user', 7, '{\"email\":\"homanpkl@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:30:38'),
(11, 6, 'update', 'user', 7, '{\"email\":\"homanpkl@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:30:43'),
(12, 6, 'delete', 'user', 7, '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:30:46'),
(13, 6, 'create', 'category', 4, '{\"name\":\"dedde\",\"description\":\"wswdd\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:30:55'),
(14, 6, 'update', 'category', 4, '{\"name\":\"dedde\",\"description\":\"djiojfiow\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:31:01'),
(15, 6, 'delete', 'category', 4, '[]', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:31:05'),
(16, 6, 'create', 'item', 6, '{\"name\":\"rrt\",\"category_id\":\"2\",\"stock_total\":\"80\",\"stock_available\":\"80\",\"price_rate\":\"50000\",\"condition\":\"tidak baik\",\"photo\":\"\",\"description\":\"ddd\",\"is_active\":\"on\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:31:36'),
(17, 6, 'update', 'item', 6, '{\"name\":\"rrt\",\"category_id\":\"2\",\"stock_total\":\"80\",\"stock_available\":\"80\",\"price_rate\":\"50000.00\",\"condition\":\"tidak baik\",\"photo\":\"\",\"description\":\"fiufuehfuh\",\"is_active\":\"on\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:31:48'),
(18, 6, 'logout', 'user', 6, '{\"email\":\"dimas123@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:32:41'),
(19, 8, 'register', 'user', 8, '{\"email\":\"kanye123@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:33:18'),
(20, 8, 'logout', 'user', 8, '{\"email\":\"kanye123@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:33:42'),
(21, 8, 'login', 'user', 8, '{\"email\":\"kanye123@gmail.com\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 07:34:07');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Konsol PlayStation', 'Berbagai jenis konsol PlayStation', '2026-02-26 14:24:06', '2026-02-26 14:24:06'),
(2, 'Controller', 'Stick / Controller PS', '2026-02-26 14:24:06', '2026-02-26 14:24:06'),
(3, 'Aksesoris', 'Aksesoris tambahan PS', '2026-02-26 14:24:06', '2026-02-26 14:24:06');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `stock_total` int(10) UNSIGNED DEFAULT 0,
  `stock_available` int(10) UNSIGNED DEFAULT 0,
  `condition` varchar(100) DEFAULT 'baik',
  `price_rate` decimal(12,2) DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `category_id`, `name`, `stock_total`, `stock_available`, `condition`, `price_rate`, `description`, `photo`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'PlayStation 4 Slim', 5, 3, 'baik', 50000.00, 'PS4 Slim 1TB Fullset', 'ps4.jpg', 1, '2026-02-26 14:24:18', '2026-02-26 14:24:18'),
(2, 1, 'PlayStation 5 Digital', 2, 2, 'baik', 100000.00, 'PS5 Digital Edition', 'ps5.jpg', 1, '2026-02-26 14:24:18', '2026-02-26 14:24:18'),
(3, 2, 'DualShock 4', 10, 8, 'baik', 15000.00, 'Controller PS4 Original', 'ds4.jpg', 1, '2026-02-26 14:24:18', '2026-02-26 14:24:18'),
(4, 2, 'DualSense PS5', 6, 6, 'baik', 25000.00, 'Controller PS5 Original', 'dualsense.jpg', 1, '2026-02-26 14:24:18', '2026-02-26 14:24:18'),
(5, 3, 'HDMI Cable', 15, 15, 'baru', 5000.00, 'Kabel HDMI 2 Meter', 'hdmi.jpg', 1, '2026-02-26 14:24:18', '2026-02-26 14:24:18'),
(6, 2, 'rrt', 80, 80, 'tidak baik', 50000.00, 'fiufuehfuh', '', 1, '2026-02-26 07:31:36', '2026-02-26 07:31:48');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(10) UNSIGNED NOT NULL,
  `borrower_id` int(10) UNSIGNED NOT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('pending','approved','rejected','ongoing','returned') DEFAULT 'pending',
  `start_date` date NOT NULL,
  `end_date_plan` date NOT NULL,
  `deposit` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `borrower_id`, `approved_by`, `status`, `start_date`, `end_date_plan`, `deposit`, `notes`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 'ongoing', '2026-02-20', '2026-02-22', 100000.00, 'Main weekend', '2026-02-26 14:24:27', '2026-02-26 14:24:27'),
(2, 4, 2, 'returned', '2026-02-15', '2026-02-17', 100000.00, 'Acara keluarga', '2026-02-26 14:24:27', '2026-02-26 14:24:27');

-- --------------------------------------------------------

--
-- Table structure for table `loan_items`
--

CREATE TABLE `loan_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `loan_id` int(10) UNSIGNED NOT NULL,
  `item_id` int(10) UNSIGNED NOT NULL,
  `qty` int(10) UNSIGNED DEFAULT 1,
  `price_at_time` decimal(12,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loan_items`
--

INSERT INTO `loan_items` (`id`, `loan_id`, `item_id`, `qty`, `price_at_time`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 50000.00, '2026-02-26 14:24:38', '2026-02-26 14:24:38'),
(2, 1, 3, 2, 15000.00, '2026-02-26 14:24:38', '2026-02-26 14:24:38'),
(3, 2, 2, 1, 100000.00, '2026-02-26 14:24:38', '2026-02-26 14:24:38');

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `id` int(10) UNSIGNED NOT NULL,
  `loan_id` int(10) UNSIGNED NOT NULL,
  `received_by` int(10) UNSIGNED NOT NULL,
  `return_date_real` date NOT NULL,
  `condition_notes` text DEFAULT NULL,
  `late_fee` decimal(12,2) DEFAULT 0.00,
  `damage_fee` decimal(12,2) DEFAULT 0.00,
  `total_fee` decimal(12,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `returns`
--

INSERT INTO `returns` (`id`, `loan_id`, `received_by`, `return_date_real`, `condition_notes`, `late_fee`, `damage_fee`, `total_fee`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 2, '2026-02-17', 'Barang kembali dalam kondisi baik', 0.00, 0.00, 0.00, 'Tidak ada kendala', '2026-02-26 14:24:48', '2026-02-26 14:24:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','petugas','peminjam') DEFAULT 'peminjam',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Admin Rental', 'admin@rentalps.com', '$2y$10$examplehashadmin', 'admin', 1, '2026-02-26 14:23:53', '2026-02-26 14:23:53', NULL),
(2, 'Petugas 1', 'petugas@rentalps.com', '$2y$10$examplehashpetugas', 'petugas', 1, '2026-02-26 14:23:53', '2026-02-26 14:23:53', NULL),
(3, 'Budi Santoso', 'budi@gmail.com', '$2y$10$examplehashbudi', 'peminjam', 1, '2026-02-26 14:23:53', '2026-02-26 14:23:53', NULL),
(4, 'Siti Aminah', 'siti@gmail.com', '$2y$10$examplehashsiti', 'peminjam', 1, '2026-02-26 14:23:53', '2026-02-26 14:23:53', NULL),
(5, 'sellienna123', 'sellienna123@gmail.com', '$2y$10$pRvIoySgCje0XUDzhKPh.OjCc3NnCNH6/LBxGo5FyyitmiZCiBSta', 'peminjam', 1, '2026-02-26 07:26:51', '2026-02-26 07:26:51', NULL),
(6, 'dimas123', 'dimas123@gmail.com', '$2y$10$wbt5Xk4fe3nIzS5fN8lAqehECL3xKmSNW0lidPaQWi/O6nEPNQ3qa', 'admin', 1, '2026-02-26 07:29:12', '2026-02-26 07:29:12', NULL),
(7, 'homan pkl123', 'homanpkl@gmail.com', '$2y$10$3BCbAOJfI4buTj5/y3S08.ln2AgD.nN693DUOCyz0kWu25Zr6djIW', 'admin', 1, '2026-02-26 07:30:25', '2026-02-26 07:30:46', '2026-02-26 07:30:46'),
(8, 'kanye123', 'kanye123@gmail.com', '$2y$10$dcl.KLercp5IT9tZv0EEPe0LJvaVSeNnum1..KOqwz/ZDSQ9rquC2', 'petugas', 1, '2026-02-26 07:33:18', '2026-02-26 07:33:18', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_logs_user` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_items_category` (`category_id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status` (`status`),
  ADD KEY `fk_loans_borrower` (`borrower_id`),
  ADD KEY `fk_loans_approved_by` (`approved_by`);

--
-- Indexes for table `loan_items`
--
ALTER TABLE `loan_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_loanitems_loan` (`loan_id`),
  ADD KEY `fk_loanitems_item` (`item_id`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loan_id` (`loan_id`),
  ADD KEY `fk_returns_user` (`received_by`);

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
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `loan_items`
--
ALTER TABLE `loan_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `fk_items_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `fk_loans_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE SET NULL,
  ADD CONSTRAINT `fk_loans_borrower` FOREIGN KEY (`borrower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `loan_items`
--
ALTER TABLE `loan_items`
  ADD CONSTRAINT `fk_loanitems_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_loanitems_loan` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `fk_returns_loan` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_returns_user` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
