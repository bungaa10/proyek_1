<?php
include '../config/koneksi.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $query = "SELECT 
                id,id_produk, 
                tanggal_order, 
                nama_pelanggan, 
                total_harga,alamat_pengiriman,jumlah,metode_pembayaran,whatsapp 
              FROM orders";
    $result = mysqli_query($connt, $query);
    
    $data = [];
    if ($result) {
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    
    // Hitung total
    $total_pendapatan = 0;
    if (!empty($data)) {
        $total_pendapatan = array_sum(array_column($data, 'total_harga'));
    }
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
$data_laporan = [];
$total_all_orders = 0;
$query_total = "SELECT COUNT(id) as total_orders FROM orders"; 
$result_total = mysqli_query($connt, $query_total);

if ($result_total && mysqli_num_rows($result_total) > 0) {
    $row_total = mysqli_fetch_assoc($result_total);
    $total_all_orders = $row_total['total_orders'] ?? 0;
}
$jumlah_data = count($data_laporan);
$query = "SELECT * FROM orders"; 
$result = mysqli_query($connt, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $data_laporan = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
$total_all_income = 0;
$query_income = "SELECT SUM(total_harga) as total FROM orders";
$result_income = mysqli_query($connt, $query_income);

if ($result_income && mysqli_num_rows($result_income) > 0) {
    $row_income = mysqli_fetch_assoc($result_income);
    $total_all_income = $row_income['total'] ?? 0;
}
$query = "SELECT 
            DATE(tanggal_order) as tanggal,
            COUNT(id) as total_pesanan,
            SUM(total_harga) as total_pendapatan
          FROM orders 
          GROUP BY DATE(tanggal_order)";

$result = mysqli_query($connt, $query);
$data_laporan = [];

if ($result && mysqli_num_rows($result) > 0) {
    $data_laporan = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<!-- Tampilkan error di HTML -->
<?php if (empty($data)): ?>
    <div class="alert alert-warning">
        Tidak ada data pesanan atau terjadi kesalahan database
    </div>
<?php endif; ?>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
        }
        .report-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .report-card:hover {
            transform: translateY(-3px);
        }

        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .data-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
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
        
    </style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar p-4">
            <h3 class="mb-4 text-center">
                <i class="fas fa-coffee me-2"></i>Cafe Admin
            </h3>
            <nav class="nav flex-column">
                <a class="nav-link " href="tampil.php">
                    <i class="fa-solid fa-house-user"></i>Dashboard
                </a>
                <!-- Di bagian sidebar, ubah link Kelola Menu -->
                <a class="nav-link" href="index.php">
                    <i class="fas fa-utensils me-2"></i>Kelola Menu
                </a>
                </a>
                <a class="nav-link active" href="laporan.php">
                    <i class="fas fa-chart-bar me-2"></i>Laporan
                </a>
                <a class="nav-link " href="logout.php"> <!-- Ubah href ke logout.php -->
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>Laporan Penjualan
                </h2>
                <div class="d-flex gap-2">
                    <a href="laporan.php?export=pdf" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </a>
                    <a href="laporan.php?export=excel" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                </div>
            </div>

            <!-- Filter -->
            <div class="report-card mb-4 p-4">
                <form method="get">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="start_date" 
                                   value="<?= $start_date ?>" 
                                   class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="end_date" 
                                   value="<?= $end_date ?>" 
                                   class="form-control">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Ringkasan -->
            <div class="row mb-4 g-4">
                <div class="col-md-4">
                    <div class="report-card p-4 text-center">
                        <h5 class="text-muted">Total Hari</h5>
                        <h2 class="text-primary"><?= count($data_laporan) ?></h2>
                        <span class="text-muted">Hari</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="report-card p-4 text-center">
                        <!-- <div class="total-pesanan">
                         Total Semua Pesanan: Rp <?= number_format($total_all_orders, 0, ',', '.') ?>
                        </div> -->
                        <h5 class="text-muted">Total Semua Pesanan</h5>
                        <h2 class="text-success"><?= number_format($total_all_orders, 0) ?></h2>
                        <span class="text-muted">Orang</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="report-card p-4 text-center">
                        <h5 class="text-muted">Total Pendapatan</h5>
                        <h2 class="text-warning">Rp <?= number_format($total_all_income, 0, ',', '.') ?></h2>
                    </div>
                </div>
            </div>

            <!-- Grafik -->
            <div class="chart-container mb-4">
                <canvas id="salesChart"></canvas>
            </div>

            <!-- Tabel Data -->
            <div class="data-table">
                <table class="table table-hover">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Tanggal</th>
                            <th>Total Pesanan</th>
                            <th>Total Pendapatan</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data_laporan as $laporan): ?>
                        <tr>

                            <td><?= date('d M Y', strtotime($laporan['tanggal'])) ?></td>
                            <td><?= $laporan['total_pesanan'] ?></td>
                            <td>Rp <?= number_format($laporan['total_pendapatan'], 0, ',', '.') ?></td>
                            <td>
                                <a href="detail_laporan.php?date=<?= $laporan['tanggal'] ?>" 
                                   class="btn btn-sm btn-outline-primary">
                                   <i class="fas fa-search"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Grafik menggunakan Chart.js
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($data_laporan, 'tanggal')) ?>,
            datasets: [{
                label: 'Pendapatan Harian',
                data: <?= json_encode(array_column($data_laporan, 'total_pendapatan')) ?>,
                borderColor: '#3498db',
                tension: 0.4,
                fill: false
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
