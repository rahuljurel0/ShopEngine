<?php
include("./config/connect.php");
include("./include/header.php");
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Orders</h4>


    <div class="card mt-4 shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h5 class="mb-0">Customer Orders</h5>
            <input type="text" id="searchInput" class="form-control w-25" placeholder="Search orders...">
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>ORDER</th>
                            <th>TOTAL</th>
                            <th>PAYMENT STATUS</th>
                            <th>FULFILLMENT STATUS</th>
                            <th>DELIVERY TYPE</th>
                            <th>DATE</th>
                        </tr>
                    </thead>
                    <tbody id="customerTable">
                        <?php
                        $order_query = "SELECT * FROM orders ORDER BY created_at DESC";
                        $order_query_run = mysqli_query($con, $order_query);

                        if (mysqli_num_rows($order_query_run) > 0) {
                            while ($order = mysqli_fetch_assoc($order_query_run)) {
                                $payment_class = $order['payment_status'] == 'PAID' ? 'badge bg-success' : ($order['payment_status'] == 'PENDING' ? 'badge bg-warning text-dark' : ($order['payment_status'] == 'CANCELLED' ? 'badge bg-secondary' : 'badge bg-danger'));
                                $fulfillment_class = $order['fulfillment_status'] == 'ORDER FULFILLED' ? 'badge bg-success' : ($order['fulfillment_status'] == 'READY TO PICKUP' ? 'badge bg-info text-dark' : ($order['fulfillment_status'] == 'ORDER CANCELLED' ? 'badge bg-secondary' : 'badge bg-danger'));
                        ?>
                                <tr>
                                    <td>#<?= $order['order_id'] ?></td>
                                    <td>$<?= $order['total_amount'] ?></td>
                                    <td><span class="<?= $payment_class ?>"><?= $order['payment_status'] ?></span></td>
                                    <td><span class="<?= $fulfillment_class ?>"><?= $order['fulfillment_status'] ?></span></td>
                                    <td><?= $order['delivery_type'] ?></td>
                                    <td><?= date("M d, h:i A", strtotime($order['created_at'])) ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>No orders found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white text-center">
            <nav>
                <ul class="pagination justify-content-center mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#customerTable tr');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
        });
    });
</script>

<style>
    table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.35em 0.6em;
        border-radius: 0.35rem;
    }
</style>