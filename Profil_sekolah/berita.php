<?php
include 'config/koneksi.php';
$berita = mysqli_query($kon, "SELECT * FROM berita ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Berita Sekolah</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background-color: #eef3f7;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }
    .card {
      transition: 0.3s;
      border: none;
      box-shadow: 0 4px 50px rgba(0,0,0,0.1);
      border-radius: 15px;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    .card-title {
      color: #0b5ed7;
      font-weight: bold;
    }
    .btn-primary {
      background-color: #0b5ed7;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0a53be;
    }
    /* Tombol kembali dengan warna #0b5ed7 */
    .btn-back {
      background-color: #0b5ed7;
      color: white;
      border-radius: 6px;
      padding: 8px 16px;
      display: inline-block;
      text-decoration: none;
      font-weight: 600;
      margin-bottom: 20px;
      transition: background-color 0.3s ease;
    }
    .btn-back:hover {
      background-color: #094bb5;
      color: white;
      text-decoration: none;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
  <a href="index.php" class="btn-back">← Kembali ke Beranda</a>
  <strong><h2 class="text-center my-4">📰 Berita Terkini dari SMKN 64 Jakarta</h2></strong>
  <div class="row">
    <?php while($row = mysqli_fetch_assoc($berita)) { ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <?php if (!empty($row['foto'])) { ?>
            <img src="/profil_sekolah/gambar/<?= htmlspecialchars($row['foto']); ?>" class="card-img-top" style="height: 180px; object-fit: cover;" alt="<?= htmlspecialchars($row['judul']); ?>">
          <?php } ?>
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($row['judul']); ?></h5>
            <p class="card-text"><?= htmlspecialchars(substr(strip_tags($row['konten']), 0, 120)); ?>...</p>
            <a href="detail_berita.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary mt-auto">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>
</body>
</html>
