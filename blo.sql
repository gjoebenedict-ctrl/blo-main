-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2025 at 10:58 PM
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
-- Database: `blo`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL,
  `preferred_lawyer_id` int(11) DEFAULT NULL,
  `attorney_id` int(11) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `time_slot` enum('AM','PM') NOT NULL,
  `status` enum('Pending','Confirmed','Completed','Cancelled') DEFAULT 'Pending',
  `reason` varchar(300) DEFAULT NULL,
  `cancelled_by_role` enum('client','lawyer','secretary') DEFAULT NULL,
  `cancelled_by_id` int(11) DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `representation` varchar(255) DEFAULT NULL,
  `category` text DEFAULT NULL,
  `concerns` text DEFAULT NULL,
  `outcome` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `employee_id`, `client_id`, `preferred_lawyer_id`, `attorney_id`, `appointment_date`, `time_slot`, `status`, `reason`, `cancelled_by_role`, `cancelled_by_id`, `cancelled_at`, `representation`, `category`, `concerns`, `outcome`, `created_at`) VALUES
(2, 1, 9, NULL, NULL, '2025-09-24', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Business contract', NULL, 'Need advice on renewal terms', 'Resolved', '2025-05-13 06:10:00'),
(18, 2036, 22, 2029, 2030, '2025-08-01', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #1 — please update with real notes.', NULL, '2025-07-30 16:00:00'),
(19, 2037, 23, 2030, 2031, '2025-08-02', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #2 — please update with real notes.', NULL, '2025-07-30 16:00:00'),
(21, 2035, 25, 2032, 2033, '2025-08-04', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #4 — please update with real notes.', NULL, '2025-07-30 16:00:00'),
(22, 2036, 26, 2033, 1, '2025-08-05', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #5 — please update with real notes.', NULL, '2025-07-30 16:00:00'),
(23, 2037, 27, 1, 2029, '2025-08-06', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #6 — please update with real notes.', 'Resolved', '2025-08-04 16:00:00'),
(25, 2035, 72, 2030, 2031, '2025-08-08', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2029, NULL, 'Family Case', NULL, 'Auto-generated concern #8 — please update with real notes.', 'Cancelled by client', '2025-08-04 16:00:00'),
(26, 2036, 30, 2031, 2032, '2025-08-09', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #9 — please update with real notes.', NULL, '2025-08-04 16:00:00'),
(27, 2037, 31, 2032, 2033, '2025-08-10', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #10 — please update with real notes.', NULL, '2025-08-04 16:00:00'),
(29, 2035, 33, 1, 2029, '2025-08-12', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #12 — please update with real notes.', NULL, '2025-08-09 16:00:00'),
(30, 2036, 72, 2029, 2030, '2025-08-13', 'PM', 'Cancelled', 'Weather', 'client', 72, '2025-10-08 20:25:14', 'Initial Consultation', NULL, 'Auto-generated concern #13 — please update with real notes.', NULL, '2025-08-09 16:00:00'),
(31, 2037, 35, 2030, 2031, '2025-08-14', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #14 — please update with real notes.', 'Resolved', '2025-08-09 16:00:00'),
(33, 2035, 37, 2032, 2033, '2025-08-16', 'AM', 'Cancelled', 'Weather', 'secretary', 2033, NULL, 'Corporate', NULL, 'Auto-generated concern #16 — please update with real notes.', 'Cancelled by client', '2025-08-14 16:00:00'),
(34, 2036, 38, 2033, 1, '2025-08-17', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #17 — please update with real notes.', NULL, '2025-08-14 16:00:00'),
(35, 2037, 39, 1, 2029, '2025-08-18', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #18 — please update with real notes.', NULL, '2025-08-14 16:00:00'),
(37, 2035, 41, 2030, 2031, '2025-08-20', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #20 — please update with real notes.', NULL, '2025-08-14 16:00:00'),
(38, 2036, 42, 2031, 2032, '2025-08-21', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #21 — please update with real notes.', NULL, '2025-08-19 16:00:00'),
(39, 2037, 43, 2032, 2033, '2025-08-22', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #22 — please update with real notes.', 'Resolved', '2025-08-19 16:00:00'),
(41, 2035, 45, 1, 2029, '2025-08-24', 'AM', 'Cancelled', 'Sick', 'secretary', 2033, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #24 — please update with real notes.', 'Cancelled by client', '2025-08-19 16:00:00'),
(42, 2036, 46, 2029, 2030, '2025-08-25', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #25 — please update with real notes.', NULL, '2025-08-19 16:00:00'),
(43, 2037, 47, 2030, 2031, '2025-08-26', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #26 — please update with real notes.', NULL, '2025-08-24 16:00:00'),
(45, 2035, 49, 2032, 2033, '2025-08-28', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #28 — please update with real notes.', NULL, '2025-08-24 16:00:00'),
(46, 2036, 50, 2033, 1, '2025-08-29', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #29 — please update with real notes.', NULL, '2025-08-24 16:00:00'),
(47, 2037, 51, 1, 2029, '2025-08-30', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #30 — please update with real notes.', 'Resolved', '2025-08-24 16:00:00'),
(49, 2035, 53, 2030, 2031, '2025-09-01', 'AM', 'Cancelled', 'Weather', 'secretary', 2031, NULL, 'Family Case', NULL, 'Auto-generated concern #32 — please update with real notes.', 'Cancelled by client', '2025-08-29 16:00:00'),
(50, 2036, 54, 2031, 2032, '2025-09-02', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #33 — please update with real notes.', NULL, '2025-08-29 16:00:00'),
(51, 2037, 55, 2032, 2033, '2025-09-03', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #34 — please update with real notes.', NULL, '2025-08-29 16:00:00'),
(53, 2035, 57, 1, 2029, '2025-09-05', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #36 — please update with real notes.', NULL, '2025-09-03 16:00:00'),
(54, 2036, 58, 2029, 2030, '2025-09-06', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #37 — please update with real notes.', NULL, '2025-09-03 16:00:00'),
(55, 2037, 59, 2030, 2031, '2025-09-07', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #38 — please update with real notes.', 'Resolved', '2025-09-03 16:00:00'),
(57, 2035, 61, 2032, 2033, '2025-09-09', 'AM', 'Cancelled', 'Sick', 'secretary', 2031, NULL, 'Corporate', NULL, 'Auto-generated concern #40 — please update with real notes.', 'Cancelled by client', '2025-09-03 16:00:00'),
(58, 2036, 62, 2033, 1, '2025-09-10', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #41 — please update with real notes.', NULL, '2025-09-08 16:00:00'),
(59, 2037, 63, 1, 2029, '2025-09-11', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #42 — please update with real notes.', NULL, '2025-09-08 16:00:00'),
(61, 2035, 65, 2030, 2031, '2025-09-13', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #44 — please update with real notes.', NULL, '2025-09-08 16:00:00'),
(62, 2036, 66, 2031, 2032, '2025-09-14', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #45 — please update with real notes.', NULL, '2025-09-08 16:00:00'),
(63, 2037, 67, 2032, 2033, '2025-09-15', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #46 — please update with real notes.', 'Resolved', '2025-09-13 16:00:00'),
(65, 2035, 69, 1, 2029, '2025-09-17', 'AM', 'Cancelled', 'Sick', 'secretary', 2029, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #48 — please update with real notes.', 'Cancelled by client', '2025-09-13 16:00:00'),
(66, 2036, 70, 2029, 2030, '2025-09-18', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #49 — please update with real notes.', NULL, '2025-09-13 16:00:00'),
(67, 2037, 71, 2030, 2031, '2025-09-19', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #50 — please update with real notes.', NULL, '2025-09-13 16:00:00'),
(69, 2035, 23, 2032, 2033, '2025-09-21', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #52 — please update with real notes.', NULL, '2025-09-18 16:00:00'),
(70, 2036, 24, 2033, 1, '2025-09-22', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #53 — please update with real notes.', NULL, '2025-09-18 16:00:00'),
(71, 2037, 25, 1, 2029, '2025-09-23', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #54 — please update with real notes.', 'Resolved', '2025-09-18 16:00:00'),
(73, 2035, 27, 2030, 2031, '2025-09-25', 'AM', 'Cancelled', 'Sick', 'secretary', 2031, NULL, 'Family Case', NULL, 'Auto-generated concern #56 — please update with real notes.', 'Cancelled by client', '2025-09-23 16:00:00'),
(74, 2036, 28, 2031, 2032, '2025-09-26', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #57 — please update with real notes.', NULL, '2025-09-23 16:00:00'),
(75, 2037, 29, 2032, 2033, '2025-09-27', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #58 — please update with real notes.', NULL, '2025-09-23 16:00:00'),
(77, 2035, 31, 1, 2029, '2025-09-29', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #60 — please update with real notes.', NULL, '2025-09-23 16:00:00'),
(78, 2036, 32, 2029, 2030, '2025-09-30', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #61 — please update with real notes.', NULL, '2025-09-28 16:00:00'),
(79, 2037, 33, 2030, 2031, '2025-10-01', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #62 — please update with real notes.', 'Resolved', '2025-09-28 16:00:00'),
(81, 2035, 35, 2032, 2033, '2025-10-03', 'AM', 'Cancelled', 'Sick', 'secretary', 2030, NULL, 'Corporate', NULL, 'Auto-generated concern #64 — please update with real notes.', 'Cancelled by client', '2025-09-28 16:00:00'),
(82, 2036, 36, 2033, 1, '2025-10-04', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #65 — please update with real notes.', NULL, '2025-09-28 16:00:00'),
(83, 2037, 37, 1, 2029, '2025-10-05', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #66 — please update with real notes.', NULL, '2025-10-03 16:00:00'),
(85, 2035, 39, 2030, 2031, '2025-10-07', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #68 — please update with real notes.', NULL, '2025-10-03 16:00:00'),
(86, 2036, 40, 2031, 2032, '2025-10-08', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #69 — please update with real notes.', NULL, '2025-10-03 16:00:00'),
(87, 2037, 41, 2032, 2033, '2025-10-09', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #70 — please update with real notes.', 'Resolved', '2025-10-03 16:00:00'),
(89, 2035, 43, 1, 2029, '2025-10-11', 'AM', 'Cancelled', 'Sick', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #72 — please update with real notes.', 'Cancelled by client', '2025-10-08 16:00:00'),
(90, 2036, 44, 2029, 2030, '2025-10-12', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #73 — please update with real notes.', NULL, '2025-10-08 16:00:00'),
(91, 2037, 45, 2030, 2031, '2025-10-13', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #74 — please update with real notes.', NULL, '2025-10-08 16:00:00'),
(93, 2035, 47, 2032, 2033, '2025-10-15', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #76 — please update with real notes.', NULL, '2025-10-13 16:00:00'),
(94, 2036, 48, 2033, 1, '2025-10-16', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #77 — please update with real notes.', NULL, '2025-10-13 16:00:00'),
(95, 2037, 49, 1, 2029, '2025-10-17', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #78 — please update with real notes.', 'Resolved', '2025-10-13 16:00:00'),
(97, 2035, 51, 2030, 2031, '2025-10-19', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Family Case', NULL, 'Auto-generated concern #80 — please update with real notes.', 'Cancelled by client', '2025-10-13 16:00:00'),
(98, 2036, 52, 2031, 2032, '2025-10-20', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #81 — please update with real notes.', NULL, '2025-10-18 16:00:00'),
(99, 2037, 53, 2032, 2033, '2025-10-21', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #82 — please update with real notes.', NULL, '2025-10-18 16:00:00'),
(101, 2035, 55, 1, 2029, '2025-10-23', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #84 — please update with real notes.', NULL, '2025-10-18 16:00:00'),
(102, 2036, 56, 2029, 2030, '2025-10-24', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #85 — please update with real notes.', NULL, '2025-10-18 16:00:00'),
(103, 2037, 57, 2030, 2031, '2025-10-25', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #86 — please update with real notes.', 'Resolved', '2025-10-23 16:00:00'),
(105, 2035, 59, 2032, 2033, '2025-10-27', 'AM', 'Cancelled', 'Weather', 'secretary', 2033, NULL, 'Corporate', NULL, 'Auto-generated concern #88 — please update with real notes.', 'Cancelled by client', '2025-10-23 16:00:00'),
(106, 2036, 60, 2033, 1, '2025-10-28', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #89 — please update with real notes.', NULL, '2025-10-23 16:00:00'),
(107, 2037, 61, 1, 2029, '2025-10-29', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #90 — please update with real notes.', NULL, '2025-10-23 16:00:00'),
(109, 2035, 63, 2030, 2031, '2025-10-31', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #92 — please update with real notes.', NULL, '2025-10-28 16:00:00'),
(110, 2036, 64, 2031, 2032, '2025-08-01', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #93 — please update with real notes.', NULL, '2025-07-28 16:00:00'),
(111, 2037, 65, 2032, 2033, '2025-08-02', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #94 — please update with real notes.', 'Resolved', '2025-07-28 16:00:00'),
(113, 2035, 67, 1, 2029, '2025-08-04', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2030, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #96 — please update with real notes.', 'Cancelled by client', '2025-08-02 16:00:00'),
(114, 2036, 68, 2029, 2030, '2025-08-05', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #97 — please update with real notes.', NULL, '2025-08-02 16:00:00'),
(115, 2037, 69, 2030, 2031, '2025-08-06', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #98 — please update with real notes.', NULL, '2025-08-02 16:00:00'),
(117, 2035, 71, 2032, 2033, '2025-08-08', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #100 — please update with real notes.', NULL, '2025-08-02 16:00:00'),
(118, 2036, 22, 2033, 1, '2025-08-09', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #101 — please update with real notes.', NULL, '2025-08-07 16:00:00'),
(119, 2037, 23, 1, 2029, '2025-08-10', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #102 — please update with real notes.', 'Resolved', '2025-08-07 16:00:00'),
(121, 2035, 25, 2030, 2031, '2025-08-12', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2030, NULL, 'Family Case', NULL, 'Auto-generated concern #104 — please update with real notes.', 'Cancelled by client', '2025-08-07 16:00:00'),
(122, 2036, 26, 2031, 2032, '2025-08-13', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #105 — please update with real notes.', NULL, '2025-08-07 16:00:00'),
(123, 2037, 27, 2032, 2033, '2025-08-14', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #106 — please update with real notes.', NULL, '2025-08-12 16:00:00'),
(125, 2035, 29, 1, 2029, '2025-08-16', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #108 — please update with real notes.', NULL, '2025-08-12 16:00:00'),
(126, 2036, 30, 2029, 2030, '2025-08-17', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #109 — please update with real notes.', NULL, '2025-08-12 16:00:00'),
(127, 2037, 31, 2030, 2031, '2025-08-18', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #110 — please update with real notes.', 'Resolved', '2025-08-12 16:00:00'),
(129, 2035, 33, 2032, 2033, '2025-08-20', 'AM', 'Cancelled', 'Sick', 'secretary', 2033, NULL, 'Corporate', NULL, 'Auto-generated concern #112 — please update with real notes.', 'Cancelled by client', '2025-08-17 16:00:00'),
(130, 2036, 34, 2033, 1, '2025-08-21', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #113 — please update with real notes.', NULL, '2025-08-17 16:00:00'),
(131, 2037, 35, 1, 2029, '2025-08-22', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #114 — please update with real notes.', NULL, '2025-08-17 16:00:00'),
(133, 2035, 37, 2030, 2031, '2025-08-24', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #116 — please update with real notes.', NULL, '2025-08-22 16:00:00'),
(134, 2036, 38, 2031, 2032, '2025-08-25', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #117 — please update with real notes.', NULL, '2025-08-22 16:00:00'),
(135, 2037, 39, 2032, 2033, '2025-08-26', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #118 — please update with real notes.', 'Resolved', '2025-08-22 16:00:00'),
(137, 2035, 41, 1, 2029, '2025-08-28', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #120 — please update with real notes.', 'Cancelled by client', '2025-08-22 16:00:00'),
(138, 2036, 42, 2029, 2030, '2025-08-29', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #121 — please update with real notes.', NULL, '2025-08-27 16:00:00'),
(139, 2037, 43, 2030, 2031, '2025-08-30', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #122 — please update with real notes.', NULL, '2025-08-27 16:00:00'),
(141, 2035, 45, 2032, 2033, '2025-09-01', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #124 — please update with real notes.', NULL, '2025-08-27 16:00:00'),
(142, 2036, 46, 2033, 1, '2025-09-02', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #125 — please update with real notes.', NULL, '2025-08-27 16:00:00'),
(143, 2037, 47, 1, 2029, '2025-09-03', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #126 — please update with real notes.', 'Resolved', '2025-09-01 16:00:00'),
(145, 2035, 49, 2030, 2031, '2025-09-05', 'AM', 'Cancelled', 'Sick', 'secretary', 2037, NULL, 'Family Case', NULL, 'Auto-generated concern #128 — please update with real notes.', 'Cancelled by client', '2025-09-01 16:00:00'),
(146, 2036, 50, 2031, 2032, '2025-09-06', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #129 — please update with real notes.', NULL, '2025-09-01 16:00:00'),
(147, 2037, 51, 2032, 2033, '2025-09-07', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #130 — please update with real notes.', NULL, '2025-09-01 16:00:00'),
(149, 2035, 53, 1, 2029, '2025-09-09', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #132 — please update with real notes.', NULL, '2025-09-06 16:00:00'),
(150, 2036, 54, 2029, 2030, '2025-09-10', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #133 — please update with real notes.', NULL, '2025-09-06 16:00:00'),
(151, 2037, 55, 2030, 2031, '2025-09-11', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #134 — please update with real notes.', 'Resolved', '2025-09-06 16:00:00'),
(153, 2035, 57, 2032, 2033, '2025-09-13', 'AM', 'Cancelled', 'Weather', 'secretary', 2037, NULL, 'Corporate', NULL, 'Auto-generated concern #136 — please update with real notes.', 'Cancelled by client', '2025-09-11 16:00:00'),
(154, 2036, 58, 2033, 1, '2025-09-14', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #137 — please update with real notes.', NULL, '2025-09-11 16:00:00'),
(155, 2037, 59, 1, 2029, '2025-09-15', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #138 — please update with real notes.', NULL, '2025-09-11 16:00:00'),
(157, 2035, 61, 2030, 2031, '2025-09-17', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #140 — please update with real notes.', NULL, '2025-09-11 16:00:00'),
(158, 2036, 62, 2031, 2032, '2025-09-18', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #141 — please update with real notes.', NULL, '2025-09-16 16:00:00'),
(159, 2037, 63, 2032, 2033, '2025-09-19', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #142 — please update with real notes.', 'Resolved', '2025-09-16 16:00:00'),
(161, 2035, 65, 1, 2029, '2025-09-21', 'AM', 'Cancelled', 'Sick', 'secretary', 2037, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #144 — please update with real notes.', 'Cancelled by client', '2025-09-16 16:00:00'),
(162, 2036, 66, 2029, 2030, '2025-09-22', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #145 — please update with real notes.', NULL, '2025-09-16 16:00:00'),
(163, 2037, 67, 2030, 2031, '2025-09-23', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #146 — please update with real notes.', NULL, '2025-09-21 16:00:00'),
(165, 2035, 69, 2032, 2033, '2025-09-25', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #148 — please update with real notes.', NULL, '2025-09-21 16:00:00'),
(166, 2036, 70, 2033, 1, '2025-09-26', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #149 — please update with real notes.', NULL, '2025-09-21 16:00:00'),
(167, 2037, 71, 1, 2029, '2025-09-27', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #150 — please update with real notes.', 'Resolved', '2025-09-21 16:00:00'),
(169, 2035, 23, 2030, 2031, '2025-09-29', 'AM', 'Cancelled', 'Sick', 'secretary', 2033, NULL, 'Family Case', NULL, 'Auto-generated concern #152 — please update with real notes.', 'Cancelled by client', '2025-09-26 16:00:00'),
(170, 2036, 24, 2031, 2032, '2025-09-30', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #153 — please update with real notes.', NULL, '2025-09-26 16:00:00'),
(171, 2037, 25, 2032, 2033, '2025-10-01', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #154 — please update with real notes.', NULL, '2025-09-26 16:00:00'),
(173, 2035, 27, 1, 2029, '2025-10-03', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #156 — please update with real notes.', NULL, '2025-10-01 16:00:00'),
(174, 2036, 28, 2029, 2030, '2025-10-04', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #157 — please update with real notes.', NULL, '2025-10-01 16:00:00'),
(175, 2037, 29, 2030, 2031, '2025-10-05', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #158 — please update with real notes.', 'Resolved', '2025-10-01 16:00:00'),
(177, 2035, 31, 2032, 2033, '2025-10-07', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2033, NULL, 'Corporate', NULL, 'Auto-generated concern #160 — please update with real notes.', 'Cancelled by client', '2025-10-01 16:00:00'),
(178, 2036, 32, 2033, 1, '2025-10-08', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #161 — please update with real notes.', NULL, '2025-10-06 16:00:00'),
(179, 2037, 33, 1, 2029, '2025-10-09', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #162 — please update with real notes.', NULL, '2025-10-06 16:00:00'),
(181, 2035, 35, 2030, 2031, '2025-10-11', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #164 — please update with real notes.', NULL, '2025-10-06 16:00:00'),
(182, 2036, 36, 2031, 2032, '2025-10-12', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #165 — please update with real notes.', NULL, '2025-10-06 16:00:00'),
(183, 2037, 37, 2032, 2033, '2025-10-13', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #166 — please update with real notes.', 'Resolved', '2025-10-11 16:00:00'),
(185, 2035, 39, 1, 2029, '2025-10-15', 'AM', 'Cancelled', 'Weather', 'secretary', 2033, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #168 — please update with real notes.', 'Cancelled by client', '2025-10-11 16:00:00'),
(186, 2036, 40, 2029, 2030, '2025-10-16', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #169 — please update with real notes.', NULL, '2025-10-11 16:00:00'),
(187, 2037, 41, 2030, 2031, '2025-10-17', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #170 — please update with real notes.', NULL, '2025-10-11 16:00:00'),
(189, 2035, 43, 2032, 2033, '2025-10-19', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #172 — please update with real notes.', NULL, '2025-10-16 16:00:00'),
(190, 2036, 44, 2033, 1, '2025-10-20', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #173 — please update with real notes.', NULL, '2025-10-16 16:00:00'),
(191, 2037, 45, 1, 2029, '2025-10-21', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #174 — please update with real notes.', 'Resolved', '2025-10-16 16:00:00'),
(193, 2035, 47, 2030, 2031, '2025-10-23', 'AM', 'Cancelled', 'Sick', 'secretary', 2030, NULL, 'Family Case', NULL, 'Auto-generated concern #176 — please update with real notes.', 'Cancelled by client', '2025-10-21 16:00:00'),
(194, 2036, 48, 2031, 2032, '2025-10-24', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #177 — please update with real notes.', NULL, '2025-10-21 16:00:00'),
(195, 2037, 49, 2032, 2033, '2025-10-25', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #178 — please update with real notes.', NULL, '2025-10-21 16:00:00'),
(197, 2035, 51, 1, 2029, '2025-10-27', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #180 — please update with real notes.', NULL, '2025-10-21 16:00:00'),
(198, 2036, 52, 2029, 2030, '2025-10-28', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #181 — please update with real notes.', NULL, '2025-10-26 16:00:00'),
(199, 2037, 53, 2030, 2031, '2025-10-29', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #182 — please update with real notes.', 'Resolved', '2025-10-26 16:00:00'),
(201, 2035, 55, 2032, 2033, '2025-10-31', 'AM', 'Cancelled', 'Weather', 'secretary', 2033, NULL, 'Corporate', NULL, 'Auto-generated concern #184 — please update with real notes.', 'Cancelled by client', '2025-10-26 16:00:00'),
(202, 2036, 56, 2033, 1, '2025-08-01', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #185 — please update with real notes.', NULL, '2025-07-26 16:00:00'),
(203, 2037, 57, 1, 2029, '2025-08-02', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #186 — please update with real notes.', NULL, '2025-07-31 16:00:00'),
(205, 2035, 59, 2030, 2031, '2025-08-04', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #188 — please update with real notes.', NULL, '2025-07-31 16:00:00'),
(206, 2036, 60, 2031, 2032, '2025-08-05', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #189 — please update with real notes.', NULL, '2025-07-31 16:00:00'),
(207, 2037, 61, 2032, 2033, '2025-08-06', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #190 — please update with real notes.', 'Resolved', '2025-07-31 16:00:00'),
(209, 2035, 63, 1, 2029, '2025-08-08', 'AM', 'Cancelled', 'Weather', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #192 — please update with real notes.', 'Cancelled by client', '2025-08-05 16:00:00'),
(210, 2036, 64, 2029, 2030, '2025-08-09', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #193 — please update with real notes.', NULL, '2025-08-05 16:00:00'),
(211, 2037, 65, 2030, 2031, '2025-08-10', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #194 — please update with real notes.', NULL, '2025-08-05 16:00:00'),
(213, 2035, 67, 2032, 2033, '2025-08-12', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #196 — please update with real notes.', NULL, '2025-08-10 16:00:00'),
(214, 2036, 68, 2033, 1, '2025-08-13', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #197 — please update with real notes.', NULL, '2025-08-10 16:00:00'),
(215, 2037, 69, 1, 2029, '2025-08-14', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #198 — please update with real notes.', 'Resolved', '2025-08-10 16:00:00'),
(217, 2035, 71, 2030, 2031, '2025-08-16', 'AM', 'Cancelled', 'Weather', 'secretary', 2031, NULL, 'Family Case', NULL, 'Auto-generated concern #200 — please update with real notes.', 'Cancelled by client', '2025-08-10 16:00:00'),
(218, 2036, 22, 2031, 2032, '2025-08-17', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #201 — please update with real notes.', NULL, '2025-08-15 16:00:00'),
(219, 2037, 23, 2032, 2033, '2025-08-18', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #202 — please update with real notes.', NULL, '2025-08-15 16:00:00'),
(221, 2035, 25, 1, 2029, '2025-08-20', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #204 — please update with real notes.', NULL, '2025-08-15 16:00:00'),
(222, 2036, 26, 2029, 2030, '2025-08-21', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #205 — please update with real notes.', NULL, '2025-08-15 16:00:00'),
(223, 2037, 27, 2030, 2031, '2025-08-22', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #206 — please update with real notes.', 'Resolved', '2025-08-20 16:00:00'),
(225, 2035, 29, 2032, 2033, '2025-08-24', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Corporate', NULL, 'Auto-generated concern #208 — please update with real notes.', 'Cancelled by client', '2025-08-20 16:00:00'),
(226, 2036, 30, 2033, 1, '2025-08-25', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #209 — please update with real notes.', NULL, '2025-08-20 16:00:00'),
(227, 2037, 31, 1, 2029, '2025-08-26', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #210 — please update with real notes.', NULL, '2025-08-20 16:00:00'),
(229, 2035, 33, 2030, 2031, '2025-08-28', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #212 — please update with real notes.', NULL, '2025-08-25 16:00:00'),
(230, 2036, 34, 2031, 2032, '2025-08-29', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #213 — please update with real notes.', NULL, '2025-08-25 16:00:00'),
(231, 2037, 35, 2032, 2033, '2025-08-30', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #214 — please update with real notes.', 'Resolved', '2025-08-25 16:00:00'),
(233, 2035, 37, 1, 2029, '2025-09-01', 'AM', 'Cancelled', 'Weather', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #216 — please update with real notes.', 'Cancelled by client', '2025-08-30 16:00:00'),
(234, 2036, 38, 2029, 2030, '2025-09-02', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #217 — please update with real notes.', NULL, '2025-08-30 16:00:00'),
(235, 2037, 39, 2030, 2031, '2025-09-03', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #218 — please update with real notes.', NULL, '2025-08-30 16:00:00'),
(237, 2035, 41, 2032, 2033, '2025-09-05', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #220 — please update with real notes.', NULL, '2025-08-30 16:00:00'),
(238, 2036, 42, 2033, 1, '2025-09-06', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #221 — please update with real notes.', NULL, '2025-09-04 16:00:00'),
(239, 2037, 43, 1, 2029, '2025-09-07', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #222 — please update with real notes.', 'Resolved', '2025-09-04 16:00:00'),
(241, 2035, 45, 2030, 2031, '2025-09-09', 'AM', 'Cancelled', 'Weather', 'secretary', 2030, NULL, 'Family Case', NULL, 'Auto-generated concern #224 — please update with real notes.', 'Cancelled by client', '2025-09-04 16:00:00'),
(242, 2036, 46, 2031, 2032, '2025-09-10', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #225 — please update with real notes.', NULL, '2025-09-04 16:00:00'),
(243, 2037, 47, 2032, 2033, '2025-09-11', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #226 — please update with real notes.', NULL, '2025-09-09 16:00:00'),
(245, 2035, 49, 1, 2029, '2025-09-13', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #228 — please update with real notes.', NULL, '2025-09-09 16:00:00'),
(246, 2036, 50, 2029, 2030, '2025-09-14', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #229 — please update with real notes.', NULL, '2025-09-09 16:00:00'),
(247, 2037, 51, 2030, 2031, '2025-09-15', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #230 — please update with real notes.', 'Resolved', '2025-09-09 16:00:00'),
(249, 2035, 53, 2032, 2033, '2025-09-17', 'AM', 'Cancelled', 'Sick', 'secretary', 2037, NULL, 'Corporate', NULL, 'Auto-generated concern #232 — please update with real notes.', 'Cancelled by client', '2025-09-14 16:00:00'),
(250, 2036, 54, 2033, 1, '2025-09-18', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #233 — please update with real notes.', NULL, '2025-09-14 16:00:00'),
(251, 2037, 55, 1, 2029, '2025-09-19', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #234 — please update with real notes.', NULL, '2025-09-14 16:00:00'),
(253, 2035, 57, 2030, 2031, '2025-09-21', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #236 — please update with real notes.', NULL, '2025-09-19 16:00:00'),
(254, 2036, 58, 2031, 2032, '2025-09-22', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #237 — please update with real notes.', NULL, '2025-09-19 16:00:00'),
(255, 2037, 59, 2032, 2033, '2025-09-23', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #238 — please update with real notes.', 'Resolved', '2025-09-19 16:00:00'),
(257, 2035, 61, 1, 2029, '2025-09-25', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2037, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #240 — please update with real notes.', 'Cancelled by client', '2025-09-19 16:00:00'),
(258, 2036, 62, 2029, 2030, '2025-09-26', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #241 — please update with real notes.', NULL, '2025-09-24 16:00:00'),
(259, 2037, 63, 2030, 2031, '2025-09-27', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #242 — please update with real notes.', NULL, '2025-09-24 16:00:00'),
(261, 2035, 65, 2032, 2033, '2025-09-29', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #244 — please update with real notes.', NULL, '2025-09-24 16:00:00'),
(262, 2036, 66, 2033, 1, '2025-09-30', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #245 — please update with real notes.', NULL, '2025-09-24 16:00:00'),
(263, 2037, 67, 1, 2029, '2025-10-01', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #246 — please update with real notes.', 'Resolved', '2025-09-29 16:00:00'),
(265, 2035, 69, 2030, 2031, '2025-10-03', 'AM', 'Cancelled', 'Weather', 'secretary', 2031, NULL, 'Family Case', NULL, 'Auto-generated concern #248 — please update with real notes.', 'Cancelled by client', '2025-09-29 16:00:00'),
(266, 2036, 70, 2031, 2032, '2025-10-04', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #249 — please update with real notes.', NULL, '2025-09-29 16:00:00'),
(267, 2037, 71, 2032, 2033, '2025-10-05', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #250 — please update with real notes.', NULL, '2025-09-29 16:00:00'),
(269, 2035, 23, 1, 2029, '2025-10-07', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #252 — please update with real notes.', NULL, '2025-10-04 16:00:00'),
(270, 2036, 24, 2029, 2030, '2025-10-08', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #253 — please update with real notes.', NULL, '2025-10-04 16:00:00'),
(271, 2037, 25, 2030, 2031, '2025-10-09', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #254 — please update with real notes.', 'Resolved', '2025-10-04 16:00:00'),
(273, 2035, 27, 2032, 2033, '2025-10-11', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2033, NULL, 'Corporate', NULL, 'Auto-generated concern #256 — please update with real notes.', 'Cancelled by client', '2025-10-09 16:00:00'),
(274, 2036, 28, 2033, 1, '2025-10-12', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #257 — please update with real notes.', NULL, '2025-10-09 16:00:00'),
(275, 2037, 29, 1, 2029, '2025-10-13', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #258 — please update with real notes.', NULL, '2025-10-09 16:00:00'),
(277, 2035, 31, 2030, 2031, '2025-10-15', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #260 — please update with real notes.', NULL, '2025-10-09 16:00:00'),
(278, 2036, 32, 2031, 2032, '2025-10-16', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #261 — please update with real notes.', NULL, '2025-10-14 16:00:00'),
(279, 2037, 33, 2032, 2033, '2025-10-17', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #262 — please update with real notes.', 'Resolved', '2025-10-14 16:00:00'),
(281, 2035, 35, 1, 2029, '2025-10-19', 'AM', 'Cancelled', 'Sick', 'secretary', 2030, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #264 — please update with real notes.', 'Cancelled by client', '2025-10-14 16:00:00'),
(282, 2036, 36, 2029, 2030, '2025-10-20', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #265 — please update with real notes.', NULL, '2025-10-14 16:00:00'),
(283, 2037, 37, 2030, 2031, '2025-10-21', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #266 — please update with real notes.', NULL, '2025-10-19 16:00:00'),
(285, 2035, 39, 2032, 2033, '2025-10-23', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #268 — please update with real notes.', NULL, '2025-10-19 16:00:00'),
(286, 2036, 40, 2033, 1, '2025-10-24', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #269 — please update with real notes.', NULL, '2025-10-19 16:00:00'),
(287, 2037, 41, 1, 2029, '2025-10-25', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #270 — please update with real notes.', 'Resolved', '2025-10-19 16:00:00'),
(289, 2035, 43, 2030, 2031, '2025-10-27', 'AM', 'Cancelled', 'Sick', 'secretary', 2037, NULL, 'Family Case', NULL, 'Auto-generated concern #272 — please update with real notes.', 'Cancelled by client', '2025-10-24 16:00:00'),
(290, 2036, 44, 2031, 2032, '2025-10-28', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #273 — please update with real notes.', NULL, '2025-10-24 16:00:00'),
(291, 2037, 45, 2032, 2033, '2025-10-29', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #274 — please update with real notes.', NULL, '2025-10-24 16:00:00'),
(293, 2035, 47, 1, 2029, '2025-10-31', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #276 — please update with real notes.', NULL, '2025-10-29 16:00:00'),
(294, 2036, 48, 2029, 2030, '2025-08-01', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #277 — please update with real notes.', NULL, '2025-07-29 16:00:00'),
(295, 2037, 49, 2030, 2031, '2025-08-02', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #278 — please update with real notes.', 'Resolved', '2025-07-29 16:00:00'),
(297, 2035, 51, 2032, 2033, '2025-08-04', 'AM', 'Cancelled', 'Sick', 'secretary', 2032, NULL, 'Corporate', NULL, 'Auto-generated concern #280 — please update with real notes.', 'Cancelled by client', '2025-07-29 16:00:00'),
(298, 2036, 52, 2033, 1, '2025-08-05', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #281 — please update with real notes.', NULL, '2025-08-03 16:00:00'),
(299, 2037, 53, 1, 2029, '2025-08-06', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #282 — please update with real notes.', NULL, '2025-08-03 16:00:00'),
(301, 2035, 55, 2030, 2031, '2025-08-08', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #284 — please update with real notes.', NULL, '2025-08-03 16:00:00'),
(302, 2036, 56, 2031, 2032, '2025-08-09', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #285 — please update with real notes.', NULL, '2025-08-03 16:00:00'),
(303, 2037, 57, 2032, 2033, '2025-08-10', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #286 — please update with real notes.', 'Resolved', '2025-08-08 16:00:00'),
(305, 2035, 59, 1, 2029, '2025-08-12', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2031, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #288 — please update with real notes.', 'Cancelled by client', '2025-08-08 16:00:00'),
(306, 2036, 60, 2029, 2030, '2025-08-13', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #289 — please update with real notes.', NULL, '2025-08-08 16:00:00'),
(307, 2037, 61, 2030, 2031, '2025-08-14', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #290 — please update with real notes.', NULL, '2025-08-08 16:00:00'),
(309, 2035, 63, 2032, 2033, '2025-08-16', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #292 — please update with real notes.', NULL, '2025-08-13 16:00:00'),
(310, 2036, 64, 2033, 1, '2025-08-17', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #293 — please update with real notes.', NULL, '2025-08-13 16:00:00'),
(311, 2037, 65, 1, 2029, '2025-08-18', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #294 — please update with real notes.', 'Resolved', '2025-08-13 16:00:00'),
(313, 2035, 67, 2030, 2031, '2025-08-20', 'AM', 'Cancelled', 'Sick', 'secretary', 2029, NULL, 'Family Case', NULL, 'Auto-generated concern #296 — please update with real notes.', 'Cancelled by client', '2025-08-18 16:00:00'),
(314, 2036, 68, 2031, 2032, '2025-08-21', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #297 — please update with real notes.', NULL, '2025-08-18 16:00:00'),
(315, 2037, 69, 2032, 2033, '2025-08-22', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #298 — please update with real notes.', NULL, '2025-08-18 16:00:00'),
(317, 2035, 71, 1, 2029, '2025-08-24', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #300 — please update with real notes.', NULL, '2025-08-18 16:00:00'),
(318, 2036, 22, 2029, 2030, '2025-08-25', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #301 — please update with real notes.', NULL, '2025-08-23 16:00:00'),
(319, 2037, 23, 2030, 2031, '2025-08-26', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #302 — please update with real notes.', 'Resolved', '2025-08-23 16:00:00'),
(321, 2035, 25, 2032, 2033, '2025-08-28', 'AM', 'Cancelled', 'Sick', 'secretary', 2031, NULL, 'Corporate', NULL, 'Auto-generated concern #304 — please update with real notes.', 'Cancelled by client', '2025-08-23 16:00:00'),
(322, 2036, 26, 2033, 1, '2025-08-29', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #305 — please update with real notes.', NULL, '2025-08-23 16:00:00'),
(323, 2037, 27, 1, 2029, '2025-08-30', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #306 — please update with real notes.', NULL, '2025-08-28 16:00:00'),
(325, 2035, 29, 2030, 2031, '2025-09-01', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #308 — please update with real notes.', NULL, '2025-08-28 16:00:00'),
(326, 2036, 30, 2031, 2032, '2025-09-02', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #309 — please update with real notes.', NULL, '2025-08-28 16:00:00'),
(327, 2037, 31, 2032, 2033, '2025-09-03', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #310 — please update with real notes.', 'Resolved', '2025-08-28 16:00:00'),
(329, 2035, 33, 1, 2029, '2025-09-05', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2037, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #312 — please update with real notes.', 'Cancelled by client', '2025-09-02 16:00:00'),
(330, 2036, 34, 2029, 2030, '2025-09-06', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #313 — please update with real notes.', NULL, '2025-09-02 16:00:00'),
(331, 2037, 35, 2030, 2031, '2025-09-07', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #314 — please update with real notes.', NULL, '2025-09-02 16:00:00'),
(333, 2035, 37, 2032, 2033, '2025-09-09', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #316 — please update with real notes.', NULL, '2025-09-07 16:00:00'),
(334, 2036, 38, 2033, 1, '2025-09-10', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #317 — please update with real notes.', NULL, '2025-09-07 16:00:00'),
(335, 2037, 39, 1, 2029, '2025-09-11', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #318 — please update with real notes.', 'Resolved', '2025-09-07 16:00:00'),
(337, 2035, 41, 2030, 2031, '2025-09-13', 'AM', 'Cancelled', 'Weather', 'secretary', 2031, NULL, 'Family Case', NULL, 'Auto-generated concern #320 — please update with real notes.', 'Cancelled by client', '2025-09-07 16:00:00'),
(338, 2036, 42, 2031, 2032, '2025-09-14', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #321 — please update with real notes.', NULL, '2025-09-12 16:00:00'),
(339, 2037, 43, 2032, 2033, '2025-09-15', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #322 — please update with real notes.', NULL, '2025-09-12 16:00:00'),
(341, 2035, 45, 1, 2029, '2025-09-17', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #324 — please update with real notes.', NULL, '2025-09-12 16:00:00'),
(342, 2036, 46, 2029, 2030, '2025-09-18', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #325 — please update with real notes.', NULL, '2025-09-12 16:00:00');
INSERT INTO `appointments` (`appointment_id`, `employee_id`, `client_id`, `preferred_lawyer_id`, `attorney_id`, `appointment_date`, `time_slot`, `status`, `reason`, `cancelled_by_role`, `cancelled_by_id`, `cancelled_at`, `representation`, `category`, `concerns`, `outcome`, `created_at`) VALUES
(343, 2037, 47, 2030, 2031, '2025-09-19', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #326 — please update with real notes.', 'Resolved', '2025-09-17 16:00:00'),
(345, 2035, 49, 2032, 2033, '2025-09-21', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2031, NULL, 'Corporate', NULL, 'Auto-generated concern #328 — please update with real notes.', 'Cancelled by client', '2025-09-17 16:00:00'),
(346, 2036, 50, 2033, 1, '2025-09-22', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #329 — please update with real notes.', NULL, '2025-09-17 16:00:00'),
(347, 2037, 51, 1, 2029, '2025-09-23', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #330 — please update with real notes.', NULL, '2025-09-17 16:00:00'),
(349, 2035, 53, 2030, 2031, '2025-09-25', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #332 — please update with real notes.', NULL, '2025-09-22 16:00:00'),
(350, 2036, 54, 2031, 2032, '2025-09-26', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #333 — please update with real notes.', NULL, '2025-09-22 16:00:00'),
(351, 2037, 55, 2032, 2033, '2025-09-27', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #334 — please update with real notes.', 'Resolved', '2025-09-22 16:00:00'),
(353, 2035, 57, 1, 2029, '2025-09-29', 'AM', 'Cancelled', 'Weather', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #336 — please update with real notes.', 'Cancelled by client', '2025-09-27 16:00:00'),
(354, 2036, 58, 2029, 2030, '2025-09-30', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #337 — please update with real notes.', NULL, '2025-09-27 16:00:00'),
(355, 2037, 59, 2030, 2031, '2025-10-01', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #338 — please update with real notes.', NULL, '2025-09-27 16:00:00'),
(357, 2035, 61, 2032, 2033, '2025-10-03', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #340 — please update with real notes.', NULL, '2025-09-27 16:00:00'),
(358, 2036, 62, 2033, 1, '2025-10-04', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #341 — please update with real notes.', NULL, '2025-10-02 16:00:00'),
(359, 2037, 63, 1, 2029, '2025-10-05', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #342 — please update with real notes.', 'Resolved', '2025-10-02 16:00:00'),
(361, 2035, 65, 2030, 2031, '2025-10-07', 'AM', 'Cancelled', 'Sick', 'secretary', 2033, NULL, 'Family Case', NULL, 'Auto-generated concern #344 — please update with real notes.', 'Cancelled by client', '2025-10-02 16:00:00'),
(362, 2036, 66, 2031, 2032, '2025-10-08', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #345 — please update with real notes.', NULL, '2025-10-02 16:00:00'),
(363, 2037, 67, 2032, 2033, '2025-10-09', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #346 — please update with real notes.', NULL, '2025-10-07 16:00:00'),
(365, 2035, 69, 1, 2029, '2025-10-11', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #348 — please update with real notes.', NULL, '2025-10-07 16:00:00'),
(366, 2036, 70, 2029, 2030, '2025-10-12', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #349 — please update with real notes.', NULL, '2025-10-07 16:00:00'),
(367, 2037, 71, 2030, 2031, '2025-10-13', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #350 — please update with real notes.', 'Resolved', '2025-10-07 16:00:00'),
(369, 2035, 23, 2032, 2033, '2025-10-15', 'AM', 'Cancelled', 'Sick', 'secretary', 2029, NULL, 'Corporate', NULL, 'Auto-generated concern #352 — please update with real notes.', 'Cancelled by client', '2025-10-12 16:00:00'),
(370, 2036, 24, 2033, 1, '2025-10-16', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #353 — please update with real notes.', NULL, '2025-10-12 16:00:00'),
(371, 2037, 25, 1, 2029, '2025-10-17', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #354 — please update with real notes.', NULL, '2025-10-12 16:00:00'),
(373, 2035, 27, 2030, 2031, '2025-10-19', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #356 — please update with real notes.', NULL, '2025-10-17 16:00:00'),
(374, 2036, 28, 2031, 2032, '2025-10-20', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #357 — please update with real notes.', NULL, '2025-10-17 16:00:00'),
(375, 2037, 29, 2032, 2033, '2025-10-21', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #358 — please update with real notes.', 'Resolved', '2025-10-17 16:00:00'),
(377, 2035, 31, 1, 2029, '2025-10-23', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #360 — please update with real notes.', 'Cancelled by client', '2025-10-17 16:00:00'),
(378, 2036, 32, 2029, 2030, '2025-10-24', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #361 — please update with real notes.', NULL, '2025-10-22 16:00:00'),
(379, 2037, 33, 2030, 2031, '2025-10-25', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #362 — please update with real notes.', NULL, '2025-10-22 16:00:00'),
(381, 2035, 35, 2032, 2033, '2025-10-27', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #364 — please update with real notes.', NULL, '2025-10-22 16:00:00'),
(382, 2036, 36, 2033, 1, '2025-10-28', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #365 — please update with real notes.', NULL, '2025-10-22 16:00:00'),
(383, 2037, 37, 1, 2029, '2025-10-29', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #366 — please update with real notes.', 'Resolved', '2025-10-27 16:00:00'),
(385, 2035, 39, 2030, 2031, '2025-10-31', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2031, NULL, 'Family Case', NULL, 'Auto-generated concern #368 — please update with real notes.', 'Cancelled by client', '2025-10-27 16:00:00'),
(386, 2036, 40, 2031, 2032, '2025-08-01', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #369 — please update with real notes.', NULL, '2025-07-27 16:00:00'),
(387, 2037, 41, 2032, 2033, '2025-08-02', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #370 — please update with real notes.', NULL, '2025-07-27 16:00:00'),
(389, 2035, 43, 1, 2029, '2025-08-04', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #372 — please update with real notes.', NULL, '2025-08-01 16:00:00'),
(390, 2036, 44, 2029, 2030, '2025-08-05', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #373 — please update with real notes.', NULL, '2025-08-01 16:00:00'),
(391, 2037, 45, 2030, 2031, '2025-08-06', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #374 — please update with real notes.', 'Resolved', '2025-08-01 16:00:00'),
(393, 2035, 47, 2032, 2033, '2025-08-08', 'AM', 'Cancelled', 'Weather', 'secretary', 2032, NULL, 'Corporate', NULL, 'Auto-generated concern #376 — please update with real notes.', 'Cancelled by client', '2025-08-06 16:00:00'),
(394, 2036, 48, 2033, 1, '2025-08-09', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #377 — please update with real notes.', NULL, '2025-08-06 16:00:00'),
(395, 2037, 49, 1, 2029, '2025-08-10', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #378 — please update with real notes.', NULL, '2025-08-06 16:00:00'),
(397, 2035, 51, 2030, 2031, '2025-08-12', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #380 — please update with real notes.', NULL, '2025-08-06 16:00:00'),
(398, 2036, 52, 2031, 2032, '2025-08-13', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #381 — please update with real notes.', NULL, '2025-08-11 16:00:00'),
(399, 2037, 53, 2032, 2033, '2025-08-14', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #382 — please update with real notes.', 'Resolved', '2025-08-11 16:00:00'),
(401, 2035, 55, 1, 2029, '2025-08-16', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #384 — please update with real notes.', 'Cancelled by client', '2025-08-11 16:00:00'),
(402, 2036, 56, 2029, 2030, '2025-08-17', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #385 — please update with real notes.', NULL, '2025-08-11 16:00:00'),
(403, 2037, 57, 2030, 2031, '2025-08-18', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #386 — please update with real notes.', NULL, '2025-08-16 16:00:00'),
(405, 2035, 59, 2032, 2033, '2025-08-20', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #388 — please update with real notes.', NULL, '2025-08-16 16:00:00'),
(406, 2036, 60, 2033, 1, '2025-08-21', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #389 — please update with real notes.', NULL, '2025-08-16 16:00:00'),
(407, 2037, 61, 1, 2029, '2025-08-22', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #390 — please update with real notes.', 'Resolved', '2025-08-16 16:00:00'),
(409, 2035, 63, 2030, 2031, '2025-08-24', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2030, NULL, 'Family Case', NULL, 'Auto-generated concern #392 — please update with real notes.', 'Cancelled by client', '2025-08-21 16:00:00'),
(410, 2036, 64, 2031, 2032, '2025-08-25', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #393 — please update with real notes.', NULL, '2025-08-21 16:00:00'),
(411, 2037, 65, 2032, 2033, '2025-08-26', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #394 — please update with real notes.', NULL, '2025-08-21 16:00:00'),
(413, 2035, 67, 1, 2029, '2025-08-28', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #396 — please update with real notes.', NULL, '2025-08-26 16:00:00'),
(414, 2036, 68, 2029, 2030, '2025-08-29', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #397 — please update with real notes.', NULL, '2025-08-26 16:00:00'),
(415, 2037, 69, 2030, 2031, '2025-08-30', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #398 — please update with real notes.', 'Resolved', '2025-08-26 16:00:00'),
(417, 2035, 71, 2032, 2033, '2025-09-01', 'AM', 'Cancelled', 'Weather', 'secretary', 2030, NULL, 'Corporate', NULL, 'Auto-generated concern #400 — please update with real notes.', 'Cancelled by client', '2025-08-26 16:00:00'),
(418, 2036, 22, 2033, 1, '2025-09-02', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #401 — please update with real notes.', NULL, '2025-08-31 16:00:00'),
(419, 2037, 23, 1, 2029, '2025-09-03', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #402 — please update with real notes.', NULL, '2025-08-31 16:00:00'),
(421, 2035, 25, 2030, 2031, '2025-09-05', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #404 — please update with real notes.', NULL, '2025-08-31 16:00:00'),
(422, 2036, 26, 2031, 2032, '2025-09-06', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #405 — please update with real notes.', NULL, '2025-08-31 16:00:00'),
(423, 2037, 27, 2032, 2033, '2025-09-07', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #406 — please update with real notes.', 'Resolved', '2025-09-05 16:00:00'),
(425, 2035, 29, 1, 2029, '2025-09-09', 'AM', 'Cancelled', 'Sick', 'secretary', 2037, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #408 — please update with real notes.', 'Cancelled by client', '2025-09-05 16:00:00'),
(426, 2036, 30, 2029, 2030, '2025-09-10', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #409 — please update with real notes.', NULL, '2025-09-05 16:00:00'),
(427, 2037, 31, 2030, 2031, '2025-09-11', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #410 — please update with real notes.', NULL, '2025-09-05 16:00:00'),
(429, 2035, 33, 2032, 2033, '2025-09-13', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #412 — please update with real notes.', NULL, '2025-09-10 16:00:00'),
(430, 2036, 34, 2033, 1, '2025-09-14', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #413 — please update with real notes.', NULL, '2025-09-10 16:00:00'),
(431, 2037, 35, 1, 2029, '2025-09-15', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #414 — please update with real notes.', 'Resolved', '2025-09-10 16:00:00'),
(433, 2035, 37, 2030, 2031, '2025-09-17', 'AM', 'Cancelled', 'Sick', 'secretary', 2033, NULL, 'Family Case', NULL, 'Auto-generated concern #416 — please update with real notes.', 'Cancelled by client', '2025-09-15 16:00:00'),
(434, 2036, 38, 2031, 2032, '2025-09-18', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #417 — please update with real notes.', NULL, '2025-09-15 16:00:00'),
(435, 2037, 39, 2032, 2033, '2025-09-19', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #418 — please update with real notes.', NULL, '2025-09-15 16:00:00'),
(437, 2035, 41, 1, 2029, '2025-09-21', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #420 — please update with real notes.', NULL, '2025-09-15 16:00:00'),
(438, 2036, 42, 2029, 2030, '2025-09-22', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #421 — please update with real notes.', NULL, '2025-09-20 16:00:00'),
(439, 2037, 43, 2030, 2031, '2025-09-23', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #422 — please update with real notes.', 'Resolved', '2025-09-20 16:00:00'),
(441, 2035, 45, 2032, 2033, '2025-09-25', 'AM', 'Cancelled', 'Weather', 'secretary', 2033, NULL, 'Corporate', NULL, 'Auto-generated concern #424 — please update with real notes.', 'Cancelled by client', '2025-09-20 16:00:00'),
(442, 2036, 46, 2033, 1, '2025-09-26', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #425 — please update with real notes.', NULL, '2025-09-20 16:00:00'),
(443, 2037, 47, 1, 2029, '2025-09-27', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #426 — please update with real notes.', NULL, '2025-09-25 16:00:00'),
(445, 2035, 49, 2030, 2031, '2025-09-29', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #428 — please update with real notes.', NULL, '2025-09-25 16:00:00'),
(446, 2036, 50, 2031, 2032, '2025-09-30', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #429 — please update with real notes.', NULL, '2025-09-25 16:00:00'),
(447, 2037, 51, 2032, 2033, '2025-10-01', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #430 — please update with real notes.', 'Resolved', '2025-09-25 16:00:00'),
(449, 2035, 53, 1, 2029, '2025-10-03', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #432 — please update with real notes.', 'Cancelled by client', '2025-09-30 16:00:00'),
(450, 2036, 54, 2029, 2030, '2025-10-04', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #433 — please update with real notes.', NULL, '2025-09-30 16:00:00'),
(451, 2037, 55, 2030, 2031, '2025-10-05', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #434 — please update with real notes.', NULL, '2025-09-30 16:00:00'),
(453, 2035, 57, 2032, 2033, '2025-10-07', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #436 — please update with real notes.', NULL, '2025-10-05 16:00:00'),
(454, 2036, 58, 2033, 1, '2025-10-08', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #437 — please update with real notes.', NULL, '2025-10-05 16:00:00'),
(455, 2037, 59, 1, 2029, '2025-10-09', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #438 — please update with real notes.', 'Resolved', '2025-10-05 16:00:00'),
(457, 2035, 61, 2030, 2031, '2025-10-11', 'AM', 'Cancelled', 'Sick', 'secretary', 2037, NULL, 'Family Case', NULL, 'Auto-generated concern #440 — please update with real notes.', 'Cancelled by client', '2025-10-05 16:00:00'),
(458, 2036, 62, 2031, 2032, '2025-10-12', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #441 — please update with real notes.', NULL, '2025-10-10 16:00:00'),
(459, 2037, 63, 2032, 2033, '2025-10-13', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #442 — please update with real notes.', NULL, '2025-10-10 16:00:00'),
(461, 2035, 65, 1, 2029, '2025-10-15', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #444 — please update with real notes.', NULL, '2025-10-10 16:00:00'),
(462, 2036, 66, 2029, 2030, '2025-10-16', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #445 — please update with real notes.', NULL, '2025-10-10 16:00:00'),
(463, 2037, 67, 2030, 2031, '2025-10-17', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #446 — please update with real notes.', 'Resolved', '2025-10-15 16:00:00'),
(465, 2035, 69, 2032, 2033, '2025-10-19', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Corporate', NULL, 'Auto-generated concern #448 — please update with real notes.', 'Cancelled by client', '2025-10-15 16:00:00'),
(466, 2036, 70, 2033, 1, '2025-10-20', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #449 — please update with real notes.', NULL, '2025-10-15 16:00:00'),
(467, 2037, 71, 1, 2029, '2025-10-21', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #450 — please update with real notes.', NULL, '2025-10-15 16:00:00'),
(469, 2035, 23, 2030, 2031, '2025-10-23', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #452 — please update with real notes.', NULL, '2025-10-20 16:00:00'),
(470, 2036, 24, 2031, 2032, '2025-10-24', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #453 — please update with real notes.', NULL, '2025-10-20 16:00:00'),
(471, 2037, 25, 2032, 2033, '2025-10-25', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #454 — please update with real notes.', 'Resolved', '2025-10-20 16:00:00'),
(473, 2035, 27, 1, 2029, '2025-10-27', 'AM', 'Cancelled', 'Sick', 'secretary', 2029, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #456 — please update with real notes.', 'Cancelled by client', '2025-10-25 16:00:00'),
(474, 2036, 28, 2029, 2030, '2025-10-28', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #457 — please update with real notes.', NULL, '2025-10-25 16:00:00'),
(475, 2037, 29, 2030, 2031, '2025-10-29', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #458 — please update with real notes.', NULL, '2025-10-25 16:00:00'),
(477, 2035, 31, 2032, 2033, '2025-10-31', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #460 — please update with real notes.', NULL, '2025-10-25 16:00:00'),
(478, 2036, 32, 2033, 1, '2025-08-01', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #461 — please update with real notes.', NULL, '2025-07-30 16:00:00'),
(479, 2037, 33, 1, 2029, '2025-08-02', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #462 — please update with real notes.', 'Resolved', '2025-07-30 16:00:00'),
(481, 2035, 35, 2030, 2031, '2025-08-04', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2037, NULL, 'Family Case', NULL, 'Auto-generated concern #464 — please update with real notes.', 'Cancelled by client', '2025-07-30 16:00:00'),
(482, 2036, 36, 2031, 2032, '2025-08-05', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #465 — please update with real notes.', NULL, '2025-07-30 16:00:00'),
(483, 2037, 37, 2032, 2033, '2025-08-06', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #466 — please update with real notes.', NULL, '2025-08-04 16:00:00'),
(485, 2035, 39, 1, 2029, '2025-08-08', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #468 — please update with real notes.', NULL, '2025-08-04 16:00:00'),
(486, 2036, 40, 2029, 2030, '2025-08-09', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #469 — please update with real notes.', NULL, '2025-08-04 16:00:00'),
(487, 2037, 41, 2030, 2031, '2025-08-10', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #470 — please update with real notes.', 'Resolved', '2025-08-04 16:00:00'),
(489, 2035, 43, 2032, 2033, '2025-08-12', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2029, NULL, 'Corporate', NULL, 'Auto-generated concern #472 — please update with real notes.', 'Cancelled by client', '2025-08-09 16:00:00'),
(490, 2036, 44, 2033, 1, '2025-08-13', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #473 — please update with real notes.', NULL, '2025-08-09 16:00:00'),
(491, 2037, 45, 1, 2029, '2025-08-14', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #474 — please update with real notes.', NULL, '2025-08-09 16:00:00'),
(493, 2035, 47, 2030, 2031, '2025-08-16', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #476 — please update with real notes.', NULL, '2025-08-14 16:00:00'),
(494, 2036, 48, 2031, 2032, '2025-08-17', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #477 — please update with real notes.', NULL, '2025-08-14 16:00:00'),
(495, 2037, 49, 2032, 2033, '2025-08-18', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #478 — please update with real notes.', 'Resolved', '2025-08-14 16:00:00'),
(497, 2035, 51, 1, 2029, '2025-08-20', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #480 — please update with real notes.', 'Cancelled by client', '2025-08-14 16:00:00'),
(498, 2036, 52, 2029, 2030, '2025-08-21', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #481 — please update with real notes.', NULL, '2025-08-19 16:00:00'),
(499, 2037, 53, 2030, 2031, '2025-08-22', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #482 — please update with real notes.', NULL, '2025-08-19 16:00:00'),
(501, 2035, 55, 2032, 2033, '2025-08-24', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #484 — please update with real notes.', NULL, '2025-08-19 16:00:00'),
(502, 2036, 56, 2033, 1, '2025-08-25', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #485 — please update with real notes.', NULL, '2025-08-19 16:00:00'),
(503, 2037, 57, 1, 2029, '2025-08-26', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #486 — please update with real notes.', 'Resolved', '2025-08-24 16:00:00'),
(505, 2035, 59, 2030, 2031, '2025-08-28', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Family Case', NULL, 'Auto-generated concern #488 — please update with real notes.', 'Cancelled by client', '2025-08-24 16:00:00'),
(506, 2036, 60, 2031, 2032, '2025-08-29', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #489 — please update with real notes.', NULL, '2025-08-24 16:00:00'),
(507, 2037, 61, 2032, 2033, '2025-08-30', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #490 — please update with real notes.', NULL, '2025-08-24 16:00:00'),
(509, 2035, 63, 1, 2029, '2025-09-01', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #492 — please update with real notes.', NULL, '2025-08-29 16:00:00'),
(510, 2036, 64, 2029, 2030, '2025-09-02', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #493 — please update with real notes.', NULL, '2025-08-29 16:00:00'),
(511, 2037, 65, 2030, 2031, '2025-09-03', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #494 — please update with real notes.', 'Resolved', '2025-08-29 16:00:00'),
(513, 2035, 67, 2032, 2033, '2025-09-05', 'AM', 'Cancelled', 'Sick', 'secretary', 2033, NULL, 'Corporate', NULL, 'Auto-generated concern #496 — please update with real notes.', 'Cancelled by client', '2025-09-03 16:00:00'),
(514, 2036, 68, 2033, 1, '2025-09-06', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #497 — please update with real notes.', NULL, '2025-09-03 16:00:00'),
(515, 2037, 69, 1, 2029, '2025-09-07', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #498 — please update with real notes.', NULL, '2025-09-03 16:00:00'),
(517, 2035, 71, 2030, 2031, '2025-09-09', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #500 — please update with real notes.', NULL, '2025-09-03 16:00:00'),
(518, 2036, 22, 2031, 2032, '2025-09-10', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #501 — please update with real notes.', NULL, '2025-09-08 16:00:00'),
(519, 2037, 23, 2032, 2033, '2025-09-11', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #502 — please update with real notes.', 'Resolved', '2025-09-08 16:00:00'),
(521, 2035, 25, 1, 2029, '2025-09-13', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2031, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #504 — please update with real notes.', 'Cancelled by client', '2025-09-08 16:00:00'),
(522, 2036, 26, 2029, 2030, '2025-09-14', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #505 — please update with real notes.', NULL, '2025-09-08 16:00:00'),
(523, 2037, 27, 2030, 2031, '2025-09-15', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #506 — please update with real notes.', NULL, '2025-09-13 16:00:00'),
(525, 2035, 29, 2032, 2033, '2025-09-17', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #508 — please update with real notes.', NULL, '2025-09-13 16:00:00'),
(526, 2036, 30, 2033, 1, '2025-09-18', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #509 — please update with real notes.', NULL, '2025-09-13 16:00:00'),
(527, 2037, 31, 1, 2029, '2025-09-19', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #510 — please update with real notes.', 'Resolved', '2025-09-13 16:00:00'),
(529, 2035, 33, 2030, 2031, '2025-09-21', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2033, NULL, 'Family Case', NULL, 'Auto-generated concern #512 — please update with real notes.', 'Cancelled by client', '2025-09-18 16:00:00'),
(530, 2036, 34, 2031, 2032, '2025-09-22', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #513 — please update with real notes.', NULL, '2025-09-18 16:00:00'),
(531, 2037, 35, 2032, 2033, '2025-09-23', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #514 — please update with real notes.', NULL, '2025-09-18 16:00:00'),
(533, 2035, 37, 1, 2029, '2025-09-25', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #516 — please update with real notes.', NULL, '2025-09-23 16:00:00'),
(534, 2036, 38, 2029, 2030, '2025-09-26', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #517 — please update with real notes.', NULL, '2025-09-23 16:00:00'),
(535, 2037, 39, 2030, 2031, '2025-09-27', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #518 — please update with real notes.', 'Resolved', '2025-09-23 16:00:00'),
(537, 2035, 41, 2032, 2033, '2025-09-29', 'AM', 'Cancelled', 'Weather', 'secretary', 2032, NULL, 'Corporate', NULL, 'Auto-generated concern #520 — please update with real notes.', 'Cancelled by client', '2025-09-23 16:00:00'),
(538, 2036, 42, 2033, 1, '2025-09-30', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #521 — please update with real notes.', NULL, '2025-09-28 16:00:00'),
(539, 2037, 43, 1, 2029, '2025-10-01', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #522 — please update with real notes.', NULL, '2025-09-28 16:00:00'),
(541, 2035, 45, 2030, 2031, '2025-10-03', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #524 — please update with real notes.', NULL, '2025-09-28 16:00:00'),
(542, 2036, 46, 2031, 2032, '2025-10-04', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #525 — please update with real notes.', NULL, '2025-09-28 16:00:00'),
(543, 2037, 47, 2032, 2033, '2025-10-05', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #526 — please update with real notes.', 'Resolved', '2025-10-03 16:00:00'),
(545, 2035, 49, 1, 2029, '2025-10-07', 'AM', 'Cancelled', 'Sick', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #528 — please update with real notes.', 'Cancelled by client', '2025-10-03 16:00:00'),
(546, 2036, 50, 2029, 2030, '2025-10-08', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #529 — please update with real notes.', NULL, '2025-10-03 16:00:00'),
(547, 2037, 51, 2030, 2031, '2025-10-09', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #530 — please update with real notes.', NULL, '2025-10-03 16:00:00'),
(549, 2035, 53, 2032, 2033, '2025-10-11', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #532 — please update with real notes.', NULL, '2025-10-08 16:00:00'),
(550, 2036, 54, 2033, 1, '2025-10-12', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #533 — please update with real notes.', NULL, '2025-10-08 16:00:00'),
(551, 2037, 55, 1, 2029, '2025-10-13', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #534 — please update with real notes.', 'Resolved', '2025-10-08 16:00:00'),
(553, 2035, 57, 2030, 2031, '2025-10-15', 'AM', 'Cancelled', 'Sick', 'secretary', 2029, NULL, 'Family Case', NULL, 'Auto-generated concern #536 — please update with real notes.', 'Cancelled by client', '2025-10-13 16:00:00'),
(554, 2036, 58, 2031, 2032, '2025-10-16', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #537 — please update with real notes.', NULL, '2025-10-13 16:00:00'),
(555, 2037, 59, 2032, 2033, '2025-10-17', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #538 — please update with real notes.', NULL, '2025-10-13 16:00:00'),
(557, 2035, 61, 1, 2029, '2025-10-19', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #540 — please update with real notes.', NULL, '2025-10-13 16:00:00'),
(558, 2036, 62, 2029, 2030, '2025-10-20', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #541 — please update with real notes.', NULL, '2025-10-18 16:00:00'),
(559, 2037, 63, 2030, 2031, '2025-10-21', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #542 — please update with real notes.', 'Resolved', '2025-10-18 16:00:00'),
(561, 2035, 65, 2032, 2033, '2025-10-23', 'AM', 'Cancelled', 'Sick', 'secretary', 2037, NULL, 'Corporate', NULL, 'Auto-generated concern #544 — please update with real notes.', 'Cancelled by client', '2025-10-18 16:00:00'),
(562, 2036, 66, 2033, 1, '2025-10-24', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #545 — please update with real notes.', NULL, '2025-10-18 16:00:00'),
(563, 2037, 67, 1, 2029, '2025-10-25', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #546 — please update with real notes.', NULL, '2025-10-23 16:00:00'),
(565, 2035, 69, 2030, 2031, '2025-10-27', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #548 — please update with real notes.', NULL, '2025-10-23 16:00:00'),
(566, 2036, 70, 2031, 2032, '2025-10-28', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #549 — please update with real notes.', NULL, '2025-10-23 16:00:00'),
(567, 2037, 71, 2032, 2033, '2025-10-29', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #550 — please update with real notes.', 'Resolved', '2025-10-23 16:00:00'),
(569, 2035, 23, 1, 2029, '2025-10-31', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2031, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #552 — please update with real notes.', 'Cancelled by client', '2025-10-28 16:00:00'),
(570, 2036, 24, 2029, 2030, '2025-08-01', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #553 — please update with real notes.', NULL, '2025-07-28 16:00:00'),
(571, 2037, 25, 2030, 2031, '2025-08-02', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #554 — please update with real notes.', NULL, '2025-07-28 16:00:00'),
(573, 2035, 27, 2032, 2033, '2025-08-04', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #556 — please update with real notes.', NULL, '2025-08-02 16:00:00'),
(574, 2036, 28, 2033, 1, '2025-08-05', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #557 — please update with real notes.', NULL, '2025-08-02 16:00:00'),
(575, 2037, 29, 1, 2029, '2025-08-06', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #558 — please update with real notes.', 'Resolved', '2025-08-02 16:00:00'),
(577, 2035, 31, 2030, 2031, '2025-08-08', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2030, NULL, 'Family Case', NULL, 'Auto-generated concern #560 — please update with real notes.', 'Cancelled by client', '2025-08-02 16:00:00'),
(578, 2036, 32, 2031, 2032, '2025-08-09', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #561 — please update with real notes.', NULL, '2025-08-07 16:00:00'),
(579, 2037, 33, 2032, 2033, '2025-08-10', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #562 — please update with real notes.', NULL, '2025-08-07 16:00:00'),
(581, 2035, 35, 1, 2029, '2025-08-12', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #564 — please update with real notes.', NULL, '2025-08-07 16:00:00'),
(582, 2036, 36, 2029, 2030, '2025-08-13', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #565 — please update with real notes.', NULL, '2025-08-07 16:00:00'),
(583, 2037, 37, 2030, 2031, '2025-08-14', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #566 — please update with real notes.', 'Resolved', '2025-08-12 16:00:00'),
(585, 2035, 39, 2032, 2033, '2025-08-16', 'AM', 'Cancelled', 'Sick', 'secretary', 2030, NULL, 'Corporate', NULL, 'Auto-generated concern #568 — please update with real notes.', 'Cancelled by client', '2025-08-12 16:00:00'),
(586, 2036, 40, 2033, 1, '2025-08-17', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #569 — please update with real notes.', NULL, '2025-08-12 16:00:00'),
(587, 2037, 41, 1, 2029, '2025-08-18', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #570 — please update with real notes.', NULL, '2025-08-12 16:00:00'),
(589, 2035, 43, 2030, 2031, '2025-08-20', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #572 — please update with real notes.', NULL, '2025-08-17 16:00:00'),
(590, 2036, 44, 2031, 2032, '2025-08-21', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #573 — please update with real notes.', NULL, '2025-08-17 16:00:00'),
(591, 2037, 45, 2032, 2033, '2025-08-22', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #574 — please update with real notes.', 'Resolved', '2025-08-17 16:00:00'),
(593, 2035, 47, 1, 2029, '2025-08-24', 'AM', 'Cancelled', 'Sick', 'secretary', 2029, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #576 — please update with real notes.', 'Cancelled by client', '2025-08-22 16:00:00'),
(594, 2036, 48, 2029, 2030, '2025-08-25', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #577 — please update with real notes.', NULL, '2025-08-22 16:00:00'),
(595, 2037, 49, 2030, 2031, '2025-08-26', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #578 — please update with real notes.', NULL, '2025-08-22 16:00:00'),
(597, 2035, 51, 2032, 2033, '2025-08-28', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #580 — please update with real notes.', NULL, '2025-08-22 16:00:00'),
(598, 2036, 52, 2033, 1, '2025-08-29', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #581 — please update with real notes.', NULL, '2025-08-27 16:00:00'),
(599, 2037, 53, 1, 2029, '2025-08-30', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #582 — please update with real notes.', 'Resolved', '2025-08-27 16:00:00'),
(601, 2035, 55, 2030, 2031, '2025-09-01', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Family Case', NULL, 'Auto-generated concern #584 — please update with real notes.', 'Cancelled by client', '2025-08-27 16:00:00'),
(602, 2036, 56, 2031, 2032, '2025-09-02', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #585 — please update with real notes.', NULL, '2025-08-27 16:00:00'),
(603, 2037, 57, 2032, 2033, '2025-09-03', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #586 — please update with real notes.', NULL, '2025-09-01 16:00:00'),
(605, 2035, 59, 1, 2029, '2025-09-05', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #588 — please update with real notes.', NULL, '2025-09-01 16:00:00'),
(606, 2036, 60, 2029, 2030, '2025-09-06', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #589 — please update with real notes.', NULL, '2025-09-01 16:00:00'),
(607, 2037, 61, 2030, 2031, '2025-09-07', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #590 — please update with real notes.', 'Resolved', '2025-09-01 16:00:00'),
(609, 2035, 63, 2032, 2033, '2025-09-09', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2037, NULL, 'Corporate', NULL, 'Auto-generated concern #592 — please update with real notes.', 'Cancelled by client', '2025-09-06 16:00:00'),
(610, 2036, 64, 2033, 1, '2025-09-10', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #593 — please update with real notes.', NULL, '2025-09-06 16:00:00'),
(611, 2037, 65, 1, 2029, '2025-09-11', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #594 — please update with real notes.', NULL, '2025-09-06 16:00:00'),
(613, 2035, 67, 2030, 2031, '2025-09-13', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #596 — please update with real notes.', NULL, '2025-09-11 16:00:00'),
(614, 2036, 68, 2031, 2032, '2025-09-14', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #597 — please update with real notes.', NULL, '2025-09-11 16:00:00'),
(615, 2037, 69, 2032, 2033, '2025-09-15', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #598 — please update with real notes.', 'Resolved', '2025-09-11 16:00:00'),
(617, 2035, 71, 1, 2029, '2025-09-17', 'AM', 'Cancelled', 'Weather', 'secretary', 2031, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #600 — please update with real notes.', 'Cancelled by client', '2025-09-11 16:00:00'),
(618, 2036, 22, 2029, 2030, '2025-09-18', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #601 — please update with real notes.', NULL, '2025-09-16 16:00:00'),
(619, 2037, 23, 2030, 2031, '2025-09-19', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #602 — please update with real notes.', NULL, '2025-09-16 16:00:00'),
(621, 2035, 25, 2032, 2033, '2025-09-21', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #604 — please update with real notes.', NULL, '2025-09-16 16:00:00'),
(622, 2036, 26, 2033, 1, '2025-09-22', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #605 — please update with real notes.', NULL, '2025-09-16 16:00:00'),
(623, 2037, 27, 1, 2029, '2025-09-23', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #606 — please update with real notes.', 'Resolved', '2025-09-21 16:00:00'),
(625, 2035, 29, 2030, 2031, '2025-09-25', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2030, NULL, 'Family Case', NULL, 'Auto-generated concern #608 — please update with real notes.', 'Cancelled by client', '2025-09-21 16:00:00'),
(626, 2036, 30, 2031, 2032, '2025-09-26', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #609 — please update with real notes.', NULL, '2025-09-21 16:00:00'),
(627, 2037, 31, 2032, 2033, '2025-09-27', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #610 — please update with real notes.', NULL, '2025-09-21 16:00:00'),
(629, 2035, 33, 1, 2029, '2025-09-29', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #612 — please update with real notes.', NULL, '2025-09-26 16:00:00'),
(630, 2036, 34, 2029, 2030, '2025-09-30', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #613 — please update with real notes.', NULL, '2025-09-26 16:00:00'),
(631, 2037, 35, 2030, 2031, '2025-10-01', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #614 — please update with real notes.', 'Resolved', '2025-09-26 16:00:00'),
(633, 2035, 37, 2032, 2033, '2025-10-03', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Corporate', NULL, 'Auto-generated concern #616 — please update with real notes.', 'Cancelled by client', '2025-10-01 16:00:00'),
(634, 2036, 38, 2033, 1, '2025-10-04', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #617 — please update with real notes.', NULL, '2025-10-01 16:00:00'),
(635, 2037, 39, 1, 2029, '2025-10-05', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #618 — please update with real notes.', NULL, '2025-10-01 16:00:00'),
(637, 2035, 41, 2030, 2031, '2025-10-07', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #620 — please update with real notes.', NULL, '2025-10-01 16:00:00'),
(638, 2036, 42, 2031, 2032, '2025-10-08', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #621 — please update with real notes.', NULL, '2025-10-06 16:00:00'),
(639, 2037, 43, 2032, 2033, '2025-10-09', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #622 — please update with real notes.', 'Resolved', '2025-10-06 16:00:00'),
(641, 2035, 45, 1, 2029, '2025-10-11', 'AM', 'Cancelled', 'Weather', 'secretary', 2037, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #624 — please update with real notes.', 'Cancelled by client', '2025-10-06 16:00:00'),
(642, 2036, 46, 2029, 2030, '2025-10-12', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #625 — please update with real notes.', NULL, '2025-10-06 16:00:00'),
(643, 2037, 47, 2030, 2031, '2025-10-13', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #626 — please update with real notes.', NULL, '2025-10-11 16:00:00'),
(645, 2035, 49, 2032, 2033, '2025-10-15', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #628 — please update with real notes.', NULL, '2025-10-11 16:00:00'),
(646, 2036, 50, 2033, 1, '2025-10-16', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #629 — please update with real notes.', NULL, '2025-10-11 16:00:00'),
(647, 2037, 51, 1, 2029, '2025-10-17', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #630 — please update with real notes.', 'Resolved', '2025-10-11 16:00:00'),
(649, 2035, 53, 2030, 2031, '2025-10-19', 'AM', 'Cancelled', 'Weather', 'secretary', 2037, NULL, 'Family Case', NULL, 'Auto-generated concern #632 — please update with real notes.', 'Cancelled by client', '2025-10-16 16:00:00'),
(650, 2036, 54, 2031, 2032, '2025-10-20', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #633 — please update with real notes.', NULL, '2025-10-16 16:00:00'),
(651, 2037, 55, 2032, 2033, '2025-10-21', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #634 — please update with real notes.', NULL, '2025-10-16 16:00:00'),
(653, 2035, 57, 1, 2029, '2025-10-23', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #636 — please update with real notes.', NULL, '2025-10-21 16:00:00'),
(654, 2036, 58, 2029, 2030, '2025-10-24', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #637 — please update with real notes.', NULL, '2025-10-21 16:00:00'),
(655, 2037, 59, 2030, 2031, '2025-10-25', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #638 — please update with real notes.', 'Resolved', '2025-10-21 16:00:00'),
(657, 2035, 61, 2032, 2033, '2025-10-27', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Corporate', NULL, 'Auto-generated concern #640 — please update with real notes.', 'Cancelled by client', '2025-10-21 16:00:00'),
(658, 2036, 62, 2033, 1, '2025-10-28', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #641 — please update with real notes.', NULL, '2025-10-26 16:00:00'),
(659, 2037, 63, 1, 2029, '2025-10-29', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #642 — please update with real notes.', NULL, '2025-10-26 16:00:00'),
(661, 2035, 65, 2030, 2031, '2025-10-31', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #644 — please update with real notes.', NULL, '2025-10-26 16:00:00'),
(662, 2036, 66, 2031, 2032, '2025-08-01', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #645 — please update with real notes.', NULL, '2025-07-26 16:00:00'),
(663, 2037, 67, 2032, 2033, '2025-08-02', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #646 — please update with real notes.', 'Resolved', '2025-07-31 16:00:00'),
(665, 2035, 69, 1, 2029, '2025-08-04', 'AM', 'Cancelled', 'Weather', 'secretary', 2033, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #648 — please update with real notes.', 'Cancelled by client', '2025-07-31 16:00:00'),
(666, 2036, 70, 2029, 2030, '2025-08-05', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #649 — please update with real notes.', NULL, '2025-07-31 16:00:00'),
(667, 2037, 71, 2030, 2031, '2025-08-06', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #650 — please update with real notes.', NULL, '2025-07-31 16:00:00');
INSERT INTO `appointments` (`appointment_id`, `employee_id`, `client_id`, `preferred_lawyer_id`, `attorney_id`, `appointment_date`, `time_slot`, `status`, `reason`, `cancelled_by_role`, `cancelled_by_id`, `cancelled_at`, `representation`, `category`, `concerns`, `outcome`, `created_at`) VALUES
(669, 2035, 23, 2032, 2033, '2025-08-08', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #652 — please update with real notes.', NULL, '2025-08-05 16:00:00'),
(670, 2036, 24, 2033, 1, '2025-08-09', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #653 — please update with real notes.', NULL, '2025-08-05 16:00:00'),
(671, 2037, 25, 1, 2029, '2025-08-10', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #654 — please update with real notes.', 'Resolved', '2025-08-05 16:00:00'),
(673, 2035, 27, 2030, 2031, '2025-08-12', 'AM', 'Cancelled', 'Weather', 'secretary', 2037, NULL, 'Family Case', NULL, 'Auto-generated concern #656 — please update with real notes.', 'Cancelled by client', '2025-08-10 16:00:00'),
(674, 2036, 28, 2031, 2032, '2025-08-13', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #657 — please update with real notes.', NULL, '2025-08-10 16:00:00'),
(675, 2037, 29, 2032, 2033, '2025-08-14', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #658 — please update with real notes.', NULL, '2025-08-10 16:00:00'),
(677, 2035, 31, 1, 2029, '2025-08-16', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #660 — please update with real notes.', NULL, '2025-08-10 16:00:00'),
(678, 2036, 32, 2029, 2030, '2025-08-17', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #661 — please update with real notes.', NULL, '2025-08-15 16:00:00'),
(679, 2037, 33, 2030, 2031, '2025-08-18', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #662 — please update with real notes.', 'Resolved', '2025-08-15 16:00:00'),
(681, 2035, 35, 2032, 2033, '2025-08-20', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2037, NULL, 'Corporate', NULL, 'Auto-generated concern #664 — please update with real notes.', 'Cancelled by client', '2025-08-15 16:00:00'),
(682, 2036, 36, 2033, 1, '2025-08-21', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #665 — please update with real notes.', NULL, '2025-08-15 16:00:00'),
(683, 2037, 37, 1, 2029, '2025-08-22', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #666 — please update with real notes.', NULL, '2025-08-20 16:00:00'),
(685, 2035, 39, 2030, 2031, '2025-08-24', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #668 — please update with real notes.', NULL, '2025-08-20 16:00:00'),
(686, 2036, 40, 2031, 2032, '2025-08-25', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #669 — please update with real notes.', NULL, '2025-08-20 16:00:00'),
(687, 2037, 41, 2032, 2033, '2025-08-26', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #670 — please update with real notes.', 'Resolved', '2025-08-20 16:00:00'),
(689, 2035, 43, 1, 2029, '2025-08-28', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #672 — please update with real notes.', 'Cancelled by client', '2025-08-25 16:00:00'),
(690, 2036, 44, 2029, 2030, '2025-08-29', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #673 — please update with real notes.', NULL, '2025-08-25 16:00:00'),
(691, 2037, 45, 2030, 2031, '2025-08-30', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #674 — please update with real notes.', NULL, '2025-08-25 16:00:00'),
(693, 2035, 47, 2032, 2033, '2025-09-01', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #676 — please update with real notes.', NULL, '2025-08-30 16:00:00'),
(694, 2036, 48, 2033, 1, '2025-09-02', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #677 — please update with real notes.', NULL, '2025-08-30 16:00:00'),
(695, 2037, 49, 1, 2029, '2025-09-03', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #678 — please update with real notes.', 'Resolved', '2025-08-30 16:00:00'),
(697, 2035, 51, 2030, 2031, '2025-09-05', 'AM', 'Cancelled', 'Sick', 'secretary', 2032, NULL, 'Family Case', NULL, 'Auto-generated concern #680 — please update with real notes.', 'Cancelled by client', '2025-08-30 16:00:00'),
(698, 2036, 52, 2031, 2032, '2025-09-06', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #681 — please update with real notes.', NULL, '2025-09-04 16:00:00'),
(699, 2037, 53, 2032, 2033, '2025-09-07', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #682 — please update with real notes.', NULL, '2025-09-04 16:00:00'),
(701, 2035, 55, 1, 2029, '2025-09-09', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #684 — please update with real notes.', NULL, '2025-09-04 16:00:00'),
(702, 2036, 56, 2029, 2030, '2025-09-10', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #685 — please update with real notes.', NULL, '2025-09-04 16:00:00'),
(703, 2037, 57, 2030, 2031, '2025-09-11', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #686 — please update with real notes.', 'Resolved', '2025-09-09 16:00:00'),
(705, 2035, 59, 2032, 2033, '2025-09-13', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Corporate', NULL, 'Auto-generated concern #688 — please update with real notes.', 'Cancelled by client', '2025-09-09 16:00:00'),
(706, 2036, 60, 2033, 1, '2025-09-14', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #689 — please update with real notes.', NULL, '2025-09-09 16:00:00'),
(707, 2037, 61, 1, 2029, '2025-09-15', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #690 — please update with real notes.', NULL, '2025-09-09 16:00:00'),
(709, 2035, 63, 2030, 2031, '2025-09-17', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #692 — please update with real notes.', NULL, '2025-09-14 16:00:00'),
(710, 2036, 64, 2031, 2032, '2025-09-18', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #693 — please update with real notes.', NULL, '2025-09-14 16:00:00'),
(711, 2037, 65, 2032, 2033, '2025-09-19', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #694 — please update with real notes.', 'Resolved', '2025-09-14 16:00:00'),
(713, 2035, 67, 1, 2029, '2025-09-21', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #696 — please update with real notes.', 'Cancelled by client', '2025-09-19 16:00:00'),
(714, 2036, 68, 2029, 2030, '2025-09-22', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #697 — please update with real notes.', NULL, '2025-09-19 16:00:00'),
(715, 2037, 69, 2030, 2031, '2025-09-23', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #698 — please update with real notes.', NULL, '2025-09-19 16:00:00'),
(717, 2035, 71, 2032, 2033, '2025-09-25', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #700 — please update with real notes.', NULL, '2025-09-19 16:00:00'),
(718, 2036, 22, 2033, 1, '2025-09-26', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #701 — please update with real notes.', NULL, '2025-09-24 16:00:00'),
(719, 2037, 23, 1, 2029, '2025-09-27', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #702 — please update with real notes.', 'Resolved', '2025-09-24 16:00:00'),
(721, 2035, 25, 2030, 2031, '2025-09-29', 'AM', 'Cancelled', 'Sick', 'secretary', 2032, NULL, 'Family Case', NULL, 'Auto-generated concern #704 — please update with real notes.', 'Cancelled by client', '2025-09-24 16:00:00'),
(722, 2036, 26, 2031, 2032, '2025-09-30', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #705 — please update with real notes.', NULL, '2025-09-24 16:00:00'),
(723, 2037, 27, 2032, 2033, '2025-10-01', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #706 — please update with real notes.', NULL, '2025-09-29 16:00:00'),
(725, 2035, 29, 1, 2029, '2025-10-03', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #708 — please update with real notes.', NULL, '2025-09-29 16:00:00'),
(726, 2036, 30, 2029, 2030, '2025-10-04', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #709 — please update with real notes.', NULL, '2025-09-29 16:00:00'),
(727, 2037, 31, 2030, 2031, '2025-10-05', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #710 — please update with real notes.', 'Resolved', '2025-09-29 16:00:00'),
(729, 2035, 33, 2032, 2033, '2025-10-07', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Corporate', NULL, 'Auto-generated concern #712 — please update with real notes.', 'Cancelled by client', '2025-10-04 16:00:00'),
(730, 2036, 34, 2033, 1, '2025-10-08', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #713 — please update with real notes.', NULL, '2025-10-04 16:00:00'),
(731, 2037, 35, 1, 2029, '2025-10-09', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #714 — please update with real notes.', NULL, '2025-10-04 16:00:00'),
(733, 2035, 37, 2030, 2031, '2025-10-11', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #716 — please update with real notes.', NULL, '2025-10-09 16:00:00'),
(734, 2036, 38, 2031, 2032, '2025-10-12', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #717 — please update with real notes.', NULL, '2025-10-09 16:00:00'),
(735, 2037, 39, 2032, 2033, '2025-10-13', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #718 — please update with real notes.', 'Resolved', '2025-10-09 16:00:00'),
(737, 2035, 41, 1, 2029, '2025-10-15', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2037, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #720 — please update with real notes.', 'Cancelled by client', '2025-10-09 16:00:00'),
(738, 2036, 42, 2029, 2030, '2025-10-16', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #721 — please update with real notes.', NULL, '2025-10-14 16:00:00'),
(739, 2037, 43, 2030, 2031, '2025-10-17', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #722 — please update with real notes.', NULL, '2025-10-14 16:00:00'),
(741, 2035, 45, 2032, 2033, '2025-10-19', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #724 — please update with real notes.', NULL, '2025-10-14 16:00:00'),
(742, 2036, 46, 2033, 1, '2025-10-20', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #725 — please update with real notes.', NULL, '2025-10-14 16:00:00'),
(743, 2037, 47, 1, 2029, '2025-10-21', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #726 — please update with real notes.', 'Resolved', '2025-10-19 16:00:00'),
(745, 2035, 49, 2030, 2031, '2025-10-23', 'AM', 'Cancelled', 'Sick', 'secretary', 2037, NULL, 'Family Case', NULL, 'Auto-generated concern #728 — please update with real notes.', 'Cancelled by client', '2025-10-19 16:00:00'),
(746, 2036, 50, 2031, 2032, '2025-10-24', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #729 — please update with real notes.', NULL, '2025-10-19 16:00:00'),
(747, 2037, 51, 2032, 2033, '2025-10-25', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #730 — please update with real notes.', NULL, '2025-10-19 16:00:00'),
(749, 2035, 53, 1, 2029, '2025-10-27', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #732 — please update with real notes.', NULL, '2025-10-24 16:00:00'),
(750, 2036, 54, 2029, 2030, '2025-10-28', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #733 — please update with real notes.', NULL, '2025-10-24 16:00:00'),
(751, 2037, 55, 2030, 2031, '2025-10-29', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #734 — please update with real notes.', 'Resolved', '2025-10-24 16:00:00'),
(753, 2035, 57, 2032, 2033, '2025-10-31', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Corporate', NULL, 'Auto-generated concern #736 — please update with real notes.', 'Cancelled by client', '2025-10-29 16:00:00'),
(754, 2036, 58, 2033, 1, '2025-08-01', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #737 — please update with real notes.', NULL, '2025-07-29 16:00:00'),
(755, 2037, 59, 1, 2029, '2025-08-02', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #738 — please update with real notes.', NULL, '2025-07-29 16:00:00'),
(757, 2035, 61, 2030, 2031, '2025-08-04', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #740 — please update with real notes.', NULL, '2025-07-29 16:00:00'),
(758, 2036, 62, 2031, 2032, '2025-08-05', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #741 — please update with real notes.', NULL, '2025-08-03 16:00:00'),
(759, 2037, 63, 2032, 2033, '2025-08-06', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #742 — please update with real notes.', 'Resolved', '2025-08-03 16:00:00'),
(761, 2035, 65, 1, 2029, '2025-08-08', 'AM', 'Cancelled', 'Sick', 'secretary', 2031, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #744 — please update with real notes.', 'Cancelled by client', '2025-08-03 16:00:00'),
(762, 2036, 66, 2029, 2030, '2025-08-09', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #745 — please update with real notes.', NULL, '2025-08-03 16:00:00'),
(763, 2037, 67, 2030, 2031, '2025-08-10', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #746 — please update with real notes.', NULL, '2025-08-08 16:00:00'),
(765, 2035, 69, 2032, 2033, '2025-08-12', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #748 — please update with real notes.', NULL, '2025-08-08 16:00:00'),
(766, 2036, 70, 2033, 1, '2025-08-13', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #749 — please update with real notes.', NULL, '2025-08-08 16:00:00'),
(767, 2037, 71, 1, 2029, '2025-08-14', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #750 — please update with real notes.', 'Resolved', '2025-08-08 16:00:00'),
(769, 2035, 23, 2030, 2031, '2025-08-16', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2030, NULL, 'Family Case', NULL, 'Auto-generated concern #752 — please update with real notes.', 'Cancelled by client', '2025-08-13 16:00:00'),
(770, 2036, 24, 2031, 2032, '2025-08-17', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #753 — please update with real notes.', NULL, '2025-08-13 16:00:00'),
(771, 2037, 25, 2032, 2033, '2025-08-18', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #754 — please update with real notes.', NULL, '2025-08-13 16:00:00'),
(773, 2035, 27, 1, 2029, '2025-08-20', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #756 — please update with real notes.', NULL, '2025-08-18 16:00:00'),
(774, 2036, 28, 2029, 2030, '2025-08-21', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #757 — please update with real notes.', NULL, '2025-08-18 16:00:00'),
(775, 2037, 29, 2030, 2031, '2025-08-22', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #758 — please update with real notes.', 'Resolved', '2025-08-18 16:00:00'),
(777, 2035, 31, 2032, 2033, '2025-08-24', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Corporate', NULL, 'Auto-generated concern #760 — please update with real notes.', 'Cancelled by client', '2025-08-18 16:00:00'),
(778, 2036, 32, 2033, 1, '2025-08-25', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #761 — please update with real notes.', NULL, '2025-08-23 16:00:00'),
(779, 2037, 33, 1, 2029, '2025-08-26', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #762 — please update with real notes.', NULL, '2025-08-23 16:00:00'),
(781, 2035, 35, 2030, 2031, '2025-08-28', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #764 — please update with real notes.', NULL, '2025-08-23 16:00:00'),
(782, 2036, 36, 2031, 2032, '2025-08-29', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #765 — please update with real notes.', NULL, '2025-08-23 16:00:00'),
(783, 2037, 37, 2032, 2033, '2025-08-30', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #766 — please update with real notes.', 'Resolved', '2025-08-28 16:00:00'),
(785, 2035, 39, 1, 2029, '2025-09-01', 'AM', 'Cancelled', 'Weather', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #768 — please update with real notes.', 'Cancelled by client', '2025-08-28 16:00:00'),
(786, 2036, 40, 2029, 2030, '2025-09-02', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #769 — please update with real notes.', NULL, '2025-08-28 16:00:00'),
(787, 2037, 41, 2030, 2031, '2025-09-03', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #770 — please update with real notes.', NULL, '2025-08-28 16:00:00'),
(789, 2035, 43, 2032, 2033, '2025-09-05', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #772 — please update with real notes.', NULL, '2025-09-02 16:00:00'),
(790, 2036, 44, 2033, 1, '2025-09-06', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #773 — please update with real notes.', NULL, '2025-09-02 16:00:00'),
(791, 2037, 45, 1, 2029, '2025-09-07', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #774 — please update with real notes.', 'Resolved', '2025-09-02 16:00:00'),
(793, 2035, 47, 2030, 2031, '2025-09-09', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Family Case', NULL, 'Auto-generated concern #776 — please update with real notes.', 'Cancelled by client', '2025-09-07 16:00:00'),
(794, 2036, 48, 2031, 2032, '2025-09-10', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #777 — please update with real notes.', NULL, '2025-09-07 16:00:00'),
(795, 2037, 49, 2032, 2033, '2025-09-11', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #778 — please update with real notes.', NULL, '2025-09-07 16:00:00'),
(797, 2035, 51, 1, 2029, '2025-09-13', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #780 — please update with real notes.', NULL, '2025-09-07 16:00:00'),
(798, 2036, 52, 2029, 2030, '2025-09-14', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #781 — please update with real notes.', NULL, '2025-09-12 16:00:00'),
(799, 2037, 53, 2030, 2031, '2025-09-15', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #782 — please update with real notes.', 'Resolved', '2025-09-12 16:00:00'),
(801, 2035, 55, 2032, 2033, '2025-09-17', 'AM', 'Cancelled', 'Weather', 'secretary', 2037, NULL, 'Corporate', NULL, 'Auto-generated concern #784 — please update with real notes.', 'Cancelled by client', '2025-09-12 16:00:00'),
(802, 2036, 56, 2033, 1, '2025-09-18', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #785 — please update with real notes.', NULL, '2025-09-12 16:00:00'),
(803, 2037, 57, 1, 2029, '2025-09-19', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #786 — please update with real notes.', NULL, '2025-09-17 16:00:00'),
(805, 2035, 59, 2030, 2031, '2025-09-21', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #788 — please update with real notes.', NULL, '2025-09-17 16:00:00'),
(806, 2036, 60, 2031, 2032, '2025-09-22', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #789 — please update with real notes.', NULL, '2025-09-17 16:00:00'),
(807, 2037, 61, 2032, 2033, '2025-09-23', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #790 — please update with real notes.', 'Resolved', '2025-09-17 16:00:00'),
(809, 2035, 63, 1, 2029, '2025-09-25', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #792 — please update with real notes.', 'Cancelled by client', '2025-09-22 16:00:00'),
(810, 2036, 64, 2029, 2030, '2025-09-26', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #793 — please update with real notes.', NULL, '2025-09-22 16:00:00'),
(811, 2037, 65, 2030, 2031, '2025-09-27', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #794 — please update with real notes.', NULL, '2025-09-22 16:00:00'),
(813, 2035, 67, 2032, 2033, '2025-09-29', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #796 — please update with real notes.', NULL, '2025-09-27 16:00:00'),
(814, 2036, 68, 2033, 1, '2025-09-30', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #797 — please update with real notes.', NULL, '2025-09-27 16:00:00'),
(815, 2037, 69, 1, 2029, '2025-10-01', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #798 — please update with real notes.', 'Resolved', '2025-09-27 16:00:00'),
(817, 2035, 71, 2030, 2031, '2025-10-03', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2031, NULL, 'Family Case', NULL, 'Auto-generated concern #800 — please update with real notes.', 'Cancelled by client', '2025-09-27 16:00:00'),
(818, 2036, 22, 2031, 2032, '2025-10-04', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #801 — please update with real notes.', NULL, '2025-10-02 16:00:00'),
(819, 2037, 23, 2032, 2033, '2025-10-05', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #802 — please update with real notes.', NULL, '2025-10-02 16:00:00'),
(821, 2035, 25, 1, 2029, '2025-10-07', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #804 — please update with real notes.', NULL, '2025-10-02 16:00:00'),
(822, 2036, 26, 2029, 2030, '2025-10-08', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #805 — please update with real notes.', NULL, '2025-10-02 16:00:00'),
(823, 2037, 27, 2030, 2031, '2025-10-09', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #806 — please update with real notes.', 'Resolved', '2025-10-07 16:00:00'),
(825, 2035, 29, 2032, 2033, '2025-10-11', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2030, NULL, 'Corporate', NULL, 'Auto-generated concern #808 — please update with real notes.', 'Cancelled by client', '2025-10-07 16:00:00'),
(826, 2036, 30, 2033, 1, '2025-10-12', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #809 — please update with real notes.', NULL, '2025-10-07 16:00:00'),
(827, 2037, 31, 1, 2029, '2025-10-13', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #810 — please update with real notes.', NULL, '2025-10-07 16:00:00'),
(829, 2035, 33, 2030, 2031, '2025-10-15', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #812 — please update with real notes.', NULL, '2025-10-12 16:00:00'),
(830, 2036, 34, 2031, 2032, '2025-10-16', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #813 — please update with real notes.', NULL, '2025-10-12 16:00:00'),
(831, 2037, 35, 2032, 2033, '2025-10-17', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #814 — please update with real notes.', 'Resolved', '2025-10-12 16:00:00'),
(833, 2035, 37, 1, 2029, '2025-10-19', 'AM', 'Cancelled', 'Weather', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #816 — please update with real notes.', 'Cancelled by client', '2025-10-17 16:00:00'),
(834, 2036, 38, 2029, 2030, '2025-10-20', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #817 — please update with real notes.', NULL, '2025-10-17 16:00:00'),
(835, 2037, 39, 2030, 2031, '2025-10-21', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #818 — please update with real notes.', NULL, '2025-10-17 16:00:00'),
(837, 2035, 41, 2032, 2033, '2025-10-23', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #820 — please update with real notes.', NULL, '2025-10-17 16:00:00'),
(838, 2036, 42, 2033, 1, '2025-10-24', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #821 — please update with real notes.', NULL, '2025-10-22 16:00:00'),
(839, 2037, 43, 1, 2029, '2025-10-25', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #822 — please update with real notes.', 'Resolved', '2025-10-22 16:00:00'),
(841, 2035, 45, 2030, 2031, '2025-10-27', 'AM', 'Cancelled', 'Weather', 'secretary', 2032, NULL, 'Family Case', NULL, 'Auto-generated concern #824 — please update with real notes.', 'Cancelled by client', '2025-10-22 16:00:00'),
(842, 2036, 46, 2031, 2032, '2025-10-28', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #825 — please update with real notes.', NULL, '2025-10-22 16:00:00'),
(843, 2037, 47, 2032, 2033, '2025-10-29', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #826 — please update with real notes.', NULL, '2025-10-27 16:00:00'),
(845, 2035, 49, 1, 2029, '2025-10-31', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #828 — please update with real notes.', NULL, '2025-10-27 16:00:00'),
(846, 2036, 50, 2029, 2030, '2025-08-01', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #829 — please update with real notes.', NULL, '2025-07-27 16:00:00'),
(847, 2037, 51, 2030, 2031, '2025-08-02', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #830 — please update with real notes.', 'Resolved', '2025-07-27 16:00:00'),
(849, 2035, 53, 2032, 2033, '2025-08-04', 'AM', 'Cancelled', 'Weather', 'secretary', 2029, NULL, 'Corporate', NULL, 'Auto-generated concern #832 — please update with real notes.', 'Cancelled by client', '2025-08-01 16:00:00'),
(850, 2036, 54, 2033, 1, '2025-08-05', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #833 — please update with real notes.', NULL, '2025-08-01 16:00:00'),
(851, 2037, 55, 1, 2029, '2025-08-06', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #834 — please update with real notes.', NULL, '2025-08-01 16:00:00'),
(853, 2035, 57, 2030, 2031, '2025-08-08', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #836 — please update with real notes.', NULL, '2025-08-06 16:00:00'),
(854, 2036, 58, 2031, 2032, '2025-08-09', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #837 — please update with real notes.', NULL, '2025-08-06 16:00:00'),
(855, 2037, 59, 2032, 2033, '2025-08-10', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #838 — please update with real notes.', 'Resolved', '2025-08-06 16:00:00'),
(857, 2035, 61, 1, 2029, '2025-08-12', 'AM', 'Cancelled', 'Weather', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #840 — please update with real notes.', 'Cancelled by client', '2025-08-06 16:00:00'),
(858, 2036, 62, 2029, 2030, '2025-08-13', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #841 — please update with real notes.', NULL, '2025-08-11 16:00:00'),
(859, 2037, 63, 2030, 2031, '2025-08-14', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #842 — please update with real notes.', NULL, '2025-08-11 16:00:00'),
(861, 2035, 65, 2032, 2033, '2025-08-16', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #844 — please update with real notes.', NULL, '2025-08-11 16:00:00'),
(862, 2036, 66, 2033, 1, '2025-08-17', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #845 — please update with real notes.', NULL, '2025-08-11 16:00:00'),
(863, 2037, 67, 1, 2029, '2025-08-18', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #846 — please update with real notes.', 'Resolved', '2025-08-16 16:00:00'),
(865, 2035, 69, 2030, 2031, '2025-08-20', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2029, NULL, 'Family Case', NULL, 'Auto-generated concern #848 — please update with real notes.', 'Cancelled by client', '2025-08-16 16:00:00'),
(866, 2036, 70, 2031, 2032, '2025-08-21', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #849 — please update with real notes.', NULL, '2025-08-16 16:00:00'),
(867, 2037, 71, 2032, 2033, '2025-08-22', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #850 — please update with real notes.', NULL, '2025-08-16 16:00:00'),
(869, 2035, 23, 1, 2029, '2025-08-24', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #852 — please update with real notes.', NULL, '2025-08-21 16:00:00'),
(870, 2036, 24, 2029, 2030, '2025-08-25', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #853 — please update with real notes.', NULL, '2025-08-21 16:00:00'),
(871, 2037, 25, 2030, 2031, '2025-08-26', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #854 — please update with real notes.', 'Resolved', '2025-08-21 16:00:00'),
(873, 2035, 27, 2032, 2033, '2025-08-28', 'AM', 'Cancelled', 'Sick', 'secretary', 2029, NULL, 'Corporate', NULL, 'Auto-generated concern #856 — please update with real notes.', 'Cancelled by client', '2025-08-26 16:00:00'),
(874, 2036, 28, 2033, 1, '2025-08-29', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #857 — please update with real notes.', NULL, '2025-08-26 16:00:00'),
(875, 2037, 29, 1, 2029, '2025-08-30', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #858 — please update with real notes.', NULL, '2025-08-26 16:00:00'),
(877, 2035, 31, 2030, 2031, '2025-09-01', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #860 — please update with real notes.', NULL, '2025-08-26 16:00:00'),
(878, 2036, 32, 2031, 2032, '2025-09-02', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #861 — please update with real notes.', NULL, '2025-08-31 16:00:00'),
(879, 2037, 33, 2032, 2033, '2025-09-03', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #862 — please update with real notes.', 'Resolved', '2025-08-31 16:00:00'),
(881, 2035, 35, 1, 2029, '2025-09-05', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #864 — please update with real notes.', 'Cancelled by client', '2025-08-31 16:00:00'),
(882, 2036, 36, 2029, 2030, '2025-09-06', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #865 — please update with real notes.', NULL, '2025-08-31 16:00:00'),
(883, 2037, 37, 2030, 2031, '2025-09-07', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #866 — please update with real notes.', NULL, '2025-09-05 16:00:00'),
(885, 2035, 39, 2032, 2033, '2025-09-09', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #868 — please update with real notes.', NULL, '2025-09-05 16:00:00'),
(886, 2036, 40, 2033, 1, '2025-09-10', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #869 — please update with real notes.', NULL, '2025-09-05 16:00:00'),
(887, 2037, 41, 1, 2029, '2025-09-11', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #870 — please update with real notes.', 'Resolved', '2025-09-05 16:00:00'),
(889, 2035, 43, 2030, 2031, '2025-09-13', 'AM', 'Cancelled', 'Sick', 'secretary', 2037, NULL, 'Family Case', NULL, 'Auto-generated concern #872 — please update with real notes.', 'Cancelled by client', '2025-09-10 16:00:00'),
(890, 2036, 44, 2031, 2032, '2025-09-14', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #873 — please update with real notes.', NULL, '2025-09-10 16:00:00'),
(891, 2037, 45, 2032, 2033, '2025-09-15', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #874 — please update with real notes.', NULL, '2025-09-10 16:00:00'),
(893, 2035, 47, 1, 2029, '2025-09-17', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #876 — please update with real notes.', NULL, '2025-09-15 16:00:00'),
(894, 2036, 48, 2029, 2030, '2025-09-18', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #877 — please update with real notes.', NULL, '2025-09-15 16:00:00'),
(895, 2037, 49, 2030, 2031, '2025-09-19', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #878 — please update with real notes.', 'Resolved', '2025-09-15 16:00:00'),
(897, 2035, 51, 2032, 2033, '2025-09-21', 'AM', 'Cancelled', 'Sick', 'secretary', 2030, NULL, 'Corporate', NULL, 'Auto-generated concern #880 — please update with real notes.', 'Cancelled by client', '2025-09-15 16:00:00'),
(898, 2036, 52, 2033, 1, '2025-09-22', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #881 — please update with real notes.', NULL, '2025-09-20 16:00:00'),
(899, 2037, 53, 1, 2029, '2025-09-23', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #882 — please update with real notes.', NULL, '2025-09-20 16:00:00'),
(901, 2035, 55, 2030, 2031, '2025-09-25', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #884 — please update with real notes.', NULL, '2025-09-20 16:00:00'),
(902, 2036, 56, 2031, 2032, '2025-09-26', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #885 — please update with real notes.', NULL, '2025-09-20 16:00:00'),
(903, 2037, 57, 2032, 2033, '2025-09-27', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #886 — please update with real notes.', 'Resolved', '2025-09-25 16:00:00'),
(905, 2035, 59, 1, 2029, '2025-09-29', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2037, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #888 — please update with real notes.', 'Cancelled by client', '2025-09-25 16:00:00'),
(906, 2036, 60, 2029, 2030, '2025-09-30', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #889 — please update with real notes.', NULL, '2025-09-25 16:00:00'),
(907, 2037, 61, 2030, 2031, '2025-10-01', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #890 — please update with real notes.', NULL, '2025-09-25 16:00:00'),
(909, 2035, 63, 2032, 2033, '2025-10-03', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #892 — please update with real notes.', NULL, '2025-09-30 16:00:00'),
(910, 2036, 64, 2033, 1, '2025-10-04', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #893 — please update with real notes.', NULL, '2025-09-30 16:00:00'),
(911, 2037, 65, 1, 2029, '2025-10-05', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #894 — please update with real notes.', 'Resolved', '2025-09-30 16:00:00'),
(913, 2035, 67, 2030, 2031, '2025-10-07', 'AM', 'Cancelled', 'Weather', 'secretary', 2031, NULL, 'Family Case', NULL, 'Auto-generated concern #896 — please update with real notes.', 'Cancelled by client', '2025-10-05 16:00:00'),
(914, 2036, 68, 2031, 2032, '2025-10-08', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #897 — please update with real notes.', NULL, '2025-10-05 16:00:00'),
(915, 2037, 69, 2032, 2033, '2025-10-09', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #898 — please update with real notes.', NULL, '2025-10-05 16:00:00'),
(917, 2035, 71, 1, 2029, '2025-10-11', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #900 — please update with real notes.', NULL, '2025-10-05 16:00:00'),
(918, 2036, 22, 2029, 2030, '2025-10-12', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #901 — please update with real notes.', NULL, '2025-10-10 16:00:00'),
(919, 2037, 23, 2030, 2031, '2025-10-13', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #902 — please update with real notes.', 'Resolved', '2025-10-10 16:00:00'),
(921, 2035, 25, 2032, 2033, '2025-10-15', 'AM', 'Cancelled', 'Sick', 'secretary', 2031, NULL, 'Corporate', NULL, 'Auto-generated concern #904 — please update with real notes.', 'Cancelled by client', '2025-10-10 16:00:00'),
(922, 2036, 26, 2033, 1, '2025-10-16', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #905 — please update with real notes.', NULL, '2025-10-10 16:00:00'),
(923, 2037, 27, 1, 2029, '2025-10-17', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #906 — please update with real notes.', NULL, '2025-10-15 16:00:00'),
(925, 2035, 29, 2030, 2031, '2025-10-19', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #908 — please update with real notes.', NULL, '2025-10-15 16:00:00'),
(926, 2036, 30, 2031, 2032, '2025-10-20', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #909 — please update with real notes.', NULL, '2025-10-15 16:00:00'),
(927, 2037, 31, 2032, 2033, '2025-10-21', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #910 — please update with real notes.', 'Resolved', '2025-10-15 16:00:00'),
(929, 2035, 33, 1, 2029, '2025-10-23', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2033, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #912 — please update with real notes.', 'Cancelled by client', '2025-10-20 16:00:00'),
(930, 2036, 34, 2029, 2030, '2025-10-24', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #913 — please update with real notes.', NULL, '2025-10-20 16:00:00'),
(931, 2037, 35, 2030, 2031, '2025-10-25', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #914 — please update with real notes.', NULL, '2025-10-20 16:00:00'),
(933, 2035, 37, 2032, 2033, '2025-10-27', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #916 — please update with real notes.', NULL, '2025-10-25 16:00:00'),
(934, 2036, 38, 2033, 1, '2025-10-28', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #917 — please update with real notes.', NULL, '2025-10-25 16:00:00'),
(935, 2037, 39, 1, 2029, '2025-10-29', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #918 — please update with real notes.', 'Resolved', '2025-10-25 16:00:00'),
(937, 2035, 41, 2030, 2031, '2025-10-31', 'AM', 'Cancelled', 'Weather', 'secretary', 2031, NULL, 'Family Case', NULL, 'Auto-generated concern #920 — please update with real notes.', 'Cancelled by client', '2025-10-25 16:00:00'),
(938, 2036, 42, 2031, 2032, '2025-08-01', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #921 — please update with real notes.', NULL, '2025-07-30 16:00:00'),
(939, 2037, 43, 2032, 2033, '2025-08-02', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #922 — please update with real notes.', NULL, '2025-07-30 16:00:00'),
(941, 2035, 45, 1, 2029, '2025-08-04', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #924 — please update with real notes.', NULL, '2025-07-30 16:00:00'),
(942, 2036, 46, 2029, 2030, '2025-08-05', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #925 — please update with real notes.', NULL, '2025-07-30 16:00:00'),
(943, 2037, 47, 2030, 2031, '2025-08-06', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #926 — please update with real notes.', 'Resolved', '2025-08-04 16:00:00'),
(945, 2035, 49, 2032, 2033, '2025-08-08', 'AM', 'Cancelled', 'Sick', 'secretary', 2037, NULL, 'Corporate', NULL, 'Auto-generated concern #928 — please update with real notes.', 'Cancelled by client', '2025-08-04 16:00:00'),
(946, 2036, 50, 2033, 1, '2025-08-09', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #929 — please update with real notes.', NULL, '2025-08-04 16:00:00'),
(947, 2037, 51, 1, 2029, '2025-08-10', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #930 — please update with real notes.', NULL, '2025-08-04 16:00:00'),
(949, 2035, 53, 2030, 2031, '2025-08-12', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #932 — please update with real notes.', NULL, '2025-08-09 16:00:00'),
(950, 2036, 54, 2031, 2032, '2025-08-13', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #933 — please update with real notes.', NULL, '2025-08-09 16:00:00'),
(951, 2037, 55, 2032, 2033, '2025-08-14', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #934 — please update with real notes.', 'Resolved', '2025-08-09 16:00:00'),
(953, 2035, 57, 1, 2029, '2025-08-16', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2031, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #936 — please update with real notes.', 'Cancelled by client', '2025-08-14 16:00:00'),
(954, 2036, 58, 2029, 2030, '2025-08-17', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #937 — please update with real notes.', NULL, '2025-08-14 16:00:00'),
(955, 2037, 59, 2030, 2031, '2025-08-18', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #938 — please update with real notes.', NULL, '2025-08-14 16:00:00'),
(957, 2035, 61, 2032, 2033, '2025-08-20', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #940 — please update with real notes.', NULL, '2025-08-14 16:00:00'),
(958, 2036, 62, 2033, 1, '2025-08-21', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #941 — please update with real notes.', NULL, '2025-08-19 16:00:00'),
(959, 2037, 63, 1, 2029, '2025-08-22', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #942 — please update with real notes.', 'Resolved', '2025-08-19 16:00:00'),
(961, 2035, 65, 2030, 2031, '2025-08-24', 'AM', 'Cancelled', 'Sick', 'secretary', 2029, NULL, 'Family Case', NULL, 'Auto-generated concern #944 — please update with real notes.', 'Cancelled by client', '2025-08-19 16:00:00'),
(962, 2036, 66, 2031, 2032, '2025-08-25', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #945 — please update with real notes.', NULL, '2025-08-19 16:00:00'),
(963, 2037, 67, 2032, 2033, '2025-08-26', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #946 — please update with real notes.', NULL, '2025-08-24 16:00:00'),
(965, 2035, 69, 1, 2029, '2025-08-28', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #948 — please update with real notes.', NULL, '2025-08-24 16:00:00'),
(966, 2036, 70, 2029, 2030, '2025-08-29', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #949 — please update with real notes.', NULL, '2025-08-24 16:00:00'),
(967, 2037, 71, 2030, 2031, '2025-08-30', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #950 — please update with real notes.', 'Resolved', '2025-08-24 16:00:00'),
(969, 2035, 23, 2032, 2033, '2025-09-01', 'AM', 'Cancelled', 'Weather', 'secretary', 2031, NULL, 'Corporate', NULL, 'Auto-generated concern #952 — please update with real notes.', 'Cancelled by client', '2025-08-29 16:00:00'),
(970, 2036, 24, 2033, 1, '2025-09-02', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #953 — please update with real notes.', NULL, '2025-08-29 16:00:00'),
(971, 2037, 25, 1, 2029, '2025-09-03', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #954 — please update with real notes.', NULL, '2025-08-29 16:00:00'),
(973, 2035, 27, 2030, 2031, '2025-09-05', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #956 — please update with real notes.', NULL, '2025-09-03 16:00:00'),
(974, 2036, 28, 2031, 2032, '2025-09-06', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #957 — please update with real notes.', NULL, '2025-09-03 16:00:00'),
(975, 2037, 29, 2032, 2033, '2025-09-07', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #958 — please update with real notes.', 'Resolved', '2025-09-03 16:00:00'),
(977, 2035, 31, 1, 2029, '2025-09-09', 'AM', 'Cancelled', 'Sick', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #960 — please update with real notes.', 'Cancelled by client', '2025-09-03 16:00:00'),
(978, 2036, 32, 2029, 2030, '2025-09-10', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #961 — please update with real notes.', NULL, '2025-09-08 16:00:00'),
(979, 2037, 33, 2030, 2031, '2025-09-11', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #962 — please update with real notes.', NULL, '2025-09-08 16:00:00'),
(981, 2035, 35, 2032, 2033, '2025-09-13', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #964 — please update with real notes.', NULL, '2025-09-08 16:00:00'),
(982, 2036, 36, 2033, 1, '2025-09-14', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #965 — please update with real notes.', NULL, '2025-09-08 16:00:00'),
(983, 2037, 37, 1, 2029, '2025-09-15', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #966 — please update with real notes.', 'Resolved', '2025-09-13 16:00:00'),
(985, 2035, 39, 2030, 2031, '2025-09-17', 'AM', 'Cancelled', 'Sick', 'secretary', 2029, NULL, 'Family Case', NULL, 'Auto-generated concern #968 — please update with real notes.', 'Cancelled by client', '2025-09-13 16:00:00'),
(986, 2036, 40, 2031, 2032, '2025-09-18', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #969 — please update with real notes.', NULL, '2025-09-13 16:00:00'),
(987, 2037, 41, 2032, 2033, '2025-09-19', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #970 — please update with real notes.', NULL, '2025-09-13 16:00:00'),
(989, 2035, 43, 1, 2029, '2025-09-21', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #972 — please update with real notes.', NULL, '2025-09-18 16:00:00'),
(990, 2036, 44, 2029, 2030, '2025-09-22', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #973 — please update with real notes.', NULL, '2025-09-18 16:00:00'),
(991, 2037, 45, 2030, 2031, '2025-09-23', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #974 — please update with real notes.', 'Resolved', '2025-09-18 16:00:00'),
(993, 2035, 47, 2032, 2033, '2025-09-25', 'AM', 'Cancelled', 'Sick', 'secretary', 2032, NULL, 'Corporate', NULL, 'Auto-generated concern #976 — please update with real notes.', 'Cancelled by client', '2025-09-23 16:00:00');
INSERT INTO `appointments` (`appointment_id`, `employee_id`, `client_id`, `preferred_lawyer_id`, `attorney_id`, `appointment_date`, `time_slot`, `status`, `reason`, `cancelled_by_role`, `cancelled_by_id`, `cancelled_at`, `representation`, `category`, `concerns`, `outcome`, `created_at`) VALUES
(994, 2036, 48, 2033, 1, '2025-09-26', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #977 — please update with real notes.', NULL, '2025-09-23 16:00:00'),
(995, 2037, 49, 1, 2029, '2025-09-27', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #978 — please update with real notes.', NULL, '2025-09-23 16:00:00'),
(997, 2035, 51, 2030, 2031, '2025-09-29', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #980 — please update with real notes.', NULL, '2025-09-23 16:00:00'),
(998, 2036, 52, 2031, 2032, '2025-09-30', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #981 — please update with real notes.', NULL, '2025-09-28 16:00:00'),
(999, 2037, 53, 2032, 2033, '2025-10-01', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #982 — please update with real notes.', 'Resolved', '2025-09-28 16:00:00'),
(1001, 2035, 55, 1, 2029, '2025-10-03', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2032, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #984 — please update with real notes.', 'Cancelled by client', '2025-09-28 16:00:00'),
(1002, 2036, 56, 2029, 2030, '2025-10-04', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #985 — please update with real notes.', NULL, '2025-09-28 16:00:00'),
(1003, 2037, 57, 2030, 2031, '2025-10-05', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #986 — please update with real notes.', NULL, '2025-10-03 16:00:00'),
(1005, 2035, 59, 2032, 2033, '2025-10-07', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #988 — please update with real notes.', NULL, '2025-10-03 16:00:00'),
(1006, 2036, 60, 2033, 1, '2025-10-08', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Criminal', NULL, 'Auto-generated concern #989 — please update with real notes.', NULL, '2025-10-03 16:00:00'),
(1007, 2037, 61, 1, 2029, '2025-10-09', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #990 — please update with real notes.', 'Resolved', '2025-10-03 16:00:00'),
(1009, 2035, 63, 2030, 2031, '2025-10-11', 'AM', 'Cancelled', 'Schedule Conflict', 'secretary', 2030, NULL, 'Family Case', NULL, 'Auto-generated concern #992 — please update with real notes.', 'Cancelled by client', '2025-10-08 16:00:00'),
(1010, 2036, 64, 2031, 2032, '2025-10-12', 'PM', 'Pending', NULL, NULL, NULL, NULL, 'Labor Advisory', NULL, 'Auto-generated concern #993 — please update with real notes.', NULL, '2025-10-08 16:00:00'),
(1011, 2037, 65, 2032, 2033, '2025-10-13', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Corporate', NULL, 'Auto-generated concern #994 — please update with real notes.', NULL, '2025-10-08 16:00:00'),
(1013, 2035, 67, 1, 2029, '2025-10-15', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Tax Advisory', NULL, 'Auto-generated concern #996 — please update with real notes.', NULL, '2025-10-13 16:00:00'),
(1014, 2036, 68, 2029, 2030, '2025-10-16', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, 'Initial Consultation', NULL, 'Auto-generated concern #997 — please update with real notes.', NULL, '2025-10-13 16:00:00'),
(1015, 2037, 69, 2030, 2031, '2025-10-17', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Family Case', NULL, 'Auto-generated concern #998 — please update with real notes.', 'Resolved', '2025-10-13 16:00:00'),
(1017, 2035, 71, 2032, 2033, '2025-10-19', 'AM', 'Cancelled', 'Sick', 'secretary', 2032, NULL, 'Corporate', NULL, 'Auto-generated concern #1000 — please update with real notes.', 'Cancelled by client', '2025-10-13 16:00:00'),
(1024, 2032, 73, NULL, NULL, '2025-11-03', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-02 15:59:45'),
(1026, 2032, 72, NULL, NULL, '2025-11-07', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-03 11:10:54'),
(1027, NULL, 72, NULL, NULL, '2025-11-13', 'AM', 'Confirmed', NULL, NULL, NULL, NULL, 'Company', 'Contract', 'asdasdasd asd asdasasdas', NULL, '2025-11-03 15:10:45'),
(1028, NULL, 72, NULL, 2030, '2025-11-05', 'AM', 'Completed', NULL, NULL, NULL, NULL, 'Myself', 'Consultation', 'asdasdasdasdasdasdasdas', 'Resolved', '2025-11-03 18:29:08'),
(1029, 1, 72, 1, 1, '2025-11-04', 'AM', 'Cancelled', 'Weather', 'secretary', 2033, NULL, 'Family', 'Document Review', 'asdasdasdasdasdasdasd', 'asdasdasd', '2025-11-03 18:38:33'),
(1031, 2030, 72, 2030, 2030, '2025-11-05', 'AM', 'Cancelled', 'Schedule Conflict', 'client', 72, '2025-11-04 17:16:51', 'Myself', 'Document Review', 'asdasdasdasdasdasdasd', NULL, '2025-11-04 09:15:25'),
(1032, 2030, 72, 2030, 2030, '2025-11-05', 'AM', 'Pending', NULL, NULL, NULL, NULL, 'Family', 'Document Review', 'sdasdasdasd asd asdasdas', NULL, '2025-11-04 09:17:15'),
(1035, 2030, 72, 2030, 2030, '2025-11-10', 'PM', 'Confirmed', NULL, NULL, NULL, NULL, NULL, NULL, 'asdasdasdasdasdasdasd', NULL, '2025-11-04 16:40:52');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_tokens`
--

CREATE TABLE `appointment_tokens` (
  `token_id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `time_slot` enum('AM','PM') NOT NULL,
  `token` char(64) NOT NULL,
  `purpose` enum('confirm','cancel','reschedule') NOT NULL DEFAULT 'confirm',
  `status` enum('active','used','expired','revoked') NOT NULL DEFAULT 'active',
  `representation` varchar(50) DEFAULT NULL,
  `category` text DEFAULT NULL,
  `concerns` text DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment_tokens`
--

INSERT INTO `appointment_tokens` (`token_id`, `appointment_id`, `client_id`, `employee_id`, `appointment_date`, `time_slot`, `token`, `purpose`, `status`, `representation`, `category`, `concerns`, `expires_at`, `used_at`, `created_at`, `updated_at`) VALUES
(20, NULL, 74, NULL, '2025-11-03', 'PM', '49a96f53aa23a7c4930b554ef29413b39a2365d3cc978254c0c7d272bfc610aa', 'confirm', 'active', 'Myself', 'Consultation', 'asdasdadsadadasdasdasdasdasdasd', '2025-11-03 02:10:32', NULL, '2025-11-03 00:10:32', '2025-11-03 00:10:32'),
(21, NULL, 72, 2032, '2025-11-07', 'AM', 'fed38b3d824cd9b7f9518998c63ec9b1fc5082e86b4722d47d2eedf2409d8faf', 'confirm', 'active', 'Myself', 'Consultation', 'asdasd asdasdasdasdasd', '2025-11-03 21:10:44', NULL, '2025-11-03 19:10:44', '2025-11-03 19:10:44');

-- --------------------------------------------------------

--
-- Table structure for table `calendar_blackouts`
--

CREATE TABLE `calendar_blackouts` (
  `blackout_date` date NOT NULL,
  `all_day` tinyint(1) NOT NULL DEFAULT 0,
  `am_closed` tinyint(1) NOT NULL DEFAULT 0,
  `pm_closed` tinyint(1) NOT NULL DEFAULT 0,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_initial` char(1) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `bldg_no` varchar(50) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `region` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `barangay` varchar(100) NOT NULL,
  `zip_code` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `home_office_no` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `cellphone_no` varchar(20) DEFAULT NULL,
  `agreed_to_terms` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `first_name`, `middle_initial`, `last_name`, `bldg_no`, `street`, `region`, `city`, `barangay`, `zip_code`, `email`, `home_office_no`, `password`, `cellphone_no`, `agreed_to_terms`, `created_at`, `reset_token`, `token_expiry`) VALUES
(6, 'Ian Wendel', 'M', 'Cleofas', '13', 'Manunggal', 'Metro Manila', 'Quezon City', 'BF Homes', '1118', 'ianski@gmail.com', '12334312', '$2y$10$aOp0Lo5qZBpkBReUGOGsxuXTzASnx9ii.unru0HdJ7pXWYcGAbYLq', '09062639094', 1, '2025-05-12 06:09:45', NULL, NULL),
(9, 'Maro Yen', 'F', 'Roxas', '12', 'Manunggal', 'Metro Manila', 'Quezon City', 'Apolonio Samson', '1106', 'Bladernitoyang@gmail.com', '12334312', '0', '09062639094', 1, '2025-05-12 07:00:55', NULL, NULL),
(10, 'Tamaya', 'C', 'Dela Yao', '1', 'Manunggal', 'Metro Manila', 'Quezon City', 'Bagong Buhay', '1111', 'ianian@gmail.com', '12334312', '0', '09062639094', 1, '2025-05-12 07:03:24', NULL, NULL),
(11, 'Sinio', 'M', 'Mangi', '123', 'Manunggal', 'Metro Manila', 'Quezon City', 'Bagong Buhay', '1111', 'ianjas@gmail.com', '12334312', '0', '09062639094', 1, '2025-05-12 07:05:57', NULL, NULL),
(12, 'Darake', 'M', 'Panganiban', '123', 'Manunggal', 'Metro Manila', 'Quezon City', 'Bagong Buhay', '1111', 'ian@gmail.com', '12334312', '0', '09062639094', 1, '2025-05-12 07:07:44', NULL, NULL),
(13, 'Loffy', 'T', 'Konic', '123', 'Manunggal', 'Metro Manila', 'Quezon City', 'Bagong Buhay', '1111', 'ianasdasd@gmail.com', '12334312', '$2y$10$DgnjxozZ4tC5gB6ezw/wfeXWlQeA3dVTsLGB7YM5z8KWIRvraUJxu', '09062639094', 1, '2025-05-12 07:15:49', NULL, NULL),
(14, 'Iano', 'M', 'Cleopaso', '13', 'Manunggal', 'Metro Manila', 'Taguig', 'Napindan', '1630', 'iania1n@gmail.com', '12334312', '$2y$10$9CXmsDf68EVIo0VP9L4ncu/T81hC0FpAKSJfhRdwBcH0E9NK4Mkri', '09062639094', 1, '2025-05-12 08:08:19', NULL, NULL),
(21, 'Joe', 'B', 'Gile', '67', 'Ilocos Norte St.', 'Metro Manila', 'Quezon City', 'Alicia', '1105', 'andawi.shelby@gmail.com', '12312312', '$2y$10$lHHD8vrLh7TTv72ImpCk2eXO6CQVz7BJhJVnIDL35EN75DdFW6GUi', '09151163781', 1, '2025-07-18 06:03:30', '410201d3d778f9735aafb8f635d8c032b03ba580ecc5a0b05457bfdfb7ee617f', '2025-07-18 15:04:05'),
(22, 'Juan', 'A', 'Dela Cruz', '101', 'Justice Ave 1', 'NCR', 'Manila', 'Barangay 1', '1101', 'juan.delacruz@example.com', '02-8001-1001', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000001', 1, '2025-09-29 15:56:08', NULL, NULL),
(23, 'Maria', 'B', 'Santos', '102', 'Justice Ave 2', 'NCR', 'Makati', 'Barangay 2', '1102', 'maria.santos@example.com', '02-8002-1002', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000002', 1, '2025-09-28 15:56:08', NULL, NULL),
(24, 'Jose', 'C', 'Bautista', '103', 'Justice Ave 3', 'NCR', 'Quezon City', 'Barangay 3', '1103', 'jose.bautista@example.com', '02-8003-1003', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000003', 1, '2025-09-27 15:56:08', NULL, NULL),
(25, 'Ana', 'D', 'Dizon', '104', 'Justice Ave 4', 'NCR', 'Manila', 'Barangay 4', '1104', 'ana.dizon@example.com', '02-8004-1004', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000004', 1, '2025-09-26 15:56:08', NULL, NULL),
(26, 'Carlo', 'E', 'Reyes', '105', 'Justice Ave 5', 'NCR', 'Makati', 'Barangay 5', '1105', 'carlo.reyes@example.com', '02-8005-1005', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000005', 1, '2025-09-25 15:56:08', NULL, NULL),
(27, 'Liza', 'F', 'Garcia', '106', 'Justice Ave 6', 'NCR', 'Quezon City', 'Barangay 6', '1106', 'liza.garcia@example.com', '02-8006-1006', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000006', 1, '2025-09-24 15:56:08', NULL, NULL),
(28, 'Miguel', 'G', 'Soriano', '107', 'Justice Ave 7', 'NCR', 'Manila', 'Barangay 7', '1107', 'miguel.soriano@example.com', '02-8007-1007', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000007', 1, '2025-09-23 15:56:08', NULL, NULL),
(29, 'Andrea', 'H', 'Lim', '108', 'Justice Ave 8', 'NCR', 'Makati', 'Barangay 8', '1108', 'andrea.lim@example.com', '02-8008-1008', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000008', 1, '2025-09-22 15:56:08', NULL, NULL),
(30, 'Paulo', 'I', 'Aquino', '109', 'Justice Ave 9', 'NCR', 'Quezon City', 'Barangay 9', '1109', 'paulo.aquino@example.com', '02-8009-1009', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000009', 1, '2025-09-21 15:56:08', NULL, NULL),
(31, 'Katrina', 'J', 'Mendoza', '110', 'Justice Ave 10', 'NCR', 'Manila', 'Barangay 10', '1110', 'katrina.mendoza@example.com', '02-8010-1010', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000010', 1, '2025-09-20 15:56:08', NULL, NULL),
(32, 'Roberto', 'K', 'Villanueva', '111', 'Justice Ave 11', 'NCR', 'Makati', 'Barangay 11', '1111', 'roberto.villanueva@example.com', '02-8011-1011', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000011', 1, '2025-09-19 15:56:08', NULL, NULL),
(33, 'Patricia', 'L', 'Mercado', '112', 'Justice Ave 12', 'NCR', 'Quezon City', 'Barangay 12', '1112', 'patricia.mercado@example.com', '02-8012-1012', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000012', 1, '2025-09-18 15:56:08', NULL, NULL),
(34, 'Ramon', 'M', 'Castillo', '113', 'Justice Ave 13', 'NCR', 'Manila', 'Barangay 13', '1113', 'ramon.castillo@example.com', '02-8013-1013', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000013', 1, '2025-09-17 15:56:08', NULL, NULL),
(35, 'Sofia', 'N', 'Navarro', '114', 'Justice Ave 14', 'NCR', 'Makati', 'Barangay 14', '1114', 'sofia.navarro@example.com', '02-8014-1014', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000014', 1, '2025-09-16 15:56:08', NULL, NULL),
(36, 'Kevin', 'O', 'Delgado', '115', 'Justice Ave 15', 'NCR', 'Quezon City', 'Barangay 15', '1115', 'kevin.delgado@example.com', '02-8015-1015', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000015', 1, '2025-09-15 15:56:08', NULL, NULL),
(37, 'Jasmine', 'P', 'Sarmiento', '116', 'Justice Ave 16', 'NCR', 'Manila', 'Barangay 16', '1116', 'jasmine.sarmiento@example.com', '02-8016-1016', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000016', 1, '2025-09-14 15:56:08', NULL, NULL),
(38, 'Luis', 'Q', 'Fernandez', '117', 'Justice Ave 17', 'NCR', 'Makati', 'Barangay 17', '1117', 'luis.fernandez@example.com', '02-8017-1017', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000017', 1, '2025-09-13 15:56:08', NULL, NULL),
(39, 'Bianca', 'R', 'Cruz', '118', 'Justice Ave 18', 'NCR', 'Quezon City', 'Barangay 18', '1118', 'bianca.cruz@example.com', '02-8018-1018', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000018', 1, '2025-09-12 15:56:08', NULL, NULL),
(40, 'Noel', 'S', 'Miranda', '119', 'Justice Ave 19', 'NCR', 'Manila', 'Barangay 19', '1119', 'noel.miranda@example.com', '02-8019-1019', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000019', 1, '2025-09-11 15:56:08', NULL, NULL),
(41, 'Erika', 'T', 'Vergara', '120', 'Justice Ave 20', 'NCR', 'Makati', 'Barangay 20', '1120', 'erika.vergara@example.com', '02-8020-1020', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000020', 1, '2025-09-10 15:56:08', NULL, NULL),
(42, 'Arman', 'U', 'Torres', '121', 'Justice Ave 21', 'NCR', 'Quezon City', 'Barangay 21', '1121', 'arman.torres@example.com', '02-8021-1021', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000021', 1, '2025-09-09 15:56:08', NULL, NULL),
(43, 'Celine', 'V', 'Santiago', '122', 'Justice Ave 22', 'NCR', 'Manila', 'Barangay 22', '1122', 'celine.santiago@example.com', '02-8022-1022', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000022', 1, '2025-09-08 15:56:08', NULL, NULL),
(44, 'Victor', 'W', 'De Leon', '123', 'Justice Ave 23', 'NCR', 'Makati', 'Barangay 23', '1123', 'victor.deleon@example.com', '02-8023-1023', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000023', 1, '2025-09-07 15:56:08', NULL, NULL),
(45, 'Hannah', 'X', 'Tan', '124', 'Justice Ave 24', 'NCR', 'Quezon City', 'Barangay 24', '1124', 'hannah.tan@example.com', '02-8024-1024', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000024', 1, '2025-09-06 15:56:08', NULL, NULL),
(46, 'Patrick', 'Y', 'Go', '125', 'Justice Ave 25', 'NCR', 'Manila', 'Barangay 25', '1125', 'patrick.go@example.com', '02-8025-1025', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000025', 1, '2025-09-05 15:56:08', NULL, NULL),
(47, 'Trisha', 'Z', 'Ong', '126', 'Justice Ave 26', 'NCR', 'Makati', 'Barangay 26', '1126', 'trisha.ong@example.com', '02-8026-1026', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000026', 1, '2025-09-04 15:56:08', NULL, NULL),
(48, 'Alvin', 'A', 'Chua', '127', 'Justice Ave 27', 'NCR', 'Quezon City', 'Barangay 27', '1127', 'alvin.chua@example.com', '02-8027-1027', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000027', 1, '2025-09-03 15:56:08', NULL, NULL),
(49, 'Monique', 'B', 'Uy', '128', 'Justice Ave 28', 'NCR', 'Manila', 'Barangay 28', '1128', 'monique.uy@example.com', '02-8028-1028', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000028', 1, '2025-09-02 15:56:08', NULL, NULL),
(50, 'Gerard', 'C', 'Co', '129', 'Justice Ave 29', 'NCR', 'Makati', 'Barangay 29', '1129', 'gerard.co@example.com', '02-8029-1029', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000029', 1, '2025-09-01 15:56:08', NULL, NULL),
(51, 'Denise', 'D', 'Sy', '130', 'Justice Ave 30', 'NCR', 'Quezon City', 'Barangay 30', '1130', 'denise.sy@example.com', '02-8030-1030', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000030', 1, '2025-08-31 15:56:08', NULL, NULL),
(52, 'Arthur', 'E', 'Cabrera', '131', 'Justice Ave 31', 'NCR', 'Manila', 'Barangay 31', '1131', 'arthur.cabrera@example.com', '02-8031-1031', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000031', 1, '2025-08-30 15:56:08', NULL, NULL),
(53, 'Kaye', 'F', 'Lao', '132', 'Justice Ave 32', 'NCR', 'Makati', 'Barangay 32', '1132', 'kaye.lao@example.com', '02-8032-1032', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000032', 1, '2025-08-29 15:56:08', NULL, NULL),
(54, 'Nathaniel', 'G', 'Pineda', '133', 'Justice Ave 33', 'NCR', 'Quezon City', 'Barangay 33', '1133', 'nathaniel.pineda@example.com', '02-8033-1033', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000033', 1, '2025-08-28 15:56:08', NULL, NULL),
(55, 'Charlene', 'H', 'Barrios', '134', 'Justice Ave 34', 'NCR', 'Manila', 'Barangay 34', '1134', 'charlene.barrios@example.com', '02-8034-1034', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000034', 1, '2025-08-27 15:56:08', NULL, NULL),
(56, 'Dominic', 'I', 'Palma', '135', 'Justice Ave 35', 'NCR', 'Makati', 'Barangay 35', '1135', 'dominic.palma@example.com', '02-8035-1035', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000035', 1, '2025-08-26 15:56:08', NULL, NULL),
(57, 'Raine', 'J', 'Salcedo', '136', 'Justice Ave 36', 'NCR', 'Quezon City', 'Barangay 36', '1136', 'raine.salcedo@example.com', '02-8036-1036', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000036', 1, '2025-08-25 15:56:08', NULL, NULL),
(58, 'Francis', 'K', 'Manalo', '137', 'Justice Ave 37', 'NCR', 'Manila', 'Barangay 37', '1137', 'francis.manalo@example.com', '02-8037-1037', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000037', 1, '2025-08-24 15:56:08', NULL, NULL),
(59, 'Pia', 'L', 'Abad', '138', 'Justice Ave 38', 'NCR', 'Makati', 'Barangay 38', '1138', 'pia.abad@example.com', '02-8038-1038', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000038', 1, '2025-08-23 15:56:08', NULL, NULL),
(60, 'Jomar', 'M', 'Magno', '139', 'Justice Ave 39', 'NCR', 'Quezon City', 'Barangay 39', '1139', 'jomar.magno@example.com', '02-8039-1039', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000039', 1, '2025-08-22 15:56:08', NULL, NULL),
(61, 'Rhea', 'N', 'Dominguez', '140', 'Justice Ave 40', 'NCR', 'Manila', 'Barangay 40', '1140', 'rhea.dominguez@example.com', '02-8040-1040', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000040', 1, '2025-08-21 15:56:08', NULL, NULL),
(62, 'Cedric', 'O', 'Ponce', '141', 'Justice Ave 41', 'NCR', 'Makati', 'Barangay 41', '1141', 'cedric.ponce@example.com', '02-8041-1041', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000041', 1, '2025-08-20 15:56:08', NULL, NULL),
(63, 'Lovely Ann', 'P', 'Perez', '142', 'Justice Ave 42', 'NCR', 'Quezon City', 'Barangay 42', '1142', 'lovelyann.perez@example.com', '02-8042-1042', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000042', 1, '2025-08-19 15:56:08', NULL, NULL),
(64, 'Jericho', 'Q', 'Ramos', '143', 'Justice Ave 43', 'NCR', 'Manila', 'Barangay 43', '1143', 'jericho.ramos@example.com', '02-8043-1043', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000043', 1, '2025-08-18 15:56:08', NULL, NULL),
(65, 'Kristine', 'R', 'Evangelista', '144', 'Justice Ave 44', 'NCR', 'Makati', 'Barangay 44', '1144', 'kristine.evangelista@example.com', '02-8044-1044', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000044', 1, '2025-08-17 15:56:08', NULL, NULL),
(66, 'Darwin', 'S', 'Lagman', '145', 'Justice Ave 45', 'NCR', 'Quezon City', 'Barangay 45', '1145', 'darwin.lagman@example.com', '02-8045-1045', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000045', 1, '2025-08-16 15:56:08', NULL, NULL),
(67, 'Shiela', 'T', 'Bautista', '146', 'Justice Ave 46', 'NCR', 'Manila', 'Barangay 46', '1146', 'shiela.bautista@example.com', '02-8046-1046', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000046', 1, '2025-08-15 15:56:08', NULL, NULL),
(68, 'Marvin', 'U', 'Pascual', '147', 'Justice Ave 47', 'NCR', 'Makati', 'Barangay 47', '1147', 'marvin.pascual@example.com', '02-8047-1047', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000047', 1, '2025-08-14 15:56:08', NULL, NULL),
(69, 'Janine', 'V', 'Valdez', '148', 'Justice Ave 48', 'NCR', 'Quezon City', 'Barangay 48', '1148', 'janine.valdez@example.com', '02-8048-1048', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000048', 1, '2025-08-13 15:56:08', NULL, NULL),
(70, 'Rico', 'W', 'Santos', '149', 'Justice Ave 49', 'NCR', 'Manila', 'Barangay 49', '1149', 'rico.santos@example.com', '02-8049-1049', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000049', 1, '2025-08-12 15:56:08', NULL, NULL),
(71, 'Elena', 'X', 'Roxas', '150', 'Justice Ave 50', 'NCR', 'Makati', 'Barangay 50', '1150', 'elena.roxas@example.com', '02-8050-1050', '$2y$10$2jJ9u9Aq.FAKEFAKEFAKE4K8N2uM8h3QjF6n0F', '+63 908 1000050', 1, '2025-08-11 15:56:08', NULL, NULL),
(72, 'Jayson', 'J', 'Tampos', '10', 'Kahit', 'Cavite', 'Imus City', 'Anabu I-B', '4121', 'clydeetampson@gmail.com', '2323232322', '$2y$10$NmOAnUPpSq5jd1EhnSgpt.V.4gyrSPf1t.HpWQg9YHnprGj3eKBwm', '09217477730', 1, '2025-10-03 14:45:58', NULL, NULL),
(73, 'Ian Wendel', 'M', 'Cleofas', '123', 'Manunggal', 'Metro Manila', 'Quezon City', 'Alicia', '1105', 'iancleofas96@gmail.com', '11111111', '$2y$10$Ltx41zqncYVFzUz9/5QCLOeJhj.3V7BMbY.5EJHfFH1Enxl0NuE0K', '09062639094', 1, '2025-11-02 15:35:47', NULL, NULL),
(74, 'Demon', 'D', 'Yawa', '12', 'Victory ace', 'Metro Manila', 'Pasig', 'Manggahan', '1611', 'iancleofas1@gmail.com', '12312311111', '$2y$10$a0nmr0vfeqAv.J.KyMRg5uyBZ0eeX8f51X7gu5.TV4.BebQ0BF5wa', '09062639094', 1, '2025-11-02 16:09:51', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `place_of_birth` varchar(255) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `civil_status` enum('Single','Married','Divorced','Widowed') DEFAULT NULL,
  `date_of_hire` date NOT NULL,
  `position` varchar(255) DEFAULT NULL,
  `role` enum('Attorney','Secretary','Admin') NOT NULL,
  `area_of_expertise` varchar(255) DEFAULT NULL,
  `workcontactnumber` varchar(20) DEFAULT NULL,
  `workemail` varchar(255) DEFAULT NULL,
  `personalcontactnumber` varchar(20) DEFAULT NULL,
  `mailing_address` text DEFAULT NULL,
  `personalemail` varchar(255) DEFAULT NULL,
  `tin` varchar(50) DEFAULT NULL,
  `social_security_number` varchar(50) DEFAULT NULL,
  `philhealth_number` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `ibp_number` varchar(50) DEFAULT NULL,
  `bar_admission_date` date DEFAULT NULL,
  `college_university` varchar(255) DEFAULT NULL,
  `year_graduated_college` year(4) DEFAULT NULL,
  `law_school` varchar(255) DEFAULT NULL,
  `year_graduated_law` year(4) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `emergency_contact_name` varchar(255) DEFAULT NULL,
  `emergency_contact_relationship` varchar(100) DEFAULT NULL,
  `emergency_contact_number` varchar(20) DEFAULT NULL,
  `profile_picture` blob DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `full_name`, `date_of_birth`, `place_of_birth`, `gender`, `civil_status`, `date_of_hire`, `position`, `role`, `area_of_expertise`, `workcontactnumber`, `workemail`, `personalcontactnumber`, `mailing_address`, `personalemail`, `tin`, `social_security_number`, `philhealth_number`, `password`, `ibp_number`, `bar_admission_date`, `college_university`, `year_graduated_college`, `law_school`, `year_graduated_law`, `about`, `emergency_contact_name`, `emergency_contact_relationship`, `emergency_contact_number`, `profile_picture`, `created_at`, `address`) VALUES
(1, 'Admin', '2025-03-12', 'asdasd', 'Male', 'Single', '2025-03-05', 'Admin', 'Admin', 'Litigation', '23123', 'admin@gmail.com', '1231245124', '10 Don Matias Street, Don Antonio Height South', 'tagakasdas@gmail.com', '123123', '123123', '412412', '$2y$10$WmnvXTbOA.p7ZmUPwjpzIeluJWXnjEEWJMR9wTlBGQaSzUQ5OgOpe', '123123', '2025-03-04', '123123123', '2020', 'asdasd', '2020', '', 'asdasd ', 'asdasdasd', '213124123412', 0x75706c6f6164732f70726f66696c655f363931343933656462643339342e706e67, '2025-03-31 15:14:18', ''),
(2029, 'Roberto Cruz', '1988-11-02', 'Makati City', 'Male', 'Single', '2023-04-25', 'Attorney', 'Attorney', 'Corporate', '09170245801', 'roberto.cruz@gmail.com', '09271587301', 'Unit 1, 123 Law St, Makati City', 'robertocruz01@gmail.com', '542857293', '3483926641', '273850123742', '$2y$10$fjYMe0vgCGkngxR8b0aWi.s9hflNbCsJ20mC0S59Ya3EPmWs41X8i', '723892', '2017-02-01', 'University of the Philippines', '2011', 'Ateneo Law School', '2015', 'Atty. Roberto Cruz practices primarily in civil litigation, labor, and contracts. He&rsquo;s known for thorough preparation, strategic negotiation, and timely updates that keep clients confident and informed. Roberto blends meticulous research with a practical, solutions-oriented approach&mdash;aiming to resolve disputes efficiently while protecting long-term interests. He values professionalism, clear documentation, and respectful advocacy in and out of court.', 'Andy Cruz', 'Sibling', '09052005601', 0x75706c6f6164732f70726f66696c655f363931353031333535323931372e706e67, '2025-09-30 15:56:08', 'Blk 1 Lot 51, Makati City, PH'),
(2030, 'Maria Santos', '1993-03-22', 'Quezon City', 'Female', 'Single', '2023-05-06', 'Associate Attorney', 'Attorney', 'Family', '09172339202', 'maria.santos@gmail.com', '09271000442', 'Unit 2, 123 Cross St, QC', 'mariasantos02@gmail.com', '917283262', '8293671234', '823648293212', '$2y$10$hQ/u1KHDffSSztf3PXVsoObLKsIsEfYjnxhI74mlhKkfv2ysIq/OC', '823752', '2016-10-04', 'Polytechnic University of the Philippines', '2012', 'Far Eastern University', '2016', 'Atty. Maria Santos focuses on civil litigation, family law, and contracts. She&rsquo;s known for thorough preparation, calm courtroom presence, and honest, solutions-oriented advice. Maria keeps clients informed with concise updates and sets realistic timelines while pursuing the most efficient path to resolution.', 'Jojo Santos', 'Father', '09052000002', 0x75706c6f6164732f70726f66696c655f363931353031343866303033662e706e67, '2025-09-30 15:56:08', 'Blk 2 Lot 52, Quezon City, PH'),
(2031, 'Jose Bautista', '1985-08-10', 'Paranaque City', 'Male', 'Married', '2014-05-17', 'Senior Lawyer', 'Attorney', 'Labor', '09178540203', 'jose.bautista@gmail.com', '09271430003', '9 Arayat Street, Paranaque City', 'josebautista03@gmail.com', '723627544', '2343923823', '826548293774', '$2y$10$JG/K9O1pP5wlSn9uL1XmfODlXuobPCT7OLWPo8XUJbeTFrkuV5Q76', '652934', '2010-06-06', 'University of the Philippines', '2005', 'University of the Philippines', '2009', 'Atty. Jose Bautista brings years of courtroom and advisory experience to civil, labor, and commercial matters. He&rsquo;s recognized for meticulous preparation, practical strategy, and professional conduct that earns the trust of clients and respect of peers. Jose communicates clearly, sets realistic timelines, and pursues efficient resolutions without compromising results.', 'Christina Bautista', 'Wife', '09152241603', 0x75706c6f6164732f70726f66696c655f363931353031363230333437662e706e67, '2025-09-30 15:56:08', '9 Arayat Street, Paranaque City'),
(2032, 'Angela Reyes', '1996-12-28', 'Manila', 'Female', 'Single', '2023-05-28', 'Associate', 'Attorney', 'Criminal', '09170173664', 'angela.reyes@gmail.com', '09271088004', 'Lot 3, Paredes Street, Sampaloc, Manila', 'a_reyes04@gmail.com', '643227836', '8743355312', '287682451791', '$2y$10$daVyvDQD8hZjJZS7mjDireZb4CGv3Q7SucYiSvlCNI2O5.oaCbHMW', '642387', '2019-02-07', 'San Beda College', '2014', 'San Beda College', '2018', 'Atty. Angela Reyes is a new yet driven practitioner focused on criminal defense. She is known for thorough research, organized evidence review, and practical strategies that keep clients informed at every step. Angela&rsquo;s steady work ethic and attention to detail help her spot issues early and build focused, cost-effective defenses.', 'Pedro Reyes', 'Father', '09952251204', 0x75706c6f6164732f70726f66696c655f363931353031373533336464662e706e67, '2025-09-30 15:56:08', 'Lot 3, Paredes Street, Sampaloc, Manila'),
(2033, 'Daniel Mendoza', '1990-05-17', 'Quezon City', 'Male', 'Single', '2023-06-08', 'Associate', 'Attorney', 'Tax', '09452231135', 'daniel.mendoza@gmail.com', '09622231255', 'Sunrise Condominium Building 1 226 Ortigas Avenue Greenhills, San Juan', 'danielmendoza@gmail.com', '593847216', '7401285936', '981234560987', '$2y$10$NSYo8PwRMhKqF.CEQgW5G.U1xIRmBdCcJC.RP.p5QWaaOqb7BWb0a', '420713', '2015-10-10', 'University of Santo Tomas', '2012', 'University of Santo Tomas', '2016', 'Atty. Daniel Mendoza focuses on tax planning, audits, and dispute resolution for individuals and SMEs. He&rsquo;s known for meticulous analysis, clear documentation, and pragmatic strategies that lower risk and cost. Daniel explains complex rules in plain language, sets realistic timelines, and represents clients professionally before the BIR and appellate bodies.', 'EC Person 5', 'Sibling', '+63 905 200 0005', 0x75706c6f6164732f70726f66696c655f363931353031613039623365322e706e67, '2025-09-30 15:56:08', 'Sunrise Condominium Building 1 226 Ortigas Avenue Greenhills, San Juan'),
(2035, 'Liza Garcia', '1985-02-21', 'Manila', 'Female', 'Single', '2023-06-30', 'Secretary', 'Secretary', '—', '09172401107', 'sec.liza@gmail.com', '09271064007', '5 Tuazon Ave. Portrero, Malabon', 'lizagarcia@gmail.com', '184396527', '6395271840', '560987341256', '$2y$10$NKLRtB/fS57adjaESUQ29uYnZIVGDQXnED1XTAHIYEH2fareRyhwC', '135842', NULL, 'Polytechnic University of the Philippines', '2007', 'N/A', '2007', 'Liza Garcia has served as the firm’s secretary for many years, earning a reputation for accuracy, discretion, and dependable coordination. She manages schedules, documents, and client communications with organized systems and steady follow-through, ensuring deadlines are met and the office runs smoothly every day.', 'Mark Garcia', 'Husband', '09052340237', 0x68747470733a2f2f7669612e706c616365686f6c6465722e636f6d2f38307838302e706e673f746578743d45, '2025-09-30 15:56:08', '5 Tuazon Ave. Portrero, Malabon'),
(2036, 'Mark Dizon', '1996-07-11', 'Makati City', 'Male', 'Single', '2019-07-11', 'Secretary', 'Secretary', '—', '0917 000 0008', 'sec.dizon@gmail.com', '0927 100 0008', 'Lot 3 Tierra Verde Subd., Manggahan, Pasig City', 'markdizon@gmail.com', '972561438', '5084937621', '713469825014', '$2y$10$1s3.uDNs1xpJCb041itnYuRvSkfwGftKiUi4gkozvi8UgiR82cpvK', '908431', NULL, 'University of the Philippines', '2018', 'University of the Philippines', '2018', 'Mark Dizon is a respectful, approachable secretary who brings fresh energy to the front office. He organizes schedules, prepares documents, and coordinates client communications with care and attention to detail. Known for his friendly demeanor and quick follow-through, Mark helps keep the team on track while ensuring visitors feel welcome.', 'Grace Dizon', 'Mother', '09052000008', 0x68747470733a2f2f7669612e706c616365686f6c6465722e636f6d2f38307838302e706e673f746578743d45, '2025-09-30 15:56:08', 'Lot 3 Tierra Verde Subd., Manggahan, Pasig City'),
(2037, 'Nestor Alvarez', '1988-11-29', 'Valenzuela', 'Male', 'Married', '2017-07-22', 'Senior Lawyer', 'Attorney', 'Crime', '09170025009', 'nestor.alvarez@gmail.com', '09271026009', 'Unit 9 Metro Sotanghon Industrial Compound, P. Lanozo Street, Valenzuela', 'nestoralvarez@gmail.com', '346829175', '9027546183', '624590137846', '$2y$10$jxDh.UPHt5.ZkMZyGUydDe/c328BjRufOjm3qOdj0EQtN6jmtJGMe', '571062', '0000-00-00', 'Ateneo de Manila University', '2010', 'Ateneo de Manila University', '2014', 'Atty. Nestor Alvarez brings decades of experience to high-stakes civil, labor, and commercial cases. Well known for meticulous preparation and practical strategy, he communicates clearly, sets realistic timelines, and delivers consistent, professional results. Clients and peers alike value his integrity, courtroom poise, and business-minded problem solving.', 'Hannah Alvarez', 'Wife', '09052132409', 0x75706c6f6164732f70726f66696c655f363931353031316362393137662e706e67, '2025-09-30 15:56:08', 'Unit 9 Metro Sotanghon Industrial Compound, P. Lanozo Street, Valenzuela');

-- --------------------------------------------------------

--
-- Table structure for table `pending_registrations`
--

CREATE TABLE `pending_registrations` (
  `id` int(11) NOT NULL,
  `token` char(64) NOT NULL,
  `email` varchar(254) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_initial` char(1) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `bldg_no` varchar(10) NOT NULL,
  `street` varchar(100) NOT NULL,
  `region` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `barangay` varchar(100) NOT NULL,
  `zip_code` char(4) NOT NULL,
  `home_office_no` varchar(11) DEFAULT NULL,
  `cellphone_no` varchar(11) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `agreed_to_terms` tinyint(1) NOT NULL DEFAULT 0,
  `expires_at` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pending_registrations`
--

INSERT INTO `pending_registrations` (`id`, `token`, `email`, `first_name`, `middle_initial`, `last_name`, `bldg_no`, `street`, `region`, `city`, `barangay`, `zip_code`, `home_office_no`, `cellphone_no`, `password_hash`, `agreed_to_terms`, `expires_at`, `created_at`) VALUES
(1, 'eeba99c09dd2322ebb081c9f1427ce7faf968f4c844e1cff248bb22ef7093186', 'clydeetampson@gmail.com', 'Jayson', 'J', 'Tampos', '11', 'Kahit', 'Cavite', 'Naic', 'Longos', '4110', '2323232323', '09217477730', '$argon2id$v=19$m=65536,t=4,p=1$WTdnMGVKdVZjRVVlUjNROQ$7lMr6Dp7nKa1MntHMiSPJAvNFUBf4M2Kf7VKhX26AA8', 1, 1759505536, '2025-10-03 14:32:16'),
(2, '625bc64fadf2774c279d678677cd0a66ff9234c78364610641efd2aac5639b0c', 'clydeetampson@gmail.com', 'Jayson', 'J', 'Tampos', '11', 'Kahit', 'Cavite', 'Naic', 'Longos', '4110', '2323232323', '09217477730', '$argon2id$v=19$m=65536,t=4,p=1$YkdNZ0xwNWhJRHc0Uzhhbg$YtlzIE+Euni/oMYohze4IeM4Uvq2QxEuRM0qAH9KCwI', 1, 1759505954, '2025-10-03 14:39:14'),
(4, 'ea832a7f0165e6e4d7273f8966cde92a044c6e1ab5e0da5cb53740cbbb9e0dd9', 'iancleofas96@gmail.com', 'Ian Wendel', 'M', 'Cleofas', '123', 'Manunggal', 'Metro Manila', 'Quezon City', 'Alicia', '1105', '11111111', '09062639094', '$argon2id$v=19$m=65536,t=4,p=1$aDVpUHUxT0xYUWdSd0ZPRA$8dGYo1ftkk7b3Me12qp3TXE+bTi+mBtiqQJbyoa8DE8', 1, 1762101238, '2025-11-02 15:33:58'),
(5, '9b3e5ed6651e4208925238a9eb11139c1aa0b2b30401cab11d8b78d3ca988e0b', 'iancleofas1@gmail.com', 'Ian Wendel', 'M', 'Cleofas', '23', 'Manunggal', 'Metro Manila', 'Quezon City', 'Balingasa', '1115', '11111111', '09062639094', '$argon2id$v=19$m=65536,t=4,p=1$UW16OGFsL2hmcVdrQjNRMA$IJamfMdGmrBrAv229ujhOl8a/6URWRFZOx3lLGeMlMQ', 1, 1762103303, '2025-11-02 16:08:23');

-- --------------------------------------------------------

--
-- Table structure for table `practice`
--

CREATE TABLE `practice` (
  `practice_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` blob DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `pr_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `practice`
--

INSERT INTO `practice` (`practice_id`, `title`, `description`, `image`, `alt_text`, `pr_created`) VALUES
(3, 'Data Privacy Law & Compliance', 'Expertise in Data Privacy Law and Regulatory Compliance. Our law firm, lawyers, and staff possess extensive experience in providing clients services to ensure compliance with Republic Act No. 10173...', 0x68747470733a2f2f7777772e70616b697374616e746f6461792e636f6d2e706b2f77702d636f6e74656e742f75706c6f6164732f323032342f31322f47616d6d612d32322e6a7067, 'Data Privacy Law', '2025-06-24 11:59:25');

-- --------------------------------------------------------

--
-- Table structure for table `queue`
--

CREATE TABLE `queue` (
  `queue_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `queue_number` int(11) NOT NULL,
  `status` enum('Waiting','In Progress','Completed','No-Show') DEFAULT 'Waiting',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reminders`
--

CREATE TABLE `reminders` (
  `reminder_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `reminder_sent` int(11) NOT NULL,
  `status` enum('Pending','Sent','Failed') DEFAULT 'Pending',
  `sent_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reminders`
--

INSERT INTO `reminders` (`reminder_id`, `appointment_id`, `reminder_sent`, `status`, `sent_at`) VALUES
(23, 1026, 0, 'Sent', '2025-11-03 08:03:33'),
(24, 1026, 1, 'Sent', '2025-11-03 08:03:35'),
(26, 1035, 0, 'Sent', '2025-11-04 16:40:55');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `client_id`, `rating`, `comment`, `created_at`) VALUES
(2, 56, 5, 'Professional, fast, and very accommodating. Highly recommended.', '2025-10-08 06:30:54'),
(3, 28, 5, 'Clear advice and smooth process from start to finish.', '2025-10-08 06:31:06'),
(4, 65, 4, 'Exceeded expectations—great communication and follow-through.', '2025-10-08 06:31:18'),
(5, 24, 5, 'Reliable, respectful, and results-driven. Will return.', '2025-10-08 06:39:55'),
(6, 27, 5, 'Good service overall; minor delay but resolved quickly.', '2025-11-04 14:10:44');

-- --------------------------------------------------------

--
-- Table structure for table `update`
--

CREATE TABLE `update` (
  `update_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `title` text NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `update`
--

INSERT INTO `update` (`update_id`, `date`, `title`, `description`) VALUES
(1, '2025-05-15', 'Banico Law Office Advocates for Stronger Data Privacy Measures at National Forum', 'Attorneys from Banico Law Office actively participated in the National Data Privacy Forum, advocating for stricter enforcement and clearer guidelines to protect Filipino citizens\' digital rights. Our firm remains committed to staying at the forefront of data privacy law and contributing to national policy development.'),
(2, '2025-05-05', 'Banico Law Secures Favorable Ruling for Local Business in Contract Dispute', 'Our litigation team successfully represented a local business in a complex contract dispute, ensuring a fair and just outcome for our client. This victory underscores our commitment to supporting local enterprises and providing effective legal solutions for commercial matters.');

-- --------------------------------------------------------

--
-- Table structure for table `wsua`
--

CREATE TABLE `wsua` (
  `content_id` int(11) NOT NULL,
  `content_title` text NOT NULL,
  `content_description` text NOT NULL,
  `content_subdesc` text NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wsua`
--

INSERT INTO `wsua` (`content_id`, `content_title`, `content_description`, `content_subdesc`, `created`) VALUES
(2, 'Trusted Since 1995', 'With over two decades of experience, Banico Law Office has served thousands.', 'Reputation built on integrity, professionalism, and results.', '2025-06-24 13:15:29'),
(3, 'Community Focused', 'We participate in local initiatives to spread legal awareness.', 'Empowering citizens through outreach programs and free consultations.', '2025-06-24 13:15:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `preferred_lawyer_id` (`preferred_lawyer_id`),
  ADD KEY `attorney_id` (`attorney_id`),
  ADD KEY `fk_client` (`client_id`),
  ADD KEY `idx_cancelled_by` (`cancelled_by_role`,`cancelled_by_id`),
  ADD KEY `idx_appt_capacity` (`appointment_date`,`time_slot`,`attorney_id`,`status`);

--
-- Indexes for table `appointment_tokens`
--
ALTER TABLE `appointment_tokens`
  ADD PRIMARY KEY (`token_id`),
  ADD UNIQUE KEY `uq_token` (`token`),
  ADD UNIQUE KEY `uq_appt_purpose_status` (`appointment_id`,`purpose`,`status`),
  ADD KEY `idx_appointment` (`appointment_id`),
  ADD KEY `idx_client` (`client_id`),
  ADD KEY `idx_employee` (`employee_id`),
  ADD KEY `idx_expires_at` (`expires_at`),
  ADD KEY `idx_date_slot` (`appointment_date`,`time_slot`);

--
-- Indexes for table `calendar_blackouts`
--
ALTER TABLE `calendar_blackouts`
  ADD PRIMARY KEY (`blackout_date`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`),
  ADD UNIQUE KEY `workemail` (`workemail`),
  ADD UNIQUE KEY `personalemail` (`personalemail`),
  ADD UNIQUE KEY `tin` (`tin`),
  ADD UNIQUE KEY `social_security_number` (`social_security_number`),
  ADD UNIQUE KEY `philhealth_number` (`philhealth_number`),
  ADD UNIQUE KEY `ibp_number` (`ibp_number`);

--
-- Indexes for table `pending_registrations`
--
ALTER TABLE `pending_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `email` (`email`),
  ADD KEY `expires_at` (`expires_at`);

--
-- Indexes for table `practice`
--
ALTER TABLE `practice`
  ADD PRIMARY KEY (`practice_id`);

--
-- Indexes for table `queue`
--
ALTER TABLE `queue`
  ADD PRIMARY KEY (`queue_id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `reminders`
--
ALTER TABLE `reminders`
  ADD PRIMARY KEY (`reminder_id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `idx_reviews_client_created` (`client_id`,`created_at`);

--
-- Indexes for table `update`
--
ALTER TABLE `update`
  ADD PRIMARY KEY (`update_id`);

--
-- Indexes for table `wsua`
--
ALTER TABLE `wsua`
  ADD PRIMARY KEY (`content_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1038;

--
-- AUTO_INCREMENT for table `appointment_tokens`
--
ALTER TABLE `appointment_tokens`
  MODIFY `token_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2040;

--
-- AUTO_INCREMENT for table `pending_registrations`
--
ALTER TABLE `pending_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `practice`
--
ALTER TABLE `practice`
  MODIFY `practice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `queue`
--
ALTER TABLE `queue`
  MODIFY `queue_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reminders`
--
ALTER TABLE `reminders`
  MODIFY `reminder_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `update`
--
ALTER TABLE `update`
  MODIFY `update_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `wsua`
--
ALTER TABLE `wsua`
  MODIFY `content_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`preferred_lawyer_id`) REFERENCES `employees` (`employee_id`),
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`attorney_id`) REFERENCES `employees` (`employee_id`),
  ADD CONSTRAINT `fk_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `appointment_tokens`
--
ALTER TABLE `appointment_tokens`
  ADD CONSTRAINT `fk_tok_appt` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tok_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tok_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `queue`
--
ALTER TABLE `queue`
  ADD CONSTRAINT `queue_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`) ON DELETE CASCADE;

--
-- Constraints for table `reminders`
--
ALTER TABLE `reminders`
  ADD CONSTRAINT `reminders_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`client_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
