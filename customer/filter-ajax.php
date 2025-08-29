<?php
include("../admin/config/connect.php");

$where = [];

if (!empty($_POST['availability'])) {
    $where[] = $_POST['availability'] == 'in-stock' ? "stock > 0" : "stock = 0";
}

if (!empty($_POST['color']) && is_array($_POST['color'])) {
    $colors = array_map(function($c) use ($con){ return mysqli_real_escape_string($con, $c); }, $_POST['color']);
    $where[] = "color IN ('" . implode("','", $colors) . "')";
}

if (!empty($_POST['brand']) && is_array($_POST['brand'])) {
    $brands = array_map(function($b) use ($con){ return mysqli_real_escape_string($con, $b); }, $_POST['brand']);
    $where[] = "brand IN ('" . implode("','", $brands) . "')";
}

if (!empty($_POST['price'])) {
    switch($_POST['price']){
        case 'under-50': $where[] = "selling_price < 50"; break;
        case '50-200': $where[] = "selling_price BETWEEN 50 AND 200"; break;
        case '200-500': $where[] = "selling_price BETWEEN 200 AND 500"; break;
        case 'over-500': $where[] = "selling_price > 500"; break;
    }
}

$query = "SELECT * FROM products";
if(!empty($where)) $query .= " WHERE " . implode(" AND ", $where);

$result = mysqli_query($con, $query);

if(mysqli_num_rows($result) > 0){
    while($product = mysqli_fetch_assoc($result)){
        ?>
        <a href="product-detail.php?product_id=<?= $product['product_id'] ?>">
            <div class="product-card">
                <img src="../uploads/<?= $product['image'] ?>" alt="">
                <div class="product-details">
                    <p class="product-title"><?= $product['product_title'] ?></p>
                    <div class="price flex">
                        <div class="regular-price"><?= $product['regular_price'] ?></div>
                        <div class="selling-price"><?= $product['selling_price'] ?></div>
                    </div>
                </div>
            </div>
        </a>
        <?php
    }
}else{
    echo "<p>No products found.</p>";
}
?>
