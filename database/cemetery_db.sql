-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 12, 2026 at 04:51 PM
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
-- Database: `cemetery_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `burial_spaces`
--

DROP TABLE IF EXISTS `burial_spaces`;
CREATE TABLE `burial_spaces` (
  `space_id` int(11) NOT NULL,
  `space_type` enum('lot','niche') NOT NULL,
  `space_code` varchar(50) NOT NULL,
  `building` varchar(100) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('available','reserved','occupied') NOT NULL DEFAULT 'available',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `burial_spaces`
--

INSERT INTO `burial_spaces` (`space_id`, `space_type`, `space_code`, `building`, `price`, `status`, `notes`, `created_at`) VALUES
(1, 'lot', 'LOT-A1-001', 'A', 50000.00, 'occupied', NULL, '2026-03-11 14:46:15'),
(2, 'lot', 'LOT-A1-002', 'A', 50000.00, 'available', NULL, '2026-03-11 14:46:15'),
(3, 'lot', 'LOT-A1-003', 'A', 50000.00, 'available', NULL, '2026-03-11 14:46:15'),
(4, 'lot', 'LOT-A1-004', 'A', 50000.00, 'available', NULL, '2026-03-11 14:46:15'),
(5, 'lot', 'LOT-A1-005', 'A', 50000.00, 'available', NULL, '2026-03-11 14:46:15'),
(6, 'lot', 'LOT-A1-006', 'A', 50000.00, 'available', NULL, '2026-03-11 14:46:15'),
(7, 'lot', 'LOT-A2-001', 'A', 50000.00, 'available', NULL, '2026-03-11 14:46:15'),
(8, 'lot', 'LOT-A2-002', 'A', 50000.00, 'available', NULL, '2026-03-11 14:46:15'),
(9, 'lot', 'LOT-A2-003', 'A', 50000.00, 'available', NULL, '2026-03-11 14:46:15'),
(10, 'lot', 'LOT-A2-004', 'A', 50000.00, 'available', NULL, '2026-03-11 14:46:15'),
(11, 'lot', 'LOT-A2-005', 'A', 50000.00, 'available', NULL, '2026-03-11 14:46:15'),
(12, 'lot', 'LOT-A2-006', 'A', 50000.00, 'occupied', NULL, '2026-03-11 14:46:15'),
(13, 'lot', 'LOT-B1-001', 'B', 60000.00, 'available', NULL, '2026-03-11 14:46:15'),
(14, 'lot', 'LOT-B1-002', 'B', 60000.00, 'available', NULL, '2026-03-11 14:46:15'),
(15, 'lot', 'LOT-B1-003', 'B', 60000.00, 'occupied', NULL, '2026-03-11 14:46:15'),
(16, 'lot', 'LOT-B1-004', 'B', 60000.00, 'available', NULL, '2026-03-11 14:46:15'),
(17, 'lot', 'LOT-B1-005', 'B', 60000.00, 'available', NULL, '2026-03-11 14:46:15'),
(18, 'lot', 'LOT-B1-006', 'B', 60000.00, 'available', NULL, '2026-03-11 14:46:15'),
(19, 'lot', 'LOT-B2-001', 'B', 60000.00, 'available', NULL, '2026-03-11 14:46:15'),
(20, 'lot', 'LOT-B2-002', 'B', 60000.00, 'available', NULL, '2026-03-11 14:46:15'),
(21, 'lot', 'LOT-B2-003', 'B', 60000.00, 'available', NULL, '2026-03-11 14:46:15'),
(22, 'lot', 'LOT-B2-004', 'B', 60000.00, 'available', NULL, '2026-03-11 14:46:15'),
(23, 'lot', 'LOT-B2-005', 'B', 60000.00, 'available', NULL, '2026-03-11 14:46:15'),
(24, 'lot', 'LOT-B2-006', 'B', 60000.00, 'occupied', '', '2026-03-11 14:46:15'),
(32, 'niche', 'NCH-A1-001', 'Building A', 25000.00, 'available', '', '2026-03-11 14:46:43'),
(33, 'niche', 'NCH-A1-002', 'Building A', 25000.00, 'available', NULL, '2026-03-11 14:46:43'),
(34, 'niche', 'NCH-A1-003', 'Building A', 25000.00, 'available', NULL, '2026-03-11 14:46:43'),
(35, 'niche', 'NCH-A1-004', 'Building A', 25000.00, 'available', NULL, '2026-03-11 14:46:43'),
(36, 'niche', 'NCH-A1-005', 'Building A', 25000.00, 'available', NULL, '2026-03-11 14:46:43'),
(37, 'niche', 'NCH-A2-001', 'Building A', 27000.00, 'available', NULL, '2026-03-11 14:46:43'),
(38, 'niche', 'NCH-A2-002', 'Building A', 27000.00, 'occupied', '', '2026-03-11 14:46:43'),
(39, 'niche', 'NCH-A2-003', 'Building A', 27000.00, 'available', NULL, '2026-03-11 14:46:43'),
(40, 'niche', 'NCH-A2-004', 'Building A', 27000.00, 'available', NULL, '2026-03-11 14:46:43'),
(41, 'niche', 'NCH-A2-005', 'Building A', 27000.00, 'available', NULL, '2026-03-11 14:46:43'),
(42, 'niche', 'NCH-A3-001', 'Building A', 29000.00, 'available', NULL, '2026-03-11 14:46:43'),
(43, 'niche', 'NCH-A3-002', 'Building A', 29000.00, 'available', NULL, '2026-03-11 14:46:43'),
(44, 'niche', 'NCH-A3-003', 'Building A', 29000.00, 'available', NULL, '2026-03-11 14:46:43'),
(45, 'niche', 'NCH-A3-004', 'Building A', 29000.00, 'occupied', '', '2026-03-11 14:46:43'),
(46, 'niche', 'NCH-A3-005', 'Building A', 29000.00, 'available', NULL, '2026-03-11 14:46:43'),
(47, 'niche', 'NCH-A4-001', 'Building A', 31000.00, 'available', NULL, '2026-03-11 14:46:43'),
(48, 'niche', 'NCH-A4-002', 'Building A', 31000.00, 'available', NULL, '2026-03-11 14:46:43'),
(49, 'niche', 'NCH-A4-003', 'Building A', 31000.00, 'occupied', '', '2026-03-11 14:46:43'),
(50, 'niche', 'NCH-A4-004', 'Building A', 31000.00, 'available', NULL, '2026-03-11 14:46:43'),
(51, 'niche', 'NCH-A4-005', 'Building A', 31000.00, 'available', NULL, '2026-03-11 14:46:43'),
(52, 'niche', 'NCH-A5-001', 'Building A', 33000.00, 'occupied', '', '2026-03-11 14:46:43'),
(53, 'niche', 'NCH-A5-002', 'Building A', 33000.00, 'available', NULL, '2026-03-11 14:46:43'),
(54, 'niche', 'NCH-A5-003', 'Building A', 33000.00, 'available', NULL, '2026-03-11 14:46:43'),
(55, 'niche', 'NCH-A5-004', 'Building A', 33000.00, 'available', NULL, '2026-03-11 14:46:43'),
(56, 'niche', 'NCH-A5-005', 'Building A', 33000.00, 'available', NULL, '2026-03-11 14:46:43');

-- --------------------------------------------------------

--
-- Table structure for table `deceased`
--

DROP TABLE IF EXISTS `deceased`;
CREATE TABLE `deceased` (
  `deceased_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `date_of_death` date DEFAULT NULL,
  `date_of_interment` date DEFAULT NULL,
  `burial_type` enum('lot','niche') NOT NULL,
  `space_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deceased`
