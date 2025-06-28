<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM districts WHERE regency_id = '$id'");
echo '<option value="">-- Pilih Kecamatan --</option>';
while($row = $data->fetch_assoc()){
    echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
}
