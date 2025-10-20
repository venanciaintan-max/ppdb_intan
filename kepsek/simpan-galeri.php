<?php
include '../koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$fotoBaru = $_FILES['foto']['name'];

if ($fotoBaru != '') {
    $lokasi = $_FILES['foto']['tmp_name'];
    $namaBaru = time() . '-' . $fotoBaru;
    move_uploaded_file($lokasi, '../assets/galeri/' . $namaBaru);
} else {
    $namaBaru = null;
}

if ($id) {
    // Edit
    if ($namaBaru) {
        // Ganti nama dan foto
        $conn->query("UPDATE galeri SET nama='$nama', foto='$namaBaru' WHERE id=$id");
    } else {
        // Ganti nama saja
        $conn->query("UPDATE galeri SET nama='$nama' WHERE id=$id");
    }
    $_SESSION['flash'] = ['icon' => 'success', 'title' => 'Berhasil', 'text' => 'Galeri berhasil diperbarui.'];
} else {
    // Tambah baru
    $conn->query("INSERT INTO galeri (nama, foto) VALUES ('$nama', '$namaBaru')");
    $_SESSION['flash'] = ['icon' => 'success', 'title' => 'Berhasil', 'text' => 'Galeri berhasil ditambahkan.'];
}

header('Location: galeri.php');
