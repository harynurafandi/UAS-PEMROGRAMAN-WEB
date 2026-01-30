<?php
// ===============================
// KONEKSI DATABASE
// ===============================
$conn = mysqli_connect("localhost", "root", "", "sekolah");
if (!$conn) {
    die("Koneksi gagal");
}

// ===============================
// TAMBAH DATA
// ===============================
if (isset($_POST['tambah'])) {
    $tahun = $_POST['tahun'];
    mysqli_query($conn, "INSERT INTO tahun_ajaran (tahun) VALUES ('$tahun')");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ===============================
// EDIT DATA
// ===============================
if (isset($_POST['edit'])) {
    $id = $_POST['id_tahun'];
    $tahun = $_POST['tahun'];
    mysqli_query($conn, "UPDATE tahun_ajaran SET tahun='$tahun' WHERE id_tahun='$id'");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ===============================
// HAPUS DATA
// ===============================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tahun_ajaran WHERE id_tahun='$id'");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ===============================
// AMBIL DATA
// ===============================
$data = mysqli_query($conn, "SELECT * FROM tahun_ajaran ORDER BY id_tahun DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Tahun Ajaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        h1 {
            text-align: center;
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type=text] {
            padding: 8px;
            width: 200px;
        }

        button {
            padding: 8px 14px;
            border: none;
            cursor: pointer;
            color: white;
            border-radius: 4px;
        }

        .btn-add { background: #4CAF50; }
        .btn-edit { background: #2196F3; }
        .btn-delete { background: #f44336; }

        table {
            width: 60%;
            margin: auto;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #eee;
        }
    </style>
</head>
<body>

<h1>DATA TAHUN AJARAN</h1>

<!-- FORM TAMBAH -->
<form method="post">
    <input type="text" name="tahun" placeholder="2025/2026" required>
    <button type="submit" name="tambah" class="btn-add">Tambah</button>
</form>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tahun Ajaran</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['tahun'] ?></td>
            <td>
                <!-- EDIT -->
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id_tahun" value="<?= $row['id_tahun'] ?>">
                    <input type="text" name="tahun" value="<?= $row['tahun'] ?>" required>
                    <button type="submit" name="edit" class="btn-edit">Edit</button>
                </form>

                <!-- HAPUS -->
                <a href="?hapus=<?= $row['id_tahun'] ?>" 
                   onclick="return confirm('Yakin hapus data?')">
                    <button class="btn-delete">Hapus</button>
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
