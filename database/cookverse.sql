-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2025 at 10:58 AM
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
-- Database: `cookverse`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `user_key` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rating` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `user_key`, `recipe_id`, `content`, `created_at`, `rating`) VALUES
(1, 7, 6, 'hi', '2025-04-12 17:26:28', 0),
(2, 7, 6, 'r', '2025-04-12 17:27:09', 0),
(5, 7, 6, 'Nice recipe ! ', '2025-04-15 12:27:26', 2),
(6, 7, 6, 'Would like to try it', '2025-04-15 12:28:07', 5),
(7, 7, 6, 'good', '2025-04-15 12:39:50', 2),
(8, 7, 6, 'Delicious !\\r\\n', '2025-04-15 15:25:39', 2),
(9, 7, 6, 'g\\r\\nl', '2025-04-15 15:26:57', 1),
(10, 7, 6, 'r\\r\\np', '2025-04-15 15:31:27', 2),
(11, 7, 6, 'UUU\\r\\nlp', '2025-04-15 15:35:28', 1),
(12, 7, 6, 'Hi\\r\\nhlo', '2025-04-15 15:37:10', 4),
(13, 7, 5, 'gg', '2025-04-16 13:09:32', 2);

-- --------------------------------------------------------

--
-- Table structure for table `competitions`
--

CREATE TABLE `competitions` (
  `comp_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `date_record` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `competitions`
--

INSERT INTO `competitions` (`comp_id`, `title`, `description`, `start_date`, `end_date`, `date_record`) VALUES
(2, 'Good', 'this is good competition', '2025-04-04', '2025-04-05', '2025-04-03 20:51:47'),
(4, 'Bryan', 'this is good competition', '2025-04-08', '2025-04-15', '2025-04-04 19:25:43');

-- --------------------------------------------------------

--
-- Table structure for table `competitions_entries`
--

