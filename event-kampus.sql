-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 31, 2026 at 04:44 AM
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
-- Database: `event-kampus`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_event` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `poster` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `tanggal` date NOT NULL,
  `tempat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kuota` int NOT NULL,
  `peserta_terdaftar` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `nama_event`, `poster`, `deskripsi`, `tanggal`, `tempat`, `kuota`, `peserta_terdaftar`, `created_at`, `updated_at`) VALUES
(1, 'Seminar Teknologi Digital', 'seminar-teknologi.jpg', 'Seminar mengenai perkembangan teknologi digital dan inovasi masa depan.', '2026-12-15', 'Auditorium Kampus', 200, 85, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(2, 'Workshop Web Development', 'workshop-web.jpg', 'Pelatihan pembuatan website menggunakan HTML, CSS, dan JavaScript.', '2026-12-18', 'Lab Komputer 1', 50, 35, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(3, 'Seminar Kewirausahaan', 'seminar-wirausaha.jpg', 'Membangun jiwa kewirausahaan dan mengembangkan bisnis di era digital.', '2026-12-20', 'Aula Utama', 150, 90, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(4, 'Lomba Desain Poster', 'lomba-poster.jpg', 'Kompetisi desain poster kreatif untuk mahasiswa.', '2026-12-22', 'Gedung Serbaguna', 100, 45, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(5, 'Pelatihan Public Speaking', 'public-speaking.jpg', 'Pelatihan meningkatkan kemampuan komunikasi dan berbicara di depan umum.', '2026-12-25', 'Ruang Seminar A', 75, 40, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(6, 'Seminar Artificial Intelligence', 'seminar-ai.jpg', 'Mengenal perkembangan kecerdasan buatan dan penerapannya.', '2026-12-27', 'Auditorium Kampus', 200, 120, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(7, 'Workshop UI UX Design', 'workshop-uiux.jpg', 'Belajar merancang tampilan dan pengalaman pengguna aplikasi.', '2026-12-29', 'Lab Komputer 2', 60, 25, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(8, 'Festival Musik Kampus', 'festival-musik.jpg', 'Acara hiburan musik yang menampilkan kreativitas mahasiswa.', '2027-01-05', 'Lapangan Kampus', 500, 250, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(9, 'Seminar Pendidikan', 'seminar-pendidikan.jpg', 'Diskusi mengenai inovasi dan perkembangan dunia pendidikan.', '2027-01-08', 'Aula Fakultas', 150, 70, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(10, 'Lomba Coding Nasional', 'lomba-coding.jpg', 'Kompetisi pemrograman untuk mengasah kemampuan problem solving.', '2027-01-10', 'Lab Komputer 1', 100, 65, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(11, 'Workshop Digital Marketing', 'digital-marketing.jpg', 'Pelatihan strategi pemasaran digital melalui media sosial.', '2027-01-12', 'Ruang Seminar B', 80, 55, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(12, 'Bakti Sosial Mahasiswa', 'bakti-sosial.jpg', 'Kegiatan sosial untuk membantu masyarakat sekitar.', '2027-01-15', 'Panti Asuhan Harapan', 100, 60, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(13, 'Seminar Keamanan Siber', 'cyber-security.jpg', 'Edukasi mengenai keamanan data dan perlindungan sistem digital.', '2027-01-18', 'Auditorium Kampus', 120, 75, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(14, 'Pameran Karya Mahasiswa', 'pameran-karya.jpg', 'Pameran hasil kreativitas dan inovasi mahasiswa dari berbagai jurusan.', '2027-01-20', 'Gedung Serbaguna', 300, 180, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(15, 'Workshop Fotografi', 'workshop-fotografi.jpg', 'Pelatihan teknik fotografi dasar hingga lanjutan.', '2027-01-25', 'Studio Multimedia', 50, 30, '2026-12-08 05:03:35', '2026-12-08 05:03:35'),
(16, 'Bazar Kewirausahaan Muda', 'XdqFxoq4VKlP38dFqQSvH5b8lLSFe6o13gwdRtEh.jpg', 'Kegiatan bazar untuk memperkenalkan dan memasarkan produk hasil kreativitas serta usaha anak muda.', '2027-01-23', 'Halaman Kampus', 150, 0, '2026-12-14 22:15:36', '2026-12-29 06:33:02'),
(17, 'Workshop UI/UX Design', 'PG9e7ixAVr9My4d19gxPPhxi1iLo3Z7Dffi9PVAh.jpg', 'Pelatihan dasar desain tampilan aplikasi', '2027-01-16', 'Lab Komputer 1', 40, 0, '2026-12-14 22:24:17', '2026-12-29 06:28:36'),
(18, 'Lomba Fotografi Kampus', '1R16iHGJe91YZLCcd7EYUC7nPlxAWuMzuRSq9w25.jpg', 'Lomba foto bertema kehidupan kampus', '2027-01-09', 'Taman Kampus', 18, 0, '2026-12-21 01:47:47', '2026-12-29 06:28:52');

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
(5, '2026_12_01_041420_create_events_table', 2);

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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
