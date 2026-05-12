-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 26, 2026 at 04:06 AM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `digital_library_pro`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE IF NOT EXISTS `books` (
  `book_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(100) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `category` enum('Local PDF','National Link') NOT NULL,
  `file_path` text,
  `cover_path` text,
  `source_url` text,
  `view_count` int DEFAULT '0',
  `download_count` int DEFAULT '0',
  `uploaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`book_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `title`, `author`, `department`, `category`, `file_path`, `cover_path`, `source_url`, `view_count`, `download_count`, `uploaded_at`) VALUES
(1, 'JAVA', 'charlie', 'Computer Science', 'Local PDF', 'doc_1768573999.pdf', 'cover_1768573999.png', '', 3, 0, '2026-01-16 14:33:19'),
(3, 'PYTHON', 'UDAYAN DAS', 'Computer Science', 'Local PDF', 'doc_1768800715.pdf', 'cover_1768800715.jfif', '', 7, 0, '2026-01-19 05:31:55');

-- --------------------------------------------------------

--
-- Table structure for table `book_history`
--

DROP TABLE IF EXISTS `book_history`;
CREATE TABLE IF NOT EXISTS `book_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `book_id` int NOT NULL,
  `accessed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `resource_requests`
--

DROP TABLE IF EXISTS `resource_requests`;
CREATE TABLE IF NOT EXISTS `resource_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int DEFAULT NULL,
  `book_title` varchar(255) DEFAULT NULL,
  `author_name` varchar(255) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `status` enum('pending','ordered','completed') DEFAULT 'pending',
  `requested_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `resource_requests`
--

INSERT INTO `resource_requests` (`id`, `student_id`, `book_title`, `author_name`, `department`, `status`, `requested_at`) VALUES
(1, 35, 'jaja', NULL, 'Computer Science', 'completed', '2026-01-25 17:51:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `department` varchar(50) DEFAULT NULL,
  `role` enum('admin','student') DEFAULT 'student',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `full_name` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `is_first_login` tinyint(1) DEFAULT '1',
  `last_book_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `department`, `role`, `created_at`, `full_name`, `dob`, `is_first_login`, `last_book_id`) VALUES
