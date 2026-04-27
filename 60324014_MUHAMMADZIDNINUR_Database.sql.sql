-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Apr 2026 pada 17.19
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
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int(11) NOT NULL,
  `kode_anggota` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `pekerjaan` varchar(50) DEFAULT NULL,
  `tanggal_daftar` date NOT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `kode_anggota`, `nama`, `email`, `telepon`, `alamat`, `tanggal_lahir`, `jenis_kelamin`, `pekerjaan`, `tanggal_daftar`, `status`, `created_at`, `updated_at`) VALUES
(1, 'AGT-001', 'Budi Santoso', 'budi.santoso@email.com', '081234567890', 'Jl. Merdeka No. 10, Jakarta', '1995-05-15', 'Laki-laki', 'Mahasiswa', '2024-01-10', 'Aktif', '2026-04-25 12:39:42', '2026-04-25 12:39:42'),
(2, 'AGT-002', 'Siti Nurhaliza', 'siti.nur@email.com', '081234567891', 'Jl. Sudirman No. 25, Bandung', '1998-08-20', 'Perempuan', 'Pegawai', '2024-01-15', 'Aktif', '2026-04-25 12:39:42', '2026-04-25 12:39:42'),
(3, 'AGT-003', 'Ahmad Dhani', 'ahmad.dhani@email.com', '081234567892', 'Jl. Gatot Subroto No. 5, Surabaya', '1992-03-10', 'Laki-laki', 'Pegawai', '2024-02-01', 'Aktif', '2026-04-25 12:39:42', '2026-04-25 12:39:42'),
(4, 'AGT-004', 'Dewi Lestari', 'dewi.lestari@email.com', '081234567893', 'Jl. Ahmad Yani No. 30, Yogyakarta', '2000-12-05', 'Perempuan', 'Mahasiswa', '2024-02-10', 'Aktif', '2026-04-25 12:39:42', '2026-04-25 12:39:42'),
(5, 'AGT-005', 'Rizky Febian', 'rizky.feb@email.com', '081234567894', 'Jl. Diponegoro No. 15, Semarang', '1997-07-18', 'Laki-laki', 'Pelajar', '2024-02-15', 'Nonaktif', '2026-04-25 12:39:42', '2026-04-25 12:39:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `kode_buku` varchar(20) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `pengarang` varchar(100) NOT NULL,
  `tahun_terbit` int(11) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  `id_kategori` int(11) DEFAULT NULL,
  `id_penerbit` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `kode_buku`, `judul`, `pengarang`, `tahun_terbit`, `isbn`, `harga`, `stok`, `deskripsi`, `created_at`, `updated_at`, `is_deleted`, `id_kategori`, `id_penerbit`) VALUES
