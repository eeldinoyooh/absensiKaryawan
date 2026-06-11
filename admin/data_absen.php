<?php 
require_once("../koneksi.php");
error_reporting(0);
 ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Idiot-->
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- Idiot-->
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <!-- Title Page-->
    <title>Data Absen</title>

    <!-- Fontfaces CSS-->
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.css" media="all">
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
    <!-- Script -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- end script-->
    <style>
        .filter-row {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px 10px 5px 10px;
            margin-bottom: 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .filter-row .form-group {
            margin-right: 15px;
            margin-bottom: 10px;
        }
        .table-earning th, .table-earning td {
            vertical-align: middle !important;
            text-align: center;
        }
        .table-earning th {
            background: #f1f1f1;
            font-weight: bold;
        }
        .foto-absen {
            max-width: 80px;
            border-radius: 5px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body class="animsition">
      <?php 
    session_start();
    if (!isset($_SESSION['username'])) {
        header("location: ../login.php");
    }else {
        $username = $_SESSION['username'];  
    }

 ?>
    <div class="page-wrapper">
        <!-- HEADER MOBILE-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a class="logo" href="index.html">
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
                        <li class="has-sub">
                            <a class="js-arrow" href="index.php">
                                <i class="fas fa-tachometer-alt"></i>Beranda</a>
                            <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                
                            </ul>
                        </li>
                        <li>
                            <a href="datakaryawan.php">
                                <i class="fas fa-chart-bar"></i>Data Karyawan</a>
                        </li>
                        <li>
                            <a href="datamahasiswa.php">
                            <i class="fas fa-window-restore"></i>Data Mahasiswa Magang</a>
                        </li>
                        <li>
                            <a href="datauser.php">
                                <i class="fas fa-table"></i>Data user</a>
                        </li>
                        <li>
                            <a href="datajabatan.php">
                                <i class="far fa-check-square"></i>Data Jabatan</a>
                        </li>
                        <li>
                            <a href="data_absen.php">
                                <i class="fas fa-calendar-alt"></i>Data Absen</a>
                        </li>
                        
                        <li>
                            <a href="data_keterangan.php">
                                <i class="fas fa-table"></i>Data Keterangan</a>
                        </li>
                        <li>
                            <a href="keterangan_mhs.php">
                                <i class="fas fa-file-alt"></i>Keterangan Mahasiswa</a>
                        </li>
                        <li>
                            <a href="data_absen_mhs.php">
                                <i class="fas fa-calendar-check"></i>Data Absen Mahasiswa</a>
                        </li>
                        <li>
                            <a href="keterangan_selesai_magang.php">
                                <i class="fas fa-file-alt"></i>Data Keterangan Selesai Magang</a>
                        </li>
                        <li>
                            <a href="../logout.php">Logout</a>
                        </li>
                       
                    </ul>
                </div>
            </nav>
        </header>
        <!-- END HEADER MOBILE-->

        <!-- MENU SIDEBAR-->
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <a href="#">
                    <h1>admin</h1>
                </a>
            </div>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">
                    <li >
                            <a class="js-arrow" href="#">
                                <i class="fas fa-tachometer-alt"></i>Beranda</a>
                          
                        </li>
                        <li>
                            <a href="datauser.php">
                                <i class="fas fa-table"></i>Data User Admin</a>
                        </li>
                        <li>
                            <a href="datakaryawan.php">
                                <i class="fas fa-chart-bar"></i>Data Karyawan</a>
                        </li>
                        <li>
                            <a href="datajabatan.php">
                                <i class="far fa-check-square"></i>Data Jabatan</a>
                        </li>
                        <li class="active has-sub">
                            <a href="data_absen.php">
                                <i class="fas fa-calendar-alt"></i>Data Absen Karyawan</a>
                        </li>
                        <li>
                            <a href="data_keterangan.php">
                                <i class="fas fa-table"></i>Data Keterangan Karyawan</a>
                        </li>
                        <li>
                            <a href="datamahasiswa.php">
                                <i class="fas fa-window-restore"></i>Data Mahasiswa Magang</a>
                        </li>
                        
                        <li>
                            <a href="data_absen_mhs.php">
                                <i class="fas fa-calendar-check"></i>Data Absen Mahasiswa</a>
                        </li>
                        <li>
                            <a href="keterangan_mhs.php">
                                <i class="fas fa-file-alt"></i>Data Keterangan Mahasiswa</a>
                        </li>
                        <li>
                            <a href="keterangan_selesai_magang.php">
                                <i class="fas fa-file-alt"></i>Data Keterangan Selesai Magang</a>
                        </li>
                        <li>
                            <a href="../logout.php">Logout</a>
                        </li>
                        <!-- <li>
                            <a href="../logout.php">Logout</a>
                        </li> -->
                        <!--<li>
                            <a href="map.html">
                                <i class="fas fa-map-marker-alt"></i>Maps</a>
                        </li>
                        <li class="has-sub">
                            <a class="js-arrow" href="#">
                                <i class="fas fa-copy"></i>Pages</a>
                            <ul class="list-unstyled navbar__sub-list js-sub-list">
                                <li>
                                    <a href="login.html">Login</a>
                                </li>
                                <li>
                                    <a href="register.html">Register</a>
                                </li>
                                <li>
                                    <a href="forget-pass.html">Forget Password</a>
                                </li>
                            </ul>
                        </li>
                        <li class="has-sub">
                            <a class="js-arrow" href="#">
                                <i class="fas fa-desktop"></i>UI Elements</a>
                            <ul class="list-unstyled navbar__sub-list js-sub-list">
                                <li>
                                    <a href="button.html">Button</a>
                                </li>
                                <li>
                                    <a href="badge.html">Badges</a>
                                </li>
                                <li>
                                    <a href="tab.html">Tabs</a>
                                </li>
                                <li>
                                    <a href="card.html">Cards</a>
                                </li>
                                <li>
                                    <a href="alert.html">Alerts</a>
                                </li>
                                <li>
                                    <a href="progress-bar.html">Progress Bars</a>
                                </li>
                                <li>
                                    <a href="modal.html">Modals</a>
                                </li>
                                <li>
                                    <a href="switch.html">Switchs</a>
                                </li>
                                <li>
                                    <a href="grid.html">Grids</a>
                                </li>
                                <li>
                                    <a href="fontawesome.html">Fontawesome Icon</a>
                                </li>
                                <li>
                                    <a href="typo.html">Typography</a>
                                </li>
                            </ul>
                        </li>-->
                        <!-- <li>
                            <a href="../logout.php">Logout</a>
                        </li> -->
                    </ul>
                </nav>
            </div>
        </aside>
        <!-- END MENU SIDEBAR-->

        <!-- PAGE CONTAINER-->
        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                            <form class="form-header" action="prospenab.php" method="POST">
                                <input autocomplete="off" class="au-input au-input--xl" type="text" name="cari" placeholder="Cari ID atau Nama Karyawan" />
                                <button class="au-btn--submit" type="submit">
                                    <i class="zmdi zmdi-search"></i>
                                </button>
                            </form>
                           
                        </div>
                    </div>
                </div>
            </header>
            <!-- END HEADER DESKTOP-->

            <!-- MAIN CONTENT-->

            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                                <div class="mb-3">
                            <a href="cetak_absen.php?<?php echo $query_string; ?>" target="_blank" class="btn btn-primary">
                                        <i class="fa fa-print"></i> Cetak PDF
                                    </a>
                                </div>
                        <div class="row filter-row">
                            <form method="GET" class="form-inline w-100">
                                <div class="form-row w-100">
                                    <div class="form-group col-md-2">
                                        <label for="tgl_mulai">Tanggal Mulai</label>
                                        <input type="date" id="tgl_mulai" name="tgl_mulai" class="form-control" value="<?php echo isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '' ?>">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="tgl_akhir">Tanggal Akhir</label>
                                        <input type="date" id="tgl_akhir" name="tgl_akhir" class="form-control" value="<?php echo isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '' ?>">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="nama">Nama</label>
                                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama Karyawan" value="<?php echo isset($_GET['nama']) ? $_GET['nama'] : '' ?>">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="id_karyawan">ID Karyawan</label>
                                        <input type="text" id="id_karyawan" name="id_karyawan" class="form-control" placeholder="ID Karyawan" value="<?php echo isset($_GET['id_karyawan']) ? $_GET['id_karyawan'] : '' ?>">
                                    </div>
                                    <div class="form-group col-md-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary mr-2">Filter</button>
                                        <a href="data_absen.php" class="btn btn-secondary">Reset</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php
                        // Build query string dari filter
                        $query_string = http_build_query([
                            'tgl_mulai' => isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '',
                            'tgl_akhir' => isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '',
                            'nama' => isset($_GET['nama']) ? $_GET['nama'] : '',
                            'id_karyawan' => isset($_GET['id_karyawan']) ? $_GET['id_karyawan'] : ''
                        ]);
                        ?>
                        
                        <div class="table-responsive table--no-card m-b-30">
                            <table class="table table-borderless table-striped table-earning">
                                        <thead>
                                            <tr>
                                        <th>No</th>
                                        <th>NIP</th>
                                        <th>Nama</th>
                                        <th>Tanggal</th>
                                        <th>Jam Masuk</th>
                                        <th>Foto Masuk</th>
                                        <th>Jam Pulang</th>
                                        <th>Foto Keluar</th>
                                        <th>Keterangan</th>
                                        <th>Status</th>
                                            </tr>
                                        </thead>
                                <?php
                                $no = 1;
                                $where = [];
                                if (!empty($_GET['tgl_mulai']) && !empty($_GET['tgl_akhir'])) {
                                    $tgl_mulai = $_GET['tgl_mulai'];
                                    $tgl_akhir = $_GET['tgl_akhir'];
                                    $where[] = "a.tanggal BETWEEN '".mysqli_real_escape_string($koneksi, $tgl_mulai)."' AND '".mysqli_real_escape_string($koneksi, $tgl_akhir)."'";
                                }
                                if (!empty($_GET['nama'])) {
                                    $nama = $_GET['nama'];
                                    $where[] = "k.nama LIKE '%".mysqli_real_escape_string($koneksi, $nama)."%'";
                                }
                                if (!empty($_GET['id_karyawan'])) {
                                    $id_karyawan = $_GET['id_karyawan'];
                                    $where[] = "a.id_karyawan LIKE '%".mysqli_real_escape_string($koneksi, $id_karyawan)."%'";
                                }
                                $filter = '';
                                if (count($where) > 0) {
                                    $filter = 'WHERE ' . implode(' AND ', $where);
                                }
                                $sql = "SELECT * FROM tb_absen_karyawan a JOIN tb_karyawan k ON a.id_karyawan = k.id_karyawan $filter ORDER BY a.tanggal DESC";
                                $query = mysqli_query($koneksi, $sql);
                                while ($row = mysqli_fetch_array($query)) {
                                    echo "<tr>";
                                    echo "<td>".$no++."</td>";
                                    echo "<td>".$row['id_karyawan']."</td>";
                                    echo "<td>".$row['nama']."</td>";
                                    echo "<td>".date('d-m-Y', strtotime($row['tanggal']))."</td>";
                                    echo "<td>".$row['jam_masuk']."</td>";
                                    echo "<td>";
                                    if($row['foto_masuk']) {
                                        echo "<img src='../../images/absensi/".$row['foto_masuk']."' class='foto-absen' onclick='showModal(this.src)'>";
                                    } else {
                                        echo "-";
                                    }
                                    echo "</td>";
                                    echo "<td>".($row['jam_keluar'] ? $row['jam_keluar'] : '-')."</td>";
                                    echo "<td>";
                                    if($row['foto_keluar']) {
                                        echo "<img src='../../images/absensi/".$row['foto_keluar']."' class='foto-absen' onclick='showModal(this.src)'>";
                                    } else {
                                        echo "-";
                                    }
                                    echo "</td>";
                                    echo "<td>".($row['jam_keluar'] ? 'Sudah Pulang' : 'Belum Pulang')."</td>";
                                    echo "<td><span class='badge badge-success'>Hadir</span></td>";
                                    echo "</tr>";
                                }
                                ?>
                                    </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Jquery JS-->
    <script src="../vendor/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap JS-->
    <script src="../vendor/bootstrap-4.1/popper.min.js"></script>
    <script src="../vendor/bootstrap-4.1/bootstrap.min.js"></script>
    <!-- Vendor JS       -->
    <script src="../vendor/slick/slick.min.js">
    </script>
    <script src="../vendor/wow/wow.min.js"></script>
    <script src="../vendor/animsition/animsition.min.js"></script>
    <script src="../vendor/bootstrap-progressbar/bootstrap-progressbar.min.js">
    </script>
    <script src="../vendor/counter-up/jquery.waypoints.min.js"></script>
    <script src="../vendor/counter-up/jquery.counterup.min.js">
    </script>
    <script src="../vendor/circle-progress/circle-progress.min.js"></script>
    <script src="../vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="../vendor/select2/select2.min.js">
    </script>

    <!-- Main JS-->
    <script src="../js/main.js"></script>

    <!-- Modal untuk menampilkan foto -->
    <div id="fotoModal" class="modal-foto">
        <span class="close-foto" onclick="closeModal()">&times;</span>
        <img class="modal-content-foto" id="modalImg">
    </div>

    <script>
        // Fungsi untuk menampilkan modal dengan foto yang diperbesar
        function showModal(src) {
            const modal = document.getElementById('fotoModal');
            const modalImg = document.getElementById('modalImg');
            modal.style.display = "block";
            modalImg.src = src;
        }

        // Fungsi untuk menutup modal
        function closeModal() {
            document.getElementById('fotoModal').style.display = "none";
        }

        // Menutup modal jika user mengklik di luar foto
        window.onclick = function(event) {
            const modal = document.getElementById('fotoModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>

</html>
<!-- end document-->
