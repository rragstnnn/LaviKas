-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2026 at 02:29 PM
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
-- Database: `db_kas_c`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku_besars`
--

CREATE TABLE `buku_besars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `nomor_referensi` varchar(255) DEFAULT NULL,
  `keterangan` text NOT NULL,
  `debit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `kredit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `saldo` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buku_besars`
--

INSERT INTO `buku_besars` (`id`, `tanggal`, `nomor_referensi`, `keterangan`, `debit`, `kredit`, `saldo`, `created_at`, `updated_at`) VALUES
(9, '2026-12-01', 'KM-0001', 'Kas Masuk: Pendapatan Harian 01/12/2026', 1150000.00, 0.00, 1150000.00, '2026-12-01 10:52:29', '2026-12-01 10:52:29'),
(10, '2026-12-01', 'KK-0001', 'Kas Keluar: Biaya Listrik dan Internet', 0.00, 500000.00, 650000.00, '2026-12-01 10:53:42', '2026-12-01 10:53:42');

-- --------------------------------------------------------

--
-- Table structure for table `detail_kas_masuks`
--

CREATE TABLE `detail_kas_masuks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kas_masuk_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_layanan_id` bigint(20) UNSIGNED NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_kas_masuks`
--

INSERT INTO `detail_kas_masuks` (`id`, `kas_masuk_id`, `jenis_layanan_id`, `nominal`, `created_at`, `updated_at`) VALUES
(14, 6, 1, 350000.00, '2026-12-01 10:52:29', '2026-12-01 10:52:29'),
(15, 6, 2, 300000.00, '2026-12-01 10:52:29', '2026-12-01 10:52:29'),
(16, 6, 3, 500000.00, '2026-12-01 10:52:29', '2026-12-01 10:52:29');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jenis_layanans`
--

CREATE TABLE `jenis_layanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_layanan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jenis_layanans`
--

INSERT INTO `jenis_layanans` (`id`, `nama_layanan`, `created_at`, `updated_at`) VALUES
(1, 'Studio Foto', '2026-11-27 13:54:48', '2026-11-27 13:54:48'),
(2, 'Self Foto', '2026-11-27 13:54:48', '2026-11-27 13:54:48'),
(3, 'Photobox', '2026-11-27 13:54:48', '2026-11-27 13:54:48'),
(4, 'Cetak Foto', '2026-11-27 13:54:48', '2026-11-27 13:54:48');

-- --------------------------------------------------------

--
-- Table structure for table `kas_keluars`
--

CREATE TABLE `kas_keluars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kategori_pengeluaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `nomor_referensi` varchar(255) DEFAULT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kas_keluars`
--

INSERT INTO `kas_keluars` (`id`, `user_id`, `kategori_pengeluaran_id`, `tanggal`, `nomor_referensi`, `jumlah`, `keterangan`, `created_at`, `updated_at`) VALUES
(4, 1, 3, '2026-12-01', 'KK-0001', 500000.00, 'Biaya Listrik dan Internet', '2026-12-01 10:53:42', '2026-12-01 10:53:42');

-- --------------------------------------------------------

--
-- Table structure for table `kas_masuks`
--

CREATE TABLE `kas_masuks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `nomor_referensi` varchar(255) NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kas_masuks`
--

INSERT INTO `kas_masuks` (`id`, `user_id`, `tanggal`, `nomor_referensi`, `jumlah`, `keterangan`, `created_at`, `updated_at`) VALUES
(6, 1, '2026-12-01', 'KM-0001', 1150000.00, 'Pendapatan Harian 01/12/2026', '2026-12-01 10:52:29', '2026-12-01 10:52:29');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_pengeluarans`
--

CREATE TABLE `kategori_pengeluarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_pengeluarans`
--

