<?php
// ===============================
// KONEKSI DATABASE
// ===============================
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal");
}

// ===============================
// TAMBAH DATA
// ===============================
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $nis = $_POST['nis'];
    $id_kelas = $_POST['id_kelas'];

    mysqli_query($conn, "INSERT INTO siswa VALUES (NULL,'$nama','$nis','$id_kelas')");
    header("Location: siswa.php");
}

// ===============================
// EDIT DATA
// ===============================
if (isset($_POST['edit'])) {
    $id = $_POST['id_siswa'];
    $nama = $_POST['nama'];
    $nis = $_POST['nis'];
    $id_kelas = $_POST['id_kelas'];

    mysqli_query($conn, "UPDATE siswa SET 
        nama='$nama',
        nis='$nis',
        id_kelas='$id_kelas'
        WHERE id_siswa='$id'");
    header("Location: siswa.php");
}

// ===============================
// HAPUS DATA
// ===============================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM siswa WHERE id_siswa='$id'");
    header("Location: siswa.php");
}

// ===============================
// AMBIL DATA
// ===============================
$data = mysqli_query($conn, "SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
</head>
<body>

<h1>DATA SISWA</h1>

<!-- ================= FORM TAMBAH ================= -->
<h3>Tambah Data</h3>
<form method="post">
    Nama: <input type="text" name="nama" required>
    NIS: <input type="text" name="nis" required>
    ID Kelas: <input type="number" name="id_kelas" required>
    <button type="submit" name="tambah">Tambah</button>
</form>

<br>

<table border="1" cellpadding="8">
<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>NIS</th>
    <th>ID Kelas</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['nis'] ?></td>
    <td><?= $row['id_kelas'] ?></td>
    <td>
        <!-- FORM EDIT -->
        <form method="post" style="display:inline;">
            <input type="hidden" name="id_siswa" value="<?= $row['id_siswa'] ?>">
            <input type="text" name="nama" value="<?= $row['nama'] ?>" required>
            <input type="text" name="nis" value="<?= $row['nis'] ?>" required>
            <input type="number" name="id_kelas" value="<?= $row['id_kelas'] ?>" required>
            <button type="submit" name="edit">Edit</button>
        </form>

        <!-- HAPUS -->
        <a href="?hapus=<?= $row['id_siswa'] ?>" onclick="return confirm('Hapus data?')">
            <button>Hapus</button>
        </a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</body>
</html>
