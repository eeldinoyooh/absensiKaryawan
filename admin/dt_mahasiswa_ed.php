<?php
include '../koneksi.php';

$id = $_GET['id'];
$sql = "SELECT * FROM tb_mahasiswa_magang WHERE id_mahasiswa='$id'";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <title>Edit Data Mahasiswa Magang</title>
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Data Mahasiswa Magang</h2>
        <form action="../actions/dt_mahasiswa_up.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id_mahasiswa" value="<?php echo $data['id_mahasiswa']; ?>">
            <input type="hidden" name="foto_lama" value="<?php echo $data['foto']; ?>">
            
            <div class="form-group">
                <label>Username</label>
                <input type="text" class="form-control" name="username" value="<?php echo $data['username']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="text" class="form-control" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
            </div>
            
            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control" name="nama" value="<?php echo $data['nama']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Tempat dan Tanggal Lahir</label>
                <input type="text" class="form-control" name="tmp_tgl_lahir" value="<?php echo $data['tmp_tgl_lahir']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select class="form-control" name="jenkel" required>
                    <option value="<?php echo $data['jenkel']; ?>"><?php echo $data['jenkel']; ?></option>
                    <option>Laki-laki</option>
                    <option>Perempuan</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Agama</label>
                <select class="form-control" name="agama" required>
                    <option value="<?php echo $data['agama']; ?>"><?php echo $data['agama']; ?></option>
                    <option>Islam</option>
                    <option>Kristen</option>
                    <option>Katholik</option>
                    <option>Hindu</option>
                    <option>Buddha</option>
                    <option>KongHuCu</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Alamat</label>
                <textarea class="form-control" name="alamat" required><?php echo $data['alamat']; ?></textarea>
            </div>
            
            <div class="form-group">
                <label>No Telepon</label>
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
                <input type="number" class="form-control" name="semester" value="<?php echo $data['semester']; ?>" min="1" max="14" required>
            </div>
            
            <div class="form-group">
                <label>Periode Magang</label>
                <input type="text" class="form-control" name="periode_magang" value="<?php echo $data['periode_magang']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Foto</label><br>
                <img src="../images/<?php echo $data['foto']; ?>" width="100">
                <input type="file" class="form-control mt-2" name="foto">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah foto</small>
            </div>
            
            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="datamahasiswa.php" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html> 