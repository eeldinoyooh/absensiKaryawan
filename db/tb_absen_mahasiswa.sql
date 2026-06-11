-- Table structure for table `tb_absen_mahasiswa`
CREATE TABLE `tb_absen_mahasiswa` (
  `id_absen` int(11) NOT NULL AUTO_INCREMENT,
  `id_mahasiswa` varchar(16) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_keluar` time DEFAULT NULL,
  PRIMARY KEY (`id_absen`),
  KEY `id_mahasiswa` (`id_mahasiswa`),
  CONSTRAINT `fk_mahasiswa_absen` FOREIGN KEY (`id_mahasiswa`) REFERENCES `tb_mahasiswa_magang` (`id_mahasiswa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; 