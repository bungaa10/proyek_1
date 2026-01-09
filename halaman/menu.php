<?php
session_start();
include('../template/navbar.php');
include '../config/koneksi.php'; // Pastikan file koneksi sudah benar

$sql_makanan = "SELECT * FROM menu WHERE kategori='makanan'";
$result_makanan = mysqli_query($connt, $sql_makanan);

$sql_minuman = "SELECT * FROM menu WHERE kategori='minuman'";
$result_minuman = mysqli_query($connt, $sql_minuman);
?>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        .menu-section {
            padding: 100px 0 50px 0;
            background: #f8f9fa;
        }
        
        .menu-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s;
            margin-bottom: 30px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .menu-card img {
            height: 250px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }
        
        .card-body {
            padding: 25px;
            background: white;
        }
        
        .price {
            color: #3498db;
            font-weight: 600;
            font-size: 1.3rem;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            color: #2c3e50;
        }
        
        .section-title::after {
            content: '';
            width: 100px;
            height: 3px;
            background: #3498db;
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .btn-order {
            background: #3498db;
            color: white;
            padding: 8px 25px;
            border-radius: 25px;
            transition: all 0.3s;
        }
        
        .btn-order:hover {
            background: #2980b9;
            transform: scale(1.05);
        }
    </style>
    <section class="menu-section">
        <div class="container">
            <!-- Menu Makanan -->
            <h2 class="section-title">🍔 Menu Makanan</h2>
            <div class="row">
                <?php while($row = mysqli_fetch_assoc($result_makanan)): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card menu-card">
                        <img src="../images/<?=$row['gambar'] ?>" class="card-img-top" alt="<?= $row['nama_produk'] ?>">
                        <div class="card-body text-center">
                            <h4 class="card-title mb-3"><?= $row['nama_produk'] ?></h4>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                                <a href="cekout.php?id=<?= $row['id_produk'] ?>" class="btn btn-order">
                                    <i class="fas fa-cart-plus me-2"></i>Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <!-- Menu Minuman -->
            <h2 class="section-title mt-5">🥤 Menu Minuman</h2>
            <div class="row">
                <?php while($row = mysqli_fetch_assoc($result_minuman)): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card menu-card">
                        <img src="../images/<?= $row['gambar'] ?>" class="card-img-top" alt="<?= $row['nama_produk'] ?>">
                        <div class="card-body text-center">
                            <h4 class="card-title mb-3"><?= $row['nama_produk'] ?></h4>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                                <a href="cekout.php?id=<?= $row['id_produk'] ?>" class="btn btn-order">
                                    <i class="fas fa-cart-plus me-2"></i>Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>