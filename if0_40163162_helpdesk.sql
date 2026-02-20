-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql204.infinityfree.com
-- Generation Time: Feb 20, 2026 at 01:51 AM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_40163162_helpdesk`
--

-- --------------------------------------------------------

--
-- Table structure for table `attachments`
--

CREATE TABLE `attachments` (
  `id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `filepath` varchar(255) NOT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attachments`
--

INSERT INTO `attachments` (`id`, `ticket_id`, `filename`, `filepath`, `uploaded_by`, `uploaded_at`) VALUES
(1, 9, 'c08ab717-57f1-4b57-8961-8a5c36f58b56.jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56.jpg', 2, '2025-10-09 02:27:36'),
(2, 10, 'c08ab717-57f1-4b57-8961-8a5c36f58b56.jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56.jpg', 2, '2025-10-09 02:27:43'),
(3, 11, 'c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 2, '2025-10-09 02:29:01'),
(4, 12, 'c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 2, '2025-10-09 02:29:44'),
(5, 13, 'c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 2, '2025-10-09 02:29:54'),
(6, 14, 'c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 2, '2025-10-09 02:30:46'),
(7, 15, 'c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 2, '2025-10-09 02:30:47'),
(8, 16, 'c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 2, '2025-10-09 02:30:48'),
(9, 17, 'c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 2, '2025-10-09 02:31:27'),
(10, 18, 'c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56 (1).jpg', 2, '2025-10-09 02:33:11'),
(11, 19, 'CABANSAG-OT-September-8-24-2025.pdf', 'uploads/CABANSAG-OT-September-8-24-2025.pdf', 2, '2025-10-09 02:43:54'),
(12, 20, 'CABAR-OT-September-25-October-7-2025.pdf', 'uploads/CABAR-OT-September-25-October-7-2025.pdf', 2, '2025-10-09 02:44:50'),
(13, 21, 'muichiro-tokito-3840x2160-16957.jpg', 'uploads/muichiro-tokito-3840x2160-16957.jpg', 2, '2025-10-09 02:50:41'),
(14, 22, 'form cctv.pdf', 'uploads/form cctv.pdf', 2, '2025-10-09 05:08:51'),
(15, 23, 'c08ab717-57f1-4b57-8961-8a5c36f58b56 (1) (3).jpg', 'uploads/c08ab717-57f1-4b57-8961-8a5c36f58b56 (1) (3).jpg', 2, '2025-10-09 05:42:47'),
(16, 24, 'Screenshot 2025-10-09 143252.png', 'uploads/Screenshot 2025-10-09 143252.png', 2, '2025-10-09 06:33:01'),
(17, 25, 'DECK_MINI BRIDGE 1_sub1_20251007085057.jpg', 'uploads/DECK_MINI BRIDGE 1_sub1_20251007085057.jpg', 2, '2025-10-14 05:58:01'),
(18, 26, '10729094.png', 'uploads/10729094.png', 13, '2025-10-14 06:20:07'),
(19, 27, 'asset_stickers (2).pdf', 'uploads/asset_stickers (2).pdf', 2, '2025-10-29 01:06:48'),
(20, 28, 'asset_stickers (46).pdf', 'uploads/asset_stickers (46).pdf', 2, '2025-10-29 01:10:40'),
(21, 29, 'assets_export (1).xlsx', 'uploads/assets_export (1).xlsx', 2, '2025-10-29 01:11:39'),
(22, 38, 'Screenshot 2025-10-09 143252.png', 'uploads/Screenshot 2025-10-09 143252.png', 2, '2025-10-29 03:20:55');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `old_value` text DEFAULT NULL,
  `new_value` text DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `ticket_id`, `user_id`, `action`, `old_value`, `new_value`, `timestamp`) VALUES
(1, 1, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-05 09:21:33'),
(2, 2, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-05 10:12:28'),
(3, 3, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-05 10:52:45'),
(4, 3, 1, 'Status Change', 'open', 'closed', '2025-10-05 10:52:52'),
(5, 3, 1, 'Status Change', 'closed', 'assigned', '2025-10-05 10:57:07'),
(6, 3, 1, 'Status Change', 'assigned', 'closed', '2025-10-05 10:57:12'),
(7, 2, 1, 'Status Change', 'open', 'assigned', '2025-10-06 04:25:05'),
(8, 5, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-06 05:05:48'),
(9, 5, 1, 'Department Change', 'IT', 'HR', '2025-10-06 05:07:20'),
(10, 5, 1, 'Assignment Change', 'admin', 'Unassigned', '2025-10-06 05:07:33'),
(11, 5, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-06 05:08:40'),
(12, 4, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-06 05:40:09'),
(13, 6, 1, 'Status Change', 'open', 'assigned', '2025-10-06 06:13:38'),
(14, 6, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-06 06:13:38'),
(15, 6, 1, 'Status Change', 'assigned', 'closed', '2025-10-06 06:15:08'),
(16, 5, 1, 'Status Change', 'open', 'closed', '2025-10-09 01:03:26'),
(17, 4, 1, 'Status Change', 'open', 'assigned', '2025-10-09 01:55:53'),
(18, 1, 1, 'Status Change', 'open', 'closed', '2025-10-09 02:15:43'),
(19, 1, 1, 'Status Change', 'open', 'closed', '2025-10-09 02:15:53'),
(20, 7, 1, 'Status Change', 'open', 'closed', '2025-10-09 02:15:59'),
(21, 1, 1, 'Status Change', 'open', 'assigned', '2025-10-09 02:16:11'),
(22, 4, 1, 'Status Change', 'assigned', 'closed', '2025-10-09 02:16:20'),
(23, 2, 1, 'Status Change', 'assigned', 'closed', '2025-10-09 02:16:34'),
(24, 1, 1, 'Status Change', 'open', 'closed', '2025-10-09 02:16:40'),
(25, 1, 1, 'Status Change', 'open', 'closed', '2025-10-09 02:16:41'),
(26, 1, 1, 'Status Change', 'open', 'closed', '2025-10-09 02:16:41'),
(27, 1, 1, 'Status Change', 'open', 'closed', '2025-10-09 02:16:42'),
(28, 1, 1, 'Status Change', 'open', 'closed', '2025-10-09 02:16:42'),
(29, 1, 1, 'Status Change', 'open', 'closed', '2025-10-09 02:16:53'),
(30, 14, 1, 'Status Change', 'open', 'assigned', '2025-10-09 03:10:23'),
(31, 24, 1, 'Status Change', 'open', 'closed', '2025-10-09 06:41:53'),
(32, 24, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-09 06:41:53'),
(33, 23, 1, 'Department Change', 'IT', 'HR', '2025-10-09 06:42:22'),
(34, 23, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-14 01:23:22'),
(35, 23, 1, 'Department Change', 'HR', 'IT', '2025-10-14 01:23:39'),
(36, 23, 1, 'Status Change', 'open', 'assigned', '2025-10-14 05:30:24'),
(37, 23, 1, 'Status Change', 'assigned', 'closed', '2025-10-14 05:30:52'),
(38, 22, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-14 05:47:17'),
(39, 25, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-14 05:58:30'),
(40, 27, 1, 'Assignment Change', 'Unassigned', 'felaaa', '2025-10-29 01:30:23'),
(41, 27, 1, 'Status Change', 'open', 'closed', '2025-10-29 01:30:37'),
(42, 27, 1, 'Consumed Time Calculated', 'Not set', '7.4 hours', '2025-10-29 01:30:37'),
(43, 29, 1, 'Status Change', 'open', 'assigned', '2025-10-29 01:32:49'),
(44, 29, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-29 01:32:49'),
(45, 37, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-29 03:06:22'),
(46, 37, 1, 'Department Change', NULL, 'IT', '2025-10-29 03:06:22'),
(47, 37, 1, 'Assignment Change', 'admin', 'felaaa', '2025-10-29 03:07:19'),
(48, 37, 1, 'Assignment Change', 'felaaa', 'admin', '2025-10-29 03:07:50'),
(49, 37, 1, 'Status Change', 'open', 'assigned', '2025-10-29 03:09:54'),
(50, 36, 1, 'Status Change', 'open', 'assigned', '2025-10-29 03:12:23'),
(51, 36, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-29 03:12:23'),
(52, 35, 1, 'Status Change', 'open', 'assigned', '2025-10-29 03:14:54'),
(53, 35, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-29 03:14:54'),
(54, 35, 1, 'Status Change', 'assigned', 'closed', '2025-10-29 03:15:08'),
(55, 35, 1, 'Consumed Time Calculated', 'Not set', '7.37 hours', '2025-10-29 03:15:08'),
(56, 36, 1, 'Status Change', 'assigned', 'closed', '2025-10-29 03:28:40'),
(57, 36, 1, 'Consumed Time Calculated', 'Not set', '7.54 hours', '2025-10-29 03:28:40'),
(58, 33, 1, 'Status Change', 'open', 'assigned', '2025-10-29 03:31:00'),
(59, 33, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-29 03:31:00'),
(60, 33, 1, 'Status Change', 'assigned', 'closed', '2025-10-29 03:31:06'),
(61, 33, 1, 'Consumed Time Calculated', 'Not set', '0 hours', '2025-10-29 03:31:07'),
(62, 38, 1, 'Status Change', 'open', 'assigned', '2025-10-29 04:09:05'),
(63, 38, 1, 'Assignment Change', 'Unassigned', 'admin', '2025-10-29 04:09:05');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(9, 'Account Access'),
(2, 'Billing'),
(6, 'CIS ISSUE'),
(3, 'General Inquiry'),
(8, 'Network / Connectivity'),
(7, 'Other / Miscellaneous'),
(10, 'Printer / Equipment'),
(1, 'Technical Support');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`) VALUES
(1, 'IT', 'Information Technology Support');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `author_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `ticket_id`, `user_id`, `message`, `timestamp`) VALUES
(1, 1, 2, 'try tesssssssssadcxascx', '2025-10-05 09:21:06'),
(2, 1, 1, 'asdsadasda', '2025-10-05 09:21:22'),
(3, 1, 2, 'dasfdasfasdf', '2025-10-05 09:21:49'),
(4, 1, 1, 'asdasdasd', '2025-10-05 09:22:03'),
(5, 1, 1, 'asdasdasdasdasdasd', '2025-10-05 09:22:53'),
(6, 1, 2, 'asdasdasdas', '2025-10-05 09:23:11'),
(7, 1, 1, 'asdasdasd', '2025-10-05 09:23:32'),
(8, 1, 2, 'asdasdasdasd', '2025-10-05 09:24:56'),
(9, 1, 2, 'asdasdasd', '2025-10-05 09:24:58'),
(10, 1, 1, 'hello', '2025-10-05 09:26:30'),
(11, 1, 1, 'asdasdasdxascxvfbnbnm,,', '2025-10-05 09:28:21'),
(12, 1, 2, 'kaching', '2025-10-05 09:28:57'),
(13, 1, 1, 'sadasdas', '2025-10-05 09:30:33'),
(14, 1, 1, 'asdasdwqw', '2025-10-05 09:31:01'),
(15, 1, 1, '21213', '2025-10-05 09:32:02'),
(16, 1, 1, 'asdasdasd', '2025-10-05 09:32:49'),
(17, 1, 2, 'adsad', '2025-10-05 09:33:35'),
(18, 1, 1, 'sdfsdfsdf', '2025-10-05 09:33:42'),
(19, 1, 2, 'asdas', '2025-10-05 09:34:38'),
(20, 1, 1, 'asdasd', '2025-10-05 09:34:42'),
(21, 1, 1, 'asdasdasdasd222', '2025-10-05 09:36:32'),
(22, 2, 1, 'asdsadasdasdasd', '2025-10-05 10:12:21'),
(23, 2, 2, 'afsddfasdsad', '2025-10-05 10:12:48'),
(24, 2, 2, 'asdasd', '2025-10-05 10:13:33'),
(25, 2, 2, 'asdasdas', '2025-10-05 10:14:43'),
(26, 2, 2, 'asdasdas', '2025-10-05 10:15:59'),
(27, 3, 2, 'asdsadasdasd', '2025-10-05 10:26:28'),
(28, 3, 1, 'sadsad', '2025-10-05 10:26:39'),
(29, 5, 1, 'jksdfajksdfajkjklasd', '2025-10-06 05:10:33'),
(30, 5, 2, 'asdas', '2025-10-06 05:10:46'),
(31, 5, 1, 'sadasdas', '2025-10-06 05:12:13'),
(32, 5, 2, 'asdasd', '2025-10-06 05:12:25'),
(33, 5, 1, 'asdasd', '2025-10-06 05:13:31'),
(34, 5, 1, 'asdasd', '2025-10-06 05:13:46'),
(35, 5, 1, 'asdasdasd', '2025-10-06 05:14:05'),
(36, 5, 1, 'sadsa', '2025-10-06 05:15:10'),
(37, 5, 2, 'asdsada', '2025-10-06 05:15:39'),
(38, 5, 1, 'asdasd', '2025-10-06 05:17:53'),
(39, 5, 2, 'asdasdasd', '2025-10-06 05:18:09'),
(40, 5, 2, 'l', '2025-10-06 05:22:14'),
(41, 5, 2, 'zxczxc', '2025-10-06 05:28:41'),
(42, 4, 1, 'asdasdasd', '2025-10-06 05:40:16'),
(43, 4, 2, 'asdasd', '2025-10-06 05:40:29'),
(44, 6, 1, '123', '2025-10-06 06:13:18'),
(45, 6, 1, '123', '2025-10-06 06:13:54'),
(46, 5, 2, 'fdsfsdfsd', '2025-10-06 08:49:30'),
(47, 4, 1, 'DSAdsaD', '2025-10-09 01:30:43'),
(48, 4, 2, 'asxXCAZDC', '2025-10-09 01:34:25'),
(49, 4, 1, 'ASDSADAS', '2025-10-09 01:36:04'),
(50, 4, 2, 'ASDASDASD', '2025-10-09 01:42:51'),
(51, 4, 2, 'ASDASD', '2025-10-09 01:47:58'),
(52, 4, 2, 'ASDASDASD', '2025-10-09 01:50:08'),
(53, 4, 1, 'SASDAASD', '2025-10-09 01:50:25'),
(54, 1, 1, 'zxczx', '2025-10-09 02:16:45'),
(55, 18, 1, 'asdsa', '2025-10-09 02:40:32'),
(56, 18, 2, 'dsadasd', '2025-10-09 02:40:39'),
(57, 18, 2, 'sadsadas', '2025-10-09 02:40:44'),
(58, 18, 2, 'sadsad', '2025-10-09 02:40:57'),
(59, 18, 1, 'asdsadasd', '2025-10-09 02:41:26'),
(60, 18, 2, 'asdsa', '2025-10-09 02:41:33'),
(61, 18, 2, 'sdaas', '2025-10-09 02:42:28'),
(62, 18, 2, 'asdsadasd', '2025-10-09 02:43:32'),
(63, 21, 2, 'sadasd', '2025-10-09 04:34:05'),
(64, 21, 2, 'sefd', '2025-10-09 04:34:32'),
(65, 22, 1, 'fgsssfdds', '2025-10-09 05:13:04'),
(66, 22, 2, 'sdfsdfdsf', '2025-10-09 05:13:11'),
(67, 22, 1, 'sdadasdasd', '2025-10-09 05:16:11'),
(68, 22, 1, 'asdasdasdas', '2025-10-09 05:17:55'),
(69, 22, 2, 'asdsadasdasd', '2025-10-09 05:18:09'),
(70, 22, 2, 'asdasdasasdasd', '2025-10-09 05:19:45'),
(71, 22, 1, 'ASDSADSA', '2025-10-09 05:20:06'),
(72, 22, 2, 'ASDDASDAS', '2025-10-09 05:22:16'),
(73, 22, 2, 'ASASASD', '2025-10-09 05:22:30'),
(74, 22, 2, 'sadasdasdasd', '2025-10-09 05:28:55'),
(75, 22, 2, 'asdsadsadasdsa', '2025-10-09 05:30:52'),
(76, 22, 1, 'asdasdasdasdsdsd', '2025-10-09 05:38:20'),
(77, 22, 1, 'asdasdasdas', '2025-10-09 05:38:28'),
(78, 22, 1, 'asdasdas', '2025-10-09 05:38:29'),
(79, 23, 1, 'asasdasdasdasd', '2025-10-09 05:55:18'),
(80, 24, 1, 'hellleo', '2025-10-09 06:41:46'),
(81, 23, 2, 'asdasdasd', '2025-10-14 04:53:18'),
(82, 23, 1, 'asdasdasdasdasda', '2025-10-14 05:18:49'),
(83, 23, 2, 'asdsadasdasdas', '2025-10-14 05:20:03'),
(84, 23, 1, 'asdasdsadas', '2025-10-14 05:26:02'),
(85, 23, 2, 'sdasdasdas', '2025-10-14 05:26:59'),
(86, 25, 1, 'hehehe', '2025-10-14 05:59:00'),
(87, 26, 13, 'NRERARARA', '2025-10-14 06:20:37'),
(88, 29, 1, 'wewewe', '2025-10-29 01:37:06'),
(89, 29, 1, 'hhhhh', '2025-10-29 01:39:37'),
(90, 29, 2, 'hnmbnmnbmbn', '2025-10-29 01:40:10'),
(91, 29, 2, 'hdfghdf', '2025-10-29 01:40:26'),
(92, 29, 1, 'fdsdfsdfsdfd', '2025-10-29 01:41:50'),
(93, 29, 2, 'asdasdas', '2025-10-29 01:41:58'),
(94, 29, 2, 'cvbcvb', '2025-10-29 01:42:49'),
(95, 29, 1, 'HJEYS\'', '2025-10-29 01:43:54'),
(96, 29, 2, 'ASDASD', '2025-10-29 01:43:58'),
(97, 29, 1, 'FGSFDF', '2025-10-29 01:44:03'),
(98, 29, 1, 'asdsadasdasd', '2025-10-29 01:45:33'),
(99, 29, 2, 'qweqw', '2025-10-29 01:45:36'),
(100, 29, 1, 'asdsadas', '2025-10-29 01:45:39'),
(101, 29, 2, 'hehehe', '2025-10-29 01:47:06'),
(102, 29, 1, 'cfbcvbvcbcv', '2025-10-29 01:47:16'),
(103, 29, 2, 'gdfgfdgdf', '2025-10-29 01:47:20'),
(104, 29, 1, 'cvbcvbcvb', '2025-10-29 01:47:24'),
(105, 29, 2, 'heryyyyy', '2025-10-29 01:49:41'),
(106, 29, 2, 'heryyyyy', '2025-10-29 01:49:41'),
(107, 29, 1, 'asdsadsa', '2025-10-29 01:49:49'),
(108, 29, 2, 'mwehehehe', '2025-10-29 01:49:56'),
(109, 29, 2, 'mwehehehe', '2025-10-29 01:49:56'),
(110, 29, 2, 'xc', '2025-10-29 01:50:04'),
(111, 29, 2, 'xc', '2025-10-29 01:50:04'),
(112, 29, 2, 'sdsdsd', '2025-10-29 01:51:59'),
(113, 29, 2, 'sdfsdfsd', '2025-10-29 02:04:42'),
(114, 29, 1, 'sdfsdfdsfds', '2025-10-29 02:04:54'),
(115, 38, 1, 'ehehehe', '2025-10-29 03:21:27'),
(116, 38, 2, 'skwe\r\n🙌🤦‍♀️🤦‍♂️🤷‍♀️🤷‍♂️', '2025-10-29 03:22:05'),
(117, 38, 1, 'ksksdd', '2025-10-29 04:09:57'),
(118, 38, 2, 'sdsdsd', '2025-10-29 04:10:08'),
(119, 38, 2, 'asdasd', '2025-10-29 04:12:02'),
(120, 38, 1, 'jhjhjhjh', '2025-10-29 04:12:12');

-- --------------------------------------------------------

--
-- Table structure for table `message_reactions`
--

CREATE TABLE `message_reactions` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `emoji` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('new_ticket','ticket_update','ticket_resolution','new_message') NOT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `ticket_id`, `message`, `is_read`, `created_at`) VALUES
(80, 2, 'ticket_update', 23, 'Your ticket #23 has been updated', 1, '2025-10-14 01:23:22'),
(83, 2, 'new_message', 23, 'New message on your ticket #23', 1, '2025-10-14 05:18:49'),
(85, 2, 'new_message', 23, 'New message on your ticket #23', 1, '2025-10-14 05:26:02'),
(87, 2, 'ticket_update', 23, 'Your ticket #23 has been updated', 1, '2025-10-14 05:30:24'),
(88, 2, 'ticket_resolution', 23, 'Your ticket #23 has been resolved', 1, '2025-10-14 05:30:52'),
(89, 2, 'ticket_update', 22, 'Your ticket #22 has been updated', 1, '2025-10-14 05:47:17'),
(91, 2, 'ticket_update', 25, 'Your ticket #25 has been updated', 1, '2025-10-14 05:58:30'),
(92, 2, 'new_message', 25, 'New message on your ticket #25', 1, '2025-10-14 05:59:00'),
(95, 14, '', NULL, 'Your account has been created by an administrator.', 0, '2025-10-28 04:30:52'),
(96, 1, 'new_ticket', 27, 'New ticket submitted: #2025-1029001 - eee', 1, '2025-10-29 01:06:48'),
(97, 14, 'new_ticket', 27, 'New ticket submitted: #2025-1029001 - eee', 0, '2025-10-29 01:06:48'),
(98, 1, 'new_ticket', 28, 'New ticket submitted: #2025-10-29-001 - bb', 1, '2025-10-29 01:10:40'),
(99, 14, 'new_ticket', 28, 'New ticket submitted: #2025-10-29-001 - bb', 0, '2025-10-29 01:10:40'),
(100, 1, 'new_ticket', 29, 'New ticket submitted: #2025-10-29-001 - lll', 1, '2025-10-29 01:11:39'),
(101, 14, 'new_ticket', 29, 'New ticket submitted: #2025-10-29-001 - lll', 0, '2025-10-29 01:11:39'),
(102, 2, 'ticket_update', 27, 'Your ticket #2025-1029001 has been updated', 1, '2025-10-29 01:30:23'),
(103, 2, 'ticket_resolution', 27, 'Your ticket #2025-1029001 has been resolved', 1, '2025-10-29 01:30:37'),
(104, 2, 'ticket_update', 29, 'Your ticket #2025-10-29-001 has been updated', 1, '2025-10-29 01:32:49'),
(105, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 01:37:06'),
(106, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 01:39:37'),
(107, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:40:10'),
(108, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:40:26'),
(109, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 01:41:50'),
(110, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:41:58'),
(111, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:42:49'),
(112, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 01:43:54'),
(113, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:43:58'),
(114, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 01:44:03'),
(115, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 01:45:33'),
(116, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:45:36'),
(117, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 01:45:39'),
(118, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:47:06'),
(119, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 01:47:16'),
(120, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:47:20'),
(121, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 01:47:24'),
(122, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:49:41'),
(123, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:49:41'),
(124, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 01:49:49'),
(125, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:49:56'),
(126, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:49:56'),
(127, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:50:04'),
(128, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:50:04'),
(129, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 01:51:59'),
(130, 1, 'new_message', 29, 'New message on ticket #2025-10-29-001', 1, '2025-10-29 02:04:42'),
(131, 2, 'new_message', 29, 'New message on your ticket #2025-10-29-001', 1, '2025-10-29 02:04:54'),
(132, 1, 'new_ticket', 30, 'New ticket submitted: #2025-10-29-002 - jjj', 0, '2025-10-29 02:38:52'),
(133, 14, 'new_ticket', 30, 'New ticket submitted: #2025-10-29-002 - jjj', 0, '2025-10-29 02:38:52'),
(134, 1, 'new_ticket', 31, 'New ticket submitted: #2025-1029-001 - hfggfg', 0, '2025-10-29 02:40:15'),
(135, 14, 'new_ticket', 31, 'New ticket submitted: #2025-1029-001 - hfggfg', 0, '2025-10-29 02:40:15'),
(136, 1, 'new_ticket', 32, 'New ticket submitted: #2025-1029-002 - fhgfgh', 0, '2025-10-29 02:40:34'),
(137, 14, 'new_ticket', 32, 'New ticket submitted: #2025-1029-002 - fhgfgh', 0, '2025-10-29 02:40:34'),
(138, 1, 'new_ticket', 33, 'New ticket submitted: #2025-1029-003 - iuuiuiui', 0, '2025-10-29 02:44:53'),
(139, 14, 'new_ticket', 33, 'New ticket submitted: #2025-1029-003 - iuuiuiui', 0, '2025-10-29 02:44:53'),
(140, 1, 'new_ticket', 34, 'New ticket submitted: #2025-1029-004 - vxcvxcv', 0, '2025-10-29 02:47:13'),
(141, 14, 'new_ticket', 34, 'New ticket submitted: #2025-1029-004 - vxcvxcv', 0, '2025-10-29 02:47:13'),
(142, 1, 'new_ticket', 35, 'New ticket submitted: #2025-1029-005 - fd', 0, '2025-10-29 02:52:59'),
(143, 14, 'new_ticket', 35, 'New ticket submitted: #2025-1029-005 - fd', 0, '2025-10-29 02:52:59'),
(144, 1, 'new_ticket', 36, 'New ticket submitted: #2025-1029-006 - dsad', 0, '2025-10-29 02:56:19'),
(145, 14, 'new_ticket', 36, 'New ticket submitted: #2025-1029-006 - dsad', 0, '2025-10-29 02:56:19'),
(146, 1, 'new_ticket', 37, 'New ticket submitted: #2025-1029-007 - dasdsd', 0, '2025-10-29 02:56:45'),
(147, 14, 'new_ticket', 37, 'New ticket submitted: #2025-1029-007 - dasdsd', 0, '2025-10-29 02:56:45'),
(148, 2, 'ticket_update', 37, 'Your ticket #2025-1029-007 has been updated', 0, '2025-10-29 03:06:22'),
(149, 2, 'ticket_update', 37, 'Your ticket #2025-1029-007 has been updated', 0, '2025-10-29 03:07:19'),
(150, 2, 'ticket_update', 37, 'Your ticket #2025-1029-007 has been updated', 0, '2025-10-29 03:07:50'),
(151, 2, 'ticket_update', 37, 'Your ticket #2025-1029-007 has been updated', 0, '2025-10-29 03:09:54'),
(152, 2, 'ticket_update', 36, 'Your ticket #2025-1029-006 has been updated', 0, '2025-10-29 03:12:23'),
(153, 2, 'ticket_update', 35, 'Your ticket #2025-1029-005 has been updated', 0, '2025-10-29 03:14:54'),
(154, 2, 'ticket_resolution', 35, 'Your ticket #2025-1029-005 has been resolved', 0, '2025-10-29 03:15:08'),
(155, 1, 'new_ticket', 38, 'New ticket submitted: #2025-1029-008 - vcvcvcvcvcv', 0, '2025-10-29 03:20:55'),
(156, 14, 'new_ticket', 38, 'New ticket submitted: #2025-1029-008 - vcvcvcvcvcv', 0, '2025-10-29 03:20:55'),
(157, 2, 'new_message', 38, 'New message on your ticket #2025-1029-008', 1, '2025-10-29 03:21:27'),
(158, 1, 'new_message', 38, 'New message on ticket #2025-1029-008', 0, '2025-10-29 03:22:05'),
(159, 14, 'new_message', 38, 'New message on ticket #2025-1029-008', 0, '2025-10-29 03:22:05'),
(160, 2, 'ticket_resolution', 36, 'Your ticket #2025-1029-006 has been resolved', 0, '2025-10-29 03:28:40'),
(161, 2, 'ticket_update', 33, 'Your ticket #2025-1029-003 has been updated', 0, '2025-10-29 03:31:00'),
(162, 2, 'ticket_resolution', 33, 'Your ticket #2025-1029-003 has been resolved', 0, '2025-10-29 03:31:07'),
(163, 2, 'ticket_update', 38, 'Your ticket #2025-1029-008 has been updated', 0, '2025-10-29 04:09:05'),
(164, 2, 'new_message', 38, 'New message on your ticket #2025-1029-008', 0, '2025-10-29 04:09:57'),
(165, 1, 'new_message', 38, 'New message on ticket #2025-1029-008', 0, '2025-10-29 04:10:08'),
(166, 1, 'new_message', 38, 'New message on ticket #2025-1029-008', 0, '2025-10-29 04:12:02'),
(167, 2, 'new_message', 38, 'New message on your ticket #2025-1029-008', 0, '2025-10-29 04:12:12');

-- --------------------------------------------------------

--
-- Table structure for table `priorities`
--

CREATE TABLE `priorities` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `level` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `priorities`
--

INSERT INTO `priorities` (`id`, `name`, `level`) VALUES
(1, 'Low', 1),
(2, 'Medium', 2),
(3, 'High', 3),
(4, 'Critical', 4),
(5, 'Emergency', 5);

-- --------------------------------------------------------

--
-- Table structure for table `sla_rules`
--

CREATE TABLE `sla_rules` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `priority_id` int(11) DEFAULT NULL,
  `response_time_hours` int(11) DEFAULT NULL,
  `resolution_time_hours` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) NOT NULL,
  `ticket_number` varchar(20) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `priority` varchar(50) NOT NULL,
  `status` enum('open','assigned','closed') DEFAULT 'open',
  `user_id` int(11) NOT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `closed_at` timestamp NULL DEFAULT NULL,
  `consumed_time` int(11) DEFAULT NULL,
  `archived` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `ticket_number`, `title`, `description`, `category`, `priority`, `status`, `user_id`, `assigned_to`, `department_id`, `created_at`, `updated_at`, `closed_at`, `consumed_time`, `archived`) VALUES
(22, NULL, 'sdfsdg', 'dfgdfgdfgdfg', 'Technical Support', 'high', 'open', 2, 1, 1, '2025-10-09 05:08:51', '2025-10-14 05:47:17', NULL, NULL, 0),
(23, NULL, 'sdfsdf', 'sdfsdfsdf', 'Technical Support', 'medium', 'closed', 2, 1, 1, '2025-10-09 05:42:47', '2025-10-14 05:30:52', '2025-10-14 05:30:52', NULL, 1),
(24, NULL, 'printer', 'printer', 'teemo', 'high', 'closed', 2, 1, NULL, '2025-10-09 06:33:01', '2025-10-14 04:17:24', '2025-10-09 06:41:53', NULL, 1),
(25, NULL, 'sadas', 'dasdasdasdasdasd', 'Technical Support', 'high', 'open', 2, 1, 1, '2025-10-14 05:58:01', '2025-10-14 05:58:30', NULL, NULL, 0),
(26, NULL, 'pc', 'CPCPPCPCPCPC', 'General Inquiry', 'high', 'open', 13, NULL, 1, '2025-10-14 06:20:07', '2025-10-14 06:20:07', NULL, NULL, 0),
(27, '2025-1029001', 'eee', 'eeeee', 'Technical Support', 'high', 'closed', 2, 14, 1, '2025-10-29 01:06:48', '2025-10-29 01:30:37', '2025-10-29 01:30:37', 7, 1),
(28, '2025-10-29-001', 'bb', 'bbb', 'Billing', 'medium', 'open', 2, NULL, 1, '2025-10-29 01:10:40', '2025-10-29 01:10:40', NULL, NULL, 0),
(29, '2025-10-29-001', 'lll', 'lll', 'Billing', 'medium', 'assigned', 2, 1, 1, '2025-10-29 01:11:39', '2025-10-29 01:32:49', NULL, NULL, 0),
(30, '2025-10-29-002', 'jjj', 'jjj', 'Network / Connectivity', 'high', 'open', 2, 0, 1, '2025-10-29 02:38:52', '2025-10-29 02:38:52', NULL, NULL, 0),
(31, '2025-1029-001', 'hfggfg', 'dfgdfg', 'Account Access', 'medium', 'open', 2, 0, 1, '2025-10-29 02:40:15', '2025-10-29 02:40:15', NULL, NULL, 0),
(32, '2025-1029-002', 'fhgfgh', 'fghfgh', 'Account Access', 'medium', 'open', 2, 0, 1, '2025-10-29 02:40:34', '2025-10-29 02:40:34', NULL, NULL, 0),
(33, '2025-1029-003', 'iuuiuiui', 'uiuiuuiiu', 'CIS ISSUE', 'Low', 'closed', 2, 1, 1, '2025-10-29 02:44:53', '2025-10-29 03:31:07', '2025-10-29 03:31:07', 0, 1),
(34, '2025-1029-004', 'vxcvxcv', 'vbxcvxc', 'Account Access', 'Low', 'open', 2, 0, 0, '2025-10-29 02:47:13', '2025-10-29 02:51:33', NULL, NULL, 0),
(35, '2025-1029-005', 'fd', 'fsdsf', 'Account Access', 'Low', 'closed', 2, 1, 1, '2025-10-29 02:52:59', '2025-10-29 03:15:08', '2025-10-29 03:15:08', 7, 1),
(36, '2025-1029-006', 'dsad', 'asdasd', 'Account Access', 'Emergency', 'closed', 2, 1, 1, '2025-10-29 02:56:19', '2025-10-29 03:28:40', '2025-10-29 03:28:40', 8, 1),
(37, '2025-1029-007', 'dasdsd', 'asdas', 'Account Access', 'Critical', 'assigned', 2, 1, 1, '2025-10-29 02:56:45', '2025-10-29 03:09:54', NULL, NULL, 0),
(38, '2025-1029-008', 'vcvcvcvcvcv', 'cvcvcvcv', 'Technical Support', 'Emergency', 'assigned', 2, 1, 1, '2025-10-29 03:20:55', '2025-10-29 04:09:05', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active',
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `status`, `profile_picture`) VALUES
(1, 'admin', 'admin@helpdesk.com', '$2y$10$6Dpbal5Cu3N0.6o9y3DvT.18mED/j7nAMUA7vXyYBbUgGFdBkbqFa', 'admin', '2025-10-05 09:03:39', 'active', 'profile_1_1761617720.gif'),
(2, 'Nani', 'admin@admin.com', '$2y$10$Uzgng0hIYSs6tORVLaCZxefzTOHqsJ2M7qh0enEKWWEwaeumy7z2W', 'user', '2025-10-05 09:04:06', 'active', 'profile_2_1761617881.gif'),
(13, 'IIT', 'IT@helpdesk.com', '$2y$10$8rdG6BVR6po6/BM1ZakvtOho6Y7EG1iF3wKTphbarTNq7PAWZ2EV6', 'user', '2025-10-14 06:15:44', 'inactive', NULL),
(14, 'felaaa', 'admin1@admin.com', '$2y$10$B.T9YlGTrn/rT5ZPC/rcEe5RRF0tZw3QfQQpjxE3THf99UAln6GJq', 'admin', '2025-10-28 04:30:52', 'active', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_id` (`ticket_id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_id` (`ticket_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_id` (`ticket_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `message_reactions`
--
ALTER TABLE `message_reactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `message_id` (`message_id`,`user_id`,`emoji`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `ticket_id` (`ticket_id`);

--
-- Indexes for table `priorities`
--
ALTER TABLE `priorities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `sla_rules`
--
ALTER TABLE `sla_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `priority_id` (`priority_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `assigned_to` (`assigned_to`),
  ADD KEY `fk_tickets_department_id` (`department_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `message_reactions`
--
ALTER TABLE `message_reactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=168;

--
-- AUTO_INCREMENT for table `priorities`
--
ALTER TABLE `priorities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sla_rules`
--
ALTER TABLE `sla_rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
