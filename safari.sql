-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2024 at 09:28 PM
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
-- Database: `safari`
--

-- --------------------------------------------------------

--
-- Table structure for table `drinks`
--

CREATE TABLE `drinks` (
  `id` int(10) NOT NULL,
  `name` varchar(250) NOT NULL,
  `code` varchar(100) NOT NULL,
  `price` int(9) NOT NULL,
  `description` varchar(20) NOT NULL,
  `image` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `drinks`
--

INSERT INTO `drinks` (`id`, `name`, `code`, `price`, `description`, `image`) VALUES
(1, 'Coca-Cola', 'cocacola01', 45, 'Coca-Cola 0.5L', 'cocacola.png'),
(2, 'Fanta-Exotic', 'fantaexotic01', 45, 'Fanta-Exotic 0.5L', 'fanta-ex.jpg'),
(3, 'Urge', 'urge01', 45, 'Urge 0.5L', 'urge.jpg'),
(4, 'Sprite', 'sprite01', 45, 'Sprite 0.5L', 'sprite.png');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `orderno` bigint(12) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `pmode` varchar(50) NOT NULL,
  `products` varchar(255) NOT NULL,
  `amount_paid` varchar(100) NOT NULL,
  `ordertimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `orderstatus` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `orderno`, `name`, `email`, `phone`, `pmode`, `products`, `amount_paid`, `ordertimestamp`, `orderstatus`) VALUES
(1, 69855366, 'Mohammed Morjane', 'mohammed.morjane@hotmail.com', '90257697', 'Vipps', 'Beyeyanatu', '200', '2024-03-19 13:13:09', 'Order has been Cancelled by user/Restaurant'),
(2, 15194172, 'Mohammed Morjane', 'mohammed.morjane@hotmail.com', '90257697', 'Vipps', 'Beyeyanatu', '200', '2024-03-19 13:21:51', 'Order has been Cancelled by user/Restaurant'),
(3, 53176102, 'Mohammed Morjane', 'mohammed.morjane@hotmail.com', '90257697', 'Vipps', 'Beyeyanatu', '200', '2024-03-19 13:30:38', 'order Cancelled'),
(4, 17887766, 'Mohammed Morjane', 'mohammed.morjane@hotmail.com', '90257697', 'Vipps', 'Kyllinglår', '160', '2024-03-20 08:01:56', 'Order has been successfully placed'),
(5, 92611559, 'Mohammed Morjane', 'mohammed.morjane@hotmail.com', '90257697', 'Vipps', 'Kyllinglår', '160', '2024-03-20 08:10:02', 'Order has been successfully placed'),
(6, 36113593, 'Mohammed Morjane', 'mohammed.morjane@hotmail.com', '90257697', 'Vipps', 'Fir-Fir Tibs', '190', '2024-03-20 16:20:43', 'Order has been successfully placed');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) NOT NULL,
  `CategoryName` varchar(20) NOT NULL,
  `name` varchar(250) NOT NULL,
  `code` varchar(100) NOT NULL,
  `price` int(9) NOT NULL,
  `description` varchar(200) NOT NULL,
  `image` varchar(250) NOT NULL,
  `flag` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `CategoryName`, `name`, `code`, `price`, `description`, `image`, `flag`) VALUES
(1, 'Somalian', 'Somalisk Injera', 'SomaliskInjera01', 120, 'Diced liver, with fried onion, paprika, \r\ngarlic and ginger. Served with Somalian injera.', 'Somalisk Injera.jpg', 'img/fomalianflg.png'),
(2, 'Ethiopian', 'Fir-Fir Tibs', 'FirFirTibs01', 190, 'Beef cut into cubes, fried onions, garlic and ginger. Served with Ethiopian injera.', 'Fir-Fir Tibs.jpg', 'img/flag_of_Ethiopia.png'),
(3, '', 'Chicken Clubs', 'ChickenClubs01', 160, 'Chicken clubs with rice or spaghetti. Served with salad, chilli sauce and vegetables.', 'Kylling& RisSpaghetti.jpg', 'img/fomalianflg.png'),
(4, '', 'Beyeyanatu', 'Beyeyanatu01', 200, 'Beyeyanatu is an Ethiopian injera served with lentils, vegetables, and spinach.', 'Beyeyanatu.jpg', 'img/flag_of_Ethiopia.png'),
(5, 'Ethiopian', 'Laks& RisSpaghetti', 'LaksRisSpaghetti01', 230, 'Salmon fillet with rice or spaghetti. Served with salad, chilli sauce.', 'Laks& RisSpaghetti.jpg', 'img/fomalianflg.png'),
(6, '', 'Tibs', 'Tibs01', 230, 'Beef or lamb. Fried onions, berber, garlic and ginger. Served with Ethiopian injera.', 'Tibs.jpg', 'img/flag_of_Ethiopia.png'),
(7, '', 'Biff Suuqar', 'BiffSuuqar01', 160, 'Beef cubes with rice or spaghetti. Served with salad, vegetables and chilli sauce.', 'Biff Suuqar.png', 'img/fomalianflg.png'),
(9, 'Ethiopian', 'Diced Chicken', 'KyllingTerninger01', 160, 'Diced chicken with rice or spaghetti. Served with salad and chilli sauce.', 'Kylling i Terninger.jpg', 'img/flag_of_Ethiopia.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `ID` int(11) NOT NULL,
  `AdminName` varchar(45) DEFAULT NULL,
  `UserName` varchar(45) DEFAULT NULL,
  `MobileNumber` bigint(11) DEFAULT NULL,
  `Email` varchar(120) DEFAULT NULL,
  `Password` varchar(120) DEFAULT NULL,
  `AdminRegdate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`ID`, `AdminName`, `UserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`) VALUES
