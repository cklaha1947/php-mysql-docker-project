<?php
$conn = mysqli_connect("db", "chanchal", "1234", "ecom");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
//echo "Database connected successfully!";
?>