(1, 'BK-001', 'Pemrograman PHP untuk Pemula', 'Budi Raharjo', 2023, '978-602-1234-56-1', 98175.00, 20, 'Buku panduan PHP terbaru edisi revisi', '2026-04-25 11:49:00', '2026-04-26 12:40:16', 0, NULL, NULL),
(2, 'BK-002', 'Mastering MySQL Database', 'Andi Nugroho', 2022, '978-602-1234-56-2', 104500.00, 5, 'Panduan komprehensif administrasi dan optimasi MySQL', '2026-04-25 11:49:00', '2026-04-25 12:36:11', 0, NULL, NULL),
(3, 'BK-003', 'Laravel Framework Advanced', 'Siti Aminah', 2024, '978-602-1234-56-3', 131250.00, 13, 'Teknik advanced development dengan Laravel framework', '2026-04-25 11:49:00', '2026-04-26 12:40:16', 0, NULL, NULL),
(4, 'BK-004', 'Web Design Principles', 'Dedi Santoso', 2023, '978-602-1234-56-4', 93500.00, 15, 'Prinsip dan best practice dalam desain web modern', '2026-04-25 11:49:00', '2026-04-25 12:36:11', 0, NULL, NULL),
(6, 'BK-006', 'PHP Web Services', 'Budi Raharjo', 2024, '978-602-1234-56-6', 94500.00, 17, 'Membangun RESTful API dengan PHP', '2026-04-25 11:49:00', '2026-04-26 12:40:16', 0, NULL, NULL),
(7, 'BK-007', 'PostgreSQL Advanced', 'Ahmad Yani', 2024, '978-602-1234-56-7', 115000.00, 7, 'Teknik advanced PostgreSQL untuk enterprise', '2026-04-25 11:49:00', '2026-04-25 11:49:00', 0, NULL, NULL),
(9, 'BK-008', 'JavaScript Modern', 'Siti Aminah', 2023, NULL, 84000.00, 5, NULL, '2026-04-25 12:36:11', '2026-04-26 12:40:16', 1, NULL, NULL),
(10, 'BK-009', 'React Native Development', 'Ahmad Yani', 2024, NULL, 141750.00, 10, NULL, '2026-04-25 12:36:11', '2026-04-26 12:40:16', 0, NULL, NULL),
(26, 'A002', 'Belajar PHP Dasar', 'Budi Raharjo', 2024, NULL, 85000.00, 10, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 1, 1),
(27, 'B003', 'Mastering MySQL', 'Andi Setiawan', 2023, NULL, 95000.00, 8, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 2, 2),
(28, 'C004', 'Jaringan Komputer Dasar', 'Dedi Kurniawan', 2022, NULL, 78000.00, 5, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 3, 3),
(29, 'C005', 'Desain Grafis dengan Photoshop', 'Sari Dewi', 2024, NULL, 88000.00, 7, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 4, 4),
(30, 'C006', 'Manajemen Bisnis Modern', 'Rudi Hartono', 2023, NULL, 99000.00, 6, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 5, 5),
(31, 'D001', 'Laravel untuk Pemula', 'Budi Raharjo', 2024, NULL, 92000.00, 4, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 1, 2),
(32, 'D002', 'Database Lanjut', 'Agus Saputra', 2023, NULL, 105000.00, 3, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 2, 1),
(33, 'D003', 'Keamanan Jaringan', 'Rizky Pratama', 2022, NULL, 115000.00, 9, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 3, 3),
(34, 'D004', 'UI/UX Design', 'Nina Putri', 2024, NULL, 97000.00, 6, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 4, 4),
(35, 'D005', 'Strategi Bisnis Digital', 'Fajar Hidayat', 2023, NULL, 110000.00, 2, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 5, 5),
(36, 'E001', 'Pemrograman Python', 'Budi Raharjo', 2024, NULL, 98000.00, 12, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 1, 1),
(37, 'E002', 'Administrasi Database', 'Andi Setiawan', 2022, NULL, 87000.00, 5, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 2, 2),
(38, 'E003', 'Cisco Networking', 'Dedi Kurniawan', 2023, NULL, 120000.00, 3, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 3, 3),
(39, 'E004', 'CorelDRAW untuk Desain', 'Sari Dewi', 2024, NULL, 93000.00, 8, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 4, 4),
(40, 'E005', 'Kewirausahaan', 'Rudi Hartono', 2022, NULL, 89000.00, 7, NULL, '2026-04-27 15:08:36', '2026-04-27 15:08:36', 0, 5, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_buku`
--

CREATE TABLE `kategori_buku` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_buku`
--

INSERT INTO `kategori_buku` (`id_kategori`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
(1, 'Programming', 'Buku tentang pemrograman', '2026-04-27 14:55:34'),
(2, 'Database', 'Buku tentang basis data', '2026-04-27 14:55:34'),
(3, 'Jaringan', 'Buku tentang jaringan komputer', '2026-04-27 14:55:34'),
(4, 'Desain', 'Buku tentang desain grafis', '2026-04-27 14:55:34'),
(5, 'Bisnis', 'Buku tentang bisnis dan manajemen', '2026-04-27 14:55:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penerbit`
--

CREATE TABLE `penerbit` (
  `id_penerbit` int(11) NOT NULL,
  `nama_penerbit` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penerbit`
--

INSERT INTO `penerbit` (`id_penerbit`, `nama_penerbit`, `alamat`, `telepon`, `email`, `created_at`) VALUES
(1, 'Informatika', 'Bandung', '081234567890', 'info@informatika.com', '2026-04-27 14:57:15'),
(2, 'Andi Publisher', 'Yogyakarta', '082345678901', 'andi@gmail.com', '2026-04-27 14:57:15'),
(3, 'Elex Media', 'Jakarta', '083456789012', 'elex@gramedia.com', '2026-04-27 14:57:15'),
(4, 'Gramedia', 'Jakarta', '084567890123', 'gramedia@gmail.com', '2026-04-27 14:57:15'),
(5, 'Deepublish', 'Yogyakarta', '085678901234', 'deepublish@gmail.com', '2026-04-27 14:57:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `id_anggota` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `tanggal_harus_kembali` date NOT NULL,
  `status` enum('Dipinjam','Dikembalikan','Terlambat') DEFAULT 'Dipinjam',
  `denda` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_buku`, `id_anggota`, `tanggal_pinjam`, `tanggal_kembali`, `tanggal_harus_kembali`, `status`, `denda`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2024-02-01', NULL, '2024-02-08', 'Dipinjam', 0.00, '2026-04-25 12:42:39', '2026-04-25 12:42:39'),
(2, 2, 2, '2024-02-03', NULL, '2024-02-10', 'Dipinjam', 0.00, '2026-04-25 12:42:39', '2026-04-25 12:42:39'),
(3, 3, 1, '2024-01-25', NULL, '2024-02-01', 'Dikembalikan', 0.00, '2026-04-25 12:42:39', '2026-04-25 12:42:39'),
(4, 1, 1, '2024-02-01', NULL, '2024-02-08', 'Dipinjam', 0.00, '2026-04-25 12:44:24', '2026-04-25 12:44:24'),
(5, 2, 2, '2024-02-03', NULL, '2024-02-10', 'Dipinjam', 0.00, '2026-04-25 12:44:24', '2026-04-25 12:44:24'),
(6, 3, 1, '2024-01-25', NULL, '2024-02-01', 'Dikembalikan', 0.00, '2026-04-25 12:44:24', '2026-04-25 12:44:24');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`),
  ADD UNIQUE KEY `kode_anggota` (`kode_anggota`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD UNIQUE KEY `kode_buku` (`kode_buku`),
  ADD KEY `fk_kategori` (`id_kategori`),
  ADD KEY `fk_penerbit` (`id_penerbit`);

--
-- Indeks untuk tabel `kategori_buku`
--
ALTER TABLE `kategori_buku`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indeks untuk tabel `penerbit`
--
ALTER TABLE `penerbit`
  ADD PRIMARY KEY (`id_penerbit`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_buku` (`id_buku`),
  ADD KEY `id_anggota` (`id_anggota`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `kategori_buku`
--
ALTER TABLE `kategori_buku`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `penerbit`
--
ALTER TABLE `penerbit`
  MODIFY `id_penerbit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `fk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_buku` (`id_kategori`),
  ADD CONSTRAINT `fk_penerbit` FOREIGN KEY (`id_penerbit`) REFERENCES `penerbit` (`id_penerbit`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
