CREATE TABLE `tb_keterangan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_mahasiswa` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `keterangan` enum('Izin','Sakit') NOT NULL,
  `tanggal` date NOT NULL,
  `alasan` text NOT NULL,
  `bukti` varchar(255) NOT NULL,
  `status` enum('Menunggu','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_mahasiswa` (`id_mahasiswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; 