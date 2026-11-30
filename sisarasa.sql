-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 30, 2026 at 08:42 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sisarasa`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Roti & Pastri', 'roti-pastry', 'croissant', 1, '2026-11-28 04:23:59', '2026-11-28 04:23:59'),
(2, 'Makanan Berat', 'makanan-berat', 'bowl-food', 1, '2026-11-28 04:23:59', '2026-11-28 04:23:59'),
(3, 'Sayur & Buah', 'sayur-buah', 'carrot', 1, '2026-11-28 04:23:59', '2026-11-28 04:23:59'),
(4, 'Minuman', 'minuman-kopi', 'mug-hot', 1, '2026-11-28 04:23:59', '2026-11-28 04:23:59'),
(5, 'Camilan', 'camilan', 'cookie', 1, '2026-11-28 04:23:59', '2026-11-28 04:23:59');

-- --------------------------------------------------------

--
-- Table structure for table `disputes`
--

CREATE TABLE `disputes` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `previous_order_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason_category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `resolution_status` enum('open','in_review','resolved_refund','resolved_rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `disputes`
--

INSERT INTO `disputes` (`id`, `order_id`, `user_id`, `previous_order_status`, `reason_category`, `description`, `resolution_status`, `admin_notes`, `created_at`, `updated_at`) VALUES
(1, 3, 3, NULL, 'Toko Tutup Saat Jam Ambil', 'Saya datang ke toko pukul 19:30 sesuai jam pengambilan di tiket, namun rolling door toko sudah ditutup dan staf tidak ada.', 'open', NULL, '2026-11-26 07:24:02', '2026-11-28 04:24:02');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `merchants`
--

CREATE TABLE `merchants` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `store_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `street_address` text COLLATE utf8mb4_unicode_ci,
  `address_detail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `operating_hours` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `operating_days` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_status` enum('pending','approved','rejected','needs_revision') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `merchants`
--

INSERT INTO `merchants` (`id`, `user_id`, `store_name`, `description`, `address`, `province`, `city`, `district`, `postal_code`, `street_address`, `address_detail`, `latitude`, `longitude`, `operating_hours`, `operating_days`, `verification_status`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(1, 5, 'Roti Berkah Artisan Bakery', 'Toko roti artisan dengan bahan premium. Roti harian kami dipanggang setiap pagi dan makanan berlebih di sore hari kami jual dengan harga hemat!', 'Jl. Tebet Raya No. 42, Tebet Timur, Jakarta Selatan', NULL, NULL, NULL, NULL, NULL, NULL, '-6.2289123', '106.8528456', '08:00 - 21:00 WIB', NULL, 'approved', NULL, '2026-11-28 04:24:01', '2026-11-28 04:24:01'),
(2, 6, 'Dapur Nusantara Surplus', 'Masakan khas nusantara higienis dan nikmat. Porsi lebih dari prasmanan dan catering siang kami kurasi hangat untuk dinikmati saat makan malam.', 'Jl. HOS Cokroaminoto No. 18, Menteng, Jakarta Pusat', NULL, NULL, NULL, NULL, NULL, NULL, '-6.1925345', '106.8331234', '10:00 - 22:00 WIB', NULL, 'approved', NULL, '2026-11-28 04:24:01', '2026-11-28 04:24:01'),
(3, 7, 'Fresh Green Mart & Salad Bar', 'Pasar mini organik dan salad bar sehat. Potongan buah segar, sayur hidroponik, dan cold pressed juice siap dinikmati.', 'Jl. Senopati No. 88, Kebayoran Baru, Jakarta Selatan', NULL, NULL, NULL, NULL, NULL, NULL, '-6.2367890', '106.8091234', '09:00 - 20:30 WIB', NULL, 'approved', NULL, '2026-11-28 04:24:01', '2026-11-28 04:24:01'),
(4, 8, 'Kedai Kopi & Donat Senja', 'Donat kentang empuk aneka topping dan kopi susu gula aren buatan sendiri.', 'Jl. K.H. Mas Mansyur No. 55, Tanah Abang, Jakarta Pusat', NULL, NULL, NULL, NULL, NULL, NULL, '-6.1872111', '106.8145222', '07:00 - 19:00 WIB', NULL, 'pending', NULL, '2026-11-28 04:24:02', '2026-11-28 04:24:02');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000010_create_merchants_table', 1),
(5, '2026_01_01_000020_create_categories_table', 1),
(6, '2026_01_01_000030_create_surplus_offers_table', 1),
(7, '2026_01_01_000040_create_orders_table', 1),
(8, '2026_01_01_000050_create_disputes_table', 1),
(9, '2026_01_01_000060_create_reviews_table', 1),
(10, '2026_01_02_000010_add_image_path_and_soft_deletes_to_surplus_offers_table', 2),
(11, '2026_01_02_000020_add_previous_order_status_to_disputes_table', 2),
(12, '2026_01_02_000030_add_address_fields_and_operating_days_to_merchants_table', 3),
(13, '2026_01_02_000040_update_category_names', 3);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `order_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `surplus_offer_id` bigint UNSIGNED NOT NULL,
  `quantity` int UNSIGNED NOT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `status` enum('pending_payment','paid_ready_for_pickup','picked_up','no_show','cancelled','disputed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paid_ready_for_pickup',
  `picked_up_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `qr_token`, `user_id`, `surplus_offer_id`, `quantity`, `total_amount`, `status`, `picked_up_at`, `created_at`, `updated_at`) VALUES
(1, 'SSR-20261128-A101', '53a8a5c2-2907-452f-ab3d-b35245462e03', 3, 1, 1, '32000.00', 'paid_ready_for_pickup', NULL, '2026-11-28 03:59:02', '2026-11-28 04:24:02'),
(2, 'SSR-20261127-B202', 'e4ae0f0b-7d9d-4401-95df-2a488b990fa9', 3, 3, 1, '18000.00', 'picked_up', '2026-11-27 19:15:00', '2026-11-27 10:00:00', '2026-11-28 04:24:02'),
(3, 'SSR-20261126-C303', 'b230f0ec-172d-4361-9966-270da79074c7', 3, 2, 1, '24000.00', 'disputed', NULL, '2026-11-26 04:24:02', '2026-11-28 04:24:02');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `merchant_id` bigint UNSIGNED NOT NULL,
  `rating` tinyint UNSIGNED NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `order_id`, `user_id`, `merchant_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 2, 5, 'Porsinya sangat banyak dan rasanya masih hangat saat diambil! Sangat menghemat pengeluaran makan malam.', '2026-11-28 04:24:02', '2026-11-28 04:24:02');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('8z4EMREVzl46NMEA8HmVw3p5kn91XRumNTd4FE6c', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 16; Pixel 10) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMm1MMzRoZ3Y5VUt3SDhNRGY2RXJRUFNxNDA3T0FhcGlXVkU5VnlYMiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fX0=', 1796007277),
('BehaXb2nNNGE72wDSh2sTUGU5gO9wY2xpcOg7WIP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWHlCNEdnMFRaUzA5ZjNPdDkzYWdubTRZcllqU0RSNzFLcHRSOGVQaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9leHBsb3JlIjtzOjU6InJvdXRlIjtzOjEwOiJidXllci5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796027928),
('W1BZzsHBftDTbOMB7MNqvsWOLbM5PGhuMiAcA73r', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYm55T3V0NndsRHd2aDJwRXRIejM2aEZoczl2MkFYZDJ4OGRJS3hKTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9leHBsb3JlIjtzOjU6InJvdXRlIjtzOjEwOiJidXllci5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796016539);

-- --------------------------------------------------------

--
-- Table structure for table `surplus_offers`
--

CREATE TABLE `surplus_offers` (
  `id` bigint UNSIGNED NOT NULL,
  `merchant_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `offer_type` enum('surprise_bag','specific_item') COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_price` decimal(12,2) NOT NULL,
  `discounted_price` decimal(12,2) NOT NULL,
  `total_qty` int UNSIGNED NOT NULL,
  `remaining_qty` int UNSIGNED NOT NULL,
  `pickup_start_at` datetime NOT NULL,
  `pickup_end_at` datetime NOT NULL,
  `allergen_notes` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','active','sold_out','expired','paused') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `surplus_offers`
--

INSERT INTO `surplus_offers` (`id`, `merchant_id`, `category_id`, `title`, `image_path`, `offer_type`, `original_price`, `discounted_price`, `total_qty`, `remaining_qty`, `pickup_start_at`, `pickup_end_at`, `allergen_notes`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 'Surprise Bag Roti Artisan & Pastry', 'offers/WAjVHlcPZzZhJv2oS85W5c3NJrpKEOjnkMdrpgqA.jpg', 'surprise_bag', '85000.00', '32000.00', 10, 7, '2026-11-28 17:30:00', '2026-11-28 21:00:00', 'Mengandung gluten, telur, susu, dan kemungkinan jejak kacang.', 'active', '2026-11-28 04:24:02', '2026-11-29 12:07:29', NULL),
(2, 1, 1, 'Paket 3 Pcs Croissant Almond & Cinnamon Danish', 'offers/ZYKjZdWi5y8LtrqZVbdzHMjWIxUEKCniFRmg0WyD.jpg', 'specific_item', '60000.00', '24000.00', 5, 3, '2026-11-28 18:00:00', '2026-11-28 20:45:00', 'Mengandung kacang almond, gandum (gluten), susu sapi.', 'active', '2026-11-28 04:24:02', '2026-11-29 12:08:16', NULL),
(3, 2, 2, 'Paket Nasi Gudeg Komplit Ayam Suwir & Telur', 'offers/lryy8b7sbD9dR7PITogexaWWrikthEzySY46dvOB.jpg', 'specific_item', '45000.00', '18000.00', 8, 5, '2026-11-28 16:30:00', '2026-11-28 21:30:00', 'Mengandung santan kelapa dan telur.', 'active', '2026-11-28 04:24:02', '2026-11-29 00:17:15', NULL),
(4, 2, 2, 'Mystery Box Lauk Pauk Nusantara Senja', 'offers/eI9t5tvxnqoysV2MS0M2RU4I6180qnIoOrGrPKt5.jpg', 'surprise_bag', '70000.00', '28000.00', 6, 4, '2026-11-28 17:00:00', '2026-11-28 21:00:00', 'Campuran aneka lauk harian (ayam, sayur, tempe, tahu). Bisa mengandung cabai/pedas.', 'active', '2026-11-28 04:24:02', '2026-11-29 00:18:14', NULL),
(5, 3, 3, 'Fresh Bowl Salad Buah & Sayuran Organik', 'offers/w4Dp8MC1njwR9vBSfTBeGpawgI3BHLZsgHqSf4xR.webp', 'surprise_bag', '90000.00', '35000.00', 7, 6, '2026-11-28 16:00:00', '2026-11-28 20:00:00', 'Dressing mayones mengandung telur, opsi yogurt mengandung susu.', 'active', '2026-11-28 04:24:02', '2026-11-29 12:11:14', NULL),
(6, 1, 1, 'Pastry Mas Pierre', 'offers/TuMKX0rb6kULnBOWjqtX48YZmmJDvrxhVkI9awyU.webp', 'specific_item', '20000.00', '8000.00', 5, 5, '2026-11-28 17:30:00', '2026-11-28 21:00:00', 'Rasa Coklat 2, Vanila 1, Tiramisu 2', 'active', '2026-11-28 12:23:21', '2026-11-29 12:06:15', NULL),
(7, 1, 1, 'Percobaan', 'offers/LTj1L96UgutbdGJMt1RTvlNdAdqdVhdvtzoGjC8x.webp', 'specific_item', '80000.00', '8000.00', 5, 5, '2026-11-29 17:30:00', '2026-11-29 21:00:00', 'Mengandung Roti', 'active', '2026-11-29 14:03:52', '2026-11-29 14:04:43', '2026-11-29 14:04:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('buyer','merchant','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'buyer',
  `status` enum('active','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `status`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Raffi Saputra', 'raffsptraa@gmail.com', '085133472065', 'buyer', 'active', NULL, '$2y$12$R4zvhfTyaeTHzZ6TpIwaU.chs9xxlYKWxkbzIJjiUPMTREhpFqTVS', NULL, '2026-11-28 04:05:24', '2026-11-28 04:05:24'),
(2, 'Administrator SisaRasa', 'admin@sisarasa.id', '081299990001', 'admin', 'active', NULL, '$2y$12$FGgbE97rgGMzhXVtQrBALeijxRdY.42fAIuQP733O3OZLvWH3t1yW', NULL, '2026-11-28 04:24:00', '2026-11-28 04:24:00'),
(3, 'Budi Santoso', 'buyer@sisarasa.id', '081233334444', 'buyer', 'active', NULL, '$2y$12$FE2SbcHbz5qqcyrqL08L8.QyVPmIS3u2LIj/YS/E0lUKYzkWC5Zt6', NULL, '2026-11-28 04:24:00', '2026-11-28 04:24:00'),
(4, 'Akun Ditangguhkan', 'troublemaker@sisarasa.id', '081200000000', 'buyer', 'suspended', NULL, '$2y$12$LMeFD7kTfov4pZTuc26OcOzi7T6iUPCGKQoxOR16rrVEabhZGRQt6', NULL, '2026-11-28 04:24:00', '2026-11-28 04:24:00'),
(5, 'Chef Pierre (Roti Berkah)', 'baker@sisarasa.id', '081211112222', 'merchant', 'active', NULL, '$2y$12$Nl/I5fZKFgkdIIO8p4R1Ve.G/6fmL0VwR1MlPOQ8P.6TPlDisyvOy', NULL, '2026-11-28 04:24:01', '2026-11-28 04:24:01'),
(6, 'Ibu Siti (Dapur Nusantara)', 'resto@sisarasa.id', '081255556666', 'merchant', 'active', NULL, '$2y$12$zIACw7UtoJ6UTILk9JVIDun8KjFZTee4QROI/E16EojidbtToly8K', NULL, '2026-11-28 04:24:01', '2026-11-28 04:24:01'),
(7, 'Rian (Fresh Green Mart)', 'salad@sisarasa.id', '081277778888', 'merchant', 'active', NULL, '$2y$12$ghPCzPxhu7ITIjVNP27whOoN9URWAWn8msRoOS/Q6gKjXhrXSm.jO', NULL, '2026-11-28 04:24:01', '2026-11-28 04:24:01'),
(8, 'Hendra (Kedai Kopi Senja)', 'newtoko@sisarasa.id', '081299998888', 'merchant', 'active', NULL, '$2y$12$wSpEsiDwsuEU0vB1RxcJ4.qM0e3M09oGlAjwA/YGVXoPL8qoDUcky', NULL, '2026-11-28 04:24:02', '2026-11-28 04:24:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_is_active_index` (`is_active`);

--
-- Indexes for table `disputes`
--
ALTER TABLE `disputes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `disputes_order_id_foreign` (`order_id`),
  ADD KEY `disputes_user_id_foreign` (`user_id`),
  ADD KEY `disputes_resolution_status_index` (`resolution_status`);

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
-- Indexes for table `merchants`
--
ALTER TABLE `merchants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `merchants_user_id_foreign` (`user_id`),
  ADD KEY `merchants_latitude_index` (`latitude`),
  ADD KEY `merchants_longitude_index` (`longitude`),
  ADD KEY `merchants_verification_status_index` (`verification_status`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_code_unique` (`order_code`),
  ADD UNIQUE KEY `orders_qr_token_unique` (`qr_token`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_surplus_offer_id_foreign` (`surplus_offer_id`),
  ADD KEY `orders_status_index` (`status`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_order_id_foreign` (`order_id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_merchant_id_foreign` (`merchant_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `surplus_offers`
--
ALTER TABLE `surplus_offers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `surplus_offers_merchant_id_foreign` (`merchant_id`),
  ADD KEY `surplus_offers_category_id_foreign` (`category_id`),
  ADD KEY `surplus_offers_offer_type_index` (`offer_type`),
  ADD KEY `surplus_offers_pickup_start_at_index` (`pickup_start_at`),
  ADD KEY `surplus_offers_pickup_end_at_index` (`pickup_end_at`),
  ADD KEY `surplus_offers_status_index` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`),
  ADD KEY `users_status_index` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `disputes`
--
ALTER TABLE `disputes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `merchants`
--
ALTER TABLE `merchants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `surplus_offers`
--
ALTER TABLE `surplus_offers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `disputes`
--
ALTER TABLE `disputes`
  ADD CONSTRAINT `disputes_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `disputes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `merchants`
--
ALTER TABLE `merchants`
  ADD CONSTRAINT `merchants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_surplus_offer_id_foreign` FOREIGN KEY (`surplus_offer_id`) REFERENCES `surplus_offers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_merchant_id_foreign` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `surplus_offers`
--
ALTER TABLE `surplus_offers`
  ADD CONSTRAINT `surplus_offers_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `surplus_offers_merchant_id_foreign` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
