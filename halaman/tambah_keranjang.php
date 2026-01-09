<!-- <?php
include '../config/koneksi.php';
$id_produk = $_GET['id'];

// Cek apakah item ini sudah ada di keranjang
$cek = mysqli_query($conn, "SELECT * FROM keranjang WHERE menu_id=$id_produk");
if (mysqli_num_rows($cek) > 0) {
    // Kalau sudah ada, tambah jumlah
    mysqli_query($conn, "UPDATE keranjang SET jumlah = jumlah + 1 WHERE id_produk=$id_produk");
} else {
    // Kalau belum, insert baru
    mysqli_query($conn, "INSERT INTO keranjang (id_produk, jumlah) VALUES ($id_produk, 1)");
}

// Redirect ke halaman checkout
header("Location: cekout.php");
?> -->
