<?php
ob_start();
session_start();
include '../koneksi.php';
include 'header.php';
include 'menu.php';

$galeri = $conn->query("SELECT * FROM galeri ORDER BY id DESC");
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!-- CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Kelola Galeri</h1>
    </section>
    <section class="content">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Data Galeri</h3>
                <button class="btn btn-light btn-sm float-right" data-toggle="modal" data-target="#modalTambah">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover" id="tabelGaleri">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $galeri->fetch_assoc()): ?>
                            <tr>
                                <td><img src="../assets/galeri/<?= $row['foto'] ?>" width="100"></td>
                                <td><?= htmlspecialchars($row['nama'], ENT_QUOTES) ?></td>
                                <td> 
                                    <a href="hapus-galeri.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger btnHapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="simpan-galeri.php" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Galeri</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="simpan-galeri.php" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Galeri</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" id="edit_nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Foto Baru</label>
                    <input type="file" name="foto" class="form-control">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
                </div>
                <div class="form-group">
                    <label>Foto Lama</label><br>
                    <img src="" id="edit_foto_lama" width="100">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
</div>

<?php if ($flash): ?>
    <script>
        Swal.fire({
            icon: "<?= $flash['icon'] ?>",
            title: "<?= $flash['title'] ?>",
            text: "<?= $flash['text'] ?>",
            timer: 2500,
            showConfirmButton: false
        });
    </script>
<?php endif; ?>

<script>
    $(document).ready(function () {
        $('#tabelGaleri').DataTable();

        $('.btnEdit').click(function () {
            let id = $(this).data('id');
            let nama = $(this).data('nama');
            let foto = $(this).data('foto');

            $('#edit_id').val(id);
            $('#edit_nama').val(nama);
            $('#edit_foto_lama').attr('src', '../assets/galeri/' + foto);
            $('#modalEdit').modal('show');
        });

        $('.btnHapus').click(function () {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Yakin ingin menghapus data ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Ya, hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'hapus-galeri.php?id=' + id;
                }
            });
        });
    });
</script>

<?php
include 'footer.php';
ob_end_flush();
?>