(1, 'admin01', '$2y$10$cGYxWQFjULJ/1WAVVjXNIusUHvUBwzrvmeygz9TewWz/ihxPGmtC2', 'Library', 'admin', '2026-01-16 10:24:01', NULL, NULL, 1, NULL),
(2, 'student01', 'johnjohn', 'BBA', 'student', '2026-01-16 10:24:01', 'john joseph', '2004-03-04', 0, 1),
(3, 'a23csde01', '$2y$10$Z2LumkWJTk4TyzQXZkXO.O.WKsU9zasktj7H4U.K3rW94PTFlAm0O', 'Computer Science', 'student', '2026-01-16 15:01:49', NULL, NULL, 1, NULL),
(4, 'a23csde02', '$2y$10$Whc7jul2YOO2xK.o4yUxR.lv2Nujgdk3XHaYqhLIUj1EdhS6W/HPu', 'Computer Science', 'student', '2026-01-16 15:01:49', NULL, NULL, 1, NULL),
(5, 'a23csde03', '$2y$10$B801MQFkFR55Nnol3H6uUOmqtTDk8yLqzkSqCVHNxUEsyqqIXbUum', 'Computer Science', 'student', '2026-01-16 15:01:49', NULL, NULL, 1, NULL),
(6, 'a23csde04', '$2y$10$VorZieG5m159yGLdtLJ7TOHqoQpV.V50A6FPtBqVs1hLx1MigNaZO', 'Computer Science', 'student', '2026-01-16 15:01:49', NULL, NULL, 1, NULL),
(7, 'a23csde05', '$2y$10$j.eFy3MZclqoA1d4P90TG..xNoIquqHKOh.qG0EF28nvRJNdfMwQe', 'Computer Science', 'student', '2026-01-16 15:01:49', NULL, NULL, 1, NULL),
(8, 'a23csde06', '$2y$10$4TKrl74Hnn0HMPHltWva1estF3/7uHM8ugYSp8wVZNzTqkcVC.Zku', 'Computer Science', 'student', '2026-01-16 15:01:50', NULL, NULL, 1, NULL),
(9, 'a23csde07', '$2y$10$MfHRomqmDdlzheCJOsssBeOaQtstd/xz/qsKAKQV0PQOXqxlPAVWS', 'Computer Science', 'student', '2026-01-16 15:01:50', NULL, NULL, 1, NULL),
(10, 'a23csde08', '$2y$10$uMeK5riZvrRL9tluy69FZ.RO4JDndigJqK0W7jv5vOk7AbGYiSFA.', 'Computer Science', 'student', '2026-01-16 15:01:50', NULL, NULL, 1, NULL),
(11, 'a23csde09', '$2y$10$s.HhGei0rK7NvuYViFa1UebXABAWbIHcckL2yYmjcZq6uQzu5OAye', 'Computer Science', 'student', '2026-01-16 15:01:50', NULL, NULL, 1, NULL),
(12, 'a23csde10', '$2y$10$RG0vnq3UC/5tci9kuE3zu.qYgU7b4IEE/psF029QDIE6dz7bOCd8O', 'Computer Science', 'student', '2026-01-16 15:01:50', NULL, NULL, 1, NULL),
(13, 'a23csde11', '$2y$10$2WwsqmA/sbu8uW3oCdou2uwO.J40.J/ptXx.YRd3L.cCCRcMhg0IK', 'Computer Science', 'student', '2026-01-16 15:01:50', NULL, NULL, 1, NULL),
(14, 'a23csde12', '$2y$10$4LQCuXETpdQHDXlhChy6dOjYe/mYlWapnP04fWkMz3Atr22kNMC1.', 'Computer Science', 'student', '2026-01-16 15:01:50', NULL, NULL, 1, NULL),
(15, 'a23csde13', '$2y$10$gxAsygSG56GQPzE.Px0./.SLpLf.H1ZkQYIRYkToTvYPFXRaL/6kW', 'Computer Science', 'student', '2026-01-16 15:01:51', NULL, NULL, 1, NULL),
(16, 'a23csde14', '$2y$10$Aq.eZ.hOyjMUxqnd.4SUPOJ.FtY/.aE2ldgH1ya9VKW0vo7DGBIUO', 'Computer Science', 'student', '2026-01-16 15:01:51', NULL, NULL, 1, NULL),
(17, 'a23csde15', '$2y$10$aUFaBEC.hsQy4twetTICQuzZ9hAWmc7/ezqiXbmQbLTgfGOhatL.2', 'Computer Science', 'student', '2026-01-16 15:01:51', NULL, NULL, 1, NULL),
(18, 'a23csde16', '$2y$10$hZwb617q3iggBUFiz55xcuEiakWcZuMWJtdHU7MEY8PLyIZ0Sh1I.', 'Computer Science', 'student', '2026-01-16 15:01:51', NULL, NULL, 1, NULL),
(19, 'a23csde17', '$2y$10$fsGBEXR/dvyvc9JwcBqFeucpIonaEv.jnPIKT4UM7cvDQSb7J.Qlu', 'Computer Science', 'student', '2026-01-16 15:01:51', NULL, NULL, 1, NULL),
(20, 'a23csde18', '$2y$10$S9PzlBQ3taN.x46hhGiv0.f87a.n5/iwtYLa7PoXd4g97IB69K28O', 'Computer Science', 'student', '2026-01-16 15:01:51', NULL, NULL, 1, NULL),
(26, 'a24mcs11', '$2y$10$PCGxXeU3blt6fgNTcI0UQu9IoLCQLdrifLmBsQDHKEYHjR4tp98mK', 'Mathematics', 'student', '2026-01-19 18:44:12', 'vilva', '2003-06-05', 0, NULL),
(27, 'a24mcs01', '$2y$10$8iZId9wKlGHnTV1xbSIKAu6MPJqBfzVrJXLvXN0ToKCjP03MR5rJS', 'Computer Science', 'student', '2026-01-19 19:14:32', NULL, NULL, 1, NULL),
(28, 'a24mcs02', '$2y$10$ux3PfzMcSpXqPzvrrRN/JegOUKMKwYjVYyzMLiGvaeCtV4evKIde6', 'Computer Science', 'student', '2026-01-19 19:14:32', NULL, NULL, 1, NULL),
(29, 'a24mcs03', '$2y$10$ccaWfiJ8GspmqXWaf1wloOZI9NS3ML8mPibSPnvMay9DR8vpVZ6wi', 'Computer Science', 'student', '2026-01-19 19:14:33', NULL, NULL, 1, NULL),
(30, 'a24mcs04', '$2y$10$atnAKnw9S8mAOQvCmocCyePq4ALqrDRvvO6WC8cgaAKJnNB6a2mWa', 'Computer Science', 'student', '2026-01-19 19:14:33', NULL, NULL, 1, NULL),
(31, 'a24mcs05', '$2y$10$mrYrdxZ5O6xKKqsaIrvnKOaJgOx0/VuUOSTwxrlXHm7ye62Ag6F4K', 'Computer Science', 'student', '2026-01-19 19:14:33', NULL, NULL, 1, NULL),
(32, 'a24mcs06', '$2y$10$IVVoOJd4jYcny6tFUikN6ufc7xLeif6x/G.gKMNOU3oULBiZkvIbW', 'Computer Science', 'student', '2026-01-19 19:14:33', NULL, NULL, 1, NULL),
(33, 'a24mcs07', '$2y$10$6KPMmXGLJOK2e2og9CvCqewx8RfFaIzlrtVAWSIOfncMlQ55u8IgG', 'Computer Science', 'student', '2026-01-19 19:14:33', NULL, NULL, 1, NULL),
(34, 'a24mcs08', '$2y$10$ulfLLykRsehmh4Hx1JFKIunRkyszjS2.MKUqT9HqtAOOXLGSeMyC2', 'Computer Science', 'student', '2026-01-19 19:14:33', NULL, NULL, 1, NULL),
(35, 'a24mcs09', '$2y$10$bY5uF2ZsjlIGCLzELEED/.wtp249D4CW2vrg.mrxys046yN2ICePW', 'Computer Science', 'student', '2026-01-19 19:14:34', 'dd', '2026-01-17', 0, NULL),
(36, 'a24mcs10', '$2y$10$dxbOpBV6HunIjssv9NeVNewyKTx08bsfjIP/uLQe.CTEso3KJRCiW', 'Computer Science', 'student', '2026-01-19 19:14:34', NULL, NULL, 1, NULL),
(37, 'a24mcs12', '$2y$10$R4nXEGYyuIvCxkldHPQra.a2JaVz8AMbrAPQ908gF5DB.z3bNI4kq', 'Computer Science', 'student', '2026-01-19 19:14:34', NULL, NULL, 1, NULL),
(38, 'a24mcs13', '$2y$10$YGMTJGr4QowEgWB/WV0Wnu3zbdo9csFVjJkV0SbDz6p1T0ESeZNOK', 'Computer Science', 'student', '2026-01-19 19:14:34', NULL, NULL, 1, NULL),
(39, 'a24mcs14', '$2y$10$BJoUR1vNPd2JQkrGuFh5sOEaT2aiv.By4/I0sAJvJXB7xLCUlpKWa', 'Computer Science', 'student', '2026-01-19 19:14:34', NULL, NULL, 1, NULL),
(40, 'a24mcs15', '$2y$10$Qt6JNX7.a7LqYG9JEk62cOpuPoeVguFMjzFZgP7/Vp1TLo4znnXVG', 'Computer Science', 'student', '2026-01-19 19:14:35', NULL, NULL, 1, NULL),
(41, 'a24mcs16', '$2y$10$t3FmuZM5Zei1rAijbP3dVeXk3WpdYH68cRkkReMqm3AS.niYt2.9e', 'Computer Science', 'student', '2026-01-19 19:14:35', NULL, NULL, 1, NULL),
(42, 'a24mcs17', '$2y$10$hHhRvE1f5C5xAuPdLyYUGeRDYGTi6yoV.8hHCllxzKrWbYZUkn0Ei', 'Computer Science', 'student', '2026-01-19 19:14:35', NULL, NULL, 1, NULL),
(43, 'a24mcs18', '$2y$10$yV6wyQXcsIYbzaECabsHo.JjZ1SroedYRfj68uBcyCgJbfuY4N4Xm', 'Computer Science', 'student', '2026-01-19 19:14:35', NULL, NULL, 1, NULL),
(44, 'a24mcs19', '$2y$10$bmb.Crz6CNsZAO/BnntpJ.QqFb/qGF6y8rEcKihWdUf0TwF1dFKRy', 'Computer Science', 'student', '2026-01-19 19:14:35', NULL, NULL, 1, NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
