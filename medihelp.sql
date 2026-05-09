-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 20, 2026 at 03:58 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medihelp`
--

-- --------------------------------------------------------

--
-- Table structure for table `clinics`
--

CREATE TABLE `clinics` (
  `id` int(11) NOT NULL,
  `clinic_name` varchar(255) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clinics`
--

INSERT INTO `clinics` (`id`, `clinic_name`, `type`, `location`, `barangay`) VALUES
(1, 'Medical Center Imus', 'Medical Center', 'Imus Diversion Road, Palico IV, Imus, 4103 Cavite', 'Palico'),
(2, 'Our Lady of the Pillar Medical Center', 'Medical Center', 'Tamsui Ave, Imus, 4103 Cavite', 'Aguinaldo Highway'),
(3, 'City of Imus Doctors Hospital', 'Hospital', 'Aguinaldo Hwy, Imus, 4104 Cavite', 'Aguinaldo Highway'),
(4, 'Virata Medical Clinic - Imus', 'Medical Clinic', '80 General Castañeda St, Imus, 4103 Cavite', 'General Yengco'),
(5, 'Paredes Medical Center and Hospital', 'Hospital', 'MI Paredes Building, Aguinaldo Hwy, Imus, Cavite', 'Imus'),
(6, 'Mary Immaculate Medical Clinic and Laboratory', 'Medical Clinic', 'Nueno Ave, Imus, 4104 Cavite', 'Nueno'),
(7, 'Labxpert Medical and Diagnostic Center Inc. - Imus, Cavite', 'Medical Center', 'THE FORD ARCADE Bldg Amparo St, cor E Aguinaldo Hwy, Imus, 4103 Cavite', 'Aguinaldo Highway'),
(8, 'Ospital ng Imus', 'Hospital', '9WVC+F28, Pedro Reyes St., Imus, Cavite Cavite', 'Malagasang'),
(9, 'Vicente-Isabel Multispecialty Clinic and Diagnostic Center', 'Medical Clinic', '493, Imus, 4103 Cavite', 'Bucandala'),
(10, 'Maxicare Primary Care Clinic - Imus', 'Medical Clinic', '3 Patindig Araw, Aguinaldo Hwy, Imus, Cavite', 'Patindig Araw'),
(11, 'Imus City Health Office', 'Health Office', '19 Tahimik St, Imus, Cavite', 'Tahimik'),
(12, 'Imus Eye & ENT Clinic', 'ENT', 'Imus rural bank building, Imus Market Rd, Imus, 4103 Cavite', 'Tanzang Luma'),
(13, 'Bunyi Children And Maternity Clinic (BCMC)', 'Child And Maternity Clinic', 'Patindig Araw Rd, Imus, Cavite', 'Patindig Araw'),
(14, 'MNL Medical Clinic', 'Medical Clinic', '1141 Patindig Araw Rd, Imus, 4104 Cavite', 'Patindig'),
(15, 'CHO 8 (Imus Super Health Center)', 'Medical Center', 'CWCJ+XGJ Legian 2 C, Imus, Cavite', 'Legian'),
(16, 'Healthcare clinic', 'Clinic', '102 General Yengco St, Imus, Cavite', 'Yengco'),
(17, 'Ve-La Maternity and Lying-in Clinic co.', 'Lying-In', 'L6, Medicion 2A, Imus, 4103 Cavite', 'Medicion'),
(18, 'Pagtakhan', 'Clinic', 'Bacoor', 'Maliksi');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_contacts`
--

CREATE TABLE `emergency_contacts` (
  `id` int(11) NOT NULL,
  `location` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_contacts`
--

