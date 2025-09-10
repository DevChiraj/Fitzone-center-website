-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 25, 2025 at 01:09 PM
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
-- Database: `fitzone_center`
--

-- --------------------------------------------------------

--
-- Table structure for table `class_schedule`
--

DROP TABLE IF EXISTS `class_schedule`;
CREATE TABLE IF NOT EXISTS `class_schedule` (
  `Schedule_ID` int NOT NULL AUTO_INCREMENT,
  `User_ID` int DEFAULT NULL,
  `Class_Name` varchar(100) DEFAULT NULL,
  `Class_Day` varchar(20) DEFAULT NULL,
  `Start_Time` time DEFAULT NULL,
  `End_Time` time DEFAULT NULL,
  PRIMARY KEY (`Schedule_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `class_schedule`
--

INSERT INTO `class_schedule` (`Schedule_ID`, `User_ID`, `Class_Name`, `Class_Day`, `Start_Time`, `End_Time`) VALUES
(1, 7, 'Pro', 'Monday', '00:00:09', '00:00:01'),
(4, 8, 'Basic', 'Tuesday', '06:00:00', '09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `fitness_details`
--

DROP TABLE IF EXISTS `fitness_details`;
CREATE TABLE IF NOT EXISTS `fitness_details` (
  `Fitness_ID` int NOT NULL AUTO_INCREMENT,
  `User_ID` int DEFAULT NULL,
  `Height_cm` decimal(5,2) DEFAULT NULL,
  `Weight_kg` decimal(5,2) DEFAULT NULL,
  `BMI` decimal(5,2) DEFAULT NULL,
  `Goal` varchar(100) DEFAULT NULL,
  `Last_Updated` datetime DEFAULT NULL,
  PRIMARY KEY (`Fitness_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fitness_details`
--

INSERT INTO `fitness_details` (`Fitness_ID`, `User_ID`, `Height_cm`, `Weight_kg`, `BMI`, `Goal`, `Last_Updated`) VALUES
(1, 3, 150.00, 60.00, NULL, 'Weight = 70KG', '2025-04-05 22:11:03'),
(2, 3, 140.00, 65.00, 50.00, 'Weight = 80KG', '2025-04-05 22:33:17'),
(3, 3, 148.00, 56.00, 50.00, 'Weight = 80kg', '2025-04-05 22:55:31'),
(4, 3, 147.00, 69.00, 50.00, 'Weight = 80kg', '2025-04-05 22:59:17'),
(6, 7, 142.00, 62.00, 58.00, 'Weight = 70KG', '2025-04-07 10:12:52');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `User_ID` int NOT NULL AUTO_INCREMENT,
  `First_Name` varchar(50) NOT NULL,
  `Last_Name` varchar(50) NOT NULL,
  `User_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Package` varchar(50) NOT NULL,
  `Gender` varchar(50) NOT NULL,
  `Address` varchar(70) NOT NULL,
  `DOB` varchar(20) NOT NULL,
  `Trainer` varchar(50) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(50) NOT NULL,
  `Re_password` varchar(50) NOT NULL,
  PRIMARY KEY (`User_ID`),
  UNIQUE KEY `Username` (`Username`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`User_ID`, `First_Name`, `Last_Name`, `User_type`, `Package`, `Gender`, `Address`, `DOB`, `Trainer`, `Username`, `Password`, `Re_password`) VALUES
(2, 'Admin', '', 'admin', '', 'Male', 'Fitzone Center', '1990/05/23', 'ADMIN', 'admin@gmail.com', 'Admin123', 'Admin123'),
(9, 'Shane', 'Wane', 'user', 'PREMIUM', 'Male', '600/7, Flower road, Colombo 02', '1996-06-11', 'Shaqir Nawfer', 'shane@gmail.com', 'Shane123', 'Shane123'),
(4, 'Trainer', '', 'management', '', 'Male', 'Fitzone Center Manager', '1995/11/24', 'Trainer', 'trainer@gmail.com', 'Trainer123', 'Trainer123'),
(8, 'Sanuka', 'Wickramasinghe', 'user', 'PREMIUM', 'Male', '250/1, Liyanage road, Battaramulla', '1998-02-17', 'Ashok Vijaykumar', 'sanuka@gmail.com', 'Sanuka123', 'Sanuka123'),
(7, 'Namal', 'Perera', 'user', 'Pro', 'Male', '100/B,Vijaya road,Colombo 07', '2005-03-01', 'Ashok Vijaykumar', 'namal@gmail.com', 'Namal123', 'Namal123');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
