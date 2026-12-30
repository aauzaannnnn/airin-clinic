-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Jan 2026 pada 11.36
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
-- Database: `airin_klinik`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `coa`
--

CREATE TABLE `coa` (
  `no_akun` varchar(20) NOT NULL,
  `nama_akun` varchar(100) NOT NULL,
  `header_akun` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `coa`
--

INSERT INTO `coa` (`no_akun`, `nama_akun`, `header_akun`) VALUES
('1', 'Aktiva', NULL),
('11', 'Aktiva Lancar', '1'),
('111', 'Kas', '11'),
('113', 'Persediaan Barang Dagang', '11'),
('4', 'Pendapatan', NULL),
('41', 'Penjualan ', '4'),
('411', 'penjualan produk', '41'),
('412', 'Retur Penjualan Produk', '41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_layanan`
--

CREATE TABLE `detail_layanan` (
  `id_layanan` varchar(10) NOT NULL,
  `id_reservasi` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_layanan`
--

INSERT INTO `detail_layanan` (`id_layanan`, `id_reservasi`) VALUES
('ACN001', 'RV008'),
('ACN001', 'RV011'),
('BRT001', 'RV007'),
('CRB001', 'RV005'),
('CRB002', 'RV010'),
('FCL001', 'RV001'),
('FCL002', 'RV002'),
('HWR001', 'RV009'),
('LSR001', 'RV004'),
('MCR001', 'RV003'),
('MDR001', 'RV006');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pembelian`
--

CREATE TABLE `detail_pembelian` (
  `id_pembelian` varchar(10) NOT NULL,
  `id_produk` varchar(10) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `sub_total` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_pembelian`
--

INSERT INTO `detail_pembelian` (`id_pembelian`, `id_produk`, `jumlah`, `sub_total`) VALUES
('PB001', 'FWA', 30, 3000000),
('PB001', 'FWB', 40, 6000000),
('PB001', 'FWG', 50, 10000000),
('PB001', 'MGL', 30, 3600000),
('PB001', 'MSR', 60, 9000000),
('PB002', 'FWA', 12, 1200000),
('PB002', 'MSR', 60, 9000000),
('PB002', 'SRN', 50, 15000000),
('PB002', 'SRT', 40, 10000000),
('PB002', 'THD', 40, 6800000),
('PB003', 'FWG', 20, 4000000),
('PB003', 'MSR', 40, 6000000),
('PB003', 'SRN', 60, 18000000),
('PB003', 'SRT', 40, 10000000),
('PB004', 'FWA', 1, 100000),
('PB004', 'FWG', 17, 3400000),
('PB004', 'MSR', 50, 7500000),
('PB004', 'SRN', 80, 24000000),
('PB004', 'SRT', 60, 15000000),
('PB005', 'MSR', 60, 9000000),
('PB005', 'SRN', 70, 21000000),
('PB005', 'SRT', 60, 15000000),
('PB006', 'MSR', 80, 12000000),
('PB006', 'SRN', 100, 30000000),
('PB006', 'SRT', 80, 20000000),
('PB007', 'FWA', 10, 1000000),
('PB007', 'FWG', 45, 9000000),
('PB007', 'MSR', 60, 9000000),
('PB007', 'SRN', 120, 36000000),
('PB007', 'SRT', 80, 20000000),
('PB008', 'FWG', 17, 3400000),
('PB008', 'MSR', 90, 13500000),
('PB008', 'SRN', 120, 36000000),
('PB008', 'SRT', 100, 25000000),
('PB009', 'FWG', 13, 2600000),
('PB009', 'MSR', 90, 13500000),
('PB009', 'SRN', 150, 45000000),
('PB009', 'SRT', 100, 25000000),
('PB010', 'FWG', 50, 10000000),
('PB010', 'MSR', 120, 18000000),
('PB010', 'SRN', 180, 54000000),
('PB010', 'SRT', 120, 30000000),
('PB011', 'FWA', 6, 600000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `jumlah` int(11) NOT NULL,
  `sub_total` int(11) NOT NULL,
  `id_penjualan` varchar(10) NOT NULL,
  `id_produk` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`jumlah`, `sub_total`, `id_penjualan`, `id_produk`) VALUES
(1, 150000, 'PNJ001', 'FWB'),
(1, 170000, 'PNJ001', 'THD'),
(1, 320000, 'PNJ002', 'FWA'),
(1, 300000, 'PNJ002', 'SRN'),
(1, 170000, 'PNJ002', 'THD'),
(1, 145000, 'PNJ003', 'TXF'),
(1, 100000, 'PNJ004', 'FWA'),
(1, 120000, 'PNJ004', 'MGL'),
(1, 150000, 'PNJ004', 'MSR'),
(1, 250000, 'PNJ004', 'SRT'),
(1, 145000, 'PNJ004', 'TXF'),
(1, 100000, 'PNJ005', 'FWB'),
(1, 170000, 'PNJ005', 'THD'),
(1, 300000, 'PNJ006', 'SRN'),
(1, 260000, 'PNJ006', 'SRT'),
(1, 200000, 'PNJ006', 'THD'),
(1, 200000, 'PNJ007', 'FWG'),
(1, 120000, 'PNJ007', 'MGL'),
(1, 170000, 'PNJ007', 'THD'),
(1, 180000, 'PNJ008', 'SSF'),
(1, 200000, 'PNJ009', 'FWG'),
(1, 120000, 'PNJ009', 'MGL'),
(1, 180000, 'PNJ009', 'SSF'),
(1, 200000, 'PNJ010', 'FWG'),
(1, 120000, 'PNJ010', 'MGL'),
(1, 180000, 'PNJ010', 'SSF'),
(1, 180000, 'PNJ011', 'SSF');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_retur`
--

CREATE TABLE `detail_retur` (
  `id_retur` varchar(10) NOT NULL,
  `id_penjualan` varchar(10) NOT NULL,
  `id_produk` varchar(10) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_retur`
--

INSERT INTO `detail_retur` (`id_retur`, `id_penjualan`, `id_produk`, `jumlah`, `subtotal`) VALUES
('RTR001', 'PNJ003', 'TXF', 1, 145000),
('RTR002', 'PNJ005', 'FWB', 1, 100000),
('RTR002', 'PNJ005', 'THD', 1, 170000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurnal_umum_pembelian`
--

CREATE TABLE `jurnal_umum_pembelian` (
  `id_akun` varchar(20) NOT NULL,
  `id_pembelian` varchar(10) NOT NULL,
  `nominal` bigint(20) NOT NULL,
  `posisi` char(1) NOT NULL CHECK (`posisi` in ('D','K'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jurnal_umum_pembelian`
--

INSERT INTO `jurnal_umum_pembelian` (`id_akun`, `id_pembelian`, `nominal`, `posisi`) VALUES
('111', 'PB001', 31600000, 'K'),
('111', 'PB002', 42000000, 'K'),
('111', 'PB003', 38000000, 'K'),
('111', 'PB004', 50000000, 'K'),
('111', 'PB005', 45000000, 'K'),
('111', 'PB006', 62000000, 'K'),
('111', 'PB007', 75000000, 'K'),
('111', 'PB008', 82000000, 'K'),
('111', 'PB009', 96000000, 'K'),
('111', 'PB010', 120000000, 'K'),
('111', 'PB011', 600000, 'K'),
('113', 'PB001', 31600000, 'D'),
('113', 'PB002', 42000000, 'D'),
('113', 'PB003', 38000000, 'D'),
('113', 'PB004', 50000000, 'D'),
('113', 'PB005', 45000000, 'D'),
('113', 'PB006', 62000000, 'D'),
('113', 'PB007', 75000000, 'D'),
('113', 'PB008', 82000000, 'D'),
('113', 'PB009', 96000000, 'D'),
('113', 'PB010', 120000000, 'D'),
('113', 'PB011', 600000, 'D');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurnal_umum_penjualan`
--

CREATE TABLE `jurnal_umum_penjualan` (
  `id_akun` varchar(20) NOT NULL,
  `id_pembayaran` varchar(10) NOT NULL,
  `nominal` bigint(20) NOT NULL,
  `posisi` char(1) NOT NULL CHECK (`posisi` in ('D','K'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jurnal_umum_penjualan`
--

INSERT INTO `jurnal_umum_penjualan` (`id_akun`, `id_pembayaran`, `nominal`, `posisi`) VALUES
('111', 'BYR001', 520000, 'D'),
('111', 'BYR002', 1140000, 'D'),
('111', 'BYR003', 595000, 'D'),
('111', 'BYR004', 1365000, 'D'),
('111', 'BYR005', 520000, 'D'),
('111', 'BYR006', 1060000, 'D'),
('111', 'BYR007', 1090000, 'D'),
('111', 'BYR008', 730000, 'D'),
('111', 'BYR009', 1000000, 'D'),
('111', 'BYR010', 870000, 'D'),
('111', 'BYR011', 730000, 'D'),
('411', 'BYR001', 520000, 'K'),
('411', 'BYR002', 1140000, 'K'),
('411', 'BYR003', 595000, 'K'),
('411', 'BYR004', 1365000, 'K'),
('411', 'BYR005', 520000, 'K'),
('411', 'BYR006', 1060000, 'K'),
('411', 'BYR007', 1090000, 'K'),
('411', 'BYR008', 730000, 'K'),
('411', 'BYR009', 1000000, 'K'),
('411', 'BYR010', 870000, 'K'),
('411', 'BYR011', 730000, 'K');

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` varchar(10) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `durasi` int(11) NOT NULL,
  `harga` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `nama_layanan`, `durasi`, `harga`) VALUES
('ACN001', 'Acne Treatment', 50, 550000.00),
('BRT001', 'Brightening Treatment', 90, 600000.00),
('CRB001', 'Chemical Peeling', 25, 250000.00),
('CRB002', 'Carbon Laser Facial', 40, 550000.00),
('FCL001', 'Facial Basic', 40, 200000.00),
('FCL002', 'Facial Premium', 60, 350000.00),
('HWR001', 'Hair Removal Laser', 45, 500000.00),
('LSR001', 'Laser Wajah', 30, 600000.00),
('MCR001', 'Microneedling', 45, 450000.00),
('MDR001', 'Microdermabrasion', 35, 300000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` varchar(10) NOT NULL,
  `nama_pegawai` varchar(100) NOT NULL,
  `bidang_pegawai` enum('terapis','resepsionis','bag. gudang') NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `alamat_pegawai` text DEFAULT NULL,
  `no_telepon_pegawai` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `nama_pegawai`, `bidang_pegawai`, `jenis_kelamin`, `alamat_pegawai`, `no_telepon_pegawai`) VALUES
('BG001', 'Kiki Wahyu', 'bag. gudang', 'Laki-laki', 'Bandung', '080000000001'),
('BG002', 'Hendra Wijaya', 'bag. gudang', 'Laki-laki', 'Bandung', '080000000002'),
('RS001', 'Aqila Sari M', 'resepsionis', 'Perempuan', 'Bandung', '080000000003'),
('RS002', 'Lucy Nayla', 'resepsionis', 'Perempuan', 'Bandung', '080000000004'),
('RS003', 'Puti Nimang S', 'resepsionis', 'Perempuan', 'Bandung', '080000000005'),
('TP001', 'Ayu Lestari', 'terapis', 'Perempuan', 'Bandung', '080000000006'),
('TP002', 'Rina Kusuma', 'terapis', 'Perempuan', 'Bandung', '080000000007'),
('TP003', 'Siti Rahma', 'terapis', 'Perempuan', 'Bandung', '080000000008'),
('TP004', 'Dewi Anggraini', 'terapis', 'Perempuan', 'Bandung', '080000000009'),
('TP005', 'Laras Putri', 'terapis', 'Perempuan', 'Bandung', '080000000010');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` varchar(10) NOT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `nama_pelanggan` varchar(100) DEFAULT NULL,
  `no_telp_pelanggan` varchar(15) DEFAULT NULL,
  `alamat_pelanggan` text DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `email_pelanggan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `jenis_kelamin`, `nama_pelanggan`, `no_telp_pelanggan`, `alamat_pelanggan`, `tanggal_lahir`, `email_pelanggan`) VALUES
('ACM001', 'P', 'Aulia Cantika Maharani', '080000000011', 'Bandung', '2000-01-01', 'contoh11@example.com'),
('ACM002', 'P', 'Salsa Rahmadina', '080000000012', 'Bandung', '2000-01-01', 'contoh12@example.com'),
('ACM003', 'L', 'Rizky Pratama', '080000000013', 'Bandung', '2000-01-01', 'contoh13@example.com'),
('ACM004', 'P', 'Nabila Salsabila', '080000000014', 'Bandung', '2000-01-01', 'contoh14@example.com'),
('ACM005', 'P', 'Cindy Maharani Putri', '080000000015', 'Bandung', '2000-01-01', 'contoh15@example.com'),
('ACM006', 'L', 'Davin Ramadhan', '080000000016', 'Bandung', '2000-01-01', 'contoh16@example.com'),
('ACM007', 'P', 'Keisha Lestari', '080000000017', 'Bandung', '2000-01-01', 'contoh17@example.com'),
('ACM008', 'L', 'Fahri Nugraha', '080000000018', 'Bandung', '2000-01-01', 'contoh18@example.com'),
('ACM009', 'P', 'Anindya Safira', '080000000019', 'Bandung', '2000-01-01', 'contoh19@example.com'),
('ACM010', 'P', 'Melati Ayu Prameswari', '080000000020', 'Bandung', '2000-01-01', 'contoh20@example.com'),
('ACM014', 'P', 'Lila Contoh', '080000000021', '-', '2000-01-01', 'contoh21@example.com');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` varchar(10) NOT NULL,
  `tanggal_pembayaran` date NOT NULL,
  `jumlah_dibayar` bigint(20) NOT NULL,
  `jumlah_bayar` bigint(20) NOT NULL,
  `jenis_pembayaran` varchar(50) NOT NULL,
  `id_penjualan` varchar(10) DEFAULT NULL,
  `id_reservasi` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `tanggal_pembayaran`, `jumlah_dibayar`, `jumlah_bayar`, `jenis_pembayaran`, `id_penjualan`, `id_reservasi`) VALUES
('BYR001', '2024-05-04', 650000, 520000, 'tunai', 'PNJ001', 'RV001'),
('BYR002', '2024-05-19', 1140000, 1140000, 'qris', 'PNJ002', 'RV002'),
('BYR003', '2024-05-28', 595000, 595000, 'kartu debet', 'PNJ003', 'RV003'),
('BYR004', '2024-06-03', 1400000, 1365000, 'tunai', 'PNJ004', 'RV004'),
('BYR005', '2024-06-21', 520000, 520000, 'qris', 'PNJ005', 'RV005'),
('BYR006', '2024-07-07', 1060000, 1060000, 'kartu debet', 'PNJ006', 'RV006'),
('BYR007', '2024-07-15', 1100000, 1090000, 'tunai', 'PNJ007', 'RV007'),
('BYR008', '2024-07-27', 730000, 730000, 'qris', 'PNJ008', 'RV008'),
('BYR009', '2024-08-09', 1000000, 1000000, 'kartu debet', 'PNJ009', 'RV009'),
('BYR010', '2024-08-23', 870000, 870000, 'tunai', 'PNJ010', 'RV010'),
('BYR011', '2026-01-03', 730000, 730000, 'Tunai', 'PNJ011', 'RV011');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian_produk`
--

CREATE TABLE `pembelian_produk` (
  `id_pembelian` varchar(10) NOT NULL,
  `tgl_beli` date NOT NULL,
  `total_beli` int(11) NOT NULL,
  `id_pegawai` varchar(10) DEFAULT NULL,
  `kode_vendor` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembelian_produk`
--

INSERT INTO `pembelian_produk` (`id_pembelian`, `tgl_beli`, `total_beli`, `id_pegawai`, `kode_vendor`) VALUES
('PB001', '2025-01-03', 31600000, 'BG001', 'V001'),
('PB002', '2025-01-05', 42000000, 'BG002', 'V003'),
('PB003', '2025-01-07', 38000000, 'BG001', 'V002'),
('PB004', '2025-01-09', 50000000, 'BG002', 'V004'),
('PB005', '2025-01-11', 45000000, 'BG001', 'V005'),
('PB006', '2025-01-13', 62000000, 'BG002', 'V001'),
('PB007', '2025-01-15', 75000000, 'BG001', 'V003'),
('PB008', '2025-01-17', 82000000, 'BG002', 'V004'),
('PB009', '2025-01-19', 96000000, 'BG001', 'V005'),
('PB010', '2025-01-21', 120000000, 'BG002', 'V002'),
('PB011', '2026-01-03', 600000, 'BG001', 'V001');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan_produk`
--

CREATE TABLE `penjualan_produk` (
  `id_penjualan` varchar(10) NOT NULL,
  `tgl_jual` date DEFAULT NULL,
  `total_jual` int(11) DEFAULT NULL,
  `id_pelanggan` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penjualan_produk`
--

INSERT INTO `penjualan_produk` (`id_penjualan`, `tgl_jual`, `total_jual`, `id_pelanggan`) VALUES
('PNJ001', '2025-01-05', 320000, 'ACM001'),
('PNJ002', '2025-01-06', 790000, 'ACM002'),
('PNJ003', '2025-01-07', 145000, 'ACM003'),
('PNJ004', '2025-01-08', 765000, 'ACM004'),
('PNJ005', '2025-01-09', 270000, 'ACM005'),
('PNJ006', '2025-01-10', 760000, 'ACM006'),
('PNJ007', '2025-01-11', 490000, 'ACM007'),
('PNJ008', '2025-01-12', 180000, 'ACM008'),
('PNJ009', '2025-01-13', 500000, 'ACM009'),
('PNJ010', '2025-01-14', 320000, 'ACM010'),
('PNJ011', '2026-01-03', 180000, 'ACM014');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` varchar(10) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `stok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga`, `kategori`, `stok`) VALUES
('FWA', 'Facial Wash Acne', 100000, 'facial wash', 40),
('FWB', 'Facial Wash Bright', 150000, 'facial wash', 74),
('FWG', 'Facial Wash Gentle', 200000, 'facial wash', 100),
('MGL', 'Moisturizer Gel', 120000, 'moisturizer', 76),
('MSR', 'Moisturizer Rich', 150000, 'moisturizer', 90),
('SRN', 'Serum Niacinamide', 300000, 'serum', 50),
('SRT', 'Serum Retinol', 250000, 'serum', 82),
('SSF', 'Sunscreen SPF50', 180000, 'sunscreen', 86),
('THD', 'Toner Hydrating', 170000, 'toner', 52),
('TXF', 'Toner Exfoliating', 145000, 'toner', 30);

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` varchar(10) NOT NULL,
  `tgl_reservasi` date NOT NULL,
  `id_pegawai` varchar(10) NOT NULL,
  `id_pelanggan` varchar(10) DEFAULT NULL,
  `status_reservasi` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `tgl_reservasi`, `id_pegawai`, `id_pelanggan`, `status_reservasi`) VALUES
('RV001', '2025-01-05', 'RS001', 'ACM001', 'Selesai'),
('RV002', '2025-01-06', 'RS002', 'ACM002', 'Selesai'),
('RV003', '2025-01-07', 'RS003', 'ACM003', 'Selesai'),
('RV004', '2025-01-08', 'RS001', 'ACM004', 'Selesai'),
('RV005', '2025-01-09', 'RS002', 'ACM005', 'Selesai'),
('RV006', '2025-01-10', 'RS003', 'ACM006', 'Selesai'),
('RV007', '2025-01-11', 'RS001', 'ACM007', 'Selesai'),
('RV008', '2025-01-12', 'RS002', 'ACM008', 'Selesai'),
('RV009', '2025-01-13', 'RS003', 'ACM009', 'Selesai'),
('RV010', '2025-01-14', 'RS001', 'ACM010', 'Selesai'),
('RV011', '2026-01-03', 'RS001', 'ACM014', 'Selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `retur`
--

CREATE TABLE `retur` (
  `id_retur` varchar(10) NOT NULL,
  `id_pelanggan` varchar(10) DEFAULT NULL,
  `tgl_retur` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `retur`
--

INSERT INTO `retur` (`id_retur`, `id_pelanggan`, `tgl_retur`) VALUES
('RTR001', 'ACM003', '2025-01-08'),
('RTR002', 'ACM005', '2025-01-10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vendor`
--

CREATE TABLE `vendor` (
  `kode_vendor` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `vendor`
--

INSERT INTO `vendor` (`kode_vendor`, `nama`, `alamat`) VALUES
('V001', 'GlowBeauty Skincare', 'Jl. Melati No. 21, Bandung'),
('V002', 'Radiance Cosmetics', 'Jl. Anggrek No. 58, Bandung'),
('V003', 'SkinFresh Indonesia', 'Jl. Cendana No. 10, Bandung'),
('V004', 'Bella Derma Supplier', 'Jl. Sukajadi No. 88, Bandung'),
('V005', 'Natural Skin Co.', 'Jl. Ahmad Yani No. 120, Bandung'),
('V006', 'PureDerm Distributor', 'Jl. Pasteur No. 35, Bandung'),
('V007', 'EverGlow Beauty', 'Jl. Buah Batu No. 77, Bandung'),
('V008', 'Luminous Care', 'Jl. Kopo No. 45, Bandung'),
('V009', 'Skincare Plus', 'Jl. Setiabudi No. 99, Bandung'),
('V010', 'DermaPro Supply', 'Jl. Asia Afrika No. 12, Bandung');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `coa`
--
ALTER TABLE `coa`
  ADD PRIMARY KEY (`no_akun`);

--
-- Indeks untuk tabel `detail_layanan`
--
ALTER TABLE `detail_layanan`
  ADD PRIMARY KEY (`id_layanan`,`id_reservasi`),
  ADD KEY `fk_detail_layanan_reservasi` (`id_reservasi`);

--
-- Indeks untuk tabel `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD PRIMARY KEY (`id_pembelian`,`id_produk`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD UNIQUE KEY `id_penjualan` (`id_penjualan`,`id_produk`),
  ADD KEY `fk_dp_produk` (`id_produk`);

--
-- Indeks untuk tabel `detail_retur`
--
ALTER TABLE `detail_retur`
  ADD PRIMARY KEY (`id_retur`,`id_penjualan`,`id_produk`),
  ADD KEY `id_penjualan` (`id_penjualan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `jurnal_umum_pembelian`
--
ALTER TABLE `jurnal_umum_pembelian`
  ADD PRIMARY KEY (`id_akun`,`id_pembelian`),
  ADD KEY `id_pembelian` (`id_pembelian`);

--
-- Indeks untuk tabel `jurnal_umum_penjualan`
--
ALTER TABLE `jurnal_umum_penjualan`
  ADD PRIMARY KEY (`id_akun`,`id_pembayaran`),
  ADD UNIQUE KEY `id_akun` (`id_akun`,`id_pembayaran`),
  ADD KEY `id_pembayaran` (`id_pembayaran`);

--
-- Indeks untuk tabel `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indeks untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_penjualan` (`id_penjualan`),
  ADD KEY `fk_pembayaran_reservasi` (`id_reservasi`);

--
-- Indeks untuk tabel `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  ADD PRIMARY KEY (`id_pembelian`),
  ADD KEY `fk_pembelian_pegawai` (`id_pegawai`),
  ADD KEY `fk_pembelian_vendor` (`kode_vendor`);

--
-- Indeks untuk tabel `penjualan_produk`
--
ALTER TABLE `penjualan_produk`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD KEY `fk_penjualan_pelanggan` (`id_pelanggan`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `id_pegawai` (`id_pegawai`),
  ADD KEY `fk_reservasi_pelanggan` (`id_pelanggan`);

--
-- Indeks untuk tabel `retur`
--
ALTER TABLE `retur`
  ADD PRIMARY KEY (`id_retur`),
  ADD KEY `fk_retur_pelanggan` (`id_pelanggan`);

--
-- Indeks untuk tabel `vendor`
--
ALTER TABLE `vendor`
  ADD PRIMARY KEY (`kode_vendor`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_layanan`
--
ALTER TABLE `detail_layanan`
  ADD CONSTRAINT `fk_detail_layanan_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_layanan_reservasi` FOREIGN KEY (`id_reservasi`) REFERENCES `reservasi` (`id_reservasi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD CONSTRAINT `detail_pembelian_ibfk_1` FOREIGN KEY (`id_pembelian`) REFERENCES `pembelian_produk` (`id_pembelian`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_pembelian_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `fk_dp_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Ketidakleluasaan untuk tabel `detail_retur`
--
ALTER TABLE `detail_retur`
  ADD CONSTRAINT `detail_retur_ibfk_1` FOREIGN KEY (`id_retur`) REFERENCES `retur` (`id_retur`),
  ADD CONSTRAINT `detail_retur_ibfk_2` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan_produk` (`id_penjualan`),
  ADD CONSTRAINT `detail_retur_ibfk_3` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Ketidakleluasaan untuk tabel `jurnal_umum_pembelian`
--
ALTER TABLE `jurnal_umum_pembelian`
  ADD CONSTRAINT `jurnal_umum_pembelian_ibfk_1` FOREIGN KEY (`id_akun`) REFERENCES `coa` (`no_akun`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `jurnal_umum_pembelian_ibfk_2` FOREIGN KEY (`id_pembelian`) REFERENCES `pembelian_produk` (`id_pembelian`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jurnal_umum_penjualan`
--
ALTER TABLE `jurnal_umum_penjualan`
  ADD CONSTRAINT `jurnal_umum_penjualan_ibfk_1` FOREIGN KEY (`id_akun`) REFERENCES `coa` (`no_akun`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `jurnal_umum_penjualan_ibfk_2` FOREIGN KEY (`id_pembayaran`) REFERENCES `pembayaran` (`id_pembayaran`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_reservasi` FOREIGN KEY (`id_reservasi`) REFERENCES `reservasi` (`id_reservasi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan_produk` (`id_penjualan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  ADD CONSTRAINT `fk_pembelian_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`),
  ADD CONSTRAINT `fk_pembelian_vendor` FOREIGN KEY (`kode_vendor`) REFERENCES `vendor` (`kode_vendor`);

--
-- Ketidakleluasaan untuk tabel `penjualan_produk`
--
ALTER TABLE `penjualan_produk`
  ADD CONSTRAINT `fk_penjualan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);

--
-- Ketidakleluasaan untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `fk_reservasi_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reservasi_ibfk_1` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`);

--
-- Ketidakleluasaan untuk tabel `retur`
--
ALTER TABLE `retur`
  ADD CONSTRAINT `fk_retur_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