INSERT INTO `emergency_contacts` (`id`, `location`, `contact`, `created_at`) VALUES
(1, 'Cavite Province', '0917-858-6263', '2025-12-12 04:02:57'),
(2, 'Cavite Province', '0919-061-6584', '2025-12-12 04:02:57'),
(3, 'Cavite Province', '(046) 424-0203', '2025-12-12 04:02:57'),
(4, 'Alfonso', '(046) 483-3613', '2025-12-12 04:02:57'),
(5, 'Alfonso', '(046) 430-1410', '2025-12-12 04:02:57'),
(6, 'Alfonso', '0917-167-7419', '2025-12-12 04:02:57'),
(7, 'Amadeo', '(046) 890-6598', '2025-12-12 04:02:57'),
(8, 'Amadeo', '0917-833-0206', '2025-12-12 04:02:57'),
(9, 'Amadeo', '0961-866-7777', '2025-12-12 04:02:57'),
(10, 'Amadeo', '0917-109-3024', '2025-12-12 04:02:57'),
(11, 'Bacoor City', '0999-221-7882', '2025-12-12 04:02:57'),
(12, 'Bacoor City', '(046) 477-1041 / 417-1100', '2025-12-12 04:02:57'),
(13, 'Bacoor City', '(046) 417-072 / 417-0207', '2025-12-12 04:02:57'),
(14, 'Carmona', '0917-112-0291', '2025-12-12 04:02:57'),
(15, 'Carmona', '(046) 413-0188 / 889-2773', '2025-12-12 04:02:57'),
(16, 'Cavite City', '(046) 484-9600', '2025-12-12 04:02:57'),
(17, 'Cavite City', '(046) 852-2967', '2025-12-12 04:02:57'),
(18, 'Cavite City', '0926-970-7556', '2025-12-12 04:02:57'),
(19, 'Cavite City', '0948-515-0632', '2025-12-12 04:02:57'),
(20, 'Dasmariñas City', '(046) 513-1766', '2025-12-12 04:02:57'),
(21, 'Dasmariñas City', '0917-721-8825', '2025-12-12 04:02:57'),
(22, 'Dasmariñas City', '0908-818-555 / 686-6608 / 513-1766 / 435-0183', '2025-12-12 04:02:57'),
(23, 'Imus City', '(046) 472-2623', '2025-12-12 04:02:57'),
(24, 'Imus City', '0939-912-0672', '2025-12-12 04:02:57'),
(25, 'Imus City', '(046) 472-2625', '2025-12-12 04:02:57'),
(26, 'Imus City', '0919-218-5463', '2025-12-12 04:02:57'),
(27, 'Imus City', '0908-812-0881', '2025-12-12 04:02:57'),
(28, 'Imus City', '0939-912-0887', '2025-12-12 04:02:57'),
(29, 'Imus City', '0919-069-1703', '2025-12-12 04:02:57'),
(30, 'Imus', '09515251883', '2026-01-07 12:01:11'),
(31, 'Marawi', '046-475-222', '2026-01-26 10:10:45');

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `input_text` text NOT NULL,
  `detected_symptoms` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`detected_symptoms`)),
  `top_diseases` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`top_diseases`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`id`, `user_id`, `input_text`, `detected_symptoms`, `top_diseases`, `created_at`) VALUES
(1, 1, 'My head hurts.', '[\"headache\"]', '[{\"disease\":\"Migraine\",\"score\":1},{\"disease\":\"Tension Headache\",\"score\":1},{\"disease\":\"Flu\",\"score\":1}]', '2025-11-19 12:45:45');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `device` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `login_time` datetime DEFAULT current_timestamp(),
  `location` varchar(255) DEFAULT NULL,
  `archived` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `email`, `role`, `ip_address`, `device`, `status`, `login_time`, `location`, `archived`) VALUES
(1, 1, 'jasminevillafuerte4@gmail.com', 'user', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'Success', '2026-02-18 16:32:25', NULL, 1),
(2, NULL, 'admin@medihelp.com', 'unknown', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'Failed', '2026-02-20 21:48:24', 'Unknown, Unknown, Unknown', 1),
(3, NULL, 'admin@medivoice.com', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'Failed', '2026-02-20 22:03:54', 'Unknown, Unknown, Unknown', 1),
(4, 10, 'admin@medivoice.com', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'Success', '2026-02-20 22:04:01', 'Unknown, Unknown, Unknown', 1),
(5, NULL, 'admin@medivoice.com', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'Failed', '2026-02-20 22:38:24', 'Unknown, Unknown, Unknown', 0),
(6, 10, 'admin@medivoice.com', 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'Success', '2026-02-20 22:38:32', 'Unknown, Unknown, Unknown', 1);

-- --------------------------------------------------------

--
-- Table structure for table `symptom_checks`
--

CREATE TABLE `symptom_checks` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `input_text` text NOT NULL,
  `detected_symptoms` text DEFAULT NULL,
  `top_diseases` text DEFAULT NULL,
  `saved_auto` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `symptom_checks`
--

INSERT INTO `symptom_checks` (`id`, `user_id`, `input_text`, `detected_symptoms`, `top_diseases`, `saved_auto`, `created_at`) VALUES
(1, 2, 'I have a head headache.', '[\"headache\"]', '[{\"disease\":\"Migraine\",\"score\":1},{\"disease\":\"Tension Headache\",\"score\":1},{\"disease\":\"Flu\",\"score\":1}]', 0, '2025-11-13 09:26:24'),
(2, 1, 'My head hurts', '[\"headache\"]', '[{\"disease\":\"Migraine\",\"score\":1},{\"disease\":\"Tension Headache\",\"score\":1},{\"disease\":\"Flu\",\"score\":1}]', 0, '2025-11-18 08:15:20'),
(3, 1, 'My muscle hurts.', '[]', '[]', 0, '2025-11-19 20:39:51');

-- --------------------------------------------------------

--
-- Table structure for table `symptom_history`
--

