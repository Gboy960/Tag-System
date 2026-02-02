-- phpMyAdmin SQL Dump
-- version 4.5.4.1deb2ubuntu2.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jul 17, 2025 at 10:51 AM
-- Server version: 5.7.33-0ubuntu0.16.04.1
-- PHP Version: 7.0.33-0ubuntu0.16.04.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rfid`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminusers`
--

CREATE TABLE `adminusers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `adminusers`
--

INSERT INTO `adminusers` (`id`, `name`, `surname`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'Admin', 'User', 'admin', 'admin@example.com', '$2y$10$bwBGX89kQQDFGq.nnBu09OblCwjXN3mr3qp2ug760KHDryRQzA652', '2025-07-09 09:29:24'),
(2, 'Jaco', 'van der Westhuizen', 'jaco', 'jaco@goshaw.co.za', '$2y$10$WPJwtS5d.BZuA6kunadqKOFNYVtxJ8neYr6bB3.zqCILOXlt9gUjq', '2025-07-09 10:31:18'),
(3, 'Guest', 'Guest User', 'guest', 'guest@goshaw.co.za', '$2y$10$1RNBJAFBASI7qBNeQUd85.cS3thGlhLdsOnJsPCHst9g4RjFLRRhi', '2025-07-09 10:52:35');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `check_in` datetime DEFAULT NULL,
  `check_out` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `employee_id`, `check_in`, `check_out`) VALUES
(1, 1, '2025-01-01 13:48:59', '2025-01-02 16:58:01'),
(2, 1, '2025-02-27 13:59:20', '2025-02-27 14:19:33'),
(3, 3, '2025-02-27 15:57:15', '2025-02-27 16:07:51'),
(4, 1, '2025-02-27 16:09:43', '2025-02-27 16:24:23'),
(5, 3, '2025-02-27 16:09:50', '2025-02-27 18:24:27'),
(6, 1, '2025-02-28 08:54:24', '2025-02-28 09:45:45'),
(7, 3, '2025-02-28 14:19:15', '2025-03-03 15:15:10'),
(8, 1, '2025-02-28 14:19:21', '2025-03-03 15:15:06'),
(9, 1, '2025-03-11 12:54:10', '2025-03-11 15:48:48'),
(10, 3, '2025-03-11 12:54:13', '2025-03-11 15:48:52'),
(11, 1, '2025-03-17 08:35:17', '2025-03-17 10:40:18'),
(12, 3, '2025-03-15 10:38:52', '2025-03-16 13:36:12'),
(13, 1, '2025-03-17 11:30:08', '2025-03-18 13:36:04'),
(15, 1, '2025-03-19 12:38:56', '2025-03-19 13:18:51'),
(16, 1, '2025-05-06 10:46:25', '2025-05-07 10:08:05'),
(17, 7, '2025-05-07 12:03:48', '2025-05-08 10:22:35'),
(18, 2, '2025-05-09 08:42:37', '2025-05-12 12:38:53'),
(19, 2, '2025-07-02 17:03:07', '2025-07-03 08:40:43'),
(20, 1, '2025-07-03 15:40:51', '2025-07-09 10:28:43'),
(21, 1, '2025-07-09 10:30:07', '2025-07-09 10:31:51'),
(22, 1, '2025-07-09 10:39:53', '2025-07-09 16:51:39'),
(23, 7, '2025-06-15 15:12:30', '2025-06-16 16:41:43');

-- --------------------------------------------------------

--
-- Stand-in structure for view `attendance_view`
--
CREATE TABLE `attendance_view` (
`attendance_id` int(11)
,`employee_id` int(11)
,`rfid_code` varchar(20)
,`employee_name` varchar(100)
,`surname` varchar(100)
,`id_number` varchar(20)
,`check_in` datetime
,`check_out` datetime
,`total_hours` bigint(21)
,`total_amount` double(19,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `employee_name` varchar(100) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `id_number` varchar(20) NOT NULL,
  `hometown` varchar(100) NOT NULL,
  `contact_number` varchar(15) NOT NULL,
  `physical_address` varchar(255) NOT NULL,
  `postal_code` varchar(10) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `rfid_code` varchar(20) NOT NULL,
  `amount` double DEFAULT NULL,
  `area` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `employee_name`, `surname`, `id_number`, `hometown`, `contact_number`, `physical_address`, `postal_code`, `date_added`, `rfid_code`, `amount`, `area`) VALUES
(1, 'Jaco Gideon', 'van der Westhuizen', '7312105188082', 'Okiep', '0743362895', '3 Luckhoff Street', '8240', '2025-02-27 06:36:07', '123456', 40, ''),
(2, 'Peter', 'Zandberg', '834347623', 'Okiep', '38434736244', '21 Lang Street', '8000', '2025-02-27 07:56:06', '664456', 30, ''),
(3, 'Omar', 'Beyers', '638829238127437', 'Springbok', '6242342879', '47 Main Street', '7870', '2025-02-27 13:50:25', '7211342', 28, ''),
(4, 'Jan', 'Van Staaden', '45983458394532', 'Okiep', '663766324324', '33311 Long Street', '9000', '2025-02-27 13:55:04', '7211342', 28, ''),
(5, 'Koos', 'De Wee', '7212136522082', 'Okiep', '0278872261', '77 Bree Street', '8240', '2025-03-19 09:59:31', '7761289', 28, ''),
(7, 'Gert', 'Van Wyk', '554554545767', 'Bergsig', '07644522223', '754 Hoogstraat', '6757', '2025-05-07 10:03:24', '584567', 28, ''),
(8, 'Johan', 'Van Jaarsveld', '76435645878', 'Bergsig', '33445543435435', '5 Witstreet', '2243', '2025-05-07 10:15:03', '444366', 30, '');

--
-- Triggers `employees`
--
DELIMITER $$
CREATE TRIGGER `log_employee_updates` AFTER UPDATE ON `employees` FOR EACH ROW BEGIN
    INSERT INTO employee_changes (
        employee_id,
        changed_by,
        old_employee_name,
        new_employee_name,
        old_surname,
        new_surname,
        old_id_number,
        new_id_number,
        old_hometown,
        new_hometown,
        old_contact_number,
        new_contact_number,
        old_physical_address,
        new_physical_address,
        old_postal_code,
        new_postal_code
    )
    VALUES (
        NEW.id,
        CURRENT_USER(),          OLD.employee_name,
        NEW.employee_name,
        OLD.surname,
        NEW.surname,
        OLD.id_number,
        NEW.id_number,
        OLD.hometown,
        NEW.hometown,
        OLD.contact_number,
        NEW.contact_number,
        OLD.physical_address,
        NEW.physical_address,
        OLD.postal_code,
        NEW.postal_code
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `employee_changes`
--

CREATE TABLE `employee_changes` (
  `change_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `changed_by` varchar(50) NOT NULL,
  `change_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `old_employee_name` varchar(100) DEFAULT NULL,
  `new_employee_name` varchar(100) DEFAULT NULL,
  `old_surname` varchar(100) DEFAULT NULL,
  `new_surname` varchar(100) DEFAULT NULL,
  `old_id_number` varchar(20) DEFAULT NULL,
  `new_id_number` varchar(20) DEFAULT NULL,
  `old_hometown` varchar(100) DEFAULT NULL,
  `new_hometown` varchar(100) DEFAULT NULL,
  `old_contact_number` varchar(15) DEFAULT NULL,
  `new_contact_number` varchar(15) DEFAULT NULL,
  `old_physical_address` varchar(255) DEFAULT NULL,
  `new_physical_address` varchar(255) DEFAULT NULL,
  `old_postal_code` varchar(10) DEFAULT NULL,
  `new_postal_code` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `employee_changes`
--

INSERT INTO `employee_changes` (`change_id`, `employee_id`, `changed_by`, `change_date`, `old_employee_name`, `new_employee_name`, `old_surname`, `new_surname`, `old_id_number`, `new_id_number`, `old_hometown`, `new_hometown`, `old_contact_number`, `new_contact_number`, `old_physical_address`, `new_physical_address`, `old_postal_code`, `new_postal_code`) VALUES
(1, 1, 'root@localhost', '2025-02-27 06:47:20', 'Jaco', 'Jaco Gideon', 'van der Westhuizen', 'van der Westhuizen', '7312105188082', '7312105188082', 'Springbok', 'Okiep', '0743362895', '0743362895', '3 Luckhoff Street', '3 Luckhoff Street', '8240', '8240'),
(2, 2, 'root@localhost', '2025-02-27 08:04:46', 'Peter', 'Peter', 'Kaad', '', '4598345839453', '', 'Okiep', '', '389453874537', '', '21 Lang Street', '', '8000', ''),
(3, 2, 'root@localhost', '2025-02-27 08:31:35', 'Peter', 'Peter', '', 'Zan', '', '834347623', '', 'Okiep', '', '38434736267', '', '21 Lang Street', '', '8000'),
(4, 1, 'root@localhost', '2025-02-27 11:48:25', 'Jaco Gideon', 'Jaco Gideon', 'van der Westhuizen', 'van der Westhuizen', '7312105188082', '7312105188082', 'Okiep', 'Okiep', '0743362895', '0743362895', '3 Luckhoff Street', '3 Luckhoff Street', '8240', '8240'),
(5, 1, 'root@localhost', '2025-05-07 08:58:20', 'Jaco Gideon', 'Jaco Gideon', 'van der Westhuizen', 'van der Westhuizen', '7312105188082', '7312105188082', 'Okiep', 'Okiep', '0743362895', '0743362895', '3 Luckhoff Street', '3 Luckhoff Street', '8240', '8240'),
(6, 2, 'root@localhost', '2025-05-07 08:58:31', 'Peter', 'Peter', 'Zan', 'Zan', '834347623', '834347623', 'Okiep', 'Okiep', '38434736267', '38434736267', '21 Lang Street', '21 Lang Street', '8000', '8000'),
(7, 3, 'root@localhost', '2025-05-07 08:58:41', 'Jan', 'Jan', 'Van Staaden', 'Van Staaden', '638829238127437', '638829238127437', 'Springbok', 'Springbok', '6242342879', '6242342879', '77 Bree Street', '77 Bree Street', '7870', '7870'),
(8, 4, 'root@localhost', '2025-05-07 08:58:53', 'Jan', 'Jan', 'Van Staaden', 'Van Staaden', '45983458394532', '45983458394532', 'Okiep', 'Okiep', '663766324324', '663766324324', '77 Bree Street', '77 Bree Street', '9000', '9000'),
(9, 5, 'root@localhost', '2025-05-07 08:59:00', 'Koos', 'Koos', 'De Wee', 'De Wee', '7212136522082', '7212136522082', 'Okiep', 'Okiep', '0278872261', '0278872261', '77 Bree Street', '77 Bree Street', '8240', '8240'),
(10, 1, 'root@localhost', '2025-05-07 10:30:24', 'Jaco Gideon', 'Jaco Gideon', 'van der Westhuizen', 'van der Westhuizen', '7312105188082', '7312105188082', 'Okiep', 'Okiep', '0743362895', '0743362895', '3 Luckhoff Street', '3 Luckhoff Street', '8240', '8240'),
(11, 1, 'root@localhost', '2025-05-08 06:07:26', 'Jaco Gideon', 'Jaco Gideon', 'van der Westhuizen', 'van der Westhuizen', '7312105188082', '7312105188082', 'Okiep', 'Okiep', '0743362895', '0743362895', '3 Luckhoff Street', '3 Luckhoff Street', '8240', '8240'),
(12, 2, 'root@localhost', '2025-05-08 09:02:27', 'Peter', 'Peter', 'Zan', 'Zan', '834347623', '834347623', 'Okiep', 'Okiep', '38434736267', '38434736267', '21 Lang Street', '21 Lang Street', '8000', '8000'),
(13, 3, 'root@localhost', '2025-05-08 11:54:16', 'Jan', 'Omar', 'Van Staaden', 'Beyers', '638829238127437', '638829238127437', 'Springbok', 'Springbok', '6242342879', '6242342879', '77 Bree Street', '77 Bree Street', '7870', '7870'),
(14, 2, 'root@localhost', '2025-07-09 08:33:14', 'Peter', 'Peter', 'Zan', 'Zan', '834347623', '834347623', 'Okiep', 'Okiep', '38434736267', '38434736244', '21 Lang Street', '21 Lang Street', '8000', '8000'),
(15, 2, 'root@localhost', '2025-07-09 14:10:33', 'Peter', 'Peter', 'Zan', 'Zan', '834347623', '834347623', 'Okiep', 'Okiep', '38434736244', '38434736244', '21 Lang Street', '21 Lang Street', '8000', '8000'),
(16, 1, 'root@localhost', '2025-07-09 14:10:58', 'Jaco Gideon', 'Jaco Gideon', 'van der Westhuizen', 'van der Westhuizen', '7312105188082', '7312105188082', 'Okiep', 'Okiep', '0743362895', '0743362895', '3 Luckhoff Street', '3 Luckhoff Street', '8240', '8240'),
(17, 5, 'root@localhost', '2025-07-09 14:11:49', 'Koos', 'Koos', 'De Wee', 'De Wee', '7212136522082', '7212136522082', 'Okiep', 'Okiep', '0278872261', '0278872261', '77 Bree Street', '77 Bree Street', '8240', '8240'),
(18, 2, 'root@localhost', '2025-07-10 06:43:11', 'Peter', 'Peter', 'Zan', 'Zandberg', '834347623', '834347623', 'Okiep', 'Okiep', '38434736244', '38434736244', '21 Lang Street', '21 Lang Street', '8000', '8000'),
(19, 4, 'root@localhost', '2025-07-14 09:50:35', 'Jan', 'Jan', 'Van Staaden', 'Van Staaden', '45983458394532', '45983458394532', 'Okiep', 'Okiep', '663766324324', '663766324324', '77 Bree Street', '77 Long Street', '9000', '9000'),
(20, 4, 'root@localhost', '2025-07-14 09:50:53', 'Jan', 'Jan', 'Van Staaden', 'Van Staaden', '45983458394532', '45983458394532', 'Okiep', 'Okiep', '663766324324', '663766324324', '77 Long Street', '33311 Long Street', '9000', '9000'),
(21, 8, 'root@localhost', '2025-07-14 09:53:44', 'Wim', 'Johan', 'Johns', 'Van Jaarsveld', '76435645878', '76435645878', 'Bergsig', 'Bergsig', '33445543435435', '33445543435435', '5 Witstreet', '5 Witstreet', '2243', '2243'),
(22, 3, 'root@localhost', '2025-07-14 09:54:17', 'Omar', 'Omar', 'Beyers', 'Beyers', '638829238127437', '638829238127437', 'Springbok', 'Springbok', '6242342879', '6242342879', '77 Bree Street', '47 Main Street', '7870', '7870'),
(23, 7, 'root@localhost', '2025-07-14 09:54:52', 'Gert', 'Gert', 'Van Wyk', 'Van Wyk', '554554545767', '554554545767', 'Bergsig', 'Bergsig', '07644522223', '07644522223', '5 Witstreet', '754 Hoogstraat', '6757', '6757');

-- --------------------------------------------------------

--
-- Stand-in structure for view `employee_totals`
--
CREATE TABLE `employee_totals` (
`employee_id` int(11)
,`rfid_code` varchar(20)
,`employee_name` varchar(100)
,`surname` varchar(100)
,`id_number` varchar(20)
,`total_hours` decimal(42,0)
,`total_amount` double(19,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `numbers`
--

CREATE TABLE `numbers` (
  `n` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `numbers`
--

INSERT INTO `numbers` (`n`) VALUES
(0),
(1),
(2),
(3),
(4),
(5),
(6),
(7),
(8),
(9),
(10),
(11),
(12),
(13),
(14),
(15),
(16),
(17),
(18),
(19),
(20),
(21),
(22),
(23),
(24),
(25),
(26),
(27),
(28),
(29),
(30),
(31),
(32),
(33),
(34),
(35),
(36),
(37),
(38),
(39),
(40),
(41),
(42),
(43),
(44),
(45),
(46),
(47),
(48),
(49),
(50),
(51),
(52),
(53),
(54),
(55),
(56),
(57),
(58),
(59),
(60),
(61),
(62),
(63),
(64),
(65),
(66),
(67),
(68),
(69);

-- --------------------------------------------------------

--
-- Table structure for table `public_holidays`
--

CREATE TABLE `public_holidays` (
  `id` int(11) NOT NULL,
  `holiday_date` date NOT NULL,
  `description` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `public_holidays`
--

INSERT INTO `public_holidays` (`id`, `holiday_date`, `description`) VALUES
(1, '2025-01-01', 'New Year’s Day'),
(2, '2025-03-21', 'Human Rights Day'),
(3, '2025-04-18', 'Good Friday'),
(4, '2025-04-21', 'Family Day'),
(5, '2025-04-27', 'Freedom Day'),
(6, '2025-05-01', 'Workers’ Day'),
(7, '2025-06-16', 'Youth Day'),
(8, '2025-08-09', 'National Women’s Day'),
(9, '2025-09-24', 'Heritage Day'),
(10, '2025-12-16', 'Day of Reconciliation'),
(11, '2025-12-25', 'Christmas Day'),
(12, '2025-12-26', 'Day of Goodwill');

-- --------------------------------------------------------

--
-- Structure for view `attendance_view`
--
DROP TABLE IF EXISTS `attendance_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `attendance_view`  AS  select `a`.`id` AS `attendance_id`,`e`.`id` AS `employee_id`,`e`.`rfid_code` AS `rfid_code`,`e`.`employee_name` AS `employee_name`,`e`.`surname` AS `surname`,`e`.`id_number` AS `id_number`,`a`.`check_in` AS `check_in`,`a`.`check_out` AS `check_out`,timestampdiff(HOUR,`a`.`check_in`,`a`.`check_out`) AS `total_hours`,round((timestampdiff(HOUR,`a`.`check_in`,`a`.`check_out`) * `e`.`amount`),2) AS `total_amount` from (`attendance` `a` join `employees` `e` on((`a`.`employee_id` = `e`.`id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `employee_totals`
--
DROP TABLE IF EXISTS `employee_totals`;

CREATE ALGORITHM=UNDEFINED DEFINER=`jaco`@`localhost` SQL SECURITY DEFINER VIEW `employee_totals`  AS  select `e`.`id` AS `employee_id`,`e`.`rfid_code` AS `rfid_code`,`e`.`employee_name` AS `employee_name`,`e`.`surname` AS `surname`,`e`.`id_number` AS `id_number`,sum(timestampdiff(HOUR,`a`.`check_in`,`a`.`check_out`)) AS `total_hours`,round(sum((timestampdiff(HOUR,`a`.`check_in`,`a`.`check_out`) * `e`.`amount`)),2) AS `total_amount` from (`attendance` `a` join `employees` `e` on((`a`.`employee_id` = `e`.`id`))) group by `e`.`id`,`e`.`rfid_code`,`e`.`employee_name`,`e`.`surname`,`e`.`id_number` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminusers`
--
ALTER TABLE `adminusers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_changes`
--
ALTER TABLE `employee_changes`
  ADD PRIMARY KEY (`change_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `numbers`
--
ALTER TABLE `numbers`
  ADD PRIMARY KEY (`n`);

--
-- Indexes for table `public_holidays`
--
ALTER TABLE `public_holidays`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminusers`
--
ALTER TABLE `adminusers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `employee_changes`
--
ALTER TABLE `employee_changes`
  MODIFY `change_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
--
-- AUTO_INCREMENT for table `public_holidays`
--
ALTER TABLE `public_holidays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`);

--
-- Constraints for table `employee_changes`
--
ALTER TABLE `employee_changes`
  ADD CONSTRAINT `employee_changes_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
