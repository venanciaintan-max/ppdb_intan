<?php
session_start();
include 'koneksi.php';
$username = trim($_POST['username']);
$password = $_POST['password'];
$recaptcha = $_POST['g-recaptcha-response'];
$secretKey = "6LeVh2orAAAAAAyHVFbpTcXjJI1ex8IVtshlq596";
$response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptcha");
$responseKeys = json_decode($response, true);

if (!$responseKeys["success"]) {
    echo "<!DOCTYPE html><html><head>
    <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script></head><body>
    <script>
    swal({
        title: 'Verifikasi Gagal!',
        text: 'Silakan selesaikan verifikasi reCAPTCHA terlebih dahulu.',
        icon: 'warning',
        button: 'Kembali'
    }).then(() => window.history.back());
    </script></body></html>";
    exit;
}
$stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if ($user['status'] != 'Y') {
        echo "<!DOCTYPE html><html><head>
        <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script></head><body>
        <script>
        swal({
            title: 'Akun Nonaktif!',
            text: 'Akun Anda belum aktif. Hubungi admin sekolah.',
            icon: 'error',
            button: 'OK'
        }).then(() => window.history.back());
        </script></body></html>";
        exit;
    }

    if (password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['whatsapp'] = $user['whatsapp'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            echo "<!DOCTYPE html><html><head>
            <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script></head><body>
            <script>
            swal({
                title: 'Berhasil Login!',
                text: 'Selamat datang, {$user['nama']}!',
                icon: 'success',
                button: 'Lanjutkan'
            }).then(() => window.location.href = './admin/index.php');
            </script></body></html>";
        } elseif ($user['role'] == 'siswa') {
            echo "<!DOCTYPE html><html><head>
            <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script></head><body>
            <script>
            swal({
                title: 'Berhasil Login!',
                text: 'Selamat datang, {$user['nama']}!',
                icon: 'success',
                button: 'Lanjutkan'
            }).then(() => window.location.href = './siswa/index.php');
            </script></body></html>";
        } elseif ($user['role'] == 'kepsek') {
            echo "<!DOCTYPE html><html><head>
            <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script></head><body>
            <script>
            swal({
                title: 'Berhasil Login!',
                text: 'Selamat datang, {$user['nama']}!',
                icon: 'success',
                button: 'Lanjutkan'
            }).then(() => window.location.href = './kepsek/index.php');
            </script></body></html>";
        }
    } else {
        echo "<!DOCTYPE html><html><head>
        <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script></head><body>
        <script>
        swal({
            title: 'Gagal!',
            text: 'Password salah.',
            icon: 'error',
            button: 'Coba Lagi'
        }).then(() => window.history.back());
        </script></body></html>";
    }
} else {
    echo "<!DOCTYPE html><html><head>
    <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script></head><body>
    <script>
    swal({
        title: 'Gagal!',
        text: 'Username tidak ditemukan.',
        icon: 'error',
        button: 'Coba Lagi'
    }).then(() => window.history.back());
    </script></body></html>";
}
