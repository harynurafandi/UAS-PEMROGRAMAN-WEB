<?php
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal");
}

/* ============ TAMBAH DATA ============ */
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO guru (nama, nip, jabatan, pendidikan)
        VALUES (
            '$_POST[nama]',
            '$_POST[nip]',
            '$_POST[jabatan]',
            '$_POST[pendidikan]'
        )");
}

/* ============ HAPUS DATA ============ */
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM guru WHERE id_guru='$_GET[hapus]'");
}

/* ============ DATA EDIT ============ */
$edit = null;
if (isset($_GET['edit'])) {
    $q = mysqli_query($conn, "SELECT * FROM guru WHERE id_guru='$_GET[edit]'");
    $edit = mysqli_fetch_assoc($q);
}

/* ============ UPDATE DATA ============ */
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE guru SET
        nama='$_POST[nama]',
        nip='$_POST[nip]',
        jabatan='$_POST[jabatan]',
        pendidikan='$_POST[pendidikan]'
        WHERE id_guru='$_POST[id]'");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Guru</title>
    <link rel="stylesheet" href="css/guru.css">
</head>
<body>

<h1>DATA GURU</h1>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>Jabatan</th>
            <th>Pendidikan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    $data = mysqli_query($conn, "SELECT * FROM guru");
    while ($row = mysqli_fetch_assoc($data)) {
    ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['nip'] ?></td>
            <td><?= $row['jabatan'] ?></td>
            <td><?= $row['pendidikan'] ?></td>
            <td class="aksi">
                <a class="btn edit" href="?edit=<?= $row['id_guru'] ?>">Edit</a>
                <a class="btn hapus"
                   href="?hapus=<?= $row['id_guru'] ?>"
                   onclick="return confirm('Hapus data guru?')">Hapus</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<h2><?= $edit ? "Edit Data Guru" : "Tambah Data Guru" ?></h2>

<form method="POST" class="form-box">
    <input type="hidden" name="id" value="<?= $edit['id_guru'] ?? '' ?>">
    <input type="text" name="nama" placeholder="Nama Guru"
           value="<?= $edit['nama'] ?? '' ?>" required>
    <input type="text" name="nip" placeholder="NIP"
           value="<?= $edit['nip'] ?? '' ?>" required>
    <input type="text" name="jabatan" placeholder="Jabatan"
           value="<?= $edit['jabatan'] ?? '' ?>" required>
    <input type="text" name="pendidikan" placeholder="Pendidikan"
           value="<?= $edit['pendidikan'] ?? '' ?>" required>

    <?php if ($edit) { ?>
        <button type="submit" name="update">Update</button>
    <?php } else { ?>
        <button type="submit" name="tambah">Tambah</button>
    <?php } ?>
</form>

</body>
</html>
