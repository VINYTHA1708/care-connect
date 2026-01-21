-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2026 at 02:34 PM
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
-- Database: `edoc`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `employee_id` varchar(50) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(20) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `user_id`, `full_name`, `employee_id`, `contact`, `email`, `username`, `password`, `status`) VALUES
(16, 20, 'Akshayaa', 'ADMIN123', '9345086521', 'akshayaa@gmail.com', 'Akshayaa', '$2y$10$VKUflYBHiPn2OsyEMPa60ezxU.fdLQMlHMsBDIEvMWy/OAbE8FtLm', 'Active'),
(17, 23, ' Muthu Piranitha', 'ADMIN124', '6587689812', 'muthu@gmail.com', 'Muthu', '$2y$10$mQlevGHdo0SKzY3jY4Tay.O1PSO92raD5Tz8jfmLGpTu5Hj2lSBfa', 'Active'),
(18, 26, 'Arun', 'ADMIN125', '1234987606', 'arun@gmail.com', 'Arun', '$2y$10$lfJcQT58eJCL1Vlzyp.dke0500b1nbuGRvs6JnjwQDtls59mjVUUS', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appoid` int(11) NOT NULL,
  `pid` int(10) DEFAULT NULL,
  `apponum` int(3) DEFAULT NULL,
  `scheduleid` int(10) DEFAULT NULL,
  `appodate` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(11) NOT NULL,
  `fid` int(11) NOT NULL,
  `caretaker_id` int(11) NOT NULL,
  `expected_rate` int(11) NOT NULL,
  `service_type` varchar(100) DEFAULT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `no_of_days` int(11) DEFAULT NULL,
  `time_slot` varchar(50) DEFAULT NULL,
  `duration_service` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('Pending','Accepted','Rejected') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `fid`, `caretaker_id`, `expected_rate`, `service_type`, `from_date`, `to_date`, `no_of_days`, `time_slot`, `duration_service`, `address`, `notes`, `status`, `created_at`, `updated_at`) VALUES
(8, 19, 18, 200, NULL, '2025-10-30', '2025-11-02', 4, NULL, 'Full-time', NULL, '', 'Accepted', '2025-10-28 04:22:50', '2025-10-28 04:23:49'),
(9, 19, 24, 200, NULL, '2025-10-31', '2025-11-03', 4, NULL, 'Part-time', NULL, '', 'Accepted', '2025-10-28 04:55:02', '2025-10-28 04:55:43');

-- --------------------------------------------------------

--
-- Table structure for table `caretaker`
--

CREATE TABLE `caretaker` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `contact` varchar(15) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `qualifications` varchar(255) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `languages` varchar(255) DEFAULT NULL,
  `availability` varchar(50) DEFAULT NULL,
  `services_offered` varchar(255) DEFAULT NULL,
  `expected_rate` int(11) NOT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `aadhar_file` varchar(255) DEFAULT NULL,
  `course_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `caretaker`
--

INSERT INTO `caretaker` (`id`, `user_id`, `full_name`, `email`, `username`, `password`, `gender`, `dob`, `contact`, `address`, `qualifications`, `experience_years`, `specialization`, `languages`, `availability`, `services_offered`, `expected_rate`, `status`, `aadhar_file`, `course_file`) VALUES
(8, 18, 'Theertha', 'theertha@gmail.com', 'Theertha', '$2y$10$Q2ExLHZ4cGdswZys8xgdBOis59Z2.5.DdNW4PXImtuQjWahpUYHoy', 'Female', '2005-11-30', '9754572343', '46, Kamal Nagar, Theni, Tamilnadu', '12th', 2, 'Helper', '0', 'Full-time', 'Nursing', 200, 'Approved', 'uploads/1761624508_aadhaar_Shadi Card.jpeg', 'uploads/1761624508_course_Nurse-Training-Certificate-Template-edit-online.png'),
(9, 21, 'Swasthika', 'swasthika@gmail.com', 'Swasthika', '$2y$10$8HCPDOR.as6DYb4PKNB94uX9qDUmPcWdA3D5ix1fN4vdhjfQdAO7i', 'Female', '2006-06-21', '9872365980', '112, Rose Villa, MG Road, Bengaluru – 560001', 'B.sc Nursing', 4, 'Nurse', '0', 'Part-time', 'Nursing,Medicine Management', 250, 'Pending', 'uploads/1761625667_aadhaar_Shadi Card.jpeg', 'uploads/1761625667_course_Nurse-Training-Certificate-Template-edit-online.png'),
(10, 22, 'Thanashree', 'thanashree@gmail.com', 'Thanashree', '$2y$10$JffSPSjsUhbhLOs/JvNxCuTU9y.nP.FbUXIXCWNlcJtYtr8QQ8Gvu', 'Female', '2005-06-18', '6598021567', '24, Lakeview Street, Green Park, Chennai – 600042', '12th', 3, 'Physiotherapist', '0', 'Part-time', 'Nursing,Mobility Help,Medicine Management', 300, 'Rejected', 'uploads/1761625839_aadhaar_Shadi Card.jpeg', 'uploads/1761625839_course_Nurse-Training-Certificate-Template-edit-online.png'),
(11, 24, 'Abirami', 'abirami@gmail.com', 'Abirami', '$2y$10$GQeUi4/DKAlxSYY0lBURo.uK.Y3oHw1I7gY.nE0/66NUgmIFzp.A6', 'Female', '2004-04-03', '7865439876', '14, kk nagar, Vilupuram', 'b.sc nursing', 1, 'Helper', '0', 'Hourly', 'Nursing', 200, 'Approved', 'uploads/1761626937_aadhaar_Shadi Card.jpeg', 'uploads/1761626937_course_Nurse-Training-Certificate-Template-edit-online.png');

-- --------------------------------------------------------

--
-- Table structure for table `family`
--

CREATE TABLE `family` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `relation` varchar(50) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `patient_name` varchar(100) DEFAULT NULL,
  `patient_age` int(11) DEFAULT NULL,
  `patient_gender` varchar(10) DEFAULT NULL,
  `health_condition` varchar(50) DEFAULT NULL,
  `assistance_required` varchar(255) DEFAULT NULL,
  `preferred_caretaker` varchar(10) DEFAULT NULL,
  `duration_service` varchar(50) DEFAULT NULL,
  `budget_range` varchar(50) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `family`
--

INSERT INTO `family` (`id`, `user_id`, `full_name`, `relation`, `contact`, `email`, `address`, `patient_name`, `patient_age`, `patient_gender`, `health_condition`, `assistance_required`, `preferred_caretaker`, `duration_service`, `budget_range`, `username`, `password`, `status`) VALUES
(4, 19, 'Vinytha', 'Daughter', '6378953465', 'vinytha@gmail.com', '17, KK Nagar, Chennai', 'Uma', 41, 'Female', 'Paralyzed', 'Medicine,Nursing', 'Female', '2 Months', '150/hour', 'Vinytha', '$2y$10$Aqdhy37A3MtyY0PPG4S1UuLDXoB7.fdfpymlD2oHgX7fj9e73uOxm', 'Pending'),
(5, 25, 'Srinivasan', 'Son', '6784349876', 'srinivasan@gmail.com', '54, Rajaji nagar, Thanjavur', 'Ramesh', 45, 'Male', 'Cancer', 'Mobility,Nursing', 'Female', '2 days', '250/hr', 'Srinivasan', '$2y$10$ItLoI5K7Pr/3N4imoBjN8uErWiCmjwzYpaZk/lZRm3FPr5TCnOuFy', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `webuser`
--

CREATE TABLE `webuser` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `usertype` enum('c','f','a') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `webuser`
--

INSERT INTO `webuser` (`id`, `email`, `password`, `usertype`) VALUES
(18, 'theertha@gmail.com', '$2y$10$Q2ExLHZ4cGdswZys8xgdBOis59Z2.5.DdNW4PXImtuQjWahpUYHoy', 'c'),
(19, 'vinytha@gmail.com', '$2y$10$Aqdhy37A3MtyY0PPG4S1UuLDXoB7.fdfpymlD2oHgX7fj9e73uOxm', 'f'),
(20, 'akshayaa@gmail.com', '$2y$10$VKUflYBHiPn2OsyEMPa60ezxU.fdLQMlHMsBDIEvMWy/OAbE8FtLm', 'a'),
(21, 'swasthika@gmail.com', '$2y$10$8HCPDOR.as6DYb4PKNB94uX9qDUmPcWdA3D5ix1fN4vdhjfQdAO7i', 'c'),
(22, 'thanashree@gmail.com', '$2y$10$JffSPSjsUhbhLOs/JvNxCuTU9y.nP.FbUXIXCWNlcJtYtr8QQ8Gvu', 'c'),
(23, 'muthu@gmail.com', '$2y$10$mQlevGHdo0SKzY3jY4Tay.O1PSO92raD5Tz8jfmLGpTu5Hj2lSBfa', 'a'),
(24, 'abirami@gmail.com', '$2y$10$GQeUi4/DKAlxSYY0lBURo.uK.Y3oHw1I7gY.nE0/66NUgmIFzp.A6', 'c'),
(25, 'srinivasan@gmail.com', '$2y$10$ItLoI5K7Pr/3N4imoBjN8uErWiCmjwzYpaZk/lZRm3FPr5TCnOuFy', 'f'),
(26, 'arun@gmail.com', '$2y$10$lfJcQT58eJCL1Vlzyp.dke0500b1nbuGRvs6JnjwQDtls59mjVUUS', 'a');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appoid`),
  ADD KEY `pid` (`pid`),
  ADD KEY `scheduleid` (`scheduleid`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `caretaker`
--
ALTER TABLE `caretaker`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `family`
--
ALTER TABLE `family`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `webuser`
--
ALTER TABLE `webuser`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appoid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `caretaker`
--
ALTER TABLE `caretaker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `family`
--
ALTER TABLE `family`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `webuser`
--
ALTER TABLE `webuser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `caretaker`
--
ALTER TABLE `caretaker`
  ADD CONSTRAINT `caretaker_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `webuser` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
