<?php
session_start();
include("./includes/header.php");
include("../admin/config/connect.php");
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $query = "SELECT * FROM products WHERE product_id = $product_id LIMIT 1";
    $query_run = mysqli_query($con, $query);

    if (mysqli_num_rows($query_run) > 0) {
        $product = mysqli_fetch_assoc($query_run);
    } else {
        echo "<h2>Product not found!</h2>";
        include("./includes/footer.php");
        exit;
    }
} else {
    echo "<h2>No product selected!</h2>";
    include("./includes/footer.php");
    exit;
}
?>

<div class="product-detail-page py-5 w-100">
    <section class="product-detail-section">
        <div class="container">
            <div class="row flex space-between align-center">
                <div class="col-left">
                    <img src="../uploads/<?= $product['image'] ?>" alt="<?= $product['product_title'] ?>">

                </div>

                <div class="col-right">
                    <ul class="rating-box flex">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <li><i class="fa <?= $i <= 4 ? 'fa-star' : 'fa-star-o' ?>"></i></li>
                        <?php endfor; ?>
                    </ul>

                    <h3><?= $product['product_title'] ?></h3>

                    <div class="price-details flex align-center">
                        <h3>$<?= number_format($product['selling_price'], 2) ?></h3>
                        <h5><del>$<?= number_format($product['regular_price'], 2) ?></del></h5>
                    </div>

                    <div class="short-disc">
                        <?= !empty($product['short_description']) ? $product['short_description'] : "No short description available."; ?>
                    </div>

                   <div class="btn-box flex space-between mt-3">
                        <form method="POST" action="add-to-wishlist.php" class="w-100 mb-2">
                            <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                            <button type="submit" class="wishlist-btn w-100">
                                <i class="fa fa-heart mr-1"></i> Add to Wishlist
                            </button>
                        </form>

                        <form method="POST" action="add-to-cart.php" class="w-100">
                            <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn add-cart-btn w-100">
                                <i class="fa fa-shopping-cart mr-1"></i> Add to Cart
                            </button>
                        </form>
                    </div>


                </div>
            </div>
        </div>
    </section>

    <section class="more-product-info py-5 w-100">
        <div class="container">
            <h5 class="description">Description</h5>
            <p>
                <?= !empty($product['long_description']) ? $product['long_description'] : "No detailed description available."; ?>
            </p>
        </div>
    </section>

    <section class="similar-product-section w-100 py-5">
        <div class="container">
            <h4>Similar Products</h4>
            <div class="similar-product-wrapper flex space-between">
                <?php
                $cat_id = $product['category_id'];
                $similar_query = "SELECT * FROM products WHERE category_id = $cat_id AND product_id != $product_id LIMIT 8";
                $similar_run = mysqli_query($con, $similar_query);

                if (mysqli_num_rows($similar_run) > 0) {
                    while ($similar = mysqli_fetch_assoc($similar_run)) {
                ?>
                        <a href="product-detail.php?product_id=<?= $similar['product_id'] ?>">
                            <div class="product-card">
                                <img src="../uploads/<?= $similar['image'] ?>" alt="<?= $similar['product_title'] ?>">
                                <div class="product-details">
                                    <p class="product-title"><?= $similar['product_title'] ?></p>
                                    <div class="price flex">
                                        <div class="regular-price">$<?= number_format($similar['regular_price'], 2) ?></div>
                                        <div class="selling-price">$<?= number_format($similar['selling_price'], 2) ?></div>
                                    </div>
                                </div>
                            </div>
                        </a>
                <?php
                    }
                } else {
                    echo "<p>No similar products found.</p>";
                }
                ?>
            </div>
        </div>
    </section>
</div>


<?php include("./includes/footer.php"); ?>