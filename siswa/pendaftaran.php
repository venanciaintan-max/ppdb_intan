<?php
include 'koneksi.php';
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'siswa') {
    header("Location: login.php");
    exit;
}
$id_user = $_SESSION['id_user'];
$q_pendaftaran = $conn->query("SELECT * FROM pendaftaran WHERE id_siswa = '$id_user'");
$pendaftaran = $q_pendaftaran->fetch_assoc();
$id_pendaftaran = $pendaftaran['id'] ?? null;
$q_berkas = $conn->query("SELECT * FROM berkas WHERE id_pendaftaran = '$id_pendaftaran'");
$berkas = $q_berkas->fetch_assoc();
$nilai_rapor = [];
$q_rapor = $conn->query("SELECT * FROM rapor WHERE id_pendaftaran = '$id_pendaftaran'");
while ($r = $q_rapor->fetch_assoc()) {
    $nilai_rapor[$r['mapel']] = $r;
}
$provinsi_id = $pendaftaran['provinsi'] ?? '';
$kabupaten_id = $pendaftaran['kabupaten'] ?? '';
$kecamatan_id = $pendaftaran['kecamatan'] ?? '';
$desa_id = $pendaftaran['desa'] ?? '';
$kabupaten_options = '';
if ($provinsi_id) {
    $kab = $conn->query("SELECT * FROM regencies WHERE province_id = '$provinsi_id'");
    while ($k = $kab->fetch_assoc()) {
        $selected = ($k['id'] == $kabupaten_id) ? 'selected' : '';
        $kabupaten_options .= "<option value='{$k['id']}' $selected>{$k['name']}</option>";
    }
}

$kecamatan_options = '';
if ($kabupaten_id) {
    $kec = $conn->query("SELECT * FROM districts WHERE regency_id = '$kabupaten_id'");
    while ($kc = $kec->fetch_assoc()) {
        $selected = ($kc['id'] == $kecamatan_id) ? 'selected' : '';
        $kecamatan_options .= "<option value='{$kc['id']}' $selected>{$kc['name']}</option>";
    }
}

$desa_options = '';
if ($kecamatan_id) {
    $des = $conn->query("SELECT * FROM villages WHERE district_id = '$kecamatan_id'");
    while ($d = $des->fetch_assoc()) {
        $selected = ($d['id'] == $desa_id) ? 'selected' : '';
        $desa_options .= "<option value='{$d['id']}' $selected>{$d['name']}</option>";
    }
}
?>


