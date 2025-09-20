-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 20, 2025 at 02:15 PM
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
-- Database: `school`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `dateOfBirth` text NOT NULL,
  `gender` varchar(20) NOT NULL,
  `current_address` varchar(50) NOT NULL,
  `personal_email` varchar(50) NOT NULL,
  `emergency_contact` varchar(20) NOT NULL,
  `section` text NOT NULL,
  `class` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `name`, `dateOfBirth`, `gender`, `current_address`, `personal_email`, `emergency_contact`, `section`, `class`, `password`) VALUES
('2401503100', 'AHAISIBWE BENARD', '2003-02-14', 'MALE', 'KABALE', 'ahaisibweebenard@gmail.com', '0779330159', 'DAY', 'FORM TWO', '$2y$10$/oCsFtt9BWeRU4fON2hqmua2GIta4xoYl1f75hTxX6juKe3sqH4cy'),
('2401503101', 'TUGUMENAWE GAINS', '2001-11-02', 'MALE', 'MBARARA', 'tugumenawegains@mail.com', '0773452134', 'BOARDING', 'FORM 4', '$2y$10$xwsZFBiZbpic9Kj8GKVg7.r4gvCSvOoEEHxHjf5mhJkpa.jSlYpMK'),
('2401503102', 'KYAMPAIRE PRIVAH', '2007-02-16', 'FEMALE', 'MBARARA', 'kyampaireprivah@gmail.com', '0756346663', 'BOARDING', 'FORM TWO', '$2y$10$lcDOzAjfjvtRlnn1z8At6u8mWj7keDjVajM3R2KVkpaDZ/lLEk16S'),
('2401503105', 'IAN PRO', '1999-02-03', 'MALE', 'BWIZIBWERA', 'ian@gmail.com', '0779330159', 'BOARDING', 'FORM 6', '$2y$10$eGSUvIvNtJkoB2c4JZaw2ei96NpngBEgJcbbtmFnRzCzvIuVi64Va'),
('2401503107', 'KIMULI EDRINE', '2003-07-18', 'MALE', 'KABALE', 'kimuliedrine82@gmail.com', '0776108839', 'DAY', 'FORM ONE', '$2y$10$X0vBS6XmpVhW8j..evxZP.gF0TlTWwECVgzc1d2IqT2tgzMnf.LWu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
