<?php
session_start();
include '../koneksi.php';
include 'header.php';
include 'menu.php';

$id_user = $_SESSION['id_user'] ?? 0;
$inbox = $conn->query("SELECT * FROM kotak_masuk WHERE id_siswa = $id_user ORDER BY tanggal DESC");
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Kotak Masuk</h1>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-header bg-primary text-white">
        <h3 class="card-title"><i class="fas fa-envelope"></i> Pesan dari Admin</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-hover" id="tabelInbox">
          <thead>
            <tr>
              <th>Subjek</th>
              <th>Pesan</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $inbox->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['subjek']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['pesan'])) ?></td>
                <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
  $(document).ready(function () {
    $('#tabelInbox').DataTable();
  });
</script>

<?php include 'footer.php'; ?>
