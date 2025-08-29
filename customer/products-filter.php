<?php
include("./includes/header.php");
include("../admin/config/connect.php");
?>

<div class="product-filter-page w-100 py-5">
    <div class="container">
        <div class="product-filter-row flex space-between">


            <div class="filter-box ">
                <div class="filter-menu mb-3"><i class="fa-solid fa-bars mr-1"></i><span>Filter</span></div>
                <div class="filter-item">
                    <button class="filter-header"><span>Availability</span><i class="fa fa-angle-down"></i></button>
                    <ul class="filter-options">
                        <li><input type="checkbox" class="filter" name="availability" value="in-stock" id="in-stock"><label for="in-stock">In Stock</label></li>
                        <li><input type="checkbox" class="filter" name="availability" value="out-of-stock" id="out-of-stock"><label for="out-of-stock">Out of Stock</label></li>
                    </ul>
                </div>

                <div class="filter-item">
                    <button class="filter-header"><span>Color family</span><i class="fa fa-angle-down"></i></button>
                    <ul class="filter-options">
                        <li><input type="checkbox" class="filter" name="color" value="Black" id="black"><label for="black">Black</label></li>
                        <li><input type="checkbox" class="filter" name="color" value="White" id="white"><label for="white">White</label></li>
                        <li><input type="checkbox" class="filter" name="color" value="Blue" id="blue"><label for="blue">Blue</label></li>
                        <li><input type="checkbox" class="filter" name="color" value="Red" id="red"><label for="red">Red</label></li>
                    </ul>
                </div>

                <div class="filter-item">
                    <button class="filter-header"><span>Brands</span><i class="fa fa-angle-down"></i></button>
                    <ul class="filter-options">
                        <li><input type="checkbox" class="filter" name="brand" value="Apple" id="apple"><label for="apple">Apple</label></li>
                        <li><input type="checkbox" class="filter" name="brand" value="Samsung" id="samsung"><label for="samsung">Samsung</label></li>
                        <li><input type="checkbox" class="filter" name="brand" value="Sony" id="sony"><label for="sony">Sony</label></li>
                        <li><input type="checkbox" class="filter" name="brand" value="Xiaomi" id="xiaomi"><label for="xiaomi">Xiaomi</label></li>
                    </ul>
                </div>

                <div class="filter-item">
                    <button class="filter-header"><span>Price range</span><i class="fa fa-angle-down"></i></button>
                    <ul class="filter-options">
                        <li><input type="radio" class="filter" name="price" value="under-50" id="under-50"><label for="under-50">Under $50</label></li>
                        <li><input type="radio" class="filter" name="price" value="50-200" id="50-200"><label for="50-200">$50 – $200</label></li>
                        <li><input type="radio" class="filter" name="price" value="200-500" id="200-500"><label for="200-500">$200 – $500</label></li>
                        <li><input type="radio" class="filter" name="price" value="over-500" id="over-500"><label for="over-500">Over $500</label></li>
                    </ul>
                </div>

            </div>

            <div class="filter-product grid-4 gap-30" id="filter-results">
                <?php
                $product_query = "SELECT * FROM products ORDER BY product_id DESC LIMIT 8";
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
</div>

<?php include("./includes/footer.php") ?>