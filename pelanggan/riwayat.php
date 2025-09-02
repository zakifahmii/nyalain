<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-pelanggan.php';

checkLogin();
checkPelanggan();

$id_user = $_SESSION['id_user'];
$dataPelanggan = getDataPelanggan($conn, $id_user);
$idPelanggan = $dataPelanggan['id_pelanggan'];

// Ambil data pembayaran dengan join
$query_riwayat = mysqli_query($conn, "
SELECT pembayaran.tanggal_bayar, pembayaran.jumlah_bayar, pembayaran.metode,
tagihan.bulan, tagihan.tahun, tagihan.total_bayar, tagihan.status FROM pembayaran
JOIN tagihan ON pembayaran.id_tagihan = tagihan.id_tagihan
JOIN pelanggan ON tagihan.id_pelanggan = pelanggan.id_pelanggan
WHERE pelanggan.id_user = '$id_user'
ORDER BY pembayaran.tanggal_bayar DESC
");
?>
<title>Riwayat Transkaksi</title>

<body>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <div class="row">
        <h3>Riwayat Transaksi</h3>
        <p>
            No. Meter: <b><?= $dataPelanggan['no_meter']; ?></b> | Golongan: <b><?= $dataPelanggan['golongan']; ?></b>
        </p>
        <?php if (mysqli_num_rows($query_riwayat) > 0): ?>
        <table class="table table-striped-columns">
            <thead class="table-dark">
                <tr>
                    <th>Tanggal Bayar</th>
                    <th>Tagihan</th>
                    <th>Total Tagihan</th>
                    <th>Jumlah Bayar</th>
                    <th>Metode</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($query_riwayat)): ?>
                <tr>
                    <td><?= date('d-m-Y', strtotime($row['tanggal_bayar'])); ?></td>
                    <td><?= $row['bulan']; ?>-<?= $row['tahun']; ?></td>
                    <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                    <td>Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.'); ?></td>
                    <td><?= $row['metode']; ?></td>
                    <td><span class="badge bg-success"><?= $row['status']; ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php else: ?>
        <div class="alert alert-success mt-4">Belum ada riwayat pembayaran.</div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

<?php include '../auth/logout.php'; ?>