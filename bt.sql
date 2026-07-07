-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost
-- Thời gian đã tạo: Th2 01, 2026 lúc 11:27 AM
-- Phiên bản máy phục vụ: 8.4.3
-- Phiên bản PHP: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `bt`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `carts`
--

CREATE TABLE `carts` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `price` decimal(20,2) NOT NULL,
  `total` decimal(20,2) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `product_id`, `quantity`, `price`, `total`, `created_at`, `updated_at`) VALUES
(12, 1, 83, 1, 2880000.00, 2880000.00, '2026-01-27 06:10:23', '2026-01-27 06:10:23'),
(13, 1, 46, 3, 299000.00, 897000.00, '2026-01-27 06:10:30', '2026-01-31 05:48:00'),
(15, 1, 70, 1, 399000.00, 399000.00, '2026-01-31 05:54:25', '2026-01-31 05:54:25');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `parentid` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `parentid`, `created_at`, `updated_at`) VALUES
(1, 'dtdd', NULL, '2025-10-01 03:16:20', '2025-10-01 03:16:20'),
(2, 'Laptop', NULL, '2025-10-01 03:16:47', '2025-10-01 03:16:47'),
(3, 'Phụ kiện', NULL, '2025-10-01 03:17:10', '2025-10-01 03:17:10'),
(4, 'Smartwatch', NULL, '2025-10-01 03:17:44', '2025-10-01 03:17:44'),
(5, 'Đồng hồ', NULL, '2025-10-01 03:18:05', '2025-10-01 03:18:05'),
(6, 'iphone', 1, '2025-10-07 14:26:28', '2025-10-07 14:26:28'),
(7, 'Samsung', 1, '2025-10-07 14:26:28', '2025-10-07 14:26:28'),
(8, 'Oppo', 1, '2025-10-07 14:26:28', '2025-10-07 14:26:28'),
(9, 'Vivo', 1, '2025-10-07 14:26:28', '2025-10-07 14:26:28'),
(10, 'MacBook', 2, '2025-10-07 14:26:28', '2025-10-07 14:26:28'),
(11, 'Dell', 2, '2025-10-07 14:26:28', '2025-10-07 14:26:28'),
(12, 'Hp', 2, '2025-10-07 14:26:28', '2025-10-07 14:26:28'),
(13, 'Asus', 2, '2025-10-07 14:26:28', '2025-10-07 14:26:28');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `menus`
--

