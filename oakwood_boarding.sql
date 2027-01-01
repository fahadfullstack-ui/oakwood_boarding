-- ============================================================================
-- Oakwood Boarding Institute Management System
-- Database: oakwood_boarding
--
-- HOW TO IMPORT:
--   • Live Hosting (InfinityFree / cPanel): First create & select your database
--     in phpMyAdmin, then import this file directly.
--   • Local WAMP / XAMPP: Create an empty database named `oakwood_boarding`
--     in phpMyAdmin, select it, and import this file.
-- ============================================================================

-- CREATE DATABASE IF NOT EXISTS `oakwood_boarding`
--   CHARACTER SET utf8mb4
--   COLLATE utf8mb4_unicode_ci;
-- USE `oakwood_boarding`;

-- Drop tables in reverse dependency order for clean re-imports
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `submissions`;
DROP TABLE IF EXISTS `homework`;
DROP TABLE IF EXISTS `attendance`;
DROP TABLE IF EXISTS `fees`;
DROP TABLE IF EXISTS `parents`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `rooms`;
DROP TABLE IF EXISTS `hostels`;
DROP TABLE IF EXISTS `mess_menu`;
DROP TABLE IF EXISTS `notices`;
DROP TABLE IF EXISTS `staff_users`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Hostels
CREATE TABLE `hostels` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `hostel_name` VARCHAR(100) NOT NULL UNIQUE,
  `warden_name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Rooms
CREATE TABLE `rooms` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `hostel_id` INT UNSIGNED NOT NULL,
  `room_no` VARCHAR(20) NOT NULL UNIQUE,
  `capacity` INT UNSIGNED NOT NULL DEFAULT 3,
  `occupied` INT UNSIGNED NOT NULL DEFAULT 0,
  `facilities` VARCHAR(255) DEFAULT 'Bed, Cupboard, Study Table',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_rooms_hostel` FOREIGN KEY (`hostel_id`)
    REFERENCES `hostels`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3. Staff Users (Wardens & Teachers)
CREATE TABLE `staff_users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `role` ENUM('warden', 'teacher') NOT NULL,
  `department` VARCHAR(100) DEFAULT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Students
CREATE TABLE `students` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `age` TINYINT UNSIGNED NOT NULL,
  `class` VARCHAR(20) NOT NULL,
  `previous_school` VARCHAR(150) DEFAULT NULL,
  `roll_no` VARCHAR(30) NOT NULL UNIQUE,
  `hostel_no` VARCHAR(50) NOT NULL,
  `room_no` VARCHAR(20) DEFAULT NULL,
  `medical_history` TEXT DEFAULT NULL,
  `parent_email` VARCHAR(120) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Parents
CREATE TABLE `parents` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT UNSIGNED NOT NULL,
  `parent_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `phone` VARCHAR(20) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_parents_student` FOREIGN KEY (`student_id`)
    REFERENCES `students`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Fees
CREATE TABLE `fees` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT UNSIGNED NOT NULL,
  `month` VARCHAR(30) NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `due_date` DATE NOT NULL,
  `status` ENUM('Paid', 'Due', 'Overdue') NOT NULL DEFAULT 'Due',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_fees_student` FOREIGN KEY (`student_id`)
    REFERENCES `students`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. Mess Menu
CREATE TABLE `mess_menu` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `day` ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL UNIQUE,
  `breakfast` VARCHAR(200) NOT NULL,
  `lunch` VARCHAR(200) NOT NULL,
  `dinner` VARCHAR(200) NOT NULL
) ENGINE=InnoDB;

