<?php
include("./config/connect.php");
include("./include/header.php");
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Customers</h4>

    <div class="card mt-4 shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h5 class="mb-0">View Customers</h5>
            <input type="text" id="searchInput" class="form-control w-25" placeholder="Search...">
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th></th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>State</th>
                            <th>Postal Code</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody id="customerTable">
                        <?php
                        $customer_query = "SELECT * FROM customers";
                        $customer_query_run = mysqli_query($con, $customer_query);

                        if (mysqli_num_rows($customer_query_run) > 0) {
                            while ($customer = mysqli_fetch_assoc($customer_query_run)) {
                                $avatar = "https://ui-avatars.com/api/?name=" . urlencode($customer['Customer_name']);
                        ?>
                                <tr>
                                    <td><img src="<?= $avatar ?>" alt="avatar" class="rounded-circle" width="35" height="35"></td>
                                    <td><?= $customer['customer_id'] ?></td>
                                    <td><?= $customer['Customer_name'] ?></td>
                                    <td><?= $customer['email'] ?></td>
                                    <td><?= $customer['phone'] ?></td>
                                    <td><?= $customer['state'] ?></td>
                                    <td><?= $customer['postal_code'] ?></td>
                                    <td><?= $customer['status'] ?></td>
                                    <td><?= $customer['created_at'] ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='12' class='text-center'>No customers found</td></tr>";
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
    .table th, .table td {
        vertical-align: middle;
    }
</style>
