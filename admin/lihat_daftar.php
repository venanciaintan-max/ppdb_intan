<?php
include '../koneksi.php';
session_start();

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan.";
    exit;
}

$id = intval($_GET['id']);

// Ambil data pendaftaran
$stmt = $conn->prepare("SELECT p.*, u.nama, u.whatsapp 
                        FROM pendaftaran p 
                        JOIN user u ON p.id_siswa = u.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$provinsi = $kabupaten = $kecamatan = $desa = '-';

if ($data['provinsi']) {
    $q = $conn->prepare("SELECT name FROM provinces WHERE id = ?");
    $q->bind_param("s", $data['provinsi']);
    $q->execute();
    $q->bind_result($provinsi);
    $q->fetch();
    $q->close();
}

if ($data['kabupaten']) {
    $q = $conn->prepare("SELECT name FROM regencies WHERE id = ?");
    $q->bind_param("s", $data['kabupaten']);
    $q->execute();
    $q->bind_result($kabupaten);
    $q->fetch();
    $q->close();
}

if ($data['kecamatan']) {
    $q = $conn->prepare("SELECT name FROM districts WHERE id = ?");
    $q->bind_param("s", $data['kecamatan']);
    $q->execute();
    $q->bind_result($kecamatan);
    $q->fetch();
    $q->close();
}

if ($data['desa']) {
    $q = $conn->prepare("SELECT name FROM villages WHERE id = ?");
    $q->bind_param("s", $data['desa']);
    $q->execute();
    $q->bind_result($desa);
    $q->fetch();
    $q->close();
}

$stmt->close();

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}
?>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Detail Pendaftaran</h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">Biodata Siswa</h3>
                </div>
                <div class="card-body">

                    <table class="table table-bordered">
                        <tr>
                            <th>Nama Siswa</th>
                            <td><?= htmlspecialchars($data['nama']) ?></td>
                        </tr>
                        <tr>
                            <th>NISN</th>
                            <td><?= htmlspecialchars($data['nisn']) ?></td>
                        </tr>
                        <tr>
                            <th>NIK</th>
                            <td><?= htmlspecialchars($data['nik']) ?></td>
                        </tr>
                        <tr>
                            <th>Tempat & Tanggal Lahir</th>
                            <td><?= htmlspecialchars($data['tempat_lahir']) . ', ' . $data['tanggal_lahir'] ?></td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td><?= htmlspecialchars($data['jenis_kelamin']) ?></td>
                        </tr>
                        <tr>
                            <th>Agama</th>
                            <td><?= htmlspecialchars($data['agama']) ?></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td><?= htmlspecialchars($data['alamat']) ?></td>
                        </tr>
                        <tr>
                            <th>Wilayah</th>
                            <td>
                                Provinsi: <?= htmlspecialchars($provinsi) ?><br>
                                Kabupaten: <?= htmlspecialchars($kabupaten) ?><br>
                                Kecamatan: <?= htmlspecialchars($kecamatan) ?><br>
                                Desa: <?= htmlspecialchars($desa) ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Nama Ayah</th>
                            <td><?= htmlspecialchars($data['nama_ayah']) ?></td>
                        </tr>
                        <tr>
                            <th>Pekerjaan Ayah</th>
                            <td><?= htmlspecialchars($data['pekerjaan_ayah']) ?></td>
                        </tr>
                        <tr>
                            <th>Nama Ibu</th>
                            <td><?= htmlspecialchars($data['nama_ibu']) ?></td>
                        </tr>
                        <tr>
                            <th>Pekerjaan Ibu</th>
                            <td><?= htmlspecialchars($data['pekerjaan_ibu']) ?></td>
                        </tr>
                        <tr>
                            <th>Penghasilan Ortu</th>
                            <td><?= htmlspecialchars($data['penghasilan_ortu']) ?></td>
                        </tr>
                        <tr>
                            <th>No HP Ortu</th>
                            <td><?= htmlspecialchars($data['no_hp_ortu']) ?></td>
                        </tr>
                        <tr>
                            <th>Asal Sekolah</th>
                            <td><?= htmlspecialchars($data['asal_sekolah']) ?></td>
                        </tr>
                        <tr>
                            <th>NPSN</th>
                            <td><?= htmlspecialchars($data['npsn']) ?></td>
                        </tr>
                    </table>

                </div>
            </div>
            <div class="card mt-4">
                <div class="card-header bg-warning text-white">
                    <h3 class="card-title">Berkas Siswa</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <?php
                        $stmt = $conn->prepare("SELECT * FROM berkas WHERE id_pendaftaran = ?");
                        $stmt->bind_param("i", $id);
                        $stmt->execute();
                        $berkas = $stmt->get_result()->fetch_assoc();
                        $stmt->close();

                        $listBerkas = [
                            'pas_foto' => 'Pas Foto',
                            'kk' => 'Kartu Keluarga',
                            'akta' => 'Akta Kelahiran',
                            'ijazah_skhu' => 'Ijazah / SKHU',
                            'berkas_rapot' => 'Nilai Rapor',
                            'kartu_identitas' => 'Kartu Identitas',
                            'sktm' => 'SKTM (Jika Ada)',
                            'prestasi' => 'Bukti Prestasi (Jika Ada)',
                        ];

                        foreach ($listBerkas as $field => $label) {
                            $file = $berkas[$field] ?? '';
                            echo "<tr>
                    <th>$label</th>
                    <td>";
                            if (!empty($file)) {
                                echo "<a href='../siswa/berkas/berkas/$file' target='_blank'>Lihat Berkas</a>";
                            } else {
                                echo "<span class='text-danger'>Belum diunggah</span>";
                            }
                            echo "</td></tr>";
                        }
                        ?>
                    </table>
                </div>
            </div>
        </div>
        <!-- Tabel Nilai Rapor -->
        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h3 class="card-title">Nilai Rapor</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Semester 1</th>
                            <th>Semester 2</th>
                            <th>Semester 3</th>
                            <th>Semester 4</th>
                            <th>Semester 5</th>
                            <th>Rata-rata</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $conn->prepare("SELECT * FROM rapor WHERE id_pendaftaran = ?");
                        $stmt->bind_param("i", $id);
                        $stmt->execute();
                        $raporResult = $stmt->get_result();
                        while ($row = $raporResult->fetch_assoc()) {
                            echo "<tr>
                        <td>" . htmlspecialchars($row['mapel']) . "</td>
                        <td>{$row['s1']}</td>
                        <td>{$row['s2']}</td>
                        <td>{$row['s3']}</td>
                        <td>{$row['s4']}</td>
                        <td>{$row['s5']}</td>
                        <td>" . number_format($row['rata_rata'], 2) . "</td>
                    </tr>";
                        }
                        $stmt->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer text-right">
            <a href="pendaftaran.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            <form id="form-set-lulus" action="set_status.php" method="POST" class="d-inline-block mt-2">
                <input type="hidden" name="id" value="<?= $data['id']; ?>">
                <input type="hidden" name="status" value="Lulus">
                <input type="hidden" name="nama" value="<?= htmlspecialchars($data['nama'], ENT_QUOTES) ?>">
                <button type="button" id="btn-set-lulus" class="btn btn-success">
                    <i class="fas fa-check-circle"></i> Set Lulus
                </button>
            </form>


        </div>
    </div>
</div>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    document.getElementById('btn-set-lulus').addEventListener('click', function () {
        const form = document.getElementById('form-set-lulus');
        const namaSiswa = form.querySelector('input[name="nama"]').value;

        swal({
            title: "Konfirmasi Status Kelulusan",
            text: `Silakan pilih status untuk siswa: "${namaSiswa}"`,
            icon: "warning",
            buttons: {
                batal: {
                    text: "Batal",
                    value: null,
                    visible: true,
                    className: "btn btn-secondary"
                },
                tidak_lulus: {
                    text: "Tidak Lulus",
                    value: "Tidak Lulus",
                    className: "btn btn-danger"
                },
                lulus: {
                    text: "Lulus",
                    value: "Lulus",
                    className: "btn btn-success"
                }
            }
        }).then((value) => {
            if (value === "Lulus" || value === "Tidak Lulus") {
                form.querySelector('input[name="status"]').value = value;
                form.submit();
            }
        });
    });
</script>




<?php include 'footer.php'; ?>