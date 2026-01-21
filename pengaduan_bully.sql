-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2026 at 08:04 PM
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
-- Database: `pengaduan_bully`
--

-- --------------------------------------------------------

--
-- Table structure for table `bukti_pengaduans`
--

CREATE TABLE `bukti_pengaduans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengaduan_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_bukti` varchar(100) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `file_size` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bukti_tindak_lanjuts`
--

CREATE TABLE `bukti_tindak_lanjuts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tindak_lanjut_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_bukti` varchar(100) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `file_size` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nip` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `is_kesiswaan` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id`, `nama`, `nip`, `email`, `is_kesiswaan`, `created_at`, `updated_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Budi Santoso, S.Pd', '198001012005011001', 'budi.santoso@sekolah.sch.id', 0, '2026-01-21 10:42:35', '2026-01-21 10:42:35', NULL, NULL, NULL),
(2, 'Siti Aminah, S.Pd', '198502012010021002', 'siti.aminah@sekolah.sch.id', 1, '2026-01-21 10:42:35', '2026-01-21 10:42:35', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `histori_pengaduans`
--

CREATE TABLE `histori_pengaduans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengaduan_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `aksi` enum('pengaduan_dibuat','disetujui_wali_kelas','ditolak_wali_kelas','ditindak_kesiswaan','tindakan_ditambahkan','bukti_ditambahkan','status_diubah','kasus_selesai') NOT NULL,
  `deskripsi` text NOT NULL,
  `data_lama` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data_lama`)),
  `data_baru` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data_baru`)),
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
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
(1, '2025_11_05_210900_create_users_table', 1),
(2, '2026_01_07_053132_create_guru_table', 1),
(3, '2026_01_07_053216_create_rombel_table', 1),
(4, '2026_01_07_053237_create_siswa_table', 1),
(5, '2026_01_07_080000_add_is_verified_and_soft_deletes_to_users', 1),
(6, '2026_01_21_000001_create_pengaduans_table', 1),
(7, '2026_01_21_000002_create_bukti_pengaduans_table', 1),
(8, '2026_01_21_000003_create_tindak_lanjuts_table', 1),
(9, '2026_01_21_000004_create_bukti_tindak_lanjuts_table', 1),
(10, '2026_01_21_000005_create_histori_pengaduans_table', 1),
(11, '2026_01_21_000006_add_role_fields_to_users_table', 1);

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
-- Table structure for table `pengaduans`
--

CREATE TABLE `pengaduans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `wali_kelas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `tanggal_kejadian` date NOT NULL,
  `waktu_kejadian` time DEFAULT NULL,
  `tempat_kejadian` varchar(255) NOT NULL,
  `pelapor` varchar(255) DEFAULT NULL,
  `is_anonim` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('menunggu_persetujuan_wali_kelas','tidak_disetujui_wali_kelas','disetujui_wali_kelas','ditindak_kesiswaan','kasus_selesai') NOT NULL DEFAULT 'menunggu_persetujuan_wali_kelas',
  `alasan_penolakan` text DEFAULT NULL,
  `tindakan_kesiswaan` text DEFAULT NULL,
  `keterangan_penyelesaian` text DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rombel`
--

CREATE TABLE `rombel` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `wali_guru_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rombel`
--

