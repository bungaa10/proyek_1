<?php
session_start();

if (!isset($_SESSION['username'])) {
    // header("Location: sign_in.php");
    // exit();
}

include '../config/koneksi.php'; // File koneksi database
include('../template/navbar.php');
// Ambil 4 menu terpopuler dari database
$sql_featured = "SELECT * FROM menu ORDER BY RAND() LIMIT 4";
$result_featured = mysqli_query($connt, $sql_featured);


?>
    
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<!-- Animate.css -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
<!-- <link href="../styless.css" rel="stylesheet"> -->

<!-- Custom CSS -->
<style>
    :root {
        --primary-color: #004f39;
        --secondary-color: #004f39;
    }

    body {
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
    }

    .hero-section {
        height: 130vh;
        background-image: url('../images/sepintas.jpg');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        position: relative;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .btn-menu {
        background-color: var(--primary-color);
        border: none;
        padding: 15px 30px;
        font-size: 1.2rem;
        font-weight: 600;
        border-radius: 50px;
        box-shadow: 0 10px 20px rgba(255, 107, 107, 0.3);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-menu:hover {
        background-color: var(--secondary-color);
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(255, 107, 107, 0.4);
    }

    .btn-menu::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 5px;
        /* background: rgba(255, 255, 255, 0.5); */
        opacity: 0;
        border-radius: 100%;
        transform: scale(1, 1) translate(-50%);
        transform-origin: 50% 50%;
    }

    .btn-menu:focus:not(:active)::after {
        animation: ripple 1s ease-out;
    }

    @keyframes ripple {
        0% {
            transform: scale(0, 0);
            opacity: 0.5;
        }
        100% {
            transform: scale(20, 20);
            opacity: 0;
        }
    }

    .featured-card {
        border: none;
        border-radius: 15px;
        transition: all 0.3s;
        overflow: hidden;
        position: relative;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .featured-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }

    .featured-card img {
        height: 250px;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .featured-card:hover img {
        transform: scale(1.1);
    }

    .card-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        padding: 20px;
        color: white;
    }

    .opening-hours {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border-radius: 15px;
        padding: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(255, 107, 107, 0.3);
    }

    .opening-hours::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1));
        transform: rotate(45deg);
        animation: shine 3s infinite;
    }

    @keyframes shine {
        0% { left: -100%; }
        20% { left: 100%; }
        100% { left: 100%; }
    }

    .title-animation {
        animation: fadeInUp 1s both;
    }

    .subtitle-animation {
        animation: fadeInUp 1s both 0.3s;
    }

    .button-animation {
        animation: fadeInUp 1s both 0.6s;
    }

    .menu-title-animation {
        animation: fadeIn 1s both;
    }

    .card-animation {
        animation: fadeIn 1s both;
    }

    .card-animation:nth-child(1) { animation-delay: 0.2s; }
    .card-animation:nth-child(2) { animation-delay: 0.4s; }
    .card-animation:nth-child(3) { animation-delay: 0.6s; }
    .card-animation:nth-child(4) { animation-delay: 0.8s; }

    .hours-animation {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }

    .floating { 
        animation-name: floating;
        animation-duration: 3s;
        animation-iteration-count: infinite;
        animation-timing-function: ease-in-out;
    }

    @keyframes floating {
        0% { transform: translate(0,  0px); }
        50%  { transform: translate(0, 15px); }
        100%   { transform: translate(0, -0px); }   
    }
</style>
</head>
<body>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white text-center text-lg-start">
                    <h1 class="display-2 fw-bold mb-4 title-animation animate__animated animate__fadeInUp">Prioritize Your Favorite Foods At All Times</h1>
                    <p class="lead mb-5 subtitle-animation animate__animated animate__fadeInUp">Setiap sajian adalah karya seni kuliner kami</p>
                    <a href="menu.php" class="btn btn-primary btn-lg px-5 py-3 btn-menu button-animation animate__animated animate__fadeInUp">
                        Lihat Menu <i class="fas fa-utensils ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Menu Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold display-4 menu-title-animation animate__animated animate__fadeIn">Menu Unggulan</h2>
            <div class="row g-4">
                <?php 
                $delay = 0.2;
                while($row = mysqli_fetch_assoc($result_featured)): 
                ?>
                <div class="col-md-3">
                    <div class="featured-card card-animation animate__animated animate__fadeIn" style="animation-delay: <?= $delay ?>s">
                        <img src="../images/<?= $row['gambar'] ?>" class="card-img-top" alt="<?= $row['nama_produk'] ?>">
                        <div class="card-overlay">
                            <h5 class="card-title mb-0"><?= $row['nama_produk'] ?></h5>
                            <p class="mb-0">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                        </div>
                    </div>
                </div>
                <?php 
                $delay += 0.2;
                endwhile; 
                ?>
            </div>
        </div>
    </section>

    <!-- Opening Hours Section -->
    <section class="py-5">
        <div class="container">
            <div class="opening-hours text-white text-center hours-animation">
                <h2 class="display-5 mb-4 floating">Jam Operasional</h2>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <p class="lead mb-0">
                            <i class="fas fa-clock me-2"></i>
                            <p>Senin - Selasa, Kamis - Sabtu 18:00 - 23:00 WIB <br> Rabu, Minggu 18:00 - 23:59 WIB</p>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animasi tambahan dengan JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Animasi untuk tombol Lihat Menu
            const btnMenu = document.querySelector('.btn-menu');
            if (btnMenu) {
                btnMenu.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                btnMenu.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            }

            // Animasi scroll untuk elemen
            const animateOnScroll = function() {
                const elements = document.querySelectorAll('.featured-card, .opening-hours');
                elements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const screenPosition = window.innerHeight / 1.3;

                    if (elementPosition < screenPosition) {
                        element.classList.add('animate__animated', 'animate__fadeInUp');
                    }
                });
            };

            window.addEventListener('scroll', animateOnScroll);
            animateOnScroll(); // Jalankan sekali saat load
        });
    </script>
</body>
</html>