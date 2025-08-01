<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../config/koneksi.php';

$berita = mysqli_query($kon, "SELECT * FROM berita ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <h3>Dashboard Admin</h3>
  
  <!-- Tombol Kembali ke Beranda -->
  <a href="../index.php" class="btn btn-primary mb-3">← Kembali ke Beranda</a>

  <a href="tambah_berita.php" class="btn btn-success mb-3 ms-2">+ Tambah Berita</a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($berita)) { ?>
      <tr>
        <td><?= $row['judul']; ?></td>
        <td><?= $row['tanggal']; ?></td>
        <td>
          <a href="edit_berita.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="hapus_berita.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
