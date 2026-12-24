-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 05:59 AM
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
-- Database: `clothify`
--

-- --------------------------------------------------------

--
-- Table structure for table `bom_items`
--

CREATE TABLE `bom_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `quantity_per_unit` decimal(14,4) NOT NULL,
  `wastage_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bom_items`
--

INSERT INTO `bom_items` (`id`, `product_variant_id`, `material_id`, `quantity_per_unit`, `wastage_percent`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 1250.0000, 3.00, '2026-11-23 00:35:29', '2026-11-23 00:35:29'),
(2, 4, 3, 1450.0000, 3.00, '2026-11-23 00:35:49', '2026-11-23 00:35:49'),
(3, 2, 1, 1420.0000, 3.00, '2026-11-23 00:36:13', '2026-11-23 00:36:13'),
(4, 2, 3, 554.0000, 3.00, '2026-11-23 04:31:27', '2026-11-23 04:31:27'),
(5, 4, 2, 3.0000, 2.00, '2026-11-25 00:06:11', '2026-11-25 00:06:11'),
(6, 2, 4, 2.0000, 3.00, '2026-11-25 22:32:07', '2026-11-25 22:32:07'),
(7, 3, 2, 500.0000, 20.00, '2026-11-27 22:33:46', '2026-11-27 22:33:46'),
(8, 3, 6, 10.0000, 5.00, '2026-11-27 22:33:46', '2026-11-27 22:33:46'),
(9, 6, 2, 6.0000, 1.00, '2026-11-30 00:32:40', '2026-11-30 00:32:40'),
(10, 6, 9, 7.0000, 2.00, '2026-11-30 00:32:40', '2026-11-30 00:32:40'),
(11, 6, 3, 6.0000, 0.00, '2026-11-30 00:32:40', '2026-11-30 00:32:40'),
(12, 6, 1, 3.0000, 0.00, '2026-11-30 00:32:40', '2026-11-30 00:32:40'),
(13, 6, 4, 2.0000, 0.00, '2026-11-30 00:32:40', '2026-11-30 00:32:40');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category_code` varchar(255) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_type` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_code` varchar(30) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `customer_type` varchar(20) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `buyer_reference` varchar(100) DEFAULT NULL,
  `credit_limit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `customer_code`, `customer_name`, `customer_type`, `contact_person`, `phone`, `email`, `address`, `buyer_reference`, `credit_limit`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '01', 'Muhammad Murshi', 'retail', '45354', '+6483215645', 'Murshi@gmail.com', 'fatehabad,hatahazari', 'adfs', 8.00, 'active', '2026-11-28 01:14:23', '2026-11-28 01:14:23', NULL),
(2, '04', 'Khalid Saifullah', 'corporete', NULL, '+88965457812', 'saif@yahoo.com', 'Nordha,Dhaka', 'jabi', 300000.00, 'active', '2026-11-29 22:37:04', '2026-11-29 22:37:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_stocks`
--

