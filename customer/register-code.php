<?php
include("../admin/config/connect.php"); 
session_start();

if (isset($_POST['User_register'])) {
    $name =  $_POST['name'];
    $email =  $_POST['email'];
    $phone =  $_POST['phone'];
    $gender =  $_POST['gender'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $profile_image = NULL;
    if (!empty($_FILES['profile_image']['name'])) {
        $profile_image = time() . "_" . basename($_FILES['profile_image']['name']);
        move_uploaded_file($_FILES['profile_image']['tmp_name'], "../uploads/" . $profile_image);
    }

    $check = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['message'] = "Email already registered!";
        $_SESSION['popup'] = "register"; 
        header("Location: index.php");
        exit;
    }

    $insert = "INSERT INTO users (name,email,phone,gender,password,profile_image) 
               VALUES ('$name','$email','$phone','$gender','$password','$profile_image')";
    if (mysqli_query($con, $insert)) {
        $_SESSION['message'] = "Registration successful! Please login.";
        $_SESSION['popup'] = "login"; 
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['message'] = "Something went wrong!";
        $_SESSION['popup'] = "register";
        header("Location: index.php");
        exit;
    }

} else {
    header("Location: index.php");
    exit;
}
?>
