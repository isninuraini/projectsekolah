<?php
include '../config/koneksi.php'; // Ubah jika struktur folder berbeda

if (!isset($_GET['id'])) {
    echo "<script>alert('ID berita tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil data berita berdasarkan ID
$query = mysqli_query($kon, "SELECT * FROM berita WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// Hapus gambar dari folder jika ada
if (!empty($data['gambar']) && file_exists("../gambar/" . $data['gambar'])) {
    unlink("../gambar/" . $data['gambar']);
}

// Hapus data dari database
$delete = mysqli_query($kon, "DELETE FROM berita WHERE id = $id");

if ($delete) {
    echo "<script>alert('Berita berhasil dihapus!'); window.location='dashboard.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus berita!'); window.location='dashboard.php';</script>";
}
?>
