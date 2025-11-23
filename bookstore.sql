-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 23, 2025 at 12:45 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `author` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `category`, `price`, `stock`, `description`, `photo`, `created_at`, `category_id`) VALUES
(9, 'To Kill a Mockingbird', 'Harper Lee', 'Fiction', 299.00, 15, '', 'book_68ad10b2c2bc22.54120955.jpeg', '2025-08-26 01:41:06', NULL),
(10, '1984', ' George Orwell', 'Fiction', 249.00, 6, '', 'book_68ad1124955020.05924856.jpeg', '2025-08-26 01:43:00', NULL),
(11, 'A Brief History of Time – Stephen Hawking', 'Stephen Hawking', 'Science', 499.00, 10, '', 'book_68ad117b6bfa39.44398136.jpeg', '2025-08-26 01:44:27', NULL),
(12, 'The Selfish Gene', 'Richard Dawkins', 'Science', 399.00, 14, '', 'book_68ad11e879a6f1.03745804.jpeg', '2025-08-26 01:46:16', NULL),
(13, 'The Pragmatic Programmer', ' Andrew Hunt, David Thomas', 'Technology', 449.00, 20, '', 'book_68ad126f410015.03110984.jpeg', '2025-08-26 01:48:31', NULL),
(14, 'Guns, Germs, and Steel ', 'Jared Diamond', 'History', 599.00, 15, '', 'book_68ad1333aaa922.04413225.jpeg', '2025-08-26 01:51:47', NULL),
(15, 'The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'Other', 349.00, 13, '', 'book_68ad1397dcfc51.89666394.jpeg', '2025-08-26 01:53:27', NULL),
(17, 'abc', 'zxc', 'Science', 767.00, -10, '', 'book_68d60ea3cdefd5.49527946.jpeg', '2025-09-26 03:55:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `created_at`) VALUES
(1, 2, 799.96, 'pending', '2025-08-25 09:52:15'),
(2, 2, 249.00, 'pending', '2025-08-26 04:04:35'),
(3, 2, 249.00, 'pending', '2025-08-26 04:46:30'),
(4, 2, 249.00, 'pending', '2025-08-26 06:47:06'),
(5, 2, 947.00, 'completed', '2025-08-26 06:51:44'),
(6, 2, 1497.00, 'pending', '2025-08-28 11:14:09'),
(7, 2, 399.00, 'pending', '2025-08-30 03:16:26'),
(8, 2, 998.00, 'pending', '2025-08-30 03:18:00'),
(9, 2, 898.00, 'pending', '2025-08-30 03:44:50'),
(10, 2, 399.00, 'pending', '2025-08-30 03:46:48'),
(11, 2, 249.00, 'completed', '2025-08-30 03:48:36'),
(12, 2, 399.00, 'pending', '2025-09-10 13:14:09'),
(13, 2, 798.00, 'pending', '2025-09-26 03:08:21'),
(14, 2, 3990.00, 'completed', '2025-09-26 04:02:20'),
(15, 2, 748.00, 'pending', '2025-11-15 10:22:19');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `book_id`, `quantity`, `price`) VALUES
(2, 2, 10, 1, 249.00),
(3, 3, 10, 1, 249.00),
(4, 4, 10, 1, 249.00),
(5, 5, 15, 2, 349.00),
(6, 5, 10, 1, 249.00),
(7, 6, 11, 3, 499.00),
(8, 7, 12, 1, 399.00),
(9, 8, 11, 2, 499.00),
(10, 9, 12, 1, 399.00),
(11, 9, 11, 1, 499.00),
(12, 10, 12, 1, 399.00),
(13, 11, 10, 1, 249.00),
(14, 12, 12, 1, 399.00),
(15, 13, 11, 1, 499.00),
(16, 13, 9, 1, 299.00),
(17, 14, 12, 10, 399.00),
(18, 15, 10, 1, 249.00),
(19, 15, 11, 1, 499.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`) VALUES
(1, 'group104', '$2y$10$CDMWEaviHSyFB2ilIxv5jeHr7jJvnQcYcERZ3HYzTRwUHGAKo3.Hy', 'group104@gmail.com', 'admin'),
(2, 'Kenil Bhdani', '$2y$10$PmUDJkcp.3BHDHMq64050Oh2SeC6G1ySLKuq.acX0mlQXMOhTTHXe', 'Kenil@gmail.com', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_category` (`category_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
