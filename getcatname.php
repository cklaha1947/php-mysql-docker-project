<?php 
$catid=$_POST['catid'];
//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';
$sql="SELECT * FROM categories WHERE cat_id='$catid'";
$result = mysqli_query($conn, $sql);


$output = "";
while ($row = mysqli_fetch_assoc($result)) {
    $output .= " {$row['cat_name']} ";
        
        
}

echo $output;














?>