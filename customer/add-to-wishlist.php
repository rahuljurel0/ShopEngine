<?php
session_start();
include("../admin/config/connect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    if ($product_id > 0) {
        $query = "SELECT product_id, product_title, selling_price, image FROM products WHERE product_id = $product_id LIMIT 1";
        $result = mysqli_query($con, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $product = mysqli_fetch_assoc($result);

            if (!isset($_SESSION['wishlist'])) {
                $_SESSION['wishlist'] = [];
            }

            if (!isset($_SESSION['wishlist'][$product_id])) {
                $_SESSION['wishlist'][$product_id] = [
                    'id' => $product['product_id'],
                    'name' => $product['product_title'],
                    'selling_price' => $product['selling_price'],
                    'image' => $product['image']
                ];
                $_SESSION['wishlist_msg'] = "Product added to wishlist!";
                
            } else {
                $_SESSION['wishlist_msg'] = "Product already in wishlist!";
            }
        } else {
            $_SESSION['wishlist_msg'] = "Product not found!";
        }
    } else {
        $_SESSION['wishlist_msg'] = "Invalid product ID!";
    }
} else {
    $_SESSION['wishlist_msg'] = "Invalid request!";
}

header("Location: wishlist.php");
exit;
?>