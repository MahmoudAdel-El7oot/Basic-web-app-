-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2024 at 03:55 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `body`, `user_id`, `created_at`) VALUES
(13, 'now all validation done', 'thank you developers', 1, '2024-04-18 21:33:55'),
(18, 'welcome', 'i&#039;m nada ,\r\nits my first post', 5, '2024-05-20 23:28:34'),
(19, 'my admin', 'hello all users :)', 7, '2024-05-22 11:28:55'),
(21, 'test', 'test', 7, '2024-05-22 16:43:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `firstName` varchar(20) NOT NULL,
  `lastName` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(64) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstName`, `lastName`, `email`, `password`, `created_at`) VALUES
(1, 'test user', '', 'test@user.com', '$2y$10$Etzw3W594D27kuNjGRkXruHxB8gA3f3IapbXRCvVrqXhbL8UIeC0q', '2024-04-06 21:42:12'),
(2, 'test', 'test', 'test$test.com', '$wfrq34t45tgaryt56get456h45strh56h', '2024-05-20 17:19:55'),
(3, 'mahmoud', 'adel', 'mahmoud@gmail.com', '$2y$10$Zlrp3GWOvFBrd7J0UkQZOeFf1ihfMzxzjjakH69t3veeLPgOLkYKG', '2024-05-20 21:53:33'),
(4, 'eman', 'adel', 'eman@gmail.com', '$2y$10$JeKzUralG/wlEmJ5SRglMe9qy9UwO0KYRD5ZApo9rBPObcVMRteMq', '2024-05-20 21:58:13'),
(5, 'nada', 'fawzy', 'nada@gmail.com', '$2y$10$rQybMXH9dKbRUX4HA7d6Z.Z.lDDfcpsVJcqHRwJWJlj7Y2zB./ZkC', '2024-05-20 22:01:14'),
(6, 'mahmoud', 'adel soliman', 'hoda@gmail.com', '$2y$10$J1egLyMw82iNqNNT0vJ4Leee6votLSyQ.9gv1AXo2tqF5jll00hy6', '2024-05-21 01:46:43'),
(7, 'admin', 'admin', 'admin@admin.com', '$2y$10$zSiIMxQDRB02/RTMvSPDZ.evyU..Nub/rf1fJU.YNP/6h.iBTdcB.', '2024-05-22 11:23:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
