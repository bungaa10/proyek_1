<?php
session_start();
include '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if (!$connt) {
        die("Koneksi gagal: " . $connt->connect_error);
    }
    $stmt = $connt->prepare("SELECT * FROM user WHERE email = ?");
    if (!$stmt) {
        die("Query error: " . $connt->error);
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            if (!empty($_SESSION['cekout_pending'])) {
                unset($_SESSION['cekout_pending']);
                header("Location: cekout.php");
            } else {
                header("Location: cekout.php");
            }
            exit;
        } else {
            $_SESSION['login_error'] = "Password salah!";
            header("Location: sign_in.php");
            exit;
        }
    } else {
        $_SESSION['login_error'] = "Email tidak ditemukan!";
        header("Location: sign_up.php");
        exit;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
        body {
            background-image: url(../images/sepintas.jpg);
        }
        .card {
            border-radius: 1rem;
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
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow" style="width: 100%; max-width: 400px;">
            <h3 class="text-center mb-3">Masuk</h3>
            <?php
            if (isset($_SESSION['login_error'])) {
                echo '<div class="alert alert-danger" role="alert">' . $_SESSION['login_error'] . '</div>';
                unset($_SESSION['login_error']);
            }
            if (isset($_SESSION['register_success'])) {
                echo '<div class="alert alert-success" role="alert">' . $_SESSION['register_success'] . '</div>';
                unset($_SESSION['register_success']);
            }
            ?>
            <form method="post">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
                <p class="mt-3 text-center">Belum punya akun? <a href="sign_up.php">Daftar</a></p>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>