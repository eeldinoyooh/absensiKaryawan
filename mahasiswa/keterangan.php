<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("location: ../login_mahasiswa.php");
}
include '../koneksi.php';

$id_mahasiswa = $_SESSION['id_mahasiswa'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa_magang WHERE id_mahasiswa='$id_mahasiswa'");
$data = mysqli_fetch_array($query);

// Proses upload file
if(isset($_POST['submit'])) {
    $keterangan = $_POST['keterangan'];
    $tanggal = $_POST['tanggal'];
    $alasan = $_POST['alasan'];
    
    // Upload file
    $target_dir = "../uploads/";
    $file_name = time() . '_' . basename($_FILES["bukti"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
    
    // Cek apakah file adalah gambar
    if(isset($_POST["submit"])) {
        $check = getimagesize($_FILES["bukti"]["tmp_name"]);
        if($check === false) {
            echo "<script>alert('File bukan gambar!');</script>";
            $uploadOk = 0;
        }
    }
    
    // Cek ukuran file (maksimal 5MB)
    if ($_FILES["bukti"]["size"] > 5000000) {
        echo "<script>alert('Ukuran file terlalu besar! Maksimal 5MB');</script>";
        $uploadOk = 0;
    }
    
    // Izinkan format file tertentu
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "pdf") {
        echo "<script>alert('Hanya file JPG, JPEG, PNG & PDF yang diizinkan!');</script>";
        $uploadOk = 0;
    }
    
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["bukti"]["tmp_name"], $target_file)) {
            $query = mysqli_query($koneksi, "INSERT INTO tb_keterangan_mhs (id_mahasiswa, nama, keterangan, tanggal, alasan, bukti) 
                                           VALUES ('$id_mahasiswa', '".$data['nama']."', '$keterangan', '$tanggal', '$alasan', '$file_name')");
            if($query) {
                echo "<script>alert('Keterangan berhasil disimpan!'); window.location='keterangan.php';</script>";
            } else {
                echo "<script>alert('Gagal menyimpan keterangan!');</script>";
            }
        } else {
            echo "<script>alert('Gagal upload file!');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Input Keterangan - Mahasiswa Magang</title>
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
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="absen.php">
                            <i class="fas fa-calendar-check"></i> Absensi
                        </a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link active" href="keterangan.php">
                            <i class="fas fa-file-alt"></i> Keterangan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Content -->
            <div class="col-md-9 col-lg-10 content">
                <h2 class="mb-4">Input Keterangan</h2>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Form Keterangan</h5>
                                <form action="" method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Jenis Keterangan</label>
                                        <select name="keterangan" class="form-control" required>
                                            <option value="">Pilih Keterangan</option>
                                            <option value="Izin">Izin</option>
                                            <option value="Sakit">Sakit</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Tanggal</label>
                                        <input type="date" name="tanggal" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Alasan</label>
                                        <textarea name="alasan" class="form-control" rows="3" required></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>Upload Bukti (JPG/PNG/PDF, max 5MB)</label>
                                        <input type="file" name="bukti" class="form-control-file" required>
                                    </div>
                                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Riwayat Keterangan</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Keterangan</th>
                                                <th>Alasan</th>
                                                <th>Status</th>
                                                <th>Bukti</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query_riwayat = mysqli_query($koneksi, "SELECT * FROM tb_keterangan_mhs WHERE id_mahasiswa='$id_mahasiswa' ORDER BY tanggal DESC");
                                            while($row = mysqli_fetch_array($query_riwayat)) {
                                                echo "<tr>";
                                                echo "<td>".date('d-m-Y', strtotime($row['tanggal']))."</td>";
                                                echo "<td>".$row['keterangan']."</td>";
                                                echo "<td>".$row['alasan']."</td>";
                                                echo "<td>".$row['status']."</td>";
                                                echo "<td><a href='../uploads/".$row['bukti']."' target='_blank' class='btn btn-sm btn-info'>Lihat</a></td>";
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