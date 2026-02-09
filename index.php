<?php
$conn = mysqli_connect("localhost", "root", "", "aku_db");
if (!$conn) die("Koneksi database gagal");

$aksi = $_GET['aksi'] ?? 'list';

if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO siswa (nis,nama,kelas)
        VALUES ('$_POST[nis]','$_POST[nama]','$_POST[kelas]')");
    header("Location: ?aksi=list"); exit;
}

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE siswa SET
        nis='$_POST[nis]',
        nama='$_POST[nama]',
        kelas='$_POST[kelas]'
        WHERE id='$_POST[id]'");
    header("Location: ?aksi=list"); exit;
}

if ($aksi == 'hapus') {
    mysqli_query($conn, "DELETE FROM siswa WHERE id='$_GET[id]'");
    header("Location: ?aksi=list"); exit;
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Data Siswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>
<div class="page-wrapper">
<nav class="navbar navbar-dark navbar-gradient shadow-sm no-print">
  <div class="container">
    <span class="navbar-brand d-flex align-items-center gap-2">
      <i class="bi bi-mortarboard-fill"></i>
      Aplikasi Data Siswa
    </span>
  </div>
</nav>



<div class="content">
<div class="container my-4">
<?php if ($aksi == 'list'): ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="mb-0"><i class="bi bi-table"></i> Data Siswa</h5>
      <small class="text-muted">Manajemen Data</small>
    </div>
    <div class="d-flex gap-2 no-print">
      <a href="?aksi=tambah" class="btn btn-gradient-primary btn-sm">
        <i class="bi bi-plus-circle"></i> Tambah
      </a>
      <button onclick="window.print()" class="btn btn-gradient-secondary btn-sm">
        <i class="bi bi-printer"></i> Print / PDF
      </button>
    </div>
  </div>
<div class="card-body table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>NIS</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th class="text-center no-print">Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $data = mysqli_query($conn, "SELECT * FROM siswa");
      while ($row = mysqli_fetch_assoc($data)):
      ?>
        <tr>
          <td><span class="badge bg-secondary"><?= $row['nis']; ?></span></td>
          <td><?= $row['nama']; ?></td>
          <td><?= $row['kelas']; ?></td>
          <td class="text-center no-print">
            <a href="?aksi=edit&id=<?= $row['id']; ?>" class="btn btn-gradient-warning btn-sm">
              <i class="bi bi-pencil-square"></i>
            </a>
            <a href="?aksi=hapus&id=<?= $row['id']; ?>"
               onclick="return confirm('Hapus data?')"
               class="btn btn-gradient-danger btn-sm">
              <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php elseif ($aksi == 'tambah'): ?>
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
<div class="card-header text-white navbar-gradient">
<i class="bi bi-plus-circle"></i> Tambah Siswa
</div>
<div class="card-body">
<form method="post">
<div class="mb-3">
<label class="form-label">NIS</label>
<input name="nis" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Nama</label>
<input name="nama" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Kelas</label>
<input name="kelas" class="form-control" required>
</div>

<div class="d-flex gap-2">
<button name="simpan" class="btn btn-gradient-success">
<i class="bi bi-save"></i> Simpan
</button>
<a href="?aksi=list" class="btn btn-gradient-secondary">
<i class="bi bi-arrow-left"></i> Kembali
</a>
</div>
</form>
</div>
</div>
</div>
</div>
<?php elseif ($aksi == 'edit'):
$edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE id='$_GET[id]'"));
?>
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
<div class="card-header text-dark header-warning-gradient">
<i class="bi bi-pencil-square"></i> Edit Siswa
</div>
<div class="card-body">
<form method="post">
<input type="hidden" name="id" value="<?= $edit['id']; ?>">
<div class="mb-3">
<label class="form-label">NIS</label>
<input name="nis" class="form-control" value="<?= $edit['nis']; ?>">
</div>
<div class="mb-3">
<label class="form-label">Nama</label>
<input name="nama" class="form-control" value="<?= $edit['nama']; ?>">
</div>
<div class="mb-3">
<label class="form-label">Kelas</label>
<input name="kelas" class="form-control" value="<?= $edit['kelas']; ?>">
</div>

<div class="d-flex gap-2">
<button name="update" class="btn btn-gradient-warning">
<i class="bi bi-save"></i> Update
</button>
<a href="?aksi=list" class="btn btn-gradient-secondary">
<i class="bi bi-arrow-left"></i> Kembali
</a>
</div>
</form>
</div>
</div>
</div>
</div>
<?php endif; ?>
</div>
</div>
<footer class="footer-gradient text-center py-3 mt-auto">
    <small>&copy; 2026 Junior Programmer</small>
</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
