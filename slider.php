<!-- slider.php -->
<div class="container-fluid py-4" style="background-color: rgb(150, 24, 45);">
  <div class="row align-items-center">
    <!-- Kiri: Teks Selamat Datang -->
    <div class="col-md-6 px-5 d-flex flex-column justify-content-center" style="height: 530px;">
      <h1 class="display-4 fw-bold text-white"
          style="text-shadow: 2px 2px 5px rgba(0,0,0,0.7);">
          Selamat Datang di PPDB SMA Katolik Baleriwu Danga
      </h1>
      <p class="lead mt-3 text-white" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">
          Penerimaan Peserta Didik Baru Tahun <?= date("Y") . "/" . (date("Y") + 1) ?>
      </p>
      <a href="daftar.php" class="btn btn-light btn-lg mt-3"
          style="color: rgb(150, 24, 45); font-weight: bold;">Daftar Sekarang</a>
    </div>

    <!-- Kanan: Gambar Statis -->
    <div class="col-md-6 p-0">
      <img src="assets/img/landing.svg" class="d-block w-100" alt="Gambar PPDB"
           style="height: 530px; object-fit: cover;">
    </div>
  </div>
</div>
