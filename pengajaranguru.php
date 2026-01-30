<?php
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// TAMBAH DATA
if (isset($_POST['tambah'])) {
    $guru  = $_POST['id_guru'];
    $mapel = $_POST['id_mapel'];
    $kelas = $_POST['id_kelas'];

    mysqli_query($conn, "INSERT INTO pengajaran_guru 
        VALUES (NULL, '$guru', '$mapel', '$kelas')");
}

// HAPUS DATA
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pengajaran_guru WHERE id_pengajaran='$id'");
}

// AMBIL DATA EDIT
$edit = null;
if (isset($_GET['edit'])) {
    $q = mysqli_query($conn, "SELECT * FROM pengajaran_guru WHERE id_pengajaran='$_GET[edit]'");
    $edit = mysqli_fetch_assoc($q);
}

// UPDATE DATA
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE pengajaran_guru SET
        id_guru='$_POST[id_guru]',
        id_mapel='$_POST[id_mapel]',
        id_kelas='$_POST[id_kelas]'
        WHERE id_pengajaran='$_POST[id_pengajaran]'");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajaran Guru</title>
    <link rel="stylesheet" href="css/pengajaranguru.css">
</head>
<body>

<h2>DATA PENGAJARAN GURU</h2>

<!-- FORM -->
<form method="post" class="form-box">
    <input type="hidden" name="id_pengajaran" value="<?= $edit['id_pengajaran'] ?? '' ?>">

    <input type="number" name="id_guru" placeholder="ID Guru"
        value="<?= $edit['id_guru'] ?? '' ?>" required>

    <input type="number" name="id_mapel" placeholder="ID Mapel"
        value="<?= $edit['id_mapel'] ?? '' ?>" required>

    <input type="number" name="id_kelas" placeholder="ID Kelas"
        value="<?= $edit['id_kelas'] ?? '' ?>" required>

    <?php if ($edit) { ?>
        <button type="submit" name="update">Update</button>
    <?php } else { ?>
        <button type="submit" name="tambah">Tambah</button>
    <?php } ?>
</form>

<br>

<table>
    <tr>
        <th>No</th>
        <th>ID Guru</th>
        <th>ID Mapel</th>
        <th>ID Kelas</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM pengajaran_guru");
while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['id_guru'] ?></td>
    <td><?= $d['id_mapel'] ?></td>
    <td><?= $d['id_kelas'] ?></td>
    <td>
        <a href="?edit=<?= $d['id_pengajaran'] ?>">Edit</a> |
        <a href="?hapus=<?= $d['id_pengajaran'] ?>"
           onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
