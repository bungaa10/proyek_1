<?php
// include "template/header.php";

$halaman = isset($_GET['halaman']) ? $_GET['halaman'] : 'home';

switch ($halaman) {
    case 'home':
        include "home.php";
        break;
    case 'menu':
        include "menu.php";
        break;
    case 'chekout':
        include "cekout.php";
        break;
    case 'kontak':
        include "kontak.php";
        break;
    case 'about_us':
       include "about_us.php";
       break;
    case 'sign_in':
        include "sign_in.php";
        break;
    case 'sign_up':
        include "sign_up.php";
        break;
    default:
        include "home.php";
        break;
    // case 'kategori':
    //     include "kategori.php";
    //     break;
    include 'template/footer.php';
}

?>