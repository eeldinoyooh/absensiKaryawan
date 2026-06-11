<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'karyawan') {
    header("location: login_karyawan.php");
}

// Set timezone ke WIB (Indonesia Barat)
date_default_timezone_set('Asia/Jakarta');

include '../koneksi.php';

$id_karyawan = $_SESSION['id_karyawan'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_karyawan WHERE id_karyawan='$id_karyawan'");
$data = mysqli_fetch_array($query);

// Simpan nama di session untuk digunakan saat absen
$_SESSION['nama'] = $data['nama'];

// Proses absen masuk
if(isset($_POST['absen_masuk'])) {
    $id_karyawan = $_SESSION['id_karyawan'];
    $tanggal = date('Y-m-d');
    $jam_masuk = date('H:i:s');
    // Cek apakah sudah absen hari ini
    $cek = mysqli_query($koneksi, "SELECT * FROM tb_absen_karyawan WHERE id_karyawan='$id_karyawan' AND tanggal='$tanggal'");
    if(mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Anda sudah melakukan absen masuk hari ini!');</script>";
    } else {
        $query = mysqli_query($koneksi, "INSERT INTO tb_absen_karyawan (id_karyawan, tanggal, jam_masuk) VALUES ('$id_karyawan', '$tanggal', '$jam_masuk')");
        if($query) {
            echo "<script>alert('Absen masuk berhasil!');</script>";
        } else {
            echo "<script>alert('Gagal melakukan absen!');</script>";
        }
    }
}

// Proses absen pulang
if(isset($_POST['absen_pulang'])) {
    $id_karyawan = $_SESSION['id_karyawan'];
    $tanggal = date('Y-m-d');
    $jam_keluar = date('H:i:s');
    $cek = mysqli_query($koneksi, "SELECT * FROM tb_absen_karyawan WHERE id_karyawan='$id_karyawan' AND tanggal='$tanggal'");
    if(mysqli_num_rows($cek) == 0) {
        echo "<script>alert('Anda belum melakukan absen masuk hari ini!');</script>";
    } else {
        $cek_pulang = mysqli_query($koneksi, "SELECT * FROM tb_absen_karyawan WHERE id_karyawan='$id_karyawan' AND tanggal='$tanggal' AND jam_keluar IS NOT NULL");
        if(mysqli_num_rows($cek_pulang) > 0) {
            echo "<script>alert('Anda sudah melakukan absen pulang hari ini!');</script>";
        } else {
            $query = mysqli_query($koneksi, "UPDATE tb_absen_karyawan SET jam_keluar='$jam_keluar' WHERE id_karyawan='$id_karyawan' AND tanggal='$tanggal'");
            if($query) {
                echo "<script>alert('Absen pulang berhasil!');</script>";
            } else {
                echo "<script>alert('Gagal melakukan absen pulang!');</script>";
            }
        }
    }
}

$tanggal = date('Y-m-d');
// Bersihkan data absen hari ini yang foto_masuk-nya kosong (otomatis)
mysqli_query($koneksi, "DELETE FROM tb_absen_karyawan WHERE id_karyawan='$id_karyawan' AND tanggal='$tanggal' AND (foto_masuk IS NULL OR foto_masuk='')");
// Ambil data absen hari ini
$absen_hari_ini = mysqli_query($koneksi, "SELECT * FROM tb_absen_karyawan WHERE id_karyawan='$id_karyawan' AND tanggal='$tanggal'");
$data_absen = mysqli_fetch_array($absen_hari_ini);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard Karyawan</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="../vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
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
                    <?php
                    $foto_path = '../images/' . $data['foto'];
                    if (!empty($data['foto']) && file_exists($foto_path)) {
                        echo '<img src="' . $foto_path . '" alt="Profile" class="profile-img mb-3">';
                    } else {
                        echo '<div class="alert alert-danger">Foto referensi karyawan tidak ditemukan! Upload foto profil yang jelas di menu profil.</div>';
                    }
                    ?>
                    <h5><?php echo $data['nama']; ?></h5>
                    <p class="text-muted">Karyawan</p>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">
                            <i class="fas fa-user"></i> Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="keterang.php">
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
                <h2 class="mb-4">Dashboard</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Informasi Pribadi</h5>
                                <p class="card-text">
                                    <strong>ID Karyawan:</strong> <?php echo $data['id_karyawan']; ?><br>
                                    <strong>Nama:</strong> <?php echo $data['nama']; ?><br>
                                    <strong>Jabatan:</strong> <?php echo $data['jabatan']; ?><br>
                                    <strong>Alamat:</strong> <?php echo $data['alamat']; ?><br>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Kontak</h5>
                                <p class="card-text">
                                    <strong>No. Telepon:</strong> <?php echo $data['no_tel']; ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Absensi Hari Ini</h5>
                                <div class="webcam-container mb-3">
                                    <video id="webcam" width="100%" height="300" autoplay playsinline></video>
                                    <canvas id="canvas" style="display: none;" width="640" height="480"></canvas>
                                    <img id="previewFotoAbsen" src="" style="display:none;max-width:200px;" class="mb-2"/>
                                </div>
                                <div id="loading" style="display: none;">
                                    <p>Memuat model deteksi wajah...</p>
                                </div>
                                <?php
                                if($data_absen && !empty($data_absen['foto_masuk'])) {
                                    echo "<p class='text-success'>Sudah Absen</p>";
                                    echo "<p><strong>Jam Masuk:</strong> " . date('H:i:s', strtotime($data_absen['jam_masuk'])) . "</p>";
                                    if($data_absen['foto_masuk']) {
                                        echo "<img src='../images/absensi/" . $data_absen['foto_masuk'] . "' class='img-fluid mb-2' style='max-width: 200px;'><br>";
                                    }
                                    if($data_absen['jam_keluar']) {
                                        echo "<p><strong>Jam Pulang:</strong> " . date('H:i:s', strtotime($data_absen['jam_keluar'])) . "</p>";
                                        if($data_absen['foto_keluar']) {
                                            echo "<img src='../images/absensi/" . $data_absen['foto_keluar'] . "' class='img-fluid mb-2' style='max-width: 200px;'><br>";
                                        }
                                        echo "<button type='button' class='btn btn-success' disabled>Selesai</button>";
                                    } else {
                                        echo '<form id="formAbsenKeluar" action="absen_pulang_karyawan.php" method="POST" style="display:none;">';
                                        echo '<input type="hidden" id="photoData" name="photoData">';
                                        echo '<input type="hidden" id="latitude_keluar" name="latitude">';
                                        echo '<input type="hidden" id="longitude_keluar" name="longitude">';
                                        echo '</form>';
                                        echo '<button id="btnAbsenKeluar" onclick="capturePhoto(\'keluar\')" class="btn btn-warning" disabled>Absen Pulang dengan Foto</button>';
                                    }
                                } else {
                                    echo "<p class='text-danger'>Belum Absen</p>";
                                    echo '<form id="formAbsenMasuk" action="absen_masuk_karyawan.php" method="POST" style="display:none;">';
                                    echo '<input type="hidden" id="photoData" name="photoData">';
                                    echo '<input type="hidden" id="latitude_masuk" name="latitude">';
                                    echo '<input type="hidden" id="longitude_masuk" name="longitude">';
                                    echo '</form>';
                                    echo '<button id="btnAbsenMasuk" onclick="capturePhoto(\'masuk\')" class="btn btn-primary" disabled>Absen Masuk dengan Foto</button>';
                                }
                                ?>
                                <button id="btnKonfirmasiAbsenMasuk" class="btn btn-success mb-2" style="display:none;">Konfirmasi Absen Masuk</button>
                                <button id="btnKonfirmasiAbsenKeluar" class="btn btn-success mb-2" style="display:none;">Konfirmasi Absen Pulang</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Keterangan Terakhir</h5>
                                <?php
                                $query_keterangan = mysqli_query($koneksi, "SELECT * FROM tb_keterangan WHERE id_karyawan='$id_karyawan' ORDER BY waktu DESC LIMIT 1");
                                if(mysqli_num_rows($query_keterangan) > 0) {
                                    $keterangan = mysqli_fetch_array($query_keterangan);
                                    echo "<p><strong>Tanggal:</strong> " . date('d-m-Y', strtotime($keterangan['waktu'])) . "</p>";
                                    echo "<p><strong>Jenis:</strong> " . $keterangan['keterangan'] . "</p>";
                                    echo "<p><strong>Status:</strong> " . ($keterangan['alasan'] ?? '-') . "</p>";
                                } else {
                                    echo "<p class='text-muted'>Belum ada keterangan</p>";
                                }
                                ?>
                                <a href="keterang.php" class="btn btn-info">Lihat Semua</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Profil</h5>
                                <p><strong>Nama:</strong> <?php echo $data['nama']; ?></p>
                                <p><strong>NIP:</strong> <?php echo $data['id_karyawan']; ?></p>
                                <p><strong>Jabatan:</strong> <?php echo $data['jabatan']; ?></p>
                                <a href="profile.php" class="btn btn-info">Edit Profil</a>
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
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <script>
    // --- Lokasi kantor ---
    const kantorLat = -0.9260890413430117; 
    const kantorLng = 100.35936680277919;
    const maxRadius = 300; // meter
    // $officeLat = -0.9260890413430117; // Lokasi kantor
    // $officeLng =  100.35936680277919;
    // $radius = 300; // meter
    function getDistanceFromLatLonInMeters(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2-lat1) * Math.PI / 180;
        const dLon = (lon2-lon1) * Math.PI / 180;
        const a =
            Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    function checkLocationAndEnableButton() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const userLat = position.coords.latitude;
                const userLng = position.coords.longitude;
                const distance = getDistanceFromLatLonInMeters(userLat, userLng, kantorLat, kantorLng);
                if (distance > maxRadius) {
                    alert('Anda berada di luar radius 500 meter dari kantor. Tidak bisa absen.');
                }
            }, function(error) {
                alert('Gagal mendapatkan lokasi. Aktifkan GPS dan izinkan akses lokasi.');
            });
        } else {
            alert('Browser tidak mendukung geolocation.');
        }
    }

    const fotoReferensiUrl = '../images/<?php echo $data['foto']; ?>';
    console.log('Path foto referensi:', fotoReferensiUrl);
    let webcamStream;
    let modelsLoaded = false;
    let referenceDescriptor = null;
    let absenPhotoData = null;
    let absenMode = null;

    $(document).ready(function() {
        // Jika foto referensi tidak ada, disable tombol absen
        <?php if (empty($data['foto']) || !file_exists('../images/' . $data['foto'])): ?>
            $('#btnAbsenMasuk').prop('disabled', true);
            $('#btnAbsenKeluar').prop('disabled', true);
            alert('Foto referensi karyawan tidak ditemukan! Upload foto profil yang jelas di menu profil.');
        <?php else: ?>
            startWebcam();
            $('#btnAbsenMasuk').prop('disabled', true);
            $('#btnAbsenKeluar').prop('disabled', true);
            initFaceApi();
            checkLocationAndEnableButton(); // Tambahkan validasi lokasi
        <?php endif; ?>
    });

    async function startWebcam() {
        const video = document.getElementById('webcam');
        return navigator.mediaDevices.getUserMedia({ video: true }).then(stream => {
            webcamStream = stream;
            video.srcObject = stream;
            return new Promise(resolve => {
                video.onloadedmetadata = () => {
                    video.play();
                    resolve();
                };
            });
        });
    }

    async function initFaceApi() {
        $('#loading').show();
        try {
            await loadModels();
            referenceDescriptor = await getReferenceDescriptor();
            if (!referenceDescriptor) {
                alert('Wajah pada foto referensi tidak terdeteksi atau foto tidak ditemukan!');
                $('#loading').hide();
                return;
            }
            // Enable tombol absen
            $('#btnAbsenMasuk').prop('disabled', false);
            $('#btnAbsenKeluar').prop('disabled', false);
        } catch (e) {
            alert('Gagal memuat model deteksi wajah atau foto referensi!');
        }
        $('#loading').hide();
    }

    async function loadModels() {
        await faceapi.nets.tinyFaceDetector.loadFromUri('../models');
        await faceapi.nets.faceRecognitionNet.loadFromUri('../models');
        await faceapi.nets.faceLandmark68Net.loadFromUri('../models');
        modelsLoaded = true;
    }

    async function getReferenceDescriptor() {
        try {
            const img = await faceapi.fetchImage(fotoReferensiUrl);
            const detection = await faceapi.detectSingleFace(img, new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks().withFaceDescriptor();
            console.log('Hasil deteksi foto referensi:', detection);
            if (!detection) return null;
            return detection.descriptor;
        } catch (e) {
            console.error('Error getReferenceDescriptor:', e);
            return null;
        }
    }

    async function capturePhoto(mode) {
        if (!modelsLoaded) {
            $('#loading').show();
            await loadModels();
            $('#loading').hide();
        }
        if (!referenceDescriptor) {
            referenceDescriptor = await getReferenceDescriptor();
            if (!referenceDescriptor) return;
        }
        await startWebcam();
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('canvas');
        // Set ukuran canvas sesuai video
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        const captured = await faceapi.detectSingleFace(canvas, new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks().withFaceDescriptor();
        console.log('Reference descriptor:', referenceDescriptor);
        console.log('Captured:', captured);
        if (!captured) {
            alert('Wajah tidak terdeteksi pada kamera!');
            return;
        }
        // Bandingkan descriptor
        const distance = faceapi.euclideanDistance(referenceDescriptor, captured.descriptor);
        if (distance < 0.5) {
            absenPhotoData = canvas.toDataURL('image/jpeg');
            absenMode = mode;
            $('#previewFotoAbsen').attr('src', absenPhotoData).show();
            if (mode === 'masuk') {
                $('#btnKonfirmasiAbsenMasuk').show();
            } else if (mode === 'keluar') {
                $('#btnKonfirmasiAbsenKeluar').show();
            }
        } else {
            alert('Wajah kamu tidak sesuai, silakan coba lagi.');
        }
    }

    function submitAbsenWithLocation(mode, photoData) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                if (mode === 'masuk') {
                    $('#formAbsenMasuk #photoData').val(photoData);
                    $('#formAbsenMasuk #latitude_masuk').val(position.coords.latitude);
                    $('#formAbsenMasuk #longitude_masuk').val(position.coords.longitude);
                    $('#formAbsenMasuk').submit();
                } else if (mode === 'keluar') {
                    $('#formAbsenKeluar #photoData').val(photoData);
                    $('#formAbsenKeluar #latitude_keluar').val(position.coords.latitude);
                    $('#formAbsenKeluar #longitude_keluar').val(position.coords.longitude);
                    $('#formAbsenKeluar').submit();
                }
            }, function(error) {
                alert('Gagal mendapatkan lokasi. Aktifkan GPS dan izinkan akses lokasi.');
            });
        } else {
            alert('Browser tidak mendukung geolocation.');
        }
    }

    $('#btnKonfirmasiAbsenMasuk').click(function() {
        submitAbsenWithLocation('masuk', absenPhotoData);
        $(this).hide();
        $('#previewFotoAbsen').hide();
    });
    $('#btnKonfirmasiAbsenKeluar').click(function() {
        submitAbsenWithLocation('keluar', absenPhotoData);
        $(this).hide();
        $('#previewFotoAbsen').hide();
    });
    </script>
</body>
</html>
