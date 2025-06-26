<!-- slider.php -->
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">

        <div class="carousel-item active">
            <img src="assets/img/foto2.png" class="d-block w-100" alt="Slide 1"
                style="height: 530px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
                <h1 class="display-4 fw-bold"
                    style="color: rgb(150, 24, 45); text-shadow: 2px 2px 5px rgba(0,0,0,0.7);">
                    Selamat Datang di PPDB
                </h1>
                <p class="lead" style="color: rgb(150, 24, 45); text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">
                    Penerimaan Peserta Didik Baru Tahun <?= date("Y") . "/" . (date("Y") + 1) ?>
                </p>
                <a href="form_pendaftaran.php" class="btn btn-light btn-lg"
                    style="color: rgb(150, 24, 45); font-weight: bold;">Daftar Sekarang</a>
            </div>

        </div>

        <div class="carousel-item">
            <img src="assets/img/foto1.png" class="d-block w-100" alt="Slide 2"
                style="height: 530px; object-fit: cover;">
        </div>

        <div class="carousel-item">
            <img src="assets/img/landing.svg" class="d-block w-100" alt="Slide 3"
                style="height: 530px; object-fit: cover;">
        </div>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>