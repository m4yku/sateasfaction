-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2023 at 10:55 AM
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
-- Database: `sateasfaction`
--

-- --------------------------------------------------------

--
-- Table structure for table `cancelcart`
--

CREATE TABLE `cancelcart` (
  `CartID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `Flavor` varchar(15) NOT NULL,
  `Quantity` int(100) NOT NULL,
  `CartStatus` char(1) NOT NULL,
  `Price` float(9,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cancelcart`
--

INSERT INTO `cancelcart` (`CartID`, `UserID`, `Flavor`, `Quantity`, `CartStatus`, `Price`) VALUES
(1, 8, 'Taro', 1, 'C', 29.00),
(2, 8, 'Wintermelon', 1, 'C', 29.00),
(3, 8, 'Wintermelon', 1, 'C', 59.00),
(4, 8, 'Taro', 1, 'C', 99.00),
(5, 8, 'Taro', 1, 'C', 29.00),
(6, 8, 'DarkChoco', 1, 'C', 59.00),
(7, 8, 'RedVelvet', 1, 'C', 99.00),
(8, 8, 'SaltedCaramel', 1, 'C', 29.00),
(9, 9, 'CheeseCake', 6, 'C', 174.00),
(10, 8, 'Taro', 1, 'C', 99.00),
(11, 9, 'Taro', 2, 'C', 58.00),
(12, 9, 'Taro', 1, 'C', 29.00),
(13, 9, 'SaltedCaramel', 1, 'C', 99.00),
(14, 9, 'SaltedCaramel', 1, 'C', 29.00),
(15, 8, 'Avocado', 1, 'C', 29.00),
(16, 8, 'Taro', 3, 'C', 59.00),
(17, 8, 'Wintermelon', 3, 'C', 99.00),
(18, 8, 'SaltedCaramel', 2, 'C', 59.00),
(19, 8, 'SaltedCaramel', 1, 'C', 99.00),
(20, 8, 'SaltedCaramel', 1, 'C', 59.00),
(21, 10, 'SaltedCaramel', 1, 'C', 59.00),
(22, 10, 'SaltedCaramel', 2, 'C', 29.00),
(23, 10, 'SaltedCaramel', 1, 'C', 29.00),
(24, 10, 'SaltedCaramel', 3, 'C', 59.00),
(25, 10, 'Taro', 1, 'C', 29.00),
(26, 10, 'SaltedCaramel', 1, 'C', 99.00),
(27, 10, 'SaltedCaramel', 1, 'C', 99.00);

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `CartID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `Flavor` varchar(15) NOT NULL,
  `Quantity` int(100) NOT NULL,
  `CartStatus` char(1) NOT NULL,
  `Price` float(9,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `completedcart`
--

CREATE TABLE `completedcart` (
  `CartID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `Flavor` varchar(15) NOT NULL,
  `Quantity` int(100) NOT NULL,
  `CartStatus` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `Stocks_ID` int(11) NOT NULL,
  `Pearl` int(11) NOT NULL,
  `Cup` int(11) NOT NULL,
  `Tea/Powder` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`Stocks_ID`, `Pearl`, `Cup`, `Tea/Powder`) VALUES
(1, 1000, 1000, 1000);

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `MenuID` int(11) NOT NULL,
  `StocksID` int(11) NOT NULL,
  `MenuSize` char(10) NOT NULL,
  `MenuPrice` float(9,2) NOT NULL,
  `MenuPicture` varchar(255) NOT NULL,
  `MenuType` char(10) NOT NULL,
  `MenuFlavor` char(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`MenuID`, `StocksID`, `MenuSize`, `MenuPrice`, `MenuPicture`, `MenuType`, `MenuFlavor`) VALUES
(1, 1, 'small', 29.00, '', 'milktea', 'wintermelon'),
(2, 1, 'medium', 59.00, '', 'milktea', 'Wintermelon'),
(3, 1, 'large', 99.00, '', 'milktea', 'Wintermelon'),
(4, 1, 'Small', 29.00, '', 'Milktea', 'Taro'),
(5, 1, 'Medium', 59.00, '', 'Milketea', 'Taro'),
(6, 1, 'Large', 99.00, '', 'Milketea', 'Taro'),
(7, 1, 'Small', 29.00, '', 'Milktea', 'Salted Caramel'),
(8, 1, 'Medium', 59.00, '', 'Milktea', 'Salted Caramel'),
(9, 1, 'Large', 99.00, '', 'Milktea', 'Salted Caramel'),
(10, 1, 'Small', 29.00, '', 'Milktea', 'Red Velvet'),
(11, 1, 'Medium', 59.00, '', 'Milktea', 'Red Velvet'),
(12, 1, 'Large', 99.00, '', 'Milktea', 'Red Velvet'),
(13, 1, 'Small', 29.00, '', 'Milktea', 'Okinawa'),
(14, 1, 'Medium', 59.00, '', 'Milktea', 'Okinawa'),
(15, 1, 'Large', 99.00, '', 'Milktea', 'Okinawa'),
(16, 1, 'Small', 29.00, '', 'Milktea', 'Matcha'),
(17, 1, 'Medium', 59.00, '', 'Milktea', 'Matcha'),
(18, 1, 'Large', 99.00, '', 'Milktea', 'Matcha'),
(19, 1, 'Small', 29.00, '', 'Milktea', 'Dark Choco'),
(20, 1, 'Medium', 59.00, '', 'Milktea', 'Dark Choco'),
(21, 1, 'Large', 99.00, '', 'Milktea', 'Dark Choco'),
(22, 1, 'Small', 29.00, '', 'Milktae', 'Cookies and Cream'),
(23, 1, 'medium', 59.00, '', 'Milktea', 'Cookies and Cream'),
(24, 1, 'Large', 99.00, '', 'Milktea', 'Cookies and Cream'),
(25, 1, 'Small', 29.00, '', 'Milktea', 'Cheese Cake'),
(26, 1, 'Medium', 59.00, '', 'Milktea', 'Cheese Cake'),
(27, 1, 'Large', 99.00, '', 'Milktea', 'Cheese Cake');

