<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion" style="background-color: #1e1e2f;">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <!-- Dashboard -->
                <a class="nav-link active mt-5" href="index.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                    Phoniex Admin
                </a>

                <!-- Categories -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseCategories" aria-expanded="false">
                    <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                    Category
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseCategories" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="add-category.php">Add Category</a>
                        <a class="nav-link" href="view-category.php">View Category</a>
                    </nav>
                </div>

                <!-- Products -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseProducts" aria-expanded="false">
                    <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>
                    Products
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseProducts" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="add-product.php">Add Product</a>
                        <a class="nav-link" href="view-product.php">View Products</a>
                    </nav>
                </div>

                <!-- Customers -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseCustomers" aria-expanded="false">
                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                    Customers
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseCustomers" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="view-customer.php">View Customer</a>
                        <a class="nav-link" href="customer-details.php">Customer Details</a>
                    </nav>
                </div>

                <!-- Orders -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseOrders" aria-expanded="false">
                    <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                    Orders
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseOrders" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="pending-orders.php">Pending Orders</a>
                        <a class="nav-link" href="completed-orders.php">Completed Orders</a>
                        <a class="nav-link" href="view-orders.php">View Orders</a>
                    </nav>
                </div>

                <!-- Delivery -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseDelivery" aria-expanded="false">
                    <div class="sb-nav-link-icon"><i class="fas fa-truck"></i></div>
                    Delivery
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseDelivery" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="track-delivery.php">Track Delivery</a>
                        <a class="nav-link" href="delivery-settings.php">Delivery Settings</a>
                    </nav>
                </div>

            

                <!-- Payment Gateway -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePaymentGateway" aria-expanded="false">
                    <div class="sb-nav-link-icon"><i class="fas fa-credit-card"></i></div>
                    Payment Gateway
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapsePaymentGateway" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="add-payment-gateway.php">Add Gateway</a>
                        <a class="nav-link" href="manage-payment-gateway.php">Manage Gateways</a>
                        <a class="nav-link" href="payment-settings.php">Payment Settings</a>
                    </nav>
                </div>

                <!-- Settings -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseSettings" aria-expanded="false">
                    <div class="sb-nav-link-icon"><i class="fas fa-cog"></i></div>
                    Settings
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseSettings" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="site-settings.php">Site Settings</a>
                        <a class="nav-link" href="email-settings.php">Email Settings</a>
                    </nav>
                </div>

                <!-- Profile -->
                <a class="nav-link" href="profile.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                    Profile
                </a>

                <!-- Logout -->
                <a class="nav-link" href="logout.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                    Logout
                </a>
            </div>
        </div>

        <!-- User Footer -->
        <div class="sb-sidenav-footer d-flex align-items-center justify-content-between px-3 py-2" style="background: #2c2c3e;">
            <div class="d-flex align-items-center">
                <img src="images/user.jpg" alt="User" width="32" height="32" class="rounded-circle me-2">
                <div class="text-white small">
                    <?php if (isset($_SESSION['auth_user'])): ?>
                        <?= htmlspecialchars($_SESSION['auth_user']['user_name']) ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="dropdown">
                <a href="#" class="text-white dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-chevron-down"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
</div>
