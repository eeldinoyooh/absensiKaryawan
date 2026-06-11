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
$maxRadius = 300; // meter
// $officeLat = -0.9260890413430117; // Lokasi kantor
//     $officeLng =  100.35936680277919;
//     $radius = 300; // meter
// Hanya proses jika ada photoData dari form (klik tombol absen masuk)
if(isset($_POST['photoData']) && !empty($_POST['photoData'])) {
    $id_karyawan = $_SESSION['id_karyawan'];
    $tanggal = date('Y-m-d');
    $jam_masuk = date('H:i:s');

    // Decode base64 image
    $photo_data = $_POST['photoData'];
    $photo_data = str_replace('data:image/jpeg;base64,', '', $photo_data);
    $photo_data = base64_decode($photo_data);

    // Generate unique filename
    $filename = "foto_masuk_" . $id_karyawan . "_" . date('Ymd_His') . ".jpg";
    $filepath = "../images/absensi/" . $filename;

    // Simpan foto
    file_put_contents($filepath, $photo_data);

    // Cek apakah sudah absen hari ini
    $cek = mysqli_query($koneksi, "SELECT * FROM tb_absen_karyawan WHERE id_karyawan='$id_karyawan' AND tanggal='$tanggal'");
    if(mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Anda sudah melakukan absen masuk hari ini!');
            window.location.href='index.php?m=awal';
        </script>";
    } else {
        $lat = isset($_POST['latitude']) ? floatval($_POST['latitude']) : null;
        $lng = isset($_POST['longitude']) ? floatval($_POST['longitude']) : null;
        if ($lat === null || $lng === null) {
            echo "<script>alert('Lokasi tidak ditemukan!'); window.location.href='index.php?m=awal';</script>";
            exit();
        }
        $distance = distance($lat, $lng, $kantorLat, $kantorLng);
        if ($distance > $maxRadius) {
            echo "<script>alert('Anda berada di luar radius kantor! Tidak bisa absen.'); window.location.href='index.php?m=awal';</script>";
            exit();
        }
        // Simpan data absen dengan foto
        $query = mysqli_query($koneksi, "INSERT INTO tb_absen_karyawan 
            (id_karyawan, tanggal, jam_masuk, foto_masuk) 
            VALUES ('$id_karyawan', '$tanggal', '$jam_masuk', '$filename')");

        if($query) {
            echo "<script>
                alert('Absen masuk berhasil!');
                window.location.href='index.php?m=awal';
            </script>";
        } else {
            echo "<script>
                alert('Gagal melakukan absen!');
                window.location.href='index.php?m=awal';
            </script>";
        }
    }
} else {
    // Jika akses langsung tanpa foto, redirect
    header('Location: index.php?m=awal');
    exit();
}
?>
