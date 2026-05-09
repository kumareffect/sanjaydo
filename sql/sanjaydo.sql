-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 09, 2026 at 02:25 AM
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
-- Database: `sanjaydo`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `Agent No.` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `dob` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `local_address` varchar(255) NOT NULL,
  `since_when_residence` varchar(255) NOT NULL,
  `organisation_name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `length_of_service` varchar(255) NOT NULL,
  `language` varchar(255) NOT NULL,
  `wish_to_take_training` varchar(255) NOT NULL,
  `father_name` varchar(255) NOT NULL,
  `father_occuptaion` varchar(255) NOT NULL,
  `witness_1_name` varchar(255) NOT NULL,
  `witness_1_address` varchar(255) NOT NULL,
  `witness_2_name` varchar(255) NOT NULL,
  `witness_2_address` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- --------------------------------------------------------

--
-- Table structure for table `doc_upload`
--

CREATE TABLE `doc_upload` (
  `Upload No.` int(11) NOT NULL,
  `email` varchar(55) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `signature` varchar(255) NOT NULL,
  `tenth_certificate` varchar(220) NOT NULL,
  `twelfth_certificate` varchar(220) NOT NULL,
  `pan_card` varchar(255) NOT NULL,
  `aadhar_card` varchar(220) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `memberID` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `Phone` varchar(15) DEFAULT NULL,
  `Day` varchar(10) DEFAULT NULL,
  `Month` varchar(10) DEFAULT NULL,
  `Year` varchar(8) DEFAULT NULL,
  `Country` varchar(80) DEFAULT NULL,
  `sex` varchar(5) DEFAULT NULL,
  `Agency_Yes` varchar(30) DEFAULT NULL,
  `Agency_No` varchar(30) DEFAULT NULL,
  `Agency_Not_Sure` varchar(30) DEFAULT NULL,
  `Agency_May_be_in_future` varchar(30) DEFAULT NULL,
  `active` varchar(255) NOT NULL DEFAULT 'Yes',
  `resetToken` varchar(255) DEFAULT NULL,
  `resetComplete` varchar(3) DEFAULT 'No'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- --------------------------------------------------------

--
-- Table structure for table `submitted`
--

CREATE TABLE `submitted` (
  `Agent No.` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `dob` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `local_address` varchar(255) NOT NULL,
  `since_when_residence` varchar(255) NOT NULL,
  `organisation_name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `length_of_service` varchar(255) NOT NULL,
  `language` varchar(255) NOT NULL,
  `wish_to_take_training` varchar(255) NOT NULL,
  `father_name` varchar(255) NOT NULL,
  `father_occuptaion` varchar(255) NOT NULL,
  `witness_1_name` varchar(255) NOT NULL,
  `witness_1_address` varchar(255) NOT NULL,
  `witness_2_name` varchar(255) NOT NULL,
  `witness_2_address` varchar(255) NOT NULL,
  `tenth_roll_no` varchar(20) NOT NULL,
  `tenth_board_name` varchar(55) NOT NULL,
  `tenth_passing_year` varchar(20) NOT NULL,
  `twelfth_roll_no` varchar(20) NOT NULL,
  `twelfth_board_name` varchar(55) NOT NULL,
  `twelfth_passing_year` varchar(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- --------------------------------------------------------

--
-- Table structure for table `tenth_twelfth`
--

CREATE TABLE `tenth_twelfth` (
  `Entry No.` int(11) NOT NULL,
  `email` varchar(80) NOT NULL,
  `username` varchar(80) NOT NULL,
  `tenth_roll_no` varchar(20) NOT NULL,
  `tenth_board_name` varchar(55) NOT NULL,
  `tenth_passing_year` varchar(20) NOT NULL,
  `twelfth_roll_no` varchar(20) NOT NULL,
  `twelfth_board_name` varchar(55) NOT NULL,
  `twelfth_passing_year` varchar(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- --------------------------------------------------------

--
-- Table structure for table `upload`
--

CREATE TABLE `upload` (
  `Serial No.` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`Agent No.`);

--
-- Indexes for table `doc_upload`
--
ALTER TABLE `doc_upload`
  ADD PRIMARY KEY (`Upload No.`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`memberID`);

--
-- Indexes for table `submitted`
--
ALTER TABLE `submitted`
  ADD PRIMARY KEY (`Agent No.`);

--
-- Indexes for table `tenth_twelfth`
--
ALTER TABLE `tenth_twelfth`
  ADD PRIMARY KEY (`Entry No.`);

--
-- Indexes for table `upload`
--
ALTER TABLE `upload`
  ADD PRIMARY KEY (`Serial No.`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `Agent No.` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doc_upload`
--
ALTER TABLE `doc_upload`
  MODIFY `Upload No.` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `memberID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `submitted`
--
ALTER TABLE `submitted`
  MODIFY `Agent No.` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tenth_twelfth`
--
ALTER TABLE `tenth_twelfth`
  MODIFY `Entry No.` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `upload`
--
ALTER TABLE `upload`
  MODIFY `Serial No.` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
