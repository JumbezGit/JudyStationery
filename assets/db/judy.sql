-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 29, 2024 at 08:06 AM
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
-- Database: `judy`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_atendance`
--

CREATE TABLE `tbl_atendance` (
  `a_id` int(11) NOT NULL,
  `a_time` int(11) NOT NULL DEFAULT current_timestamp(),
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_electricity`
--

CREATE TABLE `tbl_electricity` (
  `Eid` int(11) NOT NULL,
  `Amount` decimal(10,2) NOT NULL,
  `Unit` decimal(10,2) DEFAULT NULL,
  `Token` int(24) NOT NULL,
  `Receipt` char(50) NOT NULL,
  `MeterNo` char(11) NOT NULL DEFAULT '14402018528',
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_electricity_customers`
--

CREATE TABLE `tbl_electricity_customers` (
  `custEleID` int(11) NOT NULL,
  `custEleFname` varchar(25) DEFAULT NULL,
  `custEleMname` varchar(25) DEFAULT NULL,
  `custEleLname` varchar(25) DEFAULT NULL,
  `custEleMeter` int(11) DEFAULT NULL,
  `custElePhone` int(11) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` date DEFAULT NULL,
  `Time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_library_balances`
--

CREATE TABLE `tbl_library_balances` (
  `LiBalanceId` int(11) NOT NULL,
  `Bday` varchar(20) NOT NULL,
  `Bquantity` int(11) NOT NULL,
  `Bamount` int(11) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_library_sales`
--

CREATE TABLE `tbl_library_sales` (
  `Lid` int(11) NOT NULL,
  `lang` varchar(15) DEFAULT NULL,
  `category` varchar(15) DEFAULT NULL,
  `content` varchar(15) DEFAULT NULL,
  `storage` varchar(15) DEFAULT NULL,
  `media` varchar(15) DEFAULT NULL,
  `Num` int(11) DEFAULT NULL,
  `Income` decimal(10,2) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `Time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_messages`
--

CREATE TABLE `tbl_messages` (
  `Cid` int(11) NOT NULL,
  `Section` varchar(15) DEFAULT NULL,
  `Comment` varchar(200) DEFAULT NULL,
  `Calender` date DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_services`
--

CREATE TABLE `tbl_services` (
  `seId` int(11) NOT NULL,
  `seName` varchar(15) DEFAULT NULL,
  `sePrice` int(11) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `Time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_services_balances`
--

CREATE TABLE `tbl_services_balances` (
  `SerBalanceId` int(11) NOT NULL,
  `Bday` varchar(20) NOT NULL,
  `Bquantity` int(11) NOT NULL,
  `Bamount` int(11) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_services_sales`
--

CREATE TABLE `tbl_services_sales` (
  `seId` int(11) NOT NULL,
  `seName` varchar(20) DEFAULT NULL,
  `sePrice` decimal(10,2) DEFAULT NULL,
  `seQua` int(11) DEFAULT NULL,
  `income` decimal(10,2) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_snacks`
--

CREATE TABLE `tbl_snacks` (
  `Sid` int(11) NOT NULL,
  `Sname` varchar(15) DEFAULT NULL,
  `Sprice` int(11) DEFAULT NULL,
  `Sowner` varchar(20) DEFAULT NULL,
  `Phone` char(15) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL,
  `Store` int(255) NOT NULL,
  `Income` int(255) NOT NULL,
  `charge` int(11) NOT NULL,
  `Batch` int(50) NOT NULL,
  `Image` varchar(255) NOT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_snacks_balances`
--

CREATE TABLE `tbl_snacks_balances` (
  `SnBalanceId` int(11) NOT NULL,
  `Bday` varchar(20) NOT NULL,
  `Bquantity` int(11) NOT NULL,
  `Bamount` int(11) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_snacks_sales`
--

CREATE TABLE `tbl_snacks_sales` (
  `Snid` int(11) NOT NULL,
  `Sid` int(11) NOT NULL,
  `Snacks` varchar(20) DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL,
  `Num` int(11) DEFAULT NULL,
  `income` decimal(10,2) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `Time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stationary`
--

CREATE TABLE `tbl_stationary` (
  `Iterm_id` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Brand` varchar(50) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `Capital` decimal(10,2) NOT NULL,
  `wholesale` decimal(10,2) NOT NULL,
  `Selling_price` decimal(10,2) NOT NULL,
  `Net_selling_price` int(50) DEFAULT NULL,
  `Gain_Loss` decimal(10,2) DEFAULT NULL,
  `Iterm_profit` decimal(10,2) NOT NULL,
  `Total_profit` decimal(10,2) NOT NULL,
  `Stock` int(11) DEFAULT NULL,
  `Batch` int(100) NOT NULL,
  `Calender` date DEFAULT NULL,
  `Image` varchar(100) NOT NULL,
  `id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stationary_sales`
--

CREATE TABLE `tbl_stationary_sales` (
  `Sid` int(11) NOT NULL,
  `Iterm_id` int(11) NOT NULL,
  `Sname` varchar(50) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL,
  `income` decimal(10,2) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stationery_balances`
--

CREATE TABLE `tbl_stationery_balances` (
  `StBalanceId` int(11) NOT NULL,
  `Bday` varchar(20) NOT NULL,
  `Bquantity` int(11) NOT NULL,
  `Bamount` int(11) DEFAULT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id` int(11) NOT NULL,
  `Fname` varchar(30) NOT NULL,
  `Mname` varchar(30) NOT NULL,
  `Lname` varchar(30) NOT NULL,
  `Uname` varchar(30) NOT NULL,
  `Gender` varchar(6) NOT NULL,
  `Dob` varchar(10) NOT NULL DEFAULT current_timestamp(),
  `Mstatus` varchar(11) NOT NULL DEFAULT 'Single',
  `Address` varchar(30) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Phone` int(15) NOT NULL,
  `Identity` int(23) NOT NULL,
  `Image` varchar(255) DEFAULT 'avatar2.png',
  `Password` varchar(100) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'User',
  `Status` varchar(10) NOT NULL DEFAULT 'inactive',
  `Time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id`, `Fname`, `Mname`, `Lname`, `Uname`, `Gender`, `Dob`, `Mstatus`, `Address`, `Email`, `Phone`, `Identity`, `Image`, `Password`, `role`, `Status`, `Time`) VALUES
(1, 'KHAMIS', 'jumbe', 'USSI', 'ussi', 'Male', '18/11/1998', 'Single', 'kwarara', 'jumbez@outlook.com', 620346618, 197500103, 'jumbez.jpg', '40be4e59b9a2a2b5dffb918c0e86b3d7', 'Admin', 'inactive', '2024-02-29 10:01:15'),
(2, 'KHAMIS', 'JUMBE', 'USSI', 'Jumbez', 'Male', '18/11/1998', 'Single', 'KWARARA', 'jumb@outlook.com', 620346618, 197500103, 'jumbez2.jpg', '40be4e59b9a2a2b5dffb918c0e86b3d7', 'User', 'Confirmed', '2024-02-21 12:11:51'),
(7, 'Buluu', 'Khamis', 'Mussa', 'buluu', 'Female', '13/02/2024', 'Single', 'Kwarara', 'buluu@gmail.com', 777438735, 394583272, '006.jpg', '40be4e59b9a2a2b5dffb918c0e86b3d7', 'User', 'Confirmed', '2024-02-21 11:48:14');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_wakala_customers`
--

CREATE TABLE `tbl_wakala_customers` (
  `custID` int(11) NOT NULL,
  `custFname` varchar(25) DEFAULT NULL,
  `custLname` varchar(25) DEFAULT NULL,
  `custPhone` varchar(10) DEFAULT NULL,
  `custNetwork` varchar(15) NOT NULL,
  `id` int(11) DEFAULT NULL,
  `Calender` varchar(10) DEFAULT NULL,
  `Time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_atendance`
--
ALTER TABLE `tbl_atendance`
  ADD PRIMARY KEY (`a_id`);

--
-- Indexes for table `tbl_electricity`
--
ALTER TABLE `tbl_electricity`
  ADD PRIMARY KEY (`Eid`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_electricity_customers`
--
ALTER TABLE `tbl_electricity_customers`
  ADD PRIMARY KEY (`custEleID`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_library_balances`
--
ALTER TABLE `tbl_library_balances`
  ADD PRIMARY KEY (`LiBalanceId`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_library_sales`
--
ALTER TABLE `tbl_library_sales`
  ADD PRIMARY KEY (`Lid`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_messages`
--
ALTER TABLE `tbl_messages`
  ADD PRIMARY KEY (`Cid`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_services`
--
ALTER TABLE `tbl_services`
  ADD PRIMARY KEY (`seId`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_services_balances`
--
ALTER TABLE `tbl_services_balances`
  ADD PRIMARY KEY (`SerBalanceId`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_services_sales`
--
ALTER TABLE `tbl_services_sales`
  ADD PRIMARY KEY (`seId`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_snacks`
--
ALTER TABLE `tbl_snacks`
  ADD PRIMARY KEY (`Sid`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_snacks_balances`
--
ALTER TABLE `tbl_snacks_balances`
  ADD PRIMARY KEY (`SnBalanceId`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_snacks_sales`
--
ALTER TABLE `tbl_snacks_sales`
  ADD PRIMARY KEY (`Snid`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_stationary`
--
ALTER TABLE `tbl_stationary`
  ADD PRIMARY KEY (`Iterm_id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_stationary_sales`
--
ALTER TABLE `tbl_stationary_sales`
  ADD PRIMARY KEY (`Sid`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_stationery_balances`
--
ALTER TABLE `tbl_stationery_balances`
  ADD PRIMARY KEY (`StBalanceId`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Uname` (`Uname`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `tbl_wakala_customers`
--
ALTER TABLE `tbl_wakala_customers`
  ADD PRIMARY KEY (`custID`),
  ADD KEY `id` (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_atendance`
--
ALTER TABLE `tbl_atendance`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_electricity`
--
ALTER TABLE `tbl_electricity`
  MODIFY `Eid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_electricity_customers`
--
ALTER TABLE `tbl_electricity_customers`
  MODIFY `custEleID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_library_balances`
--
ALTER TABLE `tbl_library_balances`
  MODIFY `LiBalanceId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_library_sales`
--
ALTER TABLE `tbl_library_sales`
  MODIFY `Lid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_messages`
--
ALTER TABLE `tbl_messages`
  MODIFY `Cid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_services`
--
ALTER TABLE `tbl_services`
  MODIFY `seId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_services_balances`
--
ALTER TABLE `tbl_services_balances`
  MODIFY `SerBalanceId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_services_sales`
--
ALTER TABLE `tbl_services_sales`
  MODIFY `seId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_snacks`
--
ALTER TABLE `tbl_snacks`
  MODIFY `Sid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_snacks_balances`
--
ALTER TABLE `tbl_snacks_balances`
  MODIFY `SnBalanceId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_snacks_sales`
--
ALTER TABLE `tbl_snacks_sales`
  MODIFY `Snid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_stationary`
--
ALTER TABLE `tbl_stationary`
  MODIFY `Iterm_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_stationary_sales`
--
ALTER TABLE `tbl_stationary_sales`
  MODIFY `Sid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_stationery_balances`
--
ALTER TABLE `tbl_stationery_balances`
  MODIFY `StBalanceId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `tbl_wakala_customers`
--
ALTER TABLE `tbl_wakala_customers`
  MODIFY `custID` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_electricity`
--
ALTER TABLE `tbl_electricity`
  ADD CONSTRAINT `tbl_electricity_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_electricity_customers`
--
ALTER TABLE `tbl_electricity_customers`
  ADD CONSTRAINT `tbl_electricity_customers_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_library_balances`
--
ALTER TABLE `tbl_library_balances`
  ADD CONSTRAINT `tbl_library_balances_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_library_sales`
--
ALTER TABLE `tbl_library_sales`
  ADD CONSTRAINT `tbl_library_sales_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_messages`
--
ALTER TABLE `tbl_messages`
  ADD CONSTRAINT `tbl_messages_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_services`
--
ALTER TABLE `tbl_services`
  ADD CONSTRAINT `tbl_services_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_services_balances`
--
ALTER TABLE `tbl_services_balances`
  ADD CONSTRAINT `tbl_services_balances_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_services_sales`
--
ALTER TABLE `tbl_services_sales`
  ADD CONSTRAINT `tbl_services_sales_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_snacks`
--
ALTER TABLE `tbl_snacks`
  ADD CONSTRAINT `tbl_snacks_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_snacks_balances`
--
ALTER TABLE `tbl_snacks_balances`
  ADD CONSTRAINT `tbl_snacks_balances_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_snacks_sales`
--
ALTER TABLE `tbl_snacks_sales`
  ADD CONSTRAINT `tbl_snacks_sales_ibfk` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_stationary`
--
ALTER TABLE `tbl_stationary`
  ADD CONSTRAINT `tbl_stationary_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_stationary_sales`
--
ALTER TABLE `tbl_stationary_sales`
  ADD CONSTRAINT `tbl_stationary_sales_ibfk` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_stationery_balances`
--
ALTER TABLE `tbl_stationery_balances`
  ADD CONSTRAINT `tbl_stationery_balances_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);

--
-- Constraints for table `tbl_wakala_customers`
--
ALTER TABLE `tbl_wakala_customers`
  ADD CONSTRAINT `tbl_wakala_customers_ibfk_1` FOREIGN KEY (`id`) REFERENCES `tbl_users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
