<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-admin.php';

checkLogin();
checkAdmin();

// Tambah Tagihan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPelanggan = $_POST['id_pelanggan'];
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
    $jumlah_kwh = $_POST['jumlah_kwh'];
    $status = 'Belum Lunas';

    $query = "INSERT INTO tagihan (id_pelanggan, bulan, tahun, jumlah_kwh, status)
              VALUES ('$idPelanggan', '$bulan', '$tahun', '$jumlah_kwh', '$status')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Tagihan berhasil ditambahkan'); window.location='tagihan.php';</script>";
    } else {
        echo "<script>alert('Tagihan gagal ditambahkan'); window.location='tagihan.php';</script>";
    }
}

// Data dropdown pelanggan
$pelanggan = mysqli_query($conn, "
    select pelanggan.id_pelanggan, pelanggan.no_meter, users.nama_lengkap 
    from pelanggan 
    join users on pelanggan.id_user = users.id_user
");

// Data tagihan terbaru
$query_tagihan = mysqli_query($conn, "
    SELECT tagihan.*, pelanggan.no_meter, users.nama_lengkap
    FROM tagihan
    JOIN pelanggan ON tagihan.id_pelanggan = pelanggan.id_pelanggan
    JOIN users ON pelanggan.id_user = users.id_user
    WHERE tagihan.status = 'Belum Lunas'
    ORDER BY tagihan.tahun DESC, tagihan.bulan DESC
");
?>
<title>Manajemen Tagihan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<style>
    .table-striped-columns tbody tr:hover {
        background-color: #f8f9fa;
    }

    .badge {
        font-size: 14px;
        padding: 6px 10px;
    }
</style>

<body>
    <div class="container mt-4">
        <div class="row">
            <!-- Form Menambah Tagihan -->
            <div class="col-md-4 mb-4">
                <div class="card-tagihan">
                    <h4 class="mb-3">Tambah Tagihan</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Pelanggan (No Meter)</label>
                            <select name="id_pelanggan" class="form-select" required>
                                <option value="">Pilih Pelanggan</option>
                                <?php while ($row = mysqli_fetch_assoc($pelanggan)): ?>
                                    <option value="<?= $row['id_pelanggan']; ?>">
                                        <?= $row['no_meter']; ?> - <?= $row['nama_lengkap']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Bulan</label>
                            <select name="bulan" id="bulan" class="form-select" required>
                                <option value="-">Pilih Bulan</option>
                                <option value="Januari">Januari</option>
                                <option value="Februari">Februari</option>
                                <option value="Maret">Maret</option>
                                <option value="April">April</option>
                                <option value="Mei">Mei</option>
                                <option value="Juni">Juni</option>
                                <option value="Juli">Juli</option>
                                <option value="Agustus">Agustus</option>
                                <option value="September">September</option>
                                <option value="Oktober">Oktober</option>
                                <option value="November">November</option>
                                <option value="Desember">Desember</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Tahun</label>
                            <input type="number" name="tahun" class="form-control" placeholder="Contoh: 2025" required>
                        </div>
                        <div class="mb-3">
                            <label>Jumlah kWh</label>
                            <input type="number" name="jumlah_kwh" class="form-control" placeholder="Masukkan kWh"
                                required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card-tagihan" style="text-align: center;">
                    <h4 class="mb-3">Tagihan Belum Lunas</h4>
                    <?php if (mysqli_num_rows($query_tagihan) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-success text-center">
                                    <tr>
                                        <th>Pelanggan</th>
                                        <th>No Meter</th>
                                        <th>KWh</th>
                                        <th>Total Bayar (Rp.)</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($query_tagihan)): ?>
                                        <tr>
                                            <td><?= $row['nama_lengkap']; ?></td>
                                            <td><?= $row['no_meter']; ?></td>
                                            <td><?= $row['jumlah_kwh']; ?></td>
                                            <td><?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                            <td>
                                                <a href="edit_tagihan.php?id=<?= $row['id_tagihan']; ?>"
                                                    class="btn btn-warning">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                <a href="hapus_tagihan.php?id=<?= $row['id_tagihan']; ?>" class="btn btn-danger"
                                                    onclick="return confirm('Yakin hapus tagihan ini?');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">Belum ada data tagihan.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
</script>

</html>
<?php include '../auth/logout.php'; ?>