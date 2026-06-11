<?php
include '../koneksi.php';

// Drop tabel lama jika ada
$drop_table = "DROP TABLE IF EXISTS tb_absen_mahasiswa";
mysqli_query($koneksi, $drop_table);

// Buat tabel baru
$create_table = "CREATE TABLE tb_absen_mahasiswa (
    id_absen int(11) NOT NULL AUTO_INCREMENT,
    id_mahasiswa varchar(16) NOT NULL,
    tanggal date NOT NULL,
    jam_masuk time NOT NULL,
    jam_keluar time DEFAULT NULL,
    PRIMARY KEY (id_absen),
    KEY id_mahasiswa (id_mahasiswa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if(mysqli_query($koneksi, $create_table)) {
    echo "Tabel tb_absen_mahasiswa berhasil dibuat!";
} else {
    echo "Error creating table: " . mysqli_error($koneksi);
}
?> 