-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 25, 2026 at 03:06 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `siparsip`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL COMMENT 'ID admin yang melakukan aksi',
  `action` varchar(50) NOT NULL COMMENT 'create, update, delete, reset_password, toggle_status',
  `target_user_id` int UNSIGNED DEFAULT NULL COMMENT 'ID user yang di-edit/hapus',
  `target_user_name` varchar(100) DEFAULT NULL COMMENT 'Nama user yang di-edit/hapus (untuk history)',
  `description` text COMMENT 'Deskripsi detail perubahan',
  `ip_address` varchar(45) DEFAULT NULL COMMENT 'IP address admin',
  `user_agent` varchar(255) DEFAULT NULL COMMENT 'Info browser & device',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='Log aktivitas admin di User Management';

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `user_id`, `action`, `target_user_id`, `target_user_name`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'create', 3, 'Pegawai Baru', 'Menambahkan user baru dengan role pegawai', '127.0.0.1', NULL, '2026-01-31 21:33:47'),
(2, 1, 'update', 2, 'Pegawai', 'Mengubah role dari pegawai menjadi admin', '127.0.0.1', NULL, '2026-01-31 21:40:34'),
(3, 1, 'reset_password', 2, 'Pegawai', 'Mereset password user', '127.0.0.1', NULL, '2026-01-31 21:40:34'),
(4, 1, 'toggle_status', 2, 'Pegawai', 'Mengubah status dari aktif menjadi nonaktif', '127.0.0.1', NULL, '2026-01-31 21:40:34'),
(5, 1, 'delete', 2, 'Pegawai', 'Menghapus user dari sistem', '127.0.0.1', NULL, '2026-01-31 21:40:34'),
(6, 1, 'create', 3, 'Pegawai 2', 'Menambahkan user baru dengan role pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 12:34:07'),
(7, 1, 'reset_password', 2, 'Pegawai', 'Mereset password user Pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 12:34:19'),
(8, 1, 'delete', 2, 'Pegawai', 'Menghapus user Pegawai dengan role pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 12:34:57'),
(9, 1, 'create', 4, 'Admin 2', 'Menambahkan user baru dengan role admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 12:39:03'),
(10, 1, 'update', 3, 'Pegawai 2', 'Mengubah email user Pegawai 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 12:52:09'),
(11, 1, 'update', 3, 'Pegawai 2', 'Mengubah email user Pegawai 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 13:40:59'),
(12, 1, 'reset_password', 3, 'Pegawai 2', 'Mereset password user Pegawai 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 13:41:11'),
(13, 1, 'update', 3, 'Pegawai 2', 'Mengubah email user Pegawai 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 16:48:49'),
(14, 1, 'update', 3, 'Pegawai 2', 'Mengubah nama, foto profil user Pegawai 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 18:03:42'),
(15, 1, 'update', 3, 'Pegawai', 'Mengubah status dari aktif ke nonaktif user Pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 18:03:59'),
(16, 1, 'update', 3, 'Pegawai', 'Mengubah nama user Pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 18:16:59'),
(17, 1, 'update', 3, 'Pegawai 1', 'Mengubah nama user Pegawai 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 18:17:04'),
(18, 1, 'update', 4, 'Admin 2', 'Mengubah nama, email, status dari aktif ke nonaktif user Admin 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-02 18:17:31'),
(19, 1, 'reset_password', 3, 'Pegawai', 'Mereset password user Pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 12:06:39'),
(20, 1, 'update', 3, 'Pegawai', 'Mengubah nama, email, status dari nonaktif ke aktif user Pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 14:03:15'),
(21, 1, 'reset_password', 3, 'Hanin Nabila', 'Mereset password user Hanin Nabila', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 14:04:03'),
(22, 1, 'reset_password', 3, 'Hanin Nabila', 'Mereset password user Hanin Nabila', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 14:21:10'),
(23, 1, 'update', 3, 'Hanin Nabila', 'Mengubah foto profil user Hanin Nabila', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 14:24:32'),
(24, 1, 'update', 4, 'Admin Cihuy', 'Mengubah status dari nonaktif ke aktif user Admin Cihuy', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 14:24:43'),
(25, 1, 'update', 4, 'Admin Cihuy', 'Mengubah nama, email, role dari admin ke pegawai user Admin Cihuy', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 14:25:05'),
(26, 1, 'update_profile', 1, 'Admin BPDAS', 'Mengubah email profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 16:09:23'),
(27, 1, 'update_profile', 1, 'Admin BPDAS', 'Mengubah nama, email profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 16:09:38'),
(28, 1, 'update', 3, 'Hanin Nabila', 'Mengubah email user Hanin Nabila', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:11:46'),
(29, 1, 'update', 3, 'Hanin Nabila', 'Mengubah nama user Hanin Nabila', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:11:52'),
(30, 1, 'reset_password', 3, 'Aez', 'Mereset password user Aez', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:12:45'),
(31, 1, 'update', 3, 'Aez', 'Mengubah nama, email user Aez', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:29:08'),
(32, 1, 'reset_password', 3, 'Hanin Nabila', 'Mereset password user Hanin Nabila. Email gagal dikirim', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:29:32'),
(33, 1, 'update', 4, 'Pegawai Cihuy', 'Mengubah status dari aktif ke nonaktif user Pegawai Cihuy', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:30:20'),
(34, 1, 'reset_password', 3, 'Hanin Nabila', 'Mereset password user Hanin Nabila. Email gagal dikirim', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:39:16'),
(35, 1, 'reset_password', 3, 'Hanin Nabila', 'Mereset password user Hanin Nabila. Email gagal dikirim', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:40:12'),
(36, 1, 'reset_password', 3, 'Hanin Nabila', 'Mereset password user Hanin Nabila. Email gagal dikirim', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:43:42'),
(37, 1, 'reset_password', 3, 'Hanin Nabila', 'Mereset password user Hanin Nabila. Email gagal dikirim', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:56:43'),
(38, 1, 'reset_password', 3, 'Hanin Nabila', 'Mereset password user Hanin Nabila. Email gagal dikirim', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 21:57:41'),
(39, 1, 'reset_password', 3, 'Hanin Nabila', 'Mereset password user Hanin Nabila (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 22:12:00'),
(40, 1, 'update', 3, 'Hanin Nabila', 'Mengubah email user Hanin Nabila', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 22:12:43'),
(41, 1, 'update', 3, 'Hanin Nabila', 'Mengubah nama user Hanin Nabila', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 22:12:57'),
(42, 1, 'reset_password', 3, 'Pegawai 2', 'Mereset password user Pegawai 2 (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-03 22:13:07'),
(43, 1, 'reset_password', 3, 'Pegawai 2', 'Mereset password user Pegawai 2 (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 00:13:32'),
(44, 1, 'reset_password', 3, 'Pegawai 2', 'Mereset password user Pegawai 2 (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 00:15:15'),
(45, 1, 'reset_password', 3, 'Pegawai 2', 'Mereset password user Pegawai 2 (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 00:22:24'),
(46, 1, 'reset_password', 3, 'Pegawai 2', 'Mereset password user Pegawai 2 (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 00:29:52'),
(47, 1, 'reset_password', 3, 'Pegawai 2', 'Mereset password user Pegawai 2 (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 01:06:20'),
(48, 1, 'reset_password', 3, 'Pegawai 2', 'Mereset password user Pegawai 2 (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 01:23:56'),
(49, 1, 'reset_password', 3, 'Pegawai 2', 'Mereset password user Pegawai 2 (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 01:25:08'),
(50, 1, 'reset_password', 3, 'Pegawai 2', 'Mereset password user Pegawai 2 (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 01:39:52'),
(51, 3, 'update_profile', 3, 'Pegawai 2', 'Mengubah email profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 01:49:39'),
(52, 3, 'update_profile', 3, 'Pegawai 2', 'Mengubah email profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 01:49:43'),
(53, 3, 'change_password', 3, 'Pegawai 2', 'Mengubah password sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 01:50:03'),
(54, 1, 'update', 3, 'Pegawai 2', 'Mengubah nama user Pegawai 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 01:50:41'),
(55, 1, 'change_password', 1, 'Admin', 'Mengubah password sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 23:33:21'),
(56, 1, 'update_profile', 1, 'Admin', 'Mengubah email profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 23:34:06'),
(57, 1, 'update', 3, 'Pegawai Stress', 'Mengubah foto profil user Pegawai Stress', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-04 23:37:59'),
(58, 1, 'update', 4, 'Pegawai Cihuy', 'Mengubah nama user Pegawai Cihuy', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 00:10:35'),
(59, 3, 'change_password', 3, 'Pegawai Stress', 'Mengubah password sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 00:39:06'),
(60, 1, 'update_profile', 1, 'Admin', 'Mengubah nama, email profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 01:28:48'),
(61, 1, 'update_profile', 1, 'Admin BPDAS', 'Mengubah nama profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 02:00:49'),
(62, 1, 'change_password', 1, 'Admin', 'Mengubah password sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 02:01:03'),
(63, 1, 'update_profile', 1, 'Admin', 'Mengubah  profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 02:01:07'),
(64, 1, 'reset_password', 4, 'Pegawai', 'Mereset password user Pegawai (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 02:01:30'),
(65, 1, 'update', 4, 'Pegawai', 'Mengubah email user Pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 02:01:43'),
(66, 1, 'update', 4, 'Pegawai', 'Mengubah nama user Pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 02:01:52'),
(67, 1, 'update', 3, 'Pegawai 2', 'Mengubah nama user Pegawai 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 02:01:57'),
(68, 4, 'change_password', 4, 'Pegawai 2', 'Mengubah password sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-05 02:03:13'),
(69, 1, 'create', 5, 'Hanin Nabila', 'Menambahkan user baru dengan role pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 00:47:33'),
(70, 1, 'update', 5, 'Hanin Nabila', 'Mengubah status dari aktif ke nonaktif user Hanin Nabila', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 00:48:18'),
(71, 1, 'reset_password', 5, 'Hanin Nabila', 'Mereset password user Hanin Nabila (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 00:49:04'),
(72, 1, 'delete', 5, 'Hanin Nabila', 'Menghapus user Hanin Nabila dengan role pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 00:49:25'),
(73, 3, 'update_profile', 3, 'Pegawai', 'Mengubah nama profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 00:57:15'),
(74, 1, 'create', 6, 'Hanin Nabila', 'Menambahkan user baru dengan role pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 01:29:59'),
(75, 1, 'delete', 4, 'Pegawai 2', 'Menghapus user Pegawai 2 dengan role pegawai', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 01:30:45'),
(76, 1, 'reset_password', 6, 'Hanin Nabila', 'Mereset password user Hanin Nabila (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 01:31:21'),
(77, 3, 'update_profile', 3, 'Ummi', 'Mengubah nama profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-09 01:41:11'),
(78, 1, 'update_profile', 1, 'Admin', 'Mengubah foto profil profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-13 19:45:53'),
(79, 1, 'update', 6, 'Hanin Nabila', 'Mengubah role dari pegawai ke admin, foto profil user Hanin Nabila', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-13 19:46:27'),
(80, 1, 'update', 3, 'Hanin Nabila', 'Mengubah nama user Hanin Nabila', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-13 19:47:07'),
(81, 1, 'reset_password', 6, 'Hanin Nabila', 'Mereset password user Hanin Nabila (manual oleh admin)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-13 19:47:13'),
(82, 6, 'change_password', 6, 'Hanin Nabila', 'Mengubah password sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', '2026-02-13 19:47:45'),
(83, 6, 'update_profile', 6, 'Hanin Nabila', 'Mengubah email profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-02-25 10:40:57'),
(84, 6, 'update_profile', 6, 'Hanin Nabila', 'Mengubah nama profil sendiri', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-02-25 10:41:36');

-- --------------------------------------------------------

--
-- Table structure for table `drpp`
--

CREATE TABLE `drpp` (
  `id` int NOT NULL,
  `no_drpp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `jml_lampiran` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `drpp`
--

INSERT INTO `drpp` (`id`, `no_drpp`, `jml_lampiran`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '00001/DRPP/693545/2025', '26 SPJ', NULL, NULL, NULL),
(2, '00002/DRPP/693545/2025', '27 SPJ', NULL, NULL, NULL),
(3, '00003/DRPP/693545/2025', '44 SPJ', NULL, NULL, NULL),
(4, '00004/DRPP/693545/2025', '34 SPJ', NULL, NULL, NULL),
(5, '00005/DRPP/693545/2025', '26 SPJ', NULL, NULL, NULL),
(6, '00006/DRPP/693545/2025', '23 SPJ', NULL, NULL, NULL),
(7, '00012/DRPP/693545/2025', '18 SPJ', NULL, NULL, NULL),
(8, '00007/DRPP/693545/2025', '6 SPJ', NULL, NULL, NULL),
(9, '00008/DRPP/693545/2025', '21 SPJ', NULL, NULL, NULL),
(10, '00009/DRPP/693545/2025', '5 SPJ', NULL, '2025-12-16 12:42:27', NULL),
(11, '00013/DRPP/693545/2025', '12 SPJ', NULL, NULL, NULL),
(12, '00014/DRPP/693545/2025', '21 SPJ', NULL, NULL, NULL),
(13, '00016/DRPP/693545/2025', '1 SPJ', NULL, NULL, NULL),
(14, '00017/DRPP/693545/2025', '26 SPJ', NULL, NULL, NULL),
(15, '00015/DRPP/693545/2025', '32 SPJ', NULL, NULL, NULL),
(16, '00018/DRPP/693545/2025', '28 SPJ', NULL, NULL, NULL),
(17, '00019/DRPP/693545/2025', '5 SPJ', NULL, NULL, NULL),
(18, '00020/DRPP/693545/2025', '6 SPJ', NULL, NULL, NULL),
(19, '00021/DRPP/693545/2025', '9 SPJ', NULL, NULL, NULL),
(20, '00022/DRPP/693545/2025', '5 SPJ', NULL, NULL, NULL),
(21, '00027/DRPP/693545/2025', '3 SPJ', NULL, NULL, NULL),
(22, '00028/DRPP/693545/2025', '6 SPJ', NULL, NULL, NULL),
(23, '00024/DRPP/693545/2025', '13 SPJ', NULL, NULL, NULL),
(24, '00025/DRPP/693545/2025', '25 SPJ', NULL, NULL, NULL),
(25, '00026/DRPP/693545/2025', '3 SPJ', NULL, NULL, NULL),
(26, '00029/DRPP/693545/2025', '4 SPJ', NULL, NULL, NULL),
(27, '00031/DRPP/693545/2025', '3 SPJ', NULL, NULL, NULL),
(28, '00032/DRPP/693545/2025', '3 SPJ', NULL, NULL, NULL),
(29, '00034/DRPP/693545/2025', '6 SPJ', NULL, NULL, NULL),
(30, '00035/DRPP/693545/2025', '5 SPJ', NULL, NULL, NULL),
(31, '00036/DRPP/693545/2025', '5 SPJ', NULL, NULL, NULL),
(32, '00039/DRPP/693545/2025', '5 SPJ', NULL, NULL, NULL),
(33, '00040/DRPP/693545/2025', '2 SPJ', NULL, '2026-02-24 11:53:21', '2026-02-24 11:53:21'),
(34, '00099/DRPP/693545/2025', '200 SPJ', '2025-12-13 15:13:34', '2025-12-13 15:14:52', '2025-12-13 15:14:52'),
(35, '00041/DRPP/693545/2025', '', '2025-12-15 05:02:11', '2025-12-15 05:08:41', '2025-12-15 05:08:41');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int NOT NULL,
  `kegiatan` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `kegiatan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Analisis Dampak (Impact Assessment) RHL', NULL, NULL, NULL),
(2, 'Bibit Produktif', NULL, NULL, NULL),
(3, 'Bimbingan Teknis Percepatan Pelaksanaan Rehab DAS 2.600 Ha', NULL, NULL, NULL),
(4, 'Dukungan Pengelolaan Pusat Persemaian', NULL, NULL, NULL),
(5, 'Kelompok Kerja Mangrove dan Forum Peduli Mangrove yang Meningkat', NULL, NULL, NULL),
(6, 'Kesekretariatan Balai', NULL, NULL, NULL),
(7, 'Langganan Daya dan Jasa', NULL, NULL, NULL),
(8, 'Layanan BMN lingkup Ditjen PDASRH', NULL, NULL, NULL),
(9, 'Monitoring dan Evaluasi Banjir dan Tanah Longsor', NULL, NULL, NULL),
(10, 'Monitoring Tata Air (SPAS)', NULL, NULL, NULL),
(11, 'Operasional Kantor', NULL, NULL, NULL),
(12, 'Pelaksanaan Keuangan dan Kepegawaian', NULL, NULL, NULL),
(13, 'Pembuatan Gully Plug', NULL, NULL, NULL),
(14, 'Pemeliharaan P2 Mangrove', NULL, NULL, NULL),
(15, 'Pemeliharaan P2 UPSA', NULL, NULL, NULL),
(16, 'Pemeliharaan Peralatan Kantor', NULL, NULL, NULL),
(17, 'Pemeliharaan RHL Mangrove P1', NULL, NULL, NULL),
(18, 'Pemeliharaan RHL P1 450 Ha', NULL, NULL, NULL),
(19, 'Pemeliharaan RHL P2 380 Ha', NULL, NULL, NULL),
(20, 'Pemeliharaan UPSA P1', NULL, NULL, NULL),
(21, 'Pengelolaan Laboraturium Kultur Jaringan', NULL, NULL, NULL),
(22, 'Pengembangan Kelembagaan/Forum Peduli DAS', NULL, NULL, NULL),
(23, 'Penyusunan Baseline/ Karakteristik DAS', NULL, NULL, NULL),
(24, 'Penyusunan Peta Dalam Rangka One Map Policy', NULL, NULL, NULL),
(25, 'Penyusunan Rancangan Teknis', NULL, NULL, NULL),
(26, 'Penyusunan RTN RH', NULL, NULL, NULL),
(27, 'Produksi dan Distribusi Bibit Berkualitas', NULL, NULL, NULL),
(28, 'Rehabilitasi Hutan dan Lahan secara Vegetatif oleh Masyarakat dan Stakeholder lainnya', NULL, NULL, NULL),
(29, 'Sosialisasi dan BIMTEK Pelaksanaan RHL oleh Anggota DPR', NULL, NULL, NULL),
(30, 'Update Peta Mangrove Nasional 2025', NULL, NULL, NULL),
(31, 'tes tes', NULL, '2026-01-22 01:58:13', '2026-01-22 01:58:13'),
(32, 'Mancing Santai', '2025-12-12 02:40:44', '2025-12-13 08:50:48', '2025-12-13 08:50:48');

-- --------------------------------------------------------

--
-- Table structure for table `kkp`
--

CREATE TABLE `kkp` (
  `id` int NOT NULL,
  `id_sd` int NOT NULL,
  `id_ppk` int NOT NULL,
  `bln_realisasi` varchar(255) NOT NULL,
  `cara_bayar` varchar(20) NOT NULL,
  `no_spj` varchar(255) NOT NULL,
  `tgl_spj` date NOT NULL,
  `akun` varchar(50) NOT NULL,
  `penerima` varchar(255) NOT NULL,
  `id_kegiatan` int NOT NULL,
  `uraian` varchar(255) NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kkp`
--

INSERT INTO `kkp` (`id`, `id_sd`, `id_ppk`, `bln_realisasi`, `cara_bayar`, `no_spj`, `tgl_spj`, `akun`, `penerima`, `id_kegiatan`, `uraian`, `jumlah`, `file_path`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 'Mei', 'SP2D', '1', '2025-05-08', '522119', 'Aris Mukti Prasetyo', 7, 'Biaya Langganan Daya dan Jasa berupa Langganan Zoom Meeting tanggal 5 Maret 2025', 2925035.00, 'uploads/spj/2025/LS/2025_KKP_1.pdf', '2026-01-31 01:09:36', '2026-02-06 08:15:45', NULL),
(2, 1, 1, 'July', 'SP2D', '8', '2025-07-01', '522119', 'AZKO Qmall Banjarbaru', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam Rangka Belanja Barang Pendukung Operasional Persemaian pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan Bean Bag Triangle 5 unit dan Kotak Kunci 3 unit. Tgl 23 Juni 2025', 2919015.00, 'uploads/spj/2025/LS/2025_KKP_8.pdf', '2026-02-06 08:28:04', '2026-02-06 08:28:04', NULL),
(3, 1, 1, 'July', 'SP2D', '6', '2025-07-01', '522119', 'PT. Gemilang Supermarket', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam Rangka Belanja Peralatan dan Mesin Ekstrakomptabel berupa Artco gerobak pasir, Apar 3,5 kg, Exhaustfan, Timbangan duduk 100kg pada tanggal 26 Juni 2025', 2919015.00, 'uploads/spj/2025/LS/2025_KKP_6.pdf', '2026-02-06 08:31:09', '2026-02-06 08:32:58', NULL),
(4, 1, 1, 'July', 'SP2D', '10', '2025-07-01', '522119', 'AZKO Qmall Banjarbaru', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam Rangka Belanja Peralatan dan Mesin Ekstrakomptabel berupa Dustbin 240L, Bar Beer Set dan Storage 5 Shelf pada tanggal 26 Juni 2025', 17125119.00, 'uploads/spj/2025/LS/2025_KKP_10.pdf', '2026-02-06 08:35:04', '2026-02-06 08:35:04', NULL),
(5, 1, 1, 'July', 'SP2D', '12', '2025-07-01', '522119', 'HCIR Informa Qmall Banjarbaru', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam Rangka Belanja Peralatan dan Mesin Ekstrakomptabel berupa Metal Desk dan Lion Banquet Chair pada tanggal 23 Juni 2025', 23550000.00, 'uploads/spj/2025/LS/2025_KKP_12.pdf', '2026-02-06 08:39:01', '2026-02-06 08:39:01', NULL),
(6, 1, 1, 'July', 'SP2D', '14', '2025-07-01', '522119', 'PT. Gemilang Supermarket', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam Rangka Belanja Barang Pendukung Operasional Persemaian pada tanggal 26 Juni 2025', 8450880.00, 'uploads/spj/2025/LS/2025_KKP_14.pdf', '2026-02-06 08:40:40', '2026-02-06 08:40:40', NULL),
(7, 1, 1, 'July', 'SP2D', '13', '2025-07-01', '522119', 'HCIR Informa Qmall Banjarbaru', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam Rangka Belanja Barang Pendukung Operasional Persemaian berupa Pedal Bin 45L dan Carpet Newport pada tanggal 23 Juni 2025', 6962000.00, 'uploads/spj/2025/LS/2025_KKP_13.pdf', '2026-02-06 08:42:47', '2026-02-06 08:42:47', NULL),
(8, 1, 1, 'July', 'SP2D', '15', '2025-07-22', '522119', 'Aris Mukti Prasetyo', 11, 'Biaya operasional kantor berupa keperluan sehari-hari perkantoran tanggal 2 Juli 2025', 10000.00, 'uploads/spj/2025/LS/2025_KKP_15.pdf', '2026-02-06 08:45:58', '2026-02-06 08:45:58', NULL),
(9, 1, 1, 'July', 'SP2D', '17', '2025-07-21', '521219', 'PT. Senwell', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka belanja barang pendukung operasional persemaian berupa bak tabur 250 pcs dan wiper 10 pcs pada tanggal 1 Juli 2025', 7294400.00, 'uploads/spj/2025/LS/2025_KKP_17.pdf', '2026-02-06 08:49:03', '2026-02-06 08:49:03', NULL),
(10, 1, 1, 'July', 'SP2D', '16', '2025-07-21', '521219', 'Setyaadin Nugroho', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka belanja barang pendukung operasional persemaian pada tanggal 1 Juli 2025', 4884599.00, 'uploads/spj/2025/LS/2025_KKP_16.pdf', '2026-02-06 08:52:26', '2026-02-06 08:52:26', NULL),
(11, 1, 1, 'Agustus', 'SP2D', '25', '2025-08-08', '521252', 'HCIR Informa Qmall Banjarbaru', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka belanja peralatan dan mesin ekstrakomptabel berupa lemari kaca 2 pcs pada tanggal 29 Juli 2025', 1998000.00, 'uploads/spj/2025/LS/2025_KKP_25.pdf', '2026-02-06 09:03:56', '2026-02-06 09:03:56', NULL),
(12, 1, 1, 'Agustus', 'SP2D', '20', '2025-08-08', '521252', 'PT. Gemilang Supermarket', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka belanja Peralatan dan Mesin Ekstrakomptabel berupa Charger Battery Aki 1 pcs pada tanggal 10 Juli 2025', 889000.00, 'uploads/spj/2025/LS/2025_KKP_20.pdf', '2026-02-06 09:05:56', '2026-02-06 09:05:56', NULL),
(13, 1, 1, 'Agustus', 'SP2D', '21', '2025-08-08', '521252', 'PT. Gemilang Supermarket', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Belanja Peralatan dan Mesin Ekskomptabel berupa Hand Blower 1 pcs pada tanggal 11 Juli 2025', 889000.00, 'uploads/spj/2025/LS/2025_KKP_21.pdf', '2026-02-06 09:07:24', '2026-02-06 09:07:24', NULL),
(14, 1, 1, 'Agustus', 'SP2D', '22', '2025-08-08', '521219', 'PT. Senwell', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka belanja barang pendukung operasional persemaian berupa container box 10 pcs dan sikat lantai 10 pcs pada tanggal 14 Juli 2025', 4047000.00, 'uploads/spj/2025/LS/2025_KKP_22.pdf', '2026-02-06 09:09:17', '2026-02-06 09:09:17', NULL),
(15, 1, 1, 'Agustus', 'SP2D', '23', '2025-08-08', '521252', 'HCIR Informa Qmall Banjarbaru', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Belanja Peralatan dan Mesin Ekskomptabel berupa Lemari Loker 4 pintu 5 pcs pada tanggal 08 Juli 2025', 4995000.00, 'uploads/spj/2025/LS/2025_KKP_23.pdf', '2026-02-06 09:10:56', '2026-02-06 09:10:56', NULL),
(16, 1, 1, 'Agustus', 'SP2D', '24', '2025-08-08', '521219', 'AZKO Qmall Banjarbaru', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka belanja barang pendukung operasional persemaian berupa Thermometer, Trolley plastic, UPS, dan Tripod lampu sorot pada tanggal 29 Juli 2025', 3344500.00, 'uploads/spj/2025/LS/2025_KKP_24.pdf', '2026-02-06 09:12:55', '2026-02-06 09:12:55', NULL),
(17, 1, 1, 'Agustus', 'SP2D', '19', '2025-08-08', '521252', 'PT. Gemilang Supermarket', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Belanja Peralatan dan Mesin Ekskomptabel berupa Cordless Impact 1 pcs dan Multitester digital 1 pcs pada tanggal 08 Juli 2025', 1292150.00, 'uploads/spj/2025/LS/2025_KKP_19.pdf', '2026-02-06 09:15:15', '2026-02-06 09:15:15', NULL),
(18, 1, 1, 'Agustus', 'SP2D', '18', '2025-08-08', '521219', 'PT. Gemilang Supermarket', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka belanja barang pendukung operasional persemaian berupa safety belt 4 pcs dan gunting bunga 9 pcs pada tanggal 8 Juli 2025', 1206400.00, 'uploads/spj/2025/LS/2025_KKP_18.pdf', '2026-02-06 09:16:42', '2026-02-06 09:16:42', NULL),
(19, 1, 1, 'Agustus', 'SP2D', '26', '2025-08-26', '521211', 'Aris Mukti Prasetyo', 11, 'Biaya operasional kantor untuk keperluan sehari-hari perkantoran berupa pembayaran tagihan Materai KKP tanggal 2 Agustus 2025', 10000.00, 'uploads/spj/2025/LS/2025_KKP_26.pdf', '2026-02-06 09:19:27', '2026-02-06 09:19:27', NULL),
(20, 1, 1, 'Agustus', 'SP2D', '33', '2025-08-05', '521252', 'PT. Gemilang Supermarket', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Belanja Peralatan dan Mesin Ekskomptabel berupa Exhaust fan Dinding sebanyak 2 pcs pada tanggal 05 Agustus 2025', 1879000.00, 'uploads/spj/2025/LS/2025_KKP_33.pdf', '2026-02-06 09:21:52', '2026-02-06 09:21:52', NULL),
(21, 1, 1, 'Agustus', 'SP2D', '31', '2025-08-12', '521252', 'PT. Gemilang Supermarket', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Belanja Peralatan dan Mesin Ekskomptabel berupa Sprayer sebanyak 8 pcs pada tanggal 12 Agustus 2025', 6952000.00, 'uploads/spj/2025/LS/2025_KKP_31.pdf', '2026-02-06 09:23:28', '2026-02-06 09:23:28', NULL),
(22, 1, 1, 'Agustus', 'SP2D', '32', '2025-08-05', '521252', 'AZKO Qmall Banjarbaru', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Belanja Peralatan dan Mesin Ekskomptabel berupa Thermos Listrik sebanyak 2 pcs pada tanggal 05 Agustus 2025', 1956902.00, 'uploads/spj/2025/LS/2025_KKP_32.pdf', '2026-02-06 09:25:11', '2026-02-06 09:25:11', NULL),
(23, 1, 1, 'Agustus', 'SP2D', '28', '2025-08-08', '521252', 'PT. Gemilang Supermarket', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Belanja Peralatan dan Mesin Ekskomptabel berupa Hot Air Gun sebanyak 1 buah tanggal 08 Agustus 2025', 425000.00, 'uploads/spj/2025/LS/2025_KKP_28.pdf', '2026-02-06 09:26:45', '2026-02-06 09:26:45', NULL),
(24, 1, 1, 'Agustus', 'SP2D', '29', '2025-08-08', '521252', 'Pondok Elektronik', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Belanja Peralatan dan Mesin Ekskomptabel berupa Dispenser sebanyak 4 pcs pada tanggal 08 Agustus 2025', 3512000.00, 'uploads/spj/2025/LS/2025_KKP_29.pdf', '2026-02-06 09:28:16', '2026-02-06 09:28:16', NULL),
(25, 1, 1, 'Agustus', 'SP2D', '30', '2025-08-12', '521252', 'AZKO Living Plaza Banjarmasin', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Belanja Peralatan dan Mesin Ekskomptabel berupa Rak Besi sebanyak 2 pcs pada tanggal 12 Agustus 2025', 1880802.00, 'uploads/spj/2025/LS/2025_KKP_30.pdf', '2026-02-06 09:29:51', '2026-02-06 09:29:51', NULL),
(26, 1, 1, 'September', 'SP2D', '34', '2025-09-29', '521211', 'Aris Mukti Prasetyo', 11, 'Biaya operasional kantor berupa keperluan sehari-hari perkantoran berupa pembayaran tagihan Materai KKP tanggal bulan September 2025', 10000.00, 'uploads/spj/2025/LS/2025_KKP_34.pdf', '2026-02-06 09:36:49', '2026-02-06 09:36:49', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ls`
--

CREATE TABLE `ls` (
  `id` int NOT NULL,
  `id_sd` int NOT NULL,
  `id_ppk` int NOT NULL,
  `bln_realisasi` varchar(255) NOT NULL,
  `cara_bayar` varchar(20) NOT NULL,
  `no_spj` varchar(255) NOT NULL,
  `tgl_spj` date NOT NULL,
  `akun` varchar(50) NOT NULL,
  `penerima` varchar(255) NOT NULL,
  `id_kegiatan` int NOT NULL,
  `uraian` varchar(255) NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ls`
--

INSERT INTO `ls` (`id`, `id_sd`, `id_ppk`, `bln_realisasi`, `cara_bayar`, `no_spj`, `tgl_spj`, `akun`, `penerima`, `id_kegiatan`, `uraian`, `jumlah`, `file_path`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 3, 'Januari', 'GU', '00054A', '2025-01-30', '524111', 'Hendry Ramadhani, S.Hut', 18, 'Biaya perjalanan dinas dalam rangka Monitoring dan Evaluasi RHL (P1) dari Banjarbaru ke Desa Sepapah, Kab. Kotabaru selama 4 (Empat) hari mulai tanggal 21 s/d 24 Januari 2025', 3112000.00, 'uploads/spj/2025/LS/PPK03/2025_LS_00054A.pdf', '2025-12-16 14:47:21', '2026-02-07 22:00:31', NULL),
(2, 1, 3, 'Februari', 'GU', '00055A', '2025-09-29', '521211', 'Maman Sudirman, S.Hut, M.M', 18, 'Perjalanan Dinas dalam Rangka Monitoring RHL P1', 2832000.00, 'uploads/spj/2025/LS/PPK03/2025_LS_00055A.pdf', '2026-02-07 20:38:41', '2026-02-07 22:09:08', NULL),
(3, 1, 3, 'April', 'GU', '00085A', '2025-05-05', '521211', 'Maman Sudirman, S.Hut, M.M', 15, 'Perjalanan Dinas Dalam Rangka Supervisi dan Monitoring RHL P2 di Desa Hinas Kiri, Kab. Hulu Sungai Tengah', 2147000.00, NULL, '2026-02-07 22:11:50', '2026-02-07 22:11:50', NULL),
(4, 2, 3, 'Juni', 'GU', '00138A', '2025-06-16', '524111', 'Sri Subagiyo, S.Hut', 3, 'Perjalanan Dinas dalam Rangka Bimbingan Teknis Rehabilitasi DAS P0 PT. Arutmin Indonesia', 1558000.00, NULL, '2026-02-07 22:15:47', '2026-02-07 22:15:47', NULL),
(5, 2, 3, 'Juni', 'GU', '00139A', '2025-06-16', '524111', 'Fayakun Saleh, S.Hut', 18, 'Perjalanan Dinas dalam Rangka Monitoring RHL P1 di Kabupaten Banjar', 2358000.00, NULL, '2026-02-07 22:18:14', '2026-02-07 22:18:14', NULL),
(6, 2, 3, 'Juli', 'GU', '00256A', '2026-08-11', '524111', 'Agus Dwi Rahmanto, S.Hut, M.Sc', 14, 'Perjalanan Dinas dalam Rangka Monitoring RHL Mangrove P2', 2147000.00, NULL, '2026-02-07 22:20:34', '2026-02-07 22:20:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2017-11-20-223112', 'Myth\\Auth\\Database\\Migrations\\CreateAuthTables', 'default', 'Myth\\Auth', 1762102370, 1);

-- --------------------------------------------------------

--
-- Table structure for table `ordner`
--

CREATE TABLE `ordner` (
  `id` int NOT NULL,
  `tahun` varchar(255) DEFAULT NULL,
  `ordner` varchar(100) DEFAULT NULL,
  `id_drpp` int DEFAULT NULL,
  `id_up` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ordner`
--

INSERT INTO `ordner` (`id`, `tahun`, `ordner`, `id_drpp`, `id_up`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '2025', NULL, 7, 1, '2026-02-07 21:31:15', '2026-02-18 20:49:14', NULL),
(2, '2025', NULL, 2, 14, '2026-02-07 21:31:33', '2026-02-07 21:31:33', NULL),
(3, '2025', NULL, 1, 2, '2026-02-07 22:28:33', '2026-02-07 22:28:33', NULL),
(4, '2025', NULL, 1, 3, '2026-02-07 22:28:42', '2026-02-07 22:28:42', NULL),
(5, '2025', NULL, 1, 4, '2026-02-07 22:28:55', '2026-02-07 22:28:55', NULL),
(6, '2025', NULL, 1, 5, '2026-02-07 22:29:08', '2026-02-07 22:29:08', NULL),
(7, '2025', NULL, 1, 6, '2026-02-09 00:44:33', '2026-02-09 00:44:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id` int NOT NULL,
  `nip` varchar(21) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id`, `nip`, `nama`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '195910241983031005', 'Abdurahman', NULL, '2025-12-18 13:06:38', NULL),
(2, '198008182010011018', 'Agus Andi Riswandi, S.Hut', '2025-12-18 13:06:15', '2025-12-18 13:09:12', NULL),
(3, '198208142000121002', 'Agus Dwi Rahmanto, S.Hut', '2025-12-18 13:15:47', '2025-12-18 13:15:47', NULL),
(4, '197003022006041 001', 'Abdul Bari', '2026-02-08 01:51:34', '2026-02-08 01:51:34', NULL),
(5, '198502272015021002', 'Abdul Ghapur, S. Si', '2026-02-08 01:51:57', '2026-02-08 01:51:57', NULL),
(6, '196307291990121001', 'A .Syafaruddin, SP', '2026-02-08 01:52:16', '2026-02-08 01:52:16', NULL),
(7, '196405251989031005', 'Agus Nurdiyanto', '2026-02-08 01:52:44', '2026-02-08 01:52:44', NULL),
(8, '197805092006042002', 'Anita Andyani, S. Hut', '2026-02-08 01:53:03', '2026-02-08 01:53:49', NULL),
(9, '196212311991021009', 'Anwar Rasyid, S.Hut', '2026-02-08 01:53:19', '2026-02-08 01:53:56', NULL),
(10, '197102032006042025', 'Ariani, SP', '2026-02-08 01:54:20', '2026-02-08 01:54:20', NULL),
(11, '195904141992031003', 'Bambang Puji Harianto, S.Hut', '2026-02-08 01:55:32', '2026-02-08 01:55:32', NULL),
(12, '196405311994031001', 'Bambang Suratno, SP', '2026-02-08 01:55:49', '2026-02-08 01:55:49', NULL),
(13, '196201081994031001', 'Beddu Rahman', '2026-02-08 01:56:15', '2026-02-08 01:56:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ppk`
--

CREATE TABLE `ppk` (
  `id` int NOT NULL,
  `kd_ppk` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `keterangan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ppk`
--

INSERT INTO `ppk` (`id`, `kd_ppk`, `keterangan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'PPK01', 'SBTU', NULL, '2025-12-18 13:00:34', NULL),
(2, 'PPK02', 'PEVDAS', NULL, NULL, NULL),
(3, 'PPK03', 'RHL', NULL, '2025-12-13 14:29:51', NULL),
(4, 'PPK04', 'PKDAS', NULL, NULL, NULL),
(5, 'PPK05', 'Persemaian Permanen', '2025-12-13 13:50:26', '2025-12-16 12:41:39', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sd`
--

CREATE TABLE `sd` (
  `id` int NOT NULL,
  `kd_sd` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `keterangan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sd`
--

INSERT INTO `sd` (`id`, `kd_sd`, `keterangan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'RM', 'Rupiah Murni', NULL, '2026-02-04 13:05:56', NULL),
(2, 'PNP', 'Penerimaan Negara Bukan Pajak', NULL, '2025-12-18 11:17:16', NULL),
(3, 'SP2D', 'tesss', '2026-02-09 01:27:39', '2026-02-13 19:49:52', '2026-02-13 19:49:52');

-- --------------------------------------------------------

--
-- Table structure for table `up_tup`
--

CREATE TABLE `up_tup` (
  `id` int NOT NULL,
  `id_sd` int NOT NULL,
  `id_ppk` int NOT NULL,
  `id_drpp` int NOT NULL,
  `bln_realisasi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `cara_bayar` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `no_spj` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tgl_spj` date NOT NULL,
  `akun` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `penerima` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `id_kegiatan` int NOT NULL,
  `uraian` text NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `up_tup`
--

INSERT INTO `up_tup` (`id`, `id_sd`, `id_ppk`, `id_drpp`, `bln_realisasi`, `cara_bayar`, `no_spj`, `tgl_spj`, `akun`, `penerima`, `id_kegiatan`, `uraian`, `jumlah`, `file_path`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 1, 'Maret', 'GU', '1', '2025-02-24', '522113', 'Rizalu Mustaqim', 7, 'Biaya Daya dan Jasa Pembayaran Rekening PDAM No. 06002860 dan No. 07000330 untuk bulan Desember tahun 2024 dan Januari 2025', 8516500.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_1.pdf', NULL, '2026-01-30 06:09:07', NULL),
(2, 1, 1, 1, 'Maret', 'GU', '2', '2025-02-24', '522112', 'Rizalu Mustaqim', 7, 'Biaya Daya dan Jasa Pembayaran Rekening Telkom No. 05114772627, No. 05114781694, No. 05114772397, No. 161204287232, No. 161204231290 untuk bulan Desember tahun 2024 dan Januari 2025', 2135002.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_2.pdf', NULL, '2026-02-13 20:58:32', NULL),
(3, 1, 1, 1, 'Maret', 'GU', '3', '2025-02-28', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional kantor berupa keperluan sehari-hari perkantoran tanggal 19 Februari 2025', 461000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_3.pdf', NULL, '2026-02-13 20:58:39', NULL),
(4, 1, 1, 1, 'Maret', 'GU', '4', '2025-02-28', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional kantor berupa keperluan sehari-hari perkantoran tanggal 8 Januari dan 6 Februari 2025', 720000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_4.pdf', NULL, '2025-12-14 17:42:55', NULL),
(5, 1, 1, 1, 'Maret', 'GU', '5', '2025-02-28', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional kantor berupa keperluan sehari-hari perkantoran tanggal 3 & 11 Februari 2025', 442000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_5.pdf', NULL, '2026-02-13 20:58:48', NULL),
(6, 1, 1, 1, 'Maret', 'GU', '6', '2025-02-28', '521211', 'Susi Rosana', 11, 'Biaya Operasional kantor berupa keperluan sehari-hari perkantoran tanggal 16 Januari 2025', 240000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_6.pdf', NULL, '2026-02-13 20:59:00', NULL),
(7, 1, 1, 1, 'Maret', 'GU', '7', '2025-02-28', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional kantor berupa keperluan sehari-hari perkantoran tanggal 15 & 24 Januari 2025', 516000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_7.pdf', '2025-12-14 17:56:08', '2025-12-14 17:56:08', NULL),
(8, 1, 1, 1, 'Maret', 'GU', '8', '2025-02-28', '521211', 'Srie Endah Listiani', 11, 'Biaya operasional kantor berupa sehari-hari perkantoran tanggal 6 januari 2025', 204000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_8.pdf', '2025-12-15 04:30:54', '2025-12-15 04:30:54', NULL),
(9, 1, 1, 1, 'Maret', 'GU', '9', '2025-02-28', '521211', 'Srie Endah Listiani', 11, 'Biaya operasional kantor berupa sehari-hari perkantoran tanggal 2 januari dan 3 Februari 2025', 220000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_9.pdf', '2025-12-15 09:59:42', '2026-02-13 20:59:15', NULL),
(10, 1, 1, 1, 'Maret', 'GU', '10', '2025-02-28', '521211', 'Rini Puspita Wardhani, A.Md', 11, 'Biaya Operasional kantor berupa keperluan sehari-hari perkantoran tanggal 2 Januari 2025', 35000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_10.pdf', '2025-12-16 02:21:37', '2026-02-13 20:59:26', NULL),
(11, 1, 1, 1, 'Maret', 'GU', '11', '2025-02-28', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional kantor berupa keperluan sehari-hari perkantoran tanggal 26 Februari 2025', 216000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_11.pdf', '2025-12-17 03:30:46', '2026-02-06 07:27:27', NULL),
(12, 1, 1, 1, 'Maret', 'GU', '12', '2025-02-28', '521211', 'Aryani Novita Sari, S.M', 11, 'Biaya Operasional kantor berupa keperluan sehari-hari perkantoran tanggal 21 Januari 2025', 150000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_12.pdf', '2025-12-17 03:32:00', '2026-02-22 21:17:46', NULL),
(13, 1, 1, 1, 'Maret', 'GU', '13', '2025-02-28', '521211', 'Aryani Novita Sari, S.M', 11, 'Biaya Operasional kantor berupa keperluan sehari-hari perkantoran tanggal 17 Januari 2025', 171000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_13.pdf', '2026-01-25 17:02:57', '2026-02-22 21:18:13', NULL),
(14, 1, 1, 2, 'Maret', 'GU', '27', '2025-02-28', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF Berupa Pengisian Bahan Bakar Tanggal 03 Februari 2025', 700000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_27.pdf', '2026-02-06 07:39:47', '2026-02-13 21:00:01', NULL),
(15, 1, 1, 1, 'Maret', 'GU', '14', '2025-02-28', '521114', 'Susi Rosana', 11, 'Biaya Operasional kantor berupa Pengiriman Surat Dinas Tanggal 08, 30 Januari 2025 dan 11 Februari 2025', 42400.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_14.pdf', '2026-02-06 07:41:18', '2026-02-13 21:00:37', NULL),
(16, 1, 1, 1, 'Maret', 'GU', '15', '2025-02-28', '521114', 'Susi Rosana', 11, 'Biaya Operasional kantor berupa Pengiriman Surat Dinas Tanggal 31 Januari dan 18 Februari 2025', 150000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_15.pdf', '2026-02-08 23:21:38', '2026-02-13 21:01:20', NULL),
(17, 1, 1, 1, 'Maret', 'GU', '16', '2025-02-28', '521114', 'Susi Rosana', 11, 'Biaya Operasional kantor berupa Pengiriman Surat Dinas Tanggal 25 Februari 2025', 29000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_16.pdf', '2026-02-08 23:25:15', '2026-02-08 23:25:15', NULL),
(18, 1, 1, 1, 'Maret', 'GU', '17', '2025-02-28', '523121', 'Aris Mukti Prasetyo', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 01 dan 22 Februari 2025', 1507045.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_17.pdf', '2026-02-08 23:27:03', '2026-02-13 21:01:39', NULL),
(19, 1, 1, 1, 'Maret', 'GU', '18', '2025-02-28', '523121', 'M. Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF berupa Pengisian Bahan Bakar Tanggal 22 Januari 2025 dan 06 Februari 2025', 1380100.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_18.pdf', '2026-02-08 23:28:20', '2026-02-13 21:03:26', NULL),
(20, 1, 1, 1, 'Maret', 'GU', '19', '2025-02-28', '524111', 'Yuliyanto Syahid, S. Hut, M. Si', 11, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi dari Banjarbaru ke BPDAS Kahayan, Palangkaraya selama 2 hari mulai tanggal 6 s/d 7 Januari 2025', 2137814.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_19.pdf', '2026-02-08 23:30:31', '2026-02-13 21:03:49', NULL),
(21, 1, 1, 1, 'Maret', 'GU', '20', '2025-02-28', '524111', 'Ir. Supriyanto Sukmo Sejati, M. Si', 11, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi dari Banjarbaru ke BPDAS Kahayan, Palangkaraya selama 2 hari mulai tanggal 6 s/d 7 Januari 2025', 1068000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_20.pdf', '2026-02-08 23:31:40', '2026-02-13 21:04:11', NULL),
(22, 1, 1, 1, 'Maret', 'GU', '21', '2025-02-28', '524111', 'Widiya Ningsih, S. Hut', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi dari Banjarbaru ke Jakarta selama 3 hari mulai tanggal 9 s/d 11 Januari 2025', 6366116.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_21.pdf', '2026-02-08 23:32:43', '2026-02-13 21:04:37', NULL),
(23, 1, 1, 1, 'Maret', 'GU', '22', '2025-02-28', '524111', 'Rahmat Razali, SP, M. Sc', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi dari Banjarbaru ke Jakarta selama 3 hari mulai tanggal 9 s/d 11 Januari 2025', 6178896.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_22.pdf', '2026-02-08 23:33:35', '2026-02-13 21:06:04', NULL),
(24, 1, 1, 1, 'Maret', 'GU', '23', '2025-02-28', '524111', 'Aryani Novita Sari, S.M', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi dari Banjarbaru ke Jakarta selama 3 hari mulai tanggal 9 s/d 11 Januari 2025', 4743396.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_23.pdf', '2026-02-08 23:34:44', '2026-02-22 21:17:28', NULL),
(25, 1, 1, 1, 'Maret', 'GU', '24', '2025-02-28', '524111', 'Ir. Supriyanto Sukmo Sejati, M. Si', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi dari Banjarbaru ke Jakarta selama 3 hari mulai tanggal 9 s/d 11 Januari 2025', 3585200.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_24.pdf', '2026-02-08 23:35:50', '2026-02-13 21:06:30', NULL),
(26, 1, 1, 1, 'Maret', 'GU', '25', '2025-02-28', '524111', 'Muhammad Agus Akhirudin', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi Kegiatan Rehabilitasi DAS dari Banjarbaru ke Prov. Kalimantan Timur selama 3 hari mulai tanggal 12 s/d 14 Februari 2025', 3380959.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_25.pdf', '2026-02-08 23:37:05', '2026-02-13 21:06:47', NULL),
(27, 1, 1, 1, 'Maret', 'GU', '26', '2025-02-28', '524111', 'Rahmat Razali, SP, M. Sc', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi Kegiatan Rehabilitasi DAS dari Banjarbaru ke Prov. Kalimantan Timur selama 3 hari mulai tanggal 12 s/d 14 Februari 2025', 2109000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_26.pdf', '2026-02-08 23:38:29', '2026-02-08 23:38:29', NULL),
(28, 1, 1, 2, 'Maret', 'GU', '28', '2025-03-12', '523121', 'Aris Mukti Prasetyo', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC Berupa Pengisian Bahan Bakar Tanggal 15 Februari 2025', 600000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_28.pdf', '2026-02-08 23:40:26', '2026-02-08 23:43:57', NULL),
(29, 1, 1, 2, 'Maret', 'GU', '29', '2025-03-12', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan AC tanggal 8 Januari 2025', 400000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_29.pdf', '2026-02-08 23:41:42', '2026-02-13 21:07:07', NULL),
(30, 1, 1, 2, 'Maret', 'GU', '30', '2025-03-12', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan CCTV tanggal 6 Januari 2025', 400000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_30.pdf', '2026-02-08 23:43:15', '2026-02-13 21:07:26', NULL),
(31, 1, 1, 2, 'Maret', 'GU', '31', '2025-03-12', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan Printer Canon tanggal 2 Januari 2025', 515000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_31.pdf', '2026-02-08 23:45:10', '2026-02-16 07:20:29', NULL),
(32, 1, 1, 2, 'Maret', 'GU', '32', '2025-03-12', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan AC tanggal 3 Maret 2025', 600000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_32.pdf', '2026-02-08 23:46:17', '2026-02-13 21:08:06', NULL),
(33, 1, 1, 2, 'Maret', 'GU', '33', '2025-03-12', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan CCTV tanggal 3 Februari 2025', 300000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_33.pdf', '2026-02-08 23:47:29', '2026-02-16 13:27:33', NULL),
(34, 1, 1, 2, 'Maret', 'GU', '34', '2025-03-12', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan Printer Epson tanggal 15 Januari 2025', 260000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_34.pdf', '2026-02-08 23:48:52', '2026-02-08 23:48:52', NULL),
(35, 1, 1, 1, 'Maret', 'GU', '35', '2025-03-12', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan Printer Canon tanggal 22 Januari 2025', 200000.00, 'uploads/spj/2025/DRPP-00001/2025_UpTup_35.pdf', '2026-02-08 23:49:44', '2026-02-13 21:05:25', NULL),
(36, 1, 1, 2, 'Maret', 'GU', '36', '2025-03-12', '521832', 'Fatikha Kirana Gita Fadani, A.Md', 11, 'Biaya Belanja Barang Persediaan lainnya berupa ATK dan Bahan Komputer tanggal 4 Februari 2025', 595000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_36.pdf', '2026-02-08 23:51:01', '2026-02-13 21:02:25', NULL),
(37, 1, 1, 2, 'Maret', 'GU', '37', '2025-03-12', '521832', 'Fatikha Kirana Gita Fadani, A.Md', 11, 'Biaya Belanja Barang Persediaan lainnya berupa ATK dan Bahan Komputer tanggal 5 Maret 2025', 1316000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_37.pdf', '2026-02-08 23:52:03', '2026-02-13 21:02:47', NULL),
(38, 1, 1, 2, 'Maret', 'GU', '38', '2025-03-12', '521832', 'Fatikha Kirana Gita Fadani, A.Md', 11, 'Biaya Belanja Barang Persediaan lainnya berupa ATK dan Bahan Komputer tanggal 8 Februari 2025', 87000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_38.pdf', '2026-02-08 23:53:07', '2026-02-13 21:03:03', NULL),
(39, 1, 1, 2, 'Maret', 'GU', '39', '2025-03-12', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 26 Januari 2025', 272000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_39.pdf', '2026-02-08 23:55:55', '2026-02-13 21:04:52', NULL),
(40, 1, 1, 2, 'Maret', 'GU', '40', '2025-03-12', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Garden No Polisi DA 1754 PF Berupa Pengisian Bahan Bakar Tanggal 14 dan 31 Januari 2025', 1200000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_40.pdf', '2026-02-08 23:57:56', '2026-02-08 23:57:56', NULL),
(41, 1, 1, 2, 'Maret', 'GU', '41', '2025-03-12', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Garden No Polisi DA 1882 WC Berupa Pengisian Bahan Bakar Tanggal 06 dan 27 Februari 2025', 1400001.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_41.pdf', '2026-02-08 23:59:29', '2026-02-08 23:59:29', NULL),
(42, 1, 1, 2, 'Maret', 'GU', '42', '2025-03-13', '524111', 'Rahmat Razali, SP,M.Sc', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi Kegiatan Perencanaan Pelaksanaan RHL (P0) Tahun 2025 dari Banjarbaru ke Jakarta selama 3 hari mulai tanggal 19 s/d 21 Februari 2025', 8253392.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_42.pdf', '2026-02-09 00:39:40', '2026-02-13 21:13:34', NULL),
(43, 1, 1, 2, 'Maret', 'GU', '43', '2025-03-13', '524111', 'Ir. Supriyanto Sukmo Sejati, M.Si', 11, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P1 dari Banjarbaru ke Desa Sepapah Kabupaten Kotabaru selama 3 hari mulai tanggal 18 s/d 20 Februari 2025', 3325916.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_43.pdf', '2026-02-09 01:21:51', '2026-02-13 22:05:26', NULL),
(44, 1, 1, 2, 'Maret', 'GU', '44', '2025-03-13', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1346 PV Berupa Pengisian Bahan Bakar Tanggal 05, 06, 11, 13, 19, 26 dan 27 Februari 2025', 850000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_44.pdf', '2026-02-13 21:16:56', '2026-02-16 13:27:21', NULL),
(45, 1, 1, 2, 'Maret', 'GU', '45', '2025-03-14', '521211', 'Susi Rosana', 6, 'Biaya Belanja Bahan Pengadaan Laporan Tanggal 15, 24 Januari 2025 dan 25 Februari 2025', 108000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_45.pdf', '2026-02-13 21:19:24', '2026-02-13 21:19:24', NULL),
(46, 1, 1, 2, 'Maret', 'GU', '46', '2025-03-14', '523121', 'Aris Mukti Prasetyo', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1005 RA Berupa Pengisian Bahan Bakar Tanggal 30 Januari 2025', 100000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_46.pdf', '2026-02-13 21:20:51', '2026-02-13 21:20:51', NULL),
(47, 1, 1, 2, 'Maret', 'GU', '47', '2025-03-14', '523121', 'Nuning Elmayani', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC Berupa Pengisian Bahan Bakar Tanggal 14 Januari 2025', 400000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_47.pdf', '2026-02-13 21:22:20', '2026-02-13 21:22:20', NULL),
(48, 1, 1, 2, 'Maret', 'GU', '48', '2025-03-14', '521832', 'Fatikha Kirana Gita Fadani, A.Md', 11, 'Biaya Belanja Barang Persediaan Lainnya berupa Pengadaan ATK dan Bahan Komputer tanggal 13 Maret 2025', 446000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_48.pdf', '2026-02-13 21:23:37', '2026-02-13 21:23:37', NULL),
(49, 1, 1, 2, 'Maret', 'GU', '49', '2025-03-14', '522112', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Daya dan Jasa Pembayaran Rekening Telkom No. 05114772627, No.05114781694, No. 05114772397, No. 161204287232 untuk bulan Februari 2025', 634044.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_49.pdf', '2026-02-13 21:24:55', '2026-02-13 21:24:55', NULL),
(50, 1, 1, 2, 'Maret', 'GU', '50', '2025-03-14', '522113', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Daya dan Jasa Pembayaran Rekening PDAM No. 06002860 dan No. 07000330 untuk bulan Februari 2025', 4724000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_50.pdf', '2026-02-13 21:53:47', '2026-02-13 21:53:47', NULL),
(51, 1, 1, 2, 'Maret', 'GU', '51', '2025-03-14', '522112', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Langganan Daya dan Jasa berupa Pembayaran Internet PLN Icon Plus ID pelanggan 311290002613 bulan Januari dan Februari 2025', 13875000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_51.pdf', '2026-02-13 21:55:40', '2026-02-13 21:55:40', NULL),
(52, 1, 1, 2, 'Maret', 'GU', '52', '2025-03-18', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Service Tanggal 17 Maret 2025', 4500000.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_52.pdf', '2026-02-13 21:57:12', '2026-02-13 21:57:12', NULL),
(53, 1, 1, 2, 'Maret', 'GU', '53', '2025-03-18', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Service & Sparepart Tanggal 13 Maret 2025', 3355190.00, 'uploads/spj/2025/DRPP-00002/2025_UpTup_53.pdf', '2026-02-13 21:58:04', '2026-02-13 21:58:04', NULL),
(54, 1, 1, 4, 'April', 'GU', '54', '2025-03-21', '521114', 'Susi Rosana', 11, 'Biaya Operasional Kantor berupa Pengiriman Surat Dinas tanggal 19 Maret 2025', 7000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_54.pdf', '2026-02-13 22:10:03', '2026-02-13 22:10:03', NULL),
(57, 1, 1, 4, 'April', 'GU', '55', '2025-03-21', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF Berupa Pengisian Bahan Bakar Tanggal 14 Maret 2025', 600000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_55.pdf', '2026-02-16 07:45:24', '2026-02-16 08:16:44', NULL),
(58, 1, 1, 4, 'April', 'GU', '56', '2025-03-21', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC Berupa Pengisian Bahan Bakar Tanggal 10 Maret 2025', 700000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_56.pdf', '2026-02-16 08:17:47', '2026-02-16 08:17:47', NULL),
(59, 1, 1, 4, 'April', 'GU', '57', '2025-03-21', '521832', 'Fatikha Kirana Gita Fadani, A.Md', 11, 'Biaya Belanja Barang Persediaan Lainnya berupa Pengadaan ATK dan Bahan Komputer Tanggal 13 Maret 2025', 1355000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_57.pdf', '2026-02-16 08:18:57', '2026-02-16 08:18:57', NULL),
(60, 1, 1, 4, 'April', 'GU', '58', '2025-03-21', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan sehari-hari perkantoran tanggal 12 Maret 2025', 869500.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_58.pdf', '2026-02-16 08:20:04', '2026-02-16 08:20:04', NULL),
(61, 1, 1, 4, 'April', 'GU', '59', '2025-03-21', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan sehari-hari tanggal 18 Maret 2025', 150000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_59.pdf', '2026-02-16 08:21:23', '2026-02-16 08:21:23', NULL),
(62, 1, 1, 4, 'April', 'GU', '60', '2025-03-21', '521211', 'Susi Rosana', 11, 'Biaya Operasional Kantor berupa Keperluan sehari-hari tanggal 17 Maret 2025', 120000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_60.pdf', '2026-02-16 08:23:17', '2026-02-16 08:23:17', NULL),
(63, 1, 1, 4, 'April', 'GU', '61', '2025-03-21', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan sehari-hari tanggal 10 Maret 2025', 55000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_61.pdf', '2026-02-16 08:24:35', '2026-02-16 08:24:35', NULL),
(64, 1, 1, 4, 'April', 'GU', '62', '2025-03-21', '521211', 'Muhammad Agus Akhirudin', 11, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P1 dari Banjarbaru ke Desa Sepapah Kabupaten Kotabaru selama 3 hari mulai tanggal 18 s/d 20 Februari 2025', 1840000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_62.pdf', '2026-02-16 08:26:02', '2026-02-16 08:26:02', NULL),
(65, 1, 1, 4, 'April', 'GU', '63', '2025-03-21', '524111', 'Ir. Supriyanto Sukmo Sejati, M.Si', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi Kegiatan Rehabilitasi DAS dari Banjarbaru ke Prov. Kalimantan Timur selama 3 hari mulai tanggal 12 s/d 14 Februari 2025', 2109000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_63.pdf', '2026-02-16 08:27:47', '2026-02-16 08:27:47', NULL),
(66, 1, 1, 4, 'April', 'GU', '64', '2025-03-21', '523111', 'Perdana Eka Putra', 11, 'Biaya Pemeliharaan Gedung dan Bangunan Kantor berupa biaya belanja pemeliharaan Gedung Bertingkat brp pemeliharaan, pemeriksaan, dan perbaikan atap gedung I dan Gedung II sesuai SPK.3/BPDAS.BRT/TU/KAP.3/1/2025 Tanggal 17 Januari 2025', 3500000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_64.pdf', '2026-02-16 08:42:46', '2026-02-16 08:53:58', NULL),
(67, 1, 1, 4, 'April', 'GU', '65', '2025-03-21', '522119', 'Susi Rosana', 7, 'Biaya Langganan Daya dan Jasa Lainnya berupa Pembayaran Langganan Web Hosting tanggal 21 Maret 2025', 1254300.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_65.pdf', '2026-02-16 08:42:46', '2026-02-16 08:54:18', NULL),
(68, 1, 1, 4, 'April', 'GU', '66', '2025-03-24', '522112', 'Fatikha Kirana Gita Fadani', 7, 'Biaya Langganan Daya dan Jasa berupa Pembayaran Internet PLN Icon Plus ID pelanggan 311290002613 bulan Maret 2025', 6105000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_66.pdf', '2026-02-16 08:52:36', '2026-02-16 10:45:02', NULL),
(69, 1, 1, 4, 'April', 'GU', '67', '2025-04-11', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 21 Maret 2025', 6421780.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_67.pdf', '2026-02-16 08:52:36', '2026-02-16 10:45:25', NULL),
(70, 1, 1, 4, 'April', 'GU', '68', '2025-04-11', '523121', 'Mayang Putri Liyani', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 8526 PQ berupa Pembelian Sparepart Tanggal 25 Maret 2025', 3300000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_68.pdf', '2026-02-16 08:52:36', '2026-02-16 10:45:56', NULL),
(71, 1, 1, 4, 'April', 'GU', '69', '2025-04-11', '521114', 'Susi Rosana', 11, 'Biaya Operasional Kantor berupa Pengiriman Surat Dinas tanggal 24 Maret 2025', 55000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_69.pdf', '2026-02-16 08:52:36', '2026-02-16 10:46:24', NULL),
(72, 1, 1, 4, 'April', 'GU', '114', '2025-04-17', '523121', 'Aris Mukti Prasetyo', 16, 'Biaya Pemeliharaan kendaraan dinas Roda 4 No Polisi DA 1005 RA berupa Pengisian Bahan Bakar Tanggal 11 April 2025', 200000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_114.pdf', '2026-02-16 09:10:25', '2026-02-16 10:46:47', NULL),
(73, 1, 1, 4, 'April', 'GU', '115', '2025-04-17', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan untuk Pemeliharaan Alat Elektronik Lainnya Tanggal 12 April 2025', 700000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_115.pdf', '2026-02-16 09:10:25', '2026-02-16 10:47:07', NULL),
(74, 1, 1, 4, 'April', 'GU', '116', '2025-04-17', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 8769 PN berupa Pembayaran Pajak Tahunan Kendaraan Bermotor Tanggal 14 April 2025', 1664800.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_116.pdf', '2026-02-16 09:10:25', '2026-02-16 10:48:24', NULL),
(75, 1, 1, 4, 'April', 'GU', '117', '2025-04-17', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 10 April 2025', 870000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_117.pdf', '2026-02-16 09:10:25', '2026-02-16 10:48:50', NULL),
(76, 1, 1, 4, 'April', 'GU', '118', '2025-04-17', '523111', 'Perdana Eka Putra', 11, 'Biaya Pemeliharaan Gedung dan Bangunan berupa Perbaikan Jaringan Listrik dan Titik Lampu Tanggal 9 April 2025', 400000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_118.pdf', '2026-02-16 09:10:25', '2026-02-16 10:49:11', NULL),
(77, 1, 1, 4, 'April', 'GU', '119', '2025-04-17', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan AC tanggal 14 April 2025', 500000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_119.pdf', '2026-02-16 09:10:25', '2026-02-16 10:49:28', NULL),
(78, 1, 1, 4, 'April', 'GU', '120', '2025-04-17', '523121', 'Syaiful Rakhman', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1815 PS berupa Pengisian Bahan Bakar Tanggal 14 April 2025', 200000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_120.pdf', '2026-02-16 09:10:25', '2026-02-16 10:52:14', NULL),
(79, 1, 1, 4, 'April', 'GU', '121', '2025-04-17', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 14 April 2025', 600000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_121.pdf', '2026-02-16 09:10:25', '2026-02-16 10:55:10', NULL),
(80, 1, 1, 4, 'April', 'GU', '122', '2025-04-17', '523111', 'Perdana Eka Putra', 11, 'Biaya Pemeliharaan Gedung dan Bangunan Kantor tanggal 25 Maret 2025', 450000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_122.pdf', '2026-02-16 09:10:25', '2026-02-16 10:55:30', NULL),
(81, 1, 1, 4, 'April', 'GU', '123', '2025-04-17', '523111', 'Perdana Eka Putra', 11, 'Biaya Pemeliharaan Gedung dan Bangunan Kantor tanggal 15 April 2025', 358000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_123.pdf', '2026-02-16 09:10:25', '2026-02-16 10:55:51', NULL),
(82, 1, 1, 4, 'April', 'GU', '124', '2025-04-17', '523121', 'Syaiful Rakhman', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1346 PV berupa Pengisian Bahan Bakar Tanggal 15 April 2025', 200000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_124.pdf', '2026-02-16 09:10:25', '2026-02-16 10:54:48', NULL),
(83, 1, 1, 4, 'April', 'GU', '125', '2025-04-17', '522113', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Daya dan Jasa Pembayaran Rekening PDAM No. 06002860 dan No. 07000330 untuk bulan April 2025', 3884000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_125.pdf', '2026-02-16 09:44:31', '2026-02-16 10:54:29', NULL),
(84, 1, 1, 4, 'April', 'GU', '126', '2025-04-17', '522112', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Daya dan Jasa Pembayaran Rekening Telkom No. 05114772627, No. 05114781694, No. 05114772397, No. 161204287232 untuk bulan April 2025', 634044.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_126.pdf', '2026-02-16 09:44:31', '2026-02-16 10:54:12', NULL),
(85, 1, 1, 4, 'April', 'GU', '143', '2025-04-22', '522112', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Langganan Daya dan Jasa berupa Pembayaran Internet PLN Icon Plus ID pelanggan 311290002613 bulan April 2025', 6105000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_143.pdf', '2026-02-16 09:44:31', '2026-02-16 10:53:57', NULL),
(86, 1, 1, 4, 'April', 'GU', '144', '2025-04-22', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1346 PV berupa Penggantian Oli Tanggal 17 April 2025', 350000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_144.pdf', '2026-02-16 09:44:31', '2026-02-16 10:53:34', NULL),
(87, 1, 1, 4, 'April', 'GU', '145', '2025-04-22', '523121', 'Aris Mukti Prasetyo', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1005 RA berupa Pengisian Bahan Bakar Tanggal 21 April 2025', 175000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_145.pdf', '2026-02-16 09:44:31', '2026-02-16 10:52:51', NULL),
(88, 1, 1, 4, 'April', 'GU', '146', '2025-04-22', '523121', 'Aris Mukti Prasetyo', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1005 RA berupa Penggantian Oli Tanggal 17 April 2025', 525000.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_146.pdf', '2026-02-16 09:44:31', '2026-02-16 10:51:51', NULL),
(89, 1, 1, 4, 'April', 'GU', '147', '2025-04-22', '521114', 'Susi Rosana', 11, 'Biaya Operasional Kantor berupa Pengiriman Surat Dinas tanggal 17 April 2025', 4900.00, 'uploads/spj/2025/DRPP-00004/2025_UpTup_147.pdf', '2026-02-16 09:44:31', '2026-02-16 10:51:18', NULL),
(90, 1, 1, 3, 'April', 'GU', '70', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pembersihan dan Penataan Areal Persemaian sesuai SPK Nomor : SPK.08/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025 Tanggal 08 Januari 2025', 475000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_70.pdf', '2026-02-16 09:55:43', '2026-02-16 10:50:46', NULL),
(91, 1, 1, 3, 'April', 'GU', '71', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pencampuran Media 10x15 sesuai SPK Nomor: SPK.01/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025', 190000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_71.pdf', '2026-02-16 09:55:43', '2026-02-16 10:50:28', NULL),
(92, 1, 1, 3, 'April', 'GU', '72', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pencampuran Media 14x15 sesuai SPK Nomor: SPK.02/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025', 665000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_72.pdf', '2026-02-16 09:55:43', '2026-02-16 10:50:04', NULL),
(93, 1, 1, 3, 'April', 'GU', '73', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengisian Polybag 10x15 sesuai SPK Nomor: SPK.03/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025', 665000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_73.pdf', '2026-02-16 09:55:43', '2026-02-17 00:08:25', NULL),
(94, 1, 1, 3, 'April', 'GU', '74', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengisian Polybag 14x15 sesuai SPK Nomor: SPK.04/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025', 2185000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_74.pdf', '2026-02-16 09:55:43', '2026-02-17 00:08:41', NULL),
(95, 1, 1, 3, 'April', 'GU', '75', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyusunan Polybag sesuai SPK Nomor: SPK.11/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025', 1045000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_75.pdf', '2026-02-16 10:07:39', '2026-02-17 00:08:58', NULL),
(96, 1, 1, 3, 'April', 'GU', '76', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penanganan Cabutan sesuai SPK Nomor: SPK.09/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025', 285000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_76.pdf', '2026-02-16 10:07:39', '2026-02-17 00:09:11', NULL),
(97, 1, 1, 3, 'April', 'GU', '77', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penanganan Biji sesuai SPK Nomor: SPK.05/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025 Tanggal 02 Januari 2025', 1235000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_77.pdf', '2026-02-16 10:07:39', '2026-02-17 00:09:24', NULL),
(98, 1, 1, 3, 'April', 'GU', '78', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penaburan Benih sesuai SPK Nomor : SPK.07/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025 Tanggal 08 Januari 2025', 380000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_78.pdf', '2026-02-16 10:07:39', '2026-02-17 00:09:39', NULL),
(99, 1, 1, 3, 'April', 'GU', '79', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penanaman Cabutan sesuai SPK Nomor : SPK.10/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025 Tanggal 08 Januari 2025', 285000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_79.pdf', '2026-02-16 10:07:39', '2026-02-17 00:09:52', NULL),
(100, 1, 1, 3, 'April', 'GU', '80', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyapihan sesuai SPK Nomor : SPK.13/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025 Tanggal 17 Januari 2025', 2660000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_80.pdf', '2026-02-16 10:07:39', '2026-02-17 00:10:07', NULL),
(101, 1, 1, 3, 'April', 'GU', '81', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma GHA sesuai SPK Nomor : SPK.17/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025', 285000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_81.pdf', '2026-02-16 10:07:39', '2026-02-17 00:10:23', NULL),
(102, 1, 1, 3, 'April', 'GU', '82', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma OGA sesuai SPK Nomor : SPK.15/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025', 380000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_82.pdf', '2026-02-16 10:07:39', '2026-02-17 00:10:48', NULL),
(103, 1, 1, 3, 'April', 'GU', '83', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor : SPK.06/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025 Tanggal 02 Januari 2025', 665000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_83.pdf', '2026-02-16 10:07:39', '2026-02-17 00:11:04', NULL),
(104, 1, 1, 3, 'April', 'GU', '84', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor : SPK.12/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025 Tanggal 10 Januari 2025', 665000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_84.pdf', '2026-02-16 10:07:39', '2026-02-17 00:11:22', NULL),
(159, 1, 1, 3, 'April', 'GU', '85', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor: SPK.14/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025 Tanggal 20 Januari 2025', 665000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_85.pdf', '2026-02-16 10:36:13', '2026-02-17 00:11:35', NULL),
(160, 1, 1, 3, 'April', 'GU', '86', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian: 1. Media Toposil 36 M3 @Rp.175.000,- = Rp.6.300.000,- 2. Media Sekam 36 M3 @Rp.50.000,- = Rp.1.800.000,- 3. Media Pasir 4 M3 @Rp.175.000,- = Rp.700.000,- Tanggal 01 Januari 2025', 8800000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_86.pdf', '2026-02-16 10:36:13', '2026-02-17 00:11:49', NULL),
(161, 1, 1, 3, 'April', 'GU', '87', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyulaman sesuai SPK Nomor: SPK.16/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025 Tanggal 21 Januari 2025', 380000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_87.pdf', '2026-02-16 10:36:13', '2026-02-17 00:12:03', NULL),
(162, 1, 1, 3, 'April', 'GU', '88', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian: 1. Polybag 10x15 sebanyak 14 Kg = Rp. 490.000,- 2. Polybag 14x15 sebanyak 56 Kg = Rp. 1.960.000,- 3. Kantong Plastik sebanyak 100 Kg = Rp. 4.000.000,- Tanggal 02 Januari 2025', 6540000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_88.pdf', '2026-02-16 10:36:13', '2026-02-17 00:12:18', NULL),
(163, 1, 1, 3, 'April', 'GU', '89', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibt Generatif untuk Pembelian: Herbisida 3Ltr = Rp. 450.000,- Fungisida 5 Kg = Rp. 900.000,- Insektisida 2 Kg = Rp. 190.000,- Pupuk Cair 2Ltr = Rp. 300.000,- Perekat Pupuk 2Ltr =  Rp. 70.000,- Tgl 02 Januari 2025', 1910000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_89.pdf', '2026-02-16 10:36:13', '2026-02-17 00:12:31', NULL),
(164, 1, 1, 3, 'April', 'GU', '90', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian: 1. Pupuk Padat sebanyak 25 Kg @Rp. 25.000,- = Rp. 625.000,- 2. ZPT sebanyak 10 Tab @Rp. 35.000,- = Rp. 350.000,- 3. Vitamin sebanyak 5Ltr @Rp. 95.000,- = Rp. 475.000 Tanggal 02 Januari 2025', 1450000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_90.pdf', '2026-02-16 10:36:13', '2026-02-17 00:12:47', NULL),
(165, 1, 1, 3, 'April', 'GU', '91', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian: 1. Cabutan Sungkai sebanyak 3.572 btg @Rp. 550,- = Rp.1.964.600,- 2. Cabutan Karet sebanyak 1.334 btg @Rp. 600,- = Rp.800.400,-  Tanggal 02 Januari 2025', 2765000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_91.pdf', '2026-02-16 10:36:13', '2026-02-17 00:14:03', NULL),
(166, 1, 1, 3, 'April', 'GU', '92', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian: 1. Biji Durian sebanyak 521 Kg @Rp. 15.000,- = Rp.7.815.000,- 2. Pampakin sebanyak 131 Kg @Rp. 15.000,- = Rp. 1.965.000,- Tanggal 02 Januari 2025', 9780000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_92.pdf', '2026-02-16 10:36:13', '2026-02-17 00:14:17', NULL),
(167, 1, 1, 3, 'April', 'GU', '93', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian: 1. Cabutan Plajau sebanyak 4.000 batang @Rp. 600,- = Rp.2.400.000,- 2. Biji Tabebuya sebanyak 0,5 Kg @Rp. 350.000,- = Rp. 175.000,- Tanggal 02 Januari 2025', 2575000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_93.pdf', '2026-02-16 10:36:13', '2026-02-17 00:14:46', NULL),
(168, 1, 1, 3, 'April', 'GU', '94', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pembelian dan Penataan Areal Persemaian sesuai SPK Nomor : SPK.20/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025 Tanggal 03 Februari 2025', 475000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_94.pdf', '2026-02-16 10:36:13', '2026-02-17 00:15:20', NULL),
(169, 1, 1, 3, 'April', 'GU', '95', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pencampuran Media 14x15 sesuai SPK Nomor : SPK.18/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025', 190000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_95.pdf', '2026-02-16 10:36:13', '2026-02-17 00:15:36', NULL),
(170, 1, 1, 3, 'April', 'GU', '96', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengisian Polybag 14x15 sesuai SPK Nomor : SPK.21/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025', 475000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_96.pdf', '2026-02-16 10:36:13', '2026-02-17 00:15:59', NULL),
(171, 1, 1, 3, 'April', 'GU', '97', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyusunan Polybag sesuai SPK Nomor : SPK.24/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025 Tanggal 05 Februari 2025', 285000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_97.pdf', '2026-02-16 10:36:13', '2026-02-17 00:16:27', NULL),
(172, 1, 1, 3, 'April', 'GU', '98', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penanganan Biji sesuai SPK Nomor: SPK.19/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025 Tanggal 03 Februari 2025', 285000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_98.pdf', '2026-02-16 10:36:13', '2026-02-17 00:16:41', NULL),
(173, 1, 1, 3, 'April', 'GU', '99', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penaburan Benih sesuai SPK Nomor : SPK.22/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025 Tanggal 04 Februari 2025', 95000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_99.pdf', '2026-02-16 10:36:13', '2026-02-17 00:16:52', NULL),
(174, 1, 1, 3, 'April', 'GU', '100', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyapihan sesuai SPK Nomor : SPK.28/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025 Tanggal 17 Februari 2025', 285000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_100.pdf', '2026-02-16 10:36:13', '2026-02-17 00:15:02', NULL),
(175, 1, 1, 3, 'April', 'GU', '101', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyulaman sesuai SPK Nomor: SPK.32/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025 Tanggal 24 Februari 2025', 380000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_101.pdf', '2026-02-16 10:36:13', '2026-02-17 00:13:41', NULL),
(176, 1, 1, 3, 'April', 'GU', '102', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma GHA sesuai SPK Nomor : SPK.25/BPDAS.BRT/PKDAS/KAP.1/PLA/01/2025', 95000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_102.pdf', '2026-02-16 10:36:13', '2026-02-17 00:13:15', NULL),
(177, 1, 1, 3, 'April', 'GU', '103', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma dan Sortasi AHA sesuai SPK Nomor : SPK.27/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025 Tanggal 14 Februrari 2025', 475000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_103.pdf', '2026-02-16 10:44:05', '2026-02-18 20:59:42', NULL),
(178, 1, 1, 3, 'April', 'GU', '104', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma OGA sesuai SPK Nomor : SPK.30/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025', 380000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_104.pdf', '2026-02-16 10:44:05', '2026-02-17 00:21:39', NULL),
(179, 1, 1, 3, 'April', 'GU', '105', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penggeseran Bibit GHA-AHA sesuai SPK Nomor : SPK.31/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025', 285000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_105.pdf', '2026-02-16 10:44:05', '2026-02-17 00:21:26', NULL),
(180, 1, 1, 3, 'April', 'GU', '106', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor : SPK.23/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025 Tanggal 04 Februari 2025', 665000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_106.pdf', '2026-02-16 10:44:05', '2026-02-17 00:21:10', NULL),
(181, 1, 1, 3, 'April', 'GU', '107', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor : SPK.26/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025 Tanggal 11 Februari 2025', 665000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_107.pdf', '2026-02-16 10:44:05', '2026-02-17 00:20:52', NULL),
(182, 1, 1, 3, 'April', 'GU', '108', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor : SPK.29/BPDAS.BRT/PKDAS/KAP.1/PLA/02/2025 Tanggal 17 Februari 2025', 665000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_108.pdf', '2026-02-16 10:44:05', '2026-02-17 00:20:39', NULL),
(183, 1, 1, 3, 'April', 'GU', '109', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian : 1. Media Top Soil sebanyak 8 M3 @Rp. 175.000,- = Rp.1.400.000,- 2. Media Sekam sebanyak 8 M3 Rp. 50.000,- = Rp. 400.000,- Tanggal 03 Februari 2025', 1800000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_109.pdf', '2026-02-16 10:44:05', '2026-02-17 00:20:24', NULL),
(184, 1, 1, 3, 'April', 'GU', '110', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian: Polybag ukuran 14x15 sebanyak 15 Kg @Rp. 35.000,-  = Rp. 525.000,- Tanggal 03 Februari 2025', 525000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_110.pdf', '2026-02-16 10:44:05', '2026-02-17 00:20:01', NULL),
(185, 1, 1, 3, 'April', 'GU', '111', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian: 1. Herbisida 3Ltr =  Rp. 450.000,- 2. Fungisida 5Kg  = Rp. 900.000,- 3. Insektisida 1Kg = Rp. 95.000,- = Rp. 190.000,- Tanggal 03 Februari 2025', 1815000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_111.pdf', '2026-02-16 10:44:05', '2026-02-17 00:19:46', NULL),
(186, 1, 1, 3, 'April', 'GU', '112', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian: 1. Pupuk Padat 20Kg =  @Rp. 25.000,- = Rp.500.000,- 2. ZPT 5 tab @Rp. 35.000,- = Rp. 175.000,- 3. Vitamin 2Ltr @Rp. 95.000,- = Rp. 190.000,- Tanggal 03 Februari 2025', 865000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_112.pdf', '2026-02-16 10:44:05', '2026-02-17 00:19:24', NULL),
(187, 1, 1, 3, 'April', 'GU', '113', '2025-04-11', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Pembelian : Biji Rambutan sebanyak 63 Kg @Rp. 60.000,- = Rp. 3.780.000,- Tanggal 03 Februari 2025', 3780000.00, 'uploads/spj/2025/DRPP-00003/2025_UpTup_113.pdf', '2026-02-16 10:44:05', '2026-02-17 00:19:05', NULL),
(188, 1, 1, 5, 'April', 'GU', '127', '2025-04-22', '522111', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Listrik Persemaian BPDAS Barito (IDPEL : 221200852443) Bulan Januari', 2382342.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_127.pdf', '2026-02-16 11:18:46', '2026-02-17 00:18:49', NULL),
(189, 1, 1, 5, 'April', 'GU', '128', '2025-04-22', '522111', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Listrik Persemaian BPDAS Barito (IDPEL : 221200852443) Bulan Februari', 1475993.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_128.pdf', '2026-02-16 11:18:46', '2026-02-17 00:18:33', NULL),
(190, 1, 1, 5, 'April', 'GU', '129', '2025-04-22', '522111', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Listrik Persemaian BPDAS Barito (IDPEL : 221200852443) Bulan Maret', 1124690.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_129.pdf', '2026-02-16 11:18:46', '2026-02-16 21:58:02', NULL),
(191, 1, 1, 5, 'April', 'GU', '130', '2025-04-22', '522112', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Internet Persemaian BPDAS Barito (IDPEL : 16120428004) Bulan Januari', 435700.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_130.pdf', '2026-02-16 22:04:32', '2026-02-17 00:17:16', NULL),
(192, 1, 1, 5, 'April', 'GU', '131', '2025-04-22', '522112', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Internet Persemaian BPDAS Barito (IDPEL : 16120428004) Bulan Februari', 435900.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_131.pdf', '2026-02-16 22:04:32', '2026-02-17 00:22:24', NULL),
(193, 1, 1, 5, 'April', 'GU', '132', '2025-04-22', '522112', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Internet Persemaian BPDAS Barito (IDPEL : 16120428004) Bulan Maret', 613185.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_132.pdf', '2026-02-16 22:04:32', '2026-02-17 00:22:38', NULL),
(194, 1, 1, 5, 'April', 'GU', '133', '2025-04-22', '522112', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Internet Persemaian Liang Anggang (IDPEL : 311290002267) Bulan Januari', 6105000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_133.pdf', '2026-02-16 22:04:32', '2026-02-17 00:17:34', NULL),
(195, 1, 1, 5, 'April', 'GU', '134', '2025-04-22', '522112', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Internet Persemaian Liang Anggang (IDPEL : 311290002267) Bulan Februari', 6105000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_134.pdf', '2026-02-16 22:04:32', '2026-02-17 00:17:53', NULL),
(196, 1, 1, 5, 'April', 'GU', '135', '2025-04-22', '522112', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Internet Persemaian Liang Anggang (IDPEL : 311290002267) Bulan Maret', 6105000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_135.pdf', '2026-02-16 22:04:32', '2026-02-17 00:18:14', NULL),
(197, 1, 1, 5, 'April', 'GU', '136', '2025-04-22', '521114', 'Mayang Putri Liyani', 27, 'Biaya Pengiriman Surat dan Dokumen Lainnya Tanggal 13 Februari 2025', 1526400.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_136.pdf', '2026-02-16 22:04:32', '2026-02-16 22:06:02', NULL),
(198, 1, 1, 5, 'April', 'GU', '137', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam Rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa Pengisian bahan bakar operasional Kendaraan Double Gardan No Polisi DA 8818 PZ Tanggal 6, 13, 17, dan 21 Januari 2025', 4000000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_137.pdf', '2026-02-16 22:04:32', '2026-02-16 22:05:46', NULL),
(199, 1, 1, 6, 'Mei', 'GU', '158', '2025-04-25', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF berupa Pengisian Bahan Bakar Tanggal 22 April 2025', 698755.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_158.pdf', '2026-02-16 22:36:34', '2026-02-17 00:23:35', NULL),
(200, 1, 1, 6, 'Mei', 'GU', '159', '2025-04-25', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 16 April 2025', 221000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_159.pdf', '2026-02-16 22:36:34', '2026-02-17 00:24:52', NULL),
(201, 1, 1, 6, 'Mei', 'GU', '160', '2025-04-25', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 10 April 2025', 1033000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_160.pdf', '2026-02-16 22:36:34', '2026-02-17 00:25:22', NULL),
(202, 1, 1, 6, 'Mei', 'GU', '161', '2025-04-25', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 17 April 2025', 80000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_161.pdf', '2026-02-16 22:36:34', '2026-02-17 00:25:54', NULL),
(203, 1, 1, 6, 'Mei', 'GU', '162', '2025-04-25', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 14 April 2025', 300000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_162.pdf', '2026-02-16 22:36:34', '2026-02-17 00:26:30', NULL);
INSERT INTO `up_tup` (`id`, `id_sd`, `id_ppk`, `id_drpp`, `bln_realisasi`, `cara_bayar`, `no_spj`, `tgl_spj`, `akun`, `penerima`, `id_kegiatan`, `uraian`, `jumlah`, `file_path`, `created_at`, `updated_at`, `deleted_at`) VALUES
(204, 1, 1, 6, 'Mei', 'GU', '163', '2025-04-25', '523121', 'Aris Mukti Prasetyo', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1005 RA berupa Pengisian Bahan Bakar Tanggal 25 April 2025', 150000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_163.pdf', '2026-02-16 22:36:34', '2026-02-17 00:26:51', NULL),
(205, 1, 1, 6, 'Mei', 'GU', '164', '2025-05-05', '522141', 'Srie Endah Listiani', 11, 'Sewa Rumah Jabatan Eselon IV Th 2025 sesuai surat perjanjian sewa rumah jabatan Nomor : SPK.3.1/BPDAS.BRT/TU/SET.01.03/1/2025/ Tgl 20 Januari 2025 serta BA No. BA.11/BPDAS.BRT/TU/SET.1.3/1/2025 tgl 4 Januari 2025', 21000000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_164.pdf', '2026-02-16 22:36:34', '2026-02-17 00:24:25', NULL),
(206, 1, 1, 6, 'Mei', 'GU', '165', '2025-05-05', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1815 PS berupa Pembayaran Pajak Tahunan Kendaraan Bermotor Tanggal 2 Mei 2025', 1729200.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_165.pdf', '2026-02-16 22:36:34', '2026-02-17 00:24:01', NULL),
(207, 1, 1, 6, 'Mei', 'GU', '166', '2025-05-05', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1097 WO berupa Pembayaran Pajak Tahunan Kendaraan Bermotor Tanggal 2 Mei 2025', 2548400.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_166.pdf', '2026-02-16 22:36:34', '2026-02-17 00:27:41', NULL),
(208, 1, 1, 6, 'Mei', 'GU', '167', '2025-05-05', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1201 WO berupa Pembayaran Pajak Tahunan Kendaraan Bermotor Tanggal 2 Mei 2025', 1929700.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_167.pdf', '2026-02-16 22:36:34', '2026-02-17 00:28:06', NULL),
(209, 1, 1, 6, 'Mei', 'GU', '168', '2025-05-05', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 28 April 2025', 849845.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_168.pdf', '2026-02-16 22:36:34', '2026-02-17 00:28:55', NULL),
(210, 1, 1, 6, 'Mei', 'GU', '169', '2025-05-05', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1346 PV berupa Pengisian Bahan Bakar Tanggal 25 April 2025', 200000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_169.pdf', '2026-02-16 22:36:34', '2026-02-17 00:32:34', NULL),
(211, 1, 1, 6, 'Mei', 'GU', '170', '2025-05-05', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF berupa Service dan Ganti Oli Tanggal 16 April 2025', 1800000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_170.pdf', '2026-02-16 22:36:34', '2026-02-17 00:30:27', NULL),
(212, 1, 1, 6, 'Mei', 'GU', '171', '2025-05-05', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Genset berupa Pembelian Oli Tanggal 28 April 2025', 350000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_171.pdf', '2026-02-16 22:36:34', '2026-02-17 00:32:02', NULL),
(213, 1, 1, 6, 'Mei', 'GU', '172', '2025-05-05', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Genset berupa Pembelian Bahan Bakar Tanggal 28 April 2025', 650000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_172.pdf', '2026-02-16 22:36:34', '2026-02-17 00:31:46', NULL),
(214, 1, 1, 6, 'Mei', 'GU', '173', '2025-05-05', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan Printer tanggal 22 April 2025', 550000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_173.pdf', '2026-02-16 22:36:34', '2026-02-17 00:31:31', NULL),
(215, 1, 1, 6, 'Mei', 'GU', '174', '2025-05-05', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan AC tanggal 23 April 2025', 550000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_174.pdf', '2026-02-16 22:36:34', '2026-02-17 00:31:09', NULL),
(216, 1, 1, 6, 'Mei', 'GU', '175', '2025-05-05', '523111', 'Perdana Eka Putra', 11, 'Biaya Belanja Pemeliharaan Gedung dan Bangunan Tanggal 25 April 2025', 842000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_175.pdf', '2026-02-16 22:36:34', '2026-02-17 00:30:49', NULL),
(217, 1, 1, 6, 'Mei', 'GU', '176', '2025-05-05', '521114', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Pengiriman Surat Dinas tanggal 25 April 2025', 55000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_176.pdf', '2026-02-16 22:36:34', '2026-02-17 00:29:59', NULL),
(218, 1, 1, 6, 'Mei', 'GU', '177', '2025-05-05', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran Tanggal 28 April 2025', 221000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_177.pdf', '2026-02-16 22:36:34', '2026-02-17 00:29:41', NULL),
(219, 1, 1, 6, 'Mei', 'GU', '178', '2025-05-05', '521211', 'Rizalu Mustaqim', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran Tanggal 28 April 2025', 102000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_178.pdf', '2026-02-16 22:36:34', '2026-02-17 00:29:18', NULL),
(220, 1, 1, 6, 'Mei', 'GU', '179', '2025-05-05', '521211', 'Abdul Bari', 16, 'Biaya Pemeliharaan Genset berupa Pembelian Aki Tanggal 28 April 2025', 26000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_179.pdf', '2026-02-16 22:36:34', '2026-02-17 00:28:30', NULL),
(221, 1, 1, 6, 'Mei', 'GU', '180', '2025-05-05', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 8769 PN berupa Service & Sparepart Tanggal 29 April 2025', 1625000.00, 'uploads/spj/2025/DRPP-00006/2025_UpTup_180.pdf', '2026-02-16 22:36:34', '2026-02-16 22:38:04', NULL),
(222, 1, 1, 5, 'April', 'GU', '138', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4379 PG tanggal 2, 8, 21 Januari 2025', 587000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_138.pdf', '2026-02-16 23:00:04', '2026-02-17 00:33:46', NULL),
(223, 1, 1, 5, 'April', 'GU', '139', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4382 PG tanggal 2, 7, 24, 31 Januari 2025', 887000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_139.pdf', '2026-02-16 23:00:04', '2026-02-17 00:33:58', NULL),
(224, 1, 1, 5, 'April', 'GU', '140', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4383 PG tanggal 7, 24, 30 Januari 2025', 587000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_140.pdf', '2026-02-16 23:00:04', '2026-02-17 00:34:52', NULL),
(225, 1, 1, 5, 'April', 'GU', '141', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4664 PW tanggal 8 dan 23 Januari 2025', 391500.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_141.pdf', '2026-02-16 23:00:04', '2026-02-17 00:35:10', NULL),
(226, 1, 1, 5, 'April', 'GU', '142', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4665 PW tanggal 2, 21, 30 Januari 2025', 587000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_142.pdf', '2026-02-16 23:00:04', '2026-02-17 00:35:31', NULL),
(227, 1, 1, 5, 'April', 'GU', '148', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 8818 PZ tanggal 3, 7, 13, 17, 25 Februari 2025', 4100000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_148.pdf', '2026-02-16 23:00:04', '2026-02-17 00:37:20', NULL),
(228, 1, 1, 5, 'April', 'GU', '149', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 8818 PZ tanggal 1, 6, 10, 15, 19, 22, 28 Maret 2025', 4500000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_149.pdf', '2026-02-16 23:00:04', '2026-02-17 00:37:07', NULL),
(229, 1, 1, 5, 'April', 'GU', '150', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4379 PG tanggal 4 Februari 2025', 270000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_150.pdf', '2026-02-16 23:00:04', '2026-02-17 00:36:53', NULL),
(230, 1, 1, 5, 'April', 'GU', '151', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4383 PG tanggal 4, 14 Februari 2025', 342500.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_151.pdf', '2026-02-16 23:00:04', '2026-02-17 00:36:34', NULL),
(231, 1, 1, 5, 'April', 'GU', '152', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4655 PW tanggal 4 Februari 2025', 165000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_152.pdf', '2026-02-16 23:00:04', '2026-02-17 00:36:22', NULL),
(232, 1, 1, 5, 'April', 'GU', '153', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4664 PW tanggal 4 Februari 2025', 300000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_153.pdf', '2026-02-16 23:00:04', '2026-02-17 00:36:09', NULL),
(233, 1, 1, 5, 'April', 'GU', '154', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4664 PW tanggal 1, 6 Maret 2025', 402500.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_154.pdf', '2026-02-16 23:00:04', '2026-02-17 00:35:58', NULL),
(234, 1, 1, 5, 'April', 'GU', '155', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4383 PG tanggal 6 Maret 2025', 200000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_155.pdf', '2026-02-16 23:00:04', '2026-02-17 00:34:37', NULL),
(235, 1, 1, 5, 'April', 'GU', '156', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4665 PW tanggal 6 Maret 2025', 300000.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_156.pdf', '2026-02-16 23:00:04', '2026-02-17 00:34:16', NULL),
(236, 1, 1, 5, 'April', 'GU', '157', '2025-04-22', '523121', 'Mayang Putri Liyani', 4, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar operasional Kendaraan Roda 3 No. Polisi DA 4379 PG tanggal 6 Maret 2025', 202500.00, 'uploads/spj/2025/DRPP-00005/2025_UpTup_157.pdf', '2026-02-16 23:00:04', '2026-02-17 00:33:26', NULL),
(237, 1, 1, 8, 'Mei', 'GU', '181', '2025-05-06', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan: Biji Jengkol sebanyak 1.563 kg @ Rp.35.000,- = Rp. 54.705.000,- Tanggal 03 Maret 2025', 54705000.00, 'uploads/spj/2025/DRPP-00007/2025_UpTup_181.pdf', '2026-02-16 23:06:50', '2026-02-17 00:03:43', NULL),
(238, 1, 1, 8, 'Mei', 'GU', '182', '2025-05-06', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Pemupukan sesuai SPK Nomor: SPK.42/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025 tanggal 10 Maret 2025', 285000.00, 'uploads/spj/2025/DRPP-00007/2025_UpTup_182.pdf', '2026-02-16 23:06:50', '2026-02-17 00:03:58', NULL),
(239, 1, 1, 8, 'Mei', 'GU', '183', '2025-05-06', '523121', 'Mayang Putri Liyani', 27, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar Operasional Kendaraan Roda 3 No Polisi DA 4382 PG tanggal 5 Februari 2025', 202500.00, 'uploads/spj/2025/DRPP-00007/2025_UpTup_183.pdf', '2026-02-16 23:06:50', '2026-02-17 00:04:13', NULL),
(240, 1, 1, 8, 'Mei', 'GU', '184', '2025-05-06', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Pemberantasan Hama dan Penyakit sesuai SPK Nomor: SPK.45/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025 tanggal 19 Maret 2025', 285000.00, 'uploads/spj/2025/DRPP-00007/2025_UpTup_184.pdf', '2026-02-16 23:06:50', '2026-02-17 00:05:26', NULL),
(241, 1, 1, 8, 'Mei', 'GU', '185', '2025-05-06', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Penggeseran Bibit GHA-AHA sesuai SPK Nomor: SPK.46/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025', 95000.00, 'uploads/spj/2025/DRPP-00007/2025_UpTup_185.pdf', '2026-02-16 23:06:50', '2026-02-17 00:05:39', NULL),
(242, 1, 1, 8, 'Mei', 'GU', '186', '2025-05-06', '523121', 'Mayang Putri Liyani', 27, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam rangka Pemeliharaan Peralatan dan Mesin Persemaian berupa pengisian bahan bakar Operasional Kendaraan Roda 3 No Polisi DA 4382 PG tanggal 6, 17 Maret 2025', 250000.00, 'uploads/spj/2025/DRPP-00007/2025_UpTup_186.pdf', '2026-02-16 23:06:50', '2026-02-17 00:05:54', NULL),
(243, 1, 1, 9, 'Mei', 'GU', '194', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Pembersihan dan Penataan areal persemaian sesuai SPK Nomor: SPK.34/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025 tanggal 03 Maret 2025', 1140000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_194.pdf', '2026-02-16 23:47:38', '2026-02-17 00:06:13', NULL),
(244, 1, 1, 9, 'Mei', 'GU', '195', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Pencampuran Media sesuai SPK Nomor: SPK.35/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025', 1805000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_195.pdf', '2026-02-16 23:47:38', '2026-02-17 00:07:15', NULL),
(245, 1, 1, 9, 'Mei', 'GU', '196', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Pengisian Polybag sesuai SPK Nomor: SPK.36/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025', 7790000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_196.pdf', '2026-02-16 23:47:38', '2026-02-17 00:06:59', NULL),
(246, 1, 1, 9, 'Mei', 'GU', '197', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Penyusunan Polybag sesuai SPK Nomor: SPK.40/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025', 3705000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_197.pdf', '2026-02-16 23:47:38', '2026-02-17 00:06:43', NULL),
(247, 1, 1, 9, 'Mei', 'GU', '198', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Penanganan Benih Biji sesuai SPK Nomor: SPK.37/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025', 1045000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_198.pdf', '2026-02-16 23:47:38', '2026-02-17 00:06:30', NULL),
(248, 1, 1, 9, 'Mei', 'GU', '199', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Penaburan Benih Biji sesuai SPK Nomor: SPK.38/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025', 1045000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_199.pdf', '2026-02-16 23:47:38', '2026-02-17 00:05:10', NULL),
(249, 1, 1, 9, 'Mei', 'GU', '200', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Penyapihan sesuai SPK Nomor: SPK.47/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025 Tanggal 24 Maret 2025', 3135000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_200.pdf', '2026-02-16 23:47:38', '2026-02-17 00:04:52', NULL),
(250, 1, 1, 9, 'Mei', 'GU', '201', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Penyulaman sesuai SPK Nomor: SPK.51/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025 Tanggal 27 Maret 2025', 570000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_201.pdf', '2026-02-16 23:47:38', '2026-02-17 00:04:30', NULL),
(251, 1, 1, 9, 'Mei', 'GU', '202', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Penyiangan Gulma GHA sesuai SPK Nomor: SPK.41/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025', 760000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_202.pdf', '2026-02-16 23:47:38', '2026-02-17 00:03:29', NULL),
(252, 1, 1, 9, 'Mei', 'GU', '203', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Penyiangan Gulma dan Sortasi AHA sesuai SPK Nomor: SPK.43/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025 tanggal 14 Maret 2025', 190000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_203.pdf', '2026-02-16 23:47:38', '2026-02-16 23:55:27', NULL),
(253, 1, 1, 9, 'Mei', 'GU', '204', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Penyiangan Gulma OGA sesuai SPK Nomor: SPK.50/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025', 380000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_204.pdf', '2026-02-16 23:47:38', '2026-02-16 23:55:43', NULL),
(254, 1, 1, 9, 'Mei', 'GU', '205', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Penggeseran Bibit AHA-OGA sesuai SPK Nomor: SPK.48/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025', 1330000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_205.pdf', '2026-02-16 23:47:38', '2026-02-16 23:56:01', NULL),
(255, 1, 1, 9, 'Mei', 'GU', '206', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor: SPK.39/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025 tanggal 04 Maret 2025', 665000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_206.pdf', '2026-02-16 23:47:38', '2026-02-16 23:57:42', NULL),
(256, 1, 1, 9, 'Mei', 'GU', '207', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor: SPK.44/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025 tanggal 18 Maret 2025', 665000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_207.pdf', '2026-02-16 23:47:38', '2026-02-16 23:58:13', NULL),
(257, 1, 1, 9, 'Mei', 'GU', '208', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa produksi bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor: SPK.49/BPDAS.BRT/PKDAS/KAP.1/PLA/03/2025 tanggal 24 Maret 2025', 665000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_208.pdf', '2026-02-16 23:47:38', '2026-02-16 23:59:02', NULL),
(258, 1, 1, 9, 'Mei', 'GU', '209', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa pengadaan: 1. Media Topsoil sebanyak 71 M3 @Rp. 175.000,- = 12.425.000,- 2. Media Sekam sebanyak 71 M3  @Rp. 50.000,- = Rp. 3.550.000,- Tanggal 03 Maret 2025', 15975000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_209.pdf', '2026-02-16 23:47:38', '2026-02-16 23:59:26', NULL),
(259, 1, 1, 9, 'Mei', 'GU', '210', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas Pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan: 1. Herbisida sebanyak 3 Liter = Rp.450.000,- 2. Fungisida sebanyak 5kg = Rp. 900.000,- 3. Perekat Pupuk sebanyak 3 Liter = Rp. 105.000,- Tanggal 03 Maret 2025', 1455000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_210.pdf', '2026-02-16 23:47:38', '2026-02-17 00:00:38', NULL),
(260, 1, 1, 9, 'Mei', 'GU', '211', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan: 1. Polybag 10x15 sebanyak 150Kg = Rp.5.250.000,- 2. Polybag 14x15 sebanyak 2Kg= Rp.70.000,- 3. Kantong Plastik sebanyak 250Kg = Rp.10.000.000 Tanggal 03-03-2025', 15320000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_211.pdf', '2026-02-16 23:47:38', '2026-02-17 00:02:52', NULL),
(261, 1, 1, 9, 'Mei', 'GU', '212', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa pengadaan: 1. Insektisida sebanyak 3Kg = Rp. 285.000,- 2. Pupuk Cair sebanyak 3 Liter = Rp. 450.000,- 3. Pupuk Padat sebanyak 30kg = Rp.750.000,- Tanggal 07 Maret 2025', 1458000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_212.pdf', '2026-02-16 23:47:38', '2026-02-17 00:02:13', NULL),
(262, 1, 1, 9, 'Mei', 'GU', '213', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan: 1. ZPT sebanyak 15 Tab @Rp. 35.000,- = Rp. 525.000,- 2. Vitamin sebanyak 8 Liter @95.000,- = Rp. 760.000,- Tanggal 04 Maret 2025', 1258000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_213.pdf', '2026-02-16 23:47:38', '2026-02-17 00:00:57', NULL),
(263, 1, 1, 9, 'Mei', 'GU', '214', '2025-05-14', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan: 1. Biji Mangga sebanyak 90Kg @Rp. 10.000,- = Rp. 900.000,- 2. Biji Jambu sebanyak 0,7Kg @Rp. 250.000,- = Rp. 175.000,- Tanggal 03 Maret 2025', 1075000.00, 'uploads/spj/2025/DRPP-00008/2025_UpTup_214.pdf', '2026-02-16 23:47:38', '2026-02-17 00:00:16', NULL),
(264, 1, 1, 10, 'Mei', 'GU', '218', '2025-05-19', '521213', 'Hidayatun Nurhayati', 21, 'Biaya Pengelolaan Laboratorium Kultur Jaringan berupa Pembayaran Upah Pembuatan Bibit Planlet sesuai SPK Nomor: SPK.1/BPDAS.Brt-4/KJ/1/2025 tanggal 2 Januari 2025', 2700000.00, 'uploads/spj/2025/DRPP-00009/2025_UpTup_218.pdf', '2026-02-16 23:53:52', '2026-02-16 23:59:48', NULL),
(265, 1, 1, 10, 'Mei', 'GU', '219', '2025-05-19', '521213', 'Hidayatun Nurhayati', 21, 'Biaya Pengelolaan Laboratorium Kultur Jaringan berupa Pembayaran Upah Pembuatan Bibit Planlet sesuai SPK Nomor: SPK.2/BPDAS.Brt-4/KJ/1/2025 tanggal 17 Januari 2025', 2520000.00, 'uploads/spj/2025/DRPP-00009/2025_UpTup_219.pdf', '2026-02-16 23:53:52', '2026-02-16 23:58:36', NULL),
(266, 1, 1, 10, 'Mei', 'GU', '220', '2025-05-19', '521213', 'Hidayatun Nurhayati', 21, 'Biaya Pengelolaan Laboratorium Kultur Jaringan berupa Pembayaran Upah Aklimatisasi dan Pemeliharaan sesuai SPK Nomor : SPK.3/BPDAS.Brt-4/KJ/1/2025 tanggal 31 Januari 2025', 990000.00, 'uploads/spj/2025/DRPP-00009/2025_UpTup_220.pdf', '2026-02-16 23:53:52', '2026-02-16 23:55:07', NULL),
(267, 1, 1, 10, 'Mei', 'GU', '221', '2025-05-19', '521213', 'Hidayatun Nurhayati', 21, 'Biaya Pengelolaan Laboratorium Kultur Jaringan berupa Pembayaran Upah Pembuatan Bibit Planlet sesuai SPK Nomor : SPK.4/BPDAS.Brt-4/KJ/2/2025 tanggal 11 Februari 2025', 1260000.00, 'uploads/spj/2025/DRPP-00009/2025_UpTup_221.pdf', '2026-02-16 23:53:52', '2026-02-16 23:54:32', NULL),
(268, 1, 1, 10, 'Mei', 'GU', '222', '2025-05-19', '521213', 'Hidayatun Nurhayati', 21, 'Biaya Pengelolaan Laboratorium Kultur Jaringan berupa Pembayaran Upah Pembuatan Bibit Planlet sesuai SPK Nomor : SPK.5/BPDAS.Brt-4/KJ/2/2025 tanggal 18 Februari 2025', 1710000.00, 'uploads/spj/2025/DRPP-00009/2025_UpTup_222.pdf', '2026-02-16 23:53:52', '2026-02-18 21:38:38', NULL),
(290, 1, 1, 7, 'Mei', 'GU', '187', '2025-05-08', '523111', 'Perdana Eka Putra', 11, 'Biaya Pemeliharaan Gedung dan Bangunan Kantor berupa Biaya Belanja Pemeliharaan Bangunan Gedung pemeliharaan, pemeriksaan, dan perbaikan atap gedung dan pemeliharaan rumdin sesuai SPK No. SPK/BPDAS.BRT/TU/KAP.3/5/2025 Tgl 1', 3990000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_187.pdf', '2026-02-21 10:10:55', '2026-02-21 10:12:10', NULL),
(291, 1, 1, 7, 'Mei', 'GU', '188', '2025-05-08', '522112', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Langganan Daya dan Jasa berupa Pembayaran Internet PLN Icon Plus ID pelanggan 311290002613 bulan Mei 2025', 6105000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_188.pdf', '2026-02-21 10:10:55', '2026-02-21 10:12:43', NULL),
(292, 1, 1, 7, 'Mei', 'GU', '189', '2025-05-08', '523111', 'Perdana Eka Putra', 11, 'Biaya Pemeliharaan Gedung dan Bangunan Kantor berupa Biaya Belanja Pemeliharaan Gedung Bertingkat berupa Perbaikan Kunci Pintu Tanggal 6 Maret 2025', 265000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_189.pdf', '2026-02-21 10:10:55', '2026-02-21 10:15:23', NULL),
(293, 1, 1, 7, 'Mei', 'GU', '190', '2025-05-08', '524111', 'Ir. Supriyanto Sukmo Sejati, M. Si', 11, 'Biaya Perjalanan Dinas dalam Rangka Serah Terima Jabatan dan Koordinasi Perencanaan Program Ditjen PDASRH Tahun Anggaran 2025 dari Banjarbaru ke Jakarta selama 5 hari mulai tanggal 20 s/d 24 April 2025', 7839240.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_190.pdf', '2026-02-21 10:10:55', '2026-02-21 10:15:46', NULL),
(294, 1, 1, 7, 'Mei', 'GU', '191', '2025-05-08', '523111', 'Perdana Eka Putra', 11, 'Biaya Pemeliharaan Gedung Bangunan tanggal 5 Mei 2025', 900000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_191.pdf', '2026-02-21 10:10:55', '2026-02-21 10:16:07', NULL),
(295, 1, 1, 7, 'Mei', 'GU', '192', '2025-05-08', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1346 PV berupa Pengisian Bahan Bakar Tanggal 5 Mei 2025', 200000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_192.pdf', '2026-02-21 10:10:55', '2026-02-21 10:16:21', NULL),
(296, 1, 1, 7, 'Mei', 'GU', '193', '2025-05-08', '523121', 'M Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1754 PF berupa Pengisian Bahan Bakar Tanggal 5 Mei 2025', 844067.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_193.pdf', '2026-02-21 10:10:55', '2026-02-21 10:16:35', NULL),
(297, 1, 1, 7, 'Mei', 'GU', '223', '2025-05-19', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan AC tanggal 16 Mei 2025', 350000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_223.pdf', '2026-02-21 10:10:55', '2026-02-21 10:16:56', NULL),
(298, 1, 1, 7, 'Mei', 'GU', '224', '2025-05-19', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Tambal Ban dan Isi Nitrogen Tanggal 14 Mei 2025', 52000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_224.pdf', '2026-02-21 10:10:55', '2026-02-21 10:17:29', NULL),
(299, 1, 1, 7, 'Mei', 'GU', '225', '2025-05-19', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan Mesin Kantor berupa Pemeliharaan Printer tanggal 14 Mei 2025', 500000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_225.pdf', '2026-02-21 10:10:55', '2026-02-21 10:17:46', NULL),
(300, 1, 1, 7, 'Mei', 'GU', '226', '2025-05-21', '523121', 'M Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 07 Mei 2025', 700000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_226.pdf', '2026-02-21 10:10:55', '2026-02-21 10:18:03', NULL),
(301, 1, 1, 7, 'Mei', 'GU', '227', '2025-05-19', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 8526 PQ berupa Service dan Ganti Oli Tanggal 07 Mei 2025', 3625000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_227.pdf', '2026-02-21 10:10:55', '2026-02-21 10:18:16', NULL),
(302, 1, 1, 7, 'Mei', 'GU', '228', '2025-05-19', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin berupa Pembelian Aki Genset tanggal 14 Mei 2025', 1600000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_228.pdf', '2026-02-21 10:10:55', '2026-02-21 10:17:13', NULL),
(303, 1, 1, 7, 'Mei', 'GU', '229', '2025-05-21', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1005 RA berupa Pengisian Bahan Bakar Tanggal 22 April 2025', 500000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_229.pdf', '2026-02-21 10:10:55', '2026-02-21 10:18:40', NULL),
(304, 1, 1, 7, 'Mei', 'GU', '230', '2025-05-19', '522113', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Daya dan Jasa Pembayaran Rekening PDAM No. 06002860 dan No. 07000330 untuk bulan Mei 2025', 3079500.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_230.pdf', '2026-02-21 10:10:55', '2026-02-21 10:18:54', NULL),
(305, 1, 1, 7, 'Mei', 'GU', '231', '2025-05-19', '522112', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Daya dan Jasa Pembayaran Rekening Telkom No. 05114772627, No. 05114781694, No. 05114772397, No. 161204287232 untuk bulan Mei 2025', 634044.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_231.pdf', '2026-02-21 10:10:55', '2026-02-21 10:19:06', NULL),
(306, 1, 1, 7, 'Mei', 'GU', '241', '2025-05-21', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1201 WO berupa Pergantian Oli Tanggal 14 Mei 2025', 880000.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_241.pdf', '2026-02-21 10:10:55', '2026-02-21 10:19:17', NULL),
(307, 1, 1, 7, 'Mei', 'GU', '242', '2025-05-21', '524111', 'Ir. Supriyanto Sukmo Sejati, M. Si', 11, 'Biaya Perjalanan Dinas dalam Rangka Menghadiri Undangan Rapat Koordinasi Nasional Tahun 2025 antar Pusat dan Daerah dari Banjarbaru ke Jakarta selama 4 hari mulai tanggal 1 s/d 4 Mei 2025', 4798060.00, 'uploads/spj/2025/DRPP-00012/2025_UpTup_242.pdf', '2026-02-21 10:10:55', '2026-02-21 10:19:28', NULL),
(308, 1, 1, 11, 'Mei', 'GU', '215', '2025-05-19', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Benih Eucalyptus sebanyak 0,10Kg @Rp. 2.500.000,- = Rp. 250.000,- 2. Biji Sirsak sebanyak 46Kg @Rp. 200.000,- = Rp. 9.200.000,- Tanggal 03 Maret 2025', 9450000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_215.pdf', '2026-02-21 10:40:43', '2026-02-21 10:41:46', NULL),
(309, 1, 1, 11, 'Mei', 'GU', '216', '2025-05-19', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyapihan sesuai SPK Nomor : SPK.69/BPDAS.BRT/KAP.1/PLA/04/2025 Tanggal 25 April 2025', 4560000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_216.pdf', '2026-02-21 10:40:43', '2026-02-21 10:41:55', NULL),
(310, 1, 1, 11, 'Mei', 'GU', '217', '2025-05-19', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Polybag ukuran 10x15 87 Kg = Rp. 3.045.000,- 2. Polybag ukuran 14x15 56Kg  = Rp. 1.960.000,- 3. Kantong Plastik 250Kg = Rp. 10.000.000,- tgl 08-04-2025', 15005000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_217.pdf', '2026-02-21 10:40:43', '2026-02-21 10:42:04', NULL),
(311, 1, 1, 11, 'Mei', 'GU', '232', '2025-05-21', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penanganan Benih Biji sesuai SPK Nomor : SPK.59/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 1235000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_232.pdf', '2026-02-21 10:40:43', '2026-02-21 10:42:19', NULL),
(312, 1, 1, 11, 'Mei', 'GU', '233', '2025-05-21', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyusunan Polybag sesuai SPK Nomor : SPK.61/BPDAS.BRT/PKDAS/KAP.1/04/2025 Tanggal 09 April 2025', 2850000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_233.pdf', '2026-02-21 10:40:43', '2026-02-21 10:42:29', NULL),
(313, 1, 1, 11, 'Mei', 'GU', '234', '2025-05-21', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengisian Polybag 14x15 sesuai SPK Nomor : SPK.57/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 2185000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_234.pdf', '2026-02-21 10:40:43', '2026-02-21 10:42:40', NULL),
(314, 1, 1, 11, 'Mei', 'GU', '235', '2025-05-21', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengisian Polybag 10x15 sesuai SPK Nomor : SPK.56/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 4370000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_235.pdf', '2026-02-21 10:40:43', '2026-02-21 10:42:50', NULL),
(315, 1, 1, 11, 'Mei', 'GU', '236', '2025-05-21', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Media Topsoil sebanyak 70 M3 @Rp. 175.000,- = Rp. 12.250.000,- 2. Media Sekam sebanyak 70 M3 @Rp. 50.000,- = Rp. 3.500.000,-', 15750000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_236.pdf', '2026-02-21 10:40:43', '2026-02-21 10:43:06', NULL),
(316, 1, 1, 11, 'Mei', 'GU', '237', '2025-05-21', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyulaman sesuai SPK Nomor : SPK.73/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025 Tanggal 28 April 2025', 1900000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_237.pdf', '2026-02-21 10:40:43', '2026-02-21 10:43:20', NULL),
(317, 1, 1, 11, 'Mei', 'GU', '238', '2025-05-21', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pembersihan dan Penataan Areal Persemaian sesuai SPK Nomor : SPK.53/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 1140000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_238.pdf', '2026-02-21 10:40:43', '2026-02-21 10:43:33', NULL),
(318, 1, 1, 11, 'Mei', 'GU', '239', '2025-05-21', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pencampuran Media 14x15 sesuai SPK Nomor : SPK.55/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 665000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_239.pdf', '2026-02-21 10:40:43', '2026-02-21 10:43:48', NULL),
(319, 1, 1, 11, 'Mei', 'GU', '240', '2025-05-21', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pencampuran Media 10x15 sesuai SPK Nomor : SPK.54/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 950000.00, 'uploads/spj/2025/DRPP-00013/2025_UpTup_240.pdf', '2026-02-21 10:40:43', '2026-02-21 10:43:57', NULL),
(320, 1, 1, 12, 'Mei', 'GU', '243', '2025-05-23', '523121', 'Mayang Putri Liyani', 27, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam Rangka Pemeliharaan Peralatan dan Mesin Persemaian Berupa Pengisian Bahan Bakar Operasional Kendaraan Roda 3 No Polisi DA 4664 PW tanggal 16 dan 23 April 2025', 252500.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_243.pdf', '2026-02-21 11:02:41', '2026-02-21 11:03:13', NULL),
(321, 1, 1, 12, 'Mei', 'GU', '244', '2025-05-23', '523121', 'Mayang Putri Liyani', 27, 'Biaya Dukungan Pengelolaan Pusat Persemaian dalam Rangka Pemeliharaan Peralatan dan Mesin Persemaian Berupa Pengisian Bahan Bakar Operasional Kendaraan Double Gardan No Polisi DA 8818 PZ tanggal 23 dan 28 April 2025', 400000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_244.pdf', '2026-02-21 11:02:41', '2026-02-21 11:03:27', NULL),
(322, 1, 1, 12, 'Mei', 'GU', '245', '2025-05-23', '522112', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Listrik Persemaian Liang Anggang (IDPEL: 311290002267) Bulan April 2025', 6105000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_245.pdf', '2026-02-21 11:02:41', '2026-02-21 11:03:52', NULL),
(323, 1, 1, 12, 'Mei', 'GU', '246', '2025-05-23', '522111', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Listrik Persemaian BPDAS Barito (IDPEL: 221200852443 An.BPTH) Bulan April 2025', 1124690.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_246.pdf', '2026-02-21 11:02:41', '2026-02-21 11:04:04', NULL),
(324, 1, 1, 12, 'Mei', 'GU', '247', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Biji Jengkol sebanyak 1.562 Kg @Rp. 35.000,- = Rp. 54.670.000,- 2. Benih Trembesi sebanyak 7 Kg @Rp. 255.000,- = Rp. 1.785.000,- tgl 10-04-2025', 56455000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_247.pdf', '2026-02-21 11:02:41', '2026-02-21 11:04:13', NULL),
(325, 1, 1, 12, 'Mei', 'GU', '248', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : Alpukat sebanyak 4.465 Kg @Rp. 5.000,- = Rp. 22.325.000,- tgl 08-04-2025', 22325000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_248.pdf', '2026-02-21 11:02:41', '2026-02-21 11:04:22', NULL),
(326, 1, 1, 12, 'Mei', 'GU', '249', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. ZPT sebanyak 10 tab @Rp. 35.000,- = Rp.350.000,- 2. Vitamin sebanyak 6Ltr @Rp. 95.000,- = Rp. 570.000,- tgl 09-04-2025', 920000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_249.pdf', '2026-02-21 11:02:41', '2026-02-21 11:04:31', NULL),
(327, 1, 1, 12, 'Mei', 'GU', '250', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Herbisida 3Ltr @Rp. 150.000.- = Rp. 450.000,- 2. Fungisida 5Kg @Rp. 180.000,- = Rp. 900.000,- 3. Perekat Pupuk 2Ltr @Rp. 35.000,- = Rp. 70.000,- tgl 08-04-2025', 1420000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_250.pdf', '2026-02-21 11:02:41', '2026-02-21 11:04:44', NULL),
(328, 1, 1, 12, 'Mei', 'GU', '251', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Insektisida 2 Kg = Rp. 190.000,- 2. Pupuk Cair 2 Liter = Rp. 300.000,- 3. Pupuk Padat 25 Kg = Rp. 625.000,- tgl 10-04-2025', 1115000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_251.pdf', '2026-02-21 11:02:41', '2026-02-21 11:04:55', NULL),
(329, 1, 1, 12, 'Mei', 'GU', '252', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor : SPK.70/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 665000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_252.pdf', '2026-02-21 11:02:41', '2026-02-21 11:05:12', NULL),
(330, 1, 1, 12, 'Mei', 'GU', '253', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor : SPK.65/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 665000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_253.pdf', '2026-02-21 11:02:41', '2026-02-21 11:05:23', NULL),
(331, 1, 1, 12, 'Mei', 'GU', '254', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor : SPK.58/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 665000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_254.pdf', '2026-02-21 11:02:41', '2026-02-21 11:05:33', NULL),
(332, 1, 1, 12, 'Mei', 'GU', '255', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Sortasi Bibit dan Pemangkasan Daun sesuai SPK Nomor : SPK.72/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 190000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_255.pdf', '2026-02-21 11:02:41', '2026-02-21 11:05:41', NULL),
(333, 1, 1, 12, 'Mei', 'GU', '256', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penggeseran Bibit AHA-OGA sesuai SPK Nomor : SPK.68/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 285000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_256.pdf', '2026-02-21 11:02:41', '2026-02-21 11:05:54', NULL),
(334, 1, 1, 12, 'Mei', 'GU', '257', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi bibit Generatif untuk Upah Penggeseran Bibit GHA-AHA sesuai SPK Nomor : SPK.66/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 760000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_257.pdf', '2026-02-21 11:02:41', '2026-02-21 11:06:03', NULL),
(335, 1, 1, 12, 'Mei', 'GU', '258', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pemberantasan Hama dan Penyakit sesuai SPK Nomor : SPK.67/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 285000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_258.pdf', '2026-02-21 11:02:41', '2026-02-21 11:06:12', NULL),
(336, 1, 1, 12, 'Mei', 'GU', '259', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pemupukan sesuai SPK Nomor : SPK.63/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025 Tanggal 11 April 2025', 285000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_259.pdf', '2026-02-21 11:02:41', '2026-02-21 11:06:25', NULL),
(337, 1, 1, 12, 'Mei', 'GU', '260', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma OGA sesuai SPK Nomor : SPK.71/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 380000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_260.pdf', '2026-02-21 11:02:41', '2026-02-21 11:06:35', NULL),
(338, 1, 1, 12, 'Mei', 'GU', '261', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma dan Sortasi AHA sesuai SPK Nomor : SPK.64/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 855000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_261.pdf', '2026-02-21 11:02:41', '2026-02-21 11:06:45', NULL),
(339, 1, 1, 12, 'Mei', 'GU', '262', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma GHA sesuai SPK Nomor : SPK.62/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025', 570000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_262.pdf', '2026-02-21 11:02:41', '2026-02-21 11:06:53', NULL),
(340, 1, 1, 12, 'Mei', 'GU', '263', '2025-05-23', '521822', 'Mayang Putri Liyani', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penaburan Benih sesuai SPK Nomor : SPK.60/BPDAS.BRT/PKDAS/KAP.1/PLA/04/2025 Tanggal 09 April 2025', 4275000.00, 'uploads/spj/2025/DRPP-00014/2025_UpTup_263.pdf', '2026-02-21 11:02:41', '2026-02-21 11:07:11', NULL),
(341, 1, 1, 15, 'Juni', 'GU', '264', '2025-05-26', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 7 Mei 2025', 160000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_264.pdf', '2026-02-21 12:18:08', '2026-02-21 12:19:37', NULL),
(342, 1, 1, 15, 'Juni', 'GU', '265', '2025-05-26', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 29 April & 15, 21 Mei 2025', 1749000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_265.pdf', '2026-02-21 12:18:08', '2026-02-21 12:19:50', NULL),
(343, 1, 1, 15, 'Juni', 'GU', '266', '2025-05-26', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 5 & 14 Mei 2025', 459000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_266.pdf', '2026-02-21 12:18:08', '2026-02-21 12:20:00', NULL),
(344, 1, 1, 15, 'Juni', 'GU', '267', '2025-05-26', '523121', 'M Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF berupa Pengisian Bahan Bakar Tanggal 14 Mei 2025', 800000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_267.pdf', '2026-02-21 12:18:08', '2026-02-21 12:20:11', NULL),
(345, 1, 1, 15, 'Juni', 'GU', '268', '2025-05-26', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1005 RA berupa Pengisian Bahan Bakar Tanggal 19 Mei 2025', 200000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_268.pdf', '2026-02-21 12:18:08', '2026-02-21 12:20:22', NULL),
(346, 1, 1, 15, 'Juni', 'GU', '269', '2025-05-26', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1346 PV berupa Pengisian Bahan Bakar Tanggal 19 Mei 2026', 200000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_269.pdf', '2026-02-21 12:18:08', '2026-02-21 12:20:36', NULL),
(347, 1, 1, 15, 'Juni', 'GU', '270', '2025-05-26', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1097 WO berupa Service dan Ganti Oli Tanggal 09 Mei 2027', 3320000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_270.pdf', '2026-02-21 12:18:08', '2026-02-21 12:20:54', NULL),
(348, 1, 1, 15, 'Juni', 'GU', '271', '2025-05-26', '523121', 'M Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 20 Mei 2025', 899028.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_271.pdf', '2026-02-21 12:18:08', '2026-02-21 12:21:11', NULL),
(349, 1, 1, 15, 'Juni', 'GU', '272', '2025-05-26', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan CCTV tanggal 15 Mei 2025', 2409000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_272.pdf', '2026-02-21 12:18:08', '2026-02-21 12:21:34', NULL),
(350, 1, 1, 15, 'Juni', 'GU', '273', '2025-05-26', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan Printer tanggal 16 Mei 2025', 600000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_273.pdf', '2026-02-21 12:18:08', '2026-02-21 12:21:45', NULL),
(351, 1, 1, 15, 'Juni', 'GU', '274', '2025-06-13', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Service CCTV tanggal 26 Mei 2026', 230000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_274.pdf', '2026-02-21 12:18:08', '2026-02-21 12:21:55', NULL),
(352, 1, 1, 15, 'Juni', 'GU', '275', '2025-06-13', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pembelian Catridge tanggal 27 Mei 2025', 320000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_275.pdf', '2026-02-21 12:18:08', '2026-02-21 12:22:21', NULL),
(353, 1, 1, 15, 'Juni', 'GU', '276', '2025-06-13', '523121', 'Srie Endah Listiani, S.AB', 16, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 27 Mei 2025', 238000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_276.pdf', '2026-02-21 12:18:08', '2026-02-21 12:23:27', NULL),
(354, 1, 1, 15, 'Juni', 'GU', '277', '2025-06-13', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 27 Mei 2025', 700137.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_277.pdf', '2026-02-21 12:18:08', '2026-02-21 12:24:01', NULL),
(355, 1, 1, 15, 'Juni', 'GU', '278', '2025-06-13', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1815 PS berupa Pengisian Bahan Bakar Tanggal 20 Mei 2025', 300440.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_278.pdf', '2026-02-21 12:18:08', '2026-02-21 12:24:14', NULL),
(356, 1, 1, 15, 'Juni', 'GU', '279', '2025-06-13', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1005 RA berupa Reparasi Kunci Mobil Tanggal 05 Juni 2025', 180000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_279.pdf', '2026-02-21 12:18:08', '2026-02-21 12:24:25', NULL),
(357, 1, 1, 15, 'Juni', 'GU', '280', '2025-06-13', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Elektronik berupa Pemeliharaan Printer Tanggal 5 Juni 2025', 289450.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_280.pdf', '2026-02-21 12:18:08', '2026-02-21 12:24:34', NULL),
(358, 1, 1, 15, 'Juni', 'GU', '281', '2025-06-13', '521114', 'Srie Endah Listiani, S.AB', 11, 'Biaya Pengiriman Surat Dinas tanggal 28 Mei 2025', 55000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_281.pdf', '2026-02-21 12:18:08', '2026-02-21 12:24:51', NULL),
(359, 1, 1, 15, 'Juni', 'GU', '282', '2025-06-13', '521211', 'Srie Endah Listiani, S.AB', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 21 Mei 2025', 96000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_282.pdf', '2026-02-21 12:18:08', '2026-02-21 12:25:10', NULL),
(360, 1, 1, 15, 'Juni', 'GU', '283', '2025-06-13', '521211', 'Srie Endah Listiani, S.AB', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 2 Juni 2025', 238000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_283.pdf', '2026-02-21 12:18:08', '2026-02-21 12:25:42', NULL),
(361, 1, 1, 15, 'Juni', 'GU', '284', '2025-06-13', '523121', 'Rizalu Mustaqim', 11, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF berupa Pengisian Bahan Bakar tanggal 04 Juni 2025', 500000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_284.pdf', '2026-02-21 12:18:08', '2026-02-21 12:26:09', NULL),
(362, 1, 1, 15, 'Juni', 'GU', '285', '2025-06-13', '523121', 'Rizalu Mustaqim', 11, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1815 PS berupa Service dan Ganti Oli Tanggal 27 Mei 2025', 4485708.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_285.pdf', '2026-02-21 12:18:08', '2026-02-21 12:26:23', NULL),
(363, 1, 1, 15, 'Juni', 'GU', '286', '2025-06-13', '523121', 'Rizalu Mustaqim', 11, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1346 PV berupa Pengisian Bahan Bakar Tanggal 04 Juni 2025', 150000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_286.pdf', '2026-02-21 12:18:08', '2026-02-21 12:27:02', NULL);
INSERT INTO `up_tup` (`id`, `id_sd`, `id_ppk`, `id_drpp`, `bln_realisasi`, `cara_bayar`, `no_spj`, `tgl_spj`, `akun`, `penerima`, `id_kegiatan`, `uraian`, `jumlah`, `file_path`, `created_at`, `updated_at`, `deleted_at`) VALUES
(364, 1, 1, 15, 'Juni', 'GU', '287', '2025-06-13', '522113', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Daya dan Jasa Pembayaran Rekening PDAM No. 06002860 dan No. 07000330 untuk bulan Juni 2025', 3459000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_287.pdf', '2026-02-21 12:18:08', '2026-02-21 12:27:11', NULL),
(365, 1, 1, 15, 'Juni', 'GU', '288', '2025-06-13', '522112', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Langganan Daya dan Jasa berupa Pembayaran Internet PLN Icon Plus ID pelanggan 311290002613 bulan Januari dan Juni 2025', 6105000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_288.pdf', '2026-02-21 12:18:08', '2026-02-21 12:27:23', NULL),
(366, 1, 1, 15, 'Juni', 'GU', '289', '2025-06-13', '522112', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Daya dan Jasa Pembayaran Rekening PDAM No. 05114772627, No. 05114781694, No. 05114772397, No. 161204287232 untuk bulan Juni 2025', 634044.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_289.pdf', '2026-02-21 12:18:08', '2026-02-21 12:27:35', NULL),
(367, 1, 1, 15, 'Juni', 'GU', '290', '2025-06-18', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1005 RA berupa Service & Sparepart tanggal 05 Juni 2025', 4440473.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_290.pdf', '2026-02-21 12:18:08', '2026-02-21 12:27:47', NULL),
(368, 1, 1, 15, 'Juni', 'GU', '291', '2025-06-18', '521211', 'Srie Endah Listiani, S.AB', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 16 Juni 2025', 410000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_291.pdf', '2026-02-21 12:18:08', '2026-02-21 12:27:59', NULL),
(369, 1, 1, 15, 'Juni', 'GU', '292', '2025-06-18', '521211', 'Srie Endah Listiani, S.AB', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 3 Juni 2025', 1068500.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_292.pdf', '2026-02-21 12:18:08', '2026-02-21 12:28:18', NULL),
(370, 1, 1, 15, 'Juni', 'GU', '293', '2025-06-18', '523121', 'Srie Endah Listiani, S.AB', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 10 Juni 2025', 610000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_293.pdf', '2026-02-21 12:18:08', '2026-02-21 12:28:39', NULL),
(371, 1, 1, 15, 'Juni', 'GU', '294', '2025-06-18', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 10 Juni 2025', 580000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_294.pdf', '2026-02-21 12:18:08', '2026-02-21 12:28:51', NULL),
(372, 1, 1, 15, 'Juni', 'GU', '295', '2025-06-18', '521111', 'Perdana Eka Putra, SPK, S.AB', 11, 'Biaya Pemeliharaan Gedung dan Bangunan Kantor berupa Biaya Cleaning Service (Apr s.d Des) Pembayaran bulan Mei TA.2025 sesuai SPK No.SPK.004/BPDAS.BRT/TU/KAP.3.10/4/2025 tgl 8 Apr 2025 serta BA.071/BPDAS.BRT/TU/KAP.3.10/5/2025', 5000000.00, 'uploads/spj/2025/DRPP-00015/2025_UpTup_295.pdf', '2026-02-21 12:18:08', '2026-02-21 12:29:05', NULL),
(373, 1, 1, 13, 'Juni', 'GU', '322', '2025-06-23', '521219', 'Naszar Agustriyani', 3, 'Biaya Konsumsi Rapat Bimbingan Teknis Percepatan Penanaman Rehab DAS P0 Tahun 2025 Wilayah Kalsel Tanggal 4 Juni 2025 berupa Snack dan Makan Siang', 1500000.00, 'uploads/spj/2025/DRPP-00016/2025_UpTup_322.pdf', '2026-02-21 12:44:24', '2026-02-21 12:44:24', NULL),
(374, 1, 1, 14, 'Juni', 'GU', '323', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Media Topsoil sebanyak 44 M3 = Rp. 7.700.000,- 2. Media Sekam sebanyak 44 M3 = Rp. 2.200.000,- Tgl 02 Mei 2025', 9900000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_323.pdf', '2026-02-21 12:46:04', '2026-02-21 12:46:04', NULL),
(375, 1, 1, 14, 'Juni', 'GU', '324', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Polybag 10x15 8 Kg = Rp. 280.000,- 2. Polybag 14x15 78 Kg = Rp. 2.730.000,- 3. Kantong Plastik sebanyak 140 Kg = Rp. 5.600.000,- tgl 02/05/2025', 8610000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_324.pdf', '2026-02-21 13:04:04', '2026-02-21 13:04:39', NULL),
(376, 1, 1, 14, 'Juni', 'GU', '325', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Biji Pinang 1.303 Kg = Rp. 11.727.000,- 2. Cabutan Langsat 4.286 Kg = Rp. 2.143.000,- 3. Biji Ketapang Kencana 2 Kg = Rp. 800.000,- Tgl 02/05/2025', 14670000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_325.pdf', '2026-02-21 13:04:04', '2026-02-21 13:04:53', NULL),
(377, 1, 1, 14, 'Juni', 'GU', '326', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Herbisida  3Liter = Rp. 450.000,- 2. Fungisida 5 Kg  = Rp. 900.000,- 3. Perekat Pupuk 2Liter = Rp. 70.000,- Tgl 02/05/2025', 1420000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_326.pdf', '2026-02-21 13:04:04', '2026-02-21 13:05:06', NULL),
(378, 1, 1, 14, 'Juni', 'GU', '327', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : 1. Insektisida 2 Kg = Rp. 190.000 2. Pupuk Cair 2Lt = Rp. 300.000 3. Pupuk Padat 25 Kg = Rp. 625.000 4. ZPT 10 tab = Rp. 350.000 5. Vitamin 5Lt = Rp. 475.000 Tgl 02/05/2025', 1940000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_327.pdf', '2026-02-21 13:04:04', '2026-02-21 13:05:23', NULL),
(379, 1, 1, 14, 'Juni', 'GU', '328', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan : Biji Alpukat sebanyak 4.464 Kg @Rp. 5.000,- = Rp. 22.320.000,- Tanggal 02 Mei 2025', 22320000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_328.pdf', '2026-02-21 13:04:04', '2026-02-21 13:05:33', NULL),
(380, 1, 1, 14, 'Juni', 'GU', '329', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pembersihan dan Penataan Areal Persemaian sesuai SPK Nomor : SPK. 74/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025 tanggal 02 Mei 2025', 1140000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_329.pdf', '2026-02-21 13:04:04', '2026-02-21 13:05:44', NULL),
(381, 1, 1, 14, 'Juni', 'GU', '330', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penanganan Cabutan sesuai SPK Nomor : SPK.77/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 190000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_330.pdf', '2026-02-21 13:04:04', '2026-02-21 13:05:58', NULL),
(382, 1, 1, 14, 'Juni', 'GU', '331', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penanganan Benih Biji sesuai SPK Nomor : SPK.75/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 475000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_331.pdf', '2026-02-21 13:04:04', '2026-02-21 13:06:10', NULL),
(383, 1, 1, 14, 'Juni', 'GU', '332', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penanaman Cabutan sesuai SPK Nomor : SPK.81/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 190000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_332.pdf', '2026-02-21 13:04:04', '2026-02-21 13:06:24', NULL),
(384, 1, 1, 14, 'Juni', 'GU', '333', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pencampuran Media sesuai SPK Nomor : SPK.78/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 1045000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_333.pdf', '2026-02-21 13:04:04', '2026-02-21 13:06:36', NULL),
(385, 1, 1, 14, 'Juni', 'GU', '334', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengisian Polybag seusai SPK Nomor : SPK.79/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 3515000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_334.pdf', '2026-02-21 13:04:04', '2026-02-21 13:06:46', NULL),
(386, 1, 1, 14, 'Juni', 'GU', '335', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma GHA seusai SPK Nomor : SPK.84/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 190000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_335.pdf', '2026-02-21 13:04:04', '2026-02-21 13:06:56', NULL),
(387, 1, 1, 14, 'Juni', 'GU', '336', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit seusai SPK Nomor : SPK.80/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 665000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_336.pdf', '2026-02-21 13:04:04', '2026-02-21 13:07:28', NULL),
(388, 1, 1, 14, 'Juni', 'GU', '337', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyusunan Polybag seusai SPK Nomor : SPK.82/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 1235000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_337.pdf', '2026-02-21 13:04:04', '2026-02-21 13:07:16', NULL),
(389, 1, 1, 14, 'Juni', 'GU', '338', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penaburan Benih Biji sesuai SPK Nomor : SPK.83/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 3230000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_338.pdf', '2026-02-21 13:04:04', '2026-02-21 13:07:40', NULL),
(390, 1, 1, 14, 'Juni', 'GU', '339', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pemupukan sesuai SPK Nomor : SPK.88/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025 tanggal 19 Mei 2025', 285000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_339.pdf', '2026-02-21 13:04:04', '2026-02-21 13:07:53', NULL),
(391, 1, 1, 14, 'Juni', 'GU', '340', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma OGA sesuai SPK Nomor : SPK.86/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 380000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_340.pdf', '2026-02-21 13:04:04', '2026-02-21 13:08:04', NULL),
(392, 1, 1, 14, 'Juni', 'GU', '341', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penggeseran Bibit GHA-AHA sesuai SPK Nomor : SPK.87/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 570000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_341.pdf', '2026-02-21 13:04:04', '2026-02-21 13:08:31', NULL),
(393, 1, 1, 14, 'Juni', 'GU', '342', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pemberantasan Hama dan Penyakit sesuai SPK Nomor : SPK.90/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 285000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_342.pdf', '2026-02-21 13:04:04', '2026-02-21 13:08:46', NULL),
(394, 1, 1, 14, 'Juni', 'GU', '343', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Pengepakan dan Pengangkutan Bibit sesuai SPK Nomor : SPK.89/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 1330000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_343.pdf', '2026-02-21 13:04:04', '2026-02-21 13:08:55', NULL),
(395, 1, 1, 14, 'Juni', 'GU', '344', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyapihan sesuai SPK Nomor : SPK.91/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025 Tanggal 26 Mei 2025', 2755000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_344.pdf', '2026-02-21 13:04:04', '2026-02-21 13:09:06', NULL),
(396, 1, 1, 14, 'Juni', 'GU', '345', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyulaman sesuai SPK Nomor : SPK.92/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 1425000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_345.pdf', '2026-02-21 13:04:04', '2026-02-21 13:09:16', NULL),
(397, 1, 1, 14, 'Juni', 'GU', '346', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penggeseran Bibit AHA-OGA seusai SPK Nomor : SPK.93/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 4560000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_346.pdf', '2026-02-21 13:04:04', '2026-02-21 13:09:28', NULL),
(398, 1, 1, 14, 'Juni', 'GU', '347', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Penyiangan Gulma dan Sortasi AHA seusai SPK Nomor : SPK.85/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 665000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_347.pdf', '2026-02-21 13:04:04', '2026-02-21 13:09:39', NULL),
(399, 1, 1, 14, 'Juni', 'GU', '348', '2025-06-23', '521822', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Produksi Bibit Generatif untuk Upah Sortasi Bibit dan Pemangkasan Daun sesuai SPK Nomor : SPK.94/BPDAS.BRT/PKDAS/KAP.1/PLA/05/2025', 760000.00, 'uploads/spj/2025/DRPP-00017/2025_UpTup_348.pdf', '2026-02-21 13:04:04', '2026-02-21 13:09:51', NULL),
(400, 1, 1, 16, 'Juni', 'GU', '296', '2025-06-23', '524111', 'Fatikha Kirana G. Fadani, A.Md', 11, 'Biaya Perjalanan Dinas dalam Rangka Mengantar Berkas Fisik Usulan UP RM 2025 di KPPN Banjarmasin tanggal 30 Januari 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_296.pdf', '2026-02-22 12:12:51', '2026-02-22 12:43:14', NULL),
(401, 1, 1, 16, 'Juni', 'GU', '297', '2025-06-23', '524111', 'Khairun Rizaldy', 11, 'Biaya Perjalanan Dinas dalam Rangka Mengantar Berkas Fisik Usulan UP RM 2025 di KPPN Banjarmasin tanggal 30 Januari 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_297.pdf', '2026-02-22 12:12:51', '2026-02-22 12:43:30', NULL),
(402, 1, 1, 16, 'Juni', 'GU', '298', '2025-06-23', '524111', 'Rizalu Mustaqim, S.Ak', 11, 'Biaya Perjalanan Dinas dalam Rangka Mengantar Berkas Fisik Usulan UP RM 2025 di KPPN Banjarmasin tanggal 30 Januari 2026', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_298.pdf', '2026-02-22 12:12:51', '2026-02-22 12:43:53', NULL),
(403, 1, 1, 16, 'Juni', 'GU', '299', '2025-06-23', '524111', 'Aris Mukti Prasetyo, A.Md', 11, 'Biaya Perjalanan Dinas dalam Rangka Mengantar Berkas Fisik Usulan UP RM 2025 di KPPN Banjarmasin tanggal 30 Januari 2027', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_299.pdf', '2026-02-22 12:12:51', '2026-02-22 12:44:05', NULL),
(404, 1, 1, 16, 'Juni', 'GU', '300', '2025-06-23', '524111', 'Khairun Rizaldy', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait Pengajuan Pembukaan Rekening di Aplikasi Sprint di KPPN Banjarmasin tanggal 7 Februari 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_300.pdf', '2026-02-22 12:12:51', '2026-02-22 12:44:36', NULL),
(405, 1, 1, 16, 'Juni', 'GU', '301', '2025-06-23', '524111', 'Arief Nurlyanto, S.Hut, M.Hut', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait SKPP Pindah, pensiun dan pendaftaran ulang pejabat pada SAKTi di KPPN Banjarmasin tanggal 3 Juni 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_301.pdf', '2026-02-22 12:12:51', '2026-02-22 12:44:49', NULL),
(406, 1, 1, 16, 'Juni', 'GU', '302', '2025-06-23', '524111', 'Sri Widiyaningsih, S.sos', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait SKPP Pindah, pensiun dan pendaftaran ulang pejabat pada SAKTi di KPPN Banjarmasin tanggal 3 Juni 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_302.pdf', '2026-02-22 12:12:51', '2026-02-22 12:45:03', NULL),
(407, 1, 1, 16, 'Juni', 'GU', '303', '2025-06-23', '524111', 'Sri Widiyaningsih, S.sos', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait Pengajuan Pembukaan Rekening di Aplikasi Sprint di KPPN Banjarmasin tanggal 7 Februari 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_303.pdf', '2026-02-22 12:12:51', '2026-02-22 12:45:36', NULL),
(408, 1, 1, 16, 'Juni', 'GU', '304', '2025-06-23', '524111', 'Aris Mukti Prasetyo, A.Md', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait SKPP Pindah, pensiun dan pendaftaran ulang pejabat pada SAKTi di KPPN Banjarmasin tanggal 3 Juni 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_304.pdf', '2026-02-22 12:12:51', '2026-02-22 12:46:01', NULL),
(409, 1, 1, 16, 'Juni', 'GU', '305', '2025-06-23', '524111', 'Khairun Rizaldy', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait SKPP Pindah, pensiun dan pendaftaran ulang pejabat pada SAKTi di KPPN Banjarmasin tanggal 3 Juni 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_305.pdf', '2026-02-22 12:12:51', '2026-02-22 12:46:14', NULL),
(410, 1, 1, 16, 'Juni', 'GU', '306', '2025-06-23', '524111', 'Tarkani, S.Hut', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait SKPP Pindah, pensiun dan pendaftaran ulang pejabat pada SAKTi di KPPN Banjarmasin tanggal 3 Juni 2026', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_306.pdf', '2026-02-22 12:12:51', '2026-02-22 12:46:25', NULL),
(411, 1, 1, 16, 'Juni', 'GU', '307', '2025-06-23', '524111', 'Khairun Rizaldy', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait Tutup Buku Modul GLP dan Persediaan di KPPN Banjarmasin tanggal 16 Juli 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_307.pdf', '2026-02-22 12:12:51', '2026-02-22 12:46:40', NULL),
(412, 1, 1, 16, 'Juni', 'GU', '308', '2025-06-23', '524111', 'Fatikha Kirana G. Fadani, A.Md', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait Tutup Buku Modul GLP dan Persediaan di KPPN Banjarmasin tanggal 16 Juli 2026', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_308.pdf', '2026-02-22 12:12:51', '2026-02-22 12:46:56', NULL),
(413, 1, 1, 16, 'Juni', 'GU', '309', '2025-06-23', '524111', 'Aryani Novita Sari, S.M', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait Pajak di SAKTI di KPPN Banjarmasin tanggal 3 Juni 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_309.pdf', '2026-02-22 12:12:51', '2026-02-22 12:47:13', NULL),
(414, 1, 1, 16, 'Juni', 'GU', '310', '2025-06-23', '524111', 'Aris Mukti Prasetyo, A.Md', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi terkait Tutup Buku Modul GLP dan Persediaan di KPPN Banjarmasin tanggal 16 Juli 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_310.pdf', '2026-02-22 12:12:51', '2026-02-22 12:47:33', NULL),
(415, 1, 1, 16, 'Juni', 'GU', '311', '2025-06-23', '524111', 'Rizalu Mustaqim, S.Ak', 11, 'Biaya Perjadin dalam Rangka Konsultasi Pencatatan Hibah Persemaian Liang Anggang di Aplikasi SEHATI Kemenkeu di DJPB Banjarmasin tanggal 20 Juni 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_311.pdf', '2026-02-22 12:12:51', '2026-02-22 12:47:45', NULL),
(416, 1, 1, 16, 'Juni', 'GU', '312', '2025-06-23', '524111', 'Aryani Novita Sari, S.M', 11, 'Biaya Perjadin dalam Rangka Konsultasi Pencatatan Hibah Persemaian Liang Anggang di Aplikasi SEHATI Kemenkeu di DJPB Banjarmasin tanggal 20 Juni 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_312.pdf', '2026-02-22 12:12:51', '2026-02-22 12:48:04', NULL),
(417, 1, 1, 16, 'Juni', 'GU', '313', '2025-06-23', '524111', 'Aryani Novita Sari, S.M', 11, 'Biaya Perjadin dalam Rangka Menghadiri Undangan Rapat Likuidasi KLHK menjadi Kementerian Kehutanan Tahun 2025 Lingkup Ditjen PDASRH dari BJB ke Bogor selama 5 hari mulai tgl 15 s/d 19 Juni 2025', 5576153.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_313.pdf', '2026-02-22 12:12:51', '2026-02-22 12:48:18', NULL),
(418, 1, 1, 16, 'Juni', 'GU', '314', '2025-06-23', '524111', 'Rizalu Mustaqim, S.Ak', 11, 'Biaya Perjadin dalam Rangka Menghadiri Undangan Rapat Likuidasi KLHK menjadi Kementerian Kehutanan Tahun 2025 Lingkup Ditjen PDASRH dari BJB ke Bogor selama 5 hari mulai tgl 15 s/d 19 Juni 2025', 5161653.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_314.pdf', '2026-02-22 12:12:51', '2026-02-22 12:48:29', NULL),
(419, 1, 1, 16, 'Juni', 'GU', '315', '2025-06-23', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF berupa Pengisian Bahan Bakar Tanggal 16 Juni 2025', 700074.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_315.pdf', '2026-02-22 12:12:51', '2026-02-22 12:48:44', NULL),
(420, 1, 1, 16, 'Juni', 'GU', '316', '2025-06-23', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin berupa Pemeliharaan AC tanggal 19 Mei 2025 dan 27 Mei 2025', 2297000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_316.pdf', '2026-02-22 12:12:51', '2026-02-22 12:48:59', NULL),
(421, 1, 1, 16, 'Juni', 'GU', '317', '2025-06-23', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin berupa Pembelian Aki tanggal 20 Juni 2025', 27000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_317.pdf', '2026-02-22 12:12:51', '2026-02-22 12:49:15', NULL),
(422, 1, 1, 16, 'Juni', 'GU', '318', '2025-06-23', '521219', 'Sri Widiyaningsih', 12, 'Biaya Rapat Keuangan / Anggaran dalam Rangka Peningkatan Penyerapan Anggaran TW II Tahun 2025 berupa snack dan makan siang tanggal 2 Juni 2025', 1200000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_318.pdf', '2026-02-22 12:12:51', '2026-02-22 12:49:31', NULL),
(423, 1, 1, 16, 'Juni', 'GU', '319', '2025-06-23', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1005 RA berupa Pengisian Bahan Bakar Tanggal 20 Juni 2025', 150000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_319.pdf', '2026-02-22 12:12:51', '2026-02-22 12:49:55', NULL),
(424, 1, 1, 16, 'Juni', 'GU', '320', '2025-06-23', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1005 RA berupa Pengisian Bahan Bakar Tanggal 20 Juni 2025', 100000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_320.pdf', '2026-02-22 12:12:51', '2026-02-22 12:50:08', NULL),
(425, 1, 1, 16, 'Juni', 'GU', '321', '2025-06-23', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 20 Juni 2025', 750030.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_321.pdf', '2026-02-22 12:12:51', '2026-02-22 12:53:11', NULL),
(426, 1, 1, 16, 'Juni', 'GU', '349', '2025-06-23', '522141', 'Janatun Naim, S.Hut, M.Si', 11, 'Sewa Rumah Jabatan Eselon IV th 2025 sesuai Surat Perjanjian Sewa Rumah Jabatan No : SPK.5/BPDAS.BRT/TU/SET.01.03.2025 tgl 14 Mei 2025 dan BA Pemeriksaan No. BA.62.2/BPDAS.BRT/TU/SET.01.03/5/2025 tgl 15 Mei', 21000000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_349.pdf', '2026-02-22 12:12:51', '2026-02-22 12:53:38', NULL),
(427, 1, 1, 16, 'Juni', 'GU', '350', '2025-06-23', '521211', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 23 Juni 2025', 638000.00, 'uploads/spj/2025/DRPP-00018/2025_UpTup_350.pdf', '2026-02-22 12:12:51', '2026-02-22 12:53:49', NULL),
(428, 2, 1, 17, 'Juni', 'GU', '365', '2025-06-26', '524111', 'Raden Choiruddin Alfi, S.Hut', 1, 'Biaya Perjalanan Dinas dalam Rangka Rapat Trayek Batas Luas Kawasan Hutan dan Koordinasi Persiapan Kegiatan Impact Assesment RHL di Kabupaten Tanah Bumbu selama 2 hari tgl 6-7 Mei 2025, an. Raden Choiruddin Alfi, S.Hut', 969100.00, 'uploads/spj/2025/DRPP-00019/2025_UpTup_365.pdf', '2026-02-22 12:41:54', '2026-02-22 13:17:13', NULL),
(429, 2, 1, 17, 'Juni', 'GU', '366', '2025-06-26', '524111', 'Rizki Anugrah Rahmani, A.Md', 1, 'Biaya Perjalanan Dinas dalam Rangka Groundcheck Lapangan Kegiatan Analisis Dampak (Impact Assessment) RHL Monitoring dan Evaluasi Sedimen Lokasi RHL selama 2 hr tgl 19-20 Juni 2025, an. Rizki Anugrah Rahmani, A. Md', 509100.00, 'uploads/spj/2025/DRPP-00019/2025_UpTup_366.pdf', '2026-02-22 12:41:54', '2026-02-22 13:17:55', NULL),
(430, 2, 1, 17, 'Juni', 'GU', '367', '2025-06-26', '524111', 'Dian Legina Sari, S.Hut', 1, 'Biaya Perjalanan Dinas dalam Rangka Groundcheck Lapangan Kegiatan Analisis Dampak (Impact Assessment) RHL Monitoring dan Evaluasi Sedimen Lokasi RHL di Kab. Banjar selama 3 hr tgl 18-20 Juni 2025, an. Dian Legina Sari, S.Hut', 1858200.00, 'uploads/spj/2025/DRPP-00019/2025_UpTup_367.pdf', '2026-02-22 12:41:54', '2026-02-22 13:18:34', NULL),
(431, 2, 1, 17, 'Juni', 'GU', '368', '2025-06-26', '524111', 'Dani Wijayanto, S.Si', 1, 'Biaya Perjalanan Dinas dalam Rangka Groundcheck Lapangan Kegiatan Analisis Dampak (Impact Assessment) RHL Monitoring dan Evaluasi Sedimen Lokasi RHL di Kab. Banjar selama 3 hr tgl 18-20 Juni 2025, an. Dani Wijayanto, S. Si', 1858200.00, 'uploads/spj/2025/DRPP-00019/2025_UpTup_368.pdf', '2026-02-22 12:41:54', '2026-02-22 13:18:54', NULL),
(432, 2, 1, 17, 'Juni', 'GU', '369', '2025-06-26', '524111', 'Tri Wibowo, S.Sos., M.Hut', 1, 'Biaya Perjalanan Dinas dalam Rangka Groundcheck Lapangan Kegiatan Analisis Dampak (Impact Assessment) RHL Monitoring dan Evaluasi Sedimen Lokasi RHL selama 3 hari tgl 18-20 Juni 2025, an. Tri Wibowo, S.Sos., M.Hut', 1858200.00, 'uploads/spj/2025/DRPP-00019/2025_UpTup_369.pdf', '2026-02-22 12:41:54', '2026-02-22 13:16:51', NULL),
(433, 2, 1, 18, 'Juni', 'GU', '370', '2025-06-26', '524111', 'Sahlan', 3, 'Biaya perjalanan dinas dalam rangka Bimbingan Teknis Rehabilitasi DAS P0 PT. Borneo Indobara di Wilayah Kerja Kab. Hulu Sungai Tengah selama 2 (dua) hari mulai tanggal 13 s/d 14 Juni 2025', 300000.00, 'uploads/spj/2025/DRPP-00020/2025_UpTup_370.pdf', '2026-02-22 13:13:48', '2026-02-22 13:16:21', NULL),
(434, 2, 1, 18, 'Juni', 'GU', '371', '2025-06-26', '524111', 'Juli Rama, S.Hut', 3, 'Biaya perjalanan dinas dalam rangka Bimbingan Teknis Rehabilitasi DAS PO PT. Borneo Indobara di Wilayah Kerja Kabupaten Banjar selama 2 (dua) hari mulai tanggal 11 s/d 12 Juni 2025', 300000.00, 'uploads/spj/2025/DRPP-00020/2025_UpTup_371.pdf', '2026-02-22 13:13:48', '2026-02-22 13:16:00', NULL),
(435, 2, 1, 18, 'Juni', 'GU', '372', '2025-06-26', '524111', 'Jabaruddin', 3, 'Biaya perjalanan dinas dalam rangka Bimbingan Teknis Rehabilitasi DAS PO PT. Borneo Indobara di Wilayah Kerja Kabupaten Banjar dan Hulu Sungai Tengah selama 4 (empat) hari mulai tanggal 11 s/d 14 Juni 2025.', 2147000.00, 'uploads/spj/2025/DRPP-00020/2025_UpTup_372.pdf', '2026-02-22 13:13:48', '2026-02-22 13:19:21', NULL),
(436, 2, 1, 18, 'Juni', 'GU', '373', '2025-06-26', '524111', 'Abdul Ghapur', 3, 'Biaya perjalanan dinas dalam rangka Bimbingan Teknis Rehabilitasi DAS P0 PT. Borneo Indobara di Wilayah Kerja Kab. Banjar dan Hulu Sungai Tengah selama 4 (empat) hari mulai tanggal 11 s/d 14 Juni 2025', 2147000.00, 'uploads/spj/2025/DRPP-00020/2025_UpTup_373.pdf', '2026-02-22 13:13:48', '2026-02-22 13:19:35', NULL),
(437, 2, 1, 18, 'Juni', 'GU', '383', '2025-06-26', '524111', 'Arif Susianto', 3, 'Biaya Perjalanan Dinas dalam Rangka Menghadiri Undangan Rapat Pembahasan dan Rekonsilisasi dan Reklamasi Hutan Pemegang PPKH di Provinsi Kalimantan Tengah selama 2 (dua) hari dari tanggal 15 - 16 Mei 2025', 917000.00, 'uploads/spj/2025/DRPP-00020/2025_UpTup_383.pdf', '2026-02-22 13:13:48', '2026-02-22 13:19:48', NULL),
(438, 2, 1, 18, 'Juni', 'GU', '384', '2025-06-26', '524111', 'Agus Dwi Rahmanto', 3, 'Biaya Perjalanan Dinas dalam Rangka Menghadiri Undangan Rapat Pembahasan dan Rekonsilisasi dan Reklamasi Hutan Pemegang PPKH di Provinsi Kalimantan Tengah selama 2 (dua) hari dari tanggal 15 - 16 Mei 2025', 1567000.00, 'uploads/spj/2025/DRPP-00020/2025_UpTup_384.pdf', '2026-02-22 13:13:48', '2026-02-22 13:20:18', NULL),
(439, 2, 1, 19, 'Juni', 'GU', '364', '2025-06-26', '524111', 'Maman Sudirman', 18, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi ke BPDAS Ketahun di Bengkulu tanggal 2-3 Mei 2925', 2463230.00, 'uploads/spj/2025/DRPP-00021/2025_UpTup_364.pdf', '2026-02-22 14:12:40', '2026-02-22 14:13:32', NULL),
(440, 2, 1, 19, 'Juni', 'GU', '374', '2025-06-26', '524111', 'Miftachul Huda', 19, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P2 380 Ha di Desa Hinas Kiri, Kab. Hulu Sungai Tengah selama 3 (tiga) hari mulai tanggal 26 - 28 Mei 2025', 1558000.00, 'uploads/spj/2025/DRPP-00021/2025_UpTup_374.pdf', '2026-02-22 14:12:40', '2026-02-22 14:13:43', NULL),
(441, 2, 1, 19, 'Juni', 'GU', '375', '2025-06-26', '524111', 'Abdul Ghapur', 19, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P2 380 Ha di Desa Hinas Kiri, Kab. Hulu Sungai Tengah selama 3 (tiga) hari mulai tanggal 26 - 28 Mei 2025', 1908000.00, 'uploads/spj/2025/DRPP-00021/2025_UpTup_375.pdf', '2026-02-22 14:12:40', '2026-02-22 14:13:53', NULL),
(442, 2, 1, 19, 'Juni', 'GU', '376', '2025-06-26', '524111', 'Muhammad Yasin', 18, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P1 di Desa Sepapah selama 2 (dua) hari mulai tanggal 12 s/d 14 Juni 2025', 450000.00, 'uploads/spj/2025/DRPP-00021/2025_UpTup_376.pdf', '2026-02-22 14:12:40', '2026-02-22 14:14:02', NULL),
(443, 2, 1, 19, 'Juni', 'GU', '377', '2025-06-26', '524111', 'Arief Nurlyanto, S.Hut, M.Hut', 18, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P1 di Desa Sepapah selama 4 (empat) hari mulai tanggal 11 s/d 14 Juni 2025', 1858200.00, 'uploads/spj/2025/DRPP-00021/2025_UpTup_377.pdf', '2026-02-22 14:12:40', '2026-02-22 14:14:12', NULL),
(444, 2, 1, 19, 'Juni', 'GU', '378', '2025-06-26', '524111', 'Arif Susianto', 18, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P1 di Desa Sepapah selama 4 (empat) hari mulai tanggal 11 s/d 14 Juni 2025', 2213000.00, 'uploads/spj/2025/DRPP-00021/2025_UpTup_378.pdf', '2026-02-22 14:12:40', '2026-02-22 14:14:22', NULL),
(445, 2, 1, 19, 'Juni', 'GU', '379', '2025-06-26', '524111', 'Agus Dwi Rahmanto', 18, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P1 di Desa Sepapah selama 4 (empat) hari mulai tanggal 11 s/d 14 Juni 2025', 3088000.00, 'uploads/spj/2025/DRPP-00021/2025_UpTup_379.pdf', '2026-02-22 14:12:40', '2026-02-22 14:14:33', NULL),
(446, 2, 1, 19, 'Juni', 'GU', '387', '2025-06-26', '524111', 'Abdul Ghapur', 19, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P2 di Desa Hinas Kiri, Kab. Hulu Sungai Tengah mulai tanggal 08 s/d 09 Mei 2025', 1269000.00, 'uploads/spj/2025/DRPP-00021/2025_UpTup_387.pdf', '2026-02-22 14:12:40', '2026-02-22 14:14:45', NULL),
(447, 2, 1, 19, 'Juni', 'GU', '388', '2025-06-26', '524111', 'Fayakun Saleh', 20, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi Kegiatan UPSA di Desa Malilingin, Kab. Hulu Sungai Selatan tanggal 22 - 23 April 2025', 969000.00, 'uploads/spj/2025/DRPP-00021/2025_UpTup_388.pdf', '2026-02-22 14:12:40', '2026-02-22 14:14:55', NULL),
(448, 2, 1, 20, 'Juni', 'GU', '380', '2025-06-26', '524111', 'Fatikha Kirana G. Fadani, A.Md', 14, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi RHL Mangrove P2 di Desa Pantai Baru selama 3 (tiga) hari mulai tanggal 14 s/d 16 Mei 2025', 1558000.00, 'uploads/spj/2025/DRPP-00022/2025_UpTup_380.pdf', '2026-02-22 14:24:50', '2026-02-22 14:25:17', NULL),
(449, 2, 1, 20, 'Juni', 'GU', '381', '2025-06-26', '524111', 'Jabaruddin', 14, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi RHL Mangrove P2 di Desa Pantai Baru selama 3 (tiga) hari mulai tanggal 14 s/d 16 Mei 2025', 2558000.00, 'uploads/spj/2025/DRPP-00022/2025_UpTup_381.pdf', '2026-02-22 14:24:50', '2026-02-22 14:25:28', NULL),
(450, 2, 1, 20, 'Juni', 'GU', '382', '2025-06-26', '524111', 'Abdul Ghapur', 14, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi RHL Mangrove P2 di Desa Pantai Baru selama 3 (tiga) hari mulai tanggal 14 s/d 16 Mei 2026', 1558000.00, 'uploads/spj/2025/DRPP-00022/2025_UpTup_382.pdf', '2026-02-22 14:24:50', '2026-02-22 14:25:42', NULL),
(451, 2, 1, 20, 'Juni', 'GU', '385', '2025-06-26', '524111', 'Fayakun Saleh', 17, 'Biaya Perjalanan Dinas dalam Rangka Monitoring Kegiatan Mangrove di Desa Sabuhur Kabupaten Tanah Laut selama 1 (satu) hari tanggal 2 Juni 2025', 380000.00, 'uploads/spj/2025/DRPP-00022/2025_UpTup_385.pdf', '2026-02-22 14:24:50', '2026-02-22 14:25:52', NULL),
(452, 2, 1, 20, 'Juni', 'GU', '386', '2025-06-26', '524111', 'Nuning Elmayani', 17, 'Biaya Perjalanan Dinas dalam Rangka Monitoring Kegiatan Mangrove di Desa Sabuhur Kabupaten Tanah Laut selama 1 (satu) hari tanggal 2 Juni 2025', 380000.00, 'uploads/spj/2025/DRPP-00022/2025_UpTup_386.pdf', '2026-02-22 14:24:50', '2026-02-22 14:26:02', NULL),
(453, 1, 1, 21, 'Juli', 'GU', '433', '2025-07-11', '523121', 'Agus Akhirudin', 6, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF berupa Pengisian Bahan Bakar Tanggal 2 Juli 2025', 699960.00, 'uploads/spj/2025/DRPP-00027/2025_UpTup_433.pdf', '2026-02-22 14:24:50', '2026-02-22 14:26:29', NULL),
(454, 1, 1, 21, 'Juli', 'GU', '468', '2025-07-21', '523121', 'Rizalu Mustaqim', 6, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 08 Juli 2025', 200000.00, 'uploads/spj/2025/DRPP-00027/2025_UpTup_468.pdf', '2026-02-22 14:24:50', '2026-02-22 14:26:43', NULL),
(455, 1, 1, 21, 'Juli', 'GU', '469', '2025-07-21', '523121', 'Rizalu Mustaqim', 6, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF berupa Pengisian Bahan Bakar Tanggal 09 Juli 2025', 824933.00, 'uploads/spj/2025/DRPP-00027/2025_UpTup_469.pdf', '2026-02-22 14:24:50', '2026-02-22 14:26:59', NULL),
(456, 1, 1, 23, 'Juli', 'GU', '401', '2025-07-07', '524111', 'Ir. Supriyanto Sukmo Sejati, M.Si', 26, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi Kegiatan Penyusunan RTnRH dan Menghadiri Sosialisasi Toolbox Aplikasi RURHL-DAS dan SinkronNet Sink 2030 di Yogyakarta selama 5 hr tanggal 11-15 Juni 2025, an. Ir. Supriyanto', 4955600.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_401.pdf', '2026-02-22 15:31:11', '2026-02-22 15:32:30', NULL),
(457, 1, 1, 23, 'Juli', 'GU', '402', '2025-07-07', '524111', 'Ir. Supriyanto Sukmo Sejati, M.Si', 26, 'Biaya Perjalanan Dinas dalam Rangka Groundcheck lapangan kegiatan penyusunan RTnRH di Kabupaten Hulu Sungai Tengah selama 3 hari tanggal 3-5 Juni 2025, an. Ir. Supriyanto Sukmo Sejati, M. Si', 1140000.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_402.pdf', '2026-02-22 15:31:11', '2026-02-22 15:32:44', NULL),
(458, 1, 1, 23, 'Juli', 'GU', '403', '2025-07-07', '524111', 'Tri Wibowo, S.Sos., M.Hut', 26, 'Biaya Perjalanan Dinas dalam Rangka Groundcheck lapangan kegiatan penyusunan RTnRH di Kabupaten Hulu Sungai Tengah selama 3 hari tanggal 3-5 Juni 2025, Tri Wibowo, S.Sos., M. Hut', 2970000.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_403.pdf', '2026-02-22 15:31:11', '2026-02-22 15:32:53', NULL),
(459, 1, 1, 23, 'Juli', 'GU', '404', '2025-07-07', '524111', ' Dani Wijayanto, S.Si', 26, 'Biaya Perjalanan Dinas dalam Rangka Groundcheck lapangan kegiatan penyusunan RTnRH di Kab. Hulu Sungai Tengah selama 3 hr tgl 3-5 Juni 2025, an. Dani Wijayanto, S.Si', 2020000.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_404.pdf', '2026-02-22 15:31:11', '2026-02-22 15:33:04', NULL),
(460, 1, 1, 23, 'Juli', 'GU', '405', '2025-07-07', '524111', 'Syarif Hidayat, S.Hut', 26, 'Biaya Perjalanan Dinas dalam Rangka Groundcheck lapangan kegiatan penyusunan RTnRH di Kab. Hulu Sungai Tengah selama 1 hr tgl 4 Juni 2025, ya. Syarif Hidayat, S.Hut', 150000.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_405.pdf', '2026-02-22 15:31:11', '2026-02-22 15:33:14', NULL),
(461, 1, 1, 23, 'Juli', 'GU', '406', '2025-07-07', '524111', 'Dani Wijayanto, S.Si', 26, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi Kegiatan Penyusunan RTnRH dan Menghadiri Sosisalisasi Toolbox Aplikasi RURHL-DAS dan SinkronNet Sink 2030 di Yogyakarta selama 5 hr tgl 10-14 Juni 2025, an. Dani Wiyajanto, S.Si', 7964902.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_406.pdf', '2026-02-22 15:31:11', '2026-02-22 15:33:24', NULL),
(462, 1, 1, 23, 'Juli', 'GU', '407', '2025-07-07', '524111', 'Hendry Ramadani, S.Hut', 26, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi Kegiatan Penyusunan RTnRH dan Menghadiri Sosisalisasi Toolbox Aplikasi RURHL-DAS dan SinkronNet Sink 2030 di Yogyakarta selama 5 hr tgl 10-14 Juni 2025, an. Hendry Ramadani, S.Hut', 7237630.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_407.pdf', '2026-02-22 15:31:11', '2026-02-22 15:33:33', NULL),
(463, 1, 1, 23, 'Juli', 'GU', '408', '2025-07-07', '524111', 'Tri Wibowo, S.Sos., M.Hut', 26, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi Kegiatan Penyusunan RTnRH dan Menghadiri Sosisalisasi Toolbox Aplikasi RURHL-DAS dan SinkronNet Sink 2030 di Yogyakarta selama 5 hari tgl 10 s.d 14 Juni 2025, an. Tri Wibowo, S.Sos., M.Hut', 8178953.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_408.pdf', '2026-02-22 15:31:11', '2026-02-22 15:33:45', NULL),
(464, 1, 1, 23, 'Juli', 'GU', '409', '2025-07-07', '524111', 'Hendry Ramadani, S.Hut', 26, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi Penyusunan RTnRH dan Menghadiri Undangan Sidang Pleno I Komisi Irigasi Tanah Laut dan Koordinasi Kegiatan Penyusunan RTnRH selama 2 hr tgl 4-5 Juni 2025, an. Hendry Ramadani, S.Hut', 2159102.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_409.pdf', '2026-02-22 15:31:11', '2026-02-22 15:34:08', NULL),
(465, 1, 1, 23, 'Juli', 'GU', '410', '2025-07-07', '524111', 'Tri Wibowo, S.Sos., M.Hut', 26, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi Kegiatan RTnRH di BPDAS Kapuas, selama 3 hari tanggal 8 s.d 10 Mei 2025, an. Tri Wibowo, S.Sos., M.Hut', 4423875.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_410.pdf', '2026-02-22 15:31:11', '2026-02-22 15:34:21', NULL),
(466, 1, 1, 23, 'Juli', 'GU', '411', '2025-07-07', '524111', 'Rahmat Razali, SP., M.Sc', 26, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi Kegiatan Penyusunan RTnRH dan Rehabilitasi DAS Wilayah Kalimantan Tengah selama 1 hari tanggal 17 April 2025, an. Rahmat Razali, SP. , M.Sc', 860000.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_411.pdf', '2026-02-22 15:31:11', '2026-02-22 15:34:35', NULL),
(467, 1, 1, 23, 'Juli', 'GU', '412', '2025-07-07', '524111', 'Muhammad Agus Akhirudin', 26, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi Kegiatan Penyusunan RTnRH dan Rehabilitasi DAS Wilayah Kalimantan Tengah selama 1 hari tanggal 17 April 2025, an. M. Agus Akhirudin', 360000.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_412.pdf', '2026-02-22 15:31:11', '2026-02-22 15:34:47', NULL),
(468, 1, 1, 23, 'Juli', 'GU', '413', '2025-07-07', '524111', 'Rahmat Razali, SP, M.Sc', 26, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi dan Koordinasi Pelaksanaan Kegiatan Penyusunan RTnRH Wilayah Kerja dan Batas DAS di BPDAS Kahayan selama 1 hari tanggal 28 April 2025, an. Rahmat Razali, SP, M.Sc', 860000.00, 'uploads/spj/2025/DRPP-00024/2025_UpTup_413.pdf', '2026-02-22 15:31:11', '2026-02-22 15:35:01', NULL),
(469, 1, 1, 24, 'Juli', 'GU', '417', '2025-07-11', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan Laptop Asus tanggal 26 Juni 2025', 600000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_417.pdf', '2026-02-22 21:15:53', '2026-02-22 21:21:29', NULL),
(470, 1, 1, 24, 'Juli', 'GU', '418', '2025-07-11', '524111', 'Aryani Novita Sari, S.M', 11, 'Biaya Perjalanan Dinas dalam Rangka Konsultasi Pencatatan Hibah Persemaian Liang Anggang di Aplikasi SEHATI Kemenkeu di DJPB Banjarmasin tanggal 2 Juli 2025', 150000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_418.pdf', '2026-02-22 21:15:53', '2026-02-22 21:21:40', NULL),
(471, 1, 1, 24, 'Juli', 'GU', '419', '2025-07-11', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pembelian Alat AC Daikin tanggal 30 Juni 2025', 1750000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_419.pdf', '2026-02-22 21:15:53', '2026-02-22 21:21:49', NULL),
(472, 1, 1, 24, 'Juli', 'GU', '420', '2025-07-11', '524111', 'Srie Endah Listiani', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 1 Juli 2025', 718000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_420.pdf', '2026-02-22 21:15:53', '2026-02-22 21:21:59', NULL),
(473, 1, 1, 24, 'Juli', 'GU', '421', '2025-07-11', '521211', 'Aryani Novita Sari, S.M', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal 20 Mei 2025', 177000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_421.pdf', '2026-02-22 21:15:53', '2026-02-22 21:22:09', NULL),
(474, 1, 1, 24, 'Juli', 'GU', '422', '2025-07-11', '521114', 'Amir', 11, 'Biaya Pengiriman Surat Dinas tanggal 27 Juni 2025', 4900.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_422.pdf', '2026-02-22 21:15:53', '2026-02-22 21:22:21', NULL),
(475, 1, 1, 24, 'Juli', 'GU', '423', '2025-07-11', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1005 RA berupa Pengisian Bahan Bakar Tanggal 30 Juni 2025', 200000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_423.pdf', '2026-02-22 21:15:53', '2026-02-22 21:22:39', NULL),
(476, 1, 1, 24, 'Juli', 'GU', '424', '2025-07-11', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan AC tanggal 26 Juni 2025', 500000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_424.pdf', '2026-02-22 21:15:53', '2026-02-22 21:22:49', NULL),
(477, 1, 1, 24, 'Juli', 'GU', '425', '2025-07-11', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 24 Juni 2025', 645840.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_425.pdf', '2026-02-22 21:15:53', '2026-02-22 21:22:58', NULL),
(478, 1, 1, 24, 'Juli', 'GU', '426', '2025-07-11', '523121', 'Agus Akhirudin', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF berupa Pengisian Bahan Bakar Tanggal 24 Juni 2025', 773766.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_426.pdf', '2026-02-22 21:15:53', '2026-02-22 21:23:06', NULL),
(479, 1, 1, 24, 'Juli', 'GU', '427', '2025-07-11', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1346 PV berupa Pengisian Bahan Bakar Tanggal 23 Juni 2025', 200000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_427.pdf', '2026-02-22 21:15:53', '2026-02-22 21:23:16', NULL),
(480, 1, 1, 24, 'Juli', 'GU', '428', '2025-07-11', '521832', 'Fatikha Kirana Gita Fadani, A.Md', 11, 'Biaya Belanja Barang Persediaan Lainnya berupa Pembelian ATK tanggal 24 Juni 2025', 66000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_428.pdf', '2026-02-22 21:15:53', '2026-02-22 21:23:28', NULL),
(481, 1, 1, 24, 'Juli', 'GU', '429', '2025-07-11', '521832', 'Fatikha Kirana Gita Fadani, A.Md', 11, 'Biaya Belanja Barang Persediaan Lainnya berupa Pembelian ATK tanggal 24 Juni 2025', 960000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_429.pdf', '2026-02-22 21:15:53', '2026-02-22 21:23:38', NULL),
(482, 1, 1, 24, 'Juli', 'GU', '430', '2025-07-11', '524111', 'Gusti Yudhi Irawan, S.E', 11, 'Biaya Perjalanan Dinas dalam Rangka Belanja Modal Persemaian Liang Anggang di Banjarmasin tanggal 7 Juli 2025', 150000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_430.pdf', '2026-02-22 21:15:53', '2026-02-22 21:23:49', NULL),
(483, 1, 1, 24, 'Juli', 'GU', '431', '2025-07-11', '521219', 'Sri Widiyaningsih', 12, 'Biaya Rapat Korwil UPT Kementrian Kehutanan Prov. Kalsel berupa Pembelian Snack dan Makan Siang tanggal 18 Februari 2025', 1800000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_431.pdf', '2026-02-22 21:15:53', '2026-02-22 21:24:05', NULL),
(484, 1, 1, 24, 'Juli', 'GU', '432', '2025-07-11', '521219', 'Sri Widiyaningsih', 12, 'Biaya Rapat Koordinasi Kehutanan Lingkup Prov. Kalimantan Selatan berupa Pembelian Snack dan Makan Siang tanggal 3 Februari 2025', 1200000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_432.pdf', '2026-02-22 21:15:53', '2026-02-22 21:24:25', NULL),
(485, 1, 1, 24, 'Juli', 'GU', '452', '2025-07-15', '522112', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Daya dan Jasa Pembayaran Rekening  PDAM No. 05114772627, No. 05114781694, No. 05114772397, No. 161204287232 untuk bulan Juli 2025', 634044.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_452.pdf', '2026-02-22 21:15:53', '2026-02-22 21:25:10', NULL),
(486, 1, 1, 24, 'Juli', 'GU', '453', '2025-07-15', '522113', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Daya dan Jasa Pembayaran Rekening PDAM No. 06002860 dan No. 07000330 untuk bulan Juli 2025', 3574000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_453.pdf', '2026-02-22 21:15:53', '2026-02-22 21:25:19', NULL),
(487, 1, 1, 24, 'Juli', 'GU', '454', '2025-07-15', '522112', 'Fatikha Kirana Gita Fadani, A.Md', 7, 'Biaya Langganan Daya dan Jasa berupa Pembayaran Internet PLN Icon Plus ID pelanggan 311290002613 bulan Juli 2025', 6105000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_454.pdf', '2026-02-22 21:15:53', '2026-02-22 21:25:33', NULL),
(488, 1, 1, 24, 'Juli', 'GU', '455', '2025-07-15', '523121', 'Syaiful Rahkman', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1346 PV berupa Pengisian Bahan Bakar Tanggal 03 Juli 2025', 200000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_455.pdf', '2026-02-22 21:15:53', '2026-02-22 21:25:46', NULL),
(489, 1, 1, 24, 'Juli', 'GU', '456', '2025-07-15', '523121', 'Rizalu Mustaqim', 16, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 No Polisi DA 1005 RA berupa Pengisian Bahan Bakar Tanggal 09 Juli 2025', 200000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_456.pdf', '2026-02-22 21:15:53', '2026-02-22 21:25:57', NULL),
(490, 1, 1, 24, 'Juli', 'GU', '457', '2025-07-15', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pembelian Aki tanggal 7 Juli 2025', 28000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_457.pdf', '2026-02-22 21:15:53', '2026-02-22 21:26:16', NULL),
(491, 1, 1, 24, 'Juli', 'GU', '458', '2025-07-15', '523121', 'Abdul Bari', 16, 'Biaya Pemeliharaan Peralatan dan Mesin Kantor berupa Pemeliharaan Printer tanggal 7 Juli 2025', 385000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_458.pdf', '2026-02-22 21:15:53', '2026-02-22 21:26:40', NULL),
(492, 1, 1, 24, 'Juli', 'GU', '462', '2025-07-21', '523111', 'Perdana Eka Putra, SP', 11, 'Biaya Pemeliharaan Gedung dan Bangunan tanggal 14 Juli 2025', 240000.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_462.pdf', '2026-02-22 21:15:53', '2026-02-22 21:26:51', NULL),
(493, 1, 1, 24, 'Juli', 'GU', '463', '2025-07-21', '523111', 'Ir. Supriyanto Sukmo Sejati, M.Si', 11, 'Biaya Perjadin dalam Rangka Menghadiri Rapat Monev TW II dan Strategi Percepatan Penyusunan Rantek BKTA Sumber Dana APBN dan Folu Net Sink 2030 TA 2025 di Bogor dan Koordinasi dari BJB ke Solo selama 6 hari mulai tgl 9 s/d 14', 5056530.00, 'uploads/spj/2025/DRPP-00025/2025_UpTup_463.pdf', '2026-02-22 21:15:53', '2026-02-22 21:26:27', NULL),
(494, 1, 1, 25, 'Juli', 'GU', '470', '2025-07-21', '521114', 'Abdul Bari', 11, 'Biaya Pengiriman Surat Dinas tanggal 8 Juli 2025', 55000.00, 'uploads/spj/2025/DRPP-00026/2025_UpTup_470.pdf', '2026-02-22 21:20:38', '2026-02-22 21:24:59', NULL),
(495, 1, 1, 25, 'Juli', 'GU', '471', '2025-07-21', '521111', 'Perdana Eka Putra, SP', 11, 'Biaya Pemeliharaan Gedung dan Bangunan Kantor berupa Biaya Cleaning Service (Apr s.d Des) Pembayaran bulan Juni TA.2025 sesuai SPK No. SPK.004/BPDAS.BRT/TU/KAP.3.10/4/2025 tgl 8 Apr 2025', 5000000.00, 'uploads/spj/2025/DRPP-00026/2025_UpTup_471.pdf', '2026-02-22 21:20:38', '2026-02-22 21:24:49', NULL),
(496, 1, 1, 25, 'Juli', 'GU', '472', '2025-07-21', '521111', 'Srie Endah Listiani, S.AB', 11, 'Biaya Operasional Kantor berupa Keperluan Sehari-hari Perkantoran tanggal  8 & 18 Juli 2025', 1918000.00, 'uploads/spj/2025/DRPP-00026/2025_UpTup_472.pdf', '2026-02-22 21:20:38', '2026-02-22 21:24:38', NULL),
(497, 2, 1, 22, 'Juli', 'GU', '434', '2025-07-11', '524111', 'Dani Wijayanto, S.Si', 25, 'Biaya Perjalanan Dinas dalam Rangka Orientasi Awal, Risalah Lapangan, Pengukuran dan Pemancangan Patok Batas Kegiatan Penyusunan Rancangan Teknis RHL T-1 di Kabupaten HST selama 3 hr tgl 2-4 Juli 2025, an. Dani Wijayanto, S.Si', 1734100.00, 'uploads/spj/2025/DRPP-00028/2025_UpTup_434.pdf', '2026-02-22 21:37:57', '2026-02-22 21:38:49', NULL),
(498, 2, 1, 22, 'Juli', 'GU', '435', '2025-07-11', '524111', 'Madiatul Qiftiah, S.Hut', 25, 'Biaya Perjalanan Dinas dalam Rangka Orientasi Awal, Risalah Lapangan, Pengukuran dan Pemancangan Patok Batas Kegiatan Penyusunan Rancangan Teknis RHL T-1 di Kabupaten HST selama 3 hr tgl 2-4 Juli 2025, an. Madiatul Qiftiah, S.Hut', 2284100.00, 'uploads/spj/2025/DRPP-00028/2025_UpTup_435.pdf', '2026-02-22 21:37:57', '2026-02-22 21:39:34', NULL),
(499, 2, 1, 22, 'Juli', 'GU', '436', '2025-07-11', '524111', 'Aldha Alfiani Noer Dwi, S.Hut', 25, 'Biaya Perjalanan Dinas dalam Rangka Orientasi Awal, Risalah Lapangan, Pengukuran dan Pemancangan Patok Batas Kegiatan Penyusunan Rancangan Teknis RHL T-1 di Kabupaten HST selama 3 hr tgl 2-4 Juli 2025, an. Aldha Alfiani Noer Dwi, S.Hut', 1734100.00, 'uploads/spj/2025/DRPP-00028/2025_UpTup_436.pdf', '2026-02-22 21:37:57', '2026-02-22 21:39:42', NULL),
(500, 2, 1, 22, 'Juli', 'GU', '437', '2025-07-11', '524111', 'Prof.Dr.Ir.H.Syarifudin Kadir, M.Si', 25, 'Biaya Perjalanan Dinas dalam Rangka Orientasi Awal, Risalah Lapangan, Pengukuran dan Pemancangan Patok Batas Kegiatan Penyusunan Rancangan Teknis RHL T-1 di Kabupaten HST selama 3 hr tgl 2-4 Juli 2025, an. Prof.Dr.Ir.H.Syarifudin Kadir, M.Si', 1349100.00, 'uploads/spj/2025/DRPP-00028/2025_UpTup_437.pdf', '2026-02-22 21:37:57', '2026-02-22 21:39:52', NULL),
(501, 2, 1, 22, 'Juli', 'GU', '438', '2025-07-11', '524111', 'Rizalu Mustaqim, S. Ak', 25, 'Biaya Perjalanan Dinas dalam Rangka Orientasi Awal, Risalah Lapangan, Pengukuran dan Pemancangan Patok Batas Kegiatan Penyusunan Rancangan Teknis RHL T-1 di Kabupaten HST selama 3 hr tgl 2-4 Juli 2025, an. Rizalu Mustaqim, S. Ak', 1349100.00, 'uploads/spj/2025/DRPP-00028/2025_UpTup_438.pdf', '2026-02-22 21:37:57', '2026-02-22 21:39:24', NULL);
INSERT INTO `up_tup` (`id`, `id_sd`, `id_ppk`, `id_drpp`, `bln_realisasi`, `cara_bayar`, `no_spj`, `tgl_spj`, `akun`, `penerima`, `id_kegiatan`, `uraian`, `jumlah`, `file_path`, `created_at`, `updated_at`, `deleted_at`) VALUES
(502, 2, 1, 22, 'Juli', 'GU', '439', '2025-07-11', '524111', 'Alfian Inany, S. Hut', 25, 'Biaya Perjalanan Dinas dalam Rangka Orientasi Awal, Risalah Lapangan, Pengukuran dan Pemancangan Patok Batas Kegiatan Penyusunan Rancangan Teknis RHL T-1 di Kabupaten HST selama 3 hr tgl 2-3 Juli 2025, an. Alfian Inany, S. Hut', 509100.00, 'uploads/spj/2025/DRPP-00028/2025_UpTup_439.pdf', '2026-02-22 21:37:57', '2026-02-22 21:39:11', NULL),
(503, 2, 1, 26, 'Juli', 'GU', '464', '2025-07-21', '524111', 'Abdul Ghapur', 19, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P2 380 Ha di Desa Hinas Kiri, Kab. Hulu Sungai Tengah selama 4 (empat) hari tanggal 9 - 12 Juli 2025', 2747000.00, 'uploads/spj/2025/DRPP-00029/2025_UpTup_464.pdf', '2026-02-22 22:25:48', '2026-02-22 22:33:58', NULL),
(504, 2, 1, 26, 'Juli', 'GU', '465', '2025-07-21', '524111', 'Miftachul Huda', 19, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P2 380 Ha di Desa Hinas Kiri, Kab. Hulu Sungai Tengah selama 4 (empat) hari tanggal 9 - 12 Juli 2025', 2147000.00, 'uploads/spj/2025/DRPP-00029/2025_UpTup_465.pdf', '2026-02-22 22:25:48', '2026-02-22 22:34:09', NULL),
(505, 2, 1, 26, 'Juli', 'GU', '466', '2025-07-21', '524111', 'Abdul Bari', 19, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P2 380 Ha di Desa Hinas Kiri, Kab. Hulu Sungai Tengah selama 4 (empat) hari tanggal 9 - 12 Juli 2025', 2147000.00, 'uploads/spj/2025/DRPP-00029/2025_UpTup_466.pdf', '2026-02-22 22:25:48', '2026-02-22 22:34:22', NULL),
(506, 2, 1, 26, 'Juli', 'GU', '467', '2025-07-21', '524111', 'Agung Rahmadi', 19, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P2 380 Ha di Desa Hinas Kiri, Kab. Hulu Sungai Tengah selama 4 (empat) hari tanggal 9 - 12 Juli 2025', 2147000.00, 'uploads/spj/2025/DRPP-00029/2025_UpTup_467.pdf', '2026-02-22 22:25:48', '2026-02-22 22:34:37', NULL),
(507, 2, 1, 27, 'Juli', 'GU', '459', '2025-07-15', '532111', 'Yulitanto Syahid, S.Hut, M.Si', 4, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan Mesin Potong Rumput sebanyak 4 Unit, tanggal 14 Juli 2025', 15987208.00, 'uploads/spj/2025/DRPP-00031/2025_UpTup_459.pdf', '2026-02-22 22:29:19', '2026-02-22 22:34:57', NULL),
(508, 2, 1, 27, 'Juli', 'GU', '460', '2025-07-15', '532111', 'Yulitanto Syahid, S.Hut, M.Si', 4, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan Mesin Pengaduk Tanah sebanyak 1 Unit, tanggal 14 Juli 2025', 9980000.00, 'uploads/spj/2025/DRPP-00031/2025_UpTup_460.pdf', '2026-02-22 22:29:19', '2026-02-22 22:35:09', NULL),
(509, 2, 1, 27, 'Juli', 'GU', '461', '2025-07-15', '532111', 'Yulitanto Syahid, S.Hut, M.Si', 4, 'Biaya Produksi Bibit Berkualitas pada Persemaian Liang Anggang BPDAS Barito Tahun 2025 berupa Pengadaan Mesin Pompar Air Listrik sebanyak 2 Unit, tanggal 14 Juli 2025', 9901200.00, 'uploads/spj/2025/DRPP-00031/2025_UpTup_461.pdf', '2026-02-22 22:29:19', '2026-02-22 22:35:19', NULL),
(510, 1, 1, 28, 'Juli', 'GU', '414', '2025-07-11', '521219', 'Nolianto Ananda', 22, 'Biaya Pengembangan / Forum Peduli Das berupa Pembelian Konsumsi (Nasi Kotak) 25 pcs @ Rp. 40.000,- Snack box 25 pcs @ Rp. 15.000,- pada tanggal 23 Juni 2025', 1375000.00, 'uploads/spj/2025/DRPP-00032/2025_UpTup_414.pdf', '2026-02-22 22:33:13', '2026-02-22 22:35:34', NULL),
(511, 1, 1, 28, 'Juli', 'GU', '415', '2025-07-11', '521213', 'Prof.Dr.Ir.H.Syarifudin Kadir, M.Si', 22, 'Biaya Pengembangan / Forum Peduli Das berupa Honorium Narasumber. Daftar Penerimaan terlampir', 2000000.00, 'uploads/spj/2025/DRPP-00032/2025_UpTup_415.pdf', '2026-02-22 22:33:13', '2026-02-22 22:35:47', NULL),
(512, 1, 1, 28, 'Juli', 'GU', '416', '2025-07-11', '521213', 'Ir. Alip Winarto, S.Hut., M.Si', 22, 'Biaya Pengembangan / Forum Peduli Das berupa Honorium Narasumber. Daftar Penerimaan terlampir', 900000.00, 'uploads/spj/2025/DRPP-00032/2025_UpTup_416.pdf', '2026-02-22 22:33:13', '2026-02-22 22:36:10', NULL),
(513, 2, 1, 29, 'Juli', 'GU', '483', '2025-07-22', '524111', 'Agus Dwi Rahmanto', 3, 'Biaya Perjalanan Dinas dalam Rangka Bimbingan Teknis Rehabilitasi DAS P0 PT. Yiwan Mining di Desa Emil, Kab.Tanah Bumbu selama 4 (empat) hari tanggal 24-27 Juni 2025', 2147000.00, 'uploads/spj/2025/DRPP-00034/2025_UpTup_483.pdf', '2026-02-22 22:52:41', '2026-02-22 22:53:21', NULL),
(514, 2, 1, 29, 'Juli', 'GU', '484', '2025-07-22', '524111', 'Fayakun Saleh', 3, 'Biaya Perjalanan Dinas dalam Rangka Bimbingan Teknis Rehabilitasi DAS P0 PT. Yiwan Mining di Desa Emil, Kab.Tanah Bumbu selama 4 (empat) hari tanggal 24-27 Juni 2025', 2147000.00, 'uploads/spj/2025/DRPP-00034/2025_UpTup_484.pdf', '2026-02-22 22:52:41', '2026-02-22 22:53:31', NULL),
(515, 2, 1, 29, 'Juli', 'GU', '485', '2025-07-22', '524111', 'Miftachul Huda', 3, 'Biaya Perjalanan Dinas dalam Rangka Bimbingan Teknis Rehabilitasi DAS P0 PT. Yiwan Mining di Desa Emil, Kab.Tanah Bumbu selama 4 (empat) hari tanggal 24-27 Juni 2025', 2147000.00, 'uploads/spj/2025/DRPP-00034/2025_UpTup_485.pdf', '2026-02-22 22:52:41', '2026-02-22 22:53:40', NULL),
(516, 2, 1, 29, 'Juli', 'GU', '486', '2025-07-22', '524111', 'Khairun Rizaldy', 3, 'Biaya Perjalanan Dinas dalam Rangka Bimbingan Teknis Rehabilitasi DAS P0 PT. Yiwan Mining di Desa Emil, Kab.Tanah Bumbu selama 4 (empat) hari tanggal 24-27 Juni 2025', 2147000.00, 'uploads/spj/2025/DRPP-00034/2025_UpTup_486.pdf', '2026-02-22 22:52:41', '2026-02-22 22:54:04', NULL),
(517, 2, 1, 29, 'Juli', 'GU', '487', '2025-07-22', '524111', 'Norman Widiyanto, S.Hut', 3, 'Biaya Perjalanan Dinas dalam Rangka Bimbingan Teknis Rehabilitasi DAS P0 PT. Yiwan Mining di Desa Emil, Kab.Tanah Bumbu selama 3 (empat) hari tanggal 25-27 Juni 2025', 450000.00, 'uploads/spj/2025/DRPP-00034/2025_UpTup_487.pdf', '2026-02-22 22:52:41', '2026-02-22 22:54:19', NULL),
(518, 2, 1, 29, 'Juli', 'GU', '488', '2025-07-22', '524111', 'Dian Putra Pratama', 3, 'Biaya Perjalanan Dinas dalam Rangka Bimbingan Teknis Rehabilitasi DAS P0 PT. Yiwan Mining di Desa Emil, Kab.Tanah Bumbu selama 3 (empat) hari tanggal 25-27 Juni 2025', 450000.00, 'uploads/spj/2025/DRPP-00034/2025_UpTup_488.pdf', '2026-02-22 22:52:41', '2026-02-22 22:54:32', NULL),
(519, 2, 1, 30, 'Juli', 'GU', '493', '2025-07-22', '524111', 'Hendry Ramadhani, S.Hut', 23, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi dan Groundcheck Lapangan Kegiatan Karekteristik DAS di Kabupaten Kotabaru selama 4 hari tgl 9-12 Juli 2025, an. Hendry Ramadani, S.Hut', 2674100.00, 'uploads/spj/2025/DRPP-00035/2025_UpTup_493.pdf', '2026-02-22 23:12:51', '2026-02-22 23:13:53', NULL),
(520, 2, 1, 30, 'Juli', 'GU', '494', '2025-07-22', '524111', 'Sigit Kristiyanto, S. Hut', 23, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi dan Groundcheck Lapangan Kegiatan Karekteristik DAS di Kabupaten Kotabaru selama 4 hari tgl 9-12 Juli 2025, an. Sigit Kristiyanto, S. Hut', 1729100.00, 'uploads/spj/2025/DRPP-00035/2025_UpTup_494.pdf', '2026-02-22 23:12:51', '2026-02-22 23:14:04', NULL),
(521, 2, 1, 30, 'Juli', 'GU', '495', '2025-07-22', '524111', 'Dian Legina Sari, S.Hut', 23, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi dan Groundcheck Lapangan Kegiatan Karekteristik DAS di Kabupaten Kotabaru selama 4 hari tgl 9-12 Juli 2025, an. Dian Legina Sari, S.Hut', 4299811.00, 'uploads/spj/2025/DRPP-00035/2025_UpTup_495.pdf', '2026-02-22 23:12:51', '2026-02-22 23:14:15', NULL),
(522, 2, 1, 30, 'Juli', 'GU', '496', '2025-07-22', '524111', 'Aldha Alfian Noer Dwi, S.Hut', 23, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi dan Groundcheck Lapangan Kegiatan Karekteristik DAS di Kabupaten Kotabaru selama 4 hari tgl 9-12 Juli 2025, an. Aldha Alfian Noer Dwi, S.Hut', 1729100.00, 'uploads/spj/2025/DRPP-00035/2025_UpTup_496.pdf', '2026-02-22 23:12:51', '2026-02-22 23:14:48', NULL),
(523, 2, 1, 30, 'Juli', 'GU', '497', '2025-07-22', '524111', 'Dani Wijayanto, S.Si', 23, 'Biaya Perjalanan Dinas dalam Rangka Koordinasi dan Groundcheck Lapangan Kegiatan Karekteristik DAS di Kabupaten Kotabaru selama 4 hari tgl 9-12 Juli 2025, an. Dani Wijayanto, S.Si', 2564100.00, 'uploads/spj/2025/DRPP-00035/2025_UpTup_497.pdf', '2026-02-22 23:12:51', '2026-02-22 23:14:58', NULL),
(524, 2, 1, 31, 'Juli', 'GU', '473', '2025-07-22', '522111', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Listrik Persemaian BPDAS Barito (IDPEL : 221201746863 An. PERSEMAIAN LIANG ANGGANG) Bulan Juli', 31423222.00, 'uploads/spj/2025/DRPP-00035/2025_UpTup_473.pdf', '2026-02-22 23:19:20', '2026-02-22 23:22:05', NULL),
(525, 2, 1, 31, 'Juli', 'GU', '474', '2025-07-22', '522111', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Biaya Produksi Bibit Berkualitas berupa Biaya Langganan Listrik Persemaian BPDAS Barito (IDPEL : 221201679566 An. PUSAT PERSEMAIAN (PPLA)) Bulan Juli', 448676.00, 'uploads/spj/2025/DRPP-00035/2025_UpTup_474.pdf', '2026-02-22 23:19:20', '2026-02-22 23:22:20', NULL),
(526, 2, 1, 31, 'Juli', 'GU', '475', '2025-07-22', '522111', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Belanja Barang Langganan Daya Jasa Listrik Bulan Juli 2025 sesuai IDPEL : 221200129518 An. KTR BRLKT KEHUTANAN', 5776505.00, 'uploads/spj/2025/DRPP-00035/2025_UpTup_475.pdf', '2026-02-22 23:19:20', '2026-02-22 23:22:33', NULL),
(527, 2, 1, 31, 'Juli', 'GU', '476', '2025-07-22', '522111', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Belanja Barang Langganan Daya Jasa Listrik Bulan Juli 2025 sesuai IDPEL : 221200129488 An. RD Kehutanan K3', 365509.00, 'uploads/spj/2025/DRPP-00035/2025_UpTup_476.pdf', '2026-02-22 23:19:20', '2026-02-22 23:22:47', NULL),
(528, 2, 1, 31, 'Juli', 'GU', '477', '2025-07-22', '522111', 'Yuliyanto Syahid, S. Hut, M. Si', 27, 'Belanja Barang Langganan Daya Jasa Listrik Bulan Juli 2025 sesuai IDPEL : 221200129526 An. BALAI TEK REBOISASI', 3783154.00, 'uploads/spj/2025/DRPP-00035/2025_UpTup_477.pdf', '2026-02-22 23:19:20', '2026-02-22 23:21:33', NULL),
(534, 1, 1, 32, 'Juli', 'GU', '478', '2025-07-22', '521219', 'Nuning Elmayani', 29, 'Biaya Konsumsi dalam Rangka Peringatan Hari Bakti Rimbawan 2025 tanggal 28 Februari 2025 berupa snack 50 paket @15.000,- = Rp. 750.000,-', 750000.00, 'uploads/spj/2025/DRPP-00039/2025_UpTup_478.pdf', '2026-02-22 23:27:53', '2026-02-22 23:30:18', NULL),
(535, 1, 1, 32, 'Juli', 'GU', '479', '2025-07-22', '521211', 'Naszar Agustin', 29, 'Biaya Pengadaan Perlengkapan berupa Bahan dan Peralatan Pemasangan Spanduk dan Baliho dalam Rangka Peringatan Hari Bakti Rimbawan 2025 tanggal 24 Februari 2025', 731000.00, 'uploads/spj/2025/DRPP-00039/2025_UpTup_479.pdf', '2026-02-22 23:27:53', '2026-02-22 23:30:30', NULL),
(536, 1, 1, 32, 'Juli', 'GU', '480', '2025-07-22', '521211', 'Naszar Agustin', 29, 'Biaya Pengadaan Perlengkapan berupa Spanduk dan Stiker Plang Penanaman dalam Rangka Peringatan Hari Bakti Rimbawan 2025 tanggal 27 Februari 2025', 358000.00, 'uploads/spj/2025/DRPP-00039/2025_UpTup_480.pdf', '2026-02-22 23:27:53', '2026-02-22 23:30:44', NULL),
(537, 2, 1, 32, 'Juli', 'GU', '481', '2025-07-22', '524111', 'Miftachul Huda', 18, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P1 di Desa Hakim Makmur, Kab. Banjar selama 3 (tiga) hari mulai tanggal 3 s/d 5 Juni 2025', 1718000.00, 'uploads/spj/2025/DRPP-00039/2025_UpTup_481.pdf', '2026-02-22 23:27:53', '2026-02-22 23:30:56', NULL),
(538, 2, 1, 32, 'Juli', 'GU', '482', '2025-07-22', '524111', 'Ali Muhakim', 18, 'Biaya Perjalanan Dinas dalam Rangka Monitoring RHL P1 di Desa Sepapah Kabupaten Kotabaru selama 4 (empat) hari tanggal 11 s/d 14 Juni 2025', 2147000.00, 'uploads/spj/2025/DRPP-00039/2025_UpTup_482.pdf', '2026-02-22 23:27:53', '2026-02-22 23:31:04', NULL),
(539, 1, 1, 32, 'Juli', 'GU', '500', '2025-07-25', '523121', 'Agus Akhirudin', 6, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1882 WC berupa Pengisian Bahan Bakar Tanggal 14 dan 22 Juli 2025', 1184998.00, 'uploads/spj/2025/DRPP-00039/2025_UpTup_500.pdf', '2026-02-22 23:29:44', '2026-02-22 23:31:16', NULL),
(540, 1, 1, 32, 'Juli', 'GU', '502', '2025-07-25', '523121', 'Agus Akhirudin', 6, 'Biaya Pemeliharaan Kendaraan Dinas Roda 4 Double Gardan No Polisi DA 1754 PF berupa Pengisian Bahan Bakar Tanggal 14 Juli 2025', 600000.00, 'uploads/spj/2025/DRPP-00039/2025_UpTup_502.pdf', '2026-02-22 23:29:44', '2026-02-22 23:31:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','pegawai') COLLATE utf8mb4_unicode_ci DEFAULT 'pegawai',
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `foto_profil`, `password`, `role`, `status`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'Admin', 'admin@gmail.com', NULL, '$2y$10$5L9zA1XuqefP17NUwUYF1uSaiKqoLyg9rAa6RRlGwbI0LngAe.lue', 'admin', 'aktif', '2026-01-16 06:30:47', '2026-02-22 20:42:51', '2026-02-22 20:42:51'),
(3, 'Pegawai 1', 'pegawai@gmail.com', NULL, '$2y$10$6SGPpjX5uUwHyWSTq3thoupe7Vncyo0/Ku.2.0.LBK1wMPF9bBIga', 'pegawai', 'aktif', '2026-02-02 04:34:07', '2026-02-21 09:39:50', '2026-02-21 09:39:50'),
(6, 'Admin 2', 'admin2@gmail.com', 'uploads/profile_photos/1770983187_23e7ee31aa9aff9ffbe8.jpg', '$2y$10$lsxPm0AQQE6dQWkq0F42FOCVcqAAW5QkZijNg92qfCevpK29D8jrK', 'admin', 'aktif', '2026-02-09 01:29:59', '2026-02-25 10:41:36', '2026-02-25 10:40:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_target_user_id` (`target_user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `drpp`
--
ALTER TABLE `drpp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_no_drpp` (`no_drpp`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kkp`
--
ALTER TABLE `kkp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_spj` (`no_spj`),
  ADD KEY `fk_kkp_sd` (`id_sd`),
  ADD KEY `fk_kkp_ppk` (`id_ppk`),
  ADD KEY `fk_kkp_kegiatan` (`id_kegiatan`);

--
-- Indexes for table `ls`
--
ALTER TABLE `ls`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_spj` (`no_spj`),
  ADD KEY `fk_ls_sd` (`id_sd`),
  ADD KEY `fk_ls_ppk` (`id_ppk`),
  ADD KEY `fk_ls_kegiatan` (`id_kegiatan`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ordner`
--
ALTER TABLE `ordner`
  ADD PRIMARY KEY (`id`),
  ADD KEY `no_drpp` (`id_drpp`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nip` (`nip`),
  ADD KEY `idx_nip` (`nip`),
  ADD KEY `idx_nama` (`nama`);

--
-- Indexes for table `ppk`
--
ALTER TABLE `ppk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_kd_ppk` (`kd_ppk`);

--
-- Indexes for table `sd`
--
ALTER TABLE `sd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `up_tup`
--
ALTER TABLE `up_tup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_no_spj` (`no_spj`),
  ADD KEY `id_sd` (`id_sd`),
  ADD KEY `id_ppk` (`id_ppk`),
  ADD KEY `id_drpp` (`id_drpp`),
  ADD KEY `id_kegiatan` (`id_kegiatan`);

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
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `drpp`
--
ALTER TABLE `drpp`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `kkp`
--
ALTER TABLE `kkp`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `ls`
--
ALTER TABLE `ls`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ordner`
--
ALTER TABLE `ordner`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `ppk`
--
ALTER TABLE `ppk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sd`
--
ALTER TABLE `sd`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `up_tup`
--
ALTER TABLE `up_tup`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=541;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kkp`
--
ALTER TABLE `kkp`
  ADD CONSTRAINT `fk_kkp_kegiatan` FOREIGN KEY (`id_kegiatan`) REFERENCES `kegiatan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kkp_ppk` FOREIGN KEY (`id_ppk`) REFERENCES `ppk` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kkp_sd` FOREIGN KEY (`id_sd`) REFERENCES `sd` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `ls`
--
ALTER TABLE `ls`
  ADD CONSTRAINT `fk_ls_kegiatan` FOREIGN KEY (`id_kegiatan`) REFERENCES `kegiatan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ls_ppk` FOREIGN KEY (`id_ppk`) REFERENCES `ppk` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ls_sd` FOREIGN KEY (`id_sd`) REFERENCES `sd` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `ordner`
--
ALTER TABLE `ordner`
  ADD CONSTRAINT `ordner_ibfk_1` FOREIGN KEY (`id_drpp`) REFERENCES `drpp` (`id`);

--
-- Constraints for table `up_tup`
--
ALTER TABLE `up_tup`
  ADD CONSTRAINT `up_tup_ibfk_1` FOREIGN KEY (`id_sd`) REFERENCES `sd` (`id`),
  ADD CONSTRAINT `up_tup_ibfk_2` FOREIGN KEY (`id_ppk`) REFERENCES `ppk` (`id`),
  ADD CONSTRAINT `up_tup_ibfk_3` FOREIGN KEY (`id_drpp`) REFERENCES `drpp` (`id`),
  ADD CONSTRAINT `up_tup_ibfk_4` FOREIGN KEY (`id_kegiatan`) REFERENCES `kegiatan` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
