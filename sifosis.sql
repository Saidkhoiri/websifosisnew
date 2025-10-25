-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Agu 2025 pada 02.09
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
-- Database: `sifosis`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `chart_bulanan`
--

CREATE TABLE `chart_bulanan` (
  `id` int(11) NOT NULL,
  `bulan` varchar(7) NOT NULL,
  `nama_bulan` varchar(20) NOT NULL,
  `total_pemasukan` decimal(15,2) DEFAULT 0.00,
  `total_pengeluaran` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `chart_bulanan`
--

INSERT INTO `chart_bulanan` (`id`, `bulan`, `nama_bulan`, `total_pemasukan`, `total_pengeluaran`, `created_at`, `updated_at`) VALUES
(1, '2025-02', 'Februari', 1750000.00, 500000.00, '2025-07-26 03:09:48', '2025-07-26 03:37:27'),
(2, '2025-03', 'Maret', 500000.00, 300000.00, '2025-07-26 03:09:48', '2025-07-26 03:13:35'),
(3, '2025-04', 'April', 1700000.00, 2300000.00, '2025-07-26 03:09:48', '2025-07-26 03:09:48'),
(4, '2025-05', 'Mei', 500000.00, 200000.00, '2025-07-26 03:09:48', '2025-07-26 03:34:19'),
(5, '2025-06', 'Juni', 750000.00, 900000.00, '2025-07-26 03:09:48', '2025-07-26 03:40:05'),
(6, '2025-07', 'Juli', 3300000.00, 2000000.00, '2025-07-26 03:09:48', '2025-07-29 03:21:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `chart_kategori`
--

CREATE TABLE `chart_kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `total_pengeluaran` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `chart_kategori`
--

INSERT INTO `chart_kategori` (`id`, `nama_kategori`, `total_pengeluaran`, `created_at`, `updated_at`) VALUES
(1, 'Kegiatan', 3200000.00, '2025-07-26 03:09:48', '2025-07-26 03:40:05'),
(2, 'Konsumsi', 650000.00, '2025-07-26 03:09:48', '2025-07-26 03:41:31'),
(3, 'Perlengkapan', 900000.00, '2025-07-26 03:09:48', '2025-07-26 03:41:31'),
(4, 'Transportasi', 1450000.00, '2025-07-26 03:09:48', '2025-07-26 03:42:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `histori`
--

CREATE TABLE `histori` (
  `id` int(11) NOT NULL,
  `tipe` enum('pemasukan','pengeluaran') NOT NULL,
  `ref_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `tipe` enum('pemasukan','pengeluaran') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `tipe`) VALUES
(1, 'Iuran Bulanan', 'pemasukan'),
(2, 'Sponsor', 'pemasukan'),
(3, 'Donasi', 'pemasukan'),
(4, 'Kegiatan', 'pengeluaran'),
(5, 'Konsumsi', 'pengeluaran'),
(6, 'Perlengkapan', 'pengeluaran'),
(7, 'Transportasi', 'pengeluaran');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `status` enum('Perencanaan','Selesai') DEFAULT 'Perencanaan',
  `budget` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `nama`, `tanggal`, `status`, `budget`) VALUES
