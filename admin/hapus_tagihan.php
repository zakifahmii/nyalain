<?php
include '../koneksi.php';
include '../functions.php';
checkLogin();
checkAdmin();

if (isset($_GET['id'])) {
    $id_tagihan = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM pembayaran WHERE id_tagihan = $id_tagihan"); // Query SQL untuk menghapus data dalam tabel pembayaran

    $hapus = mysqli_query($conn, "DELETE FROM tagihan WHERE id_tagihan = $id_tagihan"); // Query SQL untuk menghapus data dalam tabel tagihan
    if ($hapus) {
        echo "<script>alert('Tagihan berhasil dihapus'); window.location='tagihan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus tagihan: " . mysqli_error($conn) . "'); window.location='tagihan.php';</script>";
    }
} else {
    header("Location: tagihan.php");
    exit;
}