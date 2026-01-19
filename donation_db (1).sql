-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 01, 2025 at 09:26 AM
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
-- Database: `donation_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `dbase_admin_logs`
--

CREATE TABLE `dbase_admin_logs` (
  `id` int(10) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `db_donations`
--

CREATE TABLE `db_donations` (
  `id` int(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` bigint(255) NOT NULL,
  `phone` varchar(25) NOT NULL,
  `category_id` int(11) NOT NULL,
  `donor_id` int(10) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `db_donations`
--

INSERT INTO `db_donations` (`id`, `name`, `amount`, `phone`, `category_id`, `donor_id`, `description`, `created_at`) VALUES
(1, 'food donation', 500, '01845170170', 1, 1, 'for food', '2025-08-19 04:37:20.647411'),
(2, 'education', 500, '01845170188', 3, 1, 'for edu.', '2025-08-19 04:37:36.389344'),
(16, 'Mumu', 444, '01990909909', 1, 0, '', '2025-09-01 04:04:00.368630');

-- --------------------------------------------------------

--
-- Table structure for table `db_donation_categories`
--

CREATE TABLE `db_donation_categories` (
  `id` int(10) NOT NULL,
  `name` varchar(25) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `db_donation_categories`
--

INSERT INTO `db_donation_categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Food and Cloths', 'Food donation can help to ensure someone\'s food.', '2025-08-15 19:18:32'),
(3, 'Donation for Shelter', 'Shelter donation can ensures someones living.', '2025-08-15 19:23:30'),
(4, 'Donation for Edutcation.', 'Shelter donation can ensures someones living.', '2025-08-15 19:24:56');

-- --------------------------------------------------------

--
-- Table structure for table `db_donors`
--

CREATE TABLE `db_donors` (
  `id` int(10) NOT NULL,
  `name` varchar(25) NOT NULL,
  `email` varchar(25) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `role_id` int(10) NOT NULL DEFAULT 2,
  `address` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `db_donors`
--

INSERT INTO `db_donors` (`id`, `name`, `email`, `phone`, `role_id`, `address`, `status`, `created_at`) VALUES
(1, 'Tasmiya', 'tasmia@gmail.com', '01890876540', 2, 'Dhaka', 'Active', '0000-00-00 00:00:00.000000'),
(2, 'Popy', 'popy@mail.com', '01909090909', 2, 'Dhaka', 'Deactive', '2025-08-15 14:36:25.745784'),
(3, 'Tabrej Alom', 'tabrej@mail.com', '01912764990', 2, 'Khulna', 'Deactive', '2025-08-15 14:51:56.873812'),
(4, 'Sharif', 'sharif@mail.com', '01832895127', 2, 'Dhaka', 'Active', '2025-08-15 14:52:48.596612');

-- --------------------------------------------------------

--
-- Table structure for table `db_receivers`
--

CREATE TABLE `db_receivers` (
  `id` int(10) NOT NULL,
  `name` varchar(25) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `category_id` int(10) NOT NULL,
  `role_id` int(10) NOT NULL DEFAULT 3,
  `status` varchar(25) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `db_receivers`
--

INSERT INTO `db_receivers` (`id`, `name`, `email`, `phone`, `address`, `category_id`, `role_id`, `status`, `created_at`) VALUES
(1, 'Raju Islam', 'raju@mail.com', '01957390077', 'Palton', 3, 3, 'Deactive', '2025-08-15 17:01:10'),
(2, 'gdghgjg', 'khgygh@jgtdmail.com', '0164655656', 'fyrgfhrghf', 3, 3, 'Deactive', '2025-08-15 17:01:45'),
(5, 'picchi', 'picchi@mail.com', '01987546787', 'sylhet', 3, 3, 'Active', '2025-08-15 17:02:11'),
(7, 'popo', 'popo@mail.com', '01567890098', 'jfjggfdjjhg', 1, 3, 'Active', '2025-08-15 17:03:57'),
(8, 'popo', 'popo@mail.com', '01567890098', 'jfjggfdjjhg', 1, 3, 'Active', '2025-08-15 17:04:04');

-- --------------------------------------------------------

--
-- Table structure for table `db_roles`
--

CREATE TABLE `db_roles` (
  `id` int(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `role_details` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `db_roles`
--

INSERT INTO `db_roles` (`id`, `name`, `role_details`, `created_at`) VALUES
(1, 'Admin', 'Full control, manage users,roles and donations.', '2025-08-18 18:33:58'),
(2, 'Donor', 'Can donate and view own donation history.', '2025-08-18 18:35:14'),
(3, 'Receiver', 'Can receive donations and update info.', '2025-08-18 18:36:01'),
(4, 'Visitor', 'Can view public info only.', '2025-08-18 18:36:34');

-- --------------------------------------------------------

--
-- Table structure for table `db_transactions`
--

CREATE TABLE `db_transactions` (
  `id` int(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `donor_id` int(10) NOT NULL,
  `receiver_id` int(10) NOT NULL,
  `note` varchar(255) NOT NULL,
  `transaction_date` date NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `db_users`
--

CREATE TABLE `db_users` (
  `id` int(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role_id` int(10) NOT NULL,
  `status` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `db_users`
--

INSERT INTO `db_users` (`id`, `name`, `email`, `address`, `phone`, `role_id`, `status`, `created_at`) VALUES
(1, 'Tanjila Islam', 'tanjila@gmail.com', 'Keranigonj,Dhaka', '01845170170', 1, 'Active', '2025-08-17 18:06:14'),
(2, 'Zahmun Sharif', 'zahmun@gmail.com', 'Keranigonj,Dhaka', '01817295332', 2, 'Active', '2025-08-17 18:06:25'),
(3, 'Tasmia', 'tasmia@mail.com', 'Dhaka', '01911111111', 2, 'Active', '2025-08-17 18:06:39'),
(4, 'Mily', 'mily@gmail.com', 'New Dilhi', '01888888888', 3, 'Deactive', '2025-08-17 18:06:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dbase_admin_logs`
--
ALTER TABLE `dbase_admin_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `db_donations`
--
ALTER TABLE `db_donations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `db_donation_categories`
--
ALTER TABLE `db_donation_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `db_donors`
--
ALTER TABLE `db_donors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `db_receivers`
--
ALTER TABLE `db_receivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `db_roles`
--
ALTER TABLE `db_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `db_transactions`
--
ALTER TABLE `db_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `db_users`
--
ALTER TABLE `db_users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dbase_admin_logs`
--
ALTER TABLE `dbase_admin_logs`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `db_donations`
--
ALTER TABLE `db_donations`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `db_donation_categories`
--
ALTER TABLE `db_donation_categories`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `db_donors`
--
ALTER TABLE `db_donors`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `db_receivers`
--
ALTER TABLE `db_receivers`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `db_roles`
--
ALTER TABLE `db_roles`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `db_transactions`
--
ALTER TABLE `db_transactions`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `db_users`
--
ALTER TABLE `db_users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
