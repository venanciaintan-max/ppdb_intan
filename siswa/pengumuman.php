<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['id_user'])) {
  header("Location: login.php");
  exit;
}

$id_user = $_SESSION['id_user'];
$stmt = $conn->prepare("
    SELECT p.status AS status_pengumuman, p.dokumen, u.nama, d.status, d.nisn, d.asal_sekolah 
    FROM pengumuman p 
    JOIN user u ON p.id_siswa = u.id 
    JOIN pendaftaran d ON d.id_siswa = u.id
    WHERE u.id = ?
");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

$nama = $data['nama'] ?? 'Nama Tidak Ditemukan';
$status = $data['status'] ?? null;
$nisn = $data['nisn'] ?? null;
$asal_sekolah = $data['asal_sekolah'] ?? null;

$warna = 'warning';
$pesan = "Status kelulusan Anda belum diumumkan. Silakan cek kembali nanti.";

if ($status === 'Lulus') {
  $warna = 'success';
  $pesan = "Selamat <b>$nama</b>, Anda dinyatakan <span class='text-success'><strong>LULUS</strong></span> dalam seleksi penerimaan peserta didik baru.";
} elseif ($status === 'Tidak Lulus') {
  $warna = 'danger';
  $pesan = "Mohon maaf <b>$nama</b>, Anda <span class='text-danger'><strong>TIDAK LULUS</strong></span> dalam seleksi penerimaan peserta didik baru.";
}
?>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Pengumuman | PPDB</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <div class="content-wrapper pt-4">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-8">
            <div class="card border-<?php echo $warna; ?>">
              <div class="card-header bg-<?php echo $warna; ?> text-white">
                <h4 class="mb-0"><i class="fas fa-bullhorn"></i> Pengumuman Hasil Seleksi</h4>
              </div>
              <div class="card-body text-center">
                <p class="lead"><?= $pesan; ?></p>

                <?php if ($status): ?>
                  <table class="table table-bordered mt-3">
                    <tr>
                      <th>Nama</th>
                      <td><?= htmlspecialchars($nama); ?></td>
                    </tr>
                    <tr>
                      <th>NISN</th>
                      <td><?= htmlspecialchars($nisn); ?></td>
                    </tr>
                    <tr>
                      <th>Asal Sekolah</th>
                      <td><?= htmlspecialchars($asal_sekolah); ?></td>
                    </tr>
                    <tr>
                      <th>Status</th>
                      <td>
                        <?php if ($status == 'Lulus'): ?>
                          <span class="badge badge-success">LULUS</span>
                        <?php elseif ($status == 'Tidak Lulus'): ?>
                          <span class="badge badge-danger">TIDAK LULUS</span>
                        <?php else: ?>
                          <span class="badge badge-warning">Belum Diumumkan</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  </table>
                <?php endif; ?>

                <?php if (!empty($data) && $data['status_pengumuman'] == 'Sudah Diumumkan' && !empty($data['dokumen'])): ?>
                  <button class="btn btn-success mt-3"
                    onclick="window.open('../assets/dokumen/<?= htmlspecialchars($data['dokumen']) ?>', '_blank')">
                    <i class="fas fa-eye"></i> Lihat Bukti Kelulusan
                  </button>
                <?php endif; ?>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>

</html>

<?php include 'footer.php'; ?>