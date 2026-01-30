<?php
// ================== KONEKSI DATABASE ==================
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ================== CREATE ==================
if (isset($_POST['simpan'])) {
    $id_guru = $_POST['id_guru'];
    $tanggal = $_POST['tanggal'];
    $status  = $_POST['status'];

    mysqli_query($conn, "INSERT INTO absensi_guru (id_guru, tanggal, status)
                          VALUES ('$id_guru','$tanggal','$status')");
    header("Location: absensiguru.php");
}

// ================== DELETE ==================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM absensi_guru WHERE id_absensi='$id'");
    header("Location: absensiguru.php");
}

// ================== UPDATE ==================
if (isset($_POST['update'])) {
    $id_absensi = $_POST['id_absensi'];
    $id_guru    = $_POST['id_guru'];
    $tanggal    = $_POST['tanggal'];
    $status     = $_POST['status'];

    mysqli_query($conn, "UPDATE absensi_guru SET
        id_guru='$id_guru',
        tanggal='$tanggal',
        status='$status'
        WHERE id_absensi='$id_absensi'");
    header("Location: absensiguru.php");
}

// ================== DATA UNTUK EDIT ==================
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM absensi_guru WHERE id_absensi='$id'"));
}

// ================== QUERY JOIN ==================
$query = "
    SELECT
        ag.id_absensi,
        ag.tanggal,
        ag.status,
        g.id_guru,
        g.nama AS nama_guru
    FROM absensi_guru ag
    JOIN guru g ON ag.id_guru = g.id_guru
    ORDER BY ag.tanggal ASC
";
$result = mysqli_query($conn, $query);

// ================== DATA GURU ==================
$dataGuru = mysqli_query($conn, "SELECT * FROM guru");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Guru</title>
    <link rel="stylesheet" href="css/absensi.css">
</head>
<body>

<div class="container">
    <h2>LAPORAN ABSENSI GURU</h2>

    <!-- FORM CRUD -->
    <form method="post">
        <input type="hidden" name="id_absensi" value="<?= $edit['id_absensi'] ?? '' ?>">

        <label>Guru</label>
        <select name="id_guru" required>
            <option value="">-- Pilih Guru --</option>
            <?php while ($g = mysqli_fetch_assoc($dataGuru)) { ?>
                <option value="<?= $g['id_guru'] ?>"
                    <?= isset($edit) && $edit['id_guru'] == $g['id_guru'] ? 'selected' : '' ?>>
                    <?= $g['nama'] ?>
                </option>
            <?php } ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?= $edit['tanggal'] ?? '' ?>" required>

        <label>Status</label>
        <select name="status" required>
            <?php
            $statusList = ['Hadir','Izin','Sakit','Alpha'];
            foreach ($statusList as $s) {
                $selected = (isset($edit) && $edit['status'] == $s) ? 'selected' : '';
                echo "<option value='$s' $selected>$s</option>";
            }
            ?>
        </select>

        <?php if ($edit) { ?>
            <button type="submit" name="update">Update</button>
        <?php } else { ?>
            <button type="submit" name="simpan">Simpan</button>
        <?php } ?>
    </form>

    <br>

    <!-- TABEL DATA -->
    <table>
        <tr>
            <th>No</th>
            <th>Nama Guru</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_guru']; ?></td>
            <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
            <td><?= $row['status']; ?></td>
            <td>
                <a href="?edit=<?= $row['id_absensi']; ?>">Edit</a> |
                <a href="?hapus=<?= $row['id_absensi']; ?>"
                   onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
