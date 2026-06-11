<?php
session_start();
include '../koneksi.php';

if(isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']); // Menggunakan MD5 hash

    $query = mysqli_query($koneksi, "SELECT * FROM tb_karyawan WHERE username='$username' AND password='$password'");
    
    if(mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_array($query);
        $_SESSION['username'] = $username;
        $_SESSION['id_karyawan'] = $data['id_karyawan'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['level'] = 'karyawan';
        $_SESSION['idsi'] = $data['id_karyawan']; // untuk kompatibilitas script lama
        
        header("location: index.php");
    } else {
        echo "<script>
        alert('Username atau Password salah! Pastikan username dan password benar.');
        window.location='login_karyawan.php';
        </script>";
    }
} else {
    header("location: login_karyawan.php");
}
?> 