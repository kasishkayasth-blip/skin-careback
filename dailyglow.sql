-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 27, 2026 at 06:54 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dailyglow`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'glowadmin', '7ece99e593ff5dd200e2b9233d9ba654'),
(2, '@dailyglow Admin', '565a7b092408ca237ffdfefbdf75721d'),
(3, '@dailyglowAdmin', '565a7b092408ca237ffdfefbdf75721d');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `added_at`) VALUES
(7, 2, 36, 2, '2025-10-13 19:54:44'),
(2, 1, 9, 3, '2025-10-13 06:38:46'),
(3, 1, 10, 4, '2025-10-13 06:45:07'),
(8, 1, 43, 1, '2025-10-13 20:39:51');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'nk', 'nk@gmail.com', 'nothing', 'sads', '2025-10-13 05:44:49'),
(2, 'sumit', 'sm@gmail.com', 'nothing', 'nice', '2025-10-13 18:01:44'),
(3, 'kasish', 'sn@gmail.com', 'nothing', 'hjgjh', '2025-10-13 20:01:13'),
(4, 'kasish', 'sn@gmail.com', 'nothing', 'hi ', '2025-10-13 21:02:29'),
(5, 'monil', 'mp3074@gmail.com', 'nothing', 'ef', '2025-12-02 08:44:29'),
(6, 'monil', 'mp3074@gmail.com', 'nothing', 'xxv', '2025-12-02 08:47:18'),
(7, 'ronit', 'ronitpatel3074@gmail.com', 'nothing', 'hi hello', '2025-12-02 18:33:51');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(30) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `full_name`, `email`, `phone`, `address`, `city`, `state`, `pincode`, `total_amount`, `status`, `created_at`) VALUES
(1, 4, 'ankit', 'mp3074@gmail.com', '9924579309', 'aru char rasta', 'navsari', 'gujarat', '396040', 5891.00, 'Processing', '2025-12-02 07:55:58'),
(2, 4, 'ankit', 'mp3074@gmail.com', '9867452', 'aru char rasta', 'navsari', 'gujarat', '396040', 900.00, 'Pending', '2025-12-02 08:20:28'),
(3, 5, 'Ronit Patel', 'ronitpatel3074@gmail.com', '9924579309', 'vav', 'khergam', 'gujarat', '396040', 875.00, 'Pending', '2025-12-02 08:38:41'),
(4, 5, 'Ronit Patel', 'ronitpatel3074@gmail.com', '9924579309', 'x', 'v', 'xz', '396040', 1132.00, 'Shipped', '2025-12-02 08:47:50'),
(5, 8, 'nonil', 'nonil@gmail.com', '69924579309', 'bvb', 'khergam', 'gujarat', '396040', 300.00, 'Pending', '2025-12-03 01:21:48');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES
(1, 1, 44, 'serum', 875.00, 3, 2625.00),
(2, 1, 43, 'serum', 566.00, 1, 566.00),
(3, 1, 45, 'ecj', 900.00, 3, 2700.00),
(4, 2, 45, 'ecj', 900.00, 1, 900.00),
(5, 3, 44, 'serum', 875.00, 1, 875.00),
(6, 4, 43, 'serum', 566.00, 2, 1132.00),
(7, 5, 52, 'garnier', 300.00, 1, 300.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `description`, `image`, `created_at`) VALUES
(53, 'vit c', 'Face Mask', 233.00, '', 'vit c.webp', '2025-12-02 17:45:14'),
(54, 'simple', 'Exfoliator', 545.00, '', 'simple.webp', '2025-12-02 17:49:09'),
(34, 'green plum', 'Cleanser', 454.00, 'refreshing ', '1764695871_green plum.jpg', '2025-10-13 18:02:40'),
(35, 'Oil Balancing ', 'Oily Skin', 689.00, 'Balance Oil Of The Face', 'oilskin1.webp', '2025-10-13 18:25:56'),
(36, 'Serum', 'Oily Skin', 500.00, 'Oil Control', 'oilskin2.webp', '2025-10-13 18:29:43'),
(37, 'Oil Free Gel', 'Oily Skin', 1100.00, 'Anti-Acne &Oil Balance', 'oilskin3.webp', '2025-10-13 18:43:29'),
(38, 'Face Moisturizer', 'Oily Skin', 750.00, 'For Acne Prone Skin', 'oilskin4.webp', '2025-10-13 18:46:23'),
(39, 'Oil Free Moisturizer', 'Oily Skin', 700.00, 'High Effective', 'oilskin5.webp', '2025-10-13 18:48:08'),
(40, 'Face Serum', 'Oily Skin', 420.00, 'Deep Penetration Formula', '1760383003_oilskin2.webp', '2025-10-13 18:50:21'),
(41, 'Oil Free Serum ', 'Oily Skin', 809.00, 'Underrated', 'oilskin8.avif', '2025-10-13 18:52:48'),
(43, 'serum', 'Serum', 566.00, 'serum', '1760383003_oilskin2.webp', '2025-10-13 20:39:02'),
(44, 'serum', 'Serum', 875.00, 'hj', 'bodycare.webp', '2025-10-13 20:39:20'),
(67, 'eye drop', 'Eye Care', 345.00, '', 'eyedrop.jpg', '2025-12-02 18:29:18'),
(46, 'ecj', 'Special Collection', 700.00, 'fdfd', 'bodycare.webp', '2025-12-02 08:51:52'),
(47, 'cetaphil', 'Cleanser', 500.00, '', 'cetaphil.webp', '2025-12-02 17:15:32'),
(48, 'moisturize', 'Moisturizer', 400.00, '', 'moi.webp', '2025-12-02 17:34:05'),
(49, 'ponds', 'Moisturizer', 300.00, '', 'moi2.webp', '2025-12-02 17:38:31'),
(50, 'cerave', 'Sunscreen', 579.00, '', 'cerave.webp', '2025-12-02 17:42:21'),
(51, 'sun', 'Sunscreen', 690.00, '', 'sun.webp', '2025-12-02 17:42:48'),
(52, 'garnier', 'Face Mask', 300.00, '', 'garnier.webp', '2025-12-02 17:44:53'),
(55, 'exfloriate1', 'Exfoliator', 453.00, '', 'exfloriate1.webp', '2025-12-02 17:50:10'),
(56, 'eye serum', 'Eye Care', 453.00, '', 'eye serum.webp', '2025-12-02 17:54:43'),
(57, 'eye drops', 'Eye Care', 234.00, '', 'eye drop.webp', '2025-12-02 17:55:07'),
(58, 'nivea', 'Lip Care', 234.00, '', 'nivea.webp', '2025-12-02 17:55:55'),
(59, 'himalya', 'Lip Care', 234.00, '', 'himalya.webp', '2025-12-02 17:56:18'),
(60, 'niv', 'Body Care', 878.00, '', 'niv.webp', '2025-12-02 17:56:50'),
(61, 'vase', 'Body Care', 678.00, '', 'vase.webp', '2025-12-02 17:57:23'),
(62, 'detan', 'Tan Remove', 453.00, '', 'det.jpg', '2025-12-02 18:02:34'),
(63, 'dove', 'Tan Remove', 345.00, '', 'dove.webp', '2025-12-02 18:02:56'),
(64, 'plix', 'Scrub', 232.00, '', 'plix.webp', '2025-12-02 18:03:49'),
(65, 'dove', 'Scrub', 454.00, '', 'dove.webp', '2025-12-02 18:04:16'),
(66, 'detan1', 'Tan Remove', 232.00, '', 'detan1.jpg', '2025-12-02 18:05:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `password`) VALUES
(1, 'ronak', 'rk@gmail.com', '9924579309', '$2y$10$.oWZxkTLIXmdczCawl2KK.fGaHu7YE1jrH/ePx.nBTnH1eBsFE92m'),
(2, 'kevin', 'kev@gmail.com', '8780308321', '$2y$10$TkIMiD1acNF1zYaA8EA.GOApcLviWaYe1fbOyUyEnuvdOtsH47BOe'),
(3, 'dinal', 'dinal@gmail.com', '0992457930', '$2y$10$5Y9fi61ERx9nk7ndTNxia.jTDaKJLbeBkMwgu38lQkfWgRCA/mOcO'),
(4, 'ankit', 'mp3074@gmail.com', '', '$2y$10$gT.hFdu1N3i2FIAZYCMuYuEVuncWLdVH23T7KAJNHlvfvpECq75JO'),
(5, 'Ronit Patel', 'ronitpatel3074@gmail.com', '9924579309', '$2y$10$dMWVCb9v4xMi1Hf6UBXUpuosN.q9lANU.lzr7nmECAzI0420R5t1q'),
(6, 'aarti', 'rt@gmail.com', '5855558256', '$2y$10$lYRp81CP/rdcqpz6jM1CwOIr8Y47t6DDvn7vD9xGMOWI1QptoGwAC'),
(7, 'kasish', 'kk@gmail.com', '1234512435', '$2y$10$wuEjJ1tgLE1Z8q3uuPC5qeRuzdfWjdk9XTkrePU4QmoG1VN3kJDoi'),
(8, 'nonil', 'nonil@gmail.com', '', '$2y$10$TkrZF4D17BwmtMJCgqQVnOpu3r1/yCNwRuEWosthkRzuruuSvJENu');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
