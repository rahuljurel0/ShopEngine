<?php
session_start();
include("../admin/config/connect.php");

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$page_title = "Order History";
include("./includes/header.php");

$order_query = "SELECT * FROM orders WHERE customer_id = $customer_id ORDER BY created_at DESC";
$order_result = mysqli_query($con, $order_query);
?>

<div class="order-history py-5">
    <div class="container">
        <h2 class="mb-4">Your Order History</h2>

        <?php if (mysqli_num_rows($order_result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = mysqli_fetch_assoc($order_result)): 
                            $status_class = $order['fulfillment_status'] == 'Delivered' ? 'bg-success' : 
                                         ($order['fulfillment_status'] == 'Processing' ? 'bg-warning' : 
                                         ($order['fulfillment_status'] == 'Cancelled' ? 'bg-danger' : 'bg-info'));
                            
                            $payment_class = $order['payment_status'] == 'Paid' ? 'bg-success' : 'bg-danger';
                        ?>
                            <tr>
                                <td>#<?= $order['order_id'] ?></td>
                                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                <td>₹<?= number_format($order['total_amount'], 2) ?></td>
                                <td><span class="badge <?= $status_class ?>"><?= $order['fulfillment_status'] ?></span></td>
                                <td><span class="badge <?= $payment_class ?>"><?= $order['payment_status'] ?></span></td>
                                <td>
                                    <a href="invoice.php?order_id=<?= $order['order_id'] ?>" class="btn btn-sm btn-info">
                                        View Invoice
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
                    <h4>No Orders Yet</h4>
                    <p class="text-muted">You haven't placed any orders yet.</p>
                    <a href="products.php" class="btn btn-primary">Start Shopping</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include("./includes/footer.php"); ?>