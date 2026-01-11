-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2024 at 05:46 PM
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
-- Database: `vehicle_rental_login`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `Id` int(11) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`Id`, `Email`, `Password`) VALUES
(1, 'albertbelbase018@gmail.com', '1');

-- --------------------------------------------------------

--
-- Table structure for table `booking_requests`
--

CREATE TABLE `booking_requests` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `car_id` int(11) DEFAULT NULL,
  `pickup_date` date DEFAULT NULL,
  `dropoff_date` date DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `total_cost` decimal(10,2) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `payment_status` enum('pending','completed','failed') DEFAULT 'pending',
  `status` enum('pending','approved','rejected','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rejection_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_requests`
--

INSERT INTO `booking_requests` (`booking_id`, `user_id`, `car_id`, `pickup_date`, `dropoff_date`, `duration`, `total_cost`, `message`, `payment_status`, `status`, `created_at`, `rejection_reason`) VALUES
(18, 5, 29, '2024-12-28', '2025-01-08', 11, 82500.00, 'sdfghj', 'pending', 'pending', '2024-12-28 07:00:12', NULL),
(19, 5, 29, '2024-12-28', '2024-12-09', 19, 142500.00, 'asxdfghj', 'pending', 'pending', '2024-12-28 07:19:45', NULL),
(20, 5, 29, '2024-12-28', '2024-12-11', 17, 127500.00, 'asdfgh', 'pending', 'pending', '2024-12-28 07:41:39', NULL),
(21, 5, 29, '2024-12-28', '2025-01-01', 4, 30000.00, 'asdfg', 'pending', 'pending', '2024-12-28 08:12:41', NULL),
(22, 5, 29, '2024-12-28', '2025-01-09', 12, 90000.00, 'asdfgh', 'pending', 'pending', '2024-12-28 08:14:12', NULL),
(23, 5, 27, '2025-01-10', '2025-01-24', 14, 112000.00, 'asdfg', 'pending', 'approved', '2024-12-28 08:16:51', NULL),
(24, 5, 29, '2024-12-28', '2025-01-09', 12, 90000.00, 'asdfg', 'pending', 'approved', '2024-12-28 08:20:32', 'asdfghj');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `car_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `car_name` varchar(255) DEFAULT NULL,
  `fuel_type` varchar(50) DEFAULT NULL,
  `seating_capacity` int(11) DEFAULT NULL,
  `registration_number` varchar(50) DEFAULT NULL,
  `price_per_day` decimal(10,2) DEFAULT NULL,
  `drop_off_location` varchar(100) DEFAULT NULL,
  `car_description` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','cancelled') DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `availability_start_date` date DEFAULT NULL,
  `availability_end_date` date DEFAULT NULL,
  `added_by` varchar(10) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`car_id`, `user_id`, `car_name`, `fuel_type`, `seating_capacity`, `registration_number`, `price_per_day`, `drop_off_location`, `car_description`, `status`, `rejection_reason`, `created_at`, `availability_start_date`, `availability_end_date`, `added_by`) VALUES
(26, 5, 'Honda Civic 2500c ', 'EV', 5, '253-456-66', 50000.00, 'Boudha', 'asdfghjkl', 'approved', NULL, '2024-12-26 17:35:02', '2024-12-26', '2025-01-08', 'user'),
(27, 6, 'Mahindra Bolero', 'EV', 8, '1312313', 8000.00, 'Boudha', 'ac\r\n10000 run', 'approved', NULL, '2024-12-26 17:41:40', '2025-01-10', '2025-01-24', 'user'),
(28, 8, '2018 Hyundai i10', 'EV', 5, '253-456-66', 10000.00, 'Boudha', 'description \r\nsmooth\r\nfast', 'approved', NULL, '2024-12-26 17:49:00', '2025-01-03', '2025-01-11', 'user'),
(29, NULL, '2018 Toyota Fortuner', 'EV', 8, '253-456-66', 7500.00, 'Thamel', 'fast', 'approved', NULL, '2024-12-26 17:54:52', NULL, NULL, 'admin'),
(30, NULL, 'Mahindra Scorpio', 'Petrol', 6, '253-456-66', 12000.00, 'Thamel', 'Car for Rent:\r\n\r\nCompact and fuel-efficient, this car is perfect for city driving or weekend getaways. Features include air conditioning, Bluetooth connectivity, and ample trunk space. Ideal for solo travelers or small groups. Book now for an affordable and convenient ride!', 'approved', NULL, '2024-12-26 18:02:05', NULL, NULL, 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `car_documents`
--

CREATE TABLE `car_documents` (
  `document_id` int(11) NOT NULL,
  `car_id` int(11) DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_documents`
--

INSERT INTO `car_documents` (`document_id`, `car_id`, `document_path`) VALUES
(29, 26, 'admin/uploads/proof/Bill book 1.png'),
(30, 26, 'admin/uploads/proof/Bill book 2.png'),
(31, 27, 'admin/uploads/proof/Bill book 2.1.png'),
(32, 27, 'admin/uploads/proof/Bill book 2.2.png'),
(33, 28, 'admin/uploads/proof/Bill book 3.1.png'),
(34, 28, 'admin/uploads/proof/Bill book 3.2.png');

-- --------------------------------------------------------

--
-- Table structure for table `car_images`
--

CREATE TABLE `car_images` (
  `image_id` int(11) NOT NULL,
  `car_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_images`
--

INSERT INTO `car_images` (`image_id`, `car_id`, `image_path`) VALUES
(104, 26, 'admin/uploads/3.jpeg'),
(105, 26, 'admin/uploads/4.jpeg'),
(106, 26, 'admin/uploads/5.jpeg'),
(108, 26, 'admin/uploads/1.jpeg'),
(109, 27, 'admin/uploads/big_with_watermark_mahindra-scorpio-seti-dhangadi-4781 (2).jpg'),
(110, 27, 'admin/uploads/big_with_watermark_mahindra-scorpio-seti-dhangadi-4781 (1).jpg'),
(111, 27, 'admin/uploads/big_with_watermark_mahindra-scorpio-seti-dhangadi-4781 (3).jpg'),
(112, 27, 'admin/uploads/big_with_watermark_mahindra-scorpio-seti-dhangadi-4781 (3).jpg'),
(113, 27, 'admin/uploads/big_with_watermark_mahindra-scorpio-seti-dhangadi-4781.jpg'),
(114, 28, 'admin/uploads/big_with_watermark_volkswagen-polo-bagmati-kathmandu-4768 (1).jpg'),
(115, 28, 'admin/uploads/big_with_watermark_volkswagen-polo-bagmati-kathmandu-4768 (2).jpg'),
(116, 28, 'admin/uploads/big_with_watermark_volkswagen-polo-bagmati-kathmandu-4768 (3).jpg'),
(117, 28, 'admin/uploads/big_with_watermark_volkswagen-polo-bagmati-kathmandu-4768 (4).jpg'),
(118, 28, 'admin/uploads/big_with_watermark_volkswagen-polo-bagmati-kathmandu-4768.jpg'),
(119, 29, './admin/uploads/big_with_watermark_hyundai-i20-gandaki-pokhara-4763 (1).jpeg'),
(120, 29, './admin/uploads/big_with_watermark_hyundai-i20-gandaki-pokhara-4763 (2).jpeg'),
(121, 29, './admin/uploads/big_with_watermark_hyundai-i20-gandaki-pokhara-4763 (3).jpeg'),
(122, 29, './admin/uploads/big_with_watermark_hyundai-i20-gandaki-pokhara-4763 (4).jpeg'),
(123, 29, './admin/uploads/big_with_watermark_hyundai-i20-gandaki-pokhara-4763.jpeg'),
(124, 30, './admin/uploads/big_with_watermark_mahindra-bolero-bagmati-bhaktapur-4707 (1).jpg'),
(125, 30, './admin/uploads/big_with_watermark_mahindra-bolero-bagmati-bhaktapur-4707.jpg'),
(126, 30, './admin/uploads/big_with_watermark_mahindra-bolero-lumbini-butwal-4323 (1).jpg'),
(127, 30, './admin/uploads/big_with_watermark_mahindra-bolero-lumbini-butwal-4323 (2).jpg'),
(128, 30, './admin/uploads/big_with_watermark_mahindra-bolero-lumbini-butwal-4323 (3).jpg'),
(130, 26, 'admin/uploads/2.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `email`, `password`, `created_at`) VALUES
(2, 'Albert Belbase', 'admin@gmail.com', 'admin@gmail.com', '0000-00-00 00:00:00'),
(5, 'anu', 'a@gmail.com', 'a@gmail.com', '2024-10-25 12:06:01'),
(6, 'dilip', 'dilip@gmail.com', 'dilip@gmail.com', '2024-11-13 11:25:58'),
(7, 'Bishnu Ch', 'Bishnu@gmail.com', 'Bishnu@gmail.com', '2024-11-15 11:23:43'),
(8, 'Ram Ch', 'ram@gmail.com', 'ram@gmail.com', '2024-12-06 12:25:49'),
(9, 'Rishi', 'Rishi@123', '12345', '2024-12-07 17:17:58'),
(10, 'Jina li', 'jina@gmail.com', '12345', '2024-12-12 12:46:56'),
(11, 'Raam', 'a@123', 'asdfgh', '2024-12-26 20:06:30');

-- --------------------------------------------------------

--
-- Table structure for table `verification_requests`
--

CREATE TABLE `verification_requests` (
  `request_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `citizenship_front` varchar(255) DEFAULT NULL,
  `citizenship_back` varchar(255) DEFAULT NULL,
  `license_front` varchar(255) DEFAULT NULL,
  `license_back` varchar(255) DEFAULT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `verification_requests`
--

INSERT INTO `verification_requests` (`request_id`, `user_id`, `address`, `phone`, `dob`, `citizenship_front`, `citizenship_back`, `license_front`, `license_back`, `status`, `rejection_reason`) VALUES
(8, 5, 'Dhapasi', '9823437871', '2024-10-24', 'Screenshot 2024-09-28 133848.png', 'Screenshot 2024-09-28 133848.png', 'Screenshot 2024-09-28 133848.png', 'Screenshot 2024-09-28 133848.png', 'accepted', NULL),
(9, 5, 'Dhapasi', '9823437871', '2024-10-24', 'Screenshot 2024-09-28 133848.png', 'Screenshot 2024-09-28 133848.png', 'Screenshot 2024-09-28 133848.png', 'Screenshot 2024-09-28 133848.png', 'accepted', NULL),
(10, 2, 'Dhapasi', '9823437871', '2024-10-01', 'Screenshot 2024-09-20 115233.png', 'Screenshot 2024-09-20 115233.png', 'Screenshot 2024-09-20 115233.png', 'Screenshot 2024-09-20 115233.png', 'rejected', ''),
(11, 6, 'Dhapasi', '++565465+565', '2024-11-12', 'Digital Signature.png', 'Digital Signature.png', 'Torn Paper DJ Music Party Night Instagram Post.png', 'Torn Paper DJ Music Party Night Instagram Post.png', 'accepted', NULL),
(12, 7, 'Dhapasi', '65465131', '2024-11-12', 'License-Front.jpeg', 'License-Back.jpeg', 'License-Front.jpeg', 'License-Back.jpeg', 'accepted', NULL),
(13, 5, 'Dhapasi', '9823437871', '2024-12-04', 'Citizen-ship Front.jpeg', 'Citizen-ship Back.jpeg', 'License-Front.jpeg', 'License-Back.jpeg', 'pending', NULL),
(14, 8, 'Dhapasi', '1234567890', NULL, 'Citizen-ship Back.jpeg', 'Citizen-ship Front.jpeg', 'License-Back.jpeg', 'License-Front.jpeg', 'accepted', NULL),
(15, 6, 'Dhapasi', '9823437871', NULL, 'Bill book 2.png', 'Bill book 1.png', 'Bill book 1.png', 'Bill book 2.png', 'accepted', NULL),
(16, 6, 'Dhapasi', '9823437871', NULL, 'golden-retriever-dog-21668976.webp', 'golden-retriever-dog-21668976.webp', 'Bill book 2.png', 'Bill book 1.png', 'accepted', NULL),
(17, 8, 'Dhapasi', '9823437871', NULL, 'Citizen-ship Back.jpeg', 'Citizen-ship Front.jpeg', 'License-Front.jpeg', 'License-Back.jpeg', 'accepted', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `booking_requests`
--
ALTER TABLE `booking_requests`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`car_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `car_documents`
--
ALTER TABLE `car_documents`
  ADD PRIMARY KEY (`document_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `car_images`
--
ALTER TABLE `car_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `verification_requests`
--
ALTER TABLE `verification_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `booking_requests`
--
ALTER TABLE `booking_requests`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `car_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `car_documents`
--
ALTER TABLE `car_documents`
  MODIFY `document_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `car_images`
--
ALTER TABLE `car_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `verification_requests`
--
ALTER TABLE `verification_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_requests`
--
ALTER TABLE `booking_requests`
  ADD CONSTRAINT `booking_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `booking_requests_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `cars` (`car_id`);

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `cars_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `car_documents`
--
ALTER TABLE `car_documents`
  ADD CONSTRAINT `car_documents_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `cars` (`car_id`);

--
-- Constraints for table `car_images`
--
ALTER TABLE `car_images`
  ADD CONSTRAINT `car_images_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `cars` (`car_id`);

--
-- Constraints for table `verification_requests`
--
ALTER TABLE `verification_requests`
  ADD CONSTRAINT `verification_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
