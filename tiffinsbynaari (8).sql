-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 26, 2025 at 08:59 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tiffinsbynaari`
--

-- --------------------------------------------------------

--
-- Table structure for table `address_table`
--

CREATE TABLE `address_table` (
  `address_id` int(10) UNSIGNED NOT NULL,
  `street` varchar(60) DEFAULT NULL,
  `city_id` int(10) UNSIGNED NOT NULL,
  `postal_code` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `address_table`
--

INSERT INTO `address_table` (`address_id`, `street`, `city_id`, `postal_code`) VALUES
(16, 'Shanti Complex, 123 Nehru Road', 1, '380001'),
(17, 'Swastik Apartments, 456 Gandhi Marg', 2, '411001'),
(18, 'Tulsi Kunj, 789 Tagore Lane', 3, '395001'),
(19, 'Lakshmi Vilas, 321 Ravi Nagar', 4, '390001'),
(20, 'Ashoka Residency, 654 Asoka Road', 5, '226010'),
(21, 'Alphabet-B,Bhat Road', 2, '382428'),
(22, 'Megh Bunglows, Thane', 6, '400080'),
(23, '301, Alphabet-A', 2, '382428'),
(24, '301, Alphabet-A', 2, '382428'),
(25, '301, Alphabet-A', 2, '382428'),
(26, '301, Alphabet-A', 2, '382428'),
(27, '30-RiverValley Flats', 2, '380094'),
(28, '99-German Apartments', 3, '388009'),
(29, 'B-101, Karnvati Living', 2, '323232'),
(30, '11-WaterLilly Bunglows', 1, '382429'),
(31, 'Radhe Fortune, Bhat', 1, '382428');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(10) UNSIGNED NOT NULL,
  `cart_id` int(10) UNSIGNED NOT NULL,
  `menu_id` int(10) UNSIGNED NOT NULL,
  `quantity` smallint(5) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`cart_item_id`, `cart_id`, `menu_id`, `quantity`, `price`, `added_at`) VALUES
(1, 1, 1, 1, '100.00', '2025-02-23 04:30:00'),
(2, 1, 2, 1, '200.00', '2025-02-23 04:30:00'),
(3, 2, 3, 1, '85.00', '2025-02-24 05:45:00'),
(4, 2, 4, 1, '55.00', '2025-02-24 05:45:00'),
(5, 3, 5, 1, '340.00', '2025-02-25 04:00:00'),
(6, 3, 6, 1, '145.00', '2025-02-25 04:00:00'),
(7, 4, 7, 1, '250.00', '2025-02-26 09:15:00'),
(8, 4, 8, 1, '135.00', '2025-02-26 09:15:00'),
(9, 5, 9, 1, '175.00', '2025-02-27 02:50:00'),
(10, 5, 10, 1, '230.00', '2025-02-27 02:50:00'),
(11, 6, 11, 1, '230.00', '2025-02-28 07:25:00'),
(12, 6, 12, 1, '130.00', '2025-02-28 07:25:00'),
(13, 7, 1, 1, '100.00', '2025-03-01 09:40:00'),
(14, 8, 4, 1, '200.00', '2025-03-02 11:55:00'),
(15, 9, 3, 1, '85.00', '2025-03-03 02:10:00'),
(16, 10, 4, 1, '200.00', '2025-03-04 12:35:00'),
(17, 11, 1, 1, '100.00', '2025-03-05 05:20:00'),
(18, 12, 4, 1, '200.00', '2025-03-06 15:45:00'),
(84, 13, 3, 1, '85.00', '2024-02-01 04:00:00'),
(85, 14, 4, 1, '200.00', '2024-02-15 06:15:00'),
(86, 15, 1, 1, '100.00', '2024-03-10 08:50:00'),
(87, 16, 1, 1, '100.00', '2024-04-05 02:40:00'),
(88, 17, 1, 1, '100.00', '2024-05-20 07:00:00'),
(89, 18, 3, 1, '85.00', '2024-07-08 05:20:00'),
(90, 19, 3, 1, '85.00', '2024-09-15 11:10:00'),
(91, 20, 4, 1, '200.00', '2024-11-02 12:30:00'),
(92, 21, 3, 1, '85.00', '2025-01-10 01:55:00'),
(103, 22, 26, 1, '220.00', '2025-03-07 04:35:00'),
(104, 23, 27, 1, '80.00', '2025-03-09 06:50:00'),
(105, 24, 28, 1, '90.00', '2025-03-12 04:05:00'),
(106, 25, 29, 1, '202.00', '2025-03-14 10:20:00'),
(107, 26, 30, 1, '105.00', '2025-03-16 12:55:00');

-- --------------------------------------------------------

--
-- Table structure for table `cart_table`
--

CREATE TABLE `cart_table` (
  `cart_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('Active','Abandoned','Completed') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_table`
--

INSERT INTO `cart_table` (`cart_id`, `customer_id`, `created_at`, `updated_at`, `status`) VALUES
(1, 7, '2025-02-23 04:30:00', '2025-03-20 15:27:18', 'Completed'),
(2, 7, '2025-02-24 05:45:00', '2025-03-20 15:27:18', 'Completed'),
(3, 8, '2025-02-25 04:00:00', '2025-03-20 15:27:18', 'Completed'),
(4, 8, '2025-02-26 09:15:00', '2025-03-20 15:27:18', 'Completed'),
(5, 9, '2025-02-27 02:50:00', '2025-03-20 15:27:18', 'Completed'),
(6, 9, '2025-02-28 07:25:00', '2025-03-20 15:27:18', 'Completed'),
(7, 10, '2025-03-01 09:40:00', '2025-03-20 15:27:18', 'Completed'),
(8, 10, '2025-03-02 11:55:00', '2025-03-20 15:27:18', 'Completed'),
(9, 11, '2025-03-03 02:10:00', '2025-03-20 15:27:18', 'Completed'),
(10, 11, '2025-03-04 12:35:00', '2025-03-20 15:27:18', 'Completed'),
(11, 12, '2025-03-05 05:20:00', '2025-03-20 15:27:18', 'Completed'),
(12, 12, '2025-03-06 15:45:00', '2025-03-20 15:27:18', 'Completed'),
(13, 7, '2024-02-01 04:00:00', '2025-03-25 06:56:13', 'Completed'),
(14, 7, '2024-02-15 06:15:00', '2025-03-25 06:57:25', 'Completed'),
(15, 7, '2024-03-10 08:50:00', '2025-03-25 06:57:42', 'Completed'),
(16, 7, '2024-04-05 02:40:00', '2025-03-25 06:57:33', 'Completed'),
(17, 7, '2024-05-20 07:00:00', '2025-03-25 06:57:51', 'Completed'),
(18, 7, '2024-07-08 05:20:00', '2025-03-25 06:57:58', 'Completed'),
(19, 7, '2024-09-15 11:10:00', '2025-03-25 06:58:05', 'Completed'),
(20, 7, '2024-11-02 12:30:00', '2025-03-25 06:58:15', 'Completed'),
(21, 7, '2025-01-10 01:55:00', '2025-03-25 06:58:24', 'Completed'),
(22, 10, '2025-03-07 04:30:00', '2025-03-25 17:44:17', 'Completed'),
(23, 10, '2025-03-09 06:45:00', '2025-03-25 17:44:25', 'Completed'),
(24, 11, '2025-03-12 04:00:00', '2025-03-25 17:44:35', 'Completed'),
(25, 12, '2025-03-14 10:15:00', '2025-03-25 17:44:44', 'Completed'),
(26, 12, '2025-03-16 12:50:00', '2025-03-25 17:45:15', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `city_table`
--

CREATE TABLE `city_table` (
  `city_id` int(10) UNSIGNED NOT NULL,
  `city_name` varchar(25) NOT NULL,
  `state_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `city_table`
--

