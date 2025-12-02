<!DOCTYPE html>
<html>
<head>
    <title>Pawon Rainbow</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS Files -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">

    <!-- JS Files -->
    <script type="text/javascript" src="assets/js/jquery.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.js"></script>  

    <!-- Custom Styles -->
    <style>
        .carousel-inner img {
 width: 100%;
  max-height: 480px; /* Sesuaikan tinggi maksimal */
  object-fit: cover; /* Untuk memastikan gambar tidak terdistorsi */
}

        .menu-info {
            text-align: center;
            margin-top: 10px;
        }

        .menu-info h3 {
            font-size: 1.5em;
            margin: 0;
            color: #333;
        }

        .menu-info p {
            font-size: 1.2em;
            color: #777;
            margin: 5px 0 0;
        }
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
</head>
<body>
<header id="header">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <img src="gbr.png" width="100%">
            </div>
        </div>
    </div>
</header>
<nav class="navbar navbar-default">
    
        <ul class="nav navbar-nav" style="background-color: rgb(0,103,165); margin: 0 auto; display: flex; justify-content: right;">
        <li><a href="login.php">Login Admin</a></li>   
        <li><a href="index.php">Home</a></li>
            <li class="active"><a href="menu.php">Menu</a></li>
            <li><a href="about.php">Tentang Kami</a></li>
            <li><a href="contact.php">Hubungi Kami</a></li>
        </ul>
  
</nav>
<content id="content">
    <div class="container">
        <h3 align="center"><b>Untuk Detail menu silahkan pesan dengan tekan tombol di bawah ini.</b></h3>
        <p class="lead" align="center">
            <a href="pesan.php">
                <input type="button" value="Pesan" class="btn btn-success btn-lg">
            </a>
        </p>
        <div id="slideshow" class="carousel slide" data-ride="carousel">
            <!-- Wrapper for slides -->
            <div class="carousel-inner">
                <div class="item active">
                    <img src="sbk.webp" alt="Sosis Bakar Kecil">
                    <div class="menu-info">
                        <h3>Sosis Bakar Kecil</h3>
                        <p>Rp.3.000</p>
                    </div>
                </div>
                <div class="item">
                    <img src="st.png" alt="Sosis Bakar Besar">
                    <div class="menu-info">
                        <h3>Sosis Bakar Besar</h3>
                        <p>Rp.5.000</p>
                    </div>
                </div>
                <div class="item">
                    <img src="Basobakar.jpg" alt="Baso Bakar">
                    <div class="menu-info">
                        <h3>Baso Bakar</h3>
                        <p>Rp.5.000</p>
                    </div>
                </div>
                <div class="item">
                    <img src="chikuwa.webp" alt="Chikuwa Bakar">
                    <div class="menu-info">
                        <h3>Chikuwa Bakar</h3>
                        <p>Rp.5.000</p>
                    </div>
                </div>
                <div class="item">
                    <img src="oot.webp" alt="Otak-otak Singapura">
                    <div class="menu-info">
                        <h3>Otak-otak Singapura</h3>
                        <p>Rp.10.000</p>
                    </div>
                </div>
                <div class="item">
                    <img src="pkta.jpg" alt="Paket Ayam Goreng">
                    <div class="menu-info">
                        <h3>Paket Ayam Goreng</h3>
                        <p>Rp.22.000</p>
                    </div>
                </div>
                <div class="item">
                    <img src="pkt.png" alt="Paket Ayam Bakar">
                    <div class="menu-info">
                        <h3>Paket Ayam Bakar</h3>
                        <p>Rp.22.000</p>
                    </div>
                </div>
            </div>
            <!-- Left and right controls -->
            <a class="left carousel-control" href="#slideshow" data-slide="prev">
                <span class="glyphicon glyphicon-chevron-left"></span>
            </a>
            <a class="right carousel-control" href="#slideshow" data-slide="next">
                <span class="glyphicon glyphicon-chevron-right"></span>
            </a>
        </div>
    </div>
</content>
<footer id="footer">
    <div class="container">
        <p align="center">Kelompok 60 &copy; Pawon Rainbow</p>
    </div>
</footer>

<!-- Custom Scripts -->
<script>
    $(document).ready(function() {
        $('.navbar-nav > li > a').on('click', function() {
            $('.navbar-nav > li').removeClass('active');
            $(this).parent().addClass('active');
        });
    });
</script>
</body>
</html>
