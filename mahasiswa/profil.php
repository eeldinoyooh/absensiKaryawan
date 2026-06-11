<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("location: ../login_mahasiswa.php");
}
include '../koneksi.php';

$id_mahasiswa = $_SESSION['id_mahasiswa'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa_magang WHERE id_mahasiswa='$id_mahasiswa'");
$data = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Profil Mahasiswa Magang</title>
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
            width: 200px;
            height: 200px;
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
                        <a class="nav-link active" href="profil.php">
                            <i class="fas fa-user"></i> Profil
                        </a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="absen.php">
                            <i class="fas fa-calendar-check"></i> Absensi
                        </a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="keterangan.php">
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
                <h2 class="mb-4">Profil</h2>
                
                <div class="card">
                    <div class="card-body">
                        <form action="update_profil.php" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>ID Mahasiswa</label>
                                        <input type="text" class="form-control" value="<?php echo $data['id_mahasiswa']; ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" class="form-control" value="<?php echo $data['username']; ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Nama Lengkap</label>
                                        <input type="text" class="form-control" name="nama" value="<?php echo $data['nama']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Tempat dan Tanggal Lahir</label>
                                        <input type="text" class="form-control" name="tmp_tgl_lahir" value="<?php echo $data['tmp_tgl_lahir']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Jenis Kelamin</label>
                                        <select class="form-control" name="jenkel" required>
                                            <option value="Laki-laki" <?php echo ($data['jenkel'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                                            <option value="Perempuan" <?php echo ($data['jenkel'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Agama</label>
                                        <select class="form-control" name="agama" required>
                                            <option value="Islam" <?php echo ($data['agama'] == 'Islam') ? 'selected' : ''; ?>>Islam</option>
                                            <option value="Kristen" <?php echo ($data['agama'] == 'Kristen') ? 'selected' : ''; ?>>Kristen</option>
                                            <option value="Katholik" <?php echo ($data['agama'] == 'Katholik') ? 'selected' : ''; ?>>Katholik</option>
                                            <option value="Hindu" <?php echo ($data['agama'] == 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
                                            <option value="Buddha" <?php echo ($data['agama'] == 'Buddha') ? 'selected' : ''; ?>>Buddha</option>
                                            <option value="KongHuCu" <?php echo ($data['agama'] == 'KongHuCu') ? 'selected' : ''; ?>>KongHuCu</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Alamat</label>
                                        <textarea class="form-control" name="alamat" required><?php echo $data['alamat']; ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>No. Telepon</label>
                                        <input type="text" class="form-control" name="no_tel" value="<?php echo $data['no_tel']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Universitas</label>
                                        <input type="text" class="form-control" name="universitas" value="<?php echo $data['universitas']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Jurusan</label>
                                        <input type="text" class="form-control" name="jurusan" value="<?php echo $data['jurusan']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Semester</label>
                                        <input type="text" class="form-control" name="semester" value="<?php echo $data['semester']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Periode Magang</label>
                                        <input type="text" class="form-control" name="periode_magang" value="<?php echo $data['periode_magang']; ?>" required>
                                    </div>
                                    <!-- <div class="form-group">
                                        <label>Foto</label>
                                        <input type="file" class="form-control-file" name="foto">
                                        <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah foto</small>
                                    </div> -->
                                </div>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Update Profil</button>
                            </div>
                        </form>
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