--

INSERT INTO `deceased` (`deceased_id`, `first_name`, `last_name`, `middle_name`, `date_of_birth`, `date_of_death`, `date_of_interment`, `burial_type`, `space_id`, `customer_id`, `notes`, `created_at`) VALUES
(43, 'Juan', 'Santos', 'Reyes', '1945-03-12', '2023-06-15', '2023-06-18', 'lot', 12, 1, 'Beloved father and grandfather', '2026-03-11 14:58:48'),
(44, 'Remedios', 'Santos', 'Flores', '1948-09-04', '2024-01-22', '2024-01-25', 'lot', 12, 1, 'Loving wife of Juan Santos', '2026-03-11 14:58:48'),
(45, 'Roberto', 'Garcia', 'Mendoza', '1938-01-09', '2024-02-20', '2024-02-23', 'lot', 15, 1, 'Veteran and community leader', '2026-03-11 14:58:48'),
(46, 'Perla', 'Garcia', 'Santiago', '1940-06-17', '2021-08-11', '2021-08-14', 'lot', 15, 1, 'Devoted wife of Roberto Garcia', '2026-03-11 14:58:48'),
(47, 'Maria', 'Dela Cruz', 'Gomez', '1952-07-22', '2022-11-03', '2022-11-06', 'lot', 24, 1, 'Loving mother of three', '2026-03-11 14:58:48'),
(48, 'Eduardo', 'Dela Cruz', 'Reyes', '1950-04-30', '2020-03-15', '2020-03-18', 'lot', 24, 1, 'Beloved husband of Maria Dela Cruz', '2026-03-11 14:58:48'),
(49, 'Lourdes', 'Reyes', 'Cruz', '1960-05-18', '2023-09-10', '2023-09-13', 'niche', 38, 1, 'Devoted wife and mother', '2026-03-11 14:58:48'),
(50, 'Antonio', 'Reyes', 'Bautista', '1958-02-25', '2022-05-07', '2022-05-10', 'niche', 38, 1, 'Loving father', '2026-03-11 14:58:48'),
(51, 'Carmen', 'Reyes', 'Villanueva', '1935-11-12', '2019-07-21', '2019-07-24', 'niche', 38, 1, 'Grandmother, fondly remembered', '2026-03-11 14:58:48'),
(52, 'Andres', 'Reyes', 'Castillo', '1930-08-03', '2017-12-05', '2017-12-08', 'niche', 38, 1, 'Grandfather, rest in peace', '2026-03-11 14:58:48'),
(53, 'Sofia', 'Reyes', 'Magno', '1985-03-29', '2021-10-14', '2021-10-17', 'niche', 38, 1, 'Taken too soon, forever in our hearts', '2026-03-11 14:58:48'),
(54, 'Carlos', 'Mendoza', 'Torres', '1955-11-30', '2021-04-25', '2021-04-28', 'niche', 49, 1, 'Cherished by family and friends', '2026-03-11 14:58:48'),
(55, 'Rosario', 'Mendoza', 'Aquino', '1957-06-14', '2023-01-19', '2023-01-22', 'niche', 49, 1, 'Beloved mother and grandmother', '2026-03-11 14:58:48'),
(56, 'Felix', 'Mendoza', 'Ramos', '1928-09-08', '2015-03-30', '2015-04-02', 'niche', 49, 1, 'Patriarch of the Mendoza family', '2026-03-11 14:58:48'),
(57, 'Gloria', 'Mendoza', 'Pascual', '1932-12-25', '2018-06-11', '2018-06-14', 'niche', 49, 1, 'Matriarch, loved by all', '2026-03-11 14:58:48'),
(58, 'Miguel', 'Mendoza', 'Cruz', '1980-07-17', '2020-09-03', '2020-09-06', 'niche', 49, 1, 'Remembered with love', '2026-03-11 14:58:48'),
(59, 'Elena', 'Villanueva', 'Bautista', '1948-08-14', '2024-01-07', '2024-01-10', 'niche', 52, 1, 'Kind soul, forever remembered', '2026-03-11 14:58:48'),
(61, 'Teresita', 'Villanueva', 'Lopez', '1925-01-15', '2013-11-18', '2013-11-21', 'niche', 52, 1, 'Lola, always in our prayers', '2026-03-11 14:58:48'),
(62, 'Rodrigo', 'Villanueva', 'Salazar', '1922-05-10', '2010-08-25', '2010-08-28', 'niche', 52, 1, 'Lolo, a man of great wisdom', '2026-03-11 14:58:48'),
(63, 'Patricia', 'Villanueva', 'Reyes', '1975-10-31', '2019-02-14', '2019-02-17', 'niche', 52, 1, 'Dearly missed by her children', '2026-03-11 14:58:48'),
(64, 'May', 'Talino', 'Cruz', '1987-01-05', '2025-10-19', '2025-10-25', 'niche', 45, 1, 'Loving Wife', '2026-03-11 15:11:24'),
(67, 'Cheery', 'Pie', '', '2021-02-02', '2026-03-08', '2026-03-01', 'lot', 1, 3, '', '2026-03-12 15:50:15');

