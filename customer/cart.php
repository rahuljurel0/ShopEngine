<?php
session_start();
include("../admin/config/connect.php");

$subtotal = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $subtotal += $item['selling_price'] * $item['quantity'];
    }
}

$discount = 0;
$tax = $subtotal * 0.1;
$shipping = 50;
$total = $subtotal - $discount + $tax + $shipping;
?>

<?php include("./includes/header.php"); ?>

<div class="cart-page py-5">
    <div class="container">
        <h3>Your Cart</h3>
        <?php if (isset($_SESSION['cart_msg'])): ?>
            <div class="alert alert-success"><?= $_SESSION['cart_msg']; unset($_SESSION['cart_msg']); ?></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['cart'])): ?>
            <div class="cart-items">
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="cart-item">
                        <div class="cart-img">
                            <img src="../uploads/<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                        </div>
                        <div class="cart-details">
                            <h4 class="product-title"><?= $item['name'] ?></h4>
                            <p class="price">Price: ₹<?= number_format($item['selling_price'], 2) ?></p>
                            <div class="quantity-control">
                                <form method="POST" action="update-cart.php">
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <button type="submit" name="decrease" class="btn-counter">-</button>
                                    <span class="quantity"><?= $item['quantity'] ?></span>
                                    <button type="submit" name="increase" class="btn-counter">+</button>
                                </form>
                                <a href="remove-cart.php?product_id=<?= $item['id'] ?>" class="btn-remove">Remove</a>
                            </div>
                        </div>
                        <div class="cart-subtotal">
                            ₹<?= number_format($item['selling_price'] * $item['quantity'], 2) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>

        <div class="cart-summary">
            <h5 class="mb-3">Order Summary</h5>
            <div class="summary-item">
                <h6>Subtotal:</h6>
                <span>₹<?= number_format($subtotal, 2) ?></span>
            </div>
            <div class="summary-item">
                <h6>Discount:</h6>
                <span>₹<?= number_format($discount, 2) ?></span>
            </div>
            <div class="summary-item">
                <h6>Tax (10%):</h6>
                <span>₹<?= number_format($tax, 2) ?></span>
            </div>
            <div class="summary-item">
                <h6>Shipping:</h6>
                <span>₹<?= number_format($shipping, 2) ?></span>
            </div>
            <hr>
            <div class="summary-item total">
                <h6>Total:</h6>
                <span>₹<?= number_format($total, 2) ?></span>
            </div>
            <a href="shipping.php" class="btn btn-primary mt-3">Proceed to Shipping</a>
        </div>
    </div>
</div>

<?php include("./includes/footer.php"); ?>