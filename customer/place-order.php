<?php
session_start();
include("../admin/config/connect.php");
require("./razorpay/Razorpay.php");

use Razorpay\Api\Api;

$api_key = "rzp_test_RAY5zgmUbMr1BR";
$api_secret = "t8w67rwxTD84KslHtaBYB30q";
$api = new Api($api_key, $api_secret);

if (!isset($_SESSION['customer_id'], $_SESSION['cart'], $_SESSION['razorpay_order_id'], $_SESSION['cart_total'])) {
    die("Invalid access - Session data missing");
}

$customer_id = $_SESSION['customer_id'];
$amount = $_SESSION['cart_total'];
$razorpay_order_id_session = $_SESSION['razorpay_order_id'];

if (isset($_POST['razorpay_payment_id'], $_POST['razorpay_order_id'], $_POST['razorpay_signature'])) {

    $razorpay_payment_id = $_POST['razorpay_payment_id'];
    $razorpay_order_id   = $_POST['razorpay_order_id'];
    $razorpay_signature  = $_POST['razorpay_signature'];

    if ($razorpay_order_id !== $razorpay_order_id_session) {
        echo "Order ID mismatch";
        exit();
    }

    try {
        $api->utility->verifyPaymentSignature([
            'razorpay_order_id' => $razorpay_order_id,
            'razorpay_payment_id' => $razorpay_payment_id,
            'razorpay_signature' => $razorpay_signature
        ]);

        $internal_order_id = "ORD" . time() . rand(100, 999);
        
        $cust = $con->query("SELECT * FROM customers WHERE customer_id=$customer_id")->fetch_assoc();
        $shipping_address = mysqli_real_escape_string($con, $cust['address'] . ', ' . $cust['city'] . ', ' . $cust['state'] . ', ' . $cust['country'] . ' - ' . $cust['postal_code']);

        $insert_order = "INSERT INTO orders 
            (order_id, razorpay_order_id, customer_id, total_amount, payment_status,fulfillment_status, delivery_type, shipping_address, created_at) 
            VALUES 
            ('$internal_order_id', '$razorpay_order_id', '$customer_id', '$amount', 'PAID', 'Processing', 'PROCESSING', 'Home Delivery', '$shipping_address', NOW())";

        if (mysqli_query($con, $insert_order)) {

            foreach ($_SESSION['cart'] as $item) {
                if (isset($item['product_id'])) {
                    $product_id = $item['product_id'];
                    $quantity   = isset($item['quantity']) ? $item['quantity'] : 1;
                    $price      = isset($item['selling_price']) ? $item['selling_price'] : 0;

                    $insert_item = "INSERT INTO order_items (order_id, product_id, quantity, price)
                                    VALUES ('$internal_order_id', '$product_id', '$quantity', '$price')";
                    $insert_item_run = mysqli_query($con, $insert_item);

                    if ($insert_item_run) {
                        $update_stock = "UPDATE products SET stock = stock - $quantity WHERE product_id = $product_id";
                        mysqli_query($con, $update_stock);
                    } else {
                        echo "Order item insert error: " . mysqli_error($con);
                    }
                }
            }
            $_SESSION['last_order_id'] = $internal_order_id;
            
            unset($_SESSION['cart'], $_SESSION['cart_total'], $_SESSION['razorpay_order_id']);
            
            echo "success";
            exit();

        } else {
            echo "DB Error: " . mysqli_error($con);
            exit();
        }

    } catch (Exception $e) {
        echo "Payment verification failed: " . $e->getMessage();
        exit();
    }
} else {
    echo "Payment data not received";
    exit();
}
?>