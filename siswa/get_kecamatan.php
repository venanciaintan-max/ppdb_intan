<?php
include 'koneksi.php';
$kab_id = $_GET['kab_id'];
$data = [];

$query = $conn->query("SELECT * FROM districts WHERE regency_id = '$kab_id'");
while ($row = $query->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
?>
