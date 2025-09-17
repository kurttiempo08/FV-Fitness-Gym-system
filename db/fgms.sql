-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 21, 2022 at 04:40 AM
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
-- Database: `fgms`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(8, NULL, 'Billing Personal Access Client', 'QEY1KoCKhZxIT48XiwqQB8otcTlHFs4mdflbqaiD', 'http://localhost', 1, 0, 0, '2022-09-18 23:18:58', '2022-09-18 23:18:58'),
(9, NULL, 'Billing Password Grant Client', 'cn3JaGeq7aMCrrTBfssXzhyipZdH7DyoI0NvUH1h', 'http://localhost', 0, 1, 0, '2022-09-18 23:18:58', '2022-09-18 23:18:58');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_personal_access_clients`
--

INSERT INTO `oauth_personal_access_clients` (`id`, `client_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2020-01-16 22:48:58', '2020-01-16 22:48:58'),
(2, 3, '2020-01-20 15:54:18', '2020-01-20 15:54:18'),
(3, 5, '2020-01-21 16:25:11', '2020-01-21 16:25:11'),
(4, 7, '2020-01-21 17:10:50', '2020-01-21 17:10:50'),
(5, 8, '2022-09-18 23:18:58', '2022-09-18 23:18:58');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblappointment`
--

CREATE TABLE `tblappointment` (
  `appointment_id` bigint(20) NOT NULL,
  `appointment_date` date NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `status` varchar(1500) NOT NULL,
  `reference_no` varchar(1500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblappointment`
--

INSERT INTO `tblappointment` (`appointment_id`, `appointment_date`, `user_id`, `status`, `reference_no`) VALUES
(1, '2022-09-22', 15, 'CANCELLED', ''),
(2, '0000-00-00', 0, 'FOR PAYMENT', ''),
(3, '2022-10-10', 16, 'VERIFIED', '123123123'),
(4, '2022-10-21', 16, 'PENDING', ''),
(5, '2022-10-28', 18, 'VERIFIED', '20450103611111'),
(6, '2022-11-17', 18, 'VERIFIED', '43256748'),
(7, '2022-10-31', 18, 'VERIFIED', '23523445'),
(9, '2022-10-20', 18, 'PENDING', ''),
(10, '2022-10-12', 18, 'FOR PAYMENT', ''),
(11, '2022-10-20', 18, 'PENDING', ''),
(12, '0000-00-00', 0, 'FOR VERIFICATION', '');

-- --------------------------------------------------------

--
-- Table structure for table `tblinstructor_achievement`
--

CREATE TABLE `tblinstructor_achievement` (
  `achievement_id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `achievement_title` varchar(1500) DEFAULT NULL,
  `achievement_description` varchar(1500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tblinstructor_awards`
--

CREATE TABLE `tblinstructor_awards` (
  `awards_id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `awards_title` varchar(1500) DEFAULT NULL,
  `awards_description` varchar(1500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tblmembership`
--

CREATE TABLE `tblmembership` (
  `member_id` bigint(20) NOT NULL,
  `member_name` varchar(1500) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `status` varchar(1500) NOT NULL,
  `date_registered` date NOT NULL,
  `receipt` varchar(1500) NOT NULL,
  `payment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblmembership`
--

INSERT INTO `tblmembership` (`member_id`, `member_name`, `user_id`, `status`, `date_registered`, `receipt`, `payment_date`) VALUES
(1, 'Michael Jordan', 16, 'FOR VERIFICATION', '0000-00-00', '234234234', '2022-10-21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `status`, `type`) VALUES
(15, 'James Harden', 'instructor@gmail.com', NULL, '$2y$10$YyuhtmcAo.gD72/l6gkUeuf1QJwIH35gL7MNCTt9f/iP8RcTsg.Je', NULL, '2020-02-24 01:15:44', '2020-02-24 01:15:44', 2, '', ''),
(16, 'Michael Jordan', 'admin@gmail.com', NULL, '$2y$10$YpuslE4zcuiTnt1egnB6.eiJgpBHYqIjHHW93SZzqdKd9VyAfMHxS', NULL, '2022-08-13 06:06:02', '2022-08-13 06:06:02', 1, 'ACTIVE', 'MEMBER'),
(18, 'Lebron James', 'james@gmail.com', NULL, '$2y$10$gyahYMRPSg1mg62a1JP5VOMz.gFVGRMvjJ5K7sdrV88.8FUNaMmie', NULL, NULL, NULL, 0, 'ACTIVE', ''),
(19, '', '', NULL, '', NULL, NULL, NULL, 0, '', '');

-- --------------------------------------------------------

--
-- Structure for view `appointment_view`
--
DROP TABLE IF EXISTS `appointment_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `appointment_view`  AS SELECT concat(`tblappointment`.`appointment_date`,'-',`users`.`id`,'-',`tblappointment`.`appointment_id`) AS `appointment_number`, `users`.`name` AS `name`, `tblappointment`.`appointment_id` AS `appointment_id`, `tblappointment`.`appointment_date` AS `appointment_date`, `tblappointment`.`user_id` AS `user_id`, `tblappointment`.`status` AS `status`, `tblappointment`.`reference_no` AS `reference_no` FROM (`users` join `tblappointment` on(`users`.`id` = `tblappointment`.`user_id`))  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_personal_access_clients_client_id_index` (`client_id`);

--
-- Indexes for table `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `tblappointment`
--
ALTER TABLE `tblappointment`
  ADD PRIMARY KEY (`appointment_id`);

--
-- Indexes for table `tblinstructor_achievement`
--
ALTER TABLE `tblinstructor_achievement`
  ADD PRIMARY KEY (`achievement_id`);

--
-- Indexes for table `tblinstructor_awards`
--
ALTER TABLE `tblinstructor_awards`
  ADD PRIMARY KEY (`awards_id`);

--
-- Indexes for table `tblmembership`
--
ALTER TABLE `tblmembership`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblappointment`
--
ALTER TABLE `tblappointment`
  MODIFY `appointment_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tblmembership`
--
ALTER TABLE `tblmembership`
  MODIFY `member_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
