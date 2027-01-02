-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 02, 2027 at 07:27 AM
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

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1798870594),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1798870594;', 1798870594),
('laravel-cache-boost:mcp:database-schema:mysql::1:0:0:0', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:48:{s:9:\"bom_items\";a:7:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:18:\"product_variant_id\";s:19:\"bigint(20) unsigned\";s:11:\"material_id\";s:19:\"bigint(20) unsigned\";s:17:\"quantity_per_unit\";s:13:\"decimal(14,4)\";s:15:\"wastage_percent\";s:12:\"decimal(5,2)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:5:\"cache\";a:3:{s:3:\"key\";s:12:\"varchar(255)\";s:5:\"value\";s:10:\"mediumtext\";s:10:\"expiration\";s:10:\"bigint(20)\";}s:11:\"cache_locks\";a:3:{s:3:\"key\";s:12:\"varchar(255)\";s:5:\"owner\";s:12:\"varchar(255)\";s:10:\"expiration\";s:10:\"bigint(20)\";}s:10:\"categories\";a:10:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:9:\"parent_id\";s:19:\"bigint(20) unsigned\";s:13:\"category_code\";s:12:\"varchar(255)\";s:13:\"category_name\";s:12:\"varchar(255)\";s:13:\"category_type\";s:12:\"varchar(255)\";s:11:\"description\";s:12:\"varchar(255)\";s:6:\"status\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";s:10:\"deleted_at\";s:9:\"timestamp\";}s:9:\"customers\";a:14:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:13:\"customer_code\";s:11:\"varchar(30)\";s:13:\"customer_name\";s:12:\"varchar(150)\";s:13:\"customer_type\";s:11:\"varchar(20)\";s:14:\"contact_person\";s:12:\"varchar(100)\";s:5:\"phone\";s:11:\"varchar(20)\";s:5:\"email\";s:12:\"varchar(150)\";s:7:\"address\";s:12:\"varchar(255)\";s:15:\"buyer_reference\";s:12:\"varchar(100)\";s:12:\"credit_limit\";s:13:\"decimal(18,2)\";s:6:\"status\";s:11:\"varchar(20)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";s:10:\"deleted_at\";s:9:\"timestamp\";}s:17:\"customer_payments\";a:12:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:10:\"payment_no\";s:11:\"varchar(30)\";s:14:\"sales_order_id\";s:19:\"bigint(20) unsigned\";s:6:\"amount\";s:13:\"decimal(18,2)\";s:12:\"payment_date\";s:4:\"date\";s:6:\"method\";s:11:\"varchar(20)\";s:12:\"reference_no\";s:11:\"varchar(80)\";s:6:\"status\";s:11:\"varchar(20)\";s:10:\"created_by\";s:19:\"bigint(20) unsigned\";s:7:\"remarks\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:11:\"failed_jobs\";a:7:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:4:\"uuid\";s:12:\"varchar(255)\";s:10:\"connection\";s:12:\"varchar(255)\";s:5:\"queue\";s:12:\"varchar(255)\";s:7:\"payload\";s:8:\"longtext\";s:9:\"exception\";s:8:\"longtext\";s:9:\"failed_at\";s:9:\"timestamp\";}s:23:\"finished_goods_receipts\";a:14:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:10:\"receipt_no\";s:11:\"varchar(30)\";s:19:\"production_order_id\";s:19:\"bigint(20) unsigned\";s:21:\"quality_inspection_id\";s:19:\"bigint(20) unsigned\";s:12:\"warehouse_id\";s:19:\"bigint(20) unsigned\";s:18:\"product_variant_id\";s:19:\"bigint(20) unsigned\";s:8:\"quantity\";s:16:\"int(10) unsigned\";s:9:\"unit_cost\";s:13:\"decimal(18,2)\";s:6:\"status\";s:11:\"varchar(20)\";s:11:\"received_by\";s:19:\"bigint(20) unsigned\";s:7:\"remarks\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";s:10:\"deleted_at\";s:9:\"timestamp\";}s:14:\"goods_receipts\";a:11:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:6:\"grn_no\";s:11:\"varchar(30)\";s:17:\"purchase_order_id\";s:19:\"bigint(20) unsigned\";s:12:\"warehouse_id\";s:19:\"bigint(20) unsigned\";s:10:\"challan_no\";s:11:\"varchar(50)\";s:13:\"received_date\";s:4:\"date\";s:6:\"status\";s:11:\"varchar(20)\";s:11:\"received_by\";s:19:\"bigint(20) unsigned\";s:7:\"remarks\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:19:\"goods_receipt_items\";a:10:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:16:\"goods_receipt_id\";s:19:\"bigint(20) unsigned\";s:22:\"purchase_order_item_id\";s:19:\"bigint(20) unsigned\";s:11:\"material_id\";s:19:\"bigint(20) unsigned\";s:12:\"received_qty\";s:13:\"decimal(12,3)\";s:12:\"accepted_qty\";s:13:\"decimal(12,3)\";s:12:\"rejected_qty\";s:13:\"decimal(12,3)\";s:7:\"remarks\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:9:\"inquiries\";a:14:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:14:\"inquiry_number\";s:8:\"char(36)\";s:4:\"type\";s:11:\"varchar(20)\";s:4:\"name\";s:12:\"varchar(150)\";s:12:\"company_name\";s:12:\"varchar(180)\";s:5:\"email\";s:12:\"varchar(254)\";s:5:\"phone\";s:11:\"varchar(40)\";s:7:\"country\";s:12:\"varchar(100)\";s:7:\"message\";s:4:\"text\";s:15:\"attachment_path\";s:12:\"varchar(255)\";s:6:\"status\";s:11:\"varchar(20)\";s:10:\"handled_by\";s:19:\"bigint(20) unsigned\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:13:\"inquiry_items\";a:8:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:10:\"inquiry_id\";s:19:\"bigint(20) unsigned\";s:10:\"product_id\";s:19:\"bigint(20) unsigned\";s:12:\"product_slug\";s:12:\"varchar(255)\";s:12:\"product_name\";s:12:\"varchar(255)\";s:8:\"quantity\";s:16:\"int(10) unsigned\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:16:\"inventory_stocks\";a:8:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:12:\"warehouse_id\";s:19:\"bigint(20) unsigned\";s:11:\"material_id\";s:19:\"bigint(20) unsigned\";s:18:\"product_variant_id\";s:19:\"bigint(20) unsigned\";s:8:\"quantity\";s:13:\"decimal(14,3)\";s:12:\"reserved_qty\";s:13:\"decimal(14,3)\";s:10:\"updated_at\";s:9:\"timestamp\";s:8:\"item_key\";s:11:\"varchar(30)\";}s:4:\"jobs\";a:7:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:5:\"queue\";s:12:\"varchar(255)\";s:7:\"payload\";s:8:\"longtext\";s:8:\"attempts\";s:20:\"smallint(5) unsigned\";s:11:\"reserved_at\";s:16:\"int(10) unsigned\";s:12:\"available_at\";s:16:\"int(10) unsigned\";s:10:\"created_at\";s:16:\"int(10) unsigned\";}s:11:\"job_batches\";a:10:{s:2:\"id\";s:12:\"varchar(255)\";s:4:\"name\";s:12:\"varchar(255)\";s:10:\"total_jobs\";s:7:\"int(11)\";s:12:\"pending_jobs\";s:7:\"int(11)\";s:11:\"failed_jobs\";s:7:\"int(11)\";s:14:\"failed_job_ids\";s:8:\"longtext\";s:7:\"options\";s:10:\"mediumtext\";s:12:\"cancelled_at\";s:7:\"int(11)\";s:10:\"created_at\";s:7:\"int(11)\";s:11:\"finished_at\";s:7:\"int(11)\";}s:9:\"materials\";a:14:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:11:\"supplier_id\";s:19:\"bigint(20) unsigned\";s:13:\"material_code\";s:11:\"varchar(30)\";s:13:\"material_name\";s:12:\"varchar(150)\";s:18:\"sales_order_number\";s:11:\"varchar(30)\";s:8:\"category\";s:11:\"varchar(30)\";s:4:\"unit\";s:11:\"varchar(20)\";s:9:\"unit_cost\";s:13:\"decimal(18,2)\";s:13:\"reorder_level\";s:13:\"decimal(14,2)\";s:12:\"safety_stock\";s:13:\"decimal(14,2)\";s:6:\"status\";s:11:\"varchar(20)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";s:10:\"deleted_at\";s:9:\"timestamp\";}s:10:\"migrations\";a:3:{s:2:\"id\";s:16:\"int(10) unsigned\";s:9:\"migration\";s:12:\"varchar(255)\";s:5:\"batch\";s:7:\"int(11)\";}s:21:\"model_has_permissions\";a:3:{s:13:\"permission_id\";s:19:\"bigint(20) unsigned\";s:10:\"model_type\";s:12:\"varchar(255)\";s:8:\"model_id\";s:19:\"bigint(20) unsigned\";}s:15:\"model_has_roles\";a:3:{s:7:\"role_id\";s:19:\"bigint(20) unsigned\";s:10:\"model_type\";s:12:\"varchar(255)\";s:8:\"model_id\";s:19:\"bigint(20) unsigned\";}s:15:\"packing_cartons\";a:10:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:9:\"carton_no\";s:11:\"varchar(30)\";s:14:\"sales_order_id\";s:19:\"bigint(20) unsigned\";s:11:\"shipment_id\";s:19:\"bigint(20) unsigned\";s:12:\"gross_weight\";s:13:\"decimal(10,3)\";s:10:\"net_weight\";s:13:\"decimal(10,3)\";s:6:\"status\";s:11:\"varchar(20)\";s:9:\"packed_by\";s:19:\"bigint(20) unsigned\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:20:\"packing_carton_items\";a:6:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:17:\"packing_carton_id\";s:19:\"bigint(20) unsigned\";s:19:\"sales_order_item_id\";s:19:\"bigint(20) unsigned\";s:8:\"quantity\";s:16:\"int(10) unsigned\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:21:\"password_reset_tokens\";a:3:{s:5:\"email\";s:12:\"varchar(255)\";s:5:\"token\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";}s:11:\"permissions\";a:5:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:4:\"name\";s:12:\"varchar(255)\";s:10:\"guard_name\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:22:\"personal_access_tokens\";a:10:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:14:\"tokenable_type\";s:12:\"varchar(255)\";s:12:\"tokenable_id\";s:19:\"bigint(20) unsigned\";s:4:\"name\";s:4:\"text\";s:5:\"token\";s:11:\"varchar(64)\";s:9:\"abilities\";s:4:\"text\";s:12:\"last_used_at\";s:9:\"timestamp\";s:10:\"expires_at\";s:9:\"timestamp\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:5:\"posts\";a:5:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:5:\"title\";s:12:\"varchar(255)\";s:4:\"body\";s:4:\"text\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:17:\"production_orders\";a:15:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:13:\"production_no\";s:11:\"varchar(30)\";s:18:\"product_variant_id\";s:19:\"bigint(20) unsigned\";s:19:\"source_warehouse_id\";s:19:\"bigint(20) unsigned\";s:11:\"planned_qty\";s:7:\"int(11)\";s:12:\"produced_qty\";s:7:\"int(11)\";s:11:\"wastage_qty\";s:7:\"int(11)\";s:10:\"start_date\";s:4:\"date\";s:8:\"due_date\";s:4:\"date\";s:14:\"completed_date\";s:4:\"date\";s:6:\"status\";s:11:\"varchar(20)\";s:10:\"created_by\";s:19:\"bigint(20) unsigned\";s:7:\"remarks\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:26:\"production_order_materials\";a:10:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:19:\"production_order_id\";s:19:\"bigint(20) unsigned\";s:11:\"material_id\";s:19:\"bigint(20) unsigned\";s:11:\"planned_qty\";s:13:\"decimal(12,3)\";s:10:\"issued_qty\";s:13:\"decimal(12,3)\";s:8:\"used_qty\";s:13:\"decimal(12,3)\";s:10:\"return_qty\";s:13:\"decimal(12,3)\";s:11:\"wastage_qty\";s:13:\"decimal(12,3)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:8:\"products\";a:14:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:12:\"product_code\";s:12:\"varchar(255)\";s:12:\"product_name\";s:12:\"varchar(255)\";s:8:\"category\";s:12:\"varchar(255)\";s:11:\"febric_type\";s:12:\"varchar(255)\";s:11:\"description\";s:4:\"text\";s:6:\"status\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";s:10:\"deleted_at\";s:9:\"timestamp\";s:4:\"slug\";s:12:\"varchar(255)\";s:12:\"is_published\";s:10:\"tinyint(1)\";s:11:\"is_featured\";s:10:\"tinyint(1)\";s:3:\"moq\";s:16:\"int(10) unsigned\";}s:14:\"product_images\";a:7:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:10:\"product_id\";s:19:\"bigint(20) unsigned\";s:10:\"image_path\";s:12:\"varchar(255)\";s:8:\"alt_text\";s:12:\"varchar(180)\";s:10:\"sort_order\";s:20:\"smallint(5) unsigned\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:16:\"product_variants\";a:11:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:10:\"product_id\";s:19:\"bigint(20) unsigned\";s:3:\"sku\";s:11:\"varchar(40)\";s:4:\"size\";s:11:\"varchar(10)\";s:5:\"color\";s:11:\"varchar(30)\";s:10:\"cost_price\";s:13:\"decimal(18,2)\";s:13:\"selling_price\";s:13:\"decimal(18,2)\";s:13:\"reorder_level\";s:7:\"int(11)\";s:6:\"status\";s:11:\"varchar(20)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:15:\"purchase_orders\";a:18:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:5:\"po_no\";s:11:\"varchar(30)\";s:11:\"supplier_id\";s:19:\"bigint(20) unsigned\";s:12:\"warehouse_id\";s:19:\"bigint(20) unsigned\";s:10:\"order_date\";s:4:\"date\";s:13:\"expected_date\";s:4:\"date\";s:13:\"received_date\";s:4:\"date\";s:8:\"subtotal\";s:13:\"decimal(18,2)\";s:10:\"tax_amount\";s:13:\"decimal(18,2)\";s:12:\"total_amount\";s:13:\"decimal(18,2)\";s:11:\"paid_amount\";s:13:\"decimal(18,2)\";s:14:\"payment_status\";s:11:\"varchar(20)\";s:6:\"status\";s:11:\"varchar(25)\";s:11:\"approved_by\";s:19:\"bigint(20) unsigned\";s:10:\"created_by\";s:19:\"bigint(20) unsigned\";s:7:\"remarks\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:20:\"purchase_order_items\";a:11:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:17:\"purchase_order_id\";s:19:\"bigint(20) unsigned\";s:11:\"material_id\";s:19:\"bigint(20) unsigned\";s:11:\"ordered_qty\";s:13:\"decimal(14,3)\";s:12:\"received_qty\";s:13:\"decimal(14,3)\";s:12:\"accepted_qty\";s:13:\"decimal(14,3)\";s:12:\"rejected_qty\";s:13:\"decimal(14,3)\";s:10:\"unit_price\";s:13:\"decimal(18,2)\";s:10:\"line_total\";s:13:\"decimal(18,2)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:19:\"quality_inspections\";a:17:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:13:\"inspection_no\";s:11:\"varchar(30)\";s:15:\"inspection_type\";s:54:\"enum(\'incoming_material\',\'in_process\',\'final_product\')\";s:22:\"purchase_order_item_id\";s:19:\"bigint(20) unsigned\";s:19:\"production_order_id\";s:19:\"bigint(20) unsigned\";s:11:\"material_id\";s:19:\"bigint(20) unsigned\";s:18:\"product_variant_id\";s:19:\"bigint(20) unsigned\";s:13:\"inspected_qty\";s:13:\"decimal(14,3)\";s:10:\"passed_qty\";s:13:\"decimal(14,3)\";s:12:\"rejected_qty\";s:13:\"decimal(14,3)\";s:10:\"rework_qty\";s:13:\"decimal(14,3)\";s:14:\"defect_details\";s:4:\"text\";s:7:\"remarks\";s:4:\"text\";s:12:\"inspected_by\";s:19:\"bigint(20) unsigned\";s:15:\"inspection_date\";s:4:\"date\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:5:\"roles\";a:5:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:4:\"name\";s:12:\"varchar(255)\";s:10:\"guard_name\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:20:\"role_has_permissions\";a:2:{s:13:\"permission_id\";s:19:\"bigint(20) unsigned\";s:7:\"role_id\";s:19:\"bigint(20) unsigned\";}s:12:\"sales_orders\";a:19:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:8:\"order_no\";s:11:\"varchar(30)\";s:11:\"buyer_po_no\";s:11:\"varchar(50)\";s:11:\"customer_id\";s:19:\"bigint(20) unsigned\";s:12:\"warehouse_id\";s:19:\"bigint(20) unsigned\";s:10:\"order_date\";s:4:\"date\";s:13:\"required_date\";s:4:\"date\";s:8:\"subtotal\";s:13:\"decimal(18,2)\";s:15:\"discount_amount\";s:13:\"decimal(18,2)\";s:13:\"shipping_cost\";s:13:\"decimal(18,2)\";s:12:\"total_amount\";s:13:\"decimal(18,2)\";s:11:\"paid_amount\";s:13:\"decimal(18,2)\";s:14:\"payment_status\";s:11:\"varchar(20)\";s:6:\"status\";s:11:\"varchar(25)\";s:16:\"shipping_address\";s:12:\"varchar(255)\";s:10:\"created_by\";s:19:\"bigint(20) unsigned\";s:7:\"remarks\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:13:\"sales_returns\";a:11:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:9:\"return_no\";s:11:\"varchar(30)\";s:11:\"shipment_id\";s:19:\"bigint(20) unsigned\";s:12:\"warehouse_id\";s:19:\"bigint(20) unsigned\";s:11:\"return_date\";s:4:\"date\";s:6:\"reason\";s:12:\"varchar(255)\";s:6:\"status\";s:11:\"varchar(20)\";s:13:\"credit_amount\";s:13:\"decimal(18,2)\";s:10:\"created_by\";s:19:\"bigint(20) unsigned\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:18:\"sales_return_items\";a:6:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:15:\"sales_return_id\";s:19:\"bigint(20) unsigned\";s:16:\"shipment_item_id\";s:19:\"bigint(20) unsigned\";s:8:\"quantity\";s:16:\"int(10) unsigned\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:16:\"sale_order_items\";a:11:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:14:\"sales_order_id\";s:19:\"bigint(20) unsigned\";s:18:\"product_variant_id\";s:19:\"bigint(20) unsigned\";s:8:\"quantity\";s:7:\"int(11)\";s:12:\"reserved_qty\";s:7:\"int(11)\";s:11:\"shipped_qty\";s:7:\"int(11)\";s:10:\"unit_price\";s:13:\"decimal(18,2)\";s:16:\"discount_percent\";s:12:\"decimal(5,2)\";s:10:\"line_total\";s:13:\"decimal(18,2)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:8:\"sessions\";a:6:{s:2:\"id\";s:12:\"varchar(255)\";s:7:\"user_id\";s:19:\"bigint(20) unsigned\";s:10:\"ip_address\";s:11:\"varchar(45)\";s:10:\"user_agent\";s:4:\"text\";s:7:\"payload\";s:8:\"longtext\";s:13:\"last_activity\";s:7:\"int(11)\";}s:9:\"shipments\";a:13:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:11:\"shipment_no\";s:11:\"varchar(30)\";s:14:\"sales_order_id\";s:19:\"bigint(20) unsigned\";s:12:\"carrier_name\";s:12:\"varchar(100)\";s:11:\"tracking_no\";s:11:\"varchar(80)\";s:13:\"shipment_date\";s:4:\"date\";s:22:\"expected_delivery_date\";s:4:\"date\";s:14:\"delivered_date\";s:4:\"date\";s:6:\"status\";s:11:\"varchar(20)\";s:10:\"created_by\";s:19:\"bigint(20) unsigned\";s:7:\"remarks\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:14:\"shipment_items\";a:7:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:11:\"shipment_id\";s:19:\"bigint(20) unsigned\";s:19:\"sales_order_item_id\";s:19:\"bigint(20) unsigned\";s:18:\"product_variant_id\";s:19:\"bigint(20) unsigned\";s:11:\"shipped_qty\";s:16:\"int(10) unsigned\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:15:\"stock_movements\";a:13:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:12:\"warehouse_id\";s:19:\"bigint(20) unsigned\";s:11:\"material_id\";s:19:\"bigint(20) unsigned\";s:18:\"product_variant_id\";s:19:\"bigint(20) unsigned\";s:13:\"movement_type\";s:11:\"varchar(30)\";s:8:\"quantity\";s:13:\"decimal(14,3)\";s:9:\"unit_cost\";s:13:\"decimal(18,2)\";s:14:\"reference_type\";s:11:\"varchar(40)\";s:12:\"reference_id\";s:19:\"bigint(20) unsigned\";s:13:\"movement_date\";s:8:\"datetime\";s:10:\"created_by\";s:19:\"bigint(20) unsigned\";s:7:\"remarks\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";}s:9:\"suppliers\";a:13:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:13:\"supplier_code\";s:11:\"varchar(30)\";s:12:\"company_name\";s:12:\"varchar(150)\";s:14:\"contact_person\";s:12:\"varchar(100)\";s:5:\"phone\";s:11:\"varchar(20)\";s:5:\"email\";s:12:\"varchar(150)\";s:7:\"address\";s:12:\"varchar(255)\";s:13:\"supplier_type\";s:11:\"varchar(30)\";s:18:\"payment_terms_days\";s:7:\"int(11)\";s:14:\"lead_time_days\";s:7:\"int(11)\";s:6:\"rating\";s:12:\"decimal(3,2)\";s:6:\"status\";s:11:\"varchar(20)\";s:10:\"created_at\";s:9:\"timestamp\";}s:17:\"supplier_payments\";a:12:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:10:\"payment_no\";s:11:\"varchar(30)\";s:17:\"purchase_order_id\";s:19:\"bigint(20) unsigned\";s:6:\"amount\";s:13:\"decimal(18,2)\";s:12:\"payment_date\";s:4:\"date\";s:6:\"method\";s:37:\"enum(\'cash\',\'bank\',\'cheque\',\'mobile\')\";s:12:\"reference_no\";s:11:\"varchar(80)\";s:6:\"status\";s:26:\"enum(\'posted\',\'cancelled\')\";s:10:\"created_by\";s:19:\"bigint(20) unsigned\";s:7:\"remarks\";s:12:\"varchar(255)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:5:\"users\";a:8:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:4:\"name\";s:12:\"varchar(255)\";s:5:\"email\";s:12:\"varchar(255)\";s:17:\"email_verified_at\";s:9:\"timestamp\";s:8:\"password\";s:12:\"varchar(255)\";s:14:\"remember_token\";s:12:\"varchar(100)\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}s:10:\"warehouses\";a:8:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:14:\"warehouse_name\";s:12:\"varchar(150)\";s:14:\"warehouse_code\";s:11:\"varchar(20)\";s:14:\"warehouse_type\";s:11:\"varchar(20)\";s:7:\"address\";s:12:\"varchar(255)\";s:5:\"phone\";s:11:\"varchar(20)\";s:6:\"status\";s:11:\"varchar(20)\";s:10:\"created_at\";s:9:\"timestamp\";}s:14:\"website_images\";a:7:{s:2:\"id\";s:19:\"bigint(20) unsigned\";s:4:\"slot\";s:11:\"varchar(80)\";s:10:\"image_path\";s:12:\"varchar(255)\";s:8:\"alt_text\";s:12:\"varchar(180)\";s:11:\"uploaded_by\";s:19:\"bigint(20) unsigned\";s:10:\"created_at\";s:9:\"timestamp\";s:10:\"updated_at\";s:9:\"timestamp\";}}}', 1798525254),
('laravel-cache-boost:mcp:database-schema:mysql:finished_goods_receipts:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:1:{s:23:\"finished_goods_receipts\";a:5:{s:7:\"columns\";a:14:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:10:\"receipt_no\";a:4:{s:4:\"type\";s:11:\"varchar(30)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:19:\"production_order_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:21:\"quality_inspection_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:12:\"warehouse_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:18:\"product_variant_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:8:\"quantity\";a:4:{s:4:\"type\";s:16:\"int(10) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:9:\"unit_cost\";a:4:{s:4:\"type\";s:13:\"decimal(18,2)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:6:\"status\";a:4:{s:4:\"type\";s:11:\"varchar(20)\";s:8:\"nullable\";b:0;s:7:\"default\";s:7:\"\'draft\'\";s:14:\"auto_increment\";b:0;}s:11:\"received_by\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:7:\"remarks\";a:4:{s:4:\"type\";s:12:\"varchar(255)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"deleted_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:7:{s:56:\"finished_goods_receipts_production_order_id_status_index\";a:4:{s:7:\"columns\";a:2:{i:0;s:19:\"production_order_id\";i:1;s:6:\"status\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:50:\"finished_goods_receipts_product_variant_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:58:\"finished_goods_receipts_quality_inspection_id_status_index\";a:4:{s:7:\"columns\";a:2:{i:0;s:21:\"quality_inspection_id\";i:1;s:6:\"status\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:41:\"finished_goods_receipts_receipt_no_unique\";a:4:{s:7:\"columns\";a:1:{i:0;s:10:\"receipt_no\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}s:43:\"finished_goods_receipts_received_by_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:11:\"received_by\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:44:\"finished_goods_receipts_warehouse_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:12:\"warehouse_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}}s:12:\"foreign_keys\";a:5:{i:0;a:7:{s:4:\"name\";s:51:\"finished_goods_receipts_production_order_id_foreign\";s:7:\"columns\";a:1:{i:0;s:19:\"production_order_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:17:\"production_orders\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:1;a:7:{s:4:\"name\";s:50:\"finished_goods_receipts_product_variant_id_foreign\";s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:16:\"product_variants\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:2;a:7:{s:4:\"name\";s:53:\"finished_goods_receipts_quality_inspection_id_foreign\";s:7:\"columns\";a:1:{i:0;s:21:\"quality_inspection_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:19:\"quality_inspections\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:3;a:7:{s:4:\"name\";s:43:\"finished_goods_receipts_received_by_foreign\";s:7:\"columns\";a:1:{i:0;s:11:\"received_by\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:5:\"users\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:4;a:7:{s:4:\"name\";s:44:\"finished_goods_receipts_warehouse_id_foreign\";s:7:\"columns\";a:1:{i:0;s:12:\"warehouse_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:10:\"warehouses\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}}}', 1797999120),
('laravel-cache-boost:mcp:database-schema:mysql:goods_receipt:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:3:{s:23:\"finished_goods_receipts\";a:5:{s:7:\"columns\";a:14:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:10:\"receipt_no\";a:4:{s:4:\"type\";s:11:\"varchar(30)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:19:\"production_order_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:21:\"quality_inspection_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:12:\"warehouse_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:18:\"product_variant_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:8:\"quantity\";a:4:{s:4:\"type\";s:16:\"int(10) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:9:\"unit_cost\";a:4:{s:4:\"type\";s:13:\"decimal(18,2)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:6:\"status\";a:4:{s:4:\"type\";s:11:\"varchar(20)\";s:8:\"nullable\";b:0;s:7:\"default\";s:7:\"\'draft\'\";s:14:\"auto_increment\";b:0;}s:11:\"received_by\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:7:\"remarks\";a:4:{s:4:\"type\";s:12:\"varchar(255)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"deleted_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:7:{s:56:\"finished_goods_receipts_production_order_id_status_index\";a:4:{s:7:\"columns\";a:2:{i:0;s:19:\"production_order_id\";i:1;s:6:\"status\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:50:\"finished_goods_receipts_product_variant_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:58:\"finished_goods_receipts_quality_inspection_id_status_index\";a:4:{s:7:\"columns\";a:2:{i:0;s:21:\"quality_inspection_id\";i:1;s:6:\"status\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:41:\"finished_goods_receipts_receipt_no_unique\";a:4:{s:7:\"columns\";a:1:{i:0;s:10:\"receipt_no\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}s:43:\"finished_goods_receipts_received_by_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:11:\"received_by\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:44:\"finished_goods_receipts_warehouse_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:12:\"warehouse_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}}s:12:\"foreign_keys\";a:5:{i:0;a:7:{s:4:\"name\";s:51:\"finished_goods_receipts_production_order_id_foreign\";s:7:\"columns\";a:1:{i:0;s:19:\"production_order_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:17:\"production_orders\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:1;a:7:{s:4:\"name\";s:50:\"finished_goods_receipts_product_variant_id_foreign\";s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:16:\"product_variants\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:2;a:7:{s:4:\"name\";s:53:\"finished_goods_receipts_quality_inspection_id_foreign\";s:7:\"columns\";a:1:{i:0;s:21:\"quality_inspection_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:19:\"quality_inspections\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:3;a:7:{s:4:\"name\";s:43:\"finished_goods_receipts_received_by_foreign\";s:7:\"columns\";a:1:{i:0;s:11:\"received_by\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:5:\"users\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:4;a:7:{s:4:\"name\";s:44:\"finished_goods_receipts_warehouse_id_foreign\";s:7:\"columns\";a:1:{i:0;s:12:\"warehouse_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:10:\"warehouses\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}s:14:\"goods_receipts\";a:5:{s:7:\"columns\";a:11:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:6:\"grn_no\";a:4:{s:4:\"type\";s:11:\"varchar(30)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:17:\"purchase_order_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:12:\"warehouse_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:10:\"challan_no\";a:4:{s:4:\"type\";s:11:\"varchar(50)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:13:\"received_date\";a:4:{s:4:\"type\";s:4:\"date\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:6:\"status\";a:4:{s:4:\"type\";s:11:\"varchar(20)\";s:8:\"nullable\";b:0;s:7:\"default\";s:7:\"\'draft\'\";s:14:\"auto_increment\";b:0;}s:11:\"received_by\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:7:\"remarks\";a:4:{s:4:\"type\";s:12:\"varchar(255)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:5:{s:28:\"goods_receipts_grn_no_unique\";a:4:{s:7:\"columns\";a:1:{i:0;s:6:\"grn_no\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}s:45:\"goods_receipts_purchase_order_id_status_index\";a:4:{s:7:\"columns\";a:2:{i:0;s:17:\"purchase_order_id\";i:1;s:6:\"status\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:34:\"goods_receipts_received_by_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:11:\"received_by\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:47:\"goods_receipts_warehouse_id_received_date_index\";a:4:{s:7:\"columns\";a:2:{i:0;s:12:\"warehouse_id\";i:1;s:13:\"received_date\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}}s:12:\"foreign_keys\";a:3:{i:0;a:7:{s:4:\"name\";s:40:\"goods_receipts_purchase_order_id_foreign\";s:7:\"columns\";a:1:{i:0;s:17:\"purchase_order_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:15:\"purchase_orders\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:1;a:7:{s:4:\"name\";s:34:\"goods_receipts_received_by_foreign\";s:7:\"columns\";a:1:{i:0;s:11:\"received_by\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:5:\"users\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:2;a:7:{s:4:\"name\";s:35:\"goods_receipts_warehouse_id_foreign\";s:7:\"columns\";a:1:{i:0;s:12:\"warehouse_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:10:\"warehouses\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}s:19:\"goods_receipt_items\";a:5:{s:7:\"columns\";a:10:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:16:\"goods_receipt_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:22:\"purchase_order_item_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:11:\"material_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:12:\"received_qty\";a:4:{s:4:\"type\";s:13:\"decimal(12,3)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:12:\"accepted_qty\";a:4:{s:4:\"type\";s:13:\"decimal(12,3)\";s:8:\"nullable\";b:0;s:7:\"default\";s:5:\"0.000\";s:14:\"auto_increment\";b:0;}s:12:\"rejected_qty\";a:4:{s:4:\"type\";s:13:\"decimal(12,3)\";s:8:\"nullable\";b:0;s:7:\"default\";s:5:\"0.000\";s:14:\"auto_increment\";b:0;}s:7:\"remarks\";a:4:{s:4:\"type\";s:12:\"varchar(255)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:4:{s:39:\"goods_receipt_items_material_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:11:\"material_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:50:\"goods_receipt_items_purchase_order_item_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:22:\"purchase_order_item_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:26:\"gri_receipt_po_item_unique\";a:4:{s:7:\"columns\";a:2:{i:0;s:16:\"goods_receipt_id\";i:1;s:22:\"purchase_order_item_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}}s:12:\"foreign_keys\";a:3:{i:0;a:7:{s:4:\"name\";s:44:\"goods_receipt_items_goods_receipt_id_foreign\";s:7:\"columns\";a:1:{i:0;s:16:\"goods_receipt_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:14:\"goods_receipts\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:7:\"cascade\";}i:1;a:7:{s:4:\"name\";s:39:\"goods_receipt_items_material_id_foreign\";s:7:\"columns\";a:1:{i:0;s:11:\"material_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:9:\"materials\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:2;a:7:{s:4:\"name\";s:50:\"goods_receipt_items_purchase_order_item_id_foreign\";s:7:\"columns\";a:1:{i:0;s:22:\"purchase_order_item_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:20:\"purchase_order_items\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}}}', 1798433647),
('laravel-cache-boost:mcp:database-schema:mysql:inventory_stocks:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:1:{s:16:\"inventory_stocks\";a:5:{s:7:\"columns\";a:8:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:12:\"warehouse_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:11:\"material_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:18:\"product_variant_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:8:\"quantity\";a:4:{s:4:\"type\";s:13:\"decimal(14,3)\";s:8:\"nullable\";b:0;s:7:\"default\";s:5:\"0.000\";s:14:\"auto_increment\";b:0;}s:12:\"reserved_qty\";a:4:{s:4:\"type\";s:13:\"decimal(14,3)\";s:8:\"nullable\";b:0;s:7:\"default\";s:5:\"0.000\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:19:\"current_timestamp()\";s:14:\"auto_increment\";b:0;}s:8:\"item_key\";a:5:{s:4:\"type\";s:11:\"varchar(30)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;s:10:\"generation\";a:2:{s:4:\"type\";s:6:\"stored\";s:10:\"expression\";s:90:\"if(`material_id` is not null,concat(\'M-\',`material_id`),concat(\'V-\',`product_variant_id`))\";}}}s:7:\"indexes\";a:4:{s:36:\"inventory_stocks_material_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:11:\"material_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:43:\"inventory_stocks_product_variant_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:31:\"inventory_stocks_wh_item_unique\";a:4:{s:7:\"columns\";a:2:{i:0;s:12:\"warehouse_id\";i:1;s:8:\"item_key\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}}s:12:\"foreign_keys\";a:3:{i:0;a:7:{s:4:\"name\";s:36:\"inventory_stocks_material_id_foreign\";s:7:\"columns\";a:1:{i:0;s:11:\"material_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:9:\"materials\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:1;a:7:{s:4:\"name\";s:43:\"inventory_stocks_product_variant_id_foreign\";s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:16:\"product_variants\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:2;a:7:{s:4:\"name\";s:37:\"inventory_stocks_warehouse_id_foreign\";s:7:\"columns\";a:1:{i:0;s:12:\"warehouse_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:10:\"warehouses\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:1:{i:0;O:8:\"stdClass\":2:{s:15:\"CONSTRAINT_NAME\";s:29:\"chk_inventory_stocks_one_item\";s:12:\"CHECK_CLAUSE\";s:55:\"`material_id` is null <> (`product_variant_id` is null)\";}}}}}', 1797998676),
('laravel-cache-boost:mcp:database-schema:mysql:packing_carton_items:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:1:{s:20:\"packing_carton_items\";a:5:{s:7:\"columns\";a:6:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:17:\"packing_carton_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:19:\"sales_order_item_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:8:\"quantity\";a:4:{s:4:\"type\";s:16:\"int(10) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:3:{s:18:\"carton_item_unique\";a:4:{s:7:\"columns\";a:2:{i:0;s:17:\"packing_carton_id\";i:1;s:19:\"sales_order_item_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}s:48:\"packing_carton_items_sales_order_item_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:19:\"sales_order_item_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}}s:12:\"foreign_keys\";a:2:{i:0;a:7:{s:4:\"name\";s:46:\"packing_carton_items_packing_carton_id_foreign\";s:7:\"columns\";a:1:{i:0;s:17:\"packing_carton_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:15:\"packing_cartons\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:7:\"cascade\";}i:1;a:7:{s:4:\"name\";s:48:\"packing_carton_items_sales_order_item_id_foreign\";s:7:\"columns\";a:1:{i:0;s:19:\"sales_order_item_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:16:\"sale_order_items\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}}}', 1798094236),
('laravel-cache-boost:mcp:database-schema:mysql:packing_cartons:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:1:{s:15:\"packing_cartons\";a:5:{s:7:\"columns\";a:10:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:9:\"carton_no\";a:4:{s:4:\"type\";s:11:\"varchar(30)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:14:\"sales_order_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:11:\"shipment_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:12:\"gross_weight\";a:4:{s:4:\"type\";s:13:\"decimal(10,3)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"net_weight\";a:4:{s:4:\"type\";s:13:\"decimal(10,3)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:6:\"status\";a:4:{s:4:\"type\";s:11:\"varchar(20)\";s:8:\"nullable\";b:0;s:7:\"default\";s:6:\"\'open\'\";s:14:\"auto_increment\";b:0;}s:9:\"packed_by\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:5:{s:32:\"packing_cartons_carton_no_unique\";a:4:{s:7:\"columns\";a:1:{i:0;s:9:\"carton_no\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}s:33:\"packing_cartons_packed_by_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:9:\"packed_by\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:38:\"packing_cartons_sales_order_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:14:\"sales_order_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:35:\"packing_cartons_shipment_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:11:\"shipment_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}}s:12:\"foreign_keys\";a:3:{i:0;a:7:{s:4:\"name\";s:33:\"packing_cartons_packed_by_foreign\";s:7:\"columns\";a:1:{i:0;s:9:\"packed_by\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:5:\"users\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:1;a:7:{s:4:\"name\";s:38:\"packing_cartons_sales_order_id_foreign\";s:7:\"columns\";a:1:{i:0;s:14:\"sales_order_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:12:\"sales_orders\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:2;a:7:{s:4:\"name\";s:35:\"packing_cartons_shipment_id_foreign\";s:7:\"columns\";a:1:{i:0;s:11:\"shipment_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:9:\"shipments\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"set null\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}}}', 1798092781),
('laravel-cache-boost:mcp:database-schema:mysql:product_variants:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:1:{s:16:\"product_variants\";a:5:{s:7:\"columns\";a:11:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:10:\"product_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:3:\"sku\";a:4:{s:4:\"type\";s:11:\"varchar(40)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:4:\"size\";a:4:{s:4:\"type\";s:11:\"varchar(10)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:5:\"color\";a:4:{s:4:\"type\";s:11:\"varchar(30)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:10:\"cost_price\";a:4:{s:4:\"type\";s:13:\"decimal(18,2)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:13:\"selling_price\";a:4:{s:4:\"type\";s:13:\"decimal(18,2)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:13:\"reorder_level\";a:4:{s:4:\"type\";s:7:\"int(11)\";s:8:\"nullable\";b:0;s:7:\"default\";s:1:\"0\";s:14:\"auto_increment\";b:0;}s:6:\"status\";a:4:{s:4:\"type\";s:11:\"varchar(20)\";s:8:\"nullable\";b:0;s:7:\"default\";s:8:\"\'active\'\";s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:3:{s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}s:27:\"product_variants_sku_unique\";a:4:{s:7:\"columns\";a:1:{i:0;s:3:\"sku\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}s:29:\"uq_variant_product_size_color\";a:4:{s:7:\"columns\";a:3:{i:0;s:10:\"product_id\";i:1;s:4:\"size\";i:2;s:5:\"color\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}}s:12:\"foreign_keys\";a:1:{i:0;a:7:{s:4:\"name\";s:35:\"product_variants_product_id_foreign\";s:7:\"columns\";a:1:{i:0;s:10:\"product_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:8:\"products\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:7:\"cascade\";s:9:\"on_delete\";s:8:\"restrict\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}}}', 1797998666);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-boost:mcp:database-schema:mysql:production_orders:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:1:{s:17:\"production_orders\";a:5:{s:7:\"columns\";a:15:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:13:\"production_no\";a:4:{s:4:\"type\";s:11:\"varchar(30)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:18:\"product_variant_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:19:\"source_warehouse_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:11:\"planned_qty\";a:4:{s:4:\"type\";s:7:\"int(11)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:12:\"produced_qty\";a:4:{s:4:\"type\";s:7:\"int(11)\";s:8:\"nullable\";b:0;s:7:\"default\";s:1:\"0\";s:14:\"auto_increment\";b:0;}s:11:\"wastage_qty\";a:4:{s:4:\"type\";s:7:\"int(11)\";s:8:\"nullable\";b:0;s:7:\"default\";s:1:\"0\";s:14:\"auto_increment\";b:0;}s:10:\"start_date\";a:4:{s:4:\"type\";s:4:\"date\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:8:\"due_date\";a:4:{s:4:\"type\";s:4:\"date\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:14:\"completed_date\";a:4:{s:4:\"type\";s:4:\"date\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:6:\"status\";a:4:{s:4:\"type\";s:11:\"varchar(20)\";s:8:\"nullable\";b:0;s:7:\"default\";s:9:\"\'planned\'\";s:14:\"auto_increment\";b:0;}s:10:\"created_by\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:7:\"remarks\";a:4:{s:4:\"type\";s:12:\"varchar(255)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:5:{s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}s:36:\"production_orders_created_by_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:10:\"created_by\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:38:\"production_orders_production_no_unique\";a:4:{s:7:\"columns\";a:1:{i:0;s:13:\"production_no\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}s:44:\"production_orders_product_variant_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:45:\"production_orders_source_warehouse_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:19:\"source_warehouse_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}}s:12:\"foreign_keys\";a:3:{i:0;a:7:{s:4:\"name\";s:36:\"production_orders_created_by_foreign\";s:7:\"columns\";a:1:{i:0;s:10:\"created_by\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:5:\"users\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:1;a:7:{s:4:\"name\";s:44:\"production_orders_product_variant_id_foreign\";s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:16:\"product_variants\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:2;a:7:{s:4:\"name\";s:45:\"production_orders_source_warehouse_id_foreign\";s:7:\"columns\";a:1:{i:0;s:19:\"source_warehouse_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:10:\"warehouses\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:7:\"cascade\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}}}', 1797998690),
('laravel-cache-boost:mcp:database-schema:mysql:quality_inspections:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:1:{s:19:\"quality_inspections\";a:5:{s:7:\"columns\";a:17:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:13:\"inspection_no\";a:4:{s:4:\"type\";s:11:\"varchar(30)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:15:\"inspection_type\";a:4:{s:4:\"type\";s:54:\"enum(\'incoming_material\',\'in_process\',\'final_product\')\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:22:\"purchase_order_item_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:19:\"production_order_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:11:\"material_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:18:\"product_variant_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:13:\"inspected_qty\";a:4:{s:4:\"type\";s:13:\"decimal(14,3)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:10:\"passed_qty\";a:4:{s:4:\"type\";s:13:\"decimal(14,3)\";s:8:\"nullable\";b:0;s:7:\"default\";s:5:\"0.000\";s:14:\"auto_increment\";b:0;}s:12:\"rejected_qty\";a:4:{s:4:\"type\";s:13:\"decimal(14,3)\";s:8:\"nullable\";b:0;s:7:\"default\";s:5:\"0.000\";s:14:\"auto_increment\";b:0;}s:10:\"rework_qty\";a:4:{s:4:\"type\";s:13:\"decimal(14,3)\";s:8:\"nullable\";b:0;s:7:\"default\";s:5:\"0.000\";s:14:\"auto_increment\";b:0;}s:14:\"defect_details\";a:4:{s:4:\"type\";s:4:\"text\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:7:\"remarks\";a:4:{s:4:\"type\";s:4:\"text\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:12:\"inspected_by\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:15:\"inspection_date\";a:4:{s:4:\"type\";s:4:\"date\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:8:{s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}s:40:\"quality_inspections_inspected_by_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:12:\"inspected_by\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:41:\"quality_inspections_inspection_date_index\";a:4:{s:7:\"columns\";a:1:{i:0;s:15:\"inspection_date\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:41:\"quality_inspections_inspection_type_index\";a:4:{s:7:\"columns\";a:1:{i:0;s:15:\"inspection_type\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:39:\"quality_inspections_material_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:11:\"material_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:47:\"quality_inspections_production_order_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:19:\"production_order_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:46:\"quality_inspections_product_variant_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:50:\"quality_inspections_purchase_order_item_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:22:\"purchase_order_item_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}}s:12:\"foreign_keys\";a:5:{i:0;a:7:{s:4:\"name\";s:40:\"quality_inspections_inspected_by_foreign\";s:7:\"columns\";a:1:{i:0;s:12:\"inspected_by\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:5:\"users\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:1;a:7:{s:4:\"name\";s:39:\"quality_inspections_material_id_foreign\";s:7:\"columns\";a:1:{i:0;s:11:\"material_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:9:\"materials\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:2;a:7:{s:4:\"name\";s:47:\"quality_inspections_production_order_id_foreign\";s:7:\"columns\";a:1:{i:0;s:19:\"production_order_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:17:\"production_orders\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:3;a:7:{s:4:\"name\";s:46:\"quality_inspections_product_variant_id_foreign\";s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:16:\"product_variants\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:4;a:7:{s:4:\"name\";s:50:\"quality_inspections_purchase_order_item_id_foreign\";s:7:\"columns\";a:1:{i:0;s:22:\"purchase_order_item_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:20:\"purchase_order_items\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}}}', 1797998686),
('laravel-cache-boost:mcp:database-schema:mysql:sale_order_items:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:1:{s:16:\"sale_order_items\";a:5:{s:7:\"columns\";a:11:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:14:\"sales_order_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:18:\"product_variant_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:8:\"quantity\";a:4:{s:4:\"type\";s:7:\"int(11)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:12:\"reserved_qty\";a:4:{s:4:\"type\";s:7:\"int(11)\";s:8:\"nullable\";b:0;s:7:\"default\";s:1:\"0\";s:14:\"auto_increment\";b:0;}s:11:\"shipped_qty\";a:4:{s:4:\"type\";s:7:\"int(11)\";s:8:\"nullable\";b:0;s:7:\"default\";s:1:\"0\";s:14:\"auto_increment\";b:0;}s:10:\"unit_price\";a:4:{s:4:\"type\";s:13:\"decimal(18,2)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:16:\"discount_percent\";a:4:{s:4:\"type\";s:12:\"decimal(5,2)\";s:8:\"nullable\";b:0;s:7:\"default\";s:4:\"0.00\";s:14:\"auto_increment\";b:0;}s:10:\"line_total\";a:4:{s:4:\"type\";s:13:\"decimal(18,2)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"updated_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:3:{s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}s:43:\"sale_order_items_product_variant_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:39:\"sale_order_items_sales_order_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:14:\"sales_order_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}}s:12:\"foreign_keys\";a:2:{i:0;a:7:{s:4:\"name\";s:43:\"sale_order_items_product_variant_id_foreign\";s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:16:\"product_variants\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:1;a:7:{s:4:\"name\";s:39:\"sale_order_items_sales_order_id_foreign\";s:7:\"columns\";a:1:{i:0;s:14:\"sales_order_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:12:\"sales_orders\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:7:\"cascade\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}}}', 1798094217),
('laravel-cache-boost:mcp:database-schema:mysql:stock_movements:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:1:{s:15:\"stock_movements\";a:5:{s:7:\"columns\";a:13:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:12:\"warehouse_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:11:\"material_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:18:\"product_variant_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:13:\"movement_type\";a:5:{s:4:\"type\";s:11:\"varchar(30)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;s:7:\"comment\";s:105:\"purchase_in/production_use/production_out/sale_out/transfer_in/transfer_out/adjustment/return_in/reversal\";}s:8:\"quantity\";a:5:{s:4:\"type\";s:13:\"decimal(14,3)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;s:7:\"comment\";s:33:\"Signed: IN positive, OUT negative\";}s:9:\"unit_cost\";a:4:{s:4:\"type\";s:13:\"decimal(18,2)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:14:\"reference_type\";a:5:{s:4:\"type\";s:11:\"varchar(40)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;s:7:\"comment\";s:55:\"purchase_order/production_order/sales_order/shipment/qc\";}s:12:\"reference_id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:13:\"movement_date\";a:4:{s:4:\"type\";s:8:\"datetime\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:10:\"created_by\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:7:\"remarks\";a:4:{s:4:\"type\";s:12:\"varchar(255)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:0;s:7:\"default\";s:19:\"current_timestamp()\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:7:{s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}s:16:\"sm_reference_idx\";a:4:{s:7:\"columns\";a:2:{i:0;s:14:\"reference_type\";i:1;s:12:\"reference_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:14:\"sm_wh_item_idx\";a:4:{s:7:\"columns\";a:3:{i:0;s:12:\"warehouse_id\";i:1;s:11:\"material_id\";i:2;s:18:\"product_variant_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:34:\"stock_movements_created_by_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:10:\"created_by\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:35:\"stock_movements_material_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:11:\"material_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:35:\"stock_movements_movement_date_index\";a:4:{s:7:\"columns\";a:1:{i:0;s:13:\"movement_date\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}s:42:\"stock_movements_product_variant_id_foreign\";a:4:{s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:0;s:10:\"is_primary\";b:0;}}s:12:\"foreign_keys\";a:4:{i:0;a:7:{s:4:\"name\";s:34:\"stock_movements_created_by_foreign\";s:7:\"columns\";a:1:{i:0;s:10:\"created_by\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:5:\"users\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:1;a:7:{s:4:\"name\";s:35:\"stock_movements_material_id_foreign\";s:7:\"columns\";a:1:{i:0;s:11:\"material_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:9:\"materials\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:2;a:7:{s:4:\"name\";s:42:\"stock_movements_product_variant_id_foreign\";s:7:\"columns\";a:1:{i:0;s:18:\"product_variant_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:16:\"product_variants\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}i:3;a:7:{s:4:\"name\";s:36:\"stock_movements_warehouse_id_foreign\";s:7:\"columns\";a:1:{i:0;s:12:\"warehouse_id\";}s:14:\"foreign_schema\";s:8:\"clothify\";s:13:\"foreign_table\";s:10:\"warehouses\";s:15:\"foreign_columns\";a:1:{i:0;s:2:\"id\";}s:9:\"on_update\";s:8:\"restrict\";s:9:\"on_delete\";s:8:\"restrict\";}}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:1:{i:0;O:8:\"stdClass\":2:{s:15:\"CONSTRAINT_NAME\";s:28:\"chk_stock_movements_one_item\";s:12:\"CHECK_CLAUSE\";s:55:\"`material_id` is null <> (`product_variant_id` is null)\";}}}}}', 1797998671),
('laravel-cache-boost:mcp:database-schema:mysql:warehouses:0:0:0:1', 'a:2:{s:6:\"engine\";s:5:\"mysql\";s:6:\"tables\";a:1:{s:10:\"warehouses\";a:5:{s:7:\"columns\";a:8:{s:2:\"id\";a:4:{s:4:\"type\";s:19:\"bigint(20) unsigned\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:1;}s:14:\"warehouse_name\";a:4:{s:4:\"type\";s:12:\"varchar(150)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:14:\"warehouse_code\";a:4:{s:4:\"type\";s:11:\"varchar(20)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:14:\"warehouse_type\";a:5:{s:4:\"type\";s:11:\"varchar(20)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;s:7:\"comment\";s:32:\"raw_material/finished_goods/both\";}s:7:\"address\";a:4:{s:4:\"type\";s:12:\"varchar(255)\";s:8:\"nullable\";b:0;s:7:\"default\";N;s:14:\"auto_increment\";b:0;}s:5:\"phone\";a:4:{s:4:\"type\";s:11:\"varchar(20)\";s:8:\"nullable\";b:1;s:7:\"default\";s:4:\"NULL\";s:14:\"auto_increment\";b:0;}s:6:\"status\";a:4:{s:4:\"type\";s:11:\"varchar(20)\";s:8:\"nullable\";b:0;s:7:\"default\";s:8:\"\'active\'\";s:14:\"auto_increment\";b:0;}s:10:\"created_at\";a:4:{s:4:\"type\";s:9:\"timestamp\";s:8:\"nullable\";b:0;s:7:\"default\";s:19:\"current_timestamp()\";s:14:\"auto_increment\";b:0;}}s:7:\"indexes\";a:2:{s:7:\"primary\";a:4:{s:7:\"columns\";a:1:{i:0;s:2:\"id\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:1;}s:32:\"warehouses_warehouse_code_unique\";a:4:{s:7:\"columns\";a:1:{i:0;s:14:\"warehouse_code\";}s:4:\"type\";s:5:\"btree\";s:9:\"is_unique\";b:1;s:10:\"is_primary\";b:0;}}s:12:\"foreign_keys\";a:0:{}s:8:\"triggers\";a:0:{}s:17:\"check_constraints\";a:0:{}}}}', 1797998667);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-roster:project:v3:c85bdcc9178c34e7ef2b5d4d4227aebc', 'O:26:\"Laravel\\Roster\\ProjectScan\":8:{s:8:\"basePath\";s:31:\"D:\\xampp8-2-12\\htdocs\\clothify\\\";s:3:\"php\";O:35:\"Laravel\\Roster\\Ecosystems\\Ecosystem\":2:{s:9:\"\0*\0byName\";a:119:{s:10:\"brick/math\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"brick/math\";s:10:\"\0*\0version\";s:6:\"0.14.8\";s:9:\"\0*\0source\";E:43:\"Laravel\\Roster\\Enums\\PackageSource:Composer\";s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\brick\\math\";}s:31:\"carbonphp/carbon-doctrine-types\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"carbonphp/carbon-doctrine-types\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:69:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\carbonphp\\carbon-doctrine-types\";}s:23:\"dflydev/dot-access-data\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"dflydev/dot-access-data\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\dflydev\\dot-access-data\";}s:18:\"doctrine/inflector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"doctrine/inflector\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\doctrine\\inflector\";}s:14:\"doctrine/lexer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"doctrine/lexer\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\doctrine\\lexer\";}s:29:\"dragonmantank/cron-expression\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"dragonmantank/cron-expression\";s:10:\"\0*\0version\";s:5:\"3.6.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\dragonmantank\\cron-expression\";}s:23:\"egulias/email-validator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"egulias/email-validator\";s:10:\"\0*\0version\";s:5:\"4.0.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\egulias\\email-validator\";}s:18:\"fruitcake/php-cors\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"fruitcake/php-cors\";s:10:\"\0*\0version\";s:5:\"1.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\fruitcake\\php-cors\";}s:27:\"graham-campbell/result-type\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"graham-campbell/result-type\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\graham-campbell\\result-type\";}s:17:\"guzzlehttp/guzzle\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"guzzlehttp/guzzle\";s:10:\"\0*\0version\";s:6:\"7.16.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\guzzlehttp\\guzzle\";}s:19:\"guzzlehttp/promises\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"guzzlehttp/promises\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\guzzlehttp\\promises\";}s:15:\"guzzlehttp/psr7\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"guzzlehttp/psr7\";s:10:\"\0*\0version\";s:6:\"2.13.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\guzzlehttp\\psr7\";}s:23:\"guzzlehttp/uri-template\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"guzzlehttp/uri-template\";s:10:\"\0*\0version\";s:6:\"1.0.11\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\guzzlehttp\\uri-template\";}s:17:\"laravel/framework\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"laravel/framework\";s:10:\"\0*\0version\";s:7:\"12.72.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^12.00\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\framework\";}s:15:\"laravel/prompts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"laravel/prompts\";s:10:\"\0*\0version\";s:6:\"0.3.27\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\prompts\";}s:15:\"laravel/sanctum\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"laravel/sanctum\";s:10:\"\0*\0version\";s:5:\"4.5.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^4.0\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\sanctum\";}s:28:\"laravel/serializable-closure\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"laravel/serializable-closure\";s:10:\"\0*\0version\";s:5:\"2.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\serializable-closure\";}s:14:\"laravel/tinker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"laravel/tinker\";s:10:\"\0*\0version\";s:6:\"2.11.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^2.10\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\tinker\";}s:10:\"laravel/ui\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"laravel/ui\";s:10:\"\0*\0version\";s:5:\"4.6.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^4.6\";s:7:\"\0*\0path\";s:48:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\ui\";}s:17:\"league/commonmark\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"league/commonmark\";s:10:\"\0*\0version\";s:6:\"2.10.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\league\\commonmark\";}s:13:\"league/config\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"league/config\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\league\\config\";}s:16:\"league/flysystem\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"league/flysystem\";s:10:\"\0*\0version\";s:6:\"3.36.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\league\\flysystem\";}s:22:\"league/flysystem-local\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"league/flysystem-local\";s:10:\"\0*\0version\";s:6:\"3.35.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\league\\flysystem-local\";}s:26:\"league/mime-type-detection\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"league/mime-type-detection\";s:10:\"\0*\0version\";s:6:\"1.17.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\league\\mime-type-detection\";}s:10:\"league/uri\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"league/uri\";s:10:\"\0*\0version\";s:6:\"7.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\league\\uri\";}s:21:\"league/uri-interfaces\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"league/uri-interfaces\";s:10:\"\0*\0version\";s:6:\"7.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\league\\uri-interfaces\";}s:15:\"monolog/monolog\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"monolog/monolog\";s:10:\"\0*\0version\";s:6:\"3.12.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\monolog\\monolog\";}s:13:\"nesbot/carbon\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"nesbot/carbon\";s:10:\"\0*\0version\";s:6:\"3.15.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\nesbot\\carbon\";}s:12:\"nette/schema\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"nette/schema\";s:10:\"\0*\0version\";s:5:\"1.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\nette\\schema\";}s:11:\"nette/utils\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"nette/utils\";s:10:\"\0*\0version\";s:5:\"4.1.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\nette\\utils\";}s:16:\"nikic/php-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"nikic/php-parser\";s:10:\"\0*\0version\";s:5:\"5.9.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\nikic\\php-parser\";}s:19:\"nunomaduro/termwind\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"nunomaduro/termwind\";s:10:\"\0*\0version\";s:5:\"2.4.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\nunomaduro\\termwind\";}s:19:\"phpoption/phpoption\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"phpoption/phpoption\";s:10:\"\0*\0version\";s:6:\"1.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\phpoption\\phpoption\";}s:9:\"psr/clock\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"psr/clock\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\psr\\clock\";}s:13:\"psr/container\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"psr/container\";s:10:\"\0*\0version\";s:5:\"2.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\psr\\container\";}s:20:\"psr/event-dispatcher\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"psr/event-dispatcher\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\psr\\event-dispatcher\";}s:15:\"psr/http-client\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"psr/http-client\";s:10:\"\0*\0version\";s:5:\"1.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\psr\\http-client\";}s:16:\"psr/http-factory\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/http-factory\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\psr\\http-factory\";}s:16:\"psr/http-message\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/http-message\";s:10:\"\0*\0version\";s:3:\"2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\psr\\http-message\";}s:7:\"psr/log\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"psr/log\";s:10:\"\0*\0version\";s:5:\"3.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:45:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\psr\\log\";}s:16:\"psr/simple-cache\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/simple-cache\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\psr\\simple-cache\";}s:9:\"psy/psysh\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"psy/psysh\";s:10:\"\0*\0version\";s:7:\"0.12.24\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\psy\\psysh\";}s:23:\"ralouphie/getallheaders\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"ralouphie/getallheaders\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\ralouphie\\getallheaders\";}s:17:\"ramsey/collection\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"ramsey/collection\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\ramsey\\collection\";}s:11:\"ramsey/uuid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"ramsey/uuid\";s:10:\"\0*\0version\";s:5:\"4.9.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\ramsey\\uuid\";}s:25:\"spatie/laravel-permission\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"spatie/laravel-permission\";s:10:\"\0*\0version\";s:6:\"6.25.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^6.25\";s:7:\"\0*\0path\";s:63:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\spatie\\laravel-permission\";}s:13:\"symfony/clock\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"symfony/clock\";s:10:\"\0*\0version\";s:6:\"7.4.21\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\clock\";}s:15:\"symfony/console\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/console\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\console\";}s:20:\"symfony/css-selector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"symfony/css-selector\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\css-selector\";}s:29:\"symfony/deprecation-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"symfony/deprecation-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\deprecation-contracts\";}s:21:\"symfony/error-handler\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/error-handler\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\error-handler\";}s:24:\"symfony/event-dispatcher\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"symfony/event-dispatcher\";s:10:\"\0*\0version\";s:6:\"7.4.17\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\event-dispatcher\";}s:34:\"symfony/event-dispatcher-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"symfony/event-dispatcher-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\event-dispatcher-contracts\";}s:14:\"symfony/finder\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/finder\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\finder\";}s:23:\"symfony/http-foundation\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"symfony/http-foundation\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\http-foundation\";}s:19:\"symfony/http-kernel\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"symfony/http-kernel\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\http-kernel\";}s:14:\"symfony/mailer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/mailer\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\mailer\";}s:12:\"symfony/mime\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"symfony/mime\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\mime\";}s:22:\"symfony/polyfill-ctype\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-ctype\";s:10:\"\0*\0version\";s:6:\"1.37.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-ctype\";}s:30:\"symfony/polyfill-intl-grapheme\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"symfony/polyfill-intl-grapheme\";s:10:\"\0*\0version\";s:6:\"1.43.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-intl-grapheme\";}s:25:\"symfony/polyfill-intl-idn\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/polyfill-intl-idn\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-intl-idn\";}s:32:\"symfony/polyfill-intl-normalizer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"symfony/polyfill-intl-normalizer\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-intl-normalizer\";}s:25:\"symfony/polyfill-mbstring\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/polyfill-mbstring\";s:10:\"\0*\0version\";s:6:\"1.43.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-mbstring\";}s:22:\"symfony/polyfill-php80\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php80\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-php80\";}s:22:\"symfony/polyfill-php83\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php83\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-php83\";}s:22:\"symfony/polyfill-php84\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php84\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-php84\";}s:22:\"symfony/polyfill-php85\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php85\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-php85\";}s:21:\"symfony/polyfill-time\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/polyfill-time\";s:10:\"\0*\0version\";s:6:\"1.42.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-time\";}s:21:\"symfony/polyfill-uuid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/polyfill-uuid\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\polyfill-uuid\";}s:15:\"symfony/process\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/process\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\process\";}s:15:\"symfony/routing\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/routing\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\routing\";}s:25:\"symfony/service-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/service-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\service-contracts\";}s:14:\"symfony/string\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/string\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\string\";}s:19:\"symfony/translation\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"symfony/translation\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\translation\";}s:29:\"symfony/translation-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"symfony/translation-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\translation-contracts\";}s:11:\"symfony/uid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"symfony/uid\";s:10:\"\0*\0version\";s:6:\"7.4.21\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\uid\";}s:18:\"symfony/var-dumper\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"symfony/var-dumper\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\var-dumper\";}s:33:\"tijsverkoyen/css-to-inline-styles\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"tijsverkoyen/css-to-inline-styles\";s:10:\"\0*\0version\";s:5:\"2.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\tijsverkoyen\\css-to-inline-styles\";}s:16:\"vlucas/phpdotenv\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"vlucas/phpdotenv\";s:10:\"\0*\0version\";s:5:\"5.8.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\vlucas\\phpdotenv\";}s:19:\"voku/portable-ascii\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"voku/portable-ascii\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\voku\\portable-ascii\";}s:15:\"composer/semver\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"composer/semver\";s:10:\"\0*\0version\";s:5:\"3.6.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\composer\\semver\";}s:14:\"fakerphp/faker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"fakerphp/faker\";s:10:\"\0*\0version\";s:6:\"1.24.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^1.23\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\fakerphp\\faker\";}s:11:\"filp/whoops\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"filp/whoops\";s:10:\"\0*\0version\";s:6:\"2.19.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\filp\\whoops\";}s:21:\"hamcrest/hamcrest-php\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"hamcrest/hamcrest-php\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\hamcrest\\hamcrest-php\";}s:13:\"laravel/boost\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"laravel/boost\";s:10:\"\0*\0version\";s:6:\"2.10.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^2.10\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\boost\";}s:14:\"laravel/breeze\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"laravel/breeze\";s:10:\"\0*\0version\";s:5:\"2.4.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^2.4\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\breeze\";}s:11:\"laravel/mcp\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"laravel/mcp\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\mcp\";}s:12:\"laravel/pail\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"laravel/pail\";s:10:\"\0*\0version\";s:5:\"1.3.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^1.2.5\";s:7:\"\0*\0path\";s:50:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\pail\";}s:12:\"laravel/pint\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"laravel/pint\";s:10:\"\0*\0version\";s:6:\"1.30.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^1.27\";s:7:\"\0*\0path\";s:50:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\pint\";}s:14:\"laravel/roster\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"laravel/roster\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\laravel\\roster\";}s:15:\"mockery/mockery\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"mockery/mockery\";s:10:\"\0*\0version\";s:6:\"1.6.15\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^1.6\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\mockery\\mockery\";}s:17:\"myclabs/deep-copy\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"myclabs/deep-copy\";s:10:\"\0*\0version\";s:6:\"1.14.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\myclabs\\deep-copy\";}s:20:\"nunomaduro/collision\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"nunomaduro/collision\";s:10:\"\0*\0version\";s:5:\"8.9.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^8.6\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\nunomaduro\\collision\";}s:16:\"phar-io/manifest\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"phar-io/manifest\";s:10:\"\0*\0version\";s:5:\"2.0.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\phar-io\\manifest\";}s:15:\"phar-io/version\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"phar-io/version\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\phar-io\\version\";}s:25:\"phpunit/php-code-coverage\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-code-coverage\";s:10:\"\0*\0version\";s:7:\"11.0.12\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\phpunit\\php-code-coverage\";}s:25:\"phpunit/php-file-iterator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-file-iterator\";s:10:\"\0*\0version\";s:5:\"5.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\phpunit\\php-file-iterator\";}s:19:\"phpunit/php-invoker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"phpunit/php-invoker\";s:10:\"\0*\0version\";s:5:\"5.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\phpunit\\php-invoker\";}s:25:\"phpunit/php-text-template\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-text-template\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\phpunit\\php-text-template\";}s:17:\"phpunit/php-timer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"phpunit/php-timer\";s:10:\"\0*\0version\";s:5:\"7.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\phpunit\\php-timer\";}s:15:\"phpunit/phpunit\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"phpunit/phpunit\";s:10:\"\0*\0version\";s:7:\"11.5.57\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^11.5.3\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\phpunit\\phpunit\";}s:20:\"sebastian/cli-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/cli-parser\";s:10:\"\0*\0version\";s:5:\"3.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\cli-parser\";}s:19:\"sebastian/code-unit\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"sebastian/code-unit\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\code-unit\";}s:34:\"sebastian/code-unit-reverse-lookup\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"sebastian/code-unit-reverse-lookup\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\code-unit-reverse-lookup\";}s:20:\"sebastian/comparator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/comparator\";s:10:\"\0*\0version\";s:5:\"6.3.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\comparator\";}s:20:\"sebastian/complexity\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/complexity\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\complexity\";}s:14:\"sebastian/diff\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"sebastian/diff\";s:10:\"\0*\0version\";s:5:\"6.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\diff\";}s:21:\"sebastian/environment\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"sebastian/environment\";s:10:\"\0*\0version\";s:5:\"7.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\environment\";}s:18:\"sebastian/exporter\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"sebastian/exporter\";s:10:\"\0*\0version\";s:5:\"6.3.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\exporter\";}s:22:\"sebastian/global-state\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"sebastian/global-state\";s:10:\"\0*\0version\";s:5:\"7.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\global-state\";}s:23:\"sebastian/lines-of-code\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"sebastian/lines-of-code\";s:10:\"\0*\0version\";s:5:\"3.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\lines-of-code\";}s:27:\"sebastian/object-enumerator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"sebastian/object-enumerator\";s:10:\"\0*\0version\";s:5:\"6.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\object-enumerator\";}s:26:\"sebastian/object-reflector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"sebastian/object-reflector\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\object-reflector\";}s:27:\"sebastian/recursion-context\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"sebastian/recursion-context\";s:10:\"\0*\0version\";s:5:\"6.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\recursion-context\";}s:14:\"sebastian/type\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"sebastian/type\";s:10:\"\0*\0version\";s:5:\"5.1.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\type\";}s:17:\"sebastian/version\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"sebastian/version\";s:10:\"\0*\0version\";s:5:\"5.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\sebastian\\version\";}s:28:\"staabm/side-effects-detector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"staabm/side-effects-detector\";s:10:\"\0*\0version\";s:5:\"1.0.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\staabm\\side-effects-detector\";}s:12:\"symfony/yaml\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"symfony/yaml\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\symfony\\yaml\";}s:17:\"theseer/tokenizer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"theseer/tokenizer\";s:10:\"\0*\0version\";s:5:\"1.3.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\vendor\\theseer\\tokenizer\";}}s:11:\"\0*\0packages\";O:32:\"Laravel\\Roster\\PackageCollection\":2:{s:8:\"\0*\0items\";a:119:{i:0;r:5;i:1;r:13;i:2;r:21;i:3;r:29;i:4;r:37;i:5;r:45;i:6;r:53;i:7;r:61;i:8;r:69;i:9;r:77;i:10;r:85;i:11;r:93;i:12;r:101;i:13;r:109;i:14;r:117;i:15;r:125;i:16;r:133;i:17;r:141;i:18;r:149;i:19;r:157;i:20;r:165;i:21;r:173;i:22;r:181;i:23;r:189;i:24;r:197;i:25;r:205;i:26;r:213;i:27;r:221;i:28;r:229;i:29;r:237;i:30;r:245;i:31;r:253;i:32;r:261;i:33;r:269;i:34;r:277;i:35;r:285;i:36;r:293;i:37;r:301;i:38;r:309;i:39;r:317;i:40;r:325;i:41;r:333;i:42;r:341;i:43;r:349;i:44;r:357;i:45;r:365;i:46;r:373;i:47;r:381;i:48;r:389;i:49;r:397;i:50;r:405;i:51;r:413;i:52;r:421;i:53;r:429;i:54;r:437;i:55;r:445;i:56;r:453;i:57;r:461;i:58;r:469;i:59;r:477;i:60;r:485;i:61;r:493;i:62;r:501;i:63;r:509;i:64;r:517;i:65;r:525;i:66;r:533;i:67;r:541;i:68;r:549;i:69;r:557;i:70;r:565;i:71;r:573;i:72;r:581;i:73;r:589;i:74;r:597;i:75;r:605;i:76;r:613;i:77;r:621;i:78;r:629;i:79;r:637;i:80;r:645;i:81;r:653;i:82;r:661;i:83;r:669;i:84;r:677;i:85;r:685;i:86;r:693;i:87;r:701;i:88;r:709;i:89;r:717;i:90;r:725;i:91;r:733;i:92;r:741;i:93;r:749;i:94;r:757;i:95;r:765;i:96;r:773;i:97;r:781;i:98;r:789;i:99;r:797;i:100;r:805;i:101;r:813;i:102;r:821;i:103;r:829;i:104;r:837;i:105;r:845;i:106;r:853;i:107;r:861;i:108;r:869;i:109;r:877;i:110;r:885;i:111;r:893;i:112;r:901;i:113;r:909;i:114;r:917;i:115;r:925;i:116;r:933;i:117;r:941;i:118;r:949;}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:2:\"js\";O:37:\"Laravel\\Roster\\Ecosystems\\JsEcosystem\":3:{s:9:\"\0*\0byName\";a:236:{s:24:\"@alcalzone/ansi-tokenize\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"@alcalzone/ansi-tokenize\";s:10:\"\0*\0version\";s:5:\"0.3.1\";s:9:\"\0*\0source\";E:38:\"Laravel\\Roster\\Enums\\PackageSource:Npm\";s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@alcalzone\\ansi-tokenize\";}s:18:\"@laravel/multiplex\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"@laravel/multiplex\";s:10:\"\0*\0version\";s:5:\"0.4.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^0.4.1\";s:7:\"\0*\0path\";s:62:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@laravel\\multiplex\";}s:10:\"agent-base\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"agent-base\";s:10:\"\0*\0version\";s:5:\"6.0.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\agent-base\";}s:12:\"ansi-escapes\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"ansi-escapes\";s:10:\"\0*\0version\";s:5:\"7.3.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\ansi-escapes\";}s:10:\"ansi-regex\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"ansi-regex\";s:10:\"\0*\0version\";s:5:\"6.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\ansi-regex\";}s:11:\"ansi-styles\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"ansi-styles\";s:10:\"\0*\0version\";s:5:\"7.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\ansi-styles\";}s:8:\"asynckit\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"asynckit\";s:10:\"\0*\0version\";s:5:\"0.4.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\asynckit\";}s:9:\"auto-bind\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"auto-bind\";s:10:\"\0*\0version\";s:5:\"5.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\auto-bind\";}s:5:\"axios\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"axios\";s:10:\"\0*\0version\";s:6:\"1.21.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^1.21.1\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\axios\";}s:23:\"call-bind-apply-helpers\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"call-bind-apply-helpers\";s:10:\"\0*\0version\";s:5:\"1.0.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\call-bind-apply-helpers\";}s:5:\"chalk\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"chalk\";s:10:\"\0*\0version\";s:5:\"5.6.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\chalk\";}s:9:\"cli-boxes\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"cli-boxes\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\cli-boxes\";}s:10:\"cli-cursor\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"cli-cursor\";s:10:\"\0*\0version\";s:5:\"4.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\cli-cursor\";}s:12:\"cli-truncate\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"cli-truncate\";s:10:\"\0*\0version\";s:5:\"6.2.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\cli-truncate\";}s:12:\"code-excerpt\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"code-excerpt\";s:10:\"\0*\0version\";s:5:\"4.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\code-excerpt\";}s:15:\"combined-stream\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"combined-stream\";s:10:\"\0*\0version\";s:5:\"1.0.8\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\combined-stream\";}s:9:\"commander\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"commander\";s:10:\"\0*\0version\";s:6:\"15.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\commander\";}s:17:\"convert-to-spaces\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"convert-to-spaces\";s:10:\"\0*\0version\";s:5:\"2.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\convert-to-spaces\";}s:5:\"debug\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"debug\";s:10:\"\0*\0version\";s:5:\"4.4.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\debug\";}s:14:\"delayed-stream\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"delayed-stream\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\delayed-stream\";}s:12:\"dunder-proto\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"dunder-proto\";s:10:\"\0*\0version\";s:5:\"1.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\dunder-proto\";}s:11:\"environment\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"environment\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\environment\";}s:18:\"es-define-property\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"es-define-property\";s:10:\"\0*\0version\";s:5:\"1.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\es-define-property\";}s:9:\"es-errors\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"es-errors\";s:10:\"\0*\0version\";s:5:\"1.3.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\es-errors\";}s:15:\"es-object-atoms\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"es-object-atoms\";s:10:\"\0*\0version\";s:5:\"1.1.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\es-object-atoms\";}s:18:\"es-set-tostringtag\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"es-set-tostringtag\";s:10:\"\0*\0version\";s:5:\"2.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\es-set-tostringtag\";}s:10:\"es-toolkit\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"es-toolkit\";s:10:\"\0*\0version\";s:6:\"1.53.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\es-toolkit\";}s:20:\"escape-string-regexp\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"escape-string-regexp\";s:10:\"\0*\0version\";s:5:\"2.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\escape-string-regexp\";}s:16:\"follow-redirects\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"follow-redirects\";s:10:\"\0*\0version\";s:6:\"1.16.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\follow-redirects\";}s:9:\"form-data\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"form-data\";s:10:\"\0*\0version\";s:5:\"4.0.6\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\form-data\";}s:13:\"function-bind\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"function-bind\";s:10:\"\0*\0version\";s:5:\"1.1.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\function-bind\";}s:20:\"get-east-asian-width\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"get-east-asian-width\";s:10:\"\0*\0version\";s:5:\"1.7.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\get-east-asian-width\";}s:13:\"get-intrinsic\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"get-intrinsic\";s:10:\"\0*\0version\";s:5:\"1.3.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\get-intrinsic\";}s:9:\"get-proto\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"get-proto\";s:10:\"\0*\0version\";s:5:\"1.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\get-proto\";}s:4:\"gopd\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"gopd\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\gopd\";}s:11:\"has-symbols\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"has-symbols\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\has-symbols\";}s:15:\"has-tostringtag\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"has-tostringtag\";s:10:\"\0*\0version\";s:5:\"1.0.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\has-tostringtag\";}s:6:\"hasown\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:6:\"hasown\";s:10:\"\0*\0version\";s:5:\"2.0.4\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\hasown\";}s:17:\"https-proxy-agent\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"https-proxy-agent\";s:10:\"\0*\0version\";s:5:\"5.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\https-proxy-agent\";}s:13:\"indent-string\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"indent-string\";s:10:\"\0*\0version\";s:5:\"5.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\indent-string\";}s:3:\"ink\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:3:\"ink\";s:10:\"\0*\0version\";s:5:\"7.1.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\ink\";}s:23:\"is-fullwidth-code-point\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"is-fullwidth-code-point\";s:10:\"\0*\0version\";s:5:\"5.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\is-fullwidth-code-point\";}s:8:\"is-in-ci\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"is-in-ci\";s:10:\"\0*\0version\";s:5:\"2.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\is-in-ci\";}s:15:\"math-intrinsics\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"math-intrinsics\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\math-intrinsics\";}s:7:\"mime-db\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"mime-db\";s:10:\"\0*\0version\";s:6:\"1.52.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\mime-db\";}s:10:\"mime-types\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"mime-types\";s:10:\"\0*\0version\";s:6:\"2.1.35\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\mime-types\";}s:8:\"mimic-fn\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"mimic-fn\";s:10:\"\0*\0version\";s:5:\"2.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\mimic-fn\";}s:2:\"ms\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:2:\"ms\";s:10:\"\0*\0version\";s:5:\"2.1.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\ms\";}s:7:\"onetime\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"onetime\";s:10:\"\0*\0version\";s:5:\"5.1.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\onetime\";}s:13:\"patch-console\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"patch-console\";s:10:\"\0*\0version\";s:5:\"2.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\patch-console\";}s:14:\"proxy-from-env\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"proxy-from-env\";s:10:\"\0*\0version\";s:5:\"2.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\proxy-from-env\";}s:5:\"react\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"react\";s:10:\"\0*\0version\";s:6:\"19.3.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\react\";}s:16:\"react-reconciler\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"react-reconciler\";s:10:\"\0*\0version\";s:6:\"0.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\react-reconciler\";}s:14:\"restore-cursor\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"restore-cursor\";s:10:\"\0*\0version\";s:5:\"4.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\restore-cursor\";}s:9:\"scheduler\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"scheduler\";s:10:\"\0*\0version\";s:6:\"0.27.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\scheduler\";}s:11:\"signal-exit\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"signal-exit\";s:10:\"\0*\0version\";s:5:\"3.0.7\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\signal-exit\";}s:10:\"slice-ansi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"slice-ansi\";s:10:\"\0*\0version\";s:5:\"9.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\slice-ansi\";}s:11:\"stack-utils\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"stack-utils\";s:10:\"\0*\0version\";s:5:\"2.0.6\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\stack-utils\";}s:12:\"string-width\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"string-width\";s:10:\"\0*\0version\";s:5:\"8.3.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\string-width\";}s:10:\"strip-ansi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"strip-ansi\";s:10:\"\0*\0version\";s:5:\"7.2.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\strip-ansi\";}s:10:\"tagged-tag\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"tagged-tag\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\tagged-tag\";}s:13:\"terminal-size\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"terminal-size\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\terminal-size\";}s:9:\"type-fest\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"type-fest\";s:10:\"\0*\0version\";s:6:\"5.10.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\type-fest\";}s:11:\"widest-line\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"widest-line\";s:10:\"\0*\0version\";s:5:\"6.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\widest-line\";}s:9:\"wrap-ansi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"wrap-ansi\";s:10:\"\0*\0version\";s:6:\"10.0.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\wrap-ansi\";}s:2:\"ws\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:2:\"ws\";s:10:\"\0*\0version\";s:6:\"8.23.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\ws\";}s:11:\"yoga-layout\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"yoga-layout\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\yoga-layout\";}s:16:\"@alloc/quick-lru\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"@alloc/quick-lru\";s:10:\"\0*\0version\";s:5:\"5.3.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@alloc\\quick-lru\";}s:12:\"@emnapi/core\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"@emnapi/core\";s:10:\"\0*\0version\";s:12:\"2.0.0-beta.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@emnapi\\core\";}s:15:\"@emnapi/runtime\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"@emnapi/runtime\";s:10:\"\0*\0version\";s:12:\"2.0.0-beta.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@emnapi\\runtime\";}s:20:\"@emnapi/wasi-threads\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"@emnapi/wasi-threads\";s:10:\"\0*\0version\";s:5:\"2.2.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@emnapi\\wasi-threads\";}s:23:\"@jridgewell/gen-mapping\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"@jridgewell/gen-mapping\";s:10:\"\0*\0version\";s:6:\"0.3.13\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@jridgewell\\gen-mapping\";}s:21:\"@jridgewell/remapping\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"@jridgewell/remapping\";s:10:\"\0*\0version\";s:5:\"2.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@jridgewell\\remapping\";}s:23:\"@jridgewell/resolve-uri\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"@jridgewell/resolve-uri\";s:10:\"\0*\0version\";s:5:\"3.1.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@jridgewell\\resolve-uri\";}s:27:\"@jridgewell/sourcemap-codec\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"@jridgewell/sourcemap-codec\";s:10:\"\0*\0version\";s:5:\"1.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@jridgewell\\sourcemap-codec\";}s:25:\"@jridgewell/trace-mapping\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"@jridgewell/trace-mapping\";s:10:\"\0*\0version\";s:6:\"0.3.31\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:69:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@jridgewell\\trace-mapping\";}s:21:\"@napi-rs/wasm-runtime\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"@napi-rs/wasm-runtime\";s:10:\"\0*\0version\";s:5:\"1.2.6\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@napi-rs\\wasm-runtime\";}s:19:\"@nodelib/fs.scandir\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"@nodelib/fs.scandir\";s:10:\"\0*\0version\";s:5:\"2.1.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@nodelib\\fs.scandir\";}s:16:\"@nodelib/fs.stat\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"@nodelib/fs.stat\";s:10:\"\0*\0version\";s:5:\"2.0.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@nodelib\\fs.stat\";}s:16:\"@nodelib/fs.walk\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"@nodelib/fs.walk\";s:10:\"\0*\0version\";s:5:\"1.2.8\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@nodelib\\fs.walk\";}s:18:\"@oxc-project/types\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"@oxc-project/types\";s:10:\"\0*\0version\";s:7:\"0.156.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@oxc-project\\types\";}s:15:\"@parcel/watcher\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"@parcel/watcher\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher\";}s:29:\"@parcel/watcher-android-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"@parcel/watcher-android-arm64\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:73:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-android-arm64\";}s:28:\"@parcel/watcher-darwin-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"@parcel/watcher-darwin-arm64\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-darwin-arm64\";}s:26:\"@parcel/watcher-darwin-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"@parcel/watcher-darwin-x64\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-darwin-x64\";}s:27:\"@parcel/watcher-freebsd-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"@parcel/watcher-freebsd-x64\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-freebsd-x64\";}s:31:\"@parcel/watcher-linux-arm-glibc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"@parcel/watcher-linux-arm-glibc\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-linux-arm-glibc\";}s:30:\"@parcel/watcher-linux-arm-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"@parcel/watcher-linux-arm-musl\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:74:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-linux-arm-musl\";}s:33:\"@parcel/watcher-linux-arm64-glibc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@parcel/watcher-linux-arm64-glibc\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-linux-arm64-glibc\";}s:32:\"@parcel/watcher-linux-arm64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"@parcel/watcher-linux-arm64-musl\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-linux-arm64-musl\";}s:31:\"@parcel/watcher-linux-x64-glibc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"@parcel/watcher-linux-x64-glibc\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-linux-x64-glibc\";}s:30:\"@parcel/watcher-linux-x64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"@parcel/watcher-linux-x64-musl\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:74:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-linux-x64-musl\";}s:27:\"@parcel/watcher-win32-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"@parcel/watcher-win32-arm64\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-win32-arm64\";}s:25:\"@parcel/watcher-win32-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"@parcel/watcher-win32-x64\";s:10:\"\0*\0version\";s:5:\"2.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:69:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@parcel\\watcher-win32-x64\";}s:14:\"@popperjs/core\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"@popperjs/core\";s:10:\"\0*\0version\";s:6:\"2.11.8\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^2.11.6\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@popperjs\\core\";}s:34:\"@rolldown/binding-android-arm-eabi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"@rolldown/binding-android-arm-eabi\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:78:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-android-arm-eabi\";}s:31:\"@rolldown/binding-android-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"@rolldown/binding-android-arm64\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-android-arm64\";}s:30:\"@rolldown/binding-darwin-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"@rolldown/binding-darwin-arm64\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:74:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-darwin-arm64\";}s:28:\"@rolldown/binding-darwin-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"@rolldown/binding-darwin-x64\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-darwin-x64\";}s:29:\"@rolldown/binding-freebsd-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"@rolldown/binding-freebsd-x64\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:73:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-freebsd-x64\";}s:37:\"@rolldown/binding-linux-arm-gnueabihf\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:37:\"@rolldown/binding-linux-arm-gnueabihf\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:81:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-linux-arm-gnueabihf\";}s:33:\"@rolldown/binding-linux-arm64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@rolldown/binding-linux-arm64-gnu\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-linux-arm64-gnu\";}s:34:\"@rolldown/binding-linux-arm64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"@rolldown/binding-linux-arm64-musl\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:78:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-linux-arm64-musl\";}s:33:\"@rolldown/binding-linux-ppc64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@rolldown/binding-linux-ppc64-gnu\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-linux-ppc64-gnu\";}s:33:\"@rolldown/binding-linux-s390x-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@rolldown/binding-linux-s390x-gnu\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-linux-s390x-gnu\";}s:31:\"@rolldown/binding-linux-x64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"@rolldown/binding-linux-x64-gnu\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-linux-x64-gnu\";}s:32:\"@rolldown/binding-linux-x64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"@rolldown/binding-linux-x64-musl\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-linux-x64-musl\";}s:35:\"@rolldown/binding-openharmony-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:35:\"@rolldown/binding-openharmony-arm64\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:79:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-openharmony-arm64\";}s:29:\"@rolldown/binding-wasm32-wasi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"@rolldown/binding-wasm32-wasi\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:73:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-wasm32-wasi\";}s:34:\"@rolldown/binding-win32-arm64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"@rolldown/binding-win32-arm64-msvc\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:78:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-win32-arm64-msvc\";}s:32:\"@rolldown/binding-win32-x64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"@rolldown/binding-win32-x64-msvc\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\binding-win32-x64-msvc\";}s:21:\"@rolldown/pluginutils\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"@rolldown/pluginutils\";s:10:\"\0*\0version\";s:5:\"1.1.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@rolldown\\pluginutils\";}s:18:\"@tailwindcss/forms\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"@tailwindcss/forms\";s:10:\"\0*\0version\";s:6:\"0.5.11\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^0.5.2\";s:7:\"\0*\0path\";s:62:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\forms\";}s:17:\"@tailwindcss/node\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"@tailwindcss/node\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\node\";}s:18:\"@tailwindcss/oxide\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"@tailwindcss/oxide\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide\";}s:32:\"@tailwindcss/oxide-android-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"@tailwindcss/oxide-android-arm64\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-android-arm64\";}s:31:\"@tailwindcss/oxide-darwin-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"@tailwindcss/oxide-darwin-arm64\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-darwin-arm64\";}s:29:\"@tailwindcss/oxide-darwin-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"@tailwindcss/oxide-darwin-x64\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:73:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-darwin-x64\";}s:30:\"@tailwindcss/oxide-freebsd-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"@tailwindcss/oxide-freebsd-x64\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:74:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-freebsd-x64\";}s:38:\"@tailwindcss/oxide-linux-arm-gnueabihf\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:38:\"@tailwindcss/oxide-linux-arm-gnueabihf\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:82:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-linux-arm-gnueabihf\";}s:34:\"@tailwindcss/oxide-linux-arm64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"@tailwindcss/oxide-linux-arm64-gnu\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:78:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-linux-arm64-gnu\";}s:35:\"@tailwindcss/oxide-linux-arm64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:35:\"@tailwindcss/oxide-linux-arm64-musl\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:79:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-linux-arm64-musl\";}s:32:\"@tailwindcss/oxide-linux-x64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"@tailwindcss/oxide-linux-x64-gnu\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-linux-x64-gnu\";}s:33:\"@tailwindcss/oxide-linux-x64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@tailwindcss/oxide-linux-x64-musl\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-linux-x64-musl\";}s:30:\"@tailwindcss/oxide-wasm32-wasi\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"@tailwindcss/oxide-wasm32-wasi\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:74:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-wasm32-wasi\";}s:35:\"@tailwindcss/oxide-win32-arm64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:35:\"@tailwindcss/oxide-win32-arm64-msvc\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:79:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-win32-arm64-msvc\";}s:33:\"@tailwindcss/oxide-win32-x64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"@tailwindcss/oxide-win32-x64-msvc\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\oxide-win32-x64-msvc\";}s:17:\"@tailwindcss/vite\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"@tailwindcss/vite\";s:10:\"\0*\0version\";s:5:\"4.3.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^4.0.0\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tailwindcss\\vite\";}s:16:\"@tybys/wasm-util\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"@tybys/wasm-util\";s:10:\"\0*\0version\";s:6:\"0.10.4\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@tybys\\wasm-util\";}s:15:\"@vue/reactivity\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"@vue/reactivity\";s:10:\"\0*\0version\";s:6:\"3.5.45\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@vue\\reactivity\";}s:11:\"@vue/shared\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"@vue/shared\";s:10:\"\0*\0version\";s:6:\"3.5.45\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\@vue\\shared\";}s:8:\"alpinejs\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"alpinejs\";s:10:\"\0*\0version\";s:6:\"3.17.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^3.4.2\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\alpinejs\";}s:11:\"any-promise\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"any-promise\";s:10:\"\0*\0version\";s:5:\"1.3.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\any-promise\";}s:8:\"anymatch\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"anymatch\";s:10:\"\0*\0version\";s:5:\"3.1.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\anymatch\";}s:3:\"arg\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:3:\"arg\";s:10:\"\0*\0version\";s:5:\"5.0.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\arg\";}s:12:\"autoprefixer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"autoprefixer\";s:10:\"\0*\0version\";s:6:\"10.6.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^10.4.2\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\autoprefixer\";}s:24:\"baseline-browser-mapping\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"baseline-browser-mapping\";s:10:\"\0*\0version\";s:7:\"2.11.37\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\baseline-browser-mapping\";}s:17:\"binary-extensions\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"binary-extensions\";s:10:\"\0*\0version\";s:5:\"2.3.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\binary-extensions\";}s:9:\"bootstrap\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"bootstrap\";s:10:\"\0*\0version\";s:5:\"5.3.9\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^5.2.3\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\bootstrap\";}s:6:\"braces\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:6:\"braces\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\braces\";}s:12:\"browserslist\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"browserslist\";s:10:\"\0*\0version\";s:6:\"4.29.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\browserslist\";}s:13:\"camelcase-css\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"camelcase-css\";s:10:\"\0*\0version\";s:5:\"2.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\camelcase-css\";}s:12:\"caniuse-lite\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"caniuse-lite\";s:10:\"\0*\0version\";s:12:\"1.0.30001826\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\caniuse-lite\";}s:8:\"chokidar\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"chokidar\";s:10:\"\0*\0version\";s:5:\"3.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\chokidar\";}s:5:\"cliui\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"cliui\";s:10:\"\0*\0version\";s:5:\"9.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\cliui\";}s:12:\"concurrently\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"concurrently\";s:10:\"\0*\0version\";s:6:\"10.0.7\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^10.0.3\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\concurrently\";}s:11:\"detect-libc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"detect-libc\";s:10:\"\0*\0version\";s:5:\"2.1.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\detect-libc\";}s:10:\"didyoumean\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"didyoumean\";s:10:\"\0*\0version\";s:5:\"1.2.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\didyoumean\";}s:3:\"dlv\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:3:\"dlv\";s:10:\"\0*\0version\";s:5:\"1.1.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\dlv\";}s:20:\"electron-to-chromium\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"electron-to-chromium\";s:10:\"\0*\0version\";s:7:\"1.5.486\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\electron-to-chromium\";}s:11:\"emoji-regex\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"emoji-regex\";s:10:\"\0*\0version\";s:6:\"10.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\emoji-regex\";}s:16:\"enhanced-resolve\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"enhanced-resolve\";s:10:\"\0*\0version\";s:6:\"5.27.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\enhanced-resolve\";}s:8:\"escalade\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"escalade\";s:10:\"\0*\0version\";s:5:\"3.2.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\escalade\";}s:9:\"fast-glob\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"fast-glob\";s:10:\"\0*\0version\";s:5:\"3.3.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\fast-glob\";}s:5:\"fastq\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"fastq\";s:10:\"\0*\0version\";s:6:\"1.20.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\fastq\";}s:10:\"fill-range\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"fill-range\";s:10:\"\0*\0version\";s:5:\"7.1.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\fill-range\";}s:11:\"fraction.js\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"fraction.js\";s:10:\"\0*\0version\";s:5:\"5.3.4\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\fraction.js\";}s:8:\"fsevents\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"fsevents\";s:10:\"\0*\0version\";s:5:\"2.3.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\fsevents\";}s:15:\"get-caller-file\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"get-caller-file\";s:10:\"\0*\0version\";s:5:\"2.0.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\get-caller-file\";}s:11:\"glob-parent\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"glob-parent\";s:10:\"\0*\0version\";s:5:\"6.0.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\glob-parent\";}s:11:\"graceful-fs\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"graceful-fs\";s:10:\"\0*\0version\";s:6:\"4.2.12\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\graceful-fs\";}s:9:\"immutable\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"immutable\";s:10:\"\0*\0version\";s:5:\"5.2.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\immutable\";}s:14:\"is-binary-path\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"is-binary-path\";s:10:\"\0*\0version\";s:5:\"2.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\is-binary-path\";}s:14:\"is-core-module\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"is-core-module\";s:10:\"\0*\0version\";s:6:\"2.18.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\is-core-module\";}s:10:\"is-extglob\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"is-extglob\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\is-extglob\";}s:7:\"is-glob\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"is-glob\";s:10:\"\0*\0version\";s:5:\"4.0.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\is-glob\";}s:9:\"is-number\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"is-number\";s:10:\"\0*\0version\";s:5:\"7.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\is-number\";}s:4:\"jiti\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"jiti\";s:10:\"\0*\0version\";s:5:\"2.7.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\jiti\";}s:19:\"laravel-vite-plugin\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"laravel-vite-plugin\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^3.1\";s:7:\"\0*\0path\";s:63:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\laravel-vite-plugin\";}s:12:\"lightningcss\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"lightningcss\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss\";}s:26:\"lightningcss-android-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"lightningcss-android-arm64\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-android-arm64\";}s:25:\"lightningcss-darwin-arm64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"lightningcss-darwin-arm64\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:69:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-darwin-arm64\";}s:23:\"lightningcss-darwin-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"lightningcss-darwin-x64\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-darwin-x64\";}s:24:\"lightningcss-freebsd-x64\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"lightningcss-freebsd-x64\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-freebsd-x64\";}s:32:\"lightningcss-linux-arm-gnueabihf\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"lightningcss-linux-arm-gnueabihf\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-linux-arm-gnueabihf\";}s:28:\"lightningcss-linux-arm64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"lightningcss-linux-arm64-gnu\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-linux-arm64-gnu\";}s:29:\"lightningcss-linux-arm64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"lightningcss-linux-arm64-musl\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:73:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-linux-arm64-musl\";}s:26:\"lightningcss-linux-x64-gnu\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"lightningcss-linux-x64-gnu\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-linux-x64-gnu\";}s:27:\"lightningcss-linux-x64-musl\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"lightningcss-linux-x64-musl\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-linux-x64-musl\";}s:29:\"lightningcss-win32-arm64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"lightningcss-win32-arm64-msvc\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:73:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-win32-arm64-msvc\";}s:27:\"lightningcss-win32-x64-msvc\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"lightningcss-win32-x64-msvc\";s:10:\"\0*\0version\";s:6:\"1.33.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lightningcss-win32-x64-msvc\";}s:9:\"lilconfig\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"lilconfig\";s:10:\"\0*\0version\";s:5:\"3.1.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lilconfig\";}s:17:\"lines-and-columns\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"lines-and-columns\";s:10:\"\0*\0version\";s:5:\"1.2.4\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\lines-and-columns\";}s:12:\"magic-string\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"magic-string\";s:10:\"\0*\0version\";s:5:\"1.4.5\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\magic-string\";}s:6:\"merge2\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:6:\"merge2\";s:10:\"\0*\0version\";s:5:\"1.4.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\merge2\";}s:10:\"micromatch\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"micromatch\";s:10:\"\0*\0version\";s:5:\"4.0.8\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\micromatch\";}s:17:\"mini-svg-data-uri\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"mini-svg-data-uri\";s:10:\"\0*\0version\";s:5:\"1.4.4\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\mini-svg-data-uri\";}s:2:\"mz\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:2:\"mz\";s:10:\"\0*\0version\";s:5:\"2.7.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\mz\";}s:6:\"nanoid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:6:\"nanoid\";s:10:\"\0*\0version\";s:6:\"3.3.20\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\nanoid\";}s:14:\"node-addon-api\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"node-addon-api\";s:10:\"\0*\0version\";s:5:\"7.1.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\node-addon-api\";}s:13:\"node-releases\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"node-releases\";s:10:\"\0*\0version\";s:6:\"2.0.64\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\node-releases\";}s:14:\"normalize-path\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"normalize-path\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\normalize-path\";}s:13:\"object-assign\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"object-assign\";s:10:\"\0*\0version\";s:5:\"4.1.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\object-assign\";}s:11:\"object-hash\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"object-hash\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\object-hash\";}s:10:\"path-parse\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"path-parse\";s:10:\"\0*\0version\";s:5:\"1.0.7\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\path-parse\";}s:10:\"picocolors\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"picocolors\";s:10:\"\0*\0version\";s:5:\"1.1.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\picocolors\";}s:9:\"picomatch\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"picomatch\";s:10:\"\0*\0version\";s:5:\"2.3.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\picomatch\";}s:7:\"pirates\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"pirates\";s:10:\"\0*\0version\";s:5:\"4.0.7\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\pirates\";}s:7:\"postcss\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"postcss\";s:10:\"\0*\0version\";s:6:\"8.5.33\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^8.4.31\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\postcss\";}s:14:\"postcss-import\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"postcss-import\";s:10:\"\0*\0version\";s:6:\"15.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\postcss-import\";}s:10:\"postcss-js\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"postcss-js\";s:10:\"\0*\0version\";s:5:\"4.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\postcss-js\";}s:19:\"postcss-load-config\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"postcss-load-config\";s:10:\"\0*\0version\";s:5:\"6.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\postcss-load-config\";}s:14:\"postcss-nested\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"postcss-nested\";s:10:\"\0*\0version\";s:5:\"6.2.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\postcss-nested\";}s:23:\"postcss-selector-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"postcss-selector-parser\";s:10:\"\0*\0version\";s:5:\"6.1.6\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\postcss-selector-parser\";}s:20:\"postcss-value-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"postcss-value-parser\";s:10:\"\0*\0version\";s:5:\"4.2.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\postcss-value-parser\";}s:15:\"queue-microtask\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"queue-microtask\";s:10:\"\0*\0version\";s:5:\"1.2.3\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\queue-microtask\";}s:10:\"read-cache\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"read-cache\";s:10:\"\0*\0version\";s:5:\"1.0.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\read-cache\";}s:8:\"readdirp\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"readdirp\";s:10:\"\0*\0version\";s:5:\"3.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\readdirp\";}s:7:\"resolve\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"resolve\";s:10:\"\0*\0version\";s:7:\"1.22.14\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\resolve\";}s:7:\"reusify\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"reusify\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\reusify\";}s:8:\"rolldown\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:8:\"rolldown\";s:10:\"\0*\0version\";s:6:\"1.2.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\rolldown\";}s:12:\"run-parallel\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"run-parallel\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\run-parallel\";}s:4:\"rxjs\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"rxjs\";s:10:\"\0*\0version\";s:5:\"7.8.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\rxjs\";}s:4:\"sass\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"sass\";s:10:\"\0*\0version\";s:7:\"1.108.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^1.56.1\";s:7:\"\0*\0path\";s:48:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\sass\";}s:11:\"shell-quote\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"shell-quote\";s:10:\"\0*\0version\";s:6:\"1.12.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\shell-quote\";}s:13:\"source-map-js\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"source-map-js\";s:10:\"\0*\0version\";s:5:\"1.2.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\source-map-js\";}s:7:\"sucrase\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"sucrase\";s:10:\"\0*\0version\";s:6:\"3.35.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\sucrase\";}s:14:\"supports-color\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"supports-color\";s:10:\"\0*\0version\";s:6:\"10.2.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\supports-color\";}s:31:\"supports-preserve-symlinks-flag\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"supports-preserve-symlinks-flag\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\supports-preserve-symlinks-flag\";}s:11:\"tailwindcss\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"tailwindcss\";s:10:\"\0*\0version\";s:6:\"3.4.19\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^3.1.0\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\tailwindcss\";}s:7:\"tapable\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"tapable\";s:10:\"\0*\0version\";s:5:\"2.3.4\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\tapable\";}s:7:\"thenify\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"thenify\";s:10:\"\0*\0version\";s:5:\"3.3.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\thenify\";}s:11:\"thenify-all\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"thenify-all\";s:10:\"\0*\0version\";s:5:\"1.6.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\thenify-all\";}s:10:\"tinyglobby\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"tinyglobby\";s:10:\"\0*\0version\";s:6:\"0.2.17\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\tinyglobby\";}s:14:\"to-regex-range\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"to-regex-range\";s:10:\"\0*\0version\";s:5:\"5.0.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\to-regex-range\";}s:9:\"tree-kill\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"tree-kill\";s:10:\"\0*\0version\";s:5:\"1.2.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\tree-kill\";}s:20:\"ts-interface-checker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"ts-interface-checker\";s:10:\"\0*\0version\";s:6:\"0.1.13\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\ts-interface-checker\";}s:5:\"tslib\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"tslib\";s:10:\"\0*\0version\";s:5:\"2.9.1\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\tslib\";}s:22:\"update-browserslist-db\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"update-browserslist-db\";s:10:\"\0*\0version\";s:5:\"1.3.4\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\update-browserslist-db\";}s:14:\"util-deprecate\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"util-deprecate\";s:10:\"\0*\0version\";s:5:\"1.0.2\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\util-deprecate\";}s:4:\"vite\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"vite\";s:10:\"\0*\0version\";s:5:\"8.3.8\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^8.0.0\";s:7:\"\0*\0path\";s:48:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\vite\";}s:23:\"vite-plugin-full-reload\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"vite-plugin-full-reload\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\vite-plugin-full-reload\";}s:4:\"y18n\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"y18n\";s:10:\"\0*\0version\";s:5:\"5.0.8\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\y18n\";}s:5:\"yargs\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:5:\"yargs\";s:10:\"\0*\0version\";s:6:\"18.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\yargs\";}s:12:\"yargs-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"yargs-parser\";s:10:\"\0*\0version\";s:6:\"22.0.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\yargs-parser\";}s:4:\"fdir\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"fdir\";s:10:\"\0*\0version\";s:5:\"6.5.0\";s:9:\"\0*\0source\";r:1084;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"D:\\xampp8-2-12\\htdocs\\clothify\\node_modules\\fdir\";}}s:11:\"\0*\0packages\";O:32:\"Laravel\\Roster\\PackageCollection\":2:{s:8:\"\0*\0items\";a:236:{i:0;r:1081;i:1;r:1089;i:2;r:1097;i:3;r:1105;i:4;r:1113;i:5;r:1121;i:6;r:1129;i:7;r:1137;i:8;r:1145;i:9;r:1153;i:10;r:1161;i:11;r:1169;i:12;r:1177;i:13;r:1185;i:14;r:1193;i:15;r:1201;i:16;r:1209;i:17;r:1217;i:18;r:1225;i:19;r:1233;i:20;r:1241;i:21;r:1249;i:22;r:1257;i:23;r:1265;i:24;r:1273;i:25;r:1281;i:26;r:1289;i:27;r:1297;i:28;r:1305;i:29;r:1313;i:30;r:1321;i:31;r:1329;i:32;r:1337;i:33;r:1345;i:34;r:1353;i:35;r:1361;i:36;r:1369;i:37;r:1377;i:38;r:1385;i:39;r:1393;i:40;r:1401;i:41;r:1409;i:42;r:1417;i:43;r:1425;i:44;r:1433;i:45;r:1441;i:46;r:1449;i:47;r:1457;i:48;r:1465;i:49;r:1473;i:50;r:1481;i:51;r:1489;i:52;r:1497;i:53;r:1505;i:54;r:1513;i:55;r:1521;i:56;r:1529;i:57;r:1537;i:58;r:1545;i:59;r:1553;i:60;r:1561;i:61;r:1569;i:62;r:1577;i:63;r:1585;i:64;r:1593;i:65;r:1601;i:66;r:1609;i:67;r:1617;i:68;r:1625;i:69;r:1633;i:70;r:1641;i:71;r:1649;i:72;r:1657;i:73;r:1665;i:74;r:1673;i:75;r:1681;i:76;r:1689;i:77;r:1697;i:78;r:1705;i:79;r:1713;i:80;r:1721;i:81;r:1729;i:82;r:1737;i:83;r:1745;i:84;r:1753;i:85;r:1761;i:86;r:1769;i:87;r:1777;i:88;r:1785;i:89;r:1793;i:90;r:1801;i:91;r:1809;i:92;r:1817;i:93;r:1825;i:94;r:1833;i:95;r:1841;i:96;r:1849;i:97;r:1857;i:98;r:1865;i:99;r:1873;i:100;r:1881;i:101;r:1889;i:102;r:1897;i:103;r:1905;i:104;r:1913;i:105;r:1921;i:106;r:1929;i:107;r:1937;i:108;r:1945;i:109;r:1953;i:110;r:1961;i:111;r:1969;i:112;r:1977;i:113;r:1985;i:114;r:1993;i:115;r:2001;i:116;r:2009;i:117;r:2017;i:118;r:2025;i:119;r:2033;i:120;r:2041;i:121;r:2049;i:122;r:2057;i:123;r:2065;i:124;r:2073;i:125;r:2081;i:126;r:2089;i:127;r:2097;i:128;r:2105;i:129;r:2113;i:130;r:2121;i:131;r:2129;i:132;r:2137;i:133;r:2145;i:134;r:2153;i:135;r:2161;i:136;r:2169;i:137;r:2177;i:138;r:2185;i:139;r:2193;i:140;r:2201;i:141;r:2209;i:142;r:2217;i:143;r:2225;i:144;r:2233;i:145;r:2241;i:146;r:2249;i:147;r:2257;i:148;r:2265;i:149;r:2273;i:150;r:2281;i:151;r:2289;i:152;r:2297;i:153;r:2305;i:154;r:2313;i:155;r:2321;i:156;r:2329;i:157;r:2337;i:158;r:2345;i:159;r:2353;i:160;r:2361;i:161;r:2369;i:162;r:2377;i:163;r:2385;i:164;r:2393;i:165;r:2401;i:166;r:2409;i:167;r:2417;i:168;r:2425;i:169;r:2433;i:170;r:2441;i:171;r:2449;i:172;r:2457;i:173;r:2465;i:174;r:2473;i:175;r:2481;i:176;r:2489;i:177;r:2497;i:178;r:2505;i:179;r:2513;i:180;r:2521;i:181;r:2529;i:182;r:2537;i:183;r:2545;i:184;r:2553;i:185;r:2561;i:186;r:2569;i:187;r:2577;i:188;r:2585;i:189;r:2593;i:190;r:2601;i:191;r:2609;i:192;r:2617;i:193;r:2625;i:194;r:2633;i:195;r:2641;i:196;r:2649;i:197;r:2657;i:198;r:2665;i:199;r:2673;i:200;r:2681;i:201;r:2689;i:202;r:2697;i:203;r:2705;i:204;r:2713;i:205;r:2721;i:206;r:2729;i:207;r:2737;i:208;r:2745;i:209;r:2753;i:210;r:2761;i:211;r:2769;i:212;r:2777;i:213;r:2785;i:214;r:2793;i:215;r:2801;i:216;r:2809;i:217;r:2817;i:218;r:2825;i:219;r:2833;i:220;r:2841;i:221;r:2849;i:222;r:2857;i:223;r:2865;i:224;r:2873;i:225;r:2881;i:226;r:2889;i:227;r:2897;i:228;r:2905;i:229;r:2913;i:230;r:2921;i:231;r:2929;i:232;r:2937;i:233;r:2945;i:234;r:2953;i:235;r:2961;}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:17:\"\0*\0packageManager\";E:41:\"Laravel\\Roster\\Enums\\JsPackageManager:Npm\";}s:6:\"stacks\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:1:{i:0;E:30:\"Laravel\\Roster\\Enums\\Stack:Api\";}}s:21:\"browserTestFrameworks\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}s:9:\"frontends\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}s:6:\"agents\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:2:{i:0;E:37:\"Laravel\\Roster\\Enums\\Agent:ClaudeCode\";i:1;E:32:\"Laravel\\Roster\\Enums\\Agent:Codex\";}}s:7:\"editors\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}}', 1798528847);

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
-- Table structure for table `customer_payments`
--

CREATE TABLE `customer_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_no` varchar(30) NOT NULL,
  `sales_order_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `payment_date` date NOT NULL,
  `method` varchar(20) NOT NULL,
  `reference_no` varchar(80) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'posted',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `customer_payments`
--

INSERT INTO `customer_payments` (`id`, `payment_no`, `sales_order_id`, `amount`, `payment_date`, `method`, `reference_no`, `status`, `created_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'CPAY-000001', 5, 50000.00, '2026-12-29', 'mobile', 'gdfsfds654', 'cancelled', 1, 'gfdsg', '2026-12-29 00:29:41', '2027-01-01 21:36:50'),
(2, 'CPAY-000002', 5, 300000.00, '2026-12-29', 'cheque', 'gdfsfds654', 'cancelled', 1, 'fcsda', '2026-12-29 00:54:26', '2026-12-29 01:18:53'),
(3, 'CPAY-000003', 6, 400000.01, '2026-12-29', 'cheque', 'gdfsfds6548', 'posted', 1, NULL, '2026-12-29 01:15:37', '2026-12-29 01:15:37'),
(4, 'CPAY-000004', 6, 150000.00, '2027-01-02', 'bank', 'gdfsfds6548gd', 'posted', 1, 'dsfg', '2027-01-01 21:36:03', '2027-01-01 21:36:03'),
(5, 'CPAY-000005', 6, 40000.00, '2027-01-02', 'cheque', 'iytu', 'posted', 1, 'iuy', '2027-01-02 00:15:09', '2027-01-02 00:15:09');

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
-- Table structure for table `finished_goods_receipts`
--

