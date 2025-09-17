<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: login.php");
$conn = new mysqli("localhost", "root", "", "db_kesehatan");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $conn->real_escape_string($_POST['nama']);
  $umur = intval($_POST['umur']);
  // Kelompok otomatis
  function getKelompok($umur) {
    if ($umur >= 6 && $umur <= 25) return 1;
    if ($umur >= 26 && $umur <= 45) return 2;
    if ($umur >= 46 && $umur <= 65) return 3;
    if ($umur >= 66 && $umur <= 85) return 4;
    return 0;
  }
  $kelompok = getKelompok($umur);
  $conn->query("INSERT INTO user (nama, umur, kelompok) VALUES ('$nama', $umur, $kelompok)");
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah User Baru</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
  <div class="container py-5">
    <h3 class="mb-4">Tambah User Baru</h3>
    <form method="post" class="mb-3">
      <div class="mb-2">
        <label>Nama:</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-2">
        <label>Umur:</label>
        <input type="number" name="umur" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success">Tambah</button>
      <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</body>
</html>
