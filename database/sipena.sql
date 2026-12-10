-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 11:37 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sipena`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guru_mapel`
--

CREATE TABLE `guru_mapel` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `mapel_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru_mapel`
--

INSERT INTO `guru_mapel` (`id`, `user_id`, `mapel_id`) VALUES
(1, 2, 1),
(2, 2, 2),
(3, 2, 3),
(4, 3, 5),
(5, 3, 6),
(6, 4, 1),
(7, 4, 11);

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kelas` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` enum('X','XI','XII') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` enum('IPA','IPS') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `tingkat`, `jurusan`, `created_at`, `updated_at`) VALUES
(1, 'X IPA 1', 'X', 'IPA', '2026-12-10 09:11:56', '2026-12-10 09:11:56'),
(2, 'XI IPA 1', 'XI', 'IPA', '2026-12-10 09:11:56', '2026-12-10 09:11:56'),
(3, 'XI IPS 1', 'XI', 'IPS', '2026-12-10 09:11:56', '2026-12-10 09:11:56'),
(4, 'XII IPA 1', 'XII', 'IPA', '2026-12-10 09:11:56', '2026-12-10 09:11:56'),
(5, 'XII IPS 1', 'XII', 'IPS', '2026-12-10 09:11:56', '2026-12-10 09:11:56');

-- --------------------------------------------------------

--
-- Table structure for table `mata_pelajaran`
--

CREATE TABLE `mata_pelajaran` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_mapel` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_pelajaran`
--

INSERT INTO `mata_pelajaran` (`id`, `nama_mapel`, `created_at`, `updated_at`) VALUES
(1, 'Matematika', '2026-12-10 09:11:56', '2026-12-10 09:11:56'),
(2, 'Fisika', '2026-12-10 09:11:56', '2026-12-10 09:11:56'),
(3, 'Kimia', '2026-12-10 09:11:56', '2026-12-10 09:11:56'),
(4, 'Biologi', '2026-12-10 09:11:56', '2026-12-10 09:11:56'),
(5, 'Bahasa Indonesia', '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(6, 'Bahasa Inggris', '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(7, 'Sejarah', '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(8, 'Ekonomi', '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(9, 'Geografi', '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(10, 'Sosiologi', '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(11, 'Informatika', '2026-12-10 10:04:14', '2026-12-10 10:04:14');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_12_09_134226_create_sipena_tables', 1);

-- --------------------------------------------------------

--
-- Table structure for table `nilai`
--

CREATE TABLE `nilai` (
  `id` bigint UNSIGNED NOT NULL,
  `siswa_id` bigint UNSIGNED NOT NULL,
  `mapel_id` bigint UNSIGNED NOT NULL,
  `guru_id` bigint UNSIGNED DEFAULT NULL,
  `tugas` decimal(5,2) NOT NULL DEFAULT '0.00',
  `uts` decimal(5,2) NOT NULL DEFAULT '0.00',
  `uas` decimal(5,2) NOT NULL DEFAULT '0.00',
  `nilai_akhir` decimal(5,2) NOT NULL DEFAULT '0.00',
  `predikat` char(1) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'D',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilai`
--

