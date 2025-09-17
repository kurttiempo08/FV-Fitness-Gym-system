-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2023 at 04:23 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fgmsdb`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `appointment_view`
-- (See below for the actual view)
--
CREATE TABLE `appointment_view` (
`appointment_number` varchar(52)
,`name` varchar(191)
,`appointment_id` bigint(20)
,`appointment_date` date
,`user_id` bigint(20)
,`status` varchar(1500)
,`reference_no` varchar(1500)
,`reason` varchar(2500)
,`package_name` varchar(1500)
,`package_desc` varchar(1500)
,`package_price` double
,`type` varchar(1500)
,`client_name` varchar(1500)
,`package_idlink` bigint(20)
,`time` varbinary(1000)
,`instructor_id` bigint(20)
,`instructor_name` varchar(191)
);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Stand-in structure for view `membership_status_view`
-- (See below for the actual view)
--
CREATE TABLE `membership_status_view` (
`member_id` bigint(20)
,`member_name` varchar(1500)
,`user_id` bigint(20)
,`status` varchar(255)
,`receipt` varchar(255)
,`payment_date` date
,`price` bigint(20)
,`member_type` varchar(1500)
,`registered_date` date
,`expiry_date` date
,`membership_status` varchar(10)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `member_status_view`
-- (See below for the actual view)
--
CREATE TABLE `member_status_view` (
`id` bigint(20)
,`name` varchar(191)
,`email` varchar(191)
,`email_verified_at` timestamp
,`password` varchar(191)
,`remember_token` varchar(100)
,`created_at` timestamp
,`updated_at` timestamp
,`role_id` bigint(20)
,`status` varchar(500)
,`type` varchar(1500)
,`membership_status` varchar(10)
,`member_type` varchar(1500)
);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_10_29_072400_create_projects_table', 1),
(5, '2019_10_29_072400_create_project_table', 2),
(6, '2019_11_07_081021_create_project_table', 3),
(7, '2019_11_20_033119_create_tblgolfcartledger_table', 4),
(8, '2019_11_20_033417_create_golf_cart_ledger_table', 5),
(9, '2016_06_01_000001_create_oauth_auth_codes_table', 6),
(10, '2016_06_01_000002_create_oauth_access_tokens_table', 6),
(11, '2016_06_01_000003_create_oauth_refresh_tokens_table', 6),
(12, '2016_06_01_000004_create_oauth_clients_table', 6),
(13, '2016_06_01_000005_create_oauth_personal_access_clients_table', 6),
(14, '2019_11_26_070755_create_golfcart_list', 7),
(18, '2019_12_12_071559_dmpi_dar_warnings', 1),
(57, '2014_10_12_000000_create_users_table', 2),
(58, '2014_10_12_100000_create_password_resets_table', 2),
(59, '2019_08_19_000000_create_failed_jobs_table', 2),
(60, '2019_10_22_074716_create_rate_masters_table', 2),
(61, '2019_11_04_053628_create_billing_signatories_table', 2),
(62, '2019_11_14_032010_create_dmpi_dar_hdrs_table', 2),
(63, '2019_11_14_032158_create_dmpi_dar_dtls_table', 2),
(64, '2019_11_14_032239_create_dmpi_dar_rates_table', 2),
(65, '2019_12_13_053928_create_dmpi_dar_warnings_table', 2),
(66, '2016_06_01_000001_create_oauth_auth_codes_table', 3),
(67, '2016_06_01_000002_create_oauth_access_tokens_table', 3),
(68, '2016_06_01_000003_create_oauth_refresh_tokens_table', 3),
(69, '2016_06_01_000004_create_oauth_clients_table', 3),
(70, '2016_06_01_000005_create_oauth_personal_access_clients_table', 3),
(75, '2020_02_04_065405_create_location_masters_table', 8),
(76, '2020_02_04_065511_create_acivity_masters_table', 8),
(77, '2020_02_04_065526_create_gl_masters_table', 8),
(78, '2020_02_04_065545_create_cost_center_masters_table', 8),
(82, '2019_11_07_065948_create_dmpi_dars_table', 9),
(87, '2020_02_13_013703_create_dmpi_sars_table', 10),
(88, '2020_02_13_014726_create_dmpi_sar_dtls_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `oauth_clients`
--

INSERT INTO `oauth_clients` (`id`, `user_id`, `name`, `secret`, `redirect`, `personal_access_client`, `password_client`, `revoked`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Billing Personal Access Client', 'avA0Ay6vDyeXCge2W91jQBt8Lrc1QSIJ0VObH2Rw', 'http://localhost', 1, 0, 0, '2020-01-16 22:48:58', '2020-01-16 22:48:58'),
(2, NULL, 'Billing Password Grant Client', 'tdf4DJ0jkzTgkSnnjukjEQe4oThp4sKy7FX7ngqr', 'http://localhost', 0, 1, 0, '2020-01-16 22:48:58', '2020-01-16 22:48:58'),
(3, NULL, 'Billing Personal Access Client', 'Kw2AZEKfkZ3tX8zKBy4IeSzm5DZa7DdTAthklTlN', 'http://localhost', 1, 0, 0, '2020-01-20 15:54:18', '2020-01-20 15:54:18'),
(4, NULL, 'Billing Password Grant Client', 'tH3TbHilA9aOrVIYsAkKHYePJXTAbzzSEIyZQQwi', 'http://localhost', 0, 1, 0, '2020-01-20 15:54:18', '2020-01-20 15:54:18'),
(5, NULL, 'Billing Personal Access Client', 'ZdI9daRMjNZ9GFDIzcukI5pkZMnEMtSQoReLPYmU', 'http://localhost', 1, 0, 0, '2020-01-21 16:25:10', '2020-01-21 16:25:10'),
(6, NULL, 'Billing Password Grant Client', 'boAsxdWEsbH1lVowkKtGRxAZkEwMbhkXWOQDToCl', 'http://localhost', 0, 1, 0, '2020-01-21 16:25:12', '2020-01-21 16:25:12'),
(7, NULL, 'personal', 'WQcY5kll91dWmJgPTzotlq2RhKtVW20yvcf892RQ', 'http://localhost', 1, 0, 0, '2020-01-21 17:10:49', '2020-01-21 17:10:49'),
(0, NULL, 'FGMS Personal Access Client', 'cVqnClqa5AlGtne2xNhZo9jdWbO4KcoPK6973aXb', 'http://localhost', 1, 0, 0, '2022-09-19 06:41:13', '2022-09-19 06:41:13'),
(0, NULL, 'FGMS Password Grant Client', 'dUvuRz6nJhGCiWHOxLLRPfpYPe62aiOmyKfsO8VX', 'http://localhost', 0, 1, 0, '2022-09-19 06:41:14', '2022-09-19 06:41:14');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `oauth_personal_access_clients`
--

INSERT INTO `oauth_personal_access_clients` (`id`, `client_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2020-01-16 22:48:58', '2020-01-16 22:48:58'),
(2, 3, '2020-01-20 15:54:18', '2020-01-20 15:54:18'),
(3, 5, '2020-01-21 16:25:11', '2020-01-21 16:25:11'),
(4, 7, '2020-01-21 17:10:50', '2020-01-21 17:10:50'),
(0, 0, '2022-09-19 06:41:14', '2022-09-19 06:41:14');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `tblappointment`
--