CREATE TABLE `inventory_stocks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` decimal(14,3) NOT NULL DEFAULT 0.000,
  `reserved_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `item_key` varchar(30) GENERATED ALWAYS AS (if(`material_id` is not null,concat('M-',`material_id`),concat('V-',`product_variant_id`))) STORED
) ;

--
-- Dumping data for table `inventory_stocks`
--

INSERT INTO `inventory_stocks` (`id`, `warehouse_id`, `material_id`, `product_variant_id`, `quantity`, `reserved_qty`, `updated_at`) VALUES
(1, 1, 3, NULL, 20000.000, 1500.000, '2026-11-24 06:11:53'),
(2, 2, 2, NULL, 2500.000, 500.000, '2026-11-23 07:09:46'),
(3, 3, 3, NULL, 1000.000, 500.000, '2026-11-24 06:10:26'),
(4, 4, 1, NULL, 7000.000, 800.000, '2026-12-20 04:35:13'),
(5, 1, 2, NULL, 6000.000, 3500.000, '2026-11-24 06:14:41'),
(6, 4, 3, NULL, 2500.000, 900.000, '2026-11-24 07:04:59'),
(7, 3, 6, NULL, 90000.000, 2500.000, '2026-12-03 06:47:23'),
(8, 4, NULL, 6, 6500.000, 1300.000, '2026-12-09 03:20:34'),
(9, 1, NULL, 4, 4200.000, 700.000, '2026-12-09 03:21:43'),
(10, 2, 6, NULL, 6400.000, 700.000, '2026-12-20 04:36:01'),
(11, 2, 9, NULL, 6400.000, 700.000, '2026-12-20 04:36:09');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `material_code` varchar(30) NOT NULL,
  `material_name` varchar(150) NOT NULL,
  `sales_order_number` varchar(30) DEFAULT NULL,
  `category` varchar(30) NOT NULL COMMENT 'fabric/thread/label/packaging/dye/other',
  `unit` varchar(20) NOT NULL COMMENT 'kg/meter/pcs/cone',
  `unit_cost` decimal(18,2) NOT NULL,
  `reorder_level` decimal(14,2) NOT NULL DEFAULT 0.00,
  `safety_stock` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `supplier_id`, `material_code`, `material_name`, `sales_order_number`, `category`, `unit`, `unit_cost`, `reorder_level`, `safety_stock`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, '002', 'label', NULL, 'fabric', 'kg', 21.00, 22.00, 25.00, 'active', '2026-11-22 00:24:16', '2026-11-23 00:28:26', NULL),
(2, 2, '003', 'thred', NULL, 'thread', 'kg', 7.00, 7.00, 200.00, 'active', '2026-11-23 00:29:38', '2026-11-23 00:29:38', NULL),
(3, 1, '004', 'button', NULL, 'label', 'pcs', 3.50, 8.00, 500.00, 'active', '2026-11-23 00:30:56', '2026-11-23 00:30:56', NULL),
(4, 2, '005', 'Poly', NULL, 'packaging', 'pcs', 0.60, 5000.00, 2000.00, 'active', '2026-11-24 22:36:49', '2026-11-24 22:36:49', NULL),
(5, 2, '06', 'lilon', NULL, 'thread', 'cone', 2.50, 500.00, 300.00, 'active', '2026-11-26 00:43:40', '2026-11-26 00:43:40', NULL),
(6, 1, '07', 'silk febric', NULL, 'fabric', 'meter', 190.00, 1200.00, 2000.00, 'active', '2026-11-26 00:46:34', '2026-11-26 00:46:34', NULL),
(7, 2, '08', 'Febric cotton', NULL, 'fabric', 'meter', 130.00, 1400.00, 1500.00, 'inactive', '2026-11-26 00:47:33', '2026-11-26 00:47:33', NULL),
(8, 2, '05', 'thred', NULL, 'fabric', 'cone', 2.50, 1200.00, 500.00, 'active', '2026-11-27 22:06:42', '2026-11-27 22:06:42', NULL),
(9, 1, '09', 'GSM combed cotton', NULL, 'fabric', 'meter', 73.00, 3000.00, 1200.00, 'active', '2026-11-29 22:49:34', '2026-11-29 22:49:34', NULL);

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
(4, '2026_11_14_063925_create_permission_tables', 1),
(5, '2026_11_16_035050_add_role_to_users_table', 1),
(6, '2026_11_16_045932_create_posts_table', 1),
(7, '2026_11_17_000000_create_warehouses_table', 1),
(8, '2026_11_17_005407_create_suppliers_table', 1),
(9, '2026_11_17_010100_create_materials_table', 1),
(10, '2026_11_17_040940_create_products_table', 1),
(11, '2026_11_17_051425_create_categories_table', 1),
(12, '2026_11_18_122437_create_product_variants_table', 1),
(13, '2026_11_20_103324_create_bom_items_table', 1),
(14, '2026_11_20_144753_create_inventory_stocks_table', 1),
(15, '2026_11_20_153705_create_stock_movements_table', 1),
(16, '2026_11_21_042404_create_purchase_orders_table', 1),
(17, '2026_11_21_105543_create_purchase_order_items_table', 1),
(18, '2026_11_21_151946_create_production_orders_table', 1),
(19, '2026_11_22_035522_create_production_order_materials_table', 2),
(20, '2026_11_23_063722_create_customers_table', 3),
(21, '2026_11_25_064219_create_quality_inspections_table', 4),
(22, '2026_11_27_125346_create_sale_orders_table', 5),
(23, '2026_11_27_153115_add_sales_order_number_to_materials_table', 5),
(24, '2026_11_28_045439_add_so_no_to_purchase_orders_table', 6),
(25, '2026_11_28_062104_create_sale_order_items_table', 7),
(26, '2026_11_28_071251_normalize_buyer_reference_column_on_customers_table', 8),
(27, '2026_11_29_032829_create_shipments_table', 9),
(28, '2026_11_29_062729_create_shipment_items_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(2, 'App\\Models\\User', 1);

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
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `production_orders`
--

CREATE TABLE `production_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `production_no` varchar(30) NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED NOT NULL,
  `source_warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `planned_qty` int(11) NOT NULL,
  `produced_qty` int(11) NOT NULL DEFAULT 0,
  `wastage_qty` int(11) NOT NULL DEFAULT 0,
  `start_date` date NOT NULL,
  `due_date` date NOT NULL,
  `completed_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'planned',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_orders`
--

INSERT INTO `production_orders` (`id`, `production_no`, `product_variant_id`, `source_warehouse_id`, `planned_qty`, `produced_qty`, `wastage_qty`, `start_date`, `due_date`, `completed_date`, `status`, `created_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'PRD-202611-0001', 2, 2, 1200, 0, 0, '2025-05-08', '2026-05-09', NULL, 'in_progress', 1, 'jkld', '2026-11-24 22:13:40', '2026-11-24 22:13:40'),
(2, 'PRD-202611-0002', 5, 3, 700, 0, 0, '2025-05-08', '2026-06-09', NULL, 'in_progress', 1, 'asfdgakm', '2026-11-25 00:19:31', '2026-12-02 23:53:58'),
(3, 'PRD-202611-0003', 3, 1, 4000, 0, 0, '2026-05-08', '2026-06-11', NULL, 'planned', 1, 'fdsafds', '2026-11-25 00:34:18', '2026-11-25 00:34:18'),
(4, 'PRD-202612-0001', 3, 4, 4800, 0, 0, '2006-11-06', '2026-11-08', NULL, 'completed', 1, NULL, '2026-12-03 01:05:45', '2026-12-03 01:05:45'),
(5, 'PRD-202612-0002', 2, 1, 4600, 0, 0, '2026-06-07', '2026-12-08', NULL, 'planned', 1, 'kkkkkmmmm', '2026-12-20 00:00:35', '2026-12-20 00:00:35');