INSERT INTO `city_table` (`city_id`, `city_name`, `state_id`) VALUES
(1, 'Ahmedabad', 1),
(2, 'Gandhinagar', 1),
(3, 'Surat', 1),
(4, 'Vadodara', 1),
(5, 'Rajkot', 1),
(6, 'Mumbai', 2),
(7, 'Jaipur', 3),
(8, 'Chandigarh', 4),
(9, 'Lucknow', 5),
(10, 'Los Angeles', 6),
(11, 'Montreal', 7),
(12, 'Sydney', 8),
(13, 'Munich', 9),
(14, 'Tokyo', 10),
(15, 'San Francisco', 6);

-- --------------------------------------------------------

--
-- Table structure for table `country_table`
--

CREATE TABLE `country_table` (
  `country_id` int(10) UNSIGNED NOT NULL,
  `country_name` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `country_table`
--

INSERT INTO `country_table` (`country_id`, `country_name`) VALUES
(1, 'India'),
(2, 'United States'),
(3, 'Canada'),
(4, 'Australia'),
(5, 'United Kingdom'),
(6, 'Germany'),
(8, 'Japan');

-- --------------------------------------------------------

--
-- Table structure for table `customer_reg_mst`
--

CREATE TABLE `customer_reg_mst` (
  `customer_id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(30) NOT NULL,
  `last_name` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(15) NOT NULL,
  `phone` char(11) DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `address_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_reg_mst`
--

INSERT INTO `customer_reg_mst` (`customer_id`, `first_name`, `last_name`, `email`, `password`, `phone`, `user_id`, `address_id`, `created_at`, `updated_at`) VALUES
(7, 'Isha', 'Patel', 'isha.patel@gmail.com', 'password123', '9876543913', 102, 16, '2024-01-26 14:46:14', '2024-03-10 15:15:19'),
(8, 'Rohan', 'Sharma', 'rohan.sharma@gmail.com', 'password456', '9876543214', 103, 17, '2025-01-26 14:46:14', '2025-03-04 16:41:32'),
(9, 'Neeta', 'Mehta', 'neeta.mehta@gmail.com', 'password@12', '9876543211', 106, 17, '2025-01-26 14:46:14', '2025-03-04 16:41:42'),
(10, 'Aditya', 'Verma', 'aditya.verma@gmail.com', 'password@34', '9876543212', 107, 18, '2025-01-26 14:46:14', '2025-03-04 16:41:53'),
(11, 'Pooja', 'Sharma', 'pooja.sharma@gmail.com', 'password@56', '9876543213', 108, 19, '2025-01-26 14:46:14', '2025-03-04 16:42:05'),
(12, 'Sachi', 'Mulani', 'sachimulani06@gmail.com', 'Sachi@1313', '9967878978', 113, 26, '2025-02-06 14:18:38', '2025-03-20 15:49:53'),
(13, 'Aarav', 'Joshi', 'aarav.joshi@gmail.com', 'password789', '9876543210', 114, 27, '2024-12-15 13:00:00', '2025-03-10 15:15:19'),
(14, 'Diya', 'Kapoor', 'diya.kapoor@gmail.com', 'password@90', '9876543215', 115, 28, '2025-01-10 14:30:00', '2025-03-10 15:15:19'),
(15, 'Kabir', 'Malhotra', 'kabir.malhotra@gmail.com', 'password@78', '9876543216', 116, 29, '2025-02-05 06:30:00', '2025-03-10 15:15:19'),
(16, 'Meera', 'Shah', 'meera.shah@gmail.com', 'password@45', '9876543217', 117, 30, '2025-02-20 11:15:00', '2025-03-10 15:15:19'),
(17, 'Vivaan', 'Chopra', 'vivaan.chopra@gmail.com', 'password@67', '9876543218', 118, 31, '2025-03-01 04:45:00', '2025-03-10 15:15:19');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_mst`
--

CREATE TABLE `feedback_mst` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(2) NOT NULL,
  `comments` text NOT NULL,
  `order_item_id` int(10) UNSIGNED NOT NULL,
  `feedback_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback_mst`
--

INSERT INTO `feedback_mst` (`feedback_id`, `customer_id`, `rating`, `comments`, `order_item_id`, `feedback_date`) VALUES
(1, 7, 5, 'Great taste and quick delivery!', 1, '2025-02-24 06:30:00'),
(2, 7, 4, 'Good quality, but a bit expensive.', 2, '2025-02-24 07:00:00'),
(3, 8, 5, 'Loved it! Will order again.', 3, '2025-02-25 05:30:00'),
(4, 8, 3, 'Average, expected better.', 5, '2025-02-26 11:00:00'),
(5, 9, 4, 'Nice experience, packaging can improve.', 7, '2025-02-27 04:15:00'),
(6, 9, 5, 'Fantastic service and food!', 9, '2025-02-28 09:00:00'),
(7, 10, 2, 'Food was cold on arrival.', 11, '2025-03-01 11:30:00'),
(8, 10, 4, 'Good portion size and taste.', 13, '2025-03-02 13:30:00'),
(9, 11, 5, 'Superb meal, highly recommended!', 15, '2025-03-03 04:00:00'),
(10, 12, 3, 'Decent, but could be better.', 17, '2025-03-05 07:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `issue_mst`
--

CREATE TABLE `issue_mst` (
  `issue_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `query` text NOT NULL,
  `response` text DEFAULT NULL,
  `status` enum('Open','In Progress','Resolved') DEFAULT 'Open',
  `query_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `response_date` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `issue_mst`
--

INSERT INTO `issue_mst` (`issue_id`, `customer_id`, `query`, `response`, `status`, `query_date`, `response_date`, `created_at`) VALUES
(1, 7, 'Order not received on time.', 'We apologize for the delay. It was due to traffic.', 'Resolved', '2025-02-24 04:30:00', '2025-02-24 15:00:00', '2025-02-24 04:30:00'),
(2, 7, 'Food packaging was damaged.', 'We have noted this issue and will improve packaging.', 'Resolved', '2025-02-24 07:15:00', '2025-02-24 18:30:00', '2025-02-24 07:15:00'),
(3, 8, 'Received wrong item in order.', 'We have processed a refund for the incorrect item.', 'Resolved', '2025-02-25 04:00:00', '2025-02-25 14:00:00', '2025-02-25 04:00:00'),
(4, 8, 'Order was missing an item.', 'We will send the missing item in the next order.', 'Resolved', '2025-02-26 08:50:00', '2025-02-26 19:10:00', '2025-02-26 08:50:00'),
(5, 9, 'Payment was deducted twice.', 'Refund has been initiated for the extra charge.', 'Resolved', '2025-02-27 05:30:00', '2025-02-27 16:30:00', '2025-02-27 05:30:00'),
(6, 9, 'Food was cold on arrival.', 'We apologize. We will ensure better insulation.', 'Resolved', '2025-02-28 07:30:00', '2025-02-28 18:30:00', '2025-02-28 07:30:00'),
(7, 10, 'Item quantity was incorrect.', 'We will provide a discount on the next order.', 'Resolved', '2025-03-01 10:00:00', '2025-03-01 20:00:00', '2025-03-01 10:00:00'),
(8, 10, 'Food was too spicy.', 'We have noted your preference for future orders.', 'Resolved', '2025-03-02 11:15:00', '2025-03-02 21:10:00', '2025-03-02 11:15:00'),
(9, 11, 'Delivery person was rude.', 'We have addressed this issue with our team.', 'Resolved', '2025-03-03 02:20:00', '2025-03-03 12:40:00', '2025-03-03 02:20:00'),
(10, 12, 'Order was canceled without reason.', 'We sincerely apologize. A full refund has been processed.', 'Resolved', '2025-03-05 05:50:00', '2025-03-05 16:30:00', '2025-03-05 05:50:00'),
(11, 13, 'Product not delivered yet.', 'We are checking with the courier.', 'In Progress', '2025-03-08 05:00:00', NULL, '2025-03-08 05:00:00'),
(12, 14, 'Received defective item.', 'We will process a replacement.', 'Resolved', '2025-03-09 08:30:00', '2025-03-09 18:30:00', '2025-03-09 08:30:00'),
(13, 15, 'Refund not received.', 'Refund is under review.', 'In Progress', '2025-03-10 04:15:00', NULL, '2025-03-10 04:15:00'),
(14, 16, 'Wrong item received.', 'Return initiated.', 'Resolved', '2025-03-11 06:50:00', '2025-03-11 15:45:00', '2025-03-11 06:50:00'),
(15, 17, 'Payment deducted, order not placed.', 'Investigating with the payment gateway.', 'In Progress', '2025-03-12 10:40:00', NULL, '2025-03-12 10:40:00');

-- --------------------------------------------------------

--
-- Table structure for table `login_mst`
--

CREATE TABLE `login_mst` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `user_type` enum('Customer','ServiceProvider','Admin') NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(15) NOT NULL,
  `isActive` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reset_token` varchar(64) DEFAULT NULL,
  `token_expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_mst`
--

INSERT INTO `login_mst` (`user_id`, `user_type`, `email`, `password`, `isActive`, `created_at`, `last_login`, `reset_token`, `token_expires_at`) VALUES
(101, 'Admin', 'admin12@gmail.com', 'admin123', 1, '2025-01-18 15:04:00', '2025-01-18 20:34:00', NULL, NULL),
(102, 'Customer', 'isha.patel@gmail.com', 'password123', 1, '2025-01-26 14:23:56', '2025-03-04 22:25:33', NULL, NULL),
(103, 'Customer', 'rohan.sharma@gmail.com', 'password456', 1, '2025-01-26 14:23:56', '2025-03-04 22:25:45', NULL, NULL),
(104, 'ServiceProvider', 'neha.gupta@example.com', 'password789', 1, '2025-01-26 14:23:56', '2025-01-26 19:53:56', NULL, NULL),
(105, 'ServiceProvider', 'priya.kapoor@example.com', 'password#12', 1, '2025-01-26 14:23:56', '2025-01-26 20:28:50', NULL, NULL),
(106, 'Customer', 'neeta.mehta@gmail.com', 'password@12', 1, '2025-01-26 14:41:20', '2025-03-04 22:25:57', NULL, NULL),
(107, 'Customer', 'aditya.verma@gmail.com', 'password@34', 1, '2025-01-26 14:41:20', '2025-03-04 22:26:09', NULL, NULL),
(108, 'Customer', 'pooja.sharma@example.com', 'password@56', 1, '2025-01-26 14:41:20', '2025-01-26 20:11:20', NULL, NULL),
(109, 'ServiceProvider', 'vira.singh@example.com', 'password@09', 1, '2025-01-26 14:48:55', '2025-01-26 20:29:09', NULL, NULL),
(110, 'ServiceProvider', 'priya.bhatnagar@example.com', 'password@15', 1, '2025-01-26 14:48:55', '2025-01-26 20:18:55', NULL, NULL),
(111, 'ServiceProvider', 'ankita.sharma@example.com', 'password@17', 1, '2025-01-26 14:48:55', '2025-01-26 20:29:26', NULL, NULL),
(112, 'ServiceProvider', 'maahika@gmail.com', 'maahika@123', 1, '2025-02-06 17:53:24', '2025-02-06 23:23:41', NULL, NULL),
(113, 'Customer', 'sachimulani06@gmail.com', 'Sachi@1313', 1, '2025-02-06 14:18:38', '2025-03-20 21:04:07', '9f212cf49c26e86551eef00a650019fa772f87bf3807b43366a60589ce7284e1', '2025-03-06 07:41:59'),
(114, 'Customer', 'aarav.joshi@gmail.com', 'password789', 1, '2024-12-15 13:00:00', '2024-12-15 19:30:00', NULL, NULL),
(115, 'Customer', 'diya.kapoor@gmail.com', 'password@90', 1, '2025-01-10 14:30:00', '2025-01-10 21:00:00', NULL, NULL),
(116, 'Customer', 'kabir.malhotra@gmail.com', 'password@78', 1, '2025-02-05 06:30:00', '2025-02-05 13:00:00', NULL, NULL),
(117, 'Customer', 'meera.shah@gmail.com', 'password@45', 1, '2025-02-20 11:15:00', '2025-02-20 17:45:00', NULL, NULL),
(118, 'Customer', 'vivaan.chopra@gmail.com', 'password@67', 1, '2025-03-01 04:45:00', '2025-03-01 11:15:00', NULL, NULL),
(119, 'Customer', 'rajvi.sharma@gmail.com', 'password@27', 1, '2025-03-16 14:50:00', '2025-03-16 21:20:00', NULL, NULL),
(120, 'Customer', 'tanya.malhotra@gmail.com', 'password@28', 1, '2025-03-17 08:15:00', '2025-03-17 14:45:00', NULL, NULL),
(121, 'Customer', 'ishita.trivedi@gmail.com', 'password@29', 1, '2025-03-18 06:00:00', '2025-03-18 12:30:00', NULL, NULL),
(122, 'Customer', 'sanya.gupta@gmail.com', 'password@30', 1, '2025-03-19 03:50:00', '2025-03-19 10:20:00', NULL, NULL),
(123, 'Customer', 'nehal.patel@gmail.com', 'password@31', 1, '2025-03-20 10:00:00', '2025-03-20 16:30:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `item_id` int(10) UNSIGNED NOT NULL,
  `item_name` varchar(30) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(5,2) NOT NULL,
  `availability` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`item_id`, `item_name`, `description`, `price`, `availability`, `created_at`, `updated_at`) VALUES
(1, 'Palak Paneer', 'Fresh spinach curry with cottage cheese cubes', '80.00', 1, '2025-01-19 14:56:32', '2025-01-27 08:27:35'),
(2, 'Dal Makhani', 'Creamy black lentils cooked overnight with butter and spices', '60.00', 1, '2025-01-19 14:56:32', '2025-01-27 08:27:53'),
(3, 'Buttermilk', 'Fresh drink made up of dahi.', '10.00', 1, '2025-01-19 14:56:32', '2025-01-27 09:16:44'),
(4, 'Masala Dosa', 'Crispy rice crepe filled with spiced potato mixture', '65.00', 1, '2025-01-19 14:56:32', '2025-01-27 08:36:35'),
(5, 'Chole', 'Spiced chickpea curry ', '50.00', 1, '2025-01-19 14:56:32', '2025-01-27 08:36:59'),
(6, 'Paneer Butter Masala', 'Rich tomato gravy with paneer in butter sauce', '190.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(7, 'Idli ', 'Steamed rice cakes ', '100.00', 1, '2025-01-19 14:56:32', '2025-01-27 09:19:03'),
(8, 'Aloo Gobi', 'Potato and cauliflower curry with Indian spices', '140.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(9, 'Cheese Butter Masala', 'Fresh creamy gravy of cheese and butter.', '90.00', 1, '2025-01-19 14:56:32', '2025-01-27 08:29:15'),
(10, 'Kadhi', 'Tangy yogurt based gujarati kadhi.', '50.00', 1, '2025-01-19 14:56:32', '2025-01-27 08:27:24'),
(11, 'Jeera Rice', 'Basmati rice tempered with cumin seeds', '120.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(12, 'Butter Naan', 'Tandoor-baked flatbread brushed with butter', '40.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(13, 'Vegetable Pulao', 'Rice cooked with mixed vegetables and whole spices', '150.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(14, 'South Indian Sambhar', 'Fresh sambhar made with lentils and spices', '50.00', 1, '2025-01-19 14:56:32', '2025-01-27 08:34:29'),
(15, 'Rajma', 'Red kidney beans curry ', '60.00', 0, '2025-01-19 14:56:32', '2025-02-26 19:33:54'),
(16, 'Steamed Rice', 'Plain steamed white rice', '30.00', 0, '2025-01-19 14:56:32', '2025-02-26 19:33:54'),
(17, 'Garlic Naan', 'Tandoor-baked flatbread with garlic and herbs', '45.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(18, 'Cheese Naan', 'Stuffed naan with melted cheese', '60.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(19, 'Bhatura', 'fried bread made up of whole wheat', '15.00', 1, '2025-01-19 14:56:32', '2025-01-27 09:13:48'),
(20, 'Plain Roti', 'Traditional whole wheat flatbread', '20.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(21, 'Dahi', 'Fresh curd', '35.00', 0, '2025-01-19 14:56:32', '2025-02-26 19:33:54'),
(22, 'Laccha Paratha', 'Layered flatbread with a flaky texture', '40.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(23, 'Aloo Paratha', 'Stuffed flatbread with spiced potato filling', '50.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(24, 'Paneer Paratha', 'Stuffed flatbread with spiced cottage cheese filling', '60.00', 1, '2025-01-19 14:56:32', '2025-01-19 20:26:32'),
(25, 'Pudina Chutney', 'Mint-flavored chutney made with curd and mint.', '10.00', 1, '2025-01-19 14:56:32', '2025-01-27 08:31:19'),
(26, 'Coconut Chutney', 'Freshly made creamy chutney with coconut', '10.00', 1, '2025-01-27 03:16:18', '2025-01-27 08:46:18'),
(29, 'Khichdi', 'Special gujarati khichdi made with rice, daal and spices', '20.00', 1, '2025-01-27 03:34:41', '2025-01-27 09:04:41'),
(30, 'Aachaar', 'Tangy aachaar made with nimbu', '10.00', 1, '2025-01-27 03:34:41', '2025-01-27 09:04:41'),
(31, 'Papad', 'Thin, crispy snack', '5.00', 1, '2025-01-27 03:34:41', '2025-01-27 09:04:41'),
(32, 'Medu Wada', 'Deep fried fritter made with urad daal', '40.00', 1, '2025-01-27 03:36:45', '2025-01-27 09:06:45'),
(33, 'Chana Dal', 'Fresh cooked chana dal with spices', '20.00', 1, '2025-01-27 03:38:35', '2025-01-27 09:08:35'),
(34, 'Pakwaan', 'Deep fried pakwaan made with wheat', '15.00', 1, '2025-01-27 03:39:57', '2025-01-27 09:09:57');

-- --------------------------------------------------------

--
-- Table structure for table `menu_mst`
--

CREATE TABLE `menu_mst` (
  `menu_id` int(10) UNSIGNED NOT NULL,
  `provider_id` int(10) UNSIGNED NOT NULL,
  `menu_name` varchar(30) NOT NULL,
  `menu_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_mst`
--

INSERT INTO `menu_mst` (`menu_id`, `provider_id`, `menu_name`, `menu_image`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rich Rajma Meal', 'rich_rajma_meal.png', '2024-01-22 16:46:51', '2024-01-27 21:33:26'),
(2, 2, 'Saada South Indian', 'saada_south_indian.png', '2025-01-26 16:46:51', '2025-01-28 09:48:58'),
(3, 3, 'Kabhi Khichdi kabhi Curry', 'kabhi_khichdi_kabhi_curry.png', '2024-01-22 16:46:51', '2024-03-28 09:49:07'),
(4, 4, 'Jab daal met pakwaan', 'jab_daal_met_pakwaan.png', '2024-01-21 16:46:51', '2024-01-21 09:49:17'),
(5, 5, 'Chak de Aloo', 'chak_de_aloo.png', '2025-01-26 16:46:51', '2025-01-28 09:49:29'),
(6, 1, 'Pasandida paratha', 'pasandida_paratha.png', '2025-01-26 16:46:51', '2025-01-28 09:49:40'),
(7, 2, 'Chole calling bhatura', 'chole_calling_bhatura.png', '2025-01-26 16:46:51', '2025-01-28 09:49:49'),
(8, 3, 'Dosa Special', 'dosa_special.png', '2025-01-26 16:46:51', '2025-01-28 09:50:01'),
(9, 4, 'Cheese de naal Naan', 'cheese_de_naal_naan.png', '2025-01-26 16:46:51', '2025-01-28 09:50:18'),
(10, 5, 'Desi Express', 'desi_express.png', '2025-01-26 16:46:51', '2025-01-28 09:50:29'),
(11, 2, 'Paneer Delight', 'paneer_delight.png', '2025-01-27 03:50:55', '2025-01-28 09:50:39'),
(12, 1, 'sindhi basics', '1741682932_sindhi_basics.png', '2025-03-11 08:48:52', '2025-03-16 20:15:29'),
(26, 7, 'Rajasthani Dal Baati Tiffin', 'tiffin_rajvi.png', '2025-03-17 14:50:00', '2025-03-17 20:20:00'),
(27, 8, 'Bengali Panch Phoron Tiffin', 'tiffin_tanya.png', '2025-03-18 08:15:00', '2025-03-18 13:45:00'),
(28, 9, 'Maharashtrian Masala Tiffin', 'tiffin_ishita.png', '2025-03-19 06:00:00', '2025-03-19 11:30:00'),
(29, 10, 'Kashmiri Kahwa Tiffin', 'tiffin_sanya.png', '2025-03-20 03:50:00', '2025-03-20 09:20:00'),
(30, 11, 'Malvani Coastal Tiffin', 'tiffin_nehal.png', '2025-03-21 10:00:00', '2025-03-21 15:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `menu_to_items`
--

CREATE TABLE `menu_to_items` (
  `mi_id` int(10) UNSIGNED NOT NULL,
  `menu_id` int(10) UNSIGNED NOT NULL,
  `item_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_to_items`
--

INSERT INTO `menu_to_items` (`mi_id`, `menu_id`, `item_id`) VALUES
(1, 1, 15),
(2, 1, 16),
(3, 1, 21),
(4, 2, 7),
(5, 2, 14),
(6, 2, 26),
(7, 2, 32),
(8, 3, 29),
(9, 3, 10),
(10, 3, 30),
(11, 3, 31),
(12, 4, 33),
(13, 4, 34),
(14, 4, 25),
(15, 4, 3),
(16, 5, 8),
(17, 5, 2),
(18, 5, 11),
(19, 5, 20),
(20, 6, 24),
(21, 6, 23),
(22, 6, 21),
(23, 7, 5),
(24, 7, 19),
(25, 7, 13),
(26, 7, 21),
(27, 8, 4),
(82, 8, 14),
(83, 8, 26),
(84, 8, 3),
(85, 9, 9),
(86, 9, 12),
(87, 9, 25),
(88, 9, 21),
(89, 10, 1),
(90, 10, 11),
(91, 10, 20),
(92, 10, 3),
(93, 11, 6),
(94, 11, 22),
(103, 12, 1),
(104, 12, 11),
(105, 12, 31),
(106, 12, 21),
(128, 26, 5),
(129, 26, 10),
(130, 26, 11),
(131, 26, 16),
(132, 27, 12),
(133, 27, 19),
(134, 27, 25),
(135, 27, 33),
(136, 28, 2),
(137, 28, 4),
(138, 28, 15),
(139, 28, 32),
(140, 29, 6),
(141, 29, 13),
(142, 29, 17),
(143, 29, 30),
(144, 30, 22),
(145, 30, 26),
(146, 30, 29),
(147, 30, 34);

-- --------------------------------------------------------

--
-- Table structure for table `order_items_tbl`
--

CREATE TABLE `order_items_tbl` (
  `order_item_id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `menu_id` int(10) UNSIGNED NOT NULL,
  `quantity` smallint(5) UNSIGNED NOT NULL,
  `price` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items_tbl`
--

INSERT INTO `order_items_tbl` (`order_item_id`, `order_id`, `menu_id`, `quantity`, `price`) VALUES
(1, 1, 1, 1, '125.00'),
(2, 1, 2, 1, '200.00'),
(3, 2, 3, 1, '85.00'),
(4, 2, 4, 1, '55.00'),
(5, 3, 5, 1, '340.00'),
(6, 3, 6, 1, '145.00'),
(7, 4, 7, 1, '250.00'),
(8, 4, 8, 1, '135.00'),
(9, 5, 9, 1, '175.00'),
(10, 5, 10, 1, '230.00'),
(11, 6, 11, 1, '230.00'),
(12, 6, 12, 1, '130.00'),
(13, 7, 1, 1, '125.00'),
(14, 8, 2, 1, '200.00'),
(15, 9, 3, 1, '85.00'),
(16, 10, 4, 1, '55.00'),
(17, 11, 5, 1, '340.00'),
(18, 12, 6, 1, '145.00'),
(62, 13, 3, 1, '89.25'),
(63, 14, 4, 1, '210.00'),
(64, 15, 1, 1, '105.00'),
(65, 16, 1, 1, '105.00'),
(66, 17, 1, 1, '105.00'),
(67, 18, 3, 1, '89.25'),
(68, 19, 3, 1, '89.25'),
(69, 20, 4, 1, '210.00'),
(70, 21, 3, 1, '89.25'),
(86, 79, 26, 1, '220.00'),
(87, 80, 27, 1, '80.00'),
(88, 81, 28, 1, '90.00'),
(89, 82, 29, 1, '202.00'),
(90, 83, 30, 1, '105.00');

-- --------------------------------------------------------

--
-- Table structure for table `order_mst`
--

CREATE TABLE `order_mst` (
  `order_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `address_id` int(10) UNSIGNED NOT NULL,
  `cart_id` int(10) UNSIGNED NOT NULL,
  `order_date` date NOT NULL,
  `status` enum('Pending','Completed','Failed','InProgress') NOT NULL,
  `total_price` decimal(7,2) NOT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_mst`
--

INSERT INTO `order_mst` (`order_id`, `customer_id`, `address_id`, `cart_id`, `order_date`, `status`, `total_price`, `updated_at`) VALUES
(1, 7, 16, 1, '2025-02-23', 'Completed', '341.25', '2025-02-23 11:15:00'),
(2, 7, 17, 2, '2025-02-24', 'Completed', '147.00', '2025-02-24 12:30:00'),
(3, 8, 18, 3, '2025-02-25', 'Completed', '509.25', '2025-02-25 10:45:00'),
(4, 8, 19, 4, '2025-02-26', 'Completed', '404.25', '2025-02-26 16:00:00'),
(5, 9, 20, 5, '2025-02-27', 'Completed', '425.25', '2025-02-27 09:35:00'),
(6, 9, 21, 6, '2025-02-28', 'Completed', '241.50', '2025-02-28 14:10:00'),
(7, 10, 22, 7, '2025-03-01', 'Completed', '131.25', '2025-03-01 16:25:00'),
(8, 10, 23, 8, '2025-03-02', 'Completed', '210.00', '2025-03-02 18:40:00'),
(9, 11, 24, 9, '2025-03-03', 'Completed', '89.25', '2025-03-03 08:55:00'),
(10, 11, 25, 10, '2025-03-04', 'Completed', '57.75', '2025-03-04 19:20:00'),
(11, 12, 26, 11, '2025-03-05', 'Completed', '357.00', '2025-03-05 12:05:00'),
(12, 12, 16, 12, '2025-03-06', 'Completed', '152.25', '2025-03-06 22:30:00'),
(13, 7, 16, 13, '2024-02-01', 'Completed', '100.00', '2025-03-25 12:33:07'),
(14, 7, 16, 14, '2024-02-15', 'Completed', '75.00', '2025-03-25 12:33:16'),
(15, 7, 16, 15, '2024-03-10', 'Completed', '120.00', '2025-03-25 12:33:23'),
(16, 7, 16, 16, '2024-04-05', 'Completed', '95.00', '2025-03-25 12:33:32'),
(17, 7, 16, 17, '2024-05-20', 'Completed', '250.00', '2025-03-25 12:33:45'),
(18, 7, 16, 18, '2024-07-08', 'Completed', '180.00', '2025-03-25 12:33:51'),
(19, 7, 16, 19, '2024-09-15', 'Completed', '300.00', '2025-03-25 12:33:59'),
(20, 7, 16, 20, '2024-11-02', 'Completed', '90.00', '2025-03-25 12:34:06'),
(21, 7, 16, 21, '2025-01-10', 'Completed', '135.00', '2025-03-25 12:34:13'),
(79, 10, 18, 22, '2025-03-07', 'Completed', '231.00', '2025-03-25 23:14:17'),
(80, 10, 18, 23, '2025-03-09', 'Completed', '84.00', '2025-03-25 23:14:25'),
(81, 11, 19, 24, '2025-03-12', 'Completed', '94.50', '2025-03-25 23:14:35'),
(82, 12, 26, 25, '2025-03-14', 'Completed', '212.10', '2025-03-25 23:14:44'),
(83, 12, 26, 26, '2025-03-16', 'Completed', '110.25', '2025-03-25 23:15:15');

-- --------------------------------------------------------

--
-- Table structure for table `payment_mst`
--

CREATE TABLE `payment_mst` (
  `payment_id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `payment_status` enum('Pending','Completed','Failed') NOT NULL,
  `amount` decimal(7,2) NOT NULL,
  `payment_mode` varchar(50) NOT NULL DEFAULT 'UPI',
  `transaction_id` varchar(12) DEFAULT NULL,
  `payment_date` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_mst`
--

INSERT INTO `payment_mst` (`payment_id`, `order_id`, `payment_status`, `amount`, `payment_mode`, `transaction_id`, `payment_date`, `created_at`) VALUES
(1, 13, 'Completed', '89.25', 'Credit Card', 'TXN100013', '2024-02-01 10:30:00', '2024-02-01 05:00:00'),
(2, 14, 'Completed', '210.00', 'Credit Card', 'TXN100014', '2024-02-15 12:00:00', '2024-02-15 06:30:00'),
(3, 15, 'Completed', '105.00', 'Credit Card', 'TXN100015', '2024-03-10 14:45:00', '2024-03-10 09:15:00'),
(4, 16, 'Completed', '105.00', 'Credit Card', 'TXN100016', '2024-04-05 08:45:00', '2024-04-05 03:15:00'),
(5, 17, 'Completed', '105.00', 'Credit Card', 'TXN100017', '2024-05-20 13:00:00', '2024-05-20 07:30:00'),
(6, 18, 'Completed', '89.25', 'Credit Card', 'TXN100018', '2024-07-08 11:15:00', '2024-07-08 05:45:00'),
(7, 19, 'Completed', '89.25', 'Credit Card', 'TXN100019', '2024-09-15 17:00:00', '2024-09-15 11:30:00'),
(8, 20, 'Completed', '210.00', 'Credit Card', 'TXN100020', '2024-11-02 18:30:00', '2024-11-02 13:00:00'),
(9, 21, 'Completed', '89.25', 'Credit Card', 'TXN100021', '2025-01-10 08:00:00', '2025-01-10 02:30:00'),
(10, 1, 'Completed', '341.25', 'Credit Card', 'TXN100001', '2025-02-23 11:15:00', '2025-02-23 05:45:00'),
(11, 2, 'Completed', '147.00', 'Credit Card', 'TXN100002', '2025-02-24 12:30:00', '2025-02-24 07:00:00'),
(12, 3, 'Completed', '509.25', 'Credit Card', 'TXN100003', '2025-02-25 10:45:00', '2025-02-25 05:15:00'),
(13, 4, 'Completed', '404.25', 'Credit Card', 'TXN100004', '2025-02-26 16:00:00', '2025-02-26 10:30:00'),
(14, 5, 'Completed', '425.25', 'Credit Card', 'TXN100005', '2025-02-27 09:35:00', '2025-02-27 04:05:00'),
(15, 6, 'Completed', '241.50', 'Credit Card', 'TXN100006', '2025-02-28 14:10:00', '2025-02-28 08:40:00'),
(16, 7, 'Completed', '131.25', 'Credit Card', 'TXN100007', '2025-03-01 16:25:00', '2025-03-01 10:55:00'),
(17, 8, 'Completed', '210.00', 'Credit Card', 'TXN100008', '2025-03-02 18:40:00', '2025-03-02 13:10:00'),
(18, 9, 'Completed', '89.25', 'Credit Card', 'TXN100009', '2025-03-03 08:55:00', '2025-03-03 03:25:00'),
(19, 10, 'Completed', '57.75', 'Credit Card', 'TXN100010', '2025-03-04 19:20:00', '2025-03-04 13:50:00'),
(20, 11, 'Completed', '357.00', 'Credit Card', 'TXN100011', '2025-03-05 12:05:00', '2025-03-05 06:35:00'),
(21, 12, 'Completed', '152.25', 'Credit Card', 'TXN100012', '2025-03-06 22:30:00', '2025-03-06 17:00:00'),
(47, 79, 'Completed', '231.00', 'Credit Card', 'TXN100013', '2025-03-07 10:05:00', '2025-03-25 17:44:17'),
(48, 80, 'Completed', '84.00', 'Credit Card', 'TXN100014', '2025-03-09 12:20:00', '2025-03-25 17:44:25'),
(49, 81, 'Completed', '94.50', 'Credit Card', 'TXN100015', '2025-03-12 09:35:00', '2025-03-25 17:44:35'),
(50, 82, 'Completed', '212.10', 'Credit Card', 'TXN100016', '2025-03-14 15:50:00', '2025-03-25 17:44:44'),
(51, 83, 'Completed', '110.25', 'Credit Card', 'TXN100017', '2025-03-16 18:25:00', '2025-03-25 17:44:50');

-- --------------------------------------------------------

--
-- Table structure for table `service_provider_reg_mst`
--

CREATE TABLE `service_provider_reg_mst` (
  `provider_id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(30) NOT NULL,
  `last_name` varchar(30) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `PASSWORD` varchar(15) NOT NULL,
  `phone` char(11) DEFAULT NULL,
  `specialties` text DEFAULT NULL,
  `experience_years` tinyint(3) UNSIGNED DEFAULT NULL,
  `rating` decimal(3,2) DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `address_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_provider_reg_mst`
--

INSERT INTO `service_provider_reg_mst` (`provider_id`, `first_name`, `last_name`, `email`, `PASSWORD`, `phone`, `specialties`, `experience_years`, `rating`, `user_id`, `address_id`, `created_at`, `updated_at`) VALUES
(1, 'Neha', 'Gupta', 'neha.gupta@example.com', 'password789', '9090998789', 'Gujarati food', 6, '9.60', 104, 21, '2024-01-20 15:06:38', '2024-05-20 15:06:38'),
(2, 'Priya', 'Kapoor', 'priya.kapoor@example.com', 'password#12', '9879876567', 'Sindhi food', 8, '9.80', 105, 20, '2025-01-26 15:06:38', '2025-01-26 15:06:38'),
(3, 'Vira', 'Singh', 'vira.singh@example.com', 'password@09', '9791929394', 'Punjabi food', 7, '8.00', 109, 16, '2024-01-23 15:06:38', '2024-02-23 15:06:38'),
(4, 'Priya', 'Bhatnagar', 'priya.bhatnagar@example.com', 'password@15', '9876543278', 'South Indian', 8, '9.00', 110, 17, '2024-01-22 15:06:38', '2024-01-26 15:06:38'),
(5, 'Ankita', 'Sharma', 'ankita.sharma@example.com', 'password@17', '9789765434', 'Sindhi food', 9, '8.50', 111, 18, '2025-01-26 15:06:38', '2025-01-26 15:06:38'),
(6, 'Maahika', 'Sharma', 'maahika@gmail.com', 'maahika@123', '9988778984', 'Gujarati Food', 5, '5.00', 112, 21, '2025-02-06 17:55:08', '2025-02-06 17:55:08'),
(7, 'Rajvi', 'Sharma', 'rajvi.sharma@gmail.com', 'password@27', '9789098765', 'Rajasthani Food', 6, '8.90', 119, 22, '2025-03-16 14:50:00', '2025-03-16 14:50:00'),
(8, 'Tanya', 'Malhotra', 'tanya.malhotra@gmail.com', 'password@28', '9879876543', 'Bengali Food', 5, '9.10', 120, 23, '2025-03-17 08:15:00', '2025-03-17 08:15:00'),
(9, 'Ishita', 'Trivedi', 'ishita.trivedi@gmail.com', 'password@29', '9678098765', 'Maharashtrian Food', 7, '9.00', 121, 24, '2025-03-18 06:00:00', '2025-03-18 06:00:00'),
(10, 'Sanya', 'Gupta', 'sanya.gupta@gmail.com', 'password@30', '9765674321', 'Kashmiri Food', 4, '8.70', 122, 25, '2025-03-19 03:50:00', '2025-03-19 03:50:00'),
(11, 'Nehal', 'Patel', 'nehal.patel@gmail.com', 'password@31', '9898981234', 'Malvani Food', 8, '9.20', 123, 26, '2025-03-20 10:00:00', '2025-03-20 10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `state_table`
--

CREATE TABLE `state_table` (
  `state_id` int(10) UNSIGNED NOT NULL,
  `state_name` varchar(30) NOT NULL,
  `country_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `state_table`
--

INSERT INTO `state_table` (`state_id`, `state_name`, `country_id`) VALUES
(1, 'Gujarat', 1),
(2, 'Maharashtra', 1),
(3, 'Rajasthan', 1),
(4, 'Punjab', 1),
(5, 'Uttar Pradesh', 1),
(6, 'California', 2),
(7, 'Quebec', 3),
(8, 'New South Wales', 4),
(9, 'Bavaria', 6),
(10, 'Tokyo', 8);

-- --------------------------------------------------------

--
-- Table structure for table `subscription_mst`
--

CREATE TABLE `subscription_mst` (
  `subscription_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `subscription_type_id` int(10) UNSIGNED NOT NULL,
  `status` enum('Active','Expired') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `transaction_id` varchar(50) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `payment_mode` varchar(20) NOT NULL,
  `payment_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscription_mst`
--

INSERT INTO `subscription_mst` (`subscription_id`, `customer_id`, `start_date`, `end_date`, `subscription_type_id`, `status`, `created_at`, `transaction_id`, `amount_paid`, `payment_mode`, `payment_date`) VALUES
(1, 7, '2025-02-01', '2025-03-03', 1, 'Expired', '2025-02-01 04:30:00', 'TXN10001', '1500.00', 'Credit Card', '2025-02-01 00:00:00'),
(2, 8, '2025-02-15', '2025-05-17', 2, 'Active', '2025-02-15 06:00:00', 'TXN10002', '4000.00', 'Credit Card', '2025-02-15 00:00:00'),
(3, 9, '2025-03-01', '2026-03-04', 3, 'Active', '2025-03-01 04:15:00', 'TXN10003', '15000.00', 'UPI', '2025-03-01 00:00:00'),
(4, 10, '2025-03-10', '2025-04-12', 1, 'Active', '2025-03-10 02:50:00', 'TXN10004', '1500.00', 'Credit Card', '2025-03-10 00:00:00'),
(5, 11, '2025-03-20', '2025-06-23', 2, 'Active', '2025-03-20 06:40:00', 'TXN10005', '4000.00', 'Credit Card', '2025-03-20 00:00:00'),
(6, 7, '2024-01-22', '2024-02-24', 1, 'Expired', '2024-01-22 04:00:00', 'TXN10006', '1500.00', 'Credit Card', '2024-01-22 00:00:00'),
(7, 7, '2024-02-19', '2024-03-22', 1, 'Expired', '2024-02-19 04:35:00', 'TXN10007', '1500.00', 'UPI', '2024-02-19 00:00:00'),
(8, 7, '2024-03-21', '2024-04-24', 1, 'Expired', '2024-03-21 03:20:00', 'TXN10008', '1500.00', 'Credit Card', '2024-03-21 00:00:00'),
(9, 7, '2024-04-18', '2024-05-21', 1, 'Expired', '2024-04-18 05:40:00', 'TXN10009', '1500.00', 'Credit Card', '2024-04-18 00:00:00'),
(10, 7, '2024-05-23', '2024-06-26', 1, 'Expired', '2024-05-23 08:55:00', 'TXN10010', '1500.00', 'Credit Card', '2024-05-23 00:00:00'),
(11, 7, '2024-06-20', '2024-07-23', 1, 'Expired', '2024-06-20 10:45:00', 'TXN10011', '1500.00', 'Credit Card', '2024-06-20 00:00:00'),
(12, 7, '2024-07-25', '2024-08-28', 1, 'Expired', '2024-07-25 04:25:00', 'TXN10012', '1500.00', 'Credit Card', '2024-07-25 00:00:00'),
(13, 7, '2024-08-22', '2024-09-25', 1, 'Expired', '2024-08-22 08:05:00', 'TXN10013', '1500.00', 'UPI', '2024-08-22 00:00:00'),
(14, 7, '2024-09-27', '2024-10-30', 1, 'Expired', '2024-09-27 02:15:00', 'TXN10014', '1500.00', 'Credit Card', '2024-09-27 00:00:00'),
(15, 12, '2025-03-22', '2025-06-27', 2, 'Active', '2025-03-21 04:30:00', 'TXN10015', '4000.00', 'Credit Card', '2025-03-22 00:00:00'),
(16, 13, '2025-03-12', '2025-06-17', 2, 'Active', '2025-03-11 04:30:00', 'TXN10016', '4000.00', 'Credit Card', '2025-03-12 00:00:00'),
(17, 14, '2025-03-15', '2026-03-27', 3, 'Active', '2025-03-11 04:30:00', 'TXN10017', '15000.00', 'Credit Card', '2025-03-15 00:00:00'),
(18, 15, '2025-03-18', '2025-06-23', 2, 'Active', '2025-03-11 04:30:00', 'TXN10018', '4000.00', 'Credit Card', '2025-03-18 00:00:00'),
(19, 16, '2025-03-14', '2025-06-19', 2, 'Active', '2025-03-11 04:30:00', 'TXN10019', '4000.00', 'Credit Card', '2025-03-14 00:00:00'),
(20, 17, '2025-03-20', '2026-03-26', 3, 'Active', '2025-03-11 04:30:00', 'TXN10020', '15000.00', 'Credit Card', '2025-03-20 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_type_tbl`
--

CREATE TABLE `subscription_type_tbl` (
  `subscription_type_id` int(10) UNSIGNED NOT NULL,
  `subscription_type` enum('Monthly','Quarterly','Half-Yearly','Annually') NOT NULL,
  `price` decimal(7,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscription_type_tbl`
--

INSERT INTO `subscription_type_tbl` (`subscription_type_id`, `subscription_type`, `price`, `description`, `created_at`) VALUES
(1, 'Monthly', '1500.00', 'Monthly subscription plan', '2025-01-20 15:25:56'),
(2, 'Quarterly', '4000.00', 'Quarterly subscription plan', '2025-01-20 15:25:56'),
(3, 'Annually', '15000.00', 'Yearly subscription plan', '2025-01-20 15:25:56');

-- --------------------------------------------------------

--
-- Table structure for table `vacation_mode_tbl`
--

CREATE TABLE `vacation_mode_tbl` (
  `vacation_id` int(10) UNSIGNED NOT NULL,
  `subscription_id` int(10) UNSIGNED NOT NULL,
  `vacation_start_date` datetime NOT NULL,
  `vacation_end_date` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vacation_mode_tbl`
--

INSERT INTO `vacation_mode_tbl` (`vacation_id`, `subscription_id`, `vacation_start_date`, `vacation_end_date`, `created_at`) VALUES
(1, 1, '2025-02-25 00:00:00', '2025-02-27 00:00:00', '2025-02-25 03:30:00'),
(2, 2, '2025-05-10 00:00:00', '2025-05-12 00:00:00', '2025-05-10 05:45:00'),
(3, 3, '2026-02-25 00:00:00', '2026-02-28 00:00:00', '2026-02-25 05:00:00'),
(4, 4, '2025-04-05 00:00:00', '2025-04-07 00:00:00', '2025-04-05 03:15:00'),
(5, 5, '2025-06-15 00:00:00', '2025-06-18 00:00:00', '2025-06-15 06:50:00'),
(15, 6, '2024-02-10 00:00:00', '2024-02-12 00:00:00', '2024-02-10 04:00:00'),
(16, 7, '2024-03-08 00:00:00', '2024-03-10 00:00:00', '2024-03-08 04:35:00'),
(17, 8, '2024-04-10 00:00:00', '2024-04-12 00:00:00', '2024-04-10 03:20:00'),
(18, 9, '2024-05-05 00:00:00', '2024-05-07 00:00:00', '2024-05-05 05:40:00'),
(19, 10, '2024-06-15 00:00:00', '2024-06-17 00:00:00', '2024-06-15 08:55:00'),
(20, 11, '2024-07-10 00:00:00', '2024-07-12 00:00:00', '2024-07-10 10:45:00'),
(21, 12, '2024-08-14 00:00:00', '2024-08-16 00:00:00', '2024-08-14 04:25:00'),
(22, 13, '2024-09-10 00:00:00', '2024-09-12 00:00:00', '2024-09-10 08:05:00'),
(23, 14, '2024-10-15 00:00:00', '2024-10-17 00:00:00', '2024-10-15 02:15:00'),
(24, 15, '2025-04-05 10:00:00', '2025-04-08 18:30:00', '2025-04-05 04:00:00'),
(25, 15, '2025-05-15 09:45:00', '2025-05-18 20:00:00', '2025-05-15 05:45:00'),
(26, 16, '2025-03-28 14:00:00', '2025-03-30 22:00:00', '2025-03-28 08:15:00'),
(27, 16, '2025-06-05 08:30:00', '2025-06-07 19:15:00', '2025-06-05 04:50:00'),
(28, 17, '2025-05-10 11:15:00', '2025-05-14 16:45:00', '2025-05-10 08:50:00'),
(29, 17, '2025-08-20 09:00:00', '2025-08-24 21:30:00', '2025-08-20 03:15:00'),
(30, 17, '2025-11-05 12:30:00', '2025-11-09 18:15:00', '2025-11-05 07:40:00'),
(31, 18, '2025-04-15 07:30:00', '2025-04-18 23:59:00', '2025-04-15 07:30:00'),
(32, 18, '2025-06-10 12:00:00', '2025-06-13 21:30:00', '2025-06-10 04:15:00'),
(33, 19, '2025-03-30 09:00:00', '2025-04-02 17:45:00', '2025-03-30 06:40:00'),
(34, 20, '2025-05-25 15:00:00', '2025-05-29 22:30:00', '2025-05-25 10:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address_table`
--
ALTER TABLE `address_table`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `city_id` (`city_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `cart_items_ibfk_2` (`menu_id`);

--
-- Indexes for table `cart_table`
--
ALTER TABLE `cart_table`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `city_table`
--
ALTER TABLE `city_table`
  ADD PRIMARY KEY (`city_id`),
  ADD KEY `state_id` (`state_id`);

--
-- Indexes for table `country_table`
--
ALTER TABLE `country_table`
  ADD PRIMARY KEY (`country_id`);

--
-- Indexes for table `customer_reg_mst`
--
ALTER TABLE `customer_reg_mst`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `address_id` (`address_id`);

--
-- Indexes for table `feedback_mst`
--
ALTER TABLE `feedback_mst`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_customer_id` (`customer_id`),
  ADD KEY `fk_feedback_order_item` (`order_item_id`);

--
-- Indexes for table `issue_mst`
--
ALTER TABLE `issue_mst`
  ADD PRIMARY KEY (`issue_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `login_mst`
--
ALTER TABLE `login_mst`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `menu_mst`
--
ALTER TABLE `menu_mst`
  ADD PRIMARY KEY (`menu_id`),
  ADD KEY `provider_id` (`provider_id`);

--
-- Indexes for table `menu_to_items`
--
ALTER TABLE `menu_to_items`
  ADD PRIMARY KEY (`mi_id`),
  ADD KEY `menu_id` (`menu_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `order_items_tbl`
--
ALTER TABLE `order_items_tbl`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `fk_order_items_menu` (`menu_id`);

--
-- Indexes for table `order_mst`
--
ALTER TABLE `order_mst`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `address_id` (`address_id`),
  ADD KEY `cart_id` (`cart_id`);

--
-- Indexes for table `payment_mst`
--
ALTER TABLE `payment_mst`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `service_provider_reg_mst`
--
ALTER TABLE `service_provider_reg_mst`
  ADD PRIMARY KEY (`provider_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `address_id` (`address_id`);

--
-- Indexes for table `state_table`
--
ALTER TABLE `state_table`
  ADD PRIMARY KEY (`state_id`),
  ADD KEY `country_id` (`country_id`);

--
-- Indexes for table `subscription_mst`
--
ALTER TABLE `subscription_mst`
  ADD PRIMARY KEY (`subscription_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `subscription_type_id` (`subscription_type_id`);

--
-- Indexes for table `subscription_type_tbl`
--
ALTER TABLE `subscription_type_tbl`
  ADD PRIMARY KEY (`subscription_type_id`);

--
-- Indexes for table `vacation_mode_tbl`
--
ALTER TABLE `vacation_mode_tbl`
  ADD PRIMARY KEY (`vacation_id`),
  ADD KEY `subscription_id` (`subscription_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address_table`
--
ALTER TABLE `address_table`
  MODIFY `address_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `cart_table`
--
ALTER TABLE `cart_table`
  MODIFY `cart_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `city_table`
--
ALTER TABLE `city_table`
  MODIFY `city_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `country_table`
--
ALTER TABLE `country_table`
  MODIFY `country_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `customer_reg_mst`
--
ALTER TABLE `customer_reg_mst`
  MODIFY `customer_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `feedback_mst`
--
ALTER TABLE `feedback_mst`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `issue_mst`
--
ALTER TABLE `issue_mst`
  MODIFY `issue_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `login_mst`
--
ALTER TABLE `login_mst`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `item_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `menu_mst`
--
ALTER TABLE `menu_mst`
  MODIFY `menu_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `menu_to_items`
--
ALTER TABLE `menu_to_items`
  MODIFY `mi_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=148;

--
-- AUTO_INCREMENT for table `order_items_tbl`
--
ALTER TABLE `order_items_tbl`
  MODIFY `order_item_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `order_mst`
--
ALTER TABLE `order_mst`
  MODIFY `order_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `payment_mst`
--
ALTER TABLE `payment_mst`
  MODIFY `payment_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `service_provider_reg_mst`
--
ALTER TABLE `service_provider_reg_mst`
  MODIFY `provider_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `state_table`
--
ALTER TABLE `state_table`
  MODIFY `state_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `subscription_mst`
--
ALTER TABLE `subscription_mst`
  MODIFY `subscription_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `subscription_type_tbl`
--
ALTER TABLE `subscription_type_tbl`
  MODIFY `subscription_type_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vacation_mode_tbl`
--
ALTER TABLE `vacation_mode_tbl`
  MODIFY `vacation_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `address_table`
--
ALTER TABLE `address_table`
  ADD CONSTRAINT `address_table_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `city_table` (`city_id`);

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `cart_table` (`cart_id`),
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menu_mst` (`menu_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu_mst` (`menu_id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_table`
--
ALTER TABLE `cart_table`
  ADD CONSTRAINT `cart_table_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_reg_mst` (`customer_id`);

--
-- Constraints for table `city_table`
--
ALTER TABLE `city_table`
  ADD CONSTRAINT `city_table_ibfk_1` FOREIGN KEY (`state_id`) REFERENCES `state_table` (`state_id`);

--
-- Constraints for table `customer_reg_mst`
--
ALTER TABLE `customer_reg_mst`
  ADD CONSTRAINT `customer_reg_mst_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `login_mst` (`user_id`),
  ADD CONSTRAINT `customer_reg_mst_ibfk_2` FOREIGN KEY (`address_id`) REFERENCES `address_table` (`address_id`);

--
-- Constraints for table `feedback_mst`
--
ALTER TABLE `feedback_mst`
  ADD CONSTRAINT `fk_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customer_reg_mst` (`customer_id`),
  ADD CONSTRAINT `fk_feedback_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items_tbl` (`order_item_id`);

--
-- Constraints for table `issue_mst`
--
ALTER TABLE `issue_mst`
  ADD CONSTRAINT `issue_mst_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_reg_mst` (`customer_id`);

--
-- Constraints for table `menu_mst`
--
ALTER TABLE `menu_mst`
  ADD CONSTRAINT `menu_mst_ibfk_1` FOREIGN KEY (`provider_id`) REFERENCES `service_provider_reg_mst` (`provider_id`);

--
-- Constraints for table `menu_to_items`
--
ALTER TABLE `menu_to_items`
  ADD CONSTRAINT `menu_to_items_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menu_mst` (`menu_id`),
  ADD CONSTRAINT `menu_to_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `menu_items` (`item_id`);

--
-- Constraints for table `order_items_tbl`
--
ALTER TABLE `order_items_tbl`
  ADD CONSTRAINT `fk_order_items_menu` FOREIGN KEY (`menu_id`) REFERENCES `menu_mst` (`menu_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_tbl_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order_mst` (`order_id`),
  ADD CONSTRAINT `order_items_tbl_ibfk_3` FOREIGN KEY (`menu_id`) REFERENCES `menu_mst` (`menu_id`);

--
-- Constraints for table `order_mst`
--
ALTER TABLE `order_mst`
  ADD CONSTRAINT `order_mst_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_reg_mst` (`customer_id`),
  ADD CONSTRAINT `order_mst_ibfk_2` FOREIGN KEY (`address_id`) REFERENCES `address_table` (`address_id`),
  ADD CONSTRAINT `order_mst_ibfk_3` FOREIGN KEY (`cart_id`) REFERENCES `cart_table` (`cart_id`);

--
-- Constraints for table `payment_mst`
--
ALTER TABLE `payment_mst`
  ADD CONSTRAINT `payment_mst_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order_mst` (`order_id`);

--
-- Constraints for table `service_provider_reg_mst`
--
ALTER TABLE `service_provider_reg_mst`
  ADD CONSTRAINT `service_provider_reg_mst_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `login_mst` (`user_id`),
  ADD CONSTRAINT `service_provider_reg_mst_ibfk_2` FOREIGN KEY (`address_id`) REFERENCES `address_table` (`address_id`);

--
-- Constraints for table `state_table`
--
ALTER TABLE `state_table`
  ADD CONSTRAINT `state_table_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `country_table` (`country_id`);

--
-- Constraints for table `subscription_mst`
--
ALTER TABLE `subscription_mst`
  ADD CONSTRAINT `subscription_mst_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer_reg_mst` (`customer_id`),
  ADD CONSTRAINT `subscription_mst_ibfk_2` FOREIGN KEY (`subscription_type_id`) REFERENCES `subscription_type_tbl` (`subscription_type_id`);

--
-- Constraints for table `vacation_mode_tbl`
--
ALTER TABLE `vacation_mode_tbl`
  ADD CONSTRAINT `vacation_mode_tbl_ibfk_1` FOREIGN KEY (`subscription_id`) REFERENCES `subscription_mst` (`subscription_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
