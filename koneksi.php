<?php
$koneksi = mysqli_connect("localhost", "root", "", "absen_karyawan");

if (mysqli_connect_errno()) {
	echo "koneksi gagal " . mysql_connect_error();
}

// Set timezone database ke WIB
mysqli_query($koneksi, "SET time_zone = '+07:00'");
mysqli_query($koneksi, "SET NAMES utf8");
?>