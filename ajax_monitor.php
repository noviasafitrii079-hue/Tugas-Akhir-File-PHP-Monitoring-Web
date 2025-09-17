<?php
include "koneksi.php";
$sql = "SELECT * FROM sensor_data ORDER BY waktu DESC LIMIT 15";
$result = $conn->query($sql);

$labels = $bpm = $spo2 = $suhu = [];
while ($row = $result->fetch_assoc()) {
    $labels[] = date("H:i:s", strtotime($row['waktu']));
    $bpm[] = (int)$row['bpm'];
    $spo2[] = (int)$row['spo2'];
    $suhu[] = (float)$row['suhu_tubuh'];
}
// Urutkan waktu lama ke baru untuk grafik bergerak ke kanan
$labels = array_reverse($labels);
$bpm = array_reverse($bpm);
$spo2 = array_reverse($spo2);
$suhu = array_reverse($suhu);

echo json_encode([
    "labels" => $labels,
    "bpm"    => $bpm,
    "spo2"   => $spo2,
    "suhu"   => $suhu
]);
?>
