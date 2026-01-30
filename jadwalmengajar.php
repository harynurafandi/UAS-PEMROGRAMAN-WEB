<?php
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal");
}

/* ========== TAMBAH DATA ========== */
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO jadwal_mengajar 
        (id_guru, id_mapel, id_kelas, hari, jam)
        VALUES (
            '$_POST[id_guru]',
            '$_POST[id_mapel]',
            '$_POST[id_kelas]',
            '$_POST[hari]',
            '$_POST[jam]'
        )");
}

/* ========== HAPUS DATA ========== */
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM jadwal_mengajar WHERE id_jadwal='$_GET[hapus]'");
}

/* ========== AMBIL DATA EDIT ========== */
$edit = null;
if (isset($_GET['edit'])) {
    $q = mysqli_query($conn, "SELECT * FROM jadwal_mengajar WHERE id_jadwal='$_GET[edit]'");
    $edit = mysqli_fetch_assoc($q);
}

/* ========== UPDATE DATA ========== */
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE jadwal_mengajar SET
        id_guru='$_POST[id_guru]',
        id_mapel='$_POST[id_mapel]',
        id_kelas='$_POST[id_kelas]',
        hari='$_POST[hari]',
        jam='$_POST[jam]'
        WHERE id_jadwal='$_POST[id]'
    ");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jadwal Mengajar</title>
    <link rel="stylesheet" href="css/jadwalmengajar.css">
</head>
<body>

<h1>DATA JADWAL MENGAJAR</h1>

<!-- ===== FORM INPUT ===== -->
<form method="POST" class="form-box">
    <input type="hidden" name="id" value="<?= $edit['id_jadwal'] ?? '' ?>">

    <input type="number" name="id_guru" placeholder="ID Guru"
        value="<?= $edit['id_guru'] ?? '' ?>" required>

    <input type="number" name="id_mapel" placeholder="ID Mapel"
        value="<?= $edit['id_mapel'] ?? '' ?>" required>

    <input type="number" name="id_kelas" placeholder="ID Kelas"
        value="<?= $edit['id_kelas'] ?? '' ?>" required>

    <input type="text" name="hari" placeholder="Hari"
        value="<?= $edit['hari'] ?? '' ?>" required>

    <input type="time" name="jam"
        value="<?= $edit['jam'] ?? '' ?>" required>

    <?php if ($edit) { ?>
        <button type="submit" name="update">Update</button>
        <a href="jadwal_mengajar.php">Batal</a>
    <?php } else { ?>
        <button type="submit" name="tambah">Tambah</button>
    <?php } ?>
</form>

<!-- ===== TABEL DATA ===== -->
<div class="table-container">
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>ID Guru</th>
            <th>ID Mapel</th>
            <th>ID Kelas</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    $data = mysqli_query($conn, "SELECT * FROM jadwal_mengajar ORDER BY id_jadwal DESC");
    while ($row = mysqli_fetch_assoc($data)) {
    ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['id_guru'] ?></td>
            <td><?= $row['id_mapel'] ?></td>
            <td><?= $row['id_kelas'] ?></td>
            <td><?= $row['hari'] ?></td>
            <td><?= $row['jam'] ?></td>
            <td>
                <a href="?edit=<?= $row['id_jadwal'] ?>">Edit</a> |
                <a href="?hapus=<?= $row['id_jadwal'] ?>"
                   onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>

</body>
</html>
