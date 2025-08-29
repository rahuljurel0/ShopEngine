<?php
include("./config/connect.php");

// ===================== Add_category ==========================

if (isset($_POST['add_category'])) {
    $category_name   = $_POST['category_name'];
    $status   = isset($_POST['status']) ? 1 : 0;

    $category_image = $_FILES['category_image']['name'];
    $category_image_tmp  = $_FILES['category_image']['tmp_name'];
    $category_image_path = "../uploads/" . $category_image;

    if (move_uploaded_file($category_image_tmp, $category_image_path)) {
        $category_query = "INSERT INTO categories (category_name,category_image , status)   
              VALUES ('$category_name', '$category_image', '$status')";

        $category_query_run = mysqli_query($con, $category_query);

        if ($category_query_run) {
            $_SESSION['message'] = "Faculty added successfully";
            header("Location: view-category.php");
            exit();
        } else {
            $_SESSION['message'] = "Something went wrong!";
            header("Location: add-category.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "Image upload failed!";
        header("Location: add-category.php");
        exit();
    }
}

// ===================== update_category ================================

if (isset($_POST['update_category'])) {
    $category_id = $_POST['category_id'];
    $category_name = $_POST['category_name'];
    $status = isset($_POST['status']) ? 1 : 0;

    if (!empty($_FILES['category_image']['name'])) {
        $category_image = $_FILES['category_image']['name'];
        $category_image_tmp = $_FILES['category_image']['tmp_name'];
        $category_image_path = "../uploads/" . $category_image;

        if (move_uploaded_file($category_image_tmp, $category_image_path)) {
            $query = "UPDATE categories SET category_name='$category_name', 
                        category_image='$category_image', status='$status' WHERE id='$category_id'";
        } else {
            $_SESSION['message'] = "Image upload failed!";
            header("Location: edit-category.php?id=$category_id");
            exit();
        }
    } else {
        $query = "UPDATE categories SET category_name='$category_name', status='$status' WHERE id='$category_id'";
    }

    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Category updated successfully";
        header("Location: view-category.php");
        exit();
    } else {
        $_SESSION['message'] = "Something went wrong!";
        header("Location: edit-category.php?id=$category_id");
        exit();
    }
}

// ============================ delete category =======================

if (isset($_POST['delete_category'])) {
    $category_id =  $_POST['row_id'];

    $query_delete = "DELETE FROM categories WHERE id = '$category_id'";
    $query_delete_run = mysqli_query($con, $query_delete);

    if ($query_delete_run) {
        $_SESSION['message'] = "Category deleted successfully";
    } else {
        $_SESSION['message'] = "Something went wrong!";
    }

    header("Location: view-category.php");
    exit();
}



// ============================ Add Product ==================
if (isset($_POST['add_product'])) {
    $product_title = mysqli_real_escape_string($con, $_POST['product_title']);
    $category_id = intval($_POST['category_id']);
    $short_description = mysqli_real_escape_string($con, $_POST['short_description']);
    $long_description = mysqli_real_escape_string($con, $_POST['long_description']);
    $regular_price = floatval($_POST['regular_price']);
    $selling_price = floatval($_POST['selling_price']);
    $stock = intval($_POST['stock']);
    $status = isset($_POST['status']) ? 1 : 0;

    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_path = "../uploads/" . basename($image);

    if (move_uploaded_file($image_tmp, $image_path)) {
        $insert_query = "INSERT INTO products (product_title, category_id, image, short_description, long_description, regular_price, selling_price, stock, status) 
        VALUES ('$product_title', '$category_id', '$image', '$short_description', '$long_description', '$regular_price', '$selling_price', '$stock', '$status')";
        $insert_query_run = mysqli_query($con, $insert_query);

        $_SESSION['message'] = $insert_query_run ? "Product added successfully." : "Failed to insert product.";
        header("Location: view-product.php");
        exit();
    } else {
        $_SESSION['message'] = "Image upload failed!";
        header("Location: add-product.php");
        exit();
    }
}

// ============================ Update Product ==================
if (isset($_POST['update_product'])) {
    $product_id = intval($_POST['product_id']);
    $product_title = mysqli_real_escape_string($con, $_POST['product_title']);
    $category_id = intval($_POST['category_id']);
    $short_description = mysqli_real_escape_string($con, $_POST['short_description']);
    $long_description = mysqli_real_escape_string($con, $_POST['long_description']);
    $regular_price = floatval($_POST['regular_price']);
    $selling_price = floatval($_POST['selling_price']);
    $stock = intval($_POST['stock']);
    $status = isset($_POST['status']) ? 1 : 0;

    $update_fields = "product_title='$product_title', category_id='$category_id', short_description='$short_description', long_description='$long_description', regular_price='$regular_price', selling_price='$selling_price', stock='$stock', status='$status'";

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_path = "../uploads/" . basename($image);
        if (move_uploaded_file($image_tmp, $image_path)) {
            $update_fields .= ", image='$image'";
        } else {
            $_SESSION['message'] = "Image upload failed!";
            header("Location: edit-product.php?product_id=$product_id");
            exit();
        }
    }

    $query = "UPDATE products SET $update_fields WHERE product_id='$product_id'";
    $query_run = mysqli_query($con, $query);
    $_SESSION['message'] = $query_run ? "Product updated successfully." : "Failed to update product.";
    header("Location: view-product.php");
    exit();
}

// ============================ Delete Product ==================
if (isset($_POST['delete_product'])) {
    $product_id = intval($_POST['row_id']);
    $img_query = mysqli_query($con, "SELECT image FROM products WHERE product_id='$product_id'");
    if ($img_query && mysqli_num_rows($img_query) > 0) {
        $img_row = mysqli_fetch_assoc($img_query);
        if (!empty($img_row['image']) && file_exists("../uploads/" . $img_row['image'])) {
            unlink("../uploads/" . $img_row['image']);
        }
    }

    $query_delete = "DELETE FROM products WHERE product_id='$product_id'";
    $query_delete_run = mysqli_query($con, $query_delete);

    $_SESSION['message'] = $query_delete_run ? "Product deleted successfully." : "Failed to delete product.";
    header("Location: view-product.php");
    exit();
}