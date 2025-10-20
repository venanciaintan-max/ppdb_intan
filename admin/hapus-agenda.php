<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $conn->query("DELETE FROM agenda WHERE id = $id");
    $_SESSION['flash'] = ['icon' => 'success', 'title' => 'Berhasil', 'text' => 'Data agenda berhasil dihapus'];
}

header("Location: agenda.php");
exit;
