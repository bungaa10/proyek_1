<?php
session_start();
include '../config/koneksi.php';

// Validasi ID parameter
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID menu tidak valid";
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

try {
    // Ambil data gambar
    $stmt = $connt->prepare("SELECT gambar FROM menu_baru WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows === 0) {
        $_SESSION['error'] = "Data menu tidak ditemukan";
        header("Location: index.php");
        exit();
    }
    
    $data = $result->fetch_assoc();
    $gambar = $data['gambar'];
    
    // Hapus file gambar jika ada
    $upload_dir = __DIR__ . '/../images/';
    $file_path = $upload_dir . $gambar;
    
    if(file_exists($file_path) && $gambar !== 'default.jpg') {
        if(!unlink($file_path)) {
            throw new Exception("Gagal menghapus file gambar");
        }
    }
    
    // Hapus data dari database
    $stmt = $connt->prepare("DELETE FROM menu_baru WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()) {
        if($stmt->affected_rows > 0) {
            $_SESSION['success'] = "Menu berhasil dihapus!";
        } else {
            $_SESSION['warning'] = "Tidak ada data yang terhapus";
        }
    } else {
        throw new Exception("Gagal menghapus data: " . $connt->error);
    }
    
} catch(Exception $e) {
    $_SESSION['error'] = $e->getMessage();
} finally {
    header("Location: index.php");
    exit();
}
?>