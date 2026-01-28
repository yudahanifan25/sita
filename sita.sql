-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 18 Jan 2026 pada 23.22
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sita`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bimbingan`
--

CREATE TABLE `bimbingan` (
  `id` int NOT NULL,
  `mahasiswa_id` int NOT NULL,
  `dosen_id` int DEFAULT NULL,
  `catatan_mahasiswa` text NOT NULL,
  `catatan_dosen` text,
  `status` enum('diajukan','revisi','disetujui') DEFAULT 'diajukan',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `pkpa_tahap_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `bimbingan`
--

INSERT INTO `bimbingan` (`id`, `mahasiswa_id`, `dosen_id`, `catatan_mahasiswa`, `catatan_dosen`, `status`, `created_at`, `pkpa_tahap_id`) VALUES
(1, 2, NULL, 'tes 123', NULL, 'diajukan', '2026-01-16 13:42:20', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `bimbingan_chat`
--

CREATE TABLE `bimbingan_chat` (
  `id` int NOT NULL,
  `bimbingan_sesi_id` int NOT NULL,
  `pengirim_role` enum('mahasiswa','dosen') NOT NULL,
  `pesan` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `file_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `bimbingan_chat`
--

INSERT INTO `bimbingan_chat` (`id`, `bimbingan_sesi_id`, `pengirim_role`, `pesan`, `created_at`, `file_path`) VALUES
(1, 1, 'mahasiswa', 'pak ini Bab 1 Saya', '2026-01-16 15:05:42', NULL),
(2, 1, 'dosen', 'Oke Lanjut Bab 2 ', '2026-01-16 15:18:29', NULL),
(3, 2, 'mahasiswa', 'Ini Bab II', '2026-01-16 20:20:25', NULL),
(4, 2, 'dosen', 'oke siap', '2026-01-17 00:06:54', NULL),
(5, 2, 'dosen', 'oke lanjut Bab III', '2026-01-17 01:10:16', NULL),
(6, 3, 'dosen', 'file nya sudah ada ?', '2026-01-18 01:44:02', 'uploads/bimbingan/1768675442_barcode_24041125001.png'),
(7, 3, 'dosen', 'ttess', '2026-01-18 02:49:38', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `bimbingan_files`
--

CREATE TABLE `bimbingan_files` (
  `id` int NOT NULL,
  `pkpa_tahap_id` int NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `path_file` varchar(500) NOT NULL,
  `uploaded_by` enum('dosen','mahasiswa') DEFAULT 'dosen',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `bimbingan_files`
--

INSERT INTO `bimbingan_files` (`id`, `pkpa_tahap_id`, `nama_file`, `path_file`, `uploaded_by`, `created_at`) VALUES
(1, 2, 'Bimbingan Gmeet 18 Januari 2026', 'uploads/bimbingan/1768676646_bimbingan_QR_B.Inggris_A&C.png', 'dosen', '2026-01-17 19:04:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bimbingan_sesi`
--

CREATE TABLE `bimbingan_sesi` (
  `id` int NOT NULL,
  `pkpa_tahap_id` int DEFAULT NULL,
  `mahasiswa_id` int NOT NULL,
  `judul` varchar(100) NOT NULL,
  `urutan` int NOT NULL,
  `status` enum('diajukan','revisi','acc') DEFAULT 'diajukan',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `bimbingan_sesi`
--

INSERT INTO `bimbingan_sesi` (`id`, `pkpa_tahap_id`, `mahasiswa_id`, `judul`, `urutan`, `status`, `created_at`) VALUES
(1, 2, 2, 'Bab I', 1, 'acc', '2026-01-16 14:59:25'),
(2, 2, 2, 'Bab II', 2, 'acc', '2026-01-16 20:20:03'),
(3, 2, 2, 'Bab III', 3, 'diajukan', '2026-01-18 01:38:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `npm` varchar(20) DEFAULT NULL,
  `prodi_id` int NOT NULL,
  `jenis_kegiatan` enum('TA','PKPA') NOT NULL,
  `status` varchar(50) DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `user_id`, `npm`, `prodi_id`, `jenis_kegiatan`, `status`) VALUES
(1, 2, '24041125001', 1, 'TA', 'draft'),
(2, 3, '990001', 3, 'PKPA', 'draft');

-- --------------------------------------------------------

--
-- Struktur dari tabel `panitia`
--

CREATE TABLE `panitia` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `unit_panitia` enum('ta_s1','profesi','lab','perpus') NOT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `panitia`
--

INSERT INTO `panitia` (`id`, `user_id`, `unit_panitia`, `aktif`, `created_at`) VALUES
(1, 5, 'ta_s1', 1, '2026-01-16 10:24:40'),
(2, 6, 'profesi', 1, '2026-01-16 10:24:40'),
(3, 7, 'lab', 1, '2026-01-16 10:24:40'),
(4, 8, 'perpus', 1, '2026-01-16 10:24:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id` int NOT NULL,
  `mahasiswa_id` int NOT NULL,
  `jenis` enum('TA','PKL') NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `instansi` varchar(255) DEFAULT NULL,
  `keterangan` text,
  `status` enum('draft','diajukan','diterima','revisi') DEFAULT 'diajukan',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pengajuan`
--

INSERT INTO `pengajuan` (`id`, `mahasiswa_id`, `jenis`, `judul`, `instansi`, `keterangan`, `status`, `created_at`) VALUES
(1, 2, 'PKL', NULL, 'Rumah Sakit Guntur', NULL, 'diajukan', '2026-01-16 14:01:03'),
(2, 2, 'PKL', NULL, 'Intan Husada', NULL, 'diajukan', '2026-01-16 14:32:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkpa_files`
--

CREATE TABLE `pkpa_files` (
  `id` int NOT NULL,
  `pkpa_tahap_id` int NOT NULL,
  `mahasiswa_id` int NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `path_file` varchar(255) NOT NULL,
  `tipe_file` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `dibaca_dosen` tinyint(1) NOT NULL DEFAULT '0',
  `dibaca_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pkpa_files`
--

INSERT INTO `pkpa_files` (`id`, `pkpa_tahap_id`, `mahasiswa_id`, `nama_file`, `path_file`, `tipe_file`, `created_at`, `dibaca_dosen`, `dibaca_at`) VALUES
(1, 2, 2, 'pdf-p-classtruncatedtext-module-lineclamped-85ulhh-style-max-lines5surat-tugas-pengganti-cuti-tahunan-p_compress.pdf', '1768549418_pdf-p-classtruncatedtext-module-lineclamped-85ulhh-style-max-lines5surat-tugas-pengganti-cuti-tahunan-p_compress.pdf', 'pdf', '2026-01-16 14:43:38', 1, '2026-01-17 02:00:21'),
(2, 2, 2, 'pdf-p-classtruncatedtext-module-lineclamped-85ulhh-style-max-lines5surat-tugas-pengganti-cuti-tahunan-p_compress.pdf', '1768573918_pdf-p-classtruncatedtext-module-lineclamped-85ulhh-style-max-lines5surat-tugas-pengganti-cuti-tahunan-p_compress.pdf', 'pdf', '2026-01-16 21:31:58', 1, '2026-01-17 01:53:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkpa_pembimbing`
--

CREATE TABLE `pkpa_pembimbing` (
  `id` int NOT NULL,
  `pkpa_tahap_id` int NOT NULL,
  `dosen_id` int NOT NULL,
  `peran` enum('utama','pendamping') NOT NULL DEFAULT 'utama',
  `aktif` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pkpa_pembimbing`
--

INSERT INTO `pkpa_pembimbing` (`id`, `pkpa_tahap_id`, `dosen_id`, `peran`, `aktif`, `created_at`) VALUES
(1, 1, 4, 'utama', 0, '2026-01-16 22:44:13'),
(2, 2, 4, 'utama', 1, '2026-01-16 22:44:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkpa_tahap`
--

CREATE TABLE `pkpa_tahap` (
  `id` int NOT NULL,
  `mahasiswa_id` int NOT NULL,
  `dosen_pembimbing_id` int NOT NULL,
  `tempat_pkpa` varchar(255) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` enum('aktif','selesai') DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pkpa_tahap`
--

INSERT INTO `pkpa_tahap` (`id`, `mahasiswa_id`, `dosen_pembimbing_id`, `tempat_pkpa`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_at`) VALUES
(1, 2, 4, 'Rumah Sakit Guntur', '2026-01-16', '2026-01-31', 'selesai', '2026-01-16 14:08:11'),
(2, 2, 4, 'Intan Husada', '2026-02-01', '2026-02-28', 'aktif', '2026-01-16 14:33:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `program_studi`
--

CREATE TABLE `program_studi` (
  `id` int NOT NULL,
  `nama_prodi` varchar(100) NOT NULL,
  `jenjang` enum('S1','PROFESI') NOT NULL,
  `aktif` tinyint DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `program_studi`
--

INSERT INTO `program_studi` (`id`, `nama_prodi`, `jenjang`, `aktif`) VALUES
(1, 'S1 Farmasi', 'S1', 1),
(2, 'S1 Kimia', 'S1', 1),
(3, 'Profesi Apoteker', 'PROFESI', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` int NOT NULL,
  `nama_role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `nama_role`) VALUES
(1, 'mahasiswa'),
(2, 'dosen'),
(3, 'panitia'),
(4, 'akademik'),
(5, 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nidn` varchar(30) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role_id` int DEFAULT NULL,
  `aktif` tinyint DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `nidn`, `password`, `role_id`, `aktif`) VALUES
(1, 'Admin FMIPA', 'admin@fmipa.test', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 5, 1),
(2, 'Mahasiswa Test', 'mhs@fmipa.test', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 1, 1),
(3, 'Mahasiswa Profesi Test', 'profesi@fmipa.test', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 1, 1),
(4, 'Dosen Pembimbing PKPA', 'dosen@fmipa.test', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 2, 1),
(5, 'Panitia TA S1', 'panitia.ta@fmipa.test', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 3, 1),
(6, 'Panitia Profesi', 'panitia.profesi@fmipa.test', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 3, 1),
(7, 'Panitia Unit Lab', 'panitia.lab@fmipa.test', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 3, 1),
(8, 'Panitia Unit Perpus', 'panitia.perpus@fmipa.test', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 3, 1),
(9, 'Akademik FMIPA', 'akademik@fmipa.test', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 4, 1),
(10, 'Dosen Kedua PKPA', 'dosen2@fmipa.test', NULL, '5f4dcc3b5aa765d61d8327deb882cf99', 2, 1);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bimbingan`
--
ALTER TABLE `bimbingan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `bimbingan_chat`
--
ALTER TABLE `bimbingan_chat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `bimbingan_files`
--
ALTER TABLE `bimbingan_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pkpa_tahap_id` (`pkpa_tahap_id`);

--
-- Indeks untuk tabel `bimbingan_sesi`
--
ALTER TABLE `bimbingan_sesi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `npm` (`npm`);

--
-- Indeks untuk tabel `panitia`
--
ALTER TABLE `panitia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_panitia_user` (`user_id`);

--
-- Indeks untuk tabel `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pkpa_files`
--
ALTER TABLE `pkpa_files`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pkpa_pembimbing`
--
ALTER TABLE `pkpa_pembimbing`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unik_pembimbing` (`pkpa_tahap_id`,`dosen_id`),
  ADD KEY `fk_pkpa_pembimbing_dosen` (`dosen_id`);

--
-- Indeks untuk tabel `pkpa_tahap`
--
ALTER TABLE `pkpa_tahap`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `program_studi`
--
ALTER TABLE `program_studi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bimbingan`
--
ALTER TABLE `bimbingan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `bimbingan_chat`
--
ALTER TABLE `bimbingan_chat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `bimbingan_files`
--
ALTER TABLE `bimbingan_files`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `bimbingan_sesi`
--
ALTER TABLE `bimbingan_sesi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `panitia`
--
ALTER TABLE `panitia`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pkpa_files`
--
ALTER TABLE `pkpa_files`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pkpa_pembimbing`
--
ALTER TABLE `pkpa_pembimbing`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pkpa_tahap`
--
ALTER TABLE `pkpa_tahap`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `program_studi`
--
ALTER TABLE `program_studi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bimbingan_files`
--
ALTER TABLE `bimbingan_files`
  ADD CONSTRAINT `bimbingan_files_ibfk_1` FOREIGN KEY (`pkpa_tahap_id`) REFERENCES `pkpa_tahap` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `panitia`
--
ALTER TABLE `panitia`
  ADD CONSTRAINT `fk_panitia_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pkpa_pembimbing`
--
ALTER TABLE `pkpa_pembimbing`
  ADD CONSTRAINT `fk_pkpa_pembimbing_dosen` FOREIGN KEY (`dosen_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pkpa_pembimbing_tahap` FOREIGN KEY (`pkpa_tahap_id`) REFERENCES `pkpa_tahap` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
