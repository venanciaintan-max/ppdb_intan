<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>PPDB Sekolah - Beranda</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        html {
            scroll-behavior: smooth;
        }

        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('assets/img/school.jpg') center/cover no-repeat;
            color: white;
            padding: 100px 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }

        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .fade-in.show {
            opacity: 1;
            transform: translateY(0);
        }

        .zoom-in {
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .zoom-in.show {
            opacity: 1;
            transform: scale(1);
        }

        .timeline-step {
            align-items: start;
        }

        .step-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 576px) {
            .timeline-step {
                flex-direction: column;
                align-items: flex-start;
            }

            .step-icon {
                margin-bottom: 10px;
            }
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>
    <?php include 'slider.php'; ?>

    <!-- INFO SECTION -->
    <section class="py-5" style="background-color: rgb(150, 24, 45); color: white;">
        <div class="container">
            <h2 class="text-center mb-5">Informasi Pendaftaran</h2>

            <!-- Tambahkan justify-content-center di sini -->
            <div class="row g-4 justify-content-center">

                <div class="col-md-6 col-lg-4">
                    <div class="p-4 h-100 rounded shadow-sm fade-in" style="
                    background-image: url('https://cdn-icons-png.flaticon.com/512/942/942748.png');
                    background-repeat: no-repeat;
                    background-size: 60px;
                    background-position: top right;
                    background-color: rgba(255, 255, 255, 0.1);">

                        <h5 class="mb-3">📌 Persyaratan Umum</h5>
                        <ul class="list-unstyled">
                            <li>✔️ Fotokopi Ijazah SMP/sederajat</li>
                            <li>✔️ Kartu Keluarga (KK)</li>
                            <li>✔️ Akta Kelahiran</li>
                            <li>✔️ Pas Foto 3x4 (3 lembar, latar merah/biru)</li>
                            <li>✔️ Surat Keterangan Lulus (SKL)</li>
                            <li>✔️ Nilai Rapor kelas 7–9 (semester 1–5)</li>
                            <li>✔️ Berusia maksimal 21 tahun pada tanggal 1 Juli <?= date("Y") ?></li>
                            <li>✔️ Mengisi formulir pendaftaran secara lengkap</li>
                            <li>✔️ Dokumen tambahan sesuai jalur (Zonasi/Prestasi/Afirmasi)</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 fade-in">
                    <div class="p-4 h-100 rounded shadow-sm" style="
                    background-image: url('https://cdn-icons-png.flaticon.com/512/3209/3209265.png');
                    background-repeat: no-repeat;
                    background-size: 60px;
                    background-position: top right;
                    background-color: rgba(255, 255, 255, 0.1);">

                        <h5 class="mb-3">📅 Jadwal & Batas</h5>
                        <ul class="list-unstyled">
                            <?php
                            include 'koneksi.php';
                            $tahun = date('Y');
                            $query = $conn->query("SELECT * FROM agenda ORDER BY gelombang ASC");

                            while ($row = $query->fetch_assoc()):
                                ?>
                                <li class="mt-2">📋 <strong><?= htmlspecialchars($row['gelombang']) ?></strong></li>
                                <ul class="ms-3">
                                    <li>
                                        🗓️ Pendaftaran:
                                        <strong>
                                            <?= date('j', strtotime($row['tgl_pendaftaran_mulai'])) ?>
                                            –
                                            <?= date('j F Y', strtotime($row['tgl_pendaftaran_selesai'])) ?>
                                        </strong>
                                    </li>
                                    <li>
                                        📢 Pengumuman:
                                        <?php if ($row['tgl_pengumuman_mulai'] == $row['tgl_pengumuman_selesai']): ?>
                                            <strong><?= date('j F Y', strtotime($row['tgl_pengumuman_mulai'])) ?></strong>
                                        <?php else: ?>
                                            <strong>
                                                <?= date('j', strtotime($row['tgl_pengumuman_mulai'])) ?>
                                                –
                                                <?= date('j F Y', strtotime($row['tgl_pengumuman_selesai'])) ?>
                                            </strong>
                                        <?php endif; ?>
                                    </li>
                                    <li>
                                        📥 Daftar Ulang:
                                        <strong>
                                            <?= date('j', strtotime($row['tgl_daftar_ulang_mulai'])) ?>
                                            –
                                            <?= date('j F Y', strtotime($row['tgl_daftar_ulang_selesai'])) ?>
                                        </strong>
                                    </li>
                                </ul>
                            <?php endwhile; ?>
                        </ul>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ALUR PENDAFTARAN ONLINE -->
    <section id="alur" class="py-5" style="background-color: rgb(150, 24, 45);">
        <div class="container fade-in zoom-in">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: rgb(255, 255, 255);">Alur Pendaftaran Online</h2>
                <p style="color: rgb(255, 255, 255);">Ikuti langkah-langkah berikut untuk melakukan pendaftaran peserta
                    didik baru
                    secara online</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="timeline">
                        <!-- Step 1 -->
                        <div class="timeline-step d-flex mb-5">
                            <div class="step-icon text-white bg-danger me-4">
                                <i class="bi bi-file-earmark-text-fill"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" style="color: rgb(255, 255, 255);">Isi Formulir Pendaftaran
                                </h5>
                                <p class="mb-0" style="color: rgb(255, 255, 255);">Lengkapi data diri dan informasi
                                    calon siswa pada formulir online yang
                                    tersedia di website.</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="timeline-step d-flex mb-5">
                            <div class="step-icon text-white bg-danger me-4">
                                <i class="bi bi-upload"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" style="color: rgb(255, 255, 255);">Unggah Berkas Persyaratan
                                </h5>
                                <p class="mb-0" style="color: rgb(255, 255, 255);">Upload dokumen penting seperti Kartu
                                    Keluarga, nilai rapor, dan berkas
                                    lainnya.</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="timeline-step d-flex mb-5">
                            <div class="step-icon text-white bg-danger me-4">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" style="color: rgb(255, 255, 255);">Tunggu Verifikasi Panitia
                                </h5>
                                <p class="mb-0" style="color: rgb(255, 255, 255);">Panitia akan memeriksa kelengkapan
                                    dan keabsahan data yang dikirimkan.
                                </p>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="timeline-step d-flex mb-5">
                            <div class="step-icon text-white bg-danger me-4">
                                <i class="bi bi-whatsapp"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" style="color: rgb(255, 255, 255);">Pengumuman</h5>
                                <p class="mb-0" style="color: rgb(255, 255, 255);">Hasil kelulusan akan dikirim langsung
                                    melalui pesan WhatsApp yang
                                    didaftarkan dan di Akun yang terdaftar.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- PROFIL SEKOLAH -->
    <section class="py-5 text-white" style="background-color: rgb(150, 24, 45);">
        <div class="container">
            <div class="row align-items-center g-4 fade-in">
                <div class="col-md-6">
                    <img src="assets/img/slide2.jpg" class="img-fluid rounded shadow" alt="Gedung SMAK Baleriwu Danga">
                </div>
                <div class="col-md-6 fade-in">
                    <h2 class="mb-3">Tentang SMAK Baleriwu Danga</h2>
                    <p>SMAK Baleriwu Danga merupakan sekolah menengah atas Katolik yang berkomitmen membentuk karakter,
                        kedisiplinan, dan kecerdasan spiritual serta akademik bagi seluruh siswanya.</p>
                    <ul>
                        <li>🏫 Fasilitas lengkap dan modern</li>
                        <li>👨‍🏫 Guru berpengalaman dan berdedikasi</li>
                        <li>🎓 Prestasi akademik & non-akademik tingkat provinsi</li>
                        <li>⛪ Pembinaan karakter dan iman Katolik</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- EKSTRAKURIKULER -->
    <section id="galeri" class="py-5 text-white" style="background-color: rgb(150, 24, 45);">
        <div class="container">
            <h2 class="text-center mb-5">Galeri</h2>
            <div class="row text-center g-4 fade-in">
                <?php
                include 'koneksi.php';
                $galeri = $conn->query("SELECT * FROM galeri ORDER BY id DESC");

                while ($row = $galeri->fetch_assoc()):
                    ?>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-transparent border-0 text-white h-100">
                            <img src="assets/galeri/<?= htmlspecialchars($row['foto']) ?>"
                                class="card-img-top rounded shadow" alt="<?= htmlspecialchars($row['nama']) ?>">
                            <div class="card-body">
                                <h5 class="card-title mt-2"><?= htmlspecialchars($row['nama']) ?></h5>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- PROGRAM UNGGULAN -->
    <section class="py-5" style="background-color: rgb(150, 24, 45);">
        <div class="container fade-in zoom-in">
            <div class="text-center text-white mb-5">
                <h2 class="fw-bold">Program Unggulan SMAK Baleriwu Danga</h2>
                <p>Mengembangkan potensi siswa secara menyeluruh melalui program-program unggulan
                    kami</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded shadow h-100">
                        <h5>📚 Bimbingan Akademik Intensif</h5>
                        <p>Program pendampingan belajar untuk persiapan UTBK, olimpiade, dan ujian sekolah.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded shadow h-100">
                        <h5>🌐 Kelas Digital</h5>
                        <p>Penerapan teknologi pembelajaran berbasis digital dan integrasi e-learning dalam proses
                            belajar.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-white rounded shadow h-100">
                        <h5>🌱 Pengembangan Karakter</h5>
                        <p>Melalui retret, kegiatan rohani, dan pelatihan kepemimpinan siswa.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>





    <?php include 'footer.php'; ?>
    <!-- Bootstrap JS -->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function animateOnScroll() {
            const elements = document.querySelectorAll('.fade-in, .zoom-in');
            const windowHeight = window.innerHeight;

            elements.forEach((el) => {
                const position = el.getBoundingClientRect().top;
                if (position < windowHeight - 100) {
                    el.classList.add('show');
                }
            });
        }
        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);
    </script>

</body>

</html>