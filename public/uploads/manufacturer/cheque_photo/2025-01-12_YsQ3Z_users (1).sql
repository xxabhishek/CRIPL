-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 12, 2025 at 07:54 AM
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
-- Database: `db_classic_erp_old`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(191) NOT NULL,
  `role` int(11) NOT NULL,
  `plant` bigint(20) NOT NULL,
  `mobile` bigint(20) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `plant`, `mobile`, `address`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Admin', 'admin@gmail.com', 1, 0, NULL, NULL, NULL, '$2y$10$AQBf5jxa2SE4JFB6Ws/1UumBCgpVxlh9Mj8jdsfIYtJJlXDXNKbIG', NULL, '2023-10-13 07:04:41', '2023-10-13 07:07:27', NULL),
(2, 'test', 'test@gmail.com', 1, 1, 1234567890, 'test', NULL, '$2y$10$AQBf5jxa2SE4JFB6Ws/1UumBCgpVxlh9Mj8jdsfIYtJJlXDXNKbIG', '01ugAP9oH3tCh9ntTIR2jcHYC0OvIyH5feMRL2uidvCQ046UCLNjqVNAouma', '2023-12-07 11:22:31', '2023-12-14 09:22:14', NULL),
(3, 'Mukta Gosavi', 'test22@gmail.com', 1, 2, 1231234567, 'pune\r\nNigdi', NULL, '$2y$10$AQBf5jxa2SE4JFB6Ws/1UumBCgpVxlh9Mj8jdsfIYtJJlXDXNKbIG', NULL, '2023-12-20 09:31:15', '2023-12-20 09:31:15', NULL),
(4, 'Rajesh sharma', 'rajeshsharma@gmail.com', 2, 1, NULL, NULL, NULL, '$2y$10$EijUktWaanB08yx3L9./7u8GQL30PeZcpHTV7YnpMkP8GnMnFeLvm', NULL, '2024-04-15 21:15:40', '2024-04-15 21:15:40', NULL),
(5, 'Pratik Ghadve', 'pratik.g@gmail.com', 2, 1, NULL, NULL, NULL, '$2y$10$VynULZLt/Cm7chBx3JfJFe1qFeVM6GtdjqpocMLJXBPYKuZwvNG6S', NULL, '2024-04-15 21:16:21', '2024-04-15 21:16:21', NULL),
(6, 'Yogesh Landage', 'togesh.l@gmail.com', 5, 1, NULL, NULL, NULL, '$2y$10$JKxmovPTUf.4k9BjbRAaVONCcVL9Nm0ey26qvpedW9kiQc9PBvMh.', NULL, '2024-04-15 21:17:53', '2024-04-15 21:19:25', '2024-04-15 21:19:25'),
(7, 'Yogesh Landage', 'yogesh.l@gmail.com', 5, 1, NULL, NULL, NULL, '$2y$10$bHfN3VaGhAzL0IkOha3/DeL1pX92eZfY21JqRTjQ3F/VotuVPOFdq', 'RXoS2GBHE7etT2WLUL5YOXWWzEP1MXmMKkkdIJz2dCwBq6ipIR34mOIaPTK5', '2024-04-15 21:20:19', '2024-04-15 21:21:08', NULL),
(8, 'Santosh Bhoyate', 'santosh.b@gmail.com', 4, 1, NULL, NULL, NULL, '$2y$10$FemGHTFtbYXBHEd8sUMqA.m3XYNUj8hdZ5iLGE/ZcfqR1esfqeeJC', NULL, '2024-04-16 00:09:29', '2024-04-16 00:09:29', NULL),
(9, 'Vinod Kate', 'vinod.k@gmail.com', 5, 2, NULL, NULL, NULL, '$2y$10$sZJMDD/uoqADwsOwVcqFZePUMLXXVmUCQsSN4q0Z.7yRqBfquvWae', NULL, '2024-04-16 00:45:51', '2024-06-05 22:39:41', NULL),
(10, 'MD', 'md@gmail.com', 8, 1, NULL, NULL, NULL, '$2y$10$l0W9K1OF5fsp483h1iqu1.96H3xFy1Tb18vUl427p1MtcNkSeq/Cy', NULL, '2024-04-16 00:48:42', '2024-04-16 00:48:42', NULL),
(11, 'Dispatch user', 'dispatchuser@gmail.com', 6, 1, NULL, NULL, NULL, '$2y$10$O3UWdNR0o023Sgz63Lst3u4QontjUcykzudgO7vRmHqz4XNV6M84y', NULL, '2024-04-16 00:50:35', '2024-04-16 00:50:35', NULL),
(12, 'Pratik', 'pratik@gmail.com', 2, 1, NULL, NULL, NULL, '$2y$10$rXN6LVH0xn6UGYwqLf0Jv.oZhI0IlmJEL/3qAbVFVWbLefFMcd0NS', NULL, '2024-06-05 22:42:09', '2024-06-05 22:42:09', NULL),
(13, 'test', 'tes@gmail.com', 2, 1, NULL, NULL, NULL, '$2y$10$wSQi3zXgWjbLilrkjbganeLsoHlxntjnDGIilNpRmkOh/z4WmjPNW', NULL, '2024-06-10 18:05:50', '2024-06-10 18:05:50', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
