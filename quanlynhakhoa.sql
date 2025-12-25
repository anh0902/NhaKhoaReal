-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 24, 2025 at 02:14 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quanlynhakhoa`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

DROP TABLE IF EXISTS `appointment`;
CREATE TABLE IF NOT EXISTS `appointment` (
  `appointment_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `fullname` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `noted` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT 'scheduled',
  PRIMARY KEY (`appointment_id`),
  KEY `fk_appointment_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appointment_id`, `user_id`, `fullname`, `contact_number`, `date`, `time`, `noted`, `status`) VALUES
(1, 10, 'Duc Anh', '0941653738', '2025-12-30', '19:34:00', NULL, 'confirmed'),
(4, 10, 'Duc Anh', '0941653738', '2025-12-29', '13:00:00', NULL, 'scheduled'),
(6, 10, 'Anh', '0941653738', '2025-12-26', '00:00:01', NULL, 'scheduled'),
(7, 42, 'Anh', '0941653738', '2025-12-25', '00:00:01', NULL, 'scheduled');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_detail`
--

DROP TABLE IF EXISTS `appointment_detail`;
CREATE TABLE IF NOT EXISTS `appointment_detail` (
  `appointment_detail_id` int NOT NULL AUTO_INCREMENT,
  `service_id` int NOT NULL,
  `appointment_id` int NOT NULL,
  PRIMARY KEY (`appointment_detail_id`),
  KEY `fk_apdetail_appointment` (`appointment_id`),
  KEY `fk_apdetail_service` (`service_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointment_detail`
--

INSERT INTO `appointment_detail` (`appointment_detail_id`, `service_id`, `appointment_id`) VALUES
(1, 8, 1),
(4, 10, 4),
(6, 1, 6),
(7, 1, 7);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
CREATE TABLE IF NOT EXISTS `customer` (
  `customer_id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `createdAt` datetime DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`customer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `fullname`, `date_of_birth`, `gender`, `contact_number`, `address`, `createdAt`, `is_active`) VALUES
(3, 'anh le', NULL, NULL, '0941653738', NULL, '2025-12-24 16:30:09', 1),
(4, 'le ngoc', NULL, NULL, '5124534124', NULL, '2025-12-24 20:52:46', 1);

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

DROP TABLE IF EXISTS `history`;
CREATE TABLE IF NOT EXISTS `history` (
  `history_id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `noted` text COLLATE utf8mb4_unicode_ci,
  `createdAt` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`history_id`),
  KEY `fk_history_customer` (`customer_id`),
  KEY `fk_history_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history_detail`
--

DROP TABLE IF EXISTS `history_detail`;
CREATE TABLE IF NOT EXISTS `history_detail` (
  `history_detail_id` int NOT NULL AUTO_INCREMENT,
  `service_id` int NOT NULL,
  `history_id` int NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int NOT NULL,
  PRIMARY KEY (`history_detail_id`),
  KEY `fk_historydetail_history` (`history_id`),
  KEY `fk_historydetail_service` (`service_id`)
) ;

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

DROP TABLE IF EXISTS `invoice`;
CREATE TABLE IF NOT EXISTS `invoice` (
  `invoice_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `history_id` int DEFAULT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `method_payment` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT 'unpaid',
  `createAt` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`invoice_id`),
  KEY `fk_invoice_history` (`history_id`),
  KEY `fk_invoice_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`invoice_id`, `user_id`, `history_id`, `total_price`, `method_payment`, `status`, `createAt`) VALUES
(1, 10, NULL, 800000.00, 'cash', 'paid', '2025-12-24 14:28:55'),
(2, 10, NULL, 15000000.00, 'cash', 'unpaid', '2025-12-24 17:24:55'),
(3, 10, NULL, 200000.00, 'cash', 'unpaid', '2025-12-24 20:50:37'),
(4, 42, NULL, 200000.00, 'cash', 'unpaid', '2025-12-24 20:53:35');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `name`, `description`) VALUES
(1, 'admin', 'Quản trị viên hệ thống'),
(2, 'khachhang', 'Khách hàng'),
(3, 'Bác sĩ', 'Bác sĩ nha khoa khám và điều trị');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