CREATE TABLE `symptom_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date_diagnosed` datetime NOT NULL DEFAULT current_timestamp(),
  `symptoms_text` text NOT NULL,
  `detected_symptoms` text DEFAULT NULL,
  `related_conditions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `symptom_history`
--

INSERT INTO `symptom_history` (`id`, `user_id`, `date_diagnosed`, `symptoms_text`, `detected_symptoms`, `related_conditions`) VALUES
(1, 1, '2025-11-25 17:31:17', 'My back hurts.', 'headache, abdominal pain', 'Migraine, Tension Headache, Flu, Appendicitis, Ulcer, Gallstones'),
(2, 1, '2026-01-08 01:33:28', 'I have to see.', 'fever, fatigue, headache, cough, shortness of breath, sore throat, runny nose, nausea, vomiting, abdominal pain, diarrhea', 'Flu, Food Poisoning, COVID-19, Infection, Migraine, Common Cold, Pneumonia, Dengue, Anemia, CFS, Thyroid Issues, Tension Headache, Bronchitis, Asthma, COPD, Tonsillitis, Allergy, Cold, Sinusitis, Gastritis, Pregnancy, Gastroenteritis, Appendicitis, Ulcer, Gallstones, IBS'),
(3, 1, '2026-01-08 01:33:57', 'I am I feel so tired and I feel like I am come to vomit and sometimes I feel dizzy.', 'fever, fatigue, headache, cough, shortness of breath, sore throat, runny nose, nausea, vomiting, abdominal pain, diarrhea', 'Flu, Food Poisoning, COVID-19, Infection, Migraine, Common Cold, Pneumonia, Dengue, Anemia, CFS, Thyroid Issues, Tension Headache, Bronchitis, Asthma, COPD, Tonsillitis, Allergy, Cold, Sinusitis, Gastritis, Pregnancy, Gastroenteritis, Appendicitis, Ulcer, Gallstones, IBS'),
(4, 1, '2026-01-08 01:34:13', 'I am I feel so tired and I feel like I am come to vomit and sometimes I feel dizzy.', 'fever, fatigue, headache, cough, shortness of breath, sore throat, runny nose, nausea, vomiting, abdominal pain, diarrhea', 'Flu, Food Poisoning, COVID-19, Infection, Migraine, Common Cold, Pneumonia, Dengue, Anemia, CFS, Thyroid Issues, Tension Headache, Bronchitis, Asthma, COPD, Tonsillitis, Allergy, Cold, Sinusitis, Gastritis, Pregnancy, Gastroenteritis, Appendicitis, Ulcer, Gallstones, IBS'),
(5, 1, '2026-01-08 09:01:13', 'My head hurts.', 'headache, abdominal pain', 'Migraine, Tension Headache, Flu, Appendicitis, Ulcer, Gallstones'),
(6, 1, '2026-01-26 18:02:31', 'Musea.', '', ''),
(7, 1, '2026-01-26 18:02:48', 'Blue.', '', ''),
(8, 1, '2026-01-26 18:02:54', 'Flu.', '', ''),
(9, 1, '2026-01-26 18:03:00', 'Flu.', '', ''),
(10, 1, '2026-01-26 18:03:21', 'My head hurts.', 'headache, abdominal pain', 'Migraine, Tension Headache, Flu, Appendicitis, Ulcer, Gallstones');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `birthday` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `last_login` datetime DEFAULT NULL,
  `status` enum('active','archived') NOT NULL DEFAULT 'active',
  `archived` tinyint(1) DEFAULT 0,
  `failed_attempts` int(11) DEFAULT 0,
  `lock_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `middle_name`, `birthday`, `email`, `password`, `created_at`, `role`, `last_login`, `status`, `archived`, `failed_attempts`, `lock_until`) VALUES
(1, 'Jasmine', 'villafuerte', 'aguilar', '2004-05-13', 'jasminevillafuerte4@gmail.com', '$2y$10$BQbUummysUnrVEvE91BvT.WplE9ylVv2DNZcvycN49DMIzSFBb0qi', '2025-11-08 13:26:25', 'user', NULL, 'active', 0, 0, NULL),
(2, 'Prencis Joy', 'Libron', 'lamoste', '1999-10-19', 'prencisjoy.libron@cvsu.edu.ph', '$2y$10$8Vk6CfIUi9S3HQ.r/hGFUOleG/IIqr5Y7dsnkVEArGQkKtSKSAeI6', '2025-11-13 01:06:09', 'user', NULL, 'active', 1, 0, NULL),
(10, 'Admin', 'Account', '', '1990-01-01', 'admin@medivoice.com', '$2y$10$/r9.0PXZYhmFTU5NHzUxyOM2WVL9oCleeiRJxck1HVy8heFRBkMbi', '2025-12-07 23:46:22', 'admin', NULL, 'active', 0, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_activity`
--

CREATE TABLE `user_activity` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `clinics`
--
ALTER TABLE `clinics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_contacts`
--
ALTER TABLE `emergency_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `symptom_checks`
--
ALTER TABLE `symptom_checks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `symptom_history`
--
ALTER TABLE `symptom_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_activity`
--
ALTER TABLE `user_activity`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clinics`
--
ALTER TABLE `clinics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `emergency_contacts`
--
ALTER TABLE `emergency_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `symptom_checks`
--
ALTER TABLE `symptom_checks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `symptom_history`
--
ALTER TABLE `symptom_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user_activity`
--
ALTER TABLE `user_activity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `history`
--
ALTER TABLE `history`
  ADD CONSTRAINT `history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `symptom_history`
--
ALTER TABLE `symptom_history`
  ADD CONSTRAINT `symptom_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_activity`
--
ALTER TABLE `user_activity`
  ADD CONSTRAINT `user_activity_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
