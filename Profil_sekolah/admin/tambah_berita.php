<?php
include '../config/koneksi.php'; // Koneksi ke database

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date('Y-m-d');

    // Upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "../gambar/";

    // Pastikan folder gambar ada
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true); // buat folder jika belum ada
    }

    $path = $folder . basename($gambar); // path lengkap

    // Coba upload gambar
    if (move_uploaded_file($tmp, $path)) {
        $query = "INSERT INTO berita (judul, konten, foto, tanggal) 
                  VALUES ('$judul', '$isi', '$gambar', '$tanggal')";
        $result = mysqli_query($kon, $query);

        if ($result) {
            echo "<script>alert('Berita berhasil ditambahkan'); window.location='dashboard.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan berita ke database');</script>";
        }
    } else {
        echo "<script>alert('Gagal upload gambar');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Berita</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            padding: 30px;
        }
        .form-container {
            width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #007bff;
            text-align: center;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input[type="text"], textarea, input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        textarea {
            resize: vertical;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            margin-top: 20px;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Tambah Berita</h2>
    <form method="post" enctype="multipart/form-data">
        <label>Judul Berita:</label>
        <input type="text" name="judul" required>

        <label>Isi Berita:</label>
        <textarea name="isi" rows="6" required></textarea>

        <label>Gambar:</label>
        <input type="file" name="gambar" accept="image/*" required>

        <input type="submit" name="submit" value="Tambah Berita">
    </form>
</div>

</body>
</html>