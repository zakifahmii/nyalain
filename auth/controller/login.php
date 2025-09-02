<?php
include '../../koneksi.php'; // Manggil file koneksi ke database
session_start(); // Mulai session biar bisa kerja nyimpen data ke database

// Cek apakah request dari form post atau bukan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Login pake Prepared Statement untuk keamanan
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Cek apakah username ditemukan di database?
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc(); // Ambil data users di database

        // Cek password, dan harus password yang udah dihash
        if (password_verify($password, $data['password'])) {
            // Kalo passwordnya cocok
        } elseif ($data['password'] === md5($password)) {
        } else {
            // Kalo password gak cocok
            echo "<script>alert('Password salah'); window.location='../login.php';</script>";
            exit;
        }

        // Simpan Session
        session_regenerate_id(true);
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // Redirect sesuai role
        // Kalo role yang login itu admin, bakalan diarahin ke dashboard admin
        if ($data['role'] === 'Admin') {
            header("Location: ../../admin/");
        } else {
            // Kalo role yang login itu pelanggan, bakalan diarahin ke dashboard pelanggan
            header("Location: ../../pelanggan/");
        }
        exit;
    } else {
        echo "<script>alert('Username tidak ditemukan'); window.location='../login.php';</script>";
    }
}