<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: login.php");
$conn = new mysqli("localhost", "root", "", "db_kesehatan");

// =========== Tambah User (insert ke database) ===========
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['new_nama'])) {
    $nama_baru = trim($_POST['new_nama']);
    if ($nama_baru != '') {
        $stmt = $conn->prepare("INSERT INTO user (nama) VALUES (?)");
        $stmt->bind_param("s", $nama_baru);
        $stmt->execute();
        $stmt->close();
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}

// =========== Ambil daftar user untuk dropdown ===========
$daftar_user = [];
$qu = $conn->query("SELECT id, nama, umur FROM user ORDER BY nama");
while($r = $qu->fetch_assoc()) $daftar_user[] = $r;

// =========== User yang sedang dipilih ===========
$user_selected = 1;
if (isset($_GET['user'])) {
    $user_selected = intval($_GET['user']);
    $_SESSION['user_selected'] = $user_selected;
} elseif (isset($_SESSION['user_selected'])) {
    $user_selected = $_SESSION['user_selected'];
}
// =========== SET USER ACTIVE ===========
// Semua user set active=0
$conn->query("UPDATE user SET active=0");
// User terpilih set active=1
$stmt = $conn->prepare("UPDATE user SET active=1 WHERE id=?");
$stmt->bind_param("i", $user_selected);
$stmt->execute();
$stmt->close();

// =========== Ambil data user terpilih ===========
$user_now = null;
$q = $conn->query("SELECT * FROM user WHERE id = $user_selected");
if ($q && $q->num_rows > 0) $user_now = $q->fetch_assoc();
// =========== Fungsi kelompok ===========
function getKelompok($umur) {
    if ($umur >= 6 && $umur <= 25) return [1, "Kelompok 1", "bi-emoji-smile", "c-green"];
    if ($umur >= 26 && $umur <= 45) return [2, "Kelompok 2", "bi-emoji-laughing", "c-blue"];
    if ($umur >= 46 && $umur <= 65) return [3, "Kelompok 3", "bi-emoji-neutral", "c-yellow"];
    if ($umur >= 66 && $umur <= 85) return [4, "Kelompok 4", "bi-emoji-sunglasses", "c-red"];
    return [0, "Tidak diketahui", "bi-question-circle", "text-secondary"];
}
$umur = $user_now ? intval($user_now['umur']) : 0;
list($kelompok_id, $kelompok_label, $kelompok_icon, $kelompok_color) = getKelompok($umur);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body { background: #131313; color: #fff; }
    .nav-pills .nav-link.active { background: #181c19 !important; color: #11f80a !important; border-bottom: 3px solid #11f80a !important;}
    .tab-pane { padding: 1rem 0; }
    .navbar { border-radius: 0 0 20px 20px; box-shadow: 0 8px 16px 0 #0008; background: #181c19 !important;}
    .navbar-brand, .navbar .me-3, .navbar a, .navbar span { color: #fff !important; }
    .btn-outline-light { border: 1.5px solid #fff; color: #fff; }
    .btn-outline-light:hover, .btn-outline-light:focus { background: #fff !important; color: #181c19 !important; }
    .nav-pills { background: #181c19; border-radius: 15px; padding: 0.2rem 0.4rem; box-shadow: 0 2px 12px #0003;}
    .nav-pills .nav-link { color: #fff !important; background: transparent !important; font-weight: 500; border-radius: 12px; margin: 0 2px; transition: background 0.2s, color 0.2s; border-bottom: 2.5px solid transparent;}
    .nav-pills .nav-link:hover, .nav-pills .nav-link:focus { background: #22292a !important; color: #fff !important;}
    .card-ecg { background: #101616; border-radius: 20px; box-shadow: 0 3px 24px #0001; color: #fff; padding: 0;}
    .ecg-flex { display: flex; flex-direction: row; align-items: center; justify-content: space-between; gap: 2.2rem; flex-wrap: wrap;}
    .bpm-panel { min-width: 100px; text-align: center; margin-right: 2rem;}
    .bpm-label { font-size: 1.2rem; font-weight: 600; letter-spacing:1.5px; color: #41fd66;}
    .bpm-value { font-size: 3.6rem; font-weight: 700; color: #22f22a; line-height: 1.1;}
    .spo2-panel, .temp-panel { text-align: center; min-width: 110px; }
    .spo2-label { font-size: 1.1rem; font-weight: 600; letter-spacing:0.8px; }
    .spo2-value { font-size: 2.2rem; font-weight: 700; }
    .temp-label { font-size: 1.1rem; font-weight: 600; letter-spacing:0.8px;}
    .temp-value { font-size: 2.2rem; font-weight: 700; }
    .c-green { color: #41fd66 !important; }
    .c-blue { color: #3498db !important; }
    .c-yellow { color: #ffe035 !important; }
    .c-red { color: #ff3750 !important; }
    @media (max-width: 991px) {
      .ecg-flex { flex-direction: column; align-items: stretch; gap: 1.2rem;}
      .bpm-panel { margin-right: 0; margin-bottom: 10px;}
    }
    canvas {
      background: #181c19;
      border-radius: 12px;
      max-width: 100%;
      width: 100% !important;
      min-width: 0;
      box-shadow: 0 0 10px #0f4 0.5;
    }
    .table-card-dark { background: #181c19; border-radius: 22px; box-shadow: 0 3px 18px #0005; padding: 1.7rem 1.5rem; margin-bottom: 2rem;}
    .table-dark-bg { background: #181c19; color: #fff;}
    .table-dark-bg th, .table-dark-bg td { background: transparent !important; color: inherit; vertical-align: middle;}
    .table-dark-bg thead th { background: #232a26 !important; color: #11f80a !important; border-bottom: 2.5px solid #11f80a !important; font-weight: 600; font-size: 1rem; letter-spacing: 1px;}
    .table-dark-bg tr { border-bottom: 1px solid #232a26;}
    .table-dark-bg tbody tr:hover { background: #22332b !important;}
    .table-dark-bg td.c-green { color: #41fd66 !important; font-weight: bold;}
    .table-dark-bg td.c-blue { color: #40bfff !important; font-weight: bold;}
    .table-dark-bg td.c-yellow { color: #ffe035 !important; font-weight: bold;}
    .table-dark-bg td.c-red { color: #ff3750 !important; font-weight: bold;}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg px-4 mb-4">
  <a class="navbar-brand text-white" href="#"><i class="bi bi-heart-pulse"></i> Health Monitoring</a>
  <div class="ms-auto">
    <span class="me-3 text-white"><i class="bi bi-person"></i> <?= htmlspecialchars($_SESSION['admin']) ?></span>
    <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>
</nav>
<div class="container">

  <!-- Tombol dan Modal Tambah User -->
  <div class="mb-2">
    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddUser">
      <i class="bi bi-plus-circle"></i> Tambah User
    </button>
  </div>
  <div class="modal fade" id="modalAddUser" tabindex="-1" aria-labelledby="modalAddUserLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content" style="background:#161b20; color:#fff;">
        <form method="post" id="formAddUser" autocomplete="off">
          <div class="modal-header border-0">
            <h5 class="modal-title" id="modalAddUserLabel"><i class="bi bi-person-plus"></i> Tambah User Baru</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <label for="new_nama" class="form-label">Nama User</label>
            <input type="text" class="form-control" name="new_nama" id="new_nama" required autofocus autocomplete="off" placeholder="Nama user...">
          </div>
          <div class="modal-footer border-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success">Tambah</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Dropdown pilih user -->
  <form method="get" class="mb-3">
    <div class="d-flex align-items-center gap-2">
      <label for="user" class="form-label mb-0">Pilih User:</label>
      <select name="user" id="user" class="form-select" style="width:auto" onchange="this.form.submit()">
        <?php foreach($daftar_user as $u): ?>
          <option value="<?= $u['id'] ?>" <?= $u['id']==$user_selected?'selected':'' ?>>
            <?= htmlspecialchars($u['nama']).' ('.$u['umur'].' tahun)' ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </form>

  <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="pills-monitoring-tab" data-bs-toggle="pill" data-bs-target="#pills-monitoring" type="button" role="tab"><i class="bi bi-activity"></i> Monitoring</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="pills-data-tab" data-bs-toggle="pill" data-bs-target="#pills-data" type="button" role="tab"><i class="bi bi-table"></i> Tampil Data</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="pills-about-tab" data-bs-toggle="pill" data-bs-target="#pills-about" type="button" role="tab"><i class="bi bi-info-circle"></i> About</button>
    </li>
  </ul>
  <div class="tab-content" id="pills-tabContent">
    <!-- TAB 1: MONITORING -->
    <div class="tab-pane fade show active" id="pills-monitoring" role="tabpanel">
      <div class="mb-4">
        <div class="card p-3" style="background:#1d2229; border-radius: 18px; color:#fff;">
          <div class="d-flex align-items-center gap-3">
            <span class="fs-2 <?= $kelompok_color ?>">
              <i class="bi <?= $kelompok_icon ?>"></i>
            </span>
            <div>
              <div class="fw-bold" style="font-size:1.15rem">
                <?= htmlspecialchars($user_now['nama'] ?? 'Unknown') ?> (<?= htmlspecialchars($kelompok_label) ?>)
              </div>
              <div style="font-size:1.03rem">
                Usia: <b style="color:#11f80a;">
                  <?= isset($user_now['umur']) && $user_now['umur'] > 0 ? $user_now['umur'] . ' tahun' : 'Tidak diketahui' ?>
                </b>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Monitoring data panel ECG dst. letakkan di sini -->
      <div class="row justify-content-center mb-4">
        <div class="col-lg-11 col-12">
          <div class="card card-ecg p-3 p-lg-4">
            <div class="ecg-flex">
              <!-- BPM besar -->
              <div class="bpm-panel">
                <div class="bpm-label" style="color:white;"><i class="bi bi-heart-pulse"></i> BPM</div>
                <div id="bpmLast" class="bpm-value">--</div>
              </div>
              <!-- ECG Grafik -->
              <div style="flex: 1 1 300px; min-width: 0; max-width: 700px;">
                <canvas id="ecgChart" height="100" style="width:100%;max-width:100%"></canvas>
              </div>
              <!-- Data summary kanan -->
              <div class="d-flex flex-column justify-content-between align-items-center gap-3 ms-lg-4 mt-4 mt-lg-0">
                <div class="spo2-panel">
                  <div><i class="bi bi-droplet-half" id="spo2Icon" style="font-size:2rem"></i></div>
                  <div class="spo2-label">SPO2</div>
                  <div id="spo2Last" class="spo2-value">--%</div>
                </div>
                <div class="temp-panel">
                  <div><i class="bi bi-thermometer-half" id="tempIcon" style="font-size:2rem"></i></div>
                  <div class="temp-label">Suhu</div>
                  <div id="tempLast" class="temp-value">--°C</div>
                </div>
                <div class="text-center mt-3">
                  <button class="btn btn-outline-light px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalRiwayat">
                    <i class="bi bi-clock-history"></i> Riwayat Monitor
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div><!-- end row -->
    </div>
    <!-- TAB 2: TAMPIL DATA -->
    <div class="tab-pane fade" id="pills-data" role="tabpanel">
      <?php include "tampil_data.php"; ?>
    </div>
    <!-- TAB 3: Tentang Aplikasi -->
    <div class="tab-pane fade" id="pills-about" role="tabpanel">
      <div class="alert alert-secondary">
        <h5><i class="bi bi-info-circle"></i> Tentang Aplikasi</h5>
           Rancangan alat ini merupakan sistem monitoring kesehatan berbasis IoT yang terdiri dari dua komponen utama, 
           yaitu gelang kesehatan dan kotak monitoring. Gelang ini dirancang untuk digunakan secara langsung oleh pengguna 
           (pasien) dan berfungsi sebagai perangkat utama pengambilan data vital. Sementara itu, kotak monitoring berperan
            sebagai pusat pemantauan dan visualisasi data secara real-time.</p>
           
            Fitur: penyimpanan, monitoring dan visualisasi data BPM, SPO2, dan suhu tubuh secara realtime.</p>
            - Penyimpanan Data : Data kesehatan seperti BPM , SpO2 , dan suhu tubuh yang diukur oleh gelang 
            akan dikirim dan disimpan secara otomatis ke database (MySQL) melalui koneksi WiFi. 
            Hal ini memungkinkan data untuk direkam dan diakses kembali kapan saja.</p>
            - Monitoring Real-time : Sistem memungkinkan pengguna atau tenaga medis untuk melihat kondisi kesehatan secara langsung (real-time) 
            melalui tampilan di kotak monitoring (LCD) atau di halaman web. Setiap data terbaru akan segera muncul 
            tanpa perlu refresh manual.</p>
            - Visualisasi Data: Data yang telah disimpan dapat ditampilkan dalam bentuk antarmuka web menarik sehingga memudahkan 
           dalam proses monitoring</p>
        <p>Dikembangkan oleh <b>Novia Safitri(121400079) dan Suci Abelta veriawati (121400111)</b> - 2025</p>
      </div>
    </div>
  </div>
</div>
<!-- Modal Riwayat Monitor -->
<div class="modal fade" id="modalRiwayat" tabindex="-1" aria-labelledby="modalRiwayatLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background:#161b20; color:#fff;">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="modalRiwayatLabel"><i class="bi bi-clock-history"></i> Riwayat Monitor (10 Data Terakhir)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pb-0">
        <div id="riwayatTableArea" class="table-responsive">
          <div class="text-center py-5 text-secondary">Memuat data...</div>
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
document.getElementById('formAddUser').addEventListener('submit', function(e){
  var nama = document.getElementById('new_nama').value.trim();
  if(nama === "") {
    alert("Nama tidak boleh kosong!");
    e.preventDefault();
    return false;
  }
});
const ECG_POINTS = 30;
const UPDATE_INTERVAL = 170;

let bpmArr = Array(ECG_POINTS).fill(70);
let labels = Array(ECG_POINTS).fill('');
let bpmLast = 80, spo2Last = 98, tempLast = 36.6;

let waveStep = 0;
let waveList = [];

function buildEcgWaveList(bpm) {
  if (bpm === 0) return Array(ECG_POINTS).fill(70);
  const steps = [
    {v:70,  d:0.13},
    {v:78,  d:0.09},
    {v:65,  d:0.08},
    {v:125, d:0.07},
    {v:60,  d:0.07},
    {v:90,  d:0.14},
    {v:70,  d:0.42},
  ];
  let intervalMs = 60000 / bpm;
  let totalFrames = Math.max(16, Math.round(intervalMs / UPDATE_INTERVAL));
  let arr = [];
  steps.forEach(step => {
    let n = Math.max(1, Math.round(step.d * totalFrames));
    for (let i=0; i<n; i++) arr.push(step.v + (Math.random()-0.5)*2);
  });
  return arr;
}

const ecgChart = new Chart(document.getElementById('ecgChart').getContext('2d'), {
  type: 'line',
  data: { labels: labels, datasets: [{
    label: '',
    data: bpmArr,
    borderColor: '#11f80a',
    backgroundColor: 'rgba(17,248,10,0.10)',
    borderWidth: 2.5,
    tension: 0.17,
    pointRadius: 0,
    cubicInterpolationMode: 'monotone'
  }] },
  options: {
    responsive: true,
    animation: false,
    plugins: { legend: { display: false } },
    layout: { padding: { left:0, right:0, top:12, bottom:12 } },
    scales: {
      x: { display: false },
      y: { min: 40, max: 180, display: false }
    }
  }
});

setInterval(function() {
  $.get('ajax_monitor.php?user=<?= $user_selected ?>', function(resp) {
    let result = JSON.parse(resp);
    bpmLast = (result.bpm && result.bpm.length > 0) ? parseInt(result.bpm[result.bpm.length-1]) : bpmLast;
    spo2Last = (result.spo2 && result.spo2.length > 0) ? result.spo2[result.spo2.length-1] : spo2Last;
    tempLast = (result.suhu && result.suhu.length > 0) ? result.suhu[result.suhu.length-1] : tempLast;

    // Warna suhu
    let tempClass = '', tempIcon = '';
    if (tempLast < 36.0 || tempLast > 37.6) {
      tempClass = 'c-red'; tempIcon = '#ff3750';
    } else {
      tempClass = 'c-green'; tempIcon = '#41fd66';
    }

// Warna SpO2
let spo2Class = '', spo2Icon = '';
if (spo2Last >= 95 && spo2Last <= 100) {
  spo2Class = 'c-green'; 
  spo2Icon = '#41fd66';
} else {
  spo2Class = 'c-red'; 
  spo2Icon = '#ff3750';
}


    // Warna BPM
    let bpmClass = '';
    if (bpmLast < 60 || bpmLast > 100) {
      bpmClass = 'c-red';
    } else {
      bpmClass = 'c-green';
    }

    // Tampilkan nilai ke elemen
    $("#bpmLast").html('<span class="'+bpmClass+'">'+bpmLast+'</span>');
    $("#spo2Last").html('<span class="'+spo2Class+'">'+spo2Last+'</span><span style="font-size:1.1rem;font-weight:500">%</span>');
    $("#tempLast").html('<span class="'+tempClass+'">'+parseFloat(tempLast).toFixed(1)+'</span><span style="font-size:1.1rem;font-weight:500">°C</span>');
    $("#spo2Icon").css("color", spo2Icon);
    $("#tempIcon").css("color", tempIcon);

    // Update data ECG
    if (bpmLast === 0) {
      bpmArr.push(70);
      if (bpmArr.length > ECG_POINTS) bpmArr.shift();
    } else {
      if (!waveList.length || waveStep >= waveList.length) {
        waveList = buildEcgWaveList(bpmLast);
        waveStep = 0;
      }
      let ecgVal = waveList[waveStep++];
      bpmArr.push(ecgVal);
      if (bpmArr.length > ECG_POINTS) bpmArr.shift();
    }

    ecgChart.data.datasets[0].data = bpmArr;
    ecgChart.update('none');
  });
}, UPDATE_INTERVAL);


$('#modalRiwayat').on('show.bs.modal', function () {
  $("#riwayatTableArea").html('<div class="text-center py-5 text-secondary">Memuat data...</div>');
  $.get('ajax_riwayat.php?user=<?= $user_selected ?>', function(resp) {
    let data = JSON.parse(resp);
    if (!data.length) {
      $("#riwayatTableArea").html('<div class="text-center py-4 text-danger">Belum ada data.</div>');
      return;
    }
    let html = `<table class="table table-dark table-striped table-sm align-middle mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>BPM</th>
          <th>SPO2</th>
          <th>Suhu Tubuh</th>
          <th>Waktu Terkirim ke Server</th>
        </tr>
      </thead>
      <tbody>`;
    data.forEach((row, i) => {
      html += `<tr>
        <td>${i + 1}</td>
        <td>${row.bpm}</td>
        <td>${row.spo2}</td>
        <td>${parseFloat(row.suhu_tubuh).toFixed(1)}°C</td>
        <td>${row.waktu}</td>
      </tr>`;
    });
    html += '</tbody></table>';
    $("#riwayatTableArea").html(html);
  });
});

</script>
</body>
</html>
