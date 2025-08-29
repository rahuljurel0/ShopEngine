<?php
include("./config/connect.php");
include("./include/header.php");

if (!isset($_GET['product_id'])) {
    $_SESSION['message'] = "No Product ID Provided";
    header("Location: view-product.php");
    exit();
}

$product_id = intval($_GET['product_id']);
$product_query = mysqli_query($con, "SELECT * FROM products WHERE product_id='$product_id' LIMIT 1");

if (mysqli_num_rows($product_query) == 0) {
    $_SESSION['message'] = "Product not found";
    header("Location: view-product.php");
    exit();
}

$row = mysqli_fetch_assoc($product_query);
$cat_query = mysqli_query($con, "SELECT * FROM categories");
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Edit Product</h4>
    <div class="card mt-4">
        <div class="card-header">
            <h5>Edit Product
                <a href="view-product.php" class="btn btn-danger float-end">View Products</a>
            </h5>
        </div>
        <div class="card-body">
            <form action="code.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                <div class="row g-3">

                    <div class="col-md-12">
                        <label class="form-label">Product Title</label>
                        <input type="text" name="product_title" class="form-control" value="<?= $row['product_title'] ?>" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php while ($category = mysqli_fetch_assoc($cat_query)) { ?>
                                <option value="<?= $category['id'] ?>" <?= $row['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                    <?= $category['category_name'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Short Description</label>
                        <textarea name="short_description" class="form-control" rows="3" required><?= $row['short_description'] ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Long Description</label>
                        <textarea name="long_description" class="form-control" rows="3" required><?= $row['long_description'] ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Regular Price ($)</label>
                        <input type="number" name="regular_price" class="form-control" step="0.01" value="<?= $row['regular_price'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Selling Price ($)</label>
                        <input type="number" name="selling_price" class="form-control" step="0.01" value="<?= $row['selling_price'] ?>" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Product Image</label><br>
                        <?php if (!empty($row['image'])) { ?>
                            <img src="../uploads/<?= $row['image'] ?>" width="100" class="mb-2">
                        <?php } ?>
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">Leave blank to keep existing image</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" min="0" value="<?= $row['stock'] ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label><br>
                        <input type="checkbox" name="status" value="1" <?= $row['status'] == 1 ? 'checked' : '' ?>> Active
                    </div>

                    <div class="col-12 d-grid">
                        <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

<?php include("./include/footer.php"); ?>
<?php include("./include/script.php"); ?>
