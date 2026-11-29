/*M!999999\- enable the sandbox mode */ 

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kelas_id` bigint(20) unsigned DEFAULT NULL,
  `tipe` varchar(20) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_kelas_id_foreign` (`kelas_id`),
  KEY `activity_logs_tipe_created_at_index` (`tipe`,`created_at`),
  CONSTRAINT `activity_logs_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `evaluasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `evaluasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `rating_materi` tinyint(3) unsigned NOT NULL,
  `rating_waktu` tinyint(3) unsigned NOT NULL,
  `rating_asisten` tinyint(3) unsigned NOT NULL,
  `rating_feedback` tinyint(3) unsigned NOT NULL,
  `pengalaman` text DEFAULT NULL,
  `saran` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `evaluasi_kelas_id_foreign` (`kelas_id`),
  CONSTRAINT `evaluasi_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `evaluasi_peserta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `evaluasi_peserta` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `evaluasi_peserta_kelas_id_user_id_unique` (`kelas_id`,`user_id`),
  KEY `evaluasi_peserta_user_id_foreign` (`user_id`),
  CONSTRAINT `evaluasi_peserta_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `evaluasi_peserta_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mata_praktikum_id` bigint(20) unsigned NOT NULL,
  `nama` varchar(20) NOT NULL,
  `dosen_id` bigint(20) unsigned DEFAULT NULL,
  `asisten_id` bigint(20) unsigned DEFAULT NULL,
  `hari` tinyint(3) unsigned NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruang` varchar(60) NOT NULL,
  `semester` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kelas_mata_praktikum_id_nama_semester_unique` (`mata_praktikum_id`,`nama`,`semester`),
  KEY `kelas_dosen_id_foreign` (`dosen_id`),
  KEY `kelas_asisten_id_foreign` (`asisten_id`),
  CONSTRAINT `kelas_asisten_id_foreign` FOREIGN KEY (`asisten_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `kelas_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `kelas_mata_praktikum_id_foreign` FOREIGN KEY (`mata_praktikum_id`) REFERENCES `mata_praktikum` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `kelas_mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas_mahasiswa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kelas_mahasiswa_kelas_id_user_id_unique` (`kelas_id`,`user_id`),
  KEY `kelas_mahasiswa_user_id_foreign` (`user_id`),
  CONSTRAINT `kelas_mahasiswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kelas_mahasiswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `kendala`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kendala` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `judul` varchar(255) NOT NULL,
  `ruang` varchar(60) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `perangkat` varchar(60) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `foto_path` varchar(255) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'baru',
  `tindak_lanjut` varchar(255) DEFAULT NULL,
  `ditangani_oleh` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kendala_user_id_foreign` (`user_id`),
  KEY `kendala_ditangani_oleh_foreign` (`ditangani_oleh`),
  KEY `kendala_status_index` (`status`),
  CONSTRAINT `kendala_ditangani_oleh_foreign` FOREIGN KEY (`ditangani_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `kendala_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `laporan_arsip`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `laporan_arsip` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `kelas_id` bigint(20) unsigned DEFAULT NULL,
  `jenis` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `format` varchar(10) NOT NULL,
  `rentang` varchar(10) NOT NULL DEFAULT 'full',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `laporan_arsip_user_id_foreign` (`user_id`),
  KEY `laporan_arsip_kelas_id_foreign` (`kelas_id`),
  CONSTRAINT `laporan_arsip_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `laporan_arsip_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mata_praktikum`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mata_praktikum` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mata_praktikum_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `modul`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `modul` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mata_praktikum_id` bigint(20) unsigned NOT NULL,
  `nomor` tinyint(3) unsigned NOT NULL,
  `judul` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `modul_mata_praktikum_id_nomor_unique` (`mata_praktikum_id`,`nomor`),
  CONSTRAINT `modul_mata_praktikum_id_foreign` FOREIGN KEY (`mata_praktikum_id`) REFERENCES `mata_praktikum` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `nilai_komponen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `nilai_komponen` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `komponen` varchar(20) NOT NULL,
  `nilai` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `penilai_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nilai_komponen_kelas_id_user_id_komponen_unique` (`kelas_id`,`user_id`,`komponen`),
  KEY `nilai_komponen_user_id_foreign` (`user_id`),
  KEY `nilai_komponen_penilai_id_foreign` (`penilai_id`),
  CONSTRAINT `nilai_komponen_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `nilai_komponen_penilai_id_foreign` FOREIGN KEY (`penilai_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `nilai_komponen_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pengumpulan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengumpulan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tugas_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `repo_link` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL,
  `nilai` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `dinilai_at` timestamp NULL DEFAULT NULL,
  `penilai_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengumpulan_tugas_id_user_id_unique` (`tugas_id`,`user_id`),
  KEY `pengumpulan_user_id_foreign` (`user_id`),
  KEY `pengumpulan_penilai_id_foreign` (`penilai_id`),
  CONSTRAINT `pengumpulan_penilai_id_foreign` FOREIGN KEY (`penilai_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pengumpulan_tugas_id_foreign` FOREIGN KEY (`tugas_id`) REFERENCES `tugas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pengumpulan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pertemuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pertemuan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `nomor` tinyint(3) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `modul_id` bigint(20) unsigned DEFAULT NULL,
  `materi` varchar(255) NOT NULL,
  `token` varchar(10) DEFAULT NULL,
  `token_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pertemuan_kelas_id_nomor_unique` (`kelas_id`,`nomor`),
  KEY `pertemuan_modul_id_foreign` (`modul_id`),
  CONSTRAINT `pertemuan_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pertemuan_modul_id_foreign` FOREIGN KEY (`modul_id`) REFERENCES `modul` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `presensi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `presensi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pertemuan_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `status` varchar(10) NOT NULL,
  `checkin_at` timestamp NULL DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `verifikator_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `presensi_pertemuan_id_user_id_unique` (`pertemuan_id`,`user_id`),
  KEY `presensi_user_id_foreign` (`user_id`),
  KEY `presensi_verifikator_id_foreign` (`verifikator_id`),
  CONSTRAINT `presensi_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `presensi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `presensi_verifikator_id_foreign` FOREIGN KEY (`verifikator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=109 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tugas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tugas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `modul_id` bigint(20) unsigned DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `deadline` datetime NOT NULL,
  `max_size_mb` smallint(5) unsigned NOT NULL DEFAULT 10,
  `allowed_formats` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`allowed_formats`)),
  `lampiran_path` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tugas_kelas_id_foreign` (`kelas_id`),
  KEY `tugas_modul_id_foreign` (`modul_id`),
  KEY `tugas_created_by_foreign` (`created_by`),
  CONSTRAINT `tugas_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tugas_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tugas_modul_id_foreign` FOREIGN KEY (`modul_id`) REFERENCES `modul` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'mahasiswa',
  `identifier` varchar(30) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `angkatan` smallint(5) unsigned DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'aktif',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_identifier_unique` (`identifier`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

/*M!999999\- enable the sandbox mode */ 

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES
(1,3,1,'presensi','Presensi Pertemuan 8 Disimpan','8 data kehadiran mahasiswa Basis Data (Kelas A) berhasil diverifikasi dan disimpan ke sistem.','2026-11-12 10:24:00','2026-11-12 10:24:00'),
(2,3,1,'penilaian','Input Nilai Praktikan Diperbarui','3 berkas Tugas 5 (Laporan Praktikum SQL Dasar & Agregasi) telah selesai dikoreksi dan diberikan feedback.','2026-11-13 09:15:00','2026-11-13 09:15:00'),
(3,3,1,'tugas','Tugas Modul Baru Diterbitkan','Tugas 2: Normalisasi Basis Data 1NF sampai 3NF berhasil diterbitkan untuk Kelas A.','2026-11-20 14:30:00','2026-11-20 14:30:00'),
(4,3,1,'data','Data Praktikan Baru Didaftarkan','8 mahasiswa angkatan 2024 berhasil ditambahkan ke kelas Basis Data A.','2026-09-24 11:20:00','2026-09-24 11:20:00');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `evaluasi` WRITE;
/*!40000 ALTER TABLE `evaluasi` DISABLE KEYS */;
INSERT INTO `evaluasi` VALUES
(1,1,5,5,5,4,'Materi runtut dan mudah diikuti.','Tambah waktu praktik untuk modul trigger.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,1,5,4,5,5,'Asisten sangat membantu saat ada error.','Mohon PC di Lab 2 diperbarui agar MySQL tidak lambat.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(3,1,4,4,5,4,'Tugas sesuai dengan materi.','Sediakan contoh jawaban setelah tenggat.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(4,1,5,5,4,5,'Suasana lab nyaman.','Proyektor kadang tidak jelas, mohon dicek.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(5,2,4,3,5,4,'Materi runtut dan mudah diikuti.','Tambah waktu praktik untuk modul trigger.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(6,2,5,5,5,5,'Asisten sangat membantu saat ada error.','Mohon PC di Lab 2 diperbarui agar MySQL tidak lambat.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(7,2,3,4,4,3,'Tugas sesuai dengan materi.','Sediakan contoh jawaban setelah tenggat.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(8,2,5,4,5,4,'Suasana lab nyaman.','Proyektor kadang tidak jelas, mohon dicek.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(9,3,5,5,5,4,'Materi runtut dan mudah diikuti.','Tambah waktu praktik untuk modul trigger.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(10,3,5,4,5,5,'Asisten sangat membantu saat ada error.','Mohon PC di Lab 2 diperbarui agar MySQL tidak lambat.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(11,3,4,4,5,4,'Tugas sesuai dengan materi.','Sediakan contoh jawaban setelah tenggat.','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(12,3,5,5,4,5,'Suasana lab nyaman.','Proyektor kadang tidak jelas, mohon dicek.','2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `evaluasi` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `evaluasi_peserta` WRITE;
/*!40000 ALTER TABLE `evaluasi_peserta` DISABLE KEYS */;
/*!40000 ALTER TABLE `evaluasi_peserta` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES
(1,1,'A',1,3,3,'08:00:00','10:30:00','Lab Business Inteligence System','Ganjil 2026','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,1,'B',1,3,3,'13:00:00','15:30:00','Lab Business Inteligence System','Ganjil 2026','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(3,1,'C',1,3,5,'13:30:00','16:00:00','Lab Teknologi Informasi','Ganjil 2026','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(4,2,'B',1,4,1,'08:00:00','10:30:00','Lab Teknologi Informasi','Ganjil 2026','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(5,4,'A',1,6,2,'13:00:00','15:30:00','Lab Informatika Dasar','Ganjil 2026','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(6,5,'C',1,7,4,'10:00:00','12:30:00','Lab Teknologi Informasi','Ganjil 2026','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(7,3,'A',1,5,5,'09:00:00','11:00:00','Lab Jaringan dan Inovasi','Ganjil 2026','2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `kelas_mahasiswa` WRITE;
/*!40000 ALTER TABLE `kelas_mahasiswa` DISABLE KEYS */;
INSERT INTO `kelas_mahasiswa` VALUES
(1,1,8,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,1,9,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(3,1,10,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(4,1,11,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(5,1,12,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(6,1,13,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(7,1,14,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(8,1,15,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(9,2,16,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(10,2,17,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(11,2,18,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(12,3,19,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(13,3,20,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(14,4,8,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(15,5,8,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(16,7,8,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(17,6,8,'2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `kelas_mahasiswa` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `kendala` WRITE;
/*!40000 ALTER TABLE `kendala` DISABLE KEYS */;
INSERT INTO `kendala` VALUES
(1,8,'Proyektor mati saat presentasi','Lab Business Inteligence System','Proyektor','Proyektor','Proyektor tidak menampilkan gambar / mati saat presentasi',NULL,'baru','Menunggu tim teknisi',NULL,'2026-11-13 05:58:23','2026-11-23 05:58:23'),
(2,4,'PC tidak dapat menyala','Lab Teknologi Informasi','Komputer','PC-12','PC tidak dapat menyala setelah pemadaman listrik',NULL,'diproses','Pemeriksaan Power Supply',2,'2026-11-12 05:58:23','2026-11-23 05:58:23'),
(3,5,'AC tidak dingin','Lab Jaringan dan Inovasi','AC','AC Central','AC tidak dingin saat praktikum siang hari',NULL,'diproses','Maintenance freon AC',2,'2026-11-10 05:58:23','2026-11-23 05:58:23'),
(4,6,'Jaringan LAN sangat lambat','Lab Informatika Dasar','Jaringan',NULL,'Koneksi jaringan kabel sangat lambat / RTO',NULL,'selesai','Switch & kabel diganti',2,'2026-11-08 05:58:23','2026-11-23 05:58:23'),
(5,7,'Keyboard rusak','Lab Teknologi Informasi','Komputer','Keyboard PC-08','Beberapa tombol keyboard rusak dan macet',NULL,'selesai','Keyboard baru dipasang',2,'2026-11-04 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `kendala` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `laporan_arsip` WRITE;
/*!40000 ALTER TABLE `laporan_arsip` DISABLE KEYS */;
INSERT INTO `laporan_arsip` VALUES
(1,3,1,'presensi','Rekap Presensi Pertemuan 1–8 (Basis Data A)','pdf','full','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,3,1,'nilai','Rekap Nilai Tugas Modul 1–3','xlsx','full','2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `laporan_arsip` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `mata_praktikum` WRITE;
/*!40000 ALTER TABLE `mata_praktikum` DISABLE KEYS */;
INSERT INTO `mata_praktikum` VALUES
(1,'SI-302','Basis Data','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,'SI-304','Pemrograman Web','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(3,'SI-306','Jaringan Komputer','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(4,'SI-201','Algoritma & Pemrograman','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(5,'SI-308','Rekayasa Perangkat Lunak','2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `mata_praktikum` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_11_22_000001_add_lab_fields_to_users_table',1),
(5,'2026_11_22_000002_create_lab_core_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `modul` WRITE;
/*!40000 ALTER TABLE `modul` DISABLE KEYS */;
INSERT INTO `modul` VALUES
(1,1,1,'Entity Relationship Diagram (ERD)','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,1,2,'Normalisasi Basis Data 1NF-3NF','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(3,1,3,'Query DDL & DML MySQL','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(4,1,4,'Query JOIN & Subquery Lanjutan','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(5,1,5,'View, Indexing & Stored Procedure','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(6,1,6,'Database Trigger & ACID Transaction','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(7,2,4,'MVC Framework & Routing','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(8,3,3,'Konfigurasi Router & Subnetting','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(9,4,6,'Sorting & Searching','2026-11-23 05:58:23','2026-11-23 05:58:23'),
(10,5,4,'Use Case & Activity Diagram','2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `modul` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `nilai_komponen` WRITE;
/*!40000 ALTER TABLE `nilai_komponen` DISABLE KEYS */;
INSERT INTO `nilai_komponen` VALUES
(1,1,8,'kuis',82.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,1,8,'proyek',88.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(3,1,8,'ujian',75.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(4,1,9,'kuis',90.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(5,1,9,'proyek',95.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(6,1,9,'ujian',88.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(7,1,10,'kuis',85.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(8,1,10,'proyek',90.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(9,1,10,'ujian',82.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(10,1,11,'kuis',78.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(11,1,11,'proyek',85.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(12,1,11,'ujian',74.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(13,1,12,'kuis',88.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(14,1,12,'proyek',92.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(15,1,12,'ujian',86.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(16,1,13,'kuis',70.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(17,1,13,'proyek',78.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(18,1,13,'ujian',68.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(19,1,14,'kuis',85.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(20,1,14,'proyek',86.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(21,1,14,'ujian',79.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(22,1,15,'kuis',80.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(23,1,15,'proyek',84.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(24,1,15,'ujian',76.00,NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `nilai_komponen` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `pengumpulan` WRITE;
/*!40000 ALTER TABLE `pengumpulan` DISABLE KEYS */;
INSERT INTO `pengumpulan` VALUES
(1,3,8,'pengumpulan/3/tugas3_nadia.pdf','tugas3_nadia.pdf',NULL,NULL,'2026-11-13 17:59:00',88.00,'Skema database rapi dan konsisten.','2026-11-14 17:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,4,8,'pengumpulan/4/tugas4_nadia.pdf','tugas4_nadia.pdf',NULL,NULL,'2026-11-06 16:59:00',87.00,'Relasi dan constraint sudah tepat.','2026-11-07 16:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(3,5,8,'pengumpulan/5/tugas5_nadia.pdf','tugas5_nadia.pdf',NULL,NULL,'2026-10-30 11:59:00',80.00,'Query agregasi sudah benar.','2026-10-31 11:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(4,3,9,'pengumpulan/3/tugas3_dimas.pdf','tugas3_dimas.pdf',NULL,NULL,'2026-11-13 17:59:00',97.00,'Skema database rapi dan konsisten.','2026-11-14 17:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(5,4,9,'pengumpulan/4/tugas4_dimas.pdf','tugas4_dimas.pdf',NULL,NULL,'2026-11-06 16:59:00',96.00,'Relasi dan constraint sudah tepat.','2026-11-07 16:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(6,5,9,'pengumpulan/5/tugas5_dimas.pdf','tugas5_dimas.pdf',NULL,NULL,'2026-10-30 11:59:00',89.00,'Query agregasi sudah benar.','2026-10-31 11:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(7,3,10,'pengumpulan/3/tugas3_alya.pdf','tugas3_alya.pdf',NULL,NULL,'2026-11-13 17:59:00',91.00,'Skema database rapi dan konsisten.','2026-11-14 17:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(8,4,10,'pengumpulan/4/tugas4_alya.pdf','tugas4_alya.pdf',NULL,NULL,'2026-11-06 16:59:00',90.00,'Relasi dan constraint sudah tepat.','2026-11-07 16:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(9,5,10,'pengumpulan/5/tugas5_alya.pdf','tugas5_alya.pdf',NULL,NULL,'2026-10-30 11:59:00',83.00,'Query agregasi sudah benar.','2026-10-31 11:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(10,3,11,'pengumpulan/3/tugas3_fahri.pdf','tugas3_fahri.pdf',NULL,NULL,'2026-11-13 17:59:00',83.00,'Skema database rapi dan konsisten.','2026-11-14 17:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(11,4,11,'pengumpulan/4/tugas4_fahri.pdf','tugas4_fahri.pdf',NULL,NULL,'2026-11-06 16:59:00',82.00,'Relasi dan constraint sudah tepat.','2026-11-07 16:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(12,5,11,'pengumpulan/5/tugas5_fahri.pdf','tugas5_fahri.pdf',NULL,NULL,'2026-10-30 11:59:00',75.00,'Query agregasi sudah benar.','2026-10-31 11:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(13,3,12,'pengumpulan/3/tugas3_gita.pdf','tugas3_gita.pdf',NULL,NULL,'2026-11-13 17:59:00',94.50,'Skema database rapi dan konsisten.','2026-11-14 17:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(14,4,12,'pengumpulan/4/tugas4_gita.pdf','tugas4_gita.pdf',NULL,NULL,'2026-11-06 16:59:00',93.50,'Relasi dan constraint sudah tepat.','2026-11-07 16:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(15,5,12,'pengumpulan/5/tugas5_gita.pdf','tugas5_gita.pdf',NULL,NULL,'2026-10-30 11:59:00',86.50,'Query agregasi sudah benar.','2026-10-31 11:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(16,3,13,'pengumpulan/3/tugas3_rendy.pdf','tugas3_rendy.pdf',NULL,NULL,'2026-11-13 17:59:00',75.00,'Skema database rapi dan konsisten.','2026-11-14 17:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(17,4,13,'pengumpulan/4/tugas4_rendy.pdf','tugas4_rendy.pdf',NULL,NULL,'2026-11-06 16:59:00',74.00,'Relasi dan constraint sudah tepat.','2026-11-07 16:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(18,5,13,'pengumpulan/5/tugas5_rendy.pdf','tugas5_rendy.pdf',NULL,NULL,'2026-10-30 11:59:00',67.00,'Query agregasi sudah benar.','2026-10-31 11:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(19,3,14,'pengumpulan/3/tugas3_siti.pdf','tugas3_siti.pdf',NULL,NULL,'2026-11-13 17:59:00',86.00,'Skema database rapi dan konsisten.','2026-11-14 17:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(20,4,14,'pengumpulan/4/tugas4_siti.pdf','tugas4_siti.pdf',NULL,NULL,'2026-11-06 16:59:00',85.00,'Relasi dan constraint sudah tepat.','2026-11-07 16:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(21,5,14,'pengumpulan/5/tugas5_siti.pdf','tugas5_siti.pdf',NULL,NULL,'2026-10-30 11:59:00',78.00,'Query agregasi sudah benar.','2026-10-31 11:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(22,3,15,'pengumpulan/3/tugas3_bintang.pdf','tugas3_bintang.pdf',NULL,NULL,'2026-11-13 17:59:00',85.00,'Skema database rapi dan konsisten.','2026-11-14 17:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(23,4,15,'pengumpulan/4/tugas4_bintang.pdf','tugas4_bintang.pdf',NULL,NULL,'2026-11-06 16:59:00',84.00,'Relasi dan constraint sudah tepat.','2026-11-07 16:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(24,5,15,'pengumpulan/5/tugas5_bintang.pdf','tugas5_bintang.pdf',NULL,NULL,'2026-10-30 11:59:00',77.00,'Query agregasi sudah benar.','2026-10-31 11:59:00',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(25,2,9,'pengumpulan/2/tugas2_dimas.pdf','tugas2_dimas.pdf',NULL,NULL,'2026-11-22 23:58:23',NULL,NULL,NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(26,2,10,'pengumpulan/2/tugas2_alya.pdf','tugas2_alya.pdf',NULL,NULL,'2026-11-22 23:58:23',NULL,NULL,NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(27,2,12,'pengumpulan/2/tugas2_gita.pdf','tugas2_gita.pdf',NULL,NULL,'2026-11-22 23:58:23',NULL,NULL,NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(28,2,14,'pengumpulan/2/tugas2_siti.pdf','tugas2_siti.pdf',NULL,NULL,'2026-11-22 23:58:23',NULL,NULL,NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(29,1,12,'pengumpulan/1/tugas1_gita.pdf','tugas1_gita.pdf',NULL,NULL,'2026-11-21 23:58:23',NULL,NULL,NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `pengumpulan` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `pertemuan` WRITE;
/*!40000 ALTER TABLE `pertemuan` DISABLE KEYS */;
INSERT INTO `pertemuan` VALUES
(1,1,1,'2026-09-30',NULL,'Pengenalan Lingkungan Lab & DBMS MySQL',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,1,2,'2026-10-07',1,'Entity Relationship Diagram (ERD) & Konseptual',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(3,1,3,'2026-10-14',2,'Implementasi Query DDL & Normalisasi Tabel',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(4,1,4,'2026-10-21',3,'Query DML Dasar, Filter WHERE & Fungsi Agregasi',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(5,1,5,'2026-10-28',3,'Relasi Antar Tabel & Foreign Key Constraints',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(6,1,6,'2026-11-04',4,'SQL Join Lanjutan (Inner, Left, Right, Full)',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(7,1,7,'2026-11-11',5,'View, Stored Procedure & User Defined Function',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(8,1,8,'2026-11-18',6,'Database Trigger & ACID Transaction Management',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(9,1,9,'2026-11-25',4,'SQL Join & Subquery',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(10,2,1,'2026-09-30',NULL,'Pengenalan Lingkungan Lab & DBMS MySQL',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(11,2,2,'2026-10-07',1,'Entity Relationship Diagram (ERD) & Konseptual',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(12,2,3,'2026-10-14',2,'Implementasi Query DDL & Normalisasi Tabel',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(13,2,4,'2026-10-21',3,'Query DML Dasar, Filter WHERE & Fungsi Agregasi',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(14,2,5,'2026-10-28',3,'Relasi Antar Tabel & Foreign Key Constraints',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(15,2,6,'2026-11-04',4,'SQL Join Lanjutan (Inner, Left, Right, Full)',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(16,2,7,'2026-11-11',5,'View, Stored Procedure & User Defined Function',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(17,2,8,'2026-11-18',6,'Database Trigger & ACID Transaction Management',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(18,2,9,'2026-11-25',4,'SQL Join & Subquery',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(19,3,1,'2026-10-02',NULL,'Pengenalan Lingkungan Lab & DBMS MySQL',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(20,3,2,'2026-10-09',1,'Entity Relationship Diagram (ERD) & Konseptual',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(21,3,3,'2026-10-16',2,'Implementasi Query DDL & Normalisasi Tabel',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(22,3,4,'2026-10-23',3,'Query DML Dasar, Filter WHERE & Fungsi Agregasi',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(23,3,5,'2026-10-30',3,'Relasi Antar Tabel & Foreign Key Constraints',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(24,3,6,'2026-11-06',4,'SQL Join Lanjutan (Inner, Left, Right, Full)',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(25,3,7,'2026-11-13',5,'View, Stored Procedure & User Defined Function',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(26,3,8,'2026-11-20',6,'Database Trigger & ACID Transaction Management',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(27,3,9,'2026-11-27',4,'SQL Join & Subquery',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(28,4,1,'2026-11-02',7,'Praktik MVC & Routing Laravel',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(29,7,1,'2026-11-06',8,'Konfigurasi Router & Subnetting',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(30,5,1,'2026-11-10',9,'Sorting & Searching',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(31,6,1,'2026-11-12',10,'Use Case & Activity Diagram',NULL,NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `pertemuan` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `presensi` WRITE;
/*!40000 ALTER TABLE `presensi` DISABLE KEYS */;
INSERT INTO `presensi` VALUES
(1,1,8,'hadir','2026-09-30 08:06:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,2,8,'hadir','2026-10-07 08:07:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(3,3,8,'hadir','2026-10-14 08:02:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(4,4,8,'hadir','2026-10-21 08:04:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(5,5,8,'izin',NULL,'Izin disetujui',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(6,6,8,'hadir','2026-11-04 08:00:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(7,7,8,'hadir','2026-11-11 08:06:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(8,8,8,'hadir','2026-11-18 08:01:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(9,1,9,'hadir','2026-09-30 08:04:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(10,2,9,'hadir','2026-10-07 08:00:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(11,3,9,'hadir','2026-10-14 08:09:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(12,4,9,'hadir','2026-10-21 08:10:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(13,5,9,'hadir','2026-10-28 08:07:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(14,6,9,'hadir','2026-11-04 08:10:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(15,7,9,'hadir','2026-11-11 08:12:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(16,8,9,'hadir','2026-11-18 08:11:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(17,1,10,'hadir','2026-09-30 08:10:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(18,2,10,'hadir','2026-10-07 08:03:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(19,3,10,'hadir','2026-10-14 08:09:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(20,4,10,'hadir','2026-10-21 08:00:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(21,5,10,'hadir','2026-10-28 08:00:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(22,6,10,'izin',NULL,'Izin disetujui',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(23,7,10,'hadir','2026-11-11 08:11:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(24,8,10,'hadir','2026-11-18 08:02:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(25,1,11,'hadir','2026-09-30 08:04:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(26,2,11,'hadir','2026-10-07 08:11:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(27,3,11,'hadir','2026-10-14 08:07:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(28,4,11,'izin',NULL,'Izin disetujui',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(29,5,11,'hadir','2026-10-28 08:08:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(30,6,11,'hadir','2026-11-04 08:00:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(31,7,11,'hadir','2026-11-11 08:00:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(32,8,11,'hadir','2026-11-18 08:04:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(33,1,12,'hadir','2026-09-30 08:08:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(34,2,12,'hadir','2026-10-07 08:05:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(35,3,12,'hadir','2026-10-14 08:11:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(36,4,12,'hadir','2026-10-21 08:09:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(37,5,12,'hadir','2026-10-28 08:03:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(38,6,12,'hadir','2026-11-04 08:06:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(39,7,12,'hadir','2026-11-11 08:07:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(40,8,12,'hadir','2026-11-18 08:02:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(41,1,13,'hadir','2026-09-30 08:03:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(42,2,13,'hadir','2026-10-07 08:07:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(43,3,13,'izin',NULL,'Izin disetujui',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(44,4,13,'hadir','2026-10-21 08:01:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(45,5,13,'sakit',NULL,'Surat dokter terlampir',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(46,6,13,'hadir','2026-11-04 08:09:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(47,7,13,'hadir','2026-11-11 08:04:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(48,8,13,'hadir','2026-11-18 08:00:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(49,1,14,'hadir','2026-09-30 08:11:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(50,2,14,'hadir','2026-10-07 08:01:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(51,3,14,'hadir','2026-10-14 08:11:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(52,4,14,'hadir','2026-10-21 08:01:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(53,5,14,'hadir','2026-10-28 08:00:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(54,6,14,'hadir','2026-11-04 08:06:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(55,7,14,'hadir','2026-11-11 08:04:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(56,8,14,'hadir','2026-11-18 08:04:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(57,1,15,'hadir','2026-09-30 08:02:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(58,2,15,'hadir','2026-10-07 08:08:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(59,3,15,'hadir','2026-10-14 08:05:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(60,4,15,'hadir','2026-10-21 08:04:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(61,5,15,'hadir','2026-10-28 08:10:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(62,6,15,'izin',NULL,'Izin disetujui',3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(63,7,15,'hadir','2026-11-11 08:02:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(64,8,15,'hadir','2026-11-18 08:12:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(65,10,16,'hadir','2026-09-30 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(66,11,16,'izin','2026-10-07 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(67,12,16,'hadir','2026-10-14 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(68,13,16,'hadir','2026-10-21 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(69,14,16,'hadir','2026-10-28 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(70,15,16,'hadir','2026-11-04 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(71,16,16,'hadir','2026-11-11 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(72,17,16,'hadir','2026-11-18 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(73,10,17,'izin','2026-09-30 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(74,11,17,'hadir','2026-10-07 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(75,12,17,'hadir','2026-10-14 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(76,13,17,'hadir','2026-10-21 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(77,14,17,'hadir','2026-10-28 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(78,15,17,'hadir','2026-11-04 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(79,16,17,'hadir','2026-11-11 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(80,17,17,'hadir','2026-11-18 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(81,10,18,'hadir','2026-09-30 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(82,11,18,'hadir','2026-10-07 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(83,12,18,'hadir','2026-10-14 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(84,13,18,'hadir','2026-10-21 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(85,14,18,'hadir','2026-10-28 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(86,15,18,'hadir','2026-11-04 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(87,16,18,'hadir','2026-11-11 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(88,17,18,'hadir','2026-11-18 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(89,19,19,'hadir','2026-10-02 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(90,20,19,'hadir','2026-10-09 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(91,21,19,'hadir','2026-10-16 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(92,22,19,'hadir','2026-10-23 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(93,23,19,'hadir','2026-10-30 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(94,24,19,'hadir','2026-11-06 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(95,25,19,'hadir','2026-11-13 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(96,26,19,'izin','2026-11-20 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(97,19,20,'hadir','2026-10-02 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(98,20,20,'hadir','2026-10-09 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(99,21,20,'hadir','2026-10-16 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(100,22,20,'hadir','2026-10-23 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(101,23,20,'hadir','2026-10-30 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(102,24,20,'hadir','2026-11-06 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(103,25,20,'izin','2026-11-13 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(104,26,20,'hadir','2026-11-20 13:32:00',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(105,28,8,'hadir','2026-11-02 08:05:00',NULL,4,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(106,29,8,'hadir','2026-11-06 08:05:00',NULL,5,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(107,30,8,'hadir','2026-11-10 08:05:00',NULL,6,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(108,31,8,'hadir','2026-11-12 08:05:00',NULL,7,'2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `presensi` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `tugas` WRITE;
/*!40000 ALTER TABLE `tugas` DISABLE KEYS */;
INSERT INTO `tugas` VALUES
(1,1,1,'Perancangan ERD Sistem Perpustakaan','Buatlah Entity Relationship Diagram (ERD) lengkap dengan entitas, atribut, kardinalitas relasi, dan normalisasi hingga bentuk 3NF sesuai studi kasus sistem perpustakaan kampus.','2026-11-25 23:59:00',10,'[\"pdf\"]',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(2,1,2,'Normalisasi Basis Data 1NF sampai 3NF','Lakukan analisis dekomposisi data faktur transaksi penjualan ke dalam tabel-tabel ternormalisasi tanpa data redundancy.','2026-11-28 23:59:00',10,'[\"pdf\",\"sql\"]',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(3,1,3,'Implementasi Query DDL & DML','Script SQL pembuatan skema database, pembuatan tabel beserta trigger auto-increment kode unik.','2026-11-13 23:59:00',10,'[\"pdf\",\"sql\"]',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(4,1,4,'Studi Kasus Relasi Antar Tabel & Foreign Key Constraints','Implementasi relasi One-to-Many dan Many-to-Many serta uji cascade delete dan cascade update.','2026-11-06 23:59:00',10,'[\"pdf\",\"sql\"]',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(5,1,5,'Laporan Praktikum SQL Dasar & Agregasi','Ringkasan hasil eksekusi query kalkulasi COUNT, SUM, AVG, MIN, MAX dengan pengelompokan GROUP BY.','2026-10-30 05:59:00',10,'[\"pdf\"]',NULL,3,'2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `tugas` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Dr. Siti Nur Aini, S.Kom., M.Kom.','demo.dosen@lab.test',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','dosen','198204122008122001',NULL,NULL,'aktif',NULL,'2026-11-23 05:58:22','2026-11-23 05:58:22'),
(2,'Budi Santoso, S.Kom.','demo.laboran@lab.test',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','laboran','LAB-001',NULL,NULL,'aktif',NULL,'2026-11-23 05:58:22','2026-11-23 05:58:22'),
(3,'Ahmad Rizky Pratama','demo.asisten@lab.test',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','asisten','210441100012','081234560001',NULL,'aktif',NULL,'2026-11-23 05:58:22','2026-11-23 05:58:22'),
(4,'Dimas Arya','dimas.arya@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','asisten','210441100015',NULL,NULL,'aktif',NULL,'2026-11-23 05:58:22','2026-11-23 05:58:22'),
(5,'Alya Safira','alya.safira@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','asisten','210441100018',NULL,NULL,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(6,'Fahri Ramadhan','fahri.ramadhan@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','asisten','210441100021',NULL,NULL,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(7,'Gita Ayu','gita.ayu@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','asisten','210441100024',NULL,NULL,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(8,'Nadia Putri Ramadhani','demo.mahasiswa@lab.test',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100101','081234567801',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(9,'Dimas Arya Putra','240441100102@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100102','081234567802',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(10,'Alya Safira Az-Zahra','240441100103@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100103','081234567803',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(11,'Fahri Ramadhan Hakim','240441100104@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100104','081234567804',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(12,'Gita Ayu Lestari','240441100105@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100105','081234567805',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(13,'Rendy Saputra','240441100106@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100106','081234567806',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(14,'Siti Nurhaliza','240441100107@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100107','081234567807',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(15,'Bintang Pratama','240441100108@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100108','081234567808',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(16,'Rizal Firmansyah','240441100111@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100111','081234567811',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(17,'Putri Amelia','240441100112@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100112','081234567812',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(18,'Yoga Prasetyo','240441100113@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100113','081234567813',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(19,'Anisa Rahmawati','240441100121@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100121','081234567821',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23'),
(20,'Hendra Wijaya','240441100122@student.trunojoyo.ac.id',NULL,'$2y$12$C1caqwFtKwhshsuNVpjwp.CxthRCJUV..rNREn3zAFi8y6DqWUPKO','mahasiswa','240441100122','081234567822',2024,'aktif',NULL,'2026-11-23 05:58:23','2026-11-23 05:58:23');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

