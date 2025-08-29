<?php 
include("./config/connect.php"); 
include("./include/header.php"); 
?>  

<main class="bg-light min-vh-100 py-4">
    <div class="container-fluid px-4">
        <h1 class="mb-4 text-dark">Phoenix Dashboard</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Home / Dashboard</li>
        </ol>

        <div class="row g-4">
            <!-- Customers Card -->
            <div class="col-xl-3 col-md-6">
                <div class="card shadow-sm border-0 text-white" style="background: linear-gradient(135deg, #ff512f, #dd2476);">
                    <div class="card-body d-flex align-items-center">
                        <?php
                        $customerQuery = "SELECT COUNT(*) as total FROM customers";
                        $customerResult = mysqli_query($con, $customerQuery);
                        $customerData = mysqli_fetch_assoc($customerResult);
                        $totalCustomers = $customerData['total'];
                        ?>
                        <div class="rounded-circle bg-white text-dark p-3 me-3">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Customers</h6>
                            <p class="mb-0">Total: <?= $totalCustomers ?></p>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 text-end text-white">
                        <a class="small text-white" href="view-customers.php">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Products Card -->
            <div class="col-xl-3 col-md-6">
                <div class="card shadow-sm border-0 text-white" style="background: linear-gradient(135deg, #00c851, #007e33);">
                    <div class="card-body d-flex align-items-center">
                        <?php
                        $productQuery = "SELECT COUNT(*) as total FROM products";
                        $productResult = mysqli_query($con, $productQuery);
                        $productData = mysqli_fetch_assoc($productResult);
                        $totalProducts = $productData['total'];
                        ?>
                        <div class="rounded-circle bg-white text-dark p-3 me-3">
                            <i class="fas fa-box fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Products</h6>
                            <p class="mb-0">Available: <?= $totalProducts ?></p>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 text-end text-white">
                        <a class="small text-white" href="view-products.php">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>


            <div class="col-xl-3 col-md-6">
                <div class="card shadow-sm border-0 text-white" style="background: linear-gradient(135deg, #6a11cb, #2575fc);">
                    <div class="card-body d-flex align-items-center">
                        
                        <div class="rounded-circle bg-white text-dark p-3 me-3">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Orders</h6>
                            <p class="mb-0">Pending: 87</p>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 text-end text-white">
                        <a class="small text-white" href="pending-orders.php">Manage Orders <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>


            <div class="col-xl-3 col-md-6">
                <div class="card shadow-sm border-0 text-white" style="background: linear-gradient(135deg, #f7971e, #ffd200);">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-white text-dark p-3 me-3">
                            <i class="fas fa-file-invoice-dollar fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Invoices</h6>
                            <p class="mb-0">This Month: 154</p>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 text-end text-white">
                        <a class="small text-white" href="invoice-list.php">View Invoices <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

        </div>


        <div class="mt-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-2"></i> Sales Overview
                </div>
                <div class="card-body">
                    <canvas id="salesChart" width="100%" height="40"></canvas>
                </div>
            </div>
        </div>

    </div>
</main>


<?php
include("./include/footer.php");
include("./include/script.php");
?>