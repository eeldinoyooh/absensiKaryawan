<?php
error_reporting(0); 
require_once("../koneksi.php");
session_start();
 ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">

    <title>Data Mahasiswa Magang</title>

    <link rel="stylesheet" type="text/css" href="../css/bootstrap.css" media="all">
    <link href="../css/font-face.css" rel="stylesheet" media="all">
    <link href="../vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="../vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="../vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <link href="../vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">
    <link href="../vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="../vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="../vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="../vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="../vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="../vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="../css/theme.css" rel="stylesheet" media="all">
</head>

<body class="animsition">
    <?php 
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
                            <img src="../__IMAGES_ICON__logo.png" alt="CoolAdmin" />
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
                        </li>
                        <li>
                            <a href="datakaryawan.php">
                                <i class="fas fa-chart-bar"></i>Data Karyawan</a>
                        </li>
                        <li>
                            <a href="datamahasiswa.php">
                                <i class="fas fa-user-graduate"></i>Data Mahasiswa Magang</a>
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
                            <a class="js-arrow" href="index.php">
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
                        <li>
                            <a href="data_absen.php">
                                <i class="fas fa-calendar-alt"></i>Data Absen Karyawan</a>
                        </li>
                        <li>
                            <a href="data_keterangan.php">
                                <i class="fas fa-table"></i>Data Keterangan Karyawan</a>
                        </li>
                        <li class="active has-sub">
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
                                <input autocomplete="off" class="au-input au-input--xl" type="text" name="cari" placeholder="Cari ID atau Nama Mahasiswa" />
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
                        <div class="row">
                           <div class="table-responsive table--no-card m-b-30">
                            <form action="../actions/dt_mahasiswa_sv.php" enctype="multipart/form-data" method="post">
                                <div class="form-group">
                                <table class="table table-borderless table-striped table-earning" >
                                        
                                        <tbody>
                                            <tr>
                                                <td>ID Mahasiswa</td>
                                                <td>
                                                <input type="text" class="form-control" maxlength="16" required="" name="id_mahasiswa" autocomplete="off">    
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Username</td>
                                                <td>
                                                <input type="text" class="form-control" required="" name="username" autocomplete="off">    
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Password</td>
                                                <td>
                                                <input type="text" class="form-control" required="" name="password" autocomplete="off">    
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Nama</td>
                                                <td><input type="text" class="form-control" required="" name="nama" autocomplete="off"></td>
                                            </tr>
                                            <tr>
                                                <td>Tempat dan Tanggal Lahir</td>
                                                <td><input type="text" class="form-control" required="" name="tmp_tgl_lahir" autocomplete="off"></td>
                                            </tr>
                                            <tr>
                                                <td>Jenis Kelamin</td>
                                                <td>
                                                <select class="form-control" required="" name="jenkel">
                                                    <option>--</option>
                                                    <option>Laki-laki</option>
                                                    <option>Perempuan</option>
                                                </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Agama</td>
                                                <td>
                                                    <div class="form-group">
                                                    <select class="form-control" required="" name="agama">
                                                        <option>--</option>
                                                        <option>Islam</option>
                                                        <option>Kristen</option>
                                                        <option>Katholik</option>
                                                        <option>Hindu</option>
                                                        <option>Buddha</option>
                                                        <option>KongHuCu</option>
                                                    </select>    
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Alamat</td> 
                                                <td><textarea class="form-control" required="" name="alamat" autocomplete="off"></textarea></td>
                                            </tr>
                                            <tr>
                                                <td>No Telepon</td>
                                                <td><input type="text" autocomplete="off" maxlength="18" required="" class="form-control" name="no_tel"></td>
                                            </tr>
                                            <tr>
                                                <td>Universitas</td>
                                                <td><input type="text" class="form-control" required="" name="universitas" autocomplete="off"></td>
                                            </tr>
                                            <tr>
                                                <td>Jurusan</td>
                                                <td><input type="text" class="form-control" required="" name="jurusan" autocomplete="off"></td>
                                            </tr>
                                            <tr>
                                                <td>Semester</td>
                                                <td><input type="text" class="form-control" required="" name="semester" autocomplete="off"></td>
                                            </tr>
                                            <tr>
                                                <td>Periode Magang</td>
                                                <td><input type="text" class="form-control" required="" name="periode_magang" autocomplete="off"></td>
                                            </tr>
                                            <tr>
                                                <td>Foto</td>
                                                <td><input type="file" name="foto" required=""></td>
                                            </tr>

                                            <tr>
                                                <td><button type="submit" name="simpan" class="btn btn-primary">Simpan</button></td>
                                                <td><input type="reset" name="" value="Batal" class="btn btn-danger"></td>
                                            </tr>
                                            
                                      </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>    
                        </div>

                        <div class="row">
                            <div class="table-responsive table--no-card m-b-30">
                                <table class="table table-borderless table-striped table-earning">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>ID Mahasiswa</th>
                                            <th>Nama</th>
                                            <th>Tempat & Tanggal Lahir</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Agama</th>
                                            <th>Alamat</th>
                                            <th>No Telepon</th>
                                            <th>Universitas</th>
                                            <th>Jurusan</th>
                                            <th>Semester</th>
                                            <th>Periode Magang</th>
                                            <th>Foto</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        include '../koneksi.php';
                                        $sql = "SELECT * FROM tb_mahasiswa_magang";
                                        $query = mysqli_query($koneksi, $sql);

                                        $no = 1;
                                        while ($row = mysqli_fetch_array($query)) {
                                        ?>
                                        <tr>
                                            <td><?php echo $no ?></td>
                                            <td><?php echo $row['id_mahasiswa']; ?></td>
                                            <td><?php echo $row['nama']; ?></td>
                                            <td><?php echo $row['tmp_tgl_lahir']; ?></td>
                                            <td><?php echo $row['jenkel']; ?></td>
                                            <td><?php echo $row['agama']; ?></td>
                                            <td><?php echo $row['alamat']; ?></td>
                                            <td><?php echo $row['no_tel']; ?></td>
                                            <td><?php echo $row['universitas']; ?></td>
                                            <td><?php echo $row['jurusan']; ?></td>
                                            <td><?php echo $row['semester']; ?></td>
                                            <td><?php echo $row['periode_magang']; ?></td>
                                            <td>
                                                <?php 
                                                if ($row['foto']!='') {
                                                    echo "<img src=\"../images/$row[foto]\" width='50' height='50' />";
                                                }else{
                                                    echo "Tidak ada foto";
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="dt_mahasiswa_ed.php?id=<?php echo $row['id_mahasiswa']; ?>">
                                                    <button class="btn btn-primary">Ubah</button>
                                                </a>
                                                <a href="../actions/dt_mahasiswa_del.php?id=<?php echo $row['id_mahasiswa']; ?>">
                                                    <button class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</button>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php 
                                        $no++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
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