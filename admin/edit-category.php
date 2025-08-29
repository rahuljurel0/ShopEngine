<?php
include("./config/connect.php");
include("./include/header.php");
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Edit Category</h4>
    <div class="card mt-4">
        <div class="card-header">
            <h5>Edit Category
                <a href="view-category.php" class="btn btn-danger float-end">View Categories</a>
            </h5>
        </div>
        <div class="card-body">

            <?php
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $query = "SELECT * FROM categories WHERE id='$id' LIMIT 1";
                $query_run = mysqli_query($con, $query);

                if (mysqli_num_rows($query_run) > 0) {
                    $row = mysqli_fetch_assoc($query_run);
            ?>

            <form action="code.php" method="POST" enctype="multipart/form-data" id="categoryForm">
                <input type="hidden" name="category_id" value="<?= $row['id'] ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="category_name" value="<?= $row['category_name']?>" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Current Image</label><br>
                        <img src="../uploads/<?= $row['category_image'] ?>" width="100" alt="Category Image">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Change Image</label>
                        <input type="file" name="category_image" class="form-control" accept="image/*">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Status</label><br>
                        <input type="checkbox" name="status" value="1" <?= $row['status'] == '1' ? 'checked' : '' ?>> Active
                    </div>

                    <div class="col-md-6 mb-3">
                        <button type="submit" name="update_category" class="btn btn-primary">Update Category</button>
                    </div>
                </div>
            </form>

            <?php
                } else {
                    echo "<h5>No Category Found with ID $id</h5>";
                }
            } else {
                echo "<h5>No ID Provided</h5>";
            }
            ?>

        </div>
    </div>
</div>

<?php include("./include/footer.php"); ?>
<?php include("./include/script.php"); ?>
