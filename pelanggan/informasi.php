<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-pelanggan.php';

checkLogin();
checkPelanggan();

$id_user = $_SESSION['id_user'];

$dataPelanggan = getDataPelanggan($conn, $id_user);
$idPelanggan = $dataPelanggan['id_pelanggan'];

$query_tagihan = mysqli_query(
    $conn,
    "select * from tagihan join pelanggan on tagihan.id_pelanggan = pelanggan.id_pelanggan
     where pelanggan.id_user = '$id_user'
     and status = 'Belum Lunas' order by tahun desc, bulan desc"
);
?>
<title>Halaman Informasi Tagihan</title>
<link rel="stylesheet" href="../assets/css/dashboard.css">
<div class="row">
    <h3>Informasi Tagihan</h3>
    <p>No. Meter: <b><?= $dataPelanggan['no_meter']; ?></b> | Golongan: <b><?= $dataPelanggan['golongan']; ?></b></p>
    </p>
    <?php if (mysqli_num_rows($query_tagihan) > 0): ?>
    <table class="table table-striped-columns">
        <thead class="table-dark">
            <tr>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Jumlah kWh</th>
                <th>Total Bayar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($query_tagihan)): ?>
            <tr>
                <td><?= $row['bulan']; ?></td>
                <td><?= $row['tahun']; ?></td>
                <td><?= $row['jumlah_kwh']; ?> kWh</td>
                <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                <td><span class="badge bg-danger"><?= $row['status']; ?></span></td>
                <td>
                    <a href="pembayaran.php?id_tagihan=<?= $row['id_tagihan']; ?>" class="btn btn-sm btn-success">
                        Bayar
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="alert alert-success mt-4">Tidak ada tagihan yang harus dibayar.</div>
    <?php endif; ?>
</div>

<?php include '../auth/logout.php'; ?>