-- --------------------------------------------------------

--
-- Table structure for table `production_order_materials`
--

CREATE TABLE `production_order_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `production_order_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `planned_qty` decimal(12,3) NOT NULL DEFAULT 0.000,
  `issued_qty` decimal(12,3) NOT NULL DEFAULT 0.000,
  `used_qty` decimal(12,3) NOT NULL DEFAULT 0.000,
  `return_qty` decimal(12,3) NOT NULL DEFAULT 0.000,
  `wastage_qty` decimal(12,3) NOT NULL DEFAULT 0.000,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_order_materials`
--

INSERT INTO `production_order_materials` (`id`, `production_order_id`, `material_id`, `planned_qty`, `issued_qty`, `used_qty`, `return_qty`, `wastage_qty`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 5000.000, 3000.000, 2000.000, 0.000, 60.000, '2026-11-25 00:35:32', '2026-11-25 00:35:32'),
(2, 2, 4, 3000.000, 2000.000, 1000.000, 0.000, 2000.000, '2026-11-25 00:37:25', '2026-11-25 00:37:25'),
(3, 2, 2, 500.000, 300.000, 200.000, 50.000, 10.000, '2026-11-25 00:39:01', '2026-11-25 00:39:01');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_code` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `febric_type` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_code`, `product_name`, `category`, `febric_type`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '001', 'Blue-t-shirt', 'bottoms', 'silk', 'dfsa', 'active', '2026-11-22 00:41:52', '2026-11-23 00:32:22', NULL),
(2, '55', 'thread', 'tops', 'polyester', 'dfsf', 'active', '2026-11-22 00:46:01', '2026-11-23 00:19:00', '2026-11-23 00:19:00'),
(3, '002', 'black T-shirt', 'accessories', 'other', 't-shirt lavel', 'active', '2026-11-23 00:19:33', '2026-11-23 00:33:15', NULL),
(4, '003', 'Yellow t-shirt', 'dresses', 'silk', 'Silk febric for t-shirt', 'active', '2026-11-23 00:21:17', '2026-11-23 00:32:51', NULL),
(5, 'M.G-RN0203', 'White-T-shirt', 'dresses', 'cotton', NULL, 'active', '2026-11-29 22:50:57', '2026-11-29 22:51:37', NULL),
(6, 'M.G-RN0204', 'thread', 'dresses', 'polyester', 'gdfdahg', 'active', '2026-12-08 21:18:45', '2026-12-08 21:18:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(40) NOT NULL,
  `size` varchar(10) NOT NULL,
  `color` varchar(30) NOT NULL,
  `cost_price` decimal(18,2) NOT NULL,
  `selling_price` decimal(18,2) NOT NULL,
  `reorder_level` int(11) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `sku`, `size`, `color`, `cost_price`, `selling_price`, `reorder_level`, `status`, `created_at`, `updated_at`) VALUES
(2, 3, 'TSH-RED-M', 'M', 'RED', 330.00, 570.00, 800, 'active', '2026-11-23 00:23:53', '2026-11-29 23:58:06'),
(3, 4, 'TSH-BLU-M', 'XL', 'Blue', 390.00, 760.00, 900, 'active', '2026-11-23 00:25:51', '2026-11-29 23:57:51'),
(4, 3, 'TSH-BLCK-M', 'XL', 'Black', 385.00, 860.00, 800, 'active', '2026-11-23 00:34:26', '2026-11-29 23:57:31'),
(5, 1, 'TNB-Blue-084', 'XXL', 'Blue', 370.00, 580.00, 2000, 'active', '2026-11-29 23:03:15', '2026-11-29 23:03:15'),
(6, 4, 'TSH-Yellow-XL', 'XL', 'Yellow', 375.00, 570.00, 1500, 'active', '2026-11-29 23:05:27', '2026-11-29 23:05:27');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `po_no` varchar(30) NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `order_date` date NOT NULL,
  `expected_date` date NOT NULL,
  `received_date` date DEFAULT NULL,
  `subtotal` decimal(18,2) NOT NULL,
  `tax_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(18,2) NOT NULL,
  `paid_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `payment_status` varchar(20) NOT NULL DEFAULT 'unpaid',
  `status` varchar(25) NOT NULL DEFAULT 'draft',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `po_no`, `supplier_id`, `warehouse_id`, `order_date`, `expected_date`, `received_date`, `subtotal`, `tax_amount`, `total_amount`, `paid_amount`, `payment_status`, `status`, `approved_by`, `created_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, '001', 2, 2, '2026-11-23', '2026-12-09', '2026-12-06', 600000.00, 50000.00, 650000.00, 250000.00, 'partial', 'received', NULL, 1, NULL, '2026-11-23 03:58:20', '2026-11-23 03:58:20'),
