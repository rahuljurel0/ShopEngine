<?php
session_start();
include("../admin/config/connect.php");
require("./razorpay/Razorpay.php");

use Razorpay\Api\Api;

if (!isset($_SESSION['customer_id']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$customer = $con->query("SELECT * FROM customers WHERE customer_id = $customer_id")->fetch_assoc();

$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['selling_price'] * $item['quantity'];
}
$tax = $subtotal * 0.1;
$shipping = 50;
$total = $subtotal + $tax + $shipping;
$_SESSION['cart_total'] = $total;

$numeric_order_id = time();

// Razorpay API keys
$api_key = "rzp_test_RAY5zgmUbMr1BR";
$api_secret = "t8w67rwxTD84KslHtaBYB30q";
$api = new Api($api_key, $api_secret);

try {
    $order = $api->order->create([
        'receipt' => strval($numeric_order_id),
        'amount' => intval(round($total * 100)),
        'currency' => 'INR',
        'payment_capture' => 1
    ]);

    $_SESSION['razorpay_order_id'] = $order['id'];
} catch (Exception $e) {
    die("Razorpay error: " . $e->getMessage());
}

include("./includes/header.php");
?>

<div class="checkout-page py-5">
    <div class="container">
        <h3>Checkout</h3>

        <div class="shipping-box mb-3">
            <h5>Shipping Details <a href="shipping.php" class="edit-btn">Edit</a></h5>
            <p><strong>Name:</strong> <?= htmlspecialchars($customer['Customer_name']) ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($customer['address'] . ', ' . $customer['city'] . ', ' . $customer['state'] . ', ' . $customer['country'] . ' - ' . $customer['postal_code']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($customer['phone']) ?></p>
        </div>

        <div class="order-summary mb-3">
            <h5>Order Summary</h5>
            <p>Subtotal: ₹<?= number_format($subtotal, 2) ?></p>
            <p>Tax (10%): ₹<?= number_format($tax, 2) ?></p>
            <p>Shipping: ₹<?= number_format($shipping, 2) ?></p>
            <hr>
            <p><strong>Total: ₹<?= number_format($total, 2) ?></strong></p>
        </div>

        <button id="pay" class="btn btn-primary">Pay with Razorpay</button>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $("#pay").click(function() {
            var options = {
                "key": "<?= $api_key ?>",
                "amount": <?= intval(round($total * 100)) ?>,
                "currency": "INR",
                "name": "Phoenix",
                "description": "Order Payment",
                "order_id": "<?= $order['id'] ?>",
                "handler": function(response) {
                    $.post("place-order.php", {
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_signature: response.razorpay_signature
                    }, function(result) {
                        if (result === "success") {
                            // Redirect to success page with order ID
                            window.location.href = "order-success.php?order_id=" + "<?= $numeric_order_id ?>";
                        } else {
                            alert("Payment verification failed: " + result);
                        }
                    });
                },
                "prefill": {
                    "name": "<?= htmlspecialchars($customer['Customer_name']) ?>",
                    "email": "<?= htmlspecialchars($customer['email']) ?>",
                    "contact": "<?= htmlspecialchars($customer['phone']) ?>"
                },
                "theme": {
                    "color": "#3399cc"
                }
            };
            var rzp = new Razorpay(options);
            rzp.open();
            rzp.on('payment.failed', function(response) {
                alert("Payment failed: " + response.error.description);
            });
        });
    });
</script>

<?php include("./includes/footer.php"); ?>