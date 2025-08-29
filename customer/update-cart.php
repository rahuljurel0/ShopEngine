<?php
session_start();
include("../admin/config/connect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    if (isset($_SESSION['cart'][$product_id])) {
        $stock_query = "SELECT stock FROM products WHERE product_id = $product_id";
        $stock_result = mysqli_query($con, $stock_query);
        
        if ($stock_result && mysqli_num_rows($stock_result) > 0) {
            $stock_data = mysqli_fetch_assoc($stock_result);
            $stock = intval($stock_data['stock']);

            if (isset($_POST['increase']) && $_SESSION['cart'][$product_id]['quantity'] < $stock) {
                $_SESSION['cart'][$product_id]['quantity']++;
                $_SESSION['cart_msg'] = "Product quantity increased!";
            } else if (isset($_POST['decrease']) && $_SESSION['cart'][$product_id]['quantity'] > 1) {
                $_SESSION['cart'][$product_id]['quantity']--;
                $_SESSION['cart_msg'] = "Product quantity decreased!";
            } else {
                $_SESSION['cart_msg'] = "Quantity limit reached!";
            }
        } else {
            $_SESSION['cart_msg'] = "Product stock not found!";
        }
    } else {
        $_SESSION['cart_msg'] = "Product not found in cart!";
    }
} else {
    $_SESSION['cart_msg'] = "Invalid request!";
}

header("Location: cart.php");
exit;
?>