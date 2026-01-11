-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 10, 2025 at 01:09 PM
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
(1, 'albertbelbase018@gmail.com', 'albertbelbase018@gmail.com');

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
  `message` text DEFAULT NULL,
  `status` enum('approved','canceled','completed') NOT NULL DEFAULT 'approved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_requests`
--

INSERT INTO `booking_requests` (`booking_id`, `user_id`, `car_id`, `pickup_date`, `dropoff_date`, `duration`, `message`, `status`, `created_at`) VALUES
(133, 21, 50, '2025-03-10', '2025-03-17', 7, 'Zxasdas', 'approved', '2025-03-09 05:17:49'),
(134, 21, 51, '2025-03-13', '2025-03-16', 3, 'book this car', 'approved', '2025-03-09 06:44:23');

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
(50, NULL, '2019 Ford Model T', 'Petrol', 5, '253-456-66', 1000.00, 'Thamel', 'Mileage: Approximately 15-18 km/l.\r\nCondition: Generally good with regular maintenance.\r\nSeating Capacity: Accommodates up to 8 passengers.\r\nEngine: 1.0L petrol engine with 5-speed manual transmission.\r\nFeatures: Spacious interior, basic safety features, and optional air conditioning.', 'approved', NULL, '2025-03-05 01:03:45', NULL, NULL, 'admin'),
(51, NULL, '2022 Ford Hyundai Santa Fe', 'Petrol', 5, '253-456-66', 2000.00, 'Boudha', 'Mileage: Approximately 15-18 km/l.\r\nCondition: Generally good with regular maintenance.\r\nSeating Capacity: Accommodates up to 8 passengers.\r\nEngine: 1.0L petrol engine with 5-speed manual transmission.\r\nFeatures: Spacious interior, basic safety features, and optional air conditioning.', 'approved', NULL, '2025-03-05 01:09:25', NULL, NULL, 'admin'),
(52, 21, 'Land Rover Discovery', 'Petrol', 5, '253-456-66', 5000.00, 'Dhapasi, Kathmandu', 'Mileage: Approximately 15-18 km/l.\r\nCondition: Generally good with regular maintenance.\r\nSeating Capacity: Accommodates up to 8 passengers.\r\nEngine: 1.0L petrol engine with 5-speed manual transmission.\r\nFeatures: Spacious interior, basic safety features, and optional air conditioning.', 'approved', NULL, '2025-03-05 01:11:59', '2025-03-06', '2025-03-19', 'user'),
(53, 21, 'Car 1', 'Petrol', 5, '253-456-66', 2000.00, 'Thamel,Kathmandu', 'hdjahgskdask', 'pending', NULL, '2025-03-09 04:22:48', '2025-03-11', '2025-03-20', 'user');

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
(61, 52, 'admin/uploads/proof/Bill book 1.1.png'),
(62, 52, 'admin/uploads/proof/Bill book 1.png'),
(63, 53, 'admin/uploads/proof/Bill book 2.1.png'),
(64, 53, 'admin/uploads/proof/Bill book 2.2.png');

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
(254, 50, './admin/uploads/big_with_watermark_ford-model-t-rapti-tulsipur-4826 (1).jpg'),
(255, 50, './admin/uploads/big_with_watermark_ford-model-t-rapti-tulsipur-4826 (2).jpg'),
(256, 50, './admin/uploads/big_with_watermark_ford-model-t-rapti-tulsipur-4826 (3).jpg'),
(257, 50, './admin/uploads/big_with_watermark_ford-model-t-rapti-tulsipur-4826 (4).jpg'),
(258, 50, './admin/uploads/big_with_watermark_ford-model-t-rapti-tulsipur-4826.jpg'),
(259, 51, './admin/uploads/big_with_watermark_hyundai-santa-fe-bagmati-kathmandu-4839 (1).jpg'),
(260, 51, './admin/uploads/big_with_watermark_hyundai-santa-fe-bagmati-kathmandu-4839 (2).jpg'),
(261, 51, './admin/uploads/big_with_watermark_hyundai-santa-fe-bagmati-kathmandu-4839 (3).jpg'),
(262, 51, './admin/uploads/big_with_watermark_hyundai-santa-fe-bagmati-kathmandu-4839 (4).jpg'),
(263, 51, './admin/uploads/big_with_watermark_hyundai-santa-fe-bagmati-kathmandu-4839.jpg'),
(264, 52, 'admin/uploads/3806492_145957_3_1737635353260.webp'),
(265, 52, 'admin/uploads/3806492_145957_2_1737635353154.webp'),
(266, 52, 'admin/uploads/3806492_145957_1_1737635352853.webp'),
(267, 52, 'admin/uploads/3806492_145957_7_1737635353792.webp'),
(268, 52, 'admin/uploads/3806492_145957_4_1737635353396.webp'),
(269, 53, 'admin/uploads/Kathmandu_Automobiles_2018_Toyota_Hilux__Yumos4U (1).jpg'),
(270, 53, 'admin/uploads/Kathmandu_Automobiles_2018_Toyota_Hilux__Yumos4U.jpg'),
(271, 53, 'admin/uploads/Kathmandu_Automobiles_2018_Toyota_Hilux_2_MisgRhd.jpg'),
(272, 53, 'admin/uploads/Kathmandu_Automobiles_2018_Toyota_Hilux_3_tuvM8tU.jpg'),
(273, 53, 'admin/uploads/Kathmandu_Automobiles_2018_Toyota_Hilux_4_79ThWlg.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','completed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `user_id`, `payment_date`, `amount`, `payment_status`) VALUES
(36, 133, 21, '2025-03-09 05:17:49', 7000.00, 'completed'),
(37, 134, 21, '2025-03-09 06:44:23', 6000.00, 'completed');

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
(21, 'Albert Belbase', 'albertbelbase018@gmail.com', 'albertbelbase018@gmail.com', '2025-03-04 17:07:31'),
(22, 'Kriti Aryal', 'kritiaryal123@gmail.com', 'kritiaryal123@gmail.com', '2025-03-06 22:39:25'),
(23, 'Ram Belbase', 'ram12@gmail.com', 'ram12@gmail.com', '2025-03-09 12:40:18');

-- --------------------------------------------------------

--
-- Table structure for table `verification_requests`
--

CREATE TABLE `verification_requests` (
  `request_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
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

INSERT INTO `verification_requests` (`request_id`, `user_id`, `address`, `phone`, `citizenship_front`, `citizenship_back`, `license_front`, `license_back`, `status`, `rejection_reason`) VALUES
(27, 21, 'Dhapasi', '9823437871', 'Citizen-ship Back 1.jpeg', 'Citizen-ship Front 1.jpeg', 'License-Front1.jpeg', 'License-Back1.jpeg', 'accepted', NULL),
(28, 23, 'Dhapasi', '9823437871', 'Citizen-ship Back 1.jpeg', 'Citizen-ship Front 1.jpeg', 'License-Back1.jpeg', 'License-Front1.jpeg', 'accepted', NULL);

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
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `user_id` (`user_id`);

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
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `car_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `car_documents`
--
ALTER TABLE `car_documents`
  MODIFY `document_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `car_images`
--
ALTER TABLE `car_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=274;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `verification_requests`
--
ALTER TABLE `verification_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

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
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking_requests` (`booking_id`),
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `verification_requests`
--
ALTER TABLE `verification_requests`
  ADD CONSTRAINT `verification_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
