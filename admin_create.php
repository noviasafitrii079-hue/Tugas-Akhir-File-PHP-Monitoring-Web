<?php
include "koneksi.php";

// Data admin yang ingin dimasukkan
$username = "admin";
$password_plain = "adminku";
$nama_lengkap = "Administrator";

// Hash password sebelum simpan ke database
$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

$sql = "INSERT INTO admin (username, password, nama_lengkap) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $password_hash, $nama_lengkap);

if ($stmt->execute()) {
    echo "Insert admin berhasil!";
} else {
    echo "Gagal insert admin: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