INSERT INTO `kategori_pengeluarans` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Gaji Karyawan', '2026-11-27 13:54:48', '2026-11-27 13:56:29'),
(2, 'Sewa Tempat', '2026-11-27 13:54:48', '2026-11-27 13:54:48'),
(3, 'Listrik dan Internet', '2026-11-27 13:54:48', '2026-11-27 13:54:48'),
(4, 'Cetak dan Bahan', '2026-11-27 13:54:48', '2026-11-27 13:54:48'),
(5, 'Perawatan Alat', '2026-11-27 13:54:48', '2026-11-27 13:54:48'),
(6, 'Promosi', '2026-11-27 13:54:48', '2026-11-27 13:54:48'),
(7, 'Lain-lain', '2026-11-27 13:54:48', '2026-11-27 13:54:48');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_10_14_133401_create_kas_masuks_table', 1),
(6, '2026_10_14_133504_create_kas_keluars_table', 1),
(7, '2026_10_14_133535_create_buku_besars_table', 1),
(8, '2026_11_26_000001_create_jenis_layanans_table', 2),
(9, '2026_11_26_000002_create_detail_kas_masuks_table', 2),
(10, '2026_11_26_000003_create_kategori_pengeluarans_table', 2),
(11, '2026_11_26_000004_add_kategori_pengeluaran_id_to_kas_keluars_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@example.com', NULL, '$2y$10$zHiSCGkK2b0zhNjD6oI8..lV.zzxr9LbQXrtso5QPUEJE5aebCbC2', NULL, '2026-11-19 02:06:49', '2026-11-19 02:06:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku_besars`
--
ALTER TABLE `buku_besars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_kas_masuks`
--
ALTER TABLE `detail_kas_masuks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_kas_masuks_kas_masuk_id_foreign` (`kas_masuk_id`),
  ADD KEY `detail_kas_masuks_jenis_layanan_id_foreign` (`jenis_layanan_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jenis_layanans`
--
ALTER TABLE `jenis_layanans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jenis_layanans_nama_layanan_unique` (`nama_layanan`);

--
-- Indexes for table `kas_keluars`
--
ALTER TABLE `kas_keluars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kas_keluars_user_id_foreign` (`user_id`),
  ADD KEY `kas_keluars_kategori_pengeluaran_id_foreign` (`kategori_pengeluaran_id`);

--
-- Indexes for table `kas_masuks`
--
ALTER TABLE `kas_masuks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kas_masuks_nomor_referensi_unique` (`nomor_referensi`),
  ADD KEY `kas_masuks_user_id_foreign` (`user_id`);

--
-- Indexes for table `kategori_pengeluarans`
--
ALTER TABLE `kategori_pengeluarans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategori_pengeluarans_nama_kategori_unique` (`nama_kategori`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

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
-- AUTO_INCREMENT for table `buku_besars`
--
ALTER TABLE `buku_besars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `detail_kas_masuks`
--
ALTER TABLE `detail_kas_masuks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jenis_layanans`
--
ALTER TABLE `jenis_layanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kas_keluars`
--
ALTER TABLE `kas_keluars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kas_masuks`
--
ALTER TABLE `kas_masuks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kategori_pengeluarans`
--
ALTER TABLE `kategori_pengeluarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_kas_masuks`
--
ALTER TABLE `detail_kas_masuks`
  ADD CONSTRAINT `detail_kas_masuks_jenis_layanan_id_foreign` FOREIGN KEY (`jenis_layanan_id`) REFERENCES `jenis_layanans` (`id`),
  ADD CONSTRAINT `detail_kas_masuks_kas_masuk_id_foreign` FOREIGN KEY (`kas_masuk_id`) REFERENCES `kas_masuks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kas_keluars`
--
ALTER TABLE `kas_keluars`
  ADD CONSTRAINT `kas_keluars_kategori_pengeluaran_id_foreign` FOREIGN KEY (`kategori_pengeluaran_id`) REFERENCES `kategori_pengeluarans` (`id`),
  ADD CONSTRAINT `kas_keluars_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kas_masuks`
--
ALTER TABLE `kas_masuks`
  ADD CONSTRAINT `kas_masuks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
