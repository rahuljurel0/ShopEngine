<?php
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phoenix - Ecommerce</title>

    <!-- google font cdn link -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- slick slider cdn  -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- aos cdn css link -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- Swiper's CSS -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>

<!-- header section start here -->
<header>
    <div class="container">
        <div class="header-top flex space-between align-center">
            <div class="logo flex align-center">
                <img src="images/logo.png" alt="Phoenix Logo">
                <a href="index.php"><span>Phoenix</span></a>
            </div>
            <form action="search.php" method="GET" class="search-form">
                <input type="search" name="q" placeholder="Search for products...">
                <button type="submit" class="search-btn"><i class="fa fa-search"></i></button>
            </form>

            <div class="social-info">
                <ul class="flex align-center">
                    <li>
                        <i class="fa fa-sun" id="darkModeToggle"></i>
                    </li>

                    <li class="cart-wrapper">
                        <a href="cart.php" class="cart-link">
                            <i class="fa fa-shopping-cart"></i>
                            <span class="cart-count"><?php echo $cart_count; ?></span>
                        </a>
                    </li>
                    <li class="notification-wrapper">
                        <a href="notification.php">
                            <i class="fa fa-bell"></i>
                            <span class="notification-count">5</span>
                        </a>
                    </li>

                    <li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <div class="dropdown">
                                <a href="profile.php">
                                    <i class="fa fa-user"></i> <?= htmlspecialchars($_SESSION['user_name']); ?>
                                </a>
                                <div class="dropdown-content">
                                    <a href="profile.php">Profile</a>
                                    <a href="logout.php">Logout</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <a href="javascript:void(0)" onclick="document.getElementById('loginPopup').style.display='flex'">
                                <i class="fa fa-user"></i> Login / Signup
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <nav>
        <div class="container flex space-between">
            <div class="categorys-menu ">
                <i class="fa fa-bars"></i>
                <span>Categories</span>
                <div class="category-menu-list">
                    <div class="category-lists grid-3 gap-20">
                        <div class="category-list">
                            <h5><i class="fa fa-tv"></i> Electronics</h5>
                            <ul>
                                <li>Computers & Tablets</li>
                                <li>Phones & Accessories</li>
                                <li>Cameras</li>
                                <li>Smart Home</li>
                            </ul>
                        </div>
                        <div class="category-list">
                            <h5><i class="fa fa-tshirt"></i> Fashion</h5>
                            <ul>
                                <li>Women</li>
                                <li>Men</li>
                                <li>Shoes</li>
                                <li>Jewelry</li>
                            </ul>
                        </div>
                        <div class="category-list">
                            <h5><i class="fa fa-gem"></i> Collectibles</h5>
                            <ul>
                                <li>Art</li>
                                <li>Antiques</li>
                                <li>Sports Memorabilia</li>
                                <li>Coins</li>
                            </ul>
                        </div>
                    </div>
                    <div class="see-all text-right"> <a href="categories.php">See all Categories →</a> </div>
                </div>
            </div>
            <ul class="nav-menu flex space-between">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="products-filter.php">Products</a></li>
                <li><a href="shipping.php">Shipping Info</a></li>
                <li><a href="store.php">Store</a></li>
                <li><a href="checkout.php">Checkout</a></li>
                <li><a href="invoice.php">Invoice</a></li>
            </ul>
            <div class="menu-toggle" id="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
</header>

