<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $periode = $_POST['periode'];
    $gelombang = $_POST['gelombang'];
    $pendaftaran_mulai = $_POST['tgl_pendaftaran_mulai'];
    $pendaftaran_selesai = $_POST['tgl_pendaftaran_selesai'];
    $pengumuman_mulai = $_POST['tgl_pengumuman_mulai'];
    $pengumuman_selesai = $_POST['tgl_pengumuman_selesai'];
    $daftar_ulang_mulai = $_POST['tgl_daftar_ulang_mulai'];
    $daftar_ulang_selesai = $_POST['tgl_daftar_ulang_selesai'];

    $stmt = $conn->prepare("INSERT INTO agenda (periode, gelombang, tgl_pendaftaran_mulai, tgl_pendaftaran_selesai, tgl_pengumuman_mulai, tgl_pengumuman_selesai, tgl_daftar_ulang_mulai, tgl_daftar_ulang_selesai) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $periode, $gelombang, $pendaftaran_mulai, $pendaftaran_selesai, $pengumuman_mulai, $pengumuman_selesai, $daftar_ulang_mulai, $daftar_ulang_selesai);

    if ($stmt->execute()) {
        $_SESSION['pesan'] = ['icon' => 'success', 'judul' => 'Berhasil!', 'teks' => 'Agenda berhasil ditambahkan.'];
    } else {
        $_SESSION['pesan'] = ['icon' => 'error', 'judul' => 'Gagal!', 'teks' => 'Agenda gagal ditambahkan.'];
    }

    $stmt->close();
    header("Location: agenda.php");
    exit;
}
