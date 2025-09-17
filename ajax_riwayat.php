<?php
include "koneksi.php";

// Ambil 10 data terbaru
$sql = "SELECT * FROM sensor_data ORDER BY waktu DESC LIMIT 10";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
  $waktuESP = strtotime($row['waktu_diterima_esp_dari_arduino']);
  $waktuServer = strtotime($row['waktu']);
  $delayMs = ($waktuServer - $waktuESP) * 1000;

  $data[] = [
    "waktu_esp"  => date('Y-m-d H:i:s', $waktuESP),
    "waktu"      => date('Y-m-d H:i:s', $waktuServer),
    "delay_ms"   => $delayMs,
    "bpm"        => (int)$row['bpm'],
    "spo2"       => (int)$row['spo2'],
    "suhu_tubuh" => (float)$row['suhu_tubuh']
  ];
}

echo json_encode($data);
?>