(2, '002', 1, 2, '2026-10-06', '2026-11-04', '2026-10-29', 8000000.00, 65000.00, 8065000.00, 5000000.00, 'partial', 'partial_received', NULL, 1, 'pmp', '2026-11-23 04:00:06', '2026-11-23 04:00:06'),
(3, '03', 1, 1, '2026-11-28', '2026-12-22', NULL, 50000000.00, 50000.00, 50050000.00, 3000000.00, 'partial', 'partial_received', NULL, 1, NULL, '2026-11-27 22:44:36', '2026-11-27 22:44:36');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_items`
--

CREATE TABLE `purchase_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_order_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `ordered_qty` decimal(14,3) NOT NULL,
  `received_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `accepted_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `rejected_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `unit_price` decimal(18,2) NOT NULL,
  `line_total` decimal(18,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_order_items`
--

INSERT INTO `purchase_order_items` (`id`, `purchase_order_id`, `material_id`, `ordered_qty`, `received_qty`, `accepted_qty`, `rejected_qty`, `unit_price`, `line_total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 500.000, 0.000, 0.000, 0.000, 500.00, 250000.00, '2026-11-23 04:34:00', '2026-11-23 04:34:00'),
(2, 2, 2, 9000.000, 0.000, 0.000, 0.000, 1.50, 13500.00, '2026-11-25 00:24:29', '2026-11-25 00:24:29'),
(3, 1, 9, 2500.000, 0.000, 0.000, 0.000, 65.00, 162500.00, '2026-11-30 00:11:11', '2026-11-30 00:11:11'),
(4, 3, 6, 2000.000, 0.000, 0.000, 0.000, 33.50, 67000.00, '2026-11-30 00:15:10', '2026-11-30 00:15:10');

-- --------------------------------------------------------

--
-- Table structure for table `quality_inspections`
--

CREATE TABLE `quality_inspections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inspection_no` varchar(30) NOT NULL,
  `inspection_type` enum('incoming_material','in_process','final_product') NOT NULL,
  `purchase_order_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `production_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `material_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `inspected_qty` decimal(14,3) NOT NULL,
  `passed_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `rejected_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `rework_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `defect_details` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `inspected_by` bigint(20) UNSIGNED NOT NULL,
  `inspection_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quality_inspections`
--

INSERT INTO `quality_inspections` (`id`, `inspection_no`, `inspection_type`, `purchase_order_item_id`, `production_order_id`, `material_id`, `product_variant_id`, `inspected_qty`, `passed_qty`, `rejected_qty`, `rework_qty`, `defect_details`, `remarks`, `inspected_by`, `inspection_date`, `created_at`, `updated_at`) VALUES
(1, '001', 'in_process', NULL, 2, NULL, 2, 6000.000, 5600.000, 200.000, 200.000, 'skipped stitch 200, and also rework 200 products', '5600 product successfully passed by quality inspection', 2, '2026-11-12', '2026-11-25 21:23:45', '2026-11-25 21:23:45');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'user', 'web', '2026-11-21 22:52:06', '2026-11-21 22:52:06'),
(2, 'admin', 'web', '2026-11-21 23:06:49', '2026-11-21 23:06:49'),
(3, 'editor', 'web', '2026-11-21 23:06:49', '2026-11-21 23:06:49'),
(4, 'procurement manager', 'web', '2026-11-22 00:07:48', '2026-11-22 00:07:48');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_orders`
--

CREATE TABLE `sales_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_no` varchar(30) NOT NULL,
  `buyer_po_no` varchar(50) DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `order_date` date NOT NULL,
  `required_date` date NOT NULL,
  `subtotal` decimal(18,2) NOT NULL,
  `discount_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `shipping_cost` decimal(18,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(18,2) NOT NULL,
  `paid_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `payment_status` varchar(20) NOT NULL DEFAULT 'unpaid',
  `status` varchar(25) NOT NULL DEFAULT 'pending',
  `shipping_address` varchar(255) NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales_orders`
--

INSERT INTO `sales_orders` (`id`, `order_no`, `buyer_po_no`, `customer_id`, `warehouse_id`, `order_date`, `required_date`, `subtotal`, `discount_amount`, `shipping_cost`, `total_amount`, `paid_amount`, `payment_status`, `status`, `shipping_address`, `created_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'SO-20261129060738', 'po-hk-01', 1, 3, '2025-05-05', '2025-11-08', 2000000.00, 20000.00, 10000.00, 1990000.00, 1900000.00, 'partial', 'partially_shipped', 'Mohakhali,Dhaka', 1, 'customer order', '2026-11-29 00:07:38', '2026-11-29 00:07:38'),
(2, 'SO-20261203055938', 'po-Kk-02', 1, 3, '2026-10-08', '2026-10-09', 900000.00, 30000.00, 50000.00, 920000.00, 9200000.00, 'paid', 'delivered', 'Mohakhali,Dhaka', 1, 'dsfds', '2026-12-02 23:59:38', '2026-12-02 23:59:38'),
(3, 'SO-20261203060907', 'LO-PK-002152', 2, 1, '2026-12-03', '2026-12-04', 5000000.00, 5000.00, 12000.00, 5007000.00, 270000.00, 'partial', 'pending', 'Gulshan,Dhaka', 1, 'fdsg', '2026-12-03 00:09:07', '2026-12-03 00:09:07'),
(4, 'SO-20261220043834', 'LO-PK-002152', 1, 2, '2026-10-08', '2026-12-09', 3806000.00, 27000.00, 8000.00, 3787000.00, 2800000.00, 'partial', 'pending', 'Gulshan,Dhaka', 1, 'ufkyhj', '2026-12-19 22:38:34', '2026-12-19 22:38:34'),
(5, 'SO-20261220044022', 'LO-PK-002152', 2, 4, '2026-06-09', '2026-12-12', 4500000.00, 24000.00, 9000.00, 4485000.00, 2500000.00, 'partial', 'pending', 'Mohakhali,Dhaka', 1, 'kgf', '2026-12-19 22:40:22', '2026-12-19 22:40:22');

