<?php
session_start();
include '../config/koneksi.php';
include('../template/navbar.php');

// Cek koneksi
if (!$connt) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Cek login
if (!isset($_SESSION['user'])) {
    $_SESSION['cekout_pending'] = true;
    header("Location: sign_in.php");
    exit;
}

$nama_user = $_SESSION['user']['nama'];

// Tambah produk ke keranjang
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    $sql = "SELECT * FROM menu WHERE id_produk = ?";
    $stmt = $connt->prepare($sql);
    if (!$stmt) {
        die("Gagal menyiapkan query: " . $connt->error);
    }
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();

        $item = [
            'id' => $product['id_produk'],
            'nama' => $product['nama_produk'],
            'harga' => $product['harga'],
            'gambar' => $product['gambar'],
            'quantity' => 1
        ];

        $exists = false;
        if (isset($_SESSION['cart'])) {
            for ($i = 0; $i < count($_SESSION['cart']); $i++) {
                if ($_SESSION['cart'][$i]['id'] == $product_id) {
                    $_SESSION['cart'][$i]['quantity'] += 1;
                    $exists = true;
                    break;
                }
            }
        }

        if (!$exists) {
            $_SESSION['cart'][] = $item;
        }
    }

    header("Location: cekout.php");
    exit();
}

// Hapus item dari keranjang
if (isset($_GET['hapus'])) {
    $index = $_GET['hapus'];
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reset index
    header("Location: cekout.php");
    exit();
}

// Simpan pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    date_default_timezone_set('Asia/Jakarta');

    $nama = $_POST['nama'];
    $metode = $_POST['metode_pembayaran'];
    //$tanggal_input = $_POST['tanggal'];
    //$waktu_sekarang = date('H:i:s');
    //$tanggal = $tanggal_input . ' ' . $waktu_sekarang;

    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $id_produk = $item['id'];
            $jumlah = $item['quantity'];
            $total_harga = $item['harga'] * $jumlah;

            $stmt = $connt->prepare("INSERT INTO orders (id_produk, nama_pelanggan, jumlah, total_harga, metode_pembayaran)
                                      VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) {
                die("Gagal menyiapkan query insert: " . $connt->error);
            }
            $stmt->bind_param("isids", $id_produk, $nama, $jumlah, $total_harga, $metode);
            $stmt->execute();
        }

        unset($_SESSION['cart']);
        echo "<script>alert('Pesanan berhasil disimpan!'); window.location.href='konfirmasi.php';</script>";
        exit;
    } else {
        echo "<script>alert('Keranjang kosong!'); window.location.href='konfirmasi.php';</script>";
        exit;
    }
}
?>

<!-- Style dan layout -->
<link href="styless.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .checkout-container {
        background: #f8f9fa;
        border-radius: 15px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        margin-top: 80px;
    }
    .product-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
    }
    .quantity-btn {
        width: 30px;
        height: 30px;
        border: 1px solid #ddd;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .payment-method {
        border: 2px solid #dee2e6;
        border-radius: 10px;
        padding: 15px;
        margin: 10px 0;
    }
</style>

<div class="container py-5">
    <div class="row">
        <div class="col-md-7">
            <div class="checkout-container p-4 mb-4">
                <h3 class="mb-4">Keranjang Belanja</h3>
                <?php if (!empty($_SESSION['cart'])): ?>
                    <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                        <div class="d-flex align-items-center mb-4">
                            <img src="../images/<?= $item['gambar'] ?>" class="product-img me-3">
                            <div class="flex-grow-1">
                                <h5><?= $item['nama'] ?></h5>
                                <div class="d-flex align-items-center">
                                    <div class="quantity-btn me-2" onclick="updateQuantity(<?= $index ?>, -1)">-</div>
                                    <span class="mx-2" id="quantity-<?= $index ?>"><?= $item['quantity'] ?></span>
                                    <div class="quantity-btn ms-2" onclick="updateQuantity(<?= $index ?>, 1)">+</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <h5>Rp <?= number_format($item['harga'] * $item['quantity'], 0, ',', '.') ?></h5>
                                <a href="cekout.php?hapus=<?= $index ?>" class="text-danger">Hapus</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <h5>Keranjang belanja kosong</h5>
                        <a href="menu.php" class="btn btn-primary mt-3">Kembali ke Menu</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-5">
            <div class="checkout-container p-4">
                <h3 class="mb-4">Informasi Pembayaran</h3>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <!-- <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div> -->
                    <!-- <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="tel" name="whatsapp" class="form-control" required>
                    </div> -->
                    <div class="mb-4">
                        <label class="form-label">Metode Pembayaran</label>
                        <div class="payment-method">
                            <select name="metode_pembayaran" class="form-select" required>
                                <option value="Cash">Cash</option>
                            </select>
                        </div>
                    </div>
                    <div class="bg-light p-3 rounded mb-4">
                        <div class="d-flex justify-content-between">
                            <h5>Total Pembayaran:</h5>
                            <h5 class="text-primary">
                                Rp <?php echo isset($_SESSION['cart']) ?
                                    number_format(array_sum(array_map(function($item) {
                                        return $item['harga'] * $item['quantity'];
                                    }, $_SESSION['cart'])), 0, ',', '.') : '0'; ?>
                            </h5>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Pesan Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateQuantity(index, change) {
    fetch(`update_quantity.php?index=${index}&change=${change}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById(`quantity-${index}`).textContent = data.newQuantity;
                location.reload();
            }
        });
}
</script>
