<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("location: ../login.php");
}
include '../koneksi.php';
$mahasiswa = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa_magang ORDER BY nama");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <!-- Title Page-->
    <title>Cetak Surat Keterangan Selesai Magang</title>

    <!-- Fontfaces CSS-->
    <link href="../css/font-face.css" rel="stylesheet" media="all">
    <link href="../vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="../vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="../vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="../vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="../vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="../vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="../vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="../vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="../vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="../vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="../vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="../css/theme.css" rel="stylesheet" media="all">
</head>
<body class="animsition">
    <div class="page-wrapper">
        <!-- HEADER MOBILE-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a class="logo" href="index.php">
                            <h2>Admin</h2>
                        </a>
                        <button class="hamburger hamburger--slider" type="button">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <nav class="navbar-mobile">
                <div class="container-fluid">
                    <ul class="navbar-mobile__list list-unstyled">
                        <li class="active has-sub"><a class="js-arrow" href="index.php"><i class="fas fa-tachometer-alt"></i>Beranda</a></li>
                        <li><a href="datauser.php"><i class="fas fa-table"></i>Data User Admin</a></li>
                        <li><a href="datakaryawan.php"><i class="fas fa-chart-bar"></i>Data Karyawan</a></li>
                        <li><a href="datajabatan.php"><i class="far fa-check-square"></i>Data Jabatan</a></li>
                        <li><a href="data_absen.php"><i class="fas fa-calendar-alt"></i>Data Absen Karyawan</a></li>
                        <li><a href="data_keterangan.php"><i class="fas fa-table"></i>Data Keterangan Karyawan</a></li>
                        <li><a href="datamahasiswa.php"><i class="fas fa-window-restore"></i>Data Mahasiswa Magang</a></li>
                        <li><a href="data_absen_mhs.php"><i class="fas fa-calendar-check"></i>Data Absen Mahasiswa</a></li>
                        <li><a href="keterangan_mhs.php"><i class="fas fa-file-alt"></i>Data Keterangan Mahasiswa</a></li>
                        <li>
                            <a href="keterangan_selesai_magang.php">
                                <i class="fas fa-file-alt"></i>Data Keterangan Selesai Magang</a>
                        </li>  
                        <li><a href="../logout.php">Logout</a></li>
                    </ul>
                </div>
            </nav>
        </header>
        <!-- END HEADER MOBILE-->

        <!-- MENU SIDEBAR-->
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <a href="index.php">
                    <h2>Admin</h2>
                </a>
            </div>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">
                        <li ><a class="js-arrow" href="index.php"><i class="fas fa-tachometer-alt"></i>Beranda</a></li>
                        <li><a href="datauser.php"><i class="fas fa-table"></i>Data User Admin</a></li>
                        <li><a href="datakaryawan.php"><i class="fas fa-chart-bar"></i>Data Karyawan</a></li>
                        <li><a href="datajabatan.php"><i class="far fa-check-square"></i>Data Jabatan</a></li>
                        <li><a href="data_absen.php"><i class="fas fa-calendar-alt"></i>Data Absen Karyawan</a></li>
                        <li><a href="data_keterangan.php"><i class="fas fa-table"></i>Data Keterangan Karyawan</a></li>
                        <li><a href="datamahasiswa.php"><i class="fas fa-window-restore"></i>Data Mahasiswa Magang</a></li>
                        <li><a href="data_absen_mhs.php"><i class="fas fa-calendar-check"></i>Data Absen Mahasiswa</a></li>
                        <li class="active has-sub"><a href="keterangan_mhs.php"><i class="fas fa-file-alt"></i>Data Keterangan Mahasiswa</a></li>
                        <li>
                        
                        <li><a href="../logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </aside>
        <!-- END MENU SIDEBAR-->

        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                            <h1 class="mb-4">Cetak Surat Keterangan Selesai Magang</h1>
                        </div>
                    </div>
                </div>
            </header>
            <!-- HEADER DESKTOP-->

            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="row justify-content-center">
                            <div class="col-md-8 col-lg-7">
                                <div class="card">
                                    <div class="card-body">
                                        <form action="cetak_surat_magang.php" method="GET" target="_blank">
                                            <div class="form-group">
                                                <label>Nama Mahasiswa</label>
                                                <select name="id_mahasiswa" class="form-control" required>
                                                    <option value="">Pilih Mahasiswa</option>
                                                    <?php while($row = mysqli_fetch_array($mahasiswa)): ?>
                                                        <option value="<?php echo $row['id_mahasiswa']; ?>">
                                                            <?php echo $row['nama'].' ('.$row['id_mahasiswa'].')'; ?>
                                                        </option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Tanggal Mulai Magang</label>
                                                <input type="date" name="tgl_mulai" class="form-control" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Tanggal Selesai Magang</label>
                                                <input type="date" name="tgl_selesai" class="form-control" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label>Kota</label>
                                                <input type="text" name="kota" class="form-control" value="Padang" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Nama Instansi</label>
                                                <input type="text" name="nama_instansi" class="form-control" value="Dinas Kehutanan Provinsi Sumatera Barat" placeholder="Masukan Nama Instansi" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Nama Penandatagan</label>
                                                <input type="text" name="nama_penandatangan" class="form-control" value="" placeholder="Masukan Nama Yang Menanadatangani" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Jabatan</label>
                                                <input type="text" name="penandatangan" class="form-control" value="" placeholder="Masukan Jabatan Yang Menanadatangani" required>
                                            </div>
                                            <div class="form-group">
                                                <label>NIP</label>
                                                <input type="text" name="NIP" class="form-control" value="" placeholder="Masukan NIP " required>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Cetak Surat</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END MAIN CONTENT-->
        </div>
    </div>
    <script src="../vendor/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap JS-->
    <script src="../vendor/bootstrap-4.1/popper.min.js"></script>
    <script src="../vendor/bootstrap-4.1/bootstrap.min.js"></script>
    <!-- Vendor JS       -->
    <script src="../vendor/slick/slick.min.js"></script>
    <script src="../vendor/wow/wow.min.js"></script>
    <script src="../vendor/animsition/animsition.min.js"></script>
    <script src="../vendor/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
    <script src="../vendor/counter-up/jquery.waypoints.min.js"></script>
    <script src="../vendor/counter-up/jquery.counterup.min.js"></script>
    <script src="../vendor/circle-progress/circle-progress.min.js"></script>
    <script src="../vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="../vendor/select2/select2.min.js"></script>

    <!-- Main JS-->
    <script src="../js/main.js"></script>
</body>
</html> 