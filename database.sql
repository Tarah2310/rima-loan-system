-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 11:10 AM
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
-- Database: `rima_mfb`
--

-- --------------------------------------------------------

--
-- Table structure for table `approval_logs`
--

CREATE TABLE `approval_logs` (
  `id` int(11) NOT NULL,
  `loan_application_id` int(11) DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `comments` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `approval_logs`
--

INSERT INTO `approval_logs` (`id`, `loan_application_id`, `approved_by`, `role`, `action`, `comments`, `created_at`) VALUES
(1, 7, 2, 'credit_officer', 'APPROVED_TO_PENDING_HOP', 'Moved from PENDING to PENDING_HOP', '2026-11-19 11:51:48'),
(2, 7, 3, 'head_operations', 'APPROVED_TO_PENDING_MD', 'Moved from PENDING_HOP to PENDING_MD', '2026-11-19 12:01:55'),
(3, 7, 4, 'md', 'APPROVED_TO_APPROVED', 'Moved from PENDING_MD to APPROVED', '2026-11-19 12:02:37'),
(4, 1, NULL, NULL, 'admin', NULL, '2026-12-10 16:19:24'),
(5, 1, NULL, NULL, 'admin', NULL, '2026-12-10 16:19:54'),
(6, 1, NULL, NULL, 'admin', NULL, '2026-12-10 16:20:18'),
(7, 1, NULL, NULL, 'admin', NULL, '2026-12-10 16:45:04'),
(8, 1, NULL, NULL, 'admin', NULL, '2026-12-11 16:21:58'),
(9, 1, NULL, NULL, 'admin', NULL, '2026-12-11 16:40:52'),
(10, 1, NULL, NULL, 'admin', NULL, '2026-12-11 16:42:33'),
(11, 1, NULL, NULL, 'admin', NULL, '2026-12-11 16:54:41'),
(12, 1, NULL, NULL, 'admin', NULL, '2026-12-11 17:08:55'),
(13, 1, NULL, NULL, 'admin', NULL, '2026-12-12 07:35:25'),
(14, 2, NULL, NULL, 'officer', NULL, '2026-12-12 07:38:36'),
(15, 2, NULL, NULL, 'officer', NULL, '2026-12-12 07:39:26'),
(16, 1, NULL, NULL, 'admin', NULL, '2026-12-12 07:41:47'),
(17, 1, NULL, NULL, 'admin', NULL, '2026-12-12 07:46:13'),
(18, 18, 2, 'officer', 'APPROVED_TO_PENDING_HOP', 'Moved from PENDING to PENDING_HOP', '2026-12-12 09:31:30'),
(19, 18, 3, 'head_operations', 'APPROVED_TO_PENDING_MD', 'Moved from PENDING_HOP to PENDING_MD', '2026-12-12 09:31:59'),
(20, 18, 4, 'md', 'APPROVED_TO_APPROVED', 'Moved from PENDING_MD to APPROVED', '2026-12-12 09:32:29');

-- --------------------------------------------------------

--
-- Table structure for table `approval_trail`
--

CREATE TABLE `approval_trail` (
  `id` int(11) NOT NULL,
  `application_id` int(11) DEFAULT NULL,
  `action_by` varchar(50) DEFAULT NULL,
  `user_role` varchar(30) DEFAULT NULL,
  `action_taken` varchar(50) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `action` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `username`, `action`, `created_at`) VALUES
(1, 1, 'admin', 'Login', '2026-11-18 11:17:24'),
(2, 2, 'officer', 'Login', '2026-11-18 11:18:39'),
(3, 3, 'hop', 'Login', '2026-11-18 11:19:30'),
(4, 1, 'admin', 'Login', '2026-11-18 11:21:49'),
(5, 1, 'admin', 'Login', '2026-11-18 11:31:58'),
(6, 1, 'admin', 'Login', '2026-11-18 11:40:26'),
(7, 1, 'admin', 'Login', '2026-11-18 13:52:44'),
(8, 1, 'admin', 'Login', '2026-11-18 14:13:15'),
(9, 1, 'admin', 'Login', '2026-11-18 14:26:36'),
(10, 1, 'admin', 'Login', '2026-11-18 14:39:32'),
(11, 1, 'admin', 'Login', '2026-11-19 06:58:24'),
(12, 1, 'admin', 'Created application RIMA/2026/0001', '2026-11-19 07:05:38'),
(13, 1, 'admin', 'Created application RIMA/2026/0002', '2026-11-19 07:07:27'),
(14, 2, 'officer', 'Login', '2026-11-19 07:23:49'),
(15, 3, 'hop', 'Login', '2026-11-19 07:26:03'),
(16, 4, 'md', 'Login', '2026-11-19 07:28:44'),
(17, 4, 'md', 'Login', '2026-11-19 07:58:31'),
(18, 4, 'md', 'Login', '2026-11-19 09:13:40'),
(19, 2, 'officer', 'Login', '2026-11-19 09:17:29'),
(20, 2, 'officer', 'Login', '2026-11-19 09:24:39'),
(21, 2, 'officer', 'Login', '2026-11-19 09:32:26'),
(22, 2, 'officer', 'Officer approved RIMA/2026/0002', '2026-11-19 09:40:30'),
(23, 3, 'hop', 'Login', '2026-11-19 09:43:40'),
(24, 4, 'md', 'Login', '2026-11-19 09:45:00'),
(25, 3, 'hop', 'Login', '2026-11-19 09:55:41'),
(26, 3, 'hop', 'HOP approved RIMA/2026/0002', '2026-11-19 10:00:55'),
(27, 4, 'md', 'Login', '2026-11-19 10:02:21'),
(28, 4, 'md', 'MD approved RIMA/2026/0002', '2026-11-19 10:02:31'),
(29, 5, 'cashier', 'Login', '2026-11-19 10:07:23'),
(30, 5, 'cashier', 'Login', '2026-11-19 10:38:39'),
(31, 1, 'admin', 'Login', '2026-11-19 10:49:35'),
(32, 1, 'admin', 'Login', '2026-11-19 10:50:46'),
(33, 2, 'officer', 'Login', '2026-11-19 11:23:34'),
(34, 2, 'officer', 'Officer approved RIMA/2026/6705', '2026-11-19 11:25:35'),
(35, 3, 'hop', 'Login', '2026-11-19 11:26:25'),
(36, 3, 'hop', 'HOP approved RIMA/2026/6705', '2026-11-19 11:26:42'),
(37, 4, 'md', 'Login', '2026-11-19 11:27:15'),
(38, 4, 'md', 'MD approved RIMA/2026/6705', '2026-11-19 11:27:25'),
(39, 5, 'cashier', 'Login', '2026-11-19 11:28:15'),
(40, 2, 'officer', 'Login', '2026-11-19 11:38:19'),
(41, 3, 'hop', 'Login', '2026-11-19 11:40:17'),
(42, 4, 'md', 'Login', '2026-11-19 11:42:24'),
(43, 3, 'hop', 'Login', '2026-11-19 11:43:55'),
(44, 5, 'cashier', 'Login', '2026-11-19 11:45:21'),
(45, 4, 'md', 'Login', '2026-11-19 11:45:50'),
(46, 2, 'officer', 'Login', '2026-11-19 11:48:17'),
(47, 2, 'officer', 'Login', '2026-11-19 11:52:56'),
(48, 3, 'hop', 'Login', '2026-11-19 11:56:17'),
(49, 4, 'md', 'Login', '2026-11-19 12:02:25'),
(50, 5, 'cashier', 'Login', '2026-11-19 12:03:16'),
(51, 5, 'cashier', 'Login', '2026-11-19 12:21:21'),
(52, 1, 'admin', 'Login', '2026-11-19 16:53:15'),
(53, 1, 'admin', 'Login', '2026-11-19 17:11:09'),
(54, 1, 'admin', 'Login', '2026-11-20 11:33:55'),
(55, 1, 'admin', 'Login', '2026-11-20 22:01:24'),
(56, 1, 'admin', 'Login', '2026-11-21 08:27:07'),
(57, 1, 'admin', 'Login', '2026-11-21 08:47:36'),
(58, 1, 'admin', 'Login', '2026-11-21 09:03:57'),
(59, 1, 'admin', 'Login', '2026-11-21 10:06:50'),
(60, 1, 'admin', 'Login', '2026-11-22 07:43:53'),
(61, 1, 'admin', 'Login', '2026-11-22 07:55:41'),
(62, 1, 'admin', 'Login', '2026-11-23 07:47:10'),
(63, 1, 'admin', 'Login', '2026-11-23 07:47:12');

-- --------------------------------------------------------

--
-- Table structure for table `loan_applications`
--

CREATE TABLE `loan_applications` (
  `id` int(11) NOT NULL,
  `application_ref` varchar(20) NOT NULL,
  `application_date` date NOT NULL,
  `loan_product_id` int(11) DEFAULT NULL,
  `applicant_name` varchar(100) NOT NULL,
  `account_name` varchar(100) DEFAULT NULL,
  `account_number` varchar(20) DEFAULT NULL,
  `bvn` varchar(11) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `next_of_kin` varchar(100) DEFAULT NULL,
  `applicant_signature` varchar(255) DEFAULT NULL,
  `applicant_passport` varchar(255) DEFAULT NULL,
  `grantor_name` varchar(100) DEFAULT NULL,
  `grantor_account_no` varchar(20) DEFAULT NULL,
  `grantor_signature` varchar(255) DEFAULT NULL,
  `grantor_passport` varchar(255) DEFAULT NULL,
  `hectares` decimal(10,2) DEFAULT NULL,
  `farm_location` varchar(255) DEFAULT NULL,
  `requested_amount` decimal(12,2) NOT NULL,
  `approved_amount` decimal(12,2) DEFAULT NULL,
  `customer_salary` decimal(12,2) DEFAULT NULL,
  `existing_loan_balance` decimal(12,2) DEFAULT 0.00,
  `processing_fee_amount` decimal(12,2) DEFAULT NULL,
  `net_disbursement` decimal(12,2) DEFAULT NULL,
  `interest_amount` decimal(12,2) DEFAULT 0.00,
  `total_repayable` decimal(12,2) DEFAULT NULL,
  `monthly_repayment` decimal(12,2) DEFAULT NULL,
  `repayment_choice` enum('salary_account','cash_counter') DEFAULT 'salary_account',
  `status` varchar(50) DEFAULT 'PENDING',
  `officer_comment` text DEFAULT NULL,
  `hop_comment` text DEFAULT NULL,
  `md_comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `charges_amount` decimal(12,2) DEFAULT 0.00,
  `tenor_months` int(11) DEFAULT 6,
  `created_by` int(11) DEFAULT 1,
  `tenure_months` int(11) NOT NULL DEFAULT 12,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `loan_applications`
--

INSERT INTO `loan_applications` (`id`, `application_ref`, `application_date`, `loan_product_id`, `applicant_name`, `account_name`, `account_number`, `bvn`, `phone`, `address`, `next_of_kin`, `applicant_signature`, `applicant_passport`, `grantor_name`, `grantor_account_no`, `grantor_signature`, `grantor_passport`, `hectares`, `farm_location`, `requested_amount`, `approved_amount`, `customer_salary`, `existing_loan_balance`, `processing_fee_amount`, `net_disbursement`, `interest_amount`, `total_repayable`, `monthly_repayment`, `repayment_choice`, `status`, `officer_comment`, `hop_comment`, `md_comment`, `created_at`, `charges_amount`, `tenor_months`, `created_by`, `tenure_months`, `paid_amount`) VALUES
(1, 'RIMA/2026/0001', '2026-11-19', 2, 'Abubakar Sa\'idu', 'Abubakar Sa\'idu', '8080856831', '22222222222', '08080856831', '30 Housing Units Goronyo', '', NULL, NULL, '', '', NULL, NULL, 0.00, '', 30000.00, 30000.00, 0.00, 0.00, 2250.00, 27750.00, 0.00, 30000.00, 5000.00, 'salary_account', 'REJECTED', NULL, NULL, NULL, '2026-11-19 07:05:36', 0.00, 6, 1, 12, 0.00),
(5, 'RIMA/2026/0002', '2026-11-19', 2, 'Abubakar Sa\'idu', 'Abubakar Sa\'idu', '8080856831', '22222222222', '08080856831', '30 Housing Units Goronyo', '', NULL, NULL, '', '', NULL, NULL, 0.00, '', 30000.00, 30000.00, 0.00, 0.00, 2250.00, 27750.00, 0.00, 30000.00, 5000.00, 'salary_account', 'DISBURSED', NULL, NULL, NULL, '2026-11-19 07:07:26', 0.00, 6, 1, 12, 0.00),
(6, 'RIMA/2026/6705', '0000-00-00', 1, 'USMAN DAUDA', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10000.00, NULL, NULL, 0.00, NULL, 9250.00, 1000.00, 11000.00, 5500.00, 'salary_account', 'DISBURSED', NULL, NULL, NULL, '2026-11-19 11:24:02', 750.00, 2, 2, 12, 0.00),
(7, 'RIMA/2026/2310', '0000-00-00', 3, 'ISAH IBRAHIM', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20000.00, NULL, NULL, 0.00, NULL, 18500.00, 2000.00, 22000.00, 11000.00, 'salary_account', 'DISBURSED', NULL, NULL, NULL, '2026-11-19 11:39:29', 1500.00, 2, 2, 12, 0.00),
(18, 'RIMA2026121235941', '2026-12-12', 3, 'TEST USER', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 100000.00, NULL, NULL, 0.00, 15000.00, 85000.00, 0.00, 100000.00, 16666.67, 'salary_account', 'DISBURSED', NULL, NULL, NULL, '2026-12-12 08:57:23', 0.00, 6, 1, 6, 20000.00);

-- --------------------------------------------------------

--
-- Table structure for table `loan_products`
--

CREATE TABLE `loan_products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_code` varchar(20) NOT NULL,
  `processing_fee_percent` decimal(5,2) NOT NULL,
  `interest_percent` decimal(5,2) NOT NULL,
  `tenor_months` int(11) NOT NULL,
  `repayment_method` varchar(100) DEFAULT NULL,
  `interest_rate` decimal(5,2) DEFAULT 10.00
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `loan_products`
--

INSERT INTO `loan_products` (`id`, `product_name`, `product_code`, `processing_fee_percent`, `interest_percent`, `tenor_months`, `repayment_method`, `interest_rate`) VALUES
(1, 'Civil Servant Loan', 'CIVIL', 7.50, 7.50, 11, 'Salary Account - 25th of month, Feb to Dec', 10.00),
(2, 'SME Loan', 'SME', 7.50, 0.00, 6, 'Cash at Counter - Monthly', 0.00),
(3, 'Farmers Loan Individual/Group', 'FARMERS', 15.00, 0.00, 6, 'Cash at Counter - Monthly', 0.00),
(4, 'OD Loan', 'OD', 7.50, 0.00, 3, 'OD Terms - Monthly', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `repayments`
--

CREATE TABLE `repayments` (
  `id` int(11) NOT NULL,
  `loan_application_id` int(11) DEFAULT NULL,
  `amount_paid` decimal(12,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `repayments`
--

INSERT INTO `repayments` (`id`, `loan_application_id`, `amount_paid`, `payment_date`) VALUES
(1, 5, 5000.00, '2026-11-19'),
(2, 5, 5000.00, '2026-11-19'),
(3, 6, 5500.00, '2026-11-19'),
(4, 7, 11000.00, '2026-11-19'),
(5, 7, 11000.00, '2026-11-19');

-- --------------------------------------------------------

--
-- Table structure for table `repayment_schedule`
--

CREATE TABLE `repayment_schedule` (
  `id` int(11) NOT NULL,
  `application_id` int(11) DEFAULT NULL,
  `installment_no` int(11) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `principal_amount` decimal(12,2) DEFAULT NULL,
  `interest_amount` decimal(12,2) DEFAULT NULL,
  `total_due` decimal(12,2) DEFAULT NULL,
  `amount_paid` decimal(12,2) DEFAULT 0.00,
  `payment_status` enum('PENDING','PAID','PARTIAL') DEFAULT 'PENDING',
  `paid_via` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `repayment_schedule`
--

INSERT INTO `repayment_schedule` (`id`, `application_id`, `installment_no`, `due_date`, `principal_amount`, `interest_amount`, `total_due`, `amount_paid`, `payment_status`, `paid_via`) VALUES
(1, 1, 1, '2026-12-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(2, 1, 2, '2027-01-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(3, 1, 3, '2027-02-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(4, 1, 4, '2027-03-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(5, 1, 5, '2027-04-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(6, 1, 6, '2027-05-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(7, 5, 1, '2026-12-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(8, 5, 2, '2027-01-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(9, 5, 3, '2027-02-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(10, 5, 4, '2027-03-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(11, 5, 5, '2027-04-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL),
(12, 5, 6, '2027-05-25', 5000.00, 0.00, 5000.00, 0.00, 'PENDING', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','credit_officer','head_operations','md','cashier') NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `failed_attempts` int(11) DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `role`, `full_name`, `failed_attempts`, `locked_until`, `created_at`) VALUES
(1, 'admin', '$2y$10$cqqKAtTi.pnrbVvVx0C66ODHd5KNQmQ3DATdfERttMrdXl9blUOcq', 'admin', 'System Admin', 0, NULL, '2026-11-18 11:16:51'),
(2, 'officer', '$2y$10$PfJO6hz3SkB/CtG2wjxIk.mvockMqbfsNNlIG/AZfGEfibTJbdfLi', 'credit_officer', 'Credit Officer', 0, NULL, '2026-11-18 11:16:51'),
(3, 'hop', '$2y$10$y/jOB6WnEKjLDztoNAW9quVWM.GoHRBGba3GZHCy9Nt1ePOT5oc6m', 'head_operations', 'Head of Operations', 0, NULL, '2026-11-18 11:16:52'),
(4, 'md', '$2y$10$gujhzC./t/FTNvCZyCGkq.lm7w.WpIRYKWBjhnA5gpU.SpOgENTZ.', 'md', 'Managing Director', 0, NULL, '2026-11-18 11:16:53'),
(5, 'cashier', '$2y$10$nxjVwHUr76pDJ1yKTgdGj.F9AjCVq0IsDPx4ERdvTu1f3ZnixhJT2', 'cashier', 'Cashier', 0, NULL, '2026-11-18 11:16:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `approval_logs`
--
ALTER TABLE `approval_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `approval_trail`
--
ALTER TABLE `approval_trail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `application_id` (`application_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_applications`
--
ALTER TABLE `loan_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `application_ref` (`application_ref`),
  ADD KEY `loan_product_id` (`loan_product_id`);

--
-- Indexes for table `loan_products`
--
ALTER TABLE `loan_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_code` (`product_code`);

--
-- Indexes for table `repayments`
--
ALTER TABLE `repayments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `repayment_schedule`
--
ALTER TABLE `repayment_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `application_id` (`application_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `approval_logs`
--
ALTER TABLE `approval_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `approval_trail`
--
ALTER TABLE `approval_trail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `loan_applications`
--
ALTER TABLE `loan_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `loan_products`
--
ALTER TABLE `loan_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `repayments`
--
ALTER TABLE `repayments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `repayment_schedule`
--
ALTER TABLE `repayment_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `approval_trail`
--
ALTER TABLE `approval_trail`
  ADD CONSTRAINT `approval_trail_ibfk_1` FOREIGN KEY (`application_id`) REFERENCES `loan_applications` (`id`);

--
-- Constraints for table `loan_applications`
--
ALTER TABLE `loan_applications`
  ADD CONSTRAINT `loan_applications_ibfk_1` FOREIGN KEY (`loan_product_id`) REFERENCES `loan_products` (`id`);

--
-- Constraints for table `repayment_schedule`
--
ALTER TABLE `repayment_schedule`
  ADD CONSTRAINT `repayment_schedule_ibfk_1` FOREIGN KEY (`application_id`) REFERENCES `loan_applications` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
