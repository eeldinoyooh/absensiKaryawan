<?php
include '../koneksi.php';

if(isset($_POST['simpan'])) {
    $id_mahasiswa = $_POST['id_mahasiswa'];
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);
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
    
    // Cek apakah username sudah ada
    $cek_username = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa_magang WHERE username='$username'");
    if(mysqli_num_rows($cek_username) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.location='../admin/datamahasiswa.php';</script>";
        exit();
    }

    // Upload foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $path = "../images/".$foto;

    if(move_uploaded_file($tmp, $path)) {
        $query = mysqli_query($koneksi, "INSERT INTO tb_mahasiswa_magang 
            (id_mahasiswa, username, password, nama, tmp_tgl_lahir, jenkel, agama, alamat, no_tel, universitas, jurusan, semester, periode_magang, foto) 
            VALUES 
            ('$id_mahasiswa', '$username', '$password', '$nama', '$tmp_tgl_lahir', '$jenkel', '$agama', '$alamat', '$no_tel', '$universitas', '$jurusan', '$semester', '$periode_magang', '$foto')");

        if($query) {
            echo "<script>alert('Data berhasil disimpan!'); window.location='../admin/datamahasiswa.php';</script>";
        } else {
            echo "<script>alert('Data gagal disimpan!'); window.location='../admin/datamahasiswa.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal upload foto!'); window.location='../admin/datamahasiswa.php';</script>";
    }
}
?> 