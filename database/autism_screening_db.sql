-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261103.6f240a8f64
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 02, 2027 at 09:57 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `autism_screening_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--
CREATE TABLE `appointments` (
  `id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED NOT NULL,
  `specialist_id` bigint UNSIGNED NOT NULL,
  `child_id` bigint UNSIGNED NOT NULL,
  `availability_slot_id` bigint UNSIGNED DEFAULT NULL,
  `scheduled_at` datetime DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `availability_slots`
--
CREATE TABLE `availability_slots` (
  `id` bigint UNSIGNED NOT NULL,
  `specialist_id` bigint UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_booked` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `children`
--
CREATE TABLE `children` (
  `id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `age` int DEFAULT NULL,
  `guardian_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `support_level` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `risk_status` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `child_profiles`
--
CREATE TABLE `child_profiles` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `report_comments`
--
CREATE TABLE `report_comments` (
  `id` bigint UNSIGNED NOT NULL,
  `report_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'parent',
  `user_role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'parent',
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organization` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `relationship` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ngo_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registration_no` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `services_description` text COLLATE utf8mb4_unicode_ci,
  `bppoku_state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bppoku_district` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bppoku_reg_no` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bppoku_reg_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bppoku_old_reg_no` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bppoku_reg_date` date DEFAULT NULL,
  `mykad_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `army_ic_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marital_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `children_count` int DEFAULT NULL,
  `home_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mailing_address` text COLLATE utf8mb4_unicode_ci,
  `mailing_city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mailing_postcode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mailing_state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `education_level` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `education_other` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `field_of_study` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `institution_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employment_sector` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employment_status` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_address` text COLLATE utf8mb4_unicode_ci,
  `employer_city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_postcode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `monthly_income` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_income_source` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seeking_job` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_mykad_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_passport_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_full_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_nationality_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_nationality_other` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_relationship` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_relationship_other` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_occupation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_monthly_income` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_permanent_address` text COLLATE utf8mb4_unicode_ci,
  `nok_permanent_postcode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_permanent_city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_permanent_state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_home_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_office_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_mobile_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_mailing_address` text COLLATE utf8mb4_unicode_ci,
  `nok_mailing_postcode` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_mailing_city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nok_mailing_state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `role`, `user_role`, `phone`, `organization`, `city`, `relationship`, `ngo_name`, `registration_no`, `address`, `services_description`, `bppoku_state`, `bppoku_district`, `bppoku_reg_no`, `bppoku_reg_type`, `bppoku_old_reg_no`, `bppoku_reg_date`, `mykad_no`, `army_ic_no`, `marital_status`, `children_count`, `home_phone`, `office_phone`, `mailing_address`, `mailing_city`, `mailing_postcode`, `mailing_state`, `education_level`, `education_other`, `field_of_study`, `institution_name`, `employment_sector`, `employment_status`, `occupation`, `employer_name`, `employer_phone`, `employer_address`, `employer_city`, `employer_postcode`, `employer_state`, `monthly_income`, `other_income_source`, `seeking_job`, `nok_mykad_no`, `nok_passport_no`, `nok_full_name`, `nok_nationality_type`, `nok_nationality_other`, `nok_relationship`, `nok_relationship_other`, `nok_occupation`, `nok_monthly_income`, `nok_permanent_address`, `nok_permanent_postcode`, `nok_permanent_city`, `nok_permanent_state`, `nok_home_phone`, `nok_office_phone`, `nok_mobile_phone`, `nok_email`, `nok_mailing_address`, `nok_mailing_postcode`, `nok_mailing_city`, `nok_mailing_state`, `remember_token`, `created_at`, `updated_at`) VALUES
(3, 'han tian chou', 'hantianchou99@gmail.com', NULL, '12345678', 0, 'ngo', 'ngo', '+601113027056', NULL, 'Johor Bahru', NULL, 'johor autism centre', '348492', 'KIP Villa Indah', 'rrg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2027-01-02 01:46:29', '2027-01-02 01:46:29'),
(4, 'han tian chou', 'hantianchou03@gmail.com', NULL, '12345678', 0, 'healthcare_admin', 'healthcare_admin', '+601113027056', '2让', 'Johor Bahru', NULL, NULL, '45355', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2027-01-02 01:47:46', '2027-01-02 01:47:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_parent_id_foreign` (`parent_id`),
  ADD KEY `appointments_specialist_id_foreign` (`specialist_id`),
  ADD KEY `appointments_child_id_foreign` (`child_id`);

--
-- Indexes for table `availability_slots`
--
ALTER TABLE `availability_slots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `availability_slots_specialist_id_foreign` (`specialist_id`);

--
-- Indexes for table `children`
--
ALTER TABLE `children`
  ADD PRIMARY KEY (`id`),
  ADD KEY `children_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `child_profiles`
--
ALTER TABLE `child_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `child_profiles_user_id_foreign` (`user_id`);

--
-- Indexes for table `report_comments`
--
ALTER TABLE `report_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_comments_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `availability_slots`
--
ALTER TABLE `availability_slots`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `children`
--
ALTER TABLE `children`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `child_profiles`
--
ALTER TABLE `child_profiles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `report_comments`
--
ALTER TABLE `report_comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_child_id_foreign` FOREIGN KEY (`child_id`) REFERENCES `children` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_specialist_id_foreign` FOREIGN KEY (`specialist_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `availability_slots`
--
ALTER TABLE `availability_slots`
  ADD CONSTRAINT `availability_slots_specialist_id_foreign` FOREIGN KEY (`specialist_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `children`
--
ALTER TABLE `children`
  ADD CONSTRAINT `children_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `child_profiles`
--
ALTER TABLE `child_profiles`
  ADD CONSTRAINT `child_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `report_comments`
--
ALTER TABLE `report_comments`
  ADD CONSTRAINT `report_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
