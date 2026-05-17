-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 17, 2026 at 12:55 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tiketacara`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendees`
--

CREATE TABLE `attendees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qr_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_attended` tinyint(1) NOT NULL DEFAULT 0,
  `attended_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendees`
--

INSERT INTO `attendees` (`id`, `order_id`, `order_item_id`, `ticket_id`, `event_id`, `name`, `email`, `phone`, `qr_code`, `qr_image`, `is_attended`, `attended_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 1, 'Demo User #1', 'demo@tiketacara.com', '6281234567890', 'QR-DPLR3ZTVDRST', NULL, 1, '2026-04-02 11:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(2, 1, 1, 2, 1, 'Demo User #2', 'demo@tiketacara.com', '6281234567890', 'QR-MG0YUELLBP7Z', NULL, 0, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(3, 2, 2, 7, 3, 'Demo User', 'demo@tiketacara.com', '6281234567890', 'QR-OIPGDVOGS4IU', NULL, 1, '2026-04-17 11:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(4, 5, 5, 17, 8, 'Demo User', 'demo@tiketacara.com', '6281234567890', 'QR-8IXJKIGBNEKC', NULL, 1, '2026-03-18 11:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(5, 6, 6, 7, 3, 'Rizky Firmansyah', 'rizky.firmansyah@gmail.com', '6281111111111', 'QR-81BT835TMCXW', NULL, 1, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(6, 7, 7, 2, 1, 'Siti Nurhaliza #1', 'siti.nurhaliza@gmail.com', '6282222222222', 'QR-JFQHNKLU07RN', NULL, 1, '2026-03-22 13:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(7, 7, 7, 2, 1, 'Siti Nurhaliza #2', 'siti.nurhaliza@gmail.com', '6282222222222', 'QR-MQ0Q6JPDNFOX', NULL, 1, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(8, 7, 7, 2, 1, 'Siti Nurhaliza #3', 'siti.nurhaliza@gmail.com', '6282222222222', 'QR-T98DBHORXEBU', NULL, 1, '2026-03-22 13:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(9, 8, 8, 1, 1, 'Budi Santoso #1', 'budi.santoso@gmail.com', '6283333333333', 'QR-306GO9QGOALN', NULL, 1, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(10, 8, 8, 1, 1, 'Budi Santoso #2', 'budi.santoso@gmail.com', '6283333333333', 'QR-VM9LB38WJ6KZ', NULL, 0, '2026-02-27 13:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(11, 8, 8, 1, 1, 'Budi Santoso #3', 'budi.santoso@gmail.com', '6283333333333', 'QR-COF3GKWT6WFH', NULL, 1, '2026-02-27 13:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(12, 13, 13, 11, 5, 'Kartika Sari #1', 'kartika.sari@gmail.com', '6288888888888', 'QR-DX5YYO7ITBC7', NULL, 0, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(13, 13, 13, 11, 5, 'Kartika Sari #2', 'kartika.sari@gmail.com', '6288888888888', 'QR-VFBJTLJ3XYPT', NULL, 1, '2026-05-11 11:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(14, 13, 13, 11, 5, 'Kartika Sari #3', 'kartika.sari@gmail.com', '6288888888888', 'QR-GHZW2LBN71VW', NULL, 1, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(15, 14, 14, 43, 19, 'Hendra Kusuma', 'hendra.kusuma@gmail.com', '6289999999999', 'QR-Y5QBKAE6ROH2', NULL, 1, '2026-04-25 13:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(16, 15, 15, 40, 18, 'Mira Octavia #1', 'mira.octavia@gmail.com', '6280000000001', 'QR-QCDEJLDSH7V6', NULL, 0, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(17, 15, 15, 40, 18, 'Mira Octavia #2', 'mira.octavia@gmail.com', '6280000000001', 'QR-NI41ZGDIWFCD', NULL, 1, '2026-04-19 10:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(18, 15, 15, 40, 18, 'Mira Octavia #3', 'mira.octavia@gmail.com', '6280000000001', 'QR-TVBOEIPOF2KI', NULL, 1, '2026-04-19 13:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(19, 20, 20, 45, 20, 'Galih Wicaksono #1', 'galih.wicaksono@gmail.com', '6280000000006', 'QR-B8A7ELLPPMLP', NULL, 0, '2026-03-25 12:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(20, 20, 20, 45, 20, 'Galih Wicaksono #2', 'galih.wicaksono@gmail.com', '6280000000006', 'QR-PASFJL6CCZ3L', NULL, 1, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(21, 21, 21, 7, 3, 'Rizky Firmansyah #1', 'rizky.firmansyah@gmail.com', '6281111111111', 'QR-02QFEAEPDSVA', NULL, 1, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(22, 21, 21, 7, 3, 'Rizky Firmansyah #2', 'rizky.firmansyah@gmail.com', '6281111111111', 'QR-ZPAUBFTVZLVE', NULL, 1, '2026-04-19 13:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(23, 21, 21, 7, 3, 'Rizky Firmansyah #3', 'rizky.firmansyah@gmail.com', '6281111111111', 'QR-X5USDFCRPBGI', NULL, 0, '2026-04-19 10:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(24, 22, 22, 25, 12, 'Siti Nurhaliza #1', 'siti.nurhaliza@gmail.com', '6282222222222', 'QR-IK2B5VCUY1E9', NULL, 1, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(25, 22, 22, 25, 12, 'Siti Nurhaliza #2', 'siti.nurhaliza@gmail.com', '6282222222222', 'QR-P1ZMK3ESJZMM', NULL, 1, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(26, 27, 27, 22, 10, 'Fajar Nugroho', 'fajar.nugroho@gmail.com', '6287777777777', 'QR-SAM8FDTNTSOQ', NULL, 0, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(27, 28, 28, 10, 4, 'Kartika Sari', 'kartika.sari@gmail.com', '6288888888888', 'QR-84ZV4K0UAKKY', NULL, 1, '2026-05-14 12:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(28, 29, 29, 32, 15, 'Hendra Kusuma #1', 'hendra.kusuma@gmail.com', '6289999999999', 'QR-XZZPXB1BVHYK', NULL, 1, '2026-03-30 10:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(29, 29, 29, 32, 15, 'Hendra Kusuma #2', 'hendra.kusuma@gmail.com', '6289999999999', 'QR-OLDCJCVJYU8E', NULL, 1, '2026-03-30 12:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(30, 34, 34, 42, 18, 'Laila Maharani', 'laila.maharani@gmail.com', '6280000000005', 'QR-6JIDBOF3JWLG', NULL, 1, '2026-03-13 11:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(31, 35, 35, 40, 18, 'Galih Wicaksono #1', 'galih.wicaksono@gmail.com', '6280000000006', 'QR-A8MKTHZMHY06', NULL, 1, '2026-03-13 11:55:04', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(32, 35, 35, 40, 18, 'Galih Wicaksono #2', 'galih.wicaksono@gmail.com', '6280000000006', 'QR-LLRTV1I3FRZ5', NULL, 0, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(33, 35, 35, 40, 18, 'Galih Wicaksono #3', 'galih.wicaksono@gmail.com', '6280000000006', 'QR-E8KBMPV9ATCI', NULL, 0, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(34, 36, 36, 24, 11, 'Rizky Firmansyah #1', 'rizky.firmansyah@gmail.com', '6281111111111', 'QR-CNWQHZFMS0WO', NULL, 0, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(35, 36, 36, 24, 11, 'Rizky Firmansyah #2', 'rizky.firmansyah@gmail.com', '6281111111111', 'QR-ACIOMVJ7O78E', NULL, 1, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(36, 36, 36, 24, 11, 'Rizky Firmansyah #3', 'rizky.firmansyah@gmail.com', '6281111111111', 'QR-TZW0P0U3WXFT', NULL, 1, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04');

-- --------------------------------------------------------

--
-- Table structure for table `bank_accounts`
--

CREATE TABLE `bank_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank_accounts`
--

INSERT INTO `bank_accounts` (`id`, `bank_name`, `account_number`, `account_name`, `logo`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'BCA', '8880012345', 'TiketAcara Indonesia', NULL, 1, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(2, 'BNI', '0123456789', 'TiketAcara Indonesia', NULL, 1, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(3, 'Mandiri', '1400098765', 'TiketAcara Indonesia', NULL, 1, 3, '2026-05-17 03:55:04', '2026-05-17 03:55:04');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#6366f1',
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `color`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Seminar', 'seminar', '🎤', '#6366f1', NULL, 1, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(2, 'Workshop', 'workshop', '🛠️', '#6366f1', NULL, 1, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(3, 'Konser', 'konser', '🎵', '#6366f1', NULL, 1, 3, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(4, 'Festival', 'festival', '🎪', '#6366f1', NULL, 1, 4, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(5, 'Teknologi', 'teknologi', '💻', '#6366f1', NULL, 1, 5, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(6, 'Bisnis', 'bisnis', '💼', '#6366f1', NULL, 1, 6, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(7, 'Pendidikan', 'pendidikan', '📚', '#6366f1', NULL, 1, 7, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(8, 'Seni & Budaya', 'seni-budaya', '🎨', '#6366f1', NULL, 1, 8, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(9, 'Olahraga', 'olahraga', '⚽', '#6366f1', NULL, 1, 9, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(10, 'Hiburan', 'hiburan', '🎭', '#6366f1', NULL, 1, 10, '2026-05-17 03:55:04', '2026-05-17 03:55:04');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `venue_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_start` datetime NOT NULL,
  `event_end` datetime NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `status` enum('draft','published','cancelled','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `organizer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organizer_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_attendees` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `category_id`, `title`, `slug`, `description`, `thumbnail`, `banner`, `city`, `province`, `address`, `venue_name`, `event_start`, `event_end`, `is_featured`, `is_active`, `status`, `organizer_name`, `organizer_logo`, `tags`, `max_attendees`, `created_at`, `updated_at`) VALUES
(1, 1, 'Indonesia Digital Summit 2025', 'indonesia-digital-summit-2025-2026', '<p>Forum bergengsi tahunan yang mempertemukan para pemimpin industri digital Indonesia. Hadiri sesi panel eksklusif, workshop mendalam, dan networking bersama 500+ profesional teknologi.</p><p>Dapatkan insight terbaru tentang AI, cloud computing, dan transformasi digital untuk bisnis Anda.</p>', NULL, NULL, 'Jakarta', 'DKI Jakarta', 'Jl. Gatot Subroto, Senayan, Jakarta Pusat', 'Jakarta Convention Center', '2026-06-06 10:55:04', '2026-06-06 18:55:04', 1, 1, 'published', 'Asosiasi Digital Indonesia', NULL, 'seminar', 450, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(2, 1, 'Seminar Nasional Kewirausahaan Pemuda', 'seminar-nasional-kewirausahaan-pemuda-2026', '<p>Seminar yang membahas peluang dan tantangan wirausaha muda Indonesia di era digital. Dengarkan kisah sukses entrepreneur yang memulai dari nol.</p>', NULL, NULL, 'Surabaya', 'Jawa Timur', 'Jl. Walikota Mustajab, Surabaya', 'Grand City Convex Surabaya', '2026-06-21 10:55:04', '2026-06-21 16:55:04', 1, 1, 'published', 'Kamar Dagang Indonesia', NULL, 'seminar', 520, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(3, 2, 'Workshop Full-Stack Web Development Bootcamp', 'workshop-full-stack-web-development-bootcamp-2026', '<p>Bootcamp intensif 3 hari belajar full-stack web development. Mulai dari HTML/CSS, JavaScript, React, Laravel, hingga deployment ke cloud. Materi langsung praktek!</p>', NULL, NULL, 'Bandung', 'Jawa Barat', 'Jl. Diponegoro No. 52, Bandung', 'Bandung Digital Valley', '2026-05-31 10:55:04', '2026-06-02 18:55:04', 1, 1, 'published', 'Code Academy Indonesia', NULL, 'workshop', 40, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(4, 2, 'Workshop UI/UX Design Thinking untuk Pemula', 'workshop-uiux-design-thinking-untuk-pemula-2026', '<p>Pelajari dasar-dasar design thinking, user research, wireframing, hingga prototyping dengan Figma. Cocok untuk mahasiswa dan fresh graduate yang ingin masuk industri UI/UX.</p>', NULL, NULL, 'Yogyakarta', 'DI Yogyakarta', 'Jl. Bulaksumur, Sleman, Yogyakarta', 'UGM Gelanggang Inovasi', '2026-06-14 10:55:04', '2026-06-14 17:55:04', 0, 1, 'published', 'UGM Design Lab', NULL, 'workshop', 80, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(5, 2, 'Workshop Fotografi Produk & Content Creator', 'workshop-fotografi-produk-content-creator-2026', '<p>Teknik fotografi produk untuk jualan online dan media sosial. Bawa kamera/smartphone sendiri, praktek langsung dengan produk nyata.</p>', NULL, NULL, 'Jakarta', 'DKI Jakarta', 'Jl. Kemang Raya No. 5, Jakarta Selatan', 'Studio Kreasi Kemang', '2026-05-27 10:55:04', '2026-05-27 15:55:04', 0, 1, 'published', 'Creative Shoots ID', NULL, 'workshop', 20, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(6, 5, 'AI & Machine Learning Conference 2025', 'ai-machine-learning-conference-2025-2026', '<p>Konferensi AI/ML terbesar di Asia Tenggara. 30+ sesi teknikal, hands-on lab, dan demo langsung dari Google, Microsoft, AWS, dan perusahaan AI terkemuka.</p>', NULL, NULL, 'Jakarta', 'DKI Jakarta', 'Jl. Jend. Sudirman Kav. 52-53, Jakarta', 'The Ritz-Carlton SCBD', '2026-07-01 10:55:04', '2026-07-01 19:55:04', 1, 1, 'published', 'Tech Indonesia Foundation', NULL, 'teknologi', 260, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(7, 5, 'Cybersecurity Summit: Lindungi Bisnis Digital Anda', 'cybersecurity-summit-lindungi-bisnis-digital-anda-2026', '<p>Summit khusus membahas ancaman siber terkini dan strategi pertahanan digital untuk korporat dan UKM. Sertifikasi peserta tersedia.</p>', NULL, NULL, 'Surabaya', 'Jawa Timur', 'Jl. Mayjend Sungkono 120, Surabaya', 'Shangri-La Hotel Surabaya', '2026-07-16 10:55:04', '2026-07-16 18:55:04', 0, 1, 'published', 'BSSN & Aptika', NULL, 'teknologi', 300, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(8, 6, 'Business Summit: Skalakan Bisnis ke 10x', 'business-summit-skalakan-bisnis-ke-10x-2026', '<p>2 hari penuh strategi bisnis dari pengusaha yang sudah membuktikan formula 10x growth. Networking eksklusif, masterclass, dan sesi coaching 1-on-1.</p>', NULL, NULL, 'Bali', 'Bali', 'Jl. Ngurah Rai, Nusa Dua, Bali', 'Bali International Convention Centre', '2026-07-11 10:55:04', '2026-07-12 18:55:04', 1, 1, 'published', 'Entrepreneur Indonesia Network', NULL, 'bisnis', 260, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(9, 6, 'Workshop Digital Marketing & Social Media Ads', 'workshop-digital-marketing-social-media-ads-2026', '<p>Kuasai strategi pemasaran digital dan iklan berbayar di Facebook, Instagram, TikTok, dan Google Ads. Langsung praktek dengan anggaran iklan nyata.</p>', NULL, NULL, 'Medan', 'Sumatera Utara', 'Jl. Kapten Maulana Lubis, Medan', 'Hotel Aryaduta Medan', '2026-06-08 10:55:04', '2026-06-08 17:55:04', 0, 1, 'published', 'Digital Marketer ID', NULL, 'bisnis', 70, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(10, 7, 'Education Tech Forum: Masa Depan Belajar Digital', 'education-tech-forum-masa-depan-belajar-digital-2026', '<p>Diskusi panel tentang teknologi edukasi, adaptasi kurikulum digital, dan inovasi pembelajaran di era post-pandemi. Terbuka untuk pendidik dan tenaga kependidikan.</p>', NULL, NULL, 'Jakarta', 'DKI Jakarta', 'Jl. Jend. Sudirman, Senayan, Jakarta', 'Kemendikbudristek', '2026-06-26 10:55:04', '2026-06-26 17:55:04', 0, 1, 'published', 'Kemendikbudristek', NULL, 'pendidikan', 400, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(11, 7, 'Beasiswa & Studi Luar Negeri Expo 2025', 'beasiswa-studi-luar-negeri-expo-2025-2026', '<p>Expo beasiswa terbesar! Info lengkap LPDP, Chevening, Fulbright, DAAD, dan 20+ program beasiswa internasional lainnya. Konsultasi langsung dengan alumni penerima beasiswa.</p>', NULL, NULL, 'Bandung', 'Jawa Barat', 'Jl. Tamansari No. 73, Bandung', 'ITB Sabuga', '2026-06-04 10:55:04', '2026-06-04 16:55:04', 0, 1, 'published', 'LPDP & British Council', NULL, 'pendidikan', 1000, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(12, 8, 'Pameran Seni Rupa Kontemporer Nusantara', 'pameran-seni-rupa-kontemporer-nusantara-2026', '<p>Pameran karya seni rupa kontemporer dari 50 seniman terpilih seluruh Indonesia. Instalasi, lukisan, patung, dan seni digital hadir dalam satu ruang yang megah.</p>', NULL, NULL, 'Yogyakarta', 'DI Yogyakarta', 'Jl. Prof. Ki Amri Yahya No. 1, Yogyakarta', 'Jogja National Museum', '2026-05-24 10:55:04', '2026-06-07 20:55:04', 1, 1, 'published', 'Dinas Kebudayaan DIY', NULL, 'seni-budaya', 1000, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(13, 8, 'Festival Batik Nusantara 2025', 'festival-batik-nusantara-2025-2026', '<p>Festival batik terbesar di Jawa Tengah. Pameran batik dari 34 provinsi, workshop membatik, fashion show, dan pertunjukan seni tradisional.</p>', NULL, NULL, 'Solo', 'Jawa Tengah', 'Jl. Balekambang, Manahan, Solo', 'Balekambang Park Solo', '2026-06-16 10:55:04', '2026-06-18 18:55:04', 0, 1, 'published', 'Pemkot Solo & Yayasan Batik Indonesia', NULL, 'seni-budaya', 2500, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(14, 4, 'Bali Spirit Festival 2025 — Yoga, Music & Dance', 'bali-spirit-festival-2025-yoga-music-dance-2026', '<p>Festival internasional yang memadukan yoga, musik world, dance, dan healing arts. Dihadiri 4000+ peserta dari 50+ negara. Suasana spiritual Ubud yang autentik.</p>', NULL, NULL, 'Ubud', 'Bali', 'Jl. Raya Pengosekan, Ubud, Gianyar, Bali', 'Arma Museum & Resort Ubud', '2026-07-06 10:55:04', '2026-07-10 20:55:04', 1, 1, 'published', 'Bali Spirit', NULL, 'festival', 850, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(15, 4, 'Festival Kuliner Nusantara — Rasa Indonesia', 'festival-kuliner-nusantara-rasa-indonesia-2026', '<p>300+ booth kuliner dari 34 provinsi Indonesia. Lomba memasak, demo chef berbintang Michelin, workshop memasak, dan pertunjukan budaya daerah setiap malam.</p>', NULL, NULL, 'Jakarta', 'DKI Jakarta', 'Jl. Pintu Satu Senayan, Jakarta Pusat', 'Gelora Bung Karno', '2026-06-11 10:55:04', '2026-06-13 20:55:04', 0, 1, 'published', 'Kemenparekraf', NULL, 'festival', 6000, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(16, 3, 'Malam Konser Jazz di Tepi Danau — JGTC 2025', 'malam-konser-jazz-di-tepi-danau-jgtc-2025-2026', '<p>Konser jazz outdoor di tepi danau vulkanik Situ Patenggang. 12 penampil dari Indonesia dan mancanegara, VIP dinner dengan pemandangan sunset yang menakjubkan.</p>', NULL, NULL, 'Bandung', 'Jawa Barat', 'Jl. Raya Ciwidey-Rancabali, Bandung', 'Situ Patenggang', '2026-06-28 10:55:04', '2026-06-28 16:55:04', 1, 1, 'published', 'Java Jazz Production', NULL, 'konser', 750, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(17, 3, 'Indie Sounds Jakarta — Vol. 5', 'indie-sounds-jakarta-vol-5-2026', '<p>Konser indie terbesar Jakarta menghadirkan 15 band/artis indie terbaik Indonesia. 6 jam penuh musik, art installation, dan food bazaar indie brand lokal.</p>', NULL, NULL, 'Jakarta', 'DKI Jakarta', 'Jl. Asia Afrika, Senayan, Jakarta Pusat', 'Tennis Indoor Senayan', '2026-06-01 10:55:04', '2026-06-01 17:55:04', 0, 1, 'published', 'Sounds Good Promotions', NULL, 'konser', 3530, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(18, 9, 'Jakarta International Marathon 2025', 'jakarta-international-marathon-2025-2026', '<p>Lari maraton internasional bergengsi melintasi jantung Kota Jakarta. Kategori Full Marathon (42 km), Half Marathon (21 km), dan Fun Run (5 km). Medali finisher eksklusif!</p>', NULL, NULL, 'Jakarta', 'DKI Jakarta', 'Kawasan Monumen Nasional, Jakarta Pusat', 'Monas — Jl. MH Thamrin', '2026-07-21 10:55:04', '2026-07-21 22:55:04', 1, 1, 'published', 'Jakarta Marathon Organization', NULL, 'olahraga', 3500, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(19, 9, 'Turnamen Bulu Tangkis Junior Nasional', 'turnamen-bulu-tangkis-junior-nasional-2026', '<p>Turnamen bergengsi untuk atlet bulu tangkis junior usia 10-17 tahun. Kategori: tunggal putra/putri dan ganda. Hadiah total Rp 50.000.000 + beasiswa PBSI.</p>', NULL, NULL, 'Surabaya', 'Jawa Timur', 'Jl. Indragiri No. 1, Surabaya', 'GOR Pancasila Surabaya', '2026-06-24 10:55:04', '2026-06-26 20:55:04', 0, 1, 'published', 'PBSI Jawa Timur', NULL, 'olahraga', 1300, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(20, 10, 'Stand-Up Comedy Malam: Ngomongin Indonesia', 'stand-up-comedy-malam-ngomongin-indonesia-2026', '<p>3 jam penuh tawa bersama 8 komika terbaik Indonesia. Tema: realita hidup modern, media sosial, dan keunikan budaya Indonesia yang bikin ngakak sampai perut mulas!</p>', NULL, NULL, 'Jakarta', 'DKI Jakarta', 'Plaza Semanggi, Jl. Jend. Sudirman, Jakarta', 'Balai Sarbini', '2026-05-29 10:55:04', '2026-05-29 13:55:04', 0, 1, 'published', 'Stand Up Indo', NULL, 'hiburan', 900, '2026-05-17 03:55:04', '2026-05-17 03:55:04');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2024_01_01_000001_create_users_table', 1),
(4, '2024_01_01_000002_create_categories_table', 1),
(5, '2024_01_01_000003_create_events_table', 1),
(6, '2024_01_01_000004_create_orders_table', 1),
(7, '2024_01_01_000005_create_reviews_table', 1),
(8, '2024_01_01_000006_alter_testimonials_add_status', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `bank_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `buyer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buyer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buyer_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` enum('midtrans','bank_transfer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bank_transfer',
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','waiting_payment','processing','completed','cancelled','expired','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `snap_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `midtrans_order_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transfer_proof` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `event_id`, `bank_account_id`, `buyer_name`, `buyer_email`, `buyer_phone`, `payment_method`, `subtotal`, `tax`, `total`, `status`, `snap_token`, `midtrans_order_id`, `payment_type`, `transfer_proof`, `paid_at`, `completed_at`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'INV-DEMO-0001', 2, 1, NULL, 'Demo User', 'demo@tiketacara.com', '6281234567890', 'midtrans', '1000000.00', '0.00', '1000000.00', 'completed', 'snap-8wbqhQWufUZqoiaCVjdY', 'TIKETACARA-INV-DEMO-0001-1779015304', NULL, NULL, '2026-04-02 05:55:04', '2026-04-02 09:55:04', NULL, '2026-04-02 03:55:04', '2026-04-03 03:55:04'),
(2, 'INV-DEMO-0002', 2, 3, 1, 'Demo User', 'demo@tiketacara.com', '6281234567890', 'bank_transfer', '800000.00', '0.00', '800000.00', 'completed', NULL, NULL, NULL, NULL, '2026-04-17 05:55:04', '2026-04-17 09:55:04', NULL, '2026-04-17 03:55:04', '2026-04-18 03:55:04'),
(3, 'INV-DEMO-0003', 2, 6, 1, 'Demo User', 'demo@tiketacara.com', '6281234567890', 'bank_transfer', '1000000.00', '0.00', '1000000.00', 'processing', NULL, NULL, NULL, 'proofs/dummy_proof.jpg', '2026-05-15 05:55:04', NULL, NULL, '2026-05-15 03:55:04', '2026-05-16 03:55:04'),
(4, 'INV-DEMO-0004', 2, 15, NULL, 'Demo User', 'demo@tiketacara.com', '6281234567890', 'midtrans', '105000.00', '0.00', '105000.00', 'waiting_payment', 'snap-oajktbN34pVKLw1v8tQq', 'TIKETACARA-INV-DEMO-0004-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(5, 'INV-DEMO-0005', 2, 8, NULL, 'Demo User', 'demo@tiketacara.com', '6281234567890', 'midtrans', '1500000.00', '0.00', '1500000.00', 'completed', 'snap-7TRhGdV2LyLdPui7QZQs', 'TIKETACARA-INV-DEMO-0005-1779015304', NULL, NULL, '2026-03-18 05:55:04', '2026-03-18 09:55:04', NULL, '2026-03-18 03:55:04', '2026-03-19 03:55:04'),
(6, 'INV-A62-0100', 3, 3, NULL, 'Rizky Firmansyah', 'rizky.firmansyah@gmail.com', '6281111111111', 'midtrans', '800000.00', '0.00', '800000.00', 'completed', 'snap-NteiCHptbPbj9DqQfAh8', 'TIKETACARA-4W87FUDD-1779015304', NULL, NULL, '2026-03-20 08:55:04', '2026-03-20 15:55:04', NULL, '2026-03-20 03:55:04', '2026-03-22 03:55:04'),
(7, 'INV-MJL-0101', 4, 1, NULL, 'Siti Nurhaliza', 'siti.nurhaliza@gmail.com', '6282222222222', 'midtrans', '1500000.00', '0.00', '1500000.00', 'completed', 'snap-RYLW4rQ6bjJOYXJicjFM', 'TIKETACARA-OUML8H6M-1779015304', NULL, NULL, '2026-03-22 08:55:04', '2026-03-22 15:55:04', NULL, '2026-03-22 03:55:04', '2026-03-25 03:55:04'),
(8, 'INV-UPM-0102', 5, 1, 1, 'Budi Santoso', 'budi.santoso@gmail.com', '6283333333333', 'bank_transfer', '750000.00', '0.00', '750000.00', 'completed', NULL, NULL, NULL, NULL, '2026-02-27 06:55:04', '2026-02-27 09:55:04', NULL, '2026-02-27 03:55:04', '2026-02-28 03:55:04'),
(9, 'INV-LPW-0103', 6, 20, NULL, 'Dewi Rahayu', 'dewi.rahayu@gmail.com', '6284444444444', 'midtrans', '1050000.00', '0.00', '1050000.00', 'processing', 'snap-QbGLd6rzs4lHquM0rlwj', 'TIKETACARA-U73XIDTG-1779015304', NULL, NULL, '2026-02-22 06:55:04', NULL, NULL, '2026-02-22 03:55:04', '2026-02-25 03:55:04'),
(10, 'INV-WAO-0104', 7, 18, NULL, 'Andi Wijaya', 'andi.wijaya@gmail.com', '6285555555555', 'midtrans', '450000.00', '0.00', '450000.00', 'waiting_payment', 'snap-OXUS1SnstRDypVB0H9eL', 'TIKETACARA-EPBUMNQK-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-05-15 03:55:04', '2026-05-15 03:55:04'),
(11, 'INV-INT-0105', 8, 12, 1, 'Nur Indah Lestari', 'nurindah.lestari@gmail.com', '6286666666666', 'bank_transfer', '60000.00', '0.00', '60000.00', 'failed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-21 03:55:04', '2026-03-22 03:55:04'),
(12, 'INV-QEJ-0106', 9, 10, NULL, 'Fajar Nugroho', 'fajar.nugroho@gmail.com', '6287777777777', 'midtrans', '300000.00', '0.00', '300000.00', 'expired', 'snap-fXQwd4ZfYxUCYVHsKZLx', 'TIKETACARA-MI29LQCM-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-02-16 03:55:04', '2026-02-17 03:55:04'),
(13, 'INV-2VM-0107', 10, 5, NULL, 'Kartika Sari', 'kartika.sari@gmail.com', '6288888888888', 'midtrans', '1050000.00', '0.00', '1050000.00', 'completed', 'snap-TBOzBs4KwcAdiG9UWVCS', 'TIKETACARA-1LDMFBD9-1779015304', NULL, NULL, '2026-05-11 08:55:04', '2026-05-11 12:55:04', NULL, '2026-05-11 03:55:04', '2026-05-14 03:55:04'),
(14, 'INV-46J-0108', 11, 19, 1, 'Hendra Kusuma', 'hendra.kusuma@gmail.com', '6289999999999', 'bank_transfer', '200000.00', '0.00', '200000.00', 'completed', NULL, NULL, NULL, NULL, '2026-04-25 07:55:04', '2026-04-25 12:55:04', NULL, '2026-04-25 03:55:04', '2026-04-28 03:55:04'),
(15, 'INV-BQW-0109', 12, 18, NULL, 'Mira Octavia', 'mira.octavia@gmail.com', '6280000000001', 'midtrans', '450000.00', '0.00', '450000.00', 'completed', 'snap-t5WhnjaThgDfU3S3Ubmn', 'TIKETACARA-KWUSHV57-1779015304', NULL, NULL, '2026-04-19 08:55:04', '2026-04-19 12:55:04', NULL, '2026-04-19 03:55:04', '2026-04-21 03:55:04'),
(16, 'INV-CPW-0110', 13, 20, NULL, 'Yoga Pratama', 'yoga.pratama@gmail.com', '6280000000002', 'midtrans', '350000.00', '0.00', '350000.00', 'processing', 'snap-Ys7cblmOHIkUO4dFuUGA', 'TIKETACARA-DW9314XP-1779015304', NULL, NULL, '2026-04-14 05:55:04', NULL, NULL, '2026-04-14 03:55:04', '2026-04-15 03:55:04'),
(17, 'INV-K5B-0111', 14, 6, 1, 'Fitri Handayani', 'fitri.handayani@gmail.com', '6280000000003', 'bank_transfer', '1000000.00', '0.00', '1000000.00', 'waiting_payment', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-05 03:55:04', '2026-03-07 03:55:04'),
(18, 'INV-NRX-0112', 15, 17, NULL, 'Reza Aditya', 'reza.aditya@gmail.com', '6280000000004', 'midtrans', '750000.00', '0.00', '750000.00', 'failed', 'snap-hrPC9ZUaMLXSirwrDnnz', 'TIKETACARA-7MQIC9OZ-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-04-05 03:55:04', '2026-04-08 03:55:04'),
(19, 'INV-JP2-0113', 16, 2, NULL, 'Laila Maharani', 'laila.maharani@gmail.com', '6280000000005', 'midtrans', '150000.00', '0.00', '150000.00', 'expired', 'snap-bCkM2Zt1WQaS6X6tAnec', 'TIKETACARA-CFRLXYLK-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-05-09 03:55:04', '2026-05-10 03:55:04'),
(20, 'INV-TZT-0114', 17, 20, 1, 'Galih Wicaksono', 'galih.wicaksono@gmail.com', '6280000000006', 'bank_transfer', '300000.00', '0.00', '300000.00', 'completed', NULL, NULL, NULL, NULL, '2026-03-25 06:55:04', '2026-03-25 09:55:04', NULL, '2026-03-25 03:55:04', '2026-03-26 03:55:04'),
(21, 'INV-SCN-0115', 3, 3, NULL, 'Rizky Firmansyah', 'rizky.firmansyah@gmail.com', '6281111111111', 'midtrans', '2400000.00', '0.00', '2400000.00', 'completed', 'snap-BY5vciji0DFECqEvt35n', 'TIKETACARA-KQIFSRCV-1779015304', NULL, NULL, '2026-04-19 08:55:04', '2026-04-19 10:55:04', NULL, '2026-04-19 03:55:04', '2026-04-19 03:55:04'),
(22, 'INV-BHX-0116', 4, 12, NULL, 'Siti Nurhaliza', 'siti.nurhaliza@gmail.com', '6282222222222', 'midtrans', '60000.00', '0.00', '60000.00', 'completed', 'snap-MFSyEHuoICdDrapB0l1Q', 'TIKETACARA-HXII2K2O-1779015304', NULL, NULL, '2026-03-07 07:55:04', '2026-03-07 15:55:04', NULL, '2026-03-07 03:55:04', '2026-03-09 03:55:04'),
(23, 'INV-75M-0117', 5, 11, 1, 'Budi Santoso', 'budi.santoso@gmail.com', '6283333333333', 'bank_transfer', '0.00', '0.00', '0.00', 'processing', NULL, NULL, NULL, 'proofs/dummy.jpg', '2026-04-22 07:55:04', NULL, NULL, '2026-04-22 03:55:04', '2026-04-25 03:55:04'),
(24, 'INV-ISD-0118', 6, 3, NULL, 'Dewi Rahayu', 'dewi.rahayu@gmail.com', '6284444444444', 'midtrans', '3600000.00', '0.00', '3600000.00', 'waiting_payment', 'snap-Cuc8ec2OWNi2x3Ov8MSl', 'TIKETACARA-EDCBBW4Q-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-04-01 03:55:04', '2026-04-02 03:55:04'),
(25, 'INV-WR2-0119', 7, 15, NULL, 'Andi Wijaya', 'andi.wijaya@gmail.com', '6285555555555', 'midtrans', '105000.00', '0.00', '105000.00', 'failed', 'snap-WPH7vVDJAjgZ8ippLEWZ', 'TIKETACARA-LUYB1RJ4-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-04-07 03:55:04', '2026-04-07 03:55:04'),
(26, 'INV-3YF-0120', 8, 4, 1, 'Nur Indah Lestari', 'nurindah.lestari@gmail.com', '6286666666666', 'bank_transfer', '150000.00', '0.00', '150000.00', 'expired', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-24 03:55:04', '2026-03-27 03:55:04'),
(27, 'INV-DM1-0121', 9, 10, NULL, 'Fajar Nugroho', 'fajar.nugroho@gmail.com', '6287777777777', 'midtrans', '0.00', '0.00', '0.00', 'completed', 'snap-2ZkEeUCp9GYrr5oXL3x8', 'TIKETACARA-HRCIW5QP-1779015304', NULL, NULL, '2026-04-24 04:55:04', '2026-04-24 10:55:04', NULL, '2026-04-24 03:55:04', '2026-04-27 03:55:04'),
(28, 'INV-USH-0122', 10, 4, NULL, 'Kartika Sari', 'kartika.sari@gmail.com', '6288888888888', 'midtrans', '150000.00', '0.00', '150000.00', 'completed', 'snap-DoOMDz4OxLAHmNY2sFKi', 'TIKETACARA-COGCMLQS-1779015304', NULL, NULL, '2026-05-14 08:55:04', '2026-05-14 12:55:04', NULL, '2026-05-14 03:55:04', '2026-05-17 03:55:04'),
(29, 'INV-QGU-0123', 11, 15, 1, 'Hendra Kusuma', 'hendra.kusuma@gmail.com', '6289999999999', 'bank_transfer', '70000.00', '0.00', '70000.00', 'completed', NULL, NULL, NULL, NULL, '2026-03-30 06:55:04', '2026-03-30 12:55:04', NULL, '2026-03-30 03:55:04', '2026-03-30 03:55:04'),
(30, 'INV-GHA-0124', 12, 19, NULL, 'Mira Octavia', 'mira.octavia@gmail.com', '6280000000001', 'midtrans', '400000.00', '0.00', '400000.00', 'processing', 'snap-wnZ9UC59V9PwGhvxDxtZ', 'TIKETACARA-PADHKPCC-1779015304', NULL, NULL, '2026-05-13 07:55:04', NULL, NULL, '2026-05-13 03:55:04', '2026-05-16 03:55:04'),
(31, 'INV-UAN-0125', 13, 4, NULL, 'Yoga Pratama', 'yoga.pratama@gmail.com', '6280000000002', 'midtrans', '150000.00', '0.00', '150000.00', 'waiting_payment', 'snap-5DrXpQqi6YVKG0eJRvee', 'TIKETACARA-7ZS7HIHF-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-03-15 03:55:04', '2026-03-18 03:55:04'),
(32, 'INV-TBW-0126', 14, 19, 1, 'Fitri Handayani', 'fitri.handayani@gmail.com', '6280000000003', 'bank_transfer', '25000.00', '0.00', '25000.00', 'failed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-08 03:55:04', '2026-04-09 03:55:04'),
(33, 'INV-AH8-0127', 15, 11, NULL, 'Reza Aditya', 'reza.aditya@gmail.com', '6280000000004', 'midtrans', '0.00', '0.00', '0.00', 'expired', 'snap-3C79DnIB7f0qLILCmYWf', 'TIKETACARA-BH4NGX2Y-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-04-06 03:55:04', '2026-04-07 03:55:04'),
(34, 'INV-WMI-0128', 16, 18, NULL, 'Laila Maharani', 'laila.maharani@gmail.com', '6280000000005', 'midtrans', '600000.00', '0.00', '600000.00', 'completed', 'snap-hphLPHEs4y0KNwzjoicS', 'TIKETACARA-PQUNXX35-1779015304', NULL, NULL, '2026-03-13 08:55:04', '2026-03-13 13:55:04', NULL, '2026-03-13 03:55:04', '2026-03-15 03:55:04'),
(35, 'INV-TXZ-0129', 17, 18, 1, 'Galih Wicaksono', 'galih.wicaksono@gmail.com', '6280000000006', 'bank_transfer', '450000.00', '0.00', '450000.00', 'completed', NULL, NULL, NULL, NULL, '2026-03-13 04:55:04', '2026-03-13 14:55:04', NULL, '2026-03-13 03:55:04', '2026-03-16 03:55:04'),
(36, 'INV-2XM-0130', 3, 11, NULL, 'Rizky Firmansyah', 'rizky.firmansyah@gmail.com', '6281111111111', 'midtrans', '0.00', '0.00', '0.00', 'completed', 'snap-PbbnIEqq2ZO06Z6dR4DR', 'TIKETACARA-K1YXL2XU-1779015304', NULL, NULL, '2026-04-05 06:55:04', '2026-04-05 10:55:04', NULL, '2026-04-05 03:55:04', '2026-04-08 03:55:04'),
(37, 'INV-RGW-0131', 4, 9, NULL, 'Siti Nurhaliza', 'siti.nurhaliza@gmail.com', '6282222222222', 'midtrans', '1800000.00', '0.00', '1800000.00', 'processing', 'snap-2Sp15gVc6CHUtcd2y98a', 'TIKETACARA-ONTUK5ZU-1779015304', NULL, NULL, '2026-05-03 06:55:04', NULL, NULL, '2026-05-03 03:55:04', '2026-05-04 03:55:04'),
(38, 'INV-SUV-0132', 5, 19, 1, 'Budi Santoso', 'budi.santoso@gmail.com', '6283333333333', 'bank_transfer', '600000.00', '0.00', '600000.00', 'waiting_payment', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-04 03:55:04', '2026-05-07 03:55:04'),
(39, 'INV-KRQ-0133', 6, 7, NULL, 'Dewi Rahayu', 'dewi.rahayu@gmail.com', '6284444444444', 'midtrans', '1500000.00', '0.00', '1500000.00', 'failed', 'snap-lC6InhBEAT8IKsW3MNvq', 'TIKETACARA-IXMJAGBZ-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-03-06 03:55:04', '2026-03-08 03:55:04'),
(40, 'INV-FX1-0134', 7, 16, NULL, 'Andi Wijaya', 'andi.wijaya@gmail.com', '6285555555555', 'midtrans', '150000.00', '0.00', '150000.00', 'expired', 'snap-mbgBor6yiro09X7alRxt', 'TIKETACARA-FD3MAZDS-1779015304', NULL, NULL, NULL, NULL, NULL, '2026-04-12 03:55:04', '2026-04-13 03:55:04');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `ticket_id`, `ticket_name`, `event_title`, `price`, `quantity`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Regular', 'Indonesia Digital Summit 2025', '500000.00', 2, '1000000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(2, 2, 7, 'Standard', 'Workshop Full-Stack Web Development Bootcamp', '800000.00', 1, '800000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(3, 3, 12, 'Standard', 'AI & Machine Learning Conference 2025', '1000000.00', 1, '1000000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(4, 4, 32, 'Harian', 'Festival Kuliner Nusantara — Rasa Indonesia', '35000.00', 3, '105000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(5, 5, 17, 'General', 'Business Summit: Skalakan Bisnis ke 10x', '1500000.00', 1, '1500000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(6, 6, 7, 'Standard', 'Workshop Full-Stack Web Development Bootcamp', '800000.00', 1, '800000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(7, 7, 2, 'Regular', 'Indonesia Digital Summit 2025', '500000.00', 3, '1500000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(8, 8, 1, 'Early Bird', 'Indonesia Digital Summit 2025', '250000.00', 3, '750000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(9, 9, 46, 'VIP', 'Stand-Up Comedy Malam: Ngomongin Indonesia', '350000.00', 3, '1050000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(10, 10, 40, 'Fun Run 5K', 'Jakarta International Marathon 2025', '150000.00', 3, '450000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(11, 11, 25, 'Weekday', 'Pameran Seni Rupa Kontemporer Nusantara', '30000.00', 2, '60000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(12, 12, 23, 'Umum', 'Education Tech Forum: Masa Depan Belajar Digital', '100000.00', 3, '300000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(13, 13, 11, 'Reguler', 'Workshop Fotografi Produk & Content Creator', '350000.00', 3, '1050000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(14, 14, 43, 'Peserta (per orang)', 'Turnamen Bulu Tangkis Junior Nasional', '200000.00', 1, '200000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(15, 15, 40, 'Fun Run 5K', 'Jakarta International Marathon 2025', '150000.00', 3, '450000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(16, 16, 46, 'VIP', 'Stand-Up Comedy Malam: Ngomongin Indonesia', '350000.00', 1, '350000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(17, 17, 12, 'Standard', 'AI & Machine Learning Conference 2025', '1000000.00', 1, '1000000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(18, 18, 39, 'Backstage', 'Indie Sounds Jakarta — Vol. 5', '750000.00', 1, '750000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(19, 19, 5, 'Umum', 'Seminar Nasional Kewirausahaan Pemuda', '150000.00', 1, '150000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(20, 20, 45, 'Reguler', 'Stand-Up Comedy Malam: Ngomongin Indonesia', '150000.00', 2, '300000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(21, 21, 7, 'Standard', 'Workshop Full-Stack Web Development Bootcamp', '800000.00', 3, '2400000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(22, 22, 25, 'Weekday', 'Pameran Seni Rupa Kontemporer Nusantara', '30000.00', 2, '60000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(23, 23, 24, 'Free Entry', 'Beasiswa & Studi Luar Negeri Expo 2025', '0.00', 2, '0.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(24, 24, 8, 'Premium', 'Workshop Full-Stack Web Development Bootcamp', '1200000.00', 3, '3600000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(25, 25, 32, 'Harian', 'Festival Kuliner Nusantara — Rasa Indonesia', '35000.00', 3, '105000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(26, 26, 9, 'Mahasiswa UGM', 'Workshop UI/UX Design Thinking untuk Pemula', '50000.00', 3, '150000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(27, 27, 22, 'Guru/Dosen', 'Education Tech Forum: Masa Depan Belajar Digital', '0.00', 1, '0.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(28, 28, 10, 'Umum', 'Workshop UI/UX Design Thinking untuk Pemula', '150000.00', 1, '150000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(29, 29, 32, 'Harian', 'Festival Kuliner Nusantara — Rasa Indonesia', '35000.00', 2, '70000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(30, 30, 43, 'Peserta (per orang)', 'Turnamen Bulu Tangkis Junior Nasional', '200000.00', 2, '400000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(31, 31, 10, 'Umum', 'Workshop UI/UX Design Thinking untuk Pemula', '150000.00', 1, '150000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(32, 32, 44, 'Penonton Harian', 'Turnamen Bulu Tangkis Junior Nasional', '25000.00', 1, '25000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(33, 33, 24, 'Free Entry', 'Beasiswa & Studi Luar Negeri Expo 2025', '0.00', 1, '0.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(34, 34, 42, 'Full Marathon', 'Jakarta International Marathon 2025', '600000.00', 1, '600000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(35, 35, 40, 'Fun Run 5K', 'Jakarta International Marathon 2025', '150000.00', 3, '450000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(36, 36, 24, 'Free Entry', 'Beasiswa & Studi Luar Negeri Expo 2025', '0.00', 3, '0.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(37, 37, 21, 'Advanced', 'Workshop Digital Marketing & Social Media Ads', '600000.00', 3, '1800000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(38, 38, 43, 'Peserta (per orang)', 'Turnamen Bulu Tangkis Junior Nasional', '200000.00', 3, '600000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(39, 39, 16, 'Individual', 'Cybersecurity Summit: Lindungi Bisnis Digital Anda', '500000.00', 3, '1500000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(40, 40, 34, 'Green Area', 'Malam Konser Jazz di Tepi Danau — JGTC 2025', '150000.00', 1, '150000.00', '2026-05-17 03:55:04', '2026-05-17 03:55:04');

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
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('midtrans','bank_transfer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bank_transfer',
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instructions` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reviewer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('oPVCdsYT35JLITXJ6JJdFhOsVXREqhVwn8JvtA9r', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI3bnJ3VE1iTGs0RWpEZmFaQWVvSGVBM2l2cjRYR3Y0SDk4dnplM3MxIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDAiLCJyb3V0ZSI6ImhvbWUifX0=', 1779015322);

-- --------------------------------------------------------

--
-- Table structure for table `speakers`
--

CREATE TABLE `speakers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `speakers`
--

INSERT INTO `speakers` (`id`, `event_id`, `name`, `title`, `photo`, `bio`, `linkedin`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Dr. Budi Santoso', 'Chief Digital Officer', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(2, 1, 'Rini Wijayanti', 'VP Engineering', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(3, 1, 'Ahmad Fauzi', 'Co-Founder & CEO', NULL, NULL, NULL, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(4, 2, 'Dito Ariotedjo', 'Founder & CEO', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(5, 2, 'Putri Tanjung', 'Staf Khusus Presiden', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(6, 3, 'Eko Kurniawan', 'Senior Full-Stack Developer', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(7, 3, 'Sari Permata', 'Frontend Engineer', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(8, 4, 'Rizal Hamdani', 'Product Designer', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(9, 5, 'Maya Kusuma', 'Commercial Photographer', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(10, 6, 'Prof. Ir. Warsito P. Taruno', 'AI Researcher', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(11, 6, 'Kevin Zhang', 'Developer Advocate', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(12, 6, 'Andika Pratama', 'Head of Data Science', NULL, NULL, NULL, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(13, 7, 'Hinsa Siburian', 'Kepala BSSN', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(14, 7, 'Pratama Persadha', 'Chairman', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(15, 8, 'Bob Sadino', 'Pendiri', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(16, 8, 'Sandiaga Uno', 'Menteri Pariwisata', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(17, 8, 'William Tanuwijaya', 'Co-Founder', NULL, NULL, NULL, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(18, 9, 'Dedy Mulyadi', 'Digital Marketing Specialist', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(19, 10, 'Nadiem Makarim', 'Menteri Pendidikan', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(20, 10, 'Anies Baswedan', 'Mantan Mendikbud', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(21, 11, 'Anindito Aditomo', 'Kepala BSKAP', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(22, 11, 'Mita Rosalinda', 'Alumni LPDP Oxford', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(23, 12, 'Entang Wiharso', 'Seniman Internasional', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(24, 13, 'Didik Nini Thowok', 'Maestro Tari', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(25, 14, 'Shiva Rea', 'International Yoga Teacher', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(26, 14, 'Jai Uttal', 'World Music Artist', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(27, 15, 'Chef Renatta Moeloek', 'Head Chef & MasterChef Judge', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(28, 15, 'Chef Arnold Poernomo', 'Restaurateur & Judge', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(29, 16, 'Tompi', 'Jazz Vocalist', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(30, 16, 'Barry Likumahuwa', 'Jazz Bassist', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(31, 17, 'Hindia', 'Solo Artist', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(32, 17, 'Barasuara', 'Indie Band', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(33, 17, 'Pamungkas', 'Singer-Songwriter', NULL, NULL, NULL, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(34, 18, 'Susi Susanti', 'Atlet Legenda & Brand Ambassador', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(35, 19, 'Kevin Sanjaya', 'Atlet Bulu Tangkis Dunia', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(36, 20, 'Raditya Dika', 'Komika & Sutradara', NULL, NULL, NULL, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(37, 20, 'Mongol Stress', 'Stand-Up Comedian', NULL, NULL, NULL, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(38, 20, 'Bintang Emon', 'Stand-Up Comedian', NULL, NULL, NULL, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reviewer_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `event_id`, `name`, `reviewer_email`, `avatar`, `title`, `content`, `rating`, `is_active`, `status`, `approved_at`, `created_at`, `updated_at`, `order_id`, `user_id`) VALUES
(1, 8, 'Rizky Firmansyah', 'rizky.firmansyah@gmail.com', 'https://ui-avatars.com/api/?name=Rizky+Firmansyah&background=10b981&color=fff&size=100', 'Pengalaman luar biasa!', 'Event ini benar-benar mengubah perspektif saya. Pembicaranya sangat inspiratif dan materi yang disampaikan sangat relevan dengan kebutuhan saya. Pasti balik lagi ke event berikutnya!', 5, 1, 'approved', '2026-05-02 03:55:04', '2026-04-24 03:55:04', '2026-05-04 03:55:04', NULL, 2),
(2, 5, 'Siti Nurhaliza', 'siti.nurhaliza@gmail.com', 'https://ui-avatars.com/api/?name=Siti+Nurhaliza&background=10b981&color=fff&size=100', 'Recommended banget!', 'Dari awal beli tiket sampai datang ke venue, semuanya lancar. Sistem tiket QR-nya praktis banget, tinggal scan di pintu masuk. Event-nya sendiri sangat informatif dan networking-nya bagus.', 5, 1, 'approved', '2026-04-05 03:55:04', '2026-04-02 03:55:04', '2026-05-14 03:55:04', NULL, 3),
(3, 8, 'Budi Santoso', 'budi.santoso@gmail.com', 'https://ui-avatars.com/api/?name=Budi+Santoso&background=10b981&color=fff&size=100', 'Worth every penny!', 'Sebagai profesional di bidang teknologi, workshop ini memberikan insight yang sangat berharga. Instrukturnya berpengalaman dan mau menjawab semua pertanyaan peserta. Top banget!', 5, 1, 'approved', '2026-04-15 03:55:04', '2026-05-06 03:55:04', '2026-05-06 03:55:04', NULL, 4),
(4, 6, 'Dewi Rahayu', 'dewi.rahayu@gmail.com', 'https://ui-avatars.com/api/?name=Dewi+Rahayu&background=f59e0b&color=fff&size=100', 'Event terbaik yang pernah saya hadiri', 'Suasananya sangat kondusif untuk belajar. Fasilitas lengkap, makanan enak, dan yang paling penting ilmunya dapat banget. Sudah ajak teman-teman untuk ikut event selanjutnya.', 5, 1, 'approved', '2026-05-14 03:55:04', '2026-05-07 03:55:04', '2026-05-12 03:55:04', NULL, 5),
(5, 8, 'Andi Wijaya', 'andi.wijaya@gmail.com', 'https://ui-avatars.com/api/?name=Andi+Wijaya&background=f59e0b&color=fff&size=100', 'Super informatif!', 'Baru pertama kali ikut event dari TiketAcara dan langsung ketagihan. Pembelian tiket online-nya gampang, banyak pilihan pembayaran, dan tiketnya langsung masuk email. Mantap!', 5, 1, 'approved', '2026-04-15 03:55:04', '2026-04-11 03:55:04', '2026-04-29 03:55:04', NULL, 6),
(6, 6, 'Nur Indah Lestari', 'nur.indah.lestari@gmail.com', 'https://ui-avatars.com/api/?name=Nur+Indah+Lestari&background=6366f1&color=fff&size=100', 'Highly recommended!', 'Kontennya sangat padat dan berbobot. Tidak menyangka bisa belajar sebanyak ini dalam satu hari. Para narasumber adalah orang-orang terbaik di bidangnya. Terima kasih TiketAcara!', 5, 1, 'approved', '2026-05-02 03:55:04', '2026-04-17 03:55:04', '2026-04-26 03:55:04', NULL, 7),
(7, 7, 'Fajar Nugroho', 'fajar.nugroho@gmail.com', 'https://ui-avatars.com/api/?name=Fajar+Nugroho&background=10b981&color=fff&size=100', 'Sangat puas dengan acaranya', 'Event berlangsung sesuai jadwal dan materinya berkualitas. Sedikit saran untuk panitia, mungkin bisa tambah waktu istirahat lebih lama. Overall sudah sangat bagus dan profesional.', 4, 1, 'approved', '2026-04-26 03:55:04', '2026-05-09 03:55:04', '2026-05-05 03:55:04', NULL, 8),
(8, 3, 'Kartika Sari', 'kartika.sari@gmail.com', 'https://ui-avatars.com/api/?name=Kartika+Sari&background=ec4899&color=fff&size=100', 'Bagus dan berkelas', 'Venue-nya strategis dan nyaman. Pembicara utamanya luar biasa, ada sesi tanya jawab yang sangat interaktif. Sayang durasi workshop-nya terlalu singkat, masih ingin banyak belajar lagi.', 4, 1, 'approved', '2026-05-15 03:55:04', '2026-04-23 03:55:04', '2026-05-01 03:55:04', NULL, 9),
(9, 9, 'Hendra Kusuma', 'hendra.kusuma@gmail.com', 'https://ui-avatars.com/api/?name=Hendra+Kusuma&background=6366f1&color=fff&size=100', 'Event yang menginsipirasi', 'Selalu menunggu event dari platform ini. Kualitasnya konsisten bagus. Proses pembelian tiket online sangat mudah dan aman. Terima kasih sudah menghadirkan event berkualitas!', 4, 1, 'approved', '2026-05-13 03:55:04', '2026-05-11 03:55:04', '2026-04-25 03:55:04', NULL, 10),
(10, 2, 'Mira Octavia', 'mira.octavia@gmail.com', 'https://ui-avatars.com/api/?name=Mira+Octavia&background=10b981&color=fff&size=100', 'Pengalaman berharga', 'Sebagai mahasiswa baru, event ini sangat membuka wawasan saya tentang dunia profesional. Pembicaranya ramah dan mau berbagi pengalaman secara real. Pasti rekomendasikan ke teman!', 4, 1, 'approved', '2026-05-16 03:55:04', '2026-04-29 03:55:04', '2026-05-12 03:55:04', NULL, 11),
(11, 14, 'Doni Prasetyo', 'doni.prasetyo@gmail.com', 'https://ui-avatars.com/api/?name=Doni+Prasetyo&background=f59e0b&color=fff&size=100', 'Keren banget acaranya!', 'Sistem absensi QR code-nya canggih dan efisien. Tidak perlu antri lama di pintu masuk. Event-nya sendiri sangat bermanfaat, banyak ilmu baru yang saya bawa pulang.', 4, 1, 'approved', '2026-03-29 03:55:04', '2026-03-10 03:55:04', '2026-05-13 03:55:04', NULL, 2),
(12, 5, 'Rina Agustina', 'rina.agustina@gmail.com', 'https://ui-avatars.com/api/?name=Rina+Agustina&background=10b981&color=fff&size=100', 'Luar biasa sekali!', 'Sudah 3 kali ikut event dari platform ini dan tidak pernah kecewa. Kurasi eventnya bagus, harga tiket terjangkau untuk kualitas yang ditawarkan. Terus berkarya TiketAcara!', 5, 1, 'approved', '2026-05-15 03:55:04', '2026-04-27 03:55:04', '2026-05-08 03:55:04', NULL, 3),
(13, 7, 'Yoga Pratama', 'yoga.pratama@gmail.com', 'https://ui-avatars.com/api/?name=Yoga+Pratama&background=6366f1&color=fff&size=100', 'Must attend event!', 'Networking-nya yang paling berkesan. Bisa ketemu banyak orang keren dari berbagai industri. Platform pembelian tiketnya juga user-friendly banget, bisa pakai GoPay juga.', 5, 1, 'approved', '2026-04-04 03:55:04', '2026-02-21 03:55:04', '2026-04-27 03:55:04', NULL, 4),
(14, 10, 'Fitri Handayani', 'fitri.handayani@gmail.com', 'https://ui-avatars.com/api/?name=Fitri+Handayani&background=10b981&color=fff&size=100', 'Profesional dan berkualitas', 'Dari dekorasi venue sampai rundown acara, semua terorganisir dengan baik. Panitia sangat responsif ketika ada pertanyaan. Event seperti ini yang saya butuhkan untuk pengembangan karir.', 5, 1, 'approved', '2026-03-29 03:55:04', '2026-04-11 03:55:04', '2026-05-13 03:55:04', NULL, 5),
(15, 12, 'Reza Aditya', 'reza.aditya@gmail.com', 'https://ui-avatars.com/api/?name=Reza+Aditya&background=f59e0b&color=fff&size=100', 'Beyond expectations!', 'Saya datang dengan ekspektasi biasa, pulang dengan ilmu yang luar biasa. Pembicaranya bukan hanya ahli tapi juga pandai menyampaikan materi dengan cara yang mudah dipahami.', 5, 1, 'approved', '2026-04-11 03:55:04', '2026-02-23 03:55:04', '2026-04-29 03:55:04', NULL, 6),
(16, 12, 'Laila Maharani', 'laila.maharani@gmail.com', 'https://ui-avatars.com/api/?name=Laila+Maharani&background=8b5cf6&color=fff&size=100', 'Event yang wajib diikuti', 'Platform ini memudahkan saya menemukan event yang relevan dengan minat saya. Filter pencarian dan kategorinya lengkap. Terima kasih sudah mengkurasi event-event berkualitas!', 5, 1, 'approved', '2026-03-30 03:55:04', '2026-04-01 03:55:04', '2026-04-20 03:55:04', NULL, 7),
(17, 3, 'Galih Wicaksono', 'galih.wicaksono@gmail.com', 'https://ui-avatars.com/api/?name=Galih+Wicaksono&background=8b5cf6&color=fff&size=100', 'Impressed!', 'Beli tiket dari HP, bayar pakai transfer bank, dan tiket langsung dikirim ke WhatsApp dan email. Sistemnya sangat memudahkan. Eventnya sendiri tidak perlu diragukan lagi kualitasnya.', 4, 1, 'approved', '2026-04-13 03:55:04', '2026-05-13 03:55:04', '2026-05-07 03:55:04', NULL, 8),
(18, 4, 'Nadia Puspita', 'nadia.puspita@gmail.com', 'https://ui-avatars.com/api/?name=Nadia+Puspita&background=8b5cf6&color=fff&size=100', 'Pengalaman pertama yang menyenangkan', 'Pertama kali ikut event offline setelah pandemi dan memilih event ini. Tidak salah pilih! Protokol kesehatan dijaga, konten bagus, dan yang datang orang-orang yang serius belajar.', 5, 1, 'approved', '2026-03-27 03:55:04', '2026-04-01 03:55:04', '2026-05-15 03:55:04', NULL, 9),
(19, 10, 'Bayu Setiawan', 'bayu.setiawan@gmail.com', 'https://ui-avatars.com/api/?name=Bayu+Setiawan&background=f59e0b&color=fff&size=100', 'Great value for money!', 'Harga tiketnya sangat worth it untuk ilmu yang didapat. Sudah rekomendasikan ke puluhan teman dan kolega. Semoga terus konsisten menghadirkan event berkualitas seperti ini.', 5, 1, 'approved', '2026-04-14 03:55:04', '2026-04-29 03:55:04', '2026-04-20 03:55:04', NULL, 10),
(20, 4, 'Anggi Kusumawati', 'anggi.kusumawati@gmail.com', 'https://ui-avatars.com/api/?name=Anggi+Kusumawati&background=10b981&color=fff&size=100', 'Terima kasih TiketAcara!', 'Event ini menjadi salah satu titik balik dalam perjalanan karir saya. Koneksi yang saya bangun di sini membuka banyak pintu peluang. Investasi terbaik yang pernah saya lakukan.', 5, 1, 'approved', '2026-05-02 03:55:04', '2026-03-27 03:55:04', '2026-05-01 03:55:04', NULL, 11);

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `quota` int(11) NOT NULL DEFAULT 100,
  `sold` int(11) NOT NULL DEFAULT 0,
  `sale_start` datetime NOT NULL,
  `sale_end` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `type` enum('regular','vip','vvip','free','early_bird') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'regular',
  `max_per_order` int(11) NOT NULL DEFAULT 10,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `event_id`, `name`, `description`, `price`, `quota`, `sold`, `sale_start`, `sale_end`, `is_active`, `type`, `max_per_order`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Early Bird', NULL, '250000.00', 100, 87, '2026-05-12 10:55:04', '2026-06-06 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(2, 1, 'Regular', NULL, '500000.00', 300, 142, '2026-05-12 10:55:04', '2026-06-06 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(3, 1, 'VIP', NULL, '1500000.00', 50, 23, '2026-05-12 10:55:04', '2026-06-06 08:55:04', 1, 'regular', 10, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(4, 2, 'Mahasiswa', NULL, '75000.00', 200, 167, '2026-05-12 10:55:04', '2026-06-21 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(5, 2, 'Umum', NULL, '150000.00', 300, 98, '2026-05-12 10:55:04', '2026-06-21 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(6, 2, 'VIP Table', NULL, '500000.00', 20, 8, '2026-05-12 10:55:04', '2026-06-21 08:55:04', 1, 'regular', 10, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(7, 3, 'Standard', NULL, '800000.00', 30, 27, '2026-05-12 10:55:04', '2026-05-31 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(8, 3, 'Premium', NULL, '1200000.00', 10, 9, '2026-05-12 10:55:04', '2026-05-31 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(9, 4, 'Mahasiswa UGM', NULL, '50000.00', 50, 42, '2026-05-12 10:55:04', '2026-06-14 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(10, 4, 'Umum', NULL, '150000.00', 30, 19, '2026-05-12 10:55:04', '2026-06-14 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(11, 5, 'Reguler', NULL, '350000.00', 20, 18, '2026-05-12 10:55:04', '2026-05-27 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(12, 6, 'Standard', NULL, '1000000.00', 200, 145, '2026-05-12 10:55:04', '2026-07-01 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(13, 6, 'VIP', NULL, '3000000.00', 50, 31, '2026-05-12 10:55:04', '2026-07-01 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(14, 6, 'Platinum', NULL, '8000000.00', 10, 7, '2026-05-12 10:55:04', '2026-07-01 08:55:04', 1, 'regular', 10, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(15, 7, 'Corporate', NULL, '2000000.00', 100, 62, '2026-05-12 10:55:04', '2026-07-16 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(16, 7, 'Individual', NULL, '500000.00', 200, 87, '2026-05-12 10:55:04', '2026-07-16 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(17, 8, 'General', NULL, '1500000.00', 200, 134, '2026-05-12 10:55:04', '2026-07-11 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(18, 8, 'Business', NULL, '3500000.00', 50, 38, '2026-05-12 10:55:04', '2026-07-11 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(19, 8, 'Executive', NULL, '10000000.00', 10, 6, '2026-05-12 10:55:04', '2026-07-11 08:55:04', 1, 'regular', 10, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(20, 9, 'Basic', NULL, '300000.00', 50, 43, '2026-05-12 10:55:04', '2026-06-08 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(21, 9, 'Advanced', NULL, '600000.00', 20, 11, '2026-05-12 10:55:04', '2026-06-08 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(22, 10, 'Guru/Dosen', NULL, '0.00', 300, 241, '2026-05-12 10:55:04', '2026-06-26 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(23, 10, 'Umum', NULL, '100000.00', 100, 67, '2026-05-12 10:55:04', '2026-06-26 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(24, 11, 'Free Entry', NULL, '0.00', 1000, 732, '2026-05-12 10:55:04', '2026-06-04 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(25, 12, 'Weekday', NULL, '30000.00', 500, 287, '2026-05-12 10:55:04', '2026-05-24 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(26, 12, 'Weekend', NULL, '50000.00', 500, 412, '2026-05-12 10:55:04', '2026-05-24 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(27, 13, 'Harian', NULL, '25000.00', 2000, 1243, '2026-05-12 10:55:04', '2026-06-16 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(28, 13, 'Festival Pass (3 Hari)', NULL, '60000.00', 500, 298, '2026-05-12 10:55:04', '2026-06-16 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(29, 14, 'Day Pass', NULL, '350000.00', 500, 312, '2026-05-12 10:55:04', '2026-07-06 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(30, 14, 'Full Festival', NULL, '1200000.00', 300, 178, '2026-05-12 10:55:04', '2026-07-06 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(31, 14, 'VIP Full', NULL, '3000000.00', 50, 29, '2026-05-12 10:55:04', '2026-07-06 08:55:04', 1, 'regular', 10, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(32, 15, 'Harian', NULL, '35000.00', 5000, 3421, '2026-05-12 10:55:04', '2026-06-11 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(33, 15, '3-Day Pass', NULL, '90000.00', 1000, 567, '2026-05-12 10:55:04', '2026-06-11 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(34, 16, 'Green Area', NULL, '150000.00', 500, 387, '2026-05-12 10:55:04', '2026-06-28 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(35, 16, 'Tribune', NULL, '350000.00', 200, 143, '2026-05-12 10:55:04', '2026-06-28 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(36, 16, 'VIP Dinner', NULL, '1200000.00', 50, 34, '2026-05-12 10:55:04', '2026-06-28 08:55:04', 1, 'regular', 10, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(37, 17, 'GA Standing', NULL, '175000.00', 3000, 2187, '2026-05-12 10:55:04', '2026-06-01 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(38, 17, 'Seated Area', NULL, '350000.00', 500, 312, '2026-05-12 10:55:04', '2026-06-01 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(39, 17, 'Backstage', NULL, '750000.00', 30, 22, '2026-05-12 10:55:04', '2026-06-01 08:55:04', 1, 'regular', 10, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(40, 18, 'Fun Run 5K', NULL, '150000.00', 2000, 1543, '2026-05-12 10:55:04', '2026-07-21 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(41, 18, 'Half Marathon', NULL, '350000.00', 1000, 678, '2026-05-12 10:55:04', '2026-07-21 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(42, 18, 'Full Marathon', NULL, '600000.00', 500, 287, '2026-05-12 10:55:04', '2026-07-21 08:55:04', 1, 'regular', 10, 2, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(43, 19, 'Peserta (per orang)', NULL, '200000.00', 300, 187, '2026-05-12 10:55:04', '2026-06-24 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(44, 19, 'Penonton Harian', NULL, '25000.00', 1000, 432, '2026-05-12 10:55:04', '2026-06-24 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(45, 20, 'Reguler', NULL, '150000.00', 800, 634, '2026-05-12 10:55:04', '2026-05-29 08:55:04', 1, 'regular', 10, 0, '2026-05-17 03:55:04', '2026-05-17 03:55:04'),
(46, 20, 'VIP', NULL, '350000.00', 100, 78, '2026-05-12 10:55:04', '2026-05-29 08:55:04', 1, 'regular', 10, 1, '2026-05-17 03:55:04', '2026-05-17 03:55:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin TiketAcara', 'admin@tiketacara.com', NULL, '$2y$12$YmsfmUmSlqDEqzq5ZFKtFuvMmLRc/0yLkM9seel4.tZamfX7zOe7u', 'admin', '6289514392694', NULL, NULL, '2026-05-17 03:54:59', '2026-05-17 03:54:59'),
(2, 'Demo User', 'demo@tiketacara.com', NULL, '$2y$12$S8y6abiP4XrjJZAq4Q8nI.DY0fIFe/uN3g.VL.JI9VDCp6hLNB2wW', 'user', '6281234567890', NULL, NULL, '2026-05-17 03:54:59', '2026-05-17 03:54:59'),
(3, 'Rizky Firmansyah', 'rizky.firmansyah@gmail.com', NULL, '$2y$12$fo8lgJGe/z87z1mCtYb4bOi.wcQhE8zmNncPk0r4aN1YvLktNH02m', 'user', '628258774096', NULL, NULL, '2026-05-17 03:54:59', '2026-05-17 03:54:59'),
(4, 'Siti Nurhaliza', 'siti.nurhaliza@gmail.com', NULL, '$2y$12$OjmO6asYhmSGFewTrWcDXODDR6ZLdeuUcdMLzEo7b3vAASZSv9XHG', 'user', '628178530983', NULL, NULL, '2026-05-17 03:54:59', '2026-05-17 03:54:59'),
(5, 'Budi Santoso', 'budi.santoso@gmail.com', NULL, '$2y$12$cFmHyGlbxygTVonqDYv4pOqvPyTbFoxj8aMZZKq44j6IEd32haq42', 'user', '628784642479', NULL, NULL, '2026-05-17 03:55:00', '2026-05-17 03:55:00'),
(6, 'Dewi Rahayu', 'dewi.rahayu@gmail.com', NULL, '$2y$12$kNwJo9.celODDSb8s3JHMeGhdhyoSJJEg4qJY443X.STHAKVau/k2', 'user', '628842923068', NULL, NULL, '2026-05-17 03:55:00', '2026-05-17 03:55:00'),
(7, 'Andi Wijaya', 'andi.wijaya@gmail.com', NULL, '$2y$12$mgcrsAOE3ccQzeZpyn8I1uJ./R0EBuwLZlBl/xeDTU1kL6zS3dkz.', 'user', '628390040331', NULL, NULL, '2026-05-17 03:55:00', '2026-05-17 03:55:00'),
(8, 'Nur Indah Lestari', 'nurindah.lestari@gmail.com', NULL, '$2y$12$TAF2UXhRNODv6BcZCwK6Bu0yqWbgrCO3JvghZI8dr0og.udHWKU0G', 'user', '628622219070', NULL, NULL, '2026-05-17 03:55:01', '2026-05-17 03:55:01'),
(9, 'Fajar Nugroho', 'fajar.nugroho@gmail.com', NULL, '$2y$12$LYEDtzsNXOLpu198tZNSjuEaSGhtxABcYGT3wUZAGKLI2av/g7qxG', 'user', '628133308272', NULL, NULL, '2026-05-17 03:55:01', '2026-05-17 03:55:01'),
(10, 'Kartika Sari', 'kartika.sari@gmail.com', NULL, '$2y$12$1CJTvQgqxnIB98jRjXsMzeaJYfFrm5oDGXic8wQdXJRROyMvA.JWG', 'user', '628419033168', NULL, NULL, '2026-05-17 03:55:01', '2026-05-17 03:55:01'),
(11, 'Hendra Kusuma', 'hendra.kusuma@gmail.com', NULL, '$2y$12$.1bG/Q403xQy8ykcnIviO.crJDpo1OZI/zMMwx2QT/51uxMLpKhvK', 'user', '628856237343', NULL, NULL, '2026-05-17 03:55:02', '2026-05-17 03:55:02'),
(12, 'Mira Octavia', 'mira.octavia@gmail.com', NULL, '$2y$12$7wCpjyvJJ0/3FjPvsapjtO5tk2blOtLhyqtiOIPN/b8vUEh67Cyg2', 'user', '628397022916', NULL, NULL, '2026-05-17 03:55:02', '2026-05-17 03:55:02'),
(13, 'Yoga Pratama', 'yoga.pratama@gmail.com', NULL, '$2y$12$Q7SPUOVZNPMYk8s0KoRne.0NO1aaoe9dpQZgmcnl9mSdRJDJDzRy.', 'user', '628834768198', NULL, NULL, '2026-05-17 03:55:02', '2026-05-17 03:55:02'),
(14, 'Fitri Handayani', 'fitri.handayani@gmail.com', NULL, '$2y$12$xGEnuqO37fbJ3rPPcI8.4OZUHGxRa5luAd/wuAGErtm07.Q35fsJq', 'user', '628658472559', NULL, NULL, '2026-05-17 03:55:03', '2026-05-17 03:55:03'),
(15, 'Reza Aditya', 'reza.aditya@gmail.com', NULL, '$2y$12$qkRsbkZxvHOJMd9bo0EWSO88arvYeR4hX7wXQw7p.XjKmks589U6C', 'user', '628414277213', NULL, NULL, '2026-05-17 03:55:03', '2026-05-17 03:55:03'),
(16, 'Laila Maharani', 'laila.maharani@gmail.com', NULL, '$2y$12$swjVQYH.GfF.sIl50OBT6OJoxy.s9JbOLREoRIRyxvHV7vLxktioe', 'user', '628932852327', NULL, NULL, '2026-05-17 03:55:03', '2026-05-17 03:55:03'),
(17, 'Galih Wicaksono', 'galih.wicaksono@gmail.com', NULL, '$2y$12$R.TjbUly.gtBYKppYRopQuaMHbMequJQgxcz1CBlVZLVGj83vXYG2', 'user', '628981913131', NULL, NULL, '2026-05-17 03:55:04', '2026-05-17 03:55:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendees`
--
ALTER TABLE `attendees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attendees_qr_code_unique` (`qr_code`),
  ADD KEY `attendees_order_id_foreign` (`order_id`),
  ADD KEY `attendees_order_item_id_foreign` (`order_item_id`),
  ADD KEY `attendees_ticket_id_foreign` (`ticket_id`),
  ADD KEY `attendees_event_id_foreign` (`event_id`);

--
-- Indexes for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD PRIMARY KEY (`id`);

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
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `events_slug_unique` (`slug`),
  ADD KEY `events_category_id_foreign` (`category_id`);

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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_event_id_foreign` (`event_id`),
  ADD KEY `orders_bank_account_id_foreign` (`bank_account_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_ticket_id_foreign` (`ticket_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_methods_code_unique` (`code`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reviews_order_id_unique` (`order_id`),
  ADD KEY `reviews_event_id_foreign` (`event_id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `speakers`
--
ALTER TABLE `speakers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `speakers_event_id_foreign` (`event_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `testimonials_event_id_foreign` (`event_id`),
  ADD KEY `testimonials_order_id_foreign` (`order_id`),
  ADD KEY `testimonials_user_id_foreign` (`user_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tickets_event_id_foreign` (`event_id`);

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
-- AUTO_INCREMENT for table `attendees`
--
ALTER TABLE `attendees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `speakers`
--
ALTER TABLE `speakers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendees`
--
ALTER TABLE `attendees`
  ADD CONSTRAINT `attendees_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendees_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendees_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendees_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `speakers`
--
ALTER TABLE `speakers`
  ADD CONSTRAINT `speakers_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `testimonials_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `testimonials_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
