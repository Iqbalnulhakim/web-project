<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Header -->
<div class="sub-header">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-xs-12">
                <ul class="left-info">
                    <li><a href="#"><i class="fa fa-clock-o"></i> Senin-Minggu 08:00-17:00</a></li>
                    <li><a href="tel:08569728728"><i class="fa fa-phone"></i> 0856-9728-728</a></li>
                    <!-- <li><a href="mailto:baraka.mitra.wisesa@gmail.com"><i class="fa fa-envelope"></i> baraka.mitra.wisesa@gmail.com</a></li> -->
                </ul>
            </div>
            <div class="col-md-4">
                <ul class="right-icons">
                    <li><a href="#"><i class="fa fa-whatsapp"></i></a></li>
                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                    <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<header class="">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <h2>PT. Baraka Mitra Wisesa</h2>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" 
                    aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item <?= ($current_page == 'index.php') ? 'active' : '' ?>">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item <?= ($current_page == 'about.php') ? 'active' : '' ?>">
                        <a class="nav-link" href="about.php">Tentang Kami</a>
                    </li>  
                    <li class="nav-item <?= ($current_page == 'services.php') ? 'active' : '' ?>">
                        <a class="nav-link" href="services.php">Layanan</a>
                    </li>
                    <li class="nav-item <?= ($current_page == 'portfolio.php') ? 'active' : '' ?>">
                        <a class="nav-link" href="portfolio.php">Portfolio</a>
                    </li>
                    <li class="nav-item <?= ($current_page == 'contact.php') ? 'active' : '' ?>">
                        <a class="nav-link" href="contact.php">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link emergency-btn" href="tel:08569728728">
                            <i class="fa fa-phone"></i> Darurat
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<style>
.emergency-btn {
    background: #ff4444;
    color: white !important;
    border-radius: 25px;
    padding: 10px 20px !important;
    margin-left: 15px;
    transition: all 0.3s ease;
}

.emergency-btn:hover {
    background: #cc0000;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(255, 68, 68, 0.3);
}

.navbar-brand h2 {
    color: #2d8a3a;
    font-weight: 700;
}

.nav-item.active .nav-link {
    color: #2d8a3a !important;
    font-weight: 600;
}

.sub-header {
    background: #2d8a3a;
}

.sub-header .left-info li a {
    color: #e8f5e9;
}

.sub-header .right-icons li a {
    color: #e8f5e9;
    background: rgba(255, 255, 255, 0.1);
}

.sub-header .right-icons li a:hover {
    background: rgba(255, 255, 255, 0.2);
}
</style>