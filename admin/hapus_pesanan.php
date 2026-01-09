<?php
include '../config/koneksi.php';

$id = $_GET['id'];

// Hapus data berdasarkan ID
$query = mysqli_query($connt, "DELETE FROM orders WHERE id='$id'");

if ($query) {
    header("Location: tampil.php");
} else {
    echo "Gagal menghapus data!";
}
?>
