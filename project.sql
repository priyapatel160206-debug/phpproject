-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 19, 2025 at 09:54 AM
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
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(3) NOT NULL,
  `Username` text NOT NULL,
  `Password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `Username`, `Password`) VALUES
(3, 'admin', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `Cid` int(11) NOT NULL,
  `User_id` int(11) NOT NULL,
  `Flower_id` int(11) NOT NULL,
  `Quantity` int(11) DEFAULT 1,
  `Added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`Cid`, `User_id`, `Flower_id`, `Quantity`, `Added_at`) VALUES
(7, 4, 22, 1, '2025-09-19 07:42:13');

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `Id` int(3) NOT NULL,
  `Name` text NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Number` int(20) NOT NULL,
  `Message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactus`
--

INSERT INTO `contactus` (`Id`, `Name`, `Email`, `Number`, `Message`) VALUES
(3, 'abc', 'abc@gmail.com', 123654, 'nice products');

-- --------------------------------------------------------

--
-- Table structure for table `flower_shop`
--

CREATE TABLE `flower_shop` (
  `Flower_id` int(3) NOT NULL,
  `Flower_Name` varchar(100) NOT NULL,
  `Price` int(100) NOT NULL,
  `Images` varchar(300) NOT NULL,
  `Descriptions` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flower_shop`
--

INSERT INTO `flower_shop` (`Flower_id`, `Flower_Name`, `Price`, `Images`, `Descriptions`) VALUES
(21, 'tulip', 200, 'img1.jfif', 'tulips looked very much cute'),
(22, 'rose', 100, 'img2.jfif', 'roses are the beuty of the nature'),
(23, 'zinnia', 400, 'img4.jfif', 'zinnia flowers look very good');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `Oid` int(11) NOT NULL,
  `User_id` int(11) NOT NULL,
  `Flower_id` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `Total_price` decimal(10,2) NOT NULL,
  `Status` varchar(50) DEFAULT 'Pending',
  `Created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`Oid`, `User_id`, `Flower_id`, `Quantity`, `Total_price`, `Status`, `Created_at`) VALUES
(21, 1, 21, 2, 400.00, 'delivered', '2025-09-14 10:33:16'),
(22, 4, 22, 5, 500.00, 'shipped', '2025-09-19 07:30:36'),
(23, 4, 21, 1, 200.00, 'cancelled', '2025-09-19 07:40:33');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `User_id` int(3) NOT NULL,
  `Username` text NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Contact_no` int(10) NOT NULL,
  `Address` text NOT NULL,
  `Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`User_id`, `Username`, `Email`, `Contact_no`, `Address`, `Password`) VALUES
(1, 'abc', 'abc@gmail.com', 2147483647, 'surat', '$2y$10$a.5ggdwcF9o2ujFzqQzubOPaMdN7YB7YYYpTYaHttlrhIfXOdxUQS'),
(4, 'pqr', 'pqr@gmail.com', 2147483647, 'surat', '$2y$10$W73.6h/WRxZ3Hw6OlgwVKeve2WLRmDa4KFsk2jDoNoPM7w.OeJita');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `Wid` int(11) NOT NULL,
  `User_id` int(11) NOT NULL,
  `Flower_id` int(11) NOT NULL,
  `Added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`Wid`, `User_id`, `Flower_id`, `Added_at`) VALUES
(5, 1, 21, '2025-09-14 10:31:18'),
(6, 1, 22, '2025-09-14 10:32:39'),
(7, 4, 22, '2025-09-19 07:30:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`Cid`),
  ADD KEY `User_id` (`User_id`),
  ADD KEY `Flower_id` (`Flower_id`);

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `flower_shop`
--
ALTER TABLE `flower_shop`
  ADD PRIMARY KEY (`Flower_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`Oid`),
  ADD KEY `User_id` (`User_id`),
  ADD KEY `Flower_id` (`Flower_id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`User_id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`Wid`),
  ADD KEY `User_id` (`User_id`),
  ADD KEY `Flower_id` (`Flower_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `Cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `Id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `flower_shop`
--
ALTER TABLE `flower_shop`
  MODIFY `Flower_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `Oid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `User_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `Wid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `registration` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`Flower_id`) REFERENCES `flower_shop` (`Flower_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `registration` (`user_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`Flower_id`) REFERENCES `flower_shop` (`Flower_id`);

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `registration` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`Flower_id`) REFERENCES `flower_shop` (`Flower_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
