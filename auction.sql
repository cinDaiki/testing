-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2025 at 03:37 PM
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
-- Database: `auction`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `email`, `password`, `first_name`, `last_name`) VALUES
(5, 'admin@admin.com', '$2y$10$Y9OiyVKIGmsAYtaojzTou.qAyj5V.eNRe2QK1DcVjaxFutAqQXPxa', 'Admin', 'User');

-- --------------------------------------------------------

--
-- Table structure for table `auction`
--

CREATE TABLE `auction` (
  `auction_id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `auction_title` varchar(255) DEFAULT NULL,
  `reserve_price` float DEFAULT NULL,
  `starting_price` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `auction`
--

INSERT INTO `auction` (`auction_id`, `item_id`, `user_id`, `start_time`, `end_time`, `auction_title`, `reserve_price`, `starting_price`) VALUES
(14, 14, 16, '2025-04-19 21:52:27', '2025-03-30 20:36:00', 'dress title', 0, 0),
(15, 15, 16, '2025-04-19 21:52:00', '2025-04-07 10:50:00', 'asdasd', 0, 0),
(17, 17, 16, '2025-04-19 22:09:01', '2025-04-20 04:08:00', 'aaaaaaaaaaaa', 27, 24),
(18, 18, 16, '2025-04-19 22:13:38', '2025-04-20 04:13:00', 'asdasdsad', 27, 24),
(19, 19, 16, '2025-04-21 17:18:24', '2025-04-21 23:18:00', 'item 1', 58, 56),
(20, 20, 16, '2025-04-25 09:22:53', '2025-04-27 15:22:00', 'gold', 1200, 1000);

-- --------------------------------------------------------

--
-- Table structure for table `auction_claims`
--

CREATE TABLE `auction_claims` (
  `claim_id` int(11) NOT NULL,
  `auction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `claim_date` datetime DEFAULT current_timestamp(),
  `claim_status` enum('pending','claimed') DEFAULT 'pending',
  `receipt_number` varchar(20) NOT NULL,
  `claim_location` varchar(255) NOT NULL,
  `claim_instructions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `auction_claims`
--

INSERT INTO `auction_claims` (`claim_id`, `auction_id`, `user_id`, `claim_date`, `claim_status`, `receipt_number`, `claim_location`, `claim_instructions`) VALUES
(2, 14, 16, '2025-04-20 03:24:46', 'pending', 'RC-20250419-000014', '3J93+CVF, Ilustre St, Poblacion District, Davao City, 8000 Davao del Sur', 'Please bring a valid ID and this receipt when claiming your item. Items must be claimed within 30 days.'),
(5, 15, 17, '2025-04-20 03:34:30', 'pending', 'RC-20250419-000015', '3J93+CVF, Ilustre St, Poblacion District, Davao City, 8000 Davao del Sur', 'Please bring a valid ID and this receipt when claiming your item. Items must be claimed within 30 days.'),
(7, 17, 17, '2025-04-21 22:41:26', 'pending', 'RC-20250421-000017', '3J93+CVF, Ilustre St, Poblacion District, Davao City, 8000 Davao del Sur', 'Please bring a valid ID and this receipt when claiming your item. Items must be claimed within 30 days.'),
(8, 19, 17, '2025-04-21 23:38:16', 'pending', 'RC-20250421-000019', '3J93+CVF, Ilustre St, Poblacion District, Davao City, 8000 Davao del Sur', 'Please bring a valid ID and this receipt when claiming your item. Items must be claimed within 30 days.');

-- --------------------------------------------------------

--
-- Table structure for table `bids`
--

CREATE TABLE `bids` (
  `bid_id` int(11) NOT NULL,
  `auction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `time_of_bid` datetime NOT NULL,
  `price` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bids`
--

INSERT INTO `bids` (`bid_id`, `auction_id`, `user_id`, `time_of_bid`, `price`) VALUES
(9, 14, 17, '2025-03-30 20:39:01', 24),
(10, 14, 17, '2025-03-30 20:39:13', 25),
(11, 14, 16, '2025-03-30 21:30:03', 26),
(12, 14, 16, '2025-03-30 21:30:55', 25),
(13, 14, 16, '2025-03-30 21:31:04', 28),
(14, 14, 16, '2025-03-30 21:32:56', 29),
(15, 14, 16, '2025-03-30 21:34:09', 35),
(16, 15, 17, '2025-04-07 10:50:45', 45),
(19, 17, 17, '2025-04-20 04:13:59', 26),
(20, 19, 17, '2025-04-21 23:19:32', 50),
(21, 20, 17, '2025-04-25 15:24:00', 1300);

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `item_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(511) DEFAULT NULL,
  `category` enum('Electronics','Fashion','Home','Books','Other') NOT NULL,
  `colour` enum('Red','Orange','Yellow','Green','Blue','Purple','Pink','White','Grey','Black','Brown','Other') DEFAULT NULL,
  `condition` enum('Great','Good','Okay','Poor') DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`item_id`, `name`, `description`, `category`, `colour`, `condition`, `photo`) VALUES
