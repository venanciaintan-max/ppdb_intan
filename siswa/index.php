<?php
include 'koneksi.php';
session_start();

$id_user = $_SESSION['id_user'] ?? 0;
$status = 'Belum Lengkap';
$status_berkas = 'Belum Lengkap';
$id_pendaftaran = 0;

// Ambil data pendaftaran
$stmt1 = $conn->prepare("SELECT * FROM pendaftaran WHERE id_siswa = ?");
$stmt1->bind_param("i", $id_user);
$stmt1->execute();
$result1 = $stmt1->get_result();

if ($row = $result1->fetch_assoc()) {
  $id_pendaftaran = $row['id'];

  // Cek kelengkapan data pendaftaran
  $lengkap = true;
  foreach ($row as $key => $value) {
    if (in_array($key, ['id', 'id_siswa']))
      continue;
    if (is_null($value) || trim($value) === '') {
      $lengkap = false;
      break;
    }
  }
  $status = $lengkap ? 'Lengkap' : 'Belum Lengkap';
}
$stmt1->close();

// Cek kelengkapan berkas wajib
$kolom_wajib = ['pas_foto', 'kk', 'akta', 'ijazah_skhu', 'berkas_rapot', 'kartu_identitas'];
if ($id_pendaftaran > 0) {
  $stmt2 = $conn->prepare("SELECT " . implode(',', $kolom_wajib) . " FROM berkas WHERE id_pendaftaran = ?");
  $stmt2->bind_param("i", $id_pendaftaran);
  $stmt2->execute();
  $result2 = $stmt2->get_result();

  if ($data = $result2->fetch_assoc()) {
    $lengkap_berkas = true;
    foreach ($kolom_wajib as $kolom) {
      if (empty($data[$kolom])) {
        $lengkap_berkas = false;
        break;
      }
    }
    $status_berkas = $lengkap_berkas ? 'Lengkap' : 'Belum Lengkap';
  }
  $stmt2->close();
}
$pesanBaru = 0;
$queryPesan = $conn->prepare("SELECT COUNT(*) as total FROM kotak_masuk WHERE id_siswa = ?");
$queryPesan->bind_param("i", $id_user);
$queryPesan->execute();
$resultPesan = $queryPesan->get_result();
if ($row = $resultPesan->fetch_assoc()) {
  $pesanBaru = $row['total'];
}
$queryPesan->close();
?>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="content-wrapper" style="background-color: rgb(150, 24, 45); min-height: 100vh;">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="col-sm-12">
          <h1 class="m-0 text-white">Dashboard Siswa</h1>
          <p class="text-white-50">
            Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>. Berikut ringkasan status
            pendaftaran Anda.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">

        <!-- Pendaftaran -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info shadow">
            <div class="inner">
              <h4><?php echo $status; ?></h4>
              <p>Biodata</p>
            </div>
            <div class="icon">
              <i class="ion ion-document-text"></i>
            </div>
            <a href="pendaftaran.php" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>


        <!-- Pengumuman -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success shadow">
            <div class="inner">
              <h4>test</h4>
              <p>Pengumuman</p>
            </div>
            <div class="icon">
              <i class="ion ion-speakerphone"></i>
            </div>
            <a href="pengumuman.php" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Biodata -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning shadow">
            <div class="inner">
              <h4><?php echo $status_berkas; ?></h4>
              <p>Berkas</p>
            </div>
            <div class="icon">
              <i class="ion ion-document-text"></i>
            </div>
            <a href="pendaftaran.php" class="small-box-footer">Lihat
              <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger shadow">
            <div class="inner">
              <h3><?= $pesanBaru ?></h3>
              <p>Pesan Baru</p>
            </div>
            <div class="icon">
              <i class="ion ion-email-unread"></i>
            </div>
            <a href="kotak_masuk.php" class="small-box-footer">
              Buka Pesan <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

<!-- SweetAlert for flash message -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (isset($_SESSION['pesan_sukses'])): ?>
  <script>
    Swal.fire("Sukses!", "<?= $_SESSION['pesan_sukses'] ?>", "success");
  </script>
  <?php unset($_SESSION['pesan_sukses']); endif; ?>

<?php if (isset($_SESSION['pesan_gagal'])): ?>
  <script>
    Swal.fire("Gagal!", "<?= $_SESSION['pesan_gagal'] ?>", "error");
  </script>
  <?php unset($_SESSION['pesan_gagal']); endif; ?>

<?php include 'footer.php'; ?>