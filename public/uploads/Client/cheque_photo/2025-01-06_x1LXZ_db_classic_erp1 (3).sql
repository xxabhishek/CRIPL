-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2025 at 09:46 AM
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
-- Database: `db_classic_erp1`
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

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `client_code`, `type`, `address`, `contact_person`, `email`, `mobile`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'winner', 'CLI00001', 2, 'aaa', 'Bajaj', 'admin@gmail.com', '8767792472', '2024-12-27 01:15:36', '2024-12-27 01:15:36', NULL),
(2, 'TATA', 'CLI00002', 2, 'Tata motor', 'Tata', 'tata@gmail.com', '8767792411', '2024-12-27 01:24:23', '2024-12-27 08:23:04', NULL),
(3, 'winner90 updated', 'CLI00003', 2, 'Akurdi ,pune', 'Bajaj updated', 'admin90@gmail.com', '8767792422', '2024-12-27 02:31:21', '2024-12-27 02:32:51', NULL);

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
(1, 1, 1212345678, 'SBH', 'Bajaj', 'UTIB0000124', '2024-12-27_FxqTr_pictorial_index (10).pdf', '', '2024-12-27 01:15:36', '2024-12-27 01:15:36', NULL),
(2, 2, 11312345678, 'DBHI', 'Tata', 'HDFC0001015', NULL, NULL, '2024-12-27 01:24:23', '2024-12-27 08:23:04', NULL),
(3, 3, 23456789012, 'SBHI', 'Bajaj', 'UTIB0000120', NULL, NULL, '2024-12-27 02:31:21', '2024-12-27 02:33:31', NULL);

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
(6, 1, 1, '2024-12-27 01:48:36', '2024-12-27 01:48:36', NULL),
(7, 1, 4, '2024-12-27 01:48:36', '2024-12-27 01:48:36', NULL),
(24, 3, 1, '2024-12-27 04:30:44', '2024-12-27 04:30:44', NULL),
(25, 3, 4, '2024-12-27 04:30:44', '2024-12-27 04:30:44', NULL),
(26, 3, 5, '2024-12-27 04:30:44', '2024-12-27 04:30:44', NULL),
(27, 2, 4, '2024-12-27 08:23:04', '2024-12-27 08:23:04', NULL),
(28, 2, 5, '2024-12-27 08:23:04', '2024-12-27 08:23:04', NULL),
(29, 2, 6, '2024-12-27 08:23:04', '2024-12-27 08:23:04', NULL);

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
(1, 'Job', '2024-12-23 16:12:58', '2024-12-27 00:37:19', '2024-12-27 00:37:19'),
(2, 'Above It All Roofing Solutions', '2024-12-23 19:31:45', '2024-12-27 08:26:13', NULL),
(3, 'Overlay Roofing Services', '2024-12-27 00:45:20', '2024-12-27 08:26:37', NULL);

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
  `deleted_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coil`
--

