<?php
session_start();
include '../config/koneksi.php';

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Validasi ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID menu tidak valid";
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];
$stmt = $connt->prepare("SELECT * FROM menu_baru WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0) {
    $_SESSION['error'] = "Menu tidak ditemukan";
    header("Location: index.php");
    exit();
}

$data = $result->fetch_assoc();

// Proses Update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];
    
    // Ambil dan sanitasi data
    $nama = mysqli_real_escape_string($connt, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($connt, $_POST['deskripsi']);
    $harga = (float)$_POST['harga'];
    $gambar = $data['gambar'];

    // Validasi
    if(empty($nama)) $errors[] = "Nama menu harus diisi";
    if(empty($deskripsi)) $errors[] = "Deskripsi harus diisi";
    if($harga <= 0) $errors[] = "Harga tidak valid";

    // Proses gambar
    if($_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $upload_dir = __DIR__ . '/../images/';
        
        // Validasi file
        if(!in_array($ext, $allowed)) {
            $errors[] = "Format file tidak didukung (Hanya JPG/JPEG/PNG)";
        }
        
        if($_FILES['gambar']['size'] > 2000000) {
            $errors[] = "Ukuran file maksimal 2MB";
        }
        
        if(empty($errors)) {
            $new_filename = uniqid() . '.' . $ext;
            $target_path = $upload_dir . $new_filename;
            
            if(move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
                // Hapus gambar lama jika bukan default
                if($gambar !== 'default.jpg') {
                    @unlink($upload_dir . $gambar);
                }
                $gambar = $new_filename;
            }
        }
    }

    if(empty($errors)) {
        $stmt = $connt->prepare("UPDATE menu_baru SET nama=?, deskripsi=?, harga=?, gambar=? WHERE id=?");
        $stmt->bind_param("ssdsi", $nama, $deskripsi, $harga, $gambar, $id);
        
        if($stmt->execute()) {
            $_SESSION['success'] = "Menu berhasil diperbarui!";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error'] = "Gagal update data: " . $connt->error;
        }
    } else {
        $_SESSION['error'] = implode("<br>", $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .preview-img {
            max-width: 200px;
            height: auto;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Menu</h3>
                </div>
                <div class="card-body">
                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Menu</label>
                            <input type="text" 
                                   name="nama" 
                                   class="form-control"
                                   value="<?= htmlspecialchars($data['nama']) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" 
                                      class="form-control" 
                                      rows="3"
                                      required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" 
                                       name="harga" 
                                       class="form-control"
                                       value="<?= $data['harga'] ?>"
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
                                   accept="image/*">
                            <small class="form-text text-muted">
                                Biarkan kosong jika tidak ingin mengubah gambar
                            </small>
                            <?php if($data['gambar']): ?>
                                <div class="mt-3">
                                    <img src="../images/<?= $data['gambar'] ?>" 
                                         class="preview-img"
                                         alt="Preview Gambar">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>
</body>
</html>