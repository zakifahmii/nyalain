<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nyalain - Login</title>
    <link rel="shortcut icon" href="assets/img/nyalain-logo.png" type="image/x-icon">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/login-reg.css">
</head>

<body>
    <div class="login-container d-flex justify-content-center align-items-center vh-100">
        <div class="regis-card p-4 shadow rounded">
            <div class="text-center mb-4">
                <img src="../assets/img/nyalain-logo.png" alt="Logo Nyalain" width="100" class="mb-2">
                <p class="text-muted">Silakan Lakukan Pendaftaran</p>
            </div>
            <form class="row g-3" action="controller/register.php" method="POST">
                <div class="col-md-6">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                        placeholder="Masukkan username" required>
                </div>
                <div class="col-md-6">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Masukkan password" required>
                </div>
                <div class="col-12">
                    <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                        placeholder="Masukkan Nama Lengkap" required>
                </div>
                <div class="col-12">
                    <label for="alamat" class="form-label fw-semibold">Alamat Rumah</label>
                    <input type="text" class="form-control" id="alamat" name="alamat"
                        placeholder="Masukkan Alamat Rumah" required>
                </div>
                <div class="col-md-6">
                    <label for="no_meter" class="form-label fw-semibold">Nomor Meteran</label>
                    <input type="number" class="form-control" id="no_meter" name="no_meter"
                        placeholder="Masukkan Nomor Meteran Rumah" required>
                </div>
                <div class="col-md-6">
                    <label for="golongan" class="form-label fw-semibold">Golongan</label>
                    <select id="golongan" class="form-select" name="golongan" required>
                        <option value="R-1">R-1</option>
                        <option value="R-2">R-2</option>
                        <option value="R-3">R-3</option>
                        <option value="B-1">B-1</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-regis">Daftar</button>
                </div>
                <p class="text-center mb-0 mt-2">Sudah punya akun? <a href="login.php"
                        class="text-link fw-bold">Masuk</a></p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>