<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>
<!-- Mulai content-wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <h4 class="brand-color fw-bold text-center mb-4">Formulir Pendaftaran Siswa Baru</h4>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid pb-5">
            <div class="card shadow">
                <div class="card-body">
                    <form action="simpan_pendaftaran.php" method="POST" enctype="multipart/form-data">

                        <!-- A. Data Pribadi -->
                        <h5 class="mb-3">A. Data Pribadi</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" value="<?= htmlspecialchars($_SESSION['nama']) ?>"
                                    class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">NISN</label>
                                <input type="text" name="nisn" value="<?= $pendaftaran['nisn'] ?? '' ?>"
                                    class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">NIK</label>
                                <input type="text" name="nik" value="<?= $pendaftaran['nik'] ?? '' ?>"
                                    class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" value="<?= $pendaftaran['tempat_lahir'] ?? '' ?>"
                                    class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir"
                                    value="<?= $pendaftaran['tanggal_lahir'] ?? '' ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control">
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option <?= ($pendaftaran['jenis_kelamin'] ?? '') == 'Laki-Laki' ? 'selected' : '' ?>>
                                        Laki-Laki</option>
                                    <option <?= ($pendaftaran['jenis_kelamin'] ?? '') == 'Perempuan' ? 'selected' : '' ?>>
                                        Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Agama</label>
                                <select name="agama" class="form-control">
                                    <option value="">-- Pilih Agama --</option>
                                    <option <?= ($pendaftaran['agama'] ?? '') == 'Kristen' ? 'selected' : '' ?>>Kristen
                                    </option>
                                    <option <?= ($pendaftaran['agama'] ?? '') == 'Islam' ? 'selected' : '' ?>>Islam
                                    </option>
                                    <option <?= ($pendaftaran['agama'] ?? '') == 'Katolik' ? 'selected' : '' ?>>Katolik
                                    </option>
                                    <option <?= ($pendaftaran['agama'] ?? '') == 'Hindu' ? 'selected' : '' ?>>Hindu
                                    </option>
                                    <option <?= ($pendaftaran['agama'] ?? '') == 'Buddha' ? 'selected' : '' ?>>Buddha
                                    </option>
                                    <option <?= ($pendaftaran['agama'] ?? '') == 'Konghucu' ? 'selected' : '' ?>>Konghucu
                                    </option>
                                </select>
                            </div>
                        </div>

                        <!-- B. Alamat -->
                        <hr class="my-4">
                        <h5>B. Alamat Lengkap</h5>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Alamat Jalan</label>
                                <textarea name="alamat" class="form-control"
                                    rows="2"><?= $pendaftaran['alamat'] ?? '' ?></textarea>
                            </div>

                            <div class="col-md-3">
                                <label>Provinsi</label>
                                <select name="provinsi" id="provinsi" class="form-control">
                                    <option value="">-- Pilih Provinsi --</option>
                                    <?php
                                    $prov = $conn->query("SELECT * FROM provinces");
                                    while ($p = $prov->fetch_assoc()) {
                                        $selected = ($p['id'] == $provinsi_id) ? 'selected' : '';
                                        echo "<option value='{$p['id']}' $selected>{$p['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label>Kabupaten/Kota</label>
                                <select name="kabupaten" id="kabupaten" class="form-control">
                                    <option value="">-- Pilih Kabupaten --</option>
                                    <?= $kabupaten_options ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label>Kecamatan</label>
                                <select name="kecamatan" id="kecamatan" class="form-control">
                                    <option value="">-- Pilih Kecamatan --</option>
                                    <?= $kecamatan_options ?>
                                </select>
                            </div>


                            <div class="col-md-3">
                                <label>Desa</label>
                                <select name="desa" id="desa" class="form-control">
                                    <option value="">-- Pilih Desa --</option>
                                    <?= $desa_options ?>
                                </select>
                            </div>

                        </div>


                        <!-- C. Data Orang Tua -->
                        <hr class="my-4">
                        <h5>C. Data Orang Tua/Wali</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Ayah</label>
                                <input type="text" name="nama_ayah" value="<?= $pendaftaran['nama_ayah'] ?? '' ?>"
                                    class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pekerjaan Ayah</label>
                                <select name="pekerjaan_ayah" class="form-control">
                                    <option value="">-- Pilih Pekerjaan --</option>
                                    <option <?= ($pendaftaran['pekerjaan_ayah'] ?? '') == 'Petani' ? 'selected' : '' ?>>
                                        Petani</option>
                                    <option <?= ($pendaftaran['pekerjaan_ayah'] ?? '') == 'Pegawai Negeri' ? 'selected' : '' ?>>Pegawai Negeri</option>
                                    <option <?= ($pendaftaran['pekerjaan_ayah'] ?? '') == 'Karyawan Swasta' ? 'selected' : '' ?>>Karyawan Swasta</option>
                                    <option <?= ($pendaftaran['pekerjaan_ayah'] ?? '') == 'Wiraswasta' ? 'selected' : '' ?>>Wiraswasta</option>
                                    <option <?= ($pendaftaran['pekerjaan_ayah'] ?? '') == 'Buruh' ? 'selected' : '' ?>>
                                        Buruh</option>
                                    <option <?= ($pendaftaran['pekerjaan_ayah'] ?? '') == 'Nelayan' ? 'selected' : '' ?>>
                                        Nelayan</option>
                                    <option <?= ($pendaftaran['pekerjaan_ayah'] ?? '') == 'Pensiunan' ? 'selected' : '' ?>>
                                        Pensiunan</option>
                                    <option <?= ($pendaftaran['pekerjaan_ayah'] ?? '') == 'Sudah Meninggal' ? 'selected' : '' ?>>Sudah Meninggal</option>
                                    <option <?= ($pendaftaran['pekerjaan_ayah'] ?? '') == 'Lainnya' ? 'selected' : '' ?>>
                                        Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Ibu</label>
                                <input type="text" name="nama_ibu" value="<?= $pendaftaran['nama_ibu'] ?? '' ?>"
                                    class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pekerjaan Ibu</label>
                                <select name="pekerjaan_ibu" class="form-control">
                                    <option value="">-- Pilih Pekerjaan --</option>
                                    <option <?= ($pendaftaran['pekerjaan_ibu'] ?? '') == 'Petani' ? 'selected' : '' ?>>
                                        Petani</option>
                                    <option <?= ($pendaftaran['pekerjaan_ibu'] ?? '') == 'Pegawai Negeri' ? 'selected' : '' ?>>Pegawai Negeri</option>
                                    <option <?= ($pendaftaran['pekerjaan_ibu'] ?? '') == 'Karyawan Swasta' ? 'selected' : '' ?>>Karyawan Swasta</option>
                                    <option <?= ($pendaftaran['pekerjaan_ibu'] ?? '') == 'Wiraswasta' ? 'selected' : '' ?>>
                                        Wiraswasta</option>
                                    <option <?= ($pendaftaran['pekerjaan_ibu'] ?? '') == 'Buruh' ? 'selected' : '' ?>>
                                        Buruh</option>
                                    <option <?= ($pendaftaran['pekerjaan_ibu'] ?? '') == 'Nelayan' ? 'selected' : '' ?>>
                                        Nelayan</option>
                                    <option <?= ($pendaftaran['pekerjaan_ibu'] ?? '') == 'Pensiunan' ? 'selected' : '' ?>>
                                        Pensiunan</option>
                                    <option <?= ($pendaftaran['pekerjaan_ibu'] ?? '') == 'Sudah Meninggal' ? 'selected' : '' ?>>Sudah Meninggal</option>
                                    <option <?= ($pendaftaran['pekerjaan_ibu'] ?? '') == 'Lainnya' ? 'selected' : '' ?>>
                                        Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Penghasilan Per Bulan</label>
                                <select name="penghasilan_ortu" class="form-control">
                                    <option value="">-- Pilih Penghasilan --</option>
                                    <option value="< Rp 500.000" <?= ($pendaftaran['penghasilan_ortu'] ?? '') == '< Rp 500.000' ? 'selected' : '' ?>>
                                        < Rp 500.000</option>
                                    <option value="Rp 500.000 - Rp 1.000.000" <?= ($pendaftaran['penghasilan_ortu'] ?? '') == 'Rp 500.000 - Rp 1.000.000' ? 'selected' : '' ?>>
                                        Rp 500.000 - Rp 1.000.000</option>
                                    <option value="Rp 1.000.001 - Rp 2.000.000" <?= ($pendaftaran['penghasilan_ortu'] ?? '') == 'Rp 1.000.001 - Rp 2.000.000' ? 'selected' : '' ?>>
                                        Rp 1.000.001 - Rp 2.000.000</option>
                                    <option value="Rp 2.000.001 - Rp 3.000.000" <?= ($pendaftaran['penghasilan_ortu'] ?? '') == 'Rp 2.000.001 - Rp 3.000.000' ? 'selected' : '' ?>>
                                        Rp 2.000.001 - Rp 3.000.000</option>
                                    <option value="Rp 3.000.001 - Rp 5.000.000" <?= ($pendaftaran['penghasilan_ortu'] ?? '') == 'Rp 3.000.001 - Rp 5.000.000' ? 'selected' : '' ?>>
                                        Rp 3.000.001 - Rp 5.000.000</option>
                                    <option value="> Rp 5.000.000" <?= ($pendaftaran['penghasilan_ortu'] ?? '') == '> Rp 5.000.000' ? 'selected' : '' ?>>
                                        > Rp 5.000.000</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. HP Orang Tua/Wali</label>
                                <input type="text" name="no_hp_ortu" value="<?= $pendaftaran['no_hp_ortu'] ?? '' ?>"
                                    class="form-control">
                            </div>
                        </div>

                        <!-- D. Sekolah Asal -->
                        <hr class="my-4">
                        <h5>D. Sekolah Asal</h5>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Nama Sekolah Asal</label>
                                <input type="text" name="asal_sekolah" value="<?= $pendaftaran['asal_sekolah'] ?? '' ?>"
                                    class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">NPSN</label>
                                <input type="text" name="npsn" value="<?= $pendaftaran['npsn'] ?? '' ?>"
                                    class="form-control">
                            </div>
                        </div>

                        <!-- E. Upload Berkas -->
                        <hr class="my-4">
                        <h5>E. Upload Berkas</h5>

                        <div class="mb-3">
                            <label class="form-label">Pas Foto 3x4 (Ukuran Maks. 2MB)</label>
                            <input type="file" name="pas_foto" class="form-control" accept="image/*"
                                <?= empty($berkas['pas_foto']) ? '' : '' ?>>
                            <?php if (!empty($berkas['pas_foto'])): ?>
                                <p class="text-success">Pas Foto 3x4 sudah diupload: <?= $berkas['pas_foto'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kartu Keluarga (PDF/JPG)</label>
                            <input type="file" name="kk" class="form-control" accept=".pdf,image/*"
                                <?= empty($berkas['kk']) ? '' : '' ?>>
                            <?php if (!empty($berkas['kk'])): ?>
                                <p class="text-success">Kartu Keluarga sudah diupload: <?= $berkas['kk'] ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Akte Kelahiran (PDF/JPG)</label>
                            <input type="file" name="akta" class="form-control" accept=".pdf,image/*"
                                <?= empty($berkas['akta']) ? '' : '' ?>>
                            <?php if (!empty($berkas['akta'])): ?>
                                <p class="text-success">Akte Kelahiran sudah diupload: <?= $berkas['akta'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ijazah atau Surat Keterangan Lulus (PDF/JPG)</label>
                            <input type="file" name="ijazah_skhu" class="form-control" accept=".pdf,image/*"
                                <?= empty($berkas['ijazah_skhu']) ? '' : '' ?>>
                            <?php if (!empty($berkas['ijazah_skhu'])): ?>
                                <p class="text-success">Ijazah atau SKHU sudah diupload: <?= $berkas['ijazah_skhu'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Scan Nilai Rapor Semester 1–5 (PDF)</label>
                            <input type="file" name="berkas_rapot" class="form-control" accept=".pdf*"
                                <?= empty($berkas['berkas_rapot']) ? '' : '' ?>>
                            <?php if (!empty($berkas['berkas_rapot'])): ?>
                                <p class="text-success">Nilai Rapor sudah diupload: <?= $berkas['berkas_rapot'] ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kartu Identitas (KTP/Surat Keterangan/NISN) (PDF/JPG)</label>
                            <input type="file" name="kartu_identitas" class="form-control" accept=".pdf,image/*"
                                <?= empty($berkas['kartu_identitas']) ? '' : '' ?>>
                            <?php if (!empty($berkas['kartu_identitas'])): ?>
                                <p class="text-success">Kartu Identitas sudah diupload: <?= $berkas['kartu_identitas'] ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Surat Keterangan Tidak Mampu / KIP (Jika Ada)</label>
                            <input type="file" name="sktm" class="form-control" accept=".pdf,image/*"
                                <?= empty($berkas['sktm']) ? '' : '' ?>>
                            <?php if (!empty($berkas['sktm'])): ?>
                                <p class="text-success"> Surat Keterangan Tidak Mampu / KIP sudah diupload:
                                    <?= $berkas['sktm'] ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sertifikat Prestasi (Jika Ada)</label>
                            <input type="file" name="prestasi" class="form-control" accept=".pdf,image/*"
                                <?= empty($berkas['prestasi']) ? '' : '' ?>>
                            <?php if (!empty($berkas['prestasi'])): ?>
                                <p class="text-success"> Sertifikat Prestasi sudah diupload: <?= $berkas['prestasi'] ?></p>
                            <?php endif; ?>
                        </div>


                        <hr class="my-4">
                        <h5>F. Input Nilai Rapor</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered text-center align-middle">
                                <thead class="table-secondary">
                                    <tr>
                                        <th rowspan="2">No</th>
                                        <th rowspan="2">Mata Pelajaran</th>
                                        <th colspan="5">Semester</th>
                                        <th rowspan="2">Rata-rata</th>
                                    </tr>
                                    <tr>
                                        <th>1</th>
                                        <th>2</th>
                                        <th>3</th>
                                        <th>4</th>
                                        <th>5</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $mapel = ["Bahasa Indonesia", "Bahasa Inggris", "Matematika", "IPA", "IPS", "PKN", "Penjas", "Seni Budaya", "Prakarya/PKWU"];
                                    foreach ($mapel as $i => $nama) {
                                        echo '<tr>';
                                        echo '<td>' . ($i + 1) . '</td>';
                                        echo '<td><input type="hidden" name="mapel[]" value="' . $nama . '">' . $nama . '</td>';

                                        $total = 0;
                                        $count = 0;
                                        for ($s = 1; $s <= 5; $s++) {
                                            $val = $nilai_rapor[$nama]["s$s"] ?? '';
                                            if ($val !== '') {
                                                $total += $val;
                                                $count++;
                                            }
                                            echo '<td><input type="number" min="0" max="100" class="form-control nilai" name="nilai[' . $i . '][s' . $s . ']" value="' . $val . '"></td>';
                                        }
                                        $rata2 = $count > 0 ? round($total / $count, 2) : '';
                                        echo '<td><input type="text" name="rata_rata[' . $i . ']" class="form-control rata" readonly value="' . $rata2 . '"></td>';
                                        echo '</tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Submit -->
                        <hr class="my-4">
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>

                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    window.addEventListener('DOMContentLoaded', function () {
        const provId = '<?= $provinsi_id ?>';
        const kabId = '<?= $kabupaten_id ?>';
        const kecId = '<?= $kecamatan_id ?>';
        const desaId = '<?= $desa_id ?>';

        if (provId && kabId && kecId && desaId) {
            $('#provinsi').val(provId);
            $('#kabupaten').val(kabId);
            $('#kecamatan').val(kecId);
            $('#desa').val(desaId);
        }
    });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#provinsi').change(function () {
        var prov_id = $(this).val();
        $.get('get_kabupaten.php?prov_id=' + prov_id, function (data) {
            $('#kabupaten').html('<option value="">-- Pilih Kabupaten --</option>');
            var list = JSON.parse(data);
            list.forEach(function (item) {
                $('#kabupaten').append('<option value="' + item.id + '">' + item.name + '</option>');
            });
        });
    });

    $('#kabupaten').change(function () {
        var kab_id = $(this).val();
        $.get('get_kecamatan.php?kab_id=' + kab_id, function (data) {
            $('#kecamatan').html('<option value="">-- Pilih Kecamatan --</option>');
            var list = JSON.parse(data);
            list.forEach(function (item) {
                $('#kecamatan').append('<option value="' + item.id + '">' + item.name + '</option>');
            });
        });
    });

    $('#kecamatan').change(function () {
        var kec_id = $(this).val();
        $.get('get_desa.php?kec_id=' + kec_id, function (data) {
            $('#desa').html('<option value="">-- Pilih Desa --</option>');
            var list = JSON.parse(data);
            list.forEach(function (item) {
                $('#desa').append('<option value="' + item.id + '">' + item.name + '</option>');
            });
        });
    });
</script>
<script>
    document.querySelectorAll('.nilai').forEach(input => {
        input.addEventListener('input', () => {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const inputs = row.querySelectorAll('input[name^="nilai"]');
                let sum = 0;
                let count = 0;
                inputs.forEach(inp => {
                    const val = parseFloat(inp.value);
                    if (!isNaN(val)) {
                        sum += val;
                        count++;
                    }
                });
                const rataInput = row.querySelector('.rata');
                rataInput.value = count ? (sum / count).toFixed(2) : '';
            });
        });
    });
</script>

<!-- Akhir content-wrapper -->

<?php include 'footer.php'; ?>