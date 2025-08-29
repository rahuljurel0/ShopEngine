<?php
include("./config/connect.php");
include("./include/header.php");
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Products</h4>

    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Manage Products</h5>
            <a href="add-product.php" class="btn btn-primary">Add Product</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Id</th>
                            <th>Category ID</th>
                            <th>Product Title</th>
                            <th>Image</th>
                            <th>Selling Price</th>
                            <th>Status</th>
                            <th>Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM products";
                        $query_run = mysqli_query($con, $query);

                        if (mysqli_num_rows($query_run) > 0) {
                            foreach ($query_run as $row) {
                        ?>
                                <tr>
                                    <td><?= $row['product_id'] ?></td>
                                    <td><?= $row['category_id'] ?></td>
                                    <td><?= $row['product_title'] ?></td>
                                    <td>
                                        <img src="../uploads/<?= $row['image'] ?>" width="80" style="object-fit:cover;">
                                    </td>
                                    <td><?= $row['selling_price'] ?></td>
                                    <td>
                                        <span class="badge <?= $row['status'] == 1 ? 'bg-success' : 'bg-secondary' ?>">
                                            <?= $row['status'] == 1 ? 'Active' : 'Inactive' ?>
                                        </span>
                                    </td>
                                    <td><?= $row['stock'] ?></td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="edit-product.php?product_id=<?= $row['product_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="code.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                <input type="hidden" name="row_id" value="<?= $row['product_id']; ?>">
                                                <button type="submit" name="delete_product" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='8'>No products found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include("./include/footer.php"); ?>
<?php include("./include/script.php"); ?>
