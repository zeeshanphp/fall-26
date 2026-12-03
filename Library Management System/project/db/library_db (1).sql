-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 08:44 AM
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
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `book_cover` varchar(255) NOT NULL,
  `author` varchar(150) NOT NULL,
  `isbn` varchar(30) DEFAULT NULL,
  `publication_year` year(4) DEFAULT NULL,
  `total_copies` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `available_copies` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `category_id`, `title`, `book_cover`, `author`, `isbn`, `publication_year`, `total_copies`, `available_copies`, `created_by`, `created_at`, `updated_at`) VALUES
(3, 4, 'Atomic Habits', 'avtar.jpg', 'James Clear', '978-0735211292', '2018', 7, 7, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(4, 5, 'The Psychology of Money', 'avtar.jpg', 'Morgan Housel', '978-0857197689', '2020', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(5, 6, 'Fourth Wing', 'avtar.jpg', 'Rebecca Yarros', '978-1649374042', '2023', 6, 6, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(6, 4, 'Iron Flame', 'avtar.jpg', 'Rebecca Yarros', '978-1649374172', '2023', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(7, 5, 'The Let Them Theory', 'avtar.jpg', 'Mel Robbins', '978-1401971366', '2024', 6, 6, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(8, 6, 'A Court of Thorns and Roses', 'avtar.jpg', 'Sarah J. Maas', '978-1619634442', '2015', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(9, 4, 'The Midnight Library', 'avtar.jpg', 'Matt Haig', '978-0525559474', '2020', 4, 4, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(10, 5, 'Rich Dad Poor Dad', 'avtar.jpg', 'Robert T. Kiyosaki', '978-1612680194', '1997', 8, 8, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(11, 6, 'Project Hail Mary', 'avtar.jpg', 'Andy Weir', '978-0593135204', '2021', 4, 4, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(12, 4, 'The 48 Laws of Power', 'avtar.jpg', 'Robert Greene', '978-0140280197', '1998', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(13, 5, 'Think and Grow Rich', 'avtar.jpg', 'Napoleon Hill', '978-1585424337', '1937', 6, 6, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(14, 6, 'The Silent Patient', 'avtar.jpg', 'Alex Michaelides', '978-1250301697', '2019', 4, 4, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(15, 4, 'How to Win Friends and Influence People', 'avtar.jpg', 'Dale Carnegie', '978-0671027032', '1936', 7, 7, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(16, 5, 'Outlive: The Science and Art of Longevity', 'avtar.jpg', 'Peter Attia', '978-0593236598', '2023', 3, 3, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(17, 6, 'Verity', 'avtar.jpg', 'Colleen Hoover', '978-1791392796', '2018', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(18, 4, 'Can’t Hurt Me', 'avtar.jpg', 'David Goggins', '978-1544512280', '2018', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(19, 5, 'The Body Keeps the Score', 'avtar.jpg', 'Bessel van der Kolk', '978-0670785933', '2014', 4, 4, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(20, 6, 'The Housemaid', 'avtar.jpg', 'Freida McFadden', '978-1538742578', '2022', 6, 6, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(21, 4, 'The Subtle Art of Not Giving a F*ck', 'avtar.jpg', 'Mark Manson', '978-0062457714', '2016', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(22, 5, 'Thinking, Fast and Slow', 'avtar.jpg', 'Daniel Kahneman', '978-0374533557', '2011', 4, 4, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(23, 6, 'Lessons in Chemistry', 'avtar.jpg', 'Bonnie Garmus', '978-0385547345', '2022', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(24, 4, 'Deep Work', 'avtar.jpg', 'Cal Newport', '978-1455586691', '2016', 4, 4, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(25, 5, 'Sapiens: A Brief History of Humankind', 'avtar.jpg', 'Yuval Noah Harari', '978-0062316097', '2014', 6, 6, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(26, 6, 'The Seven Husbands of Evelyn Hugo', 'avtar.jpg', 'Taylor Jenkins Reid', '978-1501161933', '2017', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(27, 4, 'Man’s Search for Meaning', 'avtar.jpg', 'Viktor E. Frankl', '978-0807014295', '1946', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(28, 5, 'Zero to One', 'avtar.jpg', 'Peter Thiel', '978-0804139298', '2014', 3, 2, NULL, '2026-11-29 07:55:57', '2026-12-02 08:58:30'),
(29, 6, 'Where the Crawdads Sing', 'avtar.jpg', 'Delia Owens', '978-0735219090', '2018', 4, 4, NULL, '2026-11-29 07:55:57', '2026-12-02 08:47:37'),
(30, 4, 'The Mountain Is You', 'avtar.jpg', 'Brianna Wiest', '978-1949759228', '2020', 5, 5, NULL, '2026-11-29 07:55:57', '2026-11-29 07:55:57'),
(31, 5, 'Start with Why', 'avtar.jpg', 'Simon Sinek', '978-1591846444', '2009', 4, 4, NULL, '2026-11-29 07:55:57', '2026-12-03 07:39:35'),
(32, NULL, 'The Kite Runner', 'avtar.jpg', 'Khaled Hosseini', '978-1594480003', '2003', 79, 79, NULL, '2026-11-29 07:55:57', '2026-11-29 09:22:32');

-- --------------------------------------------------------

--
-- Table structure for table `borrow_records`
--

CREATE TABLE `borrow_records` (
  `id` int(10) UNSIGNED NOT NULL,
  `book_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `issued_by` int(10) UNSIGNED DEFAULT NULL,
  `returned_to` int(10) UNSIGNED DEFAULT NULL,
  `request_date` datetime NOT NULL DEFAULT current_timestamp(),
  `issue_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('pending','issued','returned','overdue','rejected') NOT NULL DEFAULT 'pending',
  `remarks` varchar(255) DEFAULT NULL,
  `book_cover` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `borrow_records`
--

INSERT INTO `borrow_records` (`id`, `book_id`, `user_id`, `issued_by`, `returned_to`, `request_date`, `issue_date`, `due_date`, `return_date`, `status`, `remarks`, `book_cover`, `created_at`, `updated_at`) VALUES
(1, 29, 9, 3, 3, '2026-12-02 11:56:04', '2026-12-02', '2026-12-18', '2026-12-02', 'returned', 'Need this book | Return Note: The book is retruned in good condition', NULL, '2026-12-02 06:56:04', '2026-12-02 08:47:37'),
(9, 3, 8, NULL, NULL, '2026-11-28 13:56:36', NULL, NULL, NULL, 'pending', 'Needed for semester study', 'avtar.jpg', '2026-12-02 08:56:36', '2026-12-02 08:56:36'),
(10, 4, 8, NULL, NULL, '2026-11-29 13:56:36', NULL, NULL, NULL, 'pending', 'Want to read finance basics', 'avtar.jpg', '2026-12-02 08:56:36', '2026-12-02 08:56:36'),
(11, 5, 9, NULL, NULL, '2026-11-30 13:56:36', NULL, NULL, NULL, 'pending', 'Reading list book', 'avtar.jpg', '2026-12-02 08:56:36', '2026-12-02 08:56:36'),
(12, 6, 10, NULL, NULL, '2026-12-01 13:56:36', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:56:36', '2026-12-02 08:56:36'),
(13, 7, 11, NULL, NULL, '2026-12-02 13:56:36', NULL, NULL, NULL, 'pending', 'Project reference', 'avtar.jpg', '2026-12-02 08:56:36', '2026-12-02 08:56:36'),
(14, 3, 8, NULL, NULL, '2026-11-17 13:57:21', NULL, NULL, NULL, 'pending', 'Semester study reference', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(15, 4, 9, NULL, NULL, '2026-11-18 13:57:21', NULL, NULL, NULL, 'pending', 'Finance reading list', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(16, 5, 10, NULL, NULL, '2026-11-18 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(17, 6, 11, NULL, NULL, '2026-11-19 13:57:21', NULL, NULL, NULL, 'pending', 'Needed for assignment', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(18, 7, 12, NULL, NULL, '2026-11-19 13:57:21', NULL, NULL, NULL, 'pending', 'Personal reading', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(19, 8, 13, NULL, NULL, '2026-11-20 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(20, 9, 14, NULL, NULL, '2026-11-20 13:57:21', NULL, NULL, NULL, 'pending', 'Exam preparation', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(21, 10, 15, NULL, NULL, '2026-11-21 13:57:21', NULL, NULL, NULL, 'pending', 'Economics topic', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(22, 11, 16, NULL, NULL, '2026-11-21 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(23, 12, 17, NULL, NULL, '2026-11-22 13:57:21', NULL, NULL, NULL, 'pending', 'Research note', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(24, 13, 18, NULL, NULL, '2026-11-22 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(25, 14, 19, NULL, NULL, '2026-11-23 13:57:21', NULL, NULL, NULL, 'pending', 'Fiction borrow request', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(26, 15, 20, NULL, NULL, '2026-11-23 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(27, 16, 21, NULL, NULL, '2026-11-24 13:57:21', NULL, NULL, NULL, 'pending', 'Health course material', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(28, 17, 22, NULL, NULL, '2026-11-24 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(29, 18, 23, NULL, NULL, '2026-11-25 13:57:21', NULL, NULL, NULL, 'pending', 'Productivity study', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(30, 19, 24, NULL, NULL, '2026-11-25 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(31, 20, 25, NULL, NULL, '2026-11-26 13:57:21', NULL, NULL, NULL, 'pending', 'Weekend reading', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(32, 21, 26, NULL, NULL, '2026-11-26 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(33, 22, 27, NULL, NULL, '2026-11-27 13:57:21', NULL, NULL, NULL, 'pending', 'Psychology notes', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(34, 23, 28, NULL, NULL, '2026-11-27 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(35, 24, 29, NULL, NULL, '2026-11-28 13:57:21', NULL, NULL, NULL, 'pending', 'Focus & habits book', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(36, 25, 30, NULL, NULL, '2026-11-28 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(37, 26, 8, NULL, NULL, '2026-11-29 13:57:21', NULL, NULL, NULL, 'pending', 'Second request by user', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(38, 27, 9, NULL, NULL, '2026-11-29 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(39, 28, 10, 3, NULL, '2026-11-30 13:57:21', '2026-12-02', '2026-12-18', NULL, 'issued', 'Startup reference', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:58:30'),
(40, 29, 11, NULL, NULL, '2026-11-30 13:57:21', NULL, NULL, NULL, 'pending', NULL, 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(41, 30, 12, NULL, NULL, '2026-12-01 13:57:21', NULL, NULL, NULL, 'pending', 'Self-growth book', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:21'),
(42, 31, 13, 3, 3, '2026-12-01 13:57:21', '2026-12-02', '2026-12-17', '2026-12-03', 'returned', 'The book is retruned in good condition', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-03 07:39:35'),
(43, 32, 14, NULL, 3, '2026-12-02 13:57:21', NULL, NULL, NULL, 'rejected', 'Biography reading', 'avtar.jpg', '2026-12-02 08:57:21', '2026-12-02 08:57:49');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `catId` int(10) UNSIGNED NOT NULL,
  `catname` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`catId`, `catname`, `created_at`) VALUES
(4, 'Religious', '2026-11-29 07:42:23'),
(5, 'Academic', '2026-11-29 07:42:23'),
(6, 'Science', '2026-11-29 07:42:23'),
(7, 'Health', '2026-11-29 07:42:23'),
(8, 'The Books of Travels', '2026-11-29 07:42:23'),
(9, 'Biographic', '2026-11-29 07:42:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `role` enum('admin','staff','user') NOT NULL DEFAULT 'user',
  `status` enum('active','inactive','pending') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `username`, `city`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Bilal Ahmed', 'admin.bilal@gmail.com', 'admin123', '03001110001', 'bilal_admin', 'Lahore', 'admin', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(2, 'Ayesha Khan', 'ayesha.khan@gmail.com', 'staff123', '03001110002', 'ayesha_staff', 'Islamabad', 'staff', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(3, 'Usman Tariq', 'usman.tariq@gmail.com', 'staff123', '03001110003', 'usman_staff', 'Rawalpindi', 'staff', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(4, 'Hina Raza', 'hina.raza@gmail.com', 'staff123', '03001110004', 'hina_staff', 'Karachi', 'staff', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(5, 'Kamran Shah', 'kamran.shah@gmail.com', 'staff123', '03001110005', 'kamran_staff', 'Peshawar', 'staff', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(6, 'Zainab Malik', 'zainab.malik@gmail.com', 'staff123', '03001110006', 'zainab_staff', 'Faisalabad', 'staff', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(7, 'Hamza Siddiqui', 'hamza.siddiqui@gmail.com', 'staff123', '03001110007', 'hamza_staff', 'Multan', 'staff', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(8, 'Ali Hassan', 'ali.hassan@gmail.com', 'user123', '03012220008', 'ali_hassan', 'Lahore', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(9, 'Fatima Noor', 'fatima.noor@gmail.com', 'user123', '03012220009', 'fatima_noor', 'Islamabad', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(10, 'Saad Mahmood', 'saad.mahmood@gmail.com', 'user123', '03012220010', 'saad_mahmood', 'Karachi', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(11, 'Mariam Waheed', 'mariam.waheed@gmail.com', 'user123', '03012220011', 'mariam_waheed', 'Rawalpindi', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(12, 'Danish Iqbal', 'danish.iqbal@gmail.com', 'user123', '03012220012', 'danish_iqbal', 'Sialkot', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(13, 'Sana Javed', 'sana.javed@gmail.com', 'user123', '03012220013', 'sana_javed', 'Gujranwala', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(14, 'Taha Farooq', 'taha.farooq@gmail.com', 'user123', '03012220014', 'taha_farooq', 'Lahore', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(15, 'Mehwish Tariq', 'mehwish.tariq@gmail.com', 'user123', '03012220015', 'mehwish_tariq', 'Islamabad', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(16, 'Zeeshan Ali', 'zeeshan.ali@gmail.com', 'user123', '03012220016', 'zeeshan_ali', 'Peshawar', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(17, 'Nadia Hussain', 'nadia.hussain@gmail.com', 'user123', '03012220017', 'nadia_hussain', 'Karachi', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(18, 'Faisal Rehman', 'faisal.rehman@gmail.com', 'user123', '03012220018', 'faisal_rehman', 'Quetta', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(19, 'Rabia Khalid', 'rabia.khalid@gmail.com', 'user123', '03012220019', 'rabia_khalid', 'Multan', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(20, 'Omer Farooq', 'omer.farooq@gmail.com', 'user123', '03012220020', 'omer_farooq', 'Faisalabad', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(21, 'Anum Shahzad', 'anum.shahzad@gmail.com', 'user123', '03012220021', 'anum_shahzad', 'Lahore', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(22, 'Haris Nadeem', 'haris.nadeem@gmail.com', 'user123', '03012220022', 'haris_nadeem', 'Rawalpindi', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(23, 'Kiran Zahid', 'kiran.zahid@gmail.com', 'user123', '03012220023', 'kiran_zahid', 'Islamabad', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(24, 'Waqas Ahmed', 'waqas.ahmed@gmail.com', 'user123', '03012220024', 'waqas_ahmed', 'Karachi', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(25, 'Sidra Batool', 'sidra.batool@gmail.com', 'user123', '03012220025', 'sidra_batool', 'Sargodha', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(26, 'Junaid Khan', 'junaid.khan@gmail.com', 'user123', '03012220026', 'junaid_khan', 'Peshawar', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(27, 'Hira Sohail', 'hira.sohail@gmail.com', 'user123', '03012220027', 'hira_sohail', 'Lahore', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(28, 'Asadullah Mir', 'asadullah.mir@gmail.com', 'user123', '03012220028', 'asadullah_mir', 'Hyderabad', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(29, 'Mahnoor Gill', 'mahnoor.gill@gmail.com', 'user123', '03012220029', 'mahnoor_gill', 'Islamabad', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09'),
(30, 'Rizwan Majeed', 'rizwan.majeed@gmail.com', 'user123', '03012220030', 'rizwan_majeed', 'Bahawalpur', 'user', 'active', '2026-11-29 09:29:09', '2026-11-29 09:29:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `fk_books_category` (`category_id`),
  ADD KEY `fk_books_creator` (`created_by`),
  ADD KEY `idx_books_title` (`title`),
  ADD KEY `idx_books_author` (`author`);

--
-- Indexes for table `borrow_records`
--
ALTER TABLE `borrow_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_borrow_book` (`book_id`),
  ADD KEY `fk_borrow_user` (`user_id`),
  ADD KEY `fk_borrow_issued_by` (`issued_by`),
  ADD KEY `fk_borrow_returned_to` (`returned_to`),
  ADD KEY `idx_borrow_status_due` (`status`,`due_date`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`catId`),
  ADD UNIQUE KEY `name` (`catname`);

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
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `borrow_records`
--
ALTER TABLE `borrow_records`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `catId` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_books_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`catId`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_books_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `borrow_records`
--
ALTER TABLE `borrow_records`
  ADD CONSTRAINT `fk_borrow_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_borrow_issued_by` FOREIGN KEY (`issued_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_borrow_returned_to` FOREIGN KEY (`returned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_borrow_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
