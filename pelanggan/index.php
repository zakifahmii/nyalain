<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-pelanggan.php';

checkLogin();
checkPelanggan();

$id_user = $_SESSION['id_user'];

$dataPelanggan = getDataPelanggan($conn, $id_user);
$idPelanggan = $dataPelanggan['id_pelanggan'];

$total_tagihan = getTotalTagihan($conn, $idPelanggan);
$tagihan_belum_lunas = getTagihanBelumLunas($conn, $idPelanggan);
$lastPembayaran = getLastPembayaran($conn, $idPelanggan);
?>
<title>Halaman Dashboard</title>
<link rel="stylesheet" href="../assets/css/dashboard.css">

<body>
    <div class="row">
        <h3>Selamat Datang, <?= htmlspecialchars($dataPelanggan['nama_lengkap']); ?>!</h3>
        <p>No. Meter: <b><?= $dataPelanggan['no_meter']; ?></b> | Golongan: <b><?= $dataPelanggan['golongan']; ?></b>
        </p>
        <div class="col-sm-4 mb-3 mb-sm-0">
            <div class="card text-bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Tagihan</h5>
                    <h1 class="card-text"><?= $total_tagihan; ?></h1>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card text-bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tagihan Belum Lunas</h5>
                    <h1 class="card-text"><?= $tagihan_belum_lunas; ?></h1>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card text-bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title">Pembayaran Terakhir</h5>
                    <h1 class="card-text">Rp. <?= $lastPembayaran, ',', '.'; ?></h1>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

<?php include '../auth/logout.php'; ?>