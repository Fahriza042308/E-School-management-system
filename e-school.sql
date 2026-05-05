-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 30, 2026 at 03:31 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `e-school`
--

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `guru_id` bigint UNSIGNED NOT NULL,
  `kelas_id` bigint UNSIGNED NOT NULL,
  `tanggal_deadline` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`id`, `judul`, `deskripsi`, `guru_id`, `kelas_id`, `tanggal_deadline`, `created_at`, `updated_at`) VALUES
(1, 'cakfu', 'cakdih, cakfu, cakballs', 2, 1, '2026-01-29 13:50:00', '2026-01-26 23:50:53', '2026-01-26 23:50:53'),
(2, 'segitiga', 'gdjiigdumgi', 2, 1, '2026-01-30 10:23:00', '2026-01-29 20:23:39', '2026-01-29 20:23:39');

-- --------------------------------------------------------

--
-- Table structure for table `assignment_submissions`
--

CREATE TABLE `assignment_submissions` (
  `id` bigint UNSIGNED NOT NULL,
  `murid_id` bigint UNSIGNED NOT NULL,
  `assignment_id` bigint UNSIGNED NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_submitted` tinyint(1) NOT NULL DEFAULT '0',
  `submitted_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assignment_submissions`
--

INSERT INTO `assignment_submissions` (`id`, `murid_id`, `assignment_id`, `jawaban`, `file_path`, `is_submitted`, `submitted_at`, `created_at`, `updated_at`) VALUES
(1, 5, 1, 'fajri pake bh', NULL, 1, '2026-01-27 06:52:06', '2026-01-26 23:52:06', '2026-01-26 23:52:06'),
(2, 5, 2, 'ikgvihoghj.', NULL, 1, '2026-01-30 03:25:08', '2026-01-29 20:25:08', '2026-01-29 20:25:08');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` bigint UNSIGNED NOT NULL,
  `murid_id` bigint UNSIGNED NOT NULL,
  `assignment_id` bigint UNSIGNED NOT NULL,
  `nilai` int NOT NULL,
  `komentar` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `murid_id`, `assignment_id`, `nilai`, `komentar`, `created_at`, `updated_at`) VALUES
