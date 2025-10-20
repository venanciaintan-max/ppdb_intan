<?php
// kosongkan output, redirect, session, dll bisa di sini jika perlu
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: rgb(150, 24, 45);">
  <!-- Brand Logo -->
  <a href="dashboard-admin.php" class="brand-link text-center">
    <img src="./gambar/logo.png" alt="Logo Kecil" style="height: 50px; width: auto;">
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" role="menu" data-accordion="false">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="index.php" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt text-white"></i>
            <p class="text-white">Dashboard</p>
          </a>
        </li>

        <!-- Verifikasi -->
        <li class="nav-item">
          <a href="pendaftaran.php" class="nav-link">
            <i class="nav-icon fas fa-user-check text-white"></i>
            <p class="text-white">Verifikasi Siswa</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="agenda.php" class="nav-link">
            <i class="nav-icon fas fa-thumbtack text-white"></i>
            <p class="text-white">Agenda dan Informasi</p>
          </a>
        </li>

        <!-- Pengumuman -->
        <li class="nav-item">
          <a href="pengumuman.php" class="nav-link">
            <i class="nav-icon fas fa-bullhorn text-white"></i>
            <p class="text-white">Pengumuman</p>
          </a>
        </li>

        <!-- Data Siswa -->
        <li class="nav-item">
          <a href="galeri.php" class="nav-link">
            <i class="nav-icon fas fa-users text-white"></i>
            <p class="text-white">Data Galeri</p>
          </a>
        </li>
        
        <!-- Pengaturan Akun -->
        <li class="nav-item">
          <a href="pengaturan.php" class="nav-link">
            <i class="nav-icon fas fa-user-cog text-white"></i>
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