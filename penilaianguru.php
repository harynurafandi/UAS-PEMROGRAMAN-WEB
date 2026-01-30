<?php
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// TAMBAH DATA
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO penilaian_guru VALUES (
        NULL,
        '$_POST[id_guru]',
        '$_POST[id_mapel]',
        '$_POST[nilai]'
    )");
}

// HAPUS DATA
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM penilaian_guru WHERE id_penilaian='$_GET[hapus]'");
}

// AMBIL DATA EDIT
$edit = null;
if (isset($_GET['edit'])) {
    $q = mysqli_query($conn, "SELECT * FROM penilaian_guru WHERE id_penilaian='$_GET[edit]'");
    $edit = mysqli_fetch_assoc($q);
}

// UPDATE DATA
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE penilaian_guru SET
        id_guru='$_POST[id_guru]',
        id_mapel='$_POST[id_mapel]',
        nilai='$_POST[nilai]'
        WHERE id_penilaian='$_POST[id_penilaian]'");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penilaian Guru</title>
    <link rel="stylesheet" href="css/penilaian.css">
</head>
<body>

<h2>PENILAIAN GURU</h2>

<!-- FORM -->
<form method="post" class="form-box">
    <input type="hidden" name="id_penilaian" value="<?= $edit['id_penilaian'] ?? '' ?>">

    <input type="number" name="id_guru" placeholder="ID Guru"
        value="<?= $edit['id_guru'] ?? '' ?>" required>

    <input type="number" name="id_mapel" placeholder="ID Mapel"
        value="<?= $edit['id_mapel'] ?? '' ?>" required>

    <input type="number" name="nilai" placeholder="Nilai"
        value="<?= $edit['nilai'] ?? '' ?>" required>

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
        <th>Nilai</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM penilaian_guru");
while ($d = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['id_guru'] ?></td>
    <td><?= $d['id_mapel'] ?></td>
    <td><?= $d['nilai'] ?></td>
    <td>
        <a href="?edit=<?= $d['id_penilaian'] ?>">Edit</a> |
        <a href="?hapus=<?= $d['id_penilaian'] ?>"
           onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
