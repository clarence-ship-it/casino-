-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2025 at 10:40 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `news_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `email`, `created_at`, `last_login`) VALUES
(29, 'myles', '$2y$10$tQsouTBuweATkde4YJZ5TOIClMrewyp5xgfl4EvXqsVGgfpp4cl82', 'myles@gmail.com', '2025-07-16 11:29:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `news_articles`
--

CREATE TABLE `news_articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `article_link` varchar(500) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `news_datetime` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active',
  `type` enum('news','video') NOT NULL DEFAULT 'news',
  `embed_url` varchar(255) DEFAULT NULL,
  `duration` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news_articles`
--

INSERT INTO `news_articles` (`id`, `title`, `description`, `article_link`, `image_path`, `news_datetime`, `created_at`, `updated_at`, `status`, `type`, `embed_url`, `duration`) VALUES
(1, 'Welcome to News Control System', 'This is your first news article in the new database-powered system. You can now add, edit, and manage news articles with persistent storage.', 'https://example.com/welcome-article', NULL, '2024-01-15 10:30:00', '2025-07-14 13:35:05', '2025-07-14 13:39:11', 'inactive', 'news', NULL, NULL),
(2, 'Database', 'The news system has been successfully integrated with MySQL database for reliable data storage and retrieval.', 'https://example.com/database-integration', NULL, '2024-01-15 14:15:00', '2025-07-14 13:35:05', '2025-07-14 14:04:35', 'active', 'news', NULL, NULL),
(3, 'sdfgdsfg', 'sdfgsdfgdg', 'https://github.com/', 'uploads/687507f8861cd_1752500216.png', '2025-07-14 20:36:00', '2025-07-14 13:36:56', '2025-07-14 13:37:10', 'inactive', 'news', NULL, NULL),
(4, 'ethdfh', 'sdhsdh', 'https://github.com/', NULL, '2025-07-14 21:04:00', '2025-07-14 14:23:01', '2025-07-14 14:23:01', 'active', 'news', NULL, NULL),
(5, 'sdfsdf', 'sdf', 'https://github.com/', 'uploads/68751395e9de1_1752503189.png', '2025-07-14 21:26:00', '2025-07-14 14:26:29', '2025-07-14 14:26:29', 'active', 'news', NULL, NULL),
(6, 'sdfsdf', 'sdfsfgs', '', NULL, '2025-08-02 11:12:52', '2025-08-02 11:12:52', '2025-08-02 11:25:40', 'inactive', 'video', 'https://www.youtube.com/watch?v=Yrtvx6yq1zY&list=PLQgFdvwwFhAW2mBTJUOUHtQegzgnpKFdb&index=6', '7:08');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(100) NOT NULL,
  `duration` varchar(50) NOT NULL,
  `embed_link` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `description`, `category`, `duration`, `embed_link`, `created_at`) VALUES
(1, 'Clarence', 'asdasd', 'games', '5:45', 'https://www.youtube.com/embed/u9raS7-NisU', '2025-08-02 12:17:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `news_articles`
--
ALTER TABLE `news_articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `news_articles`
--
ALTER TABLE `news_articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
