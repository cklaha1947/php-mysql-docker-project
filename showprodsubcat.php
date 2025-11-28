<?php 

//$conn = mysqli_connect("localhost", "root", "", "ecom");
include 'db.php';
$sql="SELECT * FROM subcategories";
$result = mysqli_query($conn, $sql);

$output = "";
while ($row = mysqli_fetch_assoc($result)) {
    $output .= "
    <button class='smart-button subcatbtn' id='{$row['subcat_id']}'>{$row['subcat_name']}</button>
";

}

echo $output;














?>