<?php
session_start();
include("../admin/config/connect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    if ($product_id > 0) {
        $query = "SELECT product_id, product_title, selling_price, image, stock 
                  FROM products 
                  WHERE product_id = $product_id 
                  LIMIT 1";
        $result = mysqli_query($con, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $product = mysqli_fetch_assoc($result);

            // अगर cart session नहीं बना है तो initialize करो
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            // अगर product पहले से cart में है तो quantity बढ़ाओ
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += 1;

                if ($_SESSION['cart'][$product_id]['quantity'] > $product['stock']) {
                    $_SESSION['cart'][$product_id]['quantity'] = $product['stock'];
                    $_SESSION['cart_msg'] = "Maximum stock limit reached!";
                } else {
                    $_SESSION['cart_msg'] = "Product quantity increased in cart!";
                }
            } else {
                $_SESSION['cart'][$product_id] = [
                    'id' => $product['product_id'],
                    'name' => $product['product_title'],
                    'selling_price' => $product['selling_price'],
                    'image' => $product['image'],
                    'quantity' => 1
                ];
                $_SESSION['cart_msg'] = "Product added to cart!";
            }

            header("Location: cart.php");
            exit;

        } else {
            $_SESSION['cart_msg'] = "Product not found!";
            header("Location: cart.php");
            exit;
        }
    } else {
        $_SESSION['cart_msg'] = "Invalid product ID!";
        header("Location: cart.php");
        exit;
    }
} else {
    $_SESSION['cart_msg'] = "Invalid request!";
    header("Location: cart.php");
    exit;
}
?>
