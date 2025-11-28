<?php 
$n=$_POST['category'];
//$conn=mysqli_connect("localhost","root","","ecom");
include 'db.php';

$match="SELECT * FROM categories WHERE cat_name='$n'";
$sql="INSERT INTO categories SET cat_name='$n'";
$result=mysqli_query($conn, $match);
if (mysqli_num_rows($result)==0) {
    mysqli_query($conn,$sql);
    echo "category inserted successfully.";
} else {
    echo "category not inserted.";
}





















?>