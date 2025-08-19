<?php
session_start();
include 'db.php';

if ($_SESSION['peran'] != 'guru') {
    header("Location: login.php");
    exit;
}

// --- Logout ---
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// --- Ubah status laporan ---
if (isset($_GET['ubah']) && isset($_GET['status'])) {
    $id_laporan = intval($_GET['ubah']);
    $status     = $_GET['status'];

    $sql_update = "UPDATE Laporan SET status=? WHERE id_laporan=?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("si", $status, $id_laporan);
    $stmt->execute();
}

// --- Hapus laporan ---
if (isset($_GET['hapus'])) {
    $id_laporan = intval($_GET['hapus']);
    $sql_delete = "DELETE FROM Laporan WHERE id_laporan=?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("i", $id_laporan);
    $stmt->execute();
}

// --- Ambil semua laporan ---
$sql = "SELECT Laporan.id_laporan, Pengguna.nama_pengguna, 
               Kategori_Laporan.nama AS kategori, 
               Laporan.deskripsi, Laporan.status, Laporan.tanggal_dibuat
        FROM Laporan
        JOIN Pengguna ON Laporan.id_user = Pengguna.id_user
        JOIN Kategori_Laporan ON Laporan.id_kategori = Kategori_Laporan.id_kategori
        ORDER BY Laporan.tanggal_dibuat DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Panel Admin (Guru)</h2>

    <!-- Tombol Logout -->
    <div style="text-align:right; margin-bottom:15px;">
        <a href="?logout=1" style="color:red; font-weight:bold;">🚪 Logout</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Pelapor</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id_laporan'] ?></td>
            <td><?= $row['nama_pengguna'] ?></td>
            <td><?= $row['kategori'] ?></td>
            <td><?= $row['deskripsi'] ?></td>
            <td><?= $row['status'] ?></td>
            <td><?= $row['tanggal_dibuat'] ?></td>
            <td>
                <?php if ($row['status'] == 'baru') { ?>
                    <a href="?ubah=<?= $row['id_laporan'] ?>&status=diproses">Proses</a> |
                <?php } elseif ($row['status'] == 'diproses') { ?>
                    <a href="?ubah=<?= $row['id_laporan'] ?>&status=selesai">Selesaikan</a> |
                <?php } else { ?>
                    ✅ Selesai |
                <?php } ?>
                <a href="detail_laporan.php?id=<?= $row['id_laporan'] ?>">Detail</a> |
                <a href="?hapus=<?= $row['id_laporan'] ?>" onclick="return confirm('Yakin hapus laporan ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
