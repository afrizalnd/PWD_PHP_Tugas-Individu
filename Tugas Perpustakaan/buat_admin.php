<?php
// Nama: Afrizal Nur Ditya
// NIM: 250202097
// Kelas: TI 2D

require_once "koneksi.php";

$username = "Afrizall";
$password = "250202097";
$nama_lengkap = "Afrizal Nur Ditya";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

if (mysqli_stmt_execute($stmt)) {
    echo "User " . htmlspecialchars($username) . "' berhasil dibuat.'"; 
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}