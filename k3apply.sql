-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 15 مارس 2023 الساعة 14:17
-- إصدار الخادم: 10.1.38-MariaDB
-- PHP Version: 7.3.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `k3rp`
--

-- --------------------------------------------------------

--
-- بنية الجدول `k3apply`
--

CREATE TABLE `k3apply` (
  `id` int(11) NOT NULL,
  `userN` varchar(100) CHARACTER SET utf8mb4 NOT NULL,
  `userID` int(16) NOT NULL,
  `discordID` int(32) NOT NULL,
  `userDate` varchar(100) CHARACTER SET utf8mb4 NOT NULL,
  `userCountry` varchar(100) CHARACTER SET utf8mb4 NOT NULL,
  `gender` varchar(100) NOT NULL,
  `mg` varchar(150) CHARACTER SET utf8mb4 NOT NULL,
  `dm` varchar(150) CHARACTER SET utf8mb4 NOT NULL,
  `dos` varchar(150) CHARACTER SET utf8mb4 NOT NULL,
  `gr` varchar(150) CHARACTER SET utf8mb4 NOT NULL,
  `tk` varchar(150) CHARACTER SET utf8mb4 NOT NULL,
  `vdm` varchar(150) CHARACTER SET utf8mb4 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `k3apply`
--
ALTER TABLE `k3apply`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `k3apply`
--
ALTER TABLE `k3apply`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
