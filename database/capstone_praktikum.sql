-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 10:03 AM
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
-- Database: `capstone_praktikum`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kelas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipe` varchar(20) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `kelas_id`, `tipe`, `judul`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'presensi', 'Presensi Pertemuan 8 Disimpan', '8 data kehadiran mahasiswa Basis Data (Kelas A) berhasil diverifikasi dan disimpan ke sistem.', '2026-11-18 03:24:00', '2026-11-18 03:24:00'),
(2, 3, 1, 'penilaian', 'Input Nilai Praktikan Diperbarui', '3 berkas Tugas 5 (Laporan Praktikum SQL Dasar & Agregasi) telah selesai dikoreksi dan diberikan feedback.', '2026-11-19 02:15:00', '2026-11-19 02:15:00'),
(3, 3, 1, 'tugas', 'Tugas Modul Baru Diterbitkan', 'Tugas 2: Normalisasi Basis Data 1NF sampai 3NF berhasil diterbitkan untuk Kelas A.', '2026-11-26 07:30:00', '2026-11-26 07:30:00'),
(4, 3, 1, 'data', 'Data Praktikan Baru Didaftarkan', '8 mahasiswa angkatan 2024 berhasil ditambahkan ke kelas Basis Data A.', '2026-09-30 04:20:00', '2026-09-30 04:20:00'),
(5, 3, 1, 'presensi', 'Presensi Pertemuan 8 Disimpan', '8 data kehadiran Basis Data · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 02:00:31', '2026-11-30 02:00:31'),
(6, 3, 1, 'presensi', 'Presensi Pertemuan 8 Disimpan', '8 data kehadiran Basis Data · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 02:00:43', '2026-11-30 02:00:43'),
(7, 3, 1, 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan 8 dibuat untuk Basis Data · Kelas A.', '2026-11-30 02:01:04', '2026-11-30 02:01:04'),
(8, 3, 1, 'presensi', 'Presensi Pertemuan 8 Disimpan', '8 data kehadiran Basis Data · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 02:02:57', '2026-11-30 02:02:57'),
(9, 3, 1, 'presensi', 'Presensi Pertemuan 8 Disimpan', '8 data kehadiran Basis Data · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 02:03:11', '2026-11-30 02:03:11'),
(10, 2, NULL, 'data', 'Pengajuan Asisten Disetujui', 'Akun asisten naufal (naufal@gmail.com) disetujui.', '2026-11-30 02:07:01', '2026-11-30 02:07:01'),
(11, 2, NULL, 'data', 'Mata Praktikum Ditambahkan', 'Menambahkan mata praktikum SI-309 - METOPEN.', '2026-11-30 02:12:04', '2026-11-30 02:12:04'),
(12, 2, 8, 'data', 'Kelas Praktikum Ditambahkan', 'Menambahkan METOPEN · Kelas A (Jumat, 08.00, Lab Teknologi Informasi).', '2026-11-30 02:12:45', '2026-11-30 02:12:45'),
(13, 21, 8, 'presensi', 'Sesi Pertemuan Ditambahkan', 'Sesi pertemuan 1 (30/11/2026) berhasil ditambahkan ke METOPEN · Kelas A.', '2026-11-30 02:54:27', '2026-11-30 02:54:27'),
(14, 21, 8, 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan 1 dibuat untuk METOPEN · Kelas A.', '2026-11-30 02:54:35', '2026-11-30 02:54:35'),
(15, 21, 8, 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan 1 dibuat untuk METOPEN · Kelas A.', '2026-11-30 02:54:56', '2026-11-30 02:54:56'),
(16, 21, 8, 'presensi', 'Sesi Pertemuan Diperbarui', 'Sesi pertemuan 2 diperbarui pada METOPEN · Kelas A.', '2026-11-30 02:55:15', '2026-11-30 02:55:15'),
(17, 21, 8, 'data', 'Data Praktikan Baru Didaftarkan', 'Yono Bakrie ditambahkan ke METOPEN · Kelas A.', '2026-11-30 02:58:49', '2026-11-30 02:58:49'),
(18, 21, 8, 'presensi', 'Presensi Pertemuan 2 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 02:59:06', '2026-11-30 02:59:06'),
(19, 21, 8, 'presensi', 'Presensi Pertemuan 2 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 02:59:18', '2026-11-30 02:59:18'),
(20, 21, 8, 'presensi', 'Presensi Pertemuan 2 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 02:59:22', '2026-11-30 02:59:22'),
(21, 21, 8, 'presensi', 'Presensi Pertemuan 2 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 02:59:23', '2026-11-30 02:59:23'),
(22, 21, 8, 'presensi', 'Presensi Pertemuan 2 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 03:49:37', '2026-11-30 03:49:37'),
(23, 21, 8, 'presensi', 'Presensi Pertemuan 2 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 03:49:40', '2026-11-30 03:49:40'),
(24, 2, NULL, 'data', 'Mata Praktikum Dihapus', 'Menghapus mata praktikum SI-308 - Rekayasa Perangkat Lunak.', '2026-11-30 03:56:45', '2026-11-30 03:56:45'),
(25, 2, NULL, 'data', 'Mata Praktikum Ditambahkan', 'Menambahkan mata praktikum SI-210 - RPL.', '2026-11-30 03:57:39', '2026-11-30 03:57:39'),
(26, 21, 8, 'presensi', 'Sesi Pertemuan Ditambahkan', 'Sesi pertemuan 1 (30/11/2026) berhasil ditambahkan ke METOPEN · Kelas A.', '2026-11-30 04:00:26', '2026-11-30 04:00:26'),
(27, 21, 8, 'presensi', 'Presensi Pertemuan 1 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 04:00:45', '2026-11-30 04:00:45'),
(28, 21, 8, 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan 1 dibuat untuk METOPEN · Kelas A.', '2026-11-30 04:00:50', '2026-11-30 04:00:50'),
(29, 21, 8, 'presensi', 'Presensi Pertemuan 1 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 04:01:08', '2026-11-30 04:01:08'),
(30, 21, 8, 'data', 'Data Praktikan Baru Didaftarkan', 'yono ditambahkan ke METOPEN · Kelas A.', '2026-11-30 04:11:42', '2026-11-30 04:11:42'),
(31, 21, 8, 'presensi', 'Presensi Pertemuan 1 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 04:12:04', '2026-11-30 04:12:04'),
(32, 21, 8, 'presensi', 'Presensi Pertemuan 1 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 04:12:19', '2026-11-30 04:12:19'),
(33, 21, 8, 'presensi', 'Presensi Pertemuan 1 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 04:12:19', '2026-11-30 04:12:19'),
(34, 21, 8, 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan 1 dibuat untuk METOPEN · Kelas A.', '2026-11-30 04:28:23', '2026-11-30 04:28:23'),
(35, 21, 8, 'data', 'Praktikan Dikeluarkan dari Kelas', 'yono dikeluarkan dari kelas.', '2026-11-30 04:30:05', '2026-11-30 04:30:05'),
(36, 21, 8, 'data', 'Data Praktikan Baru Didaftarkan', 'yono ditambahkan ke METOPEN · Kelas A.', '2026-11-30 04:30:37', '2026-11-30 04:30:37'),
(37, 21, 8, 'presensi', 'Kode Check-In Ditutup', 'Kode check-in pertemuan 1 ditutup untuk METOPEN · Kelas A.', '2026-11-30 04:30:54', '2026-11-30 04:30:54'),
(38, 21, 8, 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan 1 dibuat untuk METOPEN · Kelas A.', '2026-11-30 04:30:57', '2026-11-30 04:30:57'),
(39, 21, 8, 'presensi', 'Presensi Pertemuan 1 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 04:31:52', '2026-11-30 04:31:52'),
(40, 21, 8, 'presensi', 'Presensi Pertemuan 1 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 04:34:01', '2026-11-30 04:34:01'),
(41, 21, 8, 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan 1 dibuat untuk METOPEN · Kelas A.', '2026-11-30 04:34:04', '2026-11-30 04:34:04'),
(42, 21, 8, 'presensi', 'Presensi Pertemuan 1 Disimpan', '1 data kehadiran METOPEN · Kelas A berhasil diverifikasi dan disimpan ke sistem.', '2026-11-30 04:35:08', '2026-11-30 04:35:08'),
(43, 21, 8, 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan 2 dibuat untuk METOPEN · Kelas A.', '2026-11-30 05:27:09', '2026-11-30 05:27:09'),
(44, 24, 8, 'presensi', 'Check-In Presensi Mandiri', 'yono (24044113273) berhasil check-in pada Pertemuan 2 (METOPEN · Kelas A).', '2026-11-30 05:27:34', '2026-11-30 05:27:34'),
(45, 21, 8, 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan 1 dibuat untuk METOPEN · Kelas A.', '2026-11-30 05:28:06', '2026-11-30 05:28:06'),
(46, 24, 8, 'presensi', 'Check-In Presensi Mandiri', 'yono (24044113273) berhasil check-in pada Pertemuan 1 (METOPEN · Kelas A).', '2026-11-30 05:28:18', '2026-11-30 05:28:18'),
(47, 2, NULL, 'data', 'Mata Praktikum Diperbarui', 'Memperbarui mata praktikum SI-210 - RPL.', '2026-11-30 05:33:16', '2026-11-30 05:33:16'),
(48, 2, 9, 'data', 'Kelas Praktikum Ditambahkan', 'Menambahkan RPL · Kelas B (Senin, 08.00, Lab Teknologi Informasi).', '2026-11-30 05:34:50', '2026-11-30 05:34:50'),
(49, 2, 10, 'data', 'Kelas Praktikum Ditambahkan', 'Menambahkan RPL · Kelas C (Rabu, 08.00, Lab Informatika Dasar).', '2026-11-30 05:35:40', '2026-11-30 05:35:40'),
(50, 2, NULL, 'data', 'Penugasan Kelas', 'Laboran menugaskan 1 kelas kepada asisten Fahri Ramadhan (fahri.ramadhan@student.trunojoyo.ac.id).', '2026-11-30 06:41:58', '2026-11-30 06:41:58'),
(51, 2, NULL, 'data', 'Penugasan Kelas', 'Laboran menugaskan 2 kelas kepada asisten Gita Ayu (gita.ayu@student.trunojoyo.ac.id).', '2026-11-30 06:42:28', '2026-11-30 06:42:28'),
(52, 2, NULL, 'data', 'Penugasan Kelas', 'Laboran menugaskan 1 kelas kepada asisten Ahmad Rizky Pratama (demo.asisten@lab.test).', '2026-11-30 06:43:28', '2026-11-30 06:43:28'),
(53, 2, NULL, 'data', 'Penugasan Kelas', 'Laboran menugaskan 1 kelas kepada asisten Ahmad Rizky Pratama (demo.asisten@lab.test).', '2026-11-30 06:43:40', '2026-11-30 06:43:40'),
(54, 2, NULL, 'data', 'Penugasan Kelas', 'Laboran menugaskan 1 kelas kepada asisten naufal (naufal@gmail.com).', '2026-11-30 06:43:56', '2026-11-30 06:43:56'),
(55, 2, NULL, 'data', 'Penugasan Kelas', 'Laboran menugaskan 1 kelas kepada asisten Ahmad Rizky Pratama (demo.asisten@lab.test).', '2026-11-30 06:48:16', '2026-11-30 06:48:16'),
(56, 2, NULL, 'data', 'Penugasan Kelas', 'Laboran menugaskan 2 kelas kepada asisten Alya Safira (alya.safira@student.trunojoyo.ac.id).', '2026-12-03 06:54:24', '2026-12-03 06:54:24'),
(57, 2, NULL, 'data', 'Penugasan Kelas', 'Laboran menugaskan 1 kelas kepada asisten Fahri Ramadhan (fahri.ramadhan@student.trunojoyo.ac.id).', '2026-12-03 06:55:05', '2026-12-03 06:55:05'),
(58, 2, NULL, 'data', 'Status Kendala Diperbarui', 'Keyboard rusak: Selesai → Diproses.', '2026-12-03 06:59:00', '2026-12-03 06:59:00'),
(59, 4, 4, 'penilaian', 'Input Nilai Praktikan Diperbarui', '1 nilai \"Kuis 1: Teori & Desain Basis Data\" pada Pemrograman Web · Kelas B disimpan.', '2026-12-03 07:05:19', '2026-12-03 07:05:19'),
(60, 4, 4, 'penilaian', 'Input Nilai Praktikan Diperbarui', '1 nilai \"Kuis 1: Teori & Desain Basis Data\" pada Pemrograman Web · Kelas B disimpan.', '2026-12-03 07:05:22', '2026-12-03 07:05:22'),
(61, 4, 4, 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan 1 dibuat untuk Pemrograman Web · Kelas B.', '2026-12-03 07:05:44', '2026-12-03 07:05:44');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('si-laboratorium-praktikum-cache-2404411004567@student.trunojoyo.ac.id|127.0.0.1', 'i:3;', 1796011360),
('si-laboratorium-praktikum-cache-2404411004567@student.trunojoyo.ac.id|127.0.0.1:timer', 'i:1796011360;', 1796011360);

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
-- Table structure for table `evaluasi`
--

CREATE TABLE `evaluasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `rating_materi` tinyint(3) UNSIGNED NOT NULL,
  `rating_waktu` tinyint(3) UNSIGNED NOT NULL,
  `rating_asisten` tinyint(3) UNSIGNED NOT NULL,
  `rating_feedback` tinyint(3) UNSIGNED NOT NULL,
  `pengalaman` text DEFAULT NULL,
  `saran` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `evaluasi`
