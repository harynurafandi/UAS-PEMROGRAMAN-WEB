<?php
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal");
}

/* ============ TAMBAH DATA ============ */
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO jabatan_guru (id_guru, jabatan)
        VALUES ('$_POST[id_guru]', '$_POST[jabatan]')");
}

/* ============ HAPUS DATA ============ */
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM jabatan_guru WHERE no='$_GET[hapus]'");
}

/* ============ DATA EDIT ============ */
$edit = null;
if (isset($_GET['edit'])) {
    $q = mysqli_query($conn, "SELECT * FROM jabatan_guru WHERE no='$_GET[edit]'");
    $edit = mysqli_fetch_assoc($q);
}

/* ============ UPDATE DATA ============ */
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE jabatan_guru SET
        id_guru='$_POST[id_guru]',
        jabatan='$_POST[jabatan]'
        WHERE no='$_POST[id]'");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jabatan Guru</title>
    <link rel="stylesheet" href="css/jabatanguru.css">
</head>
<body>

<h1>DATA JABATAN GURU</h1>

<!-- ============ FORM ============ -->
<form method="POST" class="form-box">
    <input type="hidden" name="id" value="<?= $edit['no'] ?? '' ?>">

    <input type="number" name="id_guru" placeholder="ID Guru"
           value="<?= $edit['id_guru'] ?? '' ?>" required>

    <input type="text" name="jabatan" placeholder="Jabatan"
           value="<?= $edit['jabatan'] ?? '' ?>" required>

    <?php if ($edit) { ?>
        <button type="submit" name="update">Update</button>
    <?php } else { ?>
        <button type="submit" name="tambah">Tambah</button>
    <?php } ?>
</form>

<!-- ============ TABEL DATA ============ -->
<div class="table-container">
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>ID Guru</th>
            <th>Jabatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    $data = mysqli_query($conn, "SELECT * FROM jabatan_guru ORDER BY no ASC");
    while ($row = mysqli_fetch_assoc($data)) {
    ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['id_guru'] ?></td>
            <td><?= $row['jabatan'] ?></td>
            <td class="aksi">
                <a class="edit" href="?edit=<?= $row['no'] ?>">Edit</a>
                <a class="hapus"
                   href="?hapus=<?= $row['no'] ?>"
                   onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>

</body>
</html>
