<?php
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

/* ================= TAMBAH DATA ================= */
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO ruangan VALUES (
        NULL,
        '$_POST[nama_ruang]',
        '$_POST[kapasitas]'
    )");
}

/* ================= HAPUS DATA ================= */
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM ruangan 
        WHERE id_ruangan='$_GET[hapus]'");
}

/* ================= AMBIL DATA EDIT ================= */
$edit = null;
if (isset($_GET['edit'])) {
    $q = mysqli_query($conn, "SELECT * FROM ruangan 
        WHERE id_ruangan='$_GET[edit]'");
    $edit = mysqli_fetch_assoc($q);
}

/* ================= UPDATE DATA ================= */
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE ruangan SET
        nama_ruang='$_POST[nama_ruang]',
        kapasitas='$_POST[kapasitas]'
        WHERE id_ruangan='$_POST[id_ruangan]'");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Ruangan</title>
    <link rel="stylesheet" href="css/ruangan.css">
</head>
<body>

<h2>DATA RUANGAN</h2>

<!-- FORM INPUT -->
<form method="post">
    <input type="hidden" name="id_ruangan"
        value="<?= $edit['id_ruangan'] ?? '' ?>">

    <input type="text" name="nama_ruang"
        placeholder="Nama Ruangan"
        value="<?= $edit['nama_ruang'] ?? '' ?>" required>

    <input type="number" name="kapasitas"
        placeholder="Kapasitas"
        value="<?= $edit['kapasitas'] ?? '' ?>" required>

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
        <th>Nama Ruang</th>
        <th>Kapasitas</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM ruangan");
while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_ruang'] ?></td>
    <td><?= $d['kapasitas'] ?></td>
    <td>
        <a href="?edit=<?= $d['id_ruangan'] ?>">Edit</a> |
        <a href="?hapus=<?= $d['id_ruangan'] ?>"
           onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
