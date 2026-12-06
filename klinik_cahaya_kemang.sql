-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 06, 2026 at 10:52 AM
-- Server version: 8.0.43
-- PHP Version: 8.3.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `klinik_cahaya_kemang`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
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
-- Table structure for table `kegiatans`
--

CREATE TABLE `kegiatans` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kegiatans`
--

INSERT INTO `kegiatans` (`id`, `judul`, `slug`, `tanggal`, `kategori`, `deskripsi`, `lokasi`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Pemeriksaan Gula Darah Rutin', 'pemeriksaan-gula-darah-rutin', '2026-10-15', 'Pemeriksaan', 'Layanan pemeriksaan gula darah bagi masyarakat umum dan peserta BPJS sebagai bagian dari deteksi dini diabetes. Pemeriksaan dilakukan oleh tenaga kesehatan Klinik Cahaya Kemang dan dilanjutkan dengan konsultasi hasil pemeriksaan.', 'Klinik Cahaya Kemang', 'images/kegiatan/kegiatan-1.jpg', '2026-12-06 02:56:58', '2026-12-06 02:56:58'),
(2, 'Sosialisasi Deteksi Dini Kanker Serviks (IVA Test)', 'sosialisasi-deteksi-dini-kanker-serviks-iva-test', '2026-10-08', 'Edukasi', 'Kegiatan edukasi dan sosialisasi pentingnya deteksi dini kanker serviks melalui pemeriksaan IVA bagi wanita. Kegiatan ini bertujuan meningkatkan kesadaran masyarakat tentang pentingnya pencegahan dan deteksi sejak dini.', 'Klinik Cahaya Kemang', 'images/kegiatan/kegiatan-2.jpg', '2026-12-06 02:56:58', '2026-12-06 02:56:58'),
(3, 'Donor Darah Bersama PMI', 'donor-darah-bersama-pmi', '2026-09-27', 'Sosial', 'Kegiatan donor darah bekerja sama dengan Palang Merah Indonesia untuk membantu memenuhi kebutuhan darah di Kabupaten Bogor. Masyarakat dapat berpartisipasi secara sukarela dengan didampingi tenaga kesehatan.', 'Klinik Cahaya Kemang', 'images/kegiatan/kegiatan-3.jpg', '2026-12-06 02:56:58', '2026-12-06 02:56:58'),
(4, 'Webinar Kesehatan Masyarakat', 'webinar-kesehatan-masyarakat', '2026-09-20', 'Edukasi', 'Webinar kesehatan bertema gaya hidup sehat untuk masyarakat umum. Materi membahas pola makan, aktivitas fisik, dan kebiasaan sehat yang dapat diterapkan sehari-hari bersama keluarga.', 'Daring (Online)', 'images/kegiatan/kegiatan-4.jpg', '2026-12-06 02:56:58', '2026-12-06 02:56:58'),
(5, 'Pemeriksaan Gigi Anak', 'pemeriksaan-gigi-anak', '2026-09-13', 'Pemeriksaan', 'Pemeriksaan kesehatan gigi bagi anak-anak sebagai upaya pencegahan kerusakan gigi sejak dini. Orang tua dapat berkonsultasi mengenai perawatan gigi anak kepada dokter gigi klinik.', 'Klinik Cahaya Kemang', 'images/kegiatan/kegiatan-5.jpg', '2026-12-06 02:56:58', '2026-12-06 02:56:58'),
(6, 'Senam Jantung Sehat', 'senam-jantung-sehat', '2026-09-06', 'Olahraga', 'Kegiatan senam bersama untuk menjaga kebugaran jantung dan kebugaran tubuh masyarakat. Kegiatan terbuka untuk umum dan dipandu oleh instruktur kebugaran.', 'Halaman Klinik Cahaya Kemang', 'images/kegiatan/kegiatan-6.jpg', '2026-12-06 02:56:58', '2026-12-06 02:56:58'),
(7, 'Kegiatan Prolanis (Program Pengelolaan Penyakit Kronis)', 'kegiatan-prolanis-program-pengelolaan-penyakit-kronis', '2026-08-30', 'Program BPJS', 'Kegiatan rutin Program Pengelolaan Penyakit Kronis (Prolanis) bagi peserta BPJS Kesehatan, meliputi pemeriksaan kesehatan berkala dan edukasi pengelolaan penyakit kronis.', 'Klinik Cahaya Kemang', 'images/kegiatan/kegiatan-7.jpg', '2026-12-06 02:56:58', '2026-12-06 02:56:58'),
(8, 'Edukasi Hidup Sehat di Masyarakat', 'edukasi-hidup-sehat-di-masyarakat', '2026-08-23', 'Edukasi', 'Penyuluhan dan edukasi kesehatan bagi warga sekitar klinik tentang pola hidup sehat, kebersihan lingkungan, dan pentingnya pemeriksaan kesehatan secara berkala.', 'Wilayah Kemang, Kabupaten Bogor', 'images/kegiatan/kegiatan-8.jpg', '2026-12-06 02:56:58', '2026-12-06 02:56:58'),
(9, 'Rekredensialing BPJS Kesehatan', 'rekredensialing-bpjs-kesehatan', '2026-08-16', 'Program BPJS', 'Klinik Cahaya Kemang melaksanakan rekredensialing sebagai fasilitas kesehatan tingkat pertama mitra BPJS Kesehatan. Rekredensialing merupakan evaluasi ulang secara berkala terhadap kerja sama yang telah berjalan, mencakup penilaian kesesuaian persyaratan administrasi, kelayakan sarana dan prasarana, ketersediaan serta kompetensi sumber daya manusia, dan mutu serta kesiapan pelayanan kesehatan sesuai ketentuan yang berlaku. Kegiatan ini menjadi bagian dari komitmen klinik dalam menjaga kualitas pelayanan bagi peserta JKN dan masyarakat umum.', 'Klinik Cahaya Kemang', 'images/kegiatan/kegiatan-9 (2).jpg', '2026-12-06 02:56:58', '2026-12-06 02:56:58'),
(10, 'Sosialisasi Program Kesehatan Ibu dan Anak', 'sosialisasi-program-kesehatan-ibu-dan-anak', '2026-08-09', 'Edukasi', 'Sosialisasi program kesehatan ibu dan anak bagi ibu-ibu di wilayah Kemang, mencakup pentingnya pemeriksaan kehamalan, imunisasi, dan tumbuh kembang anak.', 'Klinik Cahaya Kemang', 'images/kegiatan/kegiatan-10.jpg', '2026-12-06 02:56:59', '2026-12-06 02:56:59'),
(11, 'Kegiatan HUT Klinik Cahaya Kemang', 'kegiatan-hut-klinik-cahaya-kemang', '2026-07-26', 'Peringatan', 'Peringatan Hari Ulang Tahun Klinik Cahaya Kemang bersama masyarakat dan mitra klinik. Kegiatan diisi dengan pemeriksaan kesehatan, donor darah, dan kegiatan sosial lainnya.', 'Klinik Cahaya Kemang', 'images/kegiatan/kegiatan-11.jpg', '2026-12-06 02:56:59', '2026-12-06 02:56:59'),
(12, 'Akreditasi Klinik Cahaya Kemang dengan Hasil Paripurna', 'akreditasi-klinik-cahaya-kemang-dengan-hasil-paripurna', '2023-10-31', 'Akreditasi', 'Klinik Cahaya Kemang melaksanakan survei akreditasi sebagai bagian dari upaya menjaga dan meningkatkan mutu pelayanan kesehatan, keselamatan pasien, pemenuhan standar pelayanan, serta tata kelola klinik. Survei dilaksanakan oleh Lembaga Penyelenggara Akreditasi LAFKI dengan metode kombinasi daring dan tatap muka, sejalan dengan amanah Peraturan Menteri Kesehatan RI Nomor 34 Tahun 2022 tentang Akreditasi Pusat Kesehatan Masyarakat, Klinik, Laboratorium Kesehatan, Unit Transfusi Darah, Tempat Praktik Mandiri Dokter, dan Tempat Praktik Mandiri Dokter Gigi. Sesi tatap muka survei berlangsung pada 31 Oktober 2023. Berdasarkan sumber publik yang dapat diverifikasi, Klinik Cahaya Kemang memperoleh status akreditasi Paripurna pada tahun 2023.', 'Klinik Cahaya Kemang', 'images/kegiatan/kegiatan-12.jpg', '2026-12-06 02:56:59', '2026-12-06 02:56:59');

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
(4, '2026_10_08_200717_create_kegiatans_table', 1),
(5, '2026_11_16_115317_tambah_kolom_users', 1),
(6, '2026_12_06_094510_create_personal_access_tokens_table', 1);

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
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(3, 'App\\Models\\User', 2, 'auth_token', '1fc3f473e6e98621356f663a378bb985f5cab8cbe7a82a1dce559ef58c60d039', '[\"*\"]', NULL, NULL, '2026-12-06 03:04:07', '2026-12-06 03:04:07'),
(8, 'App\\Models\\User', 1, 'web_admin_token', '0dfb688779b080aac6e0977ed84d3005f69ad086438e678051d516c0588442c0', '[\"*\"]', '2026-12-06 03:47:18', NULL, '2026-12-06 03:47:01', '2026-12-06 03:47:18');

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
('4XDmDJmR9tEYX0wB8V6cLrrXjLBqnIHVlXbZICgQ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0', 'eyJfdG9rZW4iOiJUQjhhaVdjN3g1NlBLWlhwWEZWaXVmbUZscXkwZnlDTDRua05KWTJNIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwva2VnaWF0YW5cL3BkZiIsInJvdXRlIjoiYWRtaW4ua2VnaWF0YW4ucGRmIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXJsIjpbXSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiNDJmYzljZGY0ZjE1YzkxMjA1MDgwNWMxODcwNTYxY2NhNTA4NjAwNzQ1Y2ZjMDgyMDgwY2ExNDhiN2ViYzhmYiIsImFwaV90b2tlbiI6Ijh8SWdFTzZ5MGY4TUc5OUxnR1N2NFMzMjVDOWZLYzdIeWlLWlNiMW1ZUTM2OTA1MmMwIn0=', 1796554049),
('fGWRV4SfEJyI79r5nskaRQpdaIa2tqsvhLjrOzLm', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0', 'eyJfdG9rZW4iOiJkR0pvaEFMMFRmNEpXRDNIa3FGVjlBTEZqWUVXbjlCZkxEOXJzdjJRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rZWdpYXRhbiIsInJvdXRlIjoia2VnaWF0YW4uaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiJmNGJkNWY1YTE0MmFmNTg5NWY4MmJmMmI3ODkyYTQyYTdhZGEyZjI0NjIzYzhhNGYyMDQ2ZjI3OTRiNThiOGY1In0=', 1796551109);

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
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `phone`, `address`, `role`) VALUES
(1, 'juliana', 'juliana@example.com', '2026-12-06 02:56:58', '$2y$12$hi40CdtS.k5vlr6KC4wHqO.XwyQ5yb./hpgGPZF2dwmwOwsAVWate', 'j3BnuNDth48Rdns6Qg2KgiPtgRrefd9pNH6Tync3k4kiEhS19f2Qsn8Urywk', '2026-12-06 02:56:58', '2026-12-06 03:07:44', '1111', 'bogor', 'admin');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `kegiatans`
--
ALTER TABLE `kegiatans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kegiatans_slug_unique` (`slug`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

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
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kegiatans`
--
ALTER TABLE `kegiatans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
