-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 06, 2026 at 03:46 AM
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
-- Database: `db_laundry`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` int(11) UNSIGNED NOT NULL,
  `pesanan_id` int(11) UNSIGNED NOT NULL,
  `layanan_id` int(11) UNSIGNED DEFAULT NULL,
  `qty` decimal(10,2) NOT NULL,
  `subtotal_tagihan` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tarif` decimal(10,2) NOT NULL,
  `satuan_hitung` varchar(20) NOT NULL,
  `durasi_jam` int(11) NOT NULL COMMENT 'Estimasi waktu dalam jam',
  `status_layanan` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id`, `nama_paket`, `keterangan`, `tarif`, `satuan_hitung`, `durasi_jam`, `status_layanan`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Paket Wangi Standar (Cuci + Lipat)', 'Cuci bersih, dikeringkan, dan dilipat rapi dengan pewangi standar.', 6000.00, 'kg', 48, 'aktif', '2026-07-06 01:24:24', '2026-07-06 01:24:24', NULL),
(2, 'Paket Kilat 24 Jam (Cuci + Setrika)', 'Cuci bersih, disetrika rapi, dan dikemas khusus. Selesai dalam 24 jam.', 10000.00, 'kg', 24, 'aktif', '2026-07-06 01:24:24', '2026-07-06 01:24:24', NULL),
(3, 'Paket Super Express (6 Jam)', 'Layanan prioritas super cepat. Selesai dalam waktu maksimal 6 jam.', 15000.00, 'kg', 6, 'aktif', '2026-07-06 01:24:24', '2026-07-06 01:24:24', NULL),
(4, 'Setrika Harum (Tanpa Cuci)', 'Hanya disetrika rapi menggunakan pelicin dan pewangi pakaian premium.', 4500.00, 'kg', 24, 'aktif', '2026-07-06 01:24:24', '2026-07-06 01:24:24', NULL),
(5, 'Cuci Bed Cover Jumbo', 'Cuci bersih bed cover ukuran king/jumbo dengan deterjen anti-bakteri.', 25000.00, 'pcs', 48, 'aktif', '2026-07-06 01:24:24', '2026-07-06 01:24:24', NULL),
(6, 'Cuci Sepatu Premium', 'Pembersihan sepatu secara mendalam menggunakan bahan pembersih khusus sepatu.', 30000.00, 'pasang', 72, 'aktif', '2026-07-06 01:24:24', '2026-07-06 01:24:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama_member` varchar(100) NOT NULL,
  `no_handphone` varchar(20) NOT NULL,
  `alamat_lengkap` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`id`, `nama_member`, `no_handphone`, `alamat_lengkap`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Budi Santoso', '081234567890', 'Jl. Anggrek No. 12, Jakarta Barat', '2026-07-06 01:24:24', '2026-07-06 01:24:24', NULL),
(2, 'Siti Aminah', '081987654321', 'Jl. Melati No. 45, Jakarta Selatan', '2026-07-06 01:24:24', '2026-07-06 01:24:24', NULL),
(3, 'Ahmad Hidayat', '085611223344', 'Jl. Kemuning No. 8, Jakarta Timur', '2026-07-06 01:24:24', '2026-07-06 01:24:24', NULL),
(4, 'Dewi Lestari', '087855667788', 'Jl. Kamboja No. 19, Jakarta Utara', '2026-07-06 01:24:24', '2026-07-06 01:24:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-06-22-021305', 'App\\Database\\Migrations\\CreateLayanan', 'default', 'App', 1783301064, 1),
(2, '2026-06-22-023200', 'App\\Database\\Migrations\\CreateUsers', 'default', 'App', 1783301064, 1),
(3, '2026-06-22-023201', 'App\\Database\\Migrations\\CreateMember', 'default', 'App', 1783301064, 1),
(4, '2026-06-22-023202', 'App\\Database\\Migrations\\CreatePesanan', 'default', 'App', 1783301064, 1),
(5, '2026-06-22-023203', 'App\\Database\\Migrations\\CreateDetailPesanan', 'default', 'App', 1783301064, 1),
(6, '2026-06-22-023204', 'App\\Database\\Migrations\\CreatePengaturan', 'default', 'App', 1783301064, 1),
(7, '2026-07-06-012800', 'App\\Database\\Migrations\\AddSoftDeleteToLayananAndMember', 'default', 'App', 1783301311, 2);

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) UNSIGNED NOT NULL,
  `key` varchar(50) NOT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `key`, `value`) VALUES
(1, 'nama_toko', 'AromaFresh Laundry'),
(2, 'alamat_toko', 'Jl. Pahlawan No. 88, Jakarta Selatan 12345'),
(3, 'telepon_toko', '021-12345678'),
(4, 'email_toko', 'info@aromafresh.com'),
(5, 'jam_buka', '07:00 - 21:00'),
(6, 'deskripsi', 'Layanan laundry profesional dengan kualitas terbaik dan aroma keharuman tahan lama.');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) UNSIGNED NOT NULL,
  `nomor_invoice` varchar(50) NOT NULL,
  `member_id` int(11) UNSIGNED DEFAULT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `tgl_terima` date NOT NULL,
  `tgl_selesai` date DEFAULT NULL,
  `total_tagihan` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status_laundry` enum('antrian','proses','selesai','diambil') NOT NULL DEFAULT 'antrian',
  `catatan_khusus` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir') NOT NULL DEFAULT 'kasir',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Ahmad Nadim', 'admin@aromafresh.com', '$2y$10$87aORI9iRoeVOeXxu7L3NOEJk0Oh0ZCTF2sOFGcIZPxb0PnXTjgmq', 'admin', '2026-07-06 01:24:24', '2026-07-06 01:24:24'),
(2, 'Raqid Muhammad', 'kasir@aromafresh.com', '$2y$10$BKDDlF7FCWJz.D0ZsIDR5ug.V.sqAl2Ah/gMw7fc39eeApMiRPq6u', 'kasir', '2026-07-06 01:24:24', '2026-07-06 01:24:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_pesanan_pesanan_id_foreign` (`pesanan_id`),
  ADD KEY `detail_pesanan_layanan_id_foreign` (`layanan_id`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_invoice` (`nomor_invoice`),
  ADD KEY `pesanan_member_id_foreign` (`member_id`),
  ADD KEY `pesanan_user_id_foreign` (`user_id`);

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
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_layanan_id_foreign` FOREIGN KEY (`layanan_id`) REFERENCES `layanan` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  ADD CONSTRAINT `detail_pesanan_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  ADD CONSTRAINT `pesanan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
