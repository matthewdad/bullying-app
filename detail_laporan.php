<?php
session_start();
include 'db.php';

if ($_SESSION['peran'] != 'guru') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID laporan tidak ditemukan.");
}

$id_laporan = intval($_GET['id']);

// Ambil detail laporan
$sql = "SELECT Laporan.id_laporan, Pengguna.nama_pengguna, 
               Kategori_Laporan.nama AS kategori, 
               Laporan.deskripsi, Laporan.status, Laporan.tanggal_dibuat
        FROM Laporan
        JOIN Pengguna ON Laporan.id_user = Pengguna.id_user
        JOIN Kategori_Laporan ON Laporan.id_kategori = Kategori_Laporan.id_kategori
        WHERE Laporan.id_laporan = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_laporan);
$stmt->execute();
$laporan = $stmt->get_result()->fetch_assoc();

// Tambah tanggapan guru
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pesan = $_POST['pesan'];
    $user_id = $_SESSION['user_id'];

    $sql_tanggapan = "INSERT INTO Tanggapan (id_laporan, id_user, pesan) VALUES (?, ?, ?)";
    $stmt2 = $conn->prepare($sql_tanggapan);
    $stmt2->bind_param("iis", $id_laporan, $user_id, $pesan);
    $stmt2->execute();
}

// Ambil semua tanggapan
$sql_tanggapan = "SELECT Tanggapan.pesan, Tanggapan.tanggal, Pengguna.nama_pengguna
                  FROM Tanggapan
                  JOIN Pengguna ON Tanggapan.id_user = Pengguna.id_user
                  WHERE Tanggapan.id_laporan = ?
                  ORDER BY Tanggapan.tanggal ASC";
$stmt3 = $conn->prepare($sql_tanggapan);
$stmt3->bind_param("i", $id_laporan);
$stmt3->execute();
$tanggapan = $stmt3->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Detail Laporan</h2>
    <p><b>ID:</b> <?= $laporan['id_laporan'] ?></p>
    <p><b>Pelapor:</b> <?= $laporan['nama_pengguna'] ?></p>
    <p><b>Kategori:</b> <?= $laporan['kategori'] ?></p>
    <p><b>Deskripsi:</b><br><?= nl2br($laporan['deskripsi']) ?></p>
    <p><b>Status:</b> <?= $laporan['status'] ?></p>
    <p><b>Tanggal:</b> <?= $laporan['tanggal_dibuat'] ?></p>

    <hr>
    <h3>Tanggapan Guru</h3>
    <ul>
    <?php while($row = $tanggapan->fetch_assoc()) { ?>
        <li><b><?= $row['nama_pengguna'] ?>:</b> <?= $row['pesan'] ?> (<?= $row['tanggal'] ?>)</li>
    <?php } ?>
    </ul>

    <form method="POST">
        <label>Tulis Tanggapan:</label>
        <textarea name="pesan" rows="3" required></textarea><br>
        <button type="submit">Kirim Tanggapan</button>
    </form>

    <br>
    <a href="admin_panel.php">⬅ Kembali ke Panel Admin</a>
</div>
</body>
</html>
