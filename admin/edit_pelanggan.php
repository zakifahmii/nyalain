<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-admin.php';

checkLogin();
checkAdmin();

$id_user = intval($_GET['id']);

// Ambil data pelanggan
$ambilDataPelanggan = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT users.*, pelanggan.no_meter, pelanggan.alamat, pelanggan.golongan 
    FROM users 
    JOIN pelanggan ON users.id_user = pelanggan.id_user 
    WHERE users.id_user = $id_user
"));

if (!$ambilDataPelanggan) {
    echo "<script>alert('Data pelanggan tidak ditemukan!'); window.location='pelanggan.php';</script>";
    exit;
}

if (isset($_POST['ubah'])) {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_meter = mysqli_real_escape_string($conn, $_POST['no_meter']);
    $golongan = mysqli_real_escape_string($conn, $_POST['golongan']);

    // Update tabel users
    $updateUsers = mysqli_query($conn, "
        UPDATE users SET nama_lengkap='$nama_lengkap', username='$username' 
        WHERE id_user=$id_user
    ");

    // Update tabel pelanggan
    $updatePelanggan = mysqli_query($conn, "
        UPDATE pelanggan SET no_meter='$no_meter', alamat='$alamat', golongan='$golongan' 
        WHERE id_user=$id_user
    ");

    if ($updateUsers && $updatePelanggan) {
        echo "<script>alert('Data pelanggan berhasil diubah'); window.location='info_pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data pelanggan');</script>";
    }
}
?>
<title>Edit Pelanggan <?= htmlspecialchars($ambilDataPelanggan['nama_lengkap']); ?></title>
<link rel="stylesheet" href="../assets/css/dashboard.css">

<div class="container mt-4">
    <h2>Edit Data Pelanggan</h2>
    <form method="post" class="mt-3">
        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control"
                value="<?= htmlspecialchars($ambilDataPelanggan['nama_lengkap']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control"
                value="<?= htmlspecialchars($ambilDataPelanggan['username']); ?>" required>
        </div>
        <div class="mb-3">
            <label>No Meter</label>
            <input type="text" name="no_meter" class="form-control"
                value="<?= htmlspecialchars($ambilDataPelanggan['no_meter']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control"
                value="<?= htmlspecialchars($ambilDataPelanggan['alamat']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Golongan</label>
            <select name="golongan" class="form-select">
                <option value="R-1" <?= $ambilDataPelanggan['golongan'] == 'R-1' ? 'selected' : ''; ?>>R-1</option>
                <option value="R-2" <?= $ambilDataPelanggan['golongan'] == 'R-2' ? 'selected' : ''; ?>>R-2</option>
                <option value="R-3" <?= $ambilDataPelanggan['golongan'] == 'R-3' ? 'selected' : ''; ?>>R-3</option>
                <option value="B-1" <?= $ambilDataPelanggan['golongan'] == 'B-1' ? 'selected' : ''; ?>>B-1</option>
            </select>
        </div>
        <button type="submit" name="ubah" class="btn btn-success">Simpan</button>
        <a href="info_pelanggan.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../auth/logout.php'; ?>