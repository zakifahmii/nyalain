<?php
session_start();
require 'koneksi.php';

function query($sql)
{
    global $conn;
    $rows = [];
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Cek Login
function checkLogin()
{
    if (!isset($_SESSION['id_user'])) {
        // Menggunakan notifikasi alert untuk memberitahu user
        echo "
        <script type='text/javascript'>
            alert('Mohon maaf, anda belum login!')
            window.location = '../auth/login.php';
        </script>";
    }
}

// Cek user
function checkAdmin()
{
    if ($_SESSION['role'] !== 'Admin') {
        // Menggunakan notifikasi alert untuk memberitahu user
        echo "
        <script type='text/javascript'>
            alert('Mohon maaf, anda bukan Admin!')
            window.location = '../auth/login.php';
        </script>";
    }
}

function getDataAdmin($conn, $id_user)
{
    $ambilDataAdmin = mysqli_query($conn, "
    select * from users where id_user = '$id_user'
    ");
    return mysqli_fetch_assoc($ambilDataAdmin);
}

function checkPelanggan()
{
    if ($_SESSION['role'] !== 'Pelanggan') {
        // Menggunakan notifikasi alert untuk memberitahu user
        echo "
        <script type='text/javascript'>
            alert('Mohon maaf, anda bukan Pelanggan!')
            window.location = '../auth/login.php';
        </script>";
    }
}

function getDataPelanggan($conn, $id_user)
{
    $ambilDataPelanggan = mysqli_query($conn, "
    select users.nama_lengkap, pelanggan.id_pelanggan, pelanggan.no_meter, pelanggan.golongan, pelanggan.alamat, users.username
    FROM users JOIN pelanggan
    ON users.id_user = pelanggan.id_user WHERE users.id_user = '$id_user'
    ");
    return mysqli_fetch_assoc(result: $ambilDataPelanggan);
}

function ubahProfilAdmin($conn, $id_user, $nama_lengkap, $username)
{
    mysqli_query($conn, "UPDATE users SET nama_lengkap='$nama_lengkap', username='$username' WHERE id_user = $id_user");
    return mysqli_affected_rows($conn) > 0;
}

function ubahProfilPelanggan($conn, $id_user, $username, $password = null)
{
    if ($password) {
        $ubahProfile = "UPDATE users SET username='$username', password='$password' WHERE id_user=$id_user";
    } else {
        $ubahProfile = "UPDATE users SET username='$username' WHERE id_user=$id_user";
    }
    return mysqli_query($conn, $ubahProfile);
}

function getTotalTagihan($conn, $idPelanggan)
{
    $hasil = mysqli_query($conn, "
    select count(*) as total from tagihan where id_pelanggan = '$idPelanggan'
    ");
    return mysqli_fetch_assoc($hasil)['total'];
}

function getTagihanBelumLunas($conn, $idPelanggan)
{
    $hasil = mysqli_query(
        $conn,
        "select count(*) as total from tagihan
        where id_pelanggan = '$idPelanggan' and status = 'Belum Lunas'"
    );
    return mysqli_fetch_assoc($hasil)['total'];
}

function getLastPembayaran($conn, $idPelanggan)
{
    $hasil = mysqli_query(
        $conn,
        "select pembayaran.jumlah_bayar from pembayaran 
        join tagihan on pembayaran.id_tagihan = tagihan.id_tagihan 
        where tagihan.id_pelanggan = '$idPelanggan'
        order by pembayaran.tanggal_bayar desc limit 1"
    );
    $row = mysqli_fetch_assoc($hasil);
    return $row ? $row['jumlah_bayar'] : 0;
}

function profile($functionName, $callback)
{
    $startTime = microtime(true);
    $startMemory = memory_get_usage();

    // Jalankan fungsi yang diprofiling
    $result = $callback();

    $endTime = microtime(true);
    $endMemory = memory_get_usage();

    $executionTime = ($endTime - $startTime) * 1000; // dalam ms
    $memoryUsage = ($endMemory - $startMemory) / 1024; // dalam KB

    echo "<pre>Profiling [$functionName]: Waktu = {$executionTime} ms | Memori = {$memoryUsage} KB</pre>";

    return $result;
}