INSERT INTO `rombel` (`id`, `nama`, `wali_guru_id`, `created_at`, `updated_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'X-1', 1, '2026-01-21 10:42:35', '2026-01-21 10:42:35', NULL, NULL, NULL),
(2, 'X-2', NULL, '2026-01-21 10:42:35', '2026-01-21 10:42:35', NULL, NULL, NULL);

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
('DdRYlwF8YFh4wjllVM1Nt04RnHAGfWLesPIexjbK', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOWdJT0FQTEpOYkdnOHRSdVEycUU1Smo3a3pOZU5JaGVjMnYzd1BOUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo4O30=', 1769021364),
('jIzltmKmqubNXlTleNaGLkqgnTtOO71hd4fbmOI6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMVB5STF4Mmc5OVNPSEs3S01GdHhrekRScTI2d2ZkZ3ZmalRpT3BxWCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769021308),
('sgL4kKYtjybsAhGT9xbXcI8Vz4JyTkJTk3oLPy8f', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSUpFSnlvQ0tuZFJZTnpONHNJa2JBZGRHREZGQ296Q3lYOTF4M08yVyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6ODt9', 1769022184);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nis` varchar(255) NOT NULL,
  `rombel_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nama`, `nis`, `rombel_id`, `created_at`, `updated_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 'Ahmad Rizki', '2023001', 1, '2026-01-21 10:42:35', '2026-01-21 10:42:35', NULL, NULL, NULL),
(2, 'Siti Nurhaliza', '2023002', 1, '2026-01-21 10:42:35', '2026-01-21 10:42:35', NULL, NULL, NULL),
(3, 'Budi Prakoso', '2023003', 2, '2026-01-21 10:42:35', '2026-01-21 10:42:35', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tindak_lanjuts`
--

CREATE TABLE `tindak_lanjuts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengaduan_id` bigint(20) UNSIGNED NOT NULL,
  `kesiswaan_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_tindakan` enum('pemanggilan_orang_tua','konseling','mediasi','skorsing','laporan_polisi','lainnya') NOT NULL,
  `deskripsi_tindakan` text NOT NULL,
  `tanggal_tindakan` date NOT NULL,
  `hasil_tindakan` text DEFAULT NULL,
  `tanggal_selesai_tindakan` date DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guru','siswa') NOT NULL DEFAULT 'siswa',
  `siswa_id` bigint(20) UNSIGNED DEFAULT NULL,
  `guru_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `level` int(11) NOT NULL DEFAULT 3,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `siswa_id`, `guru_id`, `is_active`, `is_verified`, `level`, `remember_token`, `created_at`, `updated_at`, `created_by`, `updated_by`, `deleted_by`, `deleted_at`) VALUES
(1, 'Administrator', 'admin@sekolah.sch.id', '081234567890', '$2y$12$uzoJGXlaId1TwDcPmBLn6eJNLPMxYDGNghFWQK0dN7ppRTXEziRfC', 'admin', NULL, NULL, 1, 0, 3, NULL, '2026-01-21 10:42:35', '2026-01-21 10:42:35', NULL, NULL, NULL, NULL),
(2, 'Budi Santoso, S.Pd', 'budi.santoso@sekolah.sch.id', '081234567891', '$2y$12$JUBBUnrRNzMzSoOB06UOwerxB2iQTZaWlOz9bQ5sF8AoneCb3rvr6', 'guru', NULL, 1, 1, 0, 3, NULL, '2026-01-21 10:42:35', '2026-01-21 10:42:35', NULL, NULL, NULL, NULL),
(3, 'Siti Aminah, S.Pd', 'siti.aminah@sekolah.sch.id', '081234567892', '$2y$12$0kEcU6AzVDiSMNfzaBMJ9.jAzflgRxNFu9plv6O2d9LInr.QgkDM2', 'admin', NULL, 2, 1, 0, 3, NULL, '2026-01-21 10:42:36', '2026-01-21 10:42:36', NULL, NULL, NULL, NULL),
(4, 'Ahmad Rizki', 'ahmad.rizki@student.sekolah.sch.id', '081234567893', '$2y$12$kpkW/0NdLxd5is1sooY.weecYBYXybeBcuN1QhpTmIWEBsBqGWmT.', 'siswa', 1, NULL, 1, 0, 3, NULL, '2026-01-21 10:42:36', '2026-01-21 10:42:36', NULL, NULL, NULL, NULL),
(5, 'Siti Nurhaliza', 'siti.nurhaliza@student.sekolah.sch.id', '081234567894', '$2y$12$JBxlOqRpuBLhaC.wXxFxoOmomPYlOjUANMyTtN873I6fXFCZb5JBS', 'siswa', 2, NULL, 1, 0, 3, NULL, '2026-01-21 10:42:36', '2026-01-21 10:42:36', NULL, NULL, NULL, NULL),
(6, 'Budi Prakoso', 'budi.prakoso@student.sekolah.sch.id', '081234567895', '$2y$12$l2Ym2yJE9mut76XKnEBp3O09PbD9HUUlSGTdECIQ4H9kafd.IVaNe', 'siswa', 3, NULL, 1, 0, 3, NULL, '2026-01-21 10:42:36', '2026-01-21 10:42:36', NULL, NULL, NULL, NULL),
(7, 'adad', 'awda@dasw', '31212', '$2y$12$Iys99apQQNKeIQ7Si49pT.csqq4qiYoARwUHrOYA7vYh4WnAUHUMW', 'guru', NULL, 1, 1, 0, 3, NULL, '2026-01-21 10:44:20', '2026-01-21 10:44:20', NULL, NULL, NULL, NULL),
(8, 'chelsica', 'chelsica@gmail.com', '123421241', '$2y$12$8nk4sXo3QzsMgmEy8VoX8.ZmU9siTkztmRBHqVwr0eoET0NZNBTei', 'guru', NULL, 1, 1, 0, 3, '6f4wxlhF7siFtVv1u3FTbK3W5SPGBfn1vCRQ8UXFrcBjra5ddk7xAzIyCm4h', '2026-01-21 11:42:52', '2026-01-21 11:42:52', NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bukti_pengaduans`
--
ALTER TABLE `bukti_pengaduans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bukti_pengaduans_pengaduan_id_foreign` (`pengaduan_id`);

--
-- Indexes for table `bukti_tindak_lanjuts`
--
ALTER TABLE `bukti_tindak_lanjuts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bukti_tindak_lanjuts_tindak_lanjut_id_foreign` (`tindak_lanjut_id`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guru_nip_unique` (`nip`),
  ADD UNIQUE KEY `guru_email_unique` (`email`);

--
-- Indexes for table `histori_pengaduans`
--
ALTER TABLE `histori_pengaduans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `histori_pengaduans_pengaduan_id_foreign` (`pengaduan_id`),
  ADD KEY `histori_pengaduans_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pengaduans`
--
ALTER TABLE `pengaduans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengaduans_siswa_id_foreign` (`siswa_id`),
  ADD KEY `pengaduans_wali_kelas_id_foreign` (`wali_kelas_id`);

--
-- Indexes for table `rombel`
--
ALTER TABLE `rombel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rombel_wali_guru_id_foreign` (`wali_guru_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `siswa_nis_unique` (`nis`),
  ADD KEY `siswa_rombel_id_foreign` (`rombel_id`);

--
-- Indexes for table `tindak_lanjuts`
--
ALTER TABLE `tindak_lanjuts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tindak_lanjuts_pengaduan_id_foreign` (`pengaduan_id`),
  ADD KEY `tindak_lanjuts_kesiswaan_id_foreign` (`kesiswaan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`),
  ADD KEY `users_siswa_id_foreign` (`siswa_id`),
  ADD KEY `users_guru_id_foreign` (`guru_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bukti_pengaduans`
--
ALTER TABLE `bukti_pengaduans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bukti_tindak_lanjuts`
--
ALTER TABLE `bukti_tindak_lanjuts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `histori_pengaduans`
--
ALTER TABLE `histori_pengaduans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pengaduans`
--
ALTER TABLE `pengaduans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rombel`
--
ALTER TABLE `rombel`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tindak_lanjuts`
--
ALTER TABLE `tindak_lanjuts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bukti_pengaduans`
--
ALTER TABLE `bukti_pengaduans`
  ADD CONSTRAINT `bukti_pengaduans_pengaduan_id_foreign` FOREIGN KEY (`pengaduan_id`) REFERENCES `pengaduans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bukti_tindak_lanjuts`
--
ALTER TABLE `bukti_tindak_lanjuts`
  ADD CONSTRAINT `bukti_tindak_lanjuts_tindak_lanjut_id_foreign` FOREIGN KEY (`tindak_lanjut_id`) REFERENCES `tindak_lanjuts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `histori_pengaduans`
--
ALTER TABLE `histori_pengaduans`
  ADD CONSTRAINT `histori_pengaduans_pengaduan_id_foreign` FOREIGN KEY (`pengaduan_id`) REFERENCES `pengaduans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `histori_pengaduans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengaduans`
--
ALTER TABLE `pengaduans`
  ADD CONSTRAINT `pengaduans_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengaduans_wali_kelas_id_foreign` FOREIGN KEY (`wali_kelas_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `rombel`
--
ALTER TABLE `rombel`
  ADD CONSTRAINT `rombel_wali_guru_id_foreign` FOREIGN KEY (`wali_guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_rombel_id_foreign` FOREIGN KEY (`rombel_id`) REFERENCES `rombel` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tindak_lanjuts`
--
ALTER TABLE `tindak_lanjuts`
  ADD CONSTRAINT `tindak_lanjuts_kesiswaan_id_foreign` FOREIGN KEY (`kesiswaan_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tindak_lanjuts_pengaduan_id_foreign` FOREIGN KEY (`pengaduan_id`) REFERENCES `pengaduans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
