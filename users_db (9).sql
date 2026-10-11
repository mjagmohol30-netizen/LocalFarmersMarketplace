-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 12, 2026 at 12:43 AM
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
-- Database: `users_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(10) UNSIGNED NOT NULL,
  `buyer_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(10) UNSIGNED NOT NULL,
  `buyer_id` int(10) UNSIGNED NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('Pending','Preparing','Packed','Out for Delivery','Delivered','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `buyer_id`, `total`, `status`, `created_at`, `status_description`) VALUES
(9, 4, 280.00, 'Preparing', '2026-10-11 16:14:11', '');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(16, 9, 15, 1, 70.00),
(17, 9, 19, 1, 190.00),
(18, 9, 16, 1, 20.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `seller_id` int(10) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `seller_id`, `product_name`, `description`, `price`, `image`, `created_at`, `status`) VALUES
(14, 3, 'Banana', '25 pesos = 1 kilo', 25.00, 'https://imgs.search.brave.com/6T7Sv7kRwwD-OSI_cfrOgWCMd-W5COrrfJmcZqjPVTM/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9jZG4u/cGl4YWJheS5jb20v/cGhvdG8vMjAxNS8x/MS8wNS8yMy8wOC9i/YW5hbmEtMTAyNTEw/OV82NDAuanBn', '2026-10-11 15:51:46', 'available'),
(15, 3, 'durian', '70 pseos = 1kilo', 70.00, 'https://imgs.search.brave.com/wU0LQ8PcGKKpTnMN_PTznwWugfPDHYg0nyix8djjRIY/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9jZG4u/cGl4YWJheS5jb20v/cGhvdG8vMjAxNy8w/OS8wNi8wNS8zOS9k/dXJpYW4tY2hvcHBl/ci0yNzIwMzg5XzY0/MC5qcGc', '2026-10-11 15:52:20', 'available'),
(16, 2, 'Cabbage', '1 kilo', 20.00, 'https://imgs.search.brave.com/3KQfq_ka-n9fFlYH4w9RrbcozqCK5NrdI8Yda67FlBs/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly90NC5m/dGNkbi5uZXQvanBn/LzAxLzczLzUwLzk5/LzM2MF9GXzE3MzUw/OTk5M184Q1pMaEJN/Z3NHOUx2V2ozZ2la/aVdrQ3c2YmVZZjRy/ZS5qcGc', '2026-10-11 15:58:41', 'available'),
(17, 2, 'pumpkin', '80 pesos = 1 kilo', 80.00, 'https://imgs.search.brave.com/BJnGOUDvo-l0908drdrGoa5_Uw31tnOyorkWVYtJboM/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/dGFzdGVvZmhvbWUu/Y29tL3dwLWNvbnRl/bnQvdXBsb2Fkcy8y/MDIxLzA4L0dldHR5/SW1hZ2VzLTEwNDYw/NDA1NzQuanBnP2Zp/dD03MDAsNDY2', '2026-10-11 16:01:14', 'available'),
(18, 5, 'pork meat', '200 = 1 kilo', 200.00, 'https://imgs.search.brave.com/0hRFV__Ty5Gt7dvpWoG96JXQtfq-CtcFqZdfukKgpSs/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9sb25n/aG9ybm1lYXRtYXJr/ZXQuY29tL2Nkbi9z/aG9wL3Byb2R1Y3Rz/L0lNR183Mjk0Lmpw/Zz92PTE3MDY2MzY5/ODkmd2lkdGg9MTEw/MA', '2026-10-11 16:09:02', 'available'),
(19, 5, 'Chicken meat', '190 = 1 kilo', 190.00, 'https://imgs.search.brave.com/_mISUTo36XArjFM__iAs__9WGMVTKtxhRwRk8k96Z1g/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9pbWFn/ZS5zaHV0dGVyc3Rv/Y2suY29tL2ltYWdl/LXBob3RvL2ZyZXNo/LWNoaWNrZW4tbWVh/dC1tYXJrZXRzLTI2/MG53LTE3NTAyMjA3/NS5qcGc', '2026-10-11 16:12:13', 'available');

-- --------------------------------------------------------

--
-- Table structure for table `seller_order_status`
--

CREATE TABLE `seller_order_status` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `seller_id` int(10) UNSIGNED NOT NULL,
  `status` enum('Pending','Preparing','Packed','Out for Delivery','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  `status_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seller_order_status`
--

INSERT INTO `seller_order_status` (`id`, `order_id`, `seller_id`, `status`, `status_description`) VALUES
(1, 9, 3, 'Preparing', ''),
(2, 9, 5, 'Delivered', 'naa ko gawas boss'),
(3, 9, 2, 'Preparing', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('buyer','seller') NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `description`) VALUES
(1, 'Melvin', 'Melvin@gmail.com', '$2y$10$hhAATU55YPEMeN0GnPA5lOIWc41GWRtS/4jCiyFzWmXhbLzas.zgG', 'buyer', NULL),
(2, 'Jun Jun', 'Agmohol@gmail.com', '$2y$10$b0rm.uhFbeZgUNeEODBbGONN0f9Lkq6mqnDdY5iCZ5A4gu2b6xhl.', 'seller', 'all of my products are good vegetables\r\n\r\ncourtesy: my neighbor\r\n\r\nand quite possibly: My mom'),
(3, 'Lola Nidora', 'seller@gmail.com', '$2y$10$PFnprqSdN07AyoeMgCzbQOi/8uMJTOLuJR6cyAxKCPZ1TAO8RpE0i', 'seller', 'We sell Fruits'),
(4, 'buyer', 'buyer@gmail.com', '$2y$10$aPu7sdHttO/DacJNA7Ubceornns28nqWbbPsaiqFwDDaKcXvO3lFC', 'buyer', ''),
(5, 'Mang Juan', 'mang@gmail.com', '$2y$10$LIBJYl.P7lHinU9wFHr/ROKVT2iLbPOub0cZsDm65jL2lDtroknci', 'seller', 'we got good stuff of meat');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `buyer_id` (`buyer_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `buyer_id` (`buyer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `seller_order_status`
--
ALTER TABLE `seller_order_status`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_seller_order` (`order_id`,`seller_id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `seller_order_status`
--
ALTER TABLE `seller_order_status`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `seller_order_status`
--
ALTER TABLE `seller_order_status`
  ADD CONSTRAINT `seller_order_status_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `seller_order_status_ibfk_2` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
