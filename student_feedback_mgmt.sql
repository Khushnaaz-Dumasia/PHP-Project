-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 02, 2025 at 07:10 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


--
-- Database: `student_feedback_mgmt`
--

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `f_id` int(11) NOT NULL,
  `stud_id` int(11) NOT NULL,
  `f_text` text NOT NULL,
  `submitted_at` datetime NOT NULL,
  `category` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`f_id`, `stud_id`, `f_text`, `submitted_at`, `category`) VALUES
(3, 17, 'Teaching is very method oriented', '2025-10-02 11:30:54', 'Faculty'),
(4, 18, 'Very good', '2025-10-02 11:41:42', 'Academics'),
(5, 19, 'Good academics', '2025-10-02 18:59:14', 'Academics');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `stud_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`stud_id`, `name`, `email`, `password`) VALUES
(10, 'Khushnaaz Dumasia', 'kdd@gmail.com', '$2y$10$sHNbQiuzI7e/aTVzmNiCfuBiDVf44roz2moLYg7JGGetPqkjPnML6'),
(11, 'Jamasp', 'jdd@gmail.com', '$2y$10$pWERjiVUhqgqMlm2Xty6DeM/Qm7KfhGW3jf8ApkBLgE8LuL7/SQ5O'),
(12, 'Nishita Biesen', 'nsb@gmail.com', '$2y$10$AZg.I4m4TUSTsgNf3XcBv.kgCwSIfb67RIC/qzFKh7zWLwMbJCqqu'),
(13, 'Mehek', 'ms@gmail.com', '$2y$10$RvCqzSyB.MFZWOPSgIS/FOnQb.0I/3bVd4x/4sFifEa8Cw3tFf5Zu'),
(14, 'Adit', 'av@gmail.com', '$2y$10$Gsk2tcTwHTseMVbgh5Z7WOoJEEYNlX.dv.IKUBKw/NnGOIQGceaMO'),
(15, 'Vibhav', 'vt@gmail.com', '$2y$10$lY5c3ohin/iYCQy4pUhNAu.24RwDAPQ.zJgsH3WNYMR1TEh5OPuCu'),
(17, 'Bhavya', 'bdd@gmail.com', '$2y$10$v.aJ7laqLsWZZGlWnq4.Be17woqN4LESz86BlAQzHr5Z/Dd6KAbCC'),
(18, 'Sakshi Sharma', 'ss@gmail.com', '$2y$10$UKf0NrPukPo6rXG/gDkW/Okw5CG35ee9CXgQpVn24SRgNPzjAkFX2'),
(19, 'Neeta Patel', 'np@gmail.com', '$2y$10$YeviS/qDVtNLzMv9vRmIu.E0qXWrai/x/oSiYuqFoAR7dsAt4xTLq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`f_id`),
  ADD KEY `stud_id` (`stud_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`stud_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `f_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `stud_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`stud_id`) REFERENCES `students` (`stud_id`);
COMMIT;


