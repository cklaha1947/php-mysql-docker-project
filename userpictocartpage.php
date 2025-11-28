<?php 
session_start();
$cartuid=$_POST['cartuid'];
//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';

$sql = "SELECT * FROM users WHERE uid='$cartuid'";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
$output = "
                <img src='userimages/{$row['upic']}' class='user-picture'/>
";

echo $output;










?>