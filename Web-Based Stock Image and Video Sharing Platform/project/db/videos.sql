-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 03:32 PM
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
-- Database: `videos`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `description` varchar(255) NOT NULL DEFAULT '',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `description`, `is_active`, `created_at`) VALUES
(1, 'Nature', 'Landscapes, plants, and wildlife', 1, '2026-12-16 12:42:31'),
(2, 'People', 'Portraits and everyday moments', 1, '2026-12-16 12:42:31'),
(3, 'Architecture', 'Buildings and designed spaces', 1, '2026-12-16 12:42:31'),
(4, 'Food', 'Meals, ingredients, and drinks', 1, '2026-12-16 12:42:31'),
(5, 'Travel', 'Places and journeys', 1, '2026-12-16 12:42:31'),
(6, 'Technology', 'Devices and digital life', 1, '2026-12-16 12:42:31');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `fav_id` int(11) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `media_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `media_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`user_id`, `media_id`, `created_at`) VALUES
(5, 1, '2026-12-17 14:58:37'),
(16, 1, '2026-12-17 15:00:08');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `media_type` enum('image','video') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `views_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `downloads_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `likes_count` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pending','approved','rejected','hidden') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `user_id`, `category_id`, `title`, `description`, `media_type`, `file_path`, `views_count`, `downloads_count`, `likes_count`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Fairy Medows', 'Fairy Meadows (locally known as Joot) is a high-altitude alpine grassland plateau at about 3,300 meters (10,800 ft) in Pakistan Gilgit-Baltistan region, best known as the trekking launchpad facing Nanga Parbat.', 'image', 'media/images/fairy-medows.jpg', 25, 1, 2, 0, 'approved', '2026-12-17 10:10:34', '2026-12-18 13:28:25'),
(2, 8, 6, 'Parahraphs in HTML', 'An HTML paragraph is defined using the <p> tag, which creates a distinct block of text that automatically starts on a new line with default spacing (margin) above and below it', 'video', 'media/videos/Paragraphs.mp4', 3, 1, 0, 0, 'approved', '2026-12-18 14:14:17', '2026-12-18 14:17:31');

-- --------------------------------------------------------

--
-- Table structure for table `media_downloads`
--

CREATE TABLE `media_downloads` (
  `download_id` bigint(20) UNSIGNED NOT NULL,
  `media_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `downloaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_tags`
--

CREATE TABLE `media_tags` (
  `media_id` int(10) UNSIGNED NOT NULL,
  `tag_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media_tags`
--

INSERT INTO `media_tags` (`media_id`, `tag_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 4),
(2, 5),
(2, 6);

-- --------------------------------------------------------

--
-- Table structure for table `media_views`
--

