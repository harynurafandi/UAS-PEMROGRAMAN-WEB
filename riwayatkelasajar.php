<?php
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

/* ================= TAMBAH DATA ================= */
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO riwayat_kelas_ajar VALUES (
        NULL,
        '$_POST[id_guru]',
        '$_POST[id_kelas]',
        '$_POST[id_tahun]'
    )");
}

/* ================= HAPUS DATA ================= */
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM riwayat_kelas_ajar 
        WHERE id_riwayat='$_GET[hapus]'");
}

/* ================= AMBIL DATA EDIT ================= */
$edit = null;
if (isset($_GET['edit'])) {
    $q = mysqli_query($conn, "SELECT * FROM riwayat_kelas_ajar 
        WHERE id_riwayat='$_GET[edit]'");
    $edit = mysqli_fetch_assoc($q);
}

/* ================= UPDATE DATA ================= */
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE riwayat_kelas_ajar SET
        id_guru='$_POST[id_guru]',
        id_kelas='$_POST[id_kelas]',
        id_tahun='$_POST[id_tahun]'
        WHERE id_riwayat='$_POST[id_riwayat]'");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Kelas Ajar</title>
    <link rel="stylesheet" href="css/riwayat.css">
</head>
<body>

<h2>RIWAYAT KELAS AJAR</h2>

<!-- FORM -->
<form method="post">
    <input type="hidden" name="id_riwayat"
        value="<?= $edit['id_riwayat'] ?? '' ?>">

    <input type="number" name="id_guru" placeholder="ID Guru"
        value="<?= $edit['id_guru'] ?? '' ?>" required>

    <input type="number" name="id_kelas" placeholder="ID Kelas"
        value="<?= $edit['id_kelas'] ?? '' ?>" required>

    <input type="number" name="id_tahun" placeholder="ID Tahun Ajar"
        value="<?= $edit['id_tahun'] ?? '' ?>" required>

    <?php if ($edit) { ?>
        <button type="submit" name="update">Update</button>
    <?php } else { ?>
        <button type="submit" name="tambah">Tambah</button>
    <?php } ?>
</form>

<br>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>ID Guru</th>
        <th>ID Kelas</th>
        <th>ID Tahun</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM riwayat_kelas_ajar");
while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['id_guru'] ?></td>
    <td><?= $d['id_kelas'] ?></td>
    <td><?= $d['id_tahun'] ?></td>
    <td>
        <a href="?edit=<?= $d['id_riwayat'] ?>">Edit</a> |
        <a href="?hapus=<?= $d['id_riwayat'] ?>"
           onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
