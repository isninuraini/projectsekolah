<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hubungi Kami - SMK Negeri 64 Jakarta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #dbeafe, #e0f2fe);
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }
    .container {
      margin-top: 10px;
    }
    .card {
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border-radius: 16px;
      background-color: #ffffff;
      border: none;
    }
    .section-header {
      text-align: center;
      margin-bottom: 30px;
    }
    .section-header h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #0d47a1;
    }
    .section-header p {
      font-size: 1.1rem;
      color: #555;
    }
    .btn-back {
      background-color: #0d6efd;
      color: #fff;
      border-radius: 8px;
    }
    .btn-back:hover {
      background-color: #0b5ed7;
    }
    .contact-info i {
      color: #0d6efd;
      margin-right: 10px;
    }
    .contact-info p {
      font-size: 1rem;
      margin-bottom: 12px;
    }
  </style>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <div class="container">

    <!-- Tombol Kembali -->
    <div class="mb-3">
      <a href="index.php" class="btn btn-back"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
    </div>

    <!-- Judul & Deskripsi -->
    <div class="section-header">
      <h1>Hubungi SMK Negeri 64 Jakarta</h1>
      <p>Kami siap membantu menjawab pertanyaan Anda seputar informasi sekolah.</p>
    </div>

    <!-- Kartu Informasi Kontak -->
    <div class="card p-4 contact-info">
      <h4 class="mb-3"><i class="bi bi-building"></i> SMK Negeri 64 Jakarta</h4>

      <p><i class="bi bi-geo-alt-fill"></i><strong>Alamat:</strong><br>
      MWV7+C7R, Jl. Bambu Apus Raya, RT.7/RW.3, Bambu Apus, Kec. Cipayung, Kota Jakarta Timur, DKI Jakarta</p>

      <p><i class="bi bi-envelope-fill"></i><strong>Email:</strong><br>
      info@smkn64-jkt.sch.id<br>
      info.smkn64jkt@gmail.com</p>

      <p><i class="bi bi-telephone-fill"></i><strong>Telepon:</strong><br>
      08978891895 (Hilal)<br>
      081212001521 (Agus)</p>
    </div>

  </div>

</body>
</html>