CREATE TABLE `competitions_entries` (
  `entry_id` int(11) NOT NULL,
  `recipe_name` varchar(255) NOT NULL,
  `recipe_description` text NOT NULL,
  `recipe_ingredients` text NOT NULL,
  `recipe_image` varchar(255) NOT NULL,
  `date_record` datetime NOT NULL,
  `user_key` int(11) NOT NULL,
  `comp_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `competitions_entries`
--

INSERT INTO `competitions_entries` (`entry_id`, `recipe_name`, `recipe_description`, `recipe_ingredients`, `recipe_image`, `date_record`, `user_key`, `comp_id`, `recipe_id`) VALUES
(1, 'Good recipe', 'hihi', '5g meat', 'wp5188719.jpg', '2025-04-04 17:30:20', 5, 2, 1),
(2, 'Good recipe', 'hihi', '5g meat', 'wp5188719.jpg', '2025-04-04 17:30:29', 5, 2, 1),
(3, 'Bad recipe', 'haha', 'not good one', 'Use Case.jpg', '2025-04-04 19:14:26', 5, 2, 1),
(4, 'I love this', 'this is good recipe', '5g meat', 'Use Case.jpg', '2025-04-04 19:27:54', 5, 4, 1),
(5, 'kuih', 'kuih', 'kuih', 'dfd0.jpg', '2025-04-04 19:28:26', 5, 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `discussions`
--

CREATE TABLE `discussions` (
  `discussion_id` int(11) NOT NULL,
  `user_key` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discussions`
--

INSERT INTO `discussions` (`discussion_id`, `user_key`, `title`, `content`, `created_at`, `modified_at`) VALUES
(3, 7, 'Nice Food', 'Delicious Malaysian Cuisine', '2025-04-15 16:49:55', NULL),
(4, 7, 'Laksa', 'Delicious', '2025-04-15 16:53:07', '2025-04-16 15:58:36'),
(12, 8, 'UUUu', 'Ki', '2025-04-15 17:52:06', '2025-04-16 02:23:14'),
(13, 7, 'Niice', 'gr', '2025-04-16 08:01:48', '2025-04-16 16:58:51');

-- --------------------------------------------------------

--
-- Table structure for table `discussion_comments`
--

CREATE TABLE `discussion_comments` (
  `dis_comment_id` int(11) NOT NULL,
  `user_key` int(11) NOT NULL,
  `discussion_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `parent_comment_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discussion_comments`
--

INSERT INTO `discussion_comments` (`dis_comment_id`, `user_key`, `discussion_id`, `content`, `created_at`, `parent_comment_id`) VALUES
(9, 8, 12, 'hi', '2025-04-15 18:33:10', NULL),
(10, 8, 12, 'ogood', '2025-04-15 18:33:17', 9),
(11, 7, 4, 'hi ', '2025-04-16 07:58:56', NULL),
(12, 7, 13, 'hihi', '2025-04-16 13:27:43', NULL),
(13, 10, 13, 'hello', '2025-04-16 13:28:25', 12);

-- --------------------------------------------------------

--
-- Table structure for table `discussion_media`
--

CREATE TABLE `discussion_media` (
  `media_id` int(11) NOT NULL,
  `media_type` varchar(255) NOT NULL,
  `media_path` varchar(255) NOT NULL,
  `discussion_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discussion_media`
--

INSERT INTO `discussion_media` (`media_id`, `media_type`, `media_path`, `discussion_id`) VALUES
(7, 'image', '67fea326100e2_2d4a1727f32f8ecdfc5bdec49cce4b08.jpg', 12),
(9, 'video', '67fea3261664a_8月4日.mp4', 12),
(10, 'image', '67ff58eeda692_2d4a1727f32f8ecdfc5bdec49cce4b08.jpg', 4),
(11, 'image', '67ff58eedb478_back design.jpg', 4),
(12, 'video', '67ff58eedb9e3_8月4日.mp4', 4),
(13, 'image', '67ff63ec1dcd2_MathPlay_icon.png', 13),
(15, 'video', '67ff63ec1e5b4_8月4日.mp4', 13),
(16, 'video', '67ff63ec1e902_cfmoto_demo.mp4', 13);

-- --------------------------------------------------------

--
-- Table structure for table `meal_plan`
--

CREATE TABLE `meal_plan` (
  `meal_plan_id` int(11) NOT NULL,
  `meal_plan_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `updated_at` date NOT NULL DEFAULT current_timestamp(),
  `user_key` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_plan`
--

INSERT INTO `meal_plan` (`meal_plan_id`, `meal_plan_name`, `description`, `created_at`, `updated_at`, `user_key`) VALUES
(1, 'Lunch(Monday)', NULL, '2025-04-17', '2025-04-17', 4),
(2, 'Dinner(Monday)', NULL, '2025-04-17', '2025-04-17', 4);

-- --------------------------------------------------------

--
-- Table structure for table `meal_plan_recipes`
--

CREATE TABLE `meal_plan_recipes` (
  `meal_plan_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `number_of_recipes` int(11) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal_plan_recipes`
--

INSERT INTO `meal_plan_recipes` (`meal_plan_id`, `recipe_id`, `number_of_recipes`, `description`) VALUES
(1, 2, 1, 'More healthy'),
(2, 3, 1, 'Cheaper');

-- --------------------------------------------------------

--
-- Table structure for table `preparation_steps`
--

CREATE TABLE `preparation_steps` (
  `step_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `step_instruction` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `preparation_steps`
--

INSERT INTO `preparation_steps` (`step_id`, `recipe_id`, `step_instruction`) VALUES
(1, 2, 'Put some oil into the plate'),
(2, 2, 'Put in rice'),
(3, 3, 'Put some butter into the plate'),
(4, 3, 'Put the bun on pan'),
(5, 4, 'Put some oil into the pan'),
(21, 1, 'Put some butter into the plate'),
(22, 5, 'Put some oil into the pan'),
(23, 5, 'Put some butter into the plate'),
(87, 6, 'prepare'),
(88, 6, 'cook'),
(89, 6, 'ok'),
(90, 6, 'll'),
(91, 7, 'Light up the fire'),
(92, 7, 'Put the satay on the fire'),
(104, 9, 'Put some oil into the pan'),
(105, 9, 'put the noodles into the pan'),
(106, 8, 'Put some oil into the pan'),
(107, 8, 'Put in the noodles'),
(108, 8, 'Pour the egg into the pan');

-- --------------------------------------------------------

--
-- Table structure for table `recipe`
--

CREATE TABLE `recipe` (
  `recipe_id` int(11) NOT NULL,
  `user_key` int(11) NOT NULL,
  `recipe_title` varchar(255) NOT NULL,
  `recipe_description` text NOT NULL,
  `cuisine_type` enum('Malay','India','Chinese','') NOT NULL,
  `difficulty_level` enum('1','2','3','4','5') NOT NULL,
  `cooking_time` varchar(50) NOT NULL,
  `servings_size` int(25) NOT NULL,
  `ingredient` text NOT NULL,
  `recipe_image` text NOT NULL,
  `recipe_video` text NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `recipe_status` enum('ACTIVE','DELETED') NOT NULL DEFAULT 'ACTIVE',
  `recipe_deleted` enum('Y','N') NOT NULL DEFAULT 'N',
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipe`
--

INSERT INTO `recipe` (`recipe_id`, `user_key`, `recipe_title`, `recipe_description`, `cuisine_type`, `difficulty_level`, `cooking_time`, `servings_size`, `ingredient`, `recipe_image`, `recipe_video`, `created_at`, `created_by`, `updated_at`, `updated_by`, `recipe_status`, `recipe_deleted`, `deleted_at`, `deleted_by`) VALUES
(1, 4, 'Roti Canai', 'A food', 'India', '5', '15 minutes', 4, 'flour, sugar', '../asset/Image/back design.jpg', '../asset/Videos/cfmoto_demo.mp4', '2025-04-05 09:01:45', 4, '2025-04-11 02:18:24', 1, 'ACTIVE', 'N', NULL, NULL),
(2, 4, 'Nasi Goreng', 'A food', 'Chinese', '2', '20 minutes', 1, 'rice, egg', '../asset/Image/YICHUAN 4.0 NEW CH4PTER.png', '../asset/Videos/cfmoto_demo.mp4', '2025-04-05 10:27:51', 4, '0000-00-00 00:00:00', NULL, 'ACTIVE', 'N', NULL, NULL),
(3, 4, 'Roti Canai', 'famous food', 'India', '4', '25 minutes', 6, 'flour, rice, butter', '../asset/Image/ChatGPT_Image_Apr_6_2025_07_01_52_PM.png', '../asset/Videos/cfmoto_demo.mp4', '2025-04-10 21:37:38', 4, '0000-00-00 00:00:00', NULL, 'ACTIVE', 'N', NULL, NULL),
(4, 4, 'Nasi Goreng', 'ceiuchbheoucnj', 'Chinese', '4', '40 minutes', 4, 'flour', '../asset/Image/MathPlay_icon.png', '../asset/Videos/Guee Zi Qi.mp4, ../asset/Videos/product strategy.mp4', '2025-04-10 22:59:03', 4, '0000-00-00 00:00:00', NULL, 'ACTIVE', 'N', NULL, NULL),
(5, 5, 'Nasi Goreng', 'fooodv', 'Malay', '3', '20 minutes', 5, 'rice, flour', '../asset/Image/MathPlay_icon.png', '../asset/Videos/cfmoto_demo.mp4', '2025-04-12 16:54:01', 5, '0000-00-00 00:00:00', NULL, 'ACTIVE', 'N', NULL, NULL),
(6, 7, 'Asam Laksa', 'Asam Laksa', 'Chinese', '4', '3', 1, 'Fish, egg', '../uploads/images/67ffac74e4b20-th.jpeg', '../uploads/videos/67ffac74e52c6-Language Translation and Pronunciation - Google Chrome 2024-08-04 01-22-28.mp4', '2025-04-12 21:43:26', 7, '2025-04-16 21:11:29', 7, 'ACTIVE', 'N', NULL, NULL),
(7, 4, 'Satay', 'A famous food in Malaysia', 'Malay', '1', '30 minutes', 5, 'meat, cucumber, onion, sambal', '../asset/Image/satay.jpeg', '../asset/Videos/cfmoto_demo.mp4', '2025-04-17 15:22:35', 4, '2025-04-17 16:05:24', 1, 'DELETED', 'Y', '2025-04-17 16:05:24', 1),
(8, 4, 'Char Keow Teow', 'A type of Chinese food', 'Chinese', '2', '15 minutes', 1, 'noodles, eggs, onion', '../asset/Image/char_keow_teoy.jpeg', '../asset/Videos/cfmoto_demo.mp4', '2025-04-17 15:32:12', 4, '2025-04-17 16:05:09', 1, 'ACTIVE', 'N', NULL, NULL),
(9, 4, 'Char Keow Teow', 'A chinese food', 'Chinese', '4', '30 minutes', 5, 'noodles, meat, prawn', '../asset/Image/char_keow_teoy.jpeg', '../asset/Videos/cfmoto_demo.mp4', '2025-04-17 16:03:36', 4, '0000-00-00 00:00:00', NULL, 'ACTIVE', 'N', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_key` int(11) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(150) NOT NULL,
  `user_type` int(11) NOT NULL,
  `user_status` enum('ACTIVATED','DELETED','DEACTIVATED') NOT NULL DEFAULT 'ACTIVATED',
  `user_deleted` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_key`, `user_password`, `user_name`, `user_email`, `user_type`, `user_status`, `user_deleted`) VALUES
(1, '21232f297a57a5a743894a0e4a801fc3', 'admin', 'admin@gmail.com', 1, 'ACTIVATED', 'N'),
(2, '202cb962ac59075b964b07152d234b70', 'tt', 'tt@gmail.com', 2, 'ACTIVATED', 'N'),
(3, '900150983cd24fb0d6963f7d28e17f72', '2103101', 'ggg@gmail.com', 1, 'ACTIVATED', 'N'),
(4, '202cb962ac59075b964b07152d234b70', 'tommyheah613', 'tommy@gmail.com', 2, 'ACTIVATED', 'N'),
(5, '81dc9bdb52d04dc20036dbd8313ed055', 'bryan', 'bryan@gmail.com', 1, 'ACTIVATED', 'N'),
(6, '81dc9bdb52d04dc20036dbd8313ed055', 'kriss', 'kriss@gmail.com', 2, 'ACTIVATED', 'N'),
(7, '81dc9bdb52d04dc20036dbd8313ed055', 'aa', 'xyz61586@gmail.com', 2, 'ACTIVATED', 'N'),
(8, 'd41d8cd98f00b204e9800998ecf8427e', 'bb', 'xyz61586@gmail.com', 2, 'ACTIVATED', 'N'),
(10, '81dc9bdb52d04dc20036dbd8313ed055', 'cc', 'xya61586@gmail.com', 2, 'ACTIVATED', 'N'),
(11, 'e2fc714c4727ee9395f324cd2e7f331f', 'abc', 'abc@gmail.com', 2, 'DELETED', 'Y'),
(12, '900150983cd24fb0d6963f7d28e17f72', 'test', 'test@gmail.com', 2, 'DELETED', 'Y'),
(13, '202cb962ac59075b964b07152d234b70', 'test1', 'test1@gmail.com', 2, 'DELETED', 'Y'),
(14, '900150983cd24fb0d6963f7d28e17f72', '2103101', '2103101@gmail.com', 2, 'DELETED', 'Y'),
(15, '2e65f2f2fdaf6c699b223c61b1b5ab89', 'test123', 'test123@gmail.com', 1, 'DELETED', 'Y'),
(16, '900150983cd24fb0d6963f7d28e17f72', 'test12', 'test12@gmail.com', 2, 'ACTIVATED', 'N'),
(17, '098f6bcd4621d373cade4e832627b4f6', 'test', 'test@gmail.com', 1, 'DELETED', 'Y'),
(18, '202cb962ac59075b964b07152d234b70', 'dd', 'dd@gmail.com', 1, 'ACTIVATED', 'N');

-- --------------------------------------------------------

--
-- Table structure for table `user_type`
--

CREATE TABLE `user_type` (
  `user_type_key` int(11) NOT NULL,
  `user_type_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_type`
--

INSERT INTO `user_type` (`user_type_key`, `user_type_name`) VALUES
(1, 'Admin'),
(2, 'User');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `vote_id` int(11) NOT NULL,
  `user_key` int(11) NOT NULL,
  `entry_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`vote_id`, `user_key`, `entry_id`) VALUES
(0, 5, 1),
(0, 5, 2),
(0, 5, 1),
(0, 5, 1),
(0, 5, 1),
(0, 5, 1),
(0, 5, 3),
(0, 5, 4),
(0, 6, 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_key` (`user_key`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- Indexes for table `competitions`
--
ALTER TABLE `competitions`
  ADD PRIMARY KEY (`comp_id`);

--
-- Indexes for table `competitions_entries`
--
ALTER TABLE `competitions_entries`
  ADD PRIMARY KEY (`entry_id`),
  ADD KEY `comp_id` (`comp_id`),
  ADD KEY `user_key` (`user_key`);

--
-- Indexes for table `discussions`
--
ALTER TABLE `discussions`
  ADD PRIMARY KEY (`discussion_id`),
  ADD KEY `user_key` (`user_key`);

--
-- Indexes for table `discussion_comments`
--
ALTER TABLE `discussion_comments`
  ADD PRIMARY KEY (`dis_comment_id`),
  ADD KEY `fk_dis_parent_comment` (`parent_comment_id`),
  ADD KEY `discussion_id` (`discussion_id`);

--
-- Indexes for table `discussion_media`
--
ALTER TABLE `discussion_media`
  ADD PRIMARY KEY (`media_id`),
  ADD KEY `discussion_id` (`discussion_id`);

--
-- Indexes for table `meal_plan`
--
ALTER TABLE `meal_plan`
  ADD PRIMARY KEY (`meal_plan_id`),
  ADD KEY `user_key` (`user_key`);

--
-- Indexes for table `meal_plan_recipes`
--
ALTER TABLE `meal_plan_recipes`
  ADD PRIMARY KEY (`meal_plan_id`,`recipe_id`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- Indexes for table `preparation_steps`
--
ALTER TABLE `preparation_steps`
  ADD PRIMARY KEY (`step_id`);

--
-- Indexes for table `recipe`
--
ALTER TABLE `recipe`
  ADD PRIMARY KEY (`recipe_id`),
  ADD KEY `user_key` (`user_key`),
  ADD KEY `created_by_user` (`created_by`),
  ADD KEY `updated_by_user` (`updated_by`),
  ADD KEY `deleted_by_user` (`deleted_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_key`),
  ADD KEY `user_type` (`user_type`);

--
-- Indexes for table `user_type`
--
ALTER TABLE `user_type`
  ADD PRIMARY KEY (`user_type_key`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD KEY `user_key` (`user_key`),
  ADD KEY `entry_id` (`entry_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `competitions`
--
ALTER TABLE `competitions`
  MODIFY `comp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `competitions_entries`
--
ALTER TABLE `competitions_entries`
  MODIFY `entry_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `discussions`
--
ALTER TABLE `discussions`
  MODIFY `discussion_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `discussion_comments`
--
ALTER TABLE `discussion_comments`
  MODIFY `dis_comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `discussion_media`
--
ALTER TABLE `discussion_media`
  MODIFY `media_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `meal_plan`
--
ALTER TABLE `meal_plan`
  MODIFY `meal_plan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `preparation_steps`
--
ALTER TABLE `preparation_steps`
  MODIFY `step_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `recipe`
--
ALTER TABLE `recipe`
  MODIFY `recipe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_key` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `user_type`
--
ALTER TABLE `user_type`
  MODIFY `user_type_key` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_key`) REFERENCES `users` (`user_key`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipe` (`recipe_id`) ON DELETE CASCADE;

--
-- Constraints for table `competitions_entries`
--
ALTER TABLE `competitions_entries`
  ADD CONSTRAINT `competitions_entries_ibfk_1` FOREIGN KEY (`comp_id`) REFERENCES `competitions` (`comp_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `competitions_entries_ibfk_2` FOREIGN KEY (`user_key`) REFERENCES `users` (`user_key`);

--
-- Constraints for table `discussions`
--
ALTER TABLE `discussions`
  ADD CONSTRAINT `discussions_ibfk_1` FOREIGN KEY (`user_key`) REFERENCES `users` (`user_key`) ON DELETE CASCADE;

--
-- Constraints for table `discussion_comments`
--
ALTER TABLE `discussion_comments`
  ADD CONSTRAINT `discussion_comments_ibfk_1` FOREIGN KEY (`discussion_id`) REFERENCES `discussions` (`discussion_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_dis_parent_comment` FOREIGN KEY (`parent_comment_id`) REFERENCES `discussion_comments` (`dis_comment_id`) ON DELETE CASCADE;

--
-- Constraints for table `discussion_media`
--
ALTER TABLE `discussion_media`
  ADD CONSTRAINT `discussion_media_ibfk_1` FOREIGN KEY (`discussion_id`) REFERENCES `discussions` (`discussion_id`) ON DELETE CASCADE;

--
-- Constraints for table `meal_plan`
--
ALTER TABLE `meal_plan`
  ADD CONSTRAINT `meal_plan_ibfk_1` FOREIGN KEY (`user_key`) REFERENCES `users` (`user_key`) ON DELETE CASCADE;

--
-- Constraints for table `meal_plan_recipes`
--
ALTER TABLE `meal_plan_recipes`
  ADD CONSTRAINT `meal_plan_recipes_ibfk_1` FOREIGN KEY (`meal_plan_id`) REFERENCES `meal_plan` (`meal_plan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meal_plan_recipes_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipe` (`recipe_id`) ON DELETE CASCADE;

--
-- Constraints for table `recipe`
--
ALTER TABLE `recipe`
  ADD CONSTRAINT `created_by_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_key`),
  ADD CONSTRAINT `deleted_by_user` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`user_key`),
  ADD CONSTRAINT `updated_by_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`user_key`),
  ADD CONSTRAINT `user_key` FOREIGN KEY (`user_key`) REFERENCES `users` (`user_key`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `user_type` FOREIGN KEY (`user_type`) REFERENCES `user_type` (`user_type_key`);

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`user_key`) REFERENCES `users` (`user_key`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`entry_id`) REFERENCES `competitions_entries` (`entry_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
