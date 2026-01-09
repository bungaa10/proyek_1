<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

include '../config/koneksi.php';
$total_menu = 0;
$total_pesanan = 0;
$pendapatan_hari_ini = 0;

date_default_timezone_set('Asia/Jakarta'); // Set timezone Jakarta

// 1. Total Menu
$query_menu = "SELECT COUNT(*) AS total FROM menu";
if($result_menu = mysqli_query($connt, $query_menu)) {
    $row_menu = mysqli_fetch_assoc($result_menu);
    $total_menu = $row_menu['total'] ?? 0;
}
// 2. Total Pesanan (Pastikan nama tabel sesuai)
$query_pesanan = "SELECT COUNT(*) AS total FROM orders";
if($result_pesanan = mysqli_query($connt, $query_pesanan)) {
    $row_pesanan = mysqli_fetch_assoc($result_pesanan);
    $total_pesanan = $row_pesanan['total'] ?? 0;
}
$query_terbaru = "SELECT * FROM orders ORDER BY tanggal_order DESC LIMIT 5";
$result_terbaru = mysqli_query($connt, $query_terbaru);
$pesanan_terbaru = [];
while($row = mysqli_fetch_assoc($result_terbaru)) {
    $pesanan_terbaru[] = $row;
}
$query_pendapatan = "SELECT SUM(total) AS total FROM orders WHERE DATE(tanggal) = CURDATE()"; 
if($result_pendapatan = mysqli_query($connt, $query_pendapatan)) {
    $row_pendapatan = mysqli_fetch_assoc($result_pendapatan);
    $pendapatan_hari_ini = $row_pendapatan['total'] ?? 0;
}
$query = "SELECT 
    o.id,
    o.nama_pelanggan,
    o.alamat_pengiriman
    o.tanggal_order,
    m.metode_pembayaran
    GROUP_CONCAT(m.nama_produk SEPARATOR ', ') AS menu_pesanan,
    GROUP_CONCAT(oi.quantity SEPARATOR ', ') AS jumlah_pesanan
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
JOIN menu m ON oi.product_id = m.id_product GROUP BY o.id
ORDER BY o.tanggal_order DESC";
$result = mysqli_query($connt, $query);
$query = "SELECT o.*, m.nama_produk 
          FROM orders o 
          JOIN menu m ON o.id_produk = m.id_produk 
          ORDER BY o.tanggal_order DESC";
$result = mysqli_query($connt, $query);
if(mysqli_num_rows($result) > 0) { 
} else {
    echo "Belum ada pesanan";
}
$total_all_income = 0;
$query_income = "SELECT SUM(total_harga) as total FROM orders"; 
$result_income = mysqli_query($connt, $query_income);

if ($result_income && mysqli_num_rows($result_income) > 0) {
    $row_income = mysqli_fetch_assoc($result_income);
    $total_all_income = $row_income['total'] ?? 0;
}


?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            background: var(--primary-color);
            color: white;
            min-height: 100vh;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            margin: 8px 0;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background: var(--accent-color);
            color: white;
        }

        .dashboard-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .table-custom {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .table-custom thead {
            background: var(--primary-color);
            color: white;
        }

        .status-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9em;
        }
        
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar p-4">
            <h3 class="mb-4 text-center">
                <i class="fas fa-coffee me-2"></i>Cafe Admin
            </h3>
            <nav class="nav flex-column">
                <a class="nav-link active" href="#">
                    <i class="fa-solid fa-house-user"></i>Dashboard
                </a>
                <!-- Di bagian sidebar, ubah link Kelola Menu -->
                <a class="nav-link" href="index.php">
                    <i class="fas fa-utensils me-2"></i>Kelola Menu
                </a>
                </a>
                <a class="nav-link" href="laporan.php">
                    <i class="fas fa-chart-bar me-2"></i>Laporan
                </a>
                <a class="nav-link" href="logout.php"> <!-- Ubah href ke logout.php -->
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary">
                    <i class="fa-solid fa-house-user"></i>Dashboard
                </h2>
                <span class="text-muted"><?= date('l, d F Y') ?></span>
            </div>

            <!-- Statistik Cards -->
            <div class="row g-4 mb-5">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="dashboard-card bg-white p-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary p-3 rounded-circle me-3">
                                <i class="fa-solid fa-burger text-white fa-2x"></i>
                            </div>
                            <div>
                                <h5 class="text-muted mb-1">Total Menu</h5>
                                <h2 class="mb-0"><?= $total_menu ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="dashboard-card bg-white p-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-success p-3 rounded-circle me-3">
                                <i class="fas fa-shopping-cart text-white fa-2x"></i>
                            </div>
                            <div>
                                <h5 class="text-muted mb-1">Total Pesanan</h5>
                                <h2 class="mb-0"><?= $total_pesanan ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
    </div>
</div>
            
    <form method="post" action="update_status.php">
<div class="card mb-5">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Daftar Pesanan Terbaru</h4>
    </div>
    <div class="card-body">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th class="text-end">Aksi</th> 
                    </tr>
                    
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_produk']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['jumlah']) . "</td>";
                        date_default_timezone_set('Asia/Jakarta');
                        $tanggal_formatted = date('d-m-Y H:i:s', strtotime($row['tanggal_order'])) . ' WIB';
                        echo "<td>" . htmlspecialchars($tanggal_formatted) . "</td>";
                        echo "<td class='text-end'>";
                        // echo "<a href='edit_pesanan.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm me-2'>Edit</a>";
                        echo "<a href='hapus_pesanan.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Apakah Anda yakin ingin menghapus pesanan ini?');\">Hapus</a>";
                        echo "</td>";

                    }
                    ?>
                </tbody>
                
            </table>
        <?php else: ?>
            <p class="text-muted">Belum ada pesanan.</p>
        <?php endif; ?>
    </div>
</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>