<?php
include 'config/koneksi.php';

// Cek apakah parameter ID tersedia
if (!isset($_GET['id'])) {
    echo "ID berita tidak ditemukan.";
    exit;
}

$id = $_GET['id'];
$berita = mysqli_query($kon, "SELECT * FROM berita WHERE id = $id");
$data = mysqli_fetch_assoc($berita);

if (!$data) {
    echo "Berita tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title><?= htmlspecialchars($data['judul']); ?> - SMKN 64 Jakarta</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background-color: #f9f9f9;
      font-family: 'Segoe UI', sans-serif;
    }
    .container {
      max-width: 800px;
      margin-top: 40px;
    }
    h2 {
      color: #003366;
      font-weight: bold;
    }
    .btn-back {
      background-color: #0b5ed7;
      color: white;
      text-decoration: none;
      padding: 8px 16px;
      border-radius: 8px;
      display: inline-block;
      margin-bottom: 20px;
    }
    .btn-back:hover {
      background-color: #0b5ed7;
    }
    .content {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .konten-berita {
      margin-top: 20px;
      color: #444;
      line-height: 1.7;
    }
    .img-berita {
      max-width: 100%;
      height: auto;
      border-radius: 10px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <a href="berita.php" class="btn-back">← Kembali ke Daftar Berita</a>
  <div class="content">
    <h2><?= htmlspecialchars($data['judul']); ?></h2>
    <img src="/profil_sekolah/gambar/<?= htmlspecialchars($data['foto']); ?>" 
         alt="<?= htmlspecialchars($data['judul']); ?>" 
         class="img-berita">
    <p class="text-muted">Tanggal: <?= date('d M Y', strtotime($data['tanggal'])); ?></p>
    <div class="konten-berita">
      <?= nl2br(htmlspecialchars($data['konten'])); ?>
    </div>
  </div>
</div>
</body>
</html>
