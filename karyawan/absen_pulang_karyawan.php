<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
require_once("../koneksi.php");

// Lokasi kantor
function distance($lat1, $lon1, $lat2, $lon2) {
    $R = 6371000; // meter
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $R * $c;
}
$kantorLat = -0.9260890413430117;
$kantorLng = 100.35936680277919;
$maxRadius = 300; // mete// meter

if(isset($_POST['photoData']) && !empty($_POST['photoData'])) {
    $id_karyawan = $_SESSION['id_karyawan'];
    $tanggal = date('Y-m-d');
    $jam_keluar = date('H:i:s');

    // Decode base64 image
    $photo_data = $_POST['photoData'];
    $photo_data = str_replace('data:image/jpeg;base64,', '', $photo_data);
    $photo_data = base64_decode($photo_data);

    // Generate unique filename
    $filename = "foto_keluar_" . $id_karyawan . "_" . date('Ymd_His') . ".jpg";
    $filepath = "../images/absensi/" . $filename;

    // Simpan foto
    file_put_contents($filepath, $photo_data);

    // Update data absen dengan foto keluar
    $query = mysqli_query($koneksi, "UPDATE tb_absen_karyawan 
        SET jam_keluar='$jam_keluar', foto_keluar='$filename' 
        WHERE id_karyawan='$id_karyawan' AND tanggal='$tanggal'");

    if($query) {
        echo "<script>
            alert('Absen pulang berhasil!');
            window.location.href='index.php?m=awal';
        </script>";
    } else {
        echo "<script>
            alert('Gagal melakukan absen pulang!');
            window.location.href='index.php?m=awal';
        </script>";
    }
} else {
    header('Location: index.php?m=awal');
    exit();
}
?> 