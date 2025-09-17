<?php
// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kesehatan";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data POST
$bpm         = isset($_POST['bpm']) ? intval($_POST['bpm']) : null;
$spo2        = isset($_POST['spo2']) ? intval($_POST['spo2']) : null;
$suhu_tubuh  = isset($_POST['suhu_tubuh']) ? floatval($_POST['suhu_tubuh']) : null;
$waktu_esp   = isset($_POST['waktu_esp']) ? $_POST['waktu_esp'] : null;

// Cari user_id yang aktif
$user_id_aktif = 0;
$res = $conn->query("SELECT id FROM user WHERE active=1 LIMIT 1");
if ($res && $row = $res->fetch_assoc()) {
    $user_id_aktif = $row['id'];
}

if ($bpm !== null && $spo2 !== null && $suhu_tubuh !== null && $waktu_esp !== null && $user_id_aktif > 0) {
    $sql = "INSERT INTO sensor_data 
            (user_id, bpm, spo2, suhu_tubuh, waktu_diterima_esp_dari_arduino)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiids", $user_id_aktif, $bpm, $spo2, $suhu_tubuh, $waktu_esp);

    if ($stmt->execute()) {
        echo "OK";
    } else {
        echo "Gagal insert: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "Data tidak lengkap atau user aktif belum dipilih!";
}

$conn->close();
?>
