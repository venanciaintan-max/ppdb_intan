<?php
include '../koneksi.php';
$id_user = $_SESSION['id_user'];
$qPesan = $conn->prepare("SELECT COUNT(*) as total FROM kotak_masuk WHERE id_siswa = ?");
$qPesan->bind_param("i", $id_user);
$qPesan->execute();
$resPesan = $qPesan->get_result()->fetch_assoc();
$jumlahPesanMasuk = $resPesan['total'] ?? 0;
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: rgb(150, 24, 45);">
  <!-- Brand Logo -->
  <a href="dashboard.php" class="brand-link text-center">
    <img src="./gambar/logo.png" alt="Logo" style="height: 50px; width: auto;">
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar Menu -->
    <nav class="mt-4">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="index.php" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt text-white"></i>
            <p class="text-white">Dashboard</p>
          </a>
        </li>

        <!-- Pendaftaran -->
        <li class="nav-item">
          <a href="pendaftaran.php" class="nav-link">
            <i class="nav-icon fas fa-file-alt text-white"></i>
            <p class="text-white">Formulir Pendaftaran</p>
          </a>
        </li>

        <!-- Pengumuman -->
        <li class="nav-item">
          <a href="pengumuman.php" class="nav-link">
            <i class="nav-icon fas fa-bullhorn text-white"></i>
            <p class="text-white">Pengumuman</p>
          </a>
        </li>

        <!-- Pesan -->
        <li class="nav-item">
          <a href="kotak_masuk.php" class="nav-link">
            <i class="nav-icon fas fa-envelope text-white"></i>
            <p class="text-white">
              Kotak Masuk
              <?php if ($jumlahPesanMasuk > 0): ?>
                <span class="right badge badge-danger"><?= $jumlahPesanMasuk ?></span>
              <?php endif; ?>
            </p>
          </a>
        </li>

        <!-- Akun -->
        <li class="nav-item">
          <a href="profil.php" class="nav-link">
            <i class="nav-icon fas fa-cog text-white"></i>
            <p class="text-white">Pengaturan Akun</p>
          </a>
        </li>

        <!-- Logout -->
        <li class="nav-item">
          <a href="logout.php" class="nav-link">
            <i class="nav-icon fas fa-sign-out-alt text-white"></i>
            <p class="text-white">Logout</p>
          </a>
        </li>

      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>