--

INSERT INTO `evaluasi` (`id`, `kelas_id`, `rating_materi`, `rating_waktu`, `rating_asisten`, `rating_feedback`, `pengalaman`, `saran`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 5, 5, 4, 'Materi runtut dan mudah diikuti.', 'Tambah waktu praktik untuk modul trigger.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(2, 1, 5, 4, 5, 5, 'Asisten sangat membantu saat ada error.', 'Mohon PC di Lab 2 diperbarui agar MySQL tidak lambat.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(3, 1, 4, 4, 5, 4, 'Tugas sesuai dengan materi.', 'Sediakan contoh jawaban setelah tenggat.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(4, 1, 5, 5, 4, 5, 'Suasana lab nyaman.', 'Proyektor kadang tidak jelas, mohon dicek.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(5, 2, 4, 3, 5, 4, 'Materi runtut dan mudah diikuti.', 'Tambah waktu praktik untuk modul trigger.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(6, 2, 5, 5, 5, 5, 'Asisten sangat membantu saat ada error.', 'Mohon PC di Lab 2 diperbarui agar MySQL tidak lambat.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(7, 2, 3, 4, 4, 3, 'Tugas sesuai dengan materi.', 'Sediakan contoh jawaban setelah tenggat.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(8, 2, 5, 4, 5, 4, 'Suasana lab nyaman.', 'Proyektor kadang tidak jelas, mohon dicek.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(9, 3, 5, 5, 5, 4, 'Materi runtut dan mudah diikuti.', 'Tambah waktu praktik untuk modul trigger.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(10, 3, 5, 4, 5, 5, 'Asisten sangat membantu saat ada error.', 'Mohon PC di Lab 2 diperbarui agar MySQL tidak lambat.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(11, 3, 4, 4, 5, 4, 'Tugas sesuai dengan materi.', 'Sediakan contoh jawaban setelah tenggat.', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(12, 3, 5, 5, 4, 5, 'Suasana lab nyaman.', 'Proyektor kadang tidak jelas, mohon dicek.', '2026-11-29 16:44:25', '2026-11-29 16:44:25');

-- --------------------------------------------------------

--
-- Table structure for table `evaluasi_peserta`
--

CREATE TABLE `evaluasi_peserta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mata_praktikum_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(20) NOT NULL,
  `dosen_id` bigint(20) UNSIGNED DEFAULT NULL,
  `asisten_id` bigint(20) UNSIGNED DEFAULT NULL,
  `hari` tinyint(3) UNSIGNED NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruang` varchar(60) NOT NULL,
  `semester` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `mata_praktikum_id`, `nama`, `dosen_id`, `asisten_id`, `hari`, `jam_mulai`, `jam_selesai`, `ruang`, `semester`, `created_at`, `updated_at`) VALUES
(1, 1, 'A', 1, 5, 3, '08:00:00', '10:30:00', 'Lab Business Inteligence System', 'Ganjil 2026', '2026-11-29 16:44:24', '2026-12-03 06:54:24'),
(2, 1, 'B', 1, 3, 3, '13:00:00', '15:30:00', 'Lab Business Inteligence System', 'Ganjil 2026', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(3, 1, 'C', 1, 3, 5, '13:30:00', '16:00:00', 'Lab Teknologi Informasi', 'Ganjil 2026', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(4, 2, 'B', 1, 4, 1, '08:00:00', '10:30:00', 'Lab Teknologi Informasi', 'Ganjil 2026', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(5, 4, 'A', 1, 5, 2, '13:00:00', '15:30:00', 'Lab Informatika Dasar', 'Ganjil 2026', '2026-11-29 16:44:24', '2026-12-03 06:54:24'),
(7, 3, 'A', 1, 21, 5, '09:00:00', '11:00:00', 'Lab Jaringan dan Inovasi', 'Ganjil 2026', '2026-11-29 16:44:24', '2026-11-30 06:43:56'),
(8, 6, 'A', 1, 21, 5, '08:00:00', '10:00:00', 'Lab Teknologi Informasi', 'Ganjil 2026', '2026-11-30 02:12:45', '2026-11-30 02:12:45'),
(9, 7, 'B', 1, 7, 1, '08:00:00', '10:00:00', 'Lab Teknologi Informasi', 'Ganjil 2026', '2026-11-30 05:34:50', '2026-11-30 06:42:28'),
(10, 7, 'C', 1, 6, 3, '08:00:00', '10:00:00', 'Lab Informatika Dasar', 'Ganjil 2026', '2026-11-30 05:35:40', '2026-12-03 06:55:05');

-- --------------------------------------------------------

--
-- Table structure for table `kelas_mahasiswa`
--

CREATE TABLE `kelas_mahasiswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas_mahasiswa`
--

INSERT INTO `kelas_mahasiswa` (`id`, `kelas_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 8, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(2, 1, 9, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(3, 1, 10, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(4, 1, 11, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(5, 1, 12, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(6, 1, 13, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(7, 1, 14, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(8, 1, 15, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(9, 2, 16, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(10, 2, 17, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(11, 2, 18, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(12, 3, 19, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(13, 3, 20, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(14, 4, 8, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(15, 5, 8, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(16, 7, 8, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(20, 8, 24, '2026-11-30 04:30:37', '2026-11-30 04:30:37');

-- --------------------------------------------------------

--
-- Table structure for table `kendala`
--

CREATE TABLE `kendala` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `ruang` varchar(60) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `perangkat` varchar(60) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `foto_path` varchar(255) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'baru',
  `tindak_lanjut` varchar(255) DEFAULT NULL,
  `ditangani_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kendala`
--

INSERT INTO `kendala` (`id`, `user_id`, `judul`, `ruang`, `kategori`, `perangkat`, `deskripsi`, `foto_path`, `status`, `tindak_lanjut`, `ditangani_oleh`, `created_at`, `updated_at`) VALUES
(1, 8, 'Proyektor mati saat presentasi', 'Lab Business Inteligence System', 'Proyektor', 'Proyektor', 'Proyektor tidak menampilkan gambar / mati saat presentasi', NULL, 'baru', 'Menunggu tim teknisi', NULL, '2026-11-19 16:44:25', '2026-11-29 16:44:25'),
(2, 4, 'PC tidak dapat menyala', 'Lab Teknologi Informasi', 'Komputer', 'PC-12', 'PC tidak dapat menyala setelah pemadaman listrik', NULL, 'diproses', 'Pemeriksaan Power Supply', 2, '2026-11-18 16:44:25', '2026-11-29 16:44:25'),
(3, 5, 'AC tidak dingin', 'Lab Jaringan dan Inovasi', 'AC', 'AC Central', 'AC tidak dingin saat praktikum siang hari', NULL, 'diproses', 'Maintenance freon AC', 2, '2026-11-16 16:44:25', '2026-11-29 16:44:25'),
(4, 6, 'Jaringan LAN sangat lambat', 'Lab Informatika Dasar', 'Jaringan', NULL, 'Koneksi jaringan kabel sangat lambat / RTO', NULL, 'selesai', 'Switch & kabel diganti', 2, '2026-11-14 16:44:25', '2026-11-29 16:44:25'),
(5, 7, 'Keyboard rusak', 'Lab Teknologi Informasi', 'Komputer', 'Keyboard PC-08', 'Beberapa tombol keyboard rusak dan macet', NULL, 'diproses', 'Keyboard baru dipasang', 2, '2026-11-10 16:44:25', '2026-12-03 06:59:00');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_arsip`
--

CREATE TABLE `laporan_arsip` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kelas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jenis` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `format` varchar(10) NOT NULL,
  `rentang` varchar(10) NOT NULL DEFAULT 'full',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `laporan_arsip`
--

INSERT INTO `laporan_arsip` (`id`, `user_id`, `kelas_id`, `jenis`, `nama`, `format`, `rentang`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'presensi', 'Rekap Presensi Pertemuan 1–8 (Basis Data A)', 'pdf', 'full', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(2, 3, 1, 'nilai', 'Rekap Nilai Tugas Modul 1–3', 'xlsx', 'full', '2026-11-29 16:44:25', '2026-11-29 16:44:25'),
(3, 1, 5, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (Algoritma & Pemrograman · Kelas A)', 'pdf', 'full', '2026-11-29 17:05:22', '2026-11-29 17:05:22'),
(4, 3, 1, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (Basis Data · Kelas A)', 'pdf', 'full', '2026-11-29 17:10:37', '2026-11-29 17:10:37'),
(5, 1, 5, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (Algoritma & Pemrograman · Kelas A)', 'pdf', 'full', '2026-11-29 17:21:51', '2026-11-29 17:21:51'),
(6, 1, 5, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (Algoritma & Pemrograman · Kelas A)', 'pdf', 'full', '2026-11-29 17:30:35', '2026-11-29 17:30:35'),
(7, 1, 5, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (Algoritma & Pemrograman · Kelas A)', 'pdf', 'full', '2026-11-29 17:30:42', '2026-11-29 17:30:42'),
(8, 3, 1, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (Basis Data · Kelas A)', 'pdf', 'full', '2026-11-29 17:31:22', '2026-11-29 17:31:22'),
(9, 3, 1, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (Basis Data · Kelas A)', 'pdf', 'full', '2026-11-29 17:31:29', '2026-11-29 17:31:29'),
(10, 6, 10, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (RPL · Kelas C)', 'pdf', 'full', '2026-12-03 07:50:43', '2026-12-03 07:50:43'),
(11, 6, 10, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (RPL · Kelas C)', 'pdf', 'full', '2026-12-03 08:20:58', '2026-12-03 08:20:58'),
(12, 6, 10, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (RPL · Kelas C)', 'pdf', 'full', '2026-12-03 08:22:00', '2026-12-03 08:22:00'),
(13, 6, 10, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (RPL · Kelas C)', 'pdf', 'full', '2026-12-03 08:23:22', '2026-12-03 08:23:22'),
(14, 6, 10, 'presensi', 'Rekapitulasi Presensi & Nilai Akhir Lengkap (RPL · Kelas C)', 'pdf', 'full', '2026-12-03 08:30:12', '2026-12-03 08:30:12');

-- --------------------------------------------------------

--
-- Table structure for table `mata_praktikum`
--

CREATE TABLE `mata_praktikum` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_praktikum`
--

INSERT INTO `mata_praktikum` (`id`, `kode`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'SI-302', 'Basis Data', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(2, 'SI-304', 'Pemrograman Web', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(3, 'SI-306', 'Jaringan Komputer', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(4, 'SI-201', 'Algoritma & Pemrograman', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(6, 'SI-309', 'METOPEN', '2026-11-30 02:12:04', '2026-11-30 02:12:04'),
(7, 'SI-210', 'RPL', '2026-11-30 03:57:39', '2026-11-30 03:57:39');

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
(4, '2026_11_22_000001_add_lab_fields_to_users_table', 1),
(5, '2026_11_22_000002_create_lab_core_tables', 1),
(6, '2026_11_24_000001_sync_ruang_names', 1),
(7, '2026_11_28_000001_sync_email_verification_and_status_on_users_table', 1),
(8, '2026_11_28_000002_add_rejection_reason_to_users_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `modul`
--

CREATE TABLE `modul` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mata_praktikum_id` bigint(20) UNSIGNED NOT NULL,
  `nomor` tinyint(3) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `modul`
--

INSERT INTO `modul` (`id`, `mata_praktikum_id`, `nomor`, `judul`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Entity Relationship Diagram (ERD)', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(2, 1, 2, 'Normalisasi Basis Data 1NF-3NF', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(3, 1, 3, 'Query DDL & DML MySQL', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(4, 1, 4, 'Query JOIN & Subquery Lanjutan', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(5, 1, 5, 'View, Indexing & Stored Procedure', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(6, 1, 6, 'Database Trigger & ACID Transaction', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(7, 2, 4, 'MVC Framework & Routing', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(8, 3, 3, 'Konfigurasi Router & Subnetting', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(9, 4, 6, 'Sorting & Searching', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(11, 1, 7, 'Keamanan Basis Data, Hak Akses & Backup', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(12, 2, 1, 'HTML5 & Struktur Semantik Web', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(13, 2, 2, 'CSS3, Flexbox, Grid & Responsive Design', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(14, 2, 3, 'JavaScript Dasar & Manipulasi DOM', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(15, 2, 5, 'Blade Template, Form & Validasi Request', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(16, 2, 6, 'Eloquent ORM, Migration & CRUD Database', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(17, 2, 7, 'Autentikasi, Session & REST API Dasar', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(18, 4, 1, 'Pengenalan Algoritma, Flowchart & Tipe Data', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(19, 4, 2, 'Percabangan (If-Else & Switch-Case)', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(20, 4, 3, 'Perulangan (For, While & Do-While)', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(21, 4, 4, 'Array & Manipulasi String', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(22, 4, 5, 'Fungsi, Prosedur & Rekursi', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(23, 4, 7, 'Pointer, Struct & Pengolahan File', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(24, 7, 1, 'Pengenalan SDLC & Model Proses Perangkat Lunak', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(25, 7, 2, 'Analisis Kebutuhan & Software Requirement Specification', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(26, 7, 3, 'Pemodelan Data & Data Flow Diagram (DFD)', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(27, 7, 4, 'Use Case & Activity Diagram', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(28, 7, 5, 'Class Diagram & Sequence Diagram (UML)', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(29, 7, 6, 'Perancangan Arsitektur & Antarmuka Pengguna (UI/UX)', '2026-12-03 07:48:32', '2026-12-03 07:48:32'),
(30, 7, 7, 'Pengujian Perangkat Lunak (Black-Box & White-Box)', '2026-12-03 07:48:32', '2026-12-03 07:48:32');

-- --------------------------------------------------------

--
-- Table structure for table `nilai_komponen`
--

CREATE TABLE `nilai_komponen` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `komponen` varchar(20) NOT NULL,
  `nilai` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `penilai_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilai_komponen`
--

INSERT INTO `nilai_komponen` (`id`, `kelas_id`, `user_id`, `komponen`, `nilai`, `feedback`, `penilai_id`, `created_at`, `updated_at`) VALUES
(1, 1, 8, 'kuis', 82.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(2, 1, 8, 'proyek', 88.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(3, 1, 8, 'ujian', 75.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(4, 1, 9, 'kuis', 90.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(5, 1, 9, 'proyek', 95.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(6, 1, 9, 'ujian', 88.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(7, 1, 10, 'kuis', 85.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(8, 1, 10, 'proyek', 90.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(9, 1, 10, 'ujian', 82.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(10, 1, 11, 'kuis', 78.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(11, 1, 11, 'proyek', 85.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(12, 1, 11, 'ujian', 74.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(13, 1, 12, 'kuis', 88.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(14, 1, 12, 'proyek', 92.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(15, 1, 12, 'ujian', 86.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(16, 1, 13, 'kuis', 70.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(17, 1, 13, 'proyek', 78.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(18, 1, 13, 'ujian', 68.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(19, 1, 14, 'kuis', 85.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(20, 1, 14, 'proyek', 86.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(21, 1, 14, 'ujian', 79.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(22, 1, 15, 'kuis', 80.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(23, 1, 15, 'proyek', 84.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(24, 1, 15, 'ujian', 76.00, NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(25, 4, 8, 'kuis', 70.00, NULL, 4, '2026-12-03 07:05:19', '2026-12-03 07:05:19');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengumpulan`
--

CREATE TABLE `pengumpulan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tugas_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `repo_link` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `nilai` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `dinilai_at` timestamp NULL DEFAULT NULL,
  `penilai_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengumpulan`
--

INSERT INTO `pengumpulan` (`id`, `tugas_id`, `user_id`, `file_path`, `file_name`, `repo_link`, `catatan`, `submitted_at`, `nilai`, `feedback`, `dinilai_at`, `penilai_id`, `created_at`, `updated_at`) VALUES
(1, 3, 8, 'pengumpulan/3/tugas3_nadia.pdf', 'tugas3_nadia.pdf', NULL, NULL, '2026-11-19 10:59:00', 88.00, 'Skema database rapi dan konsisten.', '2026-11-20 10:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(2, 4, 8, 'pengumpulan/4/tugas4_nadia.pdf', 'tugas4_nadia.pdf', NULL, NULL, '2026-11-12 09:59:00', 87.00, 'Relasi dan constraint sudah tepat.', '2026-11-13 09:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(3, 5, 8, 'pengumpulan/5/tugas5_nadia.pdf', 'tugas5_nadia.pdf', NULL, NULL, '2026-11-05 04:59:00', 80.00, 'Query agregasi sudah benar.', '2026-11-06 04:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(4, 3, 9, 'pengumpulan/3/tugas3_dimas.pdf', 'tugas3_dimas.pdf', NULL, NULL, '2026-11-19 10:59:00', 97.00, 'Skema database rapi dan konsisten.', '2026-11-20 10:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(5, 4, 9, 'pengumpulan/4/tugas4_dimas.pdf', 'tugas4_dimas.pdf', NULL, NULL, '2026-11-12 09:59:00', 96.00, 'Relasi dan constraint sudah tepat.', '2026-11-13 09:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(6, 5, 9, 'pengumpulan/5/tugas5_dimas.pdf', 'tugas5_dimas.pdf', NULL, NULL, '2026-11-05 04:59:00', 89.00, 'Query agregasi sudah benar.', '2026-11-06 04:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(7, 3, 10, 'pengumpulan/3/tugas3_alya.pdf', 'tugas3_alya.pdf', NULL, NULL, '2026-11-19 10:59:00', 91.00, 'Skema database rapi dan konsisten.', '2026-11-20 10:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(8, 4, 10, 'pengumpulan/4/tugas4_alya.pdf', 'tugas4_alya.pdf', NULL, NULL, '2026-11-12 09:59:00', 90.00, 'Relasi dan constraint sudah tepat.', '2026-11-13 09:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(9, 5, 10, 'pengumpulan/5/tugas5_alya.pdf', 'tugas5_alya.pdf', NULL, NULL, '2026-11-05 04:59:00', 83.00, 'Query agregasi sudah benar.', '2026-11-06 04:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(10, 3, 11, 'pengumpulan/3/tugas3_fahri.pdf', 'tugas3_fahri.pdf', NULL, NULL, '2026-11-19 10:59:00', 83.00, 'Skema database rapi dan konsisten.', '2026-11-20 10:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(11, 4, 11, 'pengumpulan/4/tugas4_fahri.pdf', 'tugas4_fahri.pdf', NULL, NULL, '2026-11-12 09:59:00', 82.00, 'Relasi dan constraint sudah tepat.', '2026-11-13 09:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(12, 5, 11, 'pengumpulan/5/tugas5_fahri.pdf', 'tugas5_fahri.pdf', NULL, NULL, '2026-11-05 04:59:00', 75.00, 'Query agregasi sudah benar.', '2026-11-06 04:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(13, 3, 12, 'pengumpulan/3/tugas3_gita.pdf', 'tugas3_gita.pdf', NULL, NULL, '2026-11-19 10:59:00', 94.50, 'Skema database rapi dan konsisten.', '2026-11-20 10:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(14, 4, 12, 'pengumpulan/4/tugas4_gita.pdf', 'tugas4_gita.pdf', NULL, NULL, '2026-11-12 09:59:00', 93.50, 'Relasi dan constraint sudah tepat.', '2026-11-13 09:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(15, 5, 12, 'pengumpulan/5/tugas5_gita.pdf', 'tugas5_gita.pdf', NULL, NULL, '2026-11-05 04:59:00', 86.50, 'Query agregasi sudah benar.', '2026-11-06 04:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(16, 3, 13, 'pengumpulan/3/tugas3_rendy.pdf', 'tugas3_rendy.pdf', NULL, NULL, '2026-11-19 10:59:00', 75.00, 'Skema database rapi dan konsisten.', '2026-11-20 10:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(17, 4, 13, 'pengumpulan/4/tugas4_rendy.pdf', 'tugas4_rendy.pdf', NULL, NULL, '2026-11-12 09:59:00', 74.00, 'Relasi dan constraint sudah tepat.', '2026-11-13 09:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(18, 5, 13, 'pengumpulan/5/tugas5_rendy.pdf', 'tugas5_rendy.pdf', NULL, NULL, '2026-11-05 04:59:00', 67.00, 'Query agregasi sudah benar.', '2026-11-06 04:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(19, 3, 14, 'pengumpulan/3/tugas3_siti.pdf', 'tugas3_siti.pdf', NULL, NULL, '2026-11-19 10:59:00', 86.00, 'Skema database rapi dan konsisten.', '2026-11-20 10:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(20, 4, 14, 'pengumpulan/4/tugas4_siti.pdf', 'tugas4_siti.pdf', NULL, NULL, '2026-11-12 09:59:00', 85.00, 'Relasi dan constraint sudah tepat.', '2026-11-13 09:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(21, 5, 14, 'pengumpulan/5/tugas5_siti.pdf', 'tugas5_siti.pdf', NULL, NULL, '2026-11-05 04:59:00', 78.00, 'Query agregasi sudah benar.', '2026-11-06 04:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(22, 3, 15, 'pengumpulan/3/tugas3_bintang.pdf', 'tugas3_bintang.pdf', NULL, NULL, '2026-11-19 10:59:00', 85.00, 'Skema database rapi dan konsisten.', '2026-11-20 10:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(23, 4, 15, 'pengumpulan/4/tugas4_bintang.pdf', 'tugas4_bintang.pdf', NULL, NULL, '2026-11-12 09:59:00', 84.00, 'Relasi dan constraint sudah tepat.', '2026-11-13 09:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(24, 5, 15, 'pengumpulan/5/tugas5_bintang.pdf', 'tugas5_bintang.pdf', NULL, NULL, '2026-11-05 04:59:00', 77.00, 'Query agregasi sudah benar.', '2026-11-06 04:59:00', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(25, 2, 9, 'pengumpulan/2/tugas2_dimas.pdf', 'tugas2_dimas.pdf', NULL, NULL, '2026-11-29 10:44:24', NULL, NULL, NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(26, 2, 10, 'pengumpulan/2/tugas2_alya.pdf', 'tugas2_alya.pdf', NULL, NULL, '2026-11-29 10:44:24', NULL, NULL, NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(27, 2, 12, 'pengumpulan/2/tugas2_gita.pdf', 'tugas2_gita.pdf', NULL, NULL, '2026-11-29 10:44:24', NULL, NULL, NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(28, 2, 14, 'pengumpulan/2/tugas2_siti.pdf', 'tugas2_siti.pdf', NULL, NULL, '2026-11-29 10:44:24', NULL, NULL, NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(29, 1, 12, 'pengumpulan/1/tugas1_gita.pdf', 'tugas1_gita.pdf', NULL, NULL, '2026-11-28 10:44:24', NULL, NULL, NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24');

-- --------------------------------------------------------

--
-- Table structure for table `pertemuan`
--

CREATE TABLE `pertemuan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `nomor` tinyint(3) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `modul_id` bigint(20) UNSIGNED DEFAULT NULL,
  `materi` varchar(255) NOT NULL,
  `token` varchar(10) DEFAULT NULL,
  `token_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pertemuan`
--

INSERT INTO `pertemuan` (`id`, `kelas_id`, `nomor`, `tanggal`, `modul_id`, `materi`, `token`, `token_expires_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-10-07', NULL, 'Pengenalan Lingkungan Lab & DBMS MySQL', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(2, 1, 2, '2026-10-14', 1, 'Entity Relationship Diagram (ERD) & Konseptual', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(3, 1, 3, '2026-10-21', 2, 'Implementasi Query DDL & Normalisasi Tabel', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(4, 1, 4, '2026-10-28', 3, 'Query DML Dasar, Filter WHERE & Fungsi Agregasi', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(5, 1, 5, '2026-11-04', 3, 'Relasi Antar Tabel & Foreign Key Constraints', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(6, 1, 6, '2026-11-11', 4, 'SQL Join Lanjutan (Inner, Left, Right, Full)', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(7, 1, 7, '2026-11-18', 5, 'View, Stored Procedure & User Defined Function', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(8, 1, 8, '2026-11-25', 6, 'Database Trigger & ACID Transaction Management', 'V5ZASB', '2026-11-30 02:31:04', '2026-11-29 16:44:24', '2026-11-30 02:01:04'),
(9, 1, 9, '2026-12-02', 4, 'SQL Join & Subquery', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(10, 2, 1, '2026-10-07', NULL, 'Pengenalan Lingkungan Lab & DBMS MySQL', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(11, 2, 2, '2026-10-14', 1, 'Entity Relationship Diagram (ERD) & Konseptual', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(12, 2, 3, '2026-10-21', 2, 'Implementasi Query DDL & Normalisasi Tabel', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(13, 2, 4, '2026-10-28', 3, 'Query DML Dasar, Filter WHERE & Fungsi Agregasi', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(14, 2, 5, '2026-11-04', 3, 'Relasi Antar Tabel & Foreign Key Constraints', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(15, 2, 6, '2026-11-11', 4, 'SQL Join Lanjutan (Inner, Left, Right, Full)', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(16, 2, 7, '2026-11-18', 5, 'View, Stored Procedure & User Defined Function', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(17, 2, 8, '2026-11-25', 6, 'Database Trigger & ACID Transaction Management', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(18, 2, 9, '2026-12-02', 4, 'SQL Join & Subquery', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(19, 3, 1, '2026-10-09', NULL, 'Pengenalan Lingkungan Lab & DBMS MySQL', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(20, 3, 2, '2026-10-16', 1, 'Entity Relationship Diagram (ERD) & Konseptual', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(21, 3, 3, '2026-10-23', 2, 'Implementasi Query DDL & Normalisasi Tabel', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(22, 3, 4, '2026-10-30', 3, 'Query DML Dasar, Filter WHERE & Fungsi Agregasi', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(23, 3, 5, '2026-11-06', 3, 'Relasi Antar Tabel & Foreign Key Constraints', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(24, 3, 6, '2026-11-13', 4, 'SQL Join Lanjutan (Inner, Left, Right, Full)', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(25, 3, 7, '2026-11-20', 5, 'View, Stored Procedure & User Defined Function', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(26, 3, 8, '2026-11-27', 6, 'Database Trigger & ACID Transaction Management', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(27, 3, 9, '2026-12-04', 4, 'SQL Join & Subquery', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(28, 4, 1, '2026-11-02', 7, 'Praktik MVC & Routing Laravel', '7QQ79M', '2026-12-03 07:35:44', '2026-11-29 16:44:24', '2026-12-03 07:05:44'),
(29, 7, 1, '2026-11-06', 8, 'Konfigurasi Router & Subnetting', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(30, 5, 1, '2026-11-10', 9, 'Sorting & Searching', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(32, 8, 2, '2026-11-30', NULL, 'tidak ada', 'Q43624', '2026-11-30 05:57:09', '2026-11-30 02:54:27', '2026-11-30 05:27:09'),
(33, 8, 1, '2026-11-30', NULL, 'jarkom', 'FX8VVN', '2026-11-30 05:58:06', '2026-11-30 04:00:26', '2026-11-30 05:28:06');

-- --------------------------------------------------------

--
-- Table structure for table `presensi`
--

CREATE TABLE `presensi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pertemuan_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(10) NOT NULL,
  `checkin_at` timestamp NULL DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `verifikator_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `presensi`
--

INSERT INTO `presensi` (`id`, `pertemuan_id`, `user_id`, `status`, `checkin_at`, `catatan`, `verifikator_id`, `created_at`, `updated_at`) VALUES
(1, 1, 8, 'hadir', '2026-10-07 01:04:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(2, 2, 8, 'hadir', '2026-10-14 01:04:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(3, 3, 8, 'hadir', '2026-10-21 01:11:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(4, 4, 8, 'hadir', '2026-10-28 01:05:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(5, 5, 8, 'izin', NULL, 'Izin disetujui', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(6, 6, 8, 'hadir', '2026-11-11 01:05:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(7, 7, 8, 'hadir', '2026-11-18 01:02:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(8, 8, 8, 'hadir', '2026-11-25 01:03:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(9, 1, 9, 'hadir', '2026-10-07 01:02:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(10, 2, 9, 'hadir', '2026-10-14 01:08:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(11, 3, 9, 'hadir', '2026-10-21 01:09:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(12, 4, 9, 'hadir', '2026-10-28 01:07:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(13, 5, 9, 'hadir', '2026-11-04 01:07:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(14, 6, 9, 'hadir', '2026-11-11 01:06:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(15, 7, 9, 'hadir', '2026-11-18 01:06:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(16, 8, 9, 'hadir', '2026-11-25 01:06:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(17, 1, 10, 'hadir', '2026-10-07 01:09:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(18, 2, 10, 'hadir', '2026-10-14 01:02:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(19, 3, 10, 'hadir', '2026-10-21 01:06:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(20, 4, 10, 'hadir', '2026-10-28 01:03:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(21, 5, 10, 'hadir', '2026-11-04 01:07:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(22, 6, 10, 'izin', NULL, 'Izin disetujui', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(23, 7, 10, 'hadir', '2026-11-18 01:09:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(24, 8, 10, 'hadir', '2026-11-25 01:07:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(25, 1, 11, 'hadir', '2026-10-07 01:12:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(26, 2, 11, 'hadir', '2026-10-14 01:01:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(27, 3, 11, 'hadir', '2026-10-21 01:09:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(28, 4, 11, 'izin', NULL, 'Izin disetujui', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(29, 5, 11, 'hadir', '2026-11-04 01:10:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(30, 6, 11, 'hadir', '2026-11-11 01:09:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(31, 7, 11, 'hadir', '2026-11-18 01:11:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(32, 8, 11, 'hadir', '2026-11-25 01:01:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(33, 1, 12, 'hadir', '2026-10-07 01:05:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(34, 2, 12, 'hadir', '2026-10-14 01:00:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(35, 3, 12, 'hadir', '2026-10-21 01:01:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(36, 4, 12, 'hadir', '2026-10-28 01:06:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(37, 5, 12, 'hadir', '2026-11-04 01:08:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(38, 6, 12, 'hadir', '2026-11-11 01:12:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(39, 7, 12, 'hadir', '2026-11-18 01:03:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(40, 8, 12, 'hadir', '2026-11-25 01:11:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(41, 1, 13, 'hadir', '2026-10-07 01:05:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(42, 2, 13, 'hadir', '2026-10-14 01:09:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(43, 3, 13, 'izin', NULL, 'Izin disetujui', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(44, 4, 13, 'hadir', '2026-10-28 01:07:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(45, 5, 13, 'sakit', NULL, 'Surat dokter terlampir', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(46, 6, 13, 'hadir', '2026-11-11 01:11:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(47, 7, 13, 'hadir', '2026-11-18 01:10:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(48, 8, 13, 'hadir', '2026-11-25 01:11:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(49, 1, 14, 'hadir', '2026-10-07 01:09:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(50, 2, 14, 'hadir', '2026-10-14 01:07:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(51, 3, 14, 'hadir', '2026-10-21 01:02:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(52, 4, 14, 'hadir', '2026-10-28 01:11:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(53, 5, 14, 'hadir', '2026-11-04 01:01:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(54, 6, 14, 'hadir', '2026-11-11 01:01:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(55, 7, 14, 'hadir', '2026-11-18 01:11:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(56, 8, 14, 'hadir', '2026-11-25 01:10:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(57, 1, 15, 'hadir', '2026-10-07 01:10:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(58, 2, 15, 'hadir', '2026-10-14 01:11:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(59, 3, 15, 'hadir', '2026-10-21 01:02:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(60, 4, 15, 'hadir', '2026-10-28 01:09:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(61, 5, 15, 'hadir', '2026-11-04 01:03:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(62, 6, 15, 'izin', NULL, 'Izin disetujui', 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(63, 7, 15, 'hadir', '2026-11-18 01:08:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(64, 8, 15, 'hadir', '2026-11-25 01:12:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(65, 10, 16, 'hadir', '2026-10-07 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(66, 11, 16, 'izin', '2026-10-14 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(67, 12, 16, 'hadir', '2026-10-21 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(68, 13, 16, 'hadir', '2026-10-28 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(69, 14, 16, 'hadir', '2026-11-04 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(70, 15, 16, 'hadir', '2026-11-11 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(71, 16, 16, 'hadir', '2026-11-18 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(72, 17, 16, 'hadir', '2026-11-25 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(73, 10, 17, 'izin', '2026-10-07 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(74, 11, 17, 'hadir', '2026-10-14 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(75, 12, 17, 'hadir', '2026-10-21 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(76, 13, 17, 'hadir', '2026-10-28 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(77, 14, 17, 'hadir', '2026-11-04 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(78, 15, 17, 'hadir', '2026-11-11 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(79, 16, 17, 'hadir', '2026-11-18 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(80, 17, 17, 'hadir', '2026-11-25 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(81, 10, 18, 'hadir', '2026-10-07 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(82, 11, 18, 'hadir', '2026-10-14 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(83, 12, 18, 'hadir', '2026-10-21 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(84, 13, 18, 'hadir', '2026-10-28 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(85, 14, 18, 'hadir', '2026-11-04 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(86, 15, 18, 'hadir', '2026-11-11 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(87, 16, 18, 'hadir', '2026-11-18 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(88, 17, 18, 'hadir', '2026-11-25 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(89, 19, 19, 'hadir', '2026-10-09 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(90, 20, 19, 'hadir', '2026-10-16 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(91, 21, 19, 'hadir', '2026-10-23 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(92, 22, 19, 'hadir', '2026-10-30 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(93, 23, 19, 'hadir', '2026-11-06 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(94, 24, 19, 'hadir', '2026-11-13 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(95, 25, 19, 'hadir', '2026-11-20 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(96, 26, 19, 'izin', '2026-11-27 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(97, 19, 20, 'hadir', '2026-10-09 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(98, 20, 20, 'hadir', '2026-10-16 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(99, 21, 20, 'hadir', '2026-10-23 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(100, 22, 20, 'hadir', '2026-10-30 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(101, 23, 20, 'hadir', '2026-11-06 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(102, 24, 20, 'hadir', '2026-11-13 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(103, 25, 20, 'izin', '2026-11-20 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(104, 26, 20, 'hadir', '2026-11-27 06:32:00', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(106, 29, 8, 'hadir', '2026-11-06 01:05:00', NULL, 5, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(107, 30, 8, 'hadir', '2026-11-10 01:05:00', NULL, 6, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(112, 32, 24, 'hadir', '2026-11-30 05:27:34', 'Check-in mandiri via token Q43624', 21, '2026-11-30 05:27:34', '2026-11-30 05:27:34'),
(113, 33, 24, 'hadir', '2026-11-30 05:28:18', 'Check-in mandiri via token FX8VVN', 21, '2026-11-30 05:28:18', '2026-11-30 05:28:18');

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
('PUFyoDozhRBN4hDO6W5B9LwivR6AALZhldkueglV', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJhSjY5Y2JhOGVqRUppbnBqQjhNVkhSYWFWTko3dDEyRlNDNXRFZWNXIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rvc2VuXC9tb25pdG9yaW5nP2tlbGFzPTEiLCJyb3V0ZSI6ImRvc2VuLm1vbml0b3JpbmcifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZmQxMWEyYTc0MjViMTMwYjdlODVmYzNmM2FlYWFiNmE4NjFiYWExMjVhOGU3YmFkMWE5MGJlZTJjYzAxOWVkMCJ9', 1796286915);

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `modul_id` bigint(20) UNSIGNED DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `deadline` datetime NOT NULL,
  `max_size_mb` smallint(5) UNSIGNED NOT NULL DEFAULT 10,
  `allowed_formats` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`allowed_formats`)),
  `lampiran_path` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id`, `kelas_id`, `modul_id`, `judul`, `deskripsi`, `deadline`, `max_size_mb`, `allowed_formats`, `lampiran_path`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Perancangan ERD Sistem Perpustakaan', 'Buatlah Entity Relationship Diagram (ERD) lengkap dengan entitas, atribut, kardinalitas relasi, dan normalisasi hingga bentuk 3NF sesuai studi kasus sistem perpustakaan kampus.', '2026-12-01 23:59:00', 10, '[\"pdf\"]', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(2, 1, 2, 'Normalisasi Basis Data 1NF sampai 3NF', 'Lakukan analisis dekomposisi data faktur transaksi penjualan ke dalam tabel-tabel ternormalisasi tanpa data redundancy.', '2026-12-04 23:59:00', 10, '[\"pdf\",\"sql\"]', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(3, 1, 3, 'Implementasi Query DDL & DML', 'Script SQL pembuatan skema database, pembuatan tabel beserta trigger auto-increment kode unik.', '2026-11-19 23:59:00', 10, '[\"pdf\",\"sql\"]', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(4, 1, 4, 'Studi Kasus Relasi Antar Tabel & Foreign Key Constraints', 'Implementasi relasi One-to-Many dan Many-to-Many serta uji cascade delete dan cascade update.', '2026-11-12 23:59:00', 10, '[\"pdf\",\"sql\"]', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(5, 1, 5, 'Laporan Praktikum SQL Dasar & Agregasi', 'Ringkasan hasil eksekusi query kalkulasi COUNT, SUM, AVG, MIN, MAX dengan pengelompokan GROUP BY.', '2026-11-05 05:59:00', 10, '[\"pdf\"]', NULL, 3, '2026-11-29 16:44:24', '2026-11-29 16:44:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'mahasiswa',
  `identifier` varchar(30) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `angkatan` smallint(5) UNSIGNED DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'aktif',
  `rejection_reason` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `identifier`, `phone`, `angkatan`, `status`, `rejection_reason`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Siti Nur Aini, S.Kom., M.Kom.', 'demo.dosen@lab.test', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'dosen', '198204122008122001', NULL, NULL, 'aktif', NULL, '6IHUU6SHPYpp23HkFbjazfk8Q6PDK9AdN2wKoa65puSnpcVfg71Dz79wsuGV', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(2, 'Budi Santoso, S.Kom.', 'demo.laboran@lab.test', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'laboran', 'LAB-001', NULL, NULL, 'aktif', NULL, 'Z3zmrGDp9PfdFs3eu8KtiUbvwDSRQId7Ku4olOrqzf6W6kXsebziYzFnDNUm', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(3, 'Ahmad Rizky Pratama', 'demo.asisten@lab.test', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'asisten', '210441100012', '081234560001', NULL, 'aktif', NULL, 'TK1gIsrevgTRxZhfh4zdprlLxCBYKhc5yLSavWlyMpxwUPADby8O37D36Zal', '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(4, 'Dimas Arya', 'dimas.arya@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'asisten', '210441100015', NULL, NULL, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(5, 'Alya Safira', 'alya.safira@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'asisten', '210441100018', NULL, NULL, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(6, 'Fahri Ramadhan', 'fahri.ramadhan@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'asisten', '210441100021', NULL, NULL, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(7, 'Gita Ayu', 'gita.ayu@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'asisten', '210441100024', NULL, NULL, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(8, 'Nadia Putri Ramadhani', 'demo.mahasiswa@lab.test', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100101', '081234567801', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(9, 'Dimas Arya Putra', '240441100102@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100102', '081234567802', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(10, 'Alya Safira Az-Zahra', '240441100103@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100103', '081234567803', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(11, 'Fahri Ramadhan Hakim', '240441100104@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100104', '081234567804', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(12, 'Gita Ayu Lestari', '240441100105@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100105', '081234567805', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(13, 'Rendy Saputra', '240441100106@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100106', '081234567806', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(14, 'Siti Nurhaliza', '240441100107@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100107', '081234567807', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(15, 'Bintang Pratama', '240441100108@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100108', '081234567808', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(16, 'Rizal Firmansyah', '240441100111@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100111', '081234567811', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(17, 'Putri Amelia', '240441100112@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100112', '081234567812', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(18, 'Yoga Prasetyo', '240441100113@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100113', '081234567813', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(19, 'Anisa Rahmawati', '240441100121@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100121', '081234567821', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(20, 'Hendra Wijaya', '240441100122@student.trunojoyo.ac.id', '2026-11-29 16:44:24', '$2y$12$ipnv9mFS.Jt4ARsr3IyxMOqJjPTB9T2H8CYgb1cVjTwJwQUhCNXBa', 'mahasiswa', '240441100122', '081234567822', 2024, 'aktif', NULL, NULL, '2026-11-29 16:44:24', '2026-11-29 16:44:24'),
(21, 'naufal', 'naufal@gmail.com', NULL, '$2y$12$NHujGrNrMCaNzSUwIzYR..vjFmR/pWqkPzEnoEoKXB3NsK2IaR5By', 'asisten', '240441100038', NULL, NULL, 'active', NULL, '5Cz43HKkpMJMPdy14k2J4AN1e8I3KQVwR3Jic3uc1UwxWS50mid6mAq73xZK', '2026-11-30 02:06:10', '2026-11-30 02:07:01'),
(24, 'yono', '24044113273@student.trunojoyo.ac.id', NULL, '$2y$12$24.K0asqzjB3pugF4V8xzOf2A5xzHxZhPasVWXb8NbDN8l/oGghGq', 'mahasiswa', '24044113273', NULL, NULL, 'active', NULL, NULL, '2026-11-30 04:09:28', '2026-11-30 04:09:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`),
  ADD KEY `activity_logs_kelas_id_foreign` (`kelas_id`),
  ADD KEY `activity_logs_tipe_created_at_index` (`tipe`,`created_at`);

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
-- Indexes for table `evaluasi`
--
ALTER TABLE `evaluasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evaluasi_kelas_id_foreign` (`kelas_id`);

--
-- Indexes for table `evaluasi_peserta`
--
ALTER TABLE `evaluasi_peserta`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `evaluasi_peserta_kelas_id_user_id_unique` (`kelas_id`,`user_id`),
  ADD KEY `evaluasi_peserta_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_mata_praktikum_id_nama_semester_unique` (`mata_praktikum_id`,`nama`,`semester`),
  ADD KEY `kelas_dosen_id_foreign` (`dosen_id`),
  ADD KEY `kelas_asisten_id_foreign` (`asisten_id`);

--
-- Indexes for table `kelas_mahasiswa`
--
ALTER TABLE `kelas_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_mahasiswa_kelas_id_user_id_unique` (`kelas_id`,`user_id`),
  ADD KEY `kelas_mahasiswa_user_id_foreign` (`user_id`);

--
-- Indexes for table `kendala`
--
ALTER TABLE `kendala`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kendala_user_id_foreign` (`user_id`),
  ADD KEY `kendala_ditangani_oleh_foreign` (`ditangani_oleh`),
  ADD KEY `kendala_status_index` (`status`);

--
-- Indexes for table `laporan_arsip`
--
ALTER TABLE `laporan_arsip`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_arsip_user_id_foreign` (`user_id`),
  ADD KEY `laporan_arsip_kelas_id_foreign` (`kelas_id`);

--
-- Indexes for table `mata_praktikum`
--
ALTER TABLE `mata_praktikum`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mata_praktikum_kode_unique` (`kode`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modul`
--
ALTER TABLE `modul`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `modul_mata_praktikum_id_nomor_unique` (`mata_praktikum_id`,`nomor`);

--
-- Indexes for table `nilai_komponen`
--
ALTER TABLE `nilai_komponen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nilai_komponen_kelas_id_user_id_komponen_unique` (`kelas_id`,`user_id`,`komponen`),
  ADD KEY `nilai_komponen_user_id_foreign` (`user_id`),
  ADD KEY `nilai_komponen_penilai_id_foreign` (`penilai_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pengumpulan`
--
ALTER TABLE `pengumpulan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pengumpulan_tugas_id_user_id_unique` (`tugas_id`,`user_id`),
  ADD KEY `pengumpulan_user_id_foreign` (`user_id`),
  ADD KEY `pengumpulan_penilai_id_foreign` (`penilai_id`);

--
-- Indexes for table `pertemuan`
--
ALTER TABLE `pertemuan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pertemuan_kelas_id_nomor_unique` (`kelas_id`,`nomor`),
  ADD KEY `pertemuan_modul_id_foreign` (`modul_id`);

--
-- Indexes for table `presensi`
--
ALTER TABLE `presensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `presensi_pertemuan_id_user_id_unique` (`pertemuan_id`,`user_id`),
  ADD KEY `presensi_user_id_foreign` (`user_id`),
  ADD KEY `presensi_verifikator_id_foreign` (`verifikator_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tugas_kelas_id_foreign` (`kelas_id`),
  ADD KEY `tugas_modul_id_foreign` (`modul_id`),
  ADD KEY `tugas_created_by_foreign` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_identifier_unique` (`identifier`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `evaluasi`
--
ALTER TABLE `evaluasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `evaluasi_peserta`
--
ALTER TABLE `evaluasi_peserta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `kelas_mahasiswa`
--
ALTER TABLE `kelas_mahasiswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `kendala`
--
ALTER TABLE `kendala`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `laporan_arsip`
--
ALTER TABLE `laporan_arsip`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `mata_praktikum`
--
ALTER TABLE `mata_praktikum`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `modul`
--
ALTER TABLE `modul`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `nilai_komponen`
--
ALTER TABLE `nilai_komponen`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `pengumpulan`
--
ALTER TABLE `pengumpulan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `pertemuan`
--
ALTER TABLE `pertemuan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `presensi`
--
ALTER TABLE `presensi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `evaluasi`
--
ALTER TABLE `evaluasi`
  ADD CONSTRAINT `evaluasi_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `evaluasi_peserta`
--
ALTER TABLE `evaluasi_peserta`
  ADD CONSTRAINT `evaluasi_peserta_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluasi_peserta_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_asisten_id_foreign` FOREIGN KEY (`asisten_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `kelas_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `kelas_mata_praktikum_id_foreign` FOREIGN KEY (`mata_praktikum_id`) REFERENCES `mata_praktikum` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kelas_mahasiswa`
--
ALTER TABLE `kelas_mahasiswa`
  ADD CONSTRAINT `kelas_mahasiswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kelas_mahasiswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kendala`
--
ALTER TABLE `kendala`
  ADD CONSTRAINT `kendala_ditangani_oleh_foreign` FOREIGN KEY (`ditangani_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `kendala_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `laporan_arsip`
--
ALTER TABLE `laporan_arsip`
  ADD CONSTRAINT `laporan_arsip_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `laporan_arsip_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `modul`
--
ALTER TABLE `modul`
  ADD CONSTRAINT `modul_mata_praktikum_id_foreign` FOREIGN KEY (`mata_praktikum_id`) REFERENCES `mata_praktikum` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `nilai_komponen`
--
ALTER TABLE `nilai_komponen`
  ADD CONSTRAINT `nilai_komponen_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_komponen_penilai_id_foreign` FOREIGN KEY (`penilai_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `nilai_komponen_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengumpulan`
--
ALTER TABLE `pengumpulan`
  ADD CONSTRAINT `pengumpulan_penilai_id_foreign` FOREIGN KEY (`penilai_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pengumpulan_tugas_id_foreign` FOREIGN KEY (`tugas_id`) REFERENCES `tugas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengumpulan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pertemuan`
--
ALTER TABLE `pertemuan`
  ADD CONSTRAINT `pertemuan_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pertemuan_modul_id_foreign` FOREIGN KEY (`modul_id`) REFERENCES `modul` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `presensi`
--
ALTER TABLE `presensi`
  ADD CONSTRAINT `presensi_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `presensi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `presensi_verifikator_id_foreign` FOREIGN KEY (`verifikator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tugas`
--
ALTER TABLE `tugas`
  ADD CONSTRAINT `tugas_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tugas_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tugas_modul_id_foreign` FOREIGN KEY (`modul_id`) REFERENCES `modul` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
