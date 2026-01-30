<?php
/* ================== KONEKSI DATABASE ================== */
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi database gagal");
}

/* ================== HITUNG DATA ================== */
$total_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT id_siswa FROM siswa"));
$total_guru  = mysqli_num_rows(mysqli_query($conn, "SELECT id_guru FROM guru"));
$total_mapel = mysqli_num_rows(mysqli_query($conn, "SELECT id_mapel FROM mata_pelajaran"));

$total_absensi  = mysqli_num_rows(mysqli_query($conn, "SELECT id_absensi FROM absensi_guru"));
$total_jadwal   = mysqli_num_rows(mysqli_query($conn, "SELECT id_jadwal FROM jadwal_mengajar"));
$total_penilaian= mysqli_num_rows(mysqli_query($conn, "SELECT id_penilaian FROM penilaian_guru"));

$total_transaksi = $total_absensi + $total_jadwal + $total_penilaian;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sistem Sekolah</title>
    <link rel="stylesheet" href="css/das.css">
</head>
<body>

<div class="navbar">
    Dashboard Sistem Informasi Sekolah
</div>

<div class="container">

    <div class="hero">
        <h1>Selamat Datang 👋</h1>
        <p>Sistem Informasi Sekolah</p>

        <div class="stats">
            <div class="stat-card">
                <h2><?= $total_siswa ?></h2>
                <p>Total Siswa</p>
            </div>
            <div class="stat-card">
                <h2><?= $total_guru ?></h2>
                <p>Total Guru</p>
            </div>
            <div class="stat-card">
                <h2><?= $total_mapel ?></h2>
                <p>Total Mata Pelajaran</p>
            </div>
            <div class="stat-card">
                <h2><?= $total_transaksi ?></h2>
                <p>Total Transaksi</p>
            </div>
        </div>
    </div>

    <h2 class="section-title">Master Data</h2>
    <div class="menu-grid">
        <a href="guru.php">Guru</a>
        <a href="siswa.php">Siswa</a>
        <a href="mapel.php">Mata Pelajaran</a>
        <a href="kelas.php">Kelas</a>
        <a href="ruangan.php">Ruangan</a>
        <a href="tahunajaran.php">Tahun Ajaran</a>
        <a href="jabatanguru.php">Jabatan Guru</a>
        <a href="ekstrakurikuler.php">Ekstrakurikuler</a>
    </div>

    <h2 class="section-title">Transaksi</h2>
    <div class="menu-grid">
        <a href="jadwalmengajar.php">Jadwal Mengajar</a>
        <a href="absensiguru.php">Absensi Guru</a>
        <a href="pengajaranguru.php">Pengajaran Guru</a>
        <a href="riwayatkelasajar.php">Riwayat Kelas Ajar</a>
        <a href="penilaianguru.php">Penilaian Guru</a>
    </div>

</div>

<div class="footer">
    Dashboard Sekolah
</div>

</body>
</html>
