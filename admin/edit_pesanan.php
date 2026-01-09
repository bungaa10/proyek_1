<?php
include '../config/koneksi.php';

$id = $_GET['id'];

// Ambil data pesanan berdasarkan ID
$query = mysqli_query($connt, "SELECT * FROM orders WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat_pengiriman'];
    $tanggal = $_POST['tanggal_order'];
    $pembayaran = $_POST['metode_pembayaran'];

    $update = mysqli_query($connt, "UPDATE orders SET 
        nama_pelanggan='$nama', 
        alamat_pengiriman='$alamat', 
        tanggal_order='$tanggal', 
        metode_pembayaran='$pembayaran' 
        WHERE id='$id'");

    if ($update) {
        header("Location: tampil.php");
    } else {
        echo "Gagal update data!";
    }
}
?>

<h2>Edit Pesanan</h2>
<form method="post">
    <label>Nama Pelanggan</label><br>
    <input type="text" name="nama_pelanggan" value="<?= $data['nama_pelanggan'] ?>"><br>

    <label>Alamat</label><br>
    <input type="text" name="alamat_pengiriman" value="<?= $data['alamat_pengiriman'] ?>"><br>

    <label>Tanggal</label><br>
    <input type="date" name="tanggal_order" value="<?= $data['tanggal_order'] ?>"><br>

    <label>Metode Pembayaran</label><br>
    <input type="text" name="metode_pembayaran" value="<?= $data['metode_pembayaran'] ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>
