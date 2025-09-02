<?php
include '../../koneksi.php';

// Ambil data dari form registrasi
$username      = mysqli_real_escape_string($conn, $_POST['username']);
$password      = mysqli_real_escape_string($conn, $_POST['password']);
$nama_lengkap  = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
$no_meter      = mysqli_real_escape_string($conn, $_POST['no_meter']);
$alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);
$golongan      = mysqli_real_escape_string($conn, $_POST['golongan']);
$role          = "Pelanggan";

// Cek apakah username sudah dipakai
$cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
if (mysqli_num_rows($cek_user) > 0) {
    echo "<script>alert('Username sudah digunakan!'); window.location='../register.php';</script>";
    exit;
}
// Mengubah plain password ke dalam bentuk hash(Sulit dipahami)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
// Menambah data ke tabel users
$query_user = "INSERT INTO users (username, password, nama_lengkap, role)
               VALUES ('$username', '$hashedPassword', '$nama_lengkap', '$role')";

if (mysqli_query($conn, $query_user)) {
    $id_user = mysqli_insert_id($conn);

    // Menambah data ke tabel pelanggan
    $query_pelanggan = "INSERT INTO pelanggan (id_user, no_meter, alamat, golongan)
                        VALUES ('$id_user', '$no_meter', '$alamat', '$golongan')";

    if (mysqli_query($conn, $query_pelanggan)) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='../login.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data pelanggan.'); window.location='../register.php';</script>";
    }
} else {
    echo "<script>alert('Gagal registrasi user.'); window.location='../register.php';</script>";
}