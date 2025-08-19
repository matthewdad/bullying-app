<?php
// Konfigurasi koneksi database
$host = "localhost";
$user = "root";        // default user XAMPP
$pass = "";            // default password XAMPP (kosong)
$db   = "db_bullying"; // ganti sesuai nama database

// Aktifkan error reporting untuk mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4"); // biar aman simpan karakter (emoji, dll.)
} catch (Exception $e) {
    die("❌ Koneksi database gagal: " . $e->getMessage());
}
?>
