<?php
session_start(); 
include '../koneksi.php';
if (isset($_POST['simpan'])) {
	
	$id_karyawan = $_POST['id_karyawan'];
	$username = $_POST['username'];
	$password = md5($_POST['password']);
	$nama = $_POST['nama'];
	$tmp_tgl_lahir = $_POST['tmp_tgl_lahir'];
	$jenkel = $_POST['jenkel'];
	$agama = $_POST['agama'];
	$alamat = $_POST['alamat'];
	$no_tel = $_POST['no_tel'];
	$jabatan = $_POST['jabatan'];

	// Validasi panjang NIP
	if(strlen($id_karyawan) > 16) {
		echo "<script>alert('NIP tidak boleh lebih dari 16 karakter') </script>";
		echo "<script>window.location.href = \"datakaryawan.php\" </script>";
		exit();
	}

	// Validasi duplikasi username
	$check_username = mysqli_query($koneksi, "SELECT * FROM tb_karyawan WHERE username = '$username'");
	if(mysqli_num_rows($check_username) > 0) {
		echo "<script>alert('Username sudah digunakan oleh karyawan lain') </script>";
		echo "<script>window.location.href = \"datakaryawan.php\" </script>";
		exit();
	}

	//untuk gambar
	$foto     = $_FILES['foto']['name'];
	$tmp      = $_FILES['foto']['tmp_name'];
	$fotobaru = date('dmYHis').$foto;
	$path     = "../images/".$fotobaru;
}

if (move_uploaded_file($tmp, $path)) {
	$sql = "SELECT * FROM tb_karyawan WHERE id_karyawan = '".$id_karyawan."'";
	$tambah = mysqli_query($koneksi, $sql);
}

if ($row = mysqli_fetch_row($tambah)) {
	echo "<script>alert('Data Dengan NIP = ".$id_karyawan." sudah ada') </script>";
	echo "<script>window.location.href = \"datakaryawan.php\" </script>";
	exit();
}

$query = "INSERT INTO tb_karyawan set id_karyawan='$id_karyawan', username='$username', password='$password', nama='$nama', tmp_tgl_lahir='$tmp_tgl_lahir', jenkel='$jenkel', agama='$agama', alamat='$alamat', no_tel='$no_tel', jabatan='$jabatan', foto='$fotobaru'";
mysqli_query($koneksi, $query);

// Tambahkan absen pertama kali ke tb_absen_karyawan
$tanggal = date('Y-m-d');
$jam_masuk = date('H:i:s');
$insert_absen = "INSERT INTO tb_absen_karyawan (id_karyawan, tanggal, jam_masuk, foto_masuk) VALUES ('$id_karyawan', '$tanggal', '$jam_masuk', '')";
mysqli_query($koneksi, $insert_absen);

if ($query) {
	header("location: ../admin/datakaryawan.php");
}else{
	echo "gagal";
}

 ?>