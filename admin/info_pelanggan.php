<?php
include '../koneksi.php';
include '../functions.php';
include '../layouts/navbar-admin.php';

checkLogin();
checkAdmin();

$id_user = $_SESSION['id_user'];

$dataAdmin = getDataAdmin($conn, $id_user);
$infoPelanggan = mysqli_query($conn, "
    SELECT users.id_user, users.nama_lengkap, users.username, pelanggan.id_pelanggan, pelanggan.no_meter, pelanggan.alamat, pelanggan.golongan
    FROM users JOIN pelanggan ON users.id_user = pelanggan.id_user
    WHERE users.role = 'Pelanggan'
");

?>

<body>
    <title>Halaman Informasi Pelanggan</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <div class="row">
        <h2>Informasi Pelanggan</h2>
        <?php if (mysqli_num_rows($infoPelanggan) > 0): ?>
        <table class="table table-striped-columns">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>No Meter</th>
                    <th>Alamat</th>
                    <th>Golongan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($infoPelanggan)): ?>
                <tr>
                    <td><?= $row['nama_lengkap']; ?></td>
                    <td><?= $row['username']; ?></td>
                    <td><?= $row['no_meter']; ?></td>
                    <td><?= $row['alamat']; ?></td>
                    <td><?= $row['golongan']; ?></td>
                    <td>
                        <a href="edit_pelanggan.php?id=<?= $row['id_user']; ?>" class="btn btn-sm btn-warning"><i
                                class="fas fa-pencil-alt"></i></a>
                        <a href="hapus_pelanggan.php?id=<?= $row['id_user']; ?>"
                            onclick="return confirm('Hapus pelanggan ini?');" class="btn btn-sm btn-danger"><i
                                class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-danger mt-4">Belum ada pelanggan yang terdaftar.</div>
        <?php endif; ?>
    </div>
</body>
<?php include '../auth/logout.php'; ?>