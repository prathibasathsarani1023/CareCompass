-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 26, 2025 at 10:54 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hospital_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `password`) VALUES
(1, 'admin@gmail.com', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `branch` varchar(50) NOT NULL,
  `doctor` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `email`, `date`, `time`, `branch`, `doctor`, `created_at`) VALUES
(7, 'sumudu rathnayake', 'sumudu@gmail.com', '2025-02-28', '01:15:00', 'Kandy', 'Dr.Piyumi Senarath ', '2025-02-26 03:55:55'),
(6, 'mal', 'mal@123', '2025-02-20', '00:55:00', 'Kurunegala', 'Dr.Piyumi Senarath ', '2025-02-26 03:20:12'),
(5, 'prthiba', 'prthiba@gmail.com', '2025-02-25', '20:52:00', 'Colombo', 'Dr.Malini Wijesinghe', '2025-02-25 15:22:25');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phonenumber` varchar(15) NOT NULL,
  `country` varchar(100) NOT NULL,
  `subject` text NOT NULL,
  `submitted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `fullname`, `email`, `phonenumber`, `country`, `subject`, `submitted_at`) VALUES
(1, 'prthiba', 'prthiba@gmail.com', '0123456789', 'Sri Lanka', 'call back', '2025-02-23 09:42:57'),
(2, 'chandana kumarathunaga', 'chandana@gmail.com', '0777068334', 'Sri Lanka', 'How I contact doctors? ', '2025-02-23 15:58:54'),
(3, 'chandana kumarathunaga', 'chandana@gmail.com', '0777068334', 'Sri Lanka', 'n  mm m ', '2025-02-26 03:13:12'),
(4, 'sumudu rathnayake', 'sumudu@gmail.com', '0778443714', 'Sri Lanka', 'how long is the branch in kandy open?', '2025-02-26 04:21:59');

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

DROP TABLE IF EXISTS `feedbacks`;
CREATE TABLE IF NOT EXISTS `feedbacks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `feedback` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `name`, `email`, `feedback`, `created_at`) VALUES
(3, 'njk', 'prthiba@gmail.com', 'jnj', '2025-02-25 13:13:53'),
(2, 'prathiba', 'prthiba@gmail.com', 'mmmmmmmmmmmmmm', '2025-02-24 22:17:00');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `branch` varchar(50) NOT NULL,
  `doctor_fee` decimal(10,2) NOT NULL,
  `appointment_date` date NOT NULL,
  `additional_charges` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `full_name`, `email`, `phone`, `branch`, `doctor_fee`, `appointment_date`, `additional_charges`, `total_amount`, `created_at`) VALUES
(1, 13, 'leela', 'leela@gmail.com', '112233', 'colombo', 4000.00, '0000-00-00', 3.00, 4003.00, '2025-02-25 05:46:49'),
(2, 13, 'leela', 'leela@gmail.com', '8877', 'kurunegala', 5000.00, '0000-00-00', 61.00, 5061.00, '2025-02-25 07:40:53'),
(3, 13, 'leela', 'leela@gmail.com', '8877', 'kurunegala', 5000.00, '0000-00-00', 61.00, 5061.00, '2025-02-25 07:45:59'),
(4, 13, 'leela', 'leela@gmail.com', '8877', 'kurunegala', 5000.00, '0000-00-00', 61.00, 5061.00, '2025-02-25 07:49:01'),
(5, 13, 'leela', 'leela@gmail.com', '8877', 'kurunegala', 5000.00, '0000-00-00', 61.00, 5061.00, '2025-02-25 07:49:07'),
(6, 13, 'leela', 'leela@gmail.com', '8877', 'kurunegala', 5000.00, '0000-00-00', 610.00, 5610.00, '2025-02-25 07:50:00'),
(7, 13, 'leela', 'leela@gmail.com', '8877', 'kurunegala', 5000.00, '0000-00-00', 610.00, 5610.00, '2025-02-25 07:50:43');

-- --------------------------------------------------------

--
-- Table structure for table `query`
--

DROP TABLE IF EXISTS `query`;
CREATE TABLE IF NOT EXISTS `query` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `File` varchar(255) DEFAULT NULL,
  `File_path` varchar(255) DEFAULT NULL,
  `Message` text NOT NULL,
  `Submitted_At` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
CREATE TABLE IF NOT EXISTS `reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `report_text` text NOT NULL,
  `report_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `user_id`, `report_text`, `report_date`) VALUES
(1, 1, 'not bad', '2025-02-23 09:48:56'),
(3, 13, 'asdfghl', '2025-02-25 14:31:52'),
(4, 18, 'good', '2025-02-26 06:42:05'),
(5, 18, 'danger', '2025-02-26 06:47:17');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

DROP TABLE IF EXISTS `staff`;
CREATE TABLE IF NOT EXISTS `staff` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `role` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `hired_on` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `email`, `phone`, `role`, `department`, `hired_on`) VALUES
(3, 'tharu', 'tharu@gmail.com', '07481236975', 'nurse', 'eye', '2025-02-26 06:33:13'),
(2, 'aaaaaa', 'aaaa@gmail.com', '112233', 'nurse', 'skin', '2025-02-25 04:49:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'prthiba', 'prthiba@gmail.com', '$2y$10$LQyVV3X21ZCgwsay/bV8Qe3ZaqcVkzDpZsAscULSDCres/zsq0oK2'),
(2, 'chala', 'chala@gmail.com', 'apple'),
(16, 'sathsarani', 'sathsarani@gmail.com', '$2y$10$xm/s0ei06SR5S2F1bcMoU.I.YSPZuWLona8dNKV35hniAsFeUKJPa'),
(17, 'saduni', 'saduni@gmail.com', '$2y$10$UFNuunVoKjerjh8uDHHzYe2eiAWFpIiXcqL9zf2Zk3k82ZtsDnNsC'),
(18, 'sadu', 'sadu@gmail.com', '$2y$10$vGl1apP4v1OzEI/yedMRWurQ4XK4TRE.u74Bsiv.BB3wxdM77EEyu'),
(19, 'sath', 'sath@gmail.com', '$2y$10$VN4n5nhbOqyTH18DhPTtYu.zAAlJeBuM3YTsmtg/sO2aKcWRaHwmu'),
(20, 'rocky', 'rocky@gmail.com', '$2y$10$NP9GJzojw3QsIaegkd.2QOvg380.63g.LRE..2KWXiJGW6CgTnQ8S');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
