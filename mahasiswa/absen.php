<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("location: ../login_mahasiswa.php");
}
include '../koneksi.php';

$id_mahasiswa = $_SESSION['id_mahasiswa'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa_magang WHERE id_mahasiswa='$id_mahasiswa'");
$data = mysqli_fetch_array($query);

// Cek absensi hari ini
$today = date('d-m-Y');
$query_absen = mysqli_query($koneksi, "SELECT * FROM tb_absen WHERE id_karyawan='$id_mahasiswa' AND waktu LIKE '%$today%' ORDER BY id DESC");
$absen = mysqli_fetch_array($query_absen);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Absensi Mahasiswa Magang</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="../vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            color: #007bff;
        }
        .content {
            padding: 20px;
        }
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3">
                <div class="text-center mb-4">
                    <img src="../images/<?php echo $data['foto']; ?>" alt="Profile" class="profile-img mb-3">
                    <h5><?php echo $data['nama']; ?></h5>
                    <p class="text-muted">Mahasiswa Magang</p>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profil.php">
                            <i class="fas fa-user"></i> Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="absen.php">
                            <i class="fas fa-calendar-check"></i> Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="keterangan.php">
                            <i class="fas fa-file-alt"></i> Keterangan
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Content -->
            <div class="col-md-9 col-lg-10 content">
                <h2 class="mb-4">Absensi</h2>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Absensi Hari Ini</h5>
                                <?php if($absen) { ?>
                                    <div class="alert alert-success">
                                        <p><strong>Status:</strong> Sudah Absen</p>
                                        <p><strong>Waktu:</strong> <?php echo $absen['waktu']; ?></p>
                                        <?php
                                        // Cek apakah sudah absen keluar
                                        $query_keluar = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_absen WHERE id_karyawan='$id_mahasiswa' AND waktu LIKE '%$today%'");
                                        $data_keluar = mysqli_fetch_array($query_keluar);
                                        
                                        if($data_keluar['total'] < 2) { ?>
                                            <form action="absen_keluar.php" method="POST">
                                                <button type="submit" class="btn btn-warning">Absen Keluar</button>
                                            </form>
                                        <?php } else { ?>
                                            <button type="button" class="btn btn-success" disabled>Selesai</button>
                                        <?php } ?>
                                    </div>
                                <?php } else { ?>
                                    <div class="alert alert-danger">
                                        <p><strong>Status:</strong> Belum Absen</p>
                                        <form action="absen_masuk.php" method="POST">
                                            <button type="submit" class="btn btn-primary">Absen Masuk</button>
                                        </form>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Riwayat Absensi</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Waktu</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query_riwayat = mysqli_query($koneksi, "SELECT * FROM tb_absen WHERE id_karyawan='$id_mahasiswa' ORDER BY waktu DESC LIMIT 10");
                                            while($row = mysqli_fetch_array($query_riwayat)) {
                                                echo "<tr>";
                                                echo "<td>".date('d-m-Y', strtotime($row['waktu']))."</td>";
                                                echo "<td>".$row['waktu']."</td>";
                                                echo "<td>Hadir</td>";
                                                echo "</tr>";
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
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html> 