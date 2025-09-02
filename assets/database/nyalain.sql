-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Jul 2025 pada 06.55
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
-- Database: `nyalain`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `no_meter` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `golongan` enum('R-1','R-2','R-3','B-1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `id_user`, `no_meter`, `alamat`, `golongan`) VALUES
(1, 2, '123456789', 'Jalan BIII No.3, RT.009/RW.05, Karang Anyar, Sawah Besar', 'R-3'),
(2, 3, '789456123', 'Jalan Laksana III No. 3', 'R-1'),
(3, 4, '456789123', 'Jalan Beda Agama No. 2 RT. 08/RW. 10', 'R-2'),
(4, 5, '487569223500', 'Jl. Kenangan Manis 22, RT. 08/RW. 05, Jakarta', 'R-2'),
(5, 7, '2201453608912', 'Jalan A Nomor 3, RT.10/RW.4, Jakarta', 'R-1'),
(6, 8, '0023987145563', 'Jalan Laksa No 10, Jakarta Barat', 'R-3'),
(7, 9, '556000014789', 'Jalan Tambora IV Nomor 10, RT.08/RW.01, Jakarta', 'R-2');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_bayar` int(11) NOT NULL,
  `id_tagihan` int(11) NOT NULL,
  `tanggal_bayar` datetime DEFAULT current_timestamp(),
  `metode` enum('Transfer Bank','Virtual Account','E-Wallet') NOT NULL,
  `jumlah_bayar` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_bayar`, `id_tagihan`, `tanggal_bayar`, `metode`, `jumlah_bayar`) VALUES
(1, 2, '2025-07-22 00:00:00', 'Transfer Bank', 340000.00),
(2, 4, '2025-07-22 00:00:00', 'E-Wallet', 578000.00),
(3, 3, '2025-07-25 00:00:00', 'Virtual Account', 223080.00),
(4, 7, '2025-07-25 00:00:00', 'Virtual Account', 209525.00),
(5, 5, '2025-07-26 00:00:00', 'E-Wallet', 273105.00);

--
-- Trigger `pembayaran`
--
DELIMITER $$
CREATE TRIGGER `update_status_tagihan` AFTER INSERT ON `pembayaran` FOR EACH ROW BEGIN
    UPDATE tagihan
    SET status = 'Lunas'
    WHERE id_tagihan = NEW.id_tagihan;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tagihan`
--

CREATE TABLE `tagihan` (
  `id_tagihan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `bulan` varchar(10) NOT NULL,
  `tahun` year(4) NOT NULL,
  `jumlah_kwh` int(11) NOT NULL,
  `total_bayar` decimal(20,0) NOT NULL,
  `status` enum('Belum Lunas','Lunas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tagihan`
--

INSERT INTO `tagihan` (`id_tagihan`, `id_pelanggan`, `bulan`, `tahun`, `jumlah_kwh`, `total_bayar`, `status`) VALUES
(2, 1, 'Juni', '2025', 200, 340000, 'Lunas'),
(3, 2, 'Juni', '2025', 165, 223080, 'Lunas'),
(4, 3, 'Juni', '2025', 400, 578000, 'Lunas'),
(5, 4, 'Juli', '2025', 189, 273105, 'Lunas'),
(7, 7, 'Juni', '2025', 145, 209525, 'Lunas'),
(8, 6, 'Juni', '2025', 348, 591600, 'Belum Lunas');

--
-- Trigger `tagihan`
--
DELIMITER $$
CREATE TRIGGER `hitung_total_tagihan` BEFORE INSERT ON `tagihan` FOR EACH ROW BEGIN
    DECLARE tarif_kwh DECIMAL(20,0);
    
    SELECT tarif.tarif_per_kwh INTO tarif_kwh
    FROM tarif JOIN pelanggan ON pelanggan.golongan = tarif.golongan
    WHERE pelanggan.id_pelanggan = NEW.id_pelanggan
    LIMIT 1;
    
    SET NEW.total_bayar = NEW.jumlah_kwh * tarif_kwh;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_total_tagihan` BEFORE UPDATE ON `tagihan` FOR EACH ROW BEGIN
    DECLARE tarif_kwh DECIMAL(20,0);
    
    SELECT tarif.tarif_per_kwh INTO tarif_kwh
    FROM tarif
    JOIN pelanggan ON pelanggan.golongan = tarif.golongan
    WHERE pelanggan.id_pelanggan = NEW.id_pelanggan
    LIMIT 1;
    
    SET NEW.total_bayar = NEW.jumlah_kwh * tarif_kwh;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tarif`
--

CREATE TABLE `tarif` (
  `id_tarif` int(11) NOT NULL,
  `golongan` enum('R-1','R-2','R-3','B-1') NOT NULL,
  `daya` int(11) NOT NULL,
  `tarif_per_kwh` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tarif`
--

INSERT INTO `tarif` (`id_tarif`, `golongan`, `daya`, `tarif_per_kwh`) VALUES
(1, 'R-1', 900, 1352.00),
(2, 'R-2', 1300, 1444.70),
(3, 'R-2', 2200, 1444.70),
(4, 'R-3', 3500, 1699.53),
(5, 'B-1', 2200, 1520.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('Admin','Pelanggan') NOT NULL DEFAULT 'Pelanggan',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$A2a3g/Z00scBIZFtP.U0qONDkGfyx4/RpV8UDCb7ZQfCHQVa7A.ly', 'Admin Nyalain', 'Admin', '2025-07-20 19:20:55'),
(2, 'ami', '$2y$10$P04IPnh38DwPNdpxjAVRU.NXtkLWzr34k6uBxRlNvvfSv/og7CIDq', 'Muhammad Zaki Fahmi', 'Pelanggan', '2025-07-20 19:22:39'),
(3, 'asep', '$2y$10$mLYZHExPnh1C/Tvd/V72y.LQg/XJk8a2skW.GapVK8ydxdHiFPI8m', 'Asep Saipudin', 'Pelanggan', '2025-07-20 23:06:29'),
(4, 'nel', '$2y$10$/xv2uk5qxghl713pOwJr5O3GAxz8m8H.lY4OxqDH3MCiWJHq6oege', 'Othneil Widya Pangemanan', 'Pelanggan', '2025-07-21 16:35:12'),
(5, 'alya', '$2y$10$eDspo4YxfsTpTCvbRwNMW.NvQum2KxWnbPTe18SMOa1Ccb2U4NcnC', 'Alya Wijaya', 'Pelanggan', '2025-07-23 16:33:53'),
(7, 'citra', '$2y$10$OJ4c9T/5Q0qDr8xapj5d5uKveu7YMacJ7u/d5krvIFAyqWGDBik0m', 'Citra Dewi', 'Pelanggan', '2025-07-23 16:35:15'),
(8, 'reyy', '$2y$10$W7wEzeuHe1vo0/xJsEPWZeRqF0eN/NFuWS7rzhhrRYWTQK9RayH3i', 'Audrey Aulia', 'Pelanggan', '2025-07-23 16:36:10'),
(9, 'messi', '$2y$10$tWx4q2Qp0DS5ihq8GJhNo.NBHw2NrH5bvjI1cpyXlfLpRKHRCMu22', 'Lionel Messi', 'Pelanggan', '2025-07-26 01:18:53');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `no_meter` (`no_meter`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_bayar`),
  ADD KEY `id_tagihan` (`id_tagihan`);

--
-- Indeks untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`id_tagihan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indeks untuk tabel `tarif`
--
ALTER TABLE `tarif`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_bayar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `id_tagihan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tarif`
--
ALTER TABLE `tarif`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `pelanggan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `tagihan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
