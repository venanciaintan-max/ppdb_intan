<?php
include '../koneksi.php';
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
$flash_success = $_SESSION['flash_success'] ?? null;
$flash_error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
$query = "SELECT p.id, u.nama, x.dokumen, p.status, p.nama, p.nisn, p.asal_sekolah, p.tanggal_lahir 
          FROM pendaftaran p 
          JOIN user u ON p.id_siswa = u.id
          JOIN pengumuman x ON p.id = x.id_pendaftaran
          WHERE p.status = 'Lulus'";
$result = $conn->query($query);
?>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Kelola Pengumuman</h1>
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Daftar Pendaftar</h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover" id="tabel_pendaftaran">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>NISN</th>
                                <th>Asal Sekolah</th>
                                <th>Tanggal Lahir</th>
                                <th>Dokumen Lulus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['nisn']) ?></td>
                                    <td><?= htmlspecialchars($row['asal_sekolah']) ?></td>
                                    <td><?= htmlspecialchars($row['tanggal_lahir']) ?></td>
                                    <td>
                                        <?php if (!empty($row['dokumen'])): ?>
                                            <a href="<?= '../assets/dokumen/' . htmlspecialchars($row['dokumen']) ?>"
                                                target="_blank" class="btn btn-sm btn-primary">
                                                <i class="fas fa-file-pdf"></i> Lihat Dokumen
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">Belum ada</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer text-left">
        <form id="form-umumkan-semua" action="kirim_pengumuman.php" method="POST" class="d-inline-block mt-2">
            <button type="button" id="btn-umumkan" class="btn btn-success">
                <i class="fas fa-check-circle"></i> Umumkan Semua
            </button>
        </form>
    </div>
</div>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    <?php if (!empty($flash_success)): ?>
        swal({
            title: "Berhasil!",
            text: <?= json_encode($flash_success) ?>,
            icon: "success",
            button: "OK",
        });
    <?php elseif (!empty($flash_error)): ?>
        swal({
            title: "Gagal!",
            text: <?= json_encode($flash_error) ?>,
            icon: "error",
            button: "OK",
        });
    <?php endif; ?>
</script>
<script>
    document.getElementById('btn-umumkan').addEventListener('click', function () {
        swal({
            title: "Umumkan Semua?",
            text: "Ini akan mengirimkan WhatsApp dan mengatur semua status pengumuman menjadi 'Sudah Di umumkan'.",
            icon: "warning",
            buttons: ["Batal", "Ya, Umumkan!"],
            dangerMode: true,
        }).then((willProceed) => {
            if (willProceed) {
                document.getElementById('form-umumkan-semua').submit();
            }
        });
    });
</script>


<script>
    $(function () {
        $('#tabel_pendaftaran').DataTable({
            "responsive": true,
            "autoWidth": false,
            "lengthChange": false,
        });
    });
</script>


<?php include 'footer.php'; ?>