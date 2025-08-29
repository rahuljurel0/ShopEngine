<?php
session_start();
include("../admin/config/connect.php");

if(isset($_POST['save_address'])){
    $customer_name = $_POST['fullName'];
    $email         = $_POST['email'];
    $phone         = $_POST['phone'];
    $address       = $_POST['address1'] . ' ' . $_POST['address2'];
    $city          = $_POST['city'];
    $state         = $_POST['state'];
    $postal_code   = $_POST['pincode'];
    $country       = $_POST['country'];

    $query = "INSERT INTO customers 
        (Customer_name, email, phone, address, city, state, postal_code, country) 
        VALUES ('$customer_name', '$email', '$phone', '$address', '$city', '$state', '$postal_code', '$country')";

    $query_run = mysqli_query($con, $query);

    if($query_run){
        $_SESSION['customer_id'] = mysqli_insert_id($con);
        $_SESSION['message'] = "Address saved successfully!";
        header("Location: checkout.php");
        exit();
    } else {
        $_SESSION['message'] = "Something went wrong!";
        header("Location: shipping.php");
        exit();
    }
}
?>
