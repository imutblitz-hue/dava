-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Des 2026 pada 04.55
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sekolah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `aspirasis`
--

CREATE TABLE `aspirasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_siswa` varchar(255) NOT NULL,
  `nis` varchar(255) DEFAULT NULL,
  `lokasi` varchar(255) NOT NULL,
  `kategori_id` bigint(20) UNSIGNED DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'menunggu',
  `umpan_balik` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `aspirasis`
--

INSERT INTO `aspirasis` (`id`, `user_id`, `nama_siswa`, `nis`, `lokasi`, `kategori_id`, `judul`, `deskripsi`, `foto`, `status`, `umpan_balik`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Andi Pratama', '2024001', 'Ruang Kelas XII RPL 1', 1, 'Proyektor tidak menyala', NULL, NULL, 'selesai', 'Sudah diperbaiki teknisi pada 12 Jan 2026', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(2, NULL, 'Budi Santoso', '2024002', 'Ruang Kelas XII RPL 1', 2, 'Meja goyang', NULL, NULL, 'proses', 'Menunggu tukang', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(3, NULL, 'Citra Ayu', '2024003', 'Kantin Sekolah', 3, 'Tempat sampah penuh', NULL, NULL, 'menunggu', NULL, '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(4, NULL, 'Dewi Lestari', '2024004', 'Perpustakaan', 1, 'AC tidak dingin', NULL, NULL, 'proses', NULL, '2026-11-11 18:30:42', '2026-11-11 18:34:15'),
(5, NULL, 'Eko Putra', '2024005', 'Lab Komputer', 1, 'Mouse rusak', NULL, NULL, 'selesai', 'Sudah diganti', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(6, NULL, 'Fani Rahma', '2024006', 'Lapangan', 4, 'Ring basket miring', NULL, NULL, 'selesai', 'Sudah diperbaiki', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(7, NULL, 'Gilang R.', '2024007', 'Musala', 3, 'Karpet kotor', NULL, NULL, 'selesai', 'Sudah dicuci', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(8, NULL, 'Andi Pratama', '2024001', 'Toilet Lantai 2', 3, 'Kran air bocor', NULL, NULL, 'proses', 'Sedang dijadwalkan petugas kebersihan', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(9, NULL, 'Andi Pratama', '2024001', 'Ruang Kelas XII RPL 1', 2, 'Kursi patah', NULL, NULL, 'selesai', 'Susah diganti', '2026-11-11 18:30:42', '2026-11-11 18:33:36'),
(10, NULL, 'Andi Pratama', '2024001', 'Ruang Kelas XII RPL 1', 1, 'Kipas kelas mati', NULL, NULL, 'selesai', 'Kipas sudah diganti', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(11, NULL, 'Andi Pratama', '2024001', 'Ruang Kelas XII RPL 1', 1, 'Proyektor tidak menyala', NULL, NULL, 'selesai', 'Sudah diperbaiki teknisi pada 12 Jan 2026', '2026-11-11 18:39:25', '2026-11-11 18:39:25'),
(12, NULL, 'Budi Santoso', '2024002', 'Ruang Kelas XII RPL 1', 2, 'Meja goyang', NULL, NULL, 'proses', 'Menunggu tukang', '2026-11-11 18:39:25', '2026-11-11 18:39:25'),
(13, NULL, 'Citra Ayu', '2024003', 'Kantin Sekolah', 3, 'Tempat sampah penuh', NULL, NULL, 'menunggu', NULL, '2026-11-11 18:39:25', '2026-11-11 18:39:25'),
(14, NULL, 'Dewi Lestari', '2024004', 'Perpustakaan', 1, 'AC tidak dingin', NULL, NULL, 'menunggu', NULL, '2026-11-11 18:39:25', '2026-11-11 18:39:25'),
(15, NULL, 'Eko Putra', '2024005', 'Lab Komputer', 1, 'Mouse rusak', NULL, NULL, 'selesai', 'Sudah diganti', '2026-11-11 18:39:25', '2026-11-11 18:39:25'),
(16, NULL, 'Fani Rahma', '2024006', 'Lapangan', 4, 'Ring basket miring', NULL, NULL, 'selesai', 'Sudah diperbaiki', '2026-11-11 18:39:25', '2026-11-11 18:39:25'),
(17, NULL, 'Gilang R.', '2024007', 'Musala', 3, 'Karpet kotor', NULL, NULL, 'selesai', 'Sudah dicuci', '2026-11-11 18:39:25', '2026-11-11 18:39:25'),
(18, NULL, 'Andi Pratama', '2024001', 'Toilet Lantai 2', 3, 'Kran air bocor', NULL, NULL, 'proses', 'Sedang dijadwalkan petugas kebersihan', '2026-11-11 18:39:25', '2026-11-11 18:39:25'),
(19, NULL, 'Andi Pratama', '2024001', 'Ruang Kelas XII RPL 1', 2, 'Kursi patah', NULL, NULL, 'menunggu', NULL, '2026-11-11 18:39:25', '2026-11-11 18:39:25'),
(20, NULL, 'Andi Pratama', '2024001', 'Ruang Kelas XII RPL 1', 1, 'Kipas kelas mati', NULL, NULL, 'selesai', 'Kipas sudah diganti', '2026-11-11 18:39:25', '2026-11-11 18:39:25'),
(21, NULL, 'Dava', '14320', 'Ruang Kelas 7', 1, 'Proyektornya geter', 'ya begitu', NULL, 'menunggu', NULL, '2026-11-11 18:40:28', '2026-11-11 18:40:28'),
(22, 2, 'Siswa Contoh', NULL, 'Ruang Kelas XII RPL 1', 1, 'Proyektor tidak menyala', NULL, NULL, 'selesai', 'Sudah diperbaiki teknisi pada 12 Jan 2026', '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(23, 2, 'Siswa Contoh', NULL, 'Toilet Lantai 2', 3, 'Kran air bocor', NULL, NULL, 'proses', 'Sedang dijadwalkan petugas kebersihan', '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(24, 2, 'Siswa Contoh', NULL, 'Ruang Kelas XII RPL 1', 2, 'Kursi patah', NULL, NULL, 'menunggu', NULL, '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(25, 2, 'Siswa Contoh', NULL, 'Ruang Kelas XII RPL 1', 1, 'Kipas kelas mati', NULL, NULL, 'selesai', 'Kipas sudah diganti', '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(26, 3, 'Alvaro', NULL, 'Ruang Kelas XII RPL 1', 1, 'Proyektor tidak menyala', NULL, NULL, 'selesai', 'Sudah diperbaiki teknisi pada 12 Jan 2026', '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(27, 3, 'Alvaro', NULL, 'Toilet Lantai 2', 3, 'Kran air bocor', NULL, NULL, 'proses', 'Sedang dijadwalkan petugas kebersihan', '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(28, 3, 'Alvaro', NULL, 'Ruang Kelas XII RPL 1', 2, 'Kursi patah', NULL, NULL, 'menunggu', NULL, '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(29, 3, 'Alvaro', NULL, 'Ruang Kelas XII RPL 1', 1, 'Kipas kelas mati', NULL, NULL, 'selesai', 'Kipas sudah diganti', '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(30, 4, 'Dava Bagas', NULL, 'Ruang Kelas XII RPL 1', 1, 'Proyektor tidak menyala', NULL, NULL, 'selesai', 'Sudah diperbaiki teknisi pada 12 Jan 2026', '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(31, 4, 'Dava Bagas', NULL, 'Toilet Lantai 2', 3, 'Kran air bocor', NULL, NULL, 'proses', 'Sedang dijadwalkan petugas kebersihan', '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(32, 4, 'Dava Bagas', NULL, 'Ruang Kelas XII RPL 1', 2, 'Kursi patah', NULL, NULL, 'menunggu', NULL, '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(33, 4, 'Dava Bagas', NULL, 'Ruang Kelas XII RPL 1', 1, 'Kipas kelas mati', NULL, NULL, 'selesai', 'Kipas sudah diganti', '2026-11-11 18:58:27', '2026-11-11 18:58:27'),
(34, 4, 'Dava Bagas', NULL, 'Ruang Kelas 5', 7, 'Dikamar mandi ada puntung rokok', 'dikamar mandi selatan ruang kelas 5', NULL, 'proses', 'Segera dicek', '2026-11-11 19:06:25', '2026-11-11 19:07:14'),
(35, 4, 'Dava Bagas', NULL, 'Ruang Kelas 7', 1, 'Proyektornya geter', 'dadfa', NULL, 'selesai', 'sudaah diperbaiki', '2026-11-11 19:07:58', '2026-11-11 19:08:21'),
(36, 4, 'Dava Bagas', NULL, 'Parkiran', 7, 'Kehilangan uang, rokok, korek didasbord', 'Matanya mlotrok', NULL, 'proses', 'yang kecurian malah ditantang gembyeng sama yang mencuri', '2026-11-11 19:09:52', '2026-11-11 19:11:17'),
(37, 4, 'Dava Bagas', NULL, 'kelas 0', 3, 'koprasi', 'dipojokan sampah menumpuk', NULL, 'proses', 'petugas sedang ditugaskan', '2026-11-11 21:19:16', '2026-11-11 21:20:30'),
(38, 2, 'Siswa Contoh', NULL, 'lab 2', 7, 'orang ga jelas', 'adda orang gila', 'aspirasi/ycjSkjdLQABgt1tpOObuZ6iAsWFruHRicibNpmFN.jpg', 'selesai', 'sudah diusir ya', '2026-11-12 18:10:43', '2026-11-12 18:28:28'),
(39, 3, 'Alvaro', NULL, 'lab 2', 7, 'tangan panjang', 'ada orang mainan lampu', 'aspirasi/XwWqDlSqjw0W9Ux9bHcpQ6Rtxmpf1LkeZG6SwU6V.jpg', 'selesai', 'sudah beres ya', '2026-11-12 18:13:48', '2026-11-12 18:29:11'),
(40, 4, 'Dava Bagas', NULL, 'Ruang Kelas 7', 1, 'Proyektornya geter', 'rusakk', 'aspirasi/deFhpG1Pe3RYQdGz5pl1cZ6x4mwXoxTPa5hm5M8G.jpg', 'proses', 'petugas sedang cek proyektornya', '2026-11-12 19:29:15', '2026-11-12 19:29:55'),
(41, NULL, 'Asisten Dava', '14320', 'Ruang Kelas 7', 3, 'koprasi', 'dipojok koprasi sampah menumpuk', NULL, 'menunggu', NULL, '2026-11-12 19:31:55', '2026-11-12 19:31:55'),
(42, 4, 'Dava Bagas', NULL, 'Ruang Kelas 7', 2, 'jajcnaaaxsa', 'hkjj', 'aspirasi/tHzQV6k9kQBVlWj6IXs2nO50cDEfhegs1xRQLuuq.png', 'menunggu', NULL, '2026-11-15 20:58:14', '2026-11-15 20:58:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'Elektronik', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(2, 'Furniture', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(3, 'Kebersihan', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(4, 'Bangunan', '2026-11-11 18:30:42', '2026-11-11 18:30:42'),
(6, 'Saran', '2026-11-11 18:31:57', '2026-11-11 18:31:57'),
(7, 'Lainnya', '2026-11-11 18:39:25', '2026-11-11 18:39:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_12_011926_create_kategoris_table', 2),
(5, '2026_11_12_012018_create_aspirasis_table', 2),
(6, '2026_11_12_015340_add_user_id_to_aspirasis_table', 3),
(7, '2026_11_13_010248_add_foto_to_aspirasis_table', 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('NkMnORshYw1dG1Vb4qzLz71d0UXtg4JlszdMywDP', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiV0V1eVg0R2xiR2VkdXNhNGM2MEJhcmd2OFU2YWV1Q0p0anBmN25xeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9zdGF0dXMiO3M6NToicm91dGUiO3M6MTI6ImFkbWluLnN0YXR1cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjdmNGVkYjgwMjc1MWU5MzkyNjg3YTM0MmYyYWY0MjYzNDcxZTIwZjdlMjBhOWNiMTNjNTFjYjVkMThjZGVlNTEiO30=', 1794801516),
('Q2FpDMFgHkxa8ro9o7mNOmr4TgRScW8Xa8JS5Rer', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoib05wUjNlbkFBSVozZUlrS3l2Q0RhZktVTnBxZ0lHT25HUDRFUXA0diI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXN3YS9zdGF0dXMiO3M6NToicm91dGUiO3M6MTI6InNpc3dhLnN0YXR1cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImQyZDQyODk3ZjY0OTM0ZWE5YWFjNjI3NzMzOWRhODMxZWRkY2Y4ZjhhZGIzY2FiNWIwZWVhNjUyYjJmMWJkYmQiO30=', 1794801495);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','siswa') NOT NULL DEFAULT 'siswa',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@example.com', NULL, '$2y$12$KGxajjuovPBEaH6.ykj4VOj6QyQgyLJjcgWMEhPtvC1y0rxS23CWC', 'admin', 'QPJxkSQPvhJQjjhJnTSiuK5tP1H4SyUyB9eFTEPjK6G74hHBpcsTpgvF6u5e', '2026-11-09 22:06:15', '2026-11-09 22:06:15'),
(2, 'Siswa Contoh', 'siswa@example.com', NULL, '$2y$12$j2O/Dsp6msgoXLecxY9heeXIOwHvm/mds/S3jPeEOmunaV/gKLYl6', 'siswa', NULL, '2026-11-09 22:06:15', '2026-11-09 22:06:15'),
(3, 'Alvaro', 'varoaw@gmail.com', NULL, '$2y$12$.MNRw/2xWLVyHAfXaSIcgOjT8vdZh0iwaC.exUAOciiqzPy7yCDRq', 'siswa', NULL, '2026-11-11 18:10:47', '2026-11-11 18:10:47'),
(4, 'Dava Bagas', 'daff@gmail.com', NULL, '$2y$12$3SrgkPi79L/eDJNuXoZNLOm7gY3VsB.PAsCpMQUctpG4/SRD3oY72', 'siswa', 'kg6GLzvuHokNwwzspY7rWMrCOkxumcbaou6ZVjReyxItIyDOXU7wDcTJm6ht', '2026-11-11 18:13:08', '2026-11-11 18:13:08');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `aspirasis`
--
ALTER TABLE `aspirasis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aspirasis_kategori_id_foreign` (`kategori_id`),
  ADD KEY `aspirasis_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategoris`
--
ALTER TABLE `kategoris`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategoris_nama_unique` (`nama`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `aspirasis`
--
ALTER TABLE `aspirasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `aspirasis`
--
ALTER TABLE `aspirasis`
  ADD CONSTRAINT `aspirasis_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `aspirasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
