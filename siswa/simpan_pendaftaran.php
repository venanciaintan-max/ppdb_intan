<?php
session_start();
include 'koneksi.php';

$id_user = $_SESSION['id_user'];

$cekPendaftaran = $conn->prepare("SELECT id FROM pendaftaran WHERE id_siswa = ?");
$cekPendaftaran->bind_param("i", $id_user);
$cekPendaftaran->execute();
$result = $cekPendaftaran->get_result();
$pendaftaran = $result->fetch_assoc();
$id_pendaftaran = $pendaftaran['id'] ?? 0;
$cekPendaftaran->close();

if ($id_pendaftaran == 0) {
    die("Pendaftaran tidak ditemukan.");
}
$nama = $_POST['nama'] ?? '';
$nisn = $_POST['nisn'] ?? '';
$nik = $_POST['nik'] ?? '';
$tempat_lahir = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$provinsi = $_POST['provinsi'] ?? '';
$kabupaten = $_POST['kabupaten'] ?? '';
$kecamatan = $_POST['kecamatan'] ?? '';
$desa = $_POST['desa'] ?? '';
$nama_ayah = $_POST['nama_ayah'] ?? '';
$pekerjaan_ayah = $_POST['pekerjaan_ayah'] ?? '';
$nama_ibu = $_POST['nama_ibu'] ?? '';
$pekerjaan_ibu = $_POST['pekerjaan_ibu'] ?? '';
$penghasilan_ortu = $_POST['penghasilan_ortu'] ?? '';
$no_hp_ortu = $_POST['no_hp_ortu'] ?? '';
$asal_sekolah = $_POST['asal_sekolah'] ?? '';
$npsn = $_POST['npsn'] ?? '';

$stmt = $conn->prepare("UPDATE pendaftaran SET nama=?, nisn=?, nik=?, tempat_lahir=?, tanggal_lahir=?, jenis_kelamin=?, agama=?, alamat=?, provinsi=?, kabupaten=?, kecamatan=?, desa=?, nama_ayah=?, pekerjaan_ayah=?, nama_ibu=?, pekerjaan_ibu=?, penghasilan_ortu=?, no_hp_ortu=?, asal_sekolah=?, npsn=? WHERE id=?");
$stmt->bind_param(
    "ssssssssiiiissssssssi",
    $nama,
    $nisn,
    $nik,
    $tempat_lahir,
    $tanggal_lahir,
    $jenis_kelamin,
    $agama,
    $alamat,
    $provinsi,
    $kabupaten,
    $kecamatan,
    $desa,
    $nama_ayah,
    $pekerjaan_ayah,
    $nama_ibu,
    $pekerjaan_ibu,
    $penghasilan_ortu,
    $no_hp_ortu,
    $asal_sekolah,
    $npsn,
    $id_pendaftaran
);
$stmt->execute();
$stmt->close();
function uploadFile($field, $folder)
{
    if (!empty($_FILES[$field]['name'])) {
        $ext = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
        $newName = $field . '_' . time() . '.' . $ext;
        $target = 'berkas/' . $folder . '/' . $newName;
        move_uploaded_file($_FILES[$field]['tmp_name'], $target);
        return $newName;
    }
    return null;
}

$fields = ['pas_foto', 'kk', 'akta', 'ijazah_skhu', 'berkas_rapot', 'kartu_identitas', 'sktm', 'prestasi'];
$updates = [];
foreach ($fields as $f) {
    $upload = uploadFile($f, 'berkas');
    if ($upload) {
        $updates[$f] = $upload;
    }
}

if (!empty($updates)) {
    $set = [];
    $params = [];
    $types = '';
    foreach ($updates as $field => $value) {
        $set[] = "$field = ?";
        $params[] = $value;
        $types .= 's';
    }
    $params[] = $id_pendaftaran;
    $types .= 'i';

    $query = "UPDATE berkas SET " . implode(", ", $set) . " WHERE id_pendaftaran = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $stmt->close();
}
if (!empty($_POST['mapel']) && !empty($_POST['nilai'])) {
    foreach ($_POST['mapel'] as $i => $nama_mapel) {
        $s1 = $_POST['nilai'][$i]['s1'] ?? 0;
        $s2 = $_POST['nilai'][$i]['s2'] ?? 0;
        $s3 = $_POST['nilai'][$i]['s3'] ?? 0;
        $s4 = $_POST['nilai'][$i]['s4'] ?? 0;
        $s5 = $_POST['nilai'][$i]['s5'] ?? 0;
        $rata = ($s1 + $s2 + $s3 + $s4 + $s5) / 5;

        $cek = $conn->prepare("SELECT id FROM rapor WHERE id_pendaftaran = ? AND mapel = ?");
        $cek->bind_param("is", $id_pendaftaran, $nama_mapel);
        $cek->execute();
        $cekRes = $cek->get_result();

        if ($cekRes->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE rapor SET s1=?, s2=?, s3=?, s4=?, s5=?, rata_rata=? WHERE id_pendaftaran=? AND mapel=?");
            $stmt->bind_param("iiiiidis", $s1, $s2, $s3, $s4, $s5, $rata, $id_pendaftaran, $nama_mapel);
        } else {
            $stmt = $conn->prepare("INSERT INTO rapor (id_pendaftaran, mapel, s1, s2, s3, s4, s5, rata_rata) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isiiiid", $id_pendaftaran, $nama_mapel, $s1, $s2, $s3, $s4, $s5, $rata);
        }
        $stmt->execute();
        $stmt->close();
    }
}
echo <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Redirect...</title>
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>
  <script>
    swal({
      title: 'Berhasil!',
      text: 'Data pendaftaran berhasil disimpan.',
      icon: 'success',
      button: 'OK'
    }).then(() => {
      window.location.href = 'pendaftaran.php';
    });
  </script>
</body>
</html>
HTML;

?>