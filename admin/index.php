<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-admin.php';

checkLogin();
checkAdmin();

$id_user = $_SESSION['id_user'];

$dataAdmin = getDataAdmin($conn, $id_user);
$total_pelanggan = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as total from pelanggan"))['total']; //Menghitung Total pelanggan
$total_tagihan = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as total from tagihan where status='Belum Lunas'"))['total']; //Menghitung total Tagihan yang ada
$total_pembayaran = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as total from pembayaran"))['total']; //Menghitung total uang pembayaran
?>
<title>Halaman Dashboard</title>
<link rel="stylesheet" href="../assets/css/dashboard.css">

<body>
    <div class="row">
        <div class="main">
            <h2>Selamat Datang, <?= htmlspecialchars($dataAdmin['nama_lengkap']); ?>!</h2>
            <p>Anda Login sebagai <?= $_SESSION['role']; ?></p>
        </div>
        <div class="col-sm-4 mb-3 mb-sm-0">
            <div class="card text-bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Pelanggan</h5>
                    <h1 class="card-text"><?= $total_pelanggan; ?></h1>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card text-bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Tagihan</h5>
                    <h1 class="card-text"><?= $total_tagihan; ?></h1>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card text-bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Pembayaran</h5>
                    <h1 class="card-text"><?= $total_pembayaran; ?></h1>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

<?php include '../auth/logout.php'; ?>