<?php
session_start();
include '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $konfirmasi_password = trim($_POST['konfirmasi_password']);

    if ($password !== $konfirmasi_password) {
        $_SESSION['register_error'] = "Konfirmasi password tidak sesuai!";
        header("Location: sign_up.php");
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah email sudah terdaftar
    $stmt_cek = $connt->prepare("SELECT email FROM user WHERE email = ?");
    $stmt_cek->bind_param("s", $email);
    $stmt_cek->execute();
    $stmt_cek->store_result();

    if ($stmt_cek->num_rows > 0) {
        $_SESSION['register_error'] = "Email sudah terdaftar!";
        $stmt_cek->close();
        header("Location: sign_up.php");
        exit;
    }
    $stmt_cek->close();
    
    $stmt_insert = $connt->prepare("INSERT INTO user (nama, email, password) VALUES (?, ?, ?)");
    if ($stmt_insert) {
        $stmt_insert->bind_param("sss", $nama, $email, $hashed_password);
        if ($stmt_insert->execute()) {
            $_SESSION['register_success'] = "Pendaftaran berhasil! Silakan login.";
            header("Location: sign_in.php");
            exit;
        } else {
            $_SESSION['register_error'] = "Terjadi kesalahan saat mendaftar.";
            header("Location: sign_up.php");
            exit;
        }
        $stmt_insert->close();
    } else {
        $_SESSION['register_error'] = "Terjadi kesalahan pada query.";
        header("Location: sign_up.php");
        exit;
    }

    $connt->close();
}
?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
        body {
            background-image: url(../images/sepintas.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
        }
        .card {
            border-radius: 1rem;
            background-color: rgba(255, 255, 255, 0.95); /* Biar transparan sedikit */
            padding-bottom: 50%;
        }
        .form-icon {
            position: absolute;
            left: 15px;
            top: 10px;
            color: #aaa;
        }
        .form-control {
            padding-left: 5 px;
        }
    </style>
<body class="bg-light" style="padding-bottom: 15%;">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow" style="width: 70%; max-width: 400px; top: 100px;">
            <h3 class="text-center mb-3">Daftar</h3>
            <?php
            if (isset($_SESSION['register_error'])) {
                echo '<div class="alert alert-danger" role="alert">' . $_SESSION['register_error'] . '</div>';
                unset($_SESSION['register_error']);
            }
            ?>
            <form method="post">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" id="nama" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" required>
                </div>
                <div class="mb-3">
                    <label for="konfirmasi_password" class="form-label">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" class="form-control" id="konfirmasi_password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Daftar</button>
                <p class="mt-3 text-center">Sudah punya akun? <a href="sign_in.php">Masuk</a></p>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>