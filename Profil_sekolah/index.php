
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Website resmi SMK Negeri 64 Jakarta - Sekolah pencetak generasi tangguh dan siap kerja." />
  <title>Beranda - SMK NEGERI 64 JAKARTA</title>
  <link rel="icon" href="assets/image/logo-removebg-preview.png" type="image/png" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>
    * {
      font-family: 'Poppins', sans-serif;
    }
    body {
      background: linear-gradient(to bottom right, #d0f0fd, #e0fff9);
      color: #333;
      margin: 0;
      padding: 0;
    }
    .hero {
      position: relative;
      background: url('assets/image/unnamed.jpg') center/cover no-repeat;
      color: white;
      padding: 150px 20px;
      border-radius: 20px;
      margin-top: 40px;
      text-align: center;
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
    }
    .hero-overlay {
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(0, 0, 0, 0.55);
      border-radius: 20px;
    }
    .hero-content {
      position: relative;
      z-index: 1;
    }
    .hero h1 {
      font-size: 3.5rem;
      font-weight: 700;
    }
    .hero p {
      font-size: 1.4rem;
      margin-top: 15px;
    }
    .logo {
      max-height: 90px;
      margin-bottom: 20px;
    }
    .info-box {
      background-color: #ffffff;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      padding: 35px;
      margin-top: 40px;
      transition: all 0.3s ease-in-out;
    }
    .info-box:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }
    h3 {
      margin-bottom: 15px;
      font-weight: 600;
    }
    .text-primary { color: #007bff; }
    .text-success { color: #28a745; }
    .text-warning { color: #fd7e14; } /* orange */
    ul li {
      margin-bottom: 10px;
    }
    a {
      color: #007bff;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
      color: #0056b3;
    }
    footer {
      margin-top: 60px;
      padding: 30px 0;
      text-align: center;
      background: linear-gradient(to right, #0d6efd, #3e9eff);
      color: white;
      font-weight: 500;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
      box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.08);
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <img src="assets/image/logo-removebg-preview.png" class="logo" alt="Logo SMKN 64 Jakarta" loading="lazy" />
      <h1>Selamat Datang di Website Resmi</h1>
      <p><strong>SMK NEGERI 64 JAKARTA</strong> – Sekolah Pencetak Generasi Tangguh dan Siap Kerja</p>
    </div>
  </div>

  <div class="info-box">
    <h3 class="text-primary">Profil Sekolah</h3>
    <p>
      SMK Negeri 64 Jakarta adalah sekolah menengah kejuruan unggulan yang berfokus pada pengembangan keterampilan teknologi dan industri kreatif. Program keahlian kami mencakup Rekayasa Perangkat Lunak (RPL), Teknik Komputer dan Jaringan (TKJ), serta Multimedia (MM).
    </p>
    <p>
      Didukung dengan fasilitas lengkap, guru profesional, serta kerja sama industri, kami siap mencetak lulusan yang unggul, mandiri, dan siap menghadapi dunia kerja global.
    </p>
  </div>

  <div class="info-box">
    <h3 class="text-success">Visi dan Misi</h3>
    <p><strong>Visi:</strong> Menjadi SMK unggulan yang menghasilkan lulusan berkualitas, berkarakter, dan berdaya saing global.</p>
    <p><strong>Misi:</strong></p>
    <ul>
      <li>Mengembangkan pendidikan berbasis teknologi dan industri kreatif.</li>
      <li>Mendorong pembentukan karakter, disiplin, dan etos kerja siswa.</li>
      <li>Menjalin kemitraan aktif dengan dunia usaha, industri, dan perguruan tinggi.</li>
    </ul>
  </div>

  <div class="info-box">
    <h3 class="text-warning">Hubungi Kami</h3>
    <p>
      Untuk informasi lebih lengkap tentang SMK Negeri 64 Jakarta, silakan kunjungi halaman <a href="kontak.php">Kontak</a> atau datang langsung ke:
      <br><strong>Jl. Mpo Nori RT 09 RW 03, Kelurahan Bambu Apus, Kecamatan Cipayung, Kota Jakarta Timur</strong>
    </p>
  </div>
</div>

<footer>
  &copy; <?= date("Y"); ?> SMK Negeri 64 Jakarta. All Rights Reserved.
</footer>

</body>
</html>
