-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2025 at 11:39 AM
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
-- Database: `classic_roof`
--

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) NOT NULL,
  `name` varchar(191) NOT NULL,
  `client_code` varchar(100) DEFAULT NULL,
  `type` bigint(20) NOT NULL,
  `address` varchar(500) NOT NULL,
  `contact_person` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `client_code`, `type`, `address`, `contact_person`, `email`, `mobile`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'TATA', 'CLI00001', 1, 'delhi-90', 'Tata Admin', 'tata@gmail.com', '9999999999', '2025-01-21 01:07:12', '2025-01-21 01:07:12', NULL),
(2, 'JSW', 'CLI00002', 2, 'PUNE', 'JSW ADMIN`', 'jsw@gmsil.com', '8767792472', '2025-01-21 01:12:04', '2025-01-21 01:12:04', NULL),
(3, 'MAHINDRA', 'CLI00003', 3, 'Noida', 'Mahindra', 'mahindra@gmail.com', '7878789044', '2025-01-21 01:14:54', '2025-01-21 01:14:54', NULL);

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

--
-- Dumping data for table `client_banks`
--

INSERT INTO `client_banks` (`id`, `client_id`, `account_no`, `bank_name`, `account_name`, `ifsc_code`, `cheque_photo`, `logo`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 112345678, 'SBI', 'Admin Tata', 'UTIB0000124', NULL, NULL, '2025-01-21 01:07:12', '2025-01-21 01:07:46', NULL),
(2, 2, 112345670, 'HDFC', 'JSW HOLDER', 'HDFC0001010', '2025-01-21_RcNjS_selfphoto.jpg', '', '2025-01-21 01:12:04', '2025-01-21 01:12:04', NULL),
(3, 3, 667788990011, 'Maharashtra Bank', 'Mahindra holder', 'KKBK0000172', '2025-01-21_1rMaE_classicroofcoverimage.png', '', '2025-01-21 01:14:54', '2025-01-21 01:14:54', NULL);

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

--
-- Dumping data for table `client_plant`
--