-- --------------------------------------------------------

--
-- Table structure for table `lots`
--

DROP TABLE IF EXISTS `lots`;
CREATE TABLE `lots` (
  `lot_id` int(11) NOT NULL,
  `space_id` int(11) NOT NULL,
  `lot_code` varchar(50) NOT NULL,
  `block` varchar(50) DEFAULT NULL,
  `lot_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lots`
--

INSERT INTO `lots` (`lot_id`, `space_id`, `lot_code`, `block`, `lot_number`, `created_at`) VALUES
(1, 1, 'LOT-A1-001', '1', '001', '2026-03-11 14:46:15'),
(2, 2, 'LOT-A1-002', '1', '002', '2026-03-11 14:46:15'),
(3, 3, 'LOT-A1-003', '1', '003', '2026-03-11 14:46:15'),
(4, 4, 'LOT-A1-004', '1', '004', '2026-03-11 14:46:15'),
(5, 5, 'LOT-A1-005', '1', '005', '2026-03-11 14:46:15'),
(6, 6, 'LOT-A1-006', '1', '006', '2026-03-11 14:46:15'),
(7, 7, 'LOT-A2-001', '2', '001', '2026-03-11 14:46:15'),
(8, 8, 'LOT-A2-002', '2', '002', '2026-03-11 14:46:15'),
(9, 9, 'LOT-A2-003', '2', '003', '2026-03-11 14:46:15'),
(10, 10, 'LOT-A2-004', '2', '004', '2026-03-11 14:46:15'),
(11, 11, 'LOT-A2-005', '2', '005', '2026-03-11 14:46:15'),
(12, 12, 'LOT-A2-006', '2', '006', '2026-03-11 14:46:15'),
(13, 13, 'LOT-B1-001', '1', '001', '2026-03-11 14:46:15'),
(14, 14, 'LOT-B1-002', '1', '002', '2026-03-11 14:46:15'),
(15, 15, 'LOT-B1-003', '1', '003', '2026-03-11 14:46:15'),
(16, 16, 'LOT-B1-004', '1', '004', '2026-03-11 14:46:15'),
(17, 17, 'LOT-B1-005', '1', '005', '2026-03-11 14:46:15'),
(18, 18, 'LOT-B1-006', '1', '006', '2026-03-11 14:46:15'),
(19, 19, 'LOT-B2-001', '2', '001', '2026-03-11 14:46:15'),
(20, 20, 'LOT-B2-002', '2', '002', '2026-03-11 14:46:15'),
(21, 21, 'LOT-B2-003', '2', '003', '2026-03-11 14:46:15'),
(22, 22, 'LOT-B2-004', '2', '004', '2026-03-11 14:46:15'),
(23, 23, 'LOT-B2-005', '2', '005', '2026-03-11 14:46:15'),
(24, 24, 'LOT-B2-006', '2', '006', '2026-03-11 14:46:15');

-- --------------------------------------------------------

--
-- Table structure for table `niches`
--

DROP TABLE IF EXISTS `niches`;
CREATE TABLE `niches` (
  `niche_id` int(11) NOT NULL,
  `space_id` int(11) NOT NULL,
  `niche_code` varchar(50) NOT NULL,
  `level` varchar(50) DEFAULT NULL,
  `niche_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `niches`
--

INSERT INTO `niches` (`niche_id`, `space_id`, `niche_code`, `level`, `niche_number`, `created_at`) VALUES
(1, 32, 'NCH-A1-001', '1', '001', '2026-03-11 14:46:43'),
(2, 33, 'NCH-A1-002', '1', '002', '2026-03-11 14:46:43'),
(3, 34, 'NCH-A1-003', '1', '003', '2026-03-11 14:46:43'),
(4, 35, 'NCH-A1-004', '1', '004', '2026-03-11 14:46:43'),
(5, 36, 'NCH-A1-005', '1', '005', '2026-03-11 14:46:43'),
(6, 37, 'NCH-A2-001', '2', '001', '2026-03-11 14:46:43'),
(7, 38, 'NCH-A2-002', '2', '002', '2026-03-11 14:46:43'),
(8, 39, 'NCH-A2-003', '2', '003', '2026-03-11 14:46:43'),
(9, 40, 'NCH-A2-004', '2', '004', '2026-03-11 14:46:43'),
(10, 41, 'NCH-A2-005', '2', '005', '2026-03-11 14:46:43'),
(11, 42, 'NCH-A3-001', '3', '001', '2026-03-11 14:46:43'),
(12, 43, 'NCH-A3-002', '3', '002', '2026-03-11 14:46:43'),
(13, 44, 'NCH-A3-003', '3', '003', '2026-03-11 14:46:43'),
(14, 45, 'NCH-A3-004', '3', '004', '2026-03-11 14:46:43'),
(15, 46, 'NCH-A3-005', '3', '005', '2026-03-11 14:46:43'),
(16, 47, 'NCH-A4-001', '4', '001', '2026-03-11 14:46:43'),
(17, 48, 'NCH-A4-002', '4', '002', '2026-03-11 14:46:43'),
(18, 49, 'NCH-A4-003', '4', '003', '2026-03-11 14:46:43'),
(19, 50, 'NCH-A4-004', '4', '004', '2026-03-11 14:46:43'),
(20, 51, 'NCH-A4-005', '4', '005', '2026-03-11 14:46:43'),
(21, 52, 'NCH-A5-001', '5', '001', '2026-03-11 14:46:43'),
(22, 53, 'NCH-A5-002', '5', '002', '2026-03-11 14:46:43'),
(23, 54, 'NCH-A5-003', '5', '003', '2026-03-11 14:46:43'),
(24, 55, 'NCH-A5-004', '5', '004', '2026-03-11 14:46:43'),
(25, 56, 'NCH-A5-005', '5', '005', '2026-03-11 14:46:43');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `transc_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` enum('cash','gcash','bank_transfer','check') NOT NULL,
  `gcash_ref` varchar(100) DEFAULT NULL,
  `payment_date` date NOT NULL,
  `received_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `transc_id`, `amount`, `payment_method`, `gcash_ref`, `payment_date`, `received_by`, `created_at`) VALUES
(1, 1, 50000.00, 'cash', NULL, '2026-03-12', 1, '2026-03-12 03:09:09'),
(2, 2, 10000.00, 'cash', NULL, '2026-03-12', 1, '2026-03-12 10:24:48');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE `transactions` (
  `transc_id` int(11) NOT NULL,
  `bxn_code` varchar(100) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `burial_type` enum('lot','niche') NOT NULL,
  `space_id` int(11) NOT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `amount_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(12,2) GENERATED ALWAYS AS (`total_amount` - `amount_paid`) STORED,
  `payment_status` enum('pending','partial','paid','cancelled') NOT NULL DEFAULT 'pending',
  `processed_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transc_id`, `bxn_code`, `customer_id`, `burial_type`, `space_id`, `total_amount`, `amount_paid`, `payment_status`, `processed_by`, `created_at`) VALUES
(1, 'HMP-20260312-388B4', 3, 'lot', 1, 50000.00, 50000.00, 'paid', 3, '2026-03-12 03:08:35'),
(2, 'TXN-2026-0312', 3, 'lot', 1, 50000.00, 10000.00, 'partial', 1, '2026-03-12 10:22:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','customer') NOT NULL DEFAULT 'customer',
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `username`, `email`, `password`, `role`, `phone`, `created_at`) VALUES
(1, 'Cemetery Admin', 'admin', 'admin@cemetery.com', '$2y$10$5f1ZDny8lwXMMB5I29mPt.Xga0Na6ePbmYAo0yH3ZpX8Be9ei3Mq2', 'admin', '09001111111', '2026-03-02 11:28:08'),
(2, 'Juan Dela Cruz', 'staff01', 'staff@cemetery.com', '$2y$10$IL3E8usT5CJn2ZvAZaaJMuObbkmy3qfwEvXaLW7u5hBnwspkj44hy', 'staff', '09002222222', '2026-03-02 11:28:08'),
(3, 'JERALD WYNE PACON', 'pacon', 'j.pacon.556452@umindanao.edu.ph', '$2y$10$OIJXrCkJFEeoucd/HimCqOyU8GC.EcV4MRcr/HjybxLVUW5TmOCEK', 'customer', '09922565851', '2026-03-07 06:55:46'),
(4, 'Lisa Manoban', 'lilisa', 'lisa@gmail.com', '$2y$10$a8YabnZ0haYxc7wP5orZ8.2jNuzE/Qss4O0VicCX3ZEJNYrc.AyPq', 'customer', '09254687951', '2026-03-12 11:15:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `burial_spaces`
--
ALTER TABLE `burial_spaces`
  ADD PRIMARY KEY (`space_id`),
  ADD UNIQUE KEY `space_code` (`space_code`),
  ADD KEY `idx_burial_spaces_type` (`space_type`,`status`);

--
-- Indexes for table `deceased`
--
ALTER TABLE `deceased`
  ADD PRIMARY KEY (`deceased_id`),
  ADD KEY `idx_deceased_customer` (`customer_id`),
  ADD KEY `idx_deceased_space` (`space_id`);

--
-- Indexes for table `lots`
--
ALTER TABLE `lots`
  ADD PRIMARY KEY (`lot_id`),
  ADD UNIQUE KEY `lot_code` (`lot_code`),
  ADD KEY `fk_lots_space` (`space_id`);

--
-- Indexes for table `niches`
--
ALTER TABLE `niches`
  ADD PRIMARY KEY (`niche_id`),
  ADD UNIQUE KEY `niche_code` (`niche_code`),
  ADD KEY `fk_niches_space` (`space_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_payment_received_by` (`received_by`),
  ADD KEY `idx_payments_transc` (`transc_id`),
  ADD KEY `idx_payments_date` (`payment_date`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transc_id`),
  ADD UNIQUE KEY `bxn_code` (`bxn_code`),
  ADD KEY `fk_transc_processed_by` (`processed_by`),
  ADD KEY `idx_transc_customer` (`customer_id`),
  ADD KEY `idx_transc_space` (`space_id`),
  ADD KEY `idx_transc_status` (`payment_status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `burial_spaces`
--
ALTER TABLE `burial_spaces`
  MODIFY `space_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `deceased`
--
ALTER TABLE `deceased`
  MODIFY `deceased_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `lots`
--
ALTER TABLE `lots`
  MODIFY `lot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `niches`
--
ALTER TABLE `niches`
  MODIFY `niche_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `deceased`
--
ALTER TABLE `deceased`
  ADD CONSTRAINT `fk_deceased_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_deceased_space` FOREIGN KEY (`space_id`) REFERENCES `burial_spaces` (`space_id`) ON UPDATE CASCADE;

--
-- Constraints for table `lots`
--
ALTER TABLE `lots`
  ADD CONSTRAINT `fk_lots_space` FOREIGN KEY (`space_id`) REFERENCES `burial_spaces` (`space_id`) ON UPDATE CASCADE;

--
-- Constraints for table `niches`
--
ALTER TABLE `niches`
  ADD CONSTRAINT `fk_niches_space` FOREIGN KEY (`space_id`) REFERENCES `burial_spaces` (`space_id`) ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payment_received_by` FOREIGN KEY (`received_by`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_payment_transc` FOREIGN KEY (`transc_id`) REFERENCES `transactions` (`transc_id`) ON UPDATE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transc_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transc_processed_by` FOREIGN KEY (`processed_by`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transc_space` FOREIGN KEY (`space_id`) REFERENCES `burial_spaces` (`space_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
