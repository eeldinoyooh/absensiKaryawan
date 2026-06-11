<?php
include '../koneksi.php';

if(isset($_POST['update'])) {
    $id_mahasiswa = $_POST['id_mahasiswa'];
    $username = $_POST['username'];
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
    $foto_lama = $_POST['foto_lama'];
    
    // Cek apakah ada upload foto baru
    if(!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $fotobaru = date('dmYHis').$foto;
        $path = "../images/".$fotobaru;
        
        // Upload foto baru
        if(move_uploaded_file($tmp, $path)) {
            // Hapus foto lama
            if(file_exists("../images/".$foto_lama)) {
                unlink("../images/".$foto_lama);
            }
            
            // Update dengan foto baru
            if(!empty($_POST['password'])) {
                $password = md5($_POST['password']);
                $sql = "UPDATE tb_mahasiswa_magang SET username='$username', password='$password', nama='$nama', tmp_tgl_lahir='$tmp_tgl_lahir', jenkel='$jenkel', agama='$agama', alamat='$alamat', no_tel='$no_tel', universitas='$universitas', jurusan='$jurusan', semester='$semester', periode_magang='$periode_magang', foto='$fotobaru' WHERE id_mahasiswa='$id_mahasiswa'";
            } else {
                $sql = "UPDATE tb_mahasiswa_magang SET username='$username', nama='$nama', tmp_tgl_lahir='$tmp_tgl_lahir', jenkel='$jenkel', agama='$agama', alamat='$alamat', no_tel='$no_tel', universitas='$universitas', jurusan='$jurusan', semester='$semester', periode_magang='$periode_magang', foto='$fotobaru' WHERE id_mahasiswa='$id_mahasiswa'";
            }
        } else {
            echo "<script>alert('Foto gagal diupload!');window.location='../admin/datamahasiswa.php';</script>";
            exit();
        }
    } else {
        // Update tanpa foto baru
        if(!empty($_POST['password'])) {
            $password = md5($_POST['password']);
            $sql = "UPDATE tb_mahasiswa_magang SET username='$username', password='$password', nama='$nama', tmp_tgl_lahir='$tmp_tgl_lahir', jenkel='$jenkel', agama='$agama', alamat='$alamat', no_tel='$no_tel', universitas='$universitas', jurusan='$jurusan', semester='$semester', periode_magang='$periode_magang' WHERE id_mahasiswa='$id_mahasiswa'";
        } else {
            $sql = "UPDATE tb_mahasiswa_magang SET username='$username', nama='$nama', tmp_tgl_lahir='$tmp_tgl_lahir', jenkel='$jenkel', agama='$agama', alamat='$alamat', no_tel='$no_tel', universitas='$universitas', jurusan='$jurusan', semester='$semester', periode_magang='$periode_magang' WHERE id_mahasiswa='$id_mahasiswa'";
        }
    }
    
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Data berhasil diupdate!');window.location='../admin/datamahasiswa.php';</script>";
    } else {
        echo "<script>alert('Data gagal diupdate!');window.location='../admin/datamahasiswa.php';</script>";
    }
}
?> 