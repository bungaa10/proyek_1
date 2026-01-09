<?php
session_start();
include('../template/navbar.php');
include '../config/koneksi.php';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.hero-about {
    background-image: url('../images/sepintas1.jpg');
    height: 70vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.hero-about::after {
    content: '';
    position: absolute;
    bottom: -30px;
    left: -5%;
    width: 110%;
    height: 60px;
    background: white;
    transform: rotate(-2deg);
    box-shadow: 0 -10px 20px rgba(0,0,0,0.1);
}

.gallery-item img {
    transform: scale(1);
    transition: transform 0.3s ease;
    transition: var(--transition);
    height: 100%;
    object-fit: cover;
}

.gallery-item:hover img {
    transform: scale(1.15);
    transform: scale(1.1); 
}

@media (min-width: 992px) {
    .gallery-item {
        border-radius: 15px;
        overflow: hidden;
        position: relative;
        transition: var(--transition);
        height: 500px;
    margin-bottom: 20px;
    }
}

.team-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    transition: var(--transition);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.team-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

.value-card {
    background: rgba(255,255,255,0.95);
    border-radius: 15px;
    padding: 2rem;
    transition: var(--transition);
    border: 1px solid rgba(0,0,0,0.1);
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    position: relative;
    display: inline-block;
    margin-bottom: 2rem;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: var(--accent-color);
}
.about-text {
    line-height: 1.8;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.about-text:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.section-title {
    font-family: 'Playfair Display', serif;
    position: relative;
    padding-bottom: 15px;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: #2c3e50;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate__fadeIn {
    animation: fadeIn 1s ease-in;
}

.animate__fadeInUp {
    animation: fadeInUp 0.8s ease-out;
}
</style>
<section class="hero-about">
    <div class="container text-center text-white position-relative z-2">
        <h1 class="display-3 fw-bold mb-4"><?= $about_data['title'] ?? 'Sepintas' ?></h1>
        <p class="lead fs-4"><?= $about_data['subtitle'] ?? 'Menyajikan Tempat Dimana Rasa Suasana, dan Kenangan Berpadu jadi Satu' ?></p>
    </div>
</section>
<main class="container py-5">
    <section class="row g-5 align-items-center mb-5 py-5">
        <div class="col-lg-6">
            <img src="../images/sepi.jpg" 
                 class="img-fluid rounded-4 shadow-lg" 
                 alt="Interior Cafe"
                 loading="lazy">
        </div> 
        <div class="col-lg-6">
    <div class="ps-lg-5 animate__animated animate__fadeInUp">
        <h2 class="section-title mb-4">🍽 Tentang Cafe</h2>
        <div class="about-text fs-5 text-justify shadow-sm p-4 rounded-3 bg-light animate__animated animate__fadeIn">
            <?= isset($about_data['description']) ? 
                nl2br(htmlspecialchars($about_data['description'])) : 
                'Cafe sepintas adalah sebuah tempat nongkrong yang sederhana namun menawan dengan nuansa warna hijau tua yang mendominasi dekorasinya. Warna hijau tua ini memberikan kesan alami, tenang, dan nyaman. Cocok untuk bersantai atau sekadar menikmati waktu sendirian maupun bersama teman. Cafe ini menawarkan berbagai menu makanan dan minuman yang lezat, mulai dari hidangan ringan hingga makanan berat.' 
            ?>
        </div>
    </div>
</div>
    </section>
    <section class="py-5 mb-5">
    <h2 class="section-title text-center">Menu Best Seller</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="gallery-item">
                <img src="../images/minuman.jpg" 
                     class="img-fluid" 
                     alt="Moment 1"
                     style="object-position: center center;">
            </div>
        </div>
        <div class="col-md-4">
            <div class="gallery-item">
                <img src="../images/makanan_3.jpg" 
                     class="img-fluid" 
                     alt="Moment 2"
                     style="object-position: center top;">
            </div>
        </div>
        <div class="col-md-4">
            <div class="gallery-item">
                <img src="../images/kopi_gula_aren.jpg" 
                     class="img-fluid" 
                     alt="Moment 3"
                     style="object-position: center center;">
            </div>
        </div>
    </div>
</section>

    <section class="py-5 mb-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="value-card text-center">
                    <h3>Visi </h3>
                    <p class="mt-3">Menjadi cafe pilihan yang menyajikan makanan dan minuman berkualitas tinggi dengan pelayanan yang ramah dan suasana yang nyaman</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card text-center">
                    <h3>Misi</h3>
                    <p class="mt-3">Menyediakan makanan dan minuman yang bervariasi dan berkualitas</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card text-center">
                    <h3>Kenapa memilih kami?</h3>
                    <p class="mt-3">Harga terjangkau : nikmati kualitas rasa tanpa harus khawatir dengan harga</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <h2 class="section-title text-center">Cafe Sepintas</h2>
        
        <div class="row g-4">
            <?php if(!empty($team_data)): ?>
                <?php foreach($team_data as $member): ?>
                <div class="col-md-4">
                    <div class="team-card">
                        <div class="card-body text-center bg-accent text-white">
                        </div>
                    </div>
                </div>
                <?php endforeach; ?> 
            <?php else: ?> 
                    <div class="alert alert-warning text-center"> A Simple Cafe But Makes You Feel Comfortable And Calm </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>