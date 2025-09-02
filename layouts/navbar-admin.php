<!DOCTYPE html>
<html lang="en">
<?php
include '../koneksi.php';
checkLogin();
$id_user = $_SESSION['id_user'];
$data = getDataAdmin($conn, $id_user);
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../assets/img/nyalain-logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../assets/css/header-navbar.css">
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
        integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<header class="navbar-container">
    <div class="logo">
        <img src="../assets/img/nyalain-logo-full.png" alt="Logo Nyalain - Company">
    </div>
    <nav class="nav-list">
        <ul>
            <li>
                <a href="index.php">Beranda</a>
            </li>
            <li>
                <a href="info_pelanggan.php">Informasi Pelanggan</a>
            </li>
            <li>
                <a href="tagihan.php">Tagihan</a>
            </li>
            <li>
                <a href="pembayaran.php">Pembayaran</a>
            </li>
            <li>
                <a href="profile.php"><?= $data['username']; ?></a>
            </li>
        </ul>
    </nav>
</header>