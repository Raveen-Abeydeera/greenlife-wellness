-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 10, 2025 at 12:55 PM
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
-- Database: `greenlife_wellness`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `target_audience` enum('all','clients','therapists','admins') NOT NULL DEFAULT 'all'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `therapist_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `status` enum('scheduled','completed','cancelled') DEFAULT 'scheduled',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reminder_sent` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `client_id`, `therapist_id`, `service_id`, `date`, `status`, `notes`, `created_at`, `reminder_sent`) VALUES
(2, 6, 3, 3, '2025-08-27 04:26:00', 'cancelled', NULL, '2025-08-16 18:52:34', 0),
(3, 6, 3, 2, '2025-09-10 07:57:00', 'cancelled', NULL, '2025-08-21 13:25:25', 0),
(4, 6, 3, 4, '2025-08-31 10:15:00', 'cancelled', 'yoooo', '2025-08-21 13:42:44', 0),
(5, 6, 3, 4, '2025-08-26 19:14:00', 'cancelled', '', '2025-08-21 13:44:17', 0),
(6, 8, 2, 2, '2025-08-31 13:00:00', 'cancelled', 'hi ', '2025-08-22 07:03:50', 0),
(7, 6, 3, 4, '2025-08-26 00:47:00', 'cancelled', '', '2025-08-23 04:17:29', 0),
(8, 6, 3, 3, '2025-08-31 08:00:00', 'cancelled', '', '2025-08-26 12:25:50', 0),
(9, 8, 2, 4, '2025-08-31 06:00:00', 'cancelled', 'test 1', '2025-08-28 10:02:12', 0),
(10, 6, 3, 2, '2025-08-31 05:26:00', 'cancelled', 'adoo', '2025-08-30 05:56:51', 0),
(11, 6, 2, 3, '2025-09-30 10:00:00', 'cancelled', '', '2025-09-03 12:22:46', 0),
(29, 6, 3, 1, '2025-09-29 10:11:00', 'cancelled', NULL, '2025-09-09 03:40:39', 0),
(30, 6, 3, 1, '2025-09-29 10:11:00', 'cancelled', NULL, '2025-09-09 03:40:39', 0),
(31, 6, 3, 1, '2025-09-29 10:11:00', 'cancelled', NULL, '2025-09-09 03:40:40', 0),
(32, 8, 3, 2, '2025-09-30 09:11:00', 'cancelled', NULL, '2025-09-09 03:41:33', 0),
(33, 8, 3, 2, '2025-09-30 09:11:00', 'cancelled', NULL, '2025-09-09 03:41:34', 0),
(34, 8, 3, 2, '2025-09-30 09:11:00', 'cancelled', NULL, '2025-09-09 03:41:34', 0),
(35, 8, 3, 2, '2025-09-30 09:11:00', 'cancelled', NULL, '2025-09-09 03:41:34', 0),
(36, 8, 3, 2, '2025-09-30 09:11:00', 'cancelled', NULL, '2025-09-09 03:41:34', 0),
(37, 8, 3, 2, '2025-09-30 09:11:00', 'cancelled', NULL, '2025-09-09 03:41:35', 0),
(38, 8, 3, 2, '2025-09-30 09:11:00', 'cancelled', NULL, '2025-09-09 03:41:35', 0),
(39, 8, 3, 2, '2025-09-30 09:11:00', 'cancelled', NULL, '2025-09-09 03:41:35', 0),
(46, 6, 3, 4, '2025-09-25 09:11:00', 'cancelled', NULL, '2025-09-09 03:42:13', 0),
(47, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:35', 0),
(48, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:35', 0),
(50, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:36', 0),
(51, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:37', 0),
(52, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:37', 0),
(53, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:37', 0),
(54, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:37', 0),
(55, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:37', 0),
(56, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:37', 0),
(57, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:38', 0),
(58, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:38', 0),
(59, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:38', 0),
(60, 6, 9, 4, '2025-09-25 09:12:00', 'cancelled', NULL, '2025-09-09 03:42:38', 0);

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(1, 7, 'update_settings', 'Updated setting: dashboard_widgets', '::1', '2025-09-04 13:12:29'),
(2, 7, 'update_settings', 'Updated setting: system_settings', '::1', '2025-09-04 13:13:02'),
(3, 7, 'update_settings', 'Updated setting: system_settings', '::1', '2025-09-04 13:13:29'),
(4, 7, 'update_settings', 'Updated setting: theme_settings', '::1', '2025-09-04 13:13:39'),
(5, 7, 'update_settings', 'Updated setting: theme_settings', '::1', '2025-09-04 13:13:44'),
(6, 7, 'update_settings', 'Updated setting: theme_settings', '::1', '2025-09-04 13:13:57'),
(7, 7, 'update_settings', 'Updated setting: theme_settings', '::1', '2025-09-04 13:14:07'),
(8, 7, 'update_settings', 'Updated setting: theme_settings', '::1', '2025-09-04 13:14:10'),
(9, 7, 'update_settings', 'Updated setting: theme_settings', '::1', '2025-09-04 13:14:14'),
(10, 7, 'update_settings', 'Updated setting: theme_settings', '::1', '2025-09-04 13:14:21'),
(11, 7, 'create_admin', 'Created admin: rmanager@greenlife.com', '::1', '2025-09-08 13:07:06'),
(12, 7, 'update_settings', 'Updated setting: theme_settings', '::1', '2025-09-09 05:45:13');

-- --------------------------------------------------------

--
-- Table structure for table `challenges`
--

CREATE TABLE `challenges` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `reward_points` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `challenges`
--

INSERT INTO `challenges` (`id`, `name`, `description`, `reward_points`, `created_at`) VALUES
(1, 'Test 1', 'test 1', 10, '2025-09-09 03:43:40'),
(2, 'Test 1', 'test 1', 10, '2025-09-09 03:43:41'),
(3, 'Test 1', 'test 1', 10, '2025-09-09 03:43:42'),
(4, 'Test 1', 'test 1', 10, '2025-09-09 03:43:42'),
(5, 'Test 1', 'test 1', 10, '2025-09-09 03:43:42'),
(6, 'Test 1', 'test 1', 10, '2025-09-09 03:43:42'),
(7, 'Test 1', 'test 1', 10, '2025-09-09 03:43:42'),
(8, 'Test 1', 'test 1', 10, '2025-09-09 03:43:42');

-- --------------------------------------------------------

--
-- Table structure for table `challenge_participants`
--

CREATE TABLE `challenge_participants` (
  `id` int(11) NOT NULL,
  `challenge_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `progress` int(11) DEFAULT 0,
  `completed` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `challenge_participations`
--

CREATE TABLE `challenge_participations` (
  `id` int(11) NOT NULL,
  `challenge_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `progress` int(11) DEFAULT 0,
  `completed` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `medical_condition` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `user_id`, `full_name`, `email`, `phone`, `address`, `date_of_birth`, `gender`, `medical_condition`, `created_at`, `updated_at`, `password_hash`, `first_name`, `last_name`) VALUES
(6, 6, 'Raveen Abeydheera', 'sandinu15@gmail.com', '0713958938', NULL, NULL, NULL, NULL, '2025-08-17 00:07:24', '2025-08-23 10:00:37', '$2y$10$cE7N/jUgOBBeUAMEX7MXqebbr5ScHLUPCDwlk2b3wCDtz.ZNrX88i', 'Raveen', 'Abeydheera'),
(8, 8, 'pawani dahamsa', 'rsstudent.115@gmail.com', '0724958938', 'No 40, Pirivena Road, Ratmalana', NULL, 'female', 'test one', '2025-08-22 12:18:28', '2025-08-27 18:00:12', '$2y$10$XK7unvu.jnVLPd1oilq6se14YuaAfel1cnQA/smX.6hQhPo.0iMF2', 'pawani', 'dahamsa');

-- --------------------------------------------------------

--
-- Table structure for table `clients_view_backup`
--

CREATE TABLE `clients_view_backup` (
  `client_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `health_goals` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients_view_backup`
--

INSERT INTO `clients_view_backup` (`client_id`, `user_id`, `fullname`, `email`, `phone`, `address`, `date_of_birth`, `gender`, `health_goals`, `created_at`, `updated_at`) VALUES
(6, 6, 'Raveen Abeydheera', 'sandinu15@gmail.com', '0713958938', NULL, NULL, NULL, NULL, '2025-08-16 18:37:24', '2025-08-23 04:30:37'),
(8, 8, 'pawani dahamsa', 'rsstudent.115@gmail.com', '0724958938', 'No 40, Pirivena Road, Ratmalana', NULL, 'female', 'test one', '2025-08-22 06:48:28', '2025-08-27 12:30:12');

-- --------------------------------------------------------

--
-- Table structure for table `client_metrics`
--

CREATE TABLE `client_metrics` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `metric_type` varchar(50) DEFAULT NULL,
  `value` decimal(10,2) DEFAULT NULL,
  `recorded_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','in_progress','resolved') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `resolved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `name`, `email`, `message`, `status`, `created_at`, `resolved_at`) VALUES
(1, 'John Doe', 'john@example.com', 'I would like to know more about your detox program', 'new', '2025-08-13 09:00:32', NULL),
(2, 'Raveen Abeydheera', 'sandinu15@gmail.com', 'hii', 'new', '2025-08-16 18:54:17', NULL),
(5, 'Raveen Abeydheera', 'sandinu15@gmail.com', 'test 1', 'new', '2025-08-20 14:04:58', NULL),
(6, 'Raveen Abeydheera', 'sandinu15@gmail.com', 'hii', 'new', '2025-08-22 07:31:13', NULL),
(7, 'Raveen Abeydheera', 'sandinu15@gmail.com', 'addooo', 'new', '2025-08-23 04:29:08', NULL),
(8, 'raveen', 'sandinu15@gmail.com', 'test 12', 'new', '2025-08-25 12:31:30', NULL),
(9, 'Raveen Abeydheera', 'sandinu15@gmail.com', 'hi', 'new', '2025-09-01 09:21:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `appointment_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `reset_code` varchar(4) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `email`, `reset_code`, `expires_at`, `created_at`) VALUES
(24, 6, 'sandinu15@gmail.com', '7229', '2025-09-06 06:45:22', '2025-09-06 03:45:22');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `duration_weeks` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `program_enrollments`
--

CREATE TABLE `program_enrollments` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `progress` int(11) DEFAULT 0,
  `completed` tinyint(4) DEFAULT 0,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration_minutes` int(11) DEFAULT 60,
  `duration` int(11) DEFAULT NULL COMMENT 'in minutes',
  `category` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `duration_minutes`, `duration`, `category`, `is_active`) VALUES
(1, 'Ayurvedic Therapy', 'Traditional healing for mind and body', 5000.00, 60, NULL, NULL, 1),
(2, 'Yoga & Meditation', 'Guided sessions for balance and peace', 3000.00, 60, NULL, NULL, 1),
(3, 'Nutrition & Diet', 'Personalized plans for a healthier you', 4000.00, 45, NULL, NULL, 1),
(4, 'Physiotherapy', 'Restore movement and function', 4500.00, 60, NULL, NULL, 1),
(5, 'Massage Therapy', 'Relieve stress with expert massage', 3500.00, 45, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `session_notes`
--

CREATE TABLE `session_notes` (
  `id` int(11) NOT NULL,
  `therapist_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `therapists`
--

CREATE TABLE `therapists` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `bio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `therapists`
--

INSERT INTO `therapists` (`id`, `user_id`, `specialization`, `bio`) VALUES
(1, 2, 'Ayurvedic Therapy', 'Expert in traditional healing with 10 years of experience.'),
(2, 3, 'Yoga & Meditation', 'Certified yoga instructor with a focus on mindfulness.'),
(3, 2, 'Ayurvedic Therapy', 'Expert in traditional healing with 10 years of experience.'),
(4, 3, 'Yoga & Meditation', 'Certified yoga instructor with a focus on mindfulness.'),
(5, 9, 'General Wellness', 'Experienced wellness therapist'),
(6, 14, 'General Therapy', 'Certified therapist');

-- --------------------------------------------------------

--
-- Table structure for table `therapist_availability`
--

CREATE TABLE `therapist_availability` (
  `id` int(11) NOT NULL,
  `therapist_id` int(11) NOT NULL,
  `day_of_week` tinyint(4) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `therapist_availability`
--

INSERT INTO `therapist_availability` (`id`, `therapist_id`, `day_of_week`, `start_time`, `end_time`, `created_at`) VALUES
(1, 9, 0, '10:00:00', '14:00:00', '2025-09-02 07:11:00');

-- --------------------------------------------------------

--
-- Table structure for table `therapist_notes`
--

CREATE TABLE `therapist_notes` (
  `id` int(11) NOT NULL,
  `therapist_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `note` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `therapist_schedules`
--

CREATE TABLE `therapist_schedules` (
  `id` int(11) NOT NULL,
  `therapist_id` int(11) NOT NULL,
  `day_of_week` tinyint(4) NOT NULL COMMENT '0=Sunday, 1=Monday, etc.',
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `therapist_schedules`
--

INSERT INTO `therapist_schedules` (`id`, `therapist_id`, `day_of_week`, `start_time`, `end_time`) VALUES
(1, 2, 1, '09:00:00', '17:00:00'),
(2, 2, 2, '09:00:00', '17:00:00'),
(3, 2, 4, '09:00:00', '17:00:00'),
(4, 3, 3, '10:00:00', '18:00:00'),
(5, 3, 5, '10:00:00', '18:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('client','therapist','admin') NOT NULL DEFAULT 'client',
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `address` text DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `health_conditions` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `role`, `phone`, `created_at`, `address`, `date_of_birth`, `gender`, `health_conditions`, `updated_at`) VALUES
(2, 'Dr. Silva', 'dr.silva@greenlife.com', '$2y$12$E9P3z9RW9B7WU5X5X5X5Xe5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X', 'therapist', NULL, '2025-08-13 09:00:31', NULL, NULL, NULL, NULL, '2025-08-13 10:16:08'),
(3, 'Dr. Perera', 'dr.perera@greenlife.com', '$2y$12$E9P3z9RW9B7WU5X5X5X5Xe5X5X5X5X5X5X5X5X5X5X5X5X5X5X5X', 'therapist', NULL, '2025-08-13 09:00:31', NULL, NULL, NULL, NULL, '2025-08-13 10:16:08'),
(6, 'Raveen Abeydheera', 'sandinu15@gmail.com', '$2y$10$cE7N/jUgOBBeUAMEX7MXqebbr5ScHLUPCDwlk2b3wCDtz.ZNrX88i', 'client', '0713958938', '2025-08-16 18:37:24', NULL, NULL, NULL, NULL, '2025-08-23 04:30:37'),
(7, 'Raveen Abeydheera', 'raveen@greenlife.com', '$2y$10$I95YaMKUBrPC3LmJeiayaumY6dlyIGt9H.ElmqETwPQe.XZ29A4VG', 'admin', NULL, '2025-08-20 14:18:55', NULL, NULL, NULL, NULL, '2025-08-20 14:18:55'),
(8, 'pawani dahamsa', 'rsstudent.115@gmail.com', '$2y$10$XK7unvu.jnVLPd1oilq6se14YuaAfel1cnQA/smX.6hQhPo.0iMF2', 'client', '0724958938', '2025-08-22 06:48:28', 'No 40, Pirivena Road, Ratmalana', NULL, 'female', 'test one', '2025-08-27 12:30:12'),
(9, 'nathan akila', 'nathan@greenlife.com', '$2y$10$L0zn/cbQITgT2EDUNIQuk.dRGAgqsjimUIcJEl4Z92hTVFQssYgkm', 'therapist', NULL, '2025-08-22 06:49:20', NULL, NULL, NULL, NULL, '2025-08-22 06:49:20'),
(10, 'Site Admin', 'admin@example.com', '$2y$10$L3H5b0nZrWg2zYbQp5T7Iu8Uj7lH7KXwV0c0k0rYp2Uug2o4mEJp6', 'admin', NULL, '2025-08-22 10:33:40', NULL, NULL, NULL, NULL, '2025-08-22 10:33:40'),
(11, 'Site Admin', 'admin@greenlife.com', '$2y$10$sMlge1Vk.rxLIi6d2/azIOWRbdc1y9swKxeG7L3gK9Qczr1oFSTiS', 'admin', NULL, '2025-09-01 13:52:48', NULL, NULL, NULL, NULL, '2025-09-01 13:52:48'),
(14, 'Test Therapist', 'therapist1@greenlife.com', '$2y$10$RpxqzQGgmR64QtV0ZkXvQOApXbqIra1kqtFQ1P4b9oEkhcMNGa9Ze', 'therapist', NULL, '2025-09-01 14:06:57', NULL, NULL, NULL, NULL, '2025-09-01 14:06:57'),
(15, 'Raveen_Manager', 'rmanager@greenlife.com', '$2y$10$ArlPGXCQJCmdgALS9xUeK.1MZEY1xbpOmgP7/mywBNwceldRryPAq', 'admin', NULL, '2025-09-08 13:07:06', NULL, NULL, NULL, NULL, '2025-09-08 13:07:06');

-- --------------------------------------------------------

--
-- Table structure for table `wellness_programs`
--

CREATE TABLE `wellness_programs` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `duration_weeks` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wellness_programs`
--

INSERT INTO `wellness_programs` (`id`, `name`, `description`, `duration_weeks`, `price`, `image_path`) VALUES
(1, '30-Day Detox & Rejuvenation', 'Comprehensive program to cleanse your body of toxins', 4, 150000.00, 'images/detox.jpg'),
(2, 'Mindfulness Program', 'Stress reduction through yoga and meditation', 4, 12000.00, 'images/mindfulness.jpg'),
(3, 'Nutrition Program', 'Personalized diet plans for sustainable wellness', 6, 18000.00, 'images/nutrition.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_ibfk_1` (`client_id`),
  ADD KEY `appointments_ibfk_2` (`therapist_id`),
  ADD KEY `appointments_ibfk_3` (`service_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `idx_audit_user_created` (`user_id`,`created_at`);

--
-- Indexes for table `challenges`
--
ALTER TABLE `challenges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `challenge_participants`
--
ALTER TABLE `challenge_participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `challenge_id` (`challenge_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `challenge_participations`
--
ALTER TABLE `challenge_participations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `challenge_id` (`challenge_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`),
  ADD UNIQUE KEY `uq_clients_email` (`email`),
  ADD KEY `idx_clients_user_id` (`user_id`);

--
-- Indexes for table `client_metrics`
--
ALTER TABLE `client_metrics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_ibfk_1` (`sender_id`),
  ADD KEY `messages_ibfk_2` (`receiver_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_ibfk_1` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_enrollments`
--
ALTER TABLE `program_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `program_id` (`program_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `session_notes`
--
ALTER TABLE `session_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `therapist_id` (`therapist_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `therapists`
--
ALTER TABLE `therapists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `therapists_ibfk_1` (`user_id`);

--
-- Indexes for table `therapist_availability`
--
ALTER TABLE `therapist_availability`
  ADD PRIMARY KEY (`id`),
  ADD KEY `therapist_id` (`therapist_id`);

--
-- Indexes for table `therapist_notes`
--
ALTER TABLE `therapist_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `therapist_id` (`therapist_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `therapist_schedules`
--
ALTER TABLE `therapist_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `therapist_schedules_ibfk_1` (`therapist_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wellness_programs`
--
ALTER TABLE `wellness_programs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `challenges`
--
ALTER TABLE `challenges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `challenge_participants`
--
ALTER TABLE `challenge_participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `challenge_participations`
--
ALTER TABLE `challenge_participations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_metrics`
--
ALTER TABLE `client_metrics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `program_enrollments`
--
ALTER TABLE `program_enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `session_notes`
--
ALTER TABLE `session_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `therapists`
--
ALTER TABLE `therapists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `therapist_availability`
--
ALTER TABLE `therapist_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `therapist_notes`
--
ALTER TABLE `therapist_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `therapist_schedules`
--
ALTER TABLE `therapist_schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `wellness_programs`
--
ALTER TABLE `wellness_programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`therapist_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `challenge_participants`
--
ALTER TABLE `challenge_participants`
  ADD CONSTRAINT `challenge_participants_ibfk_1` FOREIGN KEY (`challenge_id`) REFERENCES `challenges` (`id`),
  ADD CONSTRAINT `challenge_participants_ibfk_2` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `challenge_participations`
--
ALTER TABLE `challenge_participations`
  ADD CONSTRAINT `challenge_participations_ibfk_1` FOREIGN KEY (`challenge_id`) REFERENCES `challenges` (`id`),
  ADD CONSTRAINT `challenge_participations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `client_metrics`
--
ALTER TABLE `client_metrics`
  ADD CONSTRAINT `client_metrics_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `program_enrollments`
--
ALTER TABLE `program_enrollments`
  ADD CONSTRAINT `program_enrollments_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `program_enrollments_ibfk_2` FOREIGN KEY (`program_id`) REFERENCES `wellness_programs` (`id`);

--
-- Constraints for table `session_notes`
--
ALTER TABLE `session_notes`
  ADD CONSTRAINT `session_notes_ibfk_1` FOREIGN KEY (`therapist_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `session_notes_ibfk_2` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `therapists`
--
ALTER TABLE `therapists`
  ADD CONSTRAINT `therapists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `therapist_availability`
--
ALTER TABLE `therapist_availability`
  ADD CONSTRAINT `therapist_availability_ibfk_1` FOREIGN KEY (`therapist_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `therapist_notes`
--
ALTER TABLE `therapist_notes`
  ADD CONSTRAINT `therapist_notes_ibfk_1` FOREIGN KEY (`therapist_id`) REFERENCES `therapists` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `therapist_notes_ibfk_2` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `therapist_schedules`
--
ALTER TABLE `therapist_schedules`
  ADD CONSTRAINT `therapist_schedules_ibfk_1` FOREIGN KEY (`therapist_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
