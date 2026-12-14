-- Βάση δεδομένων Δημοτικής Βιβλιοθήκης για την εργασία CN5006
-- Μαρία Ιουλία Γουναρίδη/ΑΜ:3238617
-- Engine: InnoDB / Charset: utf8mb4 (Ελληνικά)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Δημιουργία και επιλογή της βάσης
CREATE DATABASE IF NOT EXISTS `library_database`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `library_database`;

SET FOREIGN_KEY_CHECKS = 0;
DROP VIEW IF EXISTS `book_availability`;
DROP TABLE IF EXISTS `loans`;
DROP TABLE IF EXISTS `reservations`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;
SET FOREIGN_KEY_CHECKS = 1;

-- Πίνακας 1: Ρόλοι χρηστών (roles)
CREATE TABLE `roles` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `role_name` VARCHAR(50) NOT NULL,
    `description` VARCHAR(150) DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_roles_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Πίνακας 2: Χρήστες (users)
CREATE TABLE `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role_id` INT(11) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_username` (`username`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role` (`role_id`),
    CONSTRAINT `fk_users_role`
        FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Πίνακας 3: Βιβλία (books)
-- Κάθε βιβλίο αντιστοιχεί σε ένα φυσικό αντίτυπο 
CREATE TABLE `books` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(200) NOT NULL,
    `author` VARCHAR(150) NOT NULL,
    `isbn` VARCHAR(20) NOT NULL,
    `category` VARCHAR(80) NOT NULL,
    `published_year` INT(11) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_books_isbn` (`isbn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Πίνακας 4: Κρατήσεις (reservations)
CREATE TABLE `reservations` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) NOT NULL,
    `book_id` INT(11) NOT NULL,
    `reserved_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('active','completed','cancelled') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`id`),
    KEY `idx_res_users` (`user_id`),
    KEY `idx_res_book` (`book_id`),
    CONSTRAINT `fk_res_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_res_book`
        FOREIGN KEY (`book_id`) REFERENCES `books` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Πίνακας 5: Δανεισμοί (loans)
CREATE TABLE `loans` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `user_id` INT(11) NOT NULL,
    `book_id` INT(11) NOT NULL,
    `reservation_id` INT(11) DEFAULT NULL,
    `loan_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `due_date` DATE NOT NULL,
    `return_date` DATE DEFAULT NULL,
    `status` ENUM('active','returned','overdue') NOT NULL DEFAULT 'active',
    PRIMARY KEY (`id`),
    KEY `idx_loans_user` (`user_id`),
    KEY `idx_loans_book` (`book_id`),
    UNIQUE KEY `idx_loans_reservation` (`reservation_id`),
    CONSTRAINT `fk_loans_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_loans_book`
        FOREIGN KEY (`book_id`) REFERENCES `books` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_loans_reservation`
        FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Οψη διαθεσιμότητας αντίτυπων χωρις διπλή αποθήκευση κατάστασης
CREATE VIEW `book_availability` AS
SELECT
    b.id,
    b.title,
    b.author,
    b.isbn,
    b.category,
    b.published_year,
    b.created_at,
    CASE
        WHEN EXISTS (
            SELECT 1 FROM `loans` l
            WHERE l.book_id = b.id AND l.return_date IS NULL
        ) THEN 'loaned'
        WHEN EXISTS (
            SELECT 1 FROM `reservations` r
            WHERE r.book_id = b.id AND r.status = 'active'
        ) THEN 'reserved'
        ELSE 'available'
    END AS `status`,
    (
        NOT EXISTS (
            SELECT 1 FROM `reservations` r
            WHERE r.book_id = b.id AND r.status = 'active'
        )
        AND NOT EXISTS (
            SELECT 1 FROM `loans` l
            WHERE l.book_id = b.id AND l.return_date IS NULL
        )
    ) AS `is_available`
FROM `books` b;


-- Αρχικά Δεδομένα
INSERT INTO `roles` (`id`, `role_name`, `description`) VALUES
(1, 'member', 'Μέλος της δημοτικής βιβλιοθήκης'),
(2, 'librarian', 'Βιβλιοθηκονόμος');

INSERT INTO `books` (`title`, `author`, `isbn`, `category`, `published_year`) VALUES
('Η Πραγματικότητα Δεν Είναι Αυτή Που Φαίνεται', 'Carlo Rovelli', '9786185227197', 'Κβαντική Φυσική', 2018),
('1984', 'George Orwell', '9789604538219', 'Επιστημονική Φαντασία', 1949),
('1984', 'George Orwell', '9789604538219', 'Επιστημονική Φαντασία', 1949),
('The Yellow Wallpaper', 'Charlotte Perkins Gilman', '9780008527921', 'Λογοτεχνία', 2022),
('A Short Stay in Hell', 'Steven L. Peck', '9780983748427', 'Φιλοσοφική Φαντασία', 2011),
('A Short Stay in Hell', 'Steven L. Peck', '9780983748427', 'Φιλοσοφική Φαντασία', 2011);

COMMIT;