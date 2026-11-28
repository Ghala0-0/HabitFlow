-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 08:01 PM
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
-- Database: `webhabit`
--
CREATE DATABASE IF NOT EXISTS `webhabit` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `webhabit`;

-- --------------------------------------------------------

--
-- Table structure for table `habits`
--

CREATE TABLE `habits` (
  `hid` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `habit_name` varchar(255) NOT NULL,
  `habit_goal` varchar(255) DEFAULT NULL,
  `habit_category` varchar(100) DEFAULT NULL,
  `habit_status` varchar(50) DEFAULT NULL,
  `habit_frequency` varchar(50) DEFAULT NULL,
  `habit_notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `habits`
--

INSERT INTO `habits` (`hid`, `uid`, `habit_name`, `habit_goal`, `habit_category`, `habit_status`, `habit_frequency`, `habit_notes`) VALUES
(1, 1, 'Drink Water', '8 glasses daily', 'Health', 'active', 'daily', 'Track daily water intake'),
(4, 1, 'Write Journal', 'Write one entry daily', 'Mindfulness', 'active', 'daily', 'Reflect each evening');

--
-- Triggers `habits`
--
DELIMITER $$
CREATE TRIGGER `add_progress_on_habit_insert` AFTER INSERT ON `habits` FOR EACH ROW BEGIN
  INSERT INTO progress (uid, hid, progress_date, progress_status)
  VALUES (NEW.uid, NEW.hid, CURDATE(), IFNULL(NEW.habit_status, 'active'))
  ON DUPLICATE KEY UPDATE progress_status = IFNULL(NEW.habit_status, 'active');
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `add_progress_on_habit_update` AFTER UPDATE ON `habits` FOR EACH ROW BEGIN
  INSERT INTO progress (uid, hid, progress_date, progress_status)
  VALUES (NEW.uid, NEW.hid, CURDATE(), IFNULL(NEW.habit_status, 'active'))
  ON DUPLICATE KEY UPDATE progress_status = IFNULL(NEW.habit_status, 'active');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `progress`
--

CREATE TABLE `progress` (
  `pid` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `hid` int(11) NOT NULL,
  `progress_date` date NOT NULL,
  `progress_status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progress`
--

INSERT INTO `progress` (`pid`, `uid`, `hid`, `progress_date`, `progress_status`) VALUES
(1, 1, 4, '2025-11-23', 'active'),
(2, 1, 4, '2025-11-23', 'active'),
(3, 1, 4, '2025-11-24', 'Done'),
(4, 1, 1, '2025-11-24', 'Done'),
(5, 1, 1, '2025-11-24', 'Missed');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `uid` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`uid`, `username`, `email`, `password`) VALUES
(1, 'Iqra', 'iqrafatima@gmail.com', '26ebc4a2aedf4857718ffd005d0d453e539a1cf5'),
(2, 'nafeesa', 'nafeesa@gmail.com', '8b170c2df0756c4f23cbd1101326c202532ed233');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `habits`
--
ALTER TABLE `habits`
  ADD PRIMARY KEY (`hid`),
  ADD KEY `uid` (`uid`);

--
-- Indexes for table `progress`
--
ALTER TABLE `progress`
  ADD PRIMARY KEY (`pid`),
  ADD UNIQUE KEY `unique_daily_habit` (`uid`, `hid`, `progress_date`),
  ADD KEY `uid` (`uid`),
  ADD KEY `hid` (`hid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`uid`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `habits`
--
ALTER TABLE `habits`
  MODIFY `hid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `progress`
--
ALTER TABLE `progress`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `habits`
--
ALTER TABLE `habits`
  ADD CONSTRAINT `habits_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `users` (`uid`) ON DELETE CASCADE;

--
-- Constraints for table `progress`
--
ALTER TABLE `progress`
  ADD CONSTRAINT `progress_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `users` (`uid`) ON DELETE CASCADE,
  ADD CONSTRAINT `progress_ibfk_2` FOREIGN KEY (`hid`) REFERENCES `habits` (`hid`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
