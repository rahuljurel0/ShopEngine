<?php
session_start();

$product_id = isset($_GET['product_id']) ? $_GET['product_id']: 0;

if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
    unset($_SESSION['cart'][$product_id]);
    $_SESSION['cart_msg'] = "Product removed from cart!";
} else {
    $_SESSION['cart_msg'] = "Product not found in cart!";
}

header("Location: cart.php");
exit;
?>