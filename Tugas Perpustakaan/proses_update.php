<?php
// Nama: Afrizal Nur Ditya
// NIM: 250202097
// Kelas: TI 2D
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {
    $id            = (int) $_POST["id"];
    $no_anggota    = trim($_POST["no_anggota"]);
    $nama_lengkap  = trim($_POST["nama_lengkap"]);
    $email         = trim($_POST["email"]);
    $no_hp         = trim($_POST["no_hp"]);
    $jenis_anggota = trim($_POST["jenis_anggota"]);
    $alamat        = trim($_POST["alamat"]);

    $daftar_jenis = ["Mahasiswa", "Dosen", "Tenaga Kependidikan"];
    if (!in_array($jenis_anggota, $daftar_jenis)) {
        echo "Jenis anggota tidak valid! <a href='update_anggota.php?id=" . $id . "'>Kembali</a>";
        exit;
    }
    
    $sql = "UPDATE anggota 
            SET no_anggota = ?, nama_lengkap = ?, email = ?, no_hp = ?, jenis_anggota = ?, alamat = ? 
            WHERE id = ?";

    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "ssssssi",
        $no_anggota,
        $nama_lengkap,
        $email,
        $no_hp,
        $jenis_anggota,
        $alamat,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($koneksi);
        header("Location: data.php");
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }

    mysqli_stmt_close($stmt);
} else {
    header("Location: data.php");
    exit;
}

mysqli_close($koneksi);
?>