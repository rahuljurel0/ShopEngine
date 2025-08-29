<?php
include("./includes/header.php");
include("../admin/config/connect.php");

if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    die("Order ID is missing");
}
$order_id = mysqli_real_escape_string($con, $_GET['order_id']);

$order_query = "
    SELECT o.*, 
           c.Customer_name, c.email, c.phone, 
           c.address, c.city, c.state, c.postal_code, c.country 
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    WHERE o.order_id = '$order_id'
    LIMIT 1
";
$order_result = mysqli_query($con, $order_query);
if (!$order_result || mysqli_num_rows($order_result) == 0) {
    die("Order not found");
}
$order = mysqli_fetch_assoc($order_result);

$items_query = "
    SELECT oi.*, p.product_title, p.selling_price 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = '$order_id'
";
$items_result = mysqli_query($con, $items_query);
?>

<div class="invoice-page py-5 w-100" id="print-invoice">
    <div class="container">
        <div class="invoice-heading flex space-between align-center">
            <h4>Invoice</h4>
            <button onclick="printInvoice('print-invoice')" class="btn btn-primary">
                <i class="fa fa-print mr-1"></i> Print
            </button>
        </div>

        <div  class="invoice-details mt-3 row">
            <div class="col-md-3">
                <p><strong>Invoice No:</strong> #<?= $order['order_id']; ?></p>
                <p><strong>Invoice Date:</strong> <?= date("d-m-Y", strtotime($order['created_at'])); ?></p>
                <p><strong>Order No:</strong> <?= $order['order_id']; ?></p>
                <p><strong>Order Date:</strong> <?= date("d-m-Y", strtotime($order['created_at'])); ?></p>
            </div>
            <div class="col-md-3">
                <p><strong>Sold By:</strong> PhoenixMart</p>
                <p>36 Greendown Road, California, USA</p>
                <p><strong>GST Reg No:</strong> IX9878123TC</p>
                <p><strong>PAN No:</strong> XVCJ963782008</p>
            </div>
            <div class="col-md-3">
                <p><strong>Billing Address:</strong></p>
                <p><?= $order['Customer_name']; ?></p>
                <p><?= $order['address']; ?>, <?= $order['city']; ?>, <?= $order['state']; ?> - <?= $order['postal_code']; ?></p>
                <p><?= $order['email']; ?></p>
                <p><?= $order['phone']; ?></p>
            </div>
            <div class="col-md-3">
                <p><strong>Shipping Address:</strong></p>
                <p><?= $order['Customer_name']; ?></p>
                <p><?= $order['shipping_address']; ?></p>
                <p><?= $order['email']; ?></p>
                <p><?= $order['phone']; ?></p>
            </div>
        </div>

        <div class="table-responsive mt-4">
            <table class="table table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>SL NO.</th>
                        <th>Products</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sl = 1;
                    $subtotal = 0;
                    while ($item = mysqli_fetch_assoc($items_result)):
                        $line_total = $item['quantity'] * $item['selling_price'];
                        $subtotal += $line_total;
                    ?>
                        <tr>
                            <td><?= $sl++; ?></td>
                            <td><?= $item['product_title']; ?></td>
                            <td><?= $item['quantity']; ?></td>
                            <td>₹<?= number_format($item['selling_price'], 2); ?></td>
                            <td>₹<?= number_format($line_total, 2); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right">Subtotal</td>
                        <td>₹<?= number_format($subtotal, 2); ?></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-right">Shipping Cost</td>
                        <td>₹<?= number_format(($order['delivery_type'] === "Home Delivery") ? 50 : 0, 2); ?></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-right"><strong>Grand Total</strong></td>
                        <td><strong>₹<?= number_format($order['total_amount'], 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php include("./includes/footer.php"); ?>