<?php 

include '../koneksi.php';

$id = $_GET['id'];

$sql = "DELETE FROM tb_absen WHERE id = '$id'";
$hapus = mysqli_query($koneksi, $sql);

if ($hapus) {
	header("location: ../admin/data_absen.php");
}else{
echo "bakekok bunda";
} 
 ?>
