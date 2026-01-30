<?php
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// TAMBAH
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_mapel'];
    $kategori = $_POST['kategori'];
    mysqli_query($conn, "INSERT INTO mata_pelajaran VALUES (NULL,'$nama','$kategori')");
}

// EDIT
if (isset($_POST['edit'])) {
    $id = $_POST['id_mapel'];
    $nama = $_POST['nama_mapel'];
    $kategori = $_POST['kategori'];
    mysqli_query($conn, "UPDATE mata_pelajaran 
                         SET nama_mapel='$nama', kategori='$kategori' 
                         WHERE id_mapel='$id'");
}

// HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mata_pelajaran WHERE id_mapel='$id'");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Pelajaran</title>
    <link rel="stylesheet" href="css/mapel.css">
</head>
<body>

<h2>MATA PELAJARAN</h2>

<!-- FORM TAMBAH / EDIT -->
<form method="post">
    <input type="hidden" name="id_mapel">
    <input type="text" name="nama_mapel" placeholder="Nama Mata Pelajaran" required>
    <input type="text" name="kategori" placeholder="Kategori" required>
    <button type="submit" name="tambah">Tambah</button>
</form>

<br>

<table border="1" width="100%" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Mata Pelajaran</th>
        <th>Kategori</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM mata_pelajaran");
while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_mapel'] ?></td>
    <td><?= $d['kategori'] ?></td>
    <td>
        <a href="?hapus=<?= $d['id_mapel'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
