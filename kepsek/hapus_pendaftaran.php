<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    $_SESSION['flash_error'] = 'ID pendaftaran tidak valid.';
    header('Location: pendaftaran.php');
    exit;
}

// Cek apakah data ada
$stmt = $conn->prepare("SELECT id FROM pendaftaran WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $_SESSION['flash_error'] = 'Data tidak ditemukan.';
    $stmt->close();
    header('Location: pendaftaran.php');
    exit;
}
$stmt->close();

// Hapus data dari tabel anak dulu (berkas dan rapor)
$stmt1 = $conn->prepare("DELETE FROM berkas WHERE id_pendaftaran = ?");
$stmt1->bind_param("i", $id);
$stmt1->execute();
$stmt1->close();

$stmt2 = $conn->prepare("DELETE FROM rapor WHERE id_pendaftaran = ?");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$stmt2->close();

$stmt3 = $conn->prepare("DELETE FROM pengumuman WHERE id_pendaftaran = ?");
$stmt3->bind_param("i", $id);
$stmt3->execute();
$stmt3->close();

// Baru hapus data utama
$stmt4 = $conn->prepare("DELETE FROM pendaftaran WHERE id = ?");
$stmt4->bind_param("i", $id);
if ($stmt4->execute()) {
    $_SESSION['flash_success'] = 'Data pendaftaran dan data terkait berhasil dihapus.';
} else {
    $_SESSION['flash_error'] = 'Gagal menghapus data.';
}
$stmt4->close();

header('Location: pendaftaran.php');
exit;
