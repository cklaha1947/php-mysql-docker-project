<?php
$product_id = $_POST['product_id'];
$user_id = $_POST['user_id'];

//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "DELETE FROM cart WHERE uid='$user_id' AND product_id='$product_id'";
$result = mysqli_query($conn, $sql);

$output = 0; // Default

if ($result) {
    $output = 1;
}

echo $output;

mysqli_close($conn);
?>
