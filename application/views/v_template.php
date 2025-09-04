<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GIS Sekolah</title>

    <!-- BOOTSTRAP STYLES -->
    <link href="<?= base_url('binary-admin/') ?>assets/css/bootstrap.css" rel="stylesheet" />
    
    <!-- FONTAWESOME STYLES -->
    <link href="<?= base_url('binary-admin/') ?>assets/css/font-awesome.css" rel="stylesheet" />
    
    <!-- CUSTOM STYLES -->
    <link href="<?= base_url('binary-admin/') ?>assets/css/custom.css" rel="stylesheet" />
    
    <!-- LEAFLET LIBRARY -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js" integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM=" crossorigin=""></script>

    <!-- JQUERY SCRIPTS -->
    <script src="<?= base_url('binary-admin/') ?>assets/js/jquery-1.10.2.js"></script>

    <!-- BOOTSTRAP SCRIPTS -->
    <script src="<?= base_url('binary-admin/') ?>assets/js/bootstrap.min.js"></script>

    <!-- METISMENU SCRIPTS -->
    <script src="<?= base_url('binary-admin/') ?>assets/js/jquery.metisMenu.js"></script>

    <!-- CUSTOM SCRIPTS -->
    <script src="<?= base_url('binary-admin/') ?>assets/js/custom.js"></script>

<style>
    body {
        background-image: url('https://i.ibb.co/SrmySmF/bg-masjid.jpg');
        background-size: cover;
        background-attachment: fixed;
        background-position: center;
        font-family: 'Poppins', sans-serif;
        color: #333;
    }

    .navbar-cls-top {
        background-color: #1E3A8A; /* biru tua */
        color: white;
    }

    .navbar-default .navbar-brand {
        color: #E0F2FE !important; /* biru muda */
        font-weight: bold;
    }

    .sidebar-collapse {
        background-color: #F0F9FF; /* biru sangat muda */
    }

    .nav > li > a {
        color: #1D4ED8 !important; /* biru sedang */
        font-weight: bold;
    }

    .nav > li > a:hover {
        background-color: #DBEAFE !important; /* biru muda */
        color: #1E40AF !important; /* biru tua */
    }

    .text-center img {
        border-radius: 50%;
        border: 3px solid #1E3A8A; /* biru tua */
        padding: 5px;
    }

    #page-inner {
        background-color: rgba(255, 255, 255, 0.85);
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(30, 58, 138, 0.2); /* bayangan biru tua */
    }

    h2 {
        color: #1D4ED8; /* biru sedang */
        font-weight: bold;
    }

    .btn-danger {
        background-color: #3B82F6; /* biru terang */
        border: none;
        color: white;
    }

    /* Header Atas (judul merah yang kamu maksud) */
.navbar-brand, .navbar-header {
    background-color: #60A5FA !important;
    color: #E0F2FE !important;
}

/* Jika header merah itu h2 atau div biasa */
h2, .header-title {
    background-color: #60A5FA !important;
    color: #E0F2FE !important;
    padding: 10px;
    text-align: center;
}

</style>

</head>

<body>
    <div id="wrapper">

        <!-- TOP NAVIGATION -->
        <nav class="navbar navbar-default navbar-cls-top" role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#">Pemetaan Sekolah</a>
            </div>
            <div style="color: white; padding: 15px 50px 5px 50px; float: right; font-size: 16px;">
                Pemetaan Sekolah Kec. Cilacap Tengah &nbsp;
<a href="<?= site_url('auth/login'); ?>" class="btn btn-danger square-btn-adjust">
    <i class="fa fa-sign-out"></i> Log Out
</a>
            </div>
        </nav>

<!-- ========================== -->
<!-- SIDE NAVIGATION (SIDEBAR) -->
<!-- ========================== -->
<nav class="navbar-default navbar-side" role="navigation">
    <div class="sidebar-collapse">
        <ul class="nav" id="main-menu">

            <!-- Logo / Gambar Profil -->
            <li class="text-center">
                <img src="<?= base_url('binary-admin/') ?>assets/img/logo.png" class="user-image img-responsive" alt="Foto Sekolah" />
                <p style="font-weight: bold; color: #60A5FA; margin-top: 10px;">Selamat Datang</p>
            </li>

            <!-- Menu Input Lokasi Masjid -->
            <li>
                <a href="<?= base_url('lokasi/input') ?>">
                    <i class="fa fa-map-marker"></i> Input Lokasi Sekolah
                </a>
            </li>

            <!-- Menu Pemetaan Sekolah -->
            <li>
                <a href="<?= base_url('lokasi/pemetaan') ?>">
                    <i class="fa fa-globe"></i> Lihat Pemetaan Sekolah
                </a>
            </li>

          
            <!-- Menu Data Lokasi -->
            <li>
                <a href="<?= base_url('lokasi/data') ?>">
                    <i class="fa fa-database"></i> Data Lokasi Sekolah
                </a>
            </li>

        </ul>
    </div>
</nav>

        <!-- PAGE CONTENT -->
        <div id="page-wrapper">
            <div id="page-inner">
                

                <div class="row">
                    <div class="col-md-12">
                        <h2><?= $judul ?></h2>
                    </div>
                </div>
                <hr />

                <!-- HALAMAN DINAMIS -->
                <?php if ($page) : ?>
                    <?php $this->load->view($page); ?>
                <?php endif; ?>

            </div> <!-- END PAGE INNER -->
        </div> <!-- END PAGE WRAPPER -->

    </div> <!-- END WRAPPER -->
</body>
</html>
