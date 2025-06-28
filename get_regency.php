<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM regencies WHERE province_id = '$id'");
echo '<option value="">-- Pilih Kabupaten/Kota --</option>';
while($row = $data->fetch_assoc()){
    echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
}
