<?php
session_start();
include("./includes/header.php");
include("../admin/config/connect.php");
?>

<div class="wishlist-box w-100 py-5">
    <div class="container">
        <h3 class="mb-4">Your Wishlist</h3>

        <?php if (isset($_SESSION['wishlist_msg'])): ?>
            <div class="alert alert-success mb-4">
                <?= $_SESSION['wishlist_msg']; ?>
            </div>
            <?php unset($_SESSION['wishlist_msg']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['wishlist'])): ?>
            <div class="wishlist-items">
                <?php foreach ($_SESSION['wishlist'] as $product): ?>
                    <div class="wishlist-item">
                        <img src="../uploads/<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                        <div class="product-info">
                            <h4><?= $product['name'] ?></h4>
                            <p>₹<?= number_format($product['selling_price'], 2) ?></p>
                        </div>
                        <div class="actions">
                            <form method="POST" action="add-to-cart.php" class="w-100">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn add-cart-btn w-100">
                                    <i class="fa fa-shopping-cart mr-1"></i> Add to Cart
                                </button>
                            </form>
                            <a href="remove-wishlist.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-danger">Remove</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-wishlist">
                <p>Your wishlist is empty</p>
                <a href="products-filter.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include("./includes/footer.php"); ?>