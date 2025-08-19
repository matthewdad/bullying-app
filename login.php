<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['nama_pengguna'];
    $password = $_POST['kata_sandi'];

    $sql = "SELECT * FROM Pengguna WHERE nama_pengguna=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['kata_sandi'])) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['peran']   = $user['peran'];

            if ($user['peran'] == 'guru') {
                header("Location: admin_panel.php");
            } else {
                header("Location: kirim_laporan.php");
            }
            exit;
        } else {
            $pesan = "<p class='error'>❌ Password salah!</p>";
        }
    } else {
        $pesan = "<p class='error'>❌ User tidak ditemukan!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Login</h2>

    <?php if (isset($pesan)) echo $pesan; ?>

    <form method="POST">
        <label>Username:</label>
        <input type="text" name="nama_pengguna" required>

        <label>Password:</label>
        <input type="password" name="kata_sandi" required>

        <button type="submit">Login</button>
    </form>

    <!-- Tombol ke halaman register -->
    <form action="register.php">
        <button type="submit">Belum punya akun? Daftar</button>
    </form>
</div>
</body>
</html>