DROP TABLE IF EXISTS `schedule`;
CREATE TABLE IF NOT EXISTS `schedule` (
  `schedule_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `schedule_time_id` int NOT NULL,
  `date` date NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT 'available',
  `createdAt` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`schedule_id`),
  KEY `fk_schedule_time` (`schedule_time_id`),
  KEY `fk_schedule_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=233 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`schedule_id`, `user_id`, `schedule_time_id`, `date`, `status`, `createdAt`) VALUES
(223, 37, 1, '2025-12-29', 'available', '2025-12-24 19:29:33'),
(224, 37, 2, '2025-12-29', 'available', '2025-12-24 19:37:21'),
(225, 37, 3, '2025-12-29', 'available', '2025-12-24 19:37:21'),
(226, 37, 4, '2025-12-29', 'available', '2025-12-24 19:37:21'),
(227, 38, 5, '2025-12-29', 'available', '2025-12-24 19:37:30'),
(228, 38, 6, '2025-12-29', 'available', '2025-12-24 19:37:30'),
(229, 41, 11, '2025-12-29', 'available', '2025-12-24 19:37:38'),
(230, 41, 12, '2025-12-29', 'available', '2025-12-24 19:37:38'),
(231, 40, 1, '2025-12-25', 'booked', '2025-12-24 19:46:54'),
(232, 40, 2, '2025-12-25', 'available', '2025-12-24 19:46:54');

-- --------------------------------------------------------

--
-- Table structure for table `schedule_time`
--

DROP TABLE IF EXISTS `schedule_time`;
CREATE TABLE IF NOT EXISTS `schedule_time` (
  `schedule_time_id` int NOT NULL AUTO_INCREMENT,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  PRIMARY KEY (`schedule_time_id`)
) ;

--
-- Dumping data for table `schedule_time`
--

INSERT INTO `schedule_time` (`schedule_time_id`, `start_time`, `end_time`) VALUES
(1, '08:00:00', '08:30:00'),
(2, '08:30:00', '09:00:00'),
(3, '09:00:00', '09:30:00'),
(4, '09:30:00', '10:00:00'),
(5, '10:00:00', '10:30:00'),
(6, '10:30:00', '11:00:00'),
(7, '13:00:00', '13:30:00'),
(8, '13:30:00', '14:00:00'),
(9, '14:00:00', '14:30:00'),
(10, '14:30:00', '15:00:00'),
(11, '15:00:00', '15:30:00'),
(12, '15:30:00', '16:00:00'),
(13, '16:00:00', '16:30:00'),
(14, '16:30:00', '17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

DROP TABLE IF EXISTS `service`;
CREATE TABLE IF NOT EXISTS `service` (
  `service_id` int NOT NULL AUTO_INCREMENT,
  `category_id` int DEFAULT NULL,
  `image` text COLLATE utf8mb4_unicode_ci,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `min_price` decimal(12,2) DEFAULT NULL,
  `max_price` decimal(12,2) DEFAULT NULL,
  `unit` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`service_id`),
  KEY `fk_service_category` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`service_id`, `category_id`, `image`, `name`, `description`, `min_price`, `max_price`, `unit`, `status`) VALUES
