-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 25, 2025 at 01:47 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `users`
--

-- --------------------------------------------------------

--
-- Table structure for table `persons`
--

DROP TABLE IF EXISTS `persons`;
CREATE TABLE IF NOT EXISTS `persons` (
  `person_id` int NOT NULL AUTO_INCREMENT,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_role` enum('Admin','Customer','Seller') NOT NULL,
  PRIMARY KEY (`person_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `persons`
--

INSERT INTO `persons` (`person_id`, `fname`, `lname`, `email`, `password`, `user_role`) VALUES
(1, 'Mayur', 'Mandaviya', 'mayur@gmail.com', '$2y$10$Vo4m3NCeeac839Gwg72ttOm7rltErfFLSBDrmxplFRhFr8WqSlhXe', 'Admin'),
(2, 'Meet', 'Gajjiwala', 'meet@gmail.com', '$2y$10$epfF37E32sk2aFearOuoA.JPnuRXcsXb8Pt4VHHHBEvRjzorMgk4S', 'Seller'),
(3, 'Mansi', 'Devganiya', 'mansi@gmail.com', '$2y$10$PSSIoA6rhf4bPJI6.AHu2..M2eApZvPRwXPWGQMKqUR2ubgAhL4Pq', 'Customer'),
(7, 'Mansi', 'Patel', 'mansipatel@gmail.com', '$2y$10$5wgUfPfziP8qrLTG73nsIej0239yyAP66x5rNHwlkf6D.mC.CEti2', 'Customer');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