(1, 5, 1, 70, 'sama aku juga pake tapi aku genderless', '2026-01-26 23:53:28', '2026-01-27 21:18:03'),
(2, 5, 2, 75, NULL, '2026-01-29 20:26:52', '2026-01-29 20:26:52');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kelas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guru_id` bigint UNSIGNED NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `guru_id`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'X-A Matematika', 2, 'Kelas Matematika untuk X-A', '2026-01-26 06:18:38', '2026-01-26 23:48:06'),
(2, 'X-B IPA', 3, 'Kelas IPA untuk X-B', '2026-01-26 06:18:38', '2026-01-26 06:18:38'),
(3, 'X-C Bahasa', 4, 'Kelas Bahasa untuk X-C', '2026-01-26 06:18:38', '2026-01-26 06:18:38');

-- --------------------------------------------------------

--
-- Table structure for table `kelas_murid`
--

CREATE TABLE `kelas_murid` (
  `id` bigint UNSIGNED NOT NULL,
  `kelas_id` bigint UNSIGNED NOT NULL,
  `murid_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas_murid`
--

INSERT INTO `kelas_murid` (`id`, `kelas_id`, `murid_id`, `created_at`, `updated_at`) VALUES
(1, 1, 5, NULL, NULL),
(2, 1, 6, NULL, NULL),
(3, 1, 7, NULL, NULL),
(4, 1, 8, NULL, NULL),
(5, 1, 9, NULL, NULL),
(6, 2, 10, NULL, NULL),
(7, 2, 11, NULL, NULL),
(8, 2, 12, NULL, NULL),
(9, 2, 13, NULL, NULL),
(10, 2, 14, NULL, NULL),
(11, 3, 5, NULL, NULL),
(12, 3, 6, NULL, NULL),
(13, 3, 7, NULL, NULL),
(14, 3, 8, NULL, NULL),
(15, 3, 9, NULL, NULL),
(16, 3, 10, NULL, NULL),
(17, 3, 11, NULL, NULL),
(18, 3, 12, NULL, NULL),
(19, 3, 13, NULL, NULL),
(20, 3, 14, NULL, NULL);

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_11_074454_add_role_to_users_table', 1),
(5, '2026_01_21_000000_create_kelas_table', 1),
(6, '2026_01_21_000001_create_kelas_murid_table', 1),
(7, '2026_01_21_000002_create_assignments_table', 1),
(8, '2026_01_21_000003_create_grades_table', 1),
(9, '2026_01_25_create_assignment_submissions_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('guru1@e-school.test', '$2y$12$f/c3XlL29AHifKg67x1KoOihzLR6SwqXADhuJt6xNxVoA2221b/su', '2026-01-27 22:39:23'),
('murid2@e-school.test', '$2y$12$bgnx2KIcsBWoxXgAatLbWO2y.8DJBPVpycW7eFwbmzPESPkmmQt7S', '2026-01-27 21:04:54');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('lsrKisj8ObEE2ZurNcz0OIRLIyMwx9IMuy55qiOT', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiclN5WjJvdmsxSFR4ckdxdU9PWHFEbHVucWFRTTRCekI1N3V3bzE1SCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NTt9', 1769743641);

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
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','guru','murid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'murid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Admin', 'admin@e-school.test', NULL, '$2y$12$pdlN0dU1/k8BvPlZaQ5Axeu9BtROg4zyoGj/vMqds/k1wBI52bQ3q', NULL, '2026-01-26 06:18:34', '2026-01-26 06:18:34', 'admin'),
(2, 'Guru 1', 'guru1@e-school.test', NULL, '$2y$12$Yz0eYbjWIaLUibsC0CsTQOaqL0660/1TWDXH4HC3LUpX3mBQ9RA26', NULL, '2026-01-26 06:18:34', '2026-01-26 06:18:34', 'guru'),
(3, 'Guru 2', 'guru2@e-school.test', NULL, '$2y$12$edrmMUXe7hWH2nGFgRxbGuOIzuwcshiE1uRRzz2jhCWmhfgq4zDmy', NULL, '2026-01-26 06:18:34', '2026-01-26 06:18:34', 'guru'),
(4, 'Guru 3', 'guru3@e-school.test', NULL, '$2y$12$i0kTggmZinG4jlgt17FY8OyByfxBUmRn.ubK0iA.uTZ3b2sdwzxUW', NULL, '2026-01-26 06:18:35', '2026-01-26 06:18:35', 'guru'),
(5, 'Murid 1', 'murid1@e-school.test', NULL, '$2y$12$FBPFyTFCigElK1MrmPYEtOPCTWK.hW7lkJ2LhothPKdSd3kNkphly', NULL, '2026-01-26 06:18:35', '2026-01-26 06:18:35', 'murid'),
(6, 'Murid 2', 'murid2@e-school.test', NULL, '$2y$12$TBw2WjMtJmdnJ7rjytkEBukrzKB7jbRF9Voz6hHknQKxE5BV1fvcC', NULL, '2026-01-26 06:18:35', '2026-01-26 06:18:35', 'murid'),
(7, 'Murid 3', 'murid3@e-school.test', NULL, '$2y$12$6qT.d/La2FxXkreCzWvyKOJpW3AOiso.Q3UIwc0hRevnWd2B9f1u6', NULL, '2026-01-26 06:18:36', '2026-01-26 06:18:36', 'murid'),
(8, 'Murid 4', 'murid4@e-school.test', NULL, '$2y$12$/gGiunXy08WZ5gnksgad5O7a4fqt.yGQeitMzUyg3ODnYyfZsULZa', NULL, '2026-01-26 06:18:36', '2026-01-26 06:18:36', 'murid'),
(9, 'Murid 5', 'murid5@e-school.test', NULL, '$2y$12$TJrU/7bSXMftelKmJHFireOBzjxwuIFocpqJUhx69NgWrZ70cKIoW', NULL, '2026-01-26 06:18:37', '2026-01-26 06:18:37', 'murid'),
(10, 'Murid 6', 'murid6@e-school.test', NULL, '$2y$12$hNZ5oh.k6YBi1x4SypRByuO6/t3B/5PfEvuQJ6dnN5PF1PjkGp6Za', NULL, '2026-01-26 06:18:37', '2026-01-26 06:18:37', 'murid'),
(11, 'Murid 7', 'murid7@e-school.test', NULL, '$2y$12$61jkImXz3lpZ.BiOoQRck.UGLYDxCQ7PRcVQKonJV8xL9/9t.0UQS', NULL, '2026-01-26 06:18:37', '2026-01-26 06:18:37', 'murid'),
(12, 'Murid 8', 'murid8@e-school.test', NULL, '$2y$12$k6Y5GPbSHawsASDLbqtBWusEPRZW/7muWBtfMztTmWoIJRsO2dIme', NULL, '2026-01-26 06:18:38', '2026-01-26 06:18:38', 'murid'),
(13, 'Murid 9', 'murid9@e-school.test', NULL, '$2y$12$kA.FkwRfXhmGZa5TR/FQeuOiJO4pBawJlM9G8nV5jfdgBVtPG.x6O', NULL, '2026-01-26 06:18:38', '2026-01-26 06:18:38', 'murid'),
(14, 'Murid 10', 'murid10@e-school.test', NULL, '$2y$12$yRihm7WQo3lQ2uASJ5M8k.IRmDGgPsiFktSuKws6YSHTEDREDJEUa', NULL, '2026-01-26 06:18:38', '2026-01-26 06:18:38', 'murid'),
(15, 'guru 4', 'guru4@e-school.test', NULL, '$2y$12$XhZLeNVji1UirihYDFseAeHrkj7XrFdJzFb2Um6DdCMWQ1ye9Svgm', NULL, '2026-01-29 20:22:07', '2026-01-29 20:22:07', 'guru');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assignments_guru_id_foreign` (`guru_id`),
  ADD KEY `assignments_kelas_id_foreign` (`kelas_id`);

--
-- Indexes for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `assignment_submissions_murid_id_assignment_id_unique` (`murid_id`,`assignment_id`),
  ADD KEY `assignment_submissions_assignment_id_foreign` (`assignment_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `grades_murid_id_assignment_id_unique` (`murid_id`,`assignment_id`),
  ADD KEY `grades_assignment_id_foreign` (`assignment_id`);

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
  ADD KEY `kelas_guru_id_foreign` (`guru_id`);

--
-- Indexes for table `kelas_murid`
--
ALTER TABLE `kelas_murid`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_murid_kelas_id_murid_id_unique` (`kelas_id`,`murid_id`),
  ADD KEY `kelas_murid_murid_id_foreign` (`murid_id`);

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
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kelas_murid`
--
ALTER TABLE `kelas_murid`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignments_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD CONSTRAINT `assignment_submissions_assignment_id_foreign` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignment_submissions_murid_id_foreign` FOREIGN KEY (`murid_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_assignment_id_foreign` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_murid_id_foreign` FOREIGN KEY (`murid_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kelas_murid`
--
ALTER TABLE `kelas_murid`
  ADD CONSTRAINT `kelas_murid_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kelas_murid_murid_id_foreign` FOREIGN KEY (`murid_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
