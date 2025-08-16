-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 15, 2025 at 03:22 AM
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
-- Database: `anonymousapp`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'husein', '$2y$10$sxqBQr7z8JpePmweKe4oy.r9ZDkzh0LzTTzH/cMMcq3Yo7V05AkMG', '2025-01-27 10:31:40'),
(3, 'munira', '$2y$10$sxqBQr7z8JpePmweKe4oy.r9ZDkzh0LzTTzH/cMMcq3Yo7V05AkMG', '2025-05-17 07:29:07');

-- --------------------------------------------------------

--
-- Table structure for table `case_actions`
--

CREATE TABLE `case_actions` (
  `id` int(11) NOT NULL,
  `emergency_case_id` int(11) NOT NULL,
  `moderator_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `case_actions`
--

INSERT INTO `case_actions` (`id`, `emergency_case_id`, `moderator_id`, `comment`, `created_at`) VALUES
(1, 1, 2, 'This case has been acknowledged, and authorities are being notified.', '2025-01-27 10:31:40'),
(2, 2, 1, 'The accident is being reported to emergency responders for quick action.', '2025-01-27 10:31:40'),
(3, 3, 3, 'Fire department has been alerted and is on their way to the scene.', '2025-01-27 10:31:40');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `counselingsessions`
--

CREATE TABLE `counselingsessions` (
  `session_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `moderator_id` int(11) DEFAULT NULL,
  `status` enum('pending','active','closed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `request_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `counselingsessions`
--

INSERT INTO `counselingsessions` (`session_id`, `user_id`, `moderator_id`, `status`, `created_at`, `updated_at`, `request_id`) VALUES
(1, 4, 2, 'active', '2025-03-20 18:39:01', '2025-03-20 20:16:20', NULL),
(2, 12, 1, 'active', '2025-06-28 18:55:04', '2025-06-30 04:57:10', NULL),
(3, 11, 1, 'active', '2025-04-04 19:31:30', '2025-06-30 10:36:01', NULL),
(5, 13, 2, 'active', '2025-05-05 11:28:25', '2025-06-14 07:01:24', NULL),
(18, 13, 3, 'active', '2025-06-12 17:04:34', '2025-06-12 18:10:28', NULL),
(19, 13, 4, 'active', '2025-06-12 17:24:29', '2025-06-14 07:01:30', NULL),
(20, 17, 2, 'active', '2025-06-14 07:00:32', '2025-06-14 07:00:32', NULL),
(21, 17, 17, 'active', '2025-06-14 07:03:20', '2025-06-14 07:03:20', NULL),
(22, 18, 17, 'active', '2025-06-14 20:53:12', '2025-06-30 05:34:52', NULL),
(23, 18, 12, 'active', '2025-06-30 03:56:31', '2025-06-30 03:56:31', NULL),
(24, 21, 2, 'active', '2025-07-21 14:29:54', '2025-07-21 14:29:54', NULL),
(25, 20, 13, 'active', '2025-08-14 20:58:00', '2025-08-15 01:09:23', 9),
(26, 20, 13, 'active', '2025-08-14 23:14:25', '2025-08-14 23:14:25', 10),
(27, 20, 13, 'active', '2025-08-14 23:36:24', '2025-08-14 23:36:24', 10);

-- --------------------------------------------------------

--
-- Table structure for table `emergency_cases`
--

CREATE TABLE `emergency_cases` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `location_details` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_cases`
--

INSERT INTO `emergency_cases` (`id`, `user_id`, `title`, `description`, `image_url`, `location_details`, `created_at`) VALUES
(1, 1, 'Urgent: Lost child', 'A child was reported missing near the park.', 'http://example.com/image1.jpg', 'Central Park, NYC', '2025-01-27 10:31:40'),
(2, 2, 'Car accident', 'A car accident has occurred on the highway. Immediate medical help needed.', 'http://example.com/image2.jpg', 'I-90, Boston', '2025-01-27 10:31:40'),
(3, 3, 'guri baa nagu gubtay', 'There is a fire in a residential building, emergency services required.', '', '123 Main St, Chicago', '2025-01-27 10:31:40');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message_text` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image_url` varchar(255) DEFAULT NULL,
  `audio_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `session_id`, `sender_id`, `message_text`, `sent_at`, `image_url`, `audio_url`) VALUES
(69, 22, 18, 'hi', '2025-06-14 20:53:22', NULL, NULL),
(70, 22, 17, 'hi2', '2025-06-14 20:53:31', NULL, NULL),
(71, 22, 18, '', '2025-06-30 03:51:18', 'uploads/686209b6dcaea_1751255478.jpg', NULL),
(72, 22, 18, 'hi hussein', '2025-06-30 05:34:52', NULL, NULL),
(73, 3, 1, '', '2025-06-30 10:36:01', 'uploads/6862688ecf478_1751279758.png', NULL),
(74, 25, 13, '', '2025-08-14 21:08:31', 'uploads/689e504c5bda9_1755205708.png', NULL),
(75, 25, 13, '', '2025-08-14 21:39:38', NULL, 'uploads/689e5795b403d_1755207573.webm'),
(76, 25, 13, 'hi', '2025-08-15 01:09:23', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `moderatorprofiles`
--

CREATE TABLE `moderatorprofiles` (
  `profile_id` int(11) NOT NULL,
  `moderator_id` int(11) NOT NULL,
  `education_level` varchar(100) NOT NULL,
  `bio` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `moderatorprofiles`
--

INSERT INTO `moderatorprofiles` (`profile_id`, `moderator_id`, `education_level`, `bio`, `price`, `created_at`, `updated_at`) VALUES
(1, 13, 'Bachelor\'s Degree', 'iam hussein soo dhawaada', 0.01, '2025-08-11 08:45:38', '2025-08-15 00:43:50');

-- --------------------------------------------------------

--
-- Table structure for table `moderatorschedules`
--

CREATE TABLE `moderatorschedules` (
  `schedule_id` int(11) NOT NULL,
  `moderator_id` int(11) NOT NULL,
  `day_of_week` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `moderatorschedules`
--

INSERT INTO `moderatorschedules` (`schedule_id`, `moderator_id`, `day_of_week`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 13, 'Thursday', '13:57:00', '18:57:00', 1, '2025-08-11 08:57:29', '2025-08-14 23:01:40'),
(2, 13, 'Friday', '02:06:00', '04:06:00', 1, '2025-08-14 23:07:03', '2025-08-14 23:07:03'),
(3, 13, 'Saturday', '02:07:00', '06:07:00', 1, '2025-08-14 23:08:00', '2025-08-14 23:08:00'),
(4, 13, 'Wednesday', '14:11:00', '17:25:00', 1, '2025-08-14 23:12:32', '2025-08-14 23:12:32');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `notification_type` enum('payment_success','payment_failed','new_request','request_scheduled','request_completed','session_created','general') DEFAULT 'general',
  `related_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `message`, `is_read`, `notification_type`, `related_id`, `created_at`) VALUES
(1, 20, 'Your counseling request \'hello\' has been scheduled by wiilk88. A counseling session has been created.', 1, 'request_scheduled', 25, '2025-08-14 20:58:00'),
(2, 20, 'Your counseling request \'hi\' has been scheduled by wiilk88. A counseling session has been created.', 0, 'request_scheduled', 26, '2025-08-14 23:14:25'),
(3, 20, 'Your counseling request \'hi\' has been scheduled by wiilk88. A counseling session has been created.', 0, 'request_scheduled', 27, '2025-08-14 23:36:25'),
(4, 20, 'Payment successful! Your counseling request \'waxaan u baahna warbixin dheeri ah oo ku saabsan\' has been submitted. Amount: $0.01', 0, 'payment_success', 12, '2025-08-15 00:45:20'),
(5, 13, 'New counseling request received: \'waxaan u baahna warbixin dheeri ah oo ku saabsan\' from user. Amount: $0.01', 0, 'new_request', 12, '2025-08-15 00:45:20');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `moderator_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_reference` varchar(255) NOT NULL,
  `payment_status` enum('pending','success','failed','cancelled') DEFAULT 'pending',
  `waafi_response_code` varchar(50) DEFAULT NULL,
  `waafi_response_message` text DEFAULT NULL,
  `mobile_number` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `request_id`, `user_id`, `moderator_id`, `amount`, `payment_reference`, `payment_status`, `waafi_response_code`, `waafi_response_message`, `mobile_number`, `created_at`, `updated_at`) VALUES
(1, 11, 20, 13, 0.01, 'REQ_689e415c748bd_1755201884', 'success', '2001', 'RCS_SUCCESS', '612995362', '2025-08-14 20:05:01', '2025-08-14 20:05:01'),
(2, 12, 20, 13, 0.01, 'REQ_689e8316390d4_1755218710', 'success', '2001', 'RCS_SUCCESS', '612995362', '2025-08-15 00:45:20', '2025-08-15 00:45:20');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `content` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `hashtags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`hashtags`)),
  `category` enum('MENTAL_HEALTH','GENDER_BASED_VIOLENCE','FGM_AND_REPRODUCTIVE_HEALTH','EARLY_MARRIAGE_AND_MOTHERHOOD','FAMILY_AND_PARENTING','SELF_CONFIDENCE_AND_EMPOWERMENT','SPIRITUAL_AND_COMMUNITY_SUPPORT','NO_CATEGORY') DEFAULT 'NO_CATEGORY',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `user_id`, `content`, `image_url`, `hashtags`, `category`, `created_at`, `updated_at`) VALUES
(1, 20, 'xogtaan waxaan soo geliyay 2022', NULL, '[\"example\",\"extra\"]', 'FGM_AND_REPRODUCTIVE_HEALTH', '2025-07-20 10:54:48', '2025-07-20 10:57:25'),
(2, 20, 'hi 23282', NULL, '[\"#uganda\"]', 'FGM_AND_REPRODUCTIVE_HEALTH', '2025-07-20 10:59:42', '2025-07-20 10:59:42');

-- --------------------------------------------------------

--
-- Table structure for table `prompts`
--

CREATE TABLE `prompts` (
  `prompt_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `content` text NOT NULL,
  `scheduled_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prompts`
--

INSERT INTO `prompts` (`prompt_id`, `admin_id`, `content`, `scheduled_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Reminder to users: Please stay respectful in the comments section.', '2025-01-28 09:00:00', '2025-01-27 10:31:40', '2025-01-27 10:31:40'),
(3, 1, 'waxaa jira update weyn oo socda isku diyaariya', '2025-01-16 08:59:00', '2025-01-29 08:55:18', '2025-01-29 08:55:18');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `report_type` enum('fake','harassment','spam','other') NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `request_id` int(11) NOT NULL,
  `moderator_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `meeting_type` enum('online','offline') DEFAULT 'online',
  `status` enum('pending','scheduled','completed') DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `payment_reference` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(20) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`request_id`, `moderator_id`, `user_id`, `title`, `description`, `meeting_type`, `status`, `payment_status`, `payment_reference`, `mobile_number`, `amount`, `created_at`, `updated_at`) VALUES
(9, 13, 20, 'hello', 'huseein', 'online', 'pending', 'paid', 'REQ_689e3d0374970_1755200771', '612995362', 0.01, '2025-08-14 19:46:21', '2025-08-14 23:28:05'),
(10, 13, 20, 'hi', 'hi', 'online', 'scheduled', 'paid', 'REQ_689e3d7d53e16_1755200893', '612995362', 0.01, '2025-08-14 19:48:27', '2025-08-14 23:36:24'),
(11, 13, 20, 'hi', 'hi', 'online', 'pending', 'paid', 'REQ_689e415c748bd_1755201884', '612995362', 0.01, '2025-08-14 20:05:01', '2025-08-14 20:05:01'),
(12, 13, 20, 'waxaan u baahna warbixin dheeri ah oo ku saabsan', 'cilad baa i qabsaaty', 'online', 'pending', 'paid', 'REQ_689e8316390d4_1755218710', '612995362', 0.01, '2025-08-15 00:45:20', '2025-08-15 00:45:20');

-- --------------------------------------------------------

--
-- Table structure for table `trustscorelog`
--

CREATE TABLE `trustscorelog` (
  `id` int(11) NOT NULL,
  `from_user_id` int(11) DEFAULT NULL,
  `to_user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trustscorelog`
--

INSERT INTO `trustscorelog` (`id`, `from_user_id`, `to_user_id`, `created_at`) VALUES
(1, 1, 4, '2025-01-30 11:39:57'),
(2, 7, 1, '2025-03-22 17:13:51'),
(3, 11, 7, '2025-04-04 20:13:40'),
(4, 12, 1, '2025-04-30 18:59:58'),
(5, 13, 9, '2025-05-05 11:35:19'),
(6, 12, 2, '2025-05-18 13:57:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` int(11) DEFAULT NULL CHECK (`avatar` between 1 and 10),
  `trust_score` int(11) DEFAULT NULL CHECK (`trust_score` between 0 and 100),
  `user_type` enum('user','moderator') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `category` enum('MENTAL_HEALTH','GENDER_BASED_VIOLENCE','FGM_AND_REPRODUCTIVE_HEALTH','EARLY_MARRIAGE_AND_MOTHERHOOD','FAMILY_AND_PARENTING','SELF_CONFIDENCE_AND_EMPOWERMENT','SPIRITUAL_AND_COMMUNITY_SUPPORT') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `avatar`, `trust_score`, `user_type`, `created_at`, `updated_at`, `category`) VALUES
(1, 'muniira', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 3, 82, 'moderator', '2025-01-27 10:31:40', '2025-07-20 10:56:47', NULL),
(2, 'sacdiyo', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 5, 96, 'moderator', '2025-01-27 10:31:40', '2025-07-20 10:56:47', 'EARLY_MARRIAGE_AND_MOTHERHOOD'),
(3, 'Fatma ', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 7, 99, 'moderator', '2025-01-27 10:31:40', '2025-07-20 10:56:47', 'FGM_AND_REPRODUCTIVE_HEALTH'),
(4, 'mary_lee', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 10, 100, 'moderator', '2025-01-27 10:31:40', '2025-07-20 10:56:47', 'EARLY_MARRIAGE_AND_MOTHERHOOD'),
(7, 'husein', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 10, 1, 'user', '2025-03-22 03:21:21', '2025-07-20 10:56:47', NULL),
(8, 'huseinn', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 3, 0, 'user', '2025-03-22 03:22:01', '2025-07-20 10:56:33', NULL),
(9, 'huseinnn', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 3, 1, 'user', '2025-03-22 03:22:18', '2025-07-20 10:56:47', NULL),
(10, 'hooyo', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 5, 0, 'user', '2025-03-22 03:25:41', '2025-07-20 10:56:47', NULL),
(11, 'hamdi', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 1, 0, 'moderator', '2025-04-04 19:21:36', '2025-07-20 10:56:47', 'EARLY_MARRIAGE_AND_MOTHERHOOD'),
(12, 'hhh', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 4, 0, 'moderator', '2025-04-30 09:05:44', '2025-07-20 10:56:47', 'EARLY_MARRIAGE_AND_MOTHERHOOD'),
(13, 'wiilk88', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 5, 0, 'moderator', '2025-05-05 11:26:38', '2025-06-14 06:36:48', 'EARLY_MARRIAGE_AND_MOTHERHOOD'),
(14, 'ali faarah', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 9, 0, 'user', '2025-06-13 19:53:18', '2025-07-20 10:56:47', 'EARLY_MARRIAGE_AND_MOTHERHOOD'),
(15, 'boss', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 3, 0, 'user', '2025-06-14 03:36:25', '2025-07-20 10:56:47', 'SELF_CONFIDENCE_AND_EMPOWERMENT'),
(16, 'gabadha shidan', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 10, 0, 'user', '2025-06-14 04:58:50', '2025-07-20 10:56:47', 'EARLY_MARRIAGE_AND_MOTHERHOOD'),
(17, 'wiilka88', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 2, 0, 'moderator', '2025-06-14 05:35:25', '2025-07-20 10:56:47', 'EARLY_MARRIAGE_AND_MOTHERHOOD'),
(18, 'fatima', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 2, 0, 'user', '2025-06-14 20:52:32', '2025-07-20 10:56:47', 'EARLY_MARRIAGE_AND_MOTHERHOOD'),
(19, 'huseintrg', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 1, 0, 'user', '2025-06-30 04:23:01', '2025-07-20 10:56:47', NULL),
(20, 'HafsaIsmail212', '$2y$10$t.Alri9mqPFYC.hlrrGN8eFzZGepfb93h4NZ3d.TMUls6fBB8tHDu', 1, 0, 'user', '2025-06-30 04:30:16', '2025-07-20 10:56:47', NULL),
(21, 'Anynmous274', '$2y$10$ObIUNAQlAPIWeakHkAjQueWE2wZ/IxBzQeBkkzN5FvK2X5HDJkH5y', 2, 0, 'user', '2025-07-21 14:29:30', '2025-07-21 14:29:30', 'EARLY_MARRIAGE_AND_MOTHERHOOD');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `vote_id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `vote_type` enum('upvote','downvote') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `case_actions`
--
ALTER TABLE `case_actions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `emergency_case_id` (`emergency_case_id`),
  ADD KEY `moderator_id` (`moderator_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `counselingsessions`
--
ALTER TABLE `counselingsessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `moderator_id` (`moderator_id`),
  ADD KEY `fk_counseling_sessions_request_id` (`request_id`);

--
-- Indexes for table `emergency_cases`
--
ALTER TABLE `emergency_cases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- Indexes for table `moderatorprofiles`
--
ALTER TABLE `moderatorprofiles`
  ADD PRIMARY KEY (`profile_id`),
  ADD UNIQUE KEY `moderator_id` (`moderator_id`);

--
-- Indexes for table `moderatorschedules`
--
ALTER TABLE `moderatorschedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD UNIQUE KEY `unique_schedule` (`moderator_id`,`day_of_week`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_notifications_user_id` (`user_id`),
  ADD KEY `idx_notifications_is_read` (`is_read`),
  ADD KEY `idx_notifications_created_at` (`created_at`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `moderator_id` (`moderator_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `prompts`
--
ALTER TABLE `prompts`
  ADD PRIMARY KEY (`prompt_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `moderator_id` (`moderator_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `trustscorelog`
--
ALTER TABLE `trustscorelog`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_trust` (`from_user_id`,`to_user_id`),
  ADD KEY `to_user_id` (`to_user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`vote_id`),
  ADD UNIQUE KEY `unique_vote` (`post_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `case_actions`
--
ALTER TABLE `case_actions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `counselingsessions`
--
ALTER TABLE `counselingsessions`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `emergency_cases`
--
ALTER TABLE `emergency_cases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `moderatorprofiles`
--
ALTER TABLE `moderatorprofiles`
  MODIFY `profile_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `moderatorschedules`
--
ALTER TABLE `moderatorschedules`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `prompts`
--
ALTER TABLE `prompts`
  MODIFY `prompt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `trustscorelog`
--
ALTER TABLE `trustscorelog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `vote_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `case_actions`
--
ALTER TABLE `case_actions`
  ADD CONSTRAINT `case_actions_ibfk_1` FOREIGN KEY (`emergency_case_id`) REFERENCES `emergency_cases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `case_actions_ibfk_2` FOREIGN KEY (`moderator_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `counselingsessions`
--
ALTER TABLE `counselingsessions`
  ADD CONSTRAINT `counselingsessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `counselingsessions_ibfk_2` FOREIGN KEY (`moderator_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_counseling_sessions_request_id` FOREIGN KEY (`request_id`) REFERENCES `requests` (`request_id`) ON DELETE SET NULL;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `counselingsessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `moderatorprofiles`
--
ALTER TABLE `moderatorprofiles`
  ADD CONSTRAINT `moderatorprofiles_ibfk_1` FOREIGN KEY (`moderator_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `moderatorschedules`
--
ALTER TABLE `moderatorschedules`
  ADD CONSTRAINT `moderatorschedules_ibfk_1` FOREIGN KEY (`moderator_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `requests` (`request_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_3` FOREIGN KEY (`moderator_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `prompts`
--
ALTER TABLE `prompts`
  ADD CONSTRAINT `prompts_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`moderator_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `requests_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `trustscorelog`
--
ALTER TABLE `trustscorelog`
  ADD CONSTRAINT `trustscorelog_ibfk_1` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trustscorelog_ibfk_2` FOREIGN KEY (`to_user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
