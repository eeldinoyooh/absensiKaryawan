<?php
session_start();
if(isset($_SESSION['username'])) {
    header("location: mahasiswa/index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login Mahasiswa Magang</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color:#093824;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 20px;
            background: rgb(222, 225, 221);
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo img {
            max-width: 150px;
        }
        #kembali{
            color: #093824;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="logo">
                <!-- <img src="images/icon/logo.png" alt="Logo"> -->
                <h3 class="mt-3">Login Mahasiswa Magang</h3>
            </div>
            <form action="actions/proses_login_mahasiswa.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" value="Login" class="btn btn-success btn-block">Login</button>
                <div class="text-center mt-3">
                    <a href="index.php" id="kembali">Kembali ke beranda</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html> 