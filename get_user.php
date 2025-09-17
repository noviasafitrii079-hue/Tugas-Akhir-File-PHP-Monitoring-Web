<?php
header('Content-Type: application/json');

// Konfigurasi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kesehatan";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(array("error" => "Koneksi gagal"));
    exit();
}

$sql = "SELECT kelompok, umur FROM user WHERE active=1";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    // Berhasil: return JSON data user
    echo json_encode(array(
        "kelompok" => intval($row["kelompok"]),
        "umur" => intval($row["umur"])
    ));
} else {
    // Jika data belum ada, return default
    echo json_encode(array(
        "kelompok" => 0,
        "umur" => 6
    ));
}
$conn->close();
?>
