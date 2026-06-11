<?php
session_start();

// Set timezone ke WIB (Indonesia Barat)
date_default_timezone_set('Asia/Jakarta');

require_once("../koneksi.php");

if(isset($_POST['photoData'])) {
    $id_mahasiswa = $_SESSION['id_mahasiswa'];
    $tanggal = date('Y-m-d');
    $jam_masuk = date('H:i:s');
    
    // Validasi lokasi
    $userLat = isset($_POST['latitude']) ? floatval($_POST['latitude']) : null;
    $userLng = isset($_POST['longitude']) ? floatval($_POST['longitude']) : null;
    $officeLat = -0.9260890413430117; // Lokasi kantor
    $officeLng =  100.35936680277919;
    $radius = 300; // meter
    function isWithinRadius($userLat, $userLng, $officeLat, $officeLng, $radiusMeter = 300) {
        $earthRadius = 6371000;
        $dLat = deg2rad($officeLat - $userLat);
        $dLng = deg2rad($officeLng - $userLng);
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($userLat)) * cos(deg2rad($officeLat)) *
             sin($dLng/2) * sin($dLng/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earthRadius * $c;
        return $distance <= $radiusMeter;
    }
    if ($userLat === null || $userLng === null || !isWithinRadius($userLat, $userLng, $officeLat, $officeLng, $radius)) {
        echo "<script>alert('Anda berada di luar radius kantor! Absen gagal.');window.location.href='index.php';</script>";
        exit;
    }
    
    // Decode base64 image
    $photo_data = $_POST['photoData'];
    $photo_data = str_replace('data:image/jpeg;base64,', '', $photo_data);
    $photo_data = base64_decode($photo_data);
    
    // Generate unique filename
    $filename = "foto_masuk_" . $id_mahasiswa . "_" . date('Ymd_His') . ".jpg";
    $filepath = "../images/absensi/" . $filename;
    
    // Simpan foto
    file_put_contents($filepath, $photo_data);
    
    // Simpan data absen dengan foto
    $query = mysqli_query($koneksi, "INSERT INTO tb_absen_mahasiswa 
        (id_mahasiswa, tanggal, jam_masuk, foto_masuk) 
        VALUES ('$id_mahasiswa', '$tanggal', '$jam_masuk', '$filename')");
    
    if($query) {
        echo "<script>
            alert('Absen masuk berhasil!');
            window.location.href='index.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal melakukan absen!');
            window.location.href='index.php';
        </script>";
    }
}
?> 