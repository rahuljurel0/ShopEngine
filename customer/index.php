<?php
session_start();
include("./includes/header.php");
include("../admin/config/connect.php");
?>

<?php if (!isset($_SESSION['auth_user'])): ?>
    <style>
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .popup-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            position: relative;
            animation: fadeInUp 0.4s ease;
        }

        .popup-container .close-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            background: transparent;
            border: none;
            font-size: 20px;
            cursor: pointer;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="popup-overlay" id="loginPopup">
        <div class="popup-container">
            <button class="close-btn" onclick="closePopup()">&times;</button>
            <form action="login-code.php" method="POST">
                <h4 class="mb-4"><i class="fa fa-user mr-1"></i> Login</h4>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="form-group">
                    <button class="btn w-100" name="user-login">Login</button>
                </div>
                <p>Don't have an account?
                    <a href="javascript:void(0)" onclick="openRegister()">Register</a>
                </p>
            </form>
        </div>
    </div>

    <div class="popup-overlay" id="registerPopup" style="display:none;">
        <div class="popup-container">
            <button class="close-btn" onclick="closePopup()">&times;</button>
            <form action="register-code.php" method="POST" enctype="multipart/form-data">
                <h4 class="mb-4"><i class="fa fa-user mr-1"></i> Register</h4>

                <div class="grid-2 gap-10">
                    <div class="form-group ">
                        <label>Name:</label>
                        <input type="text" name="name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Password:</label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <div class="grid-2 gap-10">
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label>Phone:</label>
                        <input type="tel" name="phone" placeholder="Enter your phone" required>
                    </div>
                </div>

                <div class="form-group ">
                    <label>Gender:</label>
                    <select name="gender" required>
                        <option value="">Select gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Profile Image:</label>
                    <input type="file" name="profile_image">
                </div>

                <div class="form-group mb-3">
                    <button type="submit" class="btn w-100" name="User_register">Register</button>
                </div>

                <p class="text-center">Already have an account?
                    <a href="javascript:void(0)" onclick="openLogin()">Login</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        function closePopup() {
            document.getElementById("loginPopup").style.display = "none";
            document.getElementById("registerPopup").style.display = "none";
        }

        function openRegister() {
            document.getElementById("loginPopup").style.display = "none";
            document.getElementById("registerPopup").style.display = "flex";
        }

        function openLogin() {
            document.getElementById("registerPopup").style.display = "none";
            document.getElementById("loginPopup").style.display = "flex";
        }
    </script>
<?php endif; ?>


