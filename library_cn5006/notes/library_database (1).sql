-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 12, 2026 at 11:42 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `library_database`
--
CREATE DATABASE IF NOT EXISTS `library_database` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `library_database`;

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `author` varchar(150) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `category` varchar(80) NOT NULL,
  `published_year` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `category`, `published_year`, `created_at`) VALUES
(1, 'Η Πραγματικότητα Δεν Είναι Αυτή Που Φαίνεται', 'Carlo Rovelli', '9786185227197', 'Κβαντική Φυσική', 2018, '2026-12-11 14:41:43'),
(2, '1984', 'George Orwell', '9789604538219', 'Επιστημονική Φαντασία', 1949, '2026-12-11 14:41:43'),
(3, '1984', 'George Orwell', '9789604538219', 'Επιστημονική Φαντασία', 1949, '2026-12-11 14:41:43'),
(4, 'The Yellow Wallpaper', 'Charlotte Perkins Gilman', '9780008527921', 'Λογοτεχνία', 2022, '2026-12-11 14:41:43'),
(5, 'A Short Stay in Hell', 'Steven L. Peck', '9780983748427', 'Φιλοσοφική Φαντασία', 2011, '2026-12-11 14:41:43'),
(6, 'A Short Stay in Hell', 'Steven L. Peck', '9780983748427', 'Φιλοσοφική Φαντασία', 2011, '2026-12-11 14:41:43');

-- --------------------------------------------------------

--
-- Stand-in structure for view `book_availability`
-- (See below for the actual view)
--
CREATE TABLE `book_availability` (
`id` int(11)
,`title` varchar(200)
,`author` varchar(150)
,`isbn` varchar(20)
,`category` varchar(80)
,`published_year` int(11)
,`created_at` timestamp
,`status` varchar(9)
,`is_available` int(1)
);

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `loan_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('active','returned','overdue') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `book_id`, `reservation_id`, `loan_date`, `due_date`, `return_date`, `status`) VALUES
(1, 1, 6, 1, '2026-12-12 22:22:37', '2026-12-26', '2026-12-12', 'returned'),
(2, 3, 4, NULL, '2026-12-12 22:29:30', '2026-12-26', NULL, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reserved_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','completed','cancelled') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `book_id`, `reserved_at`, `status`) VALUES
(1, 1, 6, '2026-12-12 22:13:41', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `description`) VALUES
(1, 'member', 'Μέλος της δημοτικής βιβλιοθήκης'),
(2, 'librarian', 'Βιβλιοθηκονόμος');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `created_at`) VALUES
(1, 'Maria', 'maria@maria.gr', '$2y$10$zODMmPnYjlazmDjJ6UTT6OlT.pSx8yZc7I0HLxaGZS3k59omrCaMa', 1, '2026-12-12 22:12:00'),
(2, 'Ioulia', 'ioulia@ioulia.gr', '$2y$10$De/XbxyYw5mo1EOPdKtw5.K3N670OB5jEcIE9x/vxCx6jin/HwZuC', 2, '2026-12-12 22:21:14'),
(3, 'Giannis', 'giannis@giannis.gr', '$2y$10$CeY7rnodUZNUSYyPcx4AAOvyB2T4wg8XrEqtNwuvHRHa01mWHoYQW', 1, '2026-12-12 22:23:46'),
(4, 'Xristina', 'xristina@xristina.gr', '$2y$10$UfKu39AYicqsryP5CHCCvOKeSpRY9bMHafuGt2p9uBhXmrzUozmpm', 2, '2026-12-12 22:24:42');

-- --------------------------------------------------------

--
-- Structure for view `book_availability`
--
DROP TABLE IF EXISTS `book_availability`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `book_availability`  AS SELECT `b`.`id` AS `id`, `b`.`title` AS `title`, `b`.`author` AS `author`, `b`.`isbn` AS `isbn`, `b`.`category` AS `category`, `b`.`published_year` AS `published_year`, `b`.`created_at` AS `created_at`, CASE WHEN exists(select 1 from `loans` `l` where `l`.`book_id` = `b`.`id` AND `l`.`return_date` is null limit 1) THEN 'loaned' WHEN exists(select 1 from `reservations` `r` where `r`.`book_id` = `b`.`id` AND `r`.`status` = 'active' limit 1) THEN 'reserved' ELSE 'available' END AS `status`, !exists(select 1 from `reservations` `r` where `r`.`book_id` = `b`.`id` and `r`.`status` = 'active' limit 1) and !exists(select 1 from `loans` `l` where `l`.`book_id` = `b`.`id` and `l`.`return_date` is null limit 1) AS `is_available` FROM `books` AS `b` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_books_isbn` (`isbn`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idx_loans_reservation` (`reservation_id`),
  ADD KEY `idx_loans_user` (`user_id`),
  ADD KEY `idx_loans_book` (`book_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_res_users` (`user_id`),
  ADD KEY `idx_res_book` (`book_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_roles_name` (`role_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_username` (`username`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `fk_loans_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_loans_reservation` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_loans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_res_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_res_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
