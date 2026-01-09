<?php
session_start();
include 'template/navbar.php';
include '../config/koneksi.php';

$order_id = $_GET['order_id'] ?? header("Location: menu.php");

// Ambil data order + items
$sql_order = "SELECT *, DATE_FORMAT(tanggal, '%d/%m/%Y %H:%i') as tanggal_format FROM orders WHERE id = $order_id";
$result_order = mysqli_query($conn, $sql_order);
$order = mysqli_fetch_assoc($result_order);

// Ambil detail items
$sql_items = "SELECT m.nama_produk, oi.quantity, oi.harga 
             FROM order_items oi
             JOIN menu m ON oi.product_id = m.id_produk
             WHERE oi.order_id = $order_id";
$result_items = mysqli_query($conn, $sql_items);
$items = mysqli_fetch_all($result_items, MYSQLI_ASSOC);

// Hitung total
$total = array_sum(array_map(function($item) {
    return $item['harga'] * $item['quantity'];
}, $items));
?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .receipt-card {
            background: #fff;
            border-radius: 15px;
            border: 2px dashed #e9ecef;
            position: relative;
            overflow: hidden;
        }
        .receipt-card::before {
            content: "✓ BERHASIL";
            position: absolute;
            top: -10px;
            right: -50px;
            background: #28a745;
            color: white;
            padding: 15px 50px;
            transform: rotate(45deg);
            font-size: 0.9rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="card shadow receipt-card">
            <div class="card-body text-center">
                <h1 class="text-success mb-4" style="font-size: 4rem">🎉</h1>
                <h2 class="mb-3 fw-bold text-success">Pesanan Berhasil Diproses!</h2>
                <p class="text-muted">Terima kasih telah memesan di resto kami</p>
                
                <div class="bg-light p-4 rounded mt-4 text-start">
                    <h5 class="fw-bold mb-4">📃 Detail Transaksi</h5>
                    
                    <!-- Info Customer -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Nama Customer:</strong></p>
                            <p class="fs-5"><?= htmlspecialchars($order['nama_customer']) ?? 'Guest' ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Alamat Pengiriman:</strong></p>
                            <p class="fs-5"><?= htmlspecialchars($order['alamat']) ?? 'Ambil di Tempat' ?></p>
                        </div>
                    </div>

                    <!-- Detail Pesanan -->
                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">ID Pesanan</span>
                            <span>#<?= $order['id'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tanggal</span>
                            <span><?= $order['tanggal_format'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Metode Pembayaran</span>
                            <span><?= $order['metode_pembayaran'] ?></span>
                        </div>

                        <h6 class="mt-4 fw-bold">🍔 Item Pesanan</h6>
                        <?php foreach($items as $item): ?>
                            <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                                <div>
                                    <span><?= htmlspecialchars($item['nama_produk']) ?></span>
                                    <small class="text-muted">(x<?= $item['quantity'] ?>)</small>
                                </div>
                                <span>Rp <?= number_format($item['harga'] * $item['quantity'], 0, ',', '.') ?></span>
                            </div>
                        <?php endforeach; ?>

                        <div class="d-flex justify-content-between mt-4 pt-2 fw-bold">
                            <span>Total Pembayaran</span>
                            <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-muted">Pesanan akan diproses dalam 15-30 menit</p>
                    <a href="menu.php" class="btn btn-success px-5 py-2">
                        🛒 Pesan Lagi
                    </a>
                </div>
            </div>
        </div>
    </div>