(1, 'Smartphone', 'Brand new, in original packaging', 'Electronics', 'Black', 'Great', 'photos/smartphone.jpg'),
(2, 'Vintage Bookshelf', 'Antique wooden bookshelf', 'Home', 'Brown', 'Good', 'photos/bookshelf.jpg'),
(3, 'Designer Dress', 'Elegant evening dress', 'Fashion', 'Red', 'Great', 'photos/dress.jpg'),
(4, 'Coffee Table', 'Modern glass coffee table', 'Home', 'White', 'Okay', 'photos/coffee_table.jpg'),
(5, 'qwe', 'qweqwe', 'Fashion', 'Black', 'Good', 'photos/1 pt.png'),
(6, 'asdasd', 'qwewqeqe', 'Electronics', 'Orange', 'Okay', 'photos/coffee_table.jpg'),
(7, 'asdasdasdas', 'asdasdasdasdasd', 'Electronics', 'Brown', 'Good', 'photos/dress.jpg'),
(8, 'tyty', 'tyty', 'Electronics', 'Other', 'Great', 'photos/coffee_table.jpg'),
(9, 'dress', 'asdasdqweqwe', 'Other', 'Other', 'Great', 'photos/dress.jpg'),
(10, 'asdasd', 'asdasd', 'Fashion', 'Other', 'Good', 'photos/coffee_table.jpg'),
(11, 'qweqwe', 'qweqweqwe', 'Fashion', 'Other', 'Good', 'photos/smartphone.jpg'),
(12, 'asdasdasd', 'sdadasd', 'Electronics', 'Black', 'Good', 'photos/smartphone.jpg'),
(13, 'dress name', 'dress details', 'Other', 'Other', 'Great', 'photos/dress.jpg'),
(14, 'dress name', 'details', 'Fashion', 'Other', 'Good', 'photos/dress.jpg'),
(15, 'qweqwe', 'qweqe', 'Electronics', 'Other', 'Good', 'photos/dress.jpg'),
(16, 'name', 'details', 'Fashion', 'Other', 'Good', 'photos/smartphone.jpg'),
(17, 'aaaaaaaaaaaaaaaaaaaaaaaa', 'asddddddddddddd', '', 'Other', 'Good', 'photos/13.jpg'),
(18, 'asdadasd', 'asdsad', '', 'Other', '', 'photos/back.jpg'),
(19, 'asdasd', 'asdadad', 'Electronics', 'Other', 'Good', 'photos/12.jpg'),
(20, 'necklace', 'sadasd', '', 'Other', '', 'photos/coffee_table.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `rating_id` int(11) NOT NULL,
  `rater_user_id` int(11) NOT NULL,
  `rated_user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `rating_value` enum('0','1','2','3','4','5') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`rating_id`, `rater_user_id`, `rated_user_id`, `item_id`, `rating_value`) VALUES
(1, 17, 16, 14, '2');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` tinyint(1) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `total_ratings` int(11) DEFAULT 0,
  `average_rating` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `password`, `role`, `first_name`, `last_name`, `total_ratings`, `average_rating`) VALUES
(9, 'daiki@gmail.com', '123', 0, 'daiki', 'xd', 0, 0),
(10, 'qwe@gmail.com', '123', 1, 'qwe', 'qweqwe', 0, 0),
(11, 'a@gmail.com', '123', 1, 'qwe', 'qwe', 0, 0),
(12, 'pogs@gmail.com', '123', 0, 'babster', 'pogs', 0, 0),
(15, 'se@gmail.com', '123', 0, 'asd', 'asdas', 0, 0),
(16, 'seller@gmail.com', '123', 0, 'seller', 'sel', 1, 1),
(17, 'buyer@gmail.com', '123', 1, 'buyer', 'b2', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `watchlist`
--

CREATE TABLE `watchlist` (
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `auction`
--
ALTER TABLE `auction`
  ADD PRIMARY KEY (`auction_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `auction_claims`
--
ALTER TABLE `auction_claims`
  ADD PRIMARY KEY (`claim_id`),
  ADD KEY `auction_id` (`auction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `bids`
--
ALTER TABLE `bids`
  ADD PRIMARY KEY (`bid_id`),
  ADD KEY `auction_id` (`auction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`rating_id`),
  ADD UNIQUE KEY `rater_user_id` (`rater_user_id`,`rated_user_id`),
  ADD KEY `rated_user_id` (`rated_user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD PRIMARY KEY (`user_id`,`item_id`),
  ADD KEY `item_id` (`item_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `auction`
--
ALTER TABLE `auction`
  MODIFY `auction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `auction_claims`
--
ALTER TABLE `auction_claims`
  MODIFY `claim_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `bids`
--
ALTER TABLE `bids`
  MODIFY `bid_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auction`
--
ALTER TABLE `auction`
  ADD CONSTRAINT `auction_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `item` (`item_id`),
  ADD CONSTRAINT `auction_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `auction_claims`
--
ALTER TABLE `auction_claims`
  ADD CONSTRAINT `auction_claims_ibfk_1` FOREIGN KEY (`auction_id`) REFERENCES `auction` (`auction_id`),
  ADD CONSTRAINT `auction_claims_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `bids`
--
ALTER TABLE `bids`
  ADD CONSTRAINT `bids_ibfk_1` FOREIGN KEY (`auction_id`) REFERENCES `auction` (`auction_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bids_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`rater_user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`rated_user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD CONSTRAINT `watchlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `watchlist_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `item` (`item_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
