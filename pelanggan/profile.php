<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-pelanggan.php';
checkLogin();

$id_user = $_SESSION['id_user'];
$data = getDataPelanggan($conn, $id_user);

if (isset($_POST['ubah_profil'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    if (ubahProfilPelanggan($conn, $id_user, $username, $password)) {
        echo "<script>alert('Profil berhasil diperbarui'); window.location='profile.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui profil');</script>";
    }
}
?>

<title>Profil <?= htmlspecialchars($data['nama_lengkap']); ?></title>
<link rel="stylesheet" href="../assets/css/profil-layout.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">

<div class="row">
    <div class="container">
        <div class="profile-header">
            <h1>Profile</h1>
        </div>

        <div class="profile-content">
            <div class="about-section">
                <h2>Tentang <?= htmlspecialchars($data['nama_lengkap']); ?></h2>
                <p class="about-text">
                    Saya adalah <?= htmlspecialchars($data['nama_lengkap']); ?> dengan username
                    <?= htmlspecialchars($data['username']); ?>, berdomisili
                    di <?= htmlspecialchars($data['alamat']); ?>. Sebagai pelanggan golongan rumah
                    <?= htmlspecialchars($data['golongan']); ?>, saya
                    terdaftar dengan nomor meteran <?= htmlspecialchars($data['no_meter']); ?> dalam sistem
                    kelistrikan Nyalain.
                </p>
            </div>

            <div class="profile-image-section">
                <img src="../assets/img/nyalain-logo.png" class="profile-image">
            </div>

            <div class="details-section">
                <ul class="details-list">
                    <h2>Edit Profil</h2>
                    <form method="post">
                        <li>
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control"
                                value="<?= $data['nama_lengkap']; ?>" readonly>
                        </li>
                        <li>
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="<?= $data['username']; ?>"
                                required>
                        </li>
                        <li>
                            <label>Password Baru (opsional)</label>
                            <input type="password" name="password" class="form-control"
                                placeholder="Isi jika ingin mengubah password">
                        </li>
                        <li>
                            <label>Alamat Lengkap</label>
                            <input type="text" name="alamat" class="form-control" value="<?= $data['alamat']; ?>"
                                readonly>
                        </li>
                        <li>
                            <label>Nomor Meteran</label>
                            <input type="text" name="no_meter" class="form-control" value="<?= $data['no_meter']; ?>"
                                readonly>
                        </li>
                        <li>
                            <label>Golongan Rumah</label>
                            <input type="text" name="golongan" class="form-control" value="<?= $data['golongan']; ?>"
                                readonly>
                        </li>
                        <button type="submit" name="ubah_profil" class="btn btn-success">Simpan</button>
                    </form>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../auth/logout.php'; ?>