<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-admin.php';

checkLogin();
checkAdmin();

if (!isset($_GET['id'])) {
    header("Location: tagihan.php");
    exit;
}

$id_tagihan = intval($_GET['id']);
$query = mysqli_query($conn, "select * from tagihan where id_tagihan = $id_tagihan");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location='tagihan.php';</script>";
    exit;
}
$pelanggan = mysqli_query($conn, "select id_pelanggan, no_meter from pelanggan");

// Ambil Data Tagihan
$query_tagihan = mysqli_query($conn, "
    SELECT tagihan.*, pelanggan.no_meter, users.nama_lengkap
    FROM tagihan
    JOIN pelanggan ON tagihan.id_pelanggan = pelanggan.id_pelanggan
    JOIN users ON pelanggan.id_user = users.id_user
    WHERE tagihan.status = 'Belum Lunas'
    ORDER BY tagihan.tahun DESC, tagihan.bulan DESC
");

// Proses update data tagihan
if (isset($_POST['ubah'])) {
    $bulan = mysqli_real_escape_string($conn, $_POST['bulan']);
    $tahun = intval($_POST['tahun']);
    $jumlah_kwh = intval($_POST['jumlah_kwh']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $update = mysqli_query($conn, "
        UPDATE tagihan SET bulan='$bulan', tahun=$tahun, jumlah_kwh=$jumlah_kwh, status='$status'
        WHERE id_tagihan=$id_tagihan
    ");

    if ($update) {
        echo "<script>alert('Tagihan berhasil diperbarui'); window.location='tagihan.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui tagihan');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Tagihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <div class="row">
            <!-- Form Menambah Tagihan -->
            <div class="col-md-4 mb-4">
                <div class="card-tagihan">
                    <h3>Edit Tagihan</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Bulan</label>
                            <input type="text" name="bulan" value="<?= $data['bulan']; ?>" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label>Tahun</label>
                            <input type="number" name="tahun" value="<?= $data['tahun']; ?>" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label>Jumlah kWh</label>
                            <input type="number" name="jumlah_kwh" value="<?= $data['jumlah_kwh']; ?>"
                                class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="Belum Lunas" <?= $data['status'] == 'Belum Lunas' ? 'selected' : ''; ?>>
                                    Belum Lunas
                                </option>
                                <option value="Lunas" <?= $data['status'] == 'Lunas' ? 'selected' : ''; ?>>Lunas
                                </option>
                            </select>
                        </div>
                        <button type="submit" name="ubah" class="btn btn-success">Ubah</button>
                        <a href="tagihan.php" class="btn btn-warning">Batal</a>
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
<?php include '../auth/logout.php'; ?>

</html>