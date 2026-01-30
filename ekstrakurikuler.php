<?php
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

/* ================= TAMBAH ================= */
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_ekskul'];
    $hari = $_POST['hari'];
    mysqli_query($conn, "INSERT INTO ekstrakurikuler (nama_ekskul, hari)
                         VALUES ('$nama', '$hari')");
}

/* ================= HAPUS ================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM ekstrakurikuler WHERE id_ekskul='$id'");
}

/* ================= EDIT ================= */
if (isset($_POST['edit'])) {
    $id   = $_POST['id'];
    $nama = $_POST['nama_ekskul'];
    $hari = $_POST['hari'];
    mysqli_query($conn, "UPDATE ekstrakurikuler
                         SET nama_ekskul='$nama', hari='$hari'
                         WHERE id_ekskul='$id'");
}

/* ================= DATA EDIT ================= */
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM ekstrakurikuler WHERE id_ekskul='$id'");
    $editData = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Ekstrakurikuler</title>
    <link rel="stylesheet" href="css/ekstrakurikuler.css">
</head>
<body>

<h1>DATA EKSTRAKURIKULER</h1>

<!-- FORM -->
<form method="POST" class="form-input">
    <input type="hidden" name="id" value="<?= $editData['id_ekskul'] ?? '' ?>">
    <input type="text" name="nama_ekskul"
           placeholder="Nama Ekskul"
           value="<?= $editData['nama_ekskul'] ?? '' ?>" required>
    <input type="text" name="hari"
           placeholder="Hari"
           value="<?= $editData['hari'] ?? '' ?>" required>

    <?php if ($editData) { ?>
        <button type="submit" name="edit" class="btn-edit">Update</button>
    <?php } else { ?>
        <button type="submit" name="tambah" class="btn-add">Tambah</button>
    <?php } ?>
</form>

<!-- TABEL -->
<div class="table-container">
<table>
    <tr>
        <th>No</th>
        <th>Nama Ekskul</th>
        <th>Hari</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $data = mysqli_query($conn, "SELECT * FROM ekstrakurikuler");
    while ($row = mysqli_fetch_assoc($data)) {
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama_ekskul'] ?></td>
        <td><?= $row['hari'] ?></td>
        <td>
            <a href="?edit=<?= $row['id_ekskul'] ?>" class="btn-edit">Edit</a>
            <a href="?hapus=<?= $row['id_ekskul'] ?>"
               class="btn-delete"
               onclick="return confirm('Hapus data?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>
</div>

</body>
</html>
