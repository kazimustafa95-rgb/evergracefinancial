-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 04, 2025 at 01:52 PM
-- Server version: 10.6.21-MariaDB-cll-lve-log
-- PHP Version: 8.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pisndjte_danny-smm`
--

-- --------------------------------------------------------

--
-- Table structure for table `betches`
--

CREATE TABLE `betches` (
  `id` int(255) NOT NULL,
  `betch_title` varchar(1000) NOT NULL,
  `betch_limit` int(255) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `betches`
--

INSERT INTO `betches` (`id`, `betch_title`, `betch_limit`, `created_at`) VALUES
(1, 'batch one', 250, '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `discussion`
--

CREATE TABLE `discussion` (
  `id` int(255) NOT NULL,
  `user_id` int(255) NOT NULL,
  `post_id` int(255) NOT NULL,
  `comment` text NOT NULL,
  `c_type` text NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discussion`
--

INSERT INTO `discussion` (`id`, `user_id`, `post_id`, `comment`, `c_type`, `created_at`) VALUES
(64, 9, 51, 'asdf', 'News & Fact', '2025-04-17'),
(65, 9, 51, 'asdf    123', 'Thoughts & Opinions', '2025-04-17'),
(66, 9, 51, '54321', 'Question/help', '2025-04-17'),
(67, 9, 45, 'qwerty', 'News & Fact', '2025-04-17'),
(68, 9, 51, 'asdf', 'News & Fact', '2025-04-17'),
(69, 9, 52, 'asdf', 'News & Fact', '2025-04-17'),
(70, 9, 52, 'asdf', 'News & Fact', '2025-04-17'),
(71, 9, 52, 'asdfasd asdf ', 'Thoughts & Opinions', '2025-04-17'),
(72, 9, 52, 'asdf asdf asdf ', 'Question/help', '2025-04-17'),
(73, 9, 51, 'asdf', 'News & Fact', '2025-04-17'),
(74, 9, 45, 'asdfasd', '', '2025-04-17'),
(75, 9, 45, 'asd', 'News & Fact', '2025-04-17'),
(76, 9, 52, 'asdf', 'News & Fact', '2025-04-17'),
(77, 9, 52, 'aiii', 'Thoughts & Opinions', '2025-04-17'),
(78, 9, 52, 'aaasdf', 'Question/help', '2025-04-17'),
(79, 9, 45, 'sdaf', 'News & Fact', '2025-04-17'),
(80, 9, 45, 'asdfasdf ', 'Thoughts & Opinions', '2025-04-17'),
(81, 9, 45, 'asdfasd asdf asdf asd', 'Question/help', '2025-04-17'),
(82, 9, 45, 'asdfa', 'News & Fact', '2025-04-17'),
(83, 9, 45, 'aaaa111', 'Thoughts & Opinions', '2025-04-17'),
(84, 9, 45, '4321', 'Question/help', '2025-04-17'),
(85, 9, 51, 'dasda', 'News & Fact', '2025-04-17'),
(86, 9, 50, 'asd', 'News & Fact', '2025-04-17'),
(87, 9, 51, 'asdasda ad asd', 'Thoughts & Opinions', '2025-04-17'),
(88, 9, 51, 'a12345234v', 'Question/help', '2025-04-17'),
(89, 9, 47, 'asdas asd as asd asd ', 'News & Fact', '2025-04-17'),
(90, 9, 47, 'asd asd as asd asd ', 'Thoughts & Opinions', '2025-04-17'),
(91, 9, 47, 'qwertyyy yyy yy y y y yyyy', 'Question/help', '2025-04-17'),
(92, 9, 51, 'asfas', 'News & Fact', '2025-04-17'),
(93, 9, 51, '1234', 'Thoughts & Opinions', '2025-04-17'),
(94, 9, 51, '1241234', 'Question/help', '2025-04-17'),
(95, 9, 45, '111111111', 'News & Fact', '2025-04-17'),
(96, 9, 45, '222222222', 'Thoughts & Opinions', '2025-04-17'),
(97, 9, 45, '333333333333333333', 'Question/help', '2025-04-17'),
(98, 9, 25, '11', 'News & Fact', '2025-04-17'),
(99, 9, 25, '222', 'Thoughts & Opinions', '2025-04-17'),
(100, 9, 25, '333', 'Question/help', '2025-04-17'),
(101, 9, 46, '01', 'News & Fact', '2025-04-17'),
(102, 9, 46, '02', 'Thoughts & Opinions', '2025-04-17'),
(103, 9, 46, '03', 'Question/help', '2025-04-17'),
(104, 11, 53, 'Thor is most powerful character in Marvel Universe.', 'News & Fact', '2025-04-17'),
(105, 9, 54, 'I really love your topic <3', 'News & Fact', '2025-04-17'),
(106, 11, 54, 'Thank you.', 'News & Fact', '2025-04-17'),
(107, 9, 54, 'ASDF', 'Thoughts & Opinions', '2025-04-18'),
(108, 9, 54, 'ASDEFA ASDF FASD ASDASDFSDFF  ASERTHNMLP', 'Question/help', '2025-04-18'),
(109, 9, 53, 'AA', 'Thoughts & Opinions', '2025-04-18'),
(110, 9, 53, 'QWERTY', 'Question/help', '2025-04-18'),
(111, 13, 28, 'asf', 'News & Fact', '2025-04-18'),
(112, 13, 28, 'qwety', 'Thoughts & Opinions', '2025-04-18'),
(113, 13, 28, 'trewq', 'Question/help', '2025-04-18'),
(114, 9, 51, 'aaa', 'News & Fact', '2025-04-18'),
(115, 9, 51, 'asdfasd', 'Thoughts & Opinions', '2025-04-18'),
(116, 9, 51, 'asdfasdf ', 'Question/help', '2025-04-18'),
(117, 9, 51, 'qw', 'Question/help', '2025-04-18'),
(118, 9, 50, 'testt', 'News & Fact', '2025-04-18'),
(119, 9, 50, 'testing', 'Thoughts & Opinions', '2025-04-18'),
(120, 9, 50, 'qwerty', 'Question/help', '2025-04-18'),
(121, 9, 54, '1', 'News & Fact', '2025-04-18'),
(122, 9, 54, '2', 'Thoughts & Opinions', '2025-04-18'),
(123, 9, 54, '3', 'Question/help', '2025-04-18'),
(124, 9, 29, 'hi', 'News & Fact', '2025-04-18'),
(125, 9, 29, 'hello', 'Thoughts & Opinions', '2025-04-18'),
(126, 9, 29, 'were', 'Question/help', '2025-04-18'),
(127, 9, 55, 'Football is my favorite sports.', 'Thoughts & Opinions', '2025-04-18'),
(128, 11, 55, 'Very Nice topic', 'Thoughts & Opinions', '2025-04-18'),
(129, 9, 55, 'I have heard ronaldo is now in Al-Nassar, Is it Right?', 'News & Fact', '2025-04-18'),
(130, 11, 55, 'Yes he is now in Al-Nassar.', 'News & Fact', '2025-04-18'),
(131, 11, 57, 'Manchester United is really nice club.', 'Thoughts & Opinions', '2025-04-18'),
(132, 9, 53, 'Yeah thor must be features other films as well.', 'News & Fact', '2025-04-18'),
(133, 9, 58, 'He is GOAT.', 'News & Fact', '2025-04-18'),
(134, 14, 58, 'No Doubt.', 'News & Fact', '2025-04-18'),
(135, 9, 59, 'This is testing', 'Thoughts & Opinions', '2025-04-21'),
(136, 11, 59, 'This is testing 2', 'Thoughts & Opinions', '2025-04-21');

-- --------------------------------------------------------

--
-- Table structure for table `followers`
--

CREATE TABLE `followers` (
  `id` int(255) NOT NULL,
  `follower_id` int(255) NOT NULL,
  `followed_id` int(255) NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `followers`
--

INSERT INTO `followers` (`id`, `follower_id`, `followed_id`, `created_at`) VALUES
(5, 9, 11, '2025-03-18'),
(6, 9, 10, '2025-03-18'),
(7, 13, 9, '2025-04-02');

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `id` int(255) NOT NULL,
  `level` varchar(255) NOT NULL,
  `points` int(255) NOT NULL,
  `createDate` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`id`, `level`, `points`, `createDate`) VALUES
(1, 'Level 0', 0, '2025-03-10'),
(2, 'Level 1', 100, '2025-03-10'),
(3, 'Level 2', 1000, '2025-03-10'),
(4, 'Level 3', 5000, '2025-03-10'),
(5, 'Level 4', 7500, '2025-03-10'),
(6, 'Level 5', 12000, '2025-03-10'),
(7, 'Level 6', 22000, '2025-03-10'),
(8, 'Level 7', 32000, '2025-03-10'),
(9, 'Level 8', 44000, '2025-03-10'),
(10, 'Level 9', 55000, '2025-03-10'),
(11, 'Level 10', 110000, '2025-03-10'),
(12, 'Level 11', 280000, '2025-03-10');

-- --------------------------------------------------------

--
-- Table structure for table `main_categories`
--