CREATE TABLE `menus` (
  `id` int NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `parentid` int DEFAULT NULL,
  `catid` int DEFAULT NULL,
  `display` bit(1) DEFAULT b'1',
  `stt` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `menus`
--

INSERT INTO `menus` (`id`, `name`, `slug`, `parentid`, `catid`, `display`, `stt`, `created_at`, `updated_at`) VALUES
(1, 'Trang chủ', '/', NULL, NULL, b'1', 0, '2025-09-10 03:48:44', '2025-09-16 19:03:03'),
(2, 'Áo', 'ao', NULL, 1, b'1', 0, '2025-09-17 01:25:44', '2025-09-17 01:25:44'),
(3, 'Quần', 'quan', NULL, 2, b'1', 0, '2025-09-16 18:57:07', '2025-09-16 18:57:07'),
(4, 'Giày', 'giay', NULL, 3, b'1', 0, '2025-09-16 18:58:26', '2025-09-16 18:58:26'),
(5, 'Dép', 'dep', NULL, 4, b'1', 0, '2025-10-01 00:55:52', '2025-10-01 00:55:52'),
(6, 'Vớ', 'vo', NULL, 5, b'1', 0, '2025-10-01 00:56:23', '2025-10-01 00:56:23'),
(7, 'Áo Thun', 'ao-thun', 2, 6, b'1', 0, '2025-10-01 03:25:12', '2025-10-01 03:25:12'),
(8, 'Áo Khoác Hoodie', 'ao-hoodie', 2, 7, b'1', 0, '2025-10-01 03:25:49', '2025-10-01 03:25:49'),
(9, 'Áo Sơ Mi', 'ao-so-mi', 2, 8, b'1', 0, '2025-10-01 03:26:47', '2025-10-01 03:26:47'),
(10, 'Áo Polo', 'ao-polo', 2, 9, b'1', 0, '2025-10-01 03:27:09', '2025-10-01 03:27:09'),
(11, 'Quần Jeans', 'quan-jeans', 3, 10, b'1', 0, '2025-10-01 03:28:10', '2025-10-01 03:28:10'),
(12, 'Quần Tây', 'quan-tay', 3, 11, b'1', 0, '2025-10-01 03:28:30', '2025-10-01 03:28:30'),
(13, 'Quần Jogger', 'quan-jogger', 3, 12, b'1', 0, '2025-10-01 03:28:44', '2025-10-01 03:28:44'),
(14, 'Quần Short', 'quan-short', 3, 13, b'1', 0, '2025-10-01 03:28:57', '2025-10-01 03:28:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `price` int DEFAULT '0',
  `detail` text,
  `color` json DEFAULT NULL,
  `catid` int DEFAULT '1',
  `img` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `parent_id`, `price`, `detail`, `color`, `catid`, `img`, `created_at`, `updated_at`) VALUES
(46, 'Áo Thun In Đầu Ngựa 4 Màu Form Relax AT184', 'ao-thun', NULL, 299000, 'Thông số...', '[\"Trắng\"]', 6, 'https://4menshop.com/images/thumbs/2026/01/ao-thun-in-dau-ngua-pattern-form-regular-at183-19594-slide-products-6967620d76f00.jpg', '2026-01-27 05:26:30', '2026-01-27 05:26:30'),
(47, 'Áo Thun In Đầu Ngựa 4M Form Regular AT185', 'ao-thun', NULL, 280000, 'Thông số...', '[\"Trắng\"]', 6, 'https://4menshop.com/images/thumbs/2026/01/ao-thun-in-dau-ngua-4m-form-regular-at185-19596-slide-products-6967652420f7b.jpg', '2026-01-27 05:27:53', '2026-01-27 05:27:53'),
(48, 'Áo Thun Dệt Kim Họa Tiết Form Slimfit AT182', 'ao-thun', NULL, 261000, 'Thông số...', '[\"Xanh Đen\"]', 6, 'https://4menshop.com/images/thumbs/2025/12/ao-thun-det-kim-hoa-tiet-form-slimfit-at182-19520-slide-products-6932552dbece5.jpg', '2026-01-27 05:29:19', '2026-01-27 05:29:19'),
(49, 'Áo Thun Cổ Tròn Phối Bo Form Regular AT180', 'ao-thun', NULL, 280000, 'Thông số...', '[\"Nâu\"]', 6, 'https://4menshop.com/images/thumbs/2025/10/ao-thun-co-tron-phoi-bo-form-regular-at180-19457-slide-products-69003969daa92.jpg', '2026-01-27 05:29:55', '2026-01-27 05:29:55'),
(50, 'Áo Thun Wash Loang In Chữ Hopeless Dream', 'ao-thun', NULL, 299000, 'Thông số...', '[\"Xanh\"]', 6, 'https://4menshop.com/images/thumbs/2025/05/ao-thun-wash-loang-in-chu-hopeless-dream-form-regular-at172-mau-xanh-da-19239-slide-products-682e94914ca62.jpg', '2026-01-27 05:30:41', '2026-01-27 05:30:41'),
(51, 'Áo Thun Cổ Tròn In Chữ Stay Strong Form Regular AT162', 'ao-thun', NULL, 199000, 'Thông số...', '[\"Đen\"]', 6, 'https://4menshop.com/images/thumbs/2025/01/ao-thun-co-tron-in-chu-stay-strong-form-regular-at162-19081-slide-products-67872811b431e.jpg', '2026-01-27 05:32:13', '2026-01-27 05:32:13'),
(52, 'Áo Thun Cổ Tròn In Chữ Dream Form Regular AT163', 'ao-thun', NULL, 199000, 'Thông số...', '[\"Nâu Đỏ\"]', 6, 'https://4menshop.com/images/thumbs/2025/01/ao-thun-co-tron-in-chu-dream-form-regular-at163-19078-slide-products-6787256142c38.jpg', '2026-01-27 05:32:44', '2026-01-27 05:32:44'),
(53, 'Áo Hoodie May Đắp Basic Form Regular AH003', 'ao-thun', NULL, 299000, 'Thông số...', '[\"Kem\"]', 7, 'https://4menshop.com/images/thumbs/2023/12/ao-hoodie-may-dap-basic-form-regular-ah003-mau-xanh-den-18345-slide-products-658d22bc0188b.jpg', '2026-01-27 05:33:41', '2026-01-27 05:33:41'),
(54, 'Áo Hoodie Rã Phối Thêu Home Is Form Regular AH004', 'ao-thun', NULL, 299000, 'Thông số...', '[\"Kem\"]', 7, 'https://4menshop.com/images/thumbs/2024/03/ao-hoodie-ra-phoi-theu-home-is-form-regular-ah004-mau-kem-18373-slide-products-65feae51a559e.jpg', '2026-01-27 05:34:22', '2026-01-27 05:34:22'),
(55, 'Áo Hoodie In Classical Form Regular AH005', 'ao-thun', NULL, 299000, 'Thông số...', '[\"Xanh\"]', 7, 'https://4menshop.com/images/thumbs/2024/10/ao-hoodie-in-classical-form-regular-ah005-mau-be-18838-slide-products-6720a0d12e284.jpg', '2026-01-27 05:34:55', '2026-01-27 05:34:55'),
(56, 'Áo Sơ Mi Trơn Tay Dài SM088', 'ao-thun', NULL, 199000, 'Thông số...', '[\"Trắng\"]', 8, 'https://4menshop.com/images/thumbs/2022/06/-16902-slide-products-62b12c063319a.JPG', '2026-01-27 05:36:26', '2026-01-27 05:36:26'),
(57, 'Áo Sơ Mi Trơn Tay Dài SM088', 'ao-thun', NULL, 199000, 'Thông số...', '[\"Xanh\"]', 8, 'https://4menshop.com/images/thumbs/2022/06/-16906-slide-products-62b12e3c332b5.JPG', '2026-01-27 05:37:04', '2026-01-27 05:37:04'),
(58, 'Áo Sơ Mi Trơn Tay Dài SM088', 'ao-thun', NULL, 199000, 'Thông số...', '[\"Đỏ\"]', 8, 'https://4menshop.com/images/thumbs/2023/01/ao-so-mi-regular-tron-tay-dai-sm088-mau-do-do-16898-slide-products-63b5553e5ee4d.jpg', '2026-01-27 05:37:23', '2026-01-27 05:37:23'),
(59, 'Áo Sơ Mi Trơn Tay Dài SM088', 'ao-thun', NULL, 199000, 'Thông số...', '[\"Vàng\"]', 8, 'https://4menshop.com/images/thumbs/2022/06/-16900-slide-products-62b12b2a27363.JPG', '2026-01-27 05:37:46', '2026-01-27 05:37:46'),
(60, 'Aó Polo Thêu Đầu Ngựa Ở Ngực Form Slimfit PO181', 'ao-polo', NULL, 356000, 'Thông số...', '[\"Be\"]', 9, 'https://4menshop.com/images/thumbs/2026/01/ao-polo-theu-dau-ngua-o-nguc-form-slimfit-po181-19614-slide-products-69676f71e294b.jpg', '2026-01-27 05:38:56', '2026-01-27 05:38:56'),
(61, 'Aó Polo In Pattern Ngựa Form Regular PO180 ', 'ao-polo', NULL, 375000, 'Thông số...', '[\"Đỏ\"]', 9, 'https://4menshop.com/images/thumbs/2026/01/ao-polo-in-pattern-ngua-form-regular-po180-19599-slide-products-696766a7b1b91.jpg', '2026-01-27 05:39:46', '2026-01-27 05:39:46'),
(62, 'Áo Polo Cá Sấu In Sọc 2 Bên Form Regular PO178', 'ao-polo', NULL, 375000, 'Thông số...', '[\"Rêu\"]', 9, 'https://4menshop.com/images/thumbs/2025/12/ao-polo-ca-sau-in-soc-2-ben-form-regular-po178-19532-slide-products-693264938d378.jpg', '2026-01-27 05:40:18', '2026-01-27 05:40:18'),
(63, 'Áo Polo Dệt Kim Vặn Thừng Form Slimfit PO177', 'ao-polo', NULL, 356000, 'Thông số...', '[\"Đen\"]', 9, 'https://4menshop.com/images/thumbs/2025/12/ao-polo-det-kim-van-thung-form-slimfit-po177-19529-slide-products-693262c9e98e3.jpg', '2026-01-27 05:40:54', '2026-01-27 05:40:54'),
(64, 'Áo Polo Thể Thao Phối In Logo 4MEN Club Sau Lưng Form Regular PO169', 'ao-polo', NULL, 299000, 'Thông số...', '[\"Xanh\"]', 9, 'https://4menshop.com/images/thumbs/2025/09/ao-polo-the-thao-phoi-in-logo-4men-club-sau-lung-form-regular-po169-19394-slide-products-68c925a63314f.jpg', '2026-01-27 05:41:38', '2026-01-27 05:41:38'),
(65, 'Quần Jean Thêu Hình Ngựa Túi Sau Form Straight QJ124', 'quan-jean', NULL, 518000, 'Thông số...', '[\"Trắng\"]', 10, 'https://4menshop.com/images/thumbs/2026/01/quan-jean-theu-pattern-ngua-tui-sau-form-regular-qj123-19605-slide-products-69676a1698a08.jpg', '2026-01-27 05:43:35', '2026-01-27 05:43:35'),
(66, 'Quần Jean Thêu Pattern Ngựa Túi Sau Form Regular QJ123', 'quan-jean', NULL, 546000, 'Thông số...', '[\"Xanh\"]', 10, 'https://4menshop.com/images/thumbs/2026/01/quan-jean-theu-4m-o-tui-sau-form-slimfit-qj122-19604-slide-products-6967695835e9c.jpg', '2026-01-27 05:44:05', '2026-01-27 05:44:05'),
(67, 'Quần Jean Rã Diễu Thêu Huy hiệu 4MEN Form Regular QJ120', 'quan-jean', NULL, 546000, 'Thông số...', '[\"Đen\"]', 10, 'https://4menshop.com/images/thumbs/2025/10/quan-jean-ra-dieu-theu-huy-hieu-4men-form-regular-qj120-19481-slide-products-69005f9741d4f.jpg', '2026-01-27 05:44:43', '2026-01-27 05:44:43'),
(68, 'Quần Jean Thêu M Gentle Form Regular QJ114', 'quan-jean', NULL, 499000, 'Thông số...', '[\"Trắng\"]', 10, 'https://4menshop.com/images/thumbs/2025/08/quan-jeans-tron-xanh-nhat-form-slimfit-qj113-19362-slide-products-6899c4bc34369.jpg', '2026-01-27 05:45:20', '2026-01-27 05:45:20'),
(69, 'Quần Jean Thêu Chữ Eclectic Prep Form Regular QJ109', 'quan-jean', NULL, 399000, 'Thông số...', '[\"Đen\"]', 10, 'https://4menshop.com/images/thumbs/2025/01/quan-jean-theu-chu-eclectic-prep-form-regular-qj109-xanh-den-18991-slide-products-677e56bcb805d.jpg', '2026-01-27 05:46:10', '2026-01-27 05:46:10'),
(70, 'Quần Jeans Đen Trơn Form Straight QJ102', 'quan-jean', NULL, 399000, 'Thông số...', '[\"Đen\"]', 10, 'https://4menshop.com/images/thumbs/2024/11/quan-jeans-xanh-den-theu-4men-form-regular-qj101-18903-slide-products-673d9beea46a8.jpg', '2026-01-27 05:46:30', '2026-01-27 05:46:30'),
(71, 'Quần Tây Trơn Form Slimfit QT071', 'quan-tay', NULL, 299000, 'Thông số...', '[\"Đen\"]', 11, 'https://4menshop.com/images/thumbs/2026/01/quan-tay-tron-form-slimfit-qt071-mau-den-19570-slide-products-695c8da0a2d22.jpg', '2026-01-27 05:47:20', '2026-01-27 05:47:20'),
(72, 'Quần Tây Trơn Form Slimfit QT071', 'quan-tay', NULL, 299000, 'Thông số...', '[\"Be\"]', 11, 'https://4menshop.com/images/thumbs/2025/12/quan-tay-tron-form-slimfit-qt071-mau-den-19571-slide-products-693be16bb9c8d.jpg', '2026-01-27 05:47:40', '2026-01-27 05:47:40'),
(73, 'Quần Tây Trơn Form Slimfit QT071', 'quan-tay', NULL, 299000, 'Thông số...', '[\"Xám\"]', 11, 'https://4menshop.com/images/thumbs/2025/12/quan-tay-tron-form-slimfit-qt071-mau-xanh-den-19575-slide-products-693be2d05f69c.jpg', '2026-01-27 05:47:57', '2026-01-27 05:47:57'),
(74, 'Quần Jogger Kaki Lưng Thun Gắn Tag Da Tam Giác Form Regular JO016', 'quan-jogger', NULL, 299000, 'Thông số...', '[\"Đen\"]', 12, 'https://4menshop.com/images/thumbs/2024/12/quan-jogger-kaki-lung-thun-gan-tag-da-tam-giac-form-regular-jo016-mau-den-19012-slide-products-676cefa969597.jpg', '2026-01-27 05:48:53', '2026-01-27 05:48:53'),
(75, 'Quần Jogger Kaki Lưng Thun Túi Hộp Form Regular JO015', 'quan-jogger', NULL, 299000, 'Thông số...', '[\"Đen\"]', 12, 'https://4menshop.com/images/thumbs/2024/12/quan-jogger-kaki-lung-thun-tui-hop-form-regular-jo015-mau-den-19008-slide-products-676591f675292.jpg', '2026-01-27 05:49:24', '2026-01-27 05:49:24'),
(76, 'Quần Short Linen Trơn Form Straight QS068', 'quan-short', NULL, 299000, 'Thông số...', '[\"Trắng\"]', 13, 'https://4menshop.com/images/thumbs/2025/05/quan-short-kaki-sidetab-xep-ly-form-regular-qs069-19226-slide-products-6821c85dd1273.jpg', '2026-01-27 05:50:54', '2026-01-27 05:50:54'),
(77, 'Quần Short Linen Trơn Form Straight QS068', 'quan-short', NULL, 299000, 'Thông số...', '[\"Đen\"]', 13, 'https://4menshop.com/images/thumbs/2025/05/quan-short-linen-tron-form-straight-qs068-mau-xam-nhat-19261-slide-products-683586087c708.jpg', '2026-01-27 05:51:14', '2026-01-27 05:51:14'),
(78, 'Quần Short Thể Thao In Chữ 4MEN ở Túi Form Relax Sport QS077', 'quan-short', NULL, 299000, 'Thông số...', '[\"Xanh\"]', 13, 'https://4menshop.com/images/thumbs/2025/08/quan-short-the-thao-in-chu-4men-o-tui-form-relax-sport-qs077-mau-den-19356-slide-products-688c431255912.jpg', '2026-01-27 05:51:47', '2026-01-27 05:51:47'),
(79, 'Quần Short Thể Thao In Chữ 4MEN ở Túi Form Relax Sport QS077', 'quan-short', NULL, 299000, 'Thông số...', '[\"Trắng\"]', 13, 'https://4menshop.com/images/thumbs/2025/08/quan-short-the-thao-in-chu-4men-o-tui-form-relax-sport-qs077-mau-xanh-den-19358-slide-products-688c46b5656a4.jpg', '2026-01-27 05:52:04', '2026-01-27 05:52:04'),
(83, 'Giày Nike Nam Nữ Chính hãng - Air Force 1 Low', 'giay', NULL, 2880000, 'Thông số...', '[\"Đen\"]', 3, 'https://bizweb.dktcdn.net/thumb/1024x1024/100/347/092/products/nike-air-force-1-low-dv0788-001-01.jpg', '2026-01-27 06:00:14', '2026-01-27 06:00:14'),
(84, 'Giày Nike Nữ Chính Hãng - Air Force 1 07', 'giay', NULL, 2050000, 'Thông số...', '[\"Trắng\"]', 3, 'https://bizweb.dktcdn.net/thumb/1024x1024/100/347/092/products/618b44f6-fb38-45b8-ae77-cb01c6d8d4fd.jpg', '2026-01-27 06:01:16', '2026-01-27 06:01:16'),
(85, 'Giày Nike Chính Hãng - Air Force 1 07 LV8', 'giay', NULL, 2750000, 'Thông số...', '[\"Đen\"]', 3, 'https://bizweb.dktcdn.net/thumb/1024x1024/100/347/092/products/afd7e184-506e-4375-902d-397dadb69e59.jpg', '2026-01-27 06:02:02', '2026-01-27 06:02:02'),
(86, 'Giày Nike Chính Hãng - Nike Air Force 1', 'giay', NULL, 2650000, 'Thông số...', '[\"Trắng\"]', 3, 'https://bizweb.dktcdn.net/thumb/1024x1024/100/347/092/products/nike-air-force-1-cw2288-111-01.jpg', '2026-01-27 06:02:47', '2026-01-27 06:02:47'),
(87, 'Giày Nike Chính Hãng - Revolution 8', 'giay', NULL, 2650000, 'Thông số...', '[\"Xanh\"]', 3, 'https://bizweb.dktcdn.net/thumb/1024x1024/100/347/092/products/a917acd0-7af3-406f-88de-6c42215d13ba.jpg', '2026-01-27 06:03:39', '2026-01-27 06:03:39'),
(88, 'Giày Nike Chính Hãng - Pegasus Premium SP', 'giay', NULL, 39000000, 'Thông số...', '[\"Đen\"]', 3, 'https://bizweb.dktcdn.net/thumb/1024x1024/100/347/092/products/4f9a27a9-0dae-44e1-bd45-c270c7220bbe.jpg', '2026-01-27 06:04:26', '2026-01-27 06:04:26'),
(89, 'Giày Nike Chính Hãng - Air Max Excee', 'giay', NULL, 39000000, 'Thông số...', '[\"Nâu\"]', 3, 'https://bizweb.dktcdn.net/thumb/1024x1024/100/347/092/products/8c4dd0bd-c0bb-4032-a0dc-1488ef5e5f1e.jpg?v=1769092929187', '2026-01-27 06:05:00', '2026-01-27 06:05:00'),
(90, 'Giày Nike Chính Hãng - Nike Vomero 18', 'giay', NULL, 2480000, 'Thông số...', '[\"Xanh\"]', 3, 'https://bizweb.dktcdn.net/thumb/1024x1024/100/347/092/products/d4bbedce-f099-412f-bb57-fd72feed0568.jpg', '2026-01-27 06:05:48', '2026-01-27 06:05:48'),
(91, 'Giày Nike Nam Nữ Chính Hãng - Air Max DN', 'giay', NULL, 2480000, 'Thông số...', '[\"Đỏ\"]', 3, 'https://bizweb.dktcdn.net/thumb/1024x1024/100/347/092/products/hq0912-600-8.jpg', '2026-01-27 06:06:21', '2026-01-27 06:06:21'),
(92, 'Dép sandal quai chéo da Microfiber đế TPR', 'dep', NULL, 464000, 'Thông số...', '[\"Vàng\"]', 4, 'https://4menshop.com/images/thumbs/2024/05/dep-sandal-quai-cheo-da-microfiber-de-tpr-de006-18545-slide-products-665098c741abd.jpg', '2026-01-27 06:07:54', '2026-01-27 06:07:54'),
(93, 'Dép sandal quai ngang da Microfiber đế TPR', 'dep', NULL, 464000, 'Thông số...', '[\"Đen\"]', 4, 'https://4menshop.com/images/thumbs/2024/05/dep-sandal-quai-ngang-da-microfiber-de-tpr-de005-18569-slide-products-6656a872e4abc.jpg', '2026-01-27 06:08:21', '2026-01-27 06:08:21'),
(94, 'Vớ Nam cổ trung phối màu VO143', 'vo', NULL, 41000, 'Thông số...', '[\"Trắng\"]', 5, 'https://4menshop.com/images/thumbs/2025/11/vo-nam-co-trung-phoi-mau-vo142-19514-slide-products-691ec0c4a8fee.jpg', '2026-01-27 06:09:12', '2026-01-27 06:09:12'),
(95, 'Vớ Nam cổ trung phối màu VO141', 'vo', NULL, 41000, 'Thông số...', '[\"Đen\"]', 5, 'https://4menshop.com/images/thumbs/2025/11/vo-nam-co-trung-phoi-mau-vo140-19512-slide-products-691ebf05e478a.jpg', '2026-01-27 06:09:32', '2026-01-27 06:09:32'),
(96, 'Vớ Nam cổ trung phối màu VO140', 'vo', NULL, 41000, 'Thông số...', '[\"Trắng\"]', 5, 'https://4menshop.com/images/thumbs/2025/11/vo-nam-co-ngan-phoi-mau-vo137-19511-slide-products-691ebd9708bca.jpg', '2026-01-27 06:09:59', '2026-01-27 06:09:59');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('cjGXWCS8PtnoBD2dSEPWADtjv0DcrHO5w3iVjbP2', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSVZodFk4SVhLdkwyZlVKV0lIdDdRbmJ0R3NUUWszeUNIT1VWQ0NmVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3QvYnQvcHVibGljL2Zhdmljb24ucG5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNToiaHR0cDovL2xvY2FsaG9zdC9idC9wdWJsaWMvZ2lvLWhhbmciO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1769496853),
('HYs1wM208snABhlIOtXAqM7TbtSal3H8PSuKi317', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNTFpRnh6a3dnYUdyeEpTaVRXVW9iSWpQT3prU3Jjd2hKOVhXeFg0diI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9sb2NhbGhvc3QvYnQvcHVibGljIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769833479),
('IuAleRKATGneORSvWFkutmeANVfk3aVZ2IlYibHU', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWEpkZjVJUU1lVzZCblQyNWl0aUJFSXpmS0ZWZEI3Ukxla3ptSXZUVCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3QvYnQvcHVibGljL2Zhdmljb24ucG5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1769650261),
('pcTqrXIDjOwTvyUloTLJzhdtZpTxR1gJSUqvie3J', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicDdhc1p3R1BPUjBMSkdrNVFCRE1aaDJEcjNmUGtFb01GWlkxcURPTyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9sb2NhbGhvc3QvYnQvcHVibGljIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1769838062),
('rSAiGRShiDpzFM4FqvrUpG3qPXNS5qdCHZk4ALYc', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoick1abTliQ0hBMk5HOVhQZ1RmZTByZlVCVVlqdjZCSXFIWThqVjJsOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3QvYnQvcHVibGljL2Zhdmljb24ucG5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNToiaHR0cDovL2xvY2FsaG9zdC9idC9wdWJsaWMvZ2lvLWhhbmciO319', 1769657616),
('ZsUf7gA8HlVJSBehNBTk5FMy9Dl1ks7wMgHL6J2w', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieE1QZVAxaVdoSlZsM2hSV2VyTXNmeEtPTXZlVXpjU1l5NEU4VGMwYyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3QvYnQvcHVibGljL2FkbWluIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769647175);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@example.com', '2025-10-14 18:01:43', '$2y$12$E79qgkE2N9IRqM4DcSPdb.15.pJMEIzKZan4tmXJmZi6bgb5WYNWK', 'PECYCoBQHLXuYhg2XBqr7coyFk8Tyh8aHPCQDAavoYjrUuxDwI7shf5vq9QB', '2025-10-14 18:01:44', '2025-10-14 18:01:44'),
(2, 'nguoidung1', 'user1@example.com', NULL, '$2y$12$SEoThk1jzeorYx3uGDeE/u3WR9GDa8e2liYrmN1VH08PG/nnSiWfe', NULL, '2026-01-31 22:51:07', '2026-01-31 22:51:07');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Chỉ mục cho bảng `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Chỉ mục cho bảng `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Chỉ mục cho bảng `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_menu_categories` (`catid`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_products_categories` (`catid`);

--
-- Chỉ mục cho bảng `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `fk_menu_categories` FOREIGN KEY (`catid`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_categories` FOREIGN KEY (`catid`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
