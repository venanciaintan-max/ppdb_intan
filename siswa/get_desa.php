<?php
include 'koneksi.php';
$kec_id = $_GET['kec_id'];
$data = [];

$query = $conn->query("SELECT * FROM villages WHERE district_id = '$kec_id'");
while ($row = $query->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
?>
