<?php
$conn = mysqli_connect("localhost", "root", "root", "auth_system");

if (!$conn) {
    die("Database connection failed");
}

session_start();
?>
