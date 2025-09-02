<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-admin.php';

checkLogin();
checkAdmin();

$id_user = $_SESSION['id_user'];
$data = getDataAdmin($conn, $id_user); // Buat function ini di functions.php

if (isset($_POST['ubah_profil'])) {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);

    if (ubahProfilAdmin($conn, $id_user, $nama_lengkap, $username)) {
        echo "<script>alert('Profil admin berhasil diperbarui!'); window.location='profile.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui profil');</script>";
    }
}
?>
<title>Profil Admin</title>
<link rel="stylesheet" href="../assets/css/dashboard.css">
<link rel="stylesheet" href="../assets/css/profil-layout.css">

<div class="row">
    <div class="container">
        <div class="profile-header">
            <h1>Profil Admin</h1>
        </div>

        <div class="profile-content">
            <div class="about-section">
                <h2>Tentang <?= htmlspecialchars($data['nama_lengkap']); ?></h2>
                <p class="about-text">
                    Saya adalah admin dengan nama <?= htmlspecialchars($data['nama_lengkap']); ?>, username
                    <?= htmlspecialchars($data['username']); ?>. Saya bertanggung jawab mengelola sistem Nyalain.
                </p>
            </div>

            <div class="profile-image-section">
                <img src="../assets/img/nyalain-logo.png" class="profile-image">
            </div>

            <div class="details-section">
                <h2>Edit Profil</h2>
                <form method="post" class="details-list">
                    <li>
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control"
                            value="<?= $data['nama_lengkap']; ?>" required>
                    </li>
                    <li>
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $data['username']; ?>"
                            required>
                    </li>
                    <li>
                        <label>Role</label>
                        <input type="text" class="form-control" value="<?= $data['role']; ?>" readonly>
                    </li>
                    <button type="submit" name="ubah_profil" class="btn btn-success mt-3">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../auth/logout.php'; ?>