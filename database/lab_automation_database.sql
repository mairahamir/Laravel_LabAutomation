-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 15, 2025 at 09:47 PM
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
-- Database: `lab_automation`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-tester01@example.com|127.0.0.1', 'i:3;', 1759281481),
('laravel-cache-tester01@example.com|127.0.0.1:timer', 'i:1759281481;', 1759281481);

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
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `message`, `created_at`, `updated_at`) VALUES
(1, 'tester_ali', 'tester_ali@gmail.com', 'i have tested the product/testing assigned to me !', '2025-10-07 06:04:20', '2025-10-07 06:04:20'),
(2, 'Manager', 'Manager@gmail.com', 'i am daily monitoring the products', '2025-10-07 06:07:43', '2025-10-07 06:07:43'),
(3, 'tester_maira', 'tester_maira@gmail.com', 'my all testing about the product are done !', '2025-10-11 06:21:28', '2025-10-11 06:21:28'),
(4, 'tester_laiba', 'tester_laiba@gmail.com', 'I have tested all of the above products assigned to me.', '2025-10-16 02:35:49', '2025-10-16 02:35:49');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_29_182219_create_products_table', 1),
(5, '2025_09_29_182420_create_testings_table', 1),
(6, '2025_09_29_220916_add_role_to_users_table', 2),
(7, '2025_10_01_225518_update_status_column_in_testings_table', 3),
(8, '2025_09_30_010114_create_remarks_table', 3),
(9, '2025_10_03_183224_alter_status_enum_in_testings_table', 4),
(10, '2025_10_06_225636_create_contacts_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` varchar(10) NOT NULL,
  `product_code` varchar(255) DEFAULT NULL,
  `product_type` varchar(255) NOT NULL,
  `revision` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_id`, `product_code`, `product_type`, `revision`, `description`, `created_at`, `updated_at`) VALUES
(3, '0707041729', '1', 'Fuse', 0, 'check fuse quality and manufacturing.', '2025-10-01 08:59:39', '2025-10-05 06:21:57'),
(4, '2610057474', '3', 'charger', 0, 'test its resistance!', '2025-10-04 02:05:20', '2025-10-04 02:05:20'),
(6, '3525326558', '6', 'battery-mobile', 0, 'new product added fro testing', '2025-10-14 01:21:45', '2025-10-14 01:21:45'),
(7, '5609144179', '4', 'Socket', 0, 'test it!', '2025-10-16 02:24:51', '2025-10-16 02:24:51'),
(8, '9658827987', '3', 'Adapter', 0, 'test it !', '2025-10-16 02:25:19', '2025-10-16 02:25:19'),
(9, '4192941686', '7', 'Sensor', 0, 'test it!', '2025-10-16 02:28:38', '2025-10-16 02:28:38');

-- --------------------------------------------------------

--
-- Table structure for table `remarks`
--

CREATE TABLE `remarks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `testing_id` varchar(12) NOT NULL,
  `criteria` varchar(255) NOT NULL,
  `expected_output` varchar(255) NOT NULL,
  `actual_output` varchar(255) NOT NULL,
  `result` enum('Pass','Fail') NOT NULL,
  `comments` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `remarks`
--

INSERT INTO `remarks` (`id`, `testing_id`, `criteria`, `expected_output`, `actual_output`, `result`, `comments`, `created_at`, `updated_at`) VALUES
(3, '3', 'Resistance', 'good proceed to CPRI', 'need improvement in Fuse', 'Fail', 'send it to remake', '2025-10-01 09:20:30', '2025-10-01 09:20:30'),
(4, '6', 'Material Body', 'no need for improvement', 'need improvement', 'Fail', 'This product test fail to proceed', '2025-10-02 05:02:24', '2025-10-02 05:02:24'),
(5, '6', 'Material Body', 'no need for improvement', 'need improvement', 'Fail', 'remake it !', '2025-10-02 05:41:06', '2025-10-02 05:41:06'),
(6, '3', 'Engine performance', 'no need for improvement', 'need improvement', 'Pass', 'good', '2025-10-02 06:21:55', '2025-10-02 06:21:55');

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
('HeM8ODPx3Qj7AzZcQZY4XKgSIzgy4EywHqwqExYe', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieEU2dmltNmNhcDNteVdYY1Fzd0RIYWZTYmVsSWM3b1lISXpqbEZhUyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7fX0=', 1760557123);

-- --------------------------------------------------------

--
-- Table structure for table `testings`
--

CREATE TABLE `testings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `testing_id` varchar(12) NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `testing_code` varchar(255) NOT NULL,
  `roll_number` int(11) NOT NULL,
  `testing_type` varchar(255) NOT NULL,
  `status` enum('pending','passed','failed','sent_to_cpri','approved') DEFAULT 'pending',
  `remarks` longtext DEFAULT NULL,
  `tested_by` varchar(255) DEFAULT NULL,
  `result` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testings`
--

INSERT INTO `testings` (`id`, `testing_id`, `product_id`, `testing_code`, `roll_number`, `testing_type`, `status`, `remarks`, `tested_by`, `result`, `created_at`, `updated_at`) VALUES
(7, '000300004004', 4, '4', 4, 'Resistance', 'sent_to_cpri', NULL, 'tester_ali', NULL, '2025-10-04 02:06:16', '2025-10-14 01:24:55'),
(8, '000300005005', 4, '5', 5, 'Electrical', 'pending', NULL, 'tester_sara', NULL, '2025-10-06 11:00:20', '2025-10-06 11:00:20'),
(9, '000600006006', 6, '6', 6, 'working Test', 'pending', NULL, 'tester_maira', NULL, '2025-10-14 01:22:19', '2025-10-14 01:26:45'),
(10, '000300008008', 8, '8', 8, 'Connector', 'sent_to_cpri', NULL, 'tester_laiba', NULL, '2025-10-16 02:31:12', '2025-10-16 02:38:03'),
(11, '000300006006', 8, '6', 6, 'Functional Test', 'sent_to_cpri', NULL, 'tester_laiba', NULL, '2025-10-16 02:34:05', '2025-10-16 02:38:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('admin','manager','tester') NOT NULL DEFAULT 'tester',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', 'admin', NULL, '$2y$12$wvgK9vkWaG7qstPv46JIWOAXNiJ6g/4liB8sXw0CHk/4xrrJba.Vi', NULL, '2025-09-30 03:27:02', '2025-09-30 03:27:02'),
(6, 'tester_ali', 'tester_ali@gmail.com', 'tester', NULL, '$2y$12$udH7VO4he8efuTDvkCbqzezfmEfS2/n6cHpAEc9yINk27i86INDUW', NULL, '2025-10-01 08:58:31', '2025-10-01 08:58:31'),
(8, 'tester_maira', 'tester_maira@gmail.com', 'tester', NULL, '$2y$12$Pq1iRTPY3M9VTWdwrHEI7eKBuEvNxp6mAUEwK7Y5GXNZWSDN2epPq', NULL, '2025-10-02 03:41:32', '2025-10-02 03:41:52'),
(9, 'Manager', 'Manager@gmail.com', 'manager', NULL, '$2y$12$ukxCn512nHoP0NxuEgRdTe4j2MKwwGMdS2l7XRCrW9p8kMPMstS76', NULL, '2025-10-05 08:57:47', '2025-10-05 08:57:47'),
(11, 'tester_laiba', 'tester_laiba@gmail.com', 'tester', NULL, '$2y$12$ElY/qtBz3OaRsIofnHd6remqq21mCzOQx3AeHD/K8ElJ0dHdDKqxi', NULL, '2025-10-16 02:23:28', '2025-10-16 02:23:28');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_product_id_unique` (`product_id`);

--
-- Indexes for table `remarks`
--
ALTER TABLE `remarks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `testings`
--
ALTER TABLE `testings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `testings_testing_id_unique` (`testing_id`),
  ADD KEY `testings_product_id_foreign` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `remarks`
--
ALTER TABLE `remarks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `testings`
--
ALTER TABLE `testings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `testings`
--
ALTER TABLE `testings`
  ADD CONSTRAINT `testings_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
