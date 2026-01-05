-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2025 at 04:49 AM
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
-- Database: `lab_automations`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `quantity` int(50) NOT NULL,
  `test` varchar(50) NOT NULL,
  `textarea` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL,
  `pass` int(11) NOT NULL,
  `fail` int(11) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `Tester` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `name`, `email`, `quantity`, `test`, `textarea`, `code`, `pass`, `fail`, `status`, `Tester`) VALUES
(1, 'maria', 'khizranaz2007@gmail.com', 23, 'Pathology Test', 'jsyhwjn', '699076', 753, 248, 'Pending', 'Minhaj'),
(2, 'daniyal', 'rahatrajput786125@gmail.com', 45, 'Pathology Test', 'hucl ty ututc y', '823876', 40, 5, 'Pending', 'ibrahim'),
(3, 'Circut', 'ibrahim72@gmail.com', 1000, 'Leakage test', 'Check the product for leakage test', '146964', 943, 51, 'Rejected', 'Saad'),
(4, 'Battery Test', 'meeribrahim7272@gmail.com', 1000, 'Leakage test', 'Check for lackage in battery', '840833', 960, 40, '', 'ibrahim'),
(5, 'led', 'meeribrahim7272@gmail.com', 1000, 'Voltage testing', 'voltage testing', '923682', 0, 0, 'Pending', ''),
(6, 'user_1', 'meeribrahim7272@gmail.com', 1000, 'Leakage test', 'xt', '394031', 0, 0, 'Pending', ''),
(9, 'Battery Test', 'meeribrahim7272@gmail.com', 1000, 'Continuity Testing.', 'xert', '460889', 0, 0, 'Pending', ''),
(10, 'Battery Test', 'meerbhai676@gmail.com', 100, 'Leakage test', 'look for leakage in batteries', '406637', 0, 0, 'Pending', ''),
(11, 'Battery Test', 'itze7029@gmail.com', 100, 'Leakage test', 'efeg', '330662', 99, 1, 'complete', 'tester1'),
(12, 'LED', 'ayesha@gmail.com', 10, 'Resistance testing', 'Appointment', '969094', 0, 0, 'Pending', ''),
(13, 'Circut', 'abc@gmail.com', 980, 'Resistance testing', 'Appointment', '545576', 0, 0, 'Pending', ''),
(14, 'LED', 'uhkifvkhf@gmail.com', 10, 'Continuity Testing.', 'hfiahi', '125566', 0, 0, 'Pending', ''),
(15, 'saad', 'gsbdvgs@gmail.com', 10, 'Continuity Testing.', 'vbvbd', '548836', 0, 0, 'Pending', ''),
(16, 'Ayesha', 'ayesha@gmail.com', 10, 'Continuity Testing.', 'Apointment ', '538365', 0, 0, 'Pending', ''),
(18, 'Circut', 'mustafa@gmail.com', 980, 'Resistance testing', 'fujvhjvhj', '582086', 0, 0, 'Pending', ''),
(19, 'falana', 'ayeshasajan202455@gmail.com', 980, 'Continuity Testing.', 'Ayeshaaaaaaa', '318027', 0, 0, 'Pending', ''),
(20, 'Ayesha', 'ayeshasajan202455@gmail.com', 980, 'Continuity Testing.', 'bvkjdabHVKJBHVK', '125510', 12, 10, 'done', 'shaka'),
(21, 'Circut', 'ij749269@gmai.com', 980, 'Leakage test', 'Appointment', '653082', 0, 0, 'Pending', ''),
(22, 'Amna', 'a35122088@gmail.com', 10, 'Leakage test', 'Apoointment', '887134', 0, 0, 'Pending', ''),
(23, 'Circut', 'a35122088@gmail.com', 980, 'Continuity Testing.', 'Appointment 123iuggjn', '561437', 0, 0, 'Pending', ''),
(24, 'LED', 'a35122088@gmail.com', 10, 'Resistance testing', 'hgbvbdjm', '534656', 0, 0, 'Pending', ''),
(25, 'LED', 'ij749269@gmai.com', 10, 'Continuity Testing.', 'ibdiwvbjkdvb', '708299', 0, 0, 'Pending', ''),
(26, 'Ayesha', 'ayeshasajan202455@gmail.com', 980, 'Resistance testing', 'bfjkaesbgvkvquab', '464184', 10, 25, 'complete', ''),
(27, 'LED', 'a35122088@gmail.com', 980, 'Continuity Testing.', 'Apooincbiuscbgikguvbkigvbqevgbksqeu', '781051', 12, 31, 'In Progress', 'Saad');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'Ayesha', 'ayesha@gmail.com', 'subject', 'Message', '2025-09-13 20:01:30'),
(2, 'Ayesha', 'ayesha@gmail.com', 'subject', 'fneinvhwaeiuvhqaeigh', '2025-09-13 20:04:13');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscriptions`
--

CREATE TABLE `newsletter_subscriptions` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscription_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter_subscriptions`
--

