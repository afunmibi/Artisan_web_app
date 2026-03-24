-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 13, 2026 at 09:25 PM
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
-- Database: `artisan_marketplace`
--

-- --------------------------------------------------------

--
-- Table structure for table `artisans`
--

CREATE TABLE `artisans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `nin_number` varchar(255) DEFAULT NULL,
  `nin_verified` tinyint(1) NOT NULL DEFAULT 0,
  `phone_verified` tinyint(1) NOT NULL DEFAULT 0,
  `profile_image` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected','suspended') NOT NULL DEFAULT 'pending',
  `average_rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `reviews_count` int(11) NOT NULL DEFAULT 0,
  `hourly_rate` decimal(10,2) DEFAULT NULL,
  `years_of_experience` int(11) NOT NULL DEFAULT 0,
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `artisans`
--

INSERT INTO `artisans` (`id`, `user_id`, `business_name`, `nin_number`, `nin_verified`, `phone_verified`, `profile_image`, `bio`, `location`, `status`, `average_rating`, `reviews_count`, `hourly_rate`, `years_of_experience`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(1, 1, 'Divine', '99887777666', 1, 1, 'profile-images/xUt9uqdYl6kjJwVSBxqcQZxIaQZ5AHDmnmfBiOVm.jpg', 'A software dev', 'Abeokuta South', 'approved', 0.00, 0, NULL, 0, NULL, '2026-01-27 14:44:03', '2026-01-28 09:54:59'),
(2, 5, 'Artisan Business 1', NULL, 1, 1, NULL, 'Professional artisan with years of experience in their field. Committed to quality service and customer satisfaction.', 'Ilorin', 'approved', 0.00, 0, NULL, 0, NULL, '2026-01-28 09:53:00', '2026-01-28 09:53:00'),
(3, 6, 'Artisan Business 2', NULL, 1, 1, NULL, 'Professional artisan with years of experience in their field. Committed to quality service and customer satisfaction.', 'Ilorin', 'approved', 0.00, 0, NULL, 0, NULL, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(4, 7, 'Artisan Business 3', NULL, 1, 1, NULL, 'Professional artisan with years of experience in their field. Committed to quality service and customer satisfaction.', 'Ilorin', 'approved', 0.00, 0, NULL, 0, NULL, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(5, 8, 'Artisan Business 4', NULL, 1, 1, NULL, 'Professional artisan with years of experience in their field. Committed to quality service and customer satisfaction.', 'Ibadan', 'approved', 0.00, 0, NULL, 0, NULL, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(6, 9, 'Artisan Business 5', NULL, 1, 1, NULL, 'Professional artisan with years of experience in their field. Committed to quality service and customer satisfaction.', 'Abeokuta', 'approved', 0.00, 0, NULL, 0, NULL, '2026-01-28 09:53:01', '2026-01-28 09:53:01');

-- --------------------------------------------------------

--
-- Table structure for table `artisan_skills`
--

CREATE TABLE `artisan_skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `artisan_id` bigint(20) UNSIGNED NOT NULL,
  `skill_id` bigint(20) UNSIGNED NOT NULL,
  `price_per_service` decimal(10,2) NOT NULL,
  `experience_years` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `artisan_skills`
--

INSERT INTO `artisan_skills` (`id`, `artisan_id`, `skill_id`, `price_per_service`, `experience_years`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 2, 4, 8452.00, 8, 'Expert in Tailor services.', 1, '2026-01-28 09:53:00', '2026-01-28 09:53:00'),
(2, 3, 4, 4809.00, 13, 'Expert in Tailor services.', 1, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(3, 3, 6, 7058.00, 7, 'Expert in Mechanic services.', 1, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(4, 3, 8, 3443.00, 10, 'Expert in Welder services.', 1, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(5, 4, 1, 8878.00, 12, 'Expert in Carpenter services.', 1, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(6, 4, 2, 3906.00, 15, 'Expert in Plumber services.', 1, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(7, 5, 5, 5985.00, 7, 'Expert in Painter services.', 1, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(8, 6, 7, 4063.00, 12, 'Expert in Mason services.', 1, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(9, 6, 8, 6448.00, 8, 'Expert in Welder services.', 1, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(10, 2, 7, 6671.00, 6, 'Expert in Mason services.', 1, '2026-01-28 10:00:51', '2026-01-28 10:00:51'),
(11, 3, 1, 5868.00, 2, 'Expert in Carpenter services.', 1, '2026-01-28 10:00:51', '2026-01-28 10:00:51'),
(12, 3, 2, 3064.00, 6, 'Expert in Plumber services.', 1, '2026-01-28 10:00:51', '2026-01-28 10:00:51'),
(13, 4, 6, 5560.00, 12, 'Expert in Mechanic services.', 1, '2026-01-28 10:00:51', '2026-01-28 10:00:51'),
(14, 4, 7, 5052.00, 7, 'Expert in Mason services.', 1, '2026-01-28 10:00:51', '2026-01-28 10:00:51'),
(15, 4, 8, 3348.00, 11, 'Expert in Welder services.', 1, '2026-01-28 10:00:51', '2026-01-28 10:00:51'),
(16, 5, 6, 7472.00, 2, 'Expert in Mechanic services.', 1, '2026-01-28 10:00:51', '2026-01-28 10:00:51'),
(17, 5, 7, 9736.00, 10, 'Expert in Mason services.', 1, '2026-01-28 10:00:51', '2026-01-28 10:00:51'),
(18, 5, 8, 3503.00, 6, 'Expert in Welder services.', 1, '2026-01-28 10:00:51', '2026-01-28 10:00:51'),
(19, 6, 2, 6233.00, 11, 'Expert in Plumber services.', 1, '2026-01-28 10:00:52', '2026-01-28 10:00:52'),
(20, 6, 6, 3623.00, 7, 'Expert in Mechanic services.', 1, '2026-01-28 10:00:52', '2026-01-28 10:00:52');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `artisan_id` bigint(20) UNSIGNED NOT NULL,
  `skill_id` bigint(20) UNSIGNED NOT NULL,
  `booking_date` datetime NOT NULL,
  `status` enum('pending','accepted','declined','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL,
  `customer_notes` text DEFAULT NULL,
  `artisan_notes` text DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-admin@example.com|127.0.0.1', 'i:1;', 1769546981),
('laravel-cache-admin@example.com|127.0.0.1:timer', 'i:1769546981;', 1769546981);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_18_153009_create_artisans_table', 1),
(5, '2026_01_18_153010_create_skills_table', 1),
(6, '2026_01_18_153011_create_artisan_skills_table', 1),
(7, '2026_01_18_153012_create_bookings_table', 1),
(8, '2026_01_18_153013_create_reviews_table', 1),
(9, '2026_01_26_090020_add_soft_deletes_to_posts_table', 2),
(10, '2026_01_28_105156_add_name_parts_to_users_table', 3),
(11, '2026_01_28_105728_add_profile_image_to_users_table', 4),
(12, '2026_01_28_105758_add_discovery_fields_to_artisans_table', 5),
(13, '2026_01_28_110129_add_slug_to_skills_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `artisan_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1ihfz5aY12pnd4jE1J9tj1QzcvZdo2ex6M342yS4', NULL, '127.0.0.1', 'curl/8.13.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoidVhJWW1YU0o4Z29zSFhlMGViSjBTelJ0TElvV09TRndXV0QzZVpsUyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769599184),
('1oIDO8XirLO8rRSRCHdBTD57fKMwoWBtj2NwPAO3', NULL, '127.0.0.1', 'curl/8.13.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiTnJIbWNhSVVoNGZqRWJyYnBiT3E1TGFidHdXaEV5bmFPTFB3eUxaSiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769596945),
('3GlT0sJOoAfDMwV0msnFXBjaYsefYujTsTRyWO0G', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZDlMQ0dBY0hyR2VyNVRHejVQTHRRa2tueXpMb1kyTnRQWEkzYkNycyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcnRpc2FuL2Rhc2hib2FyZCI7czo1OiJyb3V0ZSI7czoxNzoiYXJ0aXNhbi5kYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1769598536),
('acF8bNkAQ2CGWZS3j1rKpGCdHas57CWHuyFTzkvw', NULL, '127.0.0.1', 'curl/8.13.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiR0pWUzliWGtUaDFMMDB2WkFlU3BQSWhYY1FTcFdFWXZxdG82b09ZViI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769596762),
('cGSMy2UUboQMWTDikX0MSFh4DoPy7EstBqC7AKUs', NULL, '127.0.0.1', 'curl/8.13.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiZ3cyZUdKWkdrcnpQYm9rVkhoZTBGakVrcmFrZm1EaURCUmhHY1NMbyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769596776),
('Exg7cIqFHHHEyOejRRQBGua3fxST4mjNaK7ICtdC', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicTZFYkYzS1FVa2hrQXRnaXFrTXJtZjFvZms3bW9FQmFzSG5NbHZUMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769630176),
('JdXYPirCVhxY9Q5LvNQNVzAhCUiQzU0Dgo76KgFk', NULL, '127.0.0.1', 'curl/8.13.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiYURaeW8zNXVxU1pXZExFbEtsTzFZR21wQXpOTVZoRTVJNjY5VnpqSyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769596650),
('JrBSaDtPUrTEI2YeG0GrLVF9hAM3nmUeVMlrlCsj', NULL, '127.0.0.1', 'curl/8.13.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiVWhadHMzOGlseUR3M3dnbGxlWWR5bkd0Qm92OFRidFM5dDk4dXlkVCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769598058),
('kuUXX1W7wiiP52ahBGbdLZk75y8s7Eg7XZZdgrkg', NULL, '127.0.0.1', 'curl/8.13.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiTmlkYUc3TjVld3RpSENmZ3hvSEdEOU1ZUlh0NVg4NHY4blg4bkw4MiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769598549),
('loanIU2fMDC39jhiNBAxWKR7m5zBvW6p4E4eF4zT', NULL, '127.0.0.1', 'curl/8.13.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiWXVKcmd4c2dLZ1M4OXJHQ0pDcE41QWxqZHdKMFY3NHRqZU5la1Q0MiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769597606),
('mci9pWMSEKW0FiIi3Gd5dHtshhIj6bRTlRQ2scp6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidkhnN2trQ0NwZ1NEUkQ3TmJRMXhUdVliR0s5WEx1SzVnS0JnaW9tMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769595301),
('MsYZW2ZqGXEZcPQscOHSVSfLsVuGjxnHwCs1tP4Q', NULL, '127.0.0.1', 'curl/8.13.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiZ0hFODhIdEs4QXVyamRBem9OTE5sSmlGRzZkTmtsSjZvQjBoclJwWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769596811),
('RZh4g0sKf2uBfMZsheNSEN8maLrThJKnQf8XdGJW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRkxoVElGdGdmelpvRkhBR2lTN3gxem93Q042YW9jb2RUeGpmTlpYbSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1769991265),
('yaioJQHYz6HBLWgbWT2Ys3P5QNksNYzrt928Lamr', NULL, '127.0.0.1', 'curl/8.13.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiYnk2TWZnZGFqamc2MDhzcm5NNkh3NWtZQ05lQXNsYjFuN2Q2bTVJciI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1769596912);

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `name`, `slug`, `category`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Carpenter', 'carpenter', 'Construction', 'Working with wood to build and repair structures.', '2026-01-28 09:52:59', '2026-01-28 10:02:53'),
(2, 'Plumber', 'plumber', 'Maintenance', 'Installing and repairing pipes and plumbing systems.', '2026-01-28 09:53:00', '2026-01-28 10:02:53'),
(3, 'Electrician', 'electrician', 'Maintenance', 'Installing and maintaining electrical systems.', '2026-01-28 09:53:00', '2026-01-28 10:02:53'),
(4, 'Tailor', 'tailor', 'Fashion', 'Designing, making, and altering clothes.', '2026-01-28 09:53:00', '2026-01-28 10:02:53'),
(5, 'Painter', 'painter', 'Renovation', 'Painting buildings and structures.', '2026-01-28 09:53:00', '2026-01-28 10:02:53'),
(6, 'Mechanic', 'mechanic', 'Automotive', 'Repairing and maintaining machinery and vehicles.', '2026-01-28 09:53:00', '2026-01-28 10:02:53'),
(7, 'Mason', 'mason', 'Construction', 'Building structures from individual units like stone or brick.', '2026-01-28 09:53:00', '2026-01-28 10:02:53'),
(8, 'Welder', 'welder', 'Construction', 'Joining metal parts using high heat.', '2026-01-28 09:53:00', '2026-01-28 10:02:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `role` enum('admin','artisan','customer') NOT NULL DEFAULT 'customer',
  `status` enum('active','inactive','pending') NOT NULL DEFAULT 'active',
  `profile_image` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `first_name`, `last_name`, `email`, `email_verified_at`, `password`, `phone`, `role`, `status`, `profile_image`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'FELIX FUNMIBI ADEWALE', NULL, NULL, 'afunmibi@gmail.com', NULL, '$2y$12$nocpoDox11ZTjgx76a4RM.1mAvFvwoC0r9z2yt65vYnoNfuFs9Wh6', '+2348062328638', 'artisan', 'active', NULL, NULL, '2026-01-27 14:42:31', '2026-01-27 14:42:31'),
(2, 'Adewale Opeyemi', NULL, NULL, 'fotyem@gmail.com', NULL, '$2y$12$0x5Ken8gHNDeoI8s794nFOU09oe/A6RCvtAy078fB8EW7gZv4vl3q', '+2348132686523', 'customer', 'active', NULL, NULL, '2026-01-27 19:15:29', '2026-01-27 19:15:29'),
(3, 'Admin User', NULL, NULL, 'admin@artisan.com', NULL, '$2y$12$YEK9fwPhZohvCpapo.kxd.hY1omrEQdYFX3cyIfrBQtSg9Hmt8uw6', '+1234567890', 'admin', 'active', NULL, NULL, '2026-01-27 19:49:24', '2026-01-27 19:49:24'),
(4, 'Super Admin', NULL, NULL, 'admin@artisan.ng', NULL, '$2y$12$HUH3rbLau0Cmr1YRxP030OyVRiHRoLn03lnP/i8aRqiVXlJYcMdQ6', '+2348000000001', 'admin', 'active', NULL, NULL, '2026-01-28 09:53:00', '2026-01-28 09:53:00'),
(5, 'Artisan User 1', NULL, NULL, 'artisan1@example.com', NULL, '$2y$12$tn4dNA3e9Y1nq/Sef8xLxupQrpIl8zLre9c/890Z2dCVQZjwhAmOS', '+2348000000101', 'artisan', 'active', NULL, NULL, '2026-01-28 09:53:00', '2026-01-28 09:53:00'),
(6, 'Artisan User 2', NULL, NULL, 'artisan2@example.com', NULL, '$2y$12$3x/6PEkbt0v5gVJmmbFkceyuMhUROPu.1dXD0JOw8LPYckw/OULOa', '+2348000000102', 'artisan', 'active', NULL, NULL, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(7, 'Artisan User 3', NULL, NULL, 'artisan3@example.com', NULL, '$2y$12$qeI4DwgJegpIGLZDapHFf.TXDPbMskhadCmdoB0osPVBwpor9NxQ.', '+2348000000103', 'artisan', 'active', NULL, NULL, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(8, 'Artisan User 4', NULL, NULL, 'artisan4@example.com', NULL, '$2y$12$jYiPjfmbq2ylzn3asMHYaeXwOVlVb88A66bGf4sZYbI3l0pAB7zc2', '+2348000000104', 'artisan', 'active', NULL, NULL, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(9, 'Artisan User 5', NULL, NULL, 'artisan5@example.com', NULL, '$2y$12$8Jz9YdcMvlADGxRaLkL6WOYMTy.4z9RpeAZrc2nCw6m0NmeFhoVlC', '+2348000000105', 'artisan', 'active', NULL, NULL, '2026-01-28 09:53:01', '2026-01-28 09:53:01'),
(10, 'Customer User 1', NULL, NULL, 'customer1@example.com', NULL, '$2y$12$wMHd2ETt0FLB9KUR8dKizOC51G4e/AdcituyQUUg9nrimHEdTLcEC', '+2348000000201', 'customer', 'active', NULL, NULL, '2026-01-28 09:53:02', '2026-01-28 09:53:02'),
(11, 'Customer User 2', NULL, NULL, 'customer2@example.com', NULL, '$2y$12$.lW6U//Di3jbvjlY5A.ye.H9w06BTNMqBLEXOxYMWg2tUS5TVE8AO', '+2348000000202', 'customer', 'active', NULL, NULL, '2026-01-28 09:53:02', '2026-01-28 09:53:02'),
(12, 'Customer User 3', NULL, NULL, 'customer3@example.com', NULL, '$2y$12$7AyfV1L3yj4/MThyE742Lei6vRkJcAvDN3BnTenfg/5Xxh.E8c79.', '+2348000000203', 'customer', 'active', NULL, NULL, '2026-01-28 09:53:02', '2026-01-28 09:53:02'),
(13, 'Customer User 4', NULL, NULL, 'customer4@example.com', NULL, '$2y$12$qJrfWJrH3VnDvTWFlVSt3OMJyB1xEC9TJ2TSKRckGFYWDpX1lOjsO', '+2348000000204', 'customer', 'active', NULL, NULL, '2026-01-28 09:53:03', '2026-01-28 09:53:03'),
(14, 'Customer User 5', NULL, NULL, 'customer5@example.com', NULL, '$2y$12$lUcJPsIB/z5LtEihZL5jIusYRMOQBZLHzRIenonfc101Iq508cjXa', '+2348000000205', 'customer', 'active', NULL, NULL, '2026-01-28 09:53:03', '2026-01-28 09:53:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artisans`
--
ALTER TABLE `artisans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `artisans_user_id_status_index` (`user_id`,`status`),
  ADD KEY `artisans_location_index` (`location`);

--
-- Indexes for table `artisan_skills`
--
ALTER TABLE `artisan_skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `artisan_skills_artisan_id_skill_id_unique` (`artisan_id`,`skill_id`),
  ADD KEY `artisan_skills_artisan_id_is_active_index` (`artisan_id`,`is_active`),
  ADD KEY `artisan_skills_skill_id_index` (`skill_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_skill_id_foreign` (`skill_id`),
  ADD KEY `bookings_customer_id_status_index` (`customer_id`,`status`),
  ADD KEY `bookings_artisan_id_status_index` (`artisan_id`,`status`),
  ADD KEY `bookings_booking_date_index` (`booking_date`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reviews_booking_id_unique` (`booking_id`),
  ADD KEY `reviews_customer_id_foreign` (`customer_id`),
  ADD KEY `reviews_artisan_id_rating_index` (`artisan_id`,`rating`),
  ADD KEY `reviews_is_approved_index` (`is_approved`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `skills_name_unique` (`name`),
  ADD KEY `skills_category_index` (`category`);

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
-- AUTO_INCREMENT for table `artisans`
--
ALTER TABLE `artisans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `artisan_skills`
--
ALTER TABLE `artisan_skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `artisans`
--
ALTER TABLE `artisans`
  ADD CONSTRAINT `artisans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `artisan_skills`
--
ALTER TABLE `artisan_skills`
  ADD CONSTRAINT `artisan_skills_artisan_id_foreign` FOREIGN KEY (`artisan_id`) REFERENCES `artisans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `artisan_skills_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_artisan_id_foreign` FOREIGN KEY (`artisan_id`) REFERENCES `artisans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_artisan_id_foreign` FOREIGN KEY (`artisan_id`) REFERENCES `artisans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
