<?php
session_start();
include '../koneksi.php';

$id_karyawan = $_SESSION['id_karyawan'];
$nama = $_POST['nama'];
$tmp_tgl_lahir = $_POST['tmp_tgl_lahir'];
$jenkel = $_POST['jenkel'];
$agama = $_POST['agama'];
$alamat = $_POST['alamat'];
$no_tel = $_POST['no_tel'];
$jabatan = $_POST['jabatan'];

// Cek apakah ada file foto baru
if(isset($_FILES['foto']) && $_FILES['foto']['name'] != '') {
    $foto     = $_FILES['foto']['name'];
    $tmp      = $_FILES['foto']['tmp_name'];
    $fotobaru = date('dmYHis').$foto;
    $path     = "../images/".$fotobaru;
    if(move_uploaded_file($tmp, $path)) {
        // Update data beserta foto
        $query = "UPDATE tb_karyawan SET nama='$nama', tmp_tgl_lahir='$tmp_tgl_lahir', jenkel='$jenkel', agama='$agama', alamat='$alamat', no_tel='$no_tel', jabatan='$jabatan', foto='$fotobaru' WHERE id_karyawan='$id_karyawan'";
    } else {
        echo "<script>alert('Gagal upload foto!'); window.location='profile.php';</script>";
        exit();
    }
} else {
    // Update data tanpa mengubah foto
    $query = "UPDATE tb_karyawan SET nama='$nama', tmp_tgl_lahir='$tmp_tgl_lahir', jenkel='$jenkel', agama='$agama', alamat='$alamat', no_tel='$no_tel', jabatan='$jabatan' WHERE id_karyawan='$id_karyawan'";
}

if(mysqli_query($koneksi, $query)) {
    echo "<script>alert('Profil berhasil diupdate!'); window.location='profile.php';</script>";
} else {
    echo "<script>alert('Gagal update profil!'); window.location='profile.php';</script>";
}
?>