CREATE TABLE `tblappointment` (
  `appointment_id` bigint(20) NOT NULL,
  `client_name` varchar(1500) NOT NULL,
  `appointment_date` date NOT NULL,
  `status` varchar(1500) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `reference_no` varchar(1500) NOT NULL,
  `package_idlink` bigint(20) NOT NULL,
  `time` varbinary(1000) NOT NULL,
  `reason` varchar(2500) NOT NULL,
  `instructor_id` bigint(20) NOT NULL,
  `is_read` varchar(1500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblappointment`
--

INSERT INTO `tblappointment` (`appointment_id`, `client_name`, `appointment_date`, `status`, `user_id`, `reference_no`, `package_idlink`, `time`, `reason`, `instructor_id`, `is_read`) VALUES
(1, 'Kobe Bryant', '2022-11-03', 'VERIFIED', 18, '2313213213', 1, '', '', 0, 'NO'),
(2, 'Kobe Bryant', '2022-11-03', 'VERIFIED', 18, '2132132132', 3, '', '', 0, 'NO'),
(3, 'Kobe Bryant', '2022-11-03', 'VERIFIED', 18, '22222222', 1, '', '', 0, 'NO'),
(4, 'Kobe Bryant', '2022-11-26', 'VERIFIED', 18, '1231231231', 3, 0x373a3030414d202d20383a3030414d, '', 0, 'NO'),
(5, 'Kobe Bryant', '2022-11-26', 'VERIFIED', 18, '000123123123', 3, 0x383a3030414d202d2031323a3030504d, '', 0, 'NO'),
(18, 'client2', '2023-01-04', 'VERIFIED', 45, '23541', 6, 0x383a3030414d202d2031323a3030504d, '', 42, 'NO'),
(20, 'client2', '2023-01-04', 'VERIFIED', 45, '3333323', 3, 0x373a3030414d202d20383a3030414d, '', 43, 'NO'),
(21, 'client2', '2023-01-04', 'FOR PAYMENT', 45, '', 3, 0x313a3030504d202d20333a3030504d, '', 43, 'NO'),
(22, 'client2', '2023-01-04', 'CANCELLED', 45, '', 3, 0x373a3030414d202d20383a3030414d, 'dwadaw', 43, 'NO'),
(23, 'client2', '2023-01-04', 'VERIFIED', 45, '23541123', 3, 0x373a3030414d202d20383a3030414d, '', 43, 'NO'),
(24, 'sample', '2023-01-07', 'PENDING', 47, '', 3, 0x373a3030414d202d20383a3030414d, '', 42, '');

-- --------------------------------------------------------

--
-- Table structure for table `tblmembership`
--

CREATE TABLE `tblmembership` (
  `member_id` bigint(20) NOT NULL,
  `member_name` varchar(1500) DEFAULT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `receipt` varchar(255) DEFAULT NULL,
  `price` bigint(20) NOT NULL,
  `payment_date` date DEFAULT NULL,
  `member_type` varchar(1500) NOT NULL,
  `registered_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblmembership`
--

INSERT INTO `tblmembership` (`member_id`, `member_name`, `user_id`, `status`, `receipt`, `price`, `payment_date`, `member_type`, `registered_date`, `expiry_date`, `id`) VALUES
(11, 'client2', 45, 'VERIFIED', '765567', 450, '2023-01-04', 'REGULAR', '2023-01-04', '2024-01-04', 1),
(23, 'sample', 47, 'VERIFIED', '1231231233345', 650, '2023-01-04', 'REGULAR', '2023-01-04', '2024-01-04', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblmembership_fee`
--

CREATE TABLE `tblmembership_fee` (
  `id` bigint(20) NOT NULL,
  `price` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblmembership_fee`
--

INSERT INTO `tblmembership_fee` (`id`, `price`) VALUES
(1, 650);

-- --------------------------------------------------------

--
-- Table structure for table `tblpackage`
--

CREATE TABLE `tblpackage` (
  `package_id` bigint(20) NOT NULL,
  `package_name` varchar(1500) NOT NULL,
  `package_desc` varchar(1500) NOT NULL,
  `package_price` double NOT NULL,
  `type` varchar(1500) NOT NULL,
  `member_type` varchar(1500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblpackage`
--

INSERT INTO `tblpackage` (`package_id`, `package_name`, `package_desc`, `package_price`, `type`, `member_type`) VALUES
(1, 'MEMBER MONTHLY', 'MONTHLY', 700, 'MEMBER', 'REGULAR'),
(2, 'STUDENT/SENIOR CITIZEN MONTHLY', 'MONTHLY', 600, 'MEMBER', 'STUDENT/SENIOR'),
(3, 'MEMBER SESSION', 'SESSION', 90, 'MEMBER', 'REGULAR'),
(4, 'STUDENT/SENIOR CITIZEN SESSION', 'SESSION', 80, 'MEMBER', 'STUDENT/SENIOR'),
(5, 'NON-MEMBER MONTHLY', 'MONTHLY', 800, 'NON-MEMBER', 'REGULAR'),
(6, 'NON-MEMBER SESSION', 'SESSION', 110, 'NON-MEMBER', 'REGULAR'),
(7, 'STUDENT/SENIOR CITIZEN SESSION', 'SESSION', 100, 'NON-MEMBER', 'STUDENT/SENIOR'),
(8, 'STUDENT/SENIOR CITIZEN MONTHLY', 'MONTHLY', 800, 'NON-MEMBER', 'STUDENT/SENIOR');

-- --------------------------------------------------------

--
-- Stand-in structure for view `total_appointments_today`
-- (See below for the actual view)
--
CREATE TABLE `total_appointments_today` (
`total_appointment` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `total_collection_view`
-- (See below for the actual view)
--
CREATE TABLE `total_collection_view` (
`total_collections` double
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `total_membership_view`
-- (See below for the actual view)
--
CREATE TABLE `total_membership_view` (
`total_member` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `total_monthly_collection_view`
-- (See below for the actual view)
--
CREATE TABLE `total_monthly_collection_view` (
`monthly_total_collections` double
);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role_id` bigint(20) NOT NULL,
  `status` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(1500) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `status`, `type`) VALUES
(18, 'Kobe Bryant', 'admin@gmail.com', NULL, '$2y$10$G72U5DtliKkRLnfwgZJsMOJgkSAhDEt3jsGclFtbsl90y3MMLvbFG', NULL, '2022-09-17 17:00:15', '2022-09-17 17:00:15', 1, 'ACTIVE', ''),
(42, 'anne', 'anne@gmail.com', NULL, '$2y$10$tTgeZKx0lVHLM0yeuinStO.IH.Edj028TcdDyJz2fRjNjLpkwcjje', NULL, '2023-01-03 07:59:42', '2023-01-03 07:59:42', 2, 'ACTIVE', ''),
(43, 'bart', 'bart@gmail.com', NULL, '$2y$10$m59d9DNH0lIjqltORNXJ8eOM0GbqHHg88JWsM99rAhmZkPTrcsgiC', NULL, '2023-01-03 08:00:49', '2023-01-03 08:00:49', 2, 'ACTIVE', ''),
(45, 'client2', 'client2@gmail.com', NULL, '$2y$10$6O812FJ1wmUfvChui3owB.M8oHap/6vBymIEtSLD1u1HnZxTnPFZ.', NULL, '2023-01-03 08:02:02', '2023-01-03 08:02:02', 0, 'ACTIVE', ''),
(46, 'cariaga', 'cariaga@gmail.com', NULL, '$2y$10$BKodeevnn08VGoSgpza1/.xbxVmeFotw9zEJEcYN5yTn37MtnZiQe', NULL, '2023-01-03 13:05:51', '2023-01-03 13:05:51', 0, 'ACTIVE', ''),
(47, 'sample', 'sample@gmail.com', NULL, '$2y$10$eKuD4jwt6qMhmfArX7FHJei0/KzOBFmJ/SE9BhqQAV0qkeF4kufL.', NULL, '2023-01-03 21:26:27', '2023-01-03 21:26:27', 0, 'ACTIVE', '');

-- --------------------------------------------------------

--
-- Stand-in structure for view `year_month_view`
-- (See below for the actual view)
--
CREATE TABLE `year_month_view` (
`appointment_number` varchar(52)
,`name` varchar(191)
,`appointment_id` bigint(20)
,`appointment_date` date
,`user_id` bigint(20)
,`status` varchar(1500)
,`reference_no` varchar(1500)
,`time` varbinary(1000)
,`reason` varchar(2500)
,`package_name` varchar(1500)
,`package_desc` varchar(1500)
,`package_price` double
,`type` varchar(1500)
,`client_name` varchar(1500)
,`package_idlink` bigint(20)
,`YM` varchar(7)
);

-- --------------------------------------------------------

--
-- Structure for view `appointment_view`
--
DROP TABLE IF EXISTS `appointment_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `appointment_view`  AS SELECT concat(`tblappointment`.`appointment_date`,'-',`users`.`id`,'-',`tblappointment`.`appointment_id`) AS `appointment_number`, `users`.`name` AS `name`, `tblappointment`.`appointment_id` AS `appointment_id`, `tblappointment`.`appointment_date` AS `appointment_date`, `tblappointment`.`user_id` AS `user_id`, `tblappointment`.`status` AS `status`, `tblappointment`.`reference_no` AS `reference_no`, `tblappointment`.`reason` AS `reason`, `tblpackage`.`package_name` AS `package_name`, `tblpackage`.`package_desc` AS `package_desc`, `tblpackage`.`package_price` AS `package_price`, `tblpackage`.`type` AS `type`, `tblappointment`.`client_name` AS `client_name`, `tblappointment`.`package_idlink` AS `package_idlink`, `tblappointment`.`time` AS `time`, `tblappointment`.`instructor_id` AS `instructor_id`, `instructor`.`name` AS `instructor_name` FROM (((`users` join `tblappointment` on(`users`.`id` = `tblappointment`.`user_id`)) join `tblpackage` on(`tblpackage`.`package_id` = `tblappointment`.`package_idlink`)) join `users` `instructor` on(`tblappointment`.`instructor_id` = `instructor`.`id`))  ;

-- --------------------------------------------------------

--
-- Structure for view `membership_status_view`
--
DROP TABLE IF EXISTS `membership_status_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `membership_status_view`  AS SELECT `tblmembership`.`member_id` AS `member_id`, `tblmembership`.`member_name` AS `member_name`, `tblmembership`.`user_id` AS `user_id`, `tblmembership`.`status` AS `status`, `tblmembership`.`receipt` AS `receipt`, `tblmembership`.`payment_date` AS `payment_date`, `tblmembership`.`price` AS `price`, `tblmembership`.`member_type` AS `member_type`, `tblmembership`.`registered_date` AS `registered_date`, `tblmembership`.`expiry_date` AS `expiry_date`, CASE WHEN `tblmembership`.`expiry_date` = 0 - 0 - 0 THEN 'NON-MEMBER' WHEN `tblmembership`.`expiry_date` is null THEN 'NON-MEMBER' WHEN `tblmembership`.`expiry_date` < curdate() THEN 'EXPIRED' WHEN `tblmembership`.`expiry_date` > curdate() THEN 'MEMBER' END AS `membership_status` FROM `tblmembership``tblmembership`  ;

-- --------------------------------------------------------

--
-- Structure for view `member_status_view`
--
DROP TABLE IF EXISTS `member_status_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `member_status_view`  AS SELECT `users`.`id` AS `id`, `users`.`name` AS `name`, `users`.`email` AS `email`, `users`.`email_verified_at` AS `email_verified_at`, `users`.`password` AS `password`, `users`.`remember_token` AS `remember_token`, `users`.`created_at` AS `created_at`, `users`.`updated_at` AS `updated_at`, `users`.`role_id` AS `role_id`, `users`.`status` AS `status`, `users`.`type` AS `type`, `membership_status_view`.`membership_status` AS `membership_status`, `membership_status_view`.`member_type` AS `member_type` FROM (`users` left join `membership_status_view` on(`users`.`id` = `membership_status_view`.`user_id`))  ;

-- --------------------------------------------------------

--
-- Structure for view `total_appointments_today`
--
DROP TABLE IF EXISTS `total_appointments_today`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `total_appointments_today`  AS SELECT count(`appointment_view`.`appointment_date`) AS `total_appointment` FROM `appointment_view` WHERE `appointment_view`.`appointment_date` = curdate()  ;

-- --------------------------------------------------------

--
-- Structure for view `total_collection_view`
--
DROP TABLE IF EXISTS `total_collection_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `total_collection_view`  AS SELECT sum(`appointment_view`.`package_price`) AS `total_collections` FROM `appointment_view` WHERE `appointment_view`.`appointment_date` = curdate() AND `appointment_view`.`status` = 'VERIFIED''VERIFIED'  ;

-- --------------------------------------------------------

--
-- Structure for view `total_membership_view`
--
DROP TABLE IF EXISTS `total_membership_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `total_membership_view`  AS SELECT count(`membership_status_view`.`membership_status`) AS `total_member` FROM `membership_status_view` WHERE `membership_status_view`.`membership_status` = 'MEMBER''MEMBER'  ;

-- --------------------------------------------------------

--
-- Structure for view `total_monthly_collection_view`
--
DROP TABLE IF EXISTS `total_monthly_collection_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `total_monthly_collection_view`  AS SELECT sum(`year_month_view`.`package_price`) AS `monthly_total_collections` FROM `year_month_view` WHERE `year_month_view`.`YM` = (select concat(extract(year from curdate()),'-',extract(month from curdate()))) AND `year_month_view`.`status` = 'VERIFIED''VERIFIED'  ;

-- --------------------------------------------------------

--
-- Structure for view `year_month_view`
--
DROP TABLE IF EXISTS `year_month_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `year_month_view`  AS SELECT `appointment_view`.`appointment_number` AS `appointment_number`, `appointment_view`.`name` AS `name`, `appointment_view`.`appointment_id` AS `appointment_id`, `appointment_view`.`appointment_date` AS `appointment_date`, `appointment_view`.`user_id` AS `user_id`, `appointment_view`.`status` AS `status`, `appointment_view`.`reference_no` AS `reference_no`, `appointment_view`.`time` AS `time`, `appointment_view`.`reason` AS `reason`, `appointment_view`.`package_name` AS `package_name`, `appointment_view`.`package_desc` AS `package_desc`, `appointment_view`.`package_price` AS `package_price`, `appointment_view`.`type` AS `type`, `appointment_view`.`client_name` AS `client_name`, `appointment_view`.`package_idlink` AS `package_idlink`, concat(extract(year from `appointment_view`.`appointment_date`),'-',extract(month from `appointment_view`.`appointment_date`)) AS `YM` FROM `appointment_view``appointment_view`  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`) USING BTREE;

--
-- Indexes for table `tblappointment`
--
ALTER TABLE `tblappointment`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `package_idlink` (`package_idlink`);

--
-- Indexes for table `tblmembership`
--
ALTER TABLE `tblmembership`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `tblmembership_fee`
--
ALTER TABLE `tblmembership_fee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblpackage`
--
ALTER TABLE `tblpackage`
  ADD PRIMARY KEY (`package_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblappointment`
--
ALTER TABLE `tblappointment`
  MODIFY `appointment_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tblmembership`
--
ALTER TABLE `tblmembership`
  MODIFY `member_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tblpackage`
--
ALTER TABLE `tblpackage`
  MODIFY `package_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblappointment`
--
ALTER TABLE `tblappointment`
  ADD CONSTRAINT `tblappointment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblappointment_ibfk_2` FOREIGN KEY (`package_idlink`) REFERENCES `tblpackage` (`package_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblmembership`
--
ALTER TABLE `tblmembership`
  ADD CONSTRAINT `tblmembership_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblmembership_ibfk_2` FOREIGN KEY (`id`) REFERENCES `tblmembership_fee` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