-- 8. Homework (Uploaded by Teachers)
CREATE TABLE `homework` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `subject` VARCHAR(80) NOT NULL,
  `class_name` VARCHAR(20) NOT NULL,
  `due_date` DATE NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `uploaded_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_homework_staff` FOREIGN KEY (`uploaded_by`)
    REFERENCES `staff_users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 9. Homework Submissions (Uploaded by Students)
CREATE TABLE `submissions` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `homework_id` INT UNSIGNED NOT NULL,
  `student_id` INT UNSIGNED NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `remarks` VARCHAR(255) DEFAULT NULL,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_submissions_homework` FOREIGN KEY (`homework_id`)
    REFERENCES `homework`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_submissions_student` FOREIGN KEY (`student_id`)
    REFERENCES `students`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 10. Attendance
CREATE TABLE `attendance` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT UNSIGNED NOT NULL,
  `attendance_date` DATE NOT NULL,
  `status` ENUM('Present', 'Absent', 'Leave') NOT NULL DEFAULT 'Present',
  UNIQUE KEY `uniq_student_date` (`student_id`, `attendance_date`),
  CONSTRAINT `fk_attendance_student` FOREIGN KEY (`student_id`)
    REFERENCES `students`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 11. Notices (REST API / Home Notice Board)
CREATE TABLE `notices` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `category` ENUM('Hostel', 'Mess', 'Academic', 'Fees') NOT NULL DEFAULT 'Hostel',
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================================
-- Seed Data
-- Demo Password for ALL accounts below: oakwood123
-- Hash generated via PHP password_hash('oakwood123', PASSWORD_BCRYPT)
-- ============================================================================

INSERT INTO `hostels` (`hostel_name`, `warden_name`, `description`) VALUES
('Hostel A', 'Mr. Kamran Siddiqui', 'Junior & Middle Wing (Classes 5th–7th) — Heated dorms with reading lounge.'),
('Hostel B', 'Mrs. Nadia Farooq', 'Senior Wing (Classes 8th–10th) — Quiet study environment with common room.'),
('Hostel C', 'Mr. Tariq Mehmood', 'Honor Scholars Residence — Panoramic Murree valley view with indoor games.');

INSERT INTO `rooms` (`hostel_id`, `room_no`, `capacity`, `occupied`, `facilities`) VALUES
(1, 'Room 101', 3, 2, 'Bed, Cupboard, Study Table, Heater'),
(1, 'Room 102', 2, 2, 'Bed, Cupboard, Study Table, Balcony'),
(2, 'Room 201', 3, 1, 'Bed, Cupboard, Study Table, Wi-Fi'),
(2, 'Room 202', 2, 1, 'Bed, Cupboard, Study Table, Reading Lamp'),
(3, 'Room 301', 4, 0, 'Bed, Cupboard, Study Table, Locker');

-- Warden & Teacher logins
INSERT INTO `staff_users` (`name`, `email`, `role`, `department`, `password_hash`) VALUES
('Mr. Kamran Siddiqui', 'warden@oakwood.edu.pk', 'warden', 'Hostel Administration', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
('Ms. Ayesha Malik', 'teacher@oakwood.edu.pk', 'teacher', 'Computer Science & Math', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2');

-- Sample Students
INSERT INTO `students` (`name`, `age`, `class`, `previous_school`, `roll_no`, `hostel_no`, `room_no`, `medical_history`, `parent_email`, `password_hash`) VALUES
('Ali Hassan', 14, '8th', 'Beaconhouse Islamabad', 'OAK-2026-001', 'Hostel B', 'Room 201', 'No known allergies.', 'parent@oakwood.edu.pk', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
('Zainab Fatima', 12, '6th', 'Army Public School Rawalpindi', 'OAK-2026-002', 'Hostel A', 'Room 101', 'Mild dust allergy.', 'zainab.parent@oakwood.edu.pk', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
('Hamza Raza', 13, '7th', 'City School Faisalabad', 'OAK-2026-003', 'Hostel A', 'Room 101', 'None', 'hamza.parent@oakwood.edu.pk', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
('Sara Ahmed', 15, '9th', 'Lahore Grammar School', 'OAK-2026-004', 'Hostel B', 'Room 202', 'Uses reading glasses.', 'sara.parent@oakwood.edu.pk', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
('Bilal Tariq', 11, '5th', 'Roots Millennium School', 'OAK-2026-005', 'Hostel A', 'Room 102', 'None', 'bilal.parent@oakwood.edu.pk', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
('Hina Qureshi', 12, '6th', 'Fauji Foundation School', 'OAK-2026-006', 'Hostel A', 'Room 102', 'None', 'hina.parent@oakwood.edu.pk', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2');

-- Sample Parents
INSERT INTO `parents` (`student_id`, `parent_name`, `email`, `phone`, `password_hash`) VALUES
(1, 'Muhammad Hassan', 'parent@oakwood.edu.pk', '03001234567', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
(2, 'Salman Fatima', 'zainab.parent@oakwood.edu.pk', '03017654321', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
(3, 'Raza Mahmood', 'hamza.parent@oakwood.edu.pk', '03211122334', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
(4, 'Ahmed Sheikh', 'sara.parent@oakwood.edu.pk', '03335544332', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
(5, 'Tariq Aziz', 'bilal.parent@oakwood.edu.pk', '03459988776', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2'),
(6, 'Imran Qureshi', 'hina.parent@oakwood.edu.pk', '03024455667', '$2y$10$xwLGC/Okhrc2jrvhn1DhwOXLMDqTqENEB1ecw38hxC4Fmxx/DupW2');

-- Sample Fees
INSERT INTO `fees` (`student_id`, `month`, `amount`, `due_date`, `status`) VALUES
(1, 'October 2026', 28000.00, '2026-10-30', 'Due'),
(1, 'September 2026', 28000.00, '2026-09-30', 'Paid'),
(2, 'October 2026', 25000.00, '2026-10-30', 'Paid'),
(3, 'October 2026', 25000.00, '2026-10-30', 'Overdue'),
(4, 'October 2026', 30000.00, '2026-10-30', 'Due'),
(5, 'October 2026', 24000.00, '2026-10-30', 'Paid'),
(6, 'October 2026', 25000.00, '2026-10-30', 'Due');

-- Weekly Mess Menu (All 7 Days)
INSERT INTO `mess_menu` (`day`, `breakfast`, `lunch`, `dinner`) VALUES
('Monday', 'Paratha, Omelette, Chai', 'Chicken Karahi, Roti, Salad', 'Daal Chana, Jeera Rice, Raita'),
('Tuesday', 'Halwa Puri, Channay, Tea', 'Beef Pulao, Shami Kabab, Salad', 'Mix Sabzi, Fresh Roti, Custard'),
('Wednesday', 'Toast, Boiled Eggs, Jam, Milk', 'Chicken Biryani, Raita, Salad', 'Aloo Gosht, Tandoori Roti'),
('Thursday', 'Aloo Paratha, Yogurt, Chai', 'Daal Makhani, Rice, Kachumber', 'Chicken Qorma, Naan, Kheer'),
('Friday', 'French Toast, Honey, Tea', 'Special Mutanjan & Chicken Roast', 'Palak Paneer, Roti, Green Tea'),
('Saturday', 'Omelette, Bread, Cereal, Milk', 'Chana Pulao, Mint Raita', 'BBQ Tikka, Paratha, Cold Drink'),
('Sunday', 'Nihari, Kulcha, Lassi', 'Chicken Handi, Naan, Salad', 'Vegetable Fried Rice, Manchurian');

-- Sample Notices
INSERT INTO `notices` (`title`, `category`, `message`) VALUES
('Tomorrow Mess Off', 'Mess', 'Mess dinner service will remain closed tomorrow from 7:00 PM to 9:00 PM for annual kitchen sanitization. Packed meals will be provided in hostels.'),
('Fees Due — Last Date 30th Oct', 'Fees', 'Parents are requested to clear October 2026 boarding and tuition dues before 30th October to avoid late fee surcharges.'),
('Room 102 Full', 'Hostel', 'Hostel A — Room 102 has reached full capacity (2/2 occupied). New junior wing applicants will be assigned to Room 101 or Room 301.'),
('Mid-Term Exams Timetable', 'Academic', 'Mid-term examinations for Classes 5th to 10th commence on 15th November. Students must collect roll-number slips from their wardens.');

-- Sample Attendance (Last 7 days for Ali Hassan & others)
INSERT INTO `attendance` (`student_id`, `attendance_date`, `status`) VALUES
(1, '2026-10-19', 'Present'),
(1, '2026-10-20', 'Present'),
(1, '2026-10-21', 'Present'),
(1, '2026-10-22', 'Absent'),
(1, '2026-10-23', 'Present'),
(2, '2026-10-19', 'Present'),
(2, '2026-10-20', 'Present'),
(2, '2026-10-21', 'Leave'),
(2, '2026-10-22', 'Present'),
(2, '2026-10-23', 'Present'),
(3, '2026-10-21', 'Present'),
(3, '2026-10-22', 'Absent'),
(3, '2026-10-23', 'Present'),
(4, '2026-10-21', 'Present'),
(4, '2026-10-22', 'Present'),
(4, '2026-10-23', 'Present');

-- Sample Homework records (matching sample PDFs created later)
INSERT INTO `homework` (`title`, `subject`, `class_name`, `due_date`, `file_path`, `uploaded_by`) VALUES
('HTML5 Semantic Layout Assignment', 'Computer Science', '8th', '2026-11-05', 'homework/sample_html5_assignment.pdf', 2),
('Algebra Linear Equations Worksheet', 'Mathematics', '6th', '2026-11-07', 'homework/sample_math_worksheet.pdf', 2);
