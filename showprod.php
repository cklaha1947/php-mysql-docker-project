<?php 

//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';
$sql="SELECT * FROM categories";
$result = mysqli_query($conn, $sql);

$output = "";
while ($row = mysqli_fetch_assoc($result)) {
    $output .= "
        
        <button  class='smart-button catsubcatbtn' id='{$row['cat_id']}'>{$row['cat_name']}</button>
    ";
}

echo $output;














?>