INSERT INTO `newsletter_subscriptions` (`id`, `email`, `subscription_date`, `status`) VALUES
(1, 'ayeshasajan202455@gmail.com', '2025-09-13 05:25:36', 'active'),
(2, 'abc@gmail.com', '2025-09-13 05:29:03', 'active'),
(3, 'mustafa@gmail.com', '2025-09-13 05:34:52', 'active'),
(7, '13686@897gnail.cunojolhj', '2025-09-13 05:40:59', 'active'),
(8, 'abcs@gmail.com', '2025-09-13 05:46:21', 'active'),
(9, '13686@897gnail.cun', '2025-09-13 05:52:56', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `testers`
--

CREATE TABLE `testers` (
  `T_ID` int(11) NOT NULL,
  `T_name` varchar(50) DEFAULT NULL,
  `T_email` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testers`
--

INSERT INTO `testers` (`T_ID`, `T_name`, `T_email`) VALUES
(1, 'ibrahim', 'ibrahim72@gmail.com'),
(6, 'Saad', 'saad@gmail.com'),
(7, 'Minhaj', 'minhaj@gmail.com'),
(11, '', ''),
(12, '', ''),
(13, '', ''),
(14, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `testes`
--

CREATE TABLE `testes` (
  `Test_ID` int(11) NOT NULL,
  `Product_name` varchar(50) DEFAULT NULL,
  `Client_Email` varchar(50) DEFAULT NULL,
  `Product_quantity` varchar(12) DEFAULT NULL,
  `Test_type` varchar(50) DEFAULT NULL,
  `Test_desc` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testes`
--

INSERT INTO `testes` (`Test_ID`, `Product_name`, `Client_Email`, `Product_quantity`, `Test_type`, `Test_desc`) VALUES
(2147483647, 'Short Circuit Project', 'client@example.com', '5', 'Short Testing', 'Testing the short circuit project to ensure proper functionality and safety during short circuit conditions.');

-- --------------------------------------------------------

--
-- Table structure for table `test_cat`
--

CREATE TABLE `test_cat` (
  `t_id` int(11) NOT NULL,
  `t_name` varchar(50) NOT NULL,
  `t_desc` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_cat`
--

INSERT INTO `test_cat` (`t_id`, `t_name`, `t_desc`) VALUES
(1, 'Voltage testing', 'Measures the electrical potential difference betwe'),
(2, 'Resistance testing', 'Resistance testing is a method to measure the oppo'),
(3, 'Continuity Testing.', 'Continuity testing. This type of testing is used '),
(4, 'Leakage test', 'Leakage Current Test: Inspects whether leakage');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `quantity` int(50) NOT NULL,
  `textarea` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `quantity`, `textarea`) VALUES
(1, 'test', 'mari@gmail.com', 49, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `U_ID` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pass` varchar(500) DEFAULT NULL,
  `Status` enum('Admin','Tester','User') DEFAULT 'User'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`U_ID`, `username`, `email`, `pass`, `Status`) VALUES
(17, 'Ayesha', 'ayesha@gmail.com', '$2y$10$278NF.x1P4NvJbpnAPHyseYF9i6tfQlUYjrAZzUtDIoX.xq.hlgFK', 'User'),
(19, 'Ayesha', 'ayeshasajan202455@gmail.com', '$2y$10$hYOzY7mEqD6UQlRkgE1Z0eqSu/HwJ9eqZN2UOsDmWKWf.mByK8YlG', 'User'),
(22, 'Admin', 'admin@gmail.com', '$2y$10$C/Xl0UdESf6F9bpbjkfc1Oi9/zzWbTIsSjY2JkDtABafhHNfxjjrW', 'Admin'),
(23, 'Tester', 'tester@gmail.com', '$2y$10$aPP22WMIconz3SavdrFj3uzoitAb42XjtyWQeQwck0fET4hAjsr02', 'Tester'),
(25, 'Testing', 'a35122088@gmail.com', '$2y$10$chlE4MANBHTyNwlZ9lF1w.AQ8PWtoptuTkqHLCj61Y/ZIDdERMPnS', 'User'),
(26, 'Iqra', 'ij749269@gmai.com', '$2y$10$kS5vZWQG6Cgl5s2YzIxW3OufJbJD77pDNRT13G86oiFaXt6.kgTSW', 'User');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscriptions`
--
ALTER TABLE `newsletter_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `testers`
--
ALTER TABLE `testers`
  ADD PRIMARY KEY (`T_ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`U_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `newsletter_subscriptions`
--
ALTER TABLE `newsletter_subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `testers`
--
ALTER TABLE `testers`
  MODIFY `T_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `U_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
