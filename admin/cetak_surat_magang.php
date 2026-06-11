<?php
require('fpdf/fpdf.php');
require('../koneksi.php');

// Ambil data dari GET
$id_mahasiswa = isset($_GET['id_mahasiswa']) ? $_GET['id_mahasiswa'] : '';
$tanggal_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : date('Y-m-d');
$penandatangan = isset($_GET['penandatangan']) ? $_GET['penandatangan'] : '-';
$jabatan = isset($_GET['jabatan']) ? $_GET['jabatan'] : '-';
$kota = isset($_GET['kota']) ? $_GET['kota'] : 'Yogyakarta';
$nama_penandatangan = isset($_GET['nama_penandatangan']) ? $_GET['nama_penandatangan'] : '-';
$nama_instansi = isset($_GET['nama_instansi']) ? $_GET['nama_instansi'] : '-';
$nip = isset($_GET['NIP']) ? $_GET['NIP'] : '-';

// Query data mahasiswa magang
$query = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa_magang WHERE id_mahasiswa = '$id_mahasiswa'");
$data = mysqli_fetch_assoc($query);
if (!$data) {
    die('Data mahasiswa magang tidak ditemukan!');
}

$nama = $data['nama'];
$nim = $id_mahasiswa;
$tanggal_mulai = isset($_GET['tgl_mulai']) ? tanggal_indo($_GET['tgl_mulai']) : '-';
$tanggal_selesai_fmt = tanggal_indo($tanggal_selesai);
$tanggal_cetak = $tanggal_selesai_fmt;
$universitas = isset($data['universitas']) ? $data['universitas'] : '-';

// Mulai generate PDF
$pdf = new FPDF();
$pdf->AddPage();
// Kop surat
$pdf->Image('Gambar1.jpg', 15, 12, 25, 25); // Gambar di kiri atas
// Kotak Pos di bawah logo
$pdf->SetFont('Arial','',11);
$pdf->SetXY(15, 38);
$pdf->Cell(25,6,'Kotak Pos 25173',0,0,'L');
// Teks utama kop rata tengah
$pdf->SetXY(40, 12);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,7,'PEMERINTAH PROVINSI SUMATERA BARAT',0,1,'C');
$pdf->SetX(40);
$pdf->SetFont('Arial','B',24);
$pdf->Cell(0,12,'DINAS KEHUTANAN',0,1,'C');
$pdf->SetX(40);
$pdf->SetFont('Arial','',9);
$pdf->Cell(10,6,'',0,0);
$pdf->Cell(0,6,'Jl. Jaksa Agung R. Soeprapto No. 11 Padang Telp (0751) 7052725-7054414 Fax (0751) 7059511',0,1,'L');
$pdf->SetX(40);
$pdf->Cell(0,6,'',0,1,'C'); // Baris kosong agar tidak menimpa 'Kotak Pos'
$pdf->SetX(40);
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,'E-mail : dishut@sumbarprov.go.id',0,1,'R');
$pdf->SetX(40);
$pdf->Cell(0,6,'Web   : https://dishut.sumbarprov.go.id/',0,1,'R');
// Garis bawah ganda
$pdf->SetY(57);
$pdf->SetLineWidth(1);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
$pdf->SetLineWidth(0);
$pdf->Line(10, $pdf->GetY()+2, 200, $pdf->GetY()+2);
$pdf->Ln(10);

$pdf->Ln(2);
$pdf->SetFont('Arial','',12);
$nomor_surat = isset($_GET['nomor_surat']) ? $_GET['nomor_surat'] : '';
$pdf->Cell(25,8,'Nomor',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,$nomor_surat,0,1);
$pdf->Cell(25,8,'Lamp',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(0,8,'1 (satu) berkas',0,1);
$pdf->Cell(25,8,'Perihal',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->MultiCell(0,8,"Surat Keterangan Selesai Magang");
$pdf->Ln(8);

$pdf->SetFont('Arial','',12);
$pdf->Cell(50,8,'Dengan ini, kami yang bertandatangan di bawah ini :',0,1);
$pdf->Cell(40,8,'Nama instansi',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(100,8,$nama_instansi,0,1);
$pdf->Cell(40,8,'Jabatan',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(100,8,$penandatangan,0,1);
$pdf->Ln(5);

$pdf->Cell(50,8,'Menerangkan bahwa :',0,1);
$pdf->Cell(40,8,'Nama',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(100,8,$nama,0,1);
$pdf->Cell(40,8,'NIM',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(100,8,$nim,0,1);
$pdf->Cell(40,8,'Universitas',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(100,8,$universitas,0,1);
$pdf->Ln(5);

$isi = "Telah menyelesaikan kegiatan Praktek Kerja Lapangan (PKL) di $kota dari tanggal $tanggal_mulai sampai dengan $tanggal_selesai_fmt. Selama bekerja di Dinas Kehutanan Provinsi Sumatera Barat, mahasiswa yang bersangkutan telah bekerja dengan baik.\nDemikian Surat Keterangan PKL ini kami buat untuk dapat digunakan sebagaimana mestinya.";
$pdf->MultiCell(0,8,$isi);

$pdf->Ln(10);
$pdf->Cell(0,8,"$kota, $tanggal_cetak",0,1,'R');
$pdf->Cell(0,8,strtoupper($penandatangan),0,1,'R');
$pdf->Ln(20);

$pdf->Cell(0,8,$nama_penandatangan,0,1,'R');
// Tambahkan garis bawah di atas NIP
$x = $pdf->GetX();
$y = $pdf->GetY();
$w = $pdf->GetStringWidth('NIP: '.$nip);
$pdf->Line(200 - $w, $y, 200, $y);
$pdf->Cell(0,8,'NIP: '.$nip,0,1,'R');

// Tambahkan bagian Nomor, Lampiran, Perihal


$pdf->Output();

// Fungsi untuk konversi tanggal ke format Indonesia
function tanggal_indo($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $tgl = date('d', strtotime($tanggal));
    $bln = $bulan[(int)date('m', strtotime($tanggal))];
    $thn = date('Y', strtotime($tanggal));
    return $tgl . ' ' . $bln . ' ' . $thn;
}
?> 