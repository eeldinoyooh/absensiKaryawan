<?php
// File untuk memperbaiki timezone database
include '../koneksi.php';

// Set timezone database ke WIB secara permanen
$sql_timezone = "SET GLOBAL time_zone = '+07:00'";
$sql_session = "SET SESSION time_zone = '+07:00'";

if(mysqli_query($koneksi, $sql_timezone)) {
    echo "Timezone database berhasil diset ke WIB (+07:00)<br>";
} else {
    echo "Error setting global timezone: " . mysqli_error($koneksi) . "<br>";
}

if(mysqli_query($koneksi, $sql_session)) {
    echo "Timezone session berhasil diset ke WIB (+07:00)<br>";
} else {
    echo "Error setting session timezone: " . mysqli_error($koneksi) . "<br>";
}

// Cek timezone saat ini
$result = mysqli_query($koneksi, "SELECT @@global.time_zone, @@session.time_zone");
if($result) {
    $row = mysqli_fetch_array($result);
    echo "<br>Timezone saat ini:<br>";
    echo "Global timezone: " . $row[0] . "<br>";
    echo "Session timezone: " . $row[1] . "<br>";
}

echo "<br><strong>Catatan:</strong> Untuk mengubah timezone secara permanen, Anda juga perlu mengedit file my.ini MySQL dan restart MySQL server.";
?> 