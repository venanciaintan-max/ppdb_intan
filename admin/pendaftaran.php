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
$query = "SELECT p.id, u.nama, p.status, p.nama, p.nisn, p.asal_sekolah, p.tanggal_lahir 
          FROM pendaftaran p 
          JOIN user u ON p.id_siswa = u.id";
$result = $conn->query($query);
?>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Kelola Pendaftaran</h1>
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
                                <th>Status</th>
                                <th>Aksi</th>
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
                                        <?php
                                        $status = $row['status'];
                                        if ($status == 'Pending') {
                                            echo '<span class="badge bg-warning text-dark">Belum Diverifikasi</span>';
                                        } elseif ($status == 'Lulus') {
                                            echo '<span class="badge bg-success">Lulus</span>';
                                        } elseif ($status == 'Tidak Lulus') {
                                            echo '<span class="badge bg-danger">Tidak Lulus</span>';
                                        } else {
                                            echo '<span class="badge bg-secondary">' . htmlspecialchars($status) . '</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="lihat_daftar.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <button class="btn btn-sm btn-danger btn-hapus" data-id="<?= $row['id']; ?>"
                                            data-nama="<?= htmlspecialchars($row['nama'] ?? '', ENT_QUOTES); ?>">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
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
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama') || 'siswa ini';

            swal({
                title: "Yakin ingin menghapus?",
                text: `Data pendaftaran "${nama}" akan dihapus secara permanen.`,
                icon: "warning",
                buttons: ["Batal", "Ya, Hapus!"],
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    window.location.href = `hapus_pendaftaran.php?id=${id}`;
                }
            });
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