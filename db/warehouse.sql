-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 13, 2025 at 08:21 AM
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
-- Database: `warehouse`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `address`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Customer 1', 'customer1@example.com', '081234567890', 'Jl. Customer No. 1', 'active', '2025-05-30 18:23:59', '2025-05-30 18:23:59', NULL),
(2, 'Customer 2', 'customer2@example.com', '082345678901', 'Jl. Customer No. 2', 'active', '2025-05-30 18:23:59', '2025-05-30 18:23:59', NULL),
(3, 'juliansa', 'juliansa@gmail.com', '085156390652', 'juliansa', 'active', '2025-06-12 12:31:48', '2025-06-12 12:31:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `delivery_orders`
--

CREATE TABLE `delivery_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `do_number` varchar(255) NOT NULL,
  `sales_order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `delivery_date` date NOT NULL,
  `driver_name` varchar(255) NOT NULL,
  `vehicle_number` varchar(255) NOT NULL,
  `items` text NOT NULL,
  `status` enum('draft','processed','shipped','delivered','completed') NOT NULL DEFAULT 'draft',
  `warehouse_status` enum('pending','prepared','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `prepared_at` timestamp NULL DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_orders`
--

INSERT INTO `delivery_orders` (`id`, `do_number`, `sales_order_id`, `user_id`, `delivery_date`, `driver_name`, `vehicle_number`, `items`, `status`, `warehouse_status`, `created_at`, `updated_at`, `deleted_at`, `prepared_at`, `shipped_at`, `delivered_at`) VALUES
(1, 'DO-20250601-00001', 4, 1, '2025-06-01', 'Afdulah', 'BG21398', '[{\"product_id\":1,\"product_name\":\"Product 1\",\"quantity\":10,\"unit_price\":\"100000.00\"}]', 'shipped', 'prepared', '2025-05-31 18:43:25', '2025-06-01 09:11:49', NULL, '2025-06-01 09:11:49', NULL, NULL),
(3, 'DO-20250601-00002', 5, 1, '2025-06-01', 'Agusniawan', 'BG21399', '[{\"product_id\":3,\"product_name\":\"Product 3\",\"quantity\":10,\"unit_price\":\"200000.00\"}]', 'shipped', 'prepared', '2025-06-01 09:20:14', '2025-06-01 09:23:13', NULL, '2025-06-01 09:23:13', NULL, NULL),
(4, 'DO-20250602-00004', 6, 1, '2025-06-02', 'oke', 'BG21398', '[{\"product_id\":3,\"product_name\":\"Product 3\",\"quantity\":20,\"unit_price\":\"200000.00\"}]', 'delivered', 'delivered', '2025-06-02 05:07:19', '2025-06-11 12:10:54', NULL, '2025-06-02 05:07:52', NULL, '2025-06-11 12:10:54'),
(5, 'DO-20250606-00005', 7, 1, '2025-06-06', 'Ags', 'BG21398', '[{\"product_id\":1,\"product_name\":\"Product 1\",\"quantity\":1,\"unit_price\":\"100000.00\"}]', 'shipped', 'delivered', '2025-06-06 15:09:18', '2025-06-06 15:27:39', NULL, '2025-06-06 15:10:14', NULL, '2025-06-06 15:27:39'),
(6, 'DO-20250611-00006', 8, 1, '2025-06-11', 'Afdulah', 'BG21399', '[{\"product_id\":1,\"product_name\":\"Product 1\",\"quantity\":30,\"unit_price\":\"100000.00\"}]', 'shipped', 'delivered', '2025-06-11 12:12:03', '2025-06-11 12:12:28', NULL, '2025-06-11 12:12:16', NULL, '2025-06-11 12:12:28'),
(7, 'DO-20250612-00007', 12, 1, '2025-06-12', 'Afdulah', 'BG21398', '[{\"product_id\":2,\"product_name\":\"Product 2\",\"quantity\":20,\"unit_price\":\"150000.00\"}]', 'shipped', 'delivered', '2025-06-12 13:42:27', '2025-06-12 13:44:09', NULL, '2025-06-12 13:43:49', NULL, '2025-06-12 13:44:09');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_logs`
--

CREATE TABLE `inventory_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('in','out') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory_logs`
--

INSERT INTO `inventory_logs` (`id`, `product_id`, `user_id`, `type`, `quantity`, `reference_type`, `reference_id`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'out', 10, 'delivery_order', 1, 'Pengiriman DO-20250601-00001', '2025-06-01 09:11:49', '2025-06-01 09:11:49'),
(2, 3, 1, 'out', 10, 'delivery_order', 3, 'Pengiriman DO-20250601-00002', '2025-06-01 09:23:13', '2025-06-01 09:23:13'),
(3, 3, 1, 'out', 20, 'delivery_order', 4, 'Pengiriman DO-20250602-00004', '2025-06-02 05:07:52', '2025-06-02 05:07:52'),
(4, 1, 1, 'out', 1, 'delivery_order', 5, 'Pengiriman DO-20250606-00005', '2025-06-06 15:10:14', '2025-06-06 15:10:14'),
(5, 2, 1, 'in', 20, 'purchase_request', 3, 'Barang masuk dari Purchase Request #3', '2025-06-06 17:02:57', '2025-06-06 17:02:57'),
(6, 1, 1, 'out', 30, 'delivery_order', 6, 'Pengiriman DO-20250611-00006', '2025-06-11 12:12:16', '2025-06-11 12:12:16'),
(7, 2, 1, 'out', 20, 'delivery_order', 7, 'Pengiriman DO-20250612-00007', '2025-06-12 13:43:49', '2025-06-12 13:43:49'),
(8, 2, 1, 'in', 10, 'purchase_request', 6, 'Barang masuk dari Purchase Request #6', '2025-06-12 13:54:22', '2025-06-12 13:54:22');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `delivery_order_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_date` date NOT NULL,
  `due_date` date NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `tax_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(15,2) NOT NULL,
  `status` enum('draft','sent','paid','overdue','cancelled') NOT NULL DEFAULT 'draft',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `delivery_order_id`, `customer_id`, `invoice_date`, `due_date`, `total_amount`, `tax_amount`, `grand_total`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'INV-20250602-00001', 4, 2, '2025-06-02', '2025-07-02', 4000000.00, 0.00, 4000000.00, 'sent', NULL, '2025-06-02 06:15:07', '2025-06-02 06:15:07', NULL),
(2, 'INV-20250606-00002', 5, 1, '2025-06-06', '2025-07-06', 100000.00, 0.00, 100000.00, 'sent', NULL, '2025-06-06 15:44:52', '2025-06-06 15:44:52', NULL),
(3, 'INV-20250606-00003', 5, 1, '2025-06-06', '2025-07-06', 100000.00, 0.00, 100000.00, 'sent', NULL, '2025-06-06 15:46:17', '2025-06-06 15:46:17', NULL),
(4, 'INV-20250606-00004', 5, 1, '2025-06-06', '2025-07-06', 100000.00, 0.00, 100000.00, 'sent', NULL, '2025-06-06 15:47:14', '2025-06-06 15:47:14', NULL),
(5, 'INV-20250606-00005', 5, 1, '2025-06-06', '2025-07-06', 100000.00, 0.00, 100000.00, 'sent', NULL, '2025-06-06 15:48:13', '2025-06-06 15:48:13', NULL),
(6, 'INV-20250606-00006', 5, 1, '2025-06-06', '2025-07-06', 100000.00, 0.00, 100000.00, 'sent', 'ok', '2025-06-06 15:49:00', '2025-06-06 15:49:00', NULL),
(7, 'INV-20250606-00007', 5, 1, '2025-06-06', '2025-07-06', 100000.00, 0.00, 100000.00, 'sent', 'ok', '2025-06-06 15:49:48', '2025-06-06 15:49:48', NULL),
(8, 'INV-20250606-00008', 5, 1, '2025-06-06', '2025-07-06', 100000.00, 0.00, 100000.00, 'sent', 'ok', '2025-06-06 15:50:05', '2025-06-06 15:50:05', NULL),
(9, 'INV-20250606-00009', 5, 1, '2025-06-06', '2025-07-06', 100000.00, 0.00, 100000.00, 'sent', 'ok', '2025-06-06 15:52:28', '2025-06-06 15:52:28', NULL),
(10, 'INV-20250612-00010', 7, 3, '2025-06-12', '2025-07-12', 3000000.00, 0.00, 3000000.00, 'sent', 'oke', '2025-06-12 13:45:23', '2025-06-12 13:45:23', NULL);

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_number` varchar(255) NOT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `purchase_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` enum('receivable','payable') NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_date` date NOT NULL,
  `method` enum('transfer','cash','cheque','credit_card') NOT NULL,
  `reference_number` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `unit` varchar(255) NOT NULL DEFAULT 'pcs',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `code`, `name`, `description`, `price`, `stock`, `unit`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'P001', 'Product 1', NULL, 100000.00, -30, 'pcs', 'active', '2025-05-30 18:23:59', '2025-06-11 12:12:16', NULL),
