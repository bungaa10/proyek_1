<?php
session_start();

// Contoh login statis (ganti dengan logika database Anda)
$valid_user = " ";
$valid_pass = " ";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === $valid_user && $password === $valid_pass) {
    $_SESSION['username'] = $username;
    header("Location: cekout.php");
    exit();
} else {
    echo "<script>alert('Username atau password salah!'); window.location='sign-in.php';</script>";
    exit();
}
?>