<?php
include 'koneksi.php';

$nama = trim($_POST['nama']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$konfirmasi = $_POST['konfirmasi_password'];
$role = 'siswa';
$status = 'Y';

// Validasi Password
if ($password !== $konfirmasi) {
    echo "<!DOCTYPE html><html><head>
    <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script>
    </head><body>
    <script>
    swal({
        title: 'Gagal!',
        text: 'Password dan konfirmasi tidak cocok.',
        icon: 'error',
        button: 'Coba Lagi'
    }).then(() => {
        window.history.back();
    });
    </script></body></html>";
    exit;
}

// Cek Username
$cek = $conn->prepare("SELECT * FROM user WHERE username = ?");
$cek->bind_param("s", $username);
$cek->execute();
$result = $cek->get_result();

if ($result->num_rows > 0) {
    echo "<!DOCTYPE html><html><head>
    <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script>
    </head><body>
    <script>
    swal({
        title: 'Gagal!',
        text: 'Username sudah digunakan. Silakan pilih yang lain.',
        icon: 'warning',
        button: 'Kembali'
    }).then(() => {
        window.history.back();
    });
    </script></body></html>";
    exit;
}

// Simpan Akun
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO user (nama, username, password, role, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nama, $username, $hashedPassword, $role, $status);

if ($stmt->execute()) {
    $id_user = $stmt->insert_id;

    // Insert ke tabel pendaftaran
    $insertPendaftaran = $conn->prepare("INSERT INTO pendaftaran (id_siswa) VALUES (?)");
    $insertPendaftaran->bind_param("i", $id_user);
    $insertPendaftaran->execute();
    $id_pendaftaran = $conn->insert_id;
    $insertPendaftaran->close();

    // Insert ke tabel berkas
    $insertBerkas = $conn->prepare("INSERT INTO berkas (id_pendaftaran) VALUES (?)");
    $insertBerkas->bind_param("i", $id_pendaftaran);
    $insertBerkas->execute();
    $insertBerkas->close();

    // Insert ke tabel rapor sebanyak jumlah mapel (misal 9 mapel)
    $mapel = [
        "Bahasa Indonesia", "Bahasa Inggris", "Matematika", "IPA",
        "IPS", "PKN", "Penjas", "Seni Budaya", "Prakarya/PKWU"
    ];

    $insertRapor = $conn->prepare("INSERT INTO rapor (id_pendaftaran, mapel) VALUES (?, ?)");
    foreach ($mapel as $m) {
        $insertRapor->bind_param("is", $id_pendaftaran, $m);
        $insertRapor->execute();
    }
    $insertRapor->close();

    echo "<!DOCTYPE html><html><head>
    <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script>
    </head><body>
    <script>
    swal({
        title: 'Berhasil!',
        text: 'Akun berhasil didaftarkan. Silakan login.',
        icon: 'success',
        button: 'OK'
    }).then(() => {
        window.location.href = 'login.php';
    });
    </script></body></html>";
} else {
    echo "<!DOCTYPE html><html><head>
    <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script>
    </head><body>
    <script>
    swal({
        title: 'Gagal!',
        text: 'Terjadi kesalahan saat menyimpan akun.',
        icon: 'error',
        button: 'Coba Lagi'
    }).then(() => {
        window.history.back();
    });
    </script></body></html>";
}

$stmt->close();
$conn->close();
?>
