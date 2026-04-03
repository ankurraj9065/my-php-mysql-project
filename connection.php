<?php
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "admin";


$conn = mysqli_connect("localhost", "root", "", "admin");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>