<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Catering Enak</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { font-family: 'Segoe UI', sans-serif; }

.hero {
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1551218808-94e220e084d2');
    background-size: cover;
    background-position: center;
    height: 90vh;
    color: white;
    display: flex;
    align-items: center;
}

.highlight-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: 0.3s;
}
.highlight-card:hover {
    transform: translateY(-5px);
}
.wa-float {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #25D366;
    color: white;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    z-index: 999;
}
</style>
</head>
<body>
<?php include 'navbar.php'; ?>
<!-- NAVBAR -->
<!-- <nav class="navbar navbar-expand-lg bg-white shadow-sm">
<div class="container">
    <a class="navbar-brand fw-bold" href="#">Catering Enak</a>
    <div>
        <a href="katalog.php" class="btn btn-outline-success">Lihat Menu</a>
    </div>
</div>
</nav> -->

<!-- HERO -->
<section class="hero text-center">
<div class="container">
    <h1 class="fw-bold">Catering Rumahan Rasa Restoran</h1>
    <p>Higienis, Enak, dan Terjangkau</p>
    <a href="katalog.php" class="btn btn-success btn-lg mt-3">Lihat Menu</a>
</div>
</section>

<!-- HIGHLIGHT MENU -->
<section class="py-5" id="menu-favorit" style="scroll-margin-top: 100px;">
<div class="container">
    <h2 class="text-center mb-5">Menu Favorit</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card highlight-card">
                <!-- <img src="https://images.unsplash.com/photo-1604908177522-4728b7fefb2e" class="card-img-top"> -->
                <div class="card-body text-center">
                    <h5>Nasi Box Ayam Bakar</h5>
                    <p>Mulai Rp25.000</p>
                    <a href="detail.php" class="btn btn-success btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card highlight-card">
                <!-- <img src="https://images.unsplash.com/photo-1562967916-eb82221dfb92" class="card-img-top"> -->
                <div class="card-body text-center">
                    <h5>Paket Tumpeng</h5>
                    <p>Mulai Rp350.000</p>
                    <a href="detail.php" class="btn btn-success btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card highlight-card">
                <!-- <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836" class="card-img-top"> -->
                <div class="card-body text-center">
                    <h5>Snack Box Premium</h5>
                    <p>Mulai Rp15.000</p>
                    <a href="detail.php" class="btn btn-success btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">
    © 2026 Catering Enak
</footer>

<!-- FLOATING WA -->
<a href="https://wa.me/6281234567890" class="wa-float" target="_blank">
    <i class="bi bi-whatsapp"></i>
</a>

</body>
</html>
