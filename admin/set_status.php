<?php
session_start();
include '../koneksi.php';
require '../vendor/autoload.php';

use Mpdf\Mpdf;

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $status = $_POST['status'] ?? null;
    $nama = $_POST['nama'] ?? 'Siswa';

    if ($id && in_array($status, ['Pending', 'Lulus', 'Tidak Lulus'])) {

        if ($status === 'Lulus') {
            // Ambil data pendaftaran dan user + pas foto dari tabel berkas
            $sql = "SELECT p.*, u.nama AS nama_user, b.pas_foto 
                    FROM pendaftaran p
                    JOIN user u ON p.id_siswa = u.id
                    LEFT JOIN berkas b ON b.id_pendaftaran = p.id
                    WHERE p.id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($data) {
                // Ambil nilai rapor
                $rapor = [];
                $stmt2 = $conn->prepare("SELECT mapel, rata_rata FROM rapor WHERE id_pendaftaran = ?");
                $stmt2->bind_param("i", $id);
                $stmt2->execute();
                $result = $stmt2->get_result();
                while ($row = $result->fetch_assoc()) {
                    $rapor[strtolower($row['mapel'])] = (float) $row['rata_rata'];
                }
                $stmt2->close();

                $mapel_jurusan = [
                    'IPA' => ['Matematika', 'IPA', 'Bahasa Indonesia', 'Bahasa Inggris'],
                    'IPS' => ['IPS', 'PKN', 'Bahasa Indonesia', 'Seni Budaya'],
                    'Bahasa' => ['Bahasa Inggris', 'Bahasa Indonesia', 'Seni Budaya', 'Prakarya/PKWU'],
                ];

                $nilai_jurusan = [];
                foreach ($mapel_jurusan as $jurusan => $list_mapel) {
                    $total = 0;
                    foreach ($list_mapel as $mapel) {
                        $total += $rapor[$mapel] ?? 0;
                    }
                    $nilai_jurusan[$jurusan] = $total;
                }

                arsort($nilai_jurusan);
                $jurusan = key($nilai_jurusan);

                // Siapkan pas foto
                $pas_foto_path = '../siswa/berkas/berkas/' . $data['pas_foto'];
                $img_html = '';
                if (!empty($data['pas_foto']) && file_exists($pas_foto_path)) {
                    $img_html = '<img src="' . $pas_foto_path . '" width="100" height="130" style="border:1px solid #000;">';
                }

                // Buat PDF
                $mpdf = new Mpdf();
                $filename = 'pengumuman_lulus_' . $data['nisn'] . '_' . time() . '.pdf';
                $path = '../assets/dokumen/' . $filename;

                $html = '
                <style>
                    body { font-family: Arial, sans-serif; font-size: 12pt; }
                    .header { text-align: center; margin-bottom: 15px; }
                    .header h2, .header h4 { margin: 0; padding: 0; }
                    .info-table td { padding: 6px; vertical-align: top; }
                    .foto-cell { text-align: center; }
                    .content-box { border: 1px solid #000; padding: 20px; }
                    .bold { font-weight: bold; }
                    .center { text-align: center; }
                    .signature td { padding-top: 40px; }
                </style>

                <div class="content-box">
                    <div class="header">
                        <h2>SMAK BALERIWU DANGA</h2>
                        <h4>Jl. Pendidikan No.123, Danga, Nusa Tenggara Timur</h4>
                        <hr>
                        <h3 style="margin-top: 10px;">Surat Penerimaan Siswa Baru</h3>
                    </div>

                    <table width="100%">
                        <tr>
                            <td width="65%">
                                <table class="info-table">
                                    <tr><td class="bold">Nama</td><td>: ' . htmlspecialchars($data['nama']) . '</td></tr>
                                    <tr><td class="bold">NISN</td><td>: ' . htmlspecialchars($data['nisn']) . '</td></tr>
                                    <tr><td class="bold">NIK</td><td>: ' . htmlspecialchars($data['nik']) . '</td></tr>
                                    <tr><td class="bold">Tempat, Tgl Lahir</td><td>: ' . htmlspecialchars($data['tempat_lahir']) . ', ' . htmlspecialchars($data['tanggal_lahir']) . '</td></tr>
                                    <tr><td class="bold">Jenis Kelamin</td><td>: ' . htmlspecialchars($data['jenis_kelamin']) . '</td></tr>
                                    <tr><td class="bold">Alamat</td><td>: ' . htmlspecialchars($data['alamat']) . '</td></tr>
                                </table>
                            </td>
                            <td width="35%" class="foto-cell">
                                ' . $img_html . '
                            </td>
                        </tr>
                    </table>

                    <br>
                    <p>Dengan ini dinyatakan bahwa siswa tersebut <span class="bold">DITERIMA</span> sebagai siswa baru di <span class="bold">SMAK Baleriwu Danga</span> pada jurusan <span class="bold">' . $jurusan . '</span>.</p>

                    <br><br>
                    <table width="100%" class="signature">
                        <tr>
                            <td width="50%" class="center">
                                Danga, ' . date('d-m-Y') . '<br>
                                Ketua Panitia PPDB<br><br><br><br>
                                <u>__________________________</u>
                            </td>
                            <td width="50%" class="center">
                                Kepala Sekolah<br><br><br><br>
                                <u>Paulus Tenga</u>
                            </td>
                        </tr>
                    </table>
                </div>';

                $mpdf->WriteHTML($html);
                $mpdf->Output($path, \Mpdf\Output\Destination::FILE);
                $stmt3 = $conn->prepare("INSERT INTO pengumuman (id_pendaftaran, id_siswa, dokumen) VALUES (?, ?, ?)");
                $stmt3->bind_param("iis", $data['id'], $data['id_siswa'], $filename);
                $stmt3->execute();
                $stmt3->close();
            }
        }

        // Update status
        $stmt = $conn->prepare("UPDATE pendaftaran SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $success = $stmt->execute();
        $stmt->close();

        $_SESSION['flash_' . ($success ? 'success' : 'error')] =
            $success
            ? "Status untuk \"$nama\" berhasil diperbarui menjadi \"$status\"."
            : "Gagal memperbarui status untuk \"$nama\".";
    } else {
        $_SESSION['flash_error'] = "Data tidak valid.";
    }
} else {
    $_SESSION['flash_error'] = "Akses tidak sah.";
}

header("Location: pendaftaran.php");
exit;
