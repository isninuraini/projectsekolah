<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil SMK Negeri 64 Jakarta</title>
  <meta name="description" content="Informasi lengkap mengenai profil SMK Negeri 64 Jakarta, jurusan, fasilitas, kepala sekolah, dan kegiatan siswa.">

  <!-- Bootstrap & Google Fonts -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Custom CSS -->
  <style>
    body {
      background: linear-gradient(to right, #e0f7fa, #fce4ec);
      font-family: 'Poppins', sans-serif;
      color: #333;
      margin: 0;
      padding: 0;
    }

    .section-box {
      background-color: #ffffffcc;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
      padding: 40px;
      margin-top: 20px;
      margin-bottom: 50px;
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .kepsek-img {
      max-width: 220px;
      border-radius: 15px;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease-in-out;
    }

    .kepsek-img:hover {
      transform: scale(1.05);
    }

    .bg-title {
      font-weight: 700;
      font-size: 2.5rem;
      color: #4a148c;
      margin-bottom: 25px;
    }

    .subheading {
      font-size: 1.3rem;
      font-weight: 600;
      color: #6a1b9a;
      margin-top: 35px;
    }

    ul {
      padding-left: 20px;
    }

    li {
      margin-bottom: 10px;
    }

    .btn-back {
      background: #0b5ed7;
      color: #fff;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s ease;
      display: inline-block;
      margin-bottom: 20px;
    }

    .btn-back:hover {
      background: #0b5ed7;
    }

    .email-link {
      color: #4a148c;
      font-weight: 500;
      text-decoration: none;
    }

    .email-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
  <!-- Tombol Kembali di Atas -->
  <div class="text-start mt-4">
    <a href="index.php" class="btn-back">← Kembali ke Beranda</a>
  </div>

  <div class="section-box">
    <h2 class="bg-title text-center">Profil SMK Negeri 64 Jakarta</h2>

    <!-- Informasi Umum -->
    <p><strong>Alamat:</strong><br>
      Jl. Mpo Nori RT 09 RW 03, Kel. Bambu Apus, Kec. Cipayung, Kota Jakarta Timur, DKI Jakarta</p>

    <p>
      <strong>Email:</strong>
      <a href="mailto:info@smkn64-jkt.sch.id" class="email-link">info@smkn64-jkt.sch.id</a><br>
      <strong>NPSN:</strong> 69992315
    </p>

    <p>
      <strong>Nama Pengawas:</strong> Drs. H. Ismail, M.Pd.<br>
      <strong>NIP:</strong> 196510101990021002
    </p>

    <!-- Kepala Sekolah -->
    <div class="row mt-4 align-items-center">
      <div class="col-md-4 text-center mb-4 mb-md-0">
        <img src="assets/image/fb36c4cb8d6ae5965d87fad3c90c5d50.jpeg" 
             alt="Foto Kepala Sekolah Dewi Puspitasari" 
             class="kepsek-img">
      </div>
      <div class="col-md-8">
        <h4 class="subheading">Kepala Sekolah</h4>
        <p><strong>Nama:</strong> Dewi Puspitasari, M.Par.<br>
           <strong>NIP:</strong> 197102061995022002</p>
        <p>
          Ibu Dewi Puspitasari memimpin SMKN 64 Jakarta dengan semangat membangun generasi yang unggul, berakhlak mulia, dan siap menghadapi dunia kerja maupun perguruan tinggi. Di bawah kepemimpinannya, sekolah terus berkembang dalam prestasi dan inovasi.
        </p>
      </div>
    </div>

    <!-- Identitas Sekolah -->
    <h4 class="subheading">Identitas Sekolah</h4>
    <p>SMKN 64 Jakarta adalah sekolah kejuruan berbasis teknologi informasi dengan 2 jurusan unggulan:</p>
    <ul>
      <li><strong>RPL (Rekayasa Perangkat Lunak)</strong>: fokus pada pemrograman, pengembangan aplikasi, dan sistem digital.</li>
      <li><strong>Desain Komunikasi Visual (DKV)</strong>: menggabungkan seni, desain, dan teknologi dalam media kreatif.</li>
    </ul>
    <p>Sekolah ini berdiri sejak tahun 2019 dan terbuka bagi lulusan SMP yang berminat pada bidang teknologi dan seni digital.</p>

    <!-- Fasilitas -->
    <h4 class="subheading">Fasilitas</h4>
    <ul>
      <li>Laboratorium komputer</li>
      <li>Perpustakaan modern</li>
      <li>Lapangan olahraga</li>
      <li>Ruang kelas multimedia</li>
      <li>Mushola</li>
      <li>Ruang tunggu siswa</li>
    </ul>

    <!-- Kegiatan -->
    <h4 class="subheading">Kegiatan Sekolah</h4>
    <p>Sekolah aktif dalam berbagai kegiatan pembinaan karakter dan pengembangan diri, seperti:</p>
    <ul>
      <li>Festival P5 (Proyek Penguatan Profil Pelajar Pancasila)</li>
      <li>Jumat Literasi & Jumat Sehat</li>
      <li>Senin Dialog & Salat Zuhur Berjamaah</li>
    </ul>

    <p>
      Dengan pembelajaran berbasis kompetensi, SMKN 64 Jakarta berfokus pada pengembangan profesionalisme, karakter, serta penguasaan bahasa asing agar lulusan siap kerja dan siap studi lanjut.
    </p>

  </div>
</div>

</body>
</html>
