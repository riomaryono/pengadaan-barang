-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 16 Jul 2025 pada 12.00
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `warehouse`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npwp` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `npwp`, `address`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Customer 1', 'customer1@example.com', '081234567890', '2231', 'Jl. Customer No. 1', 'active', '2025-05-30 18:23:59', '2025-05-30 18:23:59', NULL),
(2, 'Customer 2', 'customer2@example.com', '082345678901', '22989', 'Jl. Customer No. 2', 'active', '2025-05-30 18:23:59', '2025-05-30 18:23:59', NULL),
(3, 'juliansa', 'juliansa@gmail.com', '085156390652', '89281', 'juliansa', 'active', '2025-06-12 12:31:48', '2025-07-15 18:16:18', '2025-07-15 18:16:18'),
(4, 'npwp', 'npwp@gmail.com', '085156390688', '2515602', 'npwp@gmail.com', 'active', '2025-06-15 13:51:33', '2025-07-15 18:16:24', '2025-07-15 18:16:24'),
(5, 'PT Maju Jaya', 'maju@gmail.com', '08123456789as', '12.345.678.9-012.340', 'Jl. diklat pemda', 'active', '2025-07-03 11:44:36', '2025-07-03 11:44:36', NULL),
(6, 'PT. Euro asia teknik', 'euro@gmail.com', '8123456789273', '12.345.678.9-012.342', 'Jl. diklat pemda', 'active', '2025-07-03 14:05:46', '2025-07-04 12:02:22', NULL),
(7, 'PT. Euro asia teknik12', 'euro12@gmail.com', '81234567892732', '12.345.678.9-012.341', 'Jl. diklat pemda', 'active', '2025-07-04 12:02:09', '2025-07-04 12:02:09', NULL),
(8, 'PT. Euro asia teknik13', 'euro12@gmail.com13', '812345678927323', '12.345.678.9-012.344', NULL, 'active', '2025-07-04 15:46:42', '2025-07-04 15:46:42', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `delivery_orders`
--

CREATE TABLE `delivery_orders` (
  `id` bigint UNSIGNED NOT NULL,
  `do_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sales_order_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `delivery_date` date NOT NULL,
  `driver_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `vehicle_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `items` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','processed','shipped','delivered','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `warehouse_status` enum('pending','prepared','shipped','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `prepared_at` timestamp NULL DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `delivery_orders`
--

INSERT INTO `delivery_orders` (`id`, `do_number`, `sales_order_id`, `user_id`, `delivery_date`, `driver_name`, `vehicle_number`, `items`, `status`, `warehouse_status`, `created_at`, `updated_at`, `deleted_at`, `prepared_at`, `shipped_at`, `delivered_at`) VALUES
(26, 'DO-20250713-00001', 37, 14, '2025-07-13', 'lalamove', 'b 1123 jdh', '[{\"product_id\":18,\"product_code\":\"F002\",\"product_name\":\"Tee HDPE 2 Inch\",\"quantity\":\"10\",\"unit_price\":\"7000.00\"}]', 'shipped', 'delivered', '2025-07-12 17:38:29', '2025-07-12 17:41:33', NULL, '2025-07-12 17:41:12', NULL, '2025-07-12 17:41:33'),
(27, 'DO-20250716-00027', 38, 14, '2025-07-16', 'lalamove', 'b 1123 jdh', '[{\"product_id\":15,\"product_code\":\"P002\",\"product_name\":\"PIPA HDPE 2 Inch @100Meter\",\"quantity\":\"3\",\"unit_price\":\"25000.00\"}]', 'shipped', 'delivered', '2025-07-15 18:49:37', '2025-07-15 18:51:48', NULL, '2025-07-15 18:51:45', NULL, '2025-07-15 18:51:48'),
(28, 'DO-20250716-00028', 80, 14, '2025-07-16', 'lalamove', '21343523', '[{\"product_id\":16,\"product_code\":\"P003\",\"product_name\":\"PIPA HDPE 3 Inch @50Meter\",\"quantity\":\"1\",\"unit_price\":\"40000.00\"},{\"product_id\":15,\"product_code\":\"P002\",\"product_name\":\"PIPA HDPE 2 Inch @100Meter\",\"quantity\":\"1\",\"unit_price\":\"25000.00\"}]', 'shipped', 'delivered', '2025-07-15 19:20:34', '2025-07-15 19:21:20', NULL, '2025-07-15 19:21:18', NULL, '2025-07-15 19:21:20'),
(29, 'DO-20250716-00029', 79, 14, '2025-07-16', 'lalamove', 'b 1123 jdh', '[{\"product_id\":15,\"product_code\":\"P002\",\"product_name\":\"PIPA HDPE 2 Inch @100Meter\",\"quantity\":\"3\",\"unit_price\":\"25000.00\"}]', 'shipped', 'delivered', '2025-07-15 19:20:54', '2025-07-15 19:21:17', NULL, '2025-07-15 19:21:16', NULL, '2025-07-15 19:21:17'),
(30, 'DO-20250716-00030', 82, 14, '2025-07-16', 'lalamove', 'b 1123 jdh', '[{\"product_id\":15,\"product_code\":\"P002\",\"product_name\":\"PIPA HDPE 2 Inch @100Meter\",\"quantity\":\"12\",\"unit_price\":\"25000.00\"}]', 'shipped', 'delivered', '2025-07-15 19:24:13', '2025-07-15 19:49:27', NULL, '2025-07-15 19:49:26', NULL, '2025-07-15 19:49:27'),
(31, 'DO-20250716-00031', 81, 14, '2025-07-16', 'lalamove', 'b 1123 jdh', '[{\"product_id\":18,\"product_code\":\"F002\",\"product_name\":\"Tee HDPE 2 Inch\",\"quantity\":\"150\",\"unit_price\":\"7000.00\"}]', 'shipped', 'delivered', '2025-07-15 19:27:52', '2025-07-15 19:49:25', NULL, '2025-07-15 19:49:23', NULL, '2025-07-15 19:49:25'),
(32, 'DO-20250716-00032', 36, 14, '2025-07-16', 'lalamove', 'b 1123 jdh', '[{\"product_id\":19,\"product_code\":\"F003\",\"product_name\":\"Reducer HDPE 3 to 2 Inch\",\"quantity\":\"200\",\"unit_price\":\"8000.00\"}]', 'shipped', 'delivered', '2025-07-15 19:28:32', '2025-07-15 19:49:22', NULL, '2025-07-15 19:49:20', NULL, '2025-07-15 19:49:22'),
(33, 'DO-20250716-00033', 85, 14, '2025-07-16', 'lalamove', 'b 1123 jdh', '[{\"product_id\":18,\"product_code\":\"F002\",\"product_name\":\"Tee HDPE 2 Inch\",\"quantity\":\"1\",\"unit_price\":\"7000.00\"}]', 'shipped', 'delivered', '2025-07-15 19:48:36', '2025-07-15 19:49:19', NULL, '2025-07-15 19:49:18', NULL, '2025-07-15 19:49:19'),
(34, 'DO-20250716-00034', 84, 14, '2025-07-16', 'lalamove', '2344', '[{\"product_id\":16,\"product_code\":\"P003\",\"product_name\":\"PIPA HDPE 3 Inch @50Meter\",\"quantity\":\"100\",\"unit_price\":\"40000.00\"}]', 'shipped', 'delivered', '2025-07-15 19:48:50', '2025-07-15 19:49:17', NULL, '2025-07-15 19:49:15', NULL, '2025-07-15 19:49:17'),
(35, 'DO-20250716-00035', 86, 15, '2025-07-16', 'lalamove', 'b 1123 jdh', '[{\"product_id\":16,\"product_code\":\"P003\",\"product_name\":\"PIPA HDPE 3 Inch @50Meter\",\"quantity\":\"1\",\"unit_price\":\"40000.00\"}]', 'shipped', 'delivered', '2025-07-15 19:57:35', '2025-07-15 19:57:52', NULL, '2025-07-15 19:57:51', NULL, '2025-07-15 19:57:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `inventory_logs`
--

CREATE TABLE `inventory_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` enum('in','out') COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `reference_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint UNSIGNED DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `inventory_logs`
--

INSERT INTO `inventory_logs` (`id`, `product_id`, `user_id`, `type`, `quantity`, `reference_type`, `reference_id`, `notes`, `created_at`, `updated_at`) VALUES
(18, 18, 15, 'out', 10, 'delivery_order', 26, 'Pengiriman DO-20250713-00001', '2025-07-12 17:41:12', '2025-07-12 17:41:12'),
(19, 15, 15, 'out', 3, 'delivery_order', 27, 'Pengiriman DO-20250716-00027', '2025-07-15 18:51:45', '2025-07-15 18:51:45'),
(20, 15, 15, 'out', 3, 'delivery_order', 29, 'Pengiriman DO-20250716-00029', '2025-07-15 19:21:16', '2025-07-15 19:21:16'),
(21, 16, 15, 'out', 1, 'delivery_order', 28, 'Pengiriman DO-20250716-00028', '2025-07-15 19:21:18', '2025-07-15 19:21:18'),
(22, 15, 15, 'out', 1, 'delivery_order', 28, 'Pengiriman DO-20250716-00028', '2025-07-15 19:21:18', '2025-07-15 19:21:18'),
(23, 18, 15, 'in', 20, 'purchase_request', 12, 'Barang masuk dari Purchase Request #12', '2025-07-15 19:26:38', '2025-07-15 19:26:38'),
(24, 19, 15, 'in', 100, 'purchase_request', 11, 'Barang masuk dari Purchase Request #11', '2025-07-15 19:26:51', '2025-07-15 19:26:51'),
(25, 16, 15, 'in', 52, 'purchase_request', 14, 'Barang masuk dari Purchase Request #14', '2025-07-15 19:33:11', '2025-07-15 19:33:11'),
(26, 15, 15, 'in', 6, 'purchase_request', 13, 'Barang masuk dari Purchase Request #13', '2025-07-15 19:43:15', '2025-07-15 19:43:15'),
(27, 16, 15, 'in', 2, 'purchase_request', 13, 'Barang masuk dari Purchase Request #13', '2025-07-15 19:43:15', '2025-07-15 19:43:15'),
(28, 18, 15, 'in', 1, 'purchase_request', 15, 'Barang masuk dari Purchase Request #15', '2025-07-15 19:48:04', '2025-07-15 19:48:04'),
(29, 16, 15, 'out', 100, 'delivery_order', 34, 'Pengiriman DO-20250716-00034', '2025-07-15 19:49:15', '2025-07-15 19:49:15'),
(30, 18, 15, 'out', 1, 'delivery_order', 33, 'Pengiriman DO-20250716-00033', '2025-07-15 19:49:18', '2025-07-15 19:49:18'),
(31, 19, 15, 'out', 200, 'delivery_order', 32, 'Pengiriman DO-20250716-00032', '2025-07-15 19:49:20', '2025-07-15 19:49:20'),
(32, 18, 15, 'out', 150, 'delivery_order', 31, 'Pengiriman DO-20250716-00031', '2025-07-15 19:49:23', '2025-07-15 19:49:23'),
(33, 15, 15, 'out', 12, 'delivery_order', 30, 'Pengiriman DO-20250716-00030', '2025-07-15 19:49:26', '2025-07-15 19:49:26'),
(34, 16, 15, 'in', 48, 'purchase_request', 16, 'Barang masuk dari Purchase Request #16', '2025-07-15 19:53:16', '2025-07-15 19:53:16'),
(35, 16, 15, 'in', 51, 'purchase_request', 17, 'Barang masuk dari Purchase Request #17', '2025-07-15 19:57:17', '2025-07-15 19:57:17'),
(36, 16, 15, 'out', 1, 'delivery_order', 35, 'Pengiriman DO-20250716-00035', '2025-07-15 19:57:51', '2025-07-15 19:57:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint UNSIGNED NOT NULL,
  `invoice_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery_order_id` bigint UNSIGNED NOT NULL,
  `customer_id` bigint UNSIGNED NOT NULL,
  `invoice_date` date NOT NULL,
  `due_date` date NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `grand_total` decimal(15,2) NOT NULL,
  `status` enum('draft','sent','paid','overdue','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `delivery_order_id`, `customer_id`, `invoice_date`, `due_date`, `total_amount`, `tax_amount`, `grand_total`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(14, 'INV-20250713-00001', 26, 7, '2025-07-13', '2025-08-12', 70000.00, 7700.00, 77700.00, 'sent', NULL, '2025-07-12 17:48:32', '2025-07-12 17:48:32', NULL),
(15, 'INV-20250716-00015', 27, 7, '2025-07-16', '2025-08-15', 75000.00, 8250.00, 83250.00, 'sent', NULL, '2025-07-15 18:52:17', '2025-07-15 18:52:17', NULL),
(16, 'INV-20250716-00016', 28, 7, '2025-07-16', '2025-08-15', 65000.00, 7150.00, 72150.00, 'sent', NULL, '2025-07-15 19:21:48', '2025-07-15 19:21:48', NULL),
(17, 'INV-20250716-00017', 29, 5, '2025-07-16', '2025-08-15', 75000.00, 0.00, 75000.00, 'sent', NULL, '2025-07-15 19:22:00', '2025-07-15 19:22:00', NULL),
(18, 'INV-20250716-00018', 30, 2, '2025-07-16', '2025-08-15', 300000.00, 0.00, 300000.00, 'sent', NULL, '2025-07-15 19:58:07', '2025-07-15 19:58:07', NULL),
(19, 'INV-20250716-00019', 31, 5, '2025-07-16', '2025-08-15', 1050000.00, 0.00, 1050000.00, 'sent', NULL, '2025-07-15 19:58:17', '2025-07-15 19:58:17', NULL),
(20, 'INV-20250716-00020', 32, 8, '2025-07-16', '2025-08-15', 1600000.00, 0.00, 1600000.00, 'sent', NULL, '2025-07-15 19:58:26', '2025-07-15 19:58:26', NULL),
(21, 'INV-20250716-00021', 33, 5, '2025-07-16', '2025-08-15', 7000.00, 0.00, 7000.00, 'sent', NULL, '2025-07-15 19:58:31', '2025-07-15 19:58:31', NULL),
(22, 'INV-20250716-00022', 34, 2, '2025-07-16', '2025-08-15', 4000000.00, 0.00, 4000000.00, 'sent', NULL, '2025-07-15 19:58:37', '2025-07-15 19:58:37', NULL),
(23, 'INV-20250716-00023', 35, 2, '2025-07-16', '2025-08-15', 40000.00, 0.00, 40000.00, 'sent', NULL, '2025-07-15 19:58:43', '2025-07-15 19:58:43', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(3, '2025_05_31_005241_create_products_table', 1),
(4, '2025_05_31_005245_create_customers_tablee', 1),
(5, '2025_05_31_005246_create_sales_orders_table', 1),
(6, '2025_05_31_005247_create_sales_order_items_table', 1),
(7, '2025_06_01_011433_create_purchase_requests_table', 2),
(8, '2025_06_01_011437_create_delivery_orders_table', 2),
(9, '2025_06_01_020514_create_inventory_logs_table', 3),
(11, '2025_06_01_020515_add_warehouse_fields_to_delivery_orders_table', 4),
(12, '2025_06_01_162904_add_approval_to_purchase_requests_table', 5),
(13, '2025_06_02_104109_create_vendors_table', 5),
(14, '2025_06_02_104110_create_purchase_orders_table', 5),
(15, '2025_06_02_110722_create_invoices_table', 6),
(16, '2025_06_02_110725_create_payments_table', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL,
  `payment_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `invoice_id` bigint UNSIGNED DEFAULT NULL,
  `purchase_order_id` bigint UNSIGNED DEFAULT NULL,
  `type` enum('receivable','payable') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_date` date NOT NULL,
  `method` enum('transfer','cash','cheque','credit_card') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(15,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `unit` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pcs',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `code`, `name`, `description`, `price`, `stock`, `unit`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(14, 'P001', 'PIPA HDPE 1 Inch @100Meter', NULL, 12000.00, 100, 'box', 'active', '2025-07-12 17:30:18', '2025-07-15 18:21:21', NULL),
(15, 'P002', 'PIPA HDPE 2 Inch @100Meter', NULL, 25000.00, 48, 'box', 'active', '2025-07-12 17:30:18', '2025-07-15 19:49:26', NULL),
(16, 'P003', 'PIPA HDPE 3 Inch @50Meter', NULL, 40000.00, -1, 'box', 'active', '2025-07-12 17:30:18', '2025-07-15 19:57:51', NULL),
(17, 'F001', 'Elbow HDPE 90° 1 Inch', NULL, 5000.00, 200, 'pcs', 'active', '2025-07-12 17:30:18', '2025-07-12 17:30:18', NULL),
(18, 'F002', 'Tee HDPE 2 Inch', NULL, 7000.00, -151, 'pcs', 'active', '2025-07-12 17:30:18', '2025-07-15 19:49:23', NULL),
(19, 'F003', 'Reducer HDPE 3 to 2 Inch', NULL, 8000.00, -200, 'pcs', 'active', '2025-07-12 17:30:18', '2025-07-15 19:49:20', NULL),
(20, 'P004', 'PIPA HDPE 4 Inch @50Meter', NULL, 300000.00, 150, 'box', 'active', '2025-07-15 18:26:14', '2025-07-15 18:28:41', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` bigint UNSIGNED NOT NULL,
  `po_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchase_request_id` bigint UNSIGNED NOT NULL,
  `vendor_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `order_date` date NOT NULL,
  `expected_delivery_date` date NOT NULL,
  `items` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `status` enum('draft','ordered','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `po_number`, `purchase_request_id`, `vendor_id`, `user_id`, `order_date`, `expected_delivery_date`, `items`, `total_amount`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(8, 'PO-20250713-00001', 11, 8, 17, '2025-07-13', '2025-07-13', '[{\"product_id\":\"19\",\"quantity\":\"100\",\"unit_price\":\"60000\"}]', 6000000.00, 'ordered', NULL, '2025-07-12 17:46:03', '2025-07-12 17:46:03', NULL),
(9, 'PO-20250716-00009', 12, 8, 17, '2025-07-16', '2025-07-16', '[{\"product_id\":\"18\",\"quantity\":\"20\",\"unit_price\":\"120000\"}]', 2400000.00, 'ordered', NULL, '2025-07-15 19:25:06', '2025-07-15 19:25:06', NULL),
(10, 'PO-20250716-00010', 13, 1, 17, '2025-07-16', '2025-07-16', '[{\"product_id\":\"15\",\"quantity\":\"6\",\"unit_price\":\"100000\"},{\"product_id\":\"16\",\"quantity\":\"2\",\"unit_price\":\"100000\"}]', 800000.00, 'delivered', NULL, '2025-07-15 19:30:44', '2025-07-15 19:30:47', NULL),
(11, 'PO-20250716-00011', 14, 1, 17, '2025-07-16', '2025-07-16', '[{\"product_id\":\"16\",\"quantity\":\"52\",\"unit_price\":\"50000\"}]', 2600000.00, 'ordered', NULL, '2025-07-15 19:32:52', '2025-07-15 19:32:52', NULL),
(12, 'PO-20250716-00012', 15, 2, 17, '2025-07-16', '2025-07-16', '[{\"product_id\":\"18\",\"quantity\":\"1\",\"unit_price\":\"50000\"}]', 50000.00, 'ordered', NULL, '2025-07-15 19:47:50', '2025-07-15 19:47:50', NULL),
(13, 'PO-20250716-00013', 16, 2, 15, '2025-07-16', '2025-07-16', '[{\"product_id\":\"16\",\"quantity\":\"48\",\"unit_price\":\"50000\"}]', 2400000.00, 'ordered', NULL, '2025-07-15 19:53:00', '2025-07-15 19:53:00', NULL),
(14, 'PO-20250716-00014', 17, 8, 17, '2025-07-16', '2025-07-16', '[{\"product_id\":\"16\",\"quantity\":\"51\",\"unit_price\":\"200000\"}]', 10200000.00, 'ordered', NULL, '2025-07-15 19:57:03', '2025-07-15 19:57:03', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `purchase_requests`
--

CREATE TABLE `purchase_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `pr_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sales_order_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `items` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','submitted','approved','rejected','processed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `approver_id` bigint UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approval_notes` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `purchase_requests`
--

INSERT INTO `purchase_requests` (`id`, `pr_number`, `sales_order_id`, `user_id`, `items`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`, `approver_id`, `approved_at`, `approval_notes`) VALUES
(11, 'PR-20250713-00001', 36, 14, '[{\"product_id\":19,\"product_code\":null,\"product_name\":\"Reducer HDPE 3 to 2 Inch\",\"quantity\":100,\"unit_price\":\"8000.00\"}]', 'processed', NULL, '2025-07-12 17:40:06', '2025-07-15 19:26:51', NULL, 16, '2025-07-12 17:43:55', NULL),
(12, 'PR-20250716-00012', 81, 14, '[{\"product_id\":18,\"product_code\":null,\"product_name\":\"Tee HDPE 2 Inch\",\"quantity\":20,\"unit_price\":\"7000.00\"}]', 'processed', NULL, '2025-07-15 19:24:21', '2025-07-15 19:26:38', NULL, 16, '2025-07-15 19:24:42', NULL),
(13, 'PR-20250716-00013', 83, 14, '[{\"product_id\":15,\"product_code\":null,\"product_name\":\"PIPA HDPE 2 Inch @100Meter\",\"quantity\":6,\"unit_price\":\"25000.00\"},{\"product_id\":16,\"product_code\":null,\"product_name\":\"PIPA HDPE 3 Inch @50Meter\",\"quantity\":2,\"unit_price\":\"40000.00\"}]', 'processed', NULL, '2025-07-15 19:29:27', '2025-07-15 19:43:15', NULL, 16, '2025-07-15 19:29:54', NULL),
(14, 'PR-20250716-00014', 84, 14, '[{\"product_id\":16,\"product_code\":null,\"product_name\":\"PIPA HDPE 3 Inch @50Meter\",\"quantity\":52,\"unit_price\":\"40000.00\"}]', 'processed', NULL, '2025-07-15 19:31:46', '2025-07-15 19:33:11', NULL, 16, '2025-07-15 19:32:25', NULL),
(15, 'PR-20250716-00015', 85, 14, '[{\"product_id\":18,\"product_code\":null,\"product_name\":\"Tee HDPE 2 Inch\",\"quantity\":1,\"unit_price\":\"7000.00\"}]', 'processed', NULL, '2025-07-15 19:46:21', '2025-07-15 19:48:04', NULL, 16, '2025-07-15 19:46:51', NULL),
(16, 'PR-20250716-00016', 83, 14, '[{\"product_id\":16,\"product_code\":null,\"product_name\":\"PIPA HDPE 3 Inch @50Meter\",\"quantity\":48,\"unit_price\":\"40000.00\"}]', 'processed', NULL, '2025-07-15 19:48:57', '2025-07-15 19:53:16', NULL, 16, '2025-07-15 19:49:58', NULL),
(17, 'PR-20250716-00017', 86, 27, '[{\"product_id\":16,\"product_code\":null,\"product_name\":\"PIPA HDPE 3 Inch @50Meter\",\"quantity\":51,\"unit_price\":\"40000.00\"}]', 'processed', NULL, '2025-07-15 19:55:34', '2025-07-15 19:57:17', NULL, 16, '2025-07-15 19:56:16', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sales_orders`
--

CREATE TABLE `sales_orders` (
  `id` bigint UNSIGNED NOT NULL,
  `order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `order_date` date NOT NULL,
  `delivery_date` date DEFAULT NULL,
  `status` enum('draft','submitted','processing','shipped','delivered','cancelled','waiting_for_stock','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sales_orders`
--

INSERT INTO `sales_orders` (`id`, `order_number`, `customer_id`, `user_id`, `order_date`, `delivery_date`, `status`, `notes`, `total_amount`, `created_at`, `updated_at`, `deleted_at`) VALUES
(35, 'SO-20250713-00001', 7, 13, '2025-07-13', '2025-07-13', 'cancelled', NULL, 77000.00, '2025-07-12 17:34:21', '2025-07-15 19:19:35', NULL),
(36, 'SO-20250713-00036', 8, 13, '2025-07-13', '2025-07-13', 'completed', NULL, 1600000.00, '2025-07-12 17:35:33', '2025-07-15 19:58:26', NULL),
(37, 'SO-20250713-00037', 7, 13, '2025-07-13', '2025-07-13', 'completed', NULL, 70000.00, '2025-07-12 17:36:35', '2025-07-12 17:48:32', NULL),
(38, 'SO-20250716-00038', 7, 27, '2025-07-16', '2025-07-16', 'completed', NULL, 75000.00, '2025-07-15 18:48:07', '2025-07-15 18:52:17', NULL),
(55, 'SO-20250713-000039', 7, 13, '2025-07-13', '2025-07-13', 'cancelled', NULL, 77000.00, '2025-07-12 17:34:21', '2025-07-15 19:19:43', NULL),
(57, 'SO-20250713-00041', 7, 13, '2025-07-13', '2025-07-13', 'completed', NULL, 70000.00, '2025-07-12 17:36:35', '2025-07-12 17:48:32', NULL),
(58, 'SO-20250716-00042', 7, 27, '2025-07-16', '2025-07-16', 'completed', NULL, 75000.00, '2025-07-15 18:48:07', '2025-07-15 18:52:17', NULL),
(71, 'SO-20250716-00044', 7, 15, '2025-07-16', '2025-07-16', 'completed', NULL, 55000.00, '2025-07-16 02:04:00', '2025-07-16 02:05:00', NULL),
(79, 'SO-20250716-00074', 5, 13, '2025-07-16', '2025-07-16', 'completed', NULL, 75000.00, '2025-07-15 19:19:05', '2025-07-15 19:22:00', NULL),
(80, 'SO-20250716-00080', 7, 13, '2025-07-16', '2025-07-16', 'completed', NULL, 65000.00, '2025-07-15 19:19:26', '2025-07-15 19:21:48', NULL),
(81, 'SO-20250716-00081', 5, 27, '2025-07-16', '2025-07-16', 'completed', NULL, 1050000.00, '2025-07-15 19:23:25', '2025-07-15 19:58:17', NULL),
(82, 'SO-20250716-00082', 2, 27, '2025-07-16', '2025-07-16', 'completed', NULL, 300000.00, '2025-07-15 19:23:52', '2025-07-15 19:58:08', NULL),
(83, 'SO-20250716-00083', 1, 27, '2025-07-16', '2025-07-16', 'completed', NULL, 3500000.00, '2025-07-15 19:29:07', '2025-07-15 19:48:57', NULL),
(84, 'SO-20250716-00084', 2, 13, '2025-07-16', '2025-07-16', 'completed', NULL, 4000000.00, '2025-07-15 19:31:21', '2025-07-15 19:58:37', NULL),
(85, 'SO-20250716-00085', 5, 27, '2025-07-16', '2025-07-16', 'completed', NULL, 7000.00, '2025-07-15 19:45:57', '2025-07-15 19:58:31', NULL),
(86, 'SO-20250716-00086', 2, 27, '2025-07-16', '2025-07-16', 'completed', NULL, 40000.00, '2025-07-15 19:55:20', '2025-07-15 19:58:44', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sales_order_items`
--

CREATE TABLE `sales_order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `sales_order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sales_order_items`
--

INSERT INTO `sales_order_items` (`id`, `sales_order_id`, `product_id`, `quantity`, `unit_price`, `total_price`, `created_at`, `updated_at`) VALUES
(37, 35, 18, 11, 7000.00, 77000.00, '2025-07-12 17:34:21', '2025-07-12 17:34:21'),
(38, 36, 19, 200, 8000.00, 1600000.00, '2025-07-12 17:35:33', '2025-07-15 19:28:32'),
(39, 37, 18, 10, 7000.00, 70000.00, '2025-07-12 17:36:35', '2025-07-12 17:38:29'),
(40, 38, 15, 3, 25000.00, 75000.00, '2025-07-15 18:48:07', '2025-07-15 18:49:37'),
(41, 79, 15, 3, 25000.00, 75000.00, '2025-07-15 19:19:05', '2025-07-15 19:20:54'),
(42, 80, 16, 2, 40000.00, 40000.00, '2025-07-15 19:19:26', '2025-07-15 19:20:34'),
(43, 80, 15, 2, 25000.00, 25000.00, '2025-07-15 19:19:26', '2025-07-15 19:20:34'),
(44, 81, 18, 150, 7000.00, 1050000.00, '2025-07-15 19:23:25', '2025-07-15 19:27:52'),
(45, 82, 15, 12, 25000.00, 300000.00, '2025-07-15 19:23:52', '2025-07-15 19:24:13'),
(46, 83, 15, 60, 25000.00, 1500000.00, '2025-07-15 19:29:07', '2025-07-15 19:29:07'),
(47, 83, 16, 50, 40000.00, 2000000.00, '2025-07-15 19:29:07', '2025-07-15 19:29:07'),
(49, 84, 16, 100, 40000.00, 4000000.00, '2025-07-15 19:31:27', '2025-07-15 19:48:50'),
(50, 85, 18, 1, 7000.00, 7000.00, '2025-07-15 19:45:57', '2025-07-15 19:48:36'),
(51, 86, 16, 1, 40000.00, 40000.00, '2025-07-15 19:55:20', '2025-07-15 19:57:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `role` enum('admin','sales','marketing','gudang','manager','purchasing','finance') COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'profile.jpg',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `address`, `role`, `foto`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$12$/1rYJPBTXiSp9U/wx474a.svwZTh3ESV.fmSJl3rB.rhTW8G/8IZy', 'Jr. Baiduri No. 932, Parepare 99722, Maluku', 'admin', 'profile.jpg', NULL, '2025-05-30 18:23:59', '2025-07-05 03:23:33'),
(13, 'sales1', 'sales@gmail.com', '$2y$12$dkAzyJWy4flqUw7Vu7mtkeazQ2XzrbioO51ME3P9e9ix.wd9Cx7yi', 'sales@gmail.com', 'sales', 'profile.jpg', NULL, '2025-06-06 12:24:45', '2025-06-06 12:24:45'),
(14, 'marketing', 'marketing@gmail.com', '$2y$12$BR6ST9EDyjj7dxDI2WUQl.eGsUfoUpWiPBmjAhAe2CtTfmJnc.AjS', 'marketing@gmail.com', 'marketing', 'profile.jpg', NULL, '2025-06-12 13:21:03', '2025-06-12 13:21:03'),
(15, 'gudang', 'gudang@gmail.com', '$2y$12$9l3O9HRHQNtVjUaj.XZXeeJ76iZZsKSI6P7vlzViuU4AcKwOthjvi', 'gudang@gmail.com', 'gudang', 'profile.jpg', NULL, '2025-06-12 13:21:30', '2025-06-12 13:21:30'),
(16, 'manager', 'manager@gmail.com', '$2y$12$ia2cA8c/XyYEyb5YxFwCz.f9FSg09W0sc15koHcQyngUsr/EMcTha', 'manager@gmail.com', 'manager', 'profile.jpg', NULL, '2025-06-12 13:21:52', '2025-06-12 13:21:52'),
(17, 'purchasing', 'purchasing@gmail.com', '$2y$12$Ftvam/1mOc9KLe8GPwSXWewxtk.6.Vpw1oOObpMwrY49bJT193.N6', 'purchasing@gmail.com', 'purchasing', 'profile.jpg', NULL, '2025-06-12 13:22:15', '2025-06-12 13:22:15'),
(18, 'finance', 'finance@gmail.com', '$2y$12$m1/6C0hgpdTRUZJUEy2/le/hcaQDCWNH5omiSmSHimEmVHZJ0whom', 'finance@gmail.com', 'finance', 'profile.jpg', NULL, '2025-06-12 13:22:36', '2025-06-12 13:22:36'),
(27, 'sales2', 'sales2@gmail.com', '$2y$12$L5N/0DC2gGScpKnHdmSIVehtYnoFIc3wvsXPfRU7r/WCQN3ks.e8K', NULL, 'sales', 'profile.jpg', NULL, '2025-07-15 18:47:36', '2025-07-15 18:47:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tax_id` varchar(39) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `vendors`
--

INSERT INTO `vendors` (`id`, `name`, `email`, `phone`, `address`, `tax_id`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'PT Sukses Makmur', 'contact@suksesmakmur.co.id', '021-12345678', 'Jl. Merdeka No. 88, Jakarta Pusat', '01.234.567.8-901.000', 'active', '2025-06-06 16:44:34', '2025-06-06 16:44:34', NULL),
(2, 'PT. Euro asia teknik', 'euro@gmail.com12', '8123456789273', '1223', '123445', 'active', '2025-07-04 15:04:54', '2025-07-04 15:04:54', NULL),
(3, 'PT. Euro asia teknik13', 'euro12@gmail.com', '81234567892734', 'Jl. diklat pemda', '1234456', 'active', '2025-07-04 15:21:12', '2025-07-04 16:02:09', '2025-07-04 16:02:09'),
(4, 'PT. Euro asia teknik122', 'euro123@gmail.com', '81234567892731', '1213', '1234455', 'active', '2025-07-04 15:30:29', '2025-07-04 16:02:05', '2025-07-04 16:02:05'),
(5, 'PT. Euro asia teknik45', 'euro12@gmail.com12', '81234567892735', 'Jl. diklat pemda', '12.345.678.9-012.3413', 'active', '2025-07-04 15:42:23', '2025-07-04 16:02:02', '2025-07-04 16:02:02'),
(6, 'PT. Euro asia teknik56', 'euro13@gmail.com', '81234567892732', 'Jl. diklat pemda', '12.345.678.9-012.3411', 'active', '2025-07-04 15:53:50', '2025-07-04 16:01:58', '2025-07-04 16:01:58'),
(7, 'PT. Euro asia teknik90', 'euro@gmail.com', '8123456789273ass', 'Jl. diklat pemda', '12.345.678.9-012.349', 'active', '2025-07-04 15:58:41', '2025-07-04 16:01:37', '2025-07-04 16:01:37'),
(8, 'PT. Euro asia teknik901', 'euro12@gmail.com', '81234567892738', 'asdf', '12.345.678.9-012.349', 'active', '2025-07-04 16:06:25', '2025-07-04 16:06:25', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `delivery_orders`
--
ALTER TABLE `delivery_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `delivery_orders_do_number_unique` (`do_number`),
  ADD KEY `delivery_orders_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `delivery_orders_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inventory_logs_product_id_foreign` (`product_id`),
  ADD KEY `inventory_logs_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_delivery_order_id_foreign` (`delivery_order_id`),
  ADD KEY `invoices_customer_id_foreign` (`customer_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_payment_number_unique` (`payment_number`),
  ADD KEY `payments_invoice_id_foreign` (`invoice_id`),
  ADD KEY `payments_purchase_order_id_foreign` (`purchase_order_id`),
  ADD KEY `payments_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_code_unique` (`code`);

--
-- Indeks untuk tabel `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_orders_po_number_unique` (`po_number`),
  ADD KEY `purchase_orders_purchase_request_id_foreign` (`purchase_request_id`),
  ADD KEY `purchase_orders_vendor_id_foreign` (`vendor_id`),
  ADD KEY `purchase_orders_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `purchase_requests`
--
ALTER TABLE `purchase_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_requests_pr_number_unique` (`pr_number`),
  ADD KEY `purchase_requests_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `purchase_requests_user_id_foreign` (`user_id`),
  ADD KEY `purchase_requests_approver_id_foreign` (`approver_id`);

--
-- Indeks untuk tabel `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_orders_order_number_unique` (`order_number`),
  ADD KEY `sales_orders_customer_id_foreign` (`customer_id`),
  ADD KEY `sales_orders_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `sales_order_items`
--
ALTER TABLE `sales_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_order_items_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `sales_order_items_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `delivery_orders`
--
ALTER TABLE `delivery_orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `inventory_logs`
--
ALTER TABLE `inventory_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `purchase_requests`
--
ALTER TABLE `purchase_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `sales_orders`
--
ALTER TABLE `sales_orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT untuk tabel `sales_order_items`
--
ALTER TABLE `sales_order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `delivery_orders`
--
ALTER TABLE `delivery_orders`
  ADD CONSTRAINT `delivery_orders_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`),
  ADD CONSTRAINT `delivery_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD CONSTRAINT `inventory_logs_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `inventory_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `invoices_delivery_order_id_foreign` FOREIGN KEY (`delivery_order_id`) REFERENCES `delivery_orders` (`id`);

--
-- Ketidakleluasaan untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`),
  ADD CONSTRAINT `payments_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`),
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_purchase_request_id_foreign` FOREIGN KEY (`purchase_request_id`) REFERENCES `purchase_requests` (`id`),
  ADD CONSTRAINT `purchase_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `purchase_orders_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`);

--
-- Ketidakleluasaan untuk tabel `purchase_requests`
--
ALTER TABLE `purchase_requests`
  ADD CONSTRAINT `purchase_requests_approver_id_foreign` FOREIGN KEY (`approver_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `purchase_requests_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`),
  ADD CONSTRAINT `purchase_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD CONSTRAINT `sales_orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `sales_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `sales_order_items`
--
ALTER TABLE `sales_order_items`
  ADD CONSTRAINT `sales_order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `sales_order_items_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
