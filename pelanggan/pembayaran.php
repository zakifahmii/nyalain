<?php

include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-pelanggan.php';

checkLogin();
$id_tagihan = intval($_GET['id_tagihan']);
$tagihan = mysqli_query($conn, "select tagihan.*, pelanggan.no_meter from
tagihan join pelanggan on tagihan.id_pelanggan = pelanggan.id_pelanggan where tagihan.id_tagihan = $id_tagihan");

$data = mysqli_fetch_assoc($tagihan);
if (isset($_POST['bayar'])) {
    $tanggal = date('Y-m-d');
    $metode = mysqli_real_escape_string($conn, $_POST['metode']);
    $total = $data['total_bayar'];

    // Simpan ke tabel pembayaran
    $bayar = mysqli_query($conn, "
        INSERT INTO pembayaran (id_tagihan, tanggal_bayar, jumlah_bayar, metode)
        VALUES ($id_tagihan, '$tanggal', $total, '$metode')
    ");

    if ($bayar) {
        echo "<script>alert('Pembayaran berhasil!'); window.location='informasi.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan pembayaran');</script>";
    }
}
?>
<!-- HTML -->
<title>Halaman Pembayaran</title>
<link rel="stylesheet" href="../assets/css/dashboard.css">

<body>
    <div class="row">
        <div class="card-pembayaran">
            <p><strong>No Meter:</strong> <?= $data['no_meter']; ?></p>
            <p><strong>Bulan/Tahun:</strong> <?= $data['bulan']; ?> - <?= $data['tahun']; ?></p>
            <p><strong>Total Bayar:</strong> Rp <?= number_format($data['total_bayar'], 0, ',', '.'); ?></p>

            <form method="POST">
                <div class="mb-3">
                    <label for="metode" class="form-label">Metode Pembayaran</label>
                    <select name="metode" id="metode" class="form-select" required>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="Virtual Account">Virtual Account</option>
                        <option value="E-Wallet">E-Wallet</option>
                    </select>
                </div>
                <button type="submit" name="bayar" class="btn btn-success">Bayar Sekarang</button>
                <a href="informasi.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</body>