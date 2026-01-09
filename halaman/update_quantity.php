<?php
session_start();

if(isset($_GET['index']) && isset($_GET['change'])) {
    $index = $_GET['index'];
    $change = intval($_GET['change']);
    
    if(isset($_SESSION['cart'][$index])) {
        $_SESSION['cart'][$index]['quantity'] += $change;
        
        if($_SESSION['cart'][$index]['quantity'] < 1) {
            unset($_SESSION['cart'][$index]);
        }
        
        echo json_encode(['success' => true, 'newQuantity' => $_SESSION['cart'][$index]['quantity'] ?? 0]);
        exit();
    }
}

echo json_encode(['success' => false]);
