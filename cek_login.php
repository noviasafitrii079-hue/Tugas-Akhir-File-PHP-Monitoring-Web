<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
        $_SESSION['admin'] = $row['username'];
        $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
        header("Location: index.php");
        exit;
    }
}

header("Location: login.php?err=Username atau Password salah!");
exit;
?>