(1, NULL, NULL, 'Khám răng tổng quát', NULL, 200000.00, NULL, NULL, 1),
(2, NULL, NULL, 'Tẩy trắng răng', NULL, 1500000.00, NULL, NULL, 1),
(3, NULL, NULL, 'Trám răng', NULL, 300000.00, NULL, NULL, 1),
(4, NULL, NULL, 'Nhổ răng', NULL, 500000.00, NULL, NULL, 1),
(5, NULL, NULL, 'Niềng răng mắc cài kim loại', NULL, 25000000.00, NULL, NULL, 1),
(6, NULL, NULL, 'Niềng răng mắc cài sứ', NULL, 35000000.00, NULL, NULL, 1),
(7, NULL, NULL, 'Cạo vôi răng', NULL, 150000.00, NULL, NULL, 1),
(8, NULL, NULL, 'Chữa tủy', NULL, 800000.00, NULL, NULL, 1),
(9, NULL, NULL, 'Làm mão răng sứ', NULL, 2500000.00, NULL, NULL, 1),
(10, NULL, NULL, 'Cấy ghép implant', NULL, 15000000.00, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `avatar` text COLLATE utf8mb4_unicode_ci,
  `fullname` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` int DEFAULT NULL,
  `customer_id` int DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uk_users_email` (`email`),
  KEY `fk_users_customer` (`customer_id`),
  KEY `fk_users_role` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `avatar`, `fullname`, `date_of_birth`, `gender`, `description`, `email`, `contact_number`, `password`, `role_id`, `customer_id`) VALUES
(4, NULL, 'Nguyen Van A', '1990-01-01', 'Nam', 'Người dùng thử nghiệm', 'user@example.com', '0123456789', '123456', 2, NULL),
(6, NULL, 'Admin System', '1990-01-01', 'Nam', 'Tài khoản quản trị hệ thống', 'admin@example.com', '0123456789', '123456', 1, NULL),
(10, NULL, 'Kien Giang', NULL, NULL, NULL, 'qwersadas@gmail.com', '0836600045', '123456', 2, NULL),
(32, NULL, 'anh le', NULL, NULL, NULL, 'adasdasdmin@example.com', '0941653738', '123456', 2, NULL),
(36, NULL, 'anh le', NULL, NULL, NULL, 'admddddin@example.com', '0941653738', '123456', 2, NULL),
(37, NULL, 'BS. Nguyễn Văn A', '1985-03-12', 'Nam', 'Bác sĩ nha khoa tổng quát', 'bsa@nha.com', '0901111111', '123456', 3, NULL),
(38, NULL, 'BS. Trần Thị B', '1988-07-25', 'Nữ', 'Bác sĩ chỉnh nha', 'bsb@nha.com', '0902222222', '123456', 3, NULL),
(39, NULL, 'BS. Lê Văn C', '1990-01-18', 'Nam', 'Bác sĩ răng hàm mặt', 'bsc@nha.com', '0903333333', '123456', 3, NULL),
(40, NULL, 'BS. Phạm Thị D', '1987-10-05', 'Nữ', 'Bác sĩ phục hình răng', 'bsd@nha.com', '0904444444', '123456', 3, NULL),
(41, NULL, 'BS. Hoàng Văn E', '1983-05-30', 'Nam', 'Bác sĩ cấy ghép Implant', 'bse@nha.com', '0905555555', '123456', 3, NULL),
(42, NULL, 'le ngoc', NULL, NULL, NULL, 'khach2@example.com', '5124534124', '123456', 2, NULL);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `fk_appointment_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `appointment_detail`
--
ALTER TABLE `appointment_detail`
  ADD CONSTRAINT `fk_apdetail_appointment` FOREIGN KEY (`appointment_id`) REFERENCES `appointment` (`appointment_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_apdetail_service` FOREIGN KEY (`service_id`) REFERENCES `service` (`service_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `history`
--
ALTER TABLE `history`
  ADD CONSTRAINT `fk_history_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_history_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `history_detail`
--
ALTER TABLE `history_detail`
  ADD CONSTRAINT `fk_historydetail_history` FOREIGN KEY (`history_id`) REFERENCES `history` (`history_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_historydetail_service` FOREIGN KEY (`service_id`) REFERENCES `service` (`service_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `invoice`
--
ALTER TABLE `invoice`
  ADD CONSTRAINT `fk_invoice_history` FOREIGN KEY (`history_id`) REFERENCES `history` (`history_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_invoice_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `fk_schedule_time` FOREIGN KEY (`schedule_time_id`) REFERENCES `schedule_time` (`schedule_time_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_schedule_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `fk_service_category` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
