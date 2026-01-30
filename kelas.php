<?php
// ================= KONEKSI DATABASE =================
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ================= TAMBAH DATA =================
if (isset($_POST['tambah'])) {
    $nama_kelas = $_POST['nama_kelas'];
    $tingkat = $_POST['tingkat'];

    mysqli_query($conn, "INSERT INTO kelas (nama_kelas, tingkat)
                          VALUES ('$nama_kelas', '$tingkat')");
    header("Location: kelas.php");
}

// ================= UPDATE DATA =================
if (isset($_POST['update'])) {
    $id = $_POST['id_kelas'];
    $nama_kelas = $_POST['nama_kelas'];
    $tingkat = $_POST['tingkat'];

    mysqli_query($conn, "UPDATE kelas SET
                          nama_kelas='$nama_kelas',
                          tingkat='$tingkat'
                          WHERE id_kelas='$id'");
    header("Location: kelas.php");
}

// ================= HAPUS DATA =================
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM kelas WHERE id_kelas='$_GET[hapus]'");
    header("Location: kelas.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kelas</title>
    <link rel="stylesheet" href="css/kelas.css">
</head>
<body>

<h2 align="center">DATA KELAS</h2>

<!-- ================= FORM TAMBAH ================= -->
<form method="POST" align="center">
    <input type="text" name="nama_kelas" placeholder="Nama Kelas" required>
    <input type="number" name="tingkat" placeholder="Tingkat" required>
    <button type="submit" name="tambah">Tambah</button>
</form>

<br>

<!-- ================= TABEL DATA ================= -->
<table border="1" cellpadding="10" cellspacing="0" align="center" width="60%">
    <tr>
        <th>No</th>
        <th>Nama Kelas</th>
        <th>Tingkat</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM kelas ORDER BY id_kelas ASC");
while ($row = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama_kelas'] ?></td>
    <td><?= $row['tingkat'] ?></td>
    <td align="center">
        <!-- FORM EDIT -->
        <form method="POST" style="display:inline;">
            <input type="hidden" name="id_kelas" value="<?= $row['id_kelas'] ?>">
            <input type="text" name="nama_kelas" value="<?= $row['nama_kelas'] ?>" required>
            <input type="number" name="tingkat" value="<?= $row['tingkat'] ?>" required>
            <button type="submit" name="update">Edit</button>
        </form>

        <!-- HAPUS -->
        <a href="?hapus=<?= $row['id_kelas'] ?>"
           onclick="return confirm('Yakin hapus data?')">
            <button>Hapus</button>
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
