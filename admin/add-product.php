<?php
include("./config/connect.php");
include("./include/header.php");
?>

<div class="container-fluid px-4">
    <div class="row mt-4">
        <div class="col-lg-10 offset-lg-1 col-md-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 d-flex justify-content-between align-items-center">
                        Add a New Product
                        <a href="view-product.php" class="btn btn-light btn-sm">View Products</a>
                    </h4>
                </div>
                <div class="card-body">
                    <?php
                    $query = "SELECT * FROM categories";
                    $quer_run = mysqli_query($con, $query);
                    ?>
                    <form action="code.php" method="POST" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Product Title</label>
                                <input type="text" name="product_title" class="form-control" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php while ($category = mysqli_fetch_assoc($quer_run)) { ?>
                                        <option value="<?= $category['id'] ?>"><?= $category['category_name'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Short Description</label>
                                <textarea name="short_description" class="form-control" rows="3" required></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Long Description</label>
                                <textarea name="long_description" class="form-control" rows="3" required></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Regular Price ($)</label>
                                <input type="number" name="regular_price" class="form-control" step="0.01" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Selling Price ($)</label>
                                <input type="number" name="selling_price" class="form-control" step="0.01" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Stock</label>
                                <input type="number" name="stock" class="form-control" min="0" value="0" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Status</label><br>
                                <input type="checkbox" name="status" value="1" checked> Active
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Product Image</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>

                            <div class="col-12 d-grid">
                                <button type="submit" name="add_product" class="btn btn-success">Add Product</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("./include/footer.php"); ?>
<?php include("./include/script.php"); ?>
