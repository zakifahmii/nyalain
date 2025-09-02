<?php
include '../koneksi.php';
include '../functions.php';

checkLogin();
checkAdmin();

$id_user = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM pelanggan WHERE id_user=$id_user");
mysqli_query($conn, "DELETE FROM users WHERE id_user=$id_user");

echo "<script>alert('Pelanggan berhasil dihapus'); window.location='info_pelanggan.php';</script>";