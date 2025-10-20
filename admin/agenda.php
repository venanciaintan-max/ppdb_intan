<?php
ob_start();
session_start();
include '../koneksi.php';
include 'header.php';
include 'menu.php';

$agenda = $conn->query("SELECT * FROM agenda ORDER BY id DESC");
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Agenda Pendaftaran</h1>
    </section>
    <section class="content">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Daftar Agenda</h3>
                <button class="btn btn-sm btn-light float-right" data-toggle="modal" data-target="#modalTambah"><i
                        class="fas fa-plus"></i> Tambah</button>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th>Gelombang</th>
                            <th>Mulai Pendaftaran</th>
                            <th>Selesai Pendaftaran</th>
                            <th>Mulai Pengumuman</th>
                            <th>Selesai Pengumuman</th>
                            <th>Mulai Daftar Ulang</th>
                            <th>Selesai Daftar Ulang</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $agenda->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['periode']) ?></td>
                                <td><?= htmlspecialchars($row['gelombang']) ?></td>
                                <td><?= $row['tgl_pendaftaran_mulai'] ?></td>
                                <td><?= $row['tgl_pendaftaran_selesai'] ?></td>
                                <td><?= $row['tgl_pengumuman_mulai'] ?></td>
                                <td><?= $row['tgl_pengumuman_selesai'] ?></td>
                                <td><?= $row['tgl_daftar_ulang_mulai'] ?></td>
                                <td><?= $row['tgl_daftar_ulang_selesai'] ?></td>
                                <td> 
                                    <a href="hapus-agenda.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger btnHapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="proses-tambah-agenda.php" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form Agenda</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="form_id">
                <div class="form-group">
                    <label>Periode</label>
                    <input type="text" name="periode" id="form_periode" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Gelombang</label>
                    <input type="text" name="gelombang" id="form_gelombang" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Pendaftaran (Mulai - Selesai)</label>
                    <div class="input-group">
                        <input type="date" name="tgl_pendaftaran_mulai" id="form_pendaftaran_mulai" class="form-control"
                            required>
                        <input type="date" name="tgl_pendaftaran_selesai" id="form_pendaftaran_selesai"
                            class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Pengumuman (Mulai - Selesai)</label>
                    <div class="input-group">
                        <input type="date" name="tgl_pengumuman_mulai" id="form_pengumuman_mulai" class="form-control"
                            required>
                        <input type="date" name="tgl_pengumuman_selesai" id="form_pengumuman_selesai"
                            class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Daftar Ulang (Mulai - Selesai)</label>
                    <div class="input-group">
                        <input type="date" name="tgl_daftar_ulang_mulai" id="form_daftar_ulang_mulai"
                            class="form-control" required>
                        <input type="date" name="tgl_daftar_ulang_selesai" id="form_daftar_ulang_selesai"
                            class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
</div>
<?php if (isset($_SESSION['pesan'])): ?>
    <script>
        Swal.fire({
            icon: '<?= $_SESSION['pesan']['icon'] ?>',
            title: '<?= $_SESSION['pesan']['judul'] ?>',
            text: '<?= $_SESSION['pesan']['teks'] ?>',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    <?php unset($_SESSION['pesan']); endif; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $('.btnEdit').click(function () {
        $('#modalTambah .modal-title').text('Edit Agenda');
        $('#form_id').val($(this).data('id'));
        $('#form_periode').val($(this).data('periode'));
        $('#form_gelombang').val($(this).data('gelombang'));
        $('#form_pendaftaran_mulai').val($(this).data('pendaftaran-mulai'));
        $('#form_pendaftaran_selesai').val($(this).data('pendaftaran-selesai'));
        $('#form_pengumuman_mulai').val($(this).data('pengumuman-mulai'));
        $('#form_pengumuman_selesai').val($(this).data('pengumuman-selesai'));
        $('#form_daftar_ulang_mulai').val($(this).data('daftar-ulang-mulai'));
        $('#form_daftar_ulang_selesai').val($(this).data('daftar-ulang-selesai'));
    });
    $('.btnHapus').click(function (e) {
        e.preventDefault();
        let href = $(this).attr('href');
        Swal.fire({
            title: 'Yakin hapus data ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Ya, hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        });
    });
</script>

<?php
include 'footer.php';
ob_end_flush();
?>