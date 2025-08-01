<?php
include '../config/koneksi.php'; // Ubah sesuai dengan struktur folder kamu

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil data berita berdasarkan ID
$result = mysqli_query($conn, "SELECT * FROM berita WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// Proses update jika form disubmit
if (isset($_POST['submit'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);

    $gambarBaru = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    // Jika gambar baru diupload
    if ($gambarBaru != "") {
        $lokasi = '../gambar/';
        $path = $lokasi . $gambarBaru;

        if (move_uploaded_file($tmp, $path)) {
            // Hapus gambar lama jika ada
            if (file_exists("../gambar/" . $data['gambar'])) {
                unlink("../gambar/" . $data['gambar']);
            }

            // Update dengan gambar baru
            $query = "UPDATE berita SET judul='$judul', isi='$isi', gambar='$gambarBaru' WHERE id=$id";
        } else {
            echo "<script>alert('Upload gambar gagal!');</script>";
            exit;
        }
    } else {
        // Jika tidak upload gambar baru
        $query = "UPDATE berita SET judul='$judul', isi='$isi' WHERE id=$id";
    }

    $update = mysqli_query($conn, $query);

    if ($update) {
        echo "<script>alert('Berita berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate berita!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Berita</title>
    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }
        form {
            width: 400px;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
        }
        input[type="file"] {
            margin-bottom: 15px;
        }
        input[type="submit"] {
            background-color: #007bff;
            border: none;
            padding: 10px 15px;
            color: white;
            cursor: pointer;
        }
        img {
            max-width: 100%;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <h2>Edit Berita</h2>
    <form method="post" enctype="multipart/form-data">
        <label>Judul Berita:</label><br>
        <input type="text" name="judul" value="<?= $data['judul'] ?>" required><br>

        <label>Isi Berita:</label><br>
        <textarea name="isi" rows="5" required><?= $data['isi'] ?></textarea><br>

        <label>Gambar Saat Ini:</label><br>
        <img src="../gambar/<?= $data['gambar'] ?>" alt="Gambar Berita"><br>

        <label>Ganti Gambar (opsional):</label><br>
        <input type="file" name="gambar" accept="image/*"><br>

        <input type="submit" name="submit" value="Update Berita">
    </form>

</body>
</html>
