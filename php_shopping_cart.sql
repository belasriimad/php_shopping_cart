-- XAMPP-Lite
-- version 8.5.4
-- https://xampplite.sf.net/
--
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 03:42 PM
-- Server version: 11.4.10-MariaDB-log
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `php_shopping_cart`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `stripe_session_id` varchar(255) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_email`, `total`, `stripe_session_id`, `payment_status`, `created_at`) VALUES
(1, 'yaya@email.com', 90.00, NULL, 'pending', '2026-12-02 11:53:49'),
(2, 'yaya@email.com', 90.00, 'cs_test_a0uDpWdPTjJD8KuZXBxZmJUwvcgBBKvVkwx3sf5bfFarcmtJiMmpjHEbMF', 'pending', '2026-12-02 11:55:16'),
(3, 'yaya@email.com', 90.00, 'cs_test_a04ZJRRnoNycV9SSPALr0TTZ9E3LJWpueQ96hKpxAXuJ5CPEeBIexl4xZp', 'pending', '2026-12-02 11:55:38'),
(4, 'yaya@email.com', 90.00, 'cs_test_a0SeUdPtWQ7eW1URPF2vfeHkfimi3CkiO0igl4xtOsMy1IxkVYw0vJAarY', 'pending', '2026-12-02 12:35:46'),
(5, 'yaya@email.com', 180.00, 'cs_test_a0crTExz4jm6FKOTsPbo9RZo52c5ubyRF9rV3D4D731WBda5jT8bHtGfoD', 'pending', '2026-12-02 12:41:05'),
(6, 'yaya@email.com', 1500.00, 'cs_test_a0zm52mvZz6I08GfzoBRxJR9l4u14Q1PYfvTCGZDWug8KBWd6Jw9rTk2WK', 'pending', '2026-12-02 12:44:51'),
(7, 'yaya@email.com', 1725.00, 'cs_test_b0YBZJ7LwmNUZvdOkw0hqbwolHZebXc0Ve2cJLynFSjVMQhffTrCiejSP7', 'pending', '2026-12-02 12:47:38'),
(8, 'yaya@email.com', 25.00, 'cs_test_a0mzNDLmCSa0QZsJNdiouAurC1WRxLoanVejHm1htoRFVadOnPT1H7ESXa', 'pending', '2026-12-02 14:10:06'),
(9, 'yaya@email.com', 25.00, 'cs_test_a0ATGAW9M4mKAaKo5TOo0Xw7fKZsqOUPplznh9zzIThzejEtfTY5Z906XK', 'pending', '2026-12-02 14:11:29'),
(10, 'test@email.com', 45.00, 'cs_test_a0pEpmZJg3pmOHIXCGaD0DniknkoSfW1JPLM3a9O2oUDwSda4GlyJPLwh1', 'pending', '2026-12-02 14:15:50');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 2, 2, 45.00),
(2, 2, 2, 2, 45.00),
(3, 3, 2, 2, 45.00),
(4, 4, 2, 2, 45.00),
(5, 5, 4, 1, 180.00),
(6, 6, 1, 2, 750.00),
(7, 7, 1, 2, 750.00),
(8, 7, 2, 1, 45.00),
(9, 7, 4, 1, 180.00),
(10, 8, 3, 1, 25.00),
(11, 9, 3, 1, 25.00),
(12, 10, 2, 1, 45.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `created_at`) VALUES
(1, 'Laptop', 'Powerful laptop for everyday use', 750.00, '2026-12-02 11:30:35'),
(2, 'Keyboard', 'Mechanical USB keyboard', 45.00, '2026-12-02 11:30:35'),
(3, 'Mouse', 'Wireless computer mouse', 25.00, '2026-12-02 11:30:35'),
(4, 'Monitor', '24-inch Full HD monitor', 180.00, '2026-12-02 11:30:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stripe_session_id` (`stripe_session_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
