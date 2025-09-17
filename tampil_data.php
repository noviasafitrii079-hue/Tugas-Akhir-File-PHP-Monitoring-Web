<?php
include "koneksi.php";

// Query: tampilkan data sensor milik user yang active=1 saja
$sql = "
  SELECT sd.*
  FROM sensor_data sd
  JOIN user u ON sd.user_id = u.id
  WHERE u.active=1
  ORDER BY sd.waktu DESC
";
$result = $conn->query($sql);
?>
<style>
.table-card-dark {
  background: #181c19;
  border-radius: 22px;
  box-shadow: 0 3px 18px #0005;
  padding: 1.7rem 1.5rem;
  margin-bottom: 2rem;
}
.table-dark-bg {
  background: #181c19;
  color: #fff;
}
.table-dark-bg th, .table-dark-bg td {
  background: transparent !important;
  color: inherit;
  vertical-align: middle;
}
.table-dark-bg thead th {
  background: #232a26 !important;
  color: #11f80a !important;
  border-bottom: 2.5px solid #11f80a !important;
  font-weight: 600;
  font-size: 1rem;
  letter-spacing: 1px;
}
.table-dark-bg tr {
  border-bottom: 1px solid #232a26;
}
.table-dark-bg tbody tr:hover {
  background: #22332b !important;
}
.table-dark-bg td.c-green { color: #41fd66 !important; font-weight: bold;}
.table-dark-bg td.c-blue { color: #40bfff !important; font-weight: bold;}
.table-dark-bg td.c-yellow { color: #ffe035 !important; font-weight: bold;}
.table-dark-bg td.c-red { color: #ff3750 !important; font-weight: bold;}
</style>

<div class="table-card-dark">
  <div class="mb-3" style="font-size:1.25rem;font-weight:600;letter-spacing:1px;color:#fff;">
    <i class="bi bi-table"></i> Riwayat Data Sensor (User Aktif)
  </div>
  <div class="table-responsive">
    <table class="table table-dark-bg table-bordered align-middle mb-0">
      <thead>
        <tr>
          <th>No</th>
          <th>BPM</th>
          <th>SPO2</th>
          <th>Suhu Tubuh (&deg;C)</th>
          <th>Waktu Terkirim ke Server</th>
        </tr>
      </thead>
     <tbody>
  <?php
  $no = 1;
  if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

      // Klasifikasi suhu
      $temp = (float)$row['suhu_tubuh'];
      if ($temp < 36.0 || $temp > 37.6) {
        $tempClass = 'c-red';
      } else {
        $tempClass = 'c-green';
      }

      // Klasifikasi SpO2
      $spo2 = (int)$row['spo2'];
      if ($spo2 <= 95 || $spo2 > 100) {
        $spo2Class = 'c-red';
      } else {
        $spo2Class = 'c-green';
      }

      // Klasifikasi BPM
      $bpm = (int)$row['bpm'];
      if ($bpm < 60 || $bpm > 100) {
        $bpmClass = 'c-red';
      } else {
        $bpmClass = 'c-green';
      }

      // Format waktu
      $waktu_esp = strtotime($row['waktu_diterima_esp_dari_arduino']);
      $waktu_server = strtotime($row['waktu']);
      $delay_ms = ($waktu_server - $waktu_esp) * 1000;

      // Tampilkan baris tabel
      echo "<tr>";
      echo "<td>".$no++."</td>";
      echo "<td class='$bpmClass'>".$row['bpm']."</td>";
      echo "<td class='$spo2Class'>".$row['spo2']."</td>";
      echo "<td class='$tempClass'>".$row['suhu_tubuh']."</td>";
      echo "<td>".date('Y-m-d H:i:s', $waktu_server)."</td>";
      echo "</tr>";
    }
  } else {
    echo "<tr><td colspan='7' class='text-center text-secondary'>Belum ada data</td></tr>";
  }
  ?>
</tbody>

    </table>
  </div>
</div>
<?php $conn->close(); ?>
