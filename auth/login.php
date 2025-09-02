<?php
session_start();
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nyalain - Login</title>
    <link rel="shortcut icon" href="../assets/img/nyalain-logo.png" type="image/x-icon">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/login-reg.css">
</head>

<body>
    <div class="login-container d-flex justify-content-center align-items-center vh-100">
        <div class="login-card p-4 shadow rounded">
            <div class="text-center mb-4">
                <img src="../assets/img/nyalain-logo.png" alt="Logo Nyalain" width="100" class="mb-2">
                <p class="text-muted">Masuk untuk melanjutkan</p>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="controller/login.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                        placeholder="Masukkan username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Masukkan password" required>
                </div>
                <p><a href="#" class="text-link">Lupa Password?</a></p>
                <button type="submit" class="btn btn-login w-100">Masuk</button><br>
                <p class="text-center mb-0 mt-2">Belum punya akun? <a href="register.php"
                        class="text-link fw-bold">Daftar</a></p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>