(1, 'Admin', 'admin', 90257697, 'test@gmail.com', 'admin', '2024-03-06 20:16:00');

-- --------------------------------------------------------

--
-- Table structure for table `tblcategory`
--

CREATE TABLE `tblcategory` (
  `ID` int(5) NOT NULL,
  `CategoryName` varchar(120) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblcategory`
--

INSERT INTO `tblcategory` (`ID`, `CategoryName`, `CreationDate`) VALUES
(1, 'Ethiopian', '2024-03-10 07:30:00'),
(2, 'Somalian', '2024-03-10 07:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbooking`
--

CREATE TABLE `tbooking` (
  `id` int(11) NOT NULL,
  `bookingNo` bigint(12) DEFAULT NULL,
  `fullName` varchar(200) DEFAULT NULL,
  `emailId` varchar(200) DEFAULT NULL,
  `phoneNumber` bigint(12) DEFAULT NULL,
  `bookingDate` date DEFAULT NULL,
  `bookingTime` varchar(100) DEFAULT NULL,
  `noPerson` bigint(20) DEFAULT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp(),
  `message` varchar(200) NOT NULL,
  `bookingStatus` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbooking`
--

INSERT INTO `tbooking` (`id`, `bookingNo`, `fullName`, `emailId`, `phoneNumber`, `bookingDate`, `bookingTime`, `noPerson`, `postingDate`, `message`, `bookingStatus`) VALUES
(1, 35384547, 'Mohammed Morjane', 'mohammed.morjane@hotmail.com', 90257697, '2024-03-30', '17:48', 2, '2024-03-16 10:48:53', ' Baby chair, Flag on table, Birthday song ', 'Booking Cancelled'),
(2, 41621992, 'Mohammed Morjane', 'mohammed.morjane@hotmail.com', 90257697, '2024-03-29', '16:43', 2, '2024-03-19 10:51:55', ' No requirements chosen ', 'Booking Cancelled'),
(3, 31463508, 'Mohammed Morjane', 'mohammed.morjane@hotmail.com', 90257697, '2024-03-21', '14:11', 2, '2024-03-20 08:12:02', ' Baby chair, Flag on table, Birthday song ', 'Booking has been successfully placed');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `drinks`
--
ALTER TABLE `drinks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `tblcategory`
--
ALTER TABLE `tblcategory`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tbooking`
--
ALTER TABLE `tbooking`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `drinks`
--
ALTER TABLE `drinks`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tblcategory`
--
ALTER TABLE `tblcategory`
  MODIFY `ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbooking`
--
ALTER TABLE `tbooking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