CREATE TABLE `main_categories` (
  `main_category_id` int(11) NOT NULL,
  `main_category_name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `main_categories`
--

INSERT INTO `main_categories` (`main_category_id`, `main_category_name`, `created_at`, `status`) VALUES
(1, 'Science & Technology', '2025-03-05 07:25:28', 1),
(2, 'Health & Wellness', '2025-03-05 07:25:28', 1),
(3, 'Arts & Culture', '2025-03-05 07:25:28', 1),
(4, 'Education', '2025-03-05 07:25:28', 1),
(5, 'Business & Finance', '2025-03-05 07:25:28', 1),
(6, 'History & Politics', '2025-03-05 07:25:28', 1),
(7, 'Social Issues', '2025-03-05 07:25:28', 1),
(8, 'Sports & Recreation', '2025-03-05 07:25:28', 1),
(9, 'Lifestyle', '2025-03-05 07:25:28', 1),
(10, 'Environment & Nature', '2025-03-05 07:25:28', 1),
(11, 'Entertainment', '2025-03-05 07:25:28', 1),
(12, 'Technology & Gadgets', '2025-03-05 07:25:28', 1),
(13, 'Psychology', '2025-03-05 07:25:28', 1),
(14, 'Philosophy & Ethics', '2025-03-05 07:25:28', 1),
(15, 'Spirituality & Religion', '2025-03-05 07:25:28', 1),
(16, 'Hobbies & Interests', '2025-03-05 07:25:28', 1);

-- --------------------------------------------------------

--
-- Table structure for table `points`
--

CREATE TABLE `points` (
  `id` int(255) NOT NULL,
  `points` varchar(255) NOT NULL,
  `user_id` int(255) NOT NULL,
  `post_id` int(255) DEFAULT NULL,
  `type` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `grade` varchar(255) NOT NULL,
  `l_user_id` int(255) NOT NULL,
  `operation` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `points`
--

INSERT INTO `points` (`id`, `points`, `user_id`, `post_id`, `type`, `created_at`, `grade`, `l_user_id`, `operation`) VALUES
(1, '0.1', 9, 50, 'reaction points', '2025-03-17 19:19:29', '', 9, '-'),
(2, '0.1', 9, 50, 'reaction points', '2025-03-17 19:19:44', '', 9, '+'),
(3, '0.1', 0, 50, 'reaction points', '2025-03-17 19:19:56', '', 9, '+'),
(4, '0.1', 0, 50, 'reaction points', '2025-03-17 19:20:00', '', 9, '-'),
(5, '0.1', 0, 50, 'reaction points', '2025-03-17 19:20:42', '', 9, '-'),
(6, '0.1', 9, 50, 'reaction points', '2025-03-17 19:20:46', '', 9, '+'),
(7, '0.1', 9, 50, 'reaction points', '2025-03-17 19:21:05', '', 9, '-'),
(8, '0.1', 9, 50, 'reaction points', '2025-03-17 19:21:17', '', 9, '+'),
(9, '0.1', 9, 50, 'reaction points', '2025-03-17 19:21:31', '', 9, '-'),
(10, '0.1', 9, 50, 'reaction points', '2025-03-17 19:21:37', '', 9, '+'),
(11, '1', 9, 50, 'comment points', '2025-03-17 19:22:00', '', 9, '+'),
(12, '500', 9, 48, 'nudity/explicit content', '2025-03-17 19:24:11', '', 1, '+'),
(13, '5000', 11, 48, 'nudity/explicit content', '2025-03-17 19:24:11', '', 1, '-'),
(14, '100', 9, 46, 'Clear No Offense', '2025-03-17 19:26:37', '', 1, '-'),
(15, '0', 10, 46, 'Clear No Offense', '2025-03-17 19:26:38', '', 1, '-'),
(16, '5', 11, 48, 'grade points', '2025-03-17 19:27:27', 'C', 9, '+'),
(17, '30', 9, 0, 'Follow Points', '2025-03-17 19:28:16', '', 9, '+'),
(18, '0.1', 9, 50, 'reaction points', '2025-03-18 11:02:17', '', 1, '-'),
(19, '0.1', 0, 50, 'reaction points', '2025-03-18 11:04:01', '', 9, '-'),
(20, '0.1', 0, 50, 'reaction points', '2025-03-18 11:04:12', '', 9, '+'),
(21, '0.1', 9, 50, 'reaction points', '2025-03-18 11:07:17', '', 9, '-'),
(22, '0.1', 9, 50, 'reaction points', '2025-03-18 11:07:24', '', 9, '+'),
(23, '0.1', 9, 50, 'reaction points', '2025-03-18 11:09:06', '', 9, '-'),
(24, '0.1', 9, 50, 'reaction points', '2025-03-18 11:09:15', '', 9, '+'),
(25, '0.1', 9, 50, 'reaction points', '2025-03-18 11:09:23', '', 9, '+'),
(26, '0.1', 9, 45, 'reaction points', '2025-03-18 11:10:47', '', 9, '+'),
(27, '0.1', 9, 50, 'reaction points', '2025-03-18 11:10:52', '', 9, '-'),
(28, '0.1', 9, 50, 'reaction points', '2025-03-18 11:10:55', '', 9, '-'),
(29, '0.1', 9, 50, 'reaction points', '2025-03-18 11:10:57', '', 9, '+'),
(30, '0.1', 9, 50, 'reaction points', '2025-03-18 11:11:00', '', 9, '-'),
(31, '0.1', 9, 50, 'reaction points', '2025-03-18 11:11:04', '', 9, '+'),
(32, '0.1', 9, 50, 'reaction points', '2025-03-18 11:11:06', '', 9, '-'),
(33, '30', 11, 0, 'Follow Points', '2025-03-18 11:30:44', '', 9, '+'),
(34, '0.1', 11, 48, 'reaction points', '2025-03-18 15:15:40', '', 9, '+'),
(35, '0.1', 11, 48, 'reaction points', '2025-03-18 15:15:55', '', 9, '-'),
(36, '0.1', 9, 50, 'reaction points', '2025-03-18 15:16:07', '', 9, '+'),
(37, '0.1', 9, 50, 'reaction points', '2025-03-18 15:16:41', '', 9, '-'),
(38, '30', 10, 0, 'Follow Points', '2025-03-18 15:17:27', '', 9, '+'),
(39, '1', 10, 46, 'comment points', '2025-03-18 15:18:22', '', 9, '+'),
(40, '0.1', 9, 50, 'reaction points', '2025-03-18 19:49:43', '', 9, '-'),
(41, '0.1', 9, 50, 'reaction points', '2025-03-18 19:49:47', '', 9, '+'),
(42, '0.1', 9, 47, 'reaction points', '2025-03-18 19:50:09', '', 9, '+'),
(43, '0.1', 9, 47, 'reaction points', '2025-03-18 20:02:10', '', 9, '-'),
(44, '0.1', 9, 45, 'reaction points', '2025-03-18 20:02:19', '', 9, '+'),
(45, '200', 9, 51, 'Post Approved', '2025-03-18 20:54:02', '', 1, ''),
(46, '30', 9, 0, 'Follow Points', '2025-04-02 13:12:48', '', 13, '+'),
(47, '0.1', 9, 51, 'reaction points', '2025-04-02 13:14:47', '', 13, '+'),
(48, '1', 9, 51, 'comment points', '2025-04-02 13:15:30', '', 13, '+'),
(49, '200', 13, 52, 'Post Approved', '2025-04-02 13:20:42', '', 1, ''),
(50, '0.1', 13, 52, 'reaction points', '2025-04-07 22:24:49', '', 13, '+'),
(51, '0.1', 13, 52, 'reaction points', '2025-04-07 22:24:50', '', 13, '-'),
(52, '1', 0, 52, 'comment points', '2025-04-17 15:28:25', '', 9, '+'),
(53, '1', 0, 52, 'comment points', '2025-04-17 15:29:05', '', 9, '+'),
(54, '1', 0, 52, 'comment points', '2025-04-17 15:29:10', '', 9, '+'),
(55, '1', 0, 52, 'comment points', '2025-04-17 15:29:16', '', 9, '+'),
(56, '1', 0, 52, 'comment points', '2025-04-17 15:29:30', '', 9, '+'),
(57, '1', 0, 52, 'comment points', '2025-04-17 15:31:29', '', 9, '+'),
(58, '1', 0, 52, 'comment points', '2025-04-17 15:31:35', '', 9, '+'),
(59, '1', 0, 52, 'comment points', '2025-04-17 15:41:28', '', 9, '+'),
(60, '1', 0, 52, 'comment points', '2025-04-17 15:43:22', '', 9, '+'),
(61, '1', 0, 52, 'comment points', '2025-04-17 15:43:53', '', 9, '+'),
(62, '1', 0, 52, 'comment points', '2025-04-17 15:44:23', '', 9, '+'),
(63, '1', 0, 52, 'comment points', '2025-04-17 15:46:12', '', 9, '+'),
(64, '1', 0, 52, 'comment points', '2025-04-17 15:47:26', '', 9, '+'),
(65, '1', 0, 52, 'comment points', '2025-04-17 15:47:35', '', 9, '+'),
(66, '1', 0, 52, 'comment points', '2025-04-17 15:47:49', '', 9, '+'),
(67, '1', 9, 50, 'comment points', '2025-04-17 15:53:23', '', 9, '+'),
(68, '1', 0, 52, 'comment points', '2025-04-17 16:10:09', '', 9, '+'),
(69, '1', 0, 52, 'comment points', '2025-04-17 16:37:37', '', 9, '+'),
(70, '1', 0, 52, 'comment points', '2025-04-17 16:45:19', '', 9, '+'),
(71, '1', 0, 52, 'comment points', '2025-04-17 16:54:43', '', 9, '+'),
(72, '1', 0, 52, 'comment points', '2025-04-17 16:57:02', '', 9, '+'),
(73, '1', 0, 52, 'comment points', '2025-04-17 16:57:09', '', 9, '+'),
(74, '1', 0, 52, 'comment points', '2025-04-17 16:57:19', '', 9, '+'),
(75, '1', 0, 52, 'comment points', '2025-04-17 16:59:17', '', 9, '+'),
(76, '1', 0, 52, 'comment points', '2025-04-17 17:00:16', '', 9, '+'),
(77, '1', 0, 52, 'comment points', '2025-04-17 17:03:09', '', 9, '+'),
(78, '1', 0, 52, 'comment points', '2025-04-17 17:03:20', '', 9, '+'),
(79, '1', 0, 52, 'comment points', '2025-04-17 17:05:00', '', 9, '+'),
(80, '1', 0, 52, 'comment points', '2025-04-17 17:05:06', '', 9, '+'),
(81, '1', 0, 52, 'comment points', '2025-04-17 17:08:26', '', 9, '+'),
(82, '1', 0, 52, 'comment points', '2025-04-17 17:10:43', '', 9, '+'),
(83, '1', 0, 52, 'comment points', '2025-04-17 17:12:36', '', 9, '+'),
(84, '1', 0, 52, 'comment points', '2025-04-17 17:14:16', '', 9, '+'),
(85, '1', 0, 52, 'comment points', '2025-04-17 17:15:42', '', 9, '+'),
(86, '1', 0, 52, 'comment points', '2025-04-17 17:16:01', '', 9, '+'),
(87, '1', 0, 52, 'comment points', '2025-04-17 17:18:32', '', 9, '+'),
(88, '1', 0, 52, 'comment points', '2025-04-17 17:18:40', '', 9, '+'),
(89, '1', 0, 52, 'comment points', '2025-04-17 17:18:49', '', 9, '+'),
(90, '1', 0, 51, 'comment points', '2025-04-17 17:25:32', '', 9, '+'),
(91, '1', 0, 51, 'comment points', '2025-04-17 17:29:59', '', 9, '+'),
(92, '1', 0, 51, 'comment points', '2025-04-17 17:30:28', '', 9, '+'),
(93, '1', 0, 51, 'comment points', '2025-04-17 17:30:34', '', 9, '+'),
(94, '1', 0, 51, 'comment points', '2025-04-17 17:30:39', '', 9, '+'),
(95, '0.1', 9, 51, 'reaction points', '2025-04-17 17:39:31', '', 9, '+'),
(96, '1', 0, 45, 'comment points', '2025-04-17 17:53:52', '', 9, '+'),
(97, '1', 0, 51, 'comment points', '2025-04-17 17:56:36', '', 9, '+'),
(98, '1', 0, 52, 'comment points', '2025-04-17 17:56:44', '', 9, '+'),
(99, '1', 0, 52, 'comment points', '2025-04-17 17:57:26', '', 9, '+'),
(100, '1', 0, 52, 'comment points', '2025-04-17 17:57:31', '', 9, '+'),
(101, '1', 0, 52, 'comment points', '2025-04-17 17:57:35', '', 9, '+'),
(102, '1', 0, 51, 'comment points', '2025-04-17 17:58:34', '', 9, '+'),
(103, '1', 0, 45, 'comment points', '2025-04-17 17:58:41', '', 9, '+'),
(104, '1', 0, 45, 'comment points', '2025-04-17 18:23:06', '', 9, '+'),
(105, '1', 0, 52, 'comment points', '2025-04-17 18:26:27', '', 9, '+'),
(106, '1', 0, 52, 'comment points', '2025-04-17 18:26:33', '', 9, '+'),
(107, '1', 0, 52, 'comment points', '2025-04-17 18:26:37', '', 9, '+'),
(108, '1', 0, 45, 'comment points', '2025-04-17 18:27:56', '', 9, '+'),
(109, '1', 0, 45, 'comment points', '2025-04-17 18:27:59', '', 9, '+'),
(110, '1', 0, 45, 'comment points', '2025-04-17 18:28:03', '', 9, '+'),
(111, '1', 0, 45, 'comment points', '2025-04-17 18:41:10', '', 9, '+'),
(112, '1', 0, 45, 'comment points', '2025-04-17 18:41:14', '', 9, '+'),
(113, '1', 0, 45, 'comment points', '2025-04-17 18:41:19', '', 9, '+'),
(114, '0.1', 9, 51, 'reaction points', '2025-04-17 18:42:25', '', 9, '+'),
(115, '1', 0, 51, 'comment points', '2025-04-17 19:09:29', '', 9, '+'),
(116, '1', 0, 50, 'comment points', '2025-04-17 19:10:52', '', 9, '+'),
(117, '1', 0, 51, 'comment points', '2025-04-17 19:13:15', '', 9, '+'),
(118, '1', 0, 51, 'comment points', '2025-04-17 19:13:21', '', 9, '+'),
(119, '1', 0, 47, 'comment points', '2025-04-17 19:13:28', '', 9, '+'),
(120, '1', 0, 47, 'comment points', '2025-04-17 19:13:33', '', 9, '+'),
(121, '1', 0, 47, 'comment points', '2025-04-17 19:13:44', '', 9, '+'),
(122, '1', 0, 51, 'comment points', '2025-04-17 19:15:04', '', 9, '+'),
(123, '1', 0, 51, 'comment points', '2025-04-17 19:15:08', '', 9, '+'),
(124, '1', 0, 51, 'comment points', '2025-04-17 19:15:11', '', 9, '+'),
(125, '1', 0, 45, 'comment points', '2025-04-17 19:15:17', '', 9, '+'),
(126, '1', 0, 45, 'comment points', '2025-04-17 19:15:21', '', 9, '+'),
(127, '1', 0, 45, 'comment points', '2025-04-17 19:15:25', '', 9, '+'),
(128, '1', 0, 25, 'comment points', '2025-04-17 19:17:57', '', 9, '+'),
(129, '1', 0, 25, 'comment points', '2025-04-17 19:18:00', '', 9, '+'),
(130, '1', 0, 25, 'comment points', '2025-04-17 19:18:03', '', 9, '+'),
(131, '1', 0, 46, 'comment points', '2025-04-17 19:19:25', '', 9, '+'),
(132, '1', 0, 46, 'comment points', '2025-04-17 19:19:30', '', 9, '+'),
(133, '1', 0, 46, 'comment points', '2025-04-17 19:19:34', '', 9, '+'),
(134, '5', 9, 16, 'grade points', '2025-04-17 19:51:39', 'C', 9, '+'),
(135, '200', 9, 53, 'Post Approved', '2025-04-17 19:54:38', '', 1, ''),
(136, '200', 9, 53, 'Post Approved', '2025-04-17 19:55:23', '', 1, ''),
(137, '0.1', 9, 53, 'reaction points', '2025-04-17 19:56:06', '', 9, '+'),
(138, '0.1', 9, 53, 'reaction points', '2025-04-17 19:58:19', '', 11, '+'),
(139, '1', 0, 53, 'comment points', '2025-04-17 19:59:57', '', 11, '+'),
(140, '200', 11, 54, 'Post Approved', '2025-04-17 20:09:12', '', 1, ''),
(141, '5', 11, 54, 'grade points', '2025-04-17 20:11:39', 'B', 11, '+'),
(142, '0.1', 11, 54, 'reaction points', '2025-04-17 20:12:54', '', 9, '+'),
(143, '1', 0, 54, 'comment points', '2025-04-17 20:13:54', '', 9, '+'),
(144, '1', 0, 54, 'comment points', '2025-04-17 20:15:44', '', 11, '+'),
(145, '1', 0, 54, 'comment points', '2025-04-18 13:11:01', '', 9, '+'),
(146, '1', 0, 54, 'comment points', '2025-04-18 13:11:23', '', 9, '+'),
(147, '1', 0, 53, 'comment points', '2025-04-18 13:13:27', '', 9, '+'),
(148, '1', 0, 53, 'comment points', '2025-04-18 13:13:32', '', 9, '+'),
(149, '5', 9, 28, 'grade points', '2025-04-18 14:57:32', 'B', 9, '+'),
(150, '1', 9, 28, 'grade points', '2025-04-18 15:08:12', 'F', 12, '+'),
(151, '1', 9, 28, 'grade points', '2025-04-18 15:08:51', 'F', 13, '+'),
(152, '1', 0, 28, 'comment points', '2025-04-18 15:09:29', '', 13, '+'),
(153, '1', 0, 28, 'comment points', '2025-04-18 15:09:35', '', 13, '+'),
(154, '1', 0, 28, 'comment points', '2025-04-18 15:09:41', '', 13, '+'),
(155, '1', 0, 51, 'comment points', '2025-04-18 18:35:10', '', 9, '+'),
(156, '1', 0, 51, 'comment points', '2025-04-18 18:35:13', '', 9, '+'),
(157, '1', 0, 51, 'comment points', '2025-04-18 18:35:16', '', 9, '+'),
(158, '1', 0, 51, 'comment points', '2025-04-18 18:35:21', '', 9, '+'),
(159, '1', 0, 50, 'comment points', '2025-04-18 18:35:28', '', 9, '+'),
(160, '1', 0, 50, 'comment points', '2025-04-18 18:35:32', '', 9, '+'),
(161, '1', 0, 50, 'comment points', '2025-04-18 18:35:38', '', 9, '+'),
(162, '1', 0, 54, 'comment points', '2025-04-18 18:38:40', '', 9, '+'),
(163, '1', 0, 54, 'comment points', '2025-04-18 18:38:43', '', 9, '+'),
(164, '1', 0, 54, 'comment points', '2025-04-18 18:38:47', '', 9, '+'),
(165, '1', 0, 29, 'comment points', '2025-04-18 18:41:33', '', 9, '+'),
(166, '1', 0, 29, 'comment points', '2025-04-18 18:41:37', '', 9, '+'),
(167, '1', 0, 29, 'comment points', '2025-04-18 18:41:42', '', 9, '+'),
(168, '200', 14, 55, 'Post Approved', '2025-04-18 18:53:41', '', 1, ''),
(169, '0.1', 14, 55, 'reaction points', '2025-04-18 18:55:28', '', 9, '+'),
(170, '1', 0, 55, 'comment points', '2025-04-18 18:58:37', '', 9, '+'),
(171, '0.1', 14, 55, 'reaction points', '2025-04-18 18:59:16', '', 11, '+'),
(172, '1', 0, 55, 'comment points', '2025-04-18 18:59:56', '', 11, '+'),
(173, '0.1', 14, 55, 'reaction points', '2025-04-18 19:14:14', '', 14, '+'),
(174, '1', 0, 55, 'comment points', '2025-04-18 20:04:33', '', 9, '+'),
(175, '1', 0, 55, 'comment points', '2025-04-18 21:39:49', '', 11, '+'),
(176, '5', 9, 56, 'grade points', '2025-04-18 21:41:20', 'C', 14, '+'),
(177, '1', 11, 54, 'grade points', '2025-04-18 21:41:31', 'A', 14, '+'),
(178, '200', 9, 57, 'Post Approved', '2025-04-18 21:46:19', '', 1, ''),
(179, '0.1', 9, 57, 'reaction points', '2025-04-18 21:48:01', '', 11, '+'),
(180, '1', 0, 57, 'comment points', '2025-04-18 21:48:41', '', 11, '+'),
(181, '5', 9, 57, 'grade points', '2025-04-18 21:49:22', 'C', 9, '+'),
(182, '1', 0, 53, 'comment points', '2025-04-18 21:52:04', '', 9, '+'),
(183, '200', 11, 58, 'Post Approved', '2025-04-18 21:55:03', '', 1, ''),
(184, '0.1', 11, 58, 'reaction points', '2025-04-18 21:56:09', '', 9, '+'),
(185, '1', 0, 58, 'comment points', '2025-04-18 21:56:42', '', 9, '+'),
(186, '0.1', 11, 58, 'reaction points', '2025-04-18 21:57:04', '', 14, '+'),
(187, '1', 0, 58, 'comment points', '2025-04-18 21:57:22', '', 14, '+'),
(188, '5', 11, 58, 'grade points', '2025-04-18 22:00:01', 'B', 11, '+'),
(189, '200', 14, 59, 'Post Approved', '2025-04-21 16:07:32', '', 1, ''),
(190, '0.1', 14, 59, 'reaction points', '2025-04-21 16:07:51', '', 9, '+'),
(191, '1', 0, 59, 'comment points', '2025-04-21 16:08:22', '', 9, '+'),
(192, '5', 14, 59, 'grade points', '2025-04-21 16:08:58', 'C', 11, '+'),
(193, '1', 0, 59, 'comment points', '2025-04-21 16:09:19', '', 11, '+'),
(194, '1', 14, 59, 'grade points', '2025-04-21 17:55:55', 'F', 9, '+'),
(195, '1', 11, 58, 'grade points', '2025-04-21 18:00:18', 'A', 9, '+'),
(196, '5', 14, 55, 'grade points', '2025-04-21 18:01:30', 'D', 9, '+');

-- --------------------------------------------------------

--
-- Table structure for table `reactions`
--

CREATE TABLE `reactions` (
  `id` int(255) NOT NULL,
  `type` varchar(1000) NOT NULL,
  `user_id` int(255) NOT NULL,
  `post_id` int(255) NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reactions`
--

INSERT INTO `reactions` (`id`, `type`, `user_id`, `post_id`, `created_at`) VALUES
(1, 'like', 9, 50, '2025-03-17'),
(2, 'broken_heart', 1, 50, '2025-03-18'),
(3, 'like', 9, 45, '2025-03-18'),
(4, 'broken_heart', 9, 48, '2025-03-18'),
(5, 'broken_heart', 9, 47, '2025-03-18'),
(6, 'like', 13, 51, '2025-04-02'),
(7, 'dislike', 13, 52, '2025-04-07'),
(8, 'like', 9, 51, '2025-04-17'),
(9, 'like', 9, 53, '2025-04-17'),
(10, 'heart', 11, 53, '2025-04-17'),
(11, 'heart', 9, 54, '2025-04-17'),
(12, 'like', 9, 55, '2025-04-18'),
(13, 'heart', 11, 55, '2025-04-18'),
(14, 'like', 14, 55, '2025-04-18'),
(15, 'like', 11, 57, '2025-04-18'),
(16, 'heart', 9, 58, '2025-04-18'),
(17, 'heart', 14, 58, '2025-04-18'),
(18, 'heart', 9, 59, '2025-04-21');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `reason` text NOT NULL,
  `file` text NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `user_id` int(255) NOT NULL,
  `post_id` int(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `reason`, `file`, `created_at`, `user_id`, `post_id`, `status`) VALUES
(1, 'hello there are some nudity', '', '2025-03-17', 9, 48, 2),
(2, 'hello this is fake spam', '', '2025-03-17', 9, 46, 2);

-- --------------------------------------------------------

--
-- Table structure for table `save_for_leter`
--

CREATE TABLE `save_for_leter` (
  `id` int(255) NOT NULL,
  `post_id` int(255) NOT NULL,
  `user_id` int(255) NOT NULL,
  `created_at` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `save_for_leter`
--

INSERT INTO `save_for_leter` (`id`, `post_id`, `user_id`, `created_at`) VALUES
(1, 45, 9, 0),
(2, 17, 9, 0),
(5, 21, 9, 0),
(6, 25, 9, 0),
(7, 29, 9, 0),
(8, 33, 9, 0),
(9, 37, 9, 0),
(10, 41, 9, 0),
(11, 45, 10, 0),
(12, 46, 10, 0),
(13, 46, 9, 0),
(14, 47, 11, 0),
(15, 55, 9, 0);

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `subcategory_id` int(11) NOT NULL,
  `subcategory_name` varchar(255) NOT NULL,
  `main_category_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`subcategory_id`, `subcategory_name`, `main_category_id`, `created_at`, `status`) VALUES
(1, 'Physics', 1, '2025-03-05 07:38:29', 1),
(2, 'Chemistry', 1, '2025-03-05 07:38:29', 1),
(3, 'Biology', 1, '2025-03-05 07:38:29', 1),
(4, 'Astronomy', 1, '2025-03-05 07:38:29', 1),
(5, 'Artificial Intelligence', 1, '2025-03-05 07:38:29', 1),
(6, 'Robotics', 1, '2025-03-05 07:38:29', 1),
(7, 'Computer Science', 1, '2025-03-05 07:38:29', 1),
(8, 'Physical Health', 2, '2025-03-05 07:38:29', 1),
(9, 'Mental Health', 2, '2025-03-05 07:38:29', 1),
(10, 'Nutrition', 2, '2025-03-05 07:38:29', 1),
(11, 'Fitness', 2, '2025-03-05 07:38:29', 1),
(12, 'Meditation & Mindfulness', 2, '2025-03-05 07:38:29', 1),
(13, 'Medicine & Treatments', 2, '2025-03-05 07:38:29', 1),
(14, 'Visual Arts', 3, '2025-03-05 07:38:29', 1),
(15, 'Music', 3, '2025-03-05 07:38:29', 1),
(16, 'Literature', 3, '2025-03-05 07:38:29', 1),
(17, 'Theater & Performance', 3, '2025-03-05 07:38:29', 1),
(18, 'Film & Cinema', 3, '2025-03-05 07:38:29', 1),
(19, 'Dance & Movement', 3, '2025-03-05 07:38:29', 1),
(20, 'Learning Strategies', 4, '2025-03-05 07:38:29', 1),
(21, 'Teaching Methods', 4, '2025-03-05 07:38:29', 1),
(22, 'Online Learning', 4, '2025-03-05 07:38:29', 1),
(23, 'Educational Technology', 4, '2025-03-05 07:38:29', 1),
(24, 'Special Education', 4, '2025-03-05 07:38:29', 1),
(25, 'Economics', 5, '2025-03-05 07:38:29', 1),
(26, 'Entrepreneurship', 5, '2025-03-05 07:38:29', 1),
(27, 'Marketing & Branding', 5, '2025-03-05 07:38:29', 1),
(28, 'Investing & Stock Market', 5, '2025-03-05 07:38:29', 1),
(29, 'Personal Finance', 5, '2025-03-05 07:38:29', 1),
(30, 'Real Estate', 5, '2025-03-05 07:38:29', 1),
(31, 'World History', 6, '2025-03-05 07:38:29', 1),
(32, 'Political Science', 6, '2025-03-05 07:38:29', 1),
(33, 'International Relations', 6, '2025-03-05 07:38:29', 1),
(34, 'Government Systems', 6, '2025-03-05 07:38:29', 1),
(35, 'Philosophy', 6, '2025-03-05 07:38:29', 1),
(36, 'Gender Equality', 7, '2025-03-05 07:38:29', 1),
(37, 'Racial Equality', 7, '2025-03-05 07:38:29', 1),
(38, 'LGBTQ+ Rights', 7, '2025-03-05 07:38:29', 1),
(39, 'Human Rights', 7, '2025-03-05 07:38:29', 1),
(40, 'Poverty & Inequality', 7, '2025-03-05 07:38:29', 1),
(41, 'Team Sports', 8, '2025-03-05 07:38:29', 1),
(42, 'Individual Sports', 8, '2025-03-05 07:38:29', 1),
(43, 'Fitness & Training', 8, '2025-03-05 07:38:29', 1),
(44, 'Outdoor Activities', 8, '2025-03-05 07:38:29', 1),
(45, 'eSports', 8, '2025-03-05 07:38:29', 1),
(46, 'Fashion & Style', 9, '2025-03-05 07:38:29', 1),
(47, 'Travel', 9, '2025-03-05 07:38:29', 1),
(48, 'Food & Cooking', 9, '2025-03-05 07:38:29', 1),
(49, 'Home & Garden', 9, '2025-03-05 07:38:29', 1),
(50, 'Relationships & Family', 9, '2025-03-05 07:38:29', 1),
(51, 'Climate Change', 10, '2025-03-05 07:38:29', 1),
(52, 'Conservation', 10, '2025-03-05 07:38:29', 1),
(53, 'Wildlife', 10, '2025-03-05 07:38:29', 1),
(54, 'Sustainable Living', 10, '2025-03-05 07:38:29', 1),
(55, 'Renewable Energy', 10, '2025-03-05 07:38:29', 1),
(56, 'TV Shows & Series', 11, '2025-03-05 07:38:29', 1),
(57, 'Movies', 11, '2025-03-05 07:38:29', 1),
(58, 'Video Games', 11, '2025-03-05 07:38:29', 1),
(59, 'Celebrity News', 11, '2025-03-05 07:38:29', 1),
(60, 'Music Releases', 11, '2025-03-05 07:38:29', 1),
(61, 'Smartphones & Tablets', 12, '2025-03-05 07:38:29', 1),
(62, 'Computers & Laptops', 12, '2025-03-05 07:38:29', 1),
(63, 'Virtual Reality', 12, '2025-03-05 07:38:29', 1),
(64, 'Wearables', 12, '2025-03-05 07:38:29', 1),
(65, 'Gadgets & Innovations', 12, '2025-03-05 07:38:29', 1),
(66, 'Cognitive Psychology', 13, '2025-03-05 07:38:29', 1),
(67, 'Behavioral Psychology', 13, '2025-03-05 07:38:29', 1),
(68, 'Developmental Psychology', 13, '2025-03-05 07:38:29', 1),
(69, 'Social Psychology', 13, '2025-03-05 07:38:29', 1),
(70, 'Therapy & Counseling', 13, '2025-03-05 07:38:29', 1),
(71, 'Metaphysics', 14, '2025-03-05 07:38:29', 1),
(72, 'Ethics & Morality', 14, '2025-03-05 07:38:29', 1),
(73, 'Logic', 14, '2025-03-05 07:38:29', 1),
(74, 'Political Philosophy', 14, '2025-03-05 07:38:29', 1),
(75, 'Existentialism', 14, '2025-03-05 07:38:29', 1),
(76, 'World Religions', 15, '2025-03-05 07:38:29', 1),
(77, 'Meditation & Mindfulness', 15, '2025-03-05 07:38:29', 1),
(78, 'Belief Systems', 15, '2025-03-05 07:38:29', 1),
(79, 'Spiritual Practices', 15, '2025-03-05 07:38:29', 1),
(80, 'Photography', 16, '2025-03-05 07:38:29', 1),
(81, 'Crafting & DIY', 16, '2025-03-05 07:38:29', 1),
(82, 'Gardening', 16, '2025-03-05 07:38:29', 1),
(83, 'Collecting', 16, '2025-03-05 07:38:29', 1),
(84, 'Writing & Journaling', 16, '2025-03-05 07:38:29', 1);

-- --------------------------------------------------------

--
-- Table structure for table `topics`
--

CREATE TABLE `topics` (
  `id` int(11) NOT NULL,
  `topic_title` varchar(255) NOT NULL,
  `main_category_id` int(11) NOT NULL,
  `sub_category` text NOT NULL,
  `content` text NOT NULL,
  `image_file` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL,
  `topic_type` varchar(255) NOT NULL,
  `views` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `topics`
--

INSERT INTO `topics` (`id`, `topic_title`, `main_category_id`, `sub_category`, `content`, `image_file`, `status`, `created_at`, `user_id`, `topic_type`, `views`) VALUES
(14, 'test', 2, '10', '<p>sdfasdfadsf</p>', 'Capture.PNG', 1, '2025-03-10 15:07:59', 9, 'News & Fact', 0),
(15, 'test', 3, '18', '<p>sadasd asd</p>', NULL, 1, '2025-03-10 15:08:49', 9, 'Question/help', 0),
(16, 'test', 4, '23', '<p>asdasd as dasd asdasdasdasasdasd sad&nbsp;</p>', NULL, 1, '2025-03-10 15:09:36', 9, 'News & Fact', 3),
(17, 'test', 3, '16,17,18', '<h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'Capture.PNG', 1, '2025-03-10 15:38:08', 9, 'Thoughts & Opinions', 2),
(18, 'test', 2, '10', '<p>sdfasdfadsf</p>', 'Capture.PNG', 1, '2025-03-10 15:07:59', 9, 'News & Fact', 0),
(19, 'test', 3, '18', '<p>sadasd asd</p>', NULL, 1, '2025-03-10 15:08:49', 9, 'Question/help', 0),
(20, 'test', 4, '23', '<p>asdasd as dasd asdasdasdasasdasd sad&nbsp;</p>', NULL, 1, '2025-03-10 15:09:36', 9, 'News & Fact', 0),
(21, 'test', 3, '16,17,18', '<h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'Capture.PNG', 1, '2025-03-10 15:38:08', 9, 'Thoughts & Opinions', 0),
(22, 'test', 2, '10', '<p>sdfasdfadsf</p>', 'Capture.PNG', 1, '2025-03-10 15:07:59', 9, 'News & Fact', 0),
(23, 'test', 3, '18', '<p>sadasd asd</p>', NULL, 1, '2025-03-10 15:08:49', 9, 'Question/help', 0),
(24, 'test', 4, '23', '<p>asdasd as dasd asdasdasdasasdasd sad&nbsp;</p>', NULL, 1, '2025-03-10 15:09:36', 9, 'News & Fact', 0),
(25, 'test', 3, '16,17,18', '<h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'Capture.PNG', 1, '2025-03-10 15:38:08', 9, 'Thoughts & Opinions', 0),
(26, 'test', 2, '10', '<p>sdfasdfadsf</p>', 'Capture.PNG', 1, '2025-03-10 15:07:59', 9, 'News & Fact', 0),
(27, 'test', 3, '18', '<p>sadasd asd</p>', NULL, 1, '2025-03-10 15:08:49', 9, 'Question/help', 0),
(28, 'test', 4, '23', '<p>asdasd as dasd asdasdasdasasdasd sad&nbsp;</p>', NULL, 1, '2025-03-10 15:09:36', 9, 'News & Fact', 21),
(29, 'test', 3, '16,17,18', '<h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'Capture.PNG', 1, '2025-03-10 15:38:08', 9, 'Thoughts & Opinions', 0),
(30, 'test', 2, '10', '<p>sdfasdfadsf</p>', 'Capture.PNG', 1, '2025-03-10 15:07:59', 9, 'News & Fact', 0),
(31, 'test', 3, '18', '<p>sadasd asd</p>', NULL, 1, '2025-03-10 15:08:49', 9, 'Question/help', 1),
(32, 'test', 4, '23', '<p>asdasd as dasd asdasdasdasasdasd sad&nbsp;</p>', NULL, 1, '2025-03-10 15:09:36', 9, 'News & Fact', 1),
(33, 'test', 3, '16,17,18', '<h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'Capture.PNG', 1, '2025-03-10 15:38:08', 9, 'Thoughts & Opinions', 1),
(34, 'test', 2, '10', '<p>sdfasdfadsf</p>', 'Capture.PNG', 1, '2025-03-10 15:07:59', 9, 'News & Fact', 1),
(35, 'test', 3, '18', '<p>sadasd asd</p>', NULL, 1, '2025-03-10 15:08:49', 9, 'Question/help', 3),
(36, 'test', 4, '23', '<p>asdasd as dasd asdasdasdasasdasd sad&nbsp;</p>', NULL, 1, '2025-03-10 15:09:36', 9, 'News & Fact', 0),
(37, 'test', 3, '16,17,18', '<h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'Capture.PNG', 1, '2025-03-10 15:38:08', 9, 'Thoughts & Opinions', 2),
(38, 'test', 2, '10', '<p>sdfasdfadsf</p>', 'Capture.PNG', 1, '2025-03-10 15:07:59', 9, 'News & Fact', 1),
(39, 'test', 3, '18', '<p>sadasd asd</p>', NULL, 1, '2025-03-10 15:08:49', 9, 'Question/help', 2),
(40, 'test', 4, '23', '<p>asdasd as dasd asdasdasdasasdasd sad&nbsp;</p>', NULL, 1, '2025-03-10 15:09:36', 9, 'News & Fact', 1),
(41, 'test', 3, '16,17,18', '<h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'Capture.PNG', 1, '2025-03-10 15:38:08', 9, 'Thoughts & Opinions', 0),
(42, 'test', 2, '10', '<p>sdfasdfadsf</p>', 'Capture.PNG', 1, '2025-03-10 15:07:59', 9, 'News & Fact', 0),
(43, 'test', 3, '18', '<p>sadasd asd</p>', NULL, 1, '2025-03-10 15:08:49', 9, 'Question/help', 0),
(44, 'test', 4, '23', '<p>asdasd as dasd asdasdasdasasdasd sad&nbsp;</p>', NULL, 1, '2025-03-10 15:09:36', 9, 'News & Fact', 0),
(45, 'test', 3, '16,17,18', '<h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'Capture.PNG', 1, '2025-03-10 17:38:08', 9, 'Thoughts & Opinions', 31),
(46, 'hello this is tesing topic', 3, '18', '<h2>What is Lorem Ipsum?</h2><p><strong>Lorem Ipsum</strong> is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p><h2>Why do we use it?</h2><p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p><p><br>&nbsp;</p><h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p><h2>Where can I get some?</h2><p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.</p>', NULL, 1, '2025-03-12 12:33:08', 10, 'Question/help', 26),
(47, 'hello this is tesing topic adf ', 2, '8,9,10,11', '<p>aasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdfaasdf asdf asdf asdf asdf asdf sdf asdfasdfasdf</p>', NULL, 1, '2025-03-12 18:51:02', 9, 'News & Fact', 76),
(48, 'helo new post is here ', 4, '20,21,22,23,24', '<h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'hero.png', 1, '2025-03-12 19:01:08', 11, 'Thoughts & Opinions', 59),
(49, 'hello testing', 1, '2,3', '<p><strong>sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qw</strong>errty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfs<i><strong>dfsdfsdf qwerrty sadfas asdf</strong> </i>asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty <i>sadfas asdf asdfas sdfsdfsd<strong>sdfsdfsdfsdf qwerrty sadfas asdf asdfa</strong>s</i> sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty sadfas asdf asdfas sdfsdfsdsdfsdfsdfsdf qwerrty&nbsp;</p>', NULL, 0, '2025-03-13 11:32:30', 9, 'News & Fact', 2),
(50, 'points topics check', 1, '2', '<p>points topics check</p>', NULL, 1, '2025-03-14 16:21:36', 9, 'News & Fact', 46),
(51, 'This is a test Topic', 3, '18', '<p>This is a test topic</p>', NULL, 1, '2025-03-18 20:50:29', 9, 'News & Fact', 6),
(52, 'whatpedia', 11, '56', '<p>I\'m just testing out the website.</p>', NULL, 1, '2025-04-02 13:14:25', 13, 'News & Fact', 70),
(53, 'Thor', 11, '56,57', '<p><i><strong>Thor</strong></i> is a 2011 American <a href=\"https://en.wikipedia.org/wiki/Superhero_film\">superhero film</a> based on the <a href=\"https://en.wikipedia.org/wiki/Marvel_Comics\">Marvel Comics</a> character <a href=\"https://en.wikipedia.org/wiki/Thor_(Marvel_Comics)\">of the same name</a>. Produced by <a href=\"https://en.wikipedia.org/wiki/Marvel_Studios\">Marvel Studios</a> and distributed by <a href=\"https://en.wikipedia.org/wiki/Paramount_Pictures\">Paramount Pictures</a>,<a href=\"https://en.wikipedia.org/wiki/Thor_(film)#cite_note-Distributor-2\">[a]</a> it is <a href=\"https://en.wikipedia.org/wiki/List_of_Marvel_Cinematic_Universe_films\">the fourth film</a> in the <a href=\"https://en.wikipedia.org/wiki/Marvel_Cinematic_Universe\">Marvel Cinematic Universe</a> (MCU). It was directed by <a href=\"https://en.wikipedia.org/wiki/Kenneth_Branagh\">Kenneth Branagh</a>, written by the writing team of <a href=\"https://en.wikipedia.org/wiki/Ashley_Miller_(screenwriter)\">Ashley Edward Miller</a> and <a href=\"https://en.wikipedia.org/wiki/Zack_Stentz\">Zack Stentz</a> along with <a href=\"https://en.wikipedia.org/wiki/Don_Payne_(writer)\">Don Payne</a>, and stars <a href=\"https://en.wikipedia.org/wiki/Chris_Hemsworth\">Chris Hemsworth</a> as <a href=\"https://en.wikipedia.org/wiki/Thor_(Marvel_Cinematic_Universe)\">the title character</a> alongside <a href=\"https://en.wikipedia.org/wiki/Natalie_Portman\">Natalie Portman</a>, <a href=\"https://en.wikipedia.org/wiki/Tom_Hiddleston\">Tom Hiddleston</a>, <a href=\"https://en.wikipedia.org/wiki/Stellan_Skarsg%C3%A5rd\">Stellan SkarsgÃ¥rd</a>, <a href=\"https://en.wikipedia.org/wiki/Kat_Dennings\">Kat Dennings</a>, <a href=\"https://en.wikipedia.org/wiki/Clark_Gregg\">Clark Gregg</a>, <a href=\"https://en.wikipedia.org/wiki/Colm_Feore\">Colm Feore</a>, <a href=\"https://en.wikipedia.org/wiki/Ray_Stevenson\">Ray Stevenson</a>, <a href=\"https://en.wikipedia.org/wiki/Idris_Elba\">Idris Elba</a>, <a href=\"https://en.wikipedia.org/wiki/Jaimie_Alexander\">Jaimie Alexander</a>, <a href=\"https://en.wikipedia.org/wiki/Rene_Russo\">Rene Russo</a>, and <a href=\"https://en.wikipedia.org/wiki/Anthony_Hopkins\">Anthony Hopkins</a>. After reigniting a dormant war, Thor is banished from <a href=\"https://en.wikipedia.org/wiki/Asgard_(Marvel_Cinematic_Universe)\">Asgard</a> to Earth, stripped of his powers and his hammer <a href=\"https://en.wikipedia.org/wiki/Mjolnir_(Marvel_Cinematic_Universe)\">MjÃ¶lnir</a>. As his brother <a href=\"https://en.wikipedia.org/wiki/Loki_(Marvel_Cinematic_Universe)\">Loki</a> (Hiddleston) plots to take the Asgardian throne, Thor must prove himself worthy.</p><p><a href=\"https://en.wikipedia.org/wiki/Sam_Raimi\">Sam Raimi</a> first developed the concept of a film adaptation based on <i>Thor</i> in 1991, but soon abandoned the project, leaving it in \"<a href=\"https://en.wikipedia.org/wiki/Development_hell\">development hell</a>\" for several years. During this time, the rights were picked up by various film studios until Marvel signed <a href=\"https://en.wikipedia.org/wiki/Mark_Protosevich\">Mark Protosevich</a> to develop the project in 2006, and planned to finance and release it through Paramount. <a href=\"https://en.wikipedia.org/wiki/Matthew_Vaughn\">Matthew Vaughn</a> was assigned to direct the film for a tentative 2010 release. However, after Vaughn was released from his holding deal in 2008, Branagh was approached and the film\'s release was rescheduled to 2011. The main characters were cast in 2009, and principal photography took place in <a href=\"https://en.wikipedia.org/wiki/California\">California</a> and <a href=\"https://en.wikipedia.org/wiki/New_Mexico\">New Mexico</a> from January to May 2010. The film was converted to <a href=\"https://en.wikipedia.org/wiki/3-D_film\">3D</a> in post-production.</p>', 'images (1).jpg', 1, '2025-04-17 19:53:50', 9, 'Thoughts & Opinions', 17),
(54, 'United States', 6, '31', '<p>The <strong>United States of America</strong> (<strong>USA</strong>), also known as the <strong>United States</strong> (<strong>U.S.</strong>) or <strong>America</strong>, is a country located primarily in <a href=\"https://en.wikipedia.org/wiki/North_America\">North America</a>. It is a <a href=\"https://en.wikipedia.org/wiki/Federal_republic\">federal republic</a> of 50 <a href=\"https://en.wikipedia.org/wiki/U.S._state\">states</a> and <a href=\"https://en.wikipedia.org/wiki/Federal_district_of_the_United_States\">the federal capital district</a> of <a href=\"https://en.wikipedia.org/wiki/Washington,_D.C.\">Washington, D.C.</a> The 48 <a href=\"https://en.wikipedia.org/wiki/Contiguous_states\">contiguous states</a> border <a href=\"https://en.wikipedia.org/wiki/Canada\">Canada</a> to the north and <a href=\"https://en.wikipedia.org/wiki/Mexico\">Mexico</a> to the south, with the <a href=\"https://en.wikipedia.org/wiki/Semi-exclave\">semi-exclavic</a> state of <a href=\"https://en.wikipedia.org/wiki/Alaska\">Alaska</a> in the northwest and the <a href=\"https://en.wikipedia.org/wiki/Archipelagic\">archipelagic</a> state of <a href=\"https://en.wikipedia.org/wiki/Hawaii\">Hawaii</a> in the <a href=\"https://en.wikipedia.org/wiki/Pacific_Ocean\">Pacific Ocean</a>. <a href=\"https://en.wikipedia.org/wiki/Indian_country\">Indian country</a> includes 574 <a href=\"https://en.wikipedia.org/wiki/Federally_recognized_tribes\">federally recognized tribes</a> and 326 <a href=\"https://en.wikipedia.org/wiki/Indian_reservation\">Indian reservations</a> with <a href=\"https://en.wikipedia.org/wiki/Tribal_sovereignty_in_the_United_States\">tribal sovereignty rights</a>. The U.S. asserts sovereignty over five <a href=\"https://en.wikipedia.org/wiki/Territories_of_the_United_States\">major island territories</a> and <a href=\"https://en.wikipedia.org/wiki/United_States_Minor_Outlying_Islands\">various uninhabited islands</a> in the Pacific Ocean and the <a href=\"https://en.wikipedia.org/wiki/Caribbean\">Caribbean</a>. It is an ecologically <a href=\"https://en.wikipedia.org/wiki/Megadiverse_country\">megadiverse country</a>, with the world\'s <a href=\"https://en.wikipedia.org/wiki/List_of_countries_and_dependencies_by_area\">third-largest land area</a><a href=\"https://en.wikipedia.org/wiki/United_States#cite_note-largestcountry-15\">[c]</a> and <a href=\"https://en.wikipedia.org/wiki/List_of_countries_and_dependencies_by_population\">third-largest population</a>, exceeding 340 million.<a href=\"https://en.wikipedia.org/wiki/United_States#cite_note-pop_clock-30\">[j]</a></p><p><a href=\"https://en.wikipedia.org/wiki/Paleo-Indians\">Paleo-Indians</a> migrated to North America across the <a href=\"https://en.wikipedia.org/wiki/Bering_land_bridge\">Bering land bridge</a> more than 12,000 years ago, and formed <a href=\"https://en.wikipedia.org/wiki/Native_American_cultures_in_the_United_States\">various cultures</a>. <a href=\"https://en.wikipedia.org/wiki/Spanish_Florida\">Spanish Florida</a>, the first <a href=\"https://en.wikipedia.org/wiki/European_colonization_of_the_Americas\">European colony</a> in what is now the continental U.S., was established in 1513, and later <a href=\"https://en.wikipedia.org/wiki/British_colonization_of_the_Americas\">British colonization</a> led to the first settlement of the <a href=\"https://en.wikipedia.org/wiki/Thirteen_Colonies\">Thirteen Colonies</a> in <a href=\"https://en.wikipedia.org/wiki/Colony_of_Virginia\">Virginia</a> in 1607. Intensive agriculture in the rapidly expanding <a href=\"https://en.wikipedia.org/wiki/Southern_Colonies\">Southern Colonies</a> encouraged the <a href=\"https://en.wikipedia.org/wiki/Slavery_in_the_United_States\">enslavement of Africans</a>. Clashes with the British Crown over taxation and political representation sparked the <a href=\"https://en.wikipedia.org/wiki/American_Revolution\">American Revolution</a>, with test\r\n the <a href=\"https://en.wikipedia.org/wiki/Second_Continental_Congress\">Second Continental Congress</a> formally declaring independence on July 4, 1776. The U.S. emerged victorious from the <a href=\"https://en.wikipedia.org/wiki/American_Revolutionary_War\">American Revolutionary War</a> of 1775 to 1783 and <a href=\"https://en.wikipedia.org/wiki/Manifest_destiny\">expanded westward</a> across North America, dispossessing <a href=\"https://en.wikipedia.org/wiki/Native_Americans_in_the_United_States\">Native Americans</a> during the <a href=\"https://en.wikipedia.org/wiki/American_Indian_Wars\">Indian Wars</a>. The <a href=\"https://en.wikipedia.org/wiki/Louisiana_Purchase\">Louisiana Purchase</a> in 1803 and the end of the <a href=\"https://en.wikipedia.org/wiki/Mexican%E2%80%93American_War\">Mexicanâ€“American War</a> in 1848 saw significant territorial acquisition. As more states were admitted, a Northâ€“South division over slavery led to the secession of the <a href=\"https://en.wikipedia.org/wiki/Confederate_States_of_America\">Confederate States of America</a>, which fought <a href=\"https://en.wikipedia.org/wiki/Union_(American_Civil_War)\">the Union</a> in the <a href=\"https://en.wikipedia.org/wiki/American_Civil_War\">American Civil War</a> of 1861 to 1865. With the Union\'s victory, slavery was abolished nationally. In the late 19th century and early 20th century, the U.S. established itself as an industrial giant and <a href=\"https://en.wikipedia.org/wiki/Great_power\">great power</a> following the <a href=\"https://en.wikipedia.org/wiki/Spanish%E2%80%93American_War\">Spanishâ€“American War</a> and <a href=\"https://en.wikipedia.org/wiki/World_War_I\">World War I</a>. After Japan\'s <a href=\"https://en.wikipedia.org/wiki/Attack_on_Pearl_Harbor\">attack on Pearl Harbor</a> in 1941, the U.S. entered <a href=\"https://en.wikipedia.org/wiki/World_War_II\">World War II</a>; its aftermath left the U.S. and the <a href=\"https://en.wikipedia.org/wiki/Soviet_Union\">Soviet Union</a> as the world\'s <a href=\"https://en.wikipedia.org/wiki/Superpower\">superpowers</a>. During the <a href=\"https://en.wikipedia.org/wiki/Cold_War\">Cold War</a>, both countries struggled for <a href=\"https://en.wikipedia.org/wiki/Ideological_dominance\">ideological dominance</a> and <a href=\"https://en.wikipedia.org/wiki/Sphere_of_influence\">international influence</a>. The Soviet Union\'s collapse and the end of the <a href=\"https://en.wikipedia.org/wiki/Cold_War_(1985%E2%80%931991)\">Cold War</a> in 1991 left the U.S. as the world\'s sole superpower.</p>', 'USA_orthographic.svg.png', 1, '2025-04-17 20:07:55', 11, 'Thoughts & Opinions', 64),
(55, 'Football', 8, '41,45', '<p><strong>Football</strong> is a family of <a href=\"https://en.wikipedia.org/wiki/Team_sport\">team sports</a> that involve, to varying degrees, <a href=\"https://en.wikipedia.org/wiki/Kick_(football)\">kicking</a> a <a href=\"https://en.wikipedia.org/wiki/Football_(ball)\">ball</a> to score a <a href=\"https://en.wikipedia.org/wiki/Goal_(sports)\">goal</a>. Unqualified, <a href=\"https://en.wikipedia.org/wiki/Football_(word)\">the word <i>football</i></a> generally means the form of football that is the most popular where the word is used. Sports commonly called <i>football</i> include <a href=\"https://en.wikipedia.org/wiki/Association_football\">association football</a> (known as <i>soccer</i> in Australia, Canada, South Africa, the United States, and sometimes in Ireland and New Zealand); <a href=\"https://en.wikipedia.org/wiki/Australian_rules_football\">Australian rules football</a>; <a href=\"https://en.wikipedia.org/wiki/Gaelic_football\">Gaelic football</a>; <a href=\"https://en.wikipedia.org/wiki/Gridiron_football\">gridiron football</a> (specifically <a href=\"https://en.wikipedia.org/wiki/American_football\">American football</a>, <a href=\"https://en.wikipedia.org/wiki/Arena_football\">arena football</a>, or <a href=\"https://en.wikipedia.org/wiki/Canadian_football\">Canadian football</a>); <a href=\"https://en.wikipedia.org/wiki/International_rules_football\">International rules football</a>; <a href=\"https://en.wikipedia.org/wiki/Rugby_league\">rugby league football</a>; and <a href=\"https://en.wikipedia.org/wiki/Rugby_union\">rugby union football</a>.<a href=\"https://en.wikipedia.org/wiki/Football#cite_note-1\">[1]</a> These various forms of football share, to varying degrees, common origins and are known as \"<strong>football codes</strong>\".</p><p>There are a number of references to traditional, ancient, or prehistoric ball games played in many different parts of the world.<a href=\"https://en.wikipedia.org/wiki/Football#cite_note-2\">[2]</a><a href=\"https://en.wikipedia.org/wiki/Football#cite_note-3\">[3]</a><a href=\"https://en.wikipedia.org/wiki/Football#cite_note-fifa-or-4\">[4]</a> Contemporary codes of football can be traced back to the codification of <a href=\"https://en.wikipedia.org/wiki/English_public_school_football_games\">these games at English public schools</a> during the 19th century, itself an outgrowth of <a href=\"https://en.wikipedia.org/wiki/Medieval_football\">medieval football</a>.<a href=\"https://en.wikipedia.org/wiki/Football#cite_note-5\">[5]</a><a href=\"https://en.wikipedia.org/wiki/Football#cite_note-6\">[6]</a> The expansion and cultural power of the <a href=\"https://en.wikipedia.org/wiki/British_Empire\">British Empire</a> allowed these rules of football to spread to areas of British influence outside the directly controlled empire.<a href=\"https://en.wikipedia.org/wiki/Football#cite_note-7\">[7]</a> By the end of the 19th century, distinct regional codes were already developing: <a href=\"https://en.wikipedia.org/wiki/Gaelic_football\">Gaelic football</a>, for example, deliberately incorporated the rules of local traditional football games in order to maintain their heritage.<a href=\"https://en.wikipedia.org/wiki/Football#cite_note-8\">[8]</a> In 1888, the <a href=\"https://en.wikipedia.org/wiki/English_Football_League\">Football League</a> was founded in England, becoming the first of many professional football associations. During the 20th century, several of the various kinds of football grew to become some of the most popular <a href=\"https://en.wikipedia.org/wiki/Team_sport\">team sports</a> in the world.</p>', 'Lionel_Messi_Player_of_the_Year_2011.jpg', 1, '2025-04-18 18:53:17', 14, 'Thoughts & Opinions', 22),
(56, 'test', 3, '16,17,18', '<h2>Where does it come from?</h2><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'Capture.PNG', 1, '2025-03-10 17:38:08', 9, 'Thoughts & Opinions', 34),
(57, 'Manchester United F.C.', 8, '41,45', '<p><strong>Manchester United Football Club</strong>, commonly referred to as <strong>Man United</strong> (often stylised as <strong>Man Utd</strong>), is a professional <a href=\"https://en.wikipedia.org/wiki/Association_football\">football</a> club based in <a href=\"https://en.wikipedia.org/wiki/Old_Trafford_(area)\">Old Trafford</a>, Greater Manchester, England. They compete in the <a href=\"https://en.wikipedia.org/wiki/Premier_League\">Premier League</a>, the top tier of <a href=\"https://en.wikipedia.org/wiki/English_football_league_system\">English football</a>. Nicknamed the Red Devils, they were founded as <strong>Newton Heath LYR Football Club</strong> in 1878, but changed their name to Manchester United in 1902. After a spell playing in <a href=\"https://en.wikipedia.org/wiki/Clayton,_Manchester\">Clayton, Manchester</a>, the club moved to their current stadium, <a href=\"https://en.wikipedia.org/wiki/Old_Trafford\">Old Trafford</a>, in 1910.</p><p>Domestically, Manchester United have won a record 20 <a href=\"https://en.wikipedia.org/wiki/List_of_English_football_champions#Total_titles_won\">top-flight league titles</a>, 13 <a href=\"https://en.wikipedia.org/wiki/FA_Cup\">FA Cups</a>, 6 <a href=\"https://en.wikipedia.org/wiki/EFL_Cup\">League Cups</a> and a record 21 <a href=\"https://en.wikipedia.org/wiki/FA_Community_Shield\">FA Community Shields</a>. Additionally, in international football, they have won the <a href=\"https://en.wikipedia.org/wiki/UEFA_Champions_League\">European Cup/UEFA Champions League</a> three times, and the <a href=\"https://en.wikipedia.org/wiki/UEFA_Europa_League\">UEFA Europa League</a>, the <a href=\"https://en.wikipedia.org/wiki/UEFA_Cup_Winners%27_Cup\">UEFA Cup Winners\' Cup</a>, the <a href=\"https://en.wikipedia.org/wiki/UEFA_Super_Cup\">UEFA Super Cup</a>, the <a href=\"https://en.wikipedia.org/wiki/Intercontinental_Cup_(1960%E2%80%932004)\">Intercontinental Cup</a> and the <a href=\"https://en.wikipedia.org/wiki/FIFA_Club_World_Cup\">FIFA Club World Cup</a> once each.<a href=\"https://en.wikipedia.org/wiki/Manchester_United_F.C.#cite_note-skysports.com-7\">[7]</a><a href=\"https://en.wikipedia.org/wiki/Manchester_United_F.C.#cite_note-8\">[8]</a> Appointed as manager in 1945, <a href=\"https://en.wikipedia.org/wiki/Matt_Busby\">Matt Busby</a> built a team with an average age of just 22 nicknamed the <a href=\"https://en.wikipedia.org/wiki/Busby_Babes\">Busby Babes</a> that won successive league titles in the 1950s and became the first English club to compete in the European Cup. Eight players were killed in the <a href=\"https://en.wikipedia.org/wiki/Munich_air_disaster\">Munich air disaster</a>, but Busby rebuilt the team around star players <a href=\"https://en.wikipedia.org/wiki/George_Best\">George Best</a>, <a href=\"https://en.wikipedia.org/wiki/Denis_Law\">Denis Law</a> and <a href=\"https://en.wikipedia.org/wiki/Bobby_Charlton\">Bobby Charlton</a> â€“ known as the United Trinity. They won two more league titles before becoming the first English club to win the European Cup in <a href=\"https://en.wikipedia.org/wiki/1968_European_Cup_final\">1968</a>.</p><p>After Busby\'s retirement, Manchester United were unable to produce sustained success until the arrival of <a href=\"https://en.wikipedia.org/wiki/Alex_Ferguson\">Alex Ferguson</a>, who became the club\'s longest-serving and most successful manager, winning 38 trophies including 13 league titles, five FA Cups and two Champions League titles between 1986 and 2013.<a href=\"https://en.wikipedia.org/wiki/Manchester_United_F.C.#cite_note-9\">[9]</a> In the <a href=\"https://en.wikipedia.org/wiki/1998%E2%80%9399_Manchester_United_F.C._season\">1998â€“99 season</a>, under Ferguson, the club became the first in the history of English football to achieve the continental <a href=\"https://en.wikipedia.org/wiki/Treble_(association_football)\">treble</a> of the Premier League, FA Cup and UEFA Champions League.<a href=\"https://en.wikipedia.org/wiki/Manchester_United_F.C.#cite_note-10\">[10]</a> In winning the UEFA Europa League under <a href=\"https://en.wikipedia.org/wiki/Jos%C3%A9_Mourinho\">JosÃ© Mourinho</a> in <a href=\"https://en.wikipedia.org/wiki/2016%E2%80%9317_Manchester_United_F.C._season\">2016â€“17</a>, they became <a href=\"https://en.wikipedia.org/wiki/UEFA_club_competition_records_and_statistics#List_of_teams_to_have_won_the_three_main_European_club_competitions\">one of five clubs</a> to have won the original three main <a href=\"https://en.wikipedia.org/wiki/UEFA\">UEFA</a> club competitions (the Champions League, Europa League and Cup Winners\' Cup).</p>', 'Manchester_United_FC_crest.svg.png', 1, '2025-04-18 21:46:00', 9, 'Thoughts & Opinions', 3),
(58, 'Cristiano Ronaldo', 8, '41,42,43,44,45', '<p><strong>Cristiano Ronaldo dos Santos Aveiro</strong> (Portuguese pronunciation: <a href=\"https://en.wikipedia.org/wiki/Help:IPA/Portuguese\">[kÉ¾iÊƒËˆtjÉnu ÊÉ”Ëˆnaldu]</a> <a href=\"https://en.wikipedia.org/wiki/File:Cristiano_Ronaldo_name_pronunciation.ogg\">â“˜</a>; born 5 February 1985) is a Portuguese professional <a href=\"https://en.wikipedia.org/wiki/Association_football\">footballer</a> who plays as a <a href=\"https://en.wikipedia.org/wiki/Forward_(association_football)\">forward</a> for and <a href=\"https://en.wikipedia.org/wiki/Captain_(association_football)\">captains</a> both <a href=\"https://en.wikipedia.org/wiki/Saudi_Pro_League\">Saudi Pro League</a> club <a href=\"https://en.wikipedia.org/wiki/Al_Nassr_FC\">Al-Nassr</a> and the <a href=\"https://en.wikipedia.org/wiki/Portugal_national_football_team\">Portugal national team</a>. Nicknamed <strong>CR7</strong>, he is widely regarded as one of the greatest players of all time, and has won numerous <a href=\"https://en.wikipedia.org/wiki/List_of_career_achievements_by_Cristiano_Ronaldo#Individual_honours\">individual accolades</a> throughout <a href=\"https://en.wikipedia.org/wiki/Career_of_Cristiano_Ronaldo\">his professional footballing career</a>, including five <a href=\"https://en.wikipedia.org/wiki/Ballon_d%27Or\">Ballon d\'Or</a> awards, a record three <a href=\"https://en.wikipedia.org/wiki/UEFA_Men%27s_Player_of_the_Year_Award\">UEFA Men\'s Player of the Year Awards</a>, four <a href=\"https://en.wikipedia.org/wiki/European_Golden_Shoe\">European Golden Shoes</a>, and was named five times the <a href=\"https://en.wikipedia.org/wiki/The_Best_FIFA_Men%27s_Player#FIFA_Player_of_the_Year_(including_predecessors)\">world\'s best player</a> by <a href=\"https://en.wikipedia.org/wiki/FIFA\">FIFA</a>.<a href=\"https://en.wikipedia.org/wiki/Cristiano_Ronaldo#cite_note-9\">[note 3]</a> He has won <a href=\"https://en.wikipedia.org/wiki/List_of_career_achievements_by_Cristiano_Ronaldo#Collective_awards\">33 trophies in his career</a>, including seven league titles, five <a href=\"https://en.wikipedia.org/wiki/UEFA_Champions_League\">UEFA Champions Leagues</a> and the <a href=\"https://en.wikipedia.org/wiki/UEFA_European_Championship\">UEFA European Championship</a>. Ronaldo holds the records for most <a href=\"https://en.wikipedia.org/wiki/List_of_UEFA_Champions_League_top_scorers#All-time_top_scorers\">goals</a> (140) and <a href=\"https://en.wikipedia.org/wiki/European_Cup_and_UEFA_Champions_League_records_and_statistics#Most_assists\">assists</a> (42) in the Champions League, <a href=\"https://en.wikipedia.org/wiki/UEFA_European_Championship_top_goalscorers\">goals</a> (14) and assists (8) in the European Championship, and most <a href=\"https://en.wikipedia.org/wiki/List_of_men%27s_footballers_with_100_or_more_international_caps\">international appearances</a> (219) and <a href=\"https://en.wikipedia.org/wiki/List_of_men%27s_footballers_with_50_or_more_international_goals\">international goals</a> (136). He is one of the few players to have made <a href=\"https://en.wikipedia.org/wiki/List_of_men%27s_footballers_with_1,000_or_more_official_appearances\">over 1,200 professional career appearances</a>, the most by an <a href=\"https://en.wikipedia.org/wiki/Outfield\">outfield</a> player, and has scored <a href=\"https://en.wikipedia.org/wiki/List_of_footballers_with_500_or_more_goals\">over 900 official senior career goals</a> for club and country, making him the top goalscorer of all time.<a href=\"https://en.wikipedia.org/wiki/Cristiano_Ronaldo#cite_note-11\">[note 4]</a></p><p>Ronaldo began his senior career with <a href=\"https://en.wikipedia.org/wiki/Sporting_CP\">Sporting CP</a>, before signing with <a href=\"https://en.wikipedia.org/wiki/Manchester_United_F.C.\">Manchester United</a> in 2003, winning the <a href=\"https://en.wikipedia.org/wiki/FA_Cup\">FA Cup</a> in his first season. He went on to become a star player at United, as they won three consecutive <a href=\"https://en.wikipedia.org/wiki/Premier_League\">Premier League</a> titles, the Champions League and the <a href=\"https://en.wikipedia.org/wiki/FIFA_Club_World_Cup\">FIFA Club World Cup</a>; his <a href=\"https://en.wikipedia.org/wiki/2007%E2%80%9308_Manchester_United_F.C._season\">2007-08</a> season earned him his first Ballon d\'Or, aged 23. Ronaldo was the subject of the then-<a href=\"https://en.wikipedia.org/wiki/Most_expensive_association_football_transfer\">most expensive association football transfer</a> when he signed for <a href=\"https://en.wikipedia.org/wiki/Real_Madrid_CF\">Real Madrid</a> in 2009 in a <a href=\"https://en.wikipedia.org/wiki/Transfer_(association_football)\">transfer</a> worth â‚¬94&nbsp;million (Â£80&nbsp;million). He was integral to Madrid becoming a dominant force again, as they won four Champions Leagues from 2014 to 2018, including <a href=\"https://en.wikipedia.org/wiki/La_D%C3%A9cima\"><i>La DÃ©cima</i></a>. He won back-to-back Ballon d\'Or awards in <a href=\"https://en.wikipedia.org/wiki/2013_FIFA_Ballon_d%27Or\">2013</a> and <a href=\"https://en.wikipedia.org/wiki/2014_FIFA_Ballon_d%27Or\">2014</a>, and again in <a href=\"https://en.wikipedia.org/wiki/2016_Ballon_d%27Or\">2016</a> and <a href=\"https://en.wikipedia.org/wiki/2017_Ballon_d%27Or\">2017</a>, and was runner-up three times behind <a href=\"https://en.wikipedia.org/wiki/Lionel_Messi\">Lionel Messi</a>, his perceived <a href=\"https://en.wikipedia.org/wiki/Messi%E2%80%93Ronaldo_rivalry\">career rival</a>. He also became the club\'s <a href=\"https://en.wikipedia.org/wiki/List_of_Real_Madrid_CF_records_and_statistics#Goalscorers\">all-time top goalscorer</a> and finished as the Champions League\'s top scorer for six consecutive seasons between 2012 and 2018. With Madrid, Ronaldo\'s additional titles include two <a href=\"https://en.wikipedia.org/wiki/La_Liga\">La Liga</a> titles, including a record-breaking title win in <a href=\"https://en.wikipedia.org/wiki/2011%E2%80%9312_La_Liga\">2011-12</a>, and two <a href=\"https://en.wikipedia.org/wiki/Copa_del_Rey\">Copas del Rey</a>. In 2018, following issues with the Madrid hierarchy, Ronaldo made a surprise transfer to <a href=\"https://en.wikipedia.org/wiki/Juventus_FC\">Juventus</a> in a transfer worth an initial â‚¬100&nbsp;million (Â£88&nbsp;million). He won several trophies in Italy, including two <a href=\"https://en.wikipedia.org/wiki/Serie_A\">Serie A</a> titles and a <a href=\"https://en.wikipedia.org/wiki/Coppa_Italia\">Coppa Italia</a>, and broke several records for Juventus. He returned to United in 2021; despite a collectively disappointing season, Ronaldo\'s individual performances earned him being included in the <a href=\"https://en.wikipedia.org/wiki/PFA_Team_of_the_Year\">PFA Team of the Year</a> at 37 years old. His contract was terminated in 2022 due to a fall out with the <a href=\"https://en.wikipedia.org/wiki/Erik_ten_Hag\">newly appointed manager</a>, and in 2023 he signed for Al-Nassr, a move that has since been widely credited for revolutionising football in Saudi Arabia.</p>', 'Cristiano_Ronaldo_playing_for_Al_Nassr_FC_against_Persepolis,_September_2023_(cropped).jpg.webp', 1, '2025-04-18 21:54:45', 11, 'News & Fact', 11);
INSERT INTO `topics` (`id`, `topic_title`, `main_category_id`, `sub_category`, `content`, `image_file`, `status`, `created_at`, `user_id`, `topic_type`, `views`) VALUES
(59, 'Microsoft', 12, '62', '<p><strong>Microsoft Corporation</strong> is an American <a href=\"https://en.wikipedia.org/wiki/Multinational_corporation\">multinational corporation</a> and <a href=\"https://en.wikipedia.org/wiki/Technology_company\">technology conglomerate</a> headquartered in <a href=\"https://en.wikipedia.org/wiki/Redmond,_Washington\">Redmond, Washington</a>.<a href=\"https://en.wikipedia.org/wiki/Microsoft#cite_note-2\">[2]</a> Founded in 1975, the company became influential in the <a href=\"https://en.wikipedia.org/wiki/History_of_personal_computers#The_early_1980s_and_home_computers\">rise of personal computers</a> through software like <a href=\"https://en.wikipedia.org/wiki/Windows\">Windows</a>, and the company has since expanded to <a href=\"https://en.wikipedia.org/wiki/Internet\">Internet</a> services, <a href=\"https://en.wikipedia.org/wiki/Cloud_computing\">cloud computing</a>, <a href=\"https://en.wikipedia.org/wiki/Video_gaming\">video gaming</a> and other fields. Microsoft is the <a href=\"https://en.wikipedia.org/wiki/List_of_the_largest_software_companies\">largest software maker</a>, one of the <a href=\"https://en.wikipedia.org/wiki/Trillion-dollar_company\">most valuable</a> public U.S. companies,<a href=\"https://en.wikipedia.org/wiki/Microsoft#cite_note-3\">[a]</a> and one of the <a href=\"https://en.wikipedia.org/wiki/List_of_most_valuable_brands\">most valuable brands</a> globally.</p><p>Microsoft was founded by <a href=\"https://en.wikipedia.org/wiki/Bill_Gates\">Bill Gates</a> and <a href=\"https://en.wikipedia.org/wiki/Paul_Allen\">Paul Allen</a> to develop and sell <a href=\"https://en.wikipedia.org/wiki/BASIC_interpreter\">BASIC interpreters</a> for the <a href=\"https://en.wikipedia.org/wiki/Altair_8800\">Altair 8800</a>. It rose to dominate the personal computer operating system market with <a href=\"https://en.wikipedia.org/wiki/MS-DOS\">MS-DOS</a> in the mid-1980s, followed by Windows. During the 41 years from 1980 to 2021 Microsoft released 9 versions of <a href=\"https://en.wikipedia.org/wiki/MS-DOS\">MS-DOS</a> with a median frequency of 2 years, and 13 versions of Windows with a median frequency of 3 years. The company\'s 1986 <a href=\"https://en.wikipedia.org/wiki/Initial_public_offering\">initial public offering</a> (IPO) and subsequent rise in its share price created three billionaires and an estimated 12,000&nbsp;millionaires among Microsoft employees. Since the 1990s, it has increasingly diversified from the operating system market. <a href=\"https://en.wikipedia.org/wiki/Steve_Ballmer\">Steve Ballmer</a> replaced Gates as CEO in 2000. He oversaw the then-largest of <a href=\"https://en.wikipedia.org/wiki/List_of_mergers_and_acquisitions_by_Microsoft\">Microsoft\'s corporate acquisitions</a> in <a href=\"https://en.wikipedia.org/wiki/Skype_Technologies\">Skype Technologies</a> in 2011,<a href=\"https://en.wikipedia.org/wiki/Microsoft#cite_note-4\">[3]</a> and an increased focus on hardware<a href=\"https://en.wikipedia.org/wiki/Microsoft#cite_note-5\">[4]</a><a href=\"https://en.wikipedia.org/wiki/Microsoft#cite_note-6\">[5]</a> that led to its first in-house PC line, the <a href=\"https://en.wikipedia.org/wiki/Microsoft_Surface\">Surface</a>, in 2012, and the formation of <a href=\"https://en.wikipedia.org/wiki/Microsoft_Mobile\">Microsoft Mobile</a> through <a href=\"https://en.wikipedia.org/wiki/Nokia\">Nokia</a>. Since <a href=\"https://en.wikipedia.org/wiki/Satya_Nadella\">Satya Nadella</a> took over as CEO in 2014, the company has changed focus towards <a href=\"https://en.wikipedia.org/wiki/Cloud_computing\">cloud computing</a>,<a href=\"https://en.wikipedia.org/wiki/Microsoft#cite_note-7\">[6]</a><a href=\"https://en.wikipedia.org/wiki/Microsoft#cite_note-8\">[7]</a> as well as its large acquisition of <a href=\"https://en.wikipedia.org/wiki/LinkedIn\">LinkedIn</a> for $26.2&nbsp;billion in 2016.<a href=\"https://en.wikipedia.org/wiki/Microsoft#cite_note-9\">[8]</a> Under Nadella\'s direction, the company has also expanded its video gaming business to support the <a href=\"https://en.wikipedia.org/wiki/Xbox\">Xbox</a> brand, establishing the <a href=\"https://en.wikipedia.org/wiki/Microsoft_Gaming\">Microsoft Gaming</a> division in 2022 and <a href=\"https://en.wikipedia.org/wiki/Acquisition_of_Activision_Blizzard_by_Microsoft\">acquiring</a> <a href=\"https://en.wikipedia.org/wiki/Activision_Blizzard\">Activision Blizzard</a> for $68.7 billion in 2023.<a href=\"https://en.wikipedia.org/wiki/Microsoft#cite_note-10\">[9]</a></p><p>Microsoft has been market-dominant in the <a href=\"https://en.wikipedia.org/wiki/IBM_PC%E2%80%93compatible\">IBM PCâ€“compatible</a> operating system market and the office software suite market since the 1990s. Its best-known software products are the Windows line of <a href=\"https://en.wikipedia.org/wiki/List_of_Microsoft_operating_systems\">operating systems</a> and the <a href=\"https://en.wikipedia.org/wiki/Microsoft_Office\">Microsoft Office</a> and <a href=\"https://en.wikipedia.org/wiki/Microsoft_365\">Microsoft 365</a> suite of productivity applications, which most notably include the <a href=\"https://en.wikipedia.org/wiki/Microsoft_Word\">Word</a> word processor and <a href=\"https://en.wikipedia.org/wiki/Microsoft_Excel\">Excel</a> spreadsheet editor. Its flagship <a href=\"https://en.wikipedia.org/wiki/List_of_Microsoft_hardware\">hardware products</a> are the Surface lineup of personal computers and <a href=\"https://en.wikipedia.org/wiki/Xbox\">Xbox</a> video game consoles, the latter of which includes the <a href=\"https://en.wikipedia.org/wiki/Xbox_network\">Xbox network</a>; the company also provides a range of consumer Internet services such as <a href=\"https://en.wikipedia.org/wiki/Microsoft_Bing\">Bing</a> web search, the <a href=\"https://en.wikipedia.org/wiki/MSN\">MSN</a> web portal, the <a href=\"https://en.wikipedia.org/wiki/Outlook.com\">Outlook.com</a> (<a href=\"https://en.wikipedia.org/wiki/Hotmail\">Hotmail</a>) email service and the <a href=\"https://en.wikipedia.org/wiki/Microsoft_Store\">Microsoft Store</a>. In the enterprise and development fields, Microsoft most notably provides the <a href=\"https://en.wikipedia.org/wiki/Microsoft_Azure\">Azure</a> <a href=\"https://en.wikipedia.org/wiki/Cloud_computing\">cloud computing</a> platform, <a href=\"https://en.wikipedia.org/wiki/Microsoft_SQL_Server\">Microsoft SQL Server</a> database software, and <a href=\"https://en.wikipedia.org/wiki/Visual_Studio\">Visual Studio</a>.</p>', NULL, 1, '2025-04-21 16:07:02', 14, 'News & Fact', 22);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `status` int(1) DEFAULT 1,
  `role` varchar(20) DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `phone` varchar(255) NOT NULL,
  `image` text NOT NULL,
  `level` varchar(1000) NOT NULL,
  `points` varchar(255) NOT NULL DEFAULT '0',
  `betch_id` int(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `first_name`, `last_name`, `status`, `role`, `created_at`, `updated_at`, `phone`, `image`, `level`, `points`, `betch_id`) VALUES
(1, 'admin', 'admin@admin.com', 'admin', 'Admin', 'User', 1, 'admin', '2025-03-05 17:52:00', '2025-03-18 13:39:15', '', '', '', '', NULL),
(9, '', 'kazi.mustafa95@gmail.com', 'test', 'mustafa', 'kazi', 1, 'user', '2025-03-10 12:48:37', '2025-04-18 21:49:22', '03123236521', 'image10.jpg', '3', '1285.1', 1),
(10, '', 'muhammadmaz@gmail.com', 'test', 'muhammad', 'maaz', 1, 'user', '2025-03-12 12:37:29', '2025-03-18 15:18:23', '1234567898', '67d18009bb5173.55217470.jpg', '1', '31', 1),
(11, '', 'testing@testing.com', 'test', 'testing', 'testing', 1, 'user', '2025-03-12 18:53:11', '2025-04-21 18:00:18', '123456789', 'image01.jpg', '1', '-4551.8', 1),
(12, '', 'testttt@test.com', 'test', 'test', 'test', 1, 'user', '2025-03-18 13:37:55', '2025-03-18 13:37:55', '123456789', '67d97733e40289.01039793.png', '1', '0', 1),
(13, '', 'danny.kilmer@yahoo.com', 'Remlik1157', 'Dan', 'Able', 1, 'user', '2025-04-02 13:11:27', '2025-04-07 22:24:50', '7173157098', '67ed377fbe3cf2.41472419.png', '2', '200', 1),
(14, '', 'daniel@gmail.com', 'daniel.123', 'Daniel', 'Sams', 1, 'user', '2025-04-18 18:50:18', '2025-04-21 18:01:30', '123456789', '68029eea301dd4.16427168.jpg', '2', '411.1', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `betches`
--
ALTER TABLE `betches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `discussion`
--
ALTER TABLE `discussion`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `followers`
--
ALTER TABLE `followers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `main_categories`
--
ALTER TABLE `main_categories`
  ADD PRIMARY KEY (`main_category_id`);

--
-- Indexes for table `points`
--
ALTER TABLE `points`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reactions`
--
ALTER TABLE `reactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `save_for_leter`
--
ALTER TABLE `save_for_leter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`subcategory_id`),
  ADD KEY `main_category_id` (`main_category_id`);

--
-- Indexes for table `topics`
--
ALTER TABLE `topics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `main_category_id` (`main_category_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `betches`
--
ALTER TABLE `betches`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `discussion`
--
ALTER TABLE `discussion`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `followers`
--
ALTER TABLE `followers`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `main_categories`
--
ALTER TABLE `main_categories`
  MODIFY `main_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `points`
--
ALTER TABLE `points`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=197;

--
-- AUTO_INCREMENT for table `reactions`
--
ALTER TABLE `reactions`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `save_for_leter`
--
ALTER TABLE `save_for_leter`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `topics`
--
ALTER TABLE `topics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`main_category_id`) REFERENCES `main_categories` (`main_category_id`);

--
-- Constraints for table `topics`
--
ALTER TABLE `topics`
  ADD CONSTRAINT `topics_ibfk_1` FOREIGN KEY (`main_category_id`) REFERENCES `main_categories` (`main_category_id`),
  ADD CONSTRAINT `topics_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
