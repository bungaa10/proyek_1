<!-- <?php
session_start();
include'../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $whatsapp = mysqli_real_escape_string($conn, $_POST['whatsapp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $metode = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);
    
    
    $total = 0;
    $jumlah_item = 0;
    foreach($_SESSION['cart'] as $item) {
        $total += $item['harga'] * $item['quantity'];
        $jumlah_item += $item['quantity'];
    }

    try {
        mysqli_begin_transaction($conn);
        
        $sql_order = "INSERT INTO orders (
            nama_pelanggan, 
            alamat_pengiriman, 
            jumlah, 
            total_harga, 
            metode_pembayaran, 
            whatsapp, 
            tanggal_order
        ) VALUES (
            '$nama',
            '$alamat',
            '$jumlah_item',
            '$total',
            '$metode',
            '$whatsapp',
            NOW()
        )";
        
        mysqli_query($connt, $sql_order);
        $order_id = mysqli_insert_id($conn);
        
       
        foreach($_SESSION['cart'] as $item) {
            $product_id = $item['id'];
            $quantity = $item['quantity'];
            $harga = $item['harga'];
            
            $sql_items = "INSERT INTO order_items 
                (order_id, product_id, quantity, harga)
                VALUES
                ($order_id, $product_id, $quantity, $harga)";
            mysqli_query($connt, $sql_items);
        }
        
        mysqli_commit($connt);
        unset($_SESSION['cart']);
        header("Location: konfirmasi.php?order_id=$order_id");
        exit();
        
    } catch(Exception $e) {
        mysqli_rollback($connt);
        die("Error: " . $e->getMessage());
    }
} ?> -->
