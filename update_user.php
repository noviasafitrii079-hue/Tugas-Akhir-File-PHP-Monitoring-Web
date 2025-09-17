<?php
// Konfigurasi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kesehatan";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari POST
$kelompok = isset($_POST['kelompok']) ? intval($_POST['kelompok']) : 1;
$umur     = isset($_POST['usia']) ? intval($_POST['usia']) : 0;

// Update data pada id = 1
$sql = "UPDATE user SET kelompok=?, umur=? WHERE active=1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $kelompok, $umur);

if ($stmt->execute()) {
    echo "OK";
} else {
    echo "ERROR: " . $conn->error;
}

$stmt->close();
$conn->close();
?>