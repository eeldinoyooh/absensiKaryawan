<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("location: ../login_mahasiswa.php");
}
include '../koneksi.php';

$id_mahasiswa = $_SESSION['id_mahasiswa'];
$nama = $_POST['nama'];
$tmp_tgl_lahir = $_POST['tmp_tgl_lahir'];
$jenkel = $_POST['jenkel'];
$agama = $_POST['agama'];
$alamat = $_POST['alamat'];
$no_tel = $_POST['no_tel'];
$universitas = $_POST['universitas'];
$jurusan = $_POST['jurusan'];
$semester = $_POST['semester'];
$periode_magang = $_POST['periode_magang'];

// Cek apakah ada upload foto baru
if(!empty($_FILES['foto']['name'])) {
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $path = "../images/".$foto;
    
    // Hapus foto lama
    $query_foto = mysqli_query($koneksi, "SELECT foto FROM tb_mahasiswa_magang WHERE id_mahasiswa='$id_mahasiswa'");
    $data_foto = mysqli_fetch_array($query_foto);
    if($data_foto['foto'] != '' && file_exists("../images/".$data_foto['foto'])) {
        unlink("../images/".$data_foto['foto']);
    }
    
    // Upload foto baru
    move_uploaded_file($tmp, $path);
    
    // Update dengan foto baru
    $query = mysqli_query($koneksi, "UPDATE tb_mahasiswa_magang SET 
        nama='$nama',
        tmp_tgl_lahir='$tmp_tgl_lahir',
        jenkel='$jenkel',
        agama='$agama',
        alamat='$alamat',
        no_tel='$no_tel',
        universitas='$universitas',
        jurusan='$jurusan',
        semester='$semester',
        periode_magang='$periode_magang',
        foto='$foto'
        WHERE id_mahasiswa='$id_mahasiswa'");
} else {
    // Update tanpa foto
    $query = mysqli_query($koneksi, "UPDATE tb_mahasiswa_magang SET 
        nama='$nama',
        tmp_tgl_lahir='$tmp_tgl_lahir',
        jenkel='$jenkel',
        agama='$agama',
        alamat='$alamat',
        no_tel='$no_tel',
        universitas='$universitas',
        jurusan='$jurusan',
        semester='$semester',
        periode_magang='$periode_magang'
        WHERE id_mahasiswa='$id_mahasiswa'");
}

if($query) {
    echo "<script>alert('Profil berhasil diupdate!'); window.location='profil.php';</script>";
} else {
    echo "<script>alert('Profil gagal diupdate!'); window.location='profil.php';</script>";
}
?> 