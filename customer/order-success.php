<?php
session_start();

if (!isset($_SESSION['customer_id']) || !isset($_GET['order_id'])) {
    header("Location: login.php");
    exit();
}

include("../admin/config/connect.php");
$order_id = $_GET['order_id'];
$order_query = "SELECT * FROM orders WHERE order_id = '$order_id'";
$order_result = mysqli_query($con, $order_query);
$order = mysqli_fetch_assoc($order_result);



$page_title = "Order Success";
include("./includes/header.php");
?>

<div class="success-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="success-icon mb-4">
                    <svg width="100" height="100" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM10 17L5 12L6.41 10.59L10 14.17L17.59 6.58L19 8L10 17Z" fill="#28a745" />
                    </svg>
                </div>

                <h1 class="text-success mb-3">Order Placed Successfully!</h1>
                <p class="lead mb-4">Thank you for your purchase. Your order has been confirmed and will be processed shortly.</p>


                <div class="action-buttons">
                    <a href="invoice.php?order_id=<?= $order['order_id'] ?>" class="btn btn-sm btn-info">
                        View Invoice
                    </a>
                    <a href="order-history.php" class="btn btn-primary me-3">
                        <i class="fas fa-list"></i> View Order History
                    </a>
                    <a href="products-filter.php" class="btn btn-outline-primary">
                        <i class="fas fa-shopping-bag"></i> Continue Shopping
                    </a>
                </div>

                <div class="support-info mt-5">
                    <h5>Need Help?</h5>
                    <p>If you have any questions about your order, please contact our support team.</p>
                    <div class="contact-details">
                        <p><i class="fas fa-phone"></i> Support: +91-XXXXXX-XXXX</p>
                        <p><i class="fas fa-envelope"></i> Email: support@phoenix.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("./includes/footer.php"); ?>