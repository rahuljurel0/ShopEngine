<?php
session_start();
include("../admin/config/connect.php");

if (isset($_POST['user-login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_status'] = $user['status'];

            if ($user['status'] == 1) {
                echo '<script>
        alert("Admin Login Successful");
        window.location.href = "../admin/index.php";
    </script>';
            } else {
                echo '<script>
        alert("Login Successful");
        window.location.href = "index.php";
    </script>';
            }
            exit();
        } else {
            echo "<script>alert('Invalid Email or Password'); window.location.href='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Email not registered!'); window.location.href='login.php';</script>";
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
