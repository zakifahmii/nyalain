<?php

// Hapus cookie PHPSESSID
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}
echo "
    <script type='text/javascript'>
    alert('Logout berhasil')
    window.location = '../../';
    </script>
    ";
exit;