(2, 'P002', 'Product 2', NULL, 150000.00, 20, 'pcs', 'active', '2025-05-30 18:23:59', '2025-06-12 13:54:22', NULL),
(3, 'P003', 'Product 3', NULL, 200000.00, -20, 'pcs', 'active', '2025-05-30 18:23:59', '2025-06-02 05:07:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `po_number` varchar(255) NOT NULL,
  `purchase_request_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_date` date NOT NULL,
  `expected_delivery_date` date NOT NULL,
  `items` text NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `status` enum('draft','ordered','delivered','cancelled') NOT NULL DEFAULT 'draft',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `po_number`, `purchase_request_id`, `vendor_id`, `user_id`, `order_date`, `expected_delivery_date`, `items`, `total_amount`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'PO-20250606-00001', 5, 1, 1, '2025-06-06', '2025-06-06', '[{\"product_id\":\"1\",\"quantity\":\"12\",\"unit_price\":\"100000\"}]', 1200000.00, 'delivered', 'oke', '2025-06-06 16:45:47', '2025-06-06 17:02:47', NULL),
(2, 'PO-20250612-00002', 6, 1, 1, '2025-06-12', '2025-06-12', '[{\"product_id\":\"2\",\"quantity\":\"10\",\"unit_price\":\"150000\"}]', 1500000.00, 'ordered', 'oke', '2025-06-12 13:53:18', '2025-06-12 13:53:18', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_requests`
--

CREATE TABLE `purchase_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pr_number` varchar(255) NOT NULL,
  `sales_order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `items` text NOT NULL,
  `status` enum('draft','submitted','approved','rejected','processed') NOT NULL DEFAULT 'draft',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `approver_id` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approval_notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_requests`
--

INSERT INTO `purchase_requests` (`id`, `pr_number`, `sales_order_id`, `user_id`, `items`, `status`, `notes`, `created_at`, `updated_at`, `deleted_at`, `approver_id`, `approved_at`, `approval_notes`) VALUES
(1, 'PR-20250601-00001', 3, 1, '[{\"product_id\":2,\"product_name\":\"Product 2\",\"quantity\":20,\"unit_price\":\"150000.00\"}]', 'approved', 'Stock Oke', '2025-05-31 18:37:00', '2025-06-02 04:59:35', NULL, 1, '2025-06-02 04:59:35', 'ok'),
(2, 'PR-20250601-00002', 3, 1, '[{\"product_id\":2,\"product_name\":\"Product 2\",\"quantity\":20,\"unit_price\":\"150000.00\"}]', 'approved', 'Stock Oke', '2025-05-31 18:38:57', '2025-06-02 03:51:59', NULL, 1, '2025-06-02 03:51:59', 'GG'),
(3, 'PR-20250601-00003', 3, 1, '[{\"product_id\":2,\"product_name\":\"Product 2\",\"quantity\":20,\"unit_price\":\"150000.00\"}]', 'processed', 'Stock Oke', '2025-05-31 18:39:20', '2025-06-06 17:02:57', NULL, NULL, NULL, NULL),
(4, 'PR-20250601-00004', 6, 1, '[{\"product_id\":3,\"product_name\":\"Product 3\",\"quantity\":20,\"unit_price\":\"200000.00\"}]', 'processed', 'Kurang 20 Stock', '2025-06-01 09:24:05', '2025-06-01 09:40:21', NULL, NULL, NULL, NULL),
(5, 'PR-20250606-00005', 8, 1, '[{\"product_id\":1,\"product_name\":\"Product 1\",\"quantity\":12,\"unit_price\":\"100000.00\"}]', 'processed', 'Membutuhkan stock 12 untuk Product 1', '2025-06-06 16:38:51', '2025-06-06 16:54:40', NULL, 1, '2025-06-06 16:42:10', 'Baik di acc'),
(6, 'PR-20250612-00006', 13, 1, '[{\"product_id\":2,\"product_name\":\"Product 2\",\"quantity\":10,\"unit_price\":\"150000.00\"}]', 'processed', 'Stock kurang 10 di butuhkan total 20 barang', '2025-06-12 13:48:57', '2025-06-12 13:54:22', NULL, 1, '2025-06-12 13:50:04', 'ACC');

-- --------------------------------------------------------

--
-- Table structure for table `sales_orders`
--

CREATE TABLE `sales_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_date` date NOT NULL,
  `delivery_date` date DEFAULT NULL,
  `status` enum('draft','submitted','processing','shipped','delivered','cancelled','waiting_for_stock','completed') NOT NULL DEFAULT 'draft',
  `notes` text DEFAULT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales_orders`
--

INSERT INTO `sales_orders` (`id`, `order_number`, `customer_id`, `user_id`, `order_date`, `delivery_date`, `status`, `notes`, `total_amount`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'SO-20250531-00001', 1, 1, '2025-05-31', '2025-05-31', 'submitted', 'oke', 0.00, '2025-05-30 18:26:09', '2025-06-02 05:05:56', NULL),
(2, 'SO-20250531-00002', 1, 1, '2025-05-31', '2025-05-31', 'cancelled', 'oke', 0.00, '2025-05-30 18:28:24', '2025-05-31 18:10:13', NULL),
(3, 'SO-20250531-00003', 1, 1, '2025-05-31', '2025-05-31', 'submitted', 'oke', 12000000.00, '2025-05-30 18:29:49', '2025-06-06 17:02:58', NULL),
(4, 'SO-20250601-00004', 2, 1, '2025-06-01', '2025-06-03', 'shipped', 'oke', 1000000.00, '2025-05-31 18:42:44', '2025-05-31 18:58:05', NULL),
(5, 'SO-20250601-00005', 1, 1, '2025-06-01', '2025-06-02', 'shipped', 'oke', 2000000.00, '2025-06-01 09:19:45', '2025-06-01 09:22:52', NULL),
(6, 'SO-20250601-00006', 2, 1, '2025-06-01', '2025-06-01', 'delivered', 'oke', 4000000.00, '2025-06-01 09:23:44', '2025-06-02 05:59:42', NULL),
(7, 'SO-20250606-00007', 1, 1, '2025-06-06', '2025-06-07', 'completed', 'tes', 100000.00, '2025-06-06 15:05:31', '2025-06-06 15:52:28', NULL),
(8, 'SO-20250606-00008', 1, 1, '2025-06-06', '2025-06-07', 'shipped', 'cek', 3000000.00, '2025-06-06 16:38:17', '2025-06-11 12:12:06', NULL),
(10, 'SO-20250612-00010', 3, 13, '2025-06-12', '2025-06-12', 'submitted', 'sales order test', 2650000.00, '2025-06-12 13:28:54', '2025-06-12 13:29:02', NULL),
(11, 'SO-20250612-00011', 1, 13, '2025-06-12', '2025-06-12', 'draft', 'oke', 100000.00, '2025-06-12 13:33:22', '2025-06-12 13:33:22', NULL),
(12, 'SO-20250612-00012', 3, 1, '2025-06-12', '2025-06-12', 'completed', 'Testing', 3000000.00, '2025-06-12 13:40:13', '2025-06-12 13:45:23', NULL),
(13, 'SO-20250612-00013', 3, 1, '2025-06-12', '2025-06-12', 'submitted', 'stock kurang', 3000000.00, '2025-06-12 13:47:42', '2025-06-12 13:54:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales_order_items`
--

CREATE TABLE `sales_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales_order_items`
--

INSERT INTO `sales_order_items` (`id`, `sales_order_id`, `product_id`, `quantity`, `unit_price`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 30, 150000.00, 4500000.00, '2025-05-30 18:29:49', '2025-05-30 18:29:49'),
(2, 3, 2, 50, 150000.00, 7500000.00, '2025-05-30 18:29:49', '2025-05-30 18:29:49'),
(3, 4, 1, 10, 100000.00, 1000000.00, '2025-05-31 18:42:44', '2025-05-31 18:42:44'),
(4, 5, 3, 10, 200000.00, 2000000.00, '2025-06-01 09:19:45', '2025-06-01 09:19:45'),
(5, 6, 3, 20, 200000.00, 4000000.00, '2025-06-01 09:23:44', '2025-06-01 09:23:44'),
(6, 7, 1, 1, 100000.00, 100000.00, '2025-06-06 15:05:31', '2025-06-06 15:05:31'),
(7, 8, 1, 30, 100000.00, 3000000.00, '2025-06-06 16:38:17', '2025-06-06 16:38:17'),
(10, 10, 1, 16, 100000.00, 1600000.00, '2025-06-12 13:28:54', '2025-06-12 13:28:54'),
(11, 10, 2, 7, 150000.00, 1050000.00, '2025-06-12 13:28:54', '2025-06-12 13:28:54'),
(12, 11, 1, 1, 100000.00, 100000.00, '2025-06-12 13:33:22', '2025-06-12 13:33:22'),
(13, 12, 2, 20, 150000.00, 3000000.00, '2025-06-12 13:40:13', '2025-06-12 13:40:13'),
(14, 13, 2, 20, 150000.00, 3000000.00, '2025-06-12 13:47:42', '2025-06-12 13:47:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','sales','marketing','gudang','manager','purchasing','finance') NOT NULL,
  `foto` varchar(255) NOT NULL DEFAULT 'profile.jpg',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `address`, `role`, `foto`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Nama Admin', 'admin@gmail.com', '$2y$12$YjqKkuhXWw0neAPQ0PmaxOWp/anbrUzYABHPUNO.hvIf.GVoyK0be', 'Jr. Baiduri No. 932, Parepare 99722, Maluku', 'admin', 'profile.jpg', NULL, '2025-05-30 18:23:59', '2025-05-30 18:23:59'),
(13, 'sales', 'sales@gmail.com', '$2y$12$dkAzyJWy4flqUw7Vu7mtkeazQ2XzrbioO51ME3P9e9ix.wd9Cx7yi', 'sales@gmail.com', 'sales', 'profile.jpg', NULL, '2025-06-06 12:24:45', '2025-06-06 12:24:45'),
(14, 'marketing', 'marketing@gmail.com', '$2y$12$BR6ST9EDyjj7dxDI2WUQl.eGsUfoUpWiPBmjAhAe2CtTfmJnc.AjS', 'marketing@gmail.com', 'marketing', 'profile.jpg', NULL, '2025-06-12 13:21:03', '2025-06-12 13:21:03'),
(15, 'gudang', 'gudang@gmail.com', '$2y$12$9l3O9HRHQNtVjUaj.XZXeeJ76iZZsKSI6P7vlzViuU4AcKwOthjvi', 'gudang@gmail.com', 'gudang', 'profile.jpg', NULL, '2025-06-12 13:21:30', '2025-06-12 13:21:30'),
(16, 'manager', 'manager@gmail.com', '$2y$12$ia2cA8c/XyYEyb5YxFwCz.f9FSg09W0sc15koHcQyngUsr/EMcTha', 'manager@gmail.com', 'manager', 'profile.jpg', NULL, '2025-06-12 13:21:52', '2025-06-12 13:21:52'),
(17, 'purchasing', 'purchasing@gmail.com', '$2y$12$Ftvam/1mOc9KLe8GPwSXWewxtk.6.Vpw1oOObpMwrY49bJT193.N6', 'purchasing@gmail.com', 'purchasing', 'profile.jpg', NULL, '2025-06-12 13:22:15', '2025-06-12 13:22:15'),
(18, 'finance', 'finance@gmail.com', '$2y$12$m1/6C0hgpdTRUZJUEy2/le/hcaQDCWNH5omiSmSHimEmVHZJ0whom', 'finance@gmail.com', 'finance', 'profile.jpg', NULL, '2025-06-12 13:22:36', '2025-06-12 13:22:36');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `tax_id` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `name`, `email`, `phone`, `address`, `tax_id`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'PT Sukses Makmur', 'contact@suksesmakmur.co.id', '021-12345678', 'Jl. Merdeka No. 88, Jakarta Pusat', '01.234.567.8-901.000', 'active', '2025-06-06 16:44:34', '2025-06-06 16:44:34', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `delivery_orders`
--
ALTER TABLE `delivery_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `delivery_orders_do_number_unique` (`do_number`),
  ADD KEY `delivery_orders_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `delivery_orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inventory_logs_product_id_foreign` (`product_id`),
  ADD KEY `inventory_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_delivery_order_id_foreign` (`delivery_order_id`),
  ADD KEY `invoices_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_payment_number_unique` (`payment_number`),
  ADD KEY `payments_invoice_id_foreign` (`invoice_id`),
  ADD KEY `payments_purchase_order_id_foreign` (`purchase_order_id`),
  ADD KEY `payments_user_id_foreign` (`user_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_code_unique` (`code`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_orders_po_number_unique` (`po_number`),
  ADD KEY `purchase_orders_purchase_request_id_foreign` (`purchase_request_id`),
  ADD KEY `purchase_orders_vendor_id_foreign` (`vendor_id`),
  ADD KEY `purchase_orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `purchase_requests`
--
ALTER TABLE `purchase_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_requests_pr_number_unique` (`pr_number`),
  ADD KEY `purchase_requests_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `purchase_requests_user_id_foreign` (`user_id`),
  ADD KEY `purchase_requests_approver_id_foreign` (`approver_id`);

--
-- Indexes for table `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_orders_order_number_unique` (`order_number`),
  ADD KEY `sales_orders_customer_id_foreign` (`customer_id`),
  ADD KEY `sales_orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_order_items_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `sales_order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `delivery_orders`
--
ALTER TABLE `delivery_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `purchase_requests`
--
ALTER TABLE `purchase_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sales_orders`
--
ALTER TABLE `sales_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `delivery_orders`
--
ALTER TABLE `delivery_orders`
  ADD CONSTRAINT `delivery_orders_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`),
  ADD CONSTRAINT `delivery_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD CONSTRAINT `inventory_logs_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `inventory_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `invoices_delivery_order_id_foreign` FOREIGN KEY (`delivery_order_id`) REFERENCES `delivery_orders` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`),
  ADD CONSTRAINT `payments_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`),
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_purchase_request_id_foreign` FOREIGN KEY (`purchase_request_id`) REFERENCES `purchase_requests` (`id`),
  ADD CONSTRAINT `purchase_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `purchase_orders_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`);

--
-- Constraints for table `purchase_requests`
--
ALTER TABLE `purchase_requests`
  ADD CONSTRAINT `purchase_requests_approver_id_foreign` FOREIGN KEY (`approver_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `purchase_requests_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`),
  ADD CONSTRAINT `purchase_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD CONSTRAINT `sales_orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `sales_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  ADD CONSTRAINT `sales_order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `sales_order_items_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