CREATE TABLE `finished_goods_receipts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `receipt_no` varchar(30) NOT NULL,
  `production_order_id` bigint(20) UNSIGNED NOT NULL,
  `quality_inspection_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `unit_cost` decimal(18,2) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `received_by` bigint(20) UNSIGNED NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `finished_goods_receipts`
--

INSERT INTO `finished_goods_receipts` (`id`, `receipt_no`, `production_order_id`, `quality_inspection_id`, `warehouse_id`, `product_variant_id`, `quantity`, `unit_cost`, `status`, `received_by`, `remarks`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '001', 4, 2, 2, 3, 450, 310.00, 'posted', 1, NULL, '2026-12-23 01:00:34', '2026-12-23 01:00:34', NULL),
(2, '02', 4, 2, 3, 3, 10, 310.00, 'posted', 1, NULL, '2026-12-23 21:22:00', '2026-12-23 21:22:00', NULL),
(3, '003', 3, 3, 3, 3, 2600, 333.00, 'posted', 1, NULL, '2026-12-23 21:53:47', '2026-12-23 21:53:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `goods_receipts`
--

CREATE TABLE `goods_receipts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `grn_no` varchar(30) NOT NULL,
  `purchase_order_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `challan_no` varchar(50) DEFAULT NULL,
  `received_date` date NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `received_by` bigint(20) UNSIGNED NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `goods_receipts`
--

INSERT INTO `goods_receipts` (`id`, `grn_no`, `purchase_order_id`, `warehouse_id`, `challan_no`, `received_date`, `status`, `received_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'GRN-20261231-001', 3, 1, 'CH-WS-1042', '2026-12-28', 'received', 1, 'Initial QC passed; fabric received in full.', '2026-12-31 00:39:20', '2026-12-31 00:39:20'),
(2, 'GRN-20261231-002', 2, 1, 'CH-NE-7781', '2026-12-30', 'draft', 1, 'Awaiting final quality confirmation.', '2026-12-31 00:39:32', '2026-12-31 00:39:32'),
(3, 'GRN-20261231-003', 1, 3, 'CH-AB-5560', '2026-12-31', 'closed', 1, 'Received and QC approved for production.', '2026-12-31 00:39:32', '2026-12-31 00:39:32');

-- --------------------------------------------------------

--
-- Table structure for table `goods_receipt_items`
--

CREATE TABLE `goods_receipt_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `goods_receipt_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_order_item_id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `received_qty` decimal(12,3) NOT NULL,
  `accepted_qty` decimal(12,3) NOT NULL DEFAULT 0.000,
  `rejected_qty` decimal(12,3) NOT NULL DEFAULT 0.000,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `goods_receipt_items`
--

INSERT INTO `goods_receipt_items` (`id`, `goods_receipt_id`, `purchase_order_item_id`, `material_id`, `received_qty`, `accepted_qty`, `rejected_qty`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 6, 1200.000, 1180.000, 20.000, 'Minor weaving defect in rejected roll.', '2026-12-31 00:39:20', '2026-12-31 00:39:20'),
(2, 2, 2, 2, 3000.000, 0.000, 0.000, 'Draft entry for inspection.', '2026-12-31 00:39:32', '2026-12-31 00:39:32'),
(3, 3, 1, 1, 400.000, 390.000, 10.000, 'QC completed.', '2026-12-31 00:39:32', '2026-12-31 00:39:32'),
(4, 3, 3, 9, 1500.000, 1450.000, 50.000, 'Fabric batch inspected.', '2026-12-31 00:39:32', '2026-12-31 00:39:32');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inquiry_number` char(36) NOT NULL,
  `type` varchar(20) NOT NULL,
  `name` varchar(150) NOT NULL,
  `company_name` varchar(180) DEFAULT NULL,
  `email` varchar(254) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `handled_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `inquiry_number`, `type`, `name`, `company_name`, `email`, `phone`, `country`, `message`, `attachment_path`, `status`, `handled_by`, `created_at`, `updated_at`) VALUES
(1, '2d3950b9-3ea4-467c-b3ba-16c439b22c0b', 'quote', 'Mahtir', 'khm', 'mah@gmail.com', '654789', 'Bangladesh', 'fgds', 'inquiry-attachments/pemBBCl71WZWjXww70WTQRdX7mGokFOvgL80XCHP.png', 'new', NULL, '2026-12-27 23:55:26', '2026-12-27 23:55:26'),
(2, 'b32f64b9-6d11-4e65-92e8-9494162f3f01', 'contact', 'Shams Tabrizi', 'khm', 'Tabriz@gmail.com', '654789', 'Bangladesh', 'dfds', NULL, 'new', NULL, '2026-12-29 22:19:08', '2026-12-29 22:19:08'),
(3, '939d5a21-f63d-4794-9ce0-75522908b08e', 'quote', 'jabi', 'mkn', 'jabi@yahoo.com', NULL, 'uk', 'gfdssg', NULL, 'new', NULL, '2026-12-29 22:45:52', '2026-12-29 22:45:52'),
(4, '3b137c1f-a157-4d1d-a514-3014e4cc661c', 'quote', 'Shams Tabrizi', 'TABRIZI LTD', 'Tabriz@gmail.com', NULL, 'YAMEN', 'GFDGDS', NULL, 'contacted', 1, '2026-12-31 00:17:15', '2026-12-31 00:18:56');

-- --------------------------------------------------------

--
-- Table structure for table `inquiry_items`
--

CREATE TABLE `inquiry_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inquiry_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_slug` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inquiry_items`
--

INSERT INTO `inquiry_items` (`id`, `inquiry_id`, `product_id`, `product_slug`, `product_name`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'blue-t-shirt-1', 'Blue-t-shirt', 9000, '2026-12-31 00:17:15', '2026-12-31 00:17:15');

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
(11, 2, 9, NULL, 6400.000, 700.000, '2026-12-20 04:36:09'),
(12, 2, NULL, 3, 450.000, 0.000, '2026-12-23 07:00:34'),
(13, 3, NULL, 3, 2610.000, 0.000, '2026-12-24 03:53:47'),
(14, 1, 6, NULL, 1180.000, 0.000, '2026-12-31 06:39:20'),
(15, 3, 1, NULL, 390.000, 0.000, '2026-12-31 06:39:32'),
(16, 3, 9, NULL, 1450.000, 0.000, '2026-12-31 06:39:32');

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

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"3349d704-2749-48a7-a6e2-ddae3a3b5766\",\"displayName\":\"App\\\\Notifications\\\\NewInquiryNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":4:{s:11:\\\"notifiables\\\";O:29:\\\"Illuminate\\\\Support\\\\Collection\\\":2:{s:8:\\\"\\u0000*\\u0000items\\\";a:1:{i:0;O:44:\\\"Illuminate\\\\Notifications\\\\AnonymousNotifiable\\\":1:{s:6:\\\"routes\\\";a:1:{s:4:\\\"mail\\\";s:33:\\\"email-placeholder@example.invalid\\\";}}}s:28:\\\"\\u0000*\\u0000escapeWhenCastingToString\\\";b:0;}s:12:\\\"notification\\\";O:40:\\\"App\\\\Notifications\\\\NewInquiryNotification\\\":8:{s:9:\\\"inquiryId\\\";i:1;s:13:\\\"inquiryNumber\\\";s:36:\\\"2d3950b9-3ea4-467c-b3ba-16c439b22c0b\\\";s:4:\\\"type\\\";s:5:\\\"quote\\\";s:9:\\\"buyerName\\\";s:6:\\\"Mahtir\\\";s:11:\\\"companyName\\\";s:3:\\\"khm\\\";s:10:\\\"buyerEmail\\\";s:13:\\\"mah@gmail.com\\\";s:2:\\\"id\\\";s:36:\\\"29ff31b0-afe9-4181-9f0c-249f183f415c\\\";s:11:\\\"afterCommit\\\";b:1;}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}s:11:\\\"afterCommit\\\";b:1;}\",\"batchId\":null},\"createdAt\":1798437327,\"delay\":null}', 0, NULL, 1798437327, 1798437327),
(2, 'default', '{\"uuid\":\"2f693717-b598-421e-9616-9e24af5e23b8\",\"displayName\":\"App\\\\Notifications\\\\NewInquiryNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":4:{s:11:\\\"notifiables\\\";O:29:\\\"Illuminate\\\\Support\\\\Collection\\\":2:{s:8:\\\"\\u0000*\\u0000items\\\";a:1:{i:0;O:44:\\\"Illuminate\\\\Notifications\\\\AnonymousNotifiable\\\":1:{s:6:\\\"routes\\\";a:1:{s:4:\\\"mail\\\";s:33:\\\"email-placeholder@example.invalid\\\";}}}s:28:\\\"\\u0000*\\u0000escapeWhenCastingToString\\\";b:0;}s:12:\\\"notification\\\";O:40:\\\"App\\\\Notifications\\\\NewInquiryNotification\\\":8:{s:9:\\\"inquiryId\\\";i:2;s:13:\\\"inquiryNumber\\\";s:36:\\\"b32f64b9-6d11-4e65-92e8-9494162f3f01\\\";s:4:\\\"type\\\";s:7:\\\"contact\\\";s:9:\\\"buyerName\\\";s:13:\\\"Shams Tabrizi\\\";s:11:\\\"companyName\\\";s:3:\\\"khm\\\";s:10:\\\"buyerEmail\\\";s:16:\\\"Tabriz@gmail.com\\\";s:2:\\\"id\\\";s:36:\\\"baba2c61-b8d3-4faa-a9cd-68b033a332c8\\\";s:11:\\\"afterCommit\\\";b:1;}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}s:11:\\\"afterCommit\\\";b:1;}\",\"batchId\":null},\"createdAt\":1798604348,\"delay\":null}', 0, NULL, 1798604349, 1798604349),
(3, 'default', '{\"uuid\":\"5513f0bc-910c-4681-8afd-1c8d5aa3797f\",\"displayName\":\"App\\\\Notifications\\\\NewInquiryNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":4:{s:11:\\\"notifiables\\\";O:29:\\\"Illuminate\\\\Support\\\\Collection\\\":2:{s:8:\\\"\\u0000*\\u0000items\\\";a:1:{i:0;O:44:\\\"Illuminate\\\\Notifications\\\\AnonymousNotifiable\\\":1:{s:6:\\\"routes\\\";a:1:{s:4:\\\"mail\\\";s:33:\\\"email-placeholder@example.invalid\\\";}}}s:28:\\\"\\u0000*\\u0000escapeWhenCastingToString\\\";b:0;}s:12:\\\"notification\\\";O:40:\\\"App\\\\Notifications\\\\NewInquiryNotification\\\":8:{s:9:\\\"inquiryId\\\";i:3;s:13:\\\"inquiryNumber\\\";s:36:\\\"939d5a21-f63d-4794-9ce0-75522908b08e\\\";s:4:\\\"type\\\";s:5:\\\"quote\\\";s:9:\\\"buyerName\\\";s:4:\\\"jabi\\\";s:11:\\\"companyName\\\";s:3:\\\"mkn\\\";s:10:\\\"buyerEmail\\\";s:14:\\\"jabi@yahoo.com\\\";s:2:\\\"id\\\";s:36:\\\"3975de69-c77c-40a8-b418-666f266fb8d0\\\";s:11:\\\"afterCommit\\\";b:1;}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}s:11:\\\"afterCommit\\\";b:1;}\",\"batchId\":null},\"createdAt\":1798605953,\"delay\":null}', 0, NULL, 1798605953, 1798605953),
(4, 'default', '{\"uuid\":\"813d7a2e-5f94-4741-b855-7ed07f1ded8a\",\"displayName\":\"App\\\\Notifications\\\\NewInquiryNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":4:{s:11:\\\"notifiables\\\";O:29:\\\"Illuminate\\\\Support\\\\Collection\\\":2:{s:8:\\\"\\u0000*\\u0000items\\\";a:1:{i:0;O:44:\\\"Illuminate\\\\Notifications\\\\AnonymousNotifiable\\\":1:{s:6:\\\"routes\\\";a:1:{s:4:\\\"mail\\\";s:33:\\\"email-placeholder@example.invalid\\\";}}}s:28:\\\"\\u0000*\\u0000escapeWhenCastingToString\\\";b:0;}s:12:\\\"notification\\\";O:40:\\\"App\\\\Notifications\\\\NewInquiryNotification\\\":8:{s:9:\\\"inquiryId\\\";i:4;s:13:\\\"inquiryNumber\\\";s:36:\\\"3b137c1f-a157-4d1d-a514-3014e4cc661c\\\";s:4:\\\"type\\\";s:5:\\\"quote\\\";s:9:\\\"buyerName\\\";s:13:\\\"Shams Tabrizi\\\";s:11:\\\"companyName\\\";s:11:\\\"TABRIZI LTD\\\";s:10:\\\"buyerEmail\\\";s:16:\\\"Tabriz@gmail.com\\\";s:2:\\\"id\\\";s:36:\\\"01e69a8c-c863-4e98-abc4-7449322249da\\\";s:11:\\\"afterCommit\\\";b:1;}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}s:11:\\\"afterCommit\\\";b:1;}\",\"batchId\":null},\"createdAt\":1798697835,\"delay\":null}', 0, NULL, 1798697836, 1798697836);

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
(28, '2026_11_29_062729_create_shipment_items_table', 10),
(29, '2026_12_23_040724_create_finished_goods_receipts_table', 11),
(30, '2026_12_13_062632_create_personal_access_tokens_table', 12),
(31, '2026_12_24_040345_create_packing_cartons_table', 13),
(32, '2026_12_24_063232_create_packing_carton_items_table', 14),
(33, '2026_12_25_030030_create_sales_returns_table', 15),
(34, '2026_12_25_045521_create_sales_return_items_table', 15),
(35, '2026_12_25_061627_add_public_catalog_fields_to_products_table', 15),
(36, '2026_12_25_061710_create_product_images_table', 15),
(37, '2026_12_25_145621_create_inquiries_table', 15),
(38, '2026_12_25_145622_create_inquiry_items_table', 15),
(39, '2026_12_26_060439_create_website_images_table', 15),
(40, '2026_12_28_035429_create_goods_receipts_table', 16),
(41, '2026_12_28_061115_add_remarks_to_goods_receipt_items_table', 17),
(42, '2026_12_29_035309_create_supplier_payments_table', 18),
(43, '2026_12_29_050443_create_customer_payments_table', 18),
(44, '2026_12_29_063844_add_online_method_to_customer_payments_table', 19),
(45, '2026_12_29_063844_create_payment_transactions_table', 19);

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
-- Table structure for table `packing_cartons`
--

CREATE TABLE `packing_cartons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `carton_no` varchar(30) NOT NULL,
  `sales_order_id` bigint(20) UNSIGNED NOT NULL,
  `shipment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `gross_weight` decimal(10,3) DEFAULT NULL,
  `net_weight` decimal(10,3) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'open',
  `packed_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `packing_cartons`
--

INSERT INTO `packing_cartons` (`id`, `carton_no`, `sales_order_id`, `shipment_id`, `gross_weight`, `net_weight`, `status`, `packed_by`, `created_at`, `updated_at`) VALUES
(1, '01', 5, NULL, 310.000, 250.000, 'packed', 5, '2026-12-24 00:36:00', '2026-12-24 00:36:00'),
(2, '02', 2, NULL, 460.000, 480.000, 'packed', 3, '2026-12-24 00:46:23', '2026-12-24 00:46:23');

-- --------------------------------------------------------

--
-- Table structure for table `packing_carton_items`
--

CREATE TABLE `packing_carton_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `packing_carton_id` bigint(20) UNSIGNED NOT NULL,
  `sales_order_item_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `packing_carton_items`
--

INSERT INTO `packing_carton_items` (`id`, `packing_carton_id`, `sales_order_item_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 4500, '2026-12-24 00:54:13', '2026-12-24 00:54:13');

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
-- Table structure for table `payment_transactions`
--

CREATE TABLE `payment_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_order_id` bigint(20) UNSIGNED NOT NULL,
  `tran_id` varchar(100) NOT NULL,
  `link_token` varchar(64) NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'BDT',
  `status` varchar(20) NOT NULL DEFAULT 'initiated',
  `val_id` varchar(100) DEFAULT NULL,
  `bank_tran_id` varchar(100) DEFAULT NULL,
  `card_type` varchar(100) DEFAULT NULL,
  `gateway_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gateway_response`)),
  `customer_payment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_transactions`