<!-- category section start here -->
<div class="category-section">
    <div class="container">
        <div class="category-slider">
            <?php
            $query = "SELECT * FROM categories";
            $query_run = mysqli_query($con, $query);

            if (mysqli_num_rows($query_run) > 0) {
                foreach ($query_run as $category) {
            ?>
                    <div class="category-box">
                        <img src="../uploads/<?= $category['category_image'] ?>" alt="">
                        <span><?= $category['category_name'] ?></span>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</div>
<!-- category section end here -->


<!-- banner-section start here -->
<section class="banner-section">
    <div class="container">
        <div class="banner-wrapper relative">
            <div class=" banner-1" style="background-image: url(./images/banner-2.png);"></div>
            <div class=" banner-2" style="background-image: url(./images/banner-1.png);"></div>
            <div class="banner-text">
                <h1>Whooping <span class="gradient-text">60%</span> Off</h1>
                <h4>on everyday items</h4>
                <a href="#" class="btn">Shop Now</a>
            </div>
        </div>
        <div class="promo-row flex space-between">
            <div class="common-banner promo-col banner-gift w-50" style="background-image: url(./images/banner-3.png);">
                <div class="banner-content text-center">
                    <h3>Get <span class="text-gradient">10% Off</span> on gift items</h3>
                    <a href="#" class="btn mt-2">buy now</a>
                </div>
            </div>
            <div class="common-banner promo-col banner-electronics w-50" style="background-image: url(./images/banner-4.png);">
                <div class="banner-content flex space-between">
                    <div class="text-content">
                        <h3> MI 11 Pro</h3>
                        <h5>Best in the market</h5>
                        <a href="#" class="btn mt-2">buy Now</a>
                    </div>
                    <div class="thumbnail-banner">
                        <img src="./images/banner-5.png" alt="Electronics Icon">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- banner-section end here -->

<!-- top-deal-section start here -->
<div class="top-deal-section w-100 py-5">
    <div class="container">
        <div class="row flex space-between">
            <div class="col-left">
                <div class="common-heading flex space-between align-center">
                    <h4>
                        <i class="fa-solid fa-bolt mr-1"></i>Top Deals today<i class="fa-solid fa-bolt ml-1"></i>
                    </h4>
                    <h5 class="btn">explore now <i class="fa fa-angle-right"></i></h5>
                </div>

                <div class="top-deal-wrapper">
                    <?php
                    $product_query = "SELECT * FROM products";
                    $product_query_run = mysqli_query($con, $product_query);

                    if (mysqli_num_rows($product_query_run) > 0) {
                        foreach ($product_query_run as $product) {
                    ?>
                            <a href="product-detail.php?product_id=<?= $product['product_id'] ?>">
                                <div class="product-card">
                                    <img src="../uploads/<?= $product['image'] ?>" alt="">
                                    <div class="product-details">
                                        <p class="product-title"><?= $product['product_title'] ?></p>
                                        <div class="rating">
                                            <ul class="flex">
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star-o"></i></li>
                                            </ul>
                                        </div>
                                        <div class="price flex">
                                            <div class="regular-price"><?= $product['regular_price'] ?></div>
                                            <div class="selling-price"><?= $product['selling_price'] ?></div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                    <?php
                        }
                    } else {
                        echo "<p>No products found.</p>";
                    }
                    ?>
                </div>
            </div>

            <div class="col-right">
                <picture>
                    <source media="(max-width: 992px)" srcset="./images/banner-6.png">
                    <img src="./images/sale.png" alt="Sale Banner">
                </picture>
            </div>
        </div>
    </div>
</div>
<!-- top-deal-section end here -->

<!-- top-electronic-section start here -->
<div class="top-electronic-section w-100 py-5">
    <div class="container">
        <div class="common-heading flex space-between align-center mb-3">
            <h4><i class="fa-solid fa-bolt mr-1"></i>Top Electronics <i class="fa-solid fa-bolt ml-1"></i></h4>
            <h5 class="btn">explore now <i class="fa fa-angle-right"></i></h5>
        </div>
        <div class="electronic-wrapper">
            <?php
            $product_query = "SELECT * FROM products";
            $product_query_run = mysqli_query($con, $product_query);

            if (mysqli_num_rows($product_query_run) > 0) {
                foreach ($product_query_run as $product) {
            ?>
                    <a href="product-detail.php?product_id=<?= $product['product_id'] ?>">
                        <div class="product-card">
                            <img src="../uploads/<?= $product['image'] ?>" alt="">
                            <div class="product-details">
                                <p class="product-title"><?= $product['product_title'] ?></p>
                                <div class="rating">
                                    <ul class="flex">
                                        <li><i class="fa fa-star"></i></li>
                                        <li><i class="fa fa-star"></i></li>
                                        <li><i class="fa fa-star"></i></li>
                                        <li><i class="fa fa-star"></i></li>
                                        <li><i class="fa fa-star-o"></i></li>
                                    </ul>
                                </div>
                                <div class="price flex">
                                    <div class="regular-price"><?= $product['regular_price'] ?></div>
                                    <div class="selling-price"><?= $product['selling_price'] ?></div>
                                </div>
                            </div>
                        </div>
                    </a>
            <?php
                }
            } else {
                echo "<p>No products found.</p>";
            }
            ?>
        </div>
    </div>
</div>
<!-- top-electronic-section end here -->

<!-- best-offer-section start here -->
<div class="best-offer-section w-100 py-5">
    <div class="container">
        <div class="common-heading flex space-between align-center mb-3">
            <h4><i class="fa-solid fa-bolt mr-1"></i>Best Offers <i class="fa-solid fa-bolt ml-1"></i></h4>
            <h5 class="btn">view all deals <i class="fa fa-angle-right"></i></h5>
        </div>
        <div class="electronic-wrapper">
            <?php
            $product_query = "SELECT * FROM products";
            $product_query_run = mysqli_query($con, $product_query);

            if (mysqli_num_rows($product_query_run) > 0) {
                foreach ($product_query_run as $product) {
            ?>
                    <a href="product-detail.php?product_id=<?= $product['product_id'] ?>">
                        <div class="product-card">
                            <img src="../uploads/<?= $product['image'] ?>" alt="">
                            <div class="product-details">
                                <p class="product-title"><?= $product['product_title'] ?></p>
                                <div class="rating">
                                    <ul class="flex">
                                        <li><i class="fa fa-star"></i></li>
                                        <li><i class="fa fa-star"></i></li>
                                        <li><i class="fa fa-star"></i></li>
                                        <li><i class="fa fa-star"></i></li>
                                        <li><i class="fa fa-star-o"></i></li>
                                    </ul>
                                </div>
                                <div class="price flex">
                                    <div class="regular-price"><?= $product['regular_price'] ?></div>
                                    <div class="selling-price"><?= $product['selling_price'] ?></div>
                                </div>
                            </div>
                        </div>
                    </a>
            <?php
                }
            } else {
                echo "<p>No products found.</p>";
            }
            ?>
        </div>
    </div>
</div>
<!-- best-offer-section end here -->

<!--customer-experience section start here -->
<div class="customer-experience w-100 py-5">
    <div class="container">
        <div class="row flex space-between align-center">
            <div class="col w-50">
                <img src="./images/customer-experience.png" alt="">
            </div>
            <div class="col w-50">
                <h6>Want to have the <b>ultimate customer experience?</b></h6>
                <h3>Become a <span>member</span> today!</h3>
                <div class="btn">sign up!</div>
            </div>
        </div>
    </div>
</div>
<!--customer-experience section end here -->

<?php include("./includes/footer.php"); ?>