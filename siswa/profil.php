<?php
session_start();
include 'koneksi.php';

$id_user = $_SESSION['id_user'] ?? 0;

// Ambil data user
$stmt = $conn->prepare("SELECT nama, username, whatsapp FROM user WHERE id = ?");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama_lengkap = $_POST['nama_lengkap'] ?? '';
  $whatsapp = $_POST['whatsapp'] ?? '';
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  if (!empty($password)) {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE user SET nama=?, whatsapp=?, username=?, password=? WHERE id=?");
    $stmt->bind_param("ssssi", $nama_lengkap, $whatsapp, $username, $hashed, $id_user);
  } else {
    $stmt = $conn->prepare("UPDATE user SET nama=?, whatsapp=?, username=? WHERE id=?");
    $stmt->bind_param("sssi", $nama_lengkap, $whatsapp, $username, $id_user);
  }

  $stmt->execute();
  $stmt->close();

  echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
  echo "<script>
  document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: 'Profil berhasil diperbarui!',
      confirmButtonText: 'OK'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = 'profil.php';
      }
    });
  });
</script>";


  exit;
}

?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Edit Profil Siswa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- AdminLTE + Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <div class="content-wrapper pt-4">
      <div class="container">
        <div class="card card-primary shadow">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-edit"></i> Edit Profil Siswa</h3>
          </div>
          <form method="POST">
            <div class="card-body">
              <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required value="<?= htmlspecialchars($_SESSION['nama']) ?>">
              </div>
              <div class="form-group">
                <label for="email">Whatsapp</label>
                <input type="number" class="form-control" id="whatsapp" name="whatsapp" required value="<?= htmlspecialchars($_SESSION['whatsapp']) ?>">
              </div>
              <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required value="<?= htmlspecialchars($_SESSION['username']) ?>">
              </div>
              <div class="form-group">
                <label for="password">Password Baru <small>(Kosongkan jika tidak ingin mengganti)</small></label>
                <input type="password" class="form-control" id="password" name="password">
              </div>
            </div>
            <div class="card-footer text-right">
              <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Perubahan
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- AdminLTE JS -->
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>

</html>

<?php include 'footer.php'; ?>