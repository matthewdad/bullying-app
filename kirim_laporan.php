<?php
session_start();
include 'db.php';

if ($_SESSION['peran'] != 'siswa') {
    header("Location: login.php");
    exit;
}

// --- Logout ---
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// --- Simpan laporan baru ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id   = $_SESSION['user_id'];
    $deskripsi = $_POST['deskripsi'];
    $kategori  = $_POST['kategori'];

    $sql = "INSERT INTO Laporan (id_user, id_kategori, deskripsi) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $user_id, $kategori, $deskripsi);

    if ($stmt->execute()) {
        $pesan = "<p class='success'>✅ Laporan berhasil dikirim!</p>";
    } else {
        $pesan = "<p class='error'>❌ Gagal kirim laporan: " . $conn->error . "</p>";
    }
}

// --- Pastikan kategori ada (Verbal, Nonverbal, Keduanya) ---
$conn->query("INSERT IGNORE INTO Kategori_Laporan (id_kategori, nama) VALUES
    (1, 'Verbal'),
    (2, 'Nonverbal'),
    (3, 'Keduanya')
");

// --- Ambil kategori ---
$kategori_query = $conn->query("SELECT * FROM Kategori_Laporan ORDER BY id_kategori ASC");

// --- Ambil laporan siswa ---
$sql_laporan = "SELECT Laporan.id_laporan, Kategori_Laporan.nama AS kategori, 
                       Laporan.deskripsi, Laporan.status, Laporan.tanggal_dibuat
                FROM Laporan
                JOIN Kategori_Laporan ON Laporan.id_kategori = Kategori_Laporan.id_kategori
                WHERE Laporan.id_user = ?
                ORDER BY Laporan.tanggal_dibuat DESC";
$stmt2 = $conn->prepare($sql_laporan);
$stmt2->bind_param("i", $_SESSION['user_id']);
$stmt2->execute();
$laporan_saya = $stmt2->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kirim Laporan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Kirim Laporan Bullying</h2>

    <!-- Tombol Logout -->
    <div style="text-align:right; margin-bottom:15px;">
        <a href="?logout=1" style="color:red; font-weight:bold;">🚪 Logout</a>
    </div>

    <?php if (isset($pesan)) echo $pesan; ?>

    <!-- Form Kirim Laporan -->
    <form method="POST">
        <label for="kategori">Kategori:</label>
        <select name="kategori" id="kategori" required>
            <?php while($row = $kategori_query->fetch_assoc()) { ?>
                <option value="<?= $row['id_kategori'] ?>"><?= $row['nama'] ?></option>
            <?php } ?>
        </select>

        <label for="deskripsi">Deskripsi:</label>
        <textarea name="deskripsi" id="deskripsi" rows="4" required></textarea>

        <button type="submit">Kirim Laporan</button>
    </form>

    <!-- Tabel Laporan Siswa -->
    <h2>Laporan Saya</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Tanggapan Guru</th>
        </tr>
        <?php while($row = $laporan_saya->fetch_assoc()) { 
            // Ambil tanggapan untuk tiap laporan
            $sql_tanggapan = "SELECT Tanggapan.pesan, Tanggapan.tanggal, Pengguna.nama_pengguna
                              FROM Tanggapan
                              JOIN Pengguna ON Tanggapan.id_user = Pengguna.id_user
                              WHERE Tanggapan.id_laporan = ?
                              ORDER BY Tanggapan.tanggal ASC";
            $stmt3 = $conn->prepare($sql_tanggapan);
            $stmt3->bind_param("i", $row['id_laporan']);
            $stmt3->execute();
            $tanggapan = $stmt3->get_result();
        ?>
        <tr>
            <td><?= $row['id_laporan'] ?></td>
            <td><?= $row['kategori'] ?></td>
            <td><?= $row['deskripsi'] ?></td>
            <td><?= $row['status'] ?></td>
            <td><?= $row['tanggal_dibuat'] ?></td>
            <td>
                <?php if ($tanggapan->num_rows > 0) { ?>
                    <ul>
                    <?php while($t = $tanggapan->fetch_assoc()) { ?>
                        <li><b><?= $t['nama_pengguna'] ?>:</b> <?= $t['pesan'] ?> (<?= $t['tanggal'] ?>)</li>
                    <?php } ?>
                    </ul>
                <?php } else { ?>
                    Belum ada tanggapan
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
