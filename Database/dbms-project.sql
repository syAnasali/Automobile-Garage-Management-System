-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2025 at 04:43 PM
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
-- Database: `dbms-project`
--

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `username`, `email`, `password`) VALUES
(7, 'user', 'user@gmail.com', 'user123'),
(8, 'admin', 'admin@gmail.com', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_services`
--

CREATE TABLE `vehicle_services` (
  `id` int(11) NOT NULL,
  `make` varchar(50) DEFAULT NULL,
  `model` varchar(50) DEFAULT NULL,
  `manufacturing_year` int(11) DEFAULT NULL,
  `registration_number` varchar(50) DEFAULT NULL,
  `licence_plate_number` varchar(50) DEFAULT NULL,
  `kilometres` int(11) DEFAULT NULL,
  `service_required` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `service_buddy` varchar(50) DEFAULT NULL,
  `intake_date` date DEFAULT NULL,
  `delivery_date` date DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `status` enum('pending','completed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle_services`
--

INSERT INTO `vehicle_services` (`id`, `make`, `model`, `manufacturing_year`, `registration_number`, `licence_plate_number`, `kilometres`, `service_required`, `description`, `service_buddy`, `intake_date`, `delivery_date`, `customer_name`, `phone_number`, `status`) VALUES
(1, 'suzuki', 'alto k10', 2015, '123456789', 'rj20cd0001', 120000, 'engine oil change', 'do regular service also inspect and fix any part creating any issue or decreasing performance of the car.', 'gaurav', '2025-05-04', '2025-05-07', 'aditya', '9216185000', 'completed'),
(2, 'renault', 'duster', 2016, '9999999999', 'hr26cf9999', 170000, 'gear box change', 'only gear box is creating issue , also change clutch plates if required.', 'mahir', '2025-05-01', '2025-05-03', 'jitaaksh', '8290008000', 'pending'),
(3, 'toyota', 'alto', 2019, '98989898', 'hr26bw0001', 6000000, 'csdfdsdaf', 'xczdvzxdz', 'xzcccx', '2025-05-05', '2025-05-07', 'xzcxzconinin', '29614518', 'completed'),
(4, 'suzuki', 'alto k10', 2015, '123456789', 'rj20cd0001', 120000, 'engine oil change', 'oil change only', 'gaurav', '2025-05-12', '2025-05-13', 'aditya', '9216185000', 'pending'),
(5, 'renault', 'duster', 2014, '98989898', 'hr26cf9999', 50000, 'gear box change', 'gear damaged only ', 'mahir', '2025-05-12', '2025-05-13', 'xzcxzconinin', '29614518', 'completed'),
(6, 'renault', 'kwid', 2011, '9999999999', 'hr26bw0701', 140000, 'csdfdsdaf', 'ghvxzns', 'xzcccx', '2025-05-09', '2025-05-15', 'xzcxzconinin', '29614518', 'pending'),
(7, 'tata', 'harrier', 2020, '963852741', 'pb10fg5268', 100000, 'ac service', 'ac not working properly', 'ajay', '2025-05-06', '2025-05-07', 'raman', '9875641000', 'pending'),
(8, 'tata', 'harrier', 2020, '963852741', 'pb10fg5268', 110000, 'oil change', 'change engine oil', 'nitin', '2025-05-12', '2025-05-15', 'raman', '9216185000', 'pending'),
(9, 'nissan', 'terrano', 2016, '741852963', 'jk19jh5247', 98000, 'clutch plates change', 'change clutch plates', 'mahir', '2025-05-13', '2025-05-14', 'nilesh', '1234789000', 'completed'),
(10, 'nissan', 'terrano', 2016, '741852963', 'jk19jh5247', 100000, 'oil change', 'change oil and check brake oil also', 'nitin', '2025-05-14', '2025-05-15', 'nilesh', '1234789000', 'pending'),
(11, 'nissan', 'terrano', 2016, '741852963', 'jk19jh5247', 110000, 'gear box change', 'gear box damaged , check and change if nor repairable', 'ajay', '2025-05-15', '2025-05-16', 'nilesh', '1234789000', 'pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle_services`
--
ALTER TABLE `vehicle_services`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `vehicle_services`
--
ALTER TABLE `vehicle_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
