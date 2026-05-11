-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 03:47 PM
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
-- Database: `eventify_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `event_location` varchar(255) NOT NULL,
  `event_description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_name`, `event_date`, `event_location`, `event_description`, `created_at`) VALUES
(12, 'Summer Music Festival', '2026-05-21', 'Bute Park, Cardiff', 'An outdoor live music event with local and international artists.', '2026-05-10 11:33:42'),
(13, 'Business Networking Expo', '2026-05-19', 'Cardiff Central', 'A networking event for entrepreneurs, startups, and business professionals.', '2026-05-10 11:34:28'),
(14, 'Charity Marathon 2026', '2026-05-19', 'Cardiff Bay', 'A community marathon organised to raise funds for local charities.', '2026-05-10 11:35:00'),
(15, 'Web Development Workshop', '2026-05-13', 'Cardiff Met University', 'A hands-on workshop covering frontend and backend web technologies.', '2026-05-10 11:38:08'),
(16, 'International Food Fair', '2026-05-21', 'Cardiff Market', 'A multicultural food festival featuring cuisines from different countries.', '2026-05-10 11:39:35'),
(23, 'Summer Music Festival', '2026-05-11', 'Cardiff city centre', 'the biggest festival in cardiff', '2026-05-10 14:14:43'),
(28, 'Summer Music Festival', '2026-05-13', 'Cardiff city centre', 'kjsdfh  kajsdfhk', '2026-05-11 11:57:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