-- --------------------------------------------------------

--
-- Table structure for table `sale_order_items`
--

CREATE TABLE `sale_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_order_id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `reserved_qty` int(11) NOT NULL DEFAULT 0,
  `shipped_qty` int(11) NOT NULL DEFAULT 0,
  `unit_price` decimal(18,2) NOT NULL,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(18,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sale_order_items`
--

INSERT INTO `sale_order_items` (`id`, `sales_order_id`, `product_variant_id`, `quantity`, `reserved_qty`, `shipped_qty`, `unit_price`, `discount_percent`, `line_total`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 5000, 2000, 1000, 330.00, 8.00, 1518000.00, '2026-11-29 21:23:40', '2026-11-29 21:23:40'),
(2, 1, 3, 20000, 5000, 3000, 330.00, 5.00, 6270000.00, '2026-11-29 22:28:30', '2026-11-29 22:28:30'),
(3, 1, 2, 30000, 500, 3000, 370.00, 3.00, 10767000.00, '2026-12-03 00:06:27', '2026-12-03 00:06:27');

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
('ivSZjQjPaSBg9iNtGzQqxVD1acnJv64zkg7lb8MI', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJSbmhmeFJXdnR1WWNMb0kwSnJjWjFlSmZnUmVOajdtYmthY3ZRbElqIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ob21lIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZWZlZDY0ZjY2MGQyMGFlMzI4MDA1MzViOWFiYjIyY2IyZjgyZDFjNmY0ZDE2ZTc4ZTc4ZGJiMTgwZGIwM2M5NCJ9', 1797761879),
('NIJBWV1TbemD9gDwfWUYdq03RwUd0vbcc0su6qWa', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJOb3pHTlpjcm0xUmNPenVPM0xxYUQ1eGpTcGVOWnFBYUczaWNiU3R3IiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ob21lIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZWZlZDY0ZjY2MGQyMGFlMzI4MDA1MzViOWFiYjIyY2IyZjgyZDFjNmY0ZDE2ZTc4ZTc4ZGJiMTgwZGIwM2M5NCJ9', 1797909092),
('zuZrliS5kPQ9M2H10xdIAarbtVp0WyjnKgR0pg6k', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJmU1lEcjlqWGQzeXhUYjNqSmRtTUxJaEphaFJERGNzVExEYnBmTlcwIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ib21faXRlbXNcL2NyZWF0ZSIsInJvdXRlIjoiYm9tX2l0ZW1zLmNyZWF0ZSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImVmZWQ2NGY2NjBkMjBhZTMyODAwNTM1YjlhYmIyMmNiMmY4MmQxYzZmNGQxNmU3OGU3OGRiYjE4MGRiMDNjOTQifQ==', 1797750565);

-- --------------------------------------------------------

--
-- Table structure for table `shipments`
--

CREATE TABLE `shipments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shipment_no` varchar(30) NOT NULL,
  `sales_order_id` bigint(20) UNSIGNED NOT NULL,
  `carrier_name` varchar(100) DEFAULT NULL,
  `tracking_no` varchar(80) DEFAULT NULL,
  `shipment_date` date NOT NULL,
  `expected_delivery_date` date DEFAULT NULL,
  `delivered_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipments`
--

INSERT INTO `shipments` (`id`, `shipment_no`, `sales_order_id`, `carrier_name`, `tracking_no`, `shipment_date`, `expected_delivery_date`, `delivered_date`, `status`, `created_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'SHP-20261130-0001', 1, 'sundarbhan currier service', 'mk654', '2026-11-25', '2026-11-27', NULL, 'delivered', 1, 'fsag', '2026-11-30 00:22:00', '2026-11-30 00:22:00'),
(2, 'SHP-20261130-0002', 1, 'bandarbhan currier service', 'mu654', '2025-05-08', '2025-05-09', NULL, 'in_transit', 1, NULL, '2026-11-30 01:01:36', '2026-11-30 01:01:36');

-- --------------------------------------------------------

--
-- Table structure for table `shipment_items`
--

CREATE TABLE `shipment_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shipment_id` bigint(20) UNSIGNED NOT NULL,
  `sales_order_item_id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED NOT NULL,
  `shipped_qty` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipment_items`
--

INSERT INTO `shipment_items` (`id`, `shipment_id`, `sales_order_item_id`, `product_variant_id`, `shipped_qty`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 1400, '2026-11-30 21:41:51', '2026-11-30 21:41:51'),
(2, 2, 1, 2, 1500, '2026-11-30 21:44:27', '2026-11-30 21:44:27'),
(3, 2, 2, 3, 5000, '2026-12-01 00:35:46', '2026-12-01 00:35:46'),
(4, 1, 2, 3, 2200, '2026-12-03 00:16:34', '2026-12-03 00:16:34');

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `movement_type` varchar(30) NOT NULL COMMENT 'purchase_in/production_use/production_out/sale_out/transfer_in/transfer_out/adjustment/return_in/reversal',
  `quantity` decimal(14,3) NOT NULL COMMENT 'Signed: IN positive, OUT negative',
  `unit_cost` decimal(18,2) DEFAULT NULL,
  `reference_type` varchar(40) DEFAULT NULL COMMENT 'purchase_order/production_order/sales_order/shipment/qc',
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `movement_date` datetime NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `warehouse_id`, `material_id`, `product_variant_id`, `movement_type`, `quantity`, `unit_cost`, `reference_type`, `reference_id`, `movement_date`, `created_by`, `remarks`, `created_at`) VALUES
(1, 2, 1, NULL, 'purchase_in', 70.000, NULL, 'purchase_order', 1, '2026-11-23 09:54:00', 1, 'bmm', '2026-11-23 09:57:07'),
(2, 1, 9, NULL, 'transfer_in', 3600.000, 310.00, 'sales_order', 2, '2026-12-20 04:41:00', 1, 'fdsf', '2026-12-20 04:44:09');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_code` varchar(30) NOT NULL,
  `company_name` varchar(150) NOT NULL,
  `contact_person` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `supplier_type` varchar(30) NOT NULL COMMENT 'fabric/accessories/packaging/other',
  `payment_terms_days` int(11) NOT NULL DEFAULT 30,
  `lead_time_days` int(11) NOT NULL DEFAULT 7,
  `rating` decimal(3,2) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_code`, `company_name`, `contact_person`, `phone`, `email`, `address`, `supplier_type`, `payment_terms_days`, `lead_time_days`, `rating`, `status`, `created_at`) VALUES
(1, '1122', 'Winter Helm', 'adm', '+88965457812', 'abuhamad@gmail.com', 'srg', 'accessories', 30, 20, 8.00, 'active', '2026-11-22 06:20:26'),
(2, '02', 'ABD & co.', 'Abdullah', '+88965457812', 'Abd@gmail.com', 'fatehabad,hatahazari', 'fabric', 30, 10, 8.00, 'active', '2026-11-23 04:50:16');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Arafur Rahman', 'araf@yahoo.com', NULL, '$2y$12$tjC2QfIEAxGLiRXWGbUqYu/fzB.OGB9DkGR5YjlkInr.rw1FKLQ6C', NULL, '2026-11-21 22:52:06', '2026-11-27 23:17:50'),
(2, 'Shams Tabrizi', 'Tabrizi@yahoo.com', NULL, '$2y$12$6GveWbJXMU6mzskV5bUj0O0uQCsyCsTLB/ChqFfpBuGVuAT4JK0Ee', NULL, '2026-11-22 23:57:30', '2026-11-22 23:57:30'),
(3, 'Muhammad Murshi', 'Murshi@gmail.com', NULL, '$2y$12$o7fLF1.kO2OisEHMnN0IEeebLWGs7MK.FbCb6/KXeryxkKFfYKzrq', NULL, '2026-11-25 21:26:59', '2026-11-25 21:26:59'),
(5, 'Daniyel Arham', 'Daniyel@yahoo.com', NULL, '$2y$12$1iMU0YzTswsN3EjY7njP4e5mRwGWyufq3yWm6exUMtLZ7a04ueOiW', NULL, '2026-11-25 21:53:54', '2026-11-25 21:53:54');

-- --------------------------------------------------------

--
-- Table structure for table `warehouses`
--

CREATE TABLE `warehouses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_name` varchar(150) NOT NULL,
  `warehouse_code` varchar(20) NOT NULL,
  `warehouse_type` varchar(20) NOT NULL COMMENT 'raw_material/finished_goods/both',
  `address` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warehouses`
--

INSERT INTO `warehouses` (`id`, `warehouse_name`, `warehouse_code`, `warehouse_type`, `address`, `phone`, `status`, `created_at`) VALUES
(1, 'SouthEnd', '001', 'raw_material', 'fatehabad,hatahazari', '+6849213547', 'active', '2026-11-22 06:18:44'),
(2, 'NorthEnd', '002', 'finished_goods', 'chyHat,hatahazari', '+6483215645', 'active', '2026-11-22 06:19:16'),
(3, 'EastEnd', '003', 'both', 'Muradpur,chittagong', '654321', 'active', '2026-11-23 04:47:08'),
(4, 'WestEnd', '004', 'finished_goods', 'Hathazari,chattogram', '+6483215645', 'active', '2026-11-23 04:48:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bom_items`
--
ALTER TABLE `bom_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bom_items_variant_material_unique` (`product_variant_id`,`material_id`),
  ADD KEY `bom_items_material_id_foreign` (`material_id`);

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
  ADD UNIQUE KEY `categories_category_code_unique` (`category_code`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_customer_code_unique` (`customer_code`),
  ADD KEY `customers_customer_type_index` (`customer_type`),
  ADD KEY `customers_status_index` (`status`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `inventory_stocks_wh_item_unique` (`warehouse_id`,`item_key`),
  ADD KEY `inventory_stocks_material_id_foreign` (`material_id`),
  ADD KEY `inventory_stocks_product_variant_id_foreign` (`product_variant_id`);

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
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `materials_material_code_unique` (`material_code`),
  ADD KEY `fk_materials_supplier` (`supplier_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_orders`
--
ALTER TABLE `production_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_orders_production_no_unique` (`production_no`),
  ADD KEY `production_orders_product_variant_id_foreign` (`product_variant_id`),
  ADD KEY `production_orders_source_warehouse_id_foreign` (`source_warehouse_id`),
  ADD KEY `production_orders_created_by_foreign` (`created_by`);

--
-- Indexes for table `production_order_materials`
--
ALTER TABLE `production_order_materials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `po_material_unique` (`production_order_id`,`material_id`),
  ADD KEY `production_order_materials_material_id_foreign` (`material_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_product_code_unique` (`product_code`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_variant_product_size_color` (`product_id`,`size`,`color`),
  ADD UNIQUE KEY `product_variants_sku_unique` (`sku`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_orders_po_no_unique` (`po_no`),
  ADD KEY `purchase_orders_approved_by_foreign` (`approved_by`),
  ADD KEY `purchase_orders_created_by_foreign` (`created_by`),
  ADD KEY `purchase_orders_status_index` (`status`),
  ADD KEY `purchase_orders_payment_status_index` (`payment_status`);

--
-- Indexes for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_order_items_purchase_order_id_foreign` (`purchase_order_id`),
  ADD KEY `purchase_order_items_material_id_foreign` (`material_id`);

--
-- Indexes for table `quality_inspections`
--
ALTER TABLE `quality_inspections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quality_inspections_purchase_order_item_id_foreign` (`purchase_order_item_id`),
  ADD KEY `quality_inspections_production_order_id_foreign` (`production_order_id`),
  ADD KEY `quality_inspections_material_id_foreign` (`material_id`),
  ADD KEY `quality_inspections_product_variant_id_foreign` (`product_variant_id`),
  ADD KEY `quality_inspections_inspected_by_foreign` (`inspected_by`),
  ADD KEY `quality_inspections_inspection_type_index` (`inspection_type`),
  ADD KEY `quality_inspections_inspection_date_index` (`inspection_date`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_orders_order_no_unique` (`order_no`),
  ADD KEY `sales_orders_customer_id_foreign` (`customer_id`),
  ADD KEY `sales_orders_warehouse_id_foreign` (`warehouse_id`),
  ADD KEY `sales_orders_created_by_foreign` (`created_by`),
  ADD KEY `sales_orders_status_index` (`status`),
  ADD KEY `sales_orders_payment_status_index` (`payment_status`),
  ADD KEY `sales_orders_order_date_index` (`order_date`);

--
-- Indexes for table `sale_order_items`
--
ALTER TABLE `sale_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_order_items_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `sale_order_items_product_variant_id_foreign` (`product_variant_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shipments_shipment_no_unique` (`shipment_no`),
  ADD KEY `shipments_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `shipments_created_by_foreign` (`created_by`);

--
-- Indexes for table `shipment_items`
--
ALTER TABLE `shipment_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shipment_items_shipment_id_sales_order_item_id_unique` (`shipment_id`,`sales_order_item_id`),
  ADD KEY `shipment_items_sales_order_item_id_foreign` (`sales_order_item_id`),
  ADD KEY `shipment_items_product_variant_id_foreign` (`product_variant_id`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_material_id_foreign` (`material_id`),
  ADD KEY `stock_movements_product_variant_id_foreign` (`product_variant_id`),
  ADD KEY `stock_movements_created_by_foreign` (`created_by`),
  ADD KEY `sm_wh_item_idx` (`warehouse_id`,`material_id`,`product_variant_id`),
  ADD KEY `sm_reference_idx` (`reference_type`,`reference_id`),
  ADD KEY `stock_movements_movement_date_index` (`movement_date`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `suppliers_supplier_code_unique` (`supplier_code`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `warehouses_warehouse_code_unique` (`warehouse_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bom_items`
--
ALTER TABLE `bom_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `production_orders`
--
ALTER TABLE `production_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `production_order_materials`
--
ALTER TABLE `production_order_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quality_inspections`
--
ALTER TABLE `quality_inspections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sales_orders`
--
ALTER TABLE `sales_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sale_order_items`
--
ALTER TABLE `sale_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `shipments`
--
ALTER TABLE `shipments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `shipment_items`
--
ALTER TABLE `shipment_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `warehouses`
--
ALTER TABLE `warehouses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bom_items`
--
ALTER TABLE `bom_items`
  ADD CONSTRAINT `bom_items_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  ADD CONSTRAINT `bom_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  ADD CONSTRAINT `inventory_stocks_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  ADD CONSTRAINT `inventory_stocks_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  ADD CONSTRAINT `inventory_stocks_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`);

--
-- Constraints for table `materials`
--
ALTER TABLE `materials`
  ADD CONSTRAINT `fk_materials_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `production_orders`
--
ALTER TABLE `production_orders`
  ADD CONSTRAINT `production_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `production_orders_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  ADD CONSTRAINT `production_orders_source_warehouse_id_foreign` FOREIGN KEY (`source_warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `production_order_materials`
--
ALTER TABLE `production_order_materials`
  ADD CONSTRAINT `production_order_materials_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  ADD CONSTRAINT `production_order_materials_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchase_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD CONSTRAINT `purchase_order_items_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  ADD CONSTRAINT `purchase_order_items_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quality_inspections`
--
ALTER TABLE `quality_inspections`
  ADD CONSTRAINT `quality_inspections_inspected_by_foreign` FOREIGN KEY (`inspected_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `quality_inspections_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  ADD CONSTRAINT `quality_inspections_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  ADD CONSTRAINT `quality_inspections_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`),
  ADD CONSTRAINT `quality_inspections_purchase_order_item_id_foreign` FOREIGN KEY (`purchase_order_item_id`) REFERENCES `purchase_order_items` (`id`);

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD CONSTRAINT `sales_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `sales_orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `sales_orders_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`);

--
-- Constraints for table `sale_order_items`
--
ALTER TABLE `sale_order_items`
  ADD CONSTRAINT `sale_order_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  ADD CONSTRAINT `sale_order_items_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shipments`
--
ALTER TABLE `shipments`
  ADD CONSTRAINT `shipments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `shipments_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`);

--
-- Constraints for table `shipment_items`
--
ALTER TABLE `shipment_items`
  ADD CONSTRAINT `shipment_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  ADD CONSTRAINT `shipment_items_sales_order_item_id_foreign` FOREIGN KEY (`sales_order_item_id`) REFERENCES `sale_order_items` (`id`),
  ADD CONSTRAINT `shipment_items_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `stock_movements_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  ADD CONSTRAINT `stock_movements_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  ADD CONSTRAINT `stock_movements_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
