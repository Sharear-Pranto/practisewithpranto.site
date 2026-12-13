-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 05:59 PM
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
-- Database: `question_generator`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `subject_type` varchar(120) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `user_name`, `role`, `action`, `subject_type`, `subject_id`, `description`, `properties`, `ip`, `created_at`) VALUES
(1, 1, 'Admin', 'admin', 'admin.registered', 'User', 1, 'The Admin account was created.', NULL, '127.0.0.1', '2026-11-16 03:43:17'),
(2, 1, 'Admin', 'admin', 'auth.login', 'User', 1, 'Signed in.', NULL, '127.0.0.1', '2026-11-16 03:43:57'),
(3, 1, 'Admin', 'admin', 'moderator.created', 'User', 2, 'Added moderator sharearislampranto@yahoo.com.', '{\"permissions\":[\"papers.generate\"],\"courses\":[]}', '127.0.0.1', '2026-11-16 03:47:36'),
(4, 2, 'Sharear Islam Pranto', 'moderator', 'auth.login', 'User', 2, 'Signed in.', NULL, '127.0.0.1', '2026-11-16 03:48:20'),
(5, 1, 'Admin', 'admin', 'moderator.updated', 'User', 2, 'Updated moderator sharearislampranto@yahoo.com.', '{\"permissions\":{\"before\":[\"papers.generate\"],\"after\":[\"papers.generate\"]},\"courses\":[]}', '127.0.0.1', '2026-11-16 03:49:19'),
(6, 1, 'Admin', 'admin', 'moderator.updated', 'User', 2, 'Updated moderator sharearislampranto@yahoo.com.', '{\"permissions\":{\"before\":[\"papers.generate\"],\"after\":[\"papers.generate\"]},\"courses\":[]}', '127.0.0.1', '2026-11-16 03:49:28'),
(7, 1, 'Admin', 'admin', 'moderator.updated', 'User', 2, 'Updated moderator sharearislampranto@yahoo.com.', '{\"permissions\":{\"before\":[\"papers.generate\"],\"after\":[\"papers.generate\"]},\"courses\":[]}', '127.0.0.1', '2026-11-16 03:49:33'),
(8, 1, 'Admin', 'admin', 'moderator.updated', 'User', 2, 'Updated moderator sharearislampranto@yahoo.com.', '{\"permissions\":{\"before\":[\"papers.generate\"],\"after\":[\"papers.generate\"]},\"courses\":[]}', '127.0.0.1', '2026-11-16 03:51:02'),
(9, 1, 'Admin', 'admin', 'moderator.deactivated', 'User', 2, 'Inactive: sharearislampranto@yahoo.com.', NULL, '127.0.0.1', '2026-11-16 03:51:43'),
(10, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for sharearislampranto@yahoo.com.', NULL, '127.0.0.1', '2026-11-16 03:52:08'),
(11, 1, 'Admin', 'admin', 'moderator.activated', 'User', 2, 'Active: sharearislampranto@yahoo.com.', NULL, '127.0.0.1', '2026-11-16 03:52:12'),
(12, 1, 'Admin', 'admin', 'auth.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-16 03:52:37'),
(13, 1, 'Admin', 'admin', 'auth.login', 'User', 1, 'Signed in.', NULL, '127.0.0.1', '2026-11-16 03:52:43'),
(14, 3, 'Creeper', 'student', 'student.registered', 'User', 3, 'Registered.', NULL, '127.0.0.1', '2026-11-16 03:58:10'),
(15, 3, 'Creeper', 'student', 'student.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-16 03:59:05'),
(16, 3, 'Creeper', 'student', 'student.login', 'User', 3, 'Signed in.', NULL, '127.0.0.1', '2026-11-16 03:59:46'),
(17, 1, 'Admin', 'admin', 'course.created', 'Course', 1, 'Created course \"General Mathematics for Class 9\".', NULL, '127.0.0.1', '2026-11-16 04:02:06'),
(18, 2, 'aloneMask', 'moderator', 'auth.login', 'User', 2, 'Signed in.', NULL, '127.0.0.1', '2026-11-16 04:06:11'),
(19, 1, 'Admin', 'admin', 'moderator.permissions_changed', 'User', 2, 'Updated moderator sharearislampranto@yahoo.com.', '{\"permissions\":{\"before\":[\"papers.generate\"],\"after\":[\"courses.manage\",\"papers.generate\",\"students.manage\"]},\"courses\":[]}', '127.0.0.1', '2026-11-16 04:08:58'),
(20, 2, 'aloneMask', 'moderator', 'course.created', 'Course', 2, 'Created course \"Mathmatics for class 8\".', NULL, '127.0.0.1', '2026-11-16 04:09:39'),
(21, 1, 'Admin', 'admin', 'moderator.removed', NULL, NULL, 'Removed moderator sharearislampranto@yahoo.com.', NULL, '127.0.0.1', '2026-11-16 04:24:07'),
(22, 1, 'Admin', 'admin', 'course.student_enrolled', 'Course', 2, 'creeper@minecraft.com enrolled in \"Mathmatics for class 8\".', NULL, '127.0.0.1', '2026-11-16 04:24:31'),
(23, 4, 'Sharear Islam Pranto', 'student', 'student.registered', 'User', 4, 'Registered.', NULL, '127.0.0.1', '2026-11-16 04:25:19'),
(24, NULL, NULL, NULL, 'student.reset_requested', NULL, NULL, 'Password reset link requested for sharearislampranto@yahoo.com.', NULL, '127.0.0.1', '2026-11-16 04:25:51'),
(25, 1, 'Admin', 'admin', 'auth.login', 'User', 1, 'Signed in.', NULL, '127.0.0.1', '2026-11-16 07:44:20'),
(26, 1, 'Admin', 'admin', 'auth.login', 'User', 1, 'Signed in.', NULL, '127.0.0.1', '2026-11-16 12:05:19'),
(27, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for sharearislamp@gmail.com.', NULL, '127.0.0.1', '2026-11-16 12:58:56'),
(28, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for sharearislamp@gmail.com.', NULL, '127.0.0.1', '2026-11-16 12:59:05'),
(29, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for sharearislamp@gmail.com.', NULL, '127.0.0.1', '2026-11-16 13:00:26'),
(30, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for sharearislamp@gmail.com.', NULL, '127.0.0.1', '2026-11-16 13:00:31'),
(31, 5, 'Admin', 'admin', 'admin.registered', 'User', 5, 'The Admin account was created.', NULL, '127.0.0.1', '2026-11-16 13:02:23'),
(32, 5, 'Admin', 'admin', 'course.student_enrolled', 'Course', 1, 'creeper@minecraft.com enrolled in \"General Mathematics for Class 9\".', NULL, '127.0.0.1', '2026-11-16 13:03:04'),
(33, 5, 'Admin', 'admin', 'course.deleted', NULL, NULL, 'Deleted course \"General Mathematics for Class 9\".', NULL, '127.0.0.1', '2026-11-16 13:03:20'),
(34, 5, 'Admin', 'admin', 'auth.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-16 13:09:39'),
(35, 6, 'Steve', 'student', 'student.registered', 'User', 6, 'Registered with Student ID 85037689.', NULL, '127.0.0.1', '2026-11-16 13:13:12'),
(36, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-16 13:13:53'),
(37, 5, 'Admin', 'admin', 'moderator.created', 'User', 7, 'Added moderator sam@altman.com.', '{\"permissions\":[\"questions.manage\",\"papers.generate\",\"history.view\",\"exams.create\",\"exams.publish\",\"exams.delete\",\"students.manage\",\"courses.manage\",\"results.view\",\"results.export\"],\"courses\":[]}', '127.0.0.1', '2026-11-16 13:15:15'),
(38, 7, 'SamAltman', 'moderator', 'auth.login', 'User', 7, 'Signed in.', NULL, '127.0.0.1', '2026-11-16 13:15:44'),
(39, 7, 'SamAltman', 'moderator', 'student.phone_changed', 'User', 3, 'Set the phone number of student 93479883 to +8801999444555.', NULL, '127.0.0.1', '2026-11-16 13:16:02'),
(40, 7, 'SamAltman', 'moderator', 'course.student_removed', 'Course', 2, 'Student 93479883 removed from \"Mathmatics for class 8\".', NULL, '127.0.0.1', '2026-11-16 13:16:23'),
(41, 7, 'SamAltman', 'moderator', 'course.student_enrolled', 'Course', 2, 'Student 85037689 enrolled in \"Mathmatics for class 8\".', NULL, '127.0.0.1', '2026-11-16 13:16:31'),
(42, 5, 'Admin', 'admin', 'moderator.permissions_changed', 'User', 7, 'Updated moderator sam@altman.com.', '{\"permissions\":{\"before\":[\"courses.manage\",\"exams.create\",\"exams.delete\",\"exams.publish\",\"history.view\",\"papers.generate\",\"questions.manage\",\"results.export\",\"results.view\",\"students.manage\"],\"after\":[\"courses.manage\",\"exams.create\",\"exams.delete\",\"exams.publish\",\"history.view\",\"papers.generate\",\"results.export\",\"results.view\",\"students.manage\"]},\"courses\":[]}', '127.0.0.1', '2026-11-16 13:21:17'),
(43, 5, 'Admin', 'admin', 'moderator.permissions_changed', 'User', 7, 'Updated moderator sam@altman.com.', '{\"permissions\":{\"before\":[\"courses.manage\",\"exams.create\",\"exams.delete\",\"exams.publish\",\"history.view\",\"papers.generate\",\"results.export\",\"results.view\",\"students.manage\"],\"after\":[\"courses.manage\",\"exams.create\",\"exams.delete\",\"exams.publish\",\"history.view\",\"papers.generate\",\"questions.manage\",\"results.export\",\"results.view\",\"students.manage\"]},\"courses\":[]}', '127.0.0.1', '2026-11-16 13:23:09'),
(44, 5, 'Admin', 'admin', 'course.created', 'Course', 3, 'Created course \"mwe\".', NULL, '127.0.0.1', '2026-11-16 13:26:58'),
(45, 5, 'Admin', 'admin', 'moderator.updated', 'User', 7, 'Updated moderator sam@altman.com.', '{\"permissions\":{\"before\":[\"courses.manage\",\"exams.create\",\"exams.delete\",\"exams.publish\",\"history.view\",\"papers.generate\",\"questions.manage\",\"results.export\",\"results.view\",\"students.manage\"],\"after\":[\"courses.manage\",\"exams.create\",\"exams.delete\",\"exams.publish\",\"history.view\",\"papers.generate\",\"questions.manage\",\"results.export\",\"results.view\",\"students.manage\"]},\"courses\":[3]}', '127.0.0.1', '2026-11-16 13:27:07'),
(46, 5, 'Admin', 'admin', 'moderator.deactivated', 'User', 7, 'Inactive: sam@altman.com.', NULL, '127.0.0.1', '2026-11-16 13:27:30'),
(47, 5, 'Admin', 'admin', 'moderator.activated', 'User', 7, 'Active: sam@altman.com.', NULL, '127.0.0.1', '2026-11-16 13:27:31'),
(48, 5, 'Admin', 'admin', 'moderator.permissions_changed', 'User', 7, 'Updated moderator sam@altman.com.', '{\"permissions\":{\"before\":[\"courses.manage\",\"exams.create\",\"exams.delete\",\"exams.publish\",\"history.view\",\"papers.generate\",\"questions.manage\",\"results.export\",\"results.view\",\"students.manage\"],\"after\":[\"history.view\",\"papers.generate\",\"questions.manage\",\"results.export\",\"results.view\",\"students.manage\"]},\"courses\":[3]}', '127.0.0.1', '2026-11-16 13:27:56'),
(49, 7, 'SamAltman', 'moderator', 'auth.login', 'User', 7, 'Signed in.', NULL, '127.0.0.1', '2026-11-16 13:28:13'),
(50, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 02:11:54'),
(51, 6, 'Steve', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 02:18:26'),
(52, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 06:44:11'),
(53, 5, 'Admin', 'admin', 'auth.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-17 07:06:30'),
(54, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 07:07:18'),
(55, 5, 'Admin', 'admin', 'auth.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-17 07:09:53'),
(56, 6, 'Steve', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 07:10:14'),
(57, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 07:11:02'),
(58, 5, 'Admin', 'admin', 'auth.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-17 07:16:41'),
(59, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 07:16:43'),
(60, 6, 'Steve', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 07:19:52'),
(61, 5, 'Admin', 'admin', 'exam.created', 'Exam', 1, 'Created examination \"gg\".', NULL, '127.0.0.1', '2026-11-17 07:46:09'),
(62, 5, 'Admin', 'admin', 'exam.updated', 'Exam', 1, 'Updated examination \"gg\".', NULL, '127.0.0.1', '2026-11-17 07:46:42'),
(63, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 1, '30 random question(s) added to \"gg\".', NULL, '127.0.0.1', '2026-11-17 07:47:41'),
(64, 5, 'Admin', 'admin', 'exam.published', 'Exam', 1, 'Published \"gg\" as version 1.', '{\"version\":1}', '127.0.0.1', '2026-11-17 07:48:08'),
(65, 5, 'Admin', 'admin', 'course.updated', 'Course', 3, 'Updated course \"Class 9 General Mathematics\".', NULL, '127.0.0.1', '2026-11-17 07:49:03'),
(66, 6, 'Steve', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 07:50:04'),
(67, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 12:01:16'),
(68, 5, 'Admin', 'admin', 'exam.unpublished', 'Exam', 1, 'Unpublished \"gg\".', NULL, '127.0.0.1', '2026-11-17 12:01:37'),
(69, 5, 'Admin', 'admin', 'exam.published', 'Exam', 1, 'Published \"gg\" as version 2.', '{\"version\":2}', '127.0.0.1', '2026-11-17 12:01:52'),
(70, 5, 'Admin', 'admin', 'course.updated', 'Course', 3, 'Updated course \"General Mathematics Class 9\".', NULL, '127.0.0.1', '2026-11-17 12:05:54'),
(71, 5, 'Admin', 'admin', 'course.updated', 'Course', 3, 'Updated course \"General Mathematics Class 9\".', NULL, '127.0.0.1', '2026-11-17 12:06:14'),
(72, 5, 'Admin', 'admin', 'course.student_enrolled', 'Course', 3, 'Student 93479883 enrolled in \"General Mathematics Class 9\".', NULL, '127.0.0.1', '2026-11-17 12:06:37'),
(73, 6, 'Steve', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 12:08:21'),
(74, 6, 'Steve', 'student', 'student.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-17 12:08:41'),
(75, 3, 'Creeper', 'student', 'student.login', 'User', 3, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 12:08:51'),
(76, 6, 'Steve', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-17 13:08:08'),
(77, 6, 'Steve', 'student', 'exam.started', 'Exam', 1, 'Started \"gg\".', '{\"version\":2}', '127.0.0.1', '2026-11-17 13:08:30'),
(78, 6, 'Steve', 'student', 'exam.submitted', 'Exam', 1, 'Submitted \"gg\" (manual).', '{\"reason\":\"manual\",\"score\":19}', '127.0.0.1', '2026-11-17 13:12:15'),
(79, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-18 03:53:47'),
(80, 6, 'Steve', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-18 03:57:34'),
(81, 5, 'Admin', 'admin', 'exam.created', 'Exam', 2, 'Created examination \"Practice MCQ-01\".', NULL, '127.0.0.1', '2026-11-18 04:02:42'),
(82, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 2, '10 random question(s) added to \"Practice MCQ-01\".', NULL, '127.0.0.1', '2026-11-18 04:02:52'),
(83, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 2, '4 random question(s) added to \"Practice MCQ-01\".', NULL, '127.0.0.1', '2026-11-18 04:03:06'),
(84, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 2, '0 random question(s) added to \"Practice MCQ-01\".', NULL, '127.0.0.1', '2026-11-18 04:03:13'),
(85, 5, 'Admin', 'admin', 'exam.updated', 'Exam', 2, 'Updated examination \"Practice MCQ-01\".', NULL, '127.0.0.1', '2026-11-18 04:03:32'),
(86, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 2, '2 random question(s) added to \"Practice MCQ-01\".', NULL, '127.0.0.1', '2026-11-18 04:03:38'),
(87, 5, 'Admin', 'admin', 'exam.updated', 'Exam', 2, 'Updated examination \"Practice MCQ-01\".', NULL, '127.0.0.1', '2026-11-18 04:03:49'),
(88, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 2, '10 random question(s) added to \"Practice MCQ-01\".', NULL, '127.0.0.1', '2026-11-18 04:03:53'),
(89, 5, 'Admin', 'admin', 'exam.updated', 'Exam', 2, 'Updated examination \"Practice MCQ-01\".', NULL, '127.0.0.1', '2026-11-18 04:04:17'),
(90, 5, 'Admin', 'admin', 'exam.published', 'Exam', 2, 'Published \"Practice MCQ-01\" as version 1.', '{\"version\":1}', '127.0.0.1', '2026-11-18 04:04:59'),
(91, 5, 'Admin', 'admin', 'exam.cancelled', 'Exam', 1, 'Cancelled \"gg\".', NULL, '127.0.0.1', '2026-11-18 04:06:00'),
(92, 5, 'Admin', 'admin', 'exam.updated', 'Exam', 2, 'Updated examination \"Practice MCQ-01\".', NULL, '127.0.0.1', '2026-11-18 04:06:20'),
(93, 5, 'Admin', 'admin', 'exam.published', 'Exam', 2, 'Published \"Practice MCQ-01\" as version 2.', '{\"version\":2}', '127.0.0.1', '2026-11-18 04:06:37'),
(94, 6, 'Steve', 'student', 'exam.started', 'Exam', 2, 'Started \"Practice MCQ-01\".', '{\"version\":2}', '127.0.0.1', '2026-11-18 04:07:08'),
(95, 6, 'Steve', 'student', 'exam.submitted', 'Exam', 2, 'Submitted \"Practice MCQ-01\" (manual).', '{\"reason\":\"manual\",\"score\":8}', '127.0.0.1', '2026-11-18 04:08:45'),
(96, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-18 07:46:36'),
(97, 6, 'Steve', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-18 08:17:45'),
(98, 6, 'Steve Creeper', 'student', 'student.account_updated', 'User', 6, 'Updated account details.', '{\"password_changed\":false}', '127.0.0.1', '2026-11-18 08:21:02'),
(99, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 09:50:07'),
(100, 6, 'Steve Creeper', 'student', 'student.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-20 10:35:59'),
(101, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 10:36:17'),
(102, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 11:25:19'),
(103, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 12:27:13'),
(104, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 12:28:08'),
(105, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 13:04:53'),
(106, 6, 'Steve Creeper', 'student', 'student.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-20 13:28:32'),
(107, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 13:28:44'),
(108, 6, 'Steve Creeper', 'student', 'student.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-20 13:42:38'),
(109, 8, 'Sharear Islam Pranto', 'student', 'student.registered', 'User', 8, 'Registered with Student ID 72719815.', NULL, '127.0.0.1', '2026-11-20 13:43:31'),
(110, 8, 'Sharear Islam Pranto', 'student', 'student.login', 'User', 8, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 14:03:19'),
(111, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 14:15:04'),
(112, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 14:32:46'),
(113, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-20 14:42:18'),
(114, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-21 03:44:28'),
(115, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for sharearislamp@gmail.com.', NULL, '127.0.0.1', '2026-11-21 06:26:29'),
(116, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-21 09:01:36'),
(117, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-21 09:10:07'),
(118, 5, 'Admin', 'admin', 'exam.created', 'Exam', 3, 'Created examination \"Test Examination 1\".', NULL, '127.0.0.1', '2026-11-21 10:04:09'),
(119, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 3, '10 random question(s) added to \"Test Examination 1\".', NULL, '127.0.0.1', '2026-11-21 10:04:26'),
(120, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 3, '20 random question(s) added to \"Test Examination 1\".', NULL, '127.0.0.1', '2026-11-21 10:04:33'),
(121, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 3, '10 random question(s) added to \"Test Examination 1\".', NULL, '127.0.0.1', '2026-11-21 10:04:59'),
(122, 5, 'Admin', 'admin', 'exam.published', 'Exam', 3, 'Published \"Test Examination 1\" as version 1.', '{\"version\":1}', '127.0.0.1', '2026-11-21 10:05:49'),
(123, 5, 'Admin', 'admin', 'course.student_enrolled', 'Course', 3, 'Student 85037689 enrolled in \"General Mathematics Class 9\".', NULL, '127.0.0.1', '2026-11-21 10:09:01'),
(124, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-21 10:26:05'),
(125, 6, 'Steve Creeper', 'student', 'exam.started', 'Exam', 3, 'Started \"Test Examination 1\".', '{\"version\":1}', '127.0.0.1', '2026-11-21 10:26:17'),
(126, 6, 'Steve Creeper', 'student', 'exam.submitted', 'Exam', 3, 'Submitted \"Test Examination 1\" (manual).', '{\"reason\":\"manual\",\"score\":2}', '127.0.0.1', '2026-11-21 10:26:52'),
(127, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 03:48:36'),
(128, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 03:58:14'),
(129, 6, 'Steve Creeper', 'student', 'student.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-22 04:01:49'),
(130, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for s@s.com.', NULL, '127.0.0.1', '2026-11-22 04:02:47'),
(131, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 04:08:27'),
(132, 5, 'Admin', 'admin', 'exam.created', 'Exam', 4, 'Created examination \"gewfwf\".', NULL, '127.0.0.1', '2026-11-22 05:03:24'),
(133, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 4, '10 random question(s) added to \"gewfwf\".', NULL, '127.0.0.1', '2026-11-22 05:03:41'),
(134, 5, 'Admin', 'admin', 'exam.updated', 'Exam', 4, 'Updated examination \"gewfwf\".', NULL, '127.0.0.1', '2026-11-22 05:04:33'),
(135, 5, 'Admin', 'admin', 'exam.published', 'Exam', 4, 'Published \"gewfwf\" as version 1.', '{\"version\":1}', '127.0.0.1', '2026-11-22 05:04:41'),
(136, 6, 'Steve Creeper', 'student', 'exam.started', 'Exam', 4, 'Started \"gewfwf\".', '{\"version\":1}', '127.0.0.1', '2026-11-22 05:04:51'),
(137, 6, 'Steve Creeper', 'student', 'exam.submitted', 'Exam', 4, 'Submitted \"gewfwf\" (manual).', '{\"reason\":\"manual\",\"score\":3}', '127.0.0.1', '2026-11-22 05:05:18'),
(138, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 11:27:35'),
(139, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 11:29:36'),
(140, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-11-22 11:30:38'),
(141, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 11:30:38'),
(142, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-11-22 11:30:54'),
(143, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 11:30:54'),
(144, 8, 'Sharear Islam Pranto', 'student', 'student.login', 'User', 8, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 11:33:56'),
(145, 8, 'Sharear Islam Pranto', 'student', 'student.session_replaced', 'User', 8, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-11-22 11:34:00'),
(146, 8, 'Sharear Islam Pranto', 'student', 'student.login', 'User', 8, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 11:34:00'),
(147, 8, 'Sharear Islam Pranto', 'student', 'student.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-22 11:35:17'),
(148, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-11-22 11:35:38'),
(149, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 11:35:38'),
(150, 6, 'Steve Creeper', 'student', 'student.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-22 11:36:35'),
(151, 3, 'Creeper', 'student', 'student.login', 'User', 3, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 11:36:46'),
(152, 3, 'Creeper', 'student', 'exam.started', 'Exam', 4, 'Started \"gewfwf\".', '{\"version\":1}', '127.0.0.1', '2026-11-22 11:36:59'),
(153, 3, 'Creeper', 'student', 'student.session_replaced', 'User', 3, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-11-22 11:37:28'),
(154, 3, 'Creeper', 'student', 'student.login', 'User', 3, 'Signed in.', NULL, '127.0.0.1', '2026-11-22 11:37:28'),
(155, 3, 'Creeper', 'student', 'exam.submitted', 'Exam', 4, 'Submitted \"gewfwf\" (timeout).', '{\"reason\":\"timeout\",\"score\":0}', '127.0.0.1', '2026-11-22 11:38:00'),
(156, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-23 04:20:37'),
(157, 5, 'Admin', 'admin', 'course.updated', 'Course', 3, 'Updated course \"General Mathematics Class 9\".', NULL, '127.0.0.1', '2026-11-23 04:31:50'),
(158, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-23 04:33:33'),
(159, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-11-23 10:18:33'),
(160, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-23 10:18:33'),
(161, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-24 02:28:46'),
(162, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-11-24 02:46:32'),
(163, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-24 02:46:32'),
(164, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-24 06:57:06'),
(165, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-24 12:15:40'),
(166, 5, 'Admin', 'admin', 'auth.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-11-24 12:19:17'),
(167, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-24 12:19:20'),
(168, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-11-24 12:19:31'),
(169, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-24 12:19:31'),
(170, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-25 09:25:50'),
(171, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '192.168.1.235', '2026-11-25 09:30:42'),
(172, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.50\",\"device\":\"Chrome on Android\"}', '192.168.1.50', '2026-11-25 09:31:27'),
(173, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.50', '2026-11-25 09:31:27'),
(174, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.235\",\"device\":\"Chrome on Windows\"}', '192.168.1.235', '2026-11-25 09:39:31'),
(175, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.235', '2026-11-25 09:39:31'),
(176, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.50\",\"device\":\"Chrome on Android\"}', '192.168.1.50', '2026-11-25 09:41:12'),
(177, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.50', '2026-11-25 09:41:12'),
(178, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-11-25 22:36:58'),
(179, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-25 22:36:59'),
(180, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.50\",\"device\":\"Chrome on Android\"}', '192.168.1.50', '2026-11-25 22:43:19'),
(181, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.50', '2026-11-25 22:43:19'),
(182, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '192.168.1.235', '2026-11-25 22:48:54'),
(183, 5, 'Admin', 'admin', 'exam.created', 'Exam', 5, 'Created examination \"Model Test 1\".', NULL, '192.168.1.235', '2026-11-25 22:50:07'),
(184, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 5, '10 random question(s) added to \"Model Test 1\".', NULL, '192.168.1.235', '2026-11-25 22:50:12'),
(185, 5, 'Admin', 'admin', 'exam.updated', 'Exam', 5, 'Updated examination \"Model Test 1\".', NULL, '192.168.1.235', '2026-11-25 22:50:28'),
(186, 5, 'Admin', 'admin', 'exam.published', 'Exam', 5, 'Published \"Model Test 1\" as version 1.', '{\"version\":1}', '192.168.1.235', '2026-11-25 22:50:31'),
(187, 6, 'Steve Creeper', 'student', 'exam.started', 'Exam', 5, 'Started \"Model Test 1\".', '{\"version\":1}', '192.168.1.50', '2026-11-25 22:50:45'),
(188, 6, 'Steve Creeper', 'student', 'exam.submitted', 'Exam', 5, 'Submitted \"Model Test 1\" (manual).', '{\"reason\":\"manual\",\"score\":1}', '192.168.1.50', '2026-11-25 22:51:15'),
(189, 5, 'Admin', 'admin', 'course.student_removed', 'Course', 3, 'Student 85037689 removed from \"General Mathematics Class 9\".', NULL, '192.168.1.235', '2026-11-25 23:39:35'),
(190, 5, 'Admin', 'admin', 'course.updated', 'Course', 3, 'Updated course \"General Mathematics Class 9\".', NULL, '192.168.1.235', '2026-11-25 23:39:52'),
(191, 5, 'Admin', 'admin', 'course.student_enrolled', 'Course', 3, 'Student 85037689 enrolled in \"General Mathematics Class 9\".', NULL, '192.168.1.235', '2026-11-25 23:40:04'),
(192, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-26 03:47:03'),
(193, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.235\",\"device\":\"Chrome on Windows\"}', '192.168.1.235', '2026-11-26 12:59:52'),
(194, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.235', '2026-11-26 12:59:52'),
(195, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '192.168.1.235', '2026-11-27 09:17:43'),
(196, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.235\",\"device\":\"Chrome on Windows\"}', '192.168.1.235', '2026-11-27 09:28:36'),
(197, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.235', '2026-11-27 09:28:36'),
(198, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.138\",\"device\":\"Chrome on Android\"}', '192.168.1.138', '2026-11-27 09:29:10'),
(199, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.138', '2026-11-27 09:29:10'),
(200, 5, 'Admin', 'admin', 'exam.created', 'Exam', 6, 'Created examination \"Eyye\".', NULL, '192.168.1.235', '2026-11-27 09:30:39'),
(201, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 6, '10 random question(s) added to \"Eyye\".', NULL, '192.168.1.235', '2026-11-27 09:30:51'),
(202, 5, 'Admin', 'admin', 'exam.published', 'Exam', 6, 'Published \"Eyye\" as version 1.', '{\"version\":1}', '192.168.1.235', '2026-11-27 09:31:02'),
(203, 6, 'Steve Creeper', 'student', 'exam.started', 'Exam', 6, 'Started \"Eyye\".', '{\"version\":1}', '192.168.1.50', '2026-11-27 09:31:25'),
(204, 6, 'Steve Creeper', 'student', 'exam.submitted', 'Exam', 6, 'Submitted \"Eyye\" (timeout).', '{\"reason\":\"timeout\",\"score\":8}', '192.168.1.50', '2026-11-27 09:33:25'),
(205, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-11-28 23:32:12'),
(206, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-11-28 23:32:29'),
(207, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-11-28 23:32:29'),
(208, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.50\",\"device\":\"Chrome on Android\"}', '192.168.1.50', '2026-11-29 14:05:58'),
(209, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.50', '2026-11-29 14:05:58'),
(210, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '192.168.1.235', '2026-11-29 14:06:05'),
(211, 5, 'Admin', 'admin', 'comment.replied', NULL, NULL, 'Replied to the comment of student 85037689 on question 57.', '{\"comment\":1}', '192.168.1.235', '2026-11-29 14:13:18'),
(212, 5, 'Admin', 'admin', 'comment.replied', NULL, NULL, 'Replied to the comment of student 85037689 on question 60.', '{\"comment\":2}', '192.168.1.235', '2026-11-29 14:19:42'),
(213, 5, 'Admin', 'admin', 'comment.replied', NULL, NULL, 'Replied to the comment of student 85037689 on question 98.', '{\"comment\":3}', '192.168.1.235', '2026-11-29 14:22:50'),
(214, 5, 'Admin', 'admin', 'comment.replied', NULL, NULL, 'Replied to the comment of student 85037689 on question 98.', '{\"comment\":3}', '192.168.1.235', '2026-11-29 14:25:02'),
(215, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-12-01 02:40:44'),
(216, 5, 'Admin', 'admin', 'auth.logout', NULL, NULL, 'Signed out.', NULL, '127.0.0.1', '2026-12-01 02:59:29'),
(217, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for 85037689.', NULL, '127.0.0.1', '2026-12-01 02:59:34'),
(218, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for 85037689.', NULL, '127.0.0.1', '2026-12-01 02:59:40'),
(219, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for 85037689.', NULL, '127.0.0.1', '2026-12-01 02:59:50'),
(220, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for 85037689.', NULL, '127.0.0.1', '2026-12-01 03:00:03'),
(221, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-12-01 03:00:21'),
(222, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-12-01 03:00:21'),
(223, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for 85037689.', NULL, '127.0.0.1', '2026-12-01 03:00:33'),
(224, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-12-01 03:00:41'),
(225, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '192.168.1.235', '2026-12-04 10:41:01'),
(226, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.138\",\"device\":\"Chrome on Android\"}', '192.168.1.138', '2026-12-04 10:43:55'),
(227, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.138', '2026-12-04 10:43:55'),
(228, 5, 'Admin', 'admin', 'comment.replied', NULL, NULL, 'Replied to the comment of student 85037689 on question 98.', '{\"comment\":3}', '192.168.1.235', '2026-12-04 10:45:23'),
(229, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '192.168.1.235', '2026-12-05 06:53:37'),
(230, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '192.168.1.235', '2026-12-05 11:59:37'),
(231, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.50\",\"device\":\"Chrome on Android\"}', '192.168.1.50', '2026-12-05 12:00:42'),
(232, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.50', '2026-12-05 12:00:42'),
(233, 5, 'Admin', 'admin', 'exam.created', 'Exam', 7, 'Created examination \"test\".', NULL, '192.168.1.235', '2026-12-05 12:02:27'),
(234, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 7, '10 random question(s) added to \"test\".', NULL, '192.168.1.235', '2026-12-05 12:02:36'),
(235, 5, 'Admin', 'admin', 'exam.published', 'Exam', 7, 'Published \"test\" as version 1.', '{\"version\":1}', '192.168.1.235', '2026-12-05 12:02:46'),
(236, 6, 'Steve Creeper', 'student', 'exam.started', 'Exam', 7, 'Started \"test\".', '{\"version\":1}', '192.168.1.138', '2026-12-05 12:02:55'),
(237, 6, 'Steve Creeper', 'student', 'exam.submitted', 'Exam', 7, 'Submitted \"test\" (timeout).', '{\"reason\":\"timeout\",\"score\":3}', '192.168.1.138', '2026-12-05 12:03:55'),
(238, 5, 'Admin', 'admin', 'exam.created', 'Exam', 8, 'Created examination \"test 2\".', NULL, '192.168.1.235', '2026-12-05 12:05:32'),
(239, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 8, '10 random question(s) added to \"test 2\".', NULL, '192.168.1.235', '2026-12-05 12:05:38'),
(240, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 8, '10 random question(s) added to \"test 2\".', NULL, '192.168.1.235', '2026-12-05 12:05:43'),
(241, 5, 'Admin', 'admin', 'exam.published', 'Exam', 8, 'Published \"test 2\" as version 1.', '{\"version\":1}', '192.168.1.235', '2026-12-05 12:05:54'),
(242, 6, 'Steve Creeper', 'student', 'exam.started', 'Exam', 8, 'Started \"test 2\".', '{\"version\":1}', '192.168.1.50', '2026-12-05 12:06:10'),
(243, 6, 'Steve Creeper', 'student', 'exam.submitted', 'Exam', 8, 'Submitted \"test 2\" (manual).', '{\"reason\":\"manual\",\"score\":4}', '192.168.1.50', '2026-12-05 12:08:06'),
(244, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for 85037689.', NULL, '192.168.1.235', '2026-12-05 12:27:49'),
(245, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for 85037689.', NULL, '192.168.1.235', '2026-12-05 12:27:53'),
(246, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for 85037689.', NULL, '192.168.1.235', '2026-12-05 12:28:00'),
(247, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.235\",\"device\":\"Chrome on Windows\"}', '192.168.1.235', '2026-12-05 12:28:16'),
(248, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.235', '2026-12-05 12:28:16'),
(249, 6, 'Steve Creeper', 'student', 'auth.failed', NULL, NULL, 'Failed sign-in attempt for 85037689.', NULL, '192.168.1.235', '2026-12-05 12:28:24'),
(250, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.50\",\"device\":\"Chrome on Android\"}', '192.168.1.50', '2026-12-05 12:33:57'),
(251, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.50', '2026-12-05 12:33:57'),
(252, 5, 'Admin', 'admin', 'comment.replied', NULL, NULL, 'Replied to the comment of student 85037689 on question 98.', '{\"comment\":3}', '192.168.1.235', '2026-12-05 12:37:26'),
(253, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '127.0.0.1', '2026-12-05 23:08:49'),
(254, 5, 'Admin', 'admin', 'comment.replied', NULL, NULL, 'Replied to the comment of student 85037689 on question 98.', '{\"comment\":3}', '127.0.0.1', '2026-12-05 23:11:33'),
(255, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"127.0.0.1\",\"device\":\"Chrome on Windows\"}', '127.0.0.1', '2026-12-05 23:11:51'),
(256, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '127.0.0.1', '2026-12-05 23:11:51'),
(257, 5, 'Admin', 'admin', 'exam.created', 'Exam', 9, 'Created examination \"Test Examination\".', NULL, '127.0.0.1', '2026-12-05 23:18:38'),
(258, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 9, '10 random question(s) added to \"Test Examination\".', NULL, '127.0.0.1', '2026-12-05 23:18:44'),
(259, 5, 'Admin', 'admin', 'exam.questions_added', 'Exam', 9, '10 random question(s) added to \"Test Examination\".', NULL, '127.0.0.1', '2026-12-05 23:18:49'),
(260, 5, 'Admin', 'admin', 'exam.published', 'Exam', 9, 'Published \"Test Examination\" as version 1.', '{\"version\":1}', '127.0.0.1', '2026-12-05 23:18:56'),
(261, 6, 'Steve Creeper', 'student', 'exam.started', 'Exam', 9, 'Started \"Test Examination\".', '{\"version\":1}', '127.0.0.1', '2026-12-05 23:19:13'),
(262, 6, 'Steve Creeper', 'student', 'exam.submitted', 'Exam', 9, 'Submitted \"Test Examination\" (timeout).', '{\"reason\":\"timeout\",\"score\":5}', '127.0.0.1', '2026-12-05 23:20:13'),
(263, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '192.168.1.235', '2026-12-07 11:40:02'),
(264, 6, 'Steve Creeper', 'student', 'student.session_replaced', 'User', 6, 'Signed in on a new device; the previous device was signed out.', '{\"ip\":\"192.168.1.138\",\"device\":\"Chrome on Android\"}', '192.168.1.138', '2026-12-07 11:40:56'),
(265, 6, 'Steve Creeper', 'student', 'student.login', 'User', 6, 'Signed in.', NULL, '192.168.1.138', '2026-12-07 11:40:56'),
(266, NULL, NULL, NULL, 'auth.failed', NULL, NULL, 'Failed sign-in attempt for 85037689.', NULL, '192.168.1.235', '2026-12-10 10:51:02'),
(267, 5, 'Admin', 'admin', 'auth.login', 'User', 5, 'Signed in.', NULL, '192.168.1.235', '2026-12-10 10:51:05');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chapters`
--

CREATE TABLE `chapters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chapters`
--

INSERT INTO `chapters` (`id`, `subject_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'প্যাটার্ন-১', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(2, 1, 'মুনাফা-২.১', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(3, 1, 'মুনাফা-২.২', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(4, 1, 'পরিমাপ-৩', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(5, 1, 'বীজগণিতীয় সূত্রাবলি ও প্রয়োগ-৪.১', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(6, 1, 'বীজগণিতীয় সূত্রাবলি ও প্রয়োগ-৪.২', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(7, 1, 'বীজগণিতীয় সূত্রাবলি ও প্রয়োগ-৪.৩', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(8, 1, 'বীজগণিতীয় সূত্রাবলি ও প্রয়োগ-৪.৪', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(9, 1, 'বীজগণিতীয় ভগ্নাংশ-৫.১', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(10, 1, 'বীজগণিতীয় ভগ্নাংশ-৫.২', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(11, 1, 'সরল সহসমীকরণ-৬.১', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(12, 1, 'সরল সহসমীকরণ-৬.২', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(13, 1, 'সেট-৭', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(14, 1, 'চতুর্ভুজ-৮.১', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(15, 1, 'চতুর্ভুজ-৮.২', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(16, 1, 'পিথাগোরাসের উপপাদ্য-৯', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(17, 1, 'বৃত্ত-১০.১', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(18, 1, 'বৃত্ত-১০.২', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(19, 1, 'তথ্য ও উপাত্ত-১১', '2026-11-12 17:05:53', '2026-11-12 17:05:53'),
(24, 3, 'বাস্তব সংখ্যা-১', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(25, 3, 'সেট ও ফাংশান-২.১', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(26, 3, 'সেট ও ফাংশান-২.২', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(27, 3, 'বীজগানিতিক রাশি-৩.১', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(28, 3, 'বীজগানিতিক রাশি-৩.২', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(29, 3, 'বীজগানিতিক রাশি-৩.৩', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(30, 3, 'বীজগানিতিক রাশি-৩.৪', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(31, 3, 'বীজগানিতিক রাশি-৩.৫', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(32, 3, 'সূচক ও লগারিদম-৪.১', '2026-11-13 10:33:40', '2026-11-14 05:08:24'),
(33, 3, 'সূচক ও লগারিদম-৪.২', '2026-11-13 10:33:08', '2026-11-14 05:08:42'),
(34, 3, 'সূচক ও লগারিদম-৪.৩', '2026-11-13 10:33:40', '2026-11-14 05:08:49'),
(35, 3, 'এক চলকবিশিষ্ট সমীকরণ-৫.১', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(36, 3, 'এক চলকবিশিষ্ট সমীকরণ-৫.২', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(37, 3, 'রেখা, কোন ও ত্রিভুজ-৬.১', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(38, 3, 'রেখা, কোন ও ত্রিভুজ-৬.২', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(39, 3, 'রেখা, কোন ও ত্রিভুজ-৬.৩', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(40, 3, 'ব্যাবহারিক জামিতি-৭.১', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(41, 3, 'ব্যাবহারিক জামিতি-৭.২', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(42, 3, 'বৃত্ত-৮.১', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(43, 3, 'বৃত্ত-৮.২', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(44, 3, 'বৃত্ত-৮.৩', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(45, 3, 'বৃত্ত-৮.৪', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(46, 3, 'বৃত্ত-৮.৫', '2026-11-13 10:33:40', '2026-11-13 10:37:57'),
(47, 3, 'ত্রিকোণমিতিক অনুপাত-৯.১', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(48, 3, 'ত্রিকোণমিতিক অনুপাত-৯.২', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(49, 3, 'দূরত্ব ও উচ্চতা-১০', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(50, 3, 'বীজগানিতিক অনুপাত ও সমানুপাত-১১.১', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(51, 3, 'বীজগানিতিক অনুপাত ও সমানুপাত-১১.২', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(52, 3, 'দুই চলকবিশিষ্ট সরল সহসমীকরণ-১২.১', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(53, 3, 'দুই চলকবিশিষ্ট সরল সহসমীকরণ-১২.২', '2026-11-13 10:33:40', '2026-11-13 10:37:57'),
(54, 3, 'দুই চলকবিশিষ্ট সরল সহসমীকরণ-১২.৩', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(55, 3, 'দুই চলকবিশিষ্ট সরল সহসমীকরণ-১২.৪', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(56, 3, 'সসীম ধারা-১৩.১', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(57, 3, 'সসীম ধারা-১৩.২', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(58, 3, 'অনুপাত,সদৃশতা ও প্রতিসমতা-১৪.১', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(59, 3, 'অনুপাত,সদৃশতা ও প্রতিসমতা-১৪.২', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(60, 3, 'অনুপাত,সদৃশতা ও প্রতিসমতা-১৪.৩', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(61, 3, 'ক্ষেত্রফল সম্পর্কিত উপপাদ্য ও সম্পাদ্য-১৫', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(62, 3, 'পরিমিতি-১৬.১', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(63, 3, 'পরিমিতি-১৬.২', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(64, 3, 'পরিমিতি-১৬.৩', '2026-11-13 10:33:08', '2026-11-13 10:33:08'),
(65, 3, 'পরিমিতি-১৬.৪', '2026-11-13 10:33:40', '2026-11-13 10:37:57'),
(66, 3, 'পরিসংখ্যান', '2026-11-13 10:33:40', '2026-11-13 10:33:40'),
(67, 2, 'সেট ও ফাংশান-১.১', '2026-11-13 12:17:14', '2026-11-13 12:17:14'),
(68, 2, 'সেট ও ফাংশান-১.২', '2026-11-13 12:17:23', '2026-11-13 12:17:23'),
(69, 2, 'বীজগানিতিক রাশি-২', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(70, 2, 'জামিতি-৩.১', '2026-11-13 12:17:14', '2026-11-13 12:17:14'),
(71, 2, 'জামিতি-৩.২', '2026-11-13 12:17:23', '2026-11-13 12:17:23'),
(72, 2, 'জামিতিক অঙ্কন-৪', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(73, 2, 'সমীকরণ-৫.১', '2026-11-13 12:17:14', '2026-11-13 12:17:14'),
(74, 2, 'সমীকরণ-৫.২', '2026-11-13 12:17:23', '2026-11-13 12:17:23'),
(75, 2, 'সমীকরণ-৫.৩', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(76, 2, 'সমীকরণ-৫.৪', '2026-11-13 12:17:14', '2026-11-13 12:17:14'),
(77, 2, 'সমীকরণ-৫.৫', '2026-11-13 12:17:23', '2026-11-13 12:17:23'),
(78, 2, 'সমীকরণ-৫.৬', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(79, 2, 'সমীকরণ-৫.৭', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(80, 2, 'অসমতা-৬.১', '2026-11-13 12:17:14', '2026-11-13 12:17:14'),
(81, 2, 'অসমতা-৬.২', '2026-11-13 12:17:23', '2026-11-13 12:17:23'),
(82, 2, 'অসমতা-৬.৩', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(83, 2, 'অসীম ধারা-৭', '2026-11-13 12:17:14', '2026-11-13 12:17:14'),
(84, 2, 'ত্রিকোণোমিতি-৮.১', '2026-11-13 12:17:23', '2026-11-13 12:17:23'),
(85, 2, 'ত্রিকোণোমিতি-৮.২', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(86, 2, 'ত্রিকোণোমিতি-৮.৩', '2026-11-13 12:17:14', '2026-11-13 12:17:14'),
(87, 2, 'সূচকীয় ও লগারিদমীয় ফাংশান-৯.১', '2026-11-13 12:17:23', '2026-11-13 12:17:23'),
(88, 2, 'সূচকীয় ও লগারিদমীয় ফাংশান-৯.২', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(89, 2, 'দ্বিপদী বিস্তৃতি-১০.১', '2026-11-13 12:17:14', '2026-11-13 12:17:14'),
(90, 2, 'দ্বিপদী বিস্তৃতি-১০.২', '2026-11-13 12:17:23', '2026-11-13 12:17:23'),
(91, 2, 'স্থানাঙ্ক জ্যামিতি-১১.১', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(92, 2, 'স্থানাঙ্ক জ্যামিতি-১১.২', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(93, 2, 'স্থানাঙ্ক জ্যামিতি-১১.৩', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(94, 2, 'স্থানাঙ্ক জ্যামিতি-১১.৪', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(95, 2, 'সমতলীয় ভেক্টর-১২', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(96, 2, 'ঘন জ্যামিতি-১৩', '2026-11-13 12:18:33', '2026-11-13 12:18:33'),
(97, 2, 'সম্ভাবনা-১৪', '2026-11-13 12:18:33', '2026-11-13 12:18:33');

-- --------------------------------------------------------

--
-- Table structure for table `comment_replies`
--

CREATE TABLE `comment_replies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `comment_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `author_role` varchar(10) NOT NULL,
  `body` text NOT NULL,
  `client_key` varchar(64) DEFAULT NULL,
  `edited_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comment_replies`
--

INSERT INTO `comment_replies` (`id`, `comment_id`, `user_id`, `author_role`, `body`, `client_key`, `edited_at`, `created_at`) VALUES
(1, 1, 5, 'staff', 'fixed', NULL, NULL, '2026-11-29 14:13:18'),
(2, 2, 5, 'staff', 'latrxisnytwijoj', NULL, NULL, '2026-11-29 14:19:42'),
(3, 3, 5, 'staff', '???', NULL, NULL, '2026-11-29 14:22:50'),
(4, 3, 6, 'student', 'Nothing', 'cd07ce57-c939-444d-a287-c990cc68fa6d', NULL, '2026-11-29 14:23:05'),
(5, 3, 5, 'staff', 'lkjo', NULL, NULL, '2026-11-29 14:25:02'),
(6, 3, 6, 'student', 'Jdjjdd', 'f20a38b8-6af0-4c1a-a252-1fc8b9f988bc', NULL, '2026-11-29 14:25:37'),
(8, 3, 5, 'staff', 'hello', NULL, NULL, '2026-12-04 10:45:23'),
(10, 3, 5, 'staff', 'দ্বাদশ', NULL, NULL, '2026-12-05 12:37:26'),
(11, 3, 6, 'student', 'Iii', 'c129c816-4926-4ab2-ae30-45d1c9f4801c', NULL, '2026-12-05 12:37:38'),
(12, 3, 5, 'staff', 'gg', NULL, NULL, '2026-12-05 23:11:32');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `expiry_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `is_active`, `created_at`, `updated_at`, `created_by`, `expiry_enabled`, `starts_at`, `ends_at`) VALUES
(2, 'Mathmatics for class 8', NULL, 1, '2026-11-16 04:09:39', '2026-11-16 04:09:39', 2, 0, NULL, NULL),
(3, 'General Mathematics Class 9', NULL, 1, '2026-11-16 13:26:58', '2026-11-25 23:39:52', 5, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `course_chapter`
--

CREATE TABLE `course_chapter` (
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `chapter_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_chapter`
--

INSERT INTO `course_chapter` (`course_id`, `chapter_id`) VALUES
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(2, 5),
(2, 6),
(2, 7),
(2, 8),
(2, 9),
(2, 10),
(2, 11),
(2, 12),
(2, 13),
(2, 14),
(2, 15),
(2, 16),
(2, 17),
(2, 18),
(2, 19),
(3, 24),
(3, 25),
(3, 26),
(3, 27),
(3, 28),
(3, 29),
(3, 30),
(3, 31),
(3, 32),
(3, 33),
(3, 34),
(3, 35),
(3, 36),
(3, 37),
(3, 38),
(3, 39),
(3, 40),
(3, 41),
(3, 42),
(3, 43),
(3, 44),
(3, 45),
(3, 46),
(3, 47),
(3, 48),
(3, 49),
(3, 50),
(3, 51),
(3, 52),
(3, 53),
(3, 54),
(3, 55),
(3, 56),
(3, 57),
(3, 58),
(3, 59),
(3, 60),
(3, 61),
(3, 62),
(3, 63),
(3, 64),
(3, 65),
(3, 66);

-- --------------------------------------------------------

--
-- Table structure for table `course_moderator`
--

CREATE TABLE `course_moderator` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_student`
--

CREATE TABLE `course_student` (
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `enrolled_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_student`
--

INSERT INTO `course_student` (`course_id`, `user_id`, `enrolled_by`, `created_at`, `updated_at`) VALUES
(2, 6, 7, '2026-11-16 13:16:31', '2026-11-16 13:16:31'),
(3, 3, 5, '2026-11-17 12:06:37', '2026-11-17 12:06:37'),
(3, 6, 5, '2026-11-25 23:40:04', '2026-11-25 23:40:04');

-- --------------------------------------------------------

--
-- Table structure for table `cq_parts`
--

CREATE TABLE `cq_parts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `part_label` char(1) NOT NULL,
  `part_text` text NOT NULL,
  `answer_text` text DEFAULT NULL,
  `answer_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cq_parts`
--

INSERT INTO `cq_parts` (`id`, `question_id`, `part_label`, `part_text`, `answer_text`, `answer_image`, `created_at`, `updated_at`) VALUES
(2, 3, 'a', '(ক) সরল সহসমীকরণ কাকে বলে?', NULL, NULL, '2026-11-11 10:58:14', '2026-11-11 10:58:14'),
(3, 3, 'b', '(খ) সমীকরণদ্বয় প্রতিস্থাপন পদ্ধতিতে সমাধান কর।', NULL, NULL, '2026-11-11 10:58:14', '2026-11-11 10:58:14'),
(4, 3, 'c', '(গ) সমীকরণদ্বয় অপনয়ন পদ্ধতিতে সমাধান কর।', NULL, NULL, '2026-11-11 10:58:14', '2026-11-11 10:58:14'),
(5, 36, 'a', 'ক', NULL, NULL, '2026-11-12 00:40:52', '2026-11-12 00:40:52'),
(6, 36, 'b', 'খ', NULL, NULL, '2026-11-12 00:40:52', '2026-11-12 00:40:52'),
(7, 36, 'c', 'গ', NULL, NULL, '2026-11-12 00:40:52', '2026-11-12 00:40:52'),
(8, 43, 'a', 'পিথাগোরাস এর উপপাদ্যটি বিবৃতি কর।', NULL, NULL, '2026-11-12 04:23:21', '2026-11-12 04:23:21'),
(9, 43, 'b', 'find the value of x', NULL, NULL, '2026-11-12 04:23:21', '2026-11-12 04:23:21'),
(10, 43, 'c', 'what is the area of the total combined shape.', NULL, NULL, '2026-11-12 04:23:21', '2026-11-12 04:23:21'),
(23, 96, 'a', '$5^{2x+1} = (125)^{x-3}$ হলে, $x$ এর মান নির্ণয় কর।', NULL, NULL, '2026-11-14 06:09:18', '2026-11-14 06:09:18'),
(24, 96, 'b', '$P = 1$ হলে, দেখাও যে, $x = \\frac{1+\\sqrt{17}}{2}$.', NULL, NULL, '2026-11-14 06:09:18', '2026-11-14 06:09:18'),
(25, 96, 'c', '$Q= 1$ হলে, $x$ এর মান নির্ণয় কর।', NULL, NULL, '2026-11-14 06:09:18', '2026-11-14 06:09:18'),
(32, 98, 'a', '$4^{2p-1} = 512$ হলে $p$ এর মান নির্ণয় কর।', NULL, NULL, '2026-11-14 06:56:32', '2026-11-14 10:04:06'),
(33, 98, 'b', '$Q=1$ হলে, $x$ এর মান নির্ণয় কর।', NULL, NULL, '2026-11-14 06:56:32', '2026-11-14 06:56:32'),
(34, 98, 'c', 'প্রমাণ কর যে, N = 7', NULL, NULL, '2026-11-14 06:56:32', '2026-11-14 06:56:32');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `instructions` text DEFAULT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'draft',
  `published_version_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unpublished_changes` tinyint(1) NOT NULL DEFAULT 0,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `duration_minutes` smallint(5) UNSIGNED DEFAULT NULL,
  `marks_mode` varchar(12) NOT NULL DEFAULT 'per_question',
  `marks_value` decimal(8,2) NOT NULL DEFAULT 1.00,
  `negative_marking` tinyint(1) NOT NULL DEFAULT 0,
  `negative_value` decimal(6,2) NOT NULL DEFAULT 0.00,
  `shuffle_questions` tinyint(1) NOT NULL DEFAULT 0,
  `shuffle_options` tinyint(1) NOT NULL DEFAULT 0,
  `single_session` tinyint(1) NOT NULL DEFAULT 0,
  `log_activity` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `review_after_close` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `title`, `instructions`, `course_id`, `subject_id`, `status`, `published_version_id`, `unpublished_changes`, `starts_at`, `ends_at`, `duration_minutes`, `marks_mode`, `marks_value`, `negative_marking`, `negative_value`, `shuffle_questions`, `shuffle_options`, `single_session`, `log_activity`, `created_by`, `created_at`, `updated_at`, `review_after_close`) VALUES
(1, 'gg', NULL, 2, 1, 'cancelled', 2, 0, '2026-11-17 13:45:00', '2026-11-30 13:45:00', 30, 'total', 30.00, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-17 07:46:09', '2026-11-18 04:06:00', 0),
(2, 'Practice MCQ-01', NULL, 2, 1, 'published', 4, 0, '2026-11-18 10:07:00', '2026-11-18 11:00:00', 20, 'per_question', 1.00, 1, 0.25, 1, 1, 1, 1, 5, '2026-11-18 04:02:42', '2026-11-18 04:06:37', 0),
(3, 'Test Examination 1', 'Best of luck!', 2, 1, 'published', 5, 0, '2026-11-21 16:10:00', '2026-11-22 16:03:00', 30, 'per_question', 1.00, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-21 10:04:08', '2026-11-21 10:05:49', 0),
(4, 'gewfwf', 'efaf', 3, 3, 'published', 6, 0, '2026-11-22 11:04:00', '2026-11-23 11:04:00', 1, 'per_question', 1.00, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-22 05:03:24', '2026-11-22 05:04:41', 1),
(5, 'Model Test 1', NULL, 2, 1, 'published', 7, 0, '2026-11-26 04:49:00', '2026-11-26 04:52:00', 10, 'per_question', 1.00, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-25 22:50:07', '2026-11-25 22:50:31', 0),
(6, 'Eyye', NULL, 3, 3, 'published', 8, 0, '2026-11-27 15:30:00', '2026-11-28 15:30:00', 2, 'per_question', 1.00, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-27 09:30:39', '2026-11-27 09:31:02', 0),
(7, 'test', 'fef', 2, 1, 'published', 9, 0, '2026-12-05 18:01:00', '2026-12-06 18:01:00', 1, 'per_question', 1.00, 0, 0.00, 1, 1, 1, 1, 5, '2026-12-05 12:02:27', '2026-12-05 12:02:46', 0),
(8, 'test 2', 'GGG', 3, 3, 'published', 10, 0, '2026-12-05 18:05:00', '2026-12-06 18:05:00', 30, 'per_question', 1.00, 0, 0.00, 1, 1, 1, 1, 5, '2026-12-05 12:05:32', '2026-12-05 12:05:54', 0),
(9, 'Test Examination', NULL, 3, 3, 'published', 11, 0, '2026-12-06 05:14:00', '2026-12-07 05:14:00', 1, 'total', 20.00, 0, 0.00, 1, 1, 1, 1, 5, '2026-12-05 23:18:38', '2026-12-05 23:18:56', 0);

-- --------------------------------------------------------

--
-- Table structure for table `exam_answers`
--

CREATE TABLE `exam_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attempt_id` bigint(20) UNSIGNED NOT NULL,
  `exam_question_id` bigint(20) UNSIGNED NOT NULL,
  `selected_option` char(1) NOT NULL,
  `is_correct` tinyint(1) DEFAULT NULL,
  `answered_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_answers`
--

INSERT INTO `exam_answers` (`id`, `attempt_id`, `exam_question_id`, `selected_option`, `is_correct`, `answered_at`) VALUES
(1, 1, 44, 'A', 0, '2026-11-17 19:12:15'),
(2, 1, 39, 'D', 0, '2026-11-17 19:12:15'),
(3, 1, 60, 'C', 1, '2026-11-17 19:12:15'),
(4, 1, 54, 'C', 1, '2026-11-17 19:12:15'),
(5, 1, 47, 'D', 0, '2026-11-17 19:12:15'),
(6, 1, 40, 'B', 1, '2026-11-17 19:12:15'),
(7, 1, 48, 'C', 0, '2026-11-17 19:12:15'),
(8, 1, 56, 'B', 0, '2026-11-17 19:12:15'),
(9, 1, 31, 'D', 0, '2026-11-17 19:12:15'),
(10, 1, 35, 'D', 1, '2026-11-17 19:12:15'),
(11, 1, 51, 'D', 0, '2026-11-17 19:12:15'),
(12, 1, 36, 'C', 0, '2026-11-17 19:12:15'),
(13, 1, 53, 'D', 1, '2026-11-17 19:12:15'),
(14, 1, 57, 'A', 1, '2026-11-17 19:12:15'),
(15, 1, 58, 'A', 0, '2026-11-17 19:12:15'),
(16, 1, 33, 'A', 1, '2026-11-17 19:12:15'),
(17, 1, 37, 'D', 1, '2026-11-17 19:12:15'),
(18, 1, 41, 'B', 1, '2026-11-17 19:12:15'),
(19, 1, 49, 'C', 1, '2026-11-17 19:12:15'),
(20, 1, 45, 'A', 1, '2026-11-17 19:12:15'),
(21, 1, 55, 'B', 0, '2026-11-17 19:12:15'),
(22, 1, 50, 'D', 1, '2026-11-17 19:12:15'),
(23, 1, 42, 'D', 1, '2026-11-17 19:12:15'),
(24, 1, 52, 'B', 1, '2026-11-17 19:12:15'),
(25, 1, 46, 'C', 0, '2026-11-17 19:12:15'),
(26, 1, 38, 'A', 1, '2026-11-17 19:12:15'),
(27, 1, 32, 'A', 1, '2026-11-17 19:12:15'),
(28, 1, 34, 'A', 1, '2026-11-17 19:12:15'),
(29, 1, 59, 'B', 1, '2026-11-17 19:12:15'),
(30, 1, 43, 'D', 1, '2026-11-17 19:12:15'),
(31, 2, 87, 'B', 0, '2026-11-18 10:08:45'),
(32, 2, 84, 'A', 1, '2026-11-18 10:08:45'),
(33, 2, 86, 'B', 1, '2026-11-18 10:08:45'),
(34, 2, 82, 'A', 1, '2026-11-18 10:08:45'),
(35, 2, 100, 'A', 1, '2026-11-18 10:08:45'),
(36, 2, 94, 'A', 0, '2026-11-18 10:08:45'),
(37, 2, 99, 'B', 1, '2026-11-18 10:08:45'),
(38, 2, 96, 'D', 0, '2026-11-18 10:08:45'),
(39, 2, 83, 'D', 0, '2026-11-18 10:08:45'),
(40, 2, 93, 'C', 0, '2026-11-18 10:08:45'),
(41, 2, 81, 'A', 0, '2026-11-18 10:08:45'),
(42, 2, 95, 'D', 0, '2026-11-18 10:08:45'),
(43, 2, 91, 'B', 1, '2026-11-18 10:08:45'),
(44, 2, 97, 'A', 0, '2026-11-18 10:08:45'),
(45, 2, 88, 'B', 1, '2026-11-18 10:08:45'),
(46, 2, 90, 'D', 1, '2026-11-18 10:08:45'),
(47, 2, 85, 'C', 1, '2026-11-18 10:08:45'),
(48, 2, 92, 'D', 1, '2026-11-18 10:08:45'),
(49, 3, 118, 'B', 0, '2026-11-21 16:26:52'),
(50, 3, 103, 'C', 0, '2026-11-21 16:26:52'),
(51, 3, 112, 'D', 0, '2026-11-21 16:26:52'),
(52, 3, 113, 'D', 0, '2026-11-21 16:26:52'),
(53, 3, 108, 'D', 0, '2026-11-21 16:26:52'),
(54, 3, 109, 'A', 0, '2026-11-21 16:26:52'),
(55, 3, 126, 'B', 1, '2026-11-21 16:26:52'),
(56, 3, 128, 'D', 0, '2026-11-21 16:26:52'),
(57, 3, 105, 'A', 1, '2026-11-21 16:26:52'),
(58, 4, 136, 'A', 0, '2026-11-22 11:05:18'),
(59, 4, 140, 'B', 0, '2026-11-22 11:05:18'),
(60, 4, 135, 'A', 1, '2026-11-22 11:05:18'),
(61, 4, 132, 'D', 0, '2026-11-22 11:05:18'),
(62, 4, 139, 'C', 0, '2026-11-22 11:05:18'),
(63, 4, 133, 'D', 1, '2026-11-22 11:05:18'),
(64, 4, 131, 'B', 0, '2026-11-22 11:05:18'),
(65, 4, 138, 'A', 0, '2026-11-22 11:05:18'),
(66, 4, 134, 'A', 0, '2026-11-22 11:05:18'),
(67, 4, 137, 'C', 1, '2026-11-22 11:05:18'),
(68, 5, 131, 'B', 0, '2026-11-22 17:37:14'),
(69, 6, 150, 'C', 0, '2026-11-26 04:51:15'),
(70, 6, 147, 'D', 0, '2026-11-26 04:51:15'),
(71, 6, 145, 'B', 0, '2026-11-26 04:51:15'),
(72, 6, 141, 'D', 0, '2026-11-26 04:51:15'),
(73, 6, 144, 'B', 0, '2026-11-26 04:51:15'),
(74, 6, 149, 'B', 1, '2026-11-26 04:51:15'),
(75, 6, 148, 'A', 0, '2026-11-26 04:51:15'),
(76, 6, 142, 'D', 0, '2026-11-26 04:51:15'),
(77, 6, 146, 'A', 0, '2026-11-26 04:51:15'),
(79, 7, 156, 'B', 1, '2026-11-27 15:33:25'),
(80, 7, 151, 'A', 1, '2026-11-27 15:33:25'),
(81, 7, 159, 'A', 1, '2026-11-27 15:33:25'),
(82, 7, 160, 'D', 0, '2026-11-27 15:33:25'),
(83, 7, 153, 'B', 1, '2026-11-27 15:33:25'),
(84, 7, 155, 'C', 1, '2026-11-27 15:33:25'),
(85, 7, 157, 'D', 1, '2026-11-27 15:33:25'),
(86, 7, 158, 'C', 1, '2026-11-27 15:33:25'),
(87, 7, 152, 'A', 1, '2026-11-27 15:33:25'),
(88, 8, 165, 'D', 0, '2026-12-05 18:03:55'),
(89, 8, 166, 'C', 1, '2026-12-05 18:03:55'),
(90, 8, 170, 'A', 1, '2026-12-05 18:03:55'),
(91, 8, 163, 'B', 1, '2026-12-05 18:03:55'),
(92, 8, 164, 'D', 0, '2026-12-05 18:03:55'),
(93, 8, 169, 'C', 0, '2026-12-05 18:03:55'),
(94, 8, 162, 'B', 0, '2026-12-05 18:03:55'),
(95, 9, 190, 'C', 1, '2026-12-05 18:08:06'),
(96, 9, 178, 'C', 0, '2026-12-05 18:08:06'),
(97, 9, 187, 'A', 1, '2026-12-05 18:08:06'),
(98, 9, 174, 'C', 0, '2026-12-05 18:08:06'),
(99, 9, 183, 'A', 0, '2026-12-05 18:08:06'),
(100, 9, 188, 'A', 1, '2026-12-05 18:08:06'),
(101, 9, 180, 'C', 0, '2026-12-05 18:08:06'),
(102, 9, 172, 'D', 1, '2026-12-05 18:08:06'),
(103, 10, 205, 'B', 1, '2026-12-06 05:20:13'),
(104, 10, 198, 'B', 0, '2026-12-06 05:20:13'),
(105, 10, 207, 'B', 1, '2026-12-06 05:20:13'),
(106, 10, 206, 'A', 0, '2026-12-06 05:20:13'),
(107, 10, 201, 'D', 1, '2026-12-06 05:20:13'),
(108, 10, 197, 'D', 0, '2026-12-06 05:20:13'),
(109, 10, 193, 'C', 1, '2026-12-06 05:20:13'),
(110, 10, 199, 'C', 0, '2026-12-06 05:20:13'),
(111, 10, 208, 'A', 1, '2026-12-06 05:20:13');

-- --------------------------------------------------------

--
-- Table structure for table `exam_attempts`
--

CREATE TABLE `exam_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `exam_version_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'in_progress',
  `started_at` datetime NOT NULL,
  `deadline_at` datetime NOT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `submit_reason` varchar(12) DEFAULT NULL,
  `question_order` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`question_order`)),
  `option_orders` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`option_orders`)),
  `session_id` varchar(100) DEFAULT NULL,
  `last_seen_at` datetime DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `score` decimal(8,2) DEFAULT NULL,
  `correct_count` smallint(5) UNSIGNED DEFAULT NULL,
  `wrong_count` smallint(5) UNSIGNED DEFAULT NULL,
  `unanswered_count` smallint(5) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `auto_score` decimal(8,2) DEFAULT NULL,
  `adjusted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_attempts`
--

INSERT INTO `exam_attempts` (`id`, `exam_id`, `exam_version_id`, `user_id`, `status`, `started_at`, `deadline_at`, `submitted_at`, `submit_reason`, `question_order`, `option_orders`, `session_id`, `last_seen_at`, `ip`, `user_agent`, `score`, `correct_count`, `wrong_count`, `unanswered_count`, `created_at`, `updated_at`, `auto_score`, `adjusted`) VALUES
(1, 1, 2, 6, 'submitted', '2026-11-17 19:08:30', '2026-11-17 19:38:30', '2026-11-17 19:12:15', 'manual', '[44,39,60,54,47,40,48,56,31,35,51,36,53,57,58,33,37,41,49,45,55,50,42,52,46,38,32,34,59,43]', '{\"31\":\"BCAD\",\"32\":\"DACB\",\"33\":\"ACBD\",\"34\":\"DABC\",\"35\":\"BACD\",\"36\":\"CBAD\",\"37\":\"BDCA\",\"38\":\"BDAC\",\"39\":\"ADCB\",\"40\":\"BADC\",\"41\":\"ACBD\",\"42\":\"BDAC\",\"43\":\"DABC\",\"44\":\"CBAD\",\"45\":\"DCBA\",\"46\":\"BADC\",\"47\":\"BDAC\",\"48\":\"ADCB\",\"49\":\"ABDC\",\"50\":\"DABC\",\"51\":\"ACBD\",\"52\":\"CBAD\",\"53\":\"DBCA\",\"54\":\"ADBC\",\"55\":\"DBCA\",\"56\":\"ADBC\",\"57\":\"BADC\",\"58\":\"DACB\",\"59\":\"BDCA\",\"60\":\"CBAD\"}', 'C93wcQvXpyphjbCdgRnvm72z7U95754XqpjLMRd1', '2026-11-17 19:12:10', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 19.00, 19, 11, 0, '2026-11-17 13:08:30', '2026-11-17 13:12:15', 19.00, 0),
(2, 2, 4, 6, 'submitted', '2026-11-18 10:07:08', '2026-11-18 10:27:08', '2026-11-18 10:08:45', 'manual', '[87,84,86,82,100,94,99,96,83,93,81,95,91,97,98,89,85,92,90,88]', '{\"81\":\"BCAD\",\"82\":\"ACBD\",\"83\":\"CDBA\",\"84\":\"DABC\",\"85\":\"BCDA\",\"86\":\"DBAC\",\"87\":\"DABC\",\"88\":\"ADCB\",\"89\":\"DACB\",\"90\":\"CDAB\",\"91\":\"ADBC\",\"92\":\"BCDA\",\"93\":\"CABD\",\"94\":\"CBAD\",\"95\":\"CADB\",\"96\":\"CADB\",\"97\":\"DBAC\",\"98\":\"CBDA\",\"99\":\"DABC\",\"100\":\"BACD\"}', '5IYtH6F0pXTXWiPM4C33sJ2wCgWRAgklfB4Eiacf', '2026-11-18 10:08:38', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 8.00, 10, 8, 2, '2026-11-18 04:07:08', '2026-11-18 04:08:45', 8.00, 0),
(3, 3, 5, 6, 'submitted', '2026-11-21 16:26:17', '2026-11-21 16:56:17', '2026-11-21 16:26:52', 'manual', '[118,103,124,127,116,102,120,101,106,125,123,117,115,107,112,122,110,130,113,111,114,119,126,105,121,108,104,129,109,128]', '{\"101\":\"CDAB\",\"102\":\"CBDA\",\"103\":\"DCBA\",\"104\":\"ADBC\",\"105\":\"BCDA\",\"106\":\"ACDB\",\"107\":\"BCDA\",\"108\":\"BCDA\",\"109\":\"DBAC\",\"110\":\"DABC\",\"111\":\"DBAC\",\"112\":\"CABD\",\"113\":\"CBAD\",\"114\":\"BCAD\",\"115\":\"ADBC\",\"116\":\"ADBC\",\"117\":\"DCAB\",\"118\":\"BDAC\",\"119\":\"ADBC\",\"120\":\"DBAC\",\"121\":\"CBAD\",\"122\":\"BCAD\",\"123\":\"CADB\",\"124\":\"BCAD\",\"125\":\"DBAC\",\"126\":\"BCAD\",\"127\":\"ACBD\",\"128\":\"ACBD\",\"129\":\"BCDA\",\"130\":\"BADC\"}', 'c68VjDgj9X3BPTe9esrOmrh1LeyGwgE7zf2CcnRz', '2026-11-21 16:26:48', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 2.00, 2, 7, 21, '2026-11-21 10:26:17', '2026-11-21 10:26:52', 2.00, 0),
(4, 4, 6, 6, 'submitted', '2026-11-22 11:04:51', '2026-11-22 11:05:51', '2026-11-22 11:05:18', 'manual', '[136,140,137,135,132,139,134,133,131,138]', '{\"131\":\"BCDA\",\"132\":\"CADB\",\"133\":\"CDAB\",\"134\":\"CDAB\",\"135\":\"BCAD\",\"136\":\"ADBC\",\"137\":\"BCAD\",\"138\":\"DACB\",\"139\":\"ADBC\",\"140\":\"ACDB\"}', '146VaUgVNIkjeHLcOiVeClE8kAh41sAt4fTWQsdX', '2026-11-22 11:05:15', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 3.00, 3, 7, 0, '2026-11-22 05:04:51', '2026-11-22 05:05:18', 3.00, 0),
(5, 4, 6, 3, 'submitted', '2026-11-22 17:36:59', '2026-11-22 17:37:59', '2026-11-22 17:37:59', 'timeout', '[131,135,139,140,133,132,134,136,138,137]', '{\"131\":\"BACD\",\"132\":\"ADBC\",\"133\":\"BDAC\",\"134\":\"CADB\",\"135\":\"BADC\",\"136\":\"DBAC\",\"137\":\"BDAC\",\"138\":\"DACB\",\"139\":\"DBCA\",\"140\":\"ABDC\"}', 'PsdQyZAzXqCUX31T64lhZXuAqL5B8zgtuMfAo3bz', '2026-11-22 17:37:19', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 0.00, 0, 1, 9, '2026-11-22 11:36:59', '2026-11-22 11:38:00', 0.00, 0),
(6, 5, 7, 6, 'submitted', '2026-11-26 04:50:45', '2026-11-26 04:52:00', '2026-11-26 04:51:15', 'manual', '[150,143,147,145,141,144,149,148,142,146]', '{\"141\":\"BDCA\",\"142\":\"BADC\",\"143\":\"CBAD\",\"144\":\"CABD\",\"145\":\"ABCD\",\"146\":\"BDAC\",\"147\":\"DBCA\",\"148\":\"DBAC\",\"149\":\"CDBA\",\"150\":\"ADCB\"}', '0wGp9gcamALu6RwuKBTmgLGWI6xf3PsJSl3lTAEI', '2026-11-26 04:51:12', '192.168.1.50', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 1.00, 1, 8, 1, '2026-11-25 22:50:45', '2026-11-25 22:51:15', 1.00, 0),
(7, 6, 8, 6, 'submitted', '2026-11-27 15:31:25', '2026-11-27 15:33:25', '2026-11-27 15:33:25', 'timeout', '[156,151,159,160,153,155,157,154,158,152]', '{\"151\":\"ADBC\",\"152\":\"CABD\",\"153\":\"ACDB\",\"154\":\"CDAB\",\"155\":\"BCAD\",\"156\":\"BACD\",\"157\":\"DCBA\",\"158\":\"DABC\",\"159\":\"DCAB\",\"160\":\"ADBC\"}', '6uRj2ZHRSWmR1xlG9loLO3GXYyhDcEUxkwwgRcmL', '2026-11-27 15:33:16', '192.168.1.50', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 8.00, 8, 1, 1, '2026-11-27 09:31:25', '2026-11-27 09:33:25', 8.00, 0),
(8, 7, 9, 6, 'submitted', '2026-12-05 18:02:55', '2026-12-05 18:03:55', '2026-12-05 18:03:55', 'timeout', '[165,166,170,161,163,164,162,167,168,169]', '{\"161\":\"DABC\",\"162\":\"ABDC\",\"163\":\"BADC\",\"164\":\"DACB\",\"165\":\"DACB\",\"166\":\"BADC\",\"167\":\"ACBD\",\"168\":\"ACBD\",\"169\":\"CBAD\",\"170\":\"DACB\"}', '8RAzetd6dZZoI6QAnUeiYVB6adKeYZvPeUQVWOvC', '2026-12-05 18:03:55', '192.168.1.138', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 3.00, 3, 4, 3, '2026-12-05 12:02:55', '2026-12-05 12:03:55', 3.00, 0),
(9, 8, 10, 6, 'submitted', '2026-12-05 18:06:10', '2026-12-05 18:36:10', '2026-12-05 18:08:06', 'manual', '[190,178,181,175,185,179,177,173,182,186,176,189,187,174,184,183,171,188,180,172]', '{\"171\":\"DBCA\",\"172\":\"DABC\",\"173\":\"CDBA\",\"174\":\"DBAC\",\"175\":\"ABCD\",\"176\":\"BACD\",\"177\":\"DBCA\",\"178\":\"BCAD\",\"179\":\"ACBD\",\"180\":\"ABDC\",\"181\":\"DACB\",\"182\":\"CBAD\",\"183\":\"DCAB\",\"184\":\"BCAD\",\"185\":\"CDBA\",\"186\":\"DCAB\",\"187\":\"BACD\",\"188\":\"BCAD\",\"189\":\"CABD\",\"190\":\"ACDB\"}', '8RAzetd6dZZoI6QAnUeiYVB6adKeYZvPeUQVWOvC', '2026-12-05 18:08:00', '192.168.1.50', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 4.00, 4, 4, 12, '2026-12-05 12:06:10', '2026-12-05 12:08:06', 4.00, 0),
(10, 9, 11, 6, 'submitted', '2026-12-06 05:19:13', '2026-12-06 05:20:13', '2026-12-06 05:20:13', 'timeout', '[205,198,204,207,202,206,201,197,192,210,203,193,191,194,209,199,196,195,200,208]', '{\"191\":\"CDAB\",\"192\":\"ABCD\",\"193\":\"DBAC\",\"194\":\"ADBC\",\"195\":\"BACD\",\"196\":\"BDAC\",\"197\":\"BDCA\",\"198\":\"BACD\",\"199\":\"DABC\",\"200\":\"BDCA\",\"201\":\"BCAD\",\"202\":\"DABC\",\"203\":\"CDAB\",\"204\":\"ACBD\",\"205\":\"BCDA\",\"206\":\"DCBA\",\"207\":\"CBAD\",\"208\":\"CDBA\",\"209\":\"BDAC\",\"210\":\"DACB\"}', 'oRTlEci6M95Boc8vQ5hlhFFFqnyUwkXLPI1UKWNb', '2026-12-06 05:20:07', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 5.00, 5, 4, 11, '2026-12-05 23:19:13', '2026-12-05 23:20:13', 5.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `exam_chapters`
--

CREATE TABLE `exam_chapters` (
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `chapter_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_chapters`
--

INSERT INTO `exam_chapters` (`exam_id`, `chapter_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18),
(1, 19),
(2, 2),
(2, 3),
(2, 19),
(3, 1),
(3, 2),
(3, 3),
(3, 4),
(3, 5),
(3, 6),
(3, 7),
(3, 8),
(3, 9),
(3, 10),
(3, 11),
(3, 12),
(3, 13),
(3, 14),
(3, 15),
(3, 16),
(3, 17),
(3, 18),
(3, 19),
(4, 24),
(4, 25),
(4, 26),
(4, 27),
(4, 28),
(4, 29),
(4, 30),
(4, 31),
(4, 32),
(4, 33),
(4, 34),
(4, 35),
(4, 37),
(4, 43),
(4, 65),
(4, 66),
(5, 1),
(5, 2),
(5, 3),
(5, 4),
(5, 5),
(5, 6),
(5, 7),
(5, 8),
(5, 9),
(5, 10),
(5, 11),
(5, 12),
(5, 13),
(5, 14),
(5, 15),
(5, 16),
(5, 17),
(5, 18),
(5, 19),
(6, 47),
(7, 1),
(7, 2),
(7, 3),
(7, 4),
(7, 11),
(7, 12),
(7, 19),
(8, 45),
(8, 46),
(8, 47),
(8, 48),
(8, 66),
(9, 24),
(9, 25),
(9, 26),
(9, 27),
(9, 28),
(9, 29),
(9, 30),
(9, 31),
(9, 32),
(9, 33),
(9, 34),
(9, 35),
(9, 36),
(9, 37),
(9, 38),
(9, 39),
(9, 40),
(9, 41),
(9, 42),
(9, 43),
(9, 44),
(9, 45),
(9, 46),
(9, 47),
(9, 48),
(9, 49),
(9, 50),
(9, 51),
(9, 52),
(9, 53),
(9, 54),
(9, 55),
(9, 56),
(9, 57),
(9, 58),
(9, 59),
(9, 60),
(9, 61),
(9, 62),
(9, 63),
(9, 64),
(9, 65),
(9, 66);

-- --------------------------------------------------------

--
-- Table structure for table `exam_draft_questions`
--

CREATE TABLE `exam_draft_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `position` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_draft_questions`
--

INSERT INTO `exam_draft_questions` (`id`, `exam_id`, `question_id`, `position`) VALUES
(1, 1, 11, 1),
(2, 1, 25, 2),
(3, 1, 3, 3),
(4, 1, 39, 4),
(5, 1, 37, 5),
(6, 1, 23, 6),
(7, 1, 27, 7),
(8, 1, 42, 8),
(9, 1, 26, 9),
(10, 1, 47, 10),
(11, 1, 35, 11),
(12, 1, 29, 12),
(13, 1, 18, 13),
(14, 1, 6, 14),
(15, 1, 17, 15),
(16, 1, 46, 16),
(17, 1, 32, 17),
(18, 1, 8, 18),
(19, 1, 31, 19),
(20, 1, 22, 20),
(21, 1, 13, 21),
(22, 1, 5, 22),
(23, 1, 10, 23),
(24, 1, 33, 24),
(25, 1, 7, 25),
(26, 1, 15, 26),
(27, 1, 45, 27),
(28, 1, 36, 28),
(29, 1, 38, 29),
(30, 1, 43, 30),
(31, 2, 40, 1),
(32, 2, 39, 2),
(33, 2, 44, 3),
(34, 2, 45, 4),
(35, 2, 43, 5),
(36, 2, 38, 6),
(37, 2, 48, 7),
(38, 2, 35, 8),
(39, 2, 36, 9),
(40, 2, 37, 10),
(41, 2, 47, 11),
(42, 2, 41, 12),
(43, 2, 46, 13),
(45, 2, 19, 15),
(46, 2, 14, 16),
(47, 2, 15, 17),
(48, 2, 6, 18),
(49, 2, 20, 19),
(50, 2, 5, 20),
(52, 2, 17, 22),
(66, 3, 35, 10),
(68, 3, 45, 12),
(69, 3, 9, 13),
(70, 3, 39, 14),
(71, 3, 17, 15),
(72, 3, 14, 16),
(73, 3, 3, 17),
(74, 3, 47, 18),
(75, 3, 13, 19),
(76, 3, 43, 20),
(77, 3, 38, 21),
(78, 3, 2, 22),
(79, 3, 36, 23),
(80, 3, 48, 24),
(81, 3, 23, 25),
(82, 3, 25, 26),
(83, 3, 1, 27),
(84, 3, 31, 28),
(85, 3, 24, 29),
(86, 3, 4, 30),
(87, 3, 37, 31),
(88, 3, 40, 32),
(89, 3, 7, 33),
(90, 3, 20, 34),
(91, 3, 27, 35),
(92, 3, 28, 36),
(93, 3, 19, 37),
(94, 3, 26, 38),
(95, 3, 44, 39),
(96, 3, 42, 40),
(97, 4, 68, 1),
(98, 4, 65, 2),
(99, 4, 69, 3),
(100, 4, 62, 4),
(101, 4, 63, 5),
(102, 4, 87, 6),
(103, 4, 83, 7),
(104, 4, 80, 8),
(105, 4, 78, 9),
(106, 4, 81, 10),
(107, 5, 19, 1),
(108, 5, 6, 2),
(109, 5, 4, 3),
(110, 5, 18, 4),
(111, 5, 37, 5),
(112, 5, 5, 6),
(113, 5, 23, 7),
(114, 5, 22, 8),
(115, 5, 38, 9),
(116, 5, 14, 10),
(117, 6, 133, 1),
(118, 6, 122, 2),
(119, 6, 110, 3),
(120, 6, 103, 4),
(121, 6, 138, 5),
(122, 6, 117, 6),
(123, 6, 135, 7),
(124, 6, 125, 8),
(125, 6, 128, 9),
(126, 6, 129, 10),
(127, 7, 26, 1),
(128, 7, 6, 2),
(129, 7, 24, 3),
(130, 7, 3, 4),
(131, 7, 4, 5),
(132, 7, 21, 6),
(133, 7, 8, 7),
(134, 7, 19, 8),
(135, 7, 27, 9),
(136, 7, 39, 10),
(137, 8, 117, 1),
(138, 8, 140, 2),
(139, 8, 134, 3),
(140, 8, 116, 4),
(141, 8, 128, 5),
(142, 8, 102, 6),
(143, 8, 126, 7),
(144, 8, 115, 8),
(145, 8, 101, 9),
(146, 8, 111, 10),
(147, 8, 132, 11),
(148, 8, 104, 12),
(149, 8, 100, 13),
(150, 8, 110, 14),
(151, 8, 112, 15),
(152, 8, 139, 16),
(153, 8, 133, 17),
(154, 8, 109, 18),
(155, 8, 131, 19),
(156, 8, 121, 20),
(157, 9, 103, 1),
(158, 9, 109, 2),
(159, 9, 127, 3),
(160, 9, 122, 4),
(161, 9, 70, 5),
(162, 9, 93, 6),
(163, 9, 84, 7),
(164, 9, 81, 8),
(165, 9, 126, 9),
(166, 9, 128, 10),
(167, 9, 94, 11),
(168, 9, 131, 12),
(169, 9, 133, 13),
(170, 9, 66, 14),
(171, 9, 106, 15),
(172, 9, 141, 16),
(173, 9, 132, 17),
(174, 9, 105, 18),
(175, 9, 89, 19),
(176, 9, 80, 20);

-- --------------------------------------------------------

--
-- Table structure for table `exam_events`
--

CREATE TABLE `exam_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attempt_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(30) NOT NULL,
  `detail` varchar(255) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_events`
--

INSERT INTO `exam_events` (`id`, `attempt_id`, `type`, `detail`, `ip`, `created_at`) VALUES
(1, 1, 'window_blur', NULL, '127.0.0.1', '2026-11-17 19:09:42'),
(2, 1, 'window_blur', NULL, '127.0.0.1', '2026-11-17 19:10:00'),
(3, 5, 'window_blur', NULL, '127.0.0.1', '2026-11-22 17:37:06'),
(4, 5, 'window_blur', NULL, '127.0.0.1', '2026-11-22 17:37:14'),
(5, 5, 'session_conflict', 'Opened from another browser or device.', '127.0.0.1', '2026-11-22 17:37:57'),
(6, 9, 'window_blur', NULL, '192.168.1.50', '2026-12-05 18:07:08'),
(7, 9, 'tab_hidden', NULL, '192.168.1.50', '2026-12-05 18:07:09'),
(8, 9, 'window_blur', NULL, '192.168.1.50', '2026-12-05 18:07:20'),
(9, 9, 'tab_hidden', NULL, '192.168.1.50', '2026-12-05 18:07:21'),
(10, 9, 'window_blur', NULL, '192.168.1.50', '2026-12-05 18:07:40'),
(11, 9, 'tab_hidden', NULL, '192.168.1.50', '2026-12-05 18:07:41'),
(12, 10, 'window_blur', NULL, '127.0.0.1', '2026-12-06 05:19:30'),
(13, 10, 'window_blur', NULL, '127.0.0.1', '2026-12-06 05:19:43');

-- --------------------------------------------------------

--
-- Table structure for table `exam_questions`
--

CREATE TABLE `exam_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_version_id` bigint(20) UNSIGNED NOT NULL,
  `position` smallint(5) UNSIGNED NOT NULL,
  `source_question_id` bigint(20) UNSIGNED DEFAULT NULL,
  `source_chapter_id` bigint(20) UNSIGNED DEFAULT NULL,
  `group_key` bigint(20) UNSIGNED DEFAULT NULL,
  `group_context` text DEFAULT NULL,
  `group_image` varchar(255) DEFAULT NULL,
  `context` text DEFAULT NULL,
  `question_text` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `option_a` text NOT NULL,
  `option_b` text NOT NULL,
  `option_c` text NOT NULL,
  `option_d` text NOT NULL,
  `correct_option` char(1) NOT NULL,
  `explanation` text DEFAULT NULL,
  `marks` decimal(8,4) NOT NULL,
  `difficulty` varchar(10) DEFAULT NULL,
  `mcq_kind` tinyint(3) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_questions`
--

INSERT INTO `exam_questions` (`id`, `exam_version_id`, `position`, `source_question_id`, `source_chapter_id`, `group_key`, `group_context`, `group_image`, `context`, `question_text`, `image`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `explanation`, `marks`, `difficulty`, `mcq_kind`) VALUES
(1, 1, 1, 11, 2, NULL, NULL, NULL, 'সরল মুনাফা ১০% এবং আসল ২,০০০ টাকা হলে-\r\n$\\\\$i. ১ বছরের মুনাফা ২০০ টাকা\r\n$\\\\$ii. ৫ বছরে মুনাফা-আসল হবে আসলের ১ - গুণ\r\n$\\\\$iii. ৬ বছরে মুনাফা আসলের সমান হবে', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'A', NULL, 1.0000, 'medium', 2),
(2, 1, 2, 25, 4, NULL, NULL, NULL, NULL, 'বায়ু পানির তুলনায় কত গুণ ভারী?', NULL, '০.০০১২৯', '০.০১২৯', '০.০১২৮', '০.১২৯', 'A', NULL, 1.0000, 'medium', 1),
(3, 1, 3, 3, 2, NULL, NULL, NULL, NULL, '৭০০০ টাকার ১৫% কত?', NULL, '১০৫০ টাকা', '১০৫ টাকা', '১৫ টাকা', '১.৫০ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(4, 1, 4, 39, 19, NULL, NULL, NULL, NULL, 'একটি উপাত্তের বিস্তার ৫৯ এবং শ্রেণিব্যাপ্তি ১০ হলে শ্রেণিসংখ্যা কত?', NULL, '৬', '৫', '৪', '৩', 'A', NULL, 1.0000, 'medium', 1),
(5, 1, 5, 37, 19, NULL, NULL, NULL, NULL, 'পাইচিত্রে পরিসংখ্যানিক তথ্য কত ডিগ্রি কোণের অংশ হিসেবে উপস্থাপিত হয়?', NULL, '৯০', '১৮০', '১২০', '৩৬০', 'D', NULL, 1.0000, 'medium', 1),
(6, 1, 6, 23, 4, NULL, NULL, NULL, NULL, 'একটি আয়তক্ষেত্রের দৈর্ঘ্য ৫ মি. প্রস্থ ২ মি. হলে এর পরিসীমা কত মিটার?', NULL, '১৪', '৭', '২০', '১০', 'A', NULL, 1.0000, 'medium', 1),
(7, 1, 7, 27, 4, NULL, NULL, NULL, 'একটি চৌবাচ্চায় ৭৫০০ লিটার পানি ধরে এবং চৌবাচ্চার দৈর্ঘ্য ২.৫ মিটার ও প্রস্থ ২ মিটার হলে-\n$\\\\$i. উচ্চতা ১.৫ মিটার\n$\\\\$ii. তলার ক্ষেত্রফল ৫ বর্গমিটার\n$\\\\$iii. চৌবাচ্চার আয়তন ৭.৫ ঘনমিটার', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(8, 1, 8, 42, 19, NULL, NULL, NULL, NULL, '৮, ৭, ৬, ৬, ৪, ৫, ৩, ৯, ৬, ৯ সংখ্যাগুলোর প্রচুরক কত?', NULL, '৬', '৭', '৮', '৯', 'A', NULL, 1.0000, 'medium', 1),
(9, 1, 9, 26, 4, NULL, NULL, NULL, NULL, 'বাংলাদেশে কত সালে মেট্রিক পদ্ধতি চালু হয়?', NULL, '১৯৮০', '১৯৮১', '১৯৮২', '১৯৮৩', 'C', NULL, 1.0000, 'medium', 1),
(10, 1, 10, 47, 19, NULL, NULL, NULL, NULL, 'উপাত্তে সবচেয়ে বেশি পরিমাণে থাকা সংখ্যাটিকে কী বলা হয়?', NULL, 'গড়', 'প্রচুরক', 'মধ্যক', 'গণসংখ্যা', 'B', NULL, 1.0000, 'medium', 1),
(11, 1, 11, 35, 19, NULL, NULL, NULL, NULL, 'বৃত্তলেখ বলা হয় কোনটিকে?', NULL, 'দন্ডচিত্র', 'পাইচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'B', NULL, 1.0000, 'medium', 1),
(12, 1, 12, 29, 4, NULL, NULL, NULL, NULL, '১০০ কাঠা = কত বর্গমিটার?', NULL, '৫৫৮৯', '৫৮৮৯', '৬০৯৩', '৬৬৮৯', 'D', NULL, 1.0000, 'medium', 1),
(13, 1, 13, 18, 2, NULL, NULL, NULL, NULL, '১০% চক্রবৃদ্ধি মুনাফায় ২০০০ টাকায় ২ বছরের সবৃদ্ধিমূল কত টাকা?', NULL, '২০২০ টাকা', '২৪০০ টাকা', '২২০০ টাকা', '২৪২০ টাকা', 'D', NULL, 1.0000, 'medium', 1),
(14, 1, 14, 6, 2, NULL, NULL, NULL, NULL, 'টাকায় ৩টি দরে কলা কিনে টাকায় ২টি দরে বিক্রয় করলে শতকরা কত লাভ বা ক্ষতি হবে?', NULL, 'লাভ $৩৩\\frac{১}{৩}$%', 'ক্ষতি $৩৩\\frac{১}{৩}$%', 'লাভ ৫০%', 'ক্ষতি ৫০%', 'C', NULL, 1.0000, 'medium', 1),
(15, 1, 15, 17, 2, NULL, NULL, NULL, NULL, 'লাভ ও ক্ষতি কিসের উপর হিসাব করা হয়?', NULL, 'ক্রয়মূল্যের উপর', 'আয়ের উপর', 'বিক্রয়মূল্যের উপর', 'ব্যয়ের উপর', 'A', NULL, 1.0000, 'medium', 1),
(16, 1, 16, 46, 19, NULL, NULL, NULL, 'টেলিভিশন, পত্র-পত্রিকা থেকে প্রাপ্ত তথ্য—\r\ni. প্রাথমিক তথ্য\r\nii. মাধ্যমিক তথ্য\r\niii. কম নির্ভরযোগ্য', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'B', NULL, 1.0000, 'medium', 2),
(17, 1, 17, 32, 4, NULL, NULL, NULL, '১ কাঠা সমান — \r\n$\\\\$i. ৭২০ বর্গফুট\r\n$\\\\$ii. ৮০ বর্গগজ\r\n$\\\\$iii. ৬৭.৮৯ বর্গমিটার (প্রায়)', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'A', NULL, 1.0000, 'medium', 2),
(18, 1, 18, 8, 2, NULL, NULL, NULL, NULL, 'শতকরা বার্ষিক মুনাফার হার ১৫% থেকে হ্রাস পেয়ে ১২% হলে, ১২০০ টাকায় এক বছরে মুনাফা কত টাকা হ্রাস পাবে?', NULL, '৩৬ টাকা', '৬০ টাকা', '৭২ টাকা', '৮০ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(19, 1, 19, 31, 4, NULL, NULL, NULL, NULL, 'এক কিলোমিটার = কত মাইল?', NULL, '১.৬১', '১.৬০৯', '০.৬২১', '০.৬১', 'C', NULL, 1.0000, 'medium', 1),
(20, 1, 20, 22, 4, NULL, NULL, NULL, NULL, 'একটি চৌবাচ্চার দৈর্ঘ্য ৪ মিটার, প্রস্থ ৩ মিটার এবং উচ্চতা ২ মিটার। চৌবাচ্চাটিতে কত লিটার পানি ধরে?', NULL, '৯০০০', '১৮০০০', '২০০০০', '২৪০০০', 'D', NULL, 1.0000, 'medium', 1),
(21, 1, 21, 13, 2, NULL, NULL, NULL, NULL, 'শতকরা বার্ষিক ৭ টাকা মুনাফায় ৫০০০ টাকার কত বছরের মুনাফা ২১০০ টাকা হবে?', NULL, '৩', '৪', '৮', '৬', 'B', NULL, 1.0000, 'medium', 1),
(22, 1, 22, 5, 2, NULL, NULL, NULL, NULL, 'একটি পেন্সিল ১১ টাকায় বিক্রয় করলে ১০% লাভ হয়। পেন্সিলটির ক্রয়মূল্য কত টাকা?', NULL, '১', '১০', '১২', '২১', 'B', NULL, 1.0000, 'medium', 1),
(23, 1, 23, 10, 2, NULL, NULL, NULL, 'আসল P টাকা ৮ বছরে মুনাফা আসলে দ্বিগুণ হয়। \r\n$\\\\$i. মুনাফা-আসল 2P টাকা\r\n$\\\\$ii. মুনাফা P টাকা\r\n$\\\\$iii. বার্ষিক মুনাফার হার ১২.৫%', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'ii ও iii', 'i ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(24, 1, 24, 33, 4, NULL, NULL, NULL, NULL, 'একটি আয়তাকার ঘনবস্তুর তল কয়টি?', NULL, '২', '৪', '৬', '৮', 'C', NULL, 1.0000, 'medium', 1),
(25, 1, 25, 7, 2, NULL, NULL, NULL, NULL, 'কোন দ্রব্য টাকায় ৫টি দরে ক্রয় করে ৪টি দরে বিক্রয় করলে শতকরা কত লাভ হবে?', NULL, '২৫%', '২০%', '৩০%', '১৫%', 'A', NULL, 1.0000, 'medium', 1),
(26, 1, 26, 15, 2, NULL, NULL, NULL, NULL, 'বিক্রয় মূল্য ১৩২০ টাকা এবং ক্রয়মূল্য ১২০০ টাকা হলে, লাভ হচ্ছে-', NULL, '১.১%', '৬%', '১০%', '৬০%', 'C', NULL, 1.0000, 'medium', 1),
(27, 1, 27, 45, 19, NULL, NULL, NULL, NULL, 'সরাসরি উৎস হতে সংগৃহীত তথ্যকে কী বলে?', NULL, 'প্রাথমিক উপাত্ত', 'মাধ্যমিক উপাত্ত', 'বিন্যস্ত উপাত্ত', 'অবিন্যস্ত উপাত্ত', 'A', NULL, 1.0000, 'medium', 1),
(28, 1, 28, 36, 19, NULL, NULL, NULL, '৫, ৭, ৮, ৯, ১১ সংখ্যাগুলোর—\r\ni. গড় ৮\r\ni. মধ্যক ৮.৫\r\nii. প্রচুরক নেই', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'C', NULL, 1.0000, 'medium', 2),
(29, 1, 29, 38, 19, NULL, NULL, NULL, NULL, 'মোট উপাত্তের সংখ্যা ৩০১টি হলে মধ্যক কততম পদের মান হবে ?', NULL, '১৪০', '১৫১', '১৫০', '১৬০', 'B', NULL, 1.0000, 'medium', 1),
(30, 1, 30, 43, 19, NULL, NULL, NULL, NULL, 'কোনটির জন্য অবিচ্ছিন্ন শ্রেণিব্যাপ্তির দরকার হয়?', NULL, 'পাইচিত্র', 'দন্ডচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'C', NULL, 1.0000, 'medium', 1),
(31, 2, 1, 11, 2, NULL, NULL, NULL, 'সরল মুনাফা ১০% এবং আসল ২,০০০ টাকা হলে-\r\n$\\\\$i. ১ বছরের মুনাফা ২০০ টাকা\r\n$\\\\$ii. ৫ বছরে মুনাফা-আসল হবে আসলের ১ - গুণ\r\n$\\\\$iii. ৬ বছরে মুনাফা আসলের সমান হবে', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'A', NULL, 1.0000, 'medium', 2),
(32, 2, 2, 25, 4, NULL, NULL, NULL, NULL, 'বায়ু পানির তুলনায় কত গুণ ভারী?', NULL, '০.০০১২৯', '০.০১২৯', '০.০১২৮', '০.১২৯', 'A', NULL, 1.0000, 'medium', 1),
(33, 2, 3, 3, 2, NULL, NULL, NULL, NULL, '৭০০০ টাকার ১৫% কত?', NULL, '১০৫০ টাকা', '১০৫ টাকা', '১৫ টাকা', '১.৫০ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(34, 2, 4, 39, 19, NULL, NULL, NULL, NULL, 'একটি উপাত্তের বিস্তার ৫৯ এবং শ্রেণিব্যাপ্তি ১০ হলে শ্রেণিসংখ্যা কত?', NULL, '৬', '৫', '৪', '৩', 'A', NULL, 1.0000, 'medium', 1),
(35, 2, 5, 37, 19, NULL, NULL, NULL, NULL, 'পাইচিত্রে পরিসংখ্যানিক তথ্য কত ডিগ্রি কোণের অংশ হিসেবে উপস্থাপিত হয়?', NULL, '৯০', '১৮০', '১২০', '৩৬০', 'D', NULL, 1.0000, 'medium', 1),
(36, 2, 6, 23, 4, NULL, NULL, NULL, NULL, 'একটি আয়তক্ষেত্রের দৈর্ঘ্য ৫ মি. প্রস্থ ২ মি. হলে এর পরিসীমা কত মিটার?', NULL, '১৪', '৭', '২০', '১০', 'A', NULL, 1.0000, 'medium', 1),
(37, 2, 7, 27, 4, NULL, NULL, NULL, 'একটি চৌবাচ্চায় ৭৫০০ লিটার পানি ধরে এবং চৌবাচ্চার দৈর্ঘ্য ২.৫ মিটার ও প্রস্থ ২ মিটার হলে-\n$\\\\$i. উচ্চতা ১.৫ মিটার\n$\\\\$ii. তলার ক্ষেত্রফল ৫ বর্গমিটার\n$\\\\$iii. চৌবাচ্চার আয়তন ৭.৫ ঘনমিটার', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(38, 2, 8, 42, 19, NULL, NULL, NULL, NULL, '৮, ৭, ৬, ৬, ৪, ৫, ৩, ৯, ৬, ৯ সংখ্যাগুলোর প্রচুরক কত?', NULL, '৬', '৭', '৮', '৯', 'A', NULL, 1.0000, 'medium', 1),
(39, 2, 9, 26, 4, NULL, NULL, NULL, NULL, 'বাংলাদেশে কত সালে মেট্রিক পদ্ধতি চালু হয়?', NULL, '১৯৮০', '১৯৮১', '১৯৮২', '১৯৮৩', 'C', NULL, 1.0000, 'medium', 1),
(40, 2, 10, 47, 19, NULL, NULL, NULL, NULL, 'উপাত্তে সবচেয়ে বেশি পরিমাণে থাকা সংখ্যাটিকে কী বলা হয়?', NULL, 'গড়', 'প্রচুরক', 'মধ্যক', 'গণসংখ্যা', 'B', NULL, 1.0000, 'medium', 1),
(41, 2, 11, 35, 19, NULL, NULL, NULL, NULL, 'বৃত্তলেখ বলা হয় কোনটিকে?', NULL, 'দন্ডচিত্র', 'পাইচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'B', NULL, 1.0000, 'medium', 1),
(42, 2, 12, 29, 4, NULL, NULL, NULL, NULL, '১০০ কাঠা = কত বর্গমিটার?', NULL, '৫৫৮৯', '৫৮৮৯', '৬০৯৩', '৬৬৮৯', 'D', NULL, 1.0000, 'medium', 1),
(43, 2, 13, 18, 2, NULL, NULL, NULL, NULL, '১০% চক্রবৃদ্ধি মুনাফায় ২০০০ টাকায় ২ বছরের সবৃদ্ধিমূল কত টাকা?', NULL, '২০২০ টাকা', '২৪০০ টাকা', '২২০০ টাকা', '২৪২০ টাকা', 'D', NULL, 1.0000, 'medium', 1),
(44, 2, 14, 6, 2, NULL, NULL, NULL, NULL, 'টাকায় ৩টি দরে কলা কিনে টাকায় ২টি দরে বিক্রয় করলে শতকরা কত লাভ বা ক্ষতি হবে?', NULL, 'লাভ $৩৩\\frac{১}{৩}$%', 'ক্ষতি $৩৩\\frac{১}{৩}$%', 'লাভ ৫০%', 'ক্ষতি ৫০%', 'C', NULL, 1.0000, 'medium', 1),
(45, 2, 15, 17, 2, NULL, NULL, NULL, NULL, 'লাভ ও ক্ষতি কিসের উপর হিসাব করা হয়?', NULL, 'ক্রয়মূল্যের উপর', 'আয়ের উপর', 'বিক্রয়মূল্যের উপর', 'ব্যয়ের উপর', 'A', NULL, 1.0000, 'medium', 1),
(46, 2, 16, 46, 19, NULL, NULL, NULL, 'টেলিভিশন, পত্র-পত্রিকা থেকে প্রাপ্ত তথ্য—\r\ni. প্রাথমিক তথ্য\r\nii. মাধ্যমিক তথ্য\r\niii. কম নির্ভরযোগ্য', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'B', NULL, 1.0000, 'medium', 2),
(47, 2, 17, 32, 4, NULL, NULL, NULL, '১ কাঠা সমান — \r\n$\\\\$i. ৭২০ বর্গফুট\r\n$\\\\$ii. ৮০ বর্গগজ\r\n$\\\\$iii. ৬৭.৮৯ বর্গমিটার (প্রায়)', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'A', NULL, 1.0000, 'medium', 2),
(48, 2, 18, 8, 2, NULL, NULL, NULL, NULL, 'শতকরা বার্ষিক মুনাফার হার ১৫% থেকে হ্রাস পেয়ে ১২% হলে, ১২০০ টাকায় এক বছরে মুনাফা কত টাকা হ্রাস পাবে?', NULL, '৩৬ টাকা', '৬০ টাকা', '৭২ টাকা', '৮০ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(49, 2, 19, 31, 4, NULL, NULL, NULL, NULL, 'এক কিলোমিটার = কত মাইল?', NULL, '১.৬১', '১.৬০৯', '০.৬২১', '০.৬১', 'C', NULL, 1.0000, 'medium', 1),
(50, 2, 20, 22, 4, NULL, NULL, NULL, NULL, 'একটি চৌবাচ্চার দৈর্ঘ্য ৪ মিটার, প্রস্থ ৩ মিটার এবং উচ্চতা ২ মিটার। চৌবাচ্চাটিতে কত লিটার পানি ধরে?', NULL, '৯০০০', '১৮০০০', '২০০০০', '২৪০০০', 'D', NULL, 1.0000, 'medium', 1),
(51, 2, 21, 13, 2, NULL, NULL, NULL, NULL, 'শতকরা বার্ষিক ৭ টাকা মুনাফায় ৫০০০ টাকার কত বছরের মুনাফা ২১০০ টাকা হবে?', NULL, '৩', '৪', '৮', '৬', 'B', NULL, 1.0000, 'medium', 1),
(52, 2, 22, 5, 2, NULL, NULL, NULL, NULL, 'একটি পেন্সিল ১১ টাকায় বিক্রয় করলে ১০% লাভ হয়। পেন্সিলটির ক্রয়মূল্য কত টাকা?', NULL, '১', '১০', '১২', '২১', 'B', NULL, 1.0000, 'medium', 1),
(53, 2, 23, 10, 2, NULL, NULL, NULL, 'আসল P টাকা ৮ বছরে মুনাফা আসলে দ্বিগুণ হয়। \r\n$\\\\$i. মুনাফা-আসল 2P টাকা\r\n$\\\\$ii. মুনাফা P টাকা\r\n$\\\\$iii. বার্ষিক মুনাফার হার ১২.৫%', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'ii ও iii', 'i ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(54, 2, 24, 33, 4, NULL, NULL, NULL, NULL, 'একটি আয়তাকার ঘনবস্তুর তল কয়টি?', NULL, '২', '৪', '৬', '৮', 'C', NULL, 1.0000, 'medium', 1),
(55, 2, 25, 7, 2, NULL, NULL, NULL, NULL, 'কোন দ্রব্য টাকায় ৫টি দরে ক্রয় করে ৪টি দরে বিক্রয় করলে শতকরা কত লাভ হবে?', NULL, '২৫%', '২০%', '৩০%', '১৫%', 'A', NULL, 1.0000, 'medium', 1),
(56, 2, 26, 15, 2, NULL, NULL, NULL, NULL, 'বিক্রয় মূল্য ১৩২০ টাকা এবং ক্রয়মূল্য ১২০০ টাকা হলে, লাভ হচ্ছে-', NULL, '১.১%', '৬%', '১০%', '৬০%', 'C', NULL, 1.0000, 'medium', 1),
(57, 2, 27, 45, 19, NULL, NULL, NULL, NULL, 'সরাসরি উৎস হতে সংগৃহীত তথ্যকে কী বলে?', NULL, 'প্রাথমিক উপাত্ত', 'মাধ্যমিক উপাত্ত', 'বিন্যস্ত উপাত্ত', 'অবিন্যস্ত উপাত্ত', 'A', NULL, 1.0000, 'medium', 1),
(58, 2, 28, 36, 19, NULL, NULL, NULL, '৫, ৭, ৮, ৯, ১১ সংখ্যাগুলোর—\r\ni. গড় ৮\r\ni. মধ্যক ৮.৫\r\nii. প্রচুরক নেই', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'C', NULL, 1.0000, 'medium', 2),
(59, 2, 29, 38, 19, NULL, NULL, NULL, NULL, 'মোট উপাত্তের সংখ্যা ৩০১টি হলে মধ্যক কততম পদের মান হবে ?', NULL, '১৪০', '১৫১', '১৫০', '১৬০', 'B', NULL, 1.0000, 'medium', 1),
(60, 2, 30, 43, 19, NULL, NULL, NULL, NULL, 'কোনটির জন্য অবিচ্ছিন্ন শ্রেণিব্যাপ্তির দরকার হয়?', NULL, 'পাইচিত্র', 'দন্ডচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'C', NULL, 1.0000, 'medium', 1),
(61, 3, 1, 40, 19, NULL, NULL, NULL, NULL, '৮, ১০, ১৭, ১৫, ১৪ সংখ্যাগুলোর গড় কত?', NULL, '১১.৪', '১২.৪', '১১.৮', '১২.৮', 'D', NULL, 1.0000, 'medium', 1),
(62, 3, 2, 39, 19, NULL, NULL, NULL, NULL, 'একটি উপাত্তের বিস্তার ৫৯ এবং শ্রেণিব্যাপ্তি ১০ হলে শ্রেণিসংখ্যা কত?', NULL, '৬', '৫', '৪', '৩', 'A', NULL, 1.0000, 'medium', 1),
(63, 3, 3, 44, 19, NULL, NULL, NULL, NULL, 'উপাত্তটির গড় কত?', 'exam-images/v3/736e5c206df8460c5c896a33.png', '৫৮.৬৭', '৫৬.৩৩', '৬১.৬৭', '৬০.৬৭', 'B', NULL, 1.0000, 'medium', 1),
(64, 3, 4, 45, 19, NULL, NULL, NULL, NULL, 'সরাসরি উৎস হতে সংগৃহীত তথ্যকে কী বলে?', NULL, 'প্রাথমিক উপাত্ত', 'মাধ্যমিক উপাত্ত', 'বিন্যস্ত উপাত্ত', 'অবিন্যস্ত উপাত্ত', 'A', NULL, 1.0000, 'medium', 1),
(65, 3, 5, 43, 19, NULL, NULL, NULL, NULL, 'কোনটির জন্য অবিচ্ছিন্ন শ্রেণিব্যাপ্তির দরকার হয়?', NULL, 'পাইচিত্র', 'দন্ডচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'C', NULL, 1.0000, 'medium', 1),
(66, 3, 6, 38, 19, NULL, NULL, NULL, NULL, 'মোট উপাত্তের সংখ্যা ৩০১টি হলে মধ্যক কততম পদের মান হবে ?', NULL, '১৪০', '১৫১', '১৫০', '১৬০', 'B', NULL, 1.0000, 'medium', 1),
(67, 3, 7, 48, 19, NULL, NULL, NULL, NULL, '১৮০ জন শিক্ষার্থীর মধ্যে গণিত বিষয়ে পছন্দ করে এমন শিক্ষার্থীদের পাইচিত্রে কোণের পরিমাণ ৩০° হলে গণিত পছন্দের শিক্ষার্থী সংখ্যা কত?', NULL, '২৫', '২০', '১৫', '১০', 'C', NULL, 1.0000, 'medium', 1),
(68, 3, 8, 35, 19, NULL, NULL, NULL, NULL, 'বৃত্তলেখ বলা হয় কোনটিকে?', NULL, 'দন্ডচিত্র', 'পাইচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'B', NULL, 1.0000, 'medium', 1),
(69, 3, 9, 36, 19, NULL, NULL, NULL, '৫, ৭, ৮, ৯, ১১ সংখ্যাগুলোর—\r\ni. গড় ৮\r\ni. মধ্যক ৮.৫\r\nii. প্রচুরক নেই', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'C', NULL, 1.0000, 'medium', 2),
(70, 3, 10, 37, 19, NULL, NULL, NULL, NULL, 'পাইচিত্রে পরিসংখ্যানিক তথ্য কত ডিগ্রি কোণের অংশ হিসেবে উপস্থাপিত হয়?', NULL, '৯০', '১৮০', '১২০', '৩৬০', 'D', NULL, 1.0000, 'medium', 1),
(71, 3, 11, 47, 19, NULL, NULL, NULL, NULL, 'উপাত্তে সবচেয়ে বেশি পরিমাণে থাকা সংখ্যাটিকে কী বলা হয়?', NULL, 'গড়', 'প্রচুরক', 'মধ্যক', 'গণসংখ্যা', 'B', NULL, 1.0000, 'medium', 1),
(72, 3, 12, 41, 19, NULL, NULL, NULL, 'সারণি তৈরির জন্য প্রয়োজন—\r\n$\\\\$i. উপাত্তের পরিসর\r\n$\\\\$ii. শ্রেণিব্যাপ্তি\r\n$\\\\$iii. শ্রেণিসংখ্যা', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(73, 3, 13, 46, 19, NULL, NULL, NULL, 'টেলিভিশন, পত্র-পত্রিকা থেকে প্রাপ্ত তথ্য—\r\ni. প্রাথমিক তথ্য\r\nii. মাধ্যমিক তথ্য\r\niii. কম নির্ভরযোগ্য', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'B', NULL, 1.0000, 'medium', 2),
(74, 3, 14, 19, 3, NULL, NULL, NULL, 'আসলাম সাহেব বেসিক ব্যাংকে বার্ষিক শতকরা ১০ টাকা মুনাফায় ৪০,০০০ টাকা ৩ বছরের জন্য রাখলেন।', '৩ বছর পর সরল মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য কত টাকা হবে?', NULL, '১২৪০ টাকা', '১৭৫১.৪৫ টাকা', '১৩৫০০ টাকা', '১৪৭৫১.৪৫ টাকা', 'B', NULL, 1.0000, 'medium', 2),
(75, 3, 15, 14, 3, NULL, NULL, NULL, NULL, '৪% হার মুনাফায় কোনো টাকায় ৩ বছরের মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য ৩.০৪ টাকা হলে মূলধন কত টাকা?', NULL, '৬২৫ টাকা', '৬২৬ টাকা', '৮২৫ টাকা', '৮২৬ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(76, 3, 16, 15, 2, NULL, NULL, NULL, NULL, 'বিক্রয় মূল্য ১৩২০ টাকা এবং ক্রয়মূল্য ১২০০ টাকা হলে, লাভ হচ্ছে-', NULL, '১.১%', '৬%', '১০%', '৬০%', 'C', NULL, 1.0000, 'medium', 1),
(77, 3, 17, 6, 2, NULL, NULL, NULL, NULL, 'টাকায় ৩টি দরে কলা কিনে টাকায় ২টি দরে বিক্রয় করলে শতকরা কত লাভ বা ক্ষতি হবে?', NULL, 'লাভ $৩৩\\frac{১}{৩}$%', 'ক্ষতি $৩৩\\frac{১}{৩}$%', 'লাভ ৫০%', 'ক্ষতি ৫০%', 'C', NULL, 1.0000, 'medium', 1),
(78, 3, 18, 20, 2, NULL, NULL, NULL, 'বার্ষিক ৬% সরল মুনাফায় ৫,০০০ টাকা ৩ বছরের জন্য বিনিয়োগ করা হলে-\r\n$\\\\$i. মুনাফা ৯০০ টাকা\r\n$\\\\$ii. মুনাফা-আসল ৫,৯০০ টাকা\r\n$\\\\$iii. মুনাফা আসলের $\\frac{৯}{৫০}$ অংশ', 'নির্দেশ কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(79, 3, 19, 5, 2, NULL, NULL, NULL, NULL, 'একটি পেন্সিল ১১ টাকায় বিক্রয় করলে ১০% লাভ হয়। পেন্সিলটির ক্রয়মূল্য কত টাকা?', NULL, '১', '১০', '১২', '২১', 'B', NULL, 1.0000, 'medium', 1),
(80, 3, 20, 17, 2, NULL, NULL, NULL, NULL, 'লাভ ও ক্ষতি কিসের উপর হিসাব করা হয়?', NULL, 'ক্রয়মূল্যের উপর', 'আয়ের উপর', 'বিক্রয়মূল্যের উপর', 'ব্যয়ের উপর', 'A', NULL, 1.0000, 'medium', 1),
(81, 4, 1, 40, 19, NULL, NULL, NULL, NULL, '৮, ১০, ১৭, ১৫, ১৪ সংখ্যাগুলোর গড় কত?', NULL, '১১.৪', '১২.৪', '১১.৮', '১২.৮', 'D', NULL, 1.0000, 'medium', 1),
(82, 4, 2, 39, 19, NULL, NULL, NULL, NULL, 'একটি উপাত্তের বিস্তার ৫৯ এবং শ্রেণিব্যাপ্তি ১০ হলে শ্রেণিসংখ্যা কত?', NULL, '৬', '৫', '৪', '৩', 'A', NULL, 1.0000, 'medium', 1),
(83, 4, 3, 44, 19, NULL, NULL, NULL, NULL, 'উপাত্তটির গড় কত?', 'exam-images/v4/2f7e4a51357008b22ebac1e5.png', '৫৮.৬৭', '৫৬.৩৩', '৬১.৬৭', '৬০.৬৭', 'B', NULL, 1.0000, 'medium', 1),
(84, 4, 4, 45, 19, NULL, NULL, NULL, NULL, 'সরাসরি উৎস হতে সংগৃহীত তথ্যকে কী বলে?', NULL, 'প্রাথমিক উপাত্ত', 'মাধ্যমিক উপাত্ত', 'বিন্যস্ত উপাত্ত', 'অবিন্যস্ত উপাত্ত', 'A', NULL, 1.0000, 'medium', 1),
(85, 4, 5, 43, 19, NULL, NULL, NULL, NULL, 'কোনটির জন্য অবিচ্ছিন্ন শ্রেণিব্যাপ্তির দরকার হয়?', NULL, 'পাইচিত্র', 'দন্ডচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'C', NULL, 1.0000, 'medium', 1),
(86, 4, 6, 38, 19, NULL, NULL, NULL, NULL, 'মোট উপাত্তের সংখ্যা ৩০১টি হলে মধ্যক কততম পদের মান হবে ?', NULL, '১৪০', '১৫১', '১৫০', '১৬০', 'B', NULL, 1.0000, 'medium', 1),
(87, 4, 7, 48, 19, NULL, NULL, NULL, NULL, '১৮০ জন শিক্ষার্থীর মধ্যে গণিত বিষয়ে পছন্দ করে এমন শিক্ষার্থীদের পাইচিত্রে কোণের পরিমাণ ৩০° হলে গণিত পছন্দের শিক্ষার্থী সংখ্যা কত?', NULL, '২৫', '২০', '১৫', '১০', 'C', NULL, 1.0000, 'medium', 1),
(88, 4, 8, 35, 19, NULL, NULL, NULL, NULL, 'বৃত্তলেখ বলা হয় কোনটিকে?', NULL, 'দন্ডচিত্র', 'পাইচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'B', NULL, 1.0000, 'medium', 1),
(89, 4, 9, 36, 19, NULL, NULL, NULL, '৫, ৭, ৮, ৯, ১১ সংখ্যাগুলোর—\r\ni. গড় ৮\r\ni. মধ্যক ৮.৫\r\nii. প্রচুরক নেই', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'C', NULL, 1.0000, 'medium', 2),
(90, 4, 10, 37, 19, NULL, NULL, NULL, NULL, 'পাইচিত্রে পরিসংখ্যানিক তথ্য কত ডিগ্রি কোণের অংশ হিসেবে উপস্থাপিত হয়?', NULL, '৯০', '১৮০', '১২০', '৩৬০', 'D', NULL, 1.0000, 'medium', 1),
(91, 4, 11, 47, 19, NULL, NULL, NULL, NULL, 'উপাত্তে সবচেয়ে বেশি পরিমাণে থাকা সংখ্যাটিকে কী বলা হয়?', NULL, 'গড়', 'প্রচুরক', 'মধ্যক', 'গণসংখ্যা', 'B', NULL, 1.0000, 'medium', 1),
(92, 4, 12, 41, 19, NULL, NULL, NULL, 'সারণি তৈরির জন্য প্রয়োজন—\r\n$\\\\$i. উপাত্তের পরিসর\r\n$\\\\$ii. শ্রেণিব্যাপ্তি\r\n$\\\\$iii. শ্রেণিসংখ্যা', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(93, 4, 13, 46, 19, NULL, NULL, NULL, 'টেলিভিশন, পত্র-পত্রিকা থেকে প্রাপ্ত তথ্য—\r\ni. প্রাথমিক তথ্য\r\nii. মাধ্যমিক তথ্য\r\niii. কম নির্ভরযোগ্য', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'B', NULL, 1.0000, 'medium', 2),
(94, 4, 14, 19, 3, NULL, NULL, NULL, 'আসলাম সাহেব বেসিক ব্যাংকে বার্ষিক শতকরা ১০ টাকা মুনাফায় ৪০,০০০ টাকা ৩ বছরের জন্য রাখলেন।', '৩ বছর পর সরল মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য কত টাকা হবে?', NULL, '১২৪০ টাকা', '১৭৫১.৪৫ টাকা', '১৩৫০০ টাকা', '১৪৭৫১.৪৫ টাকা', 'B', NULL, 1.0000, 'medium', 2),
(95, 4, 15, 14, 3, NULL, NULL, NULL, NULL, '৪% হার মুনাফায় কোনো টাকায় ৩ বছরের মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য ৩.০৪ টাকা হলে মূলধন কত টাকা?', NULL, '৬২৫ টাকা', '৬২৬ টাকা', '৮২৫ টাকা', '৮২৬ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(96, 4, 16, 15, 2, NULL, NULL, NULL, NULL, 'বিক্রয় মূল্য ১৩২০ টাকা এবং ক্রয়মূল্য ১২০০ টাকা হলে, লাভ হচ্ছে-', NULL, '১.১%', '৬%', '১০%', '৬০%', 'C', NULL, 1.0000, 'medium', 1),
(97, 4, 17, 6, 2, NULL, NULL, NULL, NULL, 'টাকায় ৩টি দরে কলা কিনে টাকায় ২টি দরে বিক্রয় করলে শতকরা কত লাভ বা ক্ষতি হবে?', NULL, 'লাভ $৩৩\\frac{১}{৩}$%', 'ক্ষতি $৩৩\\frac{১}{৩}$%', 'লাভ ৫০%', 'ক্ষতি ৫০%', 'C', NULL, 1.0000, 'medium', 1),
(98, 4, 18, 20, 2, NULL, NULL, NULL, 'বার্ষিক ৬% সরল মুনাফায় ৫,০০০ টাকা ৩ বছরের জন্য বিনিয়োগ করা হলে-\r\n$\\\\$i. মুনাফা ৯০০ টাকা\r\n$\\\\$ii. মুনাফা-আসল ৫,৯০০ টাকা\r\n$\\\\$iii. মুনাফা আসলের $\\frac{৯}{৫০}$ অংশ', 'নির্দেশ কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(99, 4, 19, 5, 2, NULL, NULL, NULL, NULL, 'একটি পেন্সিল ১১ টাকায় বিক্রয় করলে ১০% লাভ হয়। পেন্সিলটির ক্রয়মূল্য কত টাকা?', NULL, '১', '১০', '১২', '২১', 'B', NULL, 1.0000, 'medium', 1),
(100, 4, 20, 17, 2, NULL, NULL, NULL, NULL, 'লাভ ও ক্ষতি কিসের উপর হিসাব করা হয়?', NULL, 'ক্রয়মূল্যের উপর', 'আয়ের উপর', 'বিক্রয়মূল্যের উপর', 'ব্যয়ের উপর', 'A', NULL, 1.0000, 'medium', 1),
(101, 5, 1, 35, 19, NULL, NULL, NULL, NULL, 'বৃত্তলেখ বলা হয় কোনটিকে?', NULL, 'দন্ডচিত্র', 'পাইচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'B', NULL, 1.0000, 'medium', 1),
(102, 5, 2, 45, 19, NULL, NULL, NULL, NULL, 'সরাসরি উৎস হতে সংগৃহীত তথ্যকে কী বলে?', NULL, 'প্রাথমিক উপাত্ত', 'মাধ্যমিক উপাত্ত', 'বিন্যস্ত উপাত্ত', 'অবিন্যস্ত উপাত্ত', 'A', NULL, 1.0000, 'medium', 1),
(103, 5, 3, 9, 2, NULL, NULL, NULL, NULL, '৩৯ সংখ্যাটি নিচের কোন সংখ্যার ৬৫%?', NULL, '৫৫', '৬০', '৬৫', '১০০', 'B', NULL, 1.0000, 'medium', 1),
(104, 5, 4, 39, 19, NULL, NULL, NULL, NULL, 'একটি উপাত্তের বিস্তার ৫৯ এবং শ্রেণিব্যাপ্তি ১০ হলে শ্রেণিসংখ্যা কত?', NULL, '৬', '৫', '৪', '৩', 'A', NULL, 1.0000, 'medium', 1),
(105, 5, 5, 17, 2, NULL, NULL, NULL, NULL, 'লাভ ও ক্ষতি কিসের উপর হিসাব করা হয়?', NULL, 'ক্রয়মূল্যের উপর', 'আয়ের উপর', 'বিক্রয়মূল্যের উপর', 'ব্যয়ের উপর', 'A', NULL, 1.0000, 'medium', 1),
(106, 5, 6, 14, 3, NULL, NULL, NULL, NULL, '৪% হার মুনাফায় কোনো টাকায় ৩ বছরের মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য ৩.০৪ টাকা হলে মূলধন কত টাকা?', NULL, '৬২৫ টাকা', '৬২৬ টাকা', '৮২৫ টাকা', '৮২৬ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(107, 5, 7, 3, 2, NULL, NULL, NULL, NULL, '৭০০০ টাকার ১৫% কত?', NULL, '১০৫০ টাকা', '১০৫ টাকা', '১৫ টাকা', '১.৫০ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(108, 5, 8, 47, 19, NULL, NULL, NULL, NULL, 'উপাত্তে সবচেয়ে বেশি পরিমাণে থাকা সংখ্যাটিকে কী বলা হয়?', NULL, 'গড়', 'প্রচুরক', 'মধ্যক', 'গণসংখ্যা', 'B', NULL, 1.0000, 'medium', 1),
(109, 5, 9, 13, 2, NULL, NULL, NULL, NULL, 'শতকরা বার্ষিক ৭ টাকা মুনাফায় ৫০০০ টাকার কত বছরের মুনাফা ২১০০ টাকা হবে?', NULL, '৩', '৪', '৮', '৬', 'B', NULL, 1.0000, 'medium', 1),
(110, 5, 10, 43, 19, NULL, NULL, NULL, NULL, 'কোনটির জন্য অবিচ্ছিন্ন শ্রেণিব্যাপ্তির দরকার হয়?', NULL, 'পাইচিত্র', 'দন্ডচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'C', NULL, 1.0000, 'medium', 1),
(111, 5, 11, 38, 19, NULL, NULL, NULL, NULL, 'মোট উপাত্তের সংখ্যা ৩০১টি হলে মধ্যক কততম পদের মান হবে ?', NULL, '১৪০', '১৫১', '১৫০', '১৬০', 'B', NULL, 1.0000, 'medium', 1),
(112, 5, 12, 2, 2, NULL, NULL, NULL, NULL, 'বার্ষিক ১০% মুনাফায় ৭০০ টাকার ৪ বছরের সরল মুনাফা কত?', NULL, '৩৫০ টাকা', '২৮০ টাকা', '২১০ টাকা', '১৫০ টাকা', 'B', NULL, 1.0000, 'medium', 1),
(113, 5, 13, 36, 19, NULL, NULL, NULL, '৫, ৭, ৮, ৯, ১১ সংখ্যাগুলোর—\r\ni. গড় ৮\r\ni. মধ্যক ৮.৫\r\nii. প্রচুরক নেই', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'C', NULL, 1.0000, 'medium', 2),
(114, 5, 14, 48, 19, NULL, NULL, NULL, NULL, '১৮০ জন শিক্ষার্থীর মধ্যে গণিত বিষয়ে পছন্দ করে এমন শিক্ষার্থীদের পাইচিত্রে কোণের পরিমাণ ৩০° হলে গণিত পছন্দের শিক্ষার্থী সংখ্যা কত?', NULL, '২৫', '২০', '১৫', '১০', 'C', NULL, 1.0000, 'medium', 1),
(115, 5, 15, 23, 4, NULL, NULL, NULL, NULL, 'একটি আয়তক্ষেত্রের দৈর্ঘ্য ৫ মি. প্রস্থ ২ মি. হলে এর পরিসীমা কত মিটার?', NULL, '১৪', '৭', '২০', '১০', 'A', NULL, 1.0000, 'medium', 1),
(116, 5, 16, 25, 4, NULL, NULL, NULL, NULL, 'বায়ু পানির তুলনায় কত গুণ ভারী?', NULL, '০.০০১২৯', '০.০১২৯', '০.০১২৮', '০.১২৯', 'A', NULL, 1.0000, 'easy', 1),
(117, 5, 17, 1, 2, NULL, NULL, NULL, NULL, '১২% হার সরল মুনাফায় ১০,০০০ টাকার কত বছরের মুনাফা ৪৮০০ টাকা?', NULL, '২', '৪', '৮', '৮', 'B', NULL, 1.0000, 'medium', 1),
(118, 5, 18, 31, 4, NULL, NULL, NULL, NULL, 'এক কিলোমিটার = কত মাইল?', NULL, '১.৬১', '১.৬০৯', '০.৬২১', '০.৬১', 'C', NULL, 1.0000, 'medium', 1),
(119, 5, 19, 24, 4, NULL, NULL, NULL, NULL, '১ হেক্টর = কত একর?', NULL, '২৪৭', '২.৪৭', '২৪.৭', '১০০', 'B', NULL, 1.0000, 'medium', 1),
(120, 5, 20, 4, 2, NULL, NULL, NULL, NULL, 'বার্ষিক ১২% মুনাফায় ৬০০০ টাকার মুনাফা ১০০০ টাকা হবে কত বছরে?', NULL, '$৩\\frac{১}{৪}$', '$১\\frac{৭}{১৮}$', '$২\\frac{১}{৪}$', '$২\\frac{১}{৫}$', 'B', NULL, 1.0000, 'medium', 1),
(121, 5, 21, 37, 19, NULL, NULL, NULL, NULL, 'পাইচিত্রে পরিসংখ্যানিক তথ্য কত ডিগ্রি কোণের অংশ হিসেবে উপস্থাপিত হয়?', NULL, '৯০', '১৮০', '১২০', '৩৬০', 'D', NULL, 1.0000, 'medium', 1),
(122, 5, 22, 40, 19, NULL, NULL, NULL, NULL, '৮, ১০, ১৭, ১৫, ১৪ সংখ্যাগুলোর গড় কত?', NULL, '১১.৪', '১২.৪', '১১.৮', '১২.৮', 'D', NULL, 1.0000, 'medium', 1),
(123, 5, 23, 7, 2, NULL, NULL, NULL, NULL, 'কোন দ্রব্য টাকায় ৫টি দরে ক্রয় করে ৪টি দরে বিক্রয় করলে শতকরা কত লাভ হবে?', NULL, '২৫%', '২০%', '৩০%', '১৫%', 'A', NULL, 1.0000, 'medium', 1),
(124, 5, 24, 20, 2, NULL, NULL, NULL, 'বার্ষিক ৬% সরল মুনাফায় ৫,০০০ টাকা ৩ বছরের জন্য বিনিয়োগ করা হলে-\r\n$\\\\$i. মুনাফা ৯০০ টাকা\r\n$\\\\$ii. মুনাফা-আসল ৫,৯০০ টাকা\r\n$\\\\$iii. মুনাফা আসলের $\\frac{৯}{৫০}$ অংশ', 'নির্দেশ কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(125, 5, 25, 27, 4, NULL, NULL, NULL, 'একটি চৌবাচ্চায় ৭৫০০ লিটার পানি ধরে এবং চৌবাচ্চার দৈর্ঘ্য ২.৫ মিটার ও প্রস্থ ২ মিটার হলে-\n$\\\\$i. উচ্চতা ১.৫ মিটার\n$\\\\$ii. তলার ক্ষেত্রফল ৫ বর্গমিটার\n$\\\\$iii. চৌবাচ্চার আয়তন ৭.৫ ঘনমিটার', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(126, 5, 26, 28, 4, NULL, NULL, NULL, NULL, 'কত তাপমাত্রায় ১ ঘন সে.মি. বিশুদ্ধ পানির ওজন ১ গ্রাম?', NULL, '3°C', '4°C', '4°F', '0°F', 'B', NULL, 1.0000, 'medium', 1),
(127, 5, 27, 19, 3, NULL, NULL, NULL, 'আসলাম সাহেব বেসিক ব্যাংকে বার্ষিক শতকরা ১০ টাকা মুনাফায় ৪০,০০০ টাকা ৩ বছরের জন্য রাখলেন।', '৩ বছর পর সরল মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য কত টাকা হবে?', NULL, '১২৪০ টাকা', '১৭৫১.৪৫ টাকা', '১৩৫০০ টাকা', '১৪৭৫১.৪৫ টাকা', 'B', NULL, 1.0000, 'medium', 2),
(128, 5, 28, 26, 4, NULL, NULL, NULL, NULL, 'বাংলাদেশে কত সালে মেট্রিক পদ্ধতি চালু হয়?', NULL, '১৯৮০', '১৯৮১', '১৯৮২', '১৯৮৩', 'C', NULL, 1.0000, 'medium', 1),
(129, 5, 29, 44, 19, NULL, NULL, NULL, NULL, 'উপাত্তটির গড় কত?', 'exam-images/v5/f4ec931d2b005fc66f17ff21.png', '৫৮.৬৭', '৫৬.৩৩', '৬১.৬৭', '৬০.৬৭', 'B', NULL, 1.0000, 'medium', 1),
(130, 5, 30, 42, 19, NULL, NULL, NULL, NULL, '৮, ৭, ৬, ৬, ৪, ৫, ৩, ৯, ৬, ৯ সংখ্যাগুলোর প্রচুরক কত?', NULL, '৬', '৭', '৮', '৯', 'A', NULL, 1.0000, 'easy', 1),
(131, 6, 1, 68, 32, NULL, NULL, NULL, NULL, '$\\sqrt{x^{-1}y} \\sqrt{y^{-1}z} \\sqrt{z^{-1}x}$ এর মান কত?', NULL, '1', '0', '-1', '2', 'A', NULL, 1.0000, 'medium', 1),
(132, 6, 2, 65, 32, NULL, NULL, NULL, NULL, '$9^{n+1} = 243$ হলে, $n=?$', NULL, '$\\frac{5}{2}$', '$\\frac{3}{2}$', '$\\frac{2}{3}$', '$\\frac{5}{9}$', 'B', NULL, 1.0000, 'medium', 1),
(133, 6, 3, 69, 32, NULL, NULL, NULL, '$\r\ni.\\:log_9 3 = \\frac{1}{2}\\\\\r\nii.\\:4^{2x+1} = 2\\:হলে, x = -\\frac{1}{4}\\\\\r\niii.\\:(3^{-1}+6^{-1})\\:এর \\:মান \\frac{1}{2}\r\n$', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'ii ও iii', 'i ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(134, 6, 4, 62, 32, NULL, NULL, NULL, NULL, '$\\frac{4^n-1}{2^n+1}$ এর মান নিচের কোনটি?', NULL, '$2^n+1$', '$2^n-1$', '$2^{n+1}$', '$2^{n-1}$', 'B', NULL, 1.0000, 'medium', 1),
(135, 6, 5, 63, 32, NULL, NULL, NULL, NULL, 'কোন শর্তে $x^0 = 1$ ?', NULL, '$x\\neq 0$', '$x=0$', '$x>0$', '$x<0$', 'A', NULL, 1.0000, 'medium', 1),
(136, 6, 6, 87, 34, NULL, NULL, NULL, NULL, '0.0000625 এর  বৈজ্ঞানিক রুপ নিচের কোনটি?', NULL, '$6.25\\times 10^5$', '$6.25\\times 10^4$', '$6.25\\times 10^{-4}$', '$6.25\\times 10^{-5}$', 'D', NULL, 1.0000, 'medium', 1),
(137, 6, 7, 83, 33, NULL, NULL, NULL, NULL, '$log625-2log5 =$ কত?', NULL, '$log\\:600$', '$log\\:125$', '$log\\:25$', '$log\\:5$', 'C', NULL, 1.0000, 'medium', 1),
(138, 6, 8, 80, 33, NULL, NULL, NULL, NULL, '$log_x 16 = 2$ হলে, x এর মান কত?', NULL, '-4', '4', '$\\pm 4$', '16', 'B', NULL, 1.0000, 'easy', 1),
(139, 6, 9, 78, 33, NULL, NULL, NULL, NULL, '$2\\sqrt{2}$ এর 2  ভিত্তিক লগ কত?', NULL, '$\\frac{3}{2}$', '$\\frac{2}{3}$', '$\\frac{3}{4}$', '$\\frac{4}{3}$', 'A', NULL, 1.0000, 'medium', 1),
(140, 6, 10, 81, 33, NULL, NULL, NULL, NULL, '$log_x 400 = 4$ হয়, তবে ভিত্তি $x$ নিচের কোনটি', NULL, '$2\\sqrt{5}$', '$3\\sqrt{5}$', '$-2\\sqrt{5}$', '$\\pm 2\\sqrt{5}$', 'A', NULL, 1.0000, 'medium', 1),
(141, 7, 1, 19, 3, NULL, NULL, NULL, 'আসলাম সাহেব বেসিক ব্যাংকে বার্ষিক শতকরা ১০ টাকা মুনাফায় ৪০,০০০ টাকা ৩ বছরের জন্য রাখলেন।', '৩ বছর পর সরল মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য কত টাকা হবে?', NULL, '১২৪০ টাকা', '১৭৫১.৪৫ টাকা', '১৩৫০০ টাকা', '১৪৭৫১.৪৫ টাকা', 'B', NULL, 1.0000, 'medium', 2),
(142, 7, 2, 6, 2, NULL, NULL, NULL, NULL, 'টাকায় ৩টি দরে কলা কিনে টাকায় ২টি দরে বিক্রয় করলে শতকরা কত লাভ বা ক্ষতি হবে?', NULL, 'লাভ $৩৩\\frac{১}{৩}$%', 'ক্ষতি $৩৩\\frac{১}{৩}$%', 'লাভ ৫০%', 'ক্ষতি ৫০%', 'C', NULL, 1.0000, 'medium', 1),
(143, 7, 3, 4, 2, NULL, NULL, NULL, NULL, 'বার্ষিক ১২% মুনাফায় ৬০০০ টাকার মুনাফা ১০০০ টাকা হবে কত বছরে?', NULL, '$৩\\frac{১}{৪}$', '$১\\frac{৭}{১৮}$', '$২\\frac{১}{৪}$', '$২\\frac{১}{৫}$', 'B', NULL, 1.0000, 'medium', 1),
(144, 7, 4, 18, 2, NULL, NULL, NULL, NULL, '১০% চক্রবৃদ্ধি মুনাফায় ২০০০ টাকায় ২ বছরের সবৃদ্ধিমূল কত টাকা?', NULL, '২০২০ টাকা', '২৪০০ টাকা', '২২০০ টাকা', '২৪২০ টাকা', 'D', NULL, 1.0000, 'medium', 1),
(145, 7, 5, 37, 19, NULL, NULL, NULL, NULL, 'পাইচিত্রে পরিসংখ্যানিক তথ্য কত ডিগ্রি কোণের অংশ হিসেবে উপস্থাপিত হয়?', NULL, '৯০', '১৮০', '১২০', '৩৬০', 'D', NULL, 1.0000, 'medium', 1),
(146, 7, 6, 5, 2, NULL, NULL, NULL, NULL, 'একটি পেন্সিল ১১ টাকায় বিক্রয় করলে ১০% লাভ হয়। পেন্সিলটির ক্রয়মূল্য কত টাকা?', NULL, '১', '১০', '১২', '২১', 'B', NULL, 1.0000, 'medium', 1),
(147, 7, 7, 23, 4, NULL, NULL, NULL, NULL, 'একটি আয়তক্ষেত্রের দৈর্ঘ্য ৫ মি. প্রস্থ ২ মি. হলে এর পরিসীমা কত মিটার?', NULL, '১৪', '৭', '২০', '১০', 'A', NULL, 1.0000, 'medium', 1),
(148, 7, 8, 22, 4, NULL, NULL, NULL, NULL, 'একটি চৌবাচ্চার দৈর্ঘ্য ৪ মিটার, প্রস্থ ৩ মিটার এবং উচ্চতা ২ মিটার। চৌবাচ্চাটিতে কত লিটার পানি ধরে?', NULL, '৯০০০', '১৮০০০', '২০০০০', '২৪০০০', 'D', NULL, 1.0000, 'medium', 1),
(149, 7, 9, 38, 19, NULL, NULL, NULL, NULL, 'মোট উপাত্তের সংখ্যা ৩০১টি হলে মধ্যক কততম পদের মান হবে ?', NULL, '১৪০', '১৫১', '১৫০', '১৬০', 'B', NULL, 1.0000, 'medium', 1),
(150, 7, 10, 14, 3, NULL, NULL, NULL, NULL, '৪% হার মুনাফায় কোনো টাকায় ৩ বছরের মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য ৩.০৪ টাকা হলে মূলধন কত টাকা?', NULL, '৬২৫ টাকা', '৬২৬ টাকা', '৮২৫ টাকা', '৮২৬ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(151, 8, 1, 133, 47, NULL, NULL, NULL, NULL, '$sin\\theta = \\frac{y}{x}$ হলে, $cos\\theta$ =কত?', NULL, '$\\frac{\\sqrt{x^2-y^2}}{x}$', '$\\frac{x}{\\sqrt{x^2-y^2}}$', '$\\frac{y}{\\sqrt{x^2-y^2}}$', '$\\frac{\\sqrt{x^2-y^2}}{y}$', 'A', NULL, 1.0000, 'medium', 1),
(152, 8, 2, 122, 47, NULL, NULL, NULL, NULL, '$sin\\theta \\sqrt{1+tan^2\\theta}$ = কত?', NULL, '$tan\\theta$', '$sin\\theta$', '$cos\\theta$', '$sec\\theta$', 'A', NULL, 1.0000, 'medium', 1),
(153, 8, 3, 110, 47, NULL, NULL, NULL, NULL, '$\\frac{1-tan^260^\\circ}{1+sin^260^\\circ}+2sin^260^\\circ$ এর মান কত?', NULL, '-1', '$\\frac{5}{14}$', '$\\frac{1}{2}$', '1', 'B', NULL, 1.0000, 'medium', 1),
(154, 8, 4, 103, 47, NULL, NULL, NULL, NULL, '$cos 2A = 0$ হলে, $tan2A$ এর মান কত?', NULL, '0', '1', '$\\sqrt{3}$', 'অসজ্ঞায়িত', 'D', '$cos2A = 0\\\\tan2A =\\frac{sin2A}{cos2A} =\\frac{sin2A}{0} = \\infty (অসজ্ঞায়িত)$', 1.0000, 'medium', 1),
(155, 8, 5, 138, 47, NULL, NULL, NULL, NULL, '$cosecA-cotA = \\frac{1}{x}$ হলে, $cosecA+cotA =$ কত?', NULL, '$-\\frac{1}{x}$', '$\\frac{1}{x}$', '$x$', '$\\frac{x^2+1}{x}$', 'C', NULL, 1.0000, 'medium', 1),
(156, 8, 6, 117, 47, NULL, NULL, NULL, NULL, '$sec^239^\\circ - tan^239^\\circ =$ কত?', NULL, '0', '1', '-1', '2', 'B', NULL, 1.0000, 'medium', 1),
(157, 8, 7, 135, 47, NULL, NULL, NULL, NULL, 'যদি $sec\\theta + tan\\theta = \\frac{5}{2}$ হয়, তবে $sec\\theta -tan\\theta$ এর মান কত?', NULL, '$\\frac{5}{2}$', '$\\frac{3}{5}$', '$\\frac{5}{3}$', '$\\frac{2}{5}$', 'D', NULL, 1.0000, 'medium', 1),
(158, 8, 8, 125, 47, NULL, NULL, NULL, NULL, '$tanA \\sqrt{1-sin^2A}$ = কত?', NULL, '$cosA.sinA$', '$cosA$', '$sinA$', '$cosecA$', 'C', NULL, 1.0000, 'medium', 1),
(159, 8, 9, 128, 47, NULL, NULL, NULL, NULL, '$cos\\theta = \\frac{1}{2}$ হলে, $tan\\theta$ এর মান কত?', NULL, '$\\sqrt{3}$', '$\\frac{\\sqrt{3}}{2}$', '1', '$\\frac{1}{\\sqrt{3}}$', 'A', NULL, 1.0000, 'medium', 1),
(160, 8, 10, 129, 47, NULL, NULL, NULL, NULL, '$xsin\\theta = y$ হলে, $cot\\theta$ এর মান কোনটি?', NULL, '$\\frac{\\sqrt{x^2-y^2}}{x}$', '$\\frac{\\sqrt{x^2-y^2}}{y}$', '$\\frac{x}{\\sqrt{x^2-y^2}}$', '$\\frac{y}{\\sqrt{x^2-y^2}}$', 'B', NULL, 1.0000, 'medium', 1),
(161, 9, 1, 26, 4, NULL, NULL, NULL, NULL, 'বাংলাদেশে কত সালে মেট্রিক পদ্ধতি চালু হয়?', NULL, '১৯৮০', '১৯৮১', '১৯৮২', '১৯৮৩', 'C', NULL, 1.0000, 'medium', 1),
(162, 9, 2, 6, 2, NULL, NULL, NULL, NULL, 'টাকায় ৩টি দরে কলা কিনে টাকায় ২টি দরে বিক্রয় করলে শতকরা কত লাভ বা ক্ষতি হবে?', NULL, 'লাভ $৩৩\\frac{১}{৩}$%', 'ক্ষতি $৩৩\\frac{১}{৩}$%', 'লাভ ৫০%', 'ক্ষতি ৫০%', 'C', NULL, 1.0000, 'medium', 1),
(163, 9, 3, 24, 4, NULL, NULL, NULL, NULL, '১ হেক্টর = কত একর?', NULL, '২৪৭', '২.৪৭', '২৪.৭', '১০০', 'B', NULL, 1.0000, 'medium', 1),
(164, 9, 4, 3, 2, NULL, NULL, NULL, NULL, '৭০০০ টাকার ১৫% কত?', NULL, '১০৫০ টাকা', '১০৫ টাকা', '১৫ টাকা', '১.৫০ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(165, 9, 5, 4, 2, NULL, NULL, NULL, NULL, 'বার্ষিক ১২% মুনাফায় ৬০০০ টাকার মুনাফা ১০০০ টাকা হবে কত বছরে?', NULL, '$৩\\frac{১}{৪}$', '$১\\frac{৭}{১৮}$', '$২\\frac{১}{৪}$', '$২\\frac{১}{৫}$', 'B', NULL, 1.0000, 'medium', 1),
(166, 9, 6, 21, 4, NULL, NULL, NULL, NULL, '৮০০০ লিটার বিশুদ্ধ পানির ওজন কত?', NULL, '১ কেজি', '৮ কেজি', '৮০০০ কেজি', '৮০০০ গ্রাম', 'C', NULL, 1.0000, 'medium', 1),
(167, 9, 7, 8, 2, NULL, NULL, NULL, NULL, 'শতকরা বার্ষিক মুনাফার হার ১৫% থেকে হ্রাস পেয়ে ১২% হলে, ১২০০ টাকায় এক বছরে মুনাফা কত টাকা হ্রাস পাবে?', NULL, '৩৬ টাকা', '৬০ টাকা', '৭২ টাকা', '৮০ টাকা', 'A', NULL, 1.0000, 'medium', 1),
(168, 9, 8, 19, 3, NULL, NULL, NULL, 'আসলাম সাহেব বেসিক ব্যাংকে বার্ষিক শতকরা ১০ টাকা মুনাফায় ৪০,০০০ টাকা ৩ বছরের জন্য রাখলেন।', '৩ বছর পর সরল মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য কত টাকা হবে?', NULL, '১২৪০ টাকা', '১৭৫১.৪৫ টাকা', '১৩৫০০ টাকা', '১৪৭৫১.৪৫ টাকা', 'B', NULL, 1.0000, 'medium', 2),
(169, 9, 9, 27, 4, NULL, NULL, NULL, 'একটি চৌবাচ্চায় ৭৫০০ লিটার পানি ধরে এবং চৌবাচ্চার দৈর্ঘ্য ২.৫ মিটার ও প্রস্থ ২ মিটার হলে-\n$\\\\$i. উচ্চতা ১.৫ মিটার\n$\\\\$ii. তলার ক্ষেত্রফল ৫ বর্গমিটার\n$\\\\$iii. চৌবাচ্চার আয়তন ৭.৫ ঘনমিটার', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(170, 9, 10, 39, 19, NULL, NULL, NULL, NULL, 'একটি উপাত্তের বিস্তার ৫৯ এবং শ্রেণিব্যাপ্তি ১০ হলে শ্রেণিসংখ্যা কত?', NULL, '৬', '৫', '৪', '৩', 'A', NULL, 1.0000, 'medium', 1),
(171, 10, 1, 117, 47, NULL, NULL, NULL, NULL, '$sec^239^\\circ - tan^239^\\circ =$ কত?', NULL, '0', '1', '-1', '2', 'B', NULL, 1.0000, 'medium', 1),
(172, 10, 2, 140, 47, NULL, NULL, NULL, '$cot\\theta = \\sqrt{3}$ হলে-\r\ni.$tan\\theta = \\frac{1}{\\sqrt{3}}$\r\nii.$sec\\theta = 2tan \\theta$\r\niii.$4sin\\theta = \\frac{1}{cos2\\theta}$', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(173, 10, 3, 134, 47, NULL, NULL, NULL, NULL, '$4sinA=3$ হলে, $tanA$ এর মান কোনটি?', NULL, '$\\frac{\\sqrt{7}}{3}$', '$\\frac{3}{\\sqrt{7}}$', '$\\frac{4}{\\sqrt{3}}$', '$\\frac{\\sqrt{3}}{4}$', 'B', NULL, 1.0000, 'medium', 1),
(174, 10, 4, 116, 47, NULL, NULL, NULL, NULL, '$\\triangle ABC$ এর $\\angle B = 90^\\circ$ $AB=3$ সে.মি., $BC = 4$ সে.মি. হলে, $sin C$ এর মান কত?', NULL, '$\\frac{5}{3}$', '$\\frac{4}{5}$', '$\\frac{3}{4}$', '$\\frac{3}{5}$', 'D', NULL, 1.0000, 'medium', 1),
(175, 10, 5, 128, 47, NULL, NULL, NULL, NULL, '$cos\\theta = \\frac{1}{2}$ হলে, $tan\\theta$ এর মান কত?', NULL, '$\\sqrt{3}$', '$\\frac{\\sqrt{3}}{2}$', '1', '$\\frac{1}{\\sqrt{3}}$', 'A', NULL, 1.0000, 'medium', 1),
(176, 10, 6, 102, 47, NULL, NULL, NULL, NULL, 'নিচের কোনটি BO এর উপর লম্ব?', 'exam-images/v10/cfbdcd259450c6f1cf8ed1b4.png', 'AO', 'BO', 'AB', 'AO+BO', 'A', NULL, 1.0000, 'easy', 1),
(177, 10, 7, 126, 47, NULL, NULL, NULL, NULL, '$\\frac{1+tan^2\\theta}{1-sin^2\\theta}$', NULL, '$sin^4\\theta$', '$cos^4\\theta$', '$tan^4\\theta$', '$sec^4\\theta$', 'A', NULL, 1.0000, 'medium', 1),
(178, 10, 8, 115, 47, NULL, NULL, NULL, NULL, '$tanA\\sqrt{1-sin^2A }= ?$', NULL, '$tanA$', '$cotA$', '$secA$', '$sinA$', 'A', NULL, 1.0000, 'easy', 1),
(179, 10, 9, 101, 47, NULL, NULL, NULL, NULL, 'চিত্রের আলোকে $sin A - cos C$ এর মান কত?', 'exam-images/v10/c89389956884d4a2eb6c6351.png', '0', '$\\frac{7}{5}$', '$\\frac{1}{5}$', '$\\frac{4}{5}$', 'A', NULL, 1.0000, 'medium', 1),
(180, 10, 10, 111, 47, NULL, NULL, NULL, NULL, '$sin(A-B) = \\frac{1}{2}$ এবং $B=30^\\circ$ হলে, A এর মান কত?', NULL, '$0^\\circ$', '$30^\\circ$', '$45^\\circ$', '$60^\\circ$', 'D', NULL, 1.0000, 'medium', 1),
(181, 10, 11, 132, 47, NULL, NULL, NULL, NULL, 'যদি $\\frac{secx+tanx}{secx-tanx} =3$ হয়, তবে $sinx$ এর মান কত?', NULL, '$-\\frac{1}{2}$', '$\\frac{1}{2}$', '1', '2', 'B', 'Hint: যোজন-বিয়োজন', 1.0000, 'hard', 1),
(182, 10, 12, 104, 47, NULL, NULL, NULL, NULL, 'যদি $tanA = \\frac{4}{3}$ হয়, তাহলে $\\sqrt{\\frac{1-sin^2A}{sin^2A}} =$ কত?', NULL, '$\\frac{3}{4}$', '$\\frac{4}{5}$', '$\\frac{5}{4}$', '$\\frac{5}{3}$', 'A', NULL, 1.0000, 'medium', 1),
(183, 10, 13, 100, 47, NULL, NULL, NULL, NULL, 'উপরের চিত্রে, $tan\\theta .cot\\theta$ এর মান কত?', 'exam-images/v10/a483392a8fdfb33925cf9b65.png', '8', '$2\\sqrt{2}$', '1', '$\\frac{1}{2\\sqrt{2}}$', 'C', '$\\therefore tan\\theta = \\frac{লম্ব}{ভূমি} = \\frac{AB}{BC} = \\frac{2\\sqrt{2}}{2} = \\sqrt{2} \\\\ tan\\theta = cot\\theta =\\frac{1}{tan\\theta} = \\frac{1}{2\\sqrt{2}}\\\\\r\n\\therefore tan\\theta .cot\\theta = \\sqrt{2} .\\frac{1}{\\sqrt{2}} = 1\r\n$', 1.0000, 'medium', 1),
(184, 10, 14, 110, 47, NULL, NULL, NULL, NULL, '$\\frac{1-tan^260^\\circ}{1+sin^260^\\circ}+2sin^260^\\circ$ এর মান কত?', NULL, '-1', '$\\frac{5}{14}$', '$\\frac{1}{2}$', '1', 'B', NULL, 1.0000, 'medium', 1),
(185, 10, 15, 112, 47, NULL, NULL, NULL, NULL, '$tan\\theta =\\frac{3}{4}$ হলে, $sec^2\\theta =$ কত?', NULL, '$\\frac{9}{16}$', '$\\frac{16}{25}$', '$\\frac{25}{16}$', '$\\frac{9}{25}$', 'C', NULL, 1.0000, 'medium', 1),
(186, 10, 16, 139, 47, NULL, NULL, NULL, NULL, '$sec^2\\theta - tan^2\\theta + \\frac{1}{2}$ এর মান কত?', NULL, '$-\\frac{3}{2}$', '$-\\frac{1}{2}$', '$\\frac{1}{2}$', '$\\frac{3}{2}$', 'D', NULL, 1.0000, 'medium', 1),
(187, 10, 17, 133, 47, NULL, NULL, NULL, NULL, '$sin\\theta = \\frac{y}{x}$ হলে, $cos\\theta$ =কত?', NULL, '$\\frac{\\sqrt{x^2-y^2}}{x}$', '$\\frac{x}{\\sqrt{x^2-y^2}}$', '$\\frac{y}{\\sqrt{x^2-y^2}}$', '$\\frac{\\sqrt{x^2-y^2}}{y}$', 'A', NULL, 1.0000, 'medium', 1),
(188, 10, 18, 109, 47, NULL, NULL, NULL, NULL, '$\\sqrt{\\frac{1}{sec^2A-1}}=$কত?', NULL, 'cotA', 'tanA', 'cosA', 'sinA', 'A', NULL, 1.0000, 'medium', 1),
(189, 10, 19, 131, 47, NULL, NULL, NULL, NULL, '$sin\\theta + cos\\theta = 1$ হলে, $3sin\\theta . cos\\theta$ = কত?', NULL, '0', '$\\frac{1}{3}$', '$\\frac{1}{2}$', '1', 'A', NULL, 1.0000, 'medium', 1),
(190, 10, 20, 121, 47, NULL, NULL, NULL, NULL, '$\\frac{1}{sin\\theta} \\sqrt{cosec^2\\theta -cot^2\\theta}$ = কত?', NULL, '$sin\\theta$', '$cot\\theta$', '$cosec\\theta$', '$sin\\theta$', 'C', NULL, 1.0000, 'medium', 1),
(191, 11, 1, 103, 47, NULL, NULL, NULL, NULL, '$cos 2A = 0$ হলে, $tan2A$ এর মান কত?', NULL, '0', '1', '$\\sqrt{3}$', 'অসজ্ঞায়িত', 'D', '$cos2A = 0\\\\tan2A =\\frac{sin2A}{cos2A} =\\frac{sin2A}{0} = \\infty (অসজ্ঞায়িত)$', 1.0000, 'medium', 1),
(192, 11, 2, 109, 47, NULL, NULL, NULL, NULL, '$\\sqrt{\\frac{1}{sec^2A-1}}=$কত?', NULL, 'cotA', 'tanA', 'cosA', 'sinA', 'A', NULL, 1.0000, 'medium', 1),
(193, 11, 3, 127, 47, NULL, NULL, NULL, NULL, '$sin\\theta=\\frac{1}{2}$ হলে, $cos^2\\theta = ?$', NULL, '$\\frac{2}{\\sqrt{3}}$', '$\\frac{\\sqrt{3}}{2}$', '$\\frac{3}{4}$', '$\\frac{1}{4}$', 'C', NULL, 1.0000, 'medium', 1),
(194, 11, 4, 122, 47, NULL, NULL, NULL, NULL, '$sin\\theta \\sqrt{1+tan^2\\theta}$ = কত?', NULL, '$tan\\theta$', '$sin\\theta$', '$cos\\theta$', '$sec\\theta$', 'A', NULL, 1.0000, 'medium', 1),
(195, 11, 5, 70, 32, NULL, NULL, NULL, '$\r\nসূচকের\\:ক্ষেত্রে -\\\\\r\ni.\\: (ab)^m = (a^m.b^m)\\\\\r\nii.\\: a^0 = 1, (a \\neq 0)\\\\\r\niii.\\: \\frac{a^m}{a^n} = a^m + a^n\r\n$', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'ii ও iii', 'i ও iii', 'i, ii ও iii', 'A', NULL, 1.0000, 'medium', 2),
(196, 11, 6, 93, 34, NULL, NULL, NULL, NULL, '0.0305 এর সাধারন লগের পূর্ণক কত?', NULL, '3', '1', '$\\overline{2}$', '$\\overline{3}$', 'C', NULL, 1.0000, 'medium', 1),
(197, 11, 7, 84, 33, NULL, NULL, NULL, NULL, '$p = 25q$ হলে, $log_5 p - log_5 q$ এর মান কত?', NULL, '1', '2', '5', '25', 'B', NULL, 1.0000, 'medium', 1),
(198, 11, 8, 81, 33, NULL, NULL, NULL, NULL, '$log_x 400 = 4$ হয়, তবে ভিত্তি $x$ নিচের কোনটি', NULL, '$2\\sqrt{5}$', '$3\\sqrt{5}$', '$-2\\sqrt{5}$', '$\\pm 2\\sqrt{5}$', 'A', NULL, 1.0000, 'medium', 1),
(199, 11, 9, 126, 47, NULL, NULL, NULL, NULL, '$\\frac{1+tan^2\\theta}{1-sin^2\\theta}$', NULL, '$sin^4\\theta$', '$cos^4\\theta$', '$tan^4\\theta$', '$sec^4\\theta$', 'A', NULL, 1.0000, 'medium', 1),
(200, 11, 10, 128, 47, NULL, NULL, NULL, NULL, '$cos\\theta = \\frac{1}{2}$ হলে, $tan\\theta$ এর মান কত?', NULL, '$\\sqrt{3}$', '$\\frac{\\sqrt{3}}{2}$', '1', '$\\frac{1}{\\sqrt{3}}$', 'A', NULL, 1.0000, 'medium', 1),
(201, 11, 11, 94, 34, NULL, NULL, NULL, '125 এর\r\n$i.$ সাধারন লগের পূর্ণক 2\r\n$ii.$ সাধারন লগের অংশক 0.09691\r\n$iii.$ 5 ভিত্তিক লগ 3', 'নিচের কোনটি সঠিক?', NULL, 'i ও ii', 'ii ও iii', 'i ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(202, 11, 12, 131, 47, NULL, NULL, NULL, NULL, '$sin\\theta + cos\\theta = 1$ হলে, $3sin\\theta . cos\\theta$ = কত?', NULL, '0', '$\\frac{1}{3}$', '$\\frac{1}{2}$', '1', 'A', NULL, 1.0000, 'medium', 1),
(203, 11, 13, 133, 47, NULL, NULL, NULL, NULL, '$sin\\theta = \\frac{y}{x}$ হলে, $cos\\theta$ =কত?', NULL, '$\\frac{\\sqrt{x^2-y^2}}{x}$', '$\\frac{x}{\\sqrt{x^2-y^2}}$', '$\\frac{y}{\\sqrt{x^2-y^2}}$', '$\\frac{\\sqrt{x^2-y^2}}{y}$', 'A', NULL, 1.0000, 'medium', 1),
(204, 11, 14, 66, 32, NULL, NULL, NULL, NULL, '$(\\sqrt[3]{7})^{2x-1}=(\\sqrt{7})^{x+1}$ হলে, $x$ এর মান কত?', NULL, '$\\frac{1}{7}$', '$\\frac{5}{7}$', '1', '5', 'D', NULL, 1.0000, 'hard', 1),
(205, 11, 15, 106, 47, NULL, NULL, NULL, NULL, '$0^\\circ \\leq \\theta \\leq 90^\\circ$ এর জন্য $sin\\theta$ এর সর্বনিম্ন মান কত?', NULL, '-1', '0', '1', '$\\infty$', 'B', NULL, 1.0000, 'medium', 1),
(206, 11, 16, 141, 47, NULL, NULL, NULL, 'চিত্রে-\r\ni.$\\theta = 30^\\circ$\r\nii.$cos\\theta = \\frac{\\sqrt{3}}{2}$\r\niii.$1+tan^2\\theta =\\frac{4}{3}$', 'নিচের কোনটি সঠিক?', 'exam-images/v11/4639f6097a5f4ce7c9cf18fc.png', 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, 1.0000, 'medium', 2),
(207, 11, 17, 132, 47, NULL, NULL, NULL, NULL, 'যদি $\\frac{secx+tanx}{secx-tanx} =3$ হয়, তবে $sinx$ এর মান কত?', NULL, '$-\\frac{1}{2}$', '$\\frac{1}{2}$', '1', '2', 'B', 'Hint: যোজন-বিয়োজন', 1.0000, 'hard', 1),
(208, 11, 18, 105, 47, NULL, NULL, NULL, NULL, '$sin\\theta =\\frac{\\sqrt{3}}{2}$ হলে, $cot\\theta = ?$', NULL, '$\\frac{1}{\\sqrt{3}}$', '$\\frac{1}{\\sqrt{2}}$', '$\\frac{\\sqrt{3}}{2}$', '$\\sqrt{3}$', 'A', NULL, 1.0000, 'medium', 1),
(209, 11, 19, 89, 34, NULL, NULL, NULL, NULL, 'একটি সংখ্যাকে $a\\times 10^n$ আকারে লেখার শর্ত কোনটি?', NULL, '$1<a<10$', '$1\\leq a<10$', '$1\\leq a\\leq 10$', '$1<a\\leq 10$', 'B', NULL, 1.0000, 'medium', 1),
(210, 11, 20, 80, 33, NULL, NULL, NULL, NULL, '$log_x 16 = 2$ হলে, x এর মান কত?', NULL, '-4', '4', '$\\pm 4$', '16', 'B', NULL, 1.0000, 'easy', 1);

-- --------------------------------------------------------

--
-- Table structure for table `exam_versions`
--

CREATE TABLE `exam_versions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `instructions` text DEFAULT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `duration_minutes` smallint(5) UNSIGNED NOT NULL,
  `total_marks` decimal(8,2) NOT NULL,
  `marks_per_question` decimal(8,4) NOT NULL,
  `question_count` smallint(5) UNSIGNED NOT NULL,
  `negative_marking` tinyint(1) NOT NULL DEFAULT 0,
  `negative_value` decimal(6,2) NOT NULL DEFAULT 0.00,
  `shuffle_questions` tinyint(1) NOT NULL DEFAULT 0,
  `shuffle_options` tinyint(1) NOT NULL DEFAULT 0,
  `single_session` tinyint(1) NOT NULL DEFAULT 0,
  `log_activity` tinyint(1) NOT NULL DEFAULT 1,
  `published_by` bigint(20) UNSIGNED DEFAULT NULL,
  `published_at` datetime NOT NULL,
  `review_after_close` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_versions`
--

INSERT INTO `exam_versions` (`id`, `exam_id`, `version`, `title`, `instructions`, `starts_at`, `ends_at`, `duration_minutes`, `total_marks`, `marks_per_question`, `question_count`, `negative_marking`, `negative_value`, `shuffle_questions`, `shuffle_options`, `single_session`, `log_activity`, `published_by`, `published_at`, `review_after_close`) VALUES
(1, 1, 1, 'gg', NULL, '2026-11-17 13:45:00', '2026-11-30 13:45:00', 30, 30.00, 1.0000, 30, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-17 13:48:08', 0),
(2, 1, 2, 'gg', NULL, '2026-11-17 13:45:00', '2026-11-30 13:45:00', 30, 30.00, 1.0000, 30, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-17 18:01:52', 0),
(3, 2, 1, 'Practice MCQ-01', NULL, '2026-11-18 10:05:00', '2026-11-18 11:00:00', 20, 20.00, 1.0000, 20, 1, 0.25, 1, 1, 1, 1, 5, '2026-11-18 10:04:58', 0),
(4, 2, 2, 'Practice MCQ-01', NULL, '2026-11-18 10:07:00', '2026-11-18 11:00:00', 20, 20.00, 1.0000, 20, 1, 0.25, 1, 1, 1, 1, 5, '2026-11-18 10:06:37', 0),
(5, 3, 1, 'Test Examination 1', 'Best of luck!', '2026-11-21 16:10:00', '2026-11-22 16:03:00', 30, 30.00, 1.0000, 30, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-21 16:05:49', 0),
(6, 4, 1, 'gewfwf', 'efaf', '2026-11-22 11:04:00', '2026-11-23 11:04:00', 1, 10.00, 1.0000, 10, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-22 11:04:41', 1),
(7, 5, 1, 'Model Test 1', NULL, '2026-11-26 04:49:00', '2026-11-26 04:52:00', 10, 10.00, 1.0000, 10, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-26 04:50:31', 0),
(8, 6, 1, 'Eyye', NULL, '2026-11-27 15:30:00', '2026-11-28 15:30:00', 2, 10.00, 1.0000, 10, 0, 0.00, 1, 1, 1, 1, 5, '2026-11-27 15:31:02', 0),
(9, 7, 1, 'test', 'fef', '2026-12-05 18:01:00', '2026-12-06 18:01:00', 1, 10.00, 1.0000, 10, 0, 0.00, 1, 1, 1, 1, 5, '2026-12-05 18:02:46', 0),
(10, 8, 1, 'test 2', 'GGG', '2026-12-05 18:05:00', '2026-12-06 18:05:00', 30, 20.00, 1.0000, 20, 0, 0.00, 1, 1, 1, 1, 5, '2026-12-05 18:05:54', 0),
(11, 9, 1, 'Test Examination', NULL, '2026-12-06 05:14:00', '2026-12-07 05:14:00', 1, 20.00, 1.0000, 20, 0, 0.00, 1, 1, 1, 1, 5, '2026-12-06 05:18:56', 0);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `generated_papers`
--

CREATE TABLE `generated_papers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `exam_title` varchar(200) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `full_marks` varchar(20) DEFAULT NULL,
  `rules_text` text DEFAULT NULL,
  `rules_italic` tinyint(1) NOT NULL DEFAULT 0,
  `rules_position` varchar(6) NOT NULL DEFAULT 'after',
  `show_answers` tinyint(1) NOT NULL DEFAULT 0,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('mcq','cq','sq') NOT NULL,
  `requested_count` smallint(5) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `generated_papers`
--

INSERT INTO `generated_papers` (`id`, `title`, `exam_title`, `duration`, `full_marks`, `rules_text`, `rules_italic`, `rules_position`, `show_answers`, `subject_id`, `type`, `requested_count`, `created_at`, `updated_at`) VALUES
(1, 'Class 9 Mathematics MCQ Paper - 14 Nov 2026, 04:29 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 3, 'mcq', 25, '2026-11-14 04:29:57', '2026-11-14 04:29:57'),
(2, 'Class 9 Mathematics MCQ Paper - 14 Nov 2026, 04:52 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 3, 'mcq', 25, '2026-11-14 04:52:07', '2026-11-14 04:52:07'),
(3, 'Class 8 Mathematics MCQ Paper - 14 Nov 2026, 04:54 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 1, 'mcq', 25, '2026-11-14 04:54:43', '2026-11-14 04:54:43'),
(4, 'Class 9 Mathematics MCQ Paper - 14 Nov 2026, 04:55 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 3, 'mcq', 25, '2026-11-14 04:55:36', '2026-11-14 04:55:36'),
(5, 'Class 9 Mathematics MCQ Paper - 14 Nov 2026, 04:59 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 3, 'mcq', 25, '2026-11-14 04:59:19', '2026-11-14 04:59:19'),
(6, 'Class 9 Mathematics MCQ Paper - 14 Nov 2026, 05:53 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 3, 'mcq', 25, '2026-11-14 05:53:17', '2026-11-14 05:53:17'),
(7, 'Class 9 Mathematics CQ Paper - 14 Nov 2026, 06:10 PM', 'Exam - 01', '15', '10', '[Answer all the question]', 1, 'after', 0, 3, 'cq', 5, '2026-11-14 06:10:03', '2026-11-14 06:10:03'),
(8, 'Class 8 Mathematics MCQ Paper - 15 Nov 2026, 12:16 AM', NULL, NULL, NULL, NULL, 0, 'after', 0, 1, 'mcq', 10, '2026-11-14 12:16:25', '2026-11-14 12:16:25'),
(9, 'Class 9 Mathematics MCQ Paper - 15 Nov 2026, 12:32 AM', 'Exam 01', '30', '30', '[Answer all the questions below]', 1, 'after', 0, 3, 'mcq', 30, '2026-11-14 12:32:23', '2026-11-14 12:32:23'),
(10, 'Class 8 Mathematics MCQ Paper - 15 Nov 2026, 03:01 PM', 'Exam - 01', '30 minutes', '30', 'ihnoommp', 1, 'after', 0, 1, 'mcq', 30, '2026-11-15 03:01:46', '2026-11-15 03:01:46'),
(11, 'Class 8 Mathematics MCQ Paper - 16 Nov 2026, 03:51 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 1, 'mcq', 10, '2026-11-16 03:51:05', '2026-11-16 03:51:05'),
(12, 'Class 9 Mathematics MCQ Paper - 16 Nov 2026, 07:46 PM', 'Exam 01', '30 minutes', '30', '[Answer all questions. Each question carries equal mark]', 1, 'after', 0, 3, 'mcq', 30, '2026-11-16 07:46:26', '2026-11-16 07:46:26'),
(13, 'Class 9 Mathematics MCQ Paper - 16 Nov 2026, 07:49 PM', 'Exam 01', '30 minutes', '30', '[Answer all the questions. Each question carries equal marks.]', 1, 'after', 0, 3, 'mcq', 30, '2026-11-16 07:49:15', '2026-11-16 07:49:15'),
(14, 'Class 8 Mathematics MCQ Paper - 17 Nov 2026, 01:24 AM', 'Test Exam', '30 minutes', '30', '[Good Luck]', 1, 'after', 0, 1, 'mcq', 30, '2026-11-16 13:24:41', '2026-11-16 13:24:41'),
(15, 'Class 9 Mathematics CQ Paper - 17 Nov 2026, 01:25 AM', NULL, NULL, NULL, NULL, 0, 'after', 0, 3, 'cq', 1, '2026-11-16 13:25:39', '2026-11-16 13:25:39'),
(16, 'Class 8 Mathematics MCQ Paper - 18 Nov 2026, 04:12 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 1, 'mcq', 10, '2026-11-18 04:12:32', '2026-11-18 04:12:32'),
(17, 'Class 8 Mathematics MCQ Paper - 22 Nov 2026, 04:03 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 1, 'mcq', 30, '2026-11-22 04:03:40', '2026-11-22 04:03:40'),
(18, 'Class 9 Mathematics MCQ Paper - 24 Nov 2026, 02:33 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 3, 'mcq', 30, '2026-11-24 02:33:48', '2026-11-24 02:33:48'),
(19, 'Class 8 Mathematics MCQ Paper - 24 Nov 2026, 06:57 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 1, 'mcq', 10, '2026-11-24 06:57:39', '2026-11-24 06:57:39'),
(20, 'Class 9 Mathematics MCQ Paper - 26 Nov 2026, 01:09 PM', 'Exam - 05', '20', '20', '[Answer All the Questions]', 1, 'after', 0, 3, 'mcq', 20, '2026-11-26 01:09:15', '2026-11-26 01:09:15'),
(21, 'Class 9 Mathematics MCQ Paper - 26 Nov 2026, 03:48 PM', 'Exam - 01', '25 minutes', '25', NULL, 0, 'after', 0, 3, 'mcq', 25, '2026-11-26 03:48:17', '2026-11-26 03:48:17'),
(22, 'Class 8 Mathematics MCQ Paper - 01 Dec 2026, 03:04 PM', NULL, NULL, NULL, NULL, 0, 'after', 0, 1, 'mcq', 10, '2026-12-01 03:04:05', '2026-12-01 03:04:05');

-- --------------------------------------------------------

--
-- Table structure for table `generated_paper_chapters`
--

CREATE TABLE `generated_paper_chapters` (
  `paper_id` bigint(20) UNSIGNED NOT NULL,
  `chapter_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `generated_paper_chapters`
--

INSERT INTO `generated_paper_chapters` (`paper_id`, `chapter_id`) VALUES
(1, 32),
(2, 24),
(2, 25),
(2, 26),
(2, 27),
(2, 28),
(2, 29),
(2, 30),
(2, 31),
(2, 32),
(2, 33),
(2, 34),
(2, 35),
(2, 36),
(2, 37),
(2, 38),
(2, 39),
(2, 40),
(2, 41),
(2, 42),
(2, 43),
(2, 44),
(2, 45),
(2, 46),
(2, 47),
(2, 48),
(2, 49),
(2, 50),
(2, 51),
(2, 52),
(2, 53),
(2, 54),
(2, 55),
(2, 56),
(2, 57),
(2, 58),
(2, 59),
(2, 60),
(2, 61),
(2, 62),
(2, 63),
(2, 64),
(2, 65),
(2, 66),
(3, 1),
(3, 2),
(3, 3),
(3, 4),
(3, 5),
(3, 6),
(3, 7),
(3, 8),
(3, 9),
(3, 10),
(3, 11),
(3, 12),
(3, 13),
(3, 14),
(3, 15),
(3, 16),
(3, 17),
(3, 18),
(3, 19),
(4, 24),
(4, 25),
(4, 26),
(4, 27),
(4, 28),
(4, 29),
(4, 30),
(4, 31),
(4, 32),
(4, 33),
(4, 34),
(4, 35),
(4, 36),
(4, 37),
(4, 38),
(4, 39),
(4, 40),
(4, 41),
(4, 42),
(4, 43),
(4, 44),
(4, 45),
(4, 46),
(4, 47),
(4, 48),
(4, 49),
(4, 50),
(4, 51),
(4, 52),
(4, 53),
(4, 54),
(4, 55),
(4, 56),
(4, 57),
(4, 58),
(4, 59),
(4, 60),
(4, 61),
(4, 62),
(4, 63),
(4, 64),
(4, 65),
(4, 66),
(5, 24),
(5, 25),
(5, 26),
(5, 27),
(5, 28),
(5, 29),
(5, 30),
(5, 31),
(5, 32),
(5, 33),
(5, 34),
(5, 35),
(5, 36),
(5, 37),
(5, 38),
(5, 39),
(5, 40),
(5, 41),
(5, 42),
(5, 43),
(5, 44),
(5, 45),
(5, 46),
(5, 47),
(5, 48),
(5, 49),
(5, 50),
(5, 51),
(5, 52),
(5, 53),
(5, 54),
(5, 55),
(5, 56),
(5, 57),
(5, 58),
(5, 59),
(5, 60),
(5, 61),
(5, 62),
(5, 63),
(5, 64),
(5, 65),
(5, 66),
(6, 32),
(6, 33),
(6, 34),
(7, 32),
(8, 1),
(8, 2),
(8, 3),
(8, 4),
(8, 5),
(8, 6),
(8, 7),
(8, 8),
(8, 9),
(8, 10),
(8, 11),
(8, 12),
(8, 13),
(8, 14),
(8, 15),
(8, 16),
(8, 17),
(8, 18),
(8, 19),
(9, 32),
(9, 33),
(9, 34),
(10, 1),
(10, 2),
(10, 3),
(10, 4),
(10, 7),
(10, 8),
(10, 14),
(11, 1),
(11, 2),
(11, 3),
(11, 4),
(11, 5),
(11, 6),
(11, 7),
(11, 8),
(11, 9),
(11, 10),
(11, 11),
(11, 12),
(11, 13),
(11, 14),
(11, 15),
(11, 16),
(11, 17),
(11, 18),
(11, 19),
(12, 24),
(12, 25),
(12, 26),
(12, 27),
(12, 28),
(12, 29),
(12, 30),
(12, 31),
(12, 32),
(12, 33),
(12, 34),
(12, 35),
(12, 36),
(12, 37),
(12, 38),
(12, 39),
(12, 40),
(12, 41),
(12, 42),
(12, 43),
(12, 44),
(12, 45),
(12, 46),
(12, 47),
(12, 48),
(12, 49),
(12, 50),
(12, 51),
(12, 52),
(12, 53),
(12, 54),
(12, 55),
(12, 56),
(12, 57),
(12, 58),
(12, 59),
(12, 60),
(12, 61),
(12, 62),
(12, 63),
(12, 64),
(12, 65),
(12, 66),
(13, 24),
(13, 25),
(13, 26),
(13, 27),
(13, 28),
(13, 29),
(13, 30),
(13, 31),
(13, 32),
(13, 33),
(13, 34),
(13, 35),
(13, 36),
(13, 37),
(13, 38),
(13, 39),
(13, 40),
(13, 41),
(13, 42),
(13, 43),
(13, 44),
(13, 45),
(13, 46),
(13, 47),
(13, 48),
(13, 49),
(13, 50),
(13, 51),
(13, 52),
(13, 53),
(13, 54),
(13, 55),
(13, 56),
(13, 57),
(13, 58),
(13, 59),
(13, 60),
(13, 61),
(13, 62),
(13, 63),
(13, 64),
(13, 65),
(13, 66),
(14, 1),
(14, 2),
(14, 3),
(14, 4),
(14, 5),
(14, 6),
(14, 7),
(14, 8),
(14, 9),
(14, 10),
(14, 11),
(14, 12),
(14, 13),
(14, 14),
(14, 15),
(14, 16),
(14, 17),
(14, 18),
(14, 19),
(15, 24),
(15, 25),
(15, 26),
(15, 27),
(15, 28),
(15, 29),
(15, 30),
(15, 31),
(15, 32),
(15, 33),
(15, 34),
(15, 35),
(15, 36),
(15, 37),
(15, 38),
(15, 39),
(15, 40),
(15, 41),
(15, 42),
(15, 43),
(15, 44),
(15, 45),
(15, 46),
(15, 47),
(15, 48),
(15, 49),
(15, 50),
(15, 51),
(15, 52),
(15, 53),
(15, 54),
(15, 55),
(15, 56),
(15, 57),
(15, 58),
(15, 59),
(15, 60),
(15, 61),
(15, 62),
(15, 63),
(15, 64),
(15, 65),
(15, 66),
(16, 1),
(16, 2),
(16, 3),
(16, 4),
(16, 5),
(16, 6),
(16, 7),
(16, 8),
(16, 9),
(16, 10),
(16, 11),
(16, 12),
(16, 13),
(16, 14),
(16, 15),
(16, 16),
(16, 17),
(16, 18),
(16, 19),
(17, 1),
(17, 2),
(17, 3),
(17, 4),
(17, 5),
(17, 6),
(17, 7),
(17, 8),
(17, 9),
(17, 10),
(17, 11),
(17, 12),
(17, 13),
(17, 14),
(17, 15),
(17, 16),
(17, 17),
(17, 18),
(17, 19),
(18, 24),
(18, 25),
(18, 26),
(18, 27),
(18, 28),
(18, 29),
(18, 30),
(18, 31),
(18, 32),
(18, 33),
(18, 34),
(18, 35),
(18, 36),
(18, 37),
(18, 38),
(18, 39),
(18, 40),
(18, 41),
(18, 42),
(18, 43),
(18, 44),
(18, 45),
(18, 46),
(18, 47),
(18, 48),
(18, 49),
(18, 50),
(18, 51),
(18, 52),
(18, 53),
(18, 54),
(18, 55),
(18, 56),
(18, 57),
(18, 58),
(18, 59),
(18, 60),
(18, 61),
(18, 62),
(18, 63),
(18, 64),
(18, 65),
(18, 66),
(19, 1),
(19, 2),
(19, 3),
(19, 4),
(19, 5),
(19, 6),
(19, 7),
(19, 8),
(19, 9),
(19, 10),
(19, 11),
(19, 12),
(19, 13),
(19, 14),
(19, 15),
(19, 16),
(19, 17),
(19, 18),
(19, 19),
(20, 47),
(21, 24),
(21, 25),
(21, 26),
(21, 27),
(21, 28),
(21, 29),
(21, 30),
(21, 31),
(21, 32),
(21, 33),
(21, 34),
(21, 35),
(21, 36),
(21, 37),
(21, 38),
(21, 39),
(21, 40),
(21, 41),
(21, 42),
(21, 43),
(21, 44),
(21, 45),
(21, 46),
(21, 47),
(21, 48),
(21, 49),
(21, 50),
(21, 51),
(21, 52),
(21, 53),
(21, 54),
(21, 55),
(21, 56),
(21, 57),
(21, 58),
(21, 59),
(21, 60),
(21, 61),
(21, 62),
(21, 63),
(21, 64),
(21, 65),
(21, 66),
(22, 1),
(22, 2),
(22, 3),
(22, 4),
(22, 5),
(22, 6),
(22, 7),
(22, 8),
(22, 9),
(22, 10),
(22, 11),
(22, 12),
(22, 13),
(22, 14),
(22, 15),
(22, 16),
(22, 17),
(22, 18),
(22, 19);

-- --------------------------------------------------------

--
-- Table structure for table `generated_paper_questions`
--

CREATE TABLE `generated_paper_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `paper_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `position` smallint(5) UNSIGNED NOT NULL,
  `option_order` varchar(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `generated_paper_questions`
--

INSERT INTO `generated_paper_questions` (`id`, `paper_id`, `question_id`, `position`, `option_order`) VALUES
(1, 1, 68, 1, 'DBCA'),
(2, 1, 61, 2, 'ABDC'),
(3, 1, 58, 3, 'CDAB'),
(4, 1, 65, 4, 'CDBA'),
(5, 1, 60, 5, 'CDBA'),
(6, 1, 57, 6, 'ADCB'),
(7, 1, 67, 7, 'CBAD'),
(8, 1, 64, 8, 'CADB'),
(9, 1, 62, 9, 'BDCA'),
(10, 1, 59, 10, 'ACDB'),
(11, 1, 63, 11, 'BACD'),
(12, 1, 66, 12, 'DABC'),
(13, 1, 69, 13, 'DCBA'),
(14, 2, 62, 1, 'BCDA'),
(15, 2, 57, 2, 'DACB'),
(16, 2, 68, 3, 'DCAB'),
(17, 2, 58, 4, 'DCBA'),
(18, 2, 60, 5, 'DABC'),
(19, 2, 59, 6, 'ACBD'),
(20, 2, 71, 7, 'CABD'),
(21, 2, 63, 8, 'DCBA'),
(22, 2, 64, 9, 'ABDC'),
(23, 2, 61, 10, 'BDCA'),
(24, 2, 65, 11, 'CADB'),
(25, 2, 67, 12, 'CABD'),
(26, 2, 66, 13, 'CBAD'),
(27, 2, 69, 14, 'DACB'),
(28, 2, 70, 15, 'CABD'),
(29, 2, 72, 16, 'BCDA'),
(30, 2, 73, 17, 'BADC'),
(31, 2, 74, 18, 'DCAB'),
(32, 3, 37, 1, 'DBCA'),
(33, 3, 16, 2, 'ADBC'),
(34, 3, 40, 3, 'BDCA'),
(35, 3, 45, 4, 'CABD'),
(36, 3, 17, 5, 'ADBC'),
(37, 3, 5, 6, 'CABD'),
(38, 3, 18, 7, 'BCDA'),
(39, 3, 47, 8, 'BCAD'),
(40, 3, 7, 9, 'CDBA'),
(41, 3, 6, 10, 'ACBD'),
(42, 3, 9, 11, 'CDBA'),
(43, 3, 38, 12, 'CBAD'),
(44, 3, 48, 13, 'BADC'),
(45, 3, 23, 14, 'DBAC'),
(46, 3, 22, 15, 'BADC'),
(47, 3, 8, 16, 'CDAB'),
(48, 3, 4, 17, 'BCAD'),
(49, 3, 39, 18, 'DABC'),
(50, 3, 30, 19, 'CBDA'),
(51, 3, 36, 20, 'CABD'),
(52, 3, 11, 21, 'DABC'),
(53, 3, 10, 22, 'BDAC'),
(54, 3, 41, 23, 'BDAC'),
(55, 3, 19, 24, 'ABDC'),
(56, 3, 20, 25, 'BADC'),
(57, 4, 67, 1, NULL),
(58, 4, 63, 2, NULL),
(59, 4, 61, 3, NULL),
(60, 4, 64, 4, NULL),
(61, 4, 65, 5, NULL),
(62, 4, 59, 6, NULL),
(63, 4, 60, 7, NULL),
(64, 4, 62, 8, NULL),
(65, 4, 71, 9, NULL),
(66, 4, 68, 10, NULL),
(67, 4, 58, 11, NULL),
(68, 4, 66, 12, NULL),
(69, 4, 57, 13, NULL),
(70, 4, 69, 14, NULL),
(71, 4, 70, 15, NULL),
(72, 4, 72, 16, NULL),
(73, 4, 73, 17, NULL),
(74, 4, 74, 18, NULL),
(75, 5, 63, 1, 'ABDC'),
(76, 5, 68, 2, 'BCAD'),
(77, 5, 60, 3, 'ACDB'),
(78, 5, 58, 4, 'DBAC'),
(79, 5, 66, 5, 'BCAD'),
(80, 5, 65, 6, 'CABD'),
(81, 5, 59, 7, 'DABC'),
(82, 5, 62, 8, 'CDBA'),
(83, 5, 57, 9, 'BCDA'),
(84, 5, 61, 10, 'BCDA'),
(85, 5, 67, 11, 'BCDA'),
(86, 5, 64, 12, 'BADC'),
(87, 5, 71, 13, 'DBAC'),
(88, 5, 69, 14, 'DACB'),
(89, 5, 70, 15, 'ABCD'),
(90, 5, 72, 16, 'BCDA'),
(91, 5, 73, 17, 'BADC'),
(92, 5, 74, 18, 'BCDA'),
(93, 6, 83, 1, 'BACD'),
(94, 6, 76, 2, 'DCAB'),
(95, 6, 77, 3, 'CABD'),
(96, 6, 89, 4, 'CABD'),
(97, 6, 84, 5, 'CDAB'),
(98, 6, 63, 6, 'ACBD'),
(99, 6, 78, 7, 'ABCD'),
(100, 6, 91, 8, 'CADB'),
(101, 6, 59, 9, 'DBCA'),
(102, 6, 66, 10, 'ADCB'),
(103, 6, 82, 11, 'DCBA'),
(104, 6, 71, 12, 'CABD'),
(105, 6, 67, 13, 'DCAB'),
(106, 6, 62, 14, 'BADC'),
(107, 6, 93, 15, 'BDCA'),
(108, 6, 88, 16, 'BCAD'),
(109, 6, 61, 17, 'DABC'),
(110, 6, 86, 18, 'ABCD'),
(111, 6, 69, 19, 'BCAD'),
(112, 6, 70, 20, 'DBAC'),
(113, 6, 94, 21, 'ADCB'),
(114, 6, 95, 22, 'CBAD'),
(115, 6, 72, 23, 'BCDA'),
(116, 6, 73, 24, 'CADB'),
(117, 6, 74, 25, 'CBDA'),
(118, 7, 96, 1, NULL),
(119, 8, 42, 1, 'DACB'),
(120, 8, 33, 2, 'ADBC'),
(121, 8, 26, 3, 'ADCB'),
(122, 8, 44, 4, 'CABD'),
(123, 8, 47, 5, 'CBDA'),
(124, 8, 13, 6, 'CADB'),
(125, 8, 25, 7, 'ADBC'),
(126, 8, 2, 8, 'ADCB'),
(127, 8, 36, 9, 'ADBC'),
(128, 8, 10, 10, 'DBAC'),
(129, 9, 82, 1, 'CDBA'),
(130, 9, 59, 2, 'CBDA'),
(131, 9, 86, 3, 'CDAB'),
(132, 9, 61, 4, 'ADCB'),
(133, 9, 76, 5, 'DCAB'),
(134, 9, 77, 6, 'CBDA'),
(135, 9, 63, 7, 'DABC'),
(136, 9, 79, 8, 'DACB'),
(137, 9, 62, 9, 'DCBA'),
(138, 9, 88, 10, 'CABD'),
(139, 9, 67, 11, 'CDAB'),
(140, 9, 64, 12, 'CABD'),
(141, 9, 66, 13, 'DCAB'),
(142, 9, 90, 14, 'CBAD'),
(143, 9, 93, 15, 'DBAC'),
(144, 9, 81, 16, 'BACD'),
(145, 9, 65, 17, 'ACDB'),
(146, 9, 78, 18, 'CDBA'),
(147, 9, 91, 19, 'ACBD'),
(148, 9, 87, 20, 'DACB'),
(149, 9, 85, 21, 'DCAB'),
(150, 9, 57, 22, 'CDAB'),
(151, 9, 71, 23, 'CBDA'),
(152, 9, 95, 24, 'ADCB'),
(153, 9, 69, 25, 'ABCD'),
(154, 9, 94, 26, 'CABD'),
(155, 9, 70, 27, 'CADB'),
(156, 9, 72, 28, 'ABDC'),
(157, 9, 73, 29, 'CDAB'),
(158, 9, 74, 30, 'CBDA'),
(159, 10, 23, 1, 'CDAB'),
(160, 10, 4, 2, 'DACB'),
(161, 10, 2, 3, 'BCDA'),
(162, 10, 24, 4, 'DACB'),
(163, 10, 30, 5, 'BCAD'),
(164, 10, 5, 6, 'ACBD'),
(165, 10, 7, 7, 'BDAC'),
(166, 10, 31, 8, 'BDAC'),
(167, 10, 22, 9, 'DBCA'),
(168, 10, 16, 10, 'ABDC'),
(169, 10, 21, 11, 'BCDA'),
(170, 10, 29, 12, 'BADC'),
(171, 10, 6, 13, 'BDCA'),
(172, 10, 17, 14, 'CDAB'),
(173, 10, 26, 15, 'BADC'),
(174, 10, 1, 16, 'BDAC'),
(175, 10, 9, 17, 'CBAD'),
(176, 10, 33, 18, 'BDCA'),
(177, 10, 14, 19, 'CDAB'),
(178, 10, 28, 20, 'ACBD'),
(179, 10, 13, 21, 'DCBA'),
(180, 10, 3, 22, 'BDAC'),
(181, 10, 12, 23, 'ADBC'),
(182, 10, 32, 24, 'ACDB'),
(183, 10, 34, 25, 'ADCB'),
(184, 10, 20, 26, 'DCAB'),
(185, 10, 10, 27, 'CBAD'),
(186, 10, 11, 28, 'ACBD'),
(187, 10, 27, 29, 'ACDB'),
(188, 10, 19, 30, 'DCBA'),
(189, 11, 9, 1, 'BADC'),
(190, 11, 17, 2, 'CBDA'),
(191, 11, 30, 3, 'DBAC'),
(192, 11, 22, 4, 'DABC'),
(193, 11, 39, 5, 'CDBA'),
(194, 11, 45, 6, 'BDAC'),
(195, 11, 23, 7, 'DBCA'),
(196, 11, 1, 8, 'DACB'),
(197, 11, 41, 9, 'ADBC'),
(198, 11, 11, 10, 'CDBA'),
(199, 12, 65, 1, 'BADC'),
(200, 12, 60, 2, 'CADB'),
(201, 12, 89, 3, 'ABDC'),
(202, 12, 66, 4, 'BDCA'),
(203, 12, 83, 5, 'DBCA'),
(204, 12, 85, 6, 'ADCB'),
(205, 12, 77, 7, 'CBAD'),
(206, 12, 93, 8, 'DBCA'),
(207, 12, 67, 9, 'BADC'),
(208, 12, 90, 10, 'ABCD'),
(209, 12, 92, 11, 'ADCB'),
(210, 12, 91, 12, 'CADB'),
(211, 12, 82, 13, 'ACBD'),
(212, 12, 63, 14, 'ABCD'),
(213, 12, 57, 15, 'ADBC'),
(214, 12, 80, 16, 'CBAD'),
(215, 12, 68, 17, 'BADC'),
(216, 12, 79, 18, 'CABD'),
(217, 12, 86, 19, 'BACD'),
(218, 12, 88, 20, 'DBAC'),
(219, 12, 64, 21, 'CDBA'),
(220, 12, 87, 22, 'BADC'),
(221, 12, 84, 23, 'CABD'),
(222, 12, 69, 24, 'DBCA'),
(223, 12, 70, 25, 'ABCD'),
(224, 12, 95, 26, 'BDCA'),
(225, 12, 94, 27, 'DBCA'),
(226, 12, 72, 28, 'CBAD'),
(227, 12, 73, 29, 'BDAC'),
(228, 12, 74, 30, 'ADBC'),
(229, 13, 59, 1, 'DCBA'),
(230, 13, 78, 2, 'CBAD'),
(231, 13, 91, 3, 'DCAB'),
(232, 13, 93, 4, 'CDBA'),
(233, 13, 80, 5, 'BCAD'),
(234, 13, 65, 6, 'DBCA'),
(235, 13, 88, 7, 'DBCA'),
(236, 13, 76, 8, 'CABD'),
(237, 13, 62, 9, 'ACBD'),
(238, 13, 86, 10, 'CDBA'),
(239, 13, 63, 11, 'BACD'),
(240, 13, 87, 12, 'CDBA'),
(241, 13, 92, 13, 'DCAB'),
(242, 13, 89, 14, 'CDAB'),
(243, 13, 58, 15, 'BDAC'),
(244, 13, 83, 16, 'ABDC'),
(245, 13, 60, 17, 'BDCA'),
(246, 13, 68, 18, 'CBAD'),
(247, 13, 66, 19, 'CDBA'),
(248, 13, 84, 20, 'DABC'),
(249, 13, 85, 21, 'ACDB'),
(250, 13, 90, 22, 'DBAC'),
(251, 13, 64, 23, 'CBAD'),
(252, 13, 70, 24, 'CDBA'),
(253, 13, 95, 25, 'BACD'),
(254, 13, 94, 26, 'CDBA'),
(255, 13, 69, 27, 'BDAC'),
(256, 13, 72, 28, 'DCBA'),
(257, 13, 73, 29, 'ADBC'),
(258, 13, 74, 30, 'BDCA'),
(259, 14, 35, 1, 'DCBA'),
(260, 14, 24, 2, 'CDAB'),
(261, 14, 42, 3, 'CDBA'),
(262, 14, 39, 4, 'BACD'),
(263, 14, 14, 5, 'DCBA'),
(264, 14, 12, 6, 'DCAB'),
(265, 14, 31, 7, 'DACB'),
(266, 14, 7, 8, 'ABDC'),
(267, 14, 9, 9, 'CADB'),
(268, 14, 45, 10, 'DCBA'),
(269, 14, 26, 11, 'DBCA'),
(270, 14, 1, 12, 'BDCA'),
(271, 14, 48, 13, 'DBAC'),
(272, 14, 13, 14, 'DCBA'),
(273, 14, 3, 15, 'BDCA'),
(274, 14, 23, 16, 'ADBC'),
(275, 14, 33, 17, 'CABD'),
(276, 14, 38, 18, 'CDBA'),
(277, 14, 17, 19, 'BDAC'),
(278, 14, 28, 20, 'DACB'),
(279, 14, 25, 21, 'ADBC'),
(280, 14, 43, 22, 'DCAB'),
(281, 14, 4, 23, 'CBAD'),
(282, 14, 27, 24, 'ABDC'),
(283, 14, 41, 25, 'ADCB'),
(284, 14, 32, 26, 'BCAD'),
(285, 14, 34, 27, 'ABDC'),
(286, 14, 10, 28, 'ABCD'),
(287, 14, 46, 29, 'BACD'),
(288, 14, 11, 30, 'CADB'),
(289, 15, 98, 1, NULL),
(290, 16, 44, 1, 'DACB'),
(291, 16, 42, 2, 'DABC'),
(292, 16, 16, 3, 'DCAB'),
(293, 16, 15, 4, 'ACDB'),
(294, 16, 6, 5, 'DACB'),
(295, 16, 28, 6, 'DBCA'),
(296, 16, 31, 7, 'BADC'),
(297, 16, 14, 8, 'CBDA'),
(298, 16, 27, 9, 'DBAC'),
(299, 16, 11, 10, 'CADB'),
(300, 17, 7, 1, 'CDAB'),
(301, 17, 16, 2, 'BACD'),
(302, 17, 30, 3, 'BACD'),
(303, 17, 33, 4, 'ACDB'),
(304, 17, 3, 5, 'ADCB'),
(305, 17, 25, 6, 'DCAB'),
(306, 17, 42, 7, 'DBAC'),
(307, 17, 47, 8, 'BACD'),
(308, 17, 1, 9, 'DABC'),
(309, 17, 4, 10, 'ABCD'),
(310, 17, 21, 11, 'CDBA'),
(311, 17, 28, 12, 'BDAC'),
(312, 17, 23, 13, 'ACBD'),
(313, 17, 13, 14, 'BADC'),
(314, 17, 12, 15, 'CBAD'),
(315, 17, 29, 16, 'ACBD'),
(316, 17, 31, 17, 'ACBD'),
(317, 17, 35, 18, 'CADB'),
(318, 17, 48, 19, 'ADCB'),
(319, 17, 15, 20, 'BCDA'),
(320, 17, 5, 21, 'DABC'),
(321, 17, 8, 22, 'BDAC'),
(322, 17, 43, 23, 'DBCA'),
(323, 17, 34, 24, 'BCDA'),
(324, 17, 27, 25, 'CABD'),
(325, 17, 20, 26, 'ACBD'),
(326, 17, 11, 27, 'ADCB'),
(327, 17, 41, 28, 'ABDC'),
(328, 17, 36, 29, 'CBDA'),
(329, 17, 10, 30, 'CDBA'),
(330, 18, 89, 1, 'ABCD'),
(331, 18, 59, 2, 'CBDA'),
(332, 18, 68, 3, 'DBAC'),
(333, 18, 58, 4, 'DACB'),
(334, 18, 88, 5, 'BADC'),
(335, 18, 85, 6, 'ADCB'),
(336, 18, 60, 7, 'CDBA'),
(337, 18, 65, 8, 'BCDA'),
(338, 18, 93, 9, 'ADBC'),
(339, 18, 84, 10, 'ACBD'),
(340, 18, 63, 11, 'BCAD'),
(341, 18, 61, 12, 'BCDA'),
(342, 18, 62, 13, 'DABC'),
(343, 18, 81, 14, 'ADCB'),
(344, 18, 67, 15, 'BACD'),
(345, 18, 86, 16, 'ACBD'),
(346, 18, 79, 17, 'ABDC'),
(347, 18, 64, 18, 'CABD'),
(348, 18, 82, 19, 'BDAC'),
(349, 18, 83, 20, 'BADC'),
(350, 18, 87, 21, 'DACB'),
(351, 18, 78, 22, 'CABD'),
(352, 18, 66, 23, 'BDAC'),
(353, 18, 95, 24, 'DBCA'),
(354, 18, 94, 25, 'CDBA'),
(355, 18, 69, 26, 'CBDA'),
(356, 18, 70, 27, 'DABC'),
(357, 18, 72, 28, 'DBAC'),
(358, 18, 73, 29, 'CABD'),
(359, 18, 74, 30, 'ACBD'),
(360, 19, 33, 1, 'ADBC'),
(361, 19, 7, 2, 'BCDA'),
(362, 19, 5, 3, 'DACB'),
(363, 19, 39, 4, 'DCBA'),
(364, 19, 15, 5, 'DCBA'),
(365, 19, 1, 6, 'CDBA'),
(366, 19, 35, 7, 'DCAB'),
(367, 19, 18, 8, 'CBAD'),
(368, 19, 11, 9, 'DBCA'),
(369, 19, 36, 10, 'ACBD'),
(370, 20, 119, 1, 'DCBA'),
(371, 20, 111, 2, 'DCAB'),
(372, 20, 114, 3, 'ABDC'),
(373, 20, 110, 4, 'BACD'),
(374, 20, 103, 5, 'DACB'),
(375, 20, 121, 6, 'CABD'),
(376, 20, 104, 7, 'CDBA'),
(377, 20, 107, 8, 'DCBA'),
(378, 20, 102, 9, 'BDCA'),
(379, 20, 115, 10, 'CDAB'),
(380, 20, 100, 11, 'ADBC'),
(381, 20, 106, 12, 'ABDC'),
(382, 20, 113, 13, 'DABC'),
(383, 20, 117, 14, 'ACDB'),
(384, 20, 109, 15, 'ADBC'),
(385, 20, 105, 16, 'ABCD'),
(386, 20, 116, 17, 'CADB'),
(387, 20, 118, 18, 'CDBA'),
(388, 20, 112, 19, 'DCBA'),
(389, 20, 108, 20, 'DCBA'),
(390, 21, 93, 1, 'CABD'),
(391, 21, 107, 2, 'ADCB'),
(392, 21, 62, 3, 'CDAB'),
(393, 21, 106, 4, 'DABC'),
(394, 21, 79, 5, 'BCAD'),
(395, 21, 64, 6, 'BACD'),
(396, 21, 110, 7, 'BDAC'),
(397, 21, 119, 8, 'BACD'),
(398, 21, 92, 9, 'ABDC'),
(399, 21, 111, 10, 'DBAC'),
(400, 21, 136, 11, 'ABDC'),
(401, 21, 117, 12, 'BACD'),
(402, 21, 113, 13, 'CBDA'),
(403, 21, 63, 14, 'DABC'),
(404, 21, 80, 15, 'BDCA'),
(405, 21, 86, 16, 'DCAB'),
(406, 21, 131, 17, 'DBCA'),
(407, 21, 69, 18, 'BACD'),
(408, 21, 140, 19, 'BACD'),
(409, 21, 141, 20, 'ADBC'),
(410, 21, 70, 21, 'CBAD'),
(411, 21, 95, 22, 'CADB'),
(412, 21, 72, 23, 'CADB'),
(413, 21, 73, 24, 'CBDA'),
(414, 21, 74, 25, 'ABCD'),
(415, 22, 39, 1, 'CADB'),
(416, 22, 47, 2, 'BCDA'),
(417, 22, 3, 3, 'ADCB'),
(418, 22, 6, 4, 'DCBA'),
(419, 22, 2, 5, 'ABDC'),
(420, 22, 44, 6, 'ABDC'),
(421, 22, 24, 7, 'CADB'),
(422, 22, 9, 8, 'ABCD'),
(423, 22, 32, 9, 'ADBC'),
(424, 22, 19, 10, 'BCAD');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mark_adjustments`
--

CREATE TABLE `mark_adjustments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attempt_id` bigint(20) UNSIGNED NOT NULL,
  `adjusted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `adjuster_name` varchar(255) DEFAULT NULL,
  `adjuster_role` varchar(20) DEFAULT NULL,
  `old_score` decimal(8,2) NOT NULL,
  `new_score` decimal(8,2) NOT NULL,
  `reason` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_16_000001_phase1_access_control', 2),
(5, '2026_11_16_000002_phase2_courses_students', 3),
(6, '2026_11_16_000003_student_identity', 4),
(7, '2026_11_17_000001_question_bank_improvements', 5),
(8, '2026_11_17_000002_student_practice', 6),
(9, '2026_11_17_000003_exams', 7),
(10, '2026_11_18_000001_exam_attempts', 8),
(11, '2026_11_18_000002_results', 9),
(12, '2026_11_21_000002_performance_indexes', 10),
(13, '2026_11_21_000001_notifications', 11),
(14, '2026_11_21_000003_review_after_close', 12),
(15, '2026_11_22_000001_single_device_login', 13),
(16, '2026_11_22_000002_course_expiry', 14),
(17, '2026_11_23_000001_practice_sessions', 15),
(18, '2026_11_28_000001_comments', 16);

-- --------------------------------------------------------

--
-- Table structure for table `papers`
--

CREATE TABLE `papers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(10) NOT NULL,
  `equation_format` varchar(10) NOT NULL DEFAULT 'latex',
  `title` varchar(255) NOT NULL,
  `settings` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `papers`
--

INSERT INTO `papers` (`id`, `subject_id`, `type`, `equation_format`, `title`, `settings`, `created_at`, `updated_at`) VALUES
(1, 1, 'mcq', 'latex', 'মডেল টেস্ট ০১', '{\"chapters\":[{\"chapter\":\"\\u09aa\\u09cd\\u09af\\u09be\\u099f\\u09be\\u09b0\\u09cd\\u09a8\",\"wanted\":3,\"got\":3},{\"chapter\":\"\\u09ae\\u09c1\\u09a8\\u09be\\u09ab\\u09be\",\"wanted\":2,\"got\":2},{\"chapter\":\"\\u09aa\\u09b0\\u09bf\\u09ae\\u09be\\u09aa\",\"wanted\":2,\"got\":2},{\"chapter\":\"\\u09ac\\u09c0\\u099c\\u0997\\u09a3\\u09bf\\u09a4\",\"wanted\":1,\"got\":1},{\"chapter\":\"\\u09ad\\u0997\\u09cd\\u09a8\\u09be\\u0982\\u09b6\",\"wanted\":2,\"got\":2},{\"chapter\":\"\\u09b8\\u09b0\\u09b2-\\u09b8\\u09b9\\u09b8\\u09ae\\u09c0\\u0995\\u09b0\\u09a3\",\"wanted\":2,\"got\":2},{\"chapter\":\"\\u09b8\\u09c7\\u099f\",\"wanted\":2,\"got\":2},{\"chapter\":\"\\u099c\\u09cd\\u09af\\u09be\\u09ae\\u09bf\\u09a4\\u09bf\",\"wanted\":4,\"got\":3},{\"chapter\":\"\\u09ac\\u09c3\\u09a4\\u09cd\\u09a4\",\"wanted\":2,\"got\":2},{\"chapter\":\"\\u09aa\\u09bf\\u09a5\\u09be\\u0997\\u09cb\\u09b0\\u09be\\u09b8 \\u098f\\u09b0 \\u0989\\u09aa\\u09aa\\u09be\\u09a6\\u09cd\\u09af\",\"wanted\":1,\"got\":1},{\"chapter\":\"\\u09aa\\u09b0\\u09bf\\u09b8\\u0982\\u0996\\u09cd\\u09af\\u09be\\u09a8\",\"wanted\":2,\"got\":1}]}', '2026-11-11 14:18:18', '2026-11-11 14:18:18');

-- --------------------------------------------------------

--
-- Table structure for table `paper_questions`
--

CREATE TABLE `paper_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `paper_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `position` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paper_questions`
--

INSERT INTO `paper_questions` (`id`, `paper_id`, `question_id`, `position`) VALUES
(1, 1, 5, 1),
(2, 1, 32, 2),
(3, 1, 4, 3),
(4, 1, 7, 4),
(5, 1, 21, 5),
(6, 1, 26, 6),
(7, 1, 17, 7),
(8, 1, 6, 8),
(9, 1, 30, 9),
(10, 1, 19, 10),
(11, 1, 2, 11),
(12, 1, 22, 12),
(13, 1, 24, 13),
(14, 1, 29, 14),
(15, 1, 9, 15),
(16, 1, 10, 16),
(17, 1, 13, 17),
(18, 1, 28, 18),
(19, 1, 16, 19),
(20, 1, 14, 20),
(21, 1, 23, 21);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('sharearislampranto@yahoo.com', '$2y$12$7ODMlWIfGKBPK7ycl2aWbuALLQYG2xtEaoyJEfbd2/pl1J0O0LDwu', '2026-11-16 04:25:43');

-- --------------------------------------------------------

--
-- Table structure for table `practice_answers`
--

CREATE TABLE `practice_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `chapter_id` bigint(20) UNSIGNED DEFAULT NULL,
  `selected_option` char(1) NOT NULL,
  `is_correct` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `practice_answers`
--

INSERT INTO `practice_answers` (`id`, `user_id`, `question_id`, `chapter_id`, `selected_option`, `is_correct`, `created_at`) VALUES
(1, 6, 10, 2, 'D', 1, '2026-11-17 07:21:02'),
(2, 6, 20, 2, 'D', 1, '2026-11-17 07:21:15'),
(3, 6, 31, 4, 'A', 0, '2026-11-17 07:21:20'),
(4, 6, 18, 2, 'B', 0, '2026-11-17 07:21:25'),
(5, 6, 6, 2, 'C', 1, '2026-11-17 07:21:27'),
(6, 6, 13, 2, 'D', 0, '2026-11-17 07:21:29'),
(7, 6, 39, 19, 'D', 0, '2026-11-17 07:21:32'),
(8, 6, 37, 19, 'C', 0, '2026-11-17 07:21:34'),
(9, 6, 38, 19, 'C', 0, '2026-11-17 07:21:36'),
(10, 6, 47, 19, 'D', 0, '2026-11-17 07:21:38'),
(11, 6, 22, 4, 'C', 0, '2026-11-17 07:21:40'),
(12, 6, 17, 2, 'C', 0, '2026-11-17 07:21:41'),
(13, 6, 4, 2, 'D', 0, '2026-11-17 07:21:43'),
(14, 6, 9, 2, 'C', 0, '2026-11-17 07:21:45'),
(15, 6, 1, 2, 'C', 0, '2026-11-17 07:21:47'),
(16, 6, 14, 3, 'D', 0, '2026-11-17 07:21:49'),
(17, 6, 28, 4, 'C', 0, '2026-11-17 07:21:51'),
(18, 6, 29, 4, 'B', 0, '2026-11-17 07:21:52'),
(19, 6, 5, 2, 'C', 0, '2026-11-17 07:21:54'),
(20, 6, 32, 4, 'B', 0, '2026-11-17 07:21:56'),
(21, 6, 12, 2, 'D', 1, '2026-11-17 07:21:58'),
(22, 6, 8, 2, 'D', 0, '2026-11-17 07:22:00'),
(23, 6, 34, 4, 'C', 0, '2026-11-17 07:22:01'),
(24, 6, 46, 19, 'D', 0, '2026-11-17 07:22:04'),
(25, 6, 41, 19, 'D', 1, '2026-11-17 07:22:06'),
(26, 6, 11, 2, 'D', 0, '2026-11-17 07:22:07'),
(27, 6, 3, 2, 'C', 0, '2026-11-17 07:22:09'),
(28, 6, 2, 2, 'D', 0, '2026-11-17 07:22:11'),
(29, 6, 16, 2, 'D', 0, '2026-11-17 07:22:26'),
(30, 6, 33, 4, 'C', 1, '2026-11-17 07:22:29'),
(31, 6, 45, 19, 'D', 0, '2026-11-17 07:22:32'),
(32, 6, 23, 4, 'B', 0, '2026-11-17 07:22:35'),
(33, 6, 24, 4, 'C', 0, '2026-11-17 07:22:36'),
(34, 6, 40, 19, 'D', 1, '2026-11-17 07:22:38'),
(35, 6, 44, 19, 'B', 1, '2026-11-17 07:22:40'),
(36, 6, 21, 4, 'D', 0, '2026-11-17 07:22:42'),
(37, 6, 36, 19, 'B', 0, '2026-11-17 07:22:44'),
(38, 6, 30, 4, 'D', 0, '2026-11-17 07:22:45'),
(39, 6, 15, 2, 'C', 1, '2026-11-17 07:22:47'),
(40, 6, 25, 4, 'D', 0, '2026-11-17 07:22:48'),
(41, 6, 26, 4, 'D', 0, '2026-11-17 07:22:50'),
(42, 6, 48, 19, 'B', 0, '2026-11-17 07:22:51'),
(43, 6, 19, 3, 'D', 0, '2026-11-17 07:22:53'),
(44, 6, 27, 4, 'D', 1, '2026-11-17 07:22:55'),
(45, 6, 42, 19, 'D', 0, '2026-11-17 07:22:57'),
(46, 6, 35, 19, 'B', 1, '2026-11-17 07:23:00'),
(47, 6, 43, 19, 'C', 1, '2026-11-17 07:23:04'),
(48, 6, 7, 2, 'B', 0, '2026-11-17 07:23:06'),
(49, 6, 46, 19, 'B', 1, '2026-11-17 07:53:14'),
(50, 6, 42, 19, 'A', 1, '2026-11-17 07:53:19'),
(51, 6, 36, 19, 'D', 0, '2026-11-17 07:53:28'),
(52, 6, 37, 19, 'D', 1, '2026-11-17 07:53:33'),
(53, 6, 45, 19, 'A', 1, '2026-11-17 07:53:42'),
(54, 6, 47, 19, 'B', 1, '2026-11-17 07:53:52'),
(55, 6, 40, 19, 'B', 0, '2026-11-17 07:53:59'),
(56, 6, 43, 19, 'C', 1, '2026-11-17 07:54:03'),
(57, 6, 38, 19, 'B', 1, '2026-11-17 07:54:13'),
(58, 6, 44, 19, 'C', 0, '2026-11-17 07:54:16'),
(59, 6, 41, 19, 'D', 1, '2026-11-17 07:54:18'),
(60, 6, 48, 19, 'C', 1, '2026-11-17 07:54:22'),
(61, 6, 39, 19, 'A', 1, '2026-11-17 07:54:27'),
(62, 6, 35, 19, 'B', 1, '2026-11-17 07:54:33'),
(63, 6, 15, 2, 'D', 0, '2026-11-18 04:09:16'),
(64, 6, 19, 3, 'C', 0, '2026-11-18 04:09:19'),
(65, 6, 10, 2, 'A', 0, '2026-11-18 04:09:21'),
(66, 6, 12, 2, 'D', 1, '2026-11-22 03:58:46'),
(67, 6, 30, 4, 'B', 0, '2026-11-22 03:58:56'),
(68, 6, 89, 34, 'C', 0, '2026-11-22 03:59:30'),
(69, 6, 26, 4, 'A', 0, '2026-11-22 03:59:33'),
(70, 6, 86, 33, 'C', 0, '2026-11-22 03:59:37'),
(71, 6, 2, 2, 'D', 0, '2026-11-22 03:59:40'),
(72, 6, 7, 2, 'C', 0, '2026-11-22 04:49:01'),
(73, 6, 77, 33, 'B', 0, '2026-11-22 04:55:59'),
(74, 6, 35, 19, 'D', 0, '2026-11-23 10:18:57'),
(75, 6, 13, 2, 'B', 1, '2026-11-23 10:19:05'),
(76, 6, 16, 2, 'C', 1, '2026-11-23 10:19:09'),
(77, 6, 40, 19, 'B', 0, '2026-11-23 10:19:11'),
(78, 6, 38, 19, 'B', 1, '2026-11-23 10:19:15'),
(79, 6, 41, 19, 'C', 0, '2026-11-23 10:19:17'),
(80, 6, 21, 4, 'B', 0, '2026-11-24 02:47:43'),
(81, 6, 42, 19, 'D', 0, '2026-11-24 02:53:10'),
(82, 6, 44, 19, 'A', 0, '2026-11-24 02:53:14'),
(83, 6, 46, 19, 'C', 0, '2026-11-24 02:53:20'),
(84, 6, 38, 19, 'B', 1, '2026-11-25 09:35:54'),
(85, 6, 41, 19, 'D', 1, '2026-11-25 09:36:09'),
(86, 6, 2, 2, 'B', 1, '2026-11-25 09:36:13'),
(87, 6, 37, 19, 'B', 0, '2026-11-25 09:36:16'),
(88, 6, 17, 2, 'C', 0, '2026-11-25 09:36:22'),
(89, 6, 36, 19, 'A', 0, '2026-11-25 09:36:29'),
(90, 6, 7, 2, 'B', 0, '2026-11-25 09:36:32'),
(91, 6, 9, 2, 'C', 0, '2026-11-25 09:36:36'),
(92, 6, 46, 19, 'D', 0, '2026-11-25 09:36:40'),
(93, 6, 8, 2, 'D', 0, '2026-11-25 09:36:42'),
(94, 6, 22, 4, 'D', 1, '2026-11-25 09:36:52'),
(95, 6, 33, 4, 'C', 1, '2026-11-25 09:36:55'),
(96, 6, 26, 4, 'D', 0, '2026-11-25 09:37:06'),
(97, 6, 35, 19, 'C', 0, '2026-11-25 09:37:08'),
(98, 6, 1, 2, 'D', 0, '2026-11-25 09:37:13'),
(99, 6, 4, 2, 'D', 0, '2026-11-25 09:37:16'),
(100, 6, 11, 2, 'A', 1, '2026-11-25 09:37:20'),
(101, 6, 31, 4, 'C', 1, '2026-11-25 09:37:22'),
(102, 6, 34, 4, 'C', 0, '2026-11-25 09:37:25'),
(103, 6, 23, 4, 'D', 0, '2026-11-25 09:37:29'),
(104, 6, 24, 4, 'D', 0, '2026-11-25 09:37:31'),
(105, 6, 18, 2, 'D', 1, '2026-11-25 09:37:34'),
(106, 6, 25, 4, 'D', 0, '2026-11-25 09:37:41'),
(107, 6, 21, 4, 'D', 0, '2026-11-25 09:37:43'),
(108, 6, 16, 2, 'D', 0, '2026-11-25 09:37:47'),
(109, 6, 39, 19, 'B', 0, '2026-11-25 09:40:13'),
(110, 6, 5, 2, 'D', 0, '2026-11-25 09:40:18'),
(111, 6, 42, 19, 'A', 1, '2026-11-25 09:40:21'),
(112, 6, 40, 19, 'D', 1, '2026-11-25 09:40:24'),
(113, 6, 32, 4, 'D', 0, '2026-11-25 09:40:28'),
(114, 6, 6, 2, 'A', 0, '2026-11-25 09:40:34'),
(115, 6, 20, 2, 'D', 1, '2026-11-25 09:40:37'),
(116, 6, 72, 32, 'B', 0, '2026-12-05 12:29:51'),
(117, 6, 127, 47, 'B', 0, '2026-12-05 12:29:55'),
(118, 6, 79, 33, 'C', 1, '2026-12-05 12:29:58'),
(119, 6, 77, 33, 'A', 0, '2026-12-05 12:33:39'),
(120, 6, 137, 47, 'C', 0, '2026-12-05 12:33:42'),
(121, 6, 79, 33, 'C', 1, '2026-12-05 12:33:46'),
(122, 6, 101, 47, 'D', 0, '2026-12-05 12:34:45'),
(123, 6, 122, 47, 'A', 1, '2026-12-05 12:34:54'),
(124, 6, 125, 47, 'C', 1, '2026-12-05 12:35:02'),
(125, 6, 140, 47, 'B', 0, '2026-12-05 12:35:06'),
(126, 6, 62, 32, 'D', 0, '2026-12-05 12:35:09');

-- --------------------------------------------------------

--
-- Table structure for table `practice_sessions`
--

CREATE TABLE `practice_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED DEFAULT NULL,
  `chapter_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`chapter_ids`)),
  `difficulty` varchar(10) DEFAULT NULL,
  `only_new` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(10) NOT NULL DEFAULT 'active',
  `current_position` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `last_activity_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `practice_sessions`
--

INSERT INTO `practice_sessions` (`id`, `user_id`, `course_id`, `chapter_ids`, `difficulty`, `only_new`, `status`, `current_position`, `last_activity_at`, `created_at`, `updated_at`) VALUES
(1, 6, 2, '[1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19]', NULL, 0, 'finished', 1, '2026-11-24 02:47:43', '2026-11-24 02:47:14', '2026-11-24 02:48:33'),
(2, 6, 2, '[1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19]', NULL, 0, 'finished', 1, '2026-11-24 02:49:27', '2026-11-24 02:49:27', '2026-11-24 02:50:17'),
(3, 6, 2, '[19]', NULL, 0, 'finished', 2, '2026-11-24 02:53:51', '2026-11-24 02:53:03', '2026-11-24 02:53:55'),
(4, 6, 2, '[1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19]', NULL, 0, 'finished', 2, '2026-11-25 09:34:30', '2026-11-25 09:32:38', '2026-11-25 09:34:34'),
(5, 6, 2, '[1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19]', NULL, 0, 'finished', 35, '2026-11-25 09:40:42', '2026-11-25 09:34:49', '2026-11-25 09:40:44'),
(6, 6, 2, '[1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19]', NULL, 0, 'finished', 1, '2026-11-25 22:44:00', '2026-11-25 22:43:59', '2026-11-25 22:44:05'),
(7, 6, 3, '[47]', NULL, 0, 'finished', 1, '2026-11-28 23:33:12', '2026-11-28 23:33:12', '2026-12-01 03:01:48'),
(8, 6, 2, '[1,19]', NULL, 0, 'finished', 1, '2026-12-01 03:01:48', '2026-12-01 03:01:48', '2026-12-05 12:29:46'),
(9, 6, 3, '[24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48,49,50,51,52,53,54,55,56,57,58,59,60,61,62,63,64,65,66]', NULL, 0, 'finished', 5, '2026-12-05 12:30:07', '2026-12-05 12:29:46', '2026-12-05 12:30:10'),
(10, 6, 3, '[24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48,49,50,51,52,53,54,55,56,57,58,59,60,61,62,63,64,65,66]', NULL, 0, 'finished', 9, '2026-12-05 12:35:10', '2026-12-05 12:30:26', '2026-12-05 12:35:14');

-- --------------------------------------------------------

--
-- Table structure for table `practice_session_items`
--

CREATE TABLE `practice_session_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `session_id` bigint(20) UNSIGNED NOT NULL,
  `position` int(10) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `selected_option` char(1) DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT NULL,
  `flagged` tinyint(1) NOT NULL DEFAULT 0,
  `answered_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `practice_session_items`
--

INSERT INTO `practice_session_items` (`id`, `session_id`, `position`, `question_id`, `selected_option`, `is_correct`, `flagged`, `answered_at`) VALUES
(1, 1, 1, 21, 'B', 0, 0, '2026-11-24 02:47:43'),
(2, 2, 1, 15, NULL, NULL, 1, NULL),
(3, 3, 1, 42, 'D', 0, 1, '2026-11-24 02:53:10'),
(4, 3, 2, 44, 'A', 0, 0, '2026-11-24 02:53:14'),
(5, 3, 3, 46, 'C', 0, 0, '2026-11-24 02:53:20'),
(6, 3, 4, 39, NULL, NULL, 1, NULL),
(7, 4, 1, 1, NULL, NULL, 0, NULL),
(8, 4, 2, 31, NULL, NULL, 0, NULL),
(9, 5, 1, 38, 'B', 1, 1, '2026-11-25 09:35:54'),
(10, 5, 2, 41, 'D', 1, 0, '2026-11-25 09:36:09'),
(11, 5, 3, 2, 'B', 1, 0, '2026-11-25 09:36:13'),
(12, 5, 4, 37, 'B', 0, 1, '2026-11-25 09:36:16'),
(13, 5, 5, 17, 'C', 0, 0, '2026-11-25 09:36:22'),
(14, 5, 6, 36, 'A', 0, 0, '2026-11-25 09:36:29'),
(15, 5, 7, 7, 'B', 0, 0, '2026-11-25 09:36:32'),
(16, 5, 8, 9, 'C', 0, 0, '2026-11-25 09:36:36'),
(17, 5, 9, 46, 'D', 0, 0, '2026-11-25 09:36:40'),
(18, 5, 10, 8, 'D', 0, 0, '2026-11-25 09:36:42'),
(19, 5, 11, 22, 'D', 1, 0, '2026-11-25 09:36:52'),
(20, 5, 12, 33, 'C', 1, 0, '2026-11-25 09:36:55'),
(21, 5, 13, 26, 'D', 0, 0, '2026-11-25 09:37:06'),
(22, 5, 14, 35, 'C', 0, 0, '2026-11-25 09:37:08'),
(23, 5, 15, 1, 'D', 0, 0, '2026-11-25 09:37:13'),
(24, 5, 16, 4, 'D', 0, 0, '2026-11-25 09:37:16'),
(25, 5, 17, 11, 'A', 1, 0, '2026-11-25 09:37:20'),
(26, 5, 18, 31, 'C', 1, 0, '2026-11-25 09:37:22'),
(27, 5, 19, 34, 'C', 0, 0, '2026-11-25 09:37:25'),
(28, 5, 20, 23, 'D', 0, 0, '2026-11-25 09:37:29'),
(29, 5, 21, 24, 'D', 0, 0, '2026-11-25 09:37:31'),
(30, 5, 22, 18, 'D', 1, 1, '2026-11-25 09:37:34'),
(31, 5, 23, 25, 'D', 0, 1, '2026-11-25 09:37:41'),
(32, 5, 24, 21, 'D', 0, 0, '2026-11-25 09:37:43'),
(33, 5, 25, 16, 'D', 0, 0, '2026-11-25 09:37:47'),
(34, 5, 26, 39, 'B', 0, 0, '2026-11-25 09:40:13'),
(35, 5, 27, 5, 'D', 0, 0, '2026-11-25 09:40:18'),
(36, 5, 28, 42, 'A', 1, 0, '2026-11-25 09:40:21'),
(37, 5, 29, 40, 'D', 1, 0, '2026-11-25 09:40:24'),
(38, 5, 30, 32, 'D', 0, 0, '2026-11-25 09:40:28'),
(39, 5, 31, 6, 'A', 0, 0, '2026-11-25 09:40:34'),
(40, 5, 32, 20, 'D', 1, 0, '2026-11-25 09:40:37'),
(41, 5, 33, 43, NULL, NULL, 1, NULL),
(42, 5, 34, 3, NULL, NULL, 0, NULL),
(43, 5, 35, 48, NULL, NULL, 0, NULL),
(44, 6, 1, 37, NULL, NULL, 0, NULL),
(45, 7, 1, 116, NULL, NULL, 0, NULL),
(46, 8, 1, 40, NULL, NULL, 0, NULL),
(47, 9, 1, 72, 'B', 0, 0, '2026-12-05 12:29:51'),
(48, 9, 2, 127, 'B', 0, 0, '2026-12-05 12:29:55'),
(49, 9, 3, 79, 'C', 1, 0, '2026-12-05 12:29:58'),
(50, 9, 4, 86, NULL, NULL, 1, NULL),
(51, 9, 5, 83, NULL, NULL, 0, NULL),
(52, 10, 1, 77, 'A', 0, 1, '2026-12-05 12:33:39'),
(53, 10, 2, 137, 'C', 0, 0, '2026-12-05 12:33:42'),
(54, 10, 3, 79, 'C', 1, 0, '2026-12-05 12:33:46'),
(55, 10, 4, 101, 'D', 0, 1, '2026-12-05 12:34:45'),
(56, 10, 5, 122, 'A', 1, 0, '2026-12-05 12:34:54'),
(57, 10, 6, 125, 'C', 1, 0, '2026-12-05 12:35:02'),
(58, 10, 7, 140, 'B', 0, 0, '2026-12-05 12:35:06'),
(59, 10, 8, 62, 'D', 0, 0, '2026-12-05 12:35:09'),
(60, 10, 9, 134, NULL, NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `chapter_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('mcq','cq','sq') NOT NULL,
  `mcq_kind` tinyint(3) UNSIGNED DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `link_position` smallint(5) UNSIGNED DEFAULT NULL,
  `context` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `question_text` text DEFAULT NULL,
  `option_a` text DEFAULT NULL,
  `option_b` text DEFAULT NULL,
  `option_c` text DEFAULT NULL,
  `option_d` text DEFAULT NULL,
  `correct_option` enum('A','B','C','D') DEFAULT NULL,
  `answer_text` text DEFAULT NULL,
  `answer_lines` tinyint(3) UNSIGNED DEFAULT NULL,
  `answer_style` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `difficulty` varchar(10) NOT NULL DEFAULT 'medium',
  `explanation` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `subject_id`, `chapter_id`, `type`, `mcq_kind`, `parent_id`, `link_position`, `context`, `image_path`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `answer_text`, `answer_lines`, `answer_style`, `created_at`, `updated_at`, `difficulty`, `explanation`) VALUES
(1, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, '১২% হার সরল মুনাফায় ১০,০০০ টাকার কত বছরের মুনাফা ৪৮০০ টাকা?', '২', '৪', '৮', '৮', 'B', NULL, NULL, NULL, '2026-11-12 11:42:32', '2026-11-12 11:42:32', 'medium', NULL),
(2, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'বার্ষিক ১০% মুনাফায় ৭০০ টাকার ৪ বছরের সরল মুনাফা কত?', '৩৫০ টাকা', '২৮০ টাকা', '২১০ টাকা', '১৫০ টাকা', 'B', NULL, NULL, NULL, '2026-11-12 11:44:50', '2026-11-12 11:44:50', 'medium', NULL),
(3, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, '৭০০০ টাকার ১৫% কত?', '১০৫০ টাকা', '১০৫ টাকা', '১৫ টাকা', '১.৫০ টাকা', 'A', NULL, NULL, NULL, '2026-11-12 11:48:00', '2026-11-12 11:48:00', 'medium', NULL),
(4, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'বার্ষিক ১২% মুনাফায় ৬০০০ টাকার মুনাফা ১০০০ টাকা হবে কত বছরে?', '$৩\\frac{১}{৪}$', '$১\\frac{৭}{১৮}$', '$২\\frac{১}{৪}$', '$২\\frac{১}{৫}$', 'B', NULL, NULL, NULL, '2026-11-12 11:56:19', '2026-11-12 11:56:19', 'medium', NULL),
(5, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'একটি পেন্সিল ১১ টাকায় বিক্রয় করলে ১০% লাভ হয়। পেন্সিলটির ক্রয়মূল্য কত টাকা?', '১', '১০', '১২', '২১', 'B', NULL, NULL, NULL, '2026-11-12 11:59:31', '2026-11-12 11:59:31', 'medium', NULL),
(6, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'টাকায় ৩টি দরে কলা কিনে টাকায় ২টি দরে বিক্রয় করলে শতকরা কত লাভ বা ক্ষতি হবে?', 'লাভ $৩৩\\frac{১}{৩}$%', 'ক্ষতি $৩৩\\frac{১}{৩}$%', 'লাভ ৫০%', 'ক্ষতি ৫০%', 'C', NULL, NULL, NULL, '2026-11-12 12:01:48', '2026-11-12 12:01:48', 'medium', NULL),
(7, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'কোন দ্রব্য টাকায় ৫টি দরে ক্রয় করে ৪টি দরে বিক্রয় করলে শতকরা কত লাভ হবে?', '২৫%', '২০%', '৩০%', '১৫%', 'A', NULL, NULL, NULL, '2026-11-12 12:02:41', '2026-11-12 12:02:41', 'medium', NULL),
(8, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'শতকরা বার্ষিক মুনাফার হার ১৫% থেকে হ্রাস পেয়ে ১২% হলে, ১২০০ টাকায় এক বছরে মুনাফা কত টাকা হ্রাস পাবে?', '৩৬ টাকা', '৬০ টাকা', '৭২ টাকা', '৮০ টাকা', 'A', NULL, NULL, NULL, '2026-11-12 12:03:19', '2026-11-12 12:03:19', 'medium', NULL),
(9, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, '৩৯ সংখ্যাটি নিচের কোন সংখ্যার ৬৫%?', '৫৫', '৬০', '৬৫', '১০০', 'B', NULL, NULL, NULL, '2026-11-12 12:03:34', '2026-11-12 12:03:34', 'medium', NULL),
(10, 1, 2, 'mcq', 2, NULL, NULL, 'আসল P টাকা ৮ বছরে মুনাফা আসলে দ্বিগুণ হয়। \r\n$\\\\$i. মুনাফা-আসল 2P টাকা\r\n$\\\\$ii. মুনাফা P টাকা\r\n$\\\\$iii. বার্ষিক মুনাফার হার ১২.৫%', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'ii ও iii', 'i ও iii', 'i, ii ও iii', 'D', NULL, NULL, NULL, '2026-11-12 12:06:09', '2026-11-12 12:06:09', 'medium', NULL),
(11, 1, 2, 'mcq', 2, NULL, NULL, 'সরল মুনাফা ১০% এবং আসল ২,০০০ টাকা হলে-\r\n$\\\\$i. ১ বছরের মুনাফা ২০০ টাকা\r\n$\\\\$ii. ৫ বছরে মুনাফা-আসল হবে আসলের ১ - গুণ\r\n$\\\\$iii. ৬ বছরে মুনাফা আসলের সমান হবে', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'A', NULL, NULL, NULL, '2026-11-12 12:10:46', '2026-11-12 12:10:46', 'medium', NULL),
(12, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'কোন শহরের বর্তমান জনসংখ্যা ১৫ লক্ষ এবং ঐ শহরের জনসংখ্যা বৃদ্ধির হার প্রতি হাজারে ২০ জন হলে জনসংখ্যা বৃদ্ধি হার কত?', '১.৩%', '১.৫%', '০.২%', '২%', 'D', NULL, NULL, NULL, '2026-11-12 12:13:53', '2026-11-12 12:13:53', 'medium', NULL),
(13, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'শতকরা বার্ষিক ৭ টাকা মুনাফায় ৫০০০ টাকার কত বছরের মুনাফা ২১০০ টাকা হবে?', '৩', '৪', '৮', '৬', 'B', NULL, NULL, NULL, '2026-11-12 12:19:57', '2026-11-12 12:19:57', 'medium', NULL),
(14, 1, 3, 'mcq', 1, NULL, NULL, NULL, NULL, '৪% হার মুনাফায় কোনো টাকায় ৩ বছরের মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য ৩.০৪ টাকা হলে মূলধন কত টাকা?', '৬২৫ টাকা', '৬২৬ টাকা', '৮২৫ টাকা', '৮২৬ টাকা', 'A', NULL, NULL, NULL, '2026-11-12 12:20:43', '2026-11-12 12:20:43', 'medium', NULL),
(15, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'বিক্রয় মূল্য ১৩২০ টাকা এবং ক্রয়মূল্য ১২০০ টাকা হলে, লাভ হচ্ছে-', '১.১%', '৬%', '১০%', '৬০%', 'C', NULL, NULL, NULL, '2026-11-12 12:21:08', '2026-11-12 12:21:08', 'medium', NULL),
(16, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'কোনো আসল ২০ বছরে মুনাফা-আসলে তিনগুণ হলে, মুনাফার হার কত?', '৫%', '৮%', '১০%', '১২%', 'C', NULL, NULL, NULL, '2026-11-12 12:21:38', '2026-11-12 12:21:38', 'medium', NULL),
(17, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, 'লাভ ও ক্ষতি কিসের উপর হিসাব করা হয়?', 'ক্রয়মূল্যের উপর', 'আয়ের উপর', 'বিক্রয়মূল্যের উপর', 'ব্যয়ের উপর', 'A', NULL, NULL, NULL, '2026-11-12 12:22:08', '2026-11-12 12:22:08', 'medium', NULL),
(18, 1, 2, 'mcq', 1, NULL, NULL, NULL, NULL, '১০% চক্রবৃদ্ধি মুনাফায় ২০০০ টাকায় ২ বছরের সবৃদ্ধিমূল কত টাকা?', '২০২০ টাকা', '২৪০০ টাকা', '২২০০ টাকা', '২৪২০ টাকা', 'D', NULL, NULL, NULL, '2026-11-12 12:22:36', '2026-11-12 12:22:36', 'medium', NULL),
(19, 1, 3, 'mcq', 2, NULL, NULL, 'আসলাম সাহেব বেসিক ব্যাংকে বার্ষিক শতকরা ১০ টাকা মুনাফায় ৪০,০০০ টাকা ৩ বছরের জন্য রাখলেন।', NULL, '৩ বছর পর সরল মুনাফা ও চক্রবৃদ্ধি মুনাফার পার্থক্য কত টাকা হবে?', '১২৪০ টাকা', '১৭৫১.৪৫ টাকা', '১৩৫০০ টাকা', '১৪৭৫১.৪৫ টাকা', 'B', NULL, NULL, NULL, '2026-11-12 12:23:28', '2026-11-12 12:23:28', 'medium', NULL),
(20, 1, 2, 'mcq', 2, NULL, NULL, 'বার্ষিক ৬% সরল মুনাফায় ৫,০০০ টাকা ৩ বছরের জন্য বিনিয়োগ করা হলে-\r\n$\\\\$i. মুনাফা ৯০০ টাকা\r\n$\\\\$ii. মুনাফা-আসল ৫,৯০০ টাকা\r\n$\\\\$iii. মুনাফা আসলের $\\frac{৯}{৫০}$ অংশ', NULL, 'নির্দেশ কোনটি সঠিক?', 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, NULL, NULL, '2026-11-12 12:25:27', '2026-11-12 12:25:27', 'medium', NULL),
(21, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, '৮০০০ লিটার বিশুদ্ধ পানির ওজন কত?', '১ কেজি', '৮ কেজি', '৮০০০ কেজি', '৮০০০ গ্রাম', 'C', NULL, NULL, NULL, '2026-11-12 12:37:34', '2026-11-12 12:37:34', 'medium', NULL),
(22, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, 'একটি চৌবাচ্চার দৈর্ঘ্য ৪ মিটার, প্রস্থ ৩ মিটার এবং উচ্চতা ২ মিটার। চৌবাচ্চাটিতে কত লিটার পানি ধরে?', '৯০০০', '১৮০০০', '২০০০০', '২৪০০০', 'D', NULL, NULL, NULL, '2026-11-12 12:38:17', '2026-11-12 12:38:17', 'medium', NULL),
(23, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, 'একটি আয়তক্ষেত্রের দৈর্ঘ্য ৫ মি. প্রস্থ ২ মি. হলে এর পরিসীমা কত মিটার?', '১৪', '৭', '২০', '১০', 'A', NULL, NULL, NULL, '2026-11-12 12:38:41', '2026-11-12 12:38:41', 'medium', NULL),
(24, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, '১ হেক্টর = কত একর?', '২৪৭', '২.৪৭', '২৪.৭', '১০০', 'B', NULL, NULL, NULL, '2026-11-12 12:39:17', '2026-11-12 12:39:17', 'medium', NULL),
(25, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, 'বায়ু পানির তুলনায় কত গুণ ভারী?', '০.০০১২৯', '০.০১২৯', '০.০১২৮', '০.১২৯', 'A', NULL, NULL, NULL, '2026-11-12 12:40:31', '2026-11-20 14:36:52', 'easy', NULL),
(26, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, 'বাংলাদেশে কত সালে মেট্রিক পদ্ধতি চালু হয়?', '১৯৮০', '১৯৮১', '১৯৮২', '১৯৮৩', 'C', NULL, NULL, NULL, '2026-11-12 12:40:51', '2026-11-12 12:40:51', 'medium', NULL),
(27, 1, 4, 'mcq', 2, NULL, NULL, 'একটি চৌবাচ্চায় ৭৫০০ লিটার পানি ধরে এবং চৌবাচ্চার দৈর্ঘ্য ২.৫ মিটার ও প্রস্থ ২ মিটার হলে-\n$\\\\$i. উচ্চতা ১.৫ মিটার\n$\\\\$ii. তলার ক্ষেত্রফল ৫ বর্গমিটার\n$\\\\$iii. চৌবাচ্চার আয়তন ৭.৫ ঘনমিটার', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, NULL, NULL, '2026-11-12 12:42:12', '2026-11-12 12:42:12', 'medium', NULL),
(28, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, 'কত তাপমাত্রায় ১ ঘন সে.মি. বিশুদ্ধ পানির ওজন ১ গ্রাম?', '3°C', '4°C', '4°F', '0°F', 'B', NULL, NULL, NULL, '2026-11-12 12:44:11', '2026-11-12 12:44:11', 'medium', NULL),
(29, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, '১০০ কাঠা = কত বর্গমিটার?', '৫৫৮৯', '৫৮৮৯', '৬০৯৩', '৬৬৮৯', 'D', NULL, NULL, NULL, '2026-11-12 12:44:37', '2026-11-12 12:44:37', 'medium', NULL),
(30, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, 'একটি ত্রিভুজের ভূমি ১.৫ মিটার, উচ্চতা ৮০ সে.মি. হলে, ত্রিভুজটির ক্ষেত্রফল কত বর্গমিটার?', '০.৬', '১.২', '৬০', '১২০', 'A', NULL, NULL, NULL, '2026-11-12 12:45:10', '2026-11-12 12:45:10', 'medium', NULL),
(31, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, 'এক কিলোমিটার = কত মাইল?', '১.৬১', '১.৬০৯', '০.৬২১', '০.৬১', 'C', NULL, NULL, NULL, '2026-11-12 12:45:40', '2026-11-12 12:45:40', 'medium', NULL),
(32, 1, 4, 'mcq', 2, NULL, NULL, '১ কাঠা সমান — \r\n$\\\\$i. ৭২০ বর্গফুট\r\n$\\\\$ii. ৮০ বর্গগজ\r\n$\\\\$iii. ৬৭.৮৯ বর্গমিটার (প্রায়)', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'A', NULL, NULL, NULL, '2026-11-12 12:46:36', '2026-11-12 12:46:36', 'medium', NULL),
(33, 1, 4, 'mcq', 1, NULL, NULL, NULL, NULL, 'একটি আয়তাকার ঘনবস্তুর তল কয়টি?', '২', '৪', '৬', '৮', 'C', NULL, NULL, NULL, '2026-11-12 12:46:50', '2026-11-12 12:46:50', 'medium', NULL),
(34, 1, 4, 'mcq', 2, NULL, NULL, 'সোনা পানির তুলনায় ১৯.৩ গুণ ভারী। একটি আয়তাকার সোনার বারের দৈর্ঘ্য, প্রস্থ ও উচ্চতা যথাক্রমে ৬ সে.মি., ৫ সে.মি. ও ২ সে.মি.।', NULL, 'সোনার বারের আয়তন নিচের কোনটি?', '৪০ ঘন সে.মি.', '৬০ ঘন সে.মি.', '৮০ ঘন সে.মি.', '১০০ ঘন সে.মি.', 'B', NULL, NULL, NULL, '2026-11-12 12:47:32', '2026-11-12 12:47:32', 'medium', NULL),
(35, 1, 19, 'mcq', 1, NULL, NULL, NULL, NULL, 'বৃত্তলেখ বলা হয় কোনটিকে?', 'দন্ডচিত্র', 'পাইচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'B', NULL, NULL, NULL, '2026-11-12 12:56:47', '2026-11-12 12:56:47', 'medium', NULL),
(36, 1, 19, 'mcq', 2, NULL, NULL, '৫, ৭, ৮, ৯, ১১ সংখ্যাগুলোর—\r\ni. গড় ৮\r\ni. মধ্যক ৮.৫\r\nii. প্রচুরক নেই', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'C', NULL, NULL, NULL, '2026-11-12 12:58:18', '2026-11-13 00:30:32', 'medium', NULL),
(37, 1, 19, 'mcq', 1, NULL, NULL, NULL, NULL, 'পাইচিত্রে পরিসংখ্যানিক তথ্য কত ডিগ্রি কোণের অংশ হিসেবে উপস্থাপিত হয়?', '৯০', '১৮০', '১২০', '৩৬০', 'D', NULL, NULL, NULL, '2026-11-12 12:58:56', '2026-11-12 12:58:56', 'medium', NULL),
(38, 1, 19, 'mcq', 1, NULL, NULL, NULL, NULL, 'মোট উপাত্তের সংখ্যা ৩০১টি হলে মধ্যক কততম পদের মান হবে ?', '১৪০', '১৫১', '১৫০', '১৬০', 'B', NULL, NULL, NULL, '2026-11-12 12:59:25', '2026-11-12 12:59:25', 'medium', NULL),
(39, 1, 19, 'mcq', 1, NULL, NULL, NULL, NULL, 'একটি উপাত্তের বিস্তার ৫৯ এবং শ্রেণিব্যাপ্তি ১০ হলে শ্রেণিসংখ্যা কত?', '৬', '৫', '৪', '৩', 'A', NULL, NULL, NULL, '2026-11-12 12:59:44', '2026-11-12 12:59:44', 'medium', NULL),
(40, 1, 19, 'mcq', 1, NULL, NULL, NULL, NULL, '৮, ১০, ১৭, ১৫, ১৪ সংখ্যাগুলোর গড় কত?', '১১.৪', '১২.৪', '১১.৮', '১২.৮', 'D', NULL, NULL, NULL, '2026-11-12 13:00:09', '2026-11-12 13:00:09', 'medium', NULL),
(41, 1, 19, 'mcq', 2, NULL, NULL, 'সারণি তৈরির জন্য প্রয়োজন—\r\n$\\\\$i. উপাত্তের পরিসর\r\n$\\\\$ii. শ্রেণিব্যাপ্তি\r\n$\\\\$iii. শ্রেণিসংখ্যা', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, NULL, NULL, '2026-11-12 13:00:57', '2026-11-12 13:00:57', 'medium', NULL),
(42, 1, 19, 'mcq', 1, NULL, NULL, NULL, NULL, '৮, ৭, ৬, ৬, ৪, ৫, ৩, ৯, ৬, ৯ সংখ্যাগুলোর প্রচুরক কত?', '৬', '৭', '৮', '৯', 'A', NULL, NULL, NULL, '2026-11-12 13:01:14', '2026-11-17 12:11:15', 'easy', NULL),
(43, 1, 19, 'mcq', 1, NULL, NULL, NULL, NULL, 'কোনটির জন্য অবিচ্ছিন্ন শ্রেণিব্যাপ্তির দরকার হয়?', 'পাইচিত্র', 'দন্ডচিত্র', 'আয়তলেখ', 'রেখাচিত্র', 'C', NULL, NULL, NULL, '2026-11-12 13:01:59', '2026-11-12 13:01:59', 'medium', NULL),
(44, 1, 19, 'mcq', 1, NULL, NULL, NULL, 'question-images/fQPFmyVAvkgRgz2Nz8w3OcUz.png', 'উপাত্তটির গড় কত?', '৫৮.৬৭', '৫৬.৩৩', '৬১.৬৭', '৬০.৬৭', 'B', NULL, NULL, NULL, '2026-11-12 13:13:56', '2026-11-12 13:13:56', 'medium', NULL),
(45, 1, 19, 'mcq', 1, NULL, NULL, NULL, NULL, 'সরাসরি উৎস হতে সংগৃহীত তথ্যকে কী বলে?', 'প্রাথমিক উপাত্ত', 'মাধ্যমিক উপাত্ত', 'বিন্যস্ত উপাত্ত', 'অবিন্যস্ত উপাত্ত', 'A', NULL, NULL, NULL, '2026-11-12 13:14:50', '2026-11-12 13:14:50', 'medium', NULL),
(46, 1, 19, 'mcq', 2, NULL, NULL, 'টেলিভিশন, পত্র-পত্রিকা থেকে প্রাপ্ত তথ্য—\r\ni. প্রাথমিক তথ্য\r\nii. মাধ্যমিক তথ্য\r\niii. কম নির্ভরযোগ্য', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'B', NULL, NULL, NULL, '2026-11-12 13:15:47', '2026-11-13 00:24:42', 'medium', NULL),
(47, 1, 19, 'mcq', 1, NULL, NULL, NULL, NULL, 'উপাত্তে সবচেয়ে বেশি পরিমাণে থাকা সংখ্যাটিকে কী বলা হয়?', 'গড়', 'প্রচুরক', 'মধ্যক', 'গণসংখ্যা', 'B', NULL, NULL, NULL, '2026-11-12 13:16:13', '2026-11-12 13:16:13', 'medium', NULL),
(48, 1, 19, 'mcq', 1, NULL, NULL, NULL, NULL, '১৮০ জন শিক্ষার্থীর মধ্যে গণিত বিষয়ে পছন্দ করে এমন শিক্ষার্থীদের পাইচিত্রে কোণের পরিমাণ ৩০° হলে গণিত পছন্দের শিক্ষার্থী সংখ্যা কত?', '২৫', '২০', '১৫', '১০', 'C', NULL, NULL, NULL, '2026-11-12 13:16:35', '2026-11-12 13:16:35', 'medium', NULL),
(57, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\frac{1}{4^{-x}}=64$ হলে, $x=$ কত?', '6', '3', '-12', '-4', 'B', NULL, NULL, NULL, '2026-11-14 03:56:22', '2026-11-14 03:56:41', 'medium', NULL),
(58, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\sqrt[4]{x}\\times x^{\\frac{1}{4}}$ এর মান কোনটি?', '$\\sqrt{x}$', '$x$', '$x^{\\frac{1}{4}}$', '$\\sqrt[3]{x}$', 'A', NULL, NULL, NULL, '2026-11-14 04:01:16', '2026-11-14 04:02:03', 'medium', NULL),
(59, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$(3^{-1}+9^{-1})^{-1}$ এর মান কত?', '$3$', '$3^0$', '$3^{-1}$', '$3^{-2}$', 'C', NULL, NULL, NULL, '2026-11-14 04:05:39', '2026-11-14 04:05:39', 'medium', NULL),
(60, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\sqrt[3]{x} = \\sqrt{2}$ হলে, $x$ এর মান কত?', '2', '$\\sqrt{2}$', '$2\\sqrt{2}$', '$3\\sqrt{2}$', 'C', NULL, NULL, NULL, '2026-11-14 04:08:21', '2026-11-14 04:08:21', 'medium', NULL),
(61, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\frac{1}{5^{-(x+1)}}=625$ হলে, $x$ এর মান কত?', '3', '4', '5', '6', 'C', NULL, NULL, NULL, '2026-11-14 04:09:36', '2026-11-14 04:09:36', 'medium', NULL),
(62, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\frac{4^n-1}{2^n+1}$ এর মান নিচের কোনটি?', '$2^n+1$', '$2^n-1$', '$2^{n+1}$', '$2^{n-1}$', 'B', NULL, NULL, NULL, '2026-11-14 04:11:44', '2026-11-14 04:11:44', 'medium', NULL),
(63, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, 'কোন শর্তে $x^0 = 1$ ?', '$x\\neq 0$', '$x=0$', '$x>0$', '$x<0$', 'A', NULL, NULL, NULL, '2026-11-14 04:14:10', '2026-11-14 04:14:10', 'medium', NULL),
(64, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\frac{5.3^{x+1}-14.3^x}{3^x}$ এর মান কত?', '2', '1', '-1', '-2', 'B', NULL, NULL, NULL, '2026-11-14 04:15:52', '2026-11-14 04:15:52', 'medium', NULL),
(65, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$9^{n+1} = 243$ হলে, $n=?$', '$\\frac{5}{2}$', '$\\frac{3}{2}$', '$\\frac{2}{3}$', '$\\frac{5}{9}$', 'B', NULL, NULL, NULL, '2026-11-14 04:17:42', '2026-11-14 04:17:42', 'medium', NULL),
(66, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$(\\sqrt[3]{7})^{2x-1}=(\\sqrt{7})^{x+1}$ হলে, $x$ এর মান কত?', '$\\frac{1}{7}$', '$\\frac{5}{7}$', '1', '5', 'D', NULL, NULL, NULL, '2026-11-14 04:21:18', '2026-11-17 12:10:11', 'hard', NULL),
(67, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$(50)^\\frac{1}{2}$ এর মান কত?', '$5\\sqrt{2}$', '$25\\sqrt{2}$', '$15\\sqrt{2}$', '$25$', 'A', NULL, NULL, NULL, '2026-11-14 04:22:50', '2026-11-14 04:22:50', 'medium', NULL),
(68, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\sqrt{x^{-1}y} \\sqrt{y^{-1}z} \\sqrt{z^{-1}x}$ এর মান কত?', '1', '0', '-1', '2', 'A', NULL, NULL, NULL, '2026-11-14 04:25:15', '2026-11-14 04:25:15', 'medium', NULL),
(69, 3, 32, 'mcq', 2, NULL, NULL, '$\r\ni.\\:log_9 3 = \\frac{1}{2}\\\\\r\nii.\\:4^{2x+1} = 2\\:হলে, x = -\\frac{1}{4}\\\\\r\niii.\\:(3^{-1}+6^{-1})\\:এর \\:মান \\frac{1}{2}\r\n$', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'ii ও iii', 'i ও iii', 'i, ii ও iii', 'D', NULL, NULL, NULL, '2026-11-14 04:27:59', '2026-11-14 04:51:27', 'medium', NULL),
(70, 3, 32, 'mcq', 2, NULL, NULL, '$\r\nসূচকের\\:ক্ষেত্রে -\\\\\r\ni.\\: (ab)^m = (a^m.b^m)\\\\\r\nii.\\: a^0 = 1, (a \\neq 0)\\\\\r\niii.\\: \\frac{a^m}{a^n} = a^m + a^n\r\n$', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'ii ও iii', 'i ও iii', 'i, ii ও iii', 'A', NULL, NULL, NULL, '2026-11-14 04:39:51', '2026-11-14 04:42:40', 'medium', NULL),
(71, 3, 32, 'mcq', 1, NULL, NULL, NULL, NULL, '$x^{\\frac{1}{3}}$ কে নিচের কোন আকারে লেখা যায়?', '$\\sqrt{x}$', '$\\sqrt[3]{x}$', '$\\frac{x}{3}$', '3', 'B', NULL, NULL, NULL, '2026-11-14 04:42:29', '2026-11-14 04:43:04', 'medium', NULL),
(72, 3, 32, 'mcq', 1, 75, 1, NULL, NULL, 'M এর সরল ফল নিচের কোনটি?', '$2^{m}+1$', '$2^{m}-1$', '$2^{m+1}$', '$2^{m-1}$', 'A', NULL, NULL, NULL, '2026-11-14 04:44:42', '2026-11-14 05:00:31', 'medium', NULL),
(73, 3, 32, 'mcq', 1, 75, 2, NULL, NULL, 'নিচের কোনটি $\\frac{M}{N}$ এর সরল ফল?', '$2^{m}-1$', '$2^{m}+1$', '$2^{m+1}$', '$2^{m-1}$', 'B', NULL, NULL, NULL, '2026-11-14 04:46:05', '2026-11-14 05:00:31', 'medium', NULL),
(74, 3, 32, 'mcq', 1, 75, 3, NULL, NULL, 'নিচের কোনটি  $M\\times N + R$ এর সরল ফল ?', '$4.2^{m+1}$', '$4(2^m-1)$', '$4.2^{m-1}$', '$4(2^m+1)$', 'D', NULL, NULL, NULL, '2026-11-14 04:47:33', '2026-11-14 05:00:31', 'medium', NULL),
(75, 3, 32, 'mcq', 3, NULL, NULL, 'নিচের তথ্যের সাহায্যে পরবর্তী ৩ টি প্রশ্নের উত্তর দাও।\r\n$M=\\frac{4^m-1}{2^m-1},\\: N=\\frac{4^{m+1}.4^{m-1}}{16^m}$ এবং $R=log_9 \\sqrt{3}.$', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-14 04:50:11', '2026-11-14 05:00:31', 'medium', NULL),
(76, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '$log_{2\\sqrt{2}}64$ এর মান নিচের কোনটি?', '$\\frac{1}{4}$', '1', '4', '$2\\sqrt{2}$', 'C', NULL, NULL, NULL, '2026-11-14 05:05:44', '2026-11-14 05:05:44', 'medium', NULL),
(77, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '$log_x 9 = 2,\\:x$ এর মান নিচের কোনটি?', '$\\pm2$', '$\\pm3$', '3', '18', 'C', NULL, NULL, NULL, '2026-11-14 05:10:27', '2026-11-14 05:10:27', 'medium', NULL),
(78, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '$2\\sqrt{2}$ এর 2  ভিত্তিক লগ কত?', '$\\frac{3}{2}$', '$\\frac{2}{3}$', '$\\frac{3}{4}$', '$\\frac{4}{3}$', 'A', NULL, NULL, NULL, '2026-11-14 05:11:40', '2026-11-14 05:11:40', 'medium', NULL),
(79, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '729 এর লগ 4 হলে, ভিত্তি কত?', '$6\\sqrt{3}$', '6', '$3\\sqrt{3}$', '3', 'C', NULL, NULL, NULL, '2026-11-14 05:12:31', '2026-11-14 05:12:31', 'medium', NULL),
(80, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '$log_x 16 = 2$ হলে, x এর মান কত?', '-4', '4', '$\\pm 4$', '16', 'B', NULL, NULL, NULL, '2026-11-14 05:13:12', '2026-11-17 12:12:11', 'easy', NULL),
(81, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '$log_x 400 = 4$ হয়, তবে ভিত্তি $x$ নিচের কোনটি', '$2\\sqrt{5}$', '$3\\sqrt{5}$', '$-2\\sqrt{5}$', '$\\pm 2\\sqrt{5}$', 'A', NULL, NULL, NULL, '2026-11-14 05:14:24', '2026-11-14 05:14:24', 'medium', NULL),
(82, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '144 এর $2\\sqrt{3}$ ভিত্তিক $log$ কত?', '$\\sqrt{3}$', '2', '$2\\sqrt{3}$', '4', 'D', NULL, NULL, NULL, '2026-11-14 05:16:20', '2026-11-14 05:16:20', 'medium', NULL),
(83, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '$log625-2log5 =$ কত?', '$log\\:600$', '$log\\:125$', '$log\\:25$', '$log\\:5$', 'C', NULL, NULL, NULL, '2026-11-14 05:17:19', '2026-11-14 05:17:19', 'medium', NULL),
(84, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '$p = 25q$ হলে, $log_5 p - log_5 q$ এর মান কত?', '1', '2', '5', '25', 'B', NULL, NULL, NULL, '2026-11-14 05:22:07', '2026-11-14 05:22:07', 'medium', NULL),
(85, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '$log_{49} 7 + log_{\\sqrt{7}} 7$ এর মান কত?', '$\\frac{1}{2}$', '1', '2', '$\\frac{5}{2}$', 'D', NULL, NULL, NULL, '2026-11-14 05:23:20', '2026-11-14 05:23:35', 'medium', NULL),
(86, 3, 33, 'mcq', 1, NULL, NULL, NULL, NULL, '$log_5 (\\sqrt[3]{5} . \\sqrt{5})$ এর মান কত?', '$\\frac{6}{5}$', '$\\frac{5}{6}$', '$\\frac{1}{4}$', '$\\frac{1}{6}$', 'B', NULL, NULL, NULL, '2026-11-14 05:25:36', '2026-11-14 05:25:36', 'medium', NULL),
(87, 3, 34, 'mcq', 1, NULL, NULL, NULL, NULL, '0.0000625 এর  বৈজ্ঞানিক রুপ নিচের কোনটি?', '$6.25\\times 10^5$', '$6.25\\times 10^4$', '$6.25\\times 10^{-4}$', '$6.25\\times 10^{-5}$', 'D', NULL, NULL, NULL, '2026-11-14 05:29:58', '2026-11-14 05:29:58', 'medium', NULL),
(88, 3, 34, 'mcq', 1, NULL, NULL, NULL, NULL, '0.000060302 সংখ্যাটির আদর্শ রুপ নিচের কোনটি?', '$0.60302\\times 10^{-4}$', '$6.0302\\times 10^{-5}$', '$60.302\\times 10^{-6}$', '$603.02\\times 10^{-7}$', 'B', NULL, NULL, NULL, '2026-11-14 05:32:01', '2026-11-14 05:32:01', 'medium', NULL),
(89, 3, 34, 'mcq', 1, NULL, NULL, NULL, NULL, 'একটি সংখ্যাকে $a\\times 10^n$ আকারে লেখার শর্ত কোনটি?', '$1<a<10$', '$1\\leq a<10$', '$1\\leq a\\leq 10$', '$1<a\\leq 10$', 'B', NULL, NULL, NULL, '2026-11-14 05:34:53', '2026-11-14 05:34:53', 'medium', NULL),
(90, 3, 34, 'mcq', 1, NULL, NULL, NULL, NULL, 'লগারিদমের ভিত্তি উল্লেখ না থাকলে সংখ্যার ক্ষেত্রে নিচের কোনটিকে ভিত্তি হিসেবে ধরা হয়?', '$a$', '$e$', '100', '10', 'D', NULL, NULL, NULL, '2026-11-14 05:36:56', '2026-11-14 05:37:05', 'medium', NULL),
(91, 3, 34, 'mcq', 1, NULL, NULL, NULL, NULL, 'স্বাভাবিক লগারিদম নিচের কোনটি?', '$log_5 2$', '$log_{10} e$', '$log \\pi$', '$log_e x$', 'A', NULL, NULL, NULL, '2026-11-14 05:38:10', '2026-11-14 12:32:19', 'medium', NULL),
(92, 3, 34, 'mcq', 1, NULL, NULL, NULL, NULL, '$e$ ভিত্তিক লগারিদম কোনটি?', '$log_10 e$', '$log\\:e$', '$ln\\:a$', 'কোনটিই নয়', 'C', NULL, NULL, NULL, '2026-11-14 05:40:12', '2026-11-14 12:29:08', 'medium', NULL),
(93, 3, 34, 'mcq', 1, NULL, NULL, NULL, NULL, '0.0305 এর সাধারন লগের পূর্ণক কত?', '3', '1', '$\\overline{2}$', '$\\overline{3}$', 'C', NULL, NULL, NULL, '2026-11-14 05:42:44', '2026-11-14 05:42:52', 'medium', NULL),
(94, 3, 34, 'mcq', 2, NULL, NULL, '125 এর\r\n$i.$ সাধারন লগের পূর্ণক 2\r\n$ii.$ সাধারন লগের অংশক 0.09691\r\n$iii.$ 5 ভিত্তিক লগ 3', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'ii ও iii', 'i ও iii', 'i, ii ও iii', 'D', NULL, NULL, NULL, '2026-11-14 05:46:58', '2026-11-14 05:46:58', 'medium', NULL),
(95, 3, 34, 'mcq', 2, NULL, NULL, 'একটি হাইড্রোজেন পরমানুর ব্যাসার্ধ 0.0000000037 সেমি.। সংখ্যাটির-\r\n$i.$ আদর্শ রুপ = $3.1\\times 10^{-9}$\r\n$ii.$ সাধারন লগের পূর্ণক = $\\overline{9}$\r\n$iii.$ সাধারন লগের অংশক = 0.5682', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'ii ও iii', 'i ও iii', 'i, ii ও iii', 'D', NULL, NULL, NULL, '2026-11-14 05:50:21', '2026-11-20 13:32:44', 'medium', NULL),
(96, 3, 32, 'cq', NULL, NULL, NULL, '$P = \\frac{(49)^{x+1}}{7^{(x+2)(x-1)}}$, $x\\in N$,\r\n$Q = log_{10} x + log_{10} (x-9)$', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-14 06:06:45', '2026-11-14 06:08:48', 'medium', NULL),
(98, 3, 32, 'cq', NULL, NULL, NULL, '$Q = log_{10} X + log_{10} (x-3)$ এবং\r\n$N = \\frac{7^{m+1}}{(7^m)^{m-1}}\\div \\frac{(49)^{m+1}}{(7^{m-1})^{m+1}}\\times \\sqrt[3]{7^9} $', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-14 06:55:27', '2026-11-20 13:31:30', 'hard', NULL),
(99, 3, 47, 'mcq', 1, NULL, NULL, NULL, 'question-images/URK7X1l4dG0ZeUrFpp2bkuQ1.png', '$Sin B$ এর মান কত?', '$\\frac{3}{5}$', '$\\frac{4}{5}$', '$\\frac{5}{4}$', '$\\frac{5}{3}$', 'B', NULL, NULL, NULL, '2026-11-25 23:23:48', '2026-11-25 23:23:48', 'medium', NULL),
(100, 3, 47, 'mcq', 1, NULL, NULL, NULL, 'question-images/ODurrfjMOsktW6hrBG7qTdga.png', 'উপরের চিত্রে, $tan\\theta .cot\\theta$ এর মান কত?', '8', '$2\\sqrt{2}$', '1', '$\\frac{1}{2\\sqrt{2}}$', 'C', NULL, NULL, NULL, '2026-11-25 23:32:47', '2026-11-25 23:42:15', 'medium', '$\\therefore tan\\theta = \\frac{লম্ব}{ভূমি} = \\frac{AB}{BC} = \\frac{2\\sqrt{2}}{2} = \\sqrt{2} \\\\ tan\\theta = cot\\theta =\\frac{1}{tan\\theta} = \\frac{1}{2\\sqrt{2}}\\\\\r\n\\therefore tan\\theta .cot\\theta = \\sqrt{2} .\\frac{1}{\\sqrt{2}} = 1\r\n$'),
(101, 3, 47, 'mcq', 1, NULL, NULL, NULL, 'question-images/uCFTjc1FuK8x3p9iPhSA9O5I.png', 'চিত্রের আলোকে $sin A - cos C$ এর মান কত?', '0', '$\\frac{7}{5}$', '$\\frac{1}{5}$', '$\\frac{4}{5}$', 'A', NULL, NULL, NULL, '2026-11-25 23:46:30', '2026-11-25 23:46:30', 'medium', NULL),
(102, 3, 47, 'mcq', 1, NULL, NULL, NULL, 'question-images/62CXQbF8KwibFvOwnkH899Y4.png', 'নিচের কোনটি BO এর উপর লম্ব?', 'AO', 'BO', 'AB', 'AO+BO', 'A', NULL, NULL, NULL, '2026-11-25 23:49:16', '2026-11-25 23:49:16', 'easy', NULL),
(103, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$cos 2A = 0$ হলে, $tan2A$ এর মান কত?', '0', '1', '$\\sqrt{3}$', 'অসজ্ঞায়িত', 'D', NULL, NULL, NULL, '2026-11-25 23:52:29', '2026-11-26 00:11:20', 'medium', '$cos2A = 0\\\\tan2A =\\frac{sin2A}{cos2A} =\\frac{sin2A}{0} = \\infty (অসজ্ঞায়িত)$'),
(104, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, 'যদি $tanA = \\frac{4}{3}$ হয়, তাহলে $\\sqrt{\\frac{1-sin^2A}{sin^2A}} =$ কত?', '$\\frac{3}{4}$', '$\\frac{4}{5}$', '$\\frac{5}{4}$', '$\\frac{5}{3}$', 'A', NULL, NULL, NULL, '2026-11-25 23:54:51', '2026-11-25 23:54:51', 'medium', NULL),
(105, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sin\\theta =\\frac{\\sqrt{3}}{2}$ হলে, $cot\\theta = ?$', '$\\frac{1}{\\sqrt{3}}$', '$\\frac{1}{\\sqrt{2}}$', '$\\frac{\\sqrt{3}}{2}$', '$\\sqrt{3}$', 'A', NULL, NULL, NULL, '2026-11-25 23:59:26', '2026-11-25 23:59:26', 'medium', NULL),
(106, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$0^\\circ \\leq \\theta \\leq 90^\\circ$ এর জন্য $sin\\theta$ এর সর্বনিম্ন মান কত?', '-1', '0', '1', '$\\infty$', 'B', NULL, NULL, NULL, '2026-11-26 00:06:35', '2026-11-26 00:07:25', 'medium', NULL),
(107, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$tan \\theta =\\frac{4}{5}$ হলে,$ \\frac{cosec \\theta}{cot \\theta} =$ কত?', '$\\frac{\\sqrt{41}}{4}$', '$\\frac{\\sqrt{41}}{5}$', '$\\frac{5}{\\sqrt{41}}$', '$\\frac{4}{\\sqrt{41}}$', 'B', NULL, NULL, NULL, '2026-11-26 00:09:26', '2026-11-26 00:15:34', 'medium', NULL),
(108, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sec\\theta =\\frac{a}{b}$ হলে, $cot\\theta$ এর মান কত?', '$\\frac{b}{\\sqrt{b^2-a^2}}$', '$\\frac{a}{\\sqrt{b^2-a^2}}$', '$\\frac{b}{\\sqrt{a^2-b^2}}$', '$\\frac{a}{\\sqrt{a^2-b^2}}$', 'C', NULL, NULL, NULL, '2026-11-26 00:14:38', '2026-11-26 00:15:01', 'medium', NULL),
(109, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\sqrt{\\frac{1}{sec^2A-1}}=$কত?', 'cotA', 'tanA', 'cosA', 'sinA', 'A', NULL, NULL, NULL, '2026-11-26 00:16:44', '2026-11-26 00:16:44', 'medium', NULL),
(110, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\frac{1-tan^260^\\circ}{1+sin^260^\\circ}+2sin^260^\\circ$ এর মান কত?', '-1', '$\\frac{5}{14}$', '$\\frac{1}{2}$', '1', 'B', NULL, NULL, NULL, '2026-11-26 00:18:54', '2026-11-26 00:26:25', 'medium', NULL),
(111, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sin(A-B) = \\frac{1}{2}$ এবং $B=30^\\circ$ হলে, A এর মান কত?', '$0^\\circ$', '$30^\\circ$', '$45^\\circ$', '$60^\\circ$', 'D', NULL, NULL, NULL, '2026-11-26 00:24:24', '2026-11-26 00:24:24', 'medium', NULL),
(112, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$tan\\theta =\\frac{3}{4}$ হলে, $sec^2\\theta =$ কত?', '$\\frac{9}{16}$', '$\\frac{16}{25}$', '$\\frac{25}{16}$', '$\\frac{9}{25}$', 'C', NULL, NULL, NULL, '2026-11-26 00:25:28', '2026-11-26 00:25:37', 'medium', NULL),
(113, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sec\\theta \\sqrt{1-cos^2\\theta}$ = কত?', '$sin\\theta$', '$cos\\theta$', '$tan\\theta$', '$cot\\theta$', 'C', NULL, NULL, NULL, '2026-11-26 00:30:51', '2026-11-26 00:31:15', 'easy', NULL),
(114, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sin45^\\circ = \\sqrt{2} A$ হলে A = কত?', '1', '$\\frac{1}{2}$', '$\\frac{1}{\\sqrt{2}}$', '$\\frac{1}{\\sqrt{3}}$', 'B', NULL, NULL, NULL, '2026-11-26 00:32:36', '2026-11-26 00:32:36', 'medium', NULL),
(115, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$tanA\\sqrt{1-sin^2A }= ?$', '$tanA$', '$cotA$', '$secA$', '$sinA$', 'A', NULL, NULL, NULL, '2026-11-26 00:33:26', '2026-11-26 00:36:12', 'easy', NULL),
(116, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\triangle ABC$ এর $\\angle B = 90^\\circ$ $AB=3$ সে.মি., $BC = 4$ সে.মি. হলে, $sin C$ এর মান কত?', '$\\frac{5}{3}$', '$\\frac{4}{5}$', '$\\frac{3}{4}$', '$\\frac{3}{5}$', 'D', NULL, NULL, NULL, '2026-11-26 00:35:55', '2026-11-26 00:35:55', 'medium', NULL),
(117, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sec^239^\\circ - tan^239^\\circ =$ কত?', '0', '1', '-1', '2', 'B', NULL, NULL, NULL, '2026-11-26 00:38:14', '2026-11-26 00:38:14', 'medium', NULL),
(118, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sin(90^\\circ - \\theta) = \\frac{\\sqrt{3}}{2}$ হয় তবে $\\theta$ = ?', '$30^\\circ$', '$45^\\circ$', '$60^\\circ$', '$90^\\circ$', 'A', NULL, NULL, NULL, '2026-11-26 00:39:51', '2026-11-26 00:39:51', 'medium', NULL),
(119, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, 'যদি $secA+tanA = \\sqrt{5}$ হয়, তবে $sinA$ = কত?', '$\\sqrt{5}$', '$\\frac{3}{2}$', '$\\frac{2}{3}$', '$\\frac{1}{\\sqrt{5}}$', 'C', NULL, NULL, NULL, '2026-11-26 00:44:47', '2026-11-26 00:45:00', 'medium', NULL),
(120, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sin\\theta +cos\\theta = a$ হলে, $sin^4\\theta+cos^4\\theta$ এর মান কত?', '$1+\\frac{1}{2} (a^2-1)^2$', '$1-\\frac{1}{2} (a^2-1)^2$', '$\\frac{1}{2} (a^2+1)^2$', '$\\frac{1}{2} (a^2-1)^2$', 'B', NULL, NULL, NULL, '2026-11-26 01:03:59', '2026-11-26 01:04:17', 'hard', NULL),
(121, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\frac{1}{sin\\theta} \\sqrt{cosec^2\\theta -cot^2\\theta}$ = কত?', '$sin\\theta$', '$cot\\theta$', '$cosec\\theta$', '$sin\\theta$', 'C', NULL, NULL, NULL, '2026-11-26 01:07:53', '2026-11-26 01:12:05', 'medium', NULL),
(122, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sin\\theta \\sqrt{1+tan^2\\theta}$ = কত?', '$tan\\theta$', '$sin\\theta$', '$cos\\theta$', '$sec\\theta$', 'A', NULL, NULL, NULL, '2026-11-26 01:13:03', '2026-11-26 01:13:03', 'medium', NULL),
(123, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\triangle ABC$ এর $\\angle C = 90^\\circ$ এবং $\\angle A=60^\\circ$ হলে, $\\frac{tanA-tanB}{1+tanA.tanB}$ এর মান কত?', '$\\sqrt{3}$', '1', '$\\frac{1}{\\sqrt{3}}$', '0', 'C', NULL, NULL, NULL, '2026-11-26 01:15:20', '2026-11-26 01:15:20', 'medium', NULL),
(124, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$cos\\theta \\sqrt{sec^2\\theta -1}$ = কত?', '$sin\\theta$', '$cos\\theta$', '$cot\\theta$', '$tan\\theta$', 'A', NULL, NULL, NULL, '2026-11-26 01:17:20', '2026-11-26 01:17:20', 'medium', NULL),
(125, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$tanA \\sqrt{1-sin^2A}$ = কত?', '$cosA.sinA$', '$cosA$', '$sinA$', '$cosecA$', 'C', NULL, NULL, NULL, '2026-11-26 01:18:16', '2026-11-26 01:18:16', 'medium', NULL),
(126, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$\\frac{1+tan^2\\theta}{1-sin^2\\theta}$', '$sin^4\\theta$', '$cos^4\\theta$', '$tan^4\\theta$', '$sec^4\\theta$', 'A', NULL, NULL, NULL, '2026-11-26 01:21:25', '2026-11-26 01:21:25', 'medium', NULL),
(127, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sin\\theta=\\frac{1}{2}$ হলে, $cos^2\\theta = ?$', '$\\frac{2}{\\sqrt{3}}$', '$\\frac{\\sqrt{3}}{2}$', '$\\frac{3}{4}$', '$\\frac{1}{4}$', 'C', NULL, NULL, NULL, '2026-11-26 01:23:34', '2026-11-26 01:23:34', 'medium', NULL),
(128, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$cos\\theta = \\frac{1}{2}$ হলে, $tan\\theta$ এর মান কত?', '$\\sqrt{3}$', '$\\frac{\\sqrt{3}}{2}$', '1', '$\\frac{1}{\\sqrt{3}}$', 'A', NULL, NULL, NULL, '2026-11-26 01:24:51', '2026-11-26 01:24:51', 'medium', NULL),
(129, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$xsin\\theta = y$ হলে, $cot\\theta$ এর মান কোনটি?', '$\\frac{\\sqrt{x^2-y^2}}{x}$', '$\\frac{\\sqrt{x^2-y^2}}{y}$', '$\\frac{x}{\\sqrt{x^2-y^2}}$', '$\\frac{y}{\\sqrt{x^2-y^2}}$', 'B', NULL, NULL, NULL, '2026-11-26 01:28:10', '2026-11-26 01:29:44', 'medium', NULL),
(130, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sec\\theta + tan\\theta = \\frac{7}{2}$ হলে, $sec\\theta =$ কত?', '$\\frac{45}{28}$', '$\\frac{53}{28}$', '$\\frac{45}{14}$', '$\\frac{53}{14}$', 'B', NULL, NULL, NULL, '2026-11-26 01:30:04', '2026-11-26 01:30:04', 'medium', NULL),
(131, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sin\\theta + cos\\theta = 1$ হলে, $3sin\\theta . cos\\theta$ = কত?', '0', '$\\frac{1}{3}$', '$\\frac{1}{2}$', '1', 'A', NULL, NULL, NULL, '2026-11-26 01:31:37', '2026-11-26 01:31:37', 'medium', NULL),
(132, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, 'যদি $\\frac{secx+tanx}{secx-tanx} =3$ হয়, তবে $sinx$ এর মান কত?', '$-\\frac{1}{2}$', '$\\frac{1}{2}$', '1', '2', 'B', NULL, NULL, NULL, '2026-11-26 01:38:55', '2026-11-26 01:42:46', 'hard', 'Hint: যোজন-বিয়োজন'),
(133, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sin\\theta = \\frac{y}{x}$ হলে, $cos\\theta$ =কত?', '$\\frac{\\sqrt{x^2-y^2}}{x}$', '$\\frac{x}{\\sqrt{x^2-y^2}}$', '$\\frac{y}{\\sqrt{x^2-y^2}}$', '$\\frac{\\sqrt{x^2-y^2}}{y}$', 'A', NULL, NULL, NULL, '2026-11-26 01:46:07', '2026-11-26 01:46:07', 'medium', NULL),
(134, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$4sinA=3$ হলে, $tanA$ এর মান কোনটি?', '$\\frac{\\sqrt{7}}{3}$', '$\\frac{3}{\\sqrt{7}}$', '$\\frac{4}{\\sqrt{3}}$', '$\\frac{\\sqrt{3}}{4}$', 'B', NULL, NULL, NULL, '2026-11-26 01:47:44', '2026-11-26 01:47:44', 'medium', NULL),
(135, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, 'যদি $sec\\theta + tan\\theta = \\frac{5}{2}$ হয়, তবে $sec\\theta -tan\\theta$ এর মান কত?', '$\\frac{5}{2}$', '$\\frac{3}{5}$', '$\\frac{5}{3}$', '$\\frac{2}{5}$', 'D', NULL, NULL, NULL, '2026-11-26 01:53:35', '2026-11-26 01:53:35', 'medium', NULL),
(136, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$cosec\\theta \\sqrt{sec^2\\theta -1}$ = ?', '$sec\\theta$', '$cos\\theta$', '$sin\\theta$', '$tan\\theta$', 'A', NULL, NULL, NULL, '2026-11-26 01:54:45', '2026-11-26 01:54:45', 'medium', NULL),
(137, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$cosec\\theta +cot\\theta = \\frac{3}{2}$ হলে, $cot\\theta - cosec\\theta =$ কত?', '$-\\frac{3}{2}$', '$-\\frac{2}{3}$', '$\\frac{2}{3}$', '$\\frac{3}{2}$', 'B', NULL, NULL, NULL, '2026-11-26 01:56:12', '2026-11-26 01:56:12', 'medium', NULL),
(138, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$cosecA-cotA = \\frac{1}{x}$ হলে, $cosecA+cotA =$ কত?', '$-\\frac{1}{x}$', '$\\frac{1}{x}$', '$x$', '$\\frac{x^2+1}{x}$', 'C', NULL, NULL, NULL, '2026-11-26 01:57:45', '2026-11-26 01:57:45', 'medium', NULL),
(139, 3, 47, 'mcq', 1, NULL, NULL, NULL, NULL, '$sec^2\\theta - tan^2\\theta + \\frac{1}{2}$ এর মান কত?', '$-\\frac{3}{2}$', '$-\\frac{1}{2}$', '$\\frac{1}{2}$', '$\\frac{3}{2}$', 'D', NULL, NULL, NULL, '2026-11-26 01:59:02', '2026-11-26 01:59:02', 'medium', NULL),
(140, 3, 47, 'mcq', 2, NULL, NULL, '$cot\\theta = \\sqrt{3}$ হলে-\r\ni.$tan\\theta = \\frac{1}{\\sqrt{3}}$\r\nii.$sec\\theta = 2tan \\theta$\r\niii.$4sin\\theta = \\frac{1}{cos2\\theta}$', NULL, 'নিচের কোনটি সঠিক?', 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, NULL, NULL, '2026-11-26 02:04:23', '2026-11-26 02:04:23', 'medium', NULL),
(141, 3, 47, 'mcq', 2, NULL, NULL, 'চিত্রে-\r\ni.$\\theta = 30^\\circ$\r\nii.$cos\\theta = \\frac{\\sqrt{3}}{2}$\r\niii.$1+tan^2\\theta =\\frac{4}{3}$', 'question-images/SRBETKdPIxYDPdq4phjyaY6N.png', 'নিচের কোনটি সঠিক?', 'i ও ii', 'i ও iii', 'ii ও iii', 'i, ii ও iii', 'D', NULL, NULL, NULL, '2026-11-26 02:13:04', '2026-11-26 02:13:04', 'medium', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `question_comments`
--

CREATE TABLE `question_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `chapter_id` bigint(20) UNSIGNED DEFAULT NULL,
  `source` varchar(10) NOT NULL DEFAULT 'qa',
  `body` text NOT NULL,
  `client_key` varchar(64) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'open',
  `edited_at` timestamp NULL DEFAULT NULL,
  `last_activity_at` timestamp NULL DEFAULT NULL,
  `staff_last_reply_at` timestamp NULL DEFAULT NULL,
  `student_seen_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_comments`
--

INSERT INTO `question_comments` (`id`, `user_id`, `question_id`, `chapter_id`, `source`, `body`, `client_key`, `status`, `edited_at`, `last_activity_at`, `staff_last_reply_at`, `student_seen_at`, `created_at`, `updated_at`) VALUES
(1, 6, 57, 32, 'qa', 'Latex is not working in comment inbox', 'd3cf8f49-de08-4a3b-8a23-87179e2df647', 'answered', NULL, '2026-11-29 14:13:18', '2026-11-29 14:13:18', '2026-11-29 14:13:27', '2026-11-29 14:12:49', '2026-11-29 14:13:27'),
(2, 6, 60, 32, 'qa', 'Hi', '6f71d072-57d1-46ac-b58c-52d729e402a3', 'answered', NULL, '2026-11-29 14:19:42', '2026-11-29 14:19:42', '2026-11-29 14:19:55', '2026-11-29 14:19:17', '2026-11-29 14:19:55'),
(3, 6, 98, 32, 'qa', 'Bruhhhh', '9d270744-9c4c-41b0-bae2-8be2df060ec6', 'answered', NULL, '2026-12-05 23:11:32', '2026-12-05 23:11:32', '2026-12-05 23:20:51', '2026-11-29 14:22:40', '2026-12-05 23:20:51');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('3TLXPe1Bs0qRwtozOFgQqfj7oQPb07MOEPCsZAkf', 5, '192.168.1.235', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJod3o0VFFETGZpVkNtQWxVNWNhZWt6SmNFZ0FDa1dJZllYTEx3ZzRMIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMS4yMzU6ODAwMFwvYWRtaW5cL2Rhc2hib2FyZCIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjUsInBhc3N3b3JkX2hhc2hfd2ViIjoiOWEzY2Y4NzM1YzY4NDYyN2Q1ZGUxZGQ4ZGQ5ZWM2MWNiNDQ3MDk2ZDA0ZTE3NjdmY2Q1Y2I2OTU4NTUyN2MwNyJ9', 1796665292),
('DJd9e2UEV9ZXOc80mVWIWT5r0j1qVomAFJwXKrgT', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJYOWVseHdQSkhRTWtzVWo2ZERHMktUMmY0eHMyUEdjejYxRGVaYU56IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9wYXBlciIsInJvdXRlIjpudWxsfSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NSwicGFzc3dvcmRfaGFzaF93ZWIiOiI5YTNjZjg3MzVjNjg0NjI3ZDVkZTFkZDhkZDllYzYxY2I0NDcwOTZkMDRlMTc2N2ZjZDVjYjY5NTg1NTI3YzA3In0=', 1796534734),
('oRTlEci6M95Boc8vQ5hlhFFFqnyUwkXLPI1UKWNb', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJlQ3JPSXBuMjZBcVJvM1FSbEZESG5qVkpHOWc2VldJS2I3a1FKd1lXIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zdHVkZW50XC9kYXNoYm9hcmQiLCJyb3V0ZSI6InN0dWRlbnQuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjYsInBhc3N3b3JkX2hhc2hfd2ViIjoiZWU2NzRlNDI0ZDZiMjViMzI5ZjE0MWY2Y2ZmMDhiYzIyMTQ4NjBiOGE2OTgyNjc0NDI1MzNlNDU2ODQ4MjdiZiJ9', 1796534482),
('XuENibAiU3zhjQAXq9jHG6hgXCWIayY9TvOj7YAg', 6, '192.168.1.138', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJmNHYwSWcwbVhZaU56YmhPVTliTXU5MmdNbW11MFJ2eFY1THRaZG1sIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMS4yMzU6ODAwMFwvc3R1ZGVudFwvZGFzaGJvYXJkIiwicm91dGUiOiJzdHVkZW50LmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo2LCJwYXNzd29yZF9oYXNoX3dlYiI6ImVlNjc0ZTQyNGQ2YjI1YjMyOWYxNDFmNmNmZjA4YmMyMjE0ODYwYjhhNjk4MjY3NDQyNTMzZTQ1Njg0ODI3YmYifQ==', 1796665281),
('Zza5xRzuE4CAyj6nH3PoE8EdGhdAuV5r0tWYYdhb', 5, '192.168.1.235', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJDakZ1Sml0d216UXZFeDdpNm5TOXllalFqd2pHcXRhblB6cWt0eWI2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMS4yMzU6ODAwMFwvYWRtaW5cL2NvbW1lbnRzXC8zIiwicm91dGUiOiJhZG1pbi5jb21tZW50cy5zaG93In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjUsInBhc3N3b3JkX2hhc2hfd2ViIjoiOWEzY2Y4NzM1YzY4NDYyN2Q1ZGUxZGQ4ZGQ5ZWM2MWNiNDQ3MDk2ZDA0ZTE3NjdmY2Q1Y2I2OTU4NTUyN2MwNyJ9', 1796921776);

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `class_level` tinyint(3) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `class_level`, `name`, `created_at`, `updated_at`) VALUES
(1, 8, 'Mathematics', '2026-11-11 15:50:44', '2026-11-11 15:50:44'),
(2, 9, 'Higher Mathematics', '2026-11-12 17:06:56', '2026-11-12 17:07:03'),
(3, 9, 'Mathematics', '2026-11-11 19:08:00', '2026-11-11 19:08:15'),
(4, 9, 'Physics', '2026-11-11 15:50:44', '2026-11-11 15:50:44'),
(5, 9, 'Chemistry', '2026-11-11 15:50:44', '2026-11-11 15:50:44');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'student',
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `restrict_courses` tinyint(1) NOT NULL DEFAULT 0,
  `admin_lock` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `student_id` varchar(12) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `recovery_email` varchar(255) DEFAULT NULL,
  `recovery_email_verified_at` timestamp NULL DEFAULT NULL,
  `active_session_id` varchar(100) DEFAULT NULL,
  `session_started_at` timestamp NULL DEFAULT NULL,
  `session_ip` varchar(45) DEFAULT NULL,
  `session_agent` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `status`, `permissions`, `restrict_courses`, `admin_lock`, `created_by`, `last_login_at`, `deleted_at`, `student_id`, `phone`, `phone_verified_at`, `recovery_email`, `recovery_email_verified_at`, `active_session_id`, `session_started_at`, `session_ip`, `session_agent`) VALUES
(3, 'Creeper', 'creeper@minecraft.com', NULL, '$2y$12$OZI3lg72hz3CXlzsfsPlQOx/C1cbg9SNqiAF/C73EKWn640nyty4O', NULL, '2026-11-16 03:58:10', '2026-11-22 11:37:28', 'student', 'active', NULL, 0, NULL, NULL, '2026-11-22 11:37:28', NULL, '93479883', '+8801999444555', NULL, NULL, NULL, 'C9Sgt645cMP51Z9v25NRDjtXS2hUVZlKRsqdPeqm', '2026-11-22 11:37:28', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36'),
(5, 'Admin', 'sharearislampranto@yahoo.com', NULL, '$2y$12$J.WbumTHTunatRtohty3neTDQlzDAkvRwnrwmHgQ.cp1NNgNqxcg2', NULL, '2026-11-16 13:02:23', '2026-12-10 10:51:05', 'admin', 'active', NULL, 0, 1, NULL, '2026-12-10 10:51:05', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'Steve Creeper', NULL, NULL, '$2y$12$FQdUBT.deZs5Pz1tR00REe1tSLGcTPj9Kjb8pXE9IXDU.oj.KhvBC', NULL, '2026-11-16 13:13:12', '2026-12-07 11:40:56', 'student', 'active', NULL, 0, NULL, NULL, '2026-12-07 11:40:56', NULL, '85037689', '+8801999411608', NULL, NULL, NULL, 'XuENibAiU3zhjQAXq9jHG6hgXCWIayY9TvOj7YAg', '2026-12-07 11:40:56', '192.168.1.138', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36'),
(7, 'SamAltman', 'sam@altman.com', NULL, '$2y$12$bwZMJ1NXEJnnSGbtvUHAM.soIKAmRdh3mp4bQPV5lIEio/Gwjsiom', NULL, '2026-11-16 13:15:15', '2026-11-16 13:28:13', 'moderator', 'active', '[\"questions.manage\",\"papers.generate\",\"history.view\",\"students.manage\",\"results.view\",\"results.export\"]', 1, NULL, 5, '2026-11-16 13:28:13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'Sharear Islam Pranto', NULL, NULL, '$2y$12$qa3ol9txuDa2Xffu75SdoOAQCvJkRI/9o/kBBz5KPGnzBnXBIK/4W', NULL, '2026-11-20 13:43:31', '2026-11-22 11:34:00', 'student', 'active', NULL, 0, NULL, NULL, '2026-11-22 11:34:00', NULL, '72719815', '+8801999411688', NULL, NULL, NULL, 'revoked', '2026-11-22 11:34:00', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36');

-- --------------------------------------------------------

--
-- Table structure for table `user_notifications`
--

CREATE TABLE `user_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(30) NOT NULL,
  `title` varchar(200) NOT NULL,
  `body` text DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_notifications`
--

INSERT INTO `user_notifications` (`id`, `user_id`, `type`, `title`, `body`, `url`, `read_at`, `created_at`) VALUES
(1, 6, 'exam', 'New examination: Test Examination 1', 'Opens 21 Nov 2026, 10:10 PM and closes 22 Nov 2026, 10:03 PM. Duration: 30 minutes.', '/student/exams/3', '2026-11-21 10:06:21', '2026-11-21 10:05:49'),
(2, 6, 'course', 'You were added to a course', 'General Mathematics Class 9', '/student/courses/3', '2026-11-21 10:10:34', '2026-11-21 10:09:01'),
(3, 6, 'result', 'Result ready: Test Examination 1', 'You scored 2 / 30. You can review your answers.', '/student/exams/3/review', '2026-11-21 10:28:42', '2026-11-21 10:26:52'),
(4, 3, 'exam', 'New examination: gewfwf', 'Opens 22 Nov 2026, 05:04 PM and closes 23 Nov 2026, 05:04 PM. Duration: 1 minutes.', '/student/exams/4', '2026-11-22 11:37:56', '2026-11-22 05:04:41'),
(5, 6, 'exam', 'New examination: gewfwf', 'Opens 22 Nov 2026, 05:04 PM and closes 23 Nov 2026, 05:04 PM. Duration: 1 minutes.', '/student/exams/4', '2026-11-22 05:04:49', '2026-11-22 05:04:41'),
(6, 6, 'result', 'Result ready: gewfwf', 'You scored 3 / 10. You can review your answers after the examination closes on 23 Nov 2026, 05:04 PM.', '/student/exams/4/submitted', '2026-11-22 05:05:38', '2026-11-22 05:05:18'),
(7, 3, 'result', 'Result ready: gewfwf', 'You scored 0 / 10. You can review your answers after the examination closes on 23 Nov 2026, 05:04 PM.', '/student/exams/4/submitted', '2026-11-22 11:38:10', '2026-11-22 11:38:00'),
(8, 6, 'exam', 'New examination: Model Test 1', 'Opens 26 Nov 2026, 10:49 AM and closes 26 Nov 2026, 10:52 AM. Duration: 10 minutes.', '/student/exams/5', '2026-11-25 22:50:41', '2026-11-25 22:50:31'),
(9, 6, 'result', 'Result ready: Model Test 1', 'You scored 1 / 10. You can review your answers.', '/student/exams/5/review', '2026-11-26 13:00:01', '2026-11-25 22:51:15'),
(10, 6, 'course', 'You were added to a course', 'General Mathematics Class 9', '/student/courses/3', '2026-11-26 13:00:00', '2026-11-25 23:40:04'),
(11, 3, 'exam', 'New examination: Eyye', 'Opens 27 Nov 2026, 09:30 PM and closes 28 Nov 2026, 09:30 PM. Duration: 2 minutes.', '/student/exams/6', NULL, '2026-11-27 09:31:02'),
(12, 6, 'exam', 'New examination: Eyye', 'Opens 27 Nov 2026, 09:30 PM and closes 28 Nov 2026, 09:30 PM. Duration: 2 minutes.', '/student/exams/6', '2026-11-27 09:31:11', '2026-11-27 09:31:02'),
(13, 6, 'result', 'Result ready: Eyye', 'You scored 8 / 10. You can review your answers.', '/student/exams/6/review', '2026-11-29 00:04:08', '2026-11-27 09:33:25'),
(14, 5, 'comment', 'New comment from Steve Creeper (ID 85037689)', 'Latex is not working in comment inbox', '/admin/comments/1', '2026-11-29 14:21:43', '2026-11-29 14:12:49'),
(15, 6, 'comment', 'Reply to your comment', 'fixed', '/student/inbox?open=1', '2026-11-29 14:13:26', '2026-11-29 14:13:18'),
(16, 5, 'comment', 'New comment from Steve Creeper (ID 85037689)', 'Hi', '/admin/comments/2', '2026-11-29 14:19:26', '2026-11-29 14:19:17'),
(17, 6, 'comment', 'Reply to your comment', 'latrxisnytwijoj', '/student/inbox?open=2', '2026-11-29 14:19:50', '2026-11-29 14:19:42'),
(18, 5, 'comment', 'New comment from Steve Creeper (ID 85037689)', 'Bruhhhh', '/admin/comments/3', '2026-11-29 14:22:45', '2026-11-29 14:22:40'),
(19, 6, 'comment', 'Reply to your comment', '???', '/student/inbox?open=3', '2026-11-29 14:22:55', '2026-11-29 14:22:50'),
(20, 5, 'comment', 'New message from Steve Creeper (ID 85037689)', 'Nothing', '/admin/comments/3', '2026-11-29 14:25:51', '2026-11-29 14:23:05'),
(21, 6, 'comment', 'Reply to your comment', 'lkjo', '/student/inbox?open=3', '2026-12-01 03:04:45', '2026-11-29 14:25:02'),
(22, 5, 'comment', 'New message from Steve Creeper (ID 85037689)', 'Jdjjdd', '/admin/comments/3', '2026-11-29 14:25:50', '2026-11-29 14:25:37'),
(23, 5, 'comment', 'New message from Steve Creeper (ID 85037689)', 'Hi teacher', '/admin/comments/3', '2026-12-04 10:46:46', '2026-12-04 10:44:28'),
(24, 6, 'comment', 'Reply to your comment', 'hello', '/student/inbox?open=3', '2026-12-05 12:00:46', '2026-12-04 10:45:23'),
(25, 6, 'exam', 'New examination: test', 'Opens 06 Dec 2026, 12:01 AM and closes 07 Dec 2026, 12:01 AM. Duration: 1 minutes.', '/student/exams/7', '2026-12-05 12:02:50', '2026-12-05 12:02:46'),
(26, 6, 'result', 'Result ready: test', 'You scored 3 / 10. You can review your answers.', '/student/exams/7/review', '2026-12-05 12:04:12', '2026-12-05 12:03:55'),
(27, 3, 'exam', 'New examination: test 2', 'Opens 06 Dec 2026, 12:05 AM and closes 07 Dec 2026, 12:05 AM. Duration: 30 minutes.', '/student/exams/8', NULL, '2026-12-05 12:05:54'),
(28, 6, 'exam', 'New examination: test 2', 'Opens 06 Dec 2026, 12:05 AM and closes 07 Dec 2026, 12:05 AM. Duration: 30 minutes.', '/student/exams/8', '2026-12-05 12:06:01', '2026-12-05 12:05:54'),
(29, 6, 'result', 'Result ready: test 2', 'You scored 4 / 20. You can review your answers.', '/student/exams/8/review', '2026-12-05 12:08:26', '2026-12-05 12:08:06'),
(30, 5, 'comment', 'New message from Steve Creeper (ID 85037689)', 'Hhd', '/admin/comments/3', '2026-12-05 12:37:10', '2026-12-05 12:36:55'),
(31, 6, 'comment', 'Reply to your comment', 'দ্বাদশ', '/student/inbox?open=3', '2026-12-05 23:20:58', '2026-12-05 12:37:26'),
(32, 5, 'comment', 'New message from Steve Creeper (ID 85037689)', 'Iii', '/admin/comments/3', '2026-12-05 23:11:01', '2026-12-05 12:37:38'),
(33, 6, 'comment', 'Reply to your comment', 'gg', '/student/inbox?open=3', '2026-12-05 23:20:55', '2026-12-05 23:11:33'),
(34, 3, 'exam', 'New examination: Test Examination', 'Opens 06 Dec 2026, 11:14 AM and closes 07 Dec 2026, 11:14 AM. Duration: 1 minutes.', '/student/exams/9', NULL, '2026-12-05 23:18:56'),
(35, 6, 'exam', 'New examination: Test Examination', 'Opens 06 Dec 2026, 11:14 AM and closes 07 Dec 2026, 11:14 AM. Duration: 1 minutes.', '/student/exams/9', '2026-12-05 23:19:06', '2026-12-05 23:18:56'),
(36, 6, 'result', 'Result ready: Test Examination', 'You scored 5 / 20. You can review your answers.', '/student/exams/9/review', '2026-12-05 23:20:47', '2026-12-05 23:20:13');

-- --------------------------------------------------------

--
-- Table structure for table `verification_codes`
--

CREATE TABLE `verification_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `purpose` varchar(30) NOT NULL,
  `target` varchar(255) DEFAULT NULL,
  `code_hash` varchar(64) NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_index` (`user_id`),
  ADD KEY `activity_logs_action_index` (`action`),
  ADD KEY `activity_logs_created_at_index` (`created_at`),
  ADD KEY `activity_logs_created_at_idx` (`created_at`),
  ADD KEY `activity_logs_user_id_idx` (`user_id`),
  ADD KEY `activity_logs_action_idx` (`action`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `chapters`
--
ALTER TABLE `chapters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_chapters_subject` (`subject_id`);

--
-- Indexes for table `comment_replies`
--
ALTER TABLE `comment_replies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `comment_replies_user_id_client_key_unique` (`user_id`,`client_key`),
  ADD KEY `comment_replies_comment_id_index` (`comment_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_chapter`
--
ALTER TABLE `course_chapter`
  ADD PRIMARY KEY (`course_id`,`chapter_id`),
  ADD KEY `course_chapter_chapter_id_foreign` (`chapter_id`);

--
-- Indexes for table `course_moderator`
--
ALTER TABLE `course_moderator`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_moderator_user_id_course_id_unique` (`user_id`,`course_id`),
  ADD KEY `course_moderator_course_id_foreign` (`course_id`);

--
-- Indexes for table `course_student`
--
ALTER TABLE `course_student`
  ADD PRIMARY KEY (`course_id`,`user_id`),
  ADD KEY `course_student_user_id_foreign` (`user_id`);

--
-- Indexes for table `cq_parts`
--
ALTER TABLE `cq_parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cq_parts_question` (`question_id`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exams_course_id_foreign` (`course_id`),
  ADD KEY `exams_subject_id_index` (`subject_id`),
  ADD KEY `exams_status_index` (`status`);

--
-- Indexes for table `exam_answers`
--
ALTER TABLE `exam_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `exam_answers_attempt_id_exam_question_id_unique` (`attempt_id`,`exam_question_id`),
  ADD KEY `exam_answers_exam_question_id_foreign` (`exam_question_id`);

--
-- Indexes for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `exam_attempts_exam_id_user_id_unique` (`exam_id`,`user_id`),
  ADD KEY `exam_attempts_user_id_foreign` (`user_id`),
  ADD KEY `exam_attempts_status_index` (`status`),
  ADD KEY `exam_attempts_version_status_idx` (`exam_version_id`,`status`);

--
-- Indexes for table `exam_chapters`
--
ALTER TABLE `exam_chapters`
  ADD PRIMARY KEY (`exam_id`,`chapter_id`),
  ADD KEY `exam_chapters_chapter_id_foreign` (`chapter_id`);

--
-- Indexes for table `exam_draft_questions`
--
ALTER TABLE `exam_draft_questions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `exam_draft_questions_exam_id_question_id_unique` (`exam_id`,`question_id`),
  ADD KEY `exam_draft_questions_question_id_foreign` (`question_id`);

--
-- Indexes for table `exam_events`
--
ALTER TABLE `exam_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_events_attempt_id_foreign` (`attempt_id`),
  ADD KEY `exam_events_type_index` (`type`);

--
-- Indexes for table `exam_questions`
--
ALTER TABLE `exam_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_questions_exam_version_id_position_index` (`exam_version_id`,`position`),
  ADD KEY `exam_questions_source_idx` (`source_question_id`);

--
-- Indexes for table `exam_versions`
--
ALTER TABLE `exam_versions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `exam_versions_exam_id_version_unique` (`exam_id`,`version`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `generated_papers`
--
ALTER TABLE `generated_papers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_gp_subject` (`subject_id`);

--
-- Indexes for table `generated_paper_chapters`
--
ALTER TABLE `generated_paper_chapters`
  ADD PRIMARY KEY (`paper_id`,`chapter_id`),
  ADD KEY `fk_gpc_chapter` (`chapter_id`);

--
-- Indexes for table `generated_paper_questions`
--
ALTER TABLE `generated_paper_questions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_gpq_paper_position` (`paper_id`,`position`),
  ADD KEY `fk_gpq_question` (`question_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mark_adjustments`
--
ALTER TABLE `mark_adjustments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mark_adjustments_attempt_id_foreign` (`attempt_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `papers`
--
ALTER TABLE `papers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paper_questions`
--
ALTER TABLE `paper_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paper_id` (`paper_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `practice_answers`
--
ALTER TABLE `practice_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `practice_answers_user_id_chapter_id_index` (`user_id`,`chapter_id`),
  ADD KEY `practice_answers_user_id_question_id_index` (`user_id`,`question_id`);

--
-- Indexes for table `practice_sessions`
--
ALTER TABLE `practice_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `practice_sessions_user_id_status_index` (`user_id`,`status`);

--
-- Indexes for table `practice_session_items`
--
ALTER TABLE `practice_session_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `practice_session_items_session_id_position_unique` (`session_id`,`position`),
  ADD UNIQUE KEY `practice_session_items_session_id_question_id_unique` (`session_id`,`question_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_questions_subject` (`subject_id`),
  ADD KEY `fk_questions_parent` (`parent_id`),
  ADD KEY `idx_questions_kind` (`type`,`mcq_kind`,`parent_id`),
  ADD KEY `questions_difficulty_index` (`difficulty`),
  ADD KEY `questions_chapter_type_idx` (`chapter_id`,`type`);

--
-- Indexes for table `question_comments`
--
ALTER TABLE `question_comments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `question_comments_user_id_client_key_unique` (`user_id`,`client_key`),
  ADD KEY `question_comments_status_last_activity_at_index` (`status`,`last_activity_at`),
  ADD KEY `question_comments_question_id_index` (`question_id`),
  ADD KEY `question_comments_chapter_id_index` (`chapter_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_admin_lock_unique` (`admin_lock`),
  ADD UNIQUE KEY `users_student_id_unique` (`student_id`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`),
  ADD UNIQUE KEY `users_recovery_email_unique` (`recovery_email`),
  ADD KEY `users_role_index` (`role`),
  ADD KEY `users_role_status_idx` (`role`,`status`),
  ADD KEY `users_active_session_id_index` (`active_session_id`);

--
-- Indexes for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_notifications_user_id_read_at_id_index` (`user_id`,`read_at`,`id`);

--
-- Indexes for table `verification_codes`
--
ALTER TABLE `verification_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `verification_codes_user_id_purpose_index` (`user_id`,`purpose`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=268;

--
-- AUTO_INCREMENT for table `chapters`
--
ALTER TABLE `chapters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `comment_replies`
--
ALTER TABLE `comment_replies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course_moderator`
--
ALTER TABLE `course_moderator`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cq_parts`
--
ALTER TABLE `cq_parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `exam_answers`
--
ALTER TABLE `exam_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `exam_draft_questions`
--
ALTER TABLE `exam_draft_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;

--
-- AUTO_INCREMENT for table `exam_events`
--
ALTER TABLE `exam_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `exam_questions`
--
ALTER TABLE `exam_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=211;

--
-- AUTO_INCREMENT for table `exam_versions`
--
ALTER TABLE `exam_versions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `generated_papers`
--
ALTER TABLE `generated_papers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `generated_paper_questions`
--
ALTER TABLE `generated_paper_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=425;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mark_adjustments`
--
ALTER TABLE `mark_adjustments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `papers`
--
ALTER TABLE `papers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `paper_questions`
--
ALTER TABLE `paper_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `practice_answers`
--
ALTER TABLE `practice_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `practice_sessions`
--
ALTER TABLE `practice_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `practice_session_items`
--
ALTER TABLE `practice_session_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `question_comments`
--
ALTER TABLE `question_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_notifications`
--
ALTER TABLE `user_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `verification_codes`
--
ALTER TABLE `verification_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chapters`
--
ALTER TABLE `chapters`
  ADD CONSTRAINT `fk_chapters_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comment_replies`
--
ALTER TABLE `comment_replies`
  ADD CONSTRAINT `comment_replies_comment_id_foreign` FOREIGN KEY (`comment_id`) REFERENCES `question_comments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_chapter`
--
ALTER TABLE `course_chapter`
  ADD CONSTRAINT `course_chapter_chapter_id_foreign` FOREIGN KEY (`chapter_id`) REFERENCES `chapters` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_chapter_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_moderator`
--
ALTER TABLE `course_moderator`
  ADD CONSTRAINT `course_moderator_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_moderator_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_student`
--
ALTER TABLE `course_student`
  ADD CONSTRAINT `course_student_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_student_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cq_parts`
--
ALTER TABLE `cq_parts`
  ADD CONSTRAINT `fk_cq_parts_question` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exams`
--
ALTER TABLE `exams`
  ADD CONSTRAINT `exams_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

--
-- Constraints for table `exam_answers`
--
ALTER TABLE `exam_answers`
  ADD CONSTRAINT `exam_answers_attempt_id_foreign` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_answers_exam_question_id_foreign` FOREIGN KEY (`exam_question_id`) REFERENCES `exam_questions` (`id`);

--
-- Constraints for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD CONSTRAINT `exam_attempts_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`),
  ADD CONSTRAINT `exam_attempts_exam_version_id_foreign` FOREIGN KEY (`exam_version_id`) REFERENCES `exam_versions` (`id`),
  ADD CONSTRAINT `exam_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `exam_chapters`
--
ALTER TABLE `exam_chapters`
  ADD CONSTRAINT `exam_chapters_chapter_id_foreign` FOREIGN KEY (`chapter_id`) REFERENCES `chapters` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_chapters_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exam_draft_questions`
--
ALTER TABLE `exam_draft_questions`
  ADD CONSTRAINT `exam_draft_questions_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_draft_questions_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exam_events`
--
ALTER TABLE `exam_events`
  ADD CONSTRAINT `exam_events_attempt_id_foreign` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exam_questions`
--
ALTER TABLE `exam_questions`
  ADD CONSTRAINT `exam_questions_exam_version_id_foreign` FOREIGN KEY (`exam_version_id`) REFERENCES `exam_versions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exam_versions`
--
ALTER TABLE `exam_versions`
  ADD CONSTRAINT `exam_versions_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `generated_papers`
--
ALTER TABLE `generated_papers`
  ADD CONSTRAINT `fk_gp_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`);

--
-- Constraints for table `generated_paper_chapters`
--
ALTER TABLE `generated_paper_chapters`
  ADD CONSTRAINT `fk_gpc_chapter` FOREIGN KEY (`chapter_id`) REFERENCES `chapters` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_gpc_paper` FOREIGN KEY (`paper_id`) REFERENCES `generated_papers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `generated_paper_questions`
--
ALTER TABLE `generated_paper_questions`
  ADD CONSTRAINT `fk_gpq_paper` FOREIGN KEY (`paper_id`) REFERENCES `generated_papers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_gpq_question` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mark_adjustments`
--
ALTER TABLE `mark_adjustments`
  ADD CONSTRAINT `mark_adjustments_attempt_id_foreign` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`);

--
-- Constraints for table `practice_answers`
--
ALTER TABLE `practice_answers`
  ADD CONSTRAINT `practice_answers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `practice_sessions`
--
ALTER TABLE `practice_sessions`
  ADD CONSTRAINT `practice_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `practice_session_items`
--
ALTER TABLE `practice_session_items`
  ADD CONSTRAINT `practice_session_items_session_id_foreign` FOREIGN KEY (`session_id`) REFERENCES `practice_sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `fk_questions_chapter` FOREIGN KEY (`chapter_id`) REFERENCES `chapters` (`id`),
  ADD CONSTRAINT `fk_questions_parent` FOREIGN KEY (`parent_id`) REFERENCES `questions` (`id`),
  ADD CONSTRAINT `fk_questions_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`);

--
-- Constraints for table `question_comments`
--
ALTER TABLE `question_comments`
  ADD CONSTRAINT `question_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD CONSTRAINT `user_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `verification_codes`
--
ALTER TABLE `verification_codes`
  ADD CONSTRAINT `verification_codes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
