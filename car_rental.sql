-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 10, 2025 at 06:06 PM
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
-- Database: `car_rental`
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
  `car_id` int(11) DEFAULT NULL,
  `pickup_date` date DEFAULT NULL,
  `dropoff_date` date DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('approved','pending','completed') NOT NULL DEFAULT 'approved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `renter_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_requests`
--

INSERT INTO `booking_requests` (`booking_id`, `car_id`, `pickup_date`, `dropoff_date`, `duration`, `message`, `status`, `created_at`, `renter_id`) VALUES
(143, 55, '2025-03-11', '2025-03-14', 3, 'zcsad', 'approved', '2025-03-10 16:51:15', 1),
(144, 55, '2025-03-14', '2025-03-17', 3, 'sdasd', 'approved', '2025-03-10 16:51:49', 1),
(145, 55, '2025-03-17', '2025-03-19', 2, 'asdas', 'approved', '2025-03-10 16:52:20', 1);

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `car_id` int(11) NOT NULL,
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
  `lessor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`car_id`, `car_name`, `fuel_type`, `seating_capacity`, `registration_number`, `price_per_day`, `drop_off_location`, `car_description`, `status`, `rejection_reason`, `created_at`, `availability_start_date`, `availability_end_date`, `lessor_id`) VALUES
(55, 'land rover', 'Petrol', 2, '253-456-66', 2000.00, 'Thamel,Kathmandu', 'fsaasd', 'approved', NULL, '2025-03-10 15:37:03', '2025-03-11', '2025-03-19', 1);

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
(67, 55, 'admin/uploads/proof/images.jpg'),
(68, 55, 'admin/uploads/proof/istockphoto-814423752-612x612.jpg');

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
(279, 55, 'admin/uploads/big_with_watermark_hyundai-santa-fe-bagmati-kathmandu-4839 (1).jpg'),
(280, 55, 'admin/uploads/big_with_watermark_hyundai-santa-fe-bagmati-kathmandu-4839 (2).jpg'),
(281, 55, 'admin/uploads/big_with_watermark_hyundai-santa-fe-bagmati-kathmandu-4839 (3).jpg'),
(282, 55, 'admin/uploads/big_with_watermark_hyundai-santa-fe-bagmati-kathmandu-4839 (4).jpg'),
(283, 55, 'admin/uploads/big_with_watermark_hyundai-santa-fe-bagmati-kathmandu-4839.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `lessors`
--

CREATE TABLE `lessors` (
  `lessor_id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lessors`
--

INSERT INTO `lessors` (`lessor_id`, `fullname`, `email`, `password`) VALUES
(1, 'Albert Belbase', 'albertbelbase018@gmail.com', '$2y$10$vH82lvdxYG3xH.H0Lf5ekuXDOP0n5x3kw2izqNDV4KenjgjouY0K2');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','completed') DEFAULT 'pending',
  `renter_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `payment_date`, `amount`, `payment_status`, `renter_id`) VALUES
(46, 143, '2025-03-10 16:51:15', 6000.00, 'completed', 1),
(47, 144, '2025-03-10 16:51:49', 6000.00, 'completed', 1),
(48, 145, '2025-03-10 16:52:20', 4000.00, 'completed', 1);

-- --------------------------------------------------------

--
-- Table structure for table `renters`
--

CREATE TABLE `renters` (
  `renter_id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `renters`
--

INSERT INTO `renters` (`renter_id`, `fullname`, `email`, `password`) VALUES
(1, 'Albert Belbase', 'albertbelbase018@gmail.com', '$2y$10$H.Rl.vFeJ9/dk1Mh4OwW7u3lhLVagdnmIVsJ20kSLEELWpeJ.Gq96');

-- --------------------------------------------------------

--
-- Table structure for table `verification_requests`
--

CREATE TABLE `verification_requests` (
  `request_id` int(11) NOT NULL,
  `renter_id` int(11) DEFAULT NULL,
  `lessor_id` int(11) DEFAULT NULL,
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

INSERT INTO `verification_requests` (`request_id`, `renter_id`, `lessor_id`, `address`, `phone`, `citizenship_front`, `citizenship_back`, `license_front`, `license_back`, `status`, `rejection_reason`) VALUES
(1, 1, NULL, 'Dhapasi', '9823437871', 'Citizen-ship Back 1.jpeg', 'Citizen-ship Front 1.jpeg', 'License-Back1.jpeg', 'License-Front1.jpeg', 'accepted', NULL),
(2, NULL, 1, 'Dhapasi', '9823437871', 'istockphoto-814423752-612x612.jpg', 'Citizen-ship Front 1.jpeg', NULL, NULL, 'accepted', NULL);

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
  ADD KEY `car_id` (`car_id`),
  ADD KEY `fk_booking_renter` (`renter_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`car_id`),
  ADD KEY `fk_car_lessor` (`lessor_id`);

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
-- Indexes for table `lessors`
--
ALTER TABLE `lessors`
  ADD PRIMARY KEY (`lessor_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `fk_payment_renter` (`renter_id`);

--
-- Indexes for table `renters`
--
ALTER TABLE `renters`
  ADD PRIMARY KEY (`renter_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `verification_requests`
--
ALTER TABLE `verification_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `fk_verification_renter` (`renter_id`),
  ADD KEY `fk_verification_lessor` (`lessor_id`);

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
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=146;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `car_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `car_documents`
--
ALTER TABLE `car_documents`
  MODIFY `document_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `car_images`
--
ALTER TABLE `car_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=284;

--
-- AUTO_INCREMENT for table `lessors`
--
ALTER TABLE `lessors`
  MODIFY `lessor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `renters`
--
ALTER TABLE `renters`
  MODIFY `renter_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `verification_requests`
--
ALTER TABLE `verification_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_requests`
--
ALTER TABLE `booking_requests`
  ADD CONSTRAINT `booking_requests_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `cars` (`car_id`),
  ADD CONSTRAINT `fk_booking_renter` FOREIGN KEY (`renter_id`) REFERENCES `renters` (`renter_id`);

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `fk_car_lessor` FOREIGN KEY (`lessor_id`) REFERENCES `lessors` (`lessor_id`);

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
  ADD CONSTRAINT `fk_payment_renter` FOREIGN KEY (`renter_id`) REFERENCES `renters` (`renter_id`),
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking_requests` (`booking_id`);

--
-- Constraints for table `verification_requests`
--
ALTER TABLE `verification_requests`
  ADD CONSTRAINT `fk_verification_lessor` FOREIGN KEY (`lessor_id`) REFERENCES `lessors` (`lessor_id`),
  ADD CONSTRAINT `fk_verification_renter` FOREIGN KEY (`renter_id`) REFERENCES `renters` (`renter_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