INSERT INTO `client_plant` (`id`, `client_id`, `plant_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 1, 1, '2025-01-21 01:07:46', '2025-01-21 01:07:46', NULL),
(3, 1, 2, '2025-01-21 01:07:46', '2025-01-21 01:07:46', NULL),
(4, 2, 2, '2025-01-21 01:12:04', '2025-01-21 01:12:04', NULL),
(5, 3, 1, '2025-01-21 01:14:54', '2025-01-21 01:14:54', NULL),
(6, 3, 2, '2025-01-21 01:14:54', '2025-01-21 01:14:54', NULL);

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

--
-- Dumping data for table `client_types`
--

INSERT INTO `client_types` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Tata', '2025-01-21 01:02:56', '2025-01-21 01:02:56', NULL),
(2, 'Jsw', '2025-01-21 01:03:15', '2025-01-21 01:03:15', NULL),
(3, 'Mahindra', '2025-01-21 01:03:48', '2025-01-21 01:03:48', NULL),
(4, 'Mungi', '2025-01-21 01:04:51', '2025-01-21 01:04:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `coil`
--

CREATE TABLE `coil` (
  `id` int(11) NOT NULL,
  `inward_id` int(11) NOT NULL,
  `grade_id` varchar(110) DEFAULT NULL,
  `coil_no` varchar(11) DEFAULT NULL,
  `crr_no` varchar(100) DEFAULT NULL,
  `material_type_id` bigint(11) DEFAULT NULL,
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
  `deleted_at` int(11) DEFAULT NULL,
  `is_scrap` int(11) DEFAULT 0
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
  `crr_no` varchar(100) NOT NULL,
  `total_prod_wt` double(8,2) NOT NULL,
  `rem_coil_wt` double(8,2) NOT NULL,
  `is_dispatched` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dispatches`
--

INSERT INTO `dispatches` (`id`, `inward_id`, `plan_id`, `dispatch_good_weight`, `dispatch_gross_weight`, `disptach_location`, `remark`, `crr_no`, `total_prod_wt`, `rem_coil_wt`, `is_dispatched`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 1, 0, 0, '', '', 'CRRAA00001', 124.00, 176.00, 1, '2025-01-18 01:47:40', '2025-01-18 02:02:31', NULL),
(2, 2, 1, 0, 0, '', '', 'CRRAA00001', 124.00, 176.00, 0, '2025-01-18 01:48:08', '2025-01-18 01:48:08', NULL),
(3, 2, 1, 0, 0, '', '', 'CRRAA00001', 124.00, 176.00, 1, '2025-01-18 02:03:50', '2025-01-18 02:05:14', NULL),
(4, 3, 9, 0, 0, '', '', 'CRRAA00002', 127.25, 272.75, 1, '2025-01-18 02:09:18', '2025-01-18 02:11:54', NULL),
(5, 3, 9, 0, 0, '', '', 'CRRAA00002', 127.25, 272.75, 0, '2025-01-18 02:11:20', '2025-01-18 02:11:20', NULL),
(6, 2, 1, 0, 0, '', '', 'CRRAA00001', 32.00, 368.00, 1, '2025-01-20 02:41:22', '2025-01-20 02:45:27', NULL),
(7, 2, 1, 0, 0, '', '', 'CRRAA00001', 32.00, 368.00, 0, '2025-01-20 02:44:27', '2025-01-20 02:44:27', NULL),
(8, 4, 2, 0, 0, '', '', 'CRRAA00004', 114.90, 285.10, 1, '2025-01-21 03:28:33', '2025-01-21 03:30:05', NULL),
(9, 4, 2, 0, 0, '', '', 'CRRAA00004', 114.90, 285.10, 0, '2025-01-21 03:29:36', '2025-01-21 03:29:36', NULL);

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

--
-- Dumping data for table `dispatch_details`
--

INSERT INTO `dispatch_details` (`id`, `inward_id`, `dispatch_id`, `plan_id`, `dispatch_date`, `vehicle_no`, `driver_name`, `driver_mobile`, `logistic_id`, `dispatch_weight`, `packing_list`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 1, 1, '2025-01-18', 'MH12AA1230', NULL, NULL, NULL, 5, '2025-01-18_3inK_create1.blade.php', '2025-01-18 02:02:31', '2025-01-18 02:02:31', NULL),
(2, 2, 3, 1, '2025-01-18', 'MH14BF4211', NULL, NULL, NULL, 10, '2025-01-18_YfDT_createnew.blade.zip', '2025-01-18 02:05:14', '2025-01-18 02:05:14', NULL),
(3, 3, 4, 9, '2025-01-18', 'MH14BF4210', NULL, NULL, NULL, 10, '2025-01-18_4PZj_home.blade.php', '2025-01-18 02:11:54', '2025-01-18 02:11:54', NULL),
(4, 2, 6, 1, '2025-01-20', 'MH12AA1234', NULL, NULL, NULL, 1, '2025-01-20_XBBe_createnew.blade.php', '2025-01-20 02:45:27', '2025-01-20 02:45:27', NULL),
(5, 8, 8, 2, '2025-01-21', 'MH12AA1234', NULL, NULL, NULL, 1, '2025-01-21_tF6Y_screencapture-127-0-0-1-8000-plan-create-2025-01-19-12_02_12.png', '2025-01-21 03:30:05', '2025-01-21 03:30:31', NULL);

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

--
-- Dumping data for table `dispatch_process`
--

INSERT INTO `dispatch_process` (`id`, `process_id`, `location`, `gross_weight`, `remark`, `created_at`, `updated_at`, `deleted_at`, `dispatch_id`) VALUES
(1, 7, 'a', 120, 'aa', '2025-01-18 01:48:08', '2025-01-18 01:48:08', NULL, 2),
(2, 8, 'hadapsar,CR', 4, 'ddddddd', '2025-01-18 02:03:50', '2025-01-18 02:03:50', NULL, 3),
(3, 34, 'hadapsar,CR', 7, 'completed', '2025-01-18 02:09:18', '2025-01-18 02:09:18', NULL, 4),
(4, 33, 'Hadapsar,cr', 13, 'dimensions completed', '2025-01-18 02:11:20', '2025-01-18 02:11:20', NULL, 5),
(5, 1, 'Hadapsar,cr', 12, 'completed', '2025-01-20 02:41:22', '2025-01-20 02:41:22', NULL, 6),
(6, 2, 'hadapsar-90', 1, 'ur all process has been completed', '2025-01-20 02:44:27', '2025-01-20 02:44:27', NULL, 7),
(7, 5, 'Hadapsar,cr', 1, 'gg', '2025-01-21 03:28:33', '2025-01-21 03:28:33', NULL, 8),
(8, 6, 'aa', 18, 'hh', '2025-01-21 03:29:36', '2025-01-21 03:29:36', NULL, 9);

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

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `name`, `plant_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'tru', 1, '2024-12-15 22:57:44', '2024-12-15 22:57:44', NULL),
(2, 'Trupti', 1, '2024-12-15 23:00:32', '2024-12-15 23:00:32', NULL),
(3, 'hd', 1, '2024-12-16 00:56:24', '2024-12-16 00:56:24', NULL),
(4, 'q', 1, '2024-12-16 01:11:53', '2024-12-16 01:11:53', NULL),
(5, 'ty', 1, '2024-12-16 01:14:48', '2024-12-16 01:14:48', NULL),
(6, 'ui', 1, '2024-12-16 01:32:21', '2024-12-16 01:32:21', NULL),
(7, 'lm', 1, '2024-12-16 09:42:11', '2024-12-16 09:42:11', NULL),
(8, 'ab', 1, '2024-12-17 02:55:44', '2024-12-17 02:55:44', NULL),
(9, 'bn', 1, '2024-12-17 02:57:33', '2024-12-17 02:57:33', NULL),
(10, 'neww', 1, '2024-12-17 05:00:48', '2024-12-17 05:00:48', NULL),
(11, 'uio', 1, '2024-12-18 02:07:31', '2024-12-18 02:07:31', NULL),
(12, 'newlly', 1, '2024-12-22 06:23:25', '2024-12-22 06:23:25', NULL),
(13, 'abc', 2, '2024-12-22 06:57:41', '2024-12-22 06:57:41', NULL),
(14, 'nnm', 2, '2024-12-22 08:03:41', '2024-12-22 08:03:41', NULL),
(15, 'abcdef', 1, '2024-12-22 09:39:34', '2024-12-22 09:39:34', NULL),
(16, 'qqq', 1, '2024-12-22 09:49:37', '2024-12-22 09:49:37', NULL),
(17, 'pppppp', 1, '2024-12-23 05:58:37', '2024-12-23 05:58:37', NULL),
(18, 'qerf', 1, '2024-12-24 05:38:14', '2024-12-24 05:38:14', NULL),
(19, 'HR2D', 1, '2025-01-11 19:15:28', '2025-01-11 19:15:28', NULL),
(20, 'HR2A', 1, '2025-01-11 19:15:28', '2025-01-11 19:15:28', NULL),
(21, 'CR2A', 1, '2025-01-12 09:12:48', '2025-01-12 09:12:48', NULL),
(22, 'GRADE2', 1, '2025-01-12 10:34:20', '2025-01-12 10:34:20', NULL),
(23, 'GRADE3', 2, '2025-01-12 10:54:08', '2025-01-12 10:54:08', NULL),
(24, 'HIJK', 1, '2025-01-12 10:57:52', '2025-01-12 10:57:52', NULL),
(25, 'GRADE1', 1, '2025-01-12 22:52:07', '2025-01-12 22:52:07', NULL),
(26, 'CSR2', 1, '2025-01-12 22:52:07', '2025-01-12 22:52:07', NULL),
(27, 'CR22', 2, '2025-01-12 23:11:51', '2025-01-12 23:11:51', NULL),
(28, 'F2ZS', 2, '2025-01-12 23:11:51', '2025-01-12 23:11:51', NULL),
(29, 'HR3D', 1, '2025-01-13 00:24:34', '2025-01-13 00:24:34', NULL),
(30, 'oooo', 2, '2025-01-15 04:53:17', '2025-01-15 04:53:17', NULL),
(31, 'D1 GRADE', 2, '2025-01-16 00:30:42', '2025-01-16 00:30:42', NULL),
(32, 'D2 GRADE', 2, '2025-01-16 00:30:42', '2025-01-16 00:30:42', NULL),
(33, 'E1 GRADE', 2, '2025-01-16 00:44:50', '2025-01-16 00:44:50', NULL),
(34, 'S1 GR', 2, '2025-01-18 00:10:13', '2025-01-18 00:10:13', NULL),
(35, 'S2 GR', 2, '2025-01-18 00:10:13', '2025-01-18 00:10:13', NULL),
(36, 'HR31', 1, '2025-01-20 05:08:40', '2025-01-20 05:08:40', NULL),
(37, 'GR12', 1, '2025-01-20 05:09:54', '2025-01-20 05:09:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inwards`
--

CREATE TABLE `inwards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `vehicle_no` varchar(255) NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_no` varchar(255) DEFAULT NULL,
  `invoice_date` date NOT NULL,
  `manufacturer_id` bigint(20) UNSIGNED NOT NULL,
  `grn_no` varchar(255) NOT NULL,
  `upload_invoice` varchar(100) DEFAULT NULL,
  `plant_id` int(11) NOT NULL,
  `basic_rate_per_ton` varchar(50) DEFAULT NULL,
  `hsn_code` varchar(50) DEFAULT NULL,
  `challan_no` varchar(50) DEFAULT NULL,
  `challan_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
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
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lines`
--

INSERT INTO `lines` (`id`, `name`, `plant_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 'CRS', 1, NULL, NULL, NULL),
(4, 'CTL', 1, NULL, NULL, NULL),
(5, 'Narrow CTL', 1, NULL, NULL, NULL);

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

--
-- Dumping data for table `manufacturers`
--

INSERT INTO `manufacturers` (`id`, `name`, `type`, `address`, `contact_person`, `email`, `mobile`, `manufacturer_code`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'TATA', 1, 'DELHI', 'TATA', 'tata@gmail.com', '9090909012', 'MFG0001', '2025-01-21 01:18:31', '2025-01-21 01:18:31', NULL),
(2, 'JSW', 3, 'PUNW', 'JSW', 'jsw@gmsil.com', '89897864521', 'MFG0002', '2025-01-21 01:20:17', '2025-01-21 01:20:17', NULL),
(3, 'Mahindra', 2, 'NOIDA', 'MAHINDRA', 'mahin@gmail.com', '909092312', 'MFG0003', '2025-01-21 01:21:25', '2025-01-21 01:21:25', NULL);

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

--
-- Dumping data for table `manufacturer_banks`
--

INSERT INTO `manufacturer_banks` (`id`, `manufracturer_id`, `account_no`, `bank_name`, `account_name`, `ifsc_code`, `cheque_photo`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 12345678900, 'SBH', 'TATA', 'UTIB0000124', '2025-01-21_gcGlA_createnew.blade (5).zip', '2025-01-21 01:18:31', '2025-01-21 01:18:31', NULL),
(2, 2, 11312345678, 'hdfc', 'JSW', 'PKGB0010889', '2025-01-21_1rJcT_classicroofcover1.png', '2025-01-21 01:20:17', '2025-01-21 01:20:17', NULL),
(3, 3, 11312345670, 'Maharashtra Bank', 'Mahindra holder', 'UTIB0000124', '2025-01-21_8fctz_classicroofcoverimage.png', '2025-01-21 01:21:25', '2025-01-21 01:21:25', NULL);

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

--
-- Dumping data for table `manufacturer_plant`
--

INSERT INTO `manufacturer_plant` (`id`, `manufacturer_id`, `plant_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, '2025-01-21 01:18:31', '2025-01-21 01:18:31', NULL),
(2, 1, 2, '2025-01-21 01:18:31', '2025-01-21 01:18:31', NULL),
(3, 2, 2, '2025-01-21 01:20:17', '2025-01-21 01:20:17', NULL),
(4, 3, 1, '2025-01-21 01:21:25', '2025-01-21 01:21:25', NULL),
(5, 3, 2, '2025-01-21 01:21:25', '2025-01-21 01:21:25', NULL);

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

--
-- Dumping data for table `manufacturer_types`
--

INSERT INTO `manufacturer_types` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'T', '2025-01-21 01:16:29', '2025-01-21 01:16:29', NULL),
(2, 'M', '2025-01-21 01:16:44', '2025-01-21 01:16:44', NULL),
(3, 'J', '2025-01-21 01:17:02', '2025-01-21 01:17:02', NULL);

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
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `material_types`
--

