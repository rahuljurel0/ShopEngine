<?php
include("./include/header.php");
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">Add Category</h4>
    <div class="card mt-4">
        <div class="card-header">
            <h5>Add New Category
                <a href="view-category.php" class="btn btn-danger float-end">View Categories</a>
            </h5>
        </div>
        <div class="card-body">
            <form action="code.php" method="POST" enctype="multipart/form-data" id="categoryForm">
              <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="category_name" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Category Image</label>
                    <input type="file" name="category_image" class="form-control" required accept="image/*">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <input type="checkbox" name="status" value="1"> Active
                </div>

                <div class="col-md-6 mb-3">
                    <button type="submit" name="add_category" class="btn btn-primary">Save Category</button>
                </div>
              </div>
            </form>
        </div>
    </div>
</div>

<?php include("./include/footer.php"); ?>
<?php include("./include/script.php"); ?>