INSERT INTO `coil` (`id`, `inward_id`, `grade_id`, `coil_no`, `crr_no`, `material_type_id`, `thickness`, `width`, `curb_weight`, `gross_weight`, `used_coil`, `balanced_coil`, `scrap_wt`, `remark`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, '34', 'CUST00001', 'CRRAA00001', 1, '1', 1250, 11.200, 12.400, 0.000, 11.200, NULL, 'NEAR PLANT A', '2025-01-02 05:06:27', '2025-01-02 05:06:27', NULL),
(2, 1, '35', 'CUST00002', 'CRRAA00002', 1, '2', 2000, 15.400, 16.200, 13.664, 1.736, NULL, 'SAME AS FIRST COIL', '2025-01-02 05:06:27', '2025-01-03 01:49:47', NULL),
(3, 2, '36', 'CUST000090', 'CRRAA00003', 1, '1', 2500, 12.200, 11.400, 1.191, 11.009, NULL, 'NEAR PLANT B', '2025-01-02 22:57:15', '2025-01-02 23:06:35', NULL);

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
(19, 'HR3D', 2, '2024-12-25 10:23:18', '2024-12-25 10:23:18', NULL),
(20, 'AD123', 2, '2024-12-25 10:23:18', '2024-12-25 10:23:18', NULL),
(21, 'o', 2, '2024-12-26 04:10:37', '2024-12-26 04:10:37', NULL),
(22, 'CR2A', 1, '2024-12-26 04:15:21', '2024-12-26 04:15:21', NULL),
(23, 'HR31', 4, '2024-12-27 10:31:23', '2024-12-27 10:31:23', NULL),
(24, 'CR20', 5, '2024-12-27 10:33:03', '2024-12-27 10:33:03', NULL),
(26, 'HR32', 5, '2024-12-28 09:17:27', '2024-12-28 09:17:27', NULL),
(27, 'H34S', 5, '2024-12-28 09:17:27', '2024-12-28 09:17:27', NULL),
(28, 'HR2D', 6, '2024-12-28 09:47:26', '2024-12-28 09:47:26', NULL),
(29, 'HR30', 5, '2024-12-31 02:04:01', '2024-12-31 02:04:01', NULL),
(30, 'GRADE2', 5, '2024-12-31 04:08:44', '2024-12-31 04:08:44', NULL),
(31, 'GRADE3', 5, '2024-12-31 04:08:44', '2024-12-31 04:08:44', NULL),
(32, 'GR12', 4, '2024-12-31 06:00:48', '2024-12-31 06:00:48', NULL),
(33, 'GR11', 4, '2024-12-31 06:00:48', '2024-12-31 06:00:48', NULL),
(34, 'GR0001', 4, '2025-01-02 05:06:27', '2025-01-02 05:06:27', NULL),
(35, 'HOS', 4, '2025-01-02 05:06:27', '2025-01-02 05:06:27', NULL),
(36, 'GR0000', 5, '2025-01-02 22:57:15', '2025-01-02 22:57:15', NULL);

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

--
-- Dumping data for table `inwards`
--