INSERT INTO `material_types` (`id`, `name`, `density`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'HR', 7.85, '2024-12-17 07:46:34', '2024-12-17 07:46:34', NULL),
(1, 'HR', 7.85, '2024-12-17 07:46:34', '2024-12-17 07:46:34', NULL);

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
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_12_09_103013_create_permission_tables', 1),
(6, '2024_12_09_102722_create_plants_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_permissions`
--

INSERT INTO `model_has_permissions` (`permission_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 18),
(1, 'App\\Models\\User', 29),
(2, 'App\\Models\\User', 18),
(2, 'App\\Models\\User', 29),
(3, 'App\\Models\\User', 18),
(3, 'App\\Models\\User', 29),
(4, 'App\\Models\\User', 18),
(4, 'App\\Models\\User', 29),
(5, 'App\\Models\\User', 18),
(5, 'App\\Models\\User', 29),
(6, 'App\\Models\\User', 6),
(6, 'App\\Models\\User', 9),
(6, 'App\\Models\\User', 16),
(6, 'App\\Models\\User', 18),
(6, 'App\\Models\\User', 25),
(6, 'App\\Models\\User', 29),
(7, 'App\\Models\\User', 6),
(7, 'App\\Models\\User', 9),
(7, 'App\\Models\\User', 16),
(7, 'App\\Models\\User', 18),
(7, 'App\\Models\\User', 25),
(7, 'App\\Models\\User', 29),
(8, 'App\\Models\\User', 6),
(8, 'App\\Models\\User', 9),
(8, 'App\\Models\\User', 16),
(8, 'App\\Models\\User', 18),
(8, 'App\\Models\\User', 25),
(8, 'App\\Models\\User', 29),
(9, 'App\\Models\\User', 6),
(9, 'App\\Models\\User', 9),
(9, 'App\\Models\\User', 16),
(9, 'App\\Models\\User', 18),
(9, 'App\\Models\\User', 25),
(9, 'App\\Models\\User', 29),
(10, 'App\\Models\\User', 6),
(10, 'App\\Models\\User', 9),
(10, 'App\\Models\\User', 16),
(10, 'App\\Models\\User', 18),
(10, 'App\\Models\\User', 25),
(10, 'App\\Models\\User', 29),
(11, 'App\\Models\\User', 9),
(11, 'App\\Models\\User', 16),
(11, 'App\\Models\\User', 18),
(11, 'App\\Models\\User', 25),
(11, 'App\\Models\\User', 29),
(12, 'App\\Models\\User', 9),
(12, 'App\\Models\\User', 16),
(12, 'App\\Models\\User', 18),
(12, 'App\\Models\\User', 25),
(12, 'App\\Models\\User', 29),
(13, 'App\\Models\\User', 9),
(13, 'App\\Models\\User', 16),
(13, 'App\\Models\\User', 18),
(13, 'App\\Models\\User', 25),
(13, 'App\\Models\\User', 29),
(14, 'App\\Models\\User', 9),
(14, 'App\\Models\\User', 16),
(14, 'App\\Models\\User', 18),
(14, 'App\\Models\\User', 25),
(14, 'App\\Models\\User', 29),
(15, 'App\\Models\\User', 9),
(15, 'App\\Models\\User', 16),
(15, 'App\\Models\\User', 18),
(15, 'App\\Models\\User', 25),
(15, 'App\\Models\\User', 29),
(16, 'App\\Models\\User', 18),
(16, 'App\\Models\\User', 29),
(17, 'App\\Models\\User', 18),
(17, 'App\\Models\\User', 29),
(18, 'App\\Models\\User', 18),
(18, 'App\\Models\\User', 29),
(19, 'App\\Models\\User', 18),
(19, 'App\\Models\\User', 29),
(20, 'App\\Models\\User', 18),
(20, 'App\\Models\\User', 29),
(21, 'App\\Models\\User', 18),
(21, 'App\\Models\\User', 29),
(22, 'App\\Models\\User', 18),
(22, 'App\\Models\\User', 29),
(23, 'App\\Models\\User', 18),
(23, 'App\\Models\\User', 29),
(24, 'App\\Models\\User', 18),
(24, 'App\\Models\\User', 29),
(25, 'App\\Models\\User', 18),
(25, 'App\\Models\\User', 29),
(26, 'App\\Models\\User', 18),
(26, 'App\\Models\\User', 29),
(27, 'App\\Models\\User', 18),
(27, 'App\\Models\\User', 29),
(28, 'App\\Models\\User', 18),
(28, 'App\\Models\\User', 29),
(29, 'App\\Models\\User', 18),
(29, 'App\\Models\\User', 29),
(30, 'App\\Models\\User', 18),
(30, 'App\\Models\\User', 29),
(31, 'App\\Models\\User', 18),
(31, 'App\\Models\\User', 29),
(32, 'App\\Models\\User', 18),
(32, 'App\\Models\\User', 29),
(33, 'App\\Models\\User', 18),
(33, 'App\\Models\\User', 29),
(34, 'App\\Models\\User', 18),
(34, 'App\\Models\\User', 29),
(35, 'App\\Models\\User', 18),
(35, 'App\\Models\\User', 29),
(36, 'App\\Models\\User', 18),
(36, 'App\\Models\\User', 29),
(37, 'App\\Models\\User', 18),
(37, 'App\\Models\\User', 29),
(38, 'App\\Models\\User', 18),
(38, 'App\\Models\\User', 29),
(39, 'App\\Models\\User', 18),
(39, 'App\\Models\\User', 29),
(40, 'App\\Models\\User', 18),
(40, 'App\\Models\\User', 29),
(51, 'App\\Models\\User', 14),
(51, 'App\\Models\\User', 18),
(51, 'App\\Models\\User', 28),
(51, 'App\\Models\\User', 29),
(52, 'App\\Models\\User', 14),
(52, 'App\\Models\\User', 18),
(52, 'App\\Models\\User', 28),
(52, 'App\\Models\\User', 29),
(53, 'App\\Models\\User', 14),
(53, 'App\\Models\\User', 18),
(53, 'App\\Models\\User', 28),
(53, 'App\\Models\\User', 29),
(54, 'App\\Models\\User', 14),
(54, 'App\\Models\\User', 18),
(54, 'App\\Models\\User', 28),
(54, 'App\\Models\\User', 29),
(55, 'App\\Models\\User', 14),
(55, 'App\\Models\\User', 18),
(55, 'App\\Models\\User', 28),
(55, 'App\\Models\\User', 29),
(56, 'App\\Models\\User', 18),
(56, 'App\\Models\\User', 29),
(57, 'App\\Models\\User', 18),
(57, 'App\\Models\\User', 29),
(58, 'App\\Models\\User', 18),
(58, 'App\\Models\\User', 29),
(59, 'App\\Models\\User', 18),
(59, 'App\\Models\\User', 29),
(60, 'App\\Models\\User', 18),
(60, 'App\\Models\\User', 29),
(61, 'App\\Models\\User', 9),
(61, 'App\\Models\\User', 14),
(61, 'App\\Models\\User', 18),
(61, 'App\\Models\\User', 28),
(61, 'App\\Models\\User', 29),
(62, 'App\\Models\\User', 9),
(62, 'App\\Models\\User', 14),
(62, 'App\\Models\\User', 18),
(62, 'App\\Models\\User', 28),
(62, 'App\\Models\\User', 29),
(63, 'App\\Models\\User', 9),
(63, 'App\\Models\\User', 14),
(63, 'App\\Models\\User', 18),
(63, 'App\\Models\\User', 28),
(63, 'App\\Models\\User', 29),
(64, 'App\\Models\\User', 9),
(64, 'App\\Models\\User', 14),
(64, 'App\\Models\\User', 18),
(64, 'App\\Models\\User', 28),
(64, 'App\\Models\\User', 29),
(65, 'App\\Models\\User', 9),
(65, 'App\\Models\\User', 14),
(65, 'App\\Models\\User', 18),
(65, 'App\\Models\\User', 28),
(65, 'App\\Models\\User', 29),
(66, 'App\\Models\\User', 29),
(67, 'App\\Models\\User', 29);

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
(1, 'App\\Models\\User', 5),
(1, 'App\\Models\\User', 8),
(1, 'App\\Models\\User', 13),
(1, 'App\\Models\\User', 17),
(1, 'App\\Models\\User', 18),
(1, 'App\\Models\\User', 19),
(1, 'App\\Models\\User', 26),
(1, 'App\\Models\\User', 40),
(1, 'App\\Models\\User', 46),
(3, 'App\\Models\\User', 11),
(3, 'App\\Models\\User', 14),
(3, 'App\\Models\\User', 18),
(3, 'App\\Models\\User', 22),
(3, 'App\\Models\\User', 28),
(3, 'App\\Models\\User', 43),
(3, 'App\\Models\\User', 48),
(4, 'App\\Models\\User', 12),
(4, 'App\\Models\\User', 15),
(4, 'App\\Models\\User', 18),
(4, 'App\\Models\\User', 23),
(4, 'App\\Models\\User', 29),
(4, 'App\\Models\\User', 30),
(4, 'App\\Models\\User', 34),
(4, 'App\\Models\\User', 44),
(4, 'App\\Models\\User', 49),
(5, 'App\\Models\\User', 9),
(5, 'App\\Models\\User', 10),
(5, 'App\\Models\\User', 18),
(5, 'App\\Models\\User', 20),
(5, 'App\\Models\\User', 21),
(5, 'App\\Models\\User', 24),
(5, 'App\\Models\\User', 25),
(5, 'App\\Models\\User', 27),
(5, 'App\\Models\\User', 32),
(5, 'App\\Models\\User', 33),
(5, 'App\\Models\\User', 35),
(5, 'App\\Models\\User', 36),
(5, 'App\\Models\\User', 38),
(5, 'App\\Models\\User', 47),
(5, 'App\\Models\\User', 50),
(6, 'App\\Models\\User', 31),
(6, 'App\\Models\\User', 39),
(6, 'App\\Models\\User', 45),
(6, 'App\\Models\\User', 51),
(6, 'App\\Models\\User', 52),
(8, 'App\\Models\\User', 41),
(8, 'App\\Models\\User', 42);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('truptia.magdum@gmail.com', '$2y$10$WJr4Oop6d9rYHNcJy2Tv2.rxIvMBdmU/AZzvMiqPTzzMZNCQUMTU2', '2025-01-03 04:29:55'),
('truptia.magdum@gmail.com', '$2y$10$WJr4Oop6d9rYHNcJy2Tv2.rxIvMBdmU/AZzvMiqPTzzMZNCQUMTU2', '2025-01-03 04:29:55'),
('abhishekadatrao701@gmail.com', '$2y$10$Lwx6ZTN590qnxL2d0YywZeoWw6xbVNVoMaNJjt.3xHVByHuoxS4H.', '2025-01-11 02:32:56');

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
(1, 'add-plant', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(2, 'show-plant', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(3, 'edit-plant', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(4, 'update-plant', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(5, 'delete-plant', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(6, 'add-inward', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(7, 'show-inward', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(8, 'edit-inward', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(9, 'update-inward', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(10, 'delete-inward', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(11, 'add-plan', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(12, 'show-plan', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(13, 'edit-plan', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(14, 'update-plan', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(15, 'delete-plan', 'web', '2025-01-11 03:17:49', '2025-01-11 03:17:49'),
(16, 'add-client', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(17, 'show-client', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(18, 'edit-client', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(19, 'update-client', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(20, 'delete-client', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(21, 'add-clienttype', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(22, 'show-clienttype', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(23, 'edit-clienttype', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(24, 'update-clienttype', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(25, 'delete-clienttype', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(26, 'add-line', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(27, 'show-line', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(28, 'edit-line', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(29, 'update-line', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(30, 'delete-line', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(31, 'add-manufacturer', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(32, 'show-manufacturer', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(33, 'edit-manufacturer', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(34, 'update-manufacturer', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(35, 'delete-manufacturer', 'web', '2025-01-11 04:21:32', '2025-01-11 04:21:32'),
(36, 'add-manufacturertype', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(37, 'show-manufacturertype', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(38, 'edit-manufacturertype', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(39, 'update-manufacturertype', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(40, 'delete-manufacturertype', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(41, 'add-user', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(42, 'show-user', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(43, 'edit-user', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(44, 'update-user', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(45, 'delete-user', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(46, 'add-role', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(47, 'show-role', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(48, 'edit-role', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(49, 'update-role', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(50, 'delete-role', 'web', '2025-01-11 04:21:33', '2025-01-11 04:21:33'),
(51, 'add-dispatch', 'web', '2025-01-11 05:20:56', '2025-01-11 05:20:56'),
(52, 'show-dispatch', 'web', '2025-01-11 05:20:56', '2025-01-11 05:20:56'),
(53, 'edit-dispatch', 'web', '2025-01-11 05:20:56', '2025-01-11 05:20:56'),
(54, 'update-dispatch', 'web', '2025-01-11 05:20:56', '2025-01-11 05:20:56'),
(55, 'delete-dispatch', 'web', '2025-01-11 05:20:56', '2025-01-11 05:20:56'),
(56, 'add-scrap', 'web', '2025-01-11 05:20:56', '2025-01-11 05:20:56'),
(57, 'show-scrap', 'web', '2025-01-11 05:20:56', '2025-01-11 05:20:56'),
(58, 'edit-scrap', 'web', '2025-01-11 05:20:56', '2025-01-11 05:20:56'),
(59, 'update-scrap', 'web', '2025-01-11 05:20:56', '2025-01-11 05:20:56'),
(60, 'delete-scrap', 'web', '2025-01-11 05:20:56', '2025-01-11 05:20:56'),
(61, 'approve-plan', 'web', '2025-01-11 06:23:19', '2025-01-11 06:23:19'),
(62, 'under-production-plan', 'web', '2025-01-11 06:23:20', '2025-01-11 06:23:20'),
(63, 'completed-plan', 'web', '2025-01-11 06:23:20', '2025-01-11 06:23:20'),
(64, 'ready-to-dispatch-plan', 'web', '2025-01-11 06:23:20', '2025-01-11 06:23:20'),
(65, 'dispatched-plan', 'web', '2025-01-11 06:23:20', '2025-01-11 06:23:20'),
(66, 'add-users', 'web', '2025-01-11 11:08:13', '2025-01-11 11:08:13'),
(67, 'show-users', 'web', '2025-01-11 11:08:13', '2025-01-11 11:08:13'),
(68, 'destroy-plan', 'web', '2025-01-11 18:51:55', '2025-01-11 18:51:55'),
(69, 'manage-dispatch', 'web', '2025-01-13 03:20:20', '2025-01-13 03:20:20'),
(70, 'ready-to-dispatch', 'web', '2025-01-13 03:36:18', '2025-01-13 03:36:18');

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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, 'Plant A', '2025-01-11 18:54:09', '2025-01-17 05:28:03'),
(2, 'Plant B', '2025-01-12 07:14:34', '2025-01-12 07:14:34');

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
  `d_p_d` varchar(20) DEFAULT NULL,
  `used_weight` varchar(200) DEFAULT NULL,
  `is_scrap` tinyint(4) NOT NULL DEFAULT 0,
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
  `plan_id` int(11) NOT NULL,
  `is_dispatched` int(11) NOT NULL DEFAULT 0,
  `is_dependent` int(11) DEFAULT NULL,
  `processSelect` int(11) DEFAULT NULL,
  `dimensionSelect` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `qty_per_packet` int(11) DEFAULT NULL,
  `remark` varchar(250) DEFAULT NULL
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
(1, 'admin', 'web', '2025-01-11 03:14:30', '2025-01-11 03:14:30'),
(3, 'DispatchEncharge', 'web', '2025-01-11 04:46:48', '2025-01-11 04:46:48'),
(4, 'Masters', 'web', '2025-01-11 04:46:49', '2025-01-11 04:46:49'),
(5, 'Production', 'web', '2025-01-11 10:25:52', '2025-01-11 10:25:52'),
(6, 'SuperAdmin', 'web', '2025-01-11 11:04:59', '2025-01-11 11:04:59'),
(8, 'InwProd', 'web', '2025-01-13 01:45:11', '2025-01-13 01:45:11');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 4),
(1, 6),
(2, 1),
(2, 4),
(2, 6),
(3, 1),
(3, 4),
(3, 6),
(4, 1),
(4, 4),
(4, 6),
(5, 1),
(5, 4),
(5, 6),
(6, 1),
(6, 4),
(6, 5),
(6, 6),
(6, 8),
(7, 1),
(7, 4),
(7, 5),
(7, 6),
(7, 8),
(8, 1),
(8, 4),
(8, 5),
(8, 6),
(8, 8),
(9, 1),
(9, 4),
(9, 5),
(9, 6),
(9, 8),
(10, 1),
(10, 4),
(10, 5),
(10, 6),
(10, 8),
(11, 1),
(11, 4),
(11, 5),
(11, 6),
(11, 8),
(12, 1),
(12, 4),
(12, 5),
(12, 6),
(12, 8),
(13, 1),
(13, 4),
(13, 5),
(13, 6),
(13, 8),
(14, 1),
(14, 4),
(14, 5),
(14, 6),
(14, 8),
(15, 1),
(15, 4),
(15, 5),
(15, 6),
(15, 8),
(16, 1),
(16, 4),
(16, 6),
(17, 1),
(17, 4),
(17, 6),
(18, 1),
(18, 4),
(18, 6),
(19, 1),
(19, 4),
(19, 6),
(20, 1),
(20, 4),
(20, 6),
(21, 1),
(21, 4),
(21, 6),
(22, 1),
(22, 4),
(22, 6),
(23, 1),
(23, 4),
(23, 6),
(24, 1),
(24, 4),
(24, 6),
(25, 1),
(25, 4),
(25, 6),
(26, 1),
(26, 4),
(26, 6),
(27, 1),
(27, 4),
(27, 6),
(28, 1),
(28, 4),
(28, 6),
(29, 1),
(29, 4),
(29, 6),
(30, 1),
(30, 4),
(30, 6),
(31, 1),
(31, 4),
(31, 6),
(32, 1),
(32, 4),
(32, 6),
(33, 1),
(33, 4),
(33, 6),
(34, 1),
(34, 4),
(34, 6),
(35, 1),
(35, 4),
(35, 6),
(36, 1),
(36, 4),
(36, 6),
(37, 1),
(37, 4),
(37, 6),
(38, 1),
(38, 4),
(38, 6),
(39, 1),
(39, 4),
(39, 6),
(40, 1),
(40, 4),
(40, 6),
(41, 6),
(42, 6),
(43, 6),
(44, 6),
(45, 6),
(46, 6),
(47, 6),
(48, 6),
(49, 6),
(50, 6),
(51, 1),
(51, 3),
(51, 4),
(51, 6),
(52, 1),
(52, 3),
(52, 4),
(52, 6),
(53, 1),
(53, 3),
(53, 4),
(53, 6),
(54, 1),
(54, 3),
(54, 4),
(54, 6),
(55, 1),
(55, 3),
(55, 4),
(55, 6),
(56, 1),
(56, 4),
(56, 6),
(57, 1),
(57, 4),
(57, 6),
(58, 1),
(58, 4),
(58, 6),
(59, 1),
(59, 4),
(59, 6),
(60, 1),
(60, 4),
(60, 6),
(61, 1),
(61, 3),
(61, 5),
(61, 6),
(62, 1),
(62, 3),
(62, 5),
(62, 6),
(63, 1),
(63, 3),
(63, 5),
(63, 6),
(64, 1),
(64, 3),
(64, 5),
(64, 6),
(65, 1),
(65, 3),
(65, 5),
(65, 6),
(66, 6),
(67, 6),
(68, 6),
(69, 6),
(70, 6);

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
(46, 'Santosh Bhoyate', 'Santosh.bhoyate@classicroofindia.com', NULL, '$2y$10$nN9XFlfZBN4M5omewlcoHOOUh4pCAloBxKeOiQmnxTY.on7JVqF8C', NULL, '2025-01-13 23:40:03', '2025-01-13 23:40:03'),
(47, 'Production User', ' Production.cripl@gmail.com', NULL, '$2y$10$qZCrMjXuDzPG30sEYl9Ev.NL4trEFI58lxskv7Z8sexF7jFce3Bfi', NULL, '2025-01-13 23:40:03', '2025-01-13 23:40:03'),
(48, 'Diwakar Mahajan', 'diwakar.mahajan@cripl.com', NULL, '$2y$10$vG0qhZIK02zRUVACUsYsRu3YHDkGHUp/.sF2/hR78V4QyD134d082', NULL, '2025-01-13 23:40:04', '2025-01-13 23:40:04'),
(49, 'Yogesh Landge', 'yogesh.landge@cripl.com', NULL, '$2y$10$OyhKqgUMCzb9S5PyDMSkIOY2TS9KVA8VYdZeIvdr6AUncasQGhzuK', NULL, '2025-01-13 23:40:04', '2025-01-13 23:40:04'),
(50, 'pratik', 'Production.cripl@gmail.com', NULL, '$2y$10$DISXMYQFLJxZcL2aN9hcB.N59PU2X9uIwry2j/zfBxHQtOrqt1NLq', NULL, '2025-01-17 06:30:02', '2025-01-17 06:30:02'),
(51, 'Super Admin', 'superadmin@gmail.com', NULL, '$2y$10$AHz0MRNSY7E1vvzd4q8BD.ihzLQP73xZIjw31T9HZvQgyYl1Q4kRO', NULL, '2025-01-19 00:43:42', '2025-01-19 00:43:42'),
(52, 'Super Admin', 'admin@gmail.com', NULL, '$2y$10$k8G8pKd/rRaDZyjpfPOHquKWwyWUkQ1n0k2vhPrjj94YNWbN261pi', NULL, '2025-01-19 00:44:16', '2025-01-19 00:44:16');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_banks`
--
ALTER TABLE `client_banks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_plant`
--
ALTER TABLE `client_plant`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_types`
--
ALTER TABLE `client_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coil`
--
ALTER TABLE `coil`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dispatches`
--
ALTER TABLE `dispatches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dispatch_details`
--
ALTER TABLE `dispatch_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dispatch_process`
--
ALTER TABLE `dispatch_process`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inwards`
--
ALTER TABLE `inwards`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `manufacturer_banks`
--
ALTER TABLE `manufacturer_banks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manufacturer_plant`
--
ALTER TABLE `manufacturer_plant`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `manufacturer_types`
--
ALTER TABLE `manufacturer_types`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plan_details`
--
ALTER TABLE `plan_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plan_process`
--
ALTER TABLE `plan_process`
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
-- Indexes for table `scrap`
--
ALTER TABLE `scrap`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scrap_details`
--
ALTER TABLE `scrap_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_roles_user_id_foreign` (`user_id`),
  ADD KEY `user_roles_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `client_banks`
--
ALTER TABLE `client_banks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `client_plant`
--
ALTER TABLE `client_plant`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `client_types`
--
ALTER TABLE `client_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `coil`
--
ALTER TABLE `coil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dispatches`
--
ALTER TABLE `dispatches`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `dispatch_details`
--
ALTER TABLE `dispatch_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dispatch_process`
--
ALTER TABLE `dispatch_process`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `inwards`
--
ALTER TABLE `inwards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lines`
--
ALTER TABLE `lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `manufacturers`
--
ALTER TABLE `manufacturers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `manufacturer_banks`
--
ALTER TABLE `manufacturer_banks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `manufacturer_plant`
--
ALTER TABLE `manufacturer_plant`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `manufacturer_types`
--
ALTER TABLE `manufacturer_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1001;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plants`
--
ALTER TABLE `plants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `plan_details`
--
ALTER TABLE `plan_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plan_process`
--
ALTER TABLE `plan_process`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `scrap`
--
ALTER TABLE `scrap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `scrap_details`
--
ALTER TABLE `scrap_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
