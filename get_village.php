<?php
include 'koneksi.php';
$id_kecamatan = $_GET['id'];

$result = $conn->query("SELECT * FROM villages WHERE district_id = '$id_kecamatan'");
echo '<option value="">-- Pilih Desa --</option>';
while($row = $result->fetch_assoc()) {
    echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
}
?>
