<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-admin.php';

checkLogin();
checkAdmin();

$id_user = $_SESSION['id_user'];

$dataAdmin = getDataAdmin($conn, $id_user);
$ambilDataLunas = "select pembayaran.tanggal_bayar, pembayaran.jumlah_bayar, pembayaran.metode,
       tagihan.status, tagihan.bulan, tagihan.tahun, tagihan.total_bayar,
       users.nama_lengkap from pembayaran join tagihan on pembayaran.id_tagihan = tagihan.id_tagihan 
       join pelanggan on tagihan.id_pelanggan = pelanggan.id_pelanggan join users on pelanggan.id_user = users.id_user
       order by pembayaran.tanggal_bayar desc";
$infoPembayaranPelanggan = mysqli_query($conn, $ambilDataLunas);
// $data = profile('getDataPembayaran', function () use ($conn, $id_user) {
//     return getDataPelanggan($conn, $id_user);
// });
?>

<body>
    <title>Halaman Informasi Pembayaran</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <div class="row">
        <h3>Riwayat Transaksi dari Pelanggan</h3>
        <?php if (mysqli_num_rows($infoPembayaranPelanggan) > 0): ?>
            <table class="table table-striped-columns">
                <thead class="table-dark">
                    <tr>
                        <th>Pelanggan</th>
                        <th>Tanggal Bayar</th>
                        <th>Bulan/Tahun</th>
                        <th>Total Tagihan</th>
                        <th>Jumlah Bayar</th>
                        <th>Metode</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($infoPembayaranPelanggan)): ?>
                        <tr>
                            <td><?= $row['nama_lengkap']; ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_bayar'])); ?></td>
                            <td><?= $row['bulan'] . '/' . $row['tahun']; ?></td>
                            <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.'); ?></td>
                            <td><?= $row['metode']; ?></td>
                            <td>
                                <?php if ($row['status'] == 'Menunggu Konfirmasi'): ?>
                                    <span class="badge bg-warning"><?= $row['status']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?= $row['status']; ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>


        <?php else: ?>
            <div class="alert alert-success mt-4">Belum ada riwayat pembayaran dari pelanggan.</div>
        <?php endif; ?>
    </div>
</body>
<?php include '../auth/logout.php'; ?>