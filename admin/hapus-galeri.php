<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];
$cek = $conn->query("SELECT * FROM galeri WHERE id=$id")->fetch_assoc();
if ($cek) {
    unlink('../assets/galeri/' . $cek['foto']); // hapus file
    $conn->query("DELETE FROM galeri WHERE id=$id");
    $_SESSION['flash'] = ['icon' => 'success', 'title' => 'Dihapus', 'text' => 'Data berhasil dihapus.'];
}
header('Location: galeri.php');
