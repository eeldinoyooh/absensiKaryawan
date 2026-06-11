<?php
session_start();
include '../koneksi.php';

if(isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']); // Menggunakan MD5 hash

    // Debug untuk memeriksa query
    $query = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa_magang WHERE username='$username' AND password='$password'");
    
    if(mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_array($query);
        $_SESSION['username'] = $username;
        $_SESSION['id_mahasiswa'] = $data['id_mahasiswa'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['level'] = 'mahasiswa';
        
        header("location: mahasiswa/index.php");
    } else {
        // Debug untuk memeriksa nilai
        echo "<script>
        alert('Username atau Password salah! Pastikan username dan password benar.');
        window.location='../login_mahasiswa.php';
        </script>";
    }
} else {
    header("location: ../login_mahasiswa.php");
}
?> 