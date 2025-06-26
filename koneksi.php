<?php
$koneksi = new mysqli("localhost", "root", "", "ppdb_intan");
if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
