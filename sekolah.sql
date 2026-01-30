-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 30, 2026 at 01:13 PM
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
-- Database: `sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi_guru`
--

CREATE TABLE `absensi_guru` (
  `id_absensi` int(11) NOT NULL,
  `id_guru` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `status` enum('Hadir','Izin','Sakit','Alpha') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi_guru`
--

INSERT INTO `absensi_guru` (`id_absensi`, `id_guru`, `tanggal`, `status`) VALUES
(1, 5, '2025-01-01', 'Alpha'),
(2, 2, '2025-01-02', 'Sakit'),
(3, 2, '2025-01-03', 'Izin'),
(4, 10, '2025-01-04', 'Sakit'),
(5, 5, '2025-01-05', 'Izin'),
(6, 14, '2025-01-06', 'Izin'),
(7, 11, '2025-01-07', 'Alpha'),
(8, 5, '2025-01-08', 'Izin'),
(9, 1, '2025-01-09', 'Hadir'),
(10, 3, '2025-01-10', 'Hadir'),
(11, 14, '2025-01-11', 'Sakit'),
(12, 5, '2025-01-12', 'Sakit'),
(13, 15, '2025-01-13', 'Hadir'),
(14, 13, '2025-01-24', 'Izin'),
(16, 15, '2025-01-26', 'Hadir'),
(17, 13, '2025-01-27', 'Hadir'),
(18, 4, '2025-01-28', 'Hadir'),
(19, 13, '2025-01-29', 'Hadir'),
(20, 15, '2025-01-30', 'Alpha'),
(21, 14, '2025-02-01', 'Izin'),
(22, 8, '2025-02-02', 'Sakit'),
(23, 12, '2025-02-03', 'Sakit'),
(24, 13, '2025-02-04', 'Alpha'),
(25, 15, '2025-02-05', 'Hadir'),
(26, 1, '2025-02-06', 'Hadir'),
(27, 11, '2025-02-07', 'Izin'),
(28, 10, '2025-02-08', 'Alpha'),
(29, 5, '2025-02-09', 'Izin'),
(30, 2, '2025-02-10', 'Alpha'),
(31, 11, '2025-02-11', 'Alpha'),
(32, 2, '2025-02-12', 'Izin'),
(33, 3, '2025-02-13', 'Hadir'),
(34, 15, '2025-02-14', 'Izin'),
(35, 13, '2025-02-15', 'Sakit'),
(36, 15, '2025-02-16', 'Izin'),
(37, 2, '2025-02-17', 'Alpha'),
(38, 15, '2025-02-18', 'Sakit'),
(39, 4, '2025-02-19', 'Izin'),
(40, 13, '2025-02-20', 'Alpha'),
(41, 13, '2025-02-21', 'Izin'),
(42, 8, '2025-02-22', 'Izin'),
(43, 7, '2025-02-23', 'Izin');

-- --------------------------------------------------------

--
-- Table structure for table `ekstrakurikuler`
--

CREATE TABLE `ekstrakurikuler` (
  `id_ekskul` int(11) NOT NULL,
  `nama_ekskul` varchar(50) DEFAULT NULL,
  `hari` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ekstrakurikuler`
--

INSERT INTO `ekstrakurikuler` (`id_ekskul`, `nama_ekskul`, `hari`) VALUES
(1, 'Pramuka', 'Rabu'),
(2, 'Paskibra', 'Rabu'),
(3, 'Futsal', 'Rabu'),
(4, 'Sepak Bola', 'Senin'),
(5, 'Bola Voli', 'Selasa'),
(6, 'Badminton', 'Selasa'),
(7, 'Seni Tari', 'Selasa'),
(8, 'Seni Musik', 'Kamis'),
(9, 'Seni Lukis', 'Kamis'),
(10, 'English Club', 'Jumat'),
(11, 'Thafidz Al-Qur\'an', 'Jumat'),
(12, 'Robotik Dasar', 'Senin'),
(13, 'Kir', 'Kamis'),
(14, 'Pmr', 'Jumat'),
(15, 'Sains Club', 'Selasa');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nip` varchar(20) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  `pendidikan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id_guru`, `nama`, `nip`, `jabatan`, `pendidikan`) VALUES
(1, 'Andi Wijaya', '198700001', 'Guru Mapel', 'S1 Pgsd'),
(2, 'Siti Aminah', '198700002', 'Guru Mapel', 'S1 Mulok'),
(3, 'Budi Santoso', '198700003', 'Guru Mapel', 'S1 Pjok'),
(4, 'Lina Martina', '198700004', 'Wali Kelas', 'S1 Pai'),
(5, 'Rudi Hartono', '198700005', 'Wali Kelas', 'S1 Matematika'),
(6, 'Dewi Purnama', '198700006', 'Guru Mapel', 'S1 Pgsd'),
(7, 'Wawan Kurnia', '198700007', 'Guru Kelas', 'S1 Ips'),
(8, 'Rika Lestari', '198700008', 'Guru Kelas', 'S1 Ipa'),
(9, 'Joko Priyono', '198700009', 'Guru Kelas', 'S1 Pjok'),
(10, 'Nur Aisyah', '198700010', 'Wali Kelas', 'S1 Pai'),
(11, 'Rudi Gunawan', '198700011', 'Wali Kelas', 'S1 Ips'),
(12, 'Anjelita', '198700012', 'Guru Mapel', 'S1 Pjok'),
(13, 'Julian Anugerah', '198700013', 'Wali Kelas', 'S1 Pjok'),
(14, 'Rahmawati', '198700014', 'Wali Kelas', 'S1 Seni'),
(15, 'Eva Raihana', '198700015', 'Guru Kelas', 'S1?Bahasa?Indo');

-- --------------------------------------------------------

--
-- Table structure for table `jabatan_guru`
--

CREATE TABLE `jabatan_guru` (
  `no` int(11) NOT NULL,
  `id_guru` int(11) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jabatan_guru`
--

INSERT INTO `jabatan_guru` (`no`, `id_guru`, `jabatan`) VALUES
(1, 1, 'Kepala Sekolah'),
(2, 2, 'Koordinator'),
(3, 3, 'Guru Kelas'),
(4, 4, 'Guru Kelas'),
(5, 5, 'Guru Mapel'),
(6, 6, 'Guru Mapel'),
(7, 7, 'Guru Mapel'),
(8, 8, 'Wali Kelas'),
(9, 9, 'Wali Kelas'),
(10, 10, 'Wali Kelas'),
(11, 11, 'Guru Mapel'),
(12, 12, 'Guru Mapel'),
(13, 13, 'Guru Kelas'),
(14, 14, 'Guru Kelas'),
(15, 15, 'Guru Mapel');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_mengajar`
--

CREATE TABLE `jadwal_mengajar` (
  `id_jadwal` int(11) NOT NULL,
  `id_guru` int(11) DEFAULT NULL,
  `id_mapel` int(11) DEFAULT NULL,
  `id_kelas` int(11) DEFAULT NULL,
  `hari` varchar(20) DEFAULT NULL,
  `jam` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal_mengajar`
--

INSERT INTO `jadwal_mengajar` (`id_jadwal`, `id_guru`, `id_mapel`, `id_kelas`, `hari`, `jam`) VALUES
(1, 2, 3, 3, 'Selasa', '09:00:00'),
(2, 7, 2, 9, 'Senin', '11:00:00'),
(3, 6, 10, 7, 'Rabu', '08:00:00'),
(4, 1, 8, 6, 'Selasa', '08:00:00'),
(5, 15, 9, 8, 'Rabu', '11:00:00'),
(6, 4, 12, 7, 'Jumat', '11:00:00'),
(7, 5, 8, 9, 'Jumat', '10:00:00'),
(8, 13, 11, 1, 'Rabu', '09:00:00'),
(9, 8, 4, 1, 'Jumat', '07:00:00'),
(10, 6, 9, 4, 'Rabu', '08:00:00'),
(11, 9, 13, 5, 'Kamis', '09:00:00'),
(12, 6, 7, 2, 'Jumat', '11:00:00'),
(13, 11, 14, 4, 'Rabu', '08:00:00'),
(14, 8, 5, 2, 'Rabu', '07:00:00'),
(15, 11, 8, 6, 'Jumat', '10:00:00'),
(16, 2, 5, 5, 'Jumat', '09:00:00'),
(17, 1, 6, 4, 'Selasa', '11:00:00'),
(18, 8, 11, 9, 'Selasa', '11:00:00'),
(19, 8, 1, 4, 'Rabu', '09:00:00'),
(20, 10, 9, 3, 'Selasa', '08:00:00'),
(21, 7, 8, 3, 'Jumat', '09:00:00'),
(22, 12, 2, 8, 'Jumat', '10:00:00'),
(23, 2, 6, 9, 'Jumat', '07:00:00'),
(24, 7, 6, 5, 'Selasa', '07:00:00'),
(25, 1, 1, 3, 'Senin', '11:00:00'),
(26, 14, 14, 7, 'Kamis', '08:00:00'),
(27, 1, 12, 8, 'Kamis', '07:00:00'),
(28, 2, 11, 9, 'Senin', '08:00:00'),
(29, 14, 1, 2, 'Selasa', '07:00:00'),
(30, 3, 4, 1, 'Rabu', '11:00:00'),
(31, 7, 10, 15, 'Kamis', '07:00:00'),
(32, 12, 4, 6, 'Kamis', '08:00:00'),
(33, 3, 1, 9, 'Jumat', '10:00:00'),
(34, 13, 12, 7, 'Selasa', '07:00:00'),
(35, 3, 1, 2, 'Kamis', '07:00:00'),
(36, 5, 2, 9, 'Kamis', '11:00:00'),
(37, 2, 5, 6, 'Kamis', '10:00:00'),
(38, 15, 6, 3, 'Kamis', '08:00:00'),
(39, 10, 8, 7, 'Rabu', '10:00:00'),
(40, 2, 12, 6, 'Jumat', '11:00:00'),
(41, 6, 7, 4, 'Kamis', '09:00:00'),
(42, 15, 9, 9, 'Rabu', '08:00:00'),
(43, 4, 11, 7, 'Senin', '08:00:00'),
(44, 4, 14, 6, 'Rabu', '07:00:00'),
(45, 12, 2, 5, 'Selasa', '09:00:00'),
(46, 14, 14, 2, 'Selasa', '08:00:00'),
(47, 4, 8, 9, 'Senin', '10:00:00'),
(48, 7, 2, 8, 'Selasa', '11:00:00'),
(49, 7, 14, 3, 'Kamis', '09:00:00'),
(50, 9, 15, 8, 'Jumat', '10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(50) DEFAULT NULL,
  `tingkat` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `tingkat`) VALUES
(1, 'Kelas 1A', 1),
(2, 'Kelas 1B', 1),
(3, 'Kelas 2A', 2),
(4, 'Kelas 2B', 2),
(5, 'Kelas 3A', 3),
(6, 'Kelas 3B', 3),
(7, 'Kelas 4A', 4),
(8, 'Kelas 4B', 4),
(9, 'Kelas 5A', 5),
(10, 'Kelas 5B', 5),
(11, 'Kelas 6A', 6),
(12, 'Kelas 6B', 6),
(13, 'Kelas 7A', 7),
(14, 'Kelas 8A', 8),
(15, 'Kelas 9A', 9);

-- --------------------------------------------------------

--
-- Table structure for table `mata_pelajaran`
--

CREATE TABLE `mata_pelajaran` (
  `id_mapel` int(11) NOT NULL,
  `nama_mapel` varchar(100) DEFAULT NULL,
  `kategori` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mata_pelajaran`
--

INSERT INTO `mata_pelajaran` (`id_mapel`, `nama_mapel`, `kategori`) VALUES
(1, 'Matematika', 'Wajib'),
(2, 'Bahasa Indonesia', 'Wajib'),
(3, 'Ipa', 'Wajib'),
(4, 'Ips', 'Wajib'),
(5, 'Pjok', 'Wajib'),
(6, 'Agama', 'Wajib'),
(7, 'Seni Budaya', 'Wajib'),
(8, 'Bahasa Inggris', 'Wajib'),
(9, 'Sejarah', 'Wajib'),
(10, 'Fisika', 'Wajib'),
(11, 'Kimia', 'Wajib'),
(12, 'Ekonomi', 'Wajib'),
(13, 'Ppkn', 'Wajib'),
(14, 'P5', 'Wajib'),
(15, 'Sejarah Peminnatan', 'Wajib');

-- --------------------------------------------------------

--
-- Table structure for table `pengajaran_guru`
--

CREATE TABLE `pengajaran_guru` (
  `id_pengajaran` int(11) NOT NULL,
  `id_guru` int(11) DEFAULT NULL,
  `id_mapel` int(11) DEFAULT NULL,
  `id_kelas` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajaran_guru`
--

INSERT INTO `pengajaran_guru` (`id_pengajaran`, `id_guru`, `id_mapel`, `id_kelas`) VALUES
(1, 6, 14, 1),
(2, 8, 11, 2),
(3, 7, 7, 3),
(4, 8, 10, 4),
(5, 1, 8, 5),
(6, 9, 1, 6),
(7, 2, 9, 7),
(8, 14, 12, 8),
(9, 3, 13, 9),
(10, 1, 13, 10),
(11, 12, 14, 11),
(12, 14, 10, 12),
(13, 15, 8, 13),
(14, 10, 9, 14),
(15, 9, 13, 15),
(16, 10, 9, 2),
(17, 2, 12, 8),
(18, 13, 4, 4),
(19, 14, 2, 1),
(20, 9, 11, 1),
(21, 2, 9, 5),
(22, 3, 10, 8),
(23, 4, 5, 9),
(24, 15, 1, 3),
(25, 3, 3, 3),
(26, 12, 3, 5),
(27, 11, 15, 7),
(28, 14, 3, 7),
(29, 15, 13, 5),
(30, 7, 1, 5),
(31, 5, 4, 2),
(32, 8, 2, 2),
(33, 6, 6, 6),
(34, 7, 12, 6),
(35, 1, 2, 6),
(36, 6, 11, 5),
(37, 10, 15, 2),
(38, 1, 7, 1),
(39, 5, 5, 1),
(40, 6, 3, 6),
(41, 2, 4, 7),
(42, 3, 13, 8),
(43, 11, 7, 9),
(44, 8, 2, 6),
(45, 9, 6, 5),
(46, 2, 4, 5),
(47, 14, 13, 4),
(48, 9, 13, 2),
(49, 8, 11, 1),
(50, 1, 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `penilaian_guru`
--

CREATE TABLE `penilaian_guru` (
  `id_penilaian` int(11) NOT NULL,
  `id_guru` int(11) DEFAULT NULL,
  `id_mapel` int(11) DEFAULT NULL,
  `nilai` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penilaian_guru`
--

INSERT INTO `penilaian_guru` (`id_penilaian`, `id_guru`, `id_mapel`, `nilai`) VALUES
(1, 14, 12, 80),
(2, 2, 7, 79),
(3, 11, 1, 70),
(4, 9, 6, 80),
(5, 6, 10, 76),
(6, 14, 4, 90),
(7, 12, 15, 83),
(8, 8, 13, 86),
(9, 8, 13, 80),
(10, 8, 14, 79),
(11, 11, 9, 98),
(12, 10, 14, 84),
(13, 15, 9, 78),
(14, 15, 13, 83),
(15, 15, 2, 80),
(16, 9, 13, 88),
(17, 13, 9, 73),
(18, 9, 8, 95),
(19, 13, 8, 73),
(20, 7, 4, 92),
(21, 4, 8, 89),
(22, 8, 5, 82),
(23, 3, 8, 74),
(24, 15, 1, 85),
(25, 1, 10, 86),
(26, 8, 15, 74),
(27, 4, 1, 89),
(28, 14, 5, 91),
(29, 12, 13, 82),
(30, 4, 1, 81),
(31, 5, 3, 91),
(32, 2, 15, 73),
(33, 15, 8, 88),
(34, 5, 14, 86),
(35, 5, 15, 73),
(36, 11, 9, 85),
(37, 13, 10, 80),
(38, 3, 2, 81),
(39, 3, 9, 98),
(40, 12, 4, 70),
(41, 13, 15, 88),
(42, 9, 7, 78),
(43, 10, 15, 97),
(44, 5, 5, 72),
(45, 12, 11, 77),
(46, 14, 5, 98),
(47, 15, 6, 78),
(48, 11, 13, 87),
(49, 3, 5, 88),
(50, 7, 9, 71);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_kelas_ajar`
--

CREATE TABLE `riwayat_kelas_ajar` (
  `id_riwayat` int(11) NOT NULL,
  `id_guru` int(11) DEFAULT NULL,
  `id_kelas` int(11) DEFAULT NULL,
  `id_tahun` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_kelas_ajar`
--

INSERT INTO `riwayat_kelas_ajar` (`id_riwayat`, `id_guru`, `id_kelas`, `id_tahun`) VALUES
(1, 10, 2, 1),
(2, 5, 1, 1),
(3, 3, 4, 1),
(4, 11, 4, 1),
(5, 2, 1, 1),
(6, 6, 4, 1),
(7, 2, 5, 1),
(8, 2, 7, 1),
(9, 14, 9, 1),
(10, 4, 6, 1),
(11, 1, 8, 1),
(12, 12, 6, 1),
(13, 14, 8, 1),
(14, 1, 8, 1),
(15, 11, 3, 1),
(16, 11, 7, 1),
(17, 5, 5, 1),
(18, 3, 3, 1),
(19, 6, 8, 1),
(20, 5, 1, 1),
(21, 13, 1, 1),
(22, 9, 2, 1),
(23, 3, 1, 1),
(24, 2, 5, 1),
(25, 13, 2, 1),
(26, 10, 8, 1),
(27, 5, 7, 1),
(28, 8, 2, 1),
(29, 1, 8, 1),
(30, 14, 2, 1),
(31, 9, 8, 1),
(32, 10, 5, 1),
(33, 9, 6, 1),
(34, 8, 4, 1),
(35, 2, 2, 1),
(36, 14, 8, 1),
(37, 11, 3, 1),
(38, 12, 3, 1),
(39, 4, 7, 1),
(40, 3, 7, 1),
(41, 2, 5, 1),
(42, 15, 5, 1),
(43, 13, 4, 1),
(44, 15, 3, 1),
(45, 11, 6, 1),
(46, 11, 5, 1),
(47, 3, 2, 1),
(48, 6, 8, 1),
(49, 10, 3, 1),
(50, 15, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

CREATE TABLE `ruangan` (
  `id_ruangan` int(11) NOT NULL,
  `nama_ruang` varchar(50) DEFAULT NULL,
  `kapasitas` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`id_ruangan`, `nama_ruang`, `kapasitas`) VALUES
(1, 'Ruang A', 40),
(2, 'Ruang B', 20),
(3, 'Ruang A', 20),
(4, 'Ruang B', 25),
(5, 'Ruang A', 25),
(6, 'Ruang B', 38),
(7, 'Ruang A', 29),
(8, 'Ruang B', 33),
(9, 'Ruang A', 28),
(10, 'Ruang B', 31),
(11, 'Ruang A', 23),
(12, 'Ruang B', 26),
(13, 'Ruang A', 34),
(14, 'Ruang B', 20),
(15, 'Ruang A', 34);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nis` varchar(20) DEFAULT NULL,
  `id_kelas` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nama`, `nis`, `id_kelas`) VALUES
(1, 'Ahmad Fauzan', '202300001', 9),
(2, 'Dinda Putri', '202300002', 2),
(3, 'Rizky Maulana', '202300003', 2),
(4, 'Salsa Nuraini', '202300004', 9),
(5, 'Bagus Firmansyah', '202300005', 1),
(6, 'Melly Arviani', '202300006', 1),
(7, 'Farhan Akbar', '202300007', 1),
(8, 'Putri Ayu', '202300008', 1),
(9, 'Kevin Brian', '202300009', 3),
(10, 'Laila Salsabila', '202300010', 9),
(11, 'Boy William', '202300011', 1),
(12, 'Ivan Gunawan', '202300012', 1),
(13, 'Irfan Hakim', '202300013', 9),
(14, 'Rina Maulana', '202300014', 3),
(15, 'Efendi Jaya', '202300015', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tahun_ajaran`
--

CREATE TABLE `tahun_ajaran` (
  `id_tahun` int(11) NOT NULL,
  `tahun` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tahun_ajaran`
--

INSERT INTO `tahun_ajaran` (`id_tahun`, `tahun`) VALUES
(1, '2024/2025'),
(2, '2024/2025'),
(3, '2024/2025'),
(4, '2024/2025'),
(5, '2024/2025'),
(6, '2024/2025'),
(7, '2024/2025'),
(8, '2024/2025'),
(9, '2024/2025'),
(10, '2024/2025'),
(11, '2024/2025'),
(12, '2024/2025'),
(13, '2024/2025'),
(14, '2024/2025'),
(15, '2024/2025');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi_guru`
--
ALTER TABLE `absensi_guru`
  ADD PRIMARY KEY (`id_absensi`),
  ADD KEY `id_guru` (`id_guru`);

--
-- Indexes for table `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  ADD PRIMARY KEY (`id_ekskul`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`);

--
-- Indexes for table `jabatan_guru`
--
ALTER TABLE `jabatan_guru`
  ADD PRIMARY KEY (`no`);

--
-- Indexes for table `jadwal_mengajar`
--
ALTER TABLE `jadwal_mengajar`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_mapel` (`id_mapel`),
  ADD KEY `id_kelas` (`id_kelas`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indexes for table `pengajaran_guru`
--
ALTER TABLE `pengajaran_guru`
  ADD PRIMARY KEY (`id_pengajaran`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_mapel` (`id_mapel`),
  ADD KEY `id_kelas` (`id_kelas`);

--
-- Indexes for table `penilaian_guru`
--
ALTER TABLE `penilaian_guru`
  ADD PRIMARY KEY (`id_penilaian`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_mapel` (`id_mapel`);

--
-- Indexes for table `riwayat_kelas_ajar`
--
ALTER TABLE `riwayat_kelas_ajar`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_kelas` (`id_kelas`),
  ADD KEY `id_tahun` (`id_tahun`);

--
-- Indexes for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id_ruangan`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD KEY `fk_siswa_kelas` (`id_kelas`);

--
-- Indexes for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  ADD PRIMARY KEY (`id_tahun`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi_guru`
--
ALTER TABLE `absensi_guru`
  MODIFY `id_absensi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  MODIFY `id_ekskul` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `jabatan_guru`
--
ALTER TABLE `jabatan_guru`
  MODIFY `no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `jadwal_mengajar`
--
ALTER TABLE `jadwal_mengajar`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  MODIFY `id_mapel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pengajaran_guru`
--
ALTER TABLE `pengajaran_guru`
  MODIFY `id_pengajaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `penilaian_guru`
--
ALTER TABLE `penilaian_guru`
  MODIFY `id_penilaian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `riwayat_kelas_ajar`
--
ALTER TABLE `riwayat_kelas_ajar`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id_ruangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  MODIFY `id_tahun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi_guru`
--
ALTER TABLE `absensi_guru`
  ADD CONSTRAINT `absensi_guru_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`);

--
-- Constraints for table `jadwal_mengajar`
--
ALTER TABLE `jadwal_mengajar`
  ADD CONSTRAINT `jadwal_mengajar_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`),
  ADD CONSTRAINT `jadwal_mengajar_ibfk_2` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`),
  ADD CONSTRAINT `jadwal_mengajar_ibfk_3` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`);

--
-- Constraints for table `pengajaran_guru`
--
ALTER TABLE `pengajaran_guru`
  ADD CONSTRAINT `pengajaran_guru_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`),
  ADD CONSTRAINT `pengajaran_guru_ibfk_2` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`),
  ADD CONSTRAINT `pengajaran_guru_ibfk_3` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`);

--
-- Constraints for table `penilaian_guru`
--
ALTER TABLE `penilaian_guru`
  ADD CONSTRAINT `penilaian_guru_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`),
  ADD CONSTRAINT `penilaian_guru_ibfk_2` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`);

--
-- Constraints for table `riwayat_kelas_ajar`
--
ALTER TABLE `riwayat_kelas_ajar`
  ADD CONSTRAINT `riwayat_kelas_ajar_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`),
  ADD CONSTRAINT `riwayat_kelas_ajar_ibfk_2` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`),
  ADD CONSTRAINT `riwayat_kelas_ajar_ibfk_3` FOREIGN KEY (`id_tahun`) REFERENCES `tahun_ajaran` (`id_tahun`);

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
