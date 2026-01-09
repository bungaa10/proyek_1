<?php 
session_start();
include '../config/koneksi.php';

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama = mysqli_real_escape_string($connt, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($connt, $_POST['deskripsi']);
    $harga = (float)$_POST['harga'];
    $gambar = $_FILES['gambar'];

    // Validasi input
    if(empty($nama)) $errors[] = "Nama menu harus diisi";
    if(empty($deskripsi)) $errors[] = "Deskripsi harus diisi";
    if($harga <= 0) $errors[] = "Harga tidak valid";
    
    // Proses gambar
    $upload_ok = true;
    $nama_file = '';
    
    if($gambar['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($gambar['name'], PATHINFO_EXTENSION));
        $nama_file = uniqid() . '.' . $ext;
        $target_dir = __DIR__ . '/../images/';
        
        // Buat folder jika belum ada
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $target_path = $target_dir . $nama_file;

        // Validasi ekstensi
        if(!in_array($ext, $allowed)) {
            $errors[] = "Hanya boleh upload JPG/JPEG/PNG";
            $upload_ok = false;
        }

        // Validasi ukuran
        if($gambar['size'] > 2000000) {
            $errors[] = "Ukuran file maksimal 2MB";
            $upload_ok = false;
        }
        
        // Coba upload
        if($upload_ok && !move_uploaded_file($gambar['tmp_name'], $target_path)) {
            $errors[] = "Gagal mengupload gambar";
            $upload_ok = false;
        }
        
    } else {
        $errors[] = "Harap pilih gambar";
        $upload_ok = false;
    }

    // Jika semua validasi lolos
    if(empty($errors) && $upload_ok) {
        $stmt = $connt->prepare("INSERT INTO menu_baru (nama, deskripsi, harga, gambar) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $nama, $deskripsi, $harga, $nama_file);
        
        if($stmt->execute()) {
            $_SESSION['success'] = "Menu berhasil ditambahkan!";
            header("Location: index.php");
            exit();
        } else {
            $errors[] = "Gagal menyimpan data: " . $connt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .card-header {
            border-radius: 15px 15px 0 0 !important;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0"><i class="fas fa-utensils me-2"></i>Tambah Menu Baru</h2>
        </div>
        <div class="card-body">
            <?php if(!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach($errors as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Menu</label>
                    <input type="text" 
                           name="nama" 
                           class="form-control"
                           placeholder="Contoh: Nasi Goreng Special"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Deskripsi</label>
                    <textarea name="deskripsi" 
                              class="form-control" 
                              rows="3"
                              placeholder="Deskripsikan menu secara detail"
                              required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" 
                               name="harga" 
                               class="form-control"
                               placeholder="Contoh: 25000"
                               min="1000" 
                               step="500"
                               required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Gambar Menu</label>
                    <input type="file" 
                           name="gambar" 
                           class="form-control"
                           accept="image/*"
                           required>
                    <small class="form-text text-muted">
                        Format: JPG, PNG (Maks 2MB)
                    </small>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>
</body>
</html>