INSERT INTO `nilai` (`id`, `siswa_id`, `mapel_id`, `guru_id`, `tugas`, `uts`, `uas`, `nilai_akhir`, `predikat`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 75.00, 95.00, 82.00, 83.80, 'A', '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(2, 1, 2, 2, 68.00, 89.00, 66.00, 73.50, 'B', '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(3, 2, 1, 2, 78.00, 81.00, 95.00, 85.70, 'A', '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(4, 2, 2, 2, 78.00, 83.00, 87.00, 83.10, 'A', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(5, 3, 1, 2, 87.00, 68.00, 88.00, 81.70, 'A', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(6, 3, 2, 2, 70.00, 83.00, 84.00, 79.50, 'B', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(7, 4, 1, 2, 90.00, 65.00, 82.00, 79.30, 'B', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(8, 4, 2, 2, 65.00, 85.00, 79.00, 76.60, 'B', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(9, 5, 1, 2, 79.00, 94.00, 88.00, 87.10, 'A', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(10, 5, 2, 2, 89.00, 95.00, 79.00, 86.80, 'A', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(11, 6, 1, 2, 69.00, 81.00, 67.00, 71.80, 'B', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(12, 6, 2, 2, 94.00, 66.00, 68.00, 75.20, 'B', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(13, 7, 1, 2, 84.00, 74.00, 75.00, 77.40, 'B', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(14, 7, 2, 2, 81.00, 86.00, 87.00, 84.90, 'A', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(15, 8, 1, 2, 91.00, 90.00, 73.00, 83.50, 'A', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(16, 8, 2, 2, 76.00, 65.00, 89.00, 77.90, 'B', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(17, 9, 1, 2, 86.00, 74.00, 76.00, 78.40, 'B', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(18, 9, 2, 2, 67.00, 94.00, 93.00, 85.50, 'A', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(19, 10, 1, 2, 79.00, 67.00, 77.00, 74.60, 'B', '2026-12-10 09:11:58', '2026-12-10 09:11:58'),
(20, 10, 2, 2, 92.00, 89.00, 73.00, 83.50, 'A', '2026-12-10 09:11:58', '2026-12-10 09:11:58');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint UNSIGNED NOT NULL,
  `kelas_id` bigint UNSIGNED NOT NULL,
  `nis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `kelas_id`, `nis`, `nama`, `foto`, `created_at`, `updated_at`) VALUES
(1, 2, '001001', 'Ahmad Rizki', NULL, '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(2, 2, '001002', 'Siti Nurhaliza', NULL, '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(3, 3, '001003', 'Budi Santoso', NULL, '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(4, 4, '001004', 'Dewi Anggraini', NULL, '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(5, 5, '001005', 'Rizky Pratama', NULL, '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(6, 1, '001006', 'Andi Saputra', NULL, '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(7, 1, '001007', 'Nur Aisyah', NULL, '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(8, 2, '001008', 'Fajar Ramadhan', NULL, '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(9, 4, '001009', 'Putri Maharani', NULL, '2026-12-10 09:11:57', '2026-12-10 09:11:57'),
(10, 5, '001010', 'Hafiz Alfarizi', NULL, '2026-12-10 09:11:57', '2026-12-10 09:11:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','guru') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'guru',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@sipena.test', NULL, '$2y$12$p3Uw9OaIkOoGUg7AqSDJQeDPQVrA4nXvjAyzGOHAwVQI9uvy422ge', 'admin', NULL, '2026-12-10 09:11:55', '2026-12-10 09:11:55'),
(2, 'Budi Hartono', 'guru@sipena.test', NULL, '$2y$12$PRpEZT0dxgw8DxRlFUMNruBbblFrD6yWror4J2Eaynaqnt8FWlTm2', 'guru', NULL, '2026-12-10 09:11:55', '2026-12-10 09:11:55'),
(3, 'Rina Marlina', 'rina@sipena.test', NULL, '$2y$12$A9f6T617yBvRmdmOzUye3.Flq9XyxTWSmyKOzrZI13ryVsiWdrvSi', 'guru', NULL, '2026-12-10 09:11:56', '2026-12-10 09:11:56'),
(4, 'Ichsanuz zikra', 'zikra@gmail.com', NULL, '$2y$12$wHywYiSUaziq5YQ0SzwZEOkSn0D8NIhPvEvzl5UPWW.30szF1eXQ6', 'guru', NULL, '2026-12-10 10:03:44', '2026-12-10 10:03:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `guru_mapel`
--
ALTER TABLE `guru_mapel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guru_mapel_user_id_mapel_id_unique` (`user_id`,`mapel_id`),
  ADD KEY `guru_mapel_mapel_id_foreign` (`mapel_id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_nama_kelas_unique` (`nama_kelas`);

--
-- Indexes for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mata_pelajaran_nama_mapel_unique` (`nama_mapel`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nilai_siswa_id_mapel_id_unique` (`siswa_id`,`mapel_id`),
  ADD KEY `nilai_mapel_id_foreign` (`mapel_id`),
  ADD KEY `nilai_guru_id_foreign` (`guru_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `siswa_nis_unique` (`nis`),
  ADD KEY `siswa_kelas_id_foreign` (`kelas_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guru_mapel`
--
ALTER TABLE `guru_mapel`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `guru_mapel`
--
ALTER TABLE `guru_mapel`
  ADD CONSTRAINT `guru_mapel_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `guru_mapel_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `nilai`
--
ALTER TABLE `nilai`
  ADD CONSTRAINT `nilai_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `nilai_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
