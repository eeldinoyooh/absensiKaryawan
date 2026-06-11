
 <!DOCTYPE html>
<html>
<head>
<title>Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Custom Theme files -->
<!-- <link href="css/style.css" rel="stylesheet" type="text/css" media="all" /> -->
<!-- //Custom Theme files -->
<!-- web font -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link href="//fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,700,700i" rel="stylesheet">

<style>
        body {
            background-color: #093824;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 20px;
            background: white;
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
<!-- //web font -->
</head>
<body>
<div class="container">
        <div class="login-container">
            <div class="logo">
                <!-- <img src="images/icon/logo.png" alt="Logo"> -->
                <h3 class="mt-3">Login Admin</h3>
            </div>
            <form action="actions/proses_login.php" method="POST">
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
  <!-- main -->
  <!-- <div class="main-w3layouts wrapper">
    <h1>Login Admin</h1>
    <div class="main-agileinfo">
      <div class="agileits-top">
        <form action="actions/proses_login.php" method="post">
          <input class="text" type="text" name="username" placeholder="Username" required=""><br>
        
          <input class="text" type="password" name="password" placeholder="Password" required="">
          <div class="wthree-text">
            <label class="anim">
            </label>
            <div class="clear"> </div>
          </div>
          <input type="submit" value="Login">
        </form>
        <div class="text-center mt-3 justify-content-center">
                    <a href="index.php" class="justify-content-center">Kembali ke beranda</a>
        </div>
      </div>
      
      
    </div>
    
    <!-- copyright -->
    <!-- <div class="colorlibcopy-agile">
      <p>© 2020  Muhamad Zibran Fitadiyatama  All rights reserved | Design by <a href="https://colorlib.com/" target="_blank">Colorlib</a></p>
      

    </div>

    <ul class="colorlib-bubbles">
      <li></li>
      <li></li>
      <li></li>
      <li></li>
      <li></li>
      <li></li>
      <li></li>
      <li></li>
      <li></li>
      <li></li>
    </ul>
  </div> -->
  <!-- //main -->
</body>
</html>