INSERT INTO `inwards` (`id`, `date`, `vehicle_no`, `client_id`, `invoice_no`, `invoice_date`, `manufacturer_id`, `grn_no`, `upload_invoice`, `plant_id`, `basic_rate_per_ton`, `hsn_code`, `challan_no`, `challan_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '2025-01-02', 'MH12AU4211', 2, 'INV00001', '2025-01-02', 3, 'GRN00001', '', 4, '50000', '7000', '12345678910123', '2025-01-02', '2025-01-02 05:06:27', '2025-01-02 05:06:27', NULL),
(2, '2025-01-03', 'MH12AU4213', 3, 'INV000010', '2025-01-03', 3, 'GRN00002', '', 5, '25000', '7001', '12345678910120', '2025-01-03', '2025-01-02 22:57:15', '2025-01-02 22:57:15', NULL);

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
(1, 'ABC', 0, 'ABC', '7676767676', 'ABC@gmail.com', '8989898789', '345', '2024-12-14 07:56:50', '2024-12-27 04:07:48', '2024-12-27 04:07:48'),
(2, 'nvnvnbvn', 1, 'hghgfhf', '8787878787', 'G@gmail.com', '0567687890', 'MFG-002', '2024-12-23 22:11:53', '2024-12-27 04:07:45', '2024-12-27 04:07:45'),
(3, 'Bajaj Company\\', 1, 'Pune-33', 'Bajaj Updated', 'admin@gmail.com', '8767792472', 'MFG0003', '2024-12-27 02:38:56', '2024-12-27 05:14:51', NULL),
(4, 'JSW', 1, 'Pune', 'JSW ADMIN', 'jsw@gmsil.com', '7777777777', 'MFG0004', '2024-12-27 04:20:14', '2024-12-27 04:20:14', NULL),
(5, 'Mungi Steel', 3, 'Kharabwadi,pune-33', 'Mungi S', 'mungi@gmail.com', '20-11909090', 'MFG0005', '2024-12-27 09:16:18', '2024-12-27 09:16:18', NULL);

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
(1, 2, 656567, 'gvhgv', 'hhjjhg', 'SBIN0001234', '2024-12-24_yHdv1_db_classic_erp.sql', '2024-12-23 22:11:53', '2024-12-23 22:11:53', NULL),
(2, 3, 11312345679, 'DBHI', 'Bajaj updated', 'UTIB0000124', '2024-12-27_ChWRN_pictorial_index (12).pdf', '2024-12-27 02:38:56', '2024-12-27 02:38:56', NULL),
(3, 4, 12345678900, 'DBHI', 'jsw', 'UTIB0000124', '2024-12-27_pQi2k_pictorial_index (12).pdf', '2024-12-27 04:20:14', '2024-12-27 04:20:14', NULL),
(4, 5, 11312345678, 'SBHI', 'Mungi\'s Admin', 'UTIB0000124', '2024-12-27_xaa9G_GMP AUTO STOCK FILE __24 DECEMBER 2024.xlsx', '2024-12-27 09:16:18', '2024-12-27 09:16:18', NULL);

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
(1, 1, 1, '2024-12-17 08:22:24', NULL, NULL),
(2, 2, 1, '2024-12-23 22:11:53', '2024-12-23 22:11:53', NULL),
(3, 2, 2, '2024-12-23 22:11:53', '2024-12-23 22:11:53', NULL),
(4, 2, 3, '2024-12-23 22:11:53', '2024-12-23 22:11:53', NULL),
(15, 4, 1, '2024-12-27 05:14:11', '2024-12-27 05:14:11', NULL),
(16, 4, 5, '2024-12-27 05:14:11', '2024-12-27 05:14:11', NULL),
(17, 3, 1, '2024-12-27 05:14:51', '2024-12-27 05:14:51', NULL),
(18, 3, 4, '2024-12-27 05:14:51', '2024-12-27 05:14:51', NULL),
(19, 3, 5, '2024-12-27 05:14:51', '2024-12-27 05:14:51', NULL),
(20, 3, 6, '2024-12-27 05:14:51', '2024-12-27 05:14:51', NULL),
(21, 5, 1, '2024-12-27 09:16:18', '2024-12-27 09:16:18', NULL),
(22, 5, 6, '2024-12-27 09:16:18', '2024-12-27 09:16:18', NULL);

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
(1, 'TATA', '2024-12-23 19:44:14', '2024-12-27 08:38:01', NULL),
(2, 'JSW', '2024-12-27 08:38:18', '2024-12-27 08:38:18', NULL),
(3, 'Mungi Auto', '2024-12-27 08:38:44', '2024-12-27 08:38:44', NULL);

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
(1, 'HR', 7.85, '2024-12-17 07:46:34', '2024-12-17 07:46:34', NULL);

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
(1, 'App\\Models\\User', 5);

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
('admin@gmail.com', '$2y$10$M5frUCu4/AwACJYzQKqpyOXVgvCk7bq5goftQnuGg6Cv6gWxXara2', '2025-01-03 03:50:36');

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

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `inward_id`, `coil_id`, `line_id`, `grade_id`, `plan_weight`, `plan_status`, `reason`, `created_at`, `updated_at`, `deleted_at`, `rejected_by`, `production_qty_at_reject`, `production_weight_at_reject`, `remark_at_reject`, `under_prod_remark`) VALUES
(1, 2, 3, NULL, 36, 0, 'Under Production', NULL, '2025-01-02 23:06:35', '2025-01-02 23:41:09', NULL, 'client', NULL, NULL, NULL, NULL),
(2, 1, 2, NULL, 35, 0, 'Pending', NULL, '2025-01-03 01:49:47', '2025-01-03 01:49:47', NULL, 'client', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `plants`
--

CREATE TABLE `plants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plants`
--

INSERT INTO `plants` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Plant 1', '2024-12-13 02:57:53', '2024-12-13 02:57:53', NULL),
(4, 'Plant A', '2024-12-27 00:33:40', '2024-12-27 00:33:40', NULL),
(5, 'Plant B', '2024-12-27 00:33:59', '2024-12-27 00:33:59', NULL),
(6, 'Plant C', '2024-12-27 00:34:19', '2024-12-27 00:34:19', NULL);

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

--
-- Dumping data for table `plan_details`
--

INSERT INTO `plan_details` (`id`, `plan_id`, `width`, `length`, `qty`, `prod_qty`, `prod_weight`, `bal_prod_weight`, `dep_prod_weight`, `process_id`, `qty_per_packet`, `packet_count`, `od`, `built_up`, `coil_qty`, `is_packing_details`, `remark`, `created_at`, `updated_at`, `deleted_at`) VALUES
(18, 1, '236', NULL, '4', NULL, 4.607, 7.593, NULL, 12, NULL, 1, 1, '90', 2, 1, NULL, '2025-01-02 23:06:35', '2025-01-02 23:06:35', NULL),
(19, 1, '120', NULL, '2', NULL, 1.171, 6.422, NULL, 12, NULL, NULL, NULL, NULL, NULL, NULL, 'the above dimensions are under CRS line', '2025-01-02 23:06:35', '2025-01-02 23:06:35', NULL),
(20, 1, '236', '1000', '10', NULL, 0.020, 4.587, NULL, 13, 10, 1, NULL, NULL, NULL, 1, 'Demo remarks', '2025-01-02 23:06:35', '2025-01-02 23:06:35', NULL),
(21, 2, '200', NULL, '2', NULL, 3.080, 12.320, NULL, 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-03 01:49:47', '2025-01-03 01:49:47', NULL),
(22, 2, '300', NULL, '3', NULL, 6.930, 5.390, NULL, 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-03 01:49:47', '2025-01-03 01:49:47', NULL),
(23, 2, '236', NULL, '2', NULL, 3.634, 1.756, NULL, 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-03 01:49:47', '2025-01-03 01:49:47', NULL),
(24, 2, '100', '1000', '10', NULL, 0.020, 1.736, NULL, 15, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-03 01:49:47', '2025-01-03 01:49:47', NULL);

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
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plan_process`
--

INSERT INTO `plan_process` (`id`, `line_id`, `plan_id`, `is_dispatched`, `is_dependent`, `processSelect`, `dimensionSelect`, `created_at`, `updated_at`, `deleted_at`) VALUES
(12, 3, 1, 0, 0, NULL, NULL, '2025-01-02 23:06:35', '2025-01-02 23:06:35', NULL),
(13, 4, 1, 0, 0, NULL, NULL, '2025-01-02 23:06:35', '2025-01-02 23:06:35', NULL),
(14, 3, 2, 0, 0, NULL, NULL, '2025-01-03 01:49:47', '2025-01-03 01:49:47', NULL),
(15, 4, 2, 0, 0, NULL, NULL, '2025-01-03 01:49:47', '2025-01-03 01:49:47', NULL);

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
  `role` int(11) NOT NULL,
  `plant` bigint(20) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `mobile` bigint(15) DEFAULT NULL,
  `address` varchar(120) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `plant`, `email_verified_at`, `password`, `remember_token`, `mobile`, `address`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Admin', 'admin@gmail.com', 0, 0, NULL, '$2y$10$7wa//9WKkKmwVpviYUfQuemn/1yHSnIaoArX0WkZzRXiHvnzia/eS', NULL, NULL, NULL, '2024-12-13 02:57:37', '2024-12-13 02:57:37', NULL),
(5, 'Abhishek', 'abhishekadatrao701@gmail.com', 1, 6, NULL, '$2y$10$9.URIawQ4sOMiiSIszcTXODDcs7CNLtcs9q.sOREJGe3xYvU8aB1m', 'PcuHs7b7nkhg0nCseAVDvJH6PgpgXjMyaecMwjDdDhxrXFz5reFLbe0k5zww', 9090909090, NULL, '2025-01-03 03:59:04', '2025-01-03 04:31:42', NULL);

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
-- Indexes for table `logistic_plant`
--
ALTER TABLE `logistic_plant`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `client_banks`
--
ALTER TABLE `client_banks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `client_plant`
--
ALTER TABLE `client_plant`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `client_types`
--
ALTER TABLE `client_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `coil`
--
ALTER TABLE `coil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `inwards`
--
ALTER TABLE `inwards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lines`
--
ALTER TABLE `lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `logistic_plant`
--
ALTER TABLE `logistic_plant`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `manufacturers`
--
ALTER TABLE `manufacturers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `manufacturer_banks`
--
ALTER TABLE `manufacturer_banks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `manufacturer_plant`
--
ALTER TABLE `manufacturer_plant`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `manufacturer_types`
--
ALTER TABLE `manufacturer_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `plants`
--
ALTER TABLE `plants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `plan_details`
--
ALTER TABLE `plan_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `plan_process`
--
ALTER TABLE `plan_process`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
