<?php
include '../koneksi.php';

$id = $_GET['id'];

// Ambil nama foto sebelum menghapus data
$sql = "SELECT foto FROM tb_mahasiswa_magang WHERE id_mahasiswa='$id'";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_array($query);
$foto = $data['foto'];

// Hapus foto dari folder images
if(file_exists("../images/".$foto)) {
    unlink("../images/".$foto);
}

// Hapus data dari database
$sql = "DELETE FROM tb_mahasiswa_magang WHERE id_mahasiswa='$id'";
if(mysqli_query($koneksi, $sql)) {
    echo "<script>alert('Data berhasil dihapus!');window.location='../admin/datamahasiswa.php';</script>";
} else {
    echo "<script>alert('Data gagal dihapus!');window.location='../admin/datamahasiswa.php';</script>";
}
?> 