CREATE TABLE `media_views` (
  `view_id` bigint(20) UNSIGNED NOT NULL,
  `media_id` int(10) UNSIGNED NOT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `token_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `biography` varchar(500) NOT NULL DEFAULT '',
  `profile_picture` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`user_id`, `biography`, `profile_picture`, `updated_at`) VALUES
(1, 'System administrator account.', 'https://example.com/avatars/user1.png', '2026-12-17 09:07:37'),
(2, 'Software developer and coffee lover.', 'https://example.com/avatars/user2.png', '2026-12-17 09:07:37'),
(3, 'Product designer exploring UI/UX.', 'https://example.com/avatars/user3.png', '2026-12-17 09:07:37'),
(4, 'Digital marketer and content writer.', 'https://example.com/avatars/user4.png', '2026-12-17 09:07:37'),
(5, 'Full-stack engineer and runner.', 'https://example.com/avatars/user5.png', '2026-12-17 09:07:37'),
(6, 'Graphic artist and illustrator.', 'https://example.com/avatars/user6.png', '2026-12-17 09:07:37'),
(7, 'Data analyst and cricket fan.', 'https://example.com/avatars/user7.png', '2026-12-17 09:07:37'),
(8, 'Project manager and book reader.', 'https://example.com/avatars/user8.png', '2026-12-17 09:07:37'),
(9, 'Backend developer working with SQL.', 'https://example.com/avatars/user9.png', '2026-12-17 09:07:37'),
(10, 'Marketing specialist and traveler.', 'https://example.com/avatars/user10.png', '2026-12-17 09:07:37'),
(11, 'Cloud architect and tech blogger.', 'https://example.com/avatars/user11.png', '2026-12-17 09:07:37'),
(12, 'QA engineer and hobby baker.', 'https://example.com/avatars/user12.png', '2026-12-17 09:07:37'),
(13, 'Mobile app developer and gamer.', 'https://example.com/avatars/user13.png', '2026-12-17 09:07:37'),
(14, 'Business analyst and note-taker.', 'https://example.com/avatars/user14.png', '2026-12-17 09:07:37'),
(15, 'Network engineer and hiker.', 'https://example.com/avatars/user15.png', '2026-12-17 09:07:37'),
(16, 'Content strategist and podcaster.', 'https://example.com/avatars/user16.png', '2026-12-17 09:07:37'),
(17, 'Operations lead and cyclist.', 'https://example.com/avatars/user17.png', '2026-12-17 09:07:37'),
(18, 'Frontend developer and painter.', 'https://example.com/avatars/user18.png', '2026-12-17 09:07:37'),
(19, 'DevOps enthusiast and mountaineer.', 'https://example.com/avatars/user19.png', '2026-12-17 09:07:37'),
(20, 'Junior developer and student.', 'https://example.com/avatars/user20.png', '2026-12-17 09:07:37'),
(21, 'Solutions consultant and mentor.', 'https://example.com/avatars/user21.png', '2026-12-17 09:07:37'),
(22, 'Social media coordinator.', 'https://example.com/avatars/user22.png', '2026-12-17 09:07:37'),
(23, 'Systems administrator and reader.', 'https://example.com/avatars/user23.png', '2026-12-17 09:07:37'),
(24, 'HR specialist and yoga practitioner.', 'https://example.com/avatars/user24.png', '2026-12-17 09:07:37'),
(25, 'API engineer and sports enthusiast.', 'https://example.com/avatars/user25.png', '2026-12-17 09:07:37'),
(26, 'Database administrator and writer.', 'https://example.com/avatars/user26.png', '2026-12-17 09:07:37'),
(27, 'E-commerce manager and photographer.', 'https://example.com/avatars/user27.png', '2026-12-17 09:07:37'),
(28, 'UX researcher and coffee enthusiast.', 'https://example.com/avatars/user28.png', '2026-12-17 09:07:37'),
(29, 'Security analyst and chess player.', 'https://example.com/avatars/user29.png', '2026-12-17 09:07:37'),
(30, 'Technical writer and lifelong learner.', 'https://example.com/avatars/user30.png', '2026-12-17 09:07:37'),
(31, '', NULL, '2026-12-17 09:09:39');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(10) UNSIGNED NOT NULL,
  `media_id` int(10) UNSIGNED NOT NULL,
  `reporter_id` int(10) UNSIGNED NOT NULL,
  `reason` varchar(1000) NOT NULL,
  `status` enum('open','reviewed','resolved','dismissed') NOT NULL DEFAULT 'open',
  `admin_notes` varchar(1000) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`report_id`, `media_id`, `reporter_id`, `reason`, `status`, `admin_notes`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 'This is a copyright image', 'resolved', 'This isssue has been resolved', '2026-12-18 11:55:37', '2026-12-18 13:47:21');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `tag_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`tag_id`, `name`) VALUES
