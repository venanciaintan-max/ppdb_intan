<?php
include 'koneksi.php';
$prov_id = $_GET['prov_id'];
$data = [];

$query = $conn->query("SELECT * FROM regencies WHERE province_id = '$prov_id'");
while ($row = $query->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
?>
