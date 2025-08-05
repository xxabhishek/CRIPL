-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2024 at 01:19 PM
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
-- Database: `db_classic_erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `client_code` varchar(100) DEFAULT NULL,
  `type` bigint(20) UNSIGNED NOT NULL,
  `address` varchar(500) NOT NULL,
  `contact_person` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_banks`
--

CREATE TABLE `client_banks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `account_no` bigint(20) DEFAULT NULL,
  `bank_name` varchar(500) DEFAULT NULL,
  `account_name` varchar(500) DEFAULT NULL,
  `ifsc_code` varchar(255) DEFAULT NULL,
  `cheque_photo` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_plant`
--

CREATE TABLE `client_plant` (
  `id` bigint(20) NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `plant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `client_types`
--

CREATE TABLE `client_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coil`
--

CREATE TABLE `coil` (
  `id` int(11) NOT NULL,
  `inward_id` int(11) NOT NULL,
  `grade_id` int(11) DEFAULT NULL,
  `coil_no` varchar(11) DEFAULT NULL,
  `crr_no` varchar(100) DEFAULT NULL,
  `material_type_id` bigint(11) DEFAULT NULL,
  `row_id` int(11) DEFAULT NULL,
  `column_id` int(11) DEFAULT NULL,
  `thickness` varchar(20) NOT NULL,
  `width` int(100) NOT NULL,
  `curb_weight` decimal(8,3) NOT NULL,
  `gross_weight` decimal(8,3) NOT NULL,
  `used_coil` decimal(8,3) NOT NULL DEFAULT 0.000,
  `balanced_coil` decimal(8,3) NOT NULL DEFAULT 0.000,
  `scrap_wt` decimal(8,3) DEFAULT NULL,
  `remark` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dispatches`
--

CREATE TABLE `dispatches` (
  `id` bigint(20) NOT NULL,
  `inward_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `dispatch_good_weight` double(8,0) NOT NULL,
  `dispatch_gross_weight` double(8,0) NOT NULL,
  `disptach_location` varchar(500) NOT NULL,
  `remark` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `crr_no` varchar(100) NOT NULL,
  `total_prod_wt` double(8,2) NOT NULL,
  `rem_coil_wt` double(8,2) NOT NULL,
  `is_dispatched` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dispatch_details`
--

CREATE TABLE `dispatch_details` (
  `id` bigint(20) NOT NULL,
  `inward_id` bigint(20) NOT NULL,
  `dispatch_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `dispatch_date` date NOT NULL,
  `vehicle_no` varchar(255) NOT NULL,
  `driver_name` varchar(255) DEFAULT NULL,
  `driver_mobile` bigint(20) DEFAULT NULL,
  `logistic_id` int(11) DEFAULT NULL,
  `dispatch_weight` double(8,0) NOT NULL,
  `packing_list` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dispatch_process`
--

CREATE TABLE `dispatch_process` (
  `id` int(11) NOT NULL,
  `process_id` int(11) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `gross_weight` int(11) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `dispatch_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `plant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inwards`
--

CREATE TABLE `inwards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `vehicle_no` varchar(255) NOT NULL,
  `driver_name` varchar(500) DEFAULT NULL,
  `driver_mobile` varchar(255) NOT NULL,
  `logistic_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_no` varchar(255) NOT NULL,
  `invoice_date` date NOT NULL,
  `manufacturer_id` bigint(20) UNSIGNED NOT NULL,
  `grn_no` varchar(255) NOT NULL,
  `upload_invoice` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `plant_id` int(11) NOT NULL,
  `basic_rate_per_ton` varchar(50) DEFAULT NULL,
  `hsn_code` varchar(50) DEFAULT NULL,
  `challan_no` varchar(50) DEFAULT NULL,
  `challan_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lines`
--

CREATE TABLE `lines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `plant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logistics`
--

CREATE TABLE `logistics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `type` bigint(20) UNSIGNED NOT NULL,
  `address` varchar(500) NOT NULL,
  `contact_person` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `logistic_code` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logistic_banks`
--

CREATE TABLE `logistic_banks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `logistic_id` bigint(20) UNSIGNED NOT NULL,
  `account_no` bigint(20) NOT NULL,
  `bank_name` varchar(500) NOT NULL,
  `account_name` varchar(500) NOT NULL,
  `ifsc_code` varchar(255) NOT NULL,
  `cheque_photo` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logistic_plant`
--

CREATE TABLE `logistic_plant` (
  `id` bigint(20) NOT NULL,
  `logistic_id` bigint(20) UNSIGNED NOT NULL,
  `plant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `manufacturers`
--

CREATE TABLE `manufacturers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `type` bigint(20) UNSIGNED NOT NULL,
  `address` varchar(500) NOT NULL,
  `contact_person` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `manufacturer_code` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `manufacturer_banks`
--

CREATE TABLE `manufacturer_banks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `manufracturer_id` bigint(20) UNSIGNED NOT NULL,
  `account_no` bigint(20) NOT NULL,
  `bank_name` varchar(500) NOT NULL,
  `account_name` varchar(500) NOT NULL,
  `ifsc_code` varchar(255) NOT NULL,
  `cheque_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `manufacturer_plant`
--

CREATE TABLE `manufacturer_plant` (
  `id` bigint(20) NOT NULL,
  `manufacturer_id` bigint(20) UNSIGNED NOT NULL,
  `plant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `manufacturer_types`
--

CREATE TABLE `manufacturer_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `material_types`
--

CREATE TABLE `material_types` (
  `id` bigint(20) NOT NULL,
  `name` varchar(91) NOT NULL,
  `density` decimal(8,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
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

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'role-list', 'web', '2023-10-13 01:31:20', '2023-10-13 01:31:20'),
(2, 'role-create', 'web', '2023-10-13 01:31:20', '2023-10-13 01:31:20'),
(3, 'role-edit', 'web', '2023-10-13 01:31:20', '2023-10-13 01:31:20'),
(4, 'role-delete', 'web', '2023-10-13 01:31:20', '2023-10-13 01:31:20'),
(5, 'user-list', 'web', '2023-10-13 01:31:20', '2023-10-13 01:31:20'),
(6, 'user-create', 'web', '2023-10-13 01:31:20', '2023-10-13 01:31:20'),
(7, 'user-edit', 'web', '2023-10-13 01:31:21', '2023-10-13 01:31:21'),
(8, 'user-delete', 'web', '2023-10-13 01:31:21', '2023-10-13 01:31:21'),
(9, 'grade-list', 'web', '2023-10-13 01:31:21', '2023-10-13 01:31:21'),
(10, 'grade-create', 'web', '2023-10-13 01:31:21', '2023-10-13 01:31:21'),
(11, 'grade-edit', 'web', '2023-10-13 01:31:21', '2023-10-13 01:31:21'),
(12, 'grade-delete', 'web', '2023-10-13 01:31:21', '2023-10-13 01:31:21'),
(13, 'manufacturer-list', 'web', '2023-10-13 01:49:58', '2023-10-13 01:49:58'),
(14, 'manufacturer-create', 'web', '2023-10-13 01:49:58', '2023-10-13 01:49:58'),
(15, 'manufacturer-edit', 'web', '2023-10-13 01:49:58', '2023-10-13 01:49:58'),
(16, 'manufacturer-delete', 'web', '2023-10-13 01:49:58', '2023-10-13 01:49:58'),
(17, 'manufacturerType-list', 'web', '2023-10-16 00:02:16', '2023-10-16 00:02:16'),
(18, 'manufacturerType-create', 'web', '2023-10-16 00:02:16', '2023-10-16 00:02:16'),
(19, 'manufacturerType-edit', 'web', '2023-10-16 00:02:16', '2023-10-16 00:02:16'),
(20, 'manufacturerType-delete', 'web', '2023-10-16 00:02:17', '2023-10-16 00:02:17'),
(25, 'line-list', 'web', '2023-10-17 00:50:13', '2023-10-17 00:50:13'),
(26, 'line-create', 'web', '2023-10-17 00:50:13', '2023-10-17 00:50:13'),
(27, 'line-edit', 'web', '2023-10-17 00:50:13', '2023-10-17 00:50:13'),
(28, 'line-delete', 'web', '2023-10-17 00:50:13', '2023-10-17 00:50:13'),
(29, 'logistic-list', 'web', '2023-10-17 05:31:36', '2023-10-17 05:31:36'),
(30, 'logistic-create', 'web', '2023-10-17 05:31:36', '2023-10-17 05:31:36'),
(31, 'logistic-edit', 'web', '2023-10-17 05:31:36', '2023-10-17 05:31:36'),
(32, 'logistic-delete', 'web', '2023-10-17 05:31:36', '2023-10-17 05:31:36'),
(33, 'client-list', 'web', '2023-10-18 01:22:00', '2023-10-18 01:22:00'),
(34, 'client-create', 'web', '2023-10-18 01:22:00', '2023-10-18 01:22:00'),
(35, 'client-edit', 'web', '2023-10-18 01:22:00', '2023-10-18 01:22:00'),
(36, 'client-delete', 'web', '2023-10-18 01:22:00', '2023-10-18 01:22:00'),
(37, 'clientType-list', 'web', '2023-10-19 04:59:05', '2023-10-19 04:59:05'),
(38, 'clientType-create', 'web', '2023-10-19 04:59:05', '2023-10-19 04:59:05'),
(39, 'clientType-edit', 'web', '2023-10-19 04:59:05', '2023-10-19 04:59:05'),
(40, 'clientType-delete', 'web', '2023-10-19 04:59:05', '2023-10-19 04:59:05'),
(41, 'inward-list', 'web', '2023-10-27 00:34:16', '2023-10-27 00:34:16'),
(42, 'inward-create', 'web', '2023-10-27 00:34:16', '2023-10-27 00:34:16'),
(43, 'inward-edit', 'web', '2023-10-27 00:34:16', '2023-10-27 00:34:16'),
(44, 'inward-delete', 'web', '2023-10-27 00:34:16', '2023-10-27 00:34:16'),
(45, 'plant-list', 'web', '2023-10-31 00:57:46', '2023-10-31 00:57:46'),
(46, 'plant-create', 'web', '2023-10-31 00:57:46', '2023-10-31 00:57:46'),
(47, 'plant-edit', 'web', '2023-10-31 00:57:46', '2023-10-31 00:57:46'),
(48, 'plant-delete', 'web', '2023-10-31 00:57:46', '2023-10-31 00:57:46'),
(49, 'row-list', 'web', '2023-11-01 03:33:48', '2023-11-01 03:33:48'),
(50, 'row-create', 'web', '2023-11-01 03:33:48', '2023-11-01 03:33:48'),
(51, 'row-edit', 'web', '2023-11-01 03:33:48', '2023-11-01 03:33:48'),
(52, 'row-delete', 'web', '2023-11-01 03:33:48', '2023-11-01 03:33:48'),
(53, 'column-list', 'web', '2023-11-03 02:15:49', '2023-11-03 02:15:49'),
(54, 'column-create', 'web', '2023-11-03 02:15:49', '2023-11-03 02:15:49'),
(55, 'column-edit', 'web', '2023-11-03 02:15:49', '2023-11-03 02:15:49'),
(56, 'column-delete', 'web', '2023-11-03 02:15:49', '2023-11-03 02:15:49'),
(65, 'plan-list', 'web', '2023-11-27 01:02:36', '2023-11-27 01:02:36'),
(66, 'plan-create', 'web', '2023-11-27 01:02:36', '2023-11-27 01:02:36'),
(67, 'plan-edit', 'web', '2023-11-27 01:02:36', '2023-11-27 01:02:36'),
(68, 'plan-delete', 'web', '2023-11-27 01:02:36', '2023-11-27 01:02:36'),
(69, 'dispatch-list', 'web', '2023-12-07 01:32:21', '2023-12-07 01:32:21'),
(70, 'dispatch-create', 'web', '2023-12-07 01:32:21', '2023-12-07 01:32:21'),
(71, 'dispatch-edit', 'web', '2023-12-07 01:32:21', '2023-12-07 01:32:21'),
(72, 'dispatch-delete', 'web', '2023-12-07 01:32:21', '2023-12-07 01:32:21'),
(73, 'dispatchDetails-list', 'web', '2023-12-07 03:47:39', '2023-12-07 03:47:39'),
(74, 'dispatchDetails-create', 'web', '2023-12-07 03:47:39', '2023-12-07 03:47:39'),
(75, 'dispatchDetails-edit', 'web', '2023-12-07 03:47:39', '2023-12-07 03:47:39'),
(76, 'dispatchDetails-delete', 'web', '2023-12-07 03:47:39', '2023-12-07 03:47:39'),
(77, 'scrap-list', 'web', '2023-12-07 03:47:39', '2023-12-07 03:47:39'),
(78, 'scrap-create', 'web', '2024-03-15 07:53:30', '2024-03-15 07:53:30'),
(79, 'scrap-edit', 'web', '2024-03-15 07:54:17', '2024-03-15 07:54:17'),
(80, 'approve-plan', 'web', '2024-04-16 18:31:49', '2024-04-16 18:31:49'),
(81, 'reject-plan', 'web', '2024-04-16 18:31:49', '2024-04-16 18:31:49');

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inward_id` bigint(20) NOT NULL,
  `coil_id` bigint(20) UNSIGNED NOT NULL,
  `line_id` bigint(20) UNSIGNED DEFAULT NULL,
  `grade_id` bigint(20) UNSIGNED NOT NULL,
  `plan_weight` double(8,0) NOT NULL DEFAULT 0,
  `plan_status` varchar(255) NOT NULL DEFAULT 'Pending',
  `reason` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `rejected_by` enum('client','employee') NOT NULL,
  `production_qty_at_reject` int(11) DEFAULT NULL,
  `production_weight_at_reject` int(11) DEFAULT NULL,
  `remark_at_reject` varchar(255) DEFAULT NULL,
  `under_prod_remark` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plants`
--

CREATE TABLE `plants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plants`
--

INSERT INTO `plants` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Plant 1', '2024-12-13 02:57:53', '2024-12-13 02:57:53'),
(2, 'Plant 2', '2024-12-13 02:58:02', '2024-12-13 02:58:02');

-- --------------------------------------------------------

--
-- Table structure for table `plan_details`
--

CREATE TABLE `plan_details` (
  `id` bigint(20) NOT NULL,
  `plan_id` bigint(20) NOT NULL,
  `width` varchar(255) NOT NULL,
  `length` varchar(255) DEFAULT NULL,
  `qty` varchar(255) NOT NULL,
  `prod_qty` float DEFAULT NULL,
  `prod_weight` double(8,3) DEFAULT NULL,
  `bal_prod_weight` double(8,3) NOT NULL,
  `dep_prod_weight` double(8,3) DEFAULT NULL,
  `process_id` int(11) DEFAULT NULL,
  `qty_per_packet` int(11) DEFAULT NULL,
  `packet_count` int(11) DEFAULT NULL,
  `od` int(11) DEFAULT NULL,
  `built_up` varchar(100) DEFAULT NULL,
  `coil_qty` int(11) DEFAULT NULL,
  `is_packing_details` int(11) DEFAULT NULL,
  `remark` varchar(250) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plan_process`
--

CREATE TABLE `plan_process` (
  `id` int(11) NOT NULL,
  `line_id` int(11) NOT NULL,
  `qty_per_packet` int(11) DEFAULT NULL,
  `packet_count` int(11) DEFAULT NULL,
  `od` decimal(8,2) DEFAULT NULL,
  `built_up` varchar(100) DEFAULT NULL,
  `coil_qty` int(11) DEFAULT NULL,
  `plan_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `is_dispatched` int(11) NOT NULL DEFAULT 0,
  `is_packing_details` int(11) DEFAULT 0,
  `remark` varchar(250) DEFAULT NULL,
  `is_dependent` int(11) DEFAULT NULL,
  `processSelect` int(11) DEFAULT NULL,
  `dimensionSelect` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(1, 'admin', 'web', '2024-12-13 02:57:37', '2024-12-13 02:57:37');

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
-- Table structure for table `scrap`
--

CREATE TABLE `scrap` (
  `id` int(11) NOT NULL,
  `coil_id` int(10) DEFAULT NULL,
  `scrap_wt` decimal(8,2) DEFAULT NULL,
  `gross_weight` int(11) DEFAULT NULL,
  `good_weight` int(11) DEFAULT NULL,
  `coil_weight` int(11) DEFAULT NULL,
  `scrap_status` varchar(255) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `scrap_location` varchar(150) DEFAULT NULL,
  `scrap_remark` varchar(255) DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL,
  `vehicle_no` varchar(255) DEFAULT NULL,
  `driver_name` varchar(255) DEFAULT NULL,
  `driver_mobile` bigint(20) DEFAULT NULL,
  `logistic_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `scrap_details`
--

CREATE TABLE `scrap_details` (
  `id` int(11) NOT NULL,
  `scrap_id` int(11) NOT NULL,
  `coil_id` int(11) DEFAULT NULL,
  `scrap_dispatch_date` timestamp NULL DEFAULT NULL,
  `scrap_weight` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `actual_dispatch_weight` decimal(8,2) DEFAULT 0.00,
  `client_id` int(11) DEFAULT NULL,
  `vehicle_no` varchar(255) DEFAULT NULL,
  `driver_name` varchar(255) DEFAULT NULL,
  `driver_mobile` bigint(20) DEFAULT NULL,
  `logistic_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(1, 'Admin', 'admin@gmail.com', NULL, '$2y$10$7wa//9WKkKmwVpviYUfQuemn/1yHSnIaoArX0WkZzRXiHvnzia/eS', NULL, '2024-12-13 02:57:37', '2024-12-13 02:57:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `lines`
--
ALTER TABLE `lines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lines_plant_id_foreign` (`plant_id`);

--
-- Indexes for table `manufacturers`
--
ALTER TABLE `manufacturers`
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
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lines`
--
ALTER TABLE `lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `manufacturers`
--
ALTER TABLE `manufacturers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `plants`
--
ALTER TABLE `plants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lines`
--
ALTER TABLE `lines`
  ADD CONSTRAINT `lines_plant_id_foreign` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`);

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
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