(1, 'Pentas Seni 2025', '2025-06-15', 'Selesai', 2000000),
(2, 'Lomba 17 Agustus', '2025-06-28', 'Selesai', 1500000),
(3, 'Study Tour Kelas XII', '2025-07-10', 'Perencanaan', 5000000),
(16, 'Workshop Fotografi', '2025-09-19', 'Selesai', 5700000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemasukan`
--

CREATE TABLE `pemasukan` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `kegiatan_id` int(11) DEFAULT NULL,
  `sumber_dana` varchar(255) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemasukan`
--

INSERT INTO `pemasukan` (`id`, `tanggal`, `keterangan`, `jumlah`, `kategori_id`, `kegiatan_id`, `sumber_dana`, `bukti`, `user_id`, `created_at`) VALUES
(1, '2025-03-27', 'Iuran Bulanan Maret', 500000, 1, NULL, 'Iuran Anggota', 'bukti_1752979726_899.png', 2, '2025-07-17 14:02:02'),
(2, '2025-07-08', 'Sponsor Kegiatan Pentas Seni', 1000000, 2, 1, 'Sponsor PT ABC', '', 2, '2025-07-17 14:02:02'),
(3, '2025-04-05', 'Donasi Alumni', 300000, 3, NULL, 'Donasi Alumni', '', 2, '2025-07-17 14:02:02'),
(6, '2025-07-16', 'Sponsor Seminar Kewirausahaan', 1500000, 2, 2, 'Sponsor PT XYZ', 'bukti_1752979656_968.png', 2, '2025-07-19 09:18:45'),
(7, '2025-07-14', 'Iuran Workshop Fotografi', 800000, 1, 3, 'Iuran Peserta', 'bukti_1752979678_799.png', 2, '2025-07-19 09:18:45'),
(21, '2025-04-24', 'Sponsor Event', 1400000, 1, NULL, 'Sponsor PT RXZ', '', 1, '2025-07-20 03:13:03'),
(35, '2025-02-05', 'Iuran rutin anggota bulan Februari.', 500000, 1, NULL, 'uran Anggota Kelas XI', '', 2, '2025-07-26 02:54:46'),
(36, '2025-02-10', 'Donasi untuk kegiatan OSIS.', 1250000, 2, 16, 'PT MARS', '', 2, '2025-07-26 02:55:40'),
(37, '2025-06-09', 'Sponsor dekorasi dan konsumsi.', 750000, 2, 1, 'Toko Serba Ada', '', 2, '2025-07-26 03:15:49'),
(38, '2025-05-03', 'Pembayaran iuran OSIS bulan Mei.', 500000, 1, NULL, 'Iuran Kelas XI', '', 2, '2025-07-26 03:34:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `kegiatan_terkait` varchar(255) DEFAULT NULL,
  `kegiatan_id` int(11) DEFAULT NULL,
  `keperluan` varchar(255) DEFAULT NULL,
  `penerima` varchar(255) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengeluaran`
--

INSERT INTO `pengeluaran` (`id`, `tanggal`, `keterangan`, `jumlah`, `kategori_id`, `kegiatan_terkait`, `kegiatan_id`, `keperluan`, `penerima`, `bukti`, `user_id`, `created_at`) VALUES
(1, '2025-03-12', 'Konsumsi Rapat Pengurus', 150000, 5, 'Pentas Seni 2025', 1, 'Konsumsi Rapat', 'Catering XYZ', 'bukti_pengeluaran_1752977369_426.png', 2, '2025-07-17 14:02:02'),
(3, '2025-07-22', 'Keperluan anggota baru OSIS', 700000, 6, 'Lomba 17 Agustus', NULL, 'Pembelian name tag, ID card, tali lanyard', 'Toko Percetakan ID.ID', 'bukti_pengeluaran_1752977288_429.png', 2, '2025-07-19 09:18:45'),
(4, '2025-05-09', 'Perlengkapan Seminar', 200000, 6, 'Lomba 17 Agustus', 2, 'Perlengkapan Seminar', 'Toko DEF', 'bukti_pengeluaran_1752977317_364.png', 2, '2025-07-19 09:18:45'),
(5, '2025-03-15', 'Transportasi Workshop', 150000, 7, 'Study Tour Kelas XII', 3, 'Transportasi Peserta', 'Rental Mobil', 'bukti_pengeluaran_1752977350_258.png', 2, '2025-07-19 09:18:45'),
(16, '2025-04-23', '', 1800000, 4, 'Workshop Fotografi', NULL, 'Perlengkapan Event', 'Toko ABC', 'bukti_pengeluaran_1753357522_939.png', 1, '2025-07-20 03:13:03'),
(17, '2025-04-09', '', 500000, 4, NULL, 16, 'Snack Rapat', 'Toko XYZ', 'bukti_pengeluaran_1753496556_510.png', 1, '2025-07-20 03:13:03'),
(22, '2025-07-14', 'Transportasi 2 hari ke luar kota', 1300000, 7, NULL, 3, 'Sewa bus besar', 'Secret', 'bukti_pengeluaran_1753359882_100.png', 2, '2025-07-24 12:24:42'),
(24, '2025-02-14', 'Snack dan makan siang 50 orang.\r\n', 500000, 5, NULL, 16, 'Konsumsi peserta dan panitia', 'Catering ABCD', 'bukti_pengeluaran_1753499531_208.png', 2, '2025-07-26 03:12:11'),
(25, '2025-06-12', '250 pamflet + 100 undangan hardcopy', 900000, 4, NULL, 1, 'Pembuatan pamflet dan undangan', 'Percetakan Mawar', 'bukti_pengeluaran_1753499788_151.png', 2, '2025-07-26 03:16:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','bendahara','user') NOT NULL DEFAULT 'user',
  `jabatan` varchar(100) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `status` enum('Aktif','Non-aktif') DEFAULT 'Aktif',
  `login_terakhir` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`, `jabatan`, `kelas`, `email`, `no_telp`, `status`, `login_terakhir`) VALUES
(1, 'bendahara.osis', 'admin123', 'Sarah Putri Amelia', 'admin', 'Bendahara OSIS', 'XI PPLG B', 'sarah.putri@smk.belajar.id', '081234567890', 'Aktif', '2025-07-20 17:53:15'),
(2, 'ketua.osis', 'admin123', 'Ahmad Fajar Pratama', 'admin', 'Ketua OSIS', 'XI DPIB A', 'ahmad.fajar@smk.belajar.id', '081234567891', 'Aktif', '2025-08-28 07:04:19'),
(3, 'sekretaris.osis', 'user123', 'Nadia Kusuma Dewi', 'user', 'Sekretaris OSIS', 'XI TKP C', 'nadia.kusuma@smk.belajar.id', '081234567892', 'Aktif', '2025-06-20 09:15:00'),
(4, 'pembina.osis', 'user123', 'Drs. Bambang Suryanto, M.Pd', 'admin', 'Pembina OSIS', 'Guru', 'bambang.suryanto@gmail.com', '081234567893', 'Aktif', '2025-07-20 17:36:51'),
(5, 'wakil.ketua', 'user123', 'Rizki Maulana', 'user', 'Wakil Ketua OSIS', 'XI TOI B', 'rizki.maulana@smk.belajar.id', '081234567894', 'Non-aktif', '2025-07-26 17:46:21'),
(13, 'syaif', '4567', 'Goivani Anendra', 'user', 'anggota', 'XII DPIB A', 'nendra@smk.belajar.id', '543645', 'Aktif', '2025-07-19 10:16:24');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `chart_bulanan`
--
ALTER TABLE `chart_bulanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bulan` (`bulan`);

--
-- Indeks untuk tabel `chart_kategori`
--
ALTER TABLE `chart_kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indeks untuk tabel `histori`
--
ALTER TABLE `histori`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pemasukan`
--
ALTER TABLE `pemasukan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `kegiatan_id` (`kegiatan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `kegiatan_id` (`kegiatan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `chart_bulanan`
--
ALTER TABLE `chart_bulanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `chart_kategori`
--
ALTER TABLE `chart_kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `histori`
--
ALTER TABLE `histori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `pemasukan`
--
ALTER TABLE `pemasukan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `histori`
--
ALTER TABLE `histori`
  ADD CONSTRAINT `histori_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `pemasukan`
--
ALTER TABLE `pemasukan`
  ADD CONSTRAINT `pemasukan_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`),
  ADD CONSTRAINT `pemasukan_ibfk_2` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`),
  ADD CONSTRAINT `pemasukan_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD CONSTRAINT `pengeluaran_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`),
  ADD CONSTRAINT `pengeluaran_ibfk_2` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`),
  ADD CONSTRAINT `pengeluaran_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