--

INSERT INTO `payment_transactions` (`id`, `sales_order_id`, `tran_id`, `link_token`, `amount`, `currency`, `status`, `val_id`, `bank_tran_id`, `card_type`, `gateway_response`, `customer_payment_id`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 6, 'SCX-4b1fb4b5c41f8128099ecb7736a88890c004c1e1c0ea4252', '967b2e3a7fbbab1878b2809bc459d30b0334541b15ef584cc86fa2f74cddcc3a', 150000.00, 'BDT', 'initiated', NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 01:14:22', '2026-12-29 01:14:22'),
(2, 5, 'SCX-9d4f315e544d5cdec83edfc5b30894300d2b64060ff3dcdc', 'ba71ab1769edc41c9bd65e7be07b394ea40fbbe550d62569c4794bef8b9d4b70', 200000.00, 'BDT', 'initiated', NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 01:19:10', '2026-12-29 01:19:10'),
(3, 6, 'SCX-67cc06282a4d6c22808a8852e85f19fe026b33fb8e3630fd', '8a5ed2b4cc33382ee42da428f52d9889695417714c24b6a438765d3fbcf8c300', 2500.00, 'BDT', 'initiated', NULL, NULL, NULL, NULL, NULL, 1, '2027-01-02 00:15:35', '2027-01-02 00:15:35');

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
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
(3, 'PRD-202611-0003', 3, 1, 4000, 3000, 30, '2026-05-08', '2026-06-11', NULL, 'completed', 1, 'fdsafds', '2026-11-25 00:34:18', '2026-12-23 21:52:28'),
(4, 'PRD-202612-0001', 3, 4, 4800, 500, 0, '2006-11-06', '2026-11-08', NULL, 'completed', 1, NULL, '2026-12-03 01:05:45', '2026-12-23 00:23:13'),
(5, 'PRD-202612-0002', 2, 1, 4600, 4500, 0, '2026-06-07', '2026-12-08', '2026-08-25', 'completed', 1, 'kkkkkmmmm', '2026-12-20 00:00:35', '2026-12-27 01:03:33');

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
  `deleted_at` timestamp NULL DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `moq` int(10) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_code`, `product_name`, `category`, `febric_type`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`, `slug`, `is_published`, `is_featured`, `moq`) VALUES
(1, '001', 'Blue-t-shirt', 'bottoms', 'silk', 'dfsa', 'active', '2026-11-22 00:41:52', '2026-12-30 22:24:49', NULL, 'blue-t-shirt-1', 1, 0, 420),
(2, '55', 'thread', 'tops', 'polyester', 'dfsf', 'active', '2026-11-22 00:46:01', '2026-11-23 00:19:00', '2026-11-23 00:19:00', 'thread-2', 0, 0, 1),
(3, '002', 'black T-shirt', 'accessories', 'other', 't-shirt lavel', 'active', '2026-11-23 00:19:33', '2026-12-30 22:24:27', NULL, 'black-t-shirt-3', 1, 0, 350),
(4, '003', 'Black-Yellow t-shirt', 'dresses', 'silk', 'Silk febric for t-shirt', 'active', '2026-11-23 00:21:17', '2026-12-30 22:24:00', NULL, 'yellow-t-shirt-4', 1, 0, 185),
(5, 'M.G-RN0203', 'White-T-shirt', 'dresses', 'cotton', NULL, 'active', '2026-11-29 22:50:57', '2026-12-30 22:23:08', NULL, 'white-t-shirt-5', 1, 0, 285),
(6, 'M.G-RN0204', 'Red T-shirt', 'dresses', 'polyester', 'GKGKGKGK', 'active', '2026-12-08 21:18:45', '2026-12-30 22:48:13', NULL, 'thread-6', 1, 0, 340);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(180) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES
(7, 1, 'product-images/mkjFPmr7urOCOgXcw9CxLG5P9R3J2Q2xivFBWY3d.jpg', 'Blue-t-shirt', 1, '2026-12-30 21:47:14', '2026-12-30 21:47:14'),
(8, 5, 'product-images/6GClQM6NJXPKIQob98NVXouylkgYQPnBXYKeKhEg.jpg', 'White-T-shirt', 1, '2026-12-30 21:48:56', '2026-12-30 21:48:56'),
(10, 6, 'product-images/lvoXQB95o0AcvBpH13hf2gIpLGsNC7bJftSB32aI.jpg', 'Red T-shirt', 1, '2026-12-30 21:56:24', '2026-12-30 21:56:24'),
(11, 3, 'product-images/dMGILJJZaGAskNycmDQLaQzImiRQM7LzHltLaaWL.jpg', 'black T-shirt', 4, '2026-12-30 22:08:10', '2026-12-30 22:08:10'),
(12, 4, 'product-images/RXL4bSXlHKolcvo7XJ1oZAljjF70xmLpO6R9ziWa.jpg', 'Black-Yellow t-shirt', 2, '2026-12-30 22:13:12', '2026-12-30 22:13:12');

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
(6, 4, 'TSH-Yellow-XL', 'XL', 'Yellow', 375.00, 570.00, 1500, 'active', '2026-11-29 23:05:27', '2026-11-29 23:05:27'),
(7, 4, 'TSH-BLCK-XL', 'M', 'Black', 337.00, 480.00, 500, 'active', '2026-12-30 22:51:14', '2026-12-30 22:51:14'),
(8, 3, 'TSH-BLU-XL', 'M', 'Blue', 348.00, 465.00, 600, 'active', '2026-12-30 22:57:07', '2026-12-30 22:57:07'),
(9, 1, 'TSH-BLU-S', 'S', 'Blue', 390.00, 470.00, 600, 'active', '2026-12-30 22:58:58', '2026-12-30 22:58:58'),
(10, 6, 'TSH-RED-XL', 'M', 'RED', 370.00, 480.00, 600, 'active', '2026-12-30 23:01:34', '2026-12-30 23:01:34'),
(11, 6, 'TSH-RED-XXL', 'XXL', 'RED', 345.00, 480.00, 1200, 'active', '2026-12-30 23:49:01', '2026-12-30 23:49:01'),
(12, 6, 'TSH-RED-S', 'S', 'RED', 385.00, 490.00, 600, 'active', '2026-12-30 23:50:08', '2026-12-30 23:50:08'),
(13, 5, 'TSH-WHITE-M', 'M', 'White', 370.00, 460.00, 420, 'active', '2026-12-31 00:11:44', '2026-12-31 00:11:44'),
(14, 5, 'TSH-WHITE-L', 'L', 'White', 380.00, 485.00, 800, 'active', '2026-12-31 00:13:05', '2026-12-31 00:13:05'),
(15, 5, 'TSH-WHITE-XL', 'XL', 'White', 385.00, 490.00, 700, 'active', '2026-12-31 00:14:02', '2026-12-31 00:14:02');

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
(2, '002', 1, 2, '2026-10-06', '2026-11-04', '2026-10-29', 8000000.00, 65000.00, 8065000.00, 5135000.00, 'partial', 'partial_received', NULL, 1, 'pmp', '2026-11-23 04:00:06', '2026-12-29 00:38:44'),
(3, '03', 1, 1, '2026-11-28', '2026-12-22', NULL, 50000000.00, 50000.00, 50050000.00, 8600000.00, 'partial', 'partial_received', NULL, 1, NULL, '2026-11-27 22:44:36', '2027-01-02 00:14:47');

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
(1, '001', 'final_product', NULL, 3, NULL, 2, 6000.000, 5600.000, 200.000, 200.000, 'skipped stitch 200, and also rework 200 products', '5600 product successfully passed by quality inspection', 2, '2026-11-12', '2026-11-25 21:23:45', '2026-12-23 21:49:01'),
(2, '002', 'final_product', NULL, 4, NULL, 3, 500.000, 460.000, 20.000, 20.000, 'fds', 'fdsds', 5, '2026-12-23', '2026-12-23 00:25:01', '2026-12-23 00:29:58'),
(3, '003', 'final_product', NULL, 3, NULL, 3, 3000.000, 2900.000, 40.000, 60.000, NULL, NULL, 3, '2026-12-24', '2026-12-23 21:50:57', '2026-12-23 21:51:42');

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
(1, 'SO-20261129060738', 'po-hk-01', 1, 3, '2025-05-05', '2025-11-08', 2000000.00, 20000.00, 10000.00, 1990000.00, 1900000.00, 'partial', 'shipped', 'Mohakhali,Dhaka', 1, 'customer order', '2026-11-29 00:07:38', '2026-12-29 00:50:46'),
(2, 'SO-20261203055938', 'po-Kk-02', 1, 3, '2026-10-08', '2026-10-09', 900000.00, 30000.00, 50000.00, 920000.00, 9200000.00, 'paid', 'delivered', 'Mohakhali,Dhaka', 1, 'dsfds', '2026-12-02 23:59:38', '2026-12-02 23:59:38'),
(3, 'SO-20261203060907', 'LO-PK-002152', 2, 1, '2026-12-03', '2026-12-04', 5000000.00, 5000.00, 12000.00, 5007000.00, 270000.00, 'partial', 'pending', 'Gulshan,Dhaka', 1, 'fdsg', '2026-12-03 00:09:07', '2026-12-03 00:09:07'),
(4, 'SO-20261220043834', 'LO-PK-002152', 1, 2, '2026-10-08', '2026-12-09', 3806000.00, 27000.00, 8000.00, 3787000.00, 2800000.00, 'partial', 'pending', 'Gulshan,Dhaka', 1, 'ufkyhj', '2026-12-19 22:38:34', '2026-12-19 22:38:34'),
(5, 'SO-20261220044022', 'LO-PK-002152', 2, 4, '2026-06-09', '2026-12-12', 4500000.00, 24000.00, 9000.00, 4485000.00, 0.00, 'unpaid', 'pending', 'Mohakhali,Dhaka', 1, 'kgf', '2026-12-19 22:40:22', '2027-01-01 21:36:50'),
(6, 'SO-20261229071301', 'po-hk-04', 2, 3, '2026-08-08', '2026-12-09', 654000.00, 60000.00, 0.00, 594000.00, 590000.01, 'partial', 'packed', 'Gulshan,Dhaka', 1, 'fdsfs', '2026-12-29 01:13:01', '2027-01-02 00:15:09');

-- --------------------------------------------------------

--
-- Table structure for table `sales_returns`
--

CREATE TABLE `sales_returns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `return_no` varchar(30) NOT NULL,
  `shipment_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `return_date` date NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `credit_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales_returns`
--

INSERT INTO `sales_returns` (`id`, `return_no`, `shipment_id`, `warehouse_id`, `return_date`, `reason`, `status`, `credit_amount`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'SR-261227055527-9QFK', 2, 3, '2026-12-27', 'fdsgfd', 'pending', 0.00, 1, '2026-12-26 23:55:27', '2026-12-26 23:55:27');

-- --------------------------------------------------------

--
-- Table structure for table `sales_return_items`
--

CREATE TABLE `sales_return_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_return_id` bigint(20) UNSIGNED NOT NULL,
  `shipment_item_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales_return_items`
--

INSERT INTO `sales_return_items` (`id`, `sales_return_id`, `shipment_item_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 700, '2026-12-26 23:55:27', '2026-12-26 23:55:27'),
(2, 1, 3, 400, '2026-12-26 23:55:27', '2026-12-26 23:55:27');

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
(3, 1, 2, 30000, 500, 3000, 370.00, 3.00, 10767000.00, '2026-12-03 00:06:27', '2026-12-03 00:06:27'),
(4, 5, 2, 9000, 700, 8500, 430.00, 2.00, 3792600.00, '2026-12-24 00:53:36', '2026-12-24 00:53:36');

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
('fgh0Ywf5HD58yWorYdYfAx0mmqvW7TZyptWQPsJp', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIyZGw3ajk1a0pyaGVxdE96WXpVUVlra0Y4SHRJNWRPSVFGTHNzYVFzIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDgxXC9hcGlcL3B1YmxpY1wvcHJvZHVjdHM/cGVyX3BhZ2U9MTAwIiwicm91dGUiOiJwdWJsaWMucHJvZHVjdHMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiJlZmVkNjRmNjYwZDIwYWUzMjgwMDUzNWI5YWJiMjJjYjJmODJkMWM2ZjRkMTZlNzhlNzhkYmIxODBkYjAzYzk0In0=', 1798871132);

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
(2, 'SHP-20261130-0002', 1, 'bandarbhan currier service', 'mu654', '2025-05-08', '2025-05-09', NULL, 'delivered', 1, NULL, '2026-11-30 01:01:36', '2026-12-24 00:32:15');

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
(2, 1, 9, NULL, 'transfer_in', 3600.000, 310.00, 'sales_order', 2, '2026-12-20 04:41:00', 1, 'fdsf', '2026-12-20 04:44:09'),
(3, 2, NULL, 3, 'production_out', 450.000, 310.00, 'finished_goods_receipt', 1, '2026-12-23 07:00:34', 1, 'Finished goods receipt 001 posted.', '2026-12-23 07:00:34'),
(4, 3, NULL, 3, 'production_out', 10.000, 310.00, 'finished_goods_receipt', 2, '2026-12-24 03:22:01', 1, 'Finished goods receipt 02 posted.', '2026-12-24 03:22:01'),
(5, 3, NULL, 3, 'production_out', 2600.000, 333.00, 'finished_goods_receipt', 3, '2026-12-24 03:53:47', 1, 'Finished goods receipt 003 posted.', '2026-12-24 03:53:47'),
(6, 1, 6, NULL, 'purchase_in', 1180.000, NULL, 'goods_receipt', 1, '2026-12-31 06:39:20', 1, 'GRN GRN-20261231-001', '2026-12-31 06:39:20'),
(7, 3, 1, NULL, 'purchase_in', 390.000, NULL, 'goods_receipt', 3, '2026-12-31 06:39:32', 1, 'GRN GRN-20261231-003', '2026-12-31 06:39:32'),
(8, 3, 9, NULL, 'purchase_in', 1450.000, NULL, 'goods_receipt', 3, '2026-12-31 06:39:32', 1, 'GRN GRN-20261231-003', '2026-12-31 06:39:32');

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
-- Table structure for table `supplier_payments`
--

CREATE TABLE `supplier_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_no` varchar(30) NOT NULL,
  `purchase_order_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `payment_date` date NOT NULL,
  `method` enum('cash','bank','cheque','mobile') NOT NULL,
  `reference_no` varchar(80) DEFAULT NULL,
  `status` enum('posted','cancelled') NOT NULL DEFAULT 'posted',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ;

--
-- Dumping data for table `supplier_payments`
--

INSERT INTO `supplier_payments` (`id`, `payment_no`, `purchase_order_id`, `amount`, `payment_date`, `method`, `reference_no`, `status`, `created_by`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'SP-000001', 3, 600000.00, '2026-12-29', 'bank', 'dfgds8545', 'posted', 1, 'gf', '2026-12-29 00:32:06', '2026-12-29 00:32:06'),
(2, 'SP-000002', 2, 135000.00, '2026-12-29', 'cash', 'dfgds854598', 'posted', 1, 'dfgg', '2026-12-29 00:38:43', '2026-12-29 00:38:44'),
(3, 'SP-000003', 3, 5000000.00, '2027-01-02', 'cash', 'dfgds8545', 'posted', 1, 'gads', '2027-01-02 00:14:47', '2027-01-02 00:14:47');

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

-- --------------------------------------------------------

--
-- Table structure for table `website_images`
--

CREATE TABLE `website_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slot` varchar(80) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(180) NOT NULL,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_images`
--

INSERT INTO `website_images` (`id`, `slot`, `image_path`, `alt_text`, `uploaded_by`, `created_at`, `updated_at`) VALUES
(1, 'home-factory-main', 'website-images/PnR37YE3b9LKrwoFGfFlS83m4WZ59vAFIO5cHBI0.png', 'premium high quality t-shirt', 1, '2026-12-26 21:29:31', '2026-12-26 21:43:36'),
(4, 'home-buyer', 'website-images/N3Ayba2Lns4Z90tvyrUm9TeyQsN9tVj8SMPpZwWH.webp', 'premium high quality t-shirt', 1, '2026-12-26 21:44:00', '2026-12-26 21:44:00'),
(5, 'home-fabric', 'website-images/7r1il7gi1L5iwQx04uAtqvgAatjaQmeUbcujYlrS.jpg', 'premium high quality comportable sports jersy', 1, '2026-12-27 00:49:13', '2026-12-29 22:12:38'),
(6, 'home-factory-production', 'website-images/nBDlsLbcRJpbea0aHXX1zHlvHmNLWZWwzMnzJjdz.webp', 'premium high quality t-shirt', 1, '2026-12-27 00:59:02', '2026-12-27 00:59:02'),
(7, 'home-factory-apparel', 'website-images/4r5ZBB9Omw2PCmK5smJti0PAwQqORQftdSHTz651.webp', 'premium high quality t-shirtpppp', 1, '2026-12-27 00:59:50', '2026-12-27 00:59:50'),
(8, 'home-hero', 'website-images/O5eVwAT7DwuiuSrUc02sZV3cIJ8RUC0F0NjSwM0x.png', 'premium high quality t-shirt', 1, '2026-12-28 00:46:53', '2026-12-29 22:17:02'),
(9, 'about-company', 'website-images/5d5ZHEu0sYKy5cLa0KbaEQ9Qem0Iw6Wix0XMsHym.jpg', 'FebricFlow Ltd.', 1, '2026-12-30 00:37:46', '2026-12-30 01:01:46');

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
-- Indexes for table `customer_payments`
--
ALTER TABLE `customer_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_payments_payment_no_unique` (`payment_no`),
  ADD KEY `customer_payments_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `customer_payments_created_by_foreign` (`created_by`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `finished_goods_receipts`
--
ALTER TABLE `finished_goods_receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `finished_goods_receipts_receipt_no_unique` (`receipt_no`),
  ADD KEY `finished_goods_receipts_warehouse_id_foreign` (`warehouse_id`),
  ADD KEY `finished_goods_receipts_product_variant_id_foreign` (`product_variant_id`),
  ADD KEY `finished_goods_receipts_received_by_foreign` (`received_by`),
  ADD KEY `finished_goods_receipts_production_order_id_status_index` (`production_order_id`,`status`),
  ADD KEY `finished_goods_receipts_quality_inspection_id_status_index` (`quality_inspection_id`,`status`);

--
-- Indexes for table `goods_receipts`
--
ALTER TABLE `goods_receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `goods_receipts_grn_no_unique` (`grn_no`),
  ADD KEY `goods_receipts_received_by_foreign` (`received_by`),
  ADD KEY `goods_receipts_purchase_order_id_status_index` (`purchase_order_id`,`status`),
  ADD KEY `goods_receipts_warehouse_id_received_date_index` (`warehouse_id`,`received_date`);

--
-- Indexes for table `goods_receipt_items`
--
ALTER TABLE `goods_receipt_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gri_receipt_po_item_unique` (`goods_receipt_id`,`purchase_order_item_id`),
  ADD KEY `goods_receipt_items_purchase_order_item_id_foreign` (`purchase_order_item_id`),
  ADD KEY `goods_receipt_items_material_id_foreign` (`material_id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `inquiries_inquiry_number_unique` (`inquiry_number`),
  ADD KEY `inquiries_handled_by_foreign` (`handled_by`),
  ADD KEY `inquiries_status_created_at_index` (`status`,`created_at`);

--
-- Indexes for table `inquiry_items`
--
ALTER TABLE `inquiry_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inquiry_items_product_id_foreign` (`product_id`),
  ADD KEY `inquiry_items_inquiry_id_product_id_index` (`inquiry_id`,`product_id`);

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
-- Indexes for table `packing_cartons`
--
ALTER TABLE `packing_cartons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `packing_cartons_carton_no_unique` (`carton_no`),
  ADD KEY `packing_cartons_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `packing_cartons_shipment_id_foreign` (`shipment_id`),
  ADD KEY `packing_cartons_packed_by_foreign` (`packed_by`);

--
-- Indexes for table `packing_carton_items`
--
ALTER TABLE `packing_carton_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carton_item_unique` (`packing_carton_id`,`sales_order_item_id`),
  ADD KEY `packing_carton_items_sales_order_item_id_foreign` (`sales_order_item_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_transactions_tran_id_unique` (`tran_id`),
  ADD UNIQUE KEY `payment_transactions_link_token_unique` (`link_token`),
  ADD UNIQUE KEY `payment_transactions_customer_payment_id_unique` (`customer_payment_id`),
  ADD KEY `payment_transactions_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `payment_transactions_created_by_foreign` (`created_by`),
  ADD KEY `payment_transactions_status_index` (`status`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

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
  ADD UNIQUE KEY `products_product_code_unique` (`product_code`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_sort_order_index` (`product_id`,`sort_order`);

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
-- Indexes for table `sales_returns`
--
ALTER TABLE `sales_returns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_returns_return_no_unique` (`return_no`),
  ADD KEY `sales_returns_shipment_id_foreign` (`shipment_id`),
  ADD KEY `sales_returns_warehouse_id_foreign` (`warehouse_id`),
  ADD KEY `sales_returns_created_by_foreign` (`created_by`);

--
-- Indexes for table `sales_return_items`
--
ALTER TABLE `sales_return_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_return_items_sales_return_id_shipment_item_id_unique` (`sales_return_id`,`shipment_item_id`),
  ADD KEY `sales_return_items_shipment_item_id_foreign` (`shipment_item_id`);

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
-- Indexes for table `supplier_payments`
--
ALTER TABLE `supplier_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `supplier_payments_payment_no_unique` (`payment_no`),
  ADD KEY `supplier_payments_purchase_order_id_foreign` (`purchase_order_id`),
  ADD KEY `supplier_payments_created_by_foreign` (`created_by`);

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
-- Indexes for table `website_images`
--
ALTER TABLE `website_images`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `website_images_slot_unique` (`slot`),
  ADD KEY `website_images_uploaded_by_foreign` (`uploaded_by`);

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
-- AUTO_INCREMENT for table `customer_payments`
--
ALTER TABLE `customer_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `finished_goods_receipts`
--
ALTER TABLE `finished_goods_receipts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `goods_receipts`
--
ALTER TABLE `goods_receipts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `goods_receipt_items`
--
ALTER TABLE `goods_receipt_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `inquiry_items`
--
ALTER TABLE `inquiry_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `packing_cartons`
--
ALTER TABLE `packing_cartons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `packing_carton_items`
--
ALTER TABLE `packing_carton_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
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
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sales_orders`
--
ALTER TABLE `sales_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sales_returns`
--
ALTER TABLE `sales_returns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sales_return_items`
--
ALTER TABLE `sales_return_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sale_order_items`
--
ALTER TABLE `sale_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
-- AUTO_INCREMENT for table `supplier_payments`
--
ALTER TABLE `supplier_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `website_images`
--
ALTER TABLE `website_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
-- Constraints for table `customer_payments`
--
ALTER TABLE `customer_payments`
  ADD CONSTRAINT `customer_payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `customer_payments_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`);

--
-- Constraints for table `finished_goods_receipts`
--
ALTER TABLE `finished_goods_receipts`
  ADD CONSTRAINT `finished_goods_receipts_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  ADD CONSTRAINT `finished_goods_receipts_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`),
  ADD CONSTRAINT `finished_goods_receipts_quality_inspection_id_foreign` FOREIGN KEY (`quality_inspection_id`) REFERENCES `quality_inspections` (`id`),
  ADD CONSTRAINT `finished_goods_receipts_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `finished_goods_receipts_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`);

--
-- Constraints for table `goods_receipts`
--
ALTER TABLE `goods_receipts`
  ADD CONSTRAINT `goods_receipts_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`),
  ADD CONSTRAINT `goods_receipts_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `goods_receipts_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`);

--
-- Constraints for table `goods_receipt_items`
--
ALTER TABLE `goods_receipt_items`
  ADD CONSTRAINT `goods_receipt_items_goods_receipt_id_foreign` FOREIGN KEY (`goods_receipt_id`) REFERENCES `goods_receipts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `goods_receipt_items_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  ADD CONSTRAINT `goods_receipt_items_purchase_order_item_id_foreign` FOREIGN KEY (`purchase_order_item_id`) REFERENCES `purchase_order_items` (`id`);

--
-- Constraints for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD CONSTRAINT `inquiries_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `inquiry_items`
--
ALTER TABLE `inquiry_items`
  ADD CONSTRAINT `inquiry_items_inquiry_id_foreign` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inquiry_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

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
-- Constraints for table `packing_cartons`
--
ALTER TABLE `packing_cartons`
  ADD CONSTRAINT `packing_cartons_packed_by_foreign` FOREIGN KEY (`packed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `packing_cartons_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`),
  ADD CONSTRAINT `packing_cartons_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `packing_carton_items`
--
ALTER TABLE `packing_carton_items`
  ADD CONSTRAINT `packing_carton_items_packing_carton_id_foreign` FOREIGN KEY (`packing_carton_id`) REFERENCES `packing_cartons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `packing_carton_items_sales_order_item_id_foreign` FOREIGN KEY (`sales_order_item_id`) REFERENCES `sale_order_items` (`id`);

--
-- Constraints for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD CONSTRAINT `payment_transactions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `payment_transactions_customer_payment_id_foreign` FOREIGN KEY (`customer_payment_id`) REFERENCES `customer_payments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payment_transactions_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`);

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
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `sales_returns`
--
ALTER TABLE `sales_returns`
  ADD CONSTRAINT `sales_returns_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `sales_returns_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`),
  ADD CONSTRAINT `sales_returns_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`);

--
-- Constraints for table `sales_return_items`
--
ALTER TABLE `sales_return_items`
  ADD CONSTRAINT `sales_return_items_sales_return_id_foreign` FOREIGN KEY (`sales_return_id`) REFERENCES `sales_returns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sales_return_items_shipment_item_id_foreign` FOREIGN KEY (`shipment_item_id`) REFERENCES `shipment_items` (`id`);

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

--
-- Constraints for table `supplier_payments`
--
ALTER TABLE `supplier_payments`
  ADD CONSTRAINT `supplier_payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `supplier_payments_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`);

--
-- Constraints for table `website_images`
--
ALTER TABLE `website_images`
  ADD CONSTRAINT `website_images_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