-- --------------------------------------------------------

--
-- Table structure for table `ordertransaction`
--

CREATE TABLE `ordertransaction` (
  `Order_ID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `CartID` int(11) NOT NULL,
  `TransactionDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `Quantity` int(11) NOT NULL,
  `TotalPrice` float(9,2) NOT NULL,
  `Status` char(30) NOT NULL,
  `PaymentMethod` varchar(15) NOT NULL,
  `addr` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ordertransaction`
--

INSERT INTO `ordertransaction` (`Order_ID`, `UserID`, `CartID`, `TransactionDate`, `Quantity`, `TotalPrice`, `Status`, `PaymentMethod`, `addr`) VALUES
(1, 10, 28, '2023-12-11 04:08:58', 2, 99.00, 'P', 'COD', ''),
(2, 10, 29, '2023-12-11 04:19:18', 1, 59.00, 'P', 'COD', ''),
(3, 10, 30, '2023-12-11 04:19:46', 1, 29.00, 'P', 'COD', ''),
(5, 10, 32, '2023-12-11 04:36:03', 1, 29.00, 'P', 'COD', ''),
(6, 10, 33, '2023-12-11 07:34:10', 2, 29.00, 'P', 'COD', ''),
(7, 11, 34, '2023-12-11 09:53:31', 1, 99.00, 'P', 'COD', ''),
(8, 11, 35, '2023-12-11 09:53:49', 1, 59.00, 'P', 'COD', ''),
(9, 11, 36, '2023-12-11 09:54:11', 1, 29.00, 'P', 'COD', '');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `PaymentID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `OrderID` int(11) NOT NULL,
  `PaymentDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `Amount` float(9,2) NOT NULL,
  `PaymentStat` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` int(11) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `fname` varchar(70) NOT NULL,
  `ContNo` varchar(40) NOT NULL,
  `Street` varchar(70) NOT NULL,
  `barangay` varchar(60) NOT NULL,
  `municipality` varchar(60) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserID`, `lname`, `fname`, `ContNo`, `Street`, `barangay`, `municipality`, `email`, `password`) VALUES
(6, 'jane', '', '', '0', '', '', 'jane@jeejj.com', '$2y$10$D7aPQdGFqSufkSBtLtQQ.uNhuaxHq0JcmWN0tOad81fpK58lT1k8u'),
(7, 'louis', '', '', '0', '', '', 'louislowe@yahoo.com', '$2y$10$rBUNq8wttjDkypNMXMcgSeoeIXiFAWWDatDyhVhH2zCjQ6DxZFoQm'),
(8, 'Maikeu', '', '', '0', '', '', 'hbdmike2004@gmail.com', '$2y$10$NPtI06GfhfwmU.3JfSR53eLR5aNgIsFzpMhG7CcSBMeItdAL3vvsW'),
(9, 'Maikeu', '', '', '0', '', '', 'm1keycm@gmail.com', '$2y$10$c0kZUsER6X80Pr2zzdAUdu5btREN/Nsyxmdo/vAWmAhWY6zVz0su.'),
(10, 'admin', '', '', '', 'Lawa', 'Obando', 'admininstratroar@gmail.com', '$2y$10$eksYjww.A/qBQv4DDsQnLOtKd01vJscAaSlqk6in2y0Z5zKzEuG0q'),
(11, 'Evangelista', 'Gino', '', '', 'lawa', 'obadno', 'gino@gmail.com', '$2y$10$mX/uK0eO207w3vb1e0fD5.ZEpXcvtju1QfcU73WiYgUxoZzdK1..i');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cancelcart`
--
ALTER TABLE `cancelcart`
  ADD PRIMARY KEY (`CartID`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`CartID`);

--
-- Indexes for table `completedcart`
--
ALTER TABLE `completedcart`
  ADD PRIMARY KEY (`CartID`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`Stocks_ID`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`MenuID`);

--
-- Indexes for table `ordertransaction`
--
ALTER TABLE `ordertransaction`
  ADD PRIMARY KEY (`Order_ID`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`PaymentID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `CartID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `completedcart`
--
ALTER TABLE `completedcart`
  MODIFY `CartID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `Stocks_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `MenuID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `ordertransaction`
--
ALTER TABLE `ordertransaction`
  MODIFY `Order_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
