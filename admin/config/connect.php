<?php

$server = "localhost";
$username = "root";
$password = "";
$db = "phoenix";

$con = new mysqli($server, $username, $password, $db);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
} else {
    // echo "Connected successfully";
}

?>
