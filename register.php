<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['nama_pengguna'];
    $password = $_POST['kata_sandi'];
    $peran    = $_POST['peran']; // siswa atau guru

    // hash password biar aman
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO Pengguna (nama_pengguna, kata_sandi, peran) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $hashed_password, $peran);

    if ($stmt->execute()) {
        echo "<p class='success'>✅ Registrasi berhasil! Silakan <a href='login.php'>login</a></p>";
    } else {
        echo "<p class='error'>❌ Gagal daftar: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Bullying Reporting System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <!-- Judul aplikasi -->
    <h1 style="text-align:center; font-family:Arial, sans-serif; 
               color:#e74c3c; padding:15px; 
               background:#fce4e4; border-radius:10px; margin-bottom:20px;">
        🚫 Bullying Reporting System
    </h1>

    <h2>Register</h2>
    <form method="POST">
        <label>Username:</label>
        <input type="text" name="nama_pengguna" required><br>

        <label>Password:</label>
        <input type="password" name="kata_sandi" required><br>

        <label>Peran:</label>
        <select name="peran" required>
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
        </select><br>

        <button type="submit">Daftar</button>
    </form>

    <!-- Tombol untuk langsung ke halaman login -->
    <br>
    <form action="login.php">
        <button type="submit">Sudah punya akun? Login</button>
    </form>
</div>
</body>
</html>
