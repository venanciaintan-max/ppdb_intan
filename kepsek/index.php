<?php
include '../koneksi.php';
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'kepsek') {
  header("Location: ../login.php");
  exit;
}
$query = "SELECT COUNT(*) AS total FROM pendaftaran WHERE status != 'Lulus'";
$result = $conn->query($query);
$totalPendaftar = 0;

$queryTerbaru = "SELECT nama, nisn, status FROM pendaftaran ORDER BY created_at DESC LIMIT 5";
$resultTerbaru = $conn->query($queryTerbaru);

if ($row = $result->fetch_assoc()) {
  $totalPendaftar = $row['total'];
}
$queryLulus = "SELECT COUNT(*) AS total_lulus FROM pendaftaran WHERE status = 'Lulus'";
$resultLulus = $conn->query($queryLulus);
$totalLulus = 0;

if ($rowLulus = $resultLulus->fetch_assoc()) {
  $totalLulus = $rowLulus['total_lulus'];
}

$queryPending = "SELECT COUNT(*) AS total_pending FROM pendaftaran WHERE status = 'Pending'";
$resultPending = $conn->query($queryPending);
$totalPending = 0;

if ($rowPending = $resultPending->fetch_assoc()) {
  $totalPending = $rowPending['total_pending'];
}

$queryPengumuman = "SELECT COUNT(*) AS total_pengumuman FROM pengumuman";
$resultPengumuman = $conn->query($queryPengumuman);
$totalPengumuman = 0;

if ($rowPengumuman = $resultPengumuman->fetch_assoc()) {
  $totalPengumuman = $rowPengumuman['total_pengumuman'];
}
?>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="content-wrapper" style="background-color: rgb(150,24,45);">
  <!-- Content Header -->
  <div class="content-header bg-[rgb(150,24,45)] text-white py-3 shadow-sm">
    <div class="container-fluid">
      <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Dashboard Kepala Sekolah SMAK Baleriwu Danga</h1>
        <small>Selamat datang, Kepala Sekolah. Berikut ringkasan data PPDB saat ini.</small>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content mt-3">
    <div class="container-fluid">

      <!-- Info Boxes -->
      <div class="row">
        <div class="col-md-3 col-sm-6 col-12">
          <div class="info-box bg-primary text-white shadow">
            <span class="info-box-icon"><i class="fas fa-user-plus"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Pendaftar</span>
              <span class="info-box-number"><?= $totalPendaftar ?></span>
            </div>
          </div>
        </div>


        <div class="col-md-3 col-sm-6 col-12">
          <div class="info-box bg-success text-white shadow">
            <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Terverifikasi</span>
              <span class="info-box-number"><?= $totalLulus ?></span>
            </div>
          </div>
        </div>


        <div class="col-md-3 col-sm-6 col-12">
          <div class="info-box bg-warning text-white shadow">
            <span class="info-box-icon"><i class="fas fa-hourglass-half"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Belum Verifikasi</span>
              <span class="info-box-number"><?= $totalPending ?></span>
            </div>
          </div>
        </div>


        <div class="col-md-3 col-sm-6 col-12">
          <div class="info-box bg-danger text-white shadow">
            <span class="info-box-icon"><i class="fas fa-envelope"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Data Pengumuman</span>
              <span class="info-box-number"><?= $totalPengumuman ?></span>
            </div>
          </div>
        </div>

      </div>

      <div class="row">

        <!-- Tabel Pendaftar Terbaru -->
        <div class="col-md-6">
          <div class="card shadow">
            <div class="card-header bg-secondary text-white">
              Pendaftar Terbaru
            </div>
            <div class="card-body p-0">
              <table class="table table-striped m-0">
                <thead>
                  <tr>
                    <th>Nama</th>
                    <th>NISN</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = $resultTerbaru->fetch_assoc()): ?>
                    <?php
                    $statusText = '';
                    $badgeClass = '';
                    if ($row['status'] == 'Lulus') {
                      $statusText = 'Terverifikasi';
                      $badgeClass = 'success';
                    } elseif ($row['status'] == 'Pending') {
                      $statusText = 'Belum Diverifikasi';
                      $badgeClass = 'warning';
                    } elseif ($row['status'] == 'Tidak Lulus') {
                      $statusText = 'Ditolak';
                      $badgeClass = 'danger';
                    }
                    ?>
                    <tr>
                      <td><?= htmlspecialchars($row['nama']) ?></td>
                      <td><?= htmlspecialchars($row['nisn']) ?></td>
                      <td><span class="badge badge-<?= $badgeClass ?>"><?= $statusText ?></span></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>

              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>

<?php include 'footer.php'; ?>