(3, 'beauty'),
(6, 'frontend'),
(5, 'html'),
(2, 'landscape'),
(1, 'nature'),
(4, 'programming');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `city` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `date_of_birth` date NOT NULL,
  `password` varchar(255) NOT NULL,
  `account_status` enum('active','suspended') NOT NULL DEFAULT 'active',
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `username`, `email`, `phone`, `city`, `country`, `date_of_birth`, `password`, `account_status`, `is_admin`, `created_at`) VALUES
(1, 'Tariq Mehmood', 'admin', 'admin@pixler.com', '+923001000001', 'Lahore', 'Pakistan', '1990-05-14', 'Admin@123', 'active', 1, '2026-12-17 09:07:37'),
(2, 'Ayesha Khan', 'ayesha_k', 'ayesha.khan@example.com', '+923001000002', 'Karachi', 'Pakistan', '1995-08-22', 'Pass@102', 'active', 0, '2026-12-17 09:07:37'),
(3, 'Bilal Ahmed', 'bilal_ahmed', 'bilal.ahmed@example.com', '+923001000003', 'Islamabad', 'Pakistan', '1993-02-11', 'Pass@103', 'active', 0, '2026-12-17 09:07:37'),
(4, 'Zainab Raza', 'zainab_r', 'zainab.raza@example.com', '+923001000004', 'Rawalpindi', 'Pakistan', '1997-11-03', 'Pass@104', 'active', 0, '2026-12-17 09:07:37'),
(5, 'Hamza Tariq', 'hamza_t', 'hamza.tariq@example.com', '+923001000005', 'Faisalabad', 'Pakistan', '1992-07-19', 'Pass@105', 'active', 0, '2026-12-17 09:07:37'),
(6, 'Hira Siddiqui', 'hira_s', 'hira.siddiqui@example.com', '+923001000006', 'Multan', 'Pakistan', '1998-04-27', 'Pass@106', 'active', 0, '2026-12-17 09:07:37'),
(7, 'Usman Farooq', 'usman_f', 'usman.farooq@example.com', '+923001000007', 'Peshawar', 'Pakistan', '1991-09-15', 'Pass@107', 'active', 0, '2026-12-17 09:07:37'),
(8, 'Sana Malik', 'sana_malik', 'sana.malik@example.com', '+923001000008', 'Sialkot', 'Pakistan', '1996-01-30', 'Pass@108', 'active', 0, '2026-12-17 09:07:37'),
(9, 'Ali Hassan', 'ali_hassan', 'ali.hassan@example.com', '+923001000009', 'Gujranwala', 'Pakistan', '1994-12-08', 'Pass@109', 'active', 0, '2026-12-17 09:07:37'),
(10, 'Mahnoor Butt', 'mahnoor_b', 'mahnoor.butt@example.com', '+923001000010', 'Lahore', 'Pakistan', '1999-06-18', 'Pass@110', 'active', 0, '2026-12-17 09:07:37'),
(11, 'Omer Shahzad', 'omer_shahzad', 'omer.shahzad@example.com', '+923001000011', 'Karachi', 'Pakistan', '1989-03-25', 'Pass@111', 'active', 0, '2026-12-17 09:07:37'),
(12, 'Fatima Noor', 'fatima_noor', 'fatima.noor@example.com', '+923001000012', 'Islamabad', 'Pakistan', '1997-10-12', 'Pass@112', 'active', 0, '2026-12-17 09:07:37'),
(13, 'Zeeshan Ali', 'zeeshan_ali', 'zeeshan.ali@example.com', '+923001000013', 'Hyderabad', 'Pakistan', '1993-05-04', 'Pass@113', 'active', 0, '2026-12-17 09:07:37'),
(14, 'Amna Javed', 'amna_javed', 'amna.javed@example.com', '+923001000014', 'Bahawalpur', 'Pakistan', '1996-08-29', 'Pass@114', 'active', 0, '2026-12-17 09:07:37'),
(15, 'Danish Iqbal', 'danish_iqbal', 'danish.iqbal@example.com', '+923001000015', 'Quetta', 'Pakistan', '1990-12-17', 'Pass@115', 'active', 0, '2026-12-17 09:07:37'),
(16, 'Mariam Chaudhry', 'mariam_c', 'mariam.chaudhry@example.com', '+923001000016', 'Lahore', 'Pakistan', '1998-02-06', 'Pass@116', 'active', 0, '2026-12-17 09:07:37'),
(17, 'Kamran Akmal', 'kamran_akmal', 'kamran.akmal@example.com', '+923001000017', 'Sargodha', 'Pakistan', '1991-04-21', 'Pass@117', 'active', 0, '2026-12-17 09:07:37'),
(18, 'Nimra Yousaf', 'nimra_y', 'nimra.yousaf@example.com', '+923001000018', 'Karachi', 'Pakistan', '1995-07-11', 'Pass@118', 'active', 0, '2026-12-17 09:07:37'),
(19, 'Saad Mahmood', 'saad_mahmood', 'saad.mahmood@example.com', '+923001000019', 'Abbottabad', 'Pakistan', '1994-10-02', 'Pass@119', 'active', 0, '2026-12-17 09:07:37'),
(20, 'Laiba Nadeem', 'laiba_nadeem', 'laiba.nadeem@example.com', '+923001000020', 'Islamabad', 'Pakistan', '2000-01-14', 'Pass@120', 'active', 0, '2026-12-17 09:07:37'),
(21, 'Faisal Qureshi', 'faisal_q', 'faisal.qureshi@example.com', '+923001000021', 'Multan', 'Pakistan', '1988-06-09', 'Pass@121', 'active', 0, '2026-12-17 09:07:37'),
(22, 'Areeba Sheikh', 'areeba_sheikh', 'areeba.sheikh@example.com', '+923001000022', 'Lahore', 'Pakistan', '1997-03-19', 'Pass@122', 'active', 0, '2026-12-17 09:07:37'),
(23, 'Waqas Baig', 'waqas_baig', 'waqas.baig@example.com', '+923001000023', 'Rawalpindi', 'Pakistan', '1992-11-27', 'Pass@123', 'active', 0, '2026-12-17 09:07:37'),
(24, 'Kiran Hayat', 'kiran_hayat', 'kiran.hayat@example.com', '+923001000024', 'Karachi', 'Pakistan', '1996-09-05', 'Pass@124', 'active', 0, '2026-12-17 09:07:37'),
(25, 'Haris Rauf', 'haris_rauf', 'haris.rauf@example.com', '+923001000025', 'Peshawar', 'Pakistan', '1993-04-16', 'Pass@125', 'active', 0, '2026-12-17 09:07:37'),
(26, 'Sidra Batool', 'sidra_batool', 'sidra.batool@example.com', '+923001000026', 'Faisalabad', 'Pakistan', '1998-12-01', 'Pass@126', 'active', 0, '2026-12-17 09:07:37'),
(27, 'Adnan Gill', 'adnan_gill', 'adnan.gill@example.com', '+923001000027', 'Sialkot', 'Pakistan', '1990-02-23', 'Pass@127', 'active', 0, '2026-12-17 09:07:37'),
(28, 'Rida Anwar', 'rida_anwar', 'rida.anwar@example.com', '+923001000028', 'Gujranwala', 'Pakistan', '1999-07-08', 'Pass@128', 'active', 0, '2026-12-17 09:07:37'),
(29, 'Taimoor Mirza', 'taimoor_mirza', 'taimoor.mirza@example.com', '+923001000029', 'Islamabad', 'Pakistan', '1995-05-29', 'Pass@129', 'active', 0, '2026-12-17 09:07:37'),
(30, 'Hina Pervez', 'hina_pervez', 'hina.pervez@example.com', '+923001000030', 'Lahore', 'Pakistan', '1994-01-19', 'Pass@130', 'active', 0, '2026-12-17 09:07:37'),
(31, 'Illiana Gilmore', 'nemuweli', 'corywywot@mailinator.com', '+1 (178) 959-1212', 'Velit amet ut fugit id atque dolor explicabo Sed et placeat illum irure excepteur eiusmod alias', 'Dolor animi distinctio Aut quis quia non irure duis eos aut molestias dolore repellendus Et ut na', '1988-10-12', 'Pa$$w0rd!', 'active', 0, '2026-12-17 09:09:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `uq_categories_name` (`name`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`fav_id`),
  ADD KEY `idx_favorites_media` (`media_id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`user_id`,`media_id`),
  ADD KEY `idx_likes_media` (`media_id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_downloads`
--
ALTER TABLE `media_downloads`
  ADD PRIMARY KEY (`download_id`),
  ADD KEY `idx_downloads_media_date` (`media_id`,`downloaded_at`);

--
-- Indexes for table `media_tags`
--
ALTER TABLE `media_tags`
  ADD PRIMARY KEY (`media_id`,`tag_id`),
  ADD KEY `idx_media_tags_tag` (`tag_id`);

--
-- Indexes for table `media_views`
--
ALTER TABLE `media_views`
  ADD PRIMARY KEY (`view_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`token_id`),
  ADD UNIQUE KEY `uq_reset_token_hash` (`token_hash`),
  ADD KEY `idx_reset_user` (`user_id`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `idx_reports_status_date` (`status`,`created_at`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`tag_id`),
  ADD UNIQUE KEY `uq_tags_name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_username` (`username`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `fav_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `media_downloads`
--
ALTER TABLE `media_downloads`
  MODIFY `download_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_views`
--
ALTER TABLE `media_views`
  MODIFY `view_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `token_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `tag_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `fk_reset_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `fk_profiles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
