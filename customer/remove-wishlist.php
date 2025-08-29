<?php
session_start();

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id > 0 && isset($_SESSION['wishlist'][$product_id])) {
    unset($_SESSION['wishlist'][$product_id]);
    $_SESSION['wishlist_msg'] = "Product removed from wishlist!";
} else {
    $_SESSION['wishlist_msg'] = "Product not found in wishlist!";
}

header("Location: wishlist.php");
exit;
?>