<!DOCTYPE html>
<html>
<head>
	<title>Pawon Rainbow</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" type="text/css" href="assets/css/style.css">
	<link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
  	<script type="text/javascript" src="assets/js/jquery.js"></script>
  	<script type="text/javascript" src="assets/js/bootstrap.js"></script>  

</head>
<body>
<style>
        .navbar-nav {
            display: flex;
            justify-content: right; /* Mengatur posisi menu di kanan */
            width: 100%; /* Menggunakan seluruh lebar navbar */
        }

        .navbar-nav > li {
            margin: 0 10px; /* Menambahkan jarak antar menu */
        }

        .navbar-nav .dropdown-menu {
            text-align: left; /* Menyesuaikan dropdown */
        }

        .navbar-nav > li > a {
            color: white !important; /* Warna teks default */
            text-decoration: none;
        }

        .navbar-nav > li > a:focus, 
        .navbar-nav > li.active > a {
            color: rgb(0,103,165) !important; /* Warna teks saat menu aktif */
            background-color: white; /* Latar belakang berubah saat aktif (opsional) */
        }

        .navbar-nav > li > a:hover {
            color: rgb(0, 0, 0) !important; /* Warna teks saat di-hover */
        }
    </style>
<header id="header">
<div class="container">
	<div class="row">
		<div class="col-md-12">
			<img src="gbr.png" width="100%" >
		</div>
	</div>
</div>
</header>
<nav class="navbar navbar-default">
    
    <ul class="nav navbar-nav" style="background-color: rgb(0,103,165); margin: 0 auto; display: flex; justify-content: right;">
    <li><a href="login.php">Login Admin</a></li>
    <li ><a href="index.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
                    <li><a href="about.php">Tentang Kami</a></li>
                    <li class="active"><a href="contact.php">Hubungi Kami</a></li>
                </ul>
            </li>
        </ul>
    
</nav>
<content id="content">
	<div class="container">

<div class="row">
  <div class="col-md-4">
  	<div class="thumbnail">
      <h1 align="center"><span class="glyphicon glyphicon-earphone"></span></h1><br>
      <h2 align="center"><b>HUBUNGI KAMI</b></h2>
    </div>
  </div>
  <div class="col-md-8">
    <div class="thumbnail">
		<h1 align="center" style="color: red;">MENERIMA PESANAN</h1>
		<h1 align="center">Catering & Snack Box</h1>
       
    <body>
    <div class="image">
        <img src="watsup.jpeg" style="margin-left: 225px"  alt="Deskripsi Gambar">
        <div class="text">
            <?php
            // Teks yang akan ditampilkan
            echo "0821 2997 0061"
            ?>
        </div>
        
    </div>
</body>
	<style>
        
        .image {
            display: flex;
            align-items: center;
			margin: 20px;
		}
        .image img {
            max-width: 50px; /* Atur lebar gambar */
            margin-right: 20px; /* Spasi antara gambar dan teks */
        }
        .image .text {
            font-size: 30px;
            color: #333;
			
        }
    </style>
</head>
<body>
    <div class="image">
        <img src="IG.jpeg" style="margin-left: 225px" alt="Deskripsi Gambar">
        <div class="text">
            <?php
            // Teks yang akan ditampilkan
            echo "@pawonrainbowreal
			"?>
        </div>
    </div>
</body>
<body>
    <div class="image">
        <img src="facebok.png" style="margin-left: 225px" alt="Deskripsi Gambar">
        <div class="text">
            <?php
            // Teks yang akan ditampilkan
            echo "Pawon Rainbow
			"?>
        </div>
    </div>
</body>
<body>
    <div class="image">
        <img src="tiktok.png" style="margin-left: 225px" alt="Deskripsi Gambar">
        <div class="text">
            <?php
            // Teks yang akan ditampilkan
            echo "@pawon.rainbow
			"?>
        </div>
    </div>
</body>
    </div>
  </div>
</div>

<div class="row">
<div class="col-md-12">
	<div class="thumbnail">
		<h4 align="center"><b>Hubungi kami untuk mengajukan pertanyaan atau memberikan kritik dan saran</b></h4>
	</div>	
</div>
</div>

	
</div>
</content>
<footer id="footer">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<p align="center">Kelompok 60 &copy; Pawon Rainbow</p>
			</div>
		</div>
	</div>
</footer>
</body>
</html>
