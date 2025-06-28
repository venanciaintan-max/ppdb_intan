<?php
include 'koneksi.php';
$jalur = $_POST['jalur'];
$nama = $_POST['nama'];
$nisn = $_POST['nisn'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$provinsi = $_POST['provinsi'];
$kabupaten = $_POST['kabupaten'];
$kecamatan = $_POST['kecamatan'];
$desa = $_POST['desa'];
$conn->query("INSERT INTO pendaftaran (jalur, nama, nisn, email, no_hp, provinsi_id, kabupaten_id, kecamatan_id, desa_id)
              VALUES ('$jalur', '$nama', '$nisn', '$email', '$no_hp', '$provinsi', '$kabupaten', '$kecamatan', '$desa')");

echo "✅ Pendaftaran berhasil!";
