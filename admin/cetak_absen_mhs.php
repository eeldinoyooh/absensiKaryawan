<?php
require('./fpdf/fpdf.php');
require_once("../koneksi.php");

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'LAPORAN DATA ABSENSI MAHASISWA MAGANG', 0, 1, 'C');
        $this->Ln(10);

        // Header Tabel
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 10, 'No', 1, 0, 'C');
        $this->Cell(30, 10, 'ID Mahasiswa', 1, 0, 'C');
        $this->Cell(50, 10, 'Nama', 1, 0, 'C');
        $this->Cell(30, 10, 'Tanggal', 1, 0, 'C');
        $this->Cell(30, 10, 'Jam Masuk', 1, 0, 'C');
        $this->Cell(30, 10, 'Jam Pulang', 1, 0, 'C');
        $this->Ln();
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

$no = 1;
$where = [];
if (!empty($_GET['tgl_mulai']) && !empty($_GET['tgl_akhir'])) {
    $tgl_mulai = $_GET['tgl_mulai'];
    $tgl_akhir = $_GET['tgl_akhir'];
    $where[] = "a.tanggal BETWEEN '".mysqli_real_escape_string($koneksi, $tgl_mulai)."' AND '".mysqli_real_escape_string($koneksi, $tgl_akhir)."'";
}
if (!empty($_GET['nama'])) {
    $nama = $_GET['nama'];
    $where[] = "m.nama LIKE '%".mysqli_real_escape_string($koneksi, $nama)."%'";
}
if (!empty($_GET['id_mahasiswa'])) {
    $id_mahasiswa = $_GET['id_mahasiswa'];
    $where[] = "a.id_mahasiswa LIKE '%".mysqli_real_escape_string($koneksi, $id_mahasiswa)."%'";
}
$filter = '';
if (count($where) > 0) {
    $filter = 'WHERE ' . implode(' AND ', $where);
}
$query = mysqli_query($koneksi, "SELECT a.*, m.nama FROM tb_absen_mahasiswa a JOIN tb_mahasiswa_magang m ON a.id_mahasiswa = m.id_mahasiswa $filter ORDER BY a.tanggal DESC");

while($row = mysqli_fetch_array($query)) {
    $pdf->Cell(10, 10, $no++, 1, 0, 'C');
    $pdf->Cell(30, 10, $row['id_mahasiswa'], 1, 0, 'C');
    $pdf->Cell(50, 10, $row['nama'], 1, 0, 'L');
    $pdf->Cell(30, 10, date('d-m-Y', strtotime($row['tanggal'])), 1, 0, 'C');
    $pdf->Cell(30, 10, $row['jam_masuk'], 1, 0, 'C');
    $pdf->Cell(30, 10, ($row['jam_keluar'] ? $row['jam_keluar'] : '-'), 1, 0, 'C');
    $pdf->Ln();
}

$pdf->Output('Laporan_Absensi_Mahasiswa.pdf', 'I');
?> 