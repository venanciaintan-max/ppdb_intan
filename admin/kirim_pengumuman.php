<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['flash_error'] = 'Akses ditolak.';
    header('Location: pengumuman.php');
    exit;
}
$query = "SELECT p.id AS id_pendaftaran, p.no_hp_ortu, u.nama, p.nisn
          FROM pengumuman x
          JOIN pendaftaran p ON x.id_pendaftaran = p.id
          JOIN user u ON p.id_siswa = u.id
          WHERE x.status IS NULL OR x.status != 'Sudah Di umumkan'";
$result = $conn->query($query);
$mpwa_api_key = "AzcXNBivGmtVPwtZUnvwZrp0aXaq4h";
$mpwa_sender = "62882003072522";

$success_all = true;
while ($row = $result->fetch_assoc()) {
    $id_pendaftaran = $row['id_pendaftaran'];
    $no_hp = preg_replace('/[^0-9]/', '', $row['no_hp_ortu']);
    if (substr($no_hp, 0, 1) === '0') {
        $no_hp = '62' . substr($no_hp, 1);
    }

    $pesan = "Yth. Bapak/Ibu Orang Tua/Wali dari " . $row['nama'] . " (NISN: " . $row['nisn'] . "),\n\n"
        . "Dengan hormat, kami informasikan bahwa ananda dinyatakan *DITERIMA* sebagai peserta didik baru di *SMAK Baleriwu Danga*.\n\n"
        . "Untuk informasi lebih lanjut, termasuk dokumen pengumuman resmi, silakan mengakses laman resmi PPDB atau menghubungi panitia PPDB di sekolah.\n\n"
        . "Kami ucapkan selamat dan terima kasih atas partisipasinya.\n\n"
        . "*Panitia PPDB SMAK Baleriwu Danga*";


    $payload = [
        "api_key" => $mpwa_api_key,
        "sender" => $mpwa_sender,
        "number" => $no_hp,
        "message" => $pesan,
        "footer" => "Admin PPDB"
    ];
    $ch = curl_init("https://app.mpwa.net/send-message");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $res = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($httpCode != 200) {
        $success_all = false;
    }
    $stmt = $conn->prepare("UPDATE pengumuman SET status = 'Sudah Diumumkan' WHERE id_pendaftaran = ?");
    $stmt->bind_param("i", $id_pendaftaran);
    $stmt->execute();
    $stmt->close();
    $stmtDoc = $conn->prepare("SELECT dokumen FROM pengumuman WHERE id_pendaftaran = ?");
    $stmtDoc->bind_param("i", $id_pendaftaran);
    $stmtDoc->execute();
    $resultDoc = $stmtDoc->get_result();
    $dokumen = $resultDoc->fetch_assoc()['dokumen'] ?? null;
    $stmtDoc->close();
    $subjek = "Pengumuman";
    $isi_pesan = "Selamat, Anda dinyatakan *LULUS*. Silakan unduh dokumen kelulusan Anda di: [link_dokumen]";

    if ($dokumen) {
        $isi_pesan = "Selamat, Anda dinyatakan LULUS. Silakan Cek Pengumuman anda dan cetak dokumen kelulusan";
    }

    $stmtInbox = $conn->prepare("INSERT INTO kotak_masuk (id_siswa, subjek, pesan, tanggal) VALUES (?, ?, ?, NOW())");
    $stmtInbox->bind_param("iss", $row['id_pendaftaran'], $subjek, $isi_pesan);
    $stmtInbox->execute();
    $stmtInbox->close();
}

if ($success_all) {
    $_SESSION['flash_success'] = "Berhasil mengumumkan dan mengirim WA ke semua siswa.";
} else {
    $_SESSION['flash_error'] = "Pengumuman berhasil, tapi beberapa WA gagal dikirim.";
}

header("Location: pengumuman.php");
exit;
