-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 01:29 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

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
  `book_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `author` varchar(150) NOT NULL,
  `publisher` varchar(100) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `category_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `title`, `author`, `publisher`, `isbn`, `category_id`, `description`, `cover_image`) VALUES
(1, 'Ζορμπάς', 'Νίκος Καζαντζάκης', 'Εκδόσεις Καζαντζάκη', '978-960-7948-01-2', 1, 'Η ιστορία ενός νεαρού διανοούμενου και του Αλέξη Ζορμπά στην Κρήτη.', NULL),
(2, 'Ζορμπάς', 'Νίκος Καζαντζάκης', 'Εκδόσεις Καζαντζάκη', '978-960-7948-01-2', 1, 'Η ιστορία ενός νεαρού διανοούμενου και του Αλέξη Ζορμπά στην Κρήτη.', NULL),
(3, 'Η Φόνισσα', 'Αλέξανδρος Παπαδιαμάντης', 'Ίκαρος', '978-960-7233-15-6', 1, 'Νουβέλα για τη Φραγκογιαννού και τη ζωή στη Σκιάθο.', NULL),
(4, 'Το Όνομα του Ρόδου', 'Ουμπέρτο Έκο', 'Γνώση', '978-960-235-118-9', 1, 'Μυστήριο σε ένα μεσαιωνικό μοναστήρι.', NULL),
(5, 'Οι Αόρατες Πόλεις', 'Ίταλο Καλβίνο', 'Καστανιώτης', '978-960-03-1234-5', 1, NULL, NULL),
(6, '1984', 'Τζορτζ Όργουελ', 'Κέδρος', '978-960-04-2101-9', 1, 'Το κλασικό δυστοπικό μυθιστόρημα.', NULL),
(7, '1984', 'Τζορτζ Όργουελ', 'Κέδρος', '978-960-04-2101-9', 1, 'Το κλασικό δυστοπικό μυθιστόρημα.', NULL),
(8, 'Ιστορία του Πελοποννησιακού Πολέμου', 'Θουκυδίδης', 'Κάκτος', '978-960-382-019-4', 2, NULL, NULL),
(9, 'Βυζάντιο: Ιστορία μιας αυτοκρατορίας', 'Τζούντιθ Χέριν', 'Ψυχογιός', '978-960-453-722-3', 2, NULL, NULL),
(10, 'Ο Μικρός Πρίγκιπας', 'Αντουάν ντε Σαιντ-Εξιπερί', 'Πατάκης', '978-960-16-0547-7', 3, 'Ένα από τα πιο αγαπημένα βιβλία για μικρούς και μεγάλους.', NULL),
(11, 'Ο Μικρός Πρίγκιπας', 'Αντουάν ντε Σαιντ-Εξιπερί', 'Πατάκης', '978-960-16-0547-7', 3, 'Ένα από τα πιο αγαπημένα βιβλία για μικρούς και μεγάλους.', NULL),
(12, 'Το Καπλάνι της Βιτρίνας', 'Άλκη Ζέη', 'Μεταίχμιο', '978-960-501-231-1', 3, NULL, NULL),
(13, 'Σύντομη Ιστορία του Χρόνου', 'Stephen Hawking', 'Κάτοπτρο', '978-960-7023-52-7', 4, 'Από τη Μεγάλη Έκρηξη στις μαύρες τρύπες.', NULL),
(14, 'Το Εγωιστικό Γονίδιο', 'Ρίτσαρντ Ντόκινς', 'Κάτοπτρο', '978-960-7023-41-1', 4, NULL, NULL),
(15, 'Η Μαγειρική της Γιαγιάς', 'Βέφα Αλεξιάδου', 'Βέφα', '978-960-87911-0-3', 5, 'Παραδοσιακές ελληνικές συνταγές.', NULL),
(16, 'Ποιήματα', 'Κ. Π. Καβάφης', 'Ίκαρος', '978-960-7233-04-0', 6, NULL, NULL),
(17, 'Άξιον Εστί', 'Οδυσσέας Ελύτης', 'Ίκαρος', '978-960-7233-33-0', 6, NULL, NULL),
(18, 'Δράκουλας', 'Μπραμ Στόκερ', 'Ψυχογιός', '978-960-453-118-4', 7, NULL, NULL),
(19, 'Η Ιστορία της Τέχνης', 'Ε. Χ. Γκόμπριχ', 'ΜΙΕΤ', '978-960-250-150-8', 8, 'Η πιο γνωστή εισαγωγή στην ιστορία της τέχνης.', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(4, 'Επιστήμες'),
(2, 'Ιστορία'),
(1, 'Λογοτεχνία'),
(5, 'Μαγειρικής'),
(3, 'Παιδικά'),
(6, 'Ποίησης'),
(8, 'Τέχνες'),
(7, 'Τρόμου');

-- --------------------------------------------------------

--
-- Table structure for table `fines`
--

CREATE TABLE `fines` (
  `fine_id` int(11) NOT NULL,
  `loan_id` int(11) NOT NULL,
  `days_late` int(11) NOT NULL,
  `amount` decimal(6,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `paid_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `loan_id` int(11) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('reservation','loan','return','due_soon','overdue','fine') NOT NULL,
  `message` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reservation_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','cancelled','completed') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `user_id`, `book_id`, `reservation_date`, `status`) VALUES
(1, 5, 18, '2026-12-14 20:15:53', 'cancelled'),
(2, 5, 17, '2026-12-14 20:16:00', 'cancelled'),
(3, 5, 19, '2026-12-14 20:16:03', 'cancelled'),
(4, 5, 3, '2026-12-14 20:16:06', 'cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(2, 'Βιβλιοθηκονόμος'),
(1, 'Μέλος');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `first_name`, `last_name`, `phone`, `role_id`, `created_at`) VALUES
(5, 'Monica', 'member@kodix.test', '$2y$10$cNPeEaiOiZS.8sIDlaTGQu5PeT/h3Ctj7qVEc97nITBzbXG9/u0O2', 'Monica', 'Belluci', '6977777777', 1, '2026-12-13 20:31:28'),
(6, 'Mike', 'librarian@kodix.test', '$2y$10$2b.PUWc8kgSp5SKWIYPLmOjLqH.yFznSGf3EPiIH0ES7cZySIaixe', 'Mike', 'Tyson', '6977777666', 2, '2026-12-13 20:32:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `fk_books_categories` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `fines`
--
ALTER TABLE `fines`
  ADD PRIMARY KEY (`fine_id`),
  ADD UNIQUE KEY `loan_id` (`loan_id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`loan_id`),
  ADD KEY `fk_loans_reservations` (`reservation_id`),
  ADD KEY `fk_loans_users` (`user_id`),
  ADD KEY `fk_loans_books` (`book_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `fk_reservations_users` (`user_id`),
  ADD KEY `fk_reservations_books` (`book_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_users_roles` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `fines`
--
ALTER TABLE `fines`
  MODIFY `fine_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `loan_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_books_categories` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON UPDATE CASCADE;

--
-- Constraints for table `fines`
--
ALTER TABLE `fines`
  ADD CONSTRAINT `fk_fines_loans` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`loan_id`) ON UPDATE CASCADE;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `fk_loans_books` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_loans_reservations` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_loans_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